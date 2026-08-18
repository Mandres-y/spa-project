<?php
/**
 * Moteur de disponibilité.
 *
 * Modèle : la journée est découpée en cellules de `slot_minutes`. Une réservation
 * de N minutes occupe ceil(N / slot_minutes) cellules consécutives **dans le même
 * couloir** (`lane`). Un couloir représente une place simultanée — le cahier des
 * charges impose un planning global unique, il n'y a donc pas de praticien nommé.
 *
 * Conséquence assumée : une durée qui ne tombe pas juste sur la grille est
 * arrondie au pas supérieur. Un soin de 45 min occupe deux cellules de 30 min.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Calcule les créneaux réservables et vérifie la disponibilité.
 */
class Spa_Reservation_Availability {

	const STATUS_HOLD   = 'hold';
	const STATUS_BOOKED = 'booked';

	/**
	 * Durée totale d'une liste de soins, en minutes.
	 *
	 * @param int[] $soin_ids Identifiants de soins.
	 * @return int
	 */
	public static function get_total_duration( array $soin_ids ) {
		$total = 0;

		foreach ( array_map( 'intval', $soin_ids ) as $soin_id ) {
			$total += Spa_Reservation_Pricing::get_duration( $soin_id );
		}

		return $total;
	}

	/**
	 * Nombre de cellules occupées par une durée.
	 *
	 * @param int $duration Durée en minutes.
	 * @return int
	 */
	public static function cells_for_duration( $duration ) {
		$step = max( 1, (int) spa_reservation_get_setting( 'slot_minutes' ) );

		return max( 1, (int) ceil( $duration / $step ) );
	}

	/**
	 * Liste des débuts de cellule couverts par une réservation.
	 *
	 * @param DateTimeImmutable $start    Début du soin.
	 * @param int               $duration Durée en minutes.
	 * @return string[] Dates au format MySQL.
	 */
	public static function get_cells( DateTimeImmutable $start, $duration ) {
		$step  = max( 1, (int) spa_reservation_get_setting( 'slot_minutes' ) );
		$cells = array();

		for ( $i = 0; $i < self::cells_for_duration( $duration ); $i++ ) {
			$cells[] = $start->modify( '+' . ( $i * $step ) . ' minutes' )->format( 'Y-m-d H:i:s' );
		}

		return $cells;
	}

	/**
	 * Couloirs déjà occupés sur une plage donnée.
	 *
	 * Une tenue temporaire expirée n'occupe plus rien : elle est ignorée sans
	 * qu'on ait besoin de la supprimer immédiatement.
	 *
	 * @param DateTimeImmutable $start    Début du soin.
	 * @param int               $duration Durée en minutes.
	 * @return int[] Couloirs occupés.
	 */
	public static function get_busy_lanes( DateTimeImmutable $start, $duration ) {
		global $wpdb;

		$cells = self::get_cells( $start, $duration );

		if ( ! $cells ) {
			return array();
		}

		$table        = Spa_Reservation_Installer::table_name();
		$placeholders = implode( ', ', array_fill( 0, count( $cells ), '%s' ) );
		$now          = current_time( 'mysql' );

		$params = array_merge( $cells, array( self::STATUS_BOOKED, self::STATUS_HOLD, $now ) );

		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$sql = $wpdb->prepare(
			"SELECT DISTINCT lane FROM {$table}
			 WHERE slot_start IN ( {$placeholders} )
			   AND ( status = %s OR ( status = %s AND expires_at > %s ) )",
			$params
		);
		// phpcs:enable

		return array_map( 'intval', (array) $wpdb->get_col( $sql ) );
	}

	/**
	 * Premier couloir libre sur la plage, ou null si le créneau est complet.
	 *
	 * @param DateTimeImmutable $start    Début du soin.
	 * @param int               $duration Durée en minutes.
	 * @return int|null
	 */
	public static function find_free_lane( DateTimeImmutable $start, $duration ) {
		$capacity = max( 1, (int) spa_reservation_get_setting( 'capacity' ) );
		$busy     = self::get_busy_lanes( $start, $duration );

		for ( $lane = 0; $lane < $capacity; $lane++ ) {
			if ( ! in_array( $lane, $busy, true ) ) {
				return $lane;
			}
		}

		return null;
	}

	/**
	 * Le créneau est-il réservable pour cette durée ?
	 *
	 * @param DateTimeImmutable $start    Début du soin.
	 * @param int               $duration Durée en minutes.
	 * @return bool
	 */
	public static function is_available( DateTimeImmutable $start, $duration ) {
		return null !== self::find_free_lane( $start, $duration )
			&& self::is_within_opening( $start, $duration )
			&& self::respects_notice( $start );
	}

	/**
	 * Le soin tient-il entièrement dans les horaires d'ouverture ?
	 *
	 * @param DateTimeImmutable $start    Début du soin.
	 * @param int               $duration Durée en minutes.
	 * @return bool
	 */
	public static function is_within_opening( DateTimeImmutable $start, $duration ) {
		$open_days = (array) spa_reservation_get_setting( 'open_days' );

		if ( ! in_array( (int) $start->format( 'N' ), array_map( 'intval', $open_days ), true ) ) {
			return false;
		}

		$day   = $start->format( 'Y-m-d' );
		$tz    = wp_timezone();
		$open  = new DateTimeImmutable( $day . ' ' . spa_reservation_get_setting( 'open_time' ), $tz );
		$close = new DateTimeImmutable( $day . ' ' . spa_reservation_get_setting( 'close_time' ), $tz );
		$end   = $start->modify( '+' . (int) $duration . ' minutes' );

		return $start >= $open && $end <= $close;
	}

	/**
	 * Le délai minimum de prévenance est-il respecté ?
	 *
	 * @param DateTimeImmutable $start Début du soin.
	 * @return bool
	 */
	public static function respects_notice( DateTimeImmutable $start ) {
		$hours = (int) spa_reservation_get_setting( 'min_notice_hours' );
		$limit = current_datetime()->modify( '+' . $hours . ' hours' );

		return $start >= $limit;
	}

	/**
	 * Créneaux d'une journée pour une durée donnée.
	 *
	 * @param string $date     Date au format Y-m-d.
	 * @param int    $duration Durée totale en minutes.
	 * @return array[] Liste de ['start' => 'H:i', 'datetime' => ..., 'available' => bool].
	 */
	public static function get_slots( $date, $duration ) {
		$tz = wp_timezone();

		$day = DateTimeImmutable::createFromFormat( 'Y-m-d', $date, $tz );

		if ( ! $day ) {
			return array();
		}

		$day      = $day->setTime( 0, 0 );
		$duration = max( 1, (int) $duration );

		if ( ! self::is_date_bookable( $day ) ) {
			return array();
		}

		$step  = max( 1, (int) spa_reservation_get_setting( 'slot_minutes' ) );
		$open  = new DateTimeImmutable( $date . ' ' . spa_reservation_get_setting( 'open_time' ), $tz );
		$close = new DateTimeImmutable( $date . ' ' . spa_reservation_get_setting( 'close_time' ), $tz );

		$slots  = array();
		$cursor = $open;

		while ( $cursor < $close ) {
			$end = $cursor->modify( '+' . $duration . ' minutes' );

			// Un soin qui dépasserait la fermeture n'est pas proposé : c'est ce qui
			// fait qu'un soin de 240 min disparaît des créneaux de fin de journée.
			if ( $end <= $close && self::respects_notice( $cursor ) ) {
				$slots[] = array(
					'start'     => $cursor->format( 'H:i' ),
					'datetime'  => $cursor->format( DateTimeInterface::ATOM ),
					'available' => null !== self::find_free_lane( $cursor, $duration ),
				);
			}

			$cursor = $cursor->modify( '+' . $step . ' minutes' );
		}

		return $slots;
	}

	/**
	 * La date est-elle dans la fenêtre de réservation et un jour d'ouverture ?
	 *
	 * @param DateTimeImmutable $day Jour considéré.
	 * @return bool
	 */
	public static function is_date_bookable( DateTimeImmutable $day ) {
		$open_days = array_map( 'intval', (array) spa_reservation_get_setting( 'open_days' ) );

		if ( ! in_array( (int) $day->format( 'N' ), $open_days, true ) ) {
			return false;
		}

		$today = current_datetime()->setTime( 0, 0 );
		$limit = $today->modify( '+' . (int) spa_reservation_get_setting( 'booking_window_days' ) . ' days' );

		return $day >= $today && $day <= $limit;
	}

	/**
	 * Libère les créneaux d'une réservation.
	 *
	 * Sans cet appel, supprimer une réservation laisse ses lignes d'occupation en
	 * base : le couloir reste consommé pour toujours, alors qu'aucune réservation
	 * ne lui correspond. Le symptôme est trompeur — le créneau paraît disponible
	 * tant qu'il reste un autre couloir libre, puis devient complet sans raison.
	 *
	 * @param int $reservation_id Réservation concernée.
	 * @return int Nombre de cellules libérées.
	 */
	public static function release_reservation( $reservation_id ) {
		global $wpdb;

		$reservation_id = (int) $reservation_id;

		if ( ! $reservation_id ) {
			return 0;
		}

		return (int) $wpdb->delete(
			Spa_Reservation_Installer::table_name(),
			array( 'reservation_id' => $reservation_id ),
			array( '%d' )
		);
	}

	/**
	 * Réoccupe les créneaux d'une réservation restaurée.
	 *
	 * Une réservation sortie de la corbeille redevient active : si son créneau a
	 * été repris entre-temps, la réoccuper à l'aveugle créerait une double
	 * réservation. On échoue alors explicitement pour que l'appelant décide.
	 *
	 * @param int $reservation_id Réservation concernée.
	 * @return bool Vrai si le créneau a pu être repris.
	 */
	public static function reacquire_reservation( $reservation_id ) {
		global $wpdb;

		$reservation_id = (int) $reservation_id;
		$starts_at      = get_post_meta( $reservation_id, Spa_Reservation_Cpt::META_STARTS_AT, true );
		$soin_ids       = (array) get_post_meta( $reservation_id, Spa_Reservation_Cpt::META_SOINS, true );

		$start = spa_reservation_datetime( $starts_at );

		if ( ! $start || ! $soin_ids ) {
			return false;
		}

		$duration = self::get_total_duration( $soin_ids );
		$lane     = self::find_free_lane( $start, $duration );

		if ( null === $lane ) {
			return false;
		}

		$table = Spa_Reservation_Installer::table_name();
		$step  = (int) spa_reservation_get_setting( 'slot_minutes' );

		foreach ( self::get_cells( $start, $duration ) as $cell ) {
			$wpdb->insert(
				$table,
				array(
					'slot_start'     => $cell,
					'slot_end'       => gmdate( 'Y-m-d H:i:s', strtotime( $cell ) + ( $step * MINUTE_IN_SECONDS ) ),
					'lane'           => $lane,
					'reservation_id' => $reservation_id,
					'status'         => self::STATUS_BOOKED,
					'created_at'     => current_time( 'mysql' ),
				),
				array( '%s', '%s', '%d', '%d', '%s', '%s' )
			);
		}

		return true;
	}

	/**
	 * Purge les tenues temporaires expirées.
	 *
	 * @return int Nombre de lignes supprimées.
	 */
	public static function purge_expired_holds() {
		global $wpdb;

		$table = Spa_Reservation_Installer::table_name();

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return (int) $wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$table} WHERE status = %s AND expires_at IS NOT NULL AND expires_at <= %s",
				self::STATUS_HOLD,
				current_time( 'mysql' )
			)
		);
	}
}
