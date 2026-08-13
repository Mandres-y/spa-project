<?php
/**
 * Conformité RGPD.
 *
 * Arbitrage retenu : les réservations sont conservées sans limite de durée
 * (historique commercial et tableau de bord), mais le champ « demandes
 * spécifiques » contient des données de santé — allergies, grossesse. Il est
 * donc effacé seul au bout du délai configuré, sans toucher au reste.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Export, effacement et purge programmée.
 */
class Spa_Reservation_Privacy {

	const CRON_HOOK = 'spa_reservation_purge_health_data';

	/**
	 * Accroche les hooks.
	 */
	public static function init() {
		add_filter( 'wp_privacy_personal_data_exporters', array( __CLASS__, 'register_exporter' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( __CLASS__, 'register_eraser' ) );

		add_action( self::CRON_HOOK, array( __CLASS__, 'purge_health_data' ) );
		add_action( 'init', array( __CLASS__, 'schedule' ) );
	}

	/**
	 * Programme la purge quotidienne si elle ne l'est pas déjà.
	 */
	public static function schedule() {
		if ( ! wp_next_scheduled( self::CRON_HOOK ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', self::CRON_HOOK );
		}
	}

	/**
	 * Retire la planification (appelée à la désactivation).
	 */
	public static function unschedule() {
		$timestamp = wp_next_scheduled( self::CRON_HOOK );

		if ( $timestamp ) {
			wp_unschedule_event( $timestamp, self::CRON_HOOK );
		}
	}

	/**
	 * Réservations rattachées à une adresse email.
	 *
	 * Le client n'a pas de compte : l'email saisi dans le tunnel est la seule
	 * clé de rapprochement.
	 *
	 * @param string $email Adresse recherchée.
	 * @return WP_Post[]
	 */
	private static function find_by_email( $email ) {
		$found = array();

		$reservations = get_posts(
			array(
				'post_type'      => Spa_Reservation_Cpt::POST_TYPE,
				'post_status'    => array_keys( Spa_Reservation_Cpt::statuses() ),
				'posts_per_page' => -1,
				'no_found_rows'  => true,
			)
		);

		foreach ( $reservations as $reservation ) {
			$customer = get_post_meta( $reservation->ID, Spa_Reservation_Cpt::META_CUSTOMER, true );

			if ( is_array( $customer ) && isset( $customer['email'] ) && strtolower( $customer['email'] ) === strtolower( $email ) ) {
				$found[] = $reservation;
			}
		}

		return $found;
	}

	/**
	 * Déclare l'exportateur.
	 *
	 * @param array $exporters Exportateurs déclarés.
	 * @return array
	 */
	public static function register_exporter( $exporters ) {
		$exporters['spa-reservation'] = array(
			'exporter_friendly_name' => __( 'Réservations du spa', 'spa-reservation' ),
			'callback'               => array( __CLASS__, 'export' ),
		);

		return $exporters;
	}

	/**
	 * Exporte les réservations d'une personne.
	 *
	 * @param string $email Adresse concernée.
	 * @return array
	 */
	public static function export( $email ) {
		$items = array();

		foreach ( self::find_by_email( $email ) as $reservation ) {
			$customer = get_post_meta( $reservation->ID, Spa_Reservation_Cpt::META_CUSTOMER, true );
			$soin_ids = (array) get_post_meta( $reservation->ID, Spa_Reservation_Cpt::META_SOINS, true );
			$titres   = array();

			foreach ( $soin_ids as $soin_id ) {
				$titres[] = get_the_title( (int) $soin_id );
			}

			$items[] = array(
				'group_id'    => 'spa-reservation',
				'group_label' => __( 'Réservations du spa', 'spa-reservation' ),
				'item_id'     => 'reservation-' . $reservation->ID,
				'data'        => array(
					array(
						'name'  => __( 'Date du rendez-vous', 'spa-reservation' ),
						'value' => spa_reservation_format_datetime(
							get_post_meta( $reservation->ID, Spa_Reservation_Cpt::META_STARTS_AT, true )
						),
					),
					array(
						'name'  => __( 'Soins', 'spa-reservation' ),
						'value' => implode( ', ', $titres ),
					),
					array(
						'name'  => __( 'Montant', 'spa-reservation' ),
						'value' => get_post_meta( $reservation->ID, Spa_Reservation_Cpt::META_TOTAL, true ) . ' €',
					),
					array(
						'name'  => __( 'Téléphone', 'spa-reservation' ),
						'value' => isset( $customer['phone'] ) ? $customer['phone'] : '',
					),
					array(
						'name'  => __( 'Demandes spécifiques', 'spa-reservation' ),
						'value' => (string) get_post_meta( $reservation->ID, Spa_Reservation_Cpt::META_REQUESTS, true ),
					),
				),
			);
		}

		return array(
			'data' => $items,
			'done' => true,
		);
	}

	/**
	 * Déclare l'effaceur.
	 *
	 * @param array $erasers Effaceurs déclarés.
	 * @return array
	 */
	public static function register_eraser( $erasers ) {
		$erasers['spa-reservation'] = array(
			'eraser_friendly_name' => __( 'Réservations du spa', 'spa-reservation' ),
			'callback'             => array( __CLASS__, 'erase' ),
		);

		return $erasers;
	}

	/**
	 * Anonymise les réservations d'une personne.
	 *
	 * On anonymise plutôt qu'on ne supprime : effacer la réservation libérerait
	 * un créneau passé et fausserait l'historique. Les données identifiantes,
	 * elles, disparaissent.
	 *
	 * @param string $email Adresse concernée.
	 * @return array
	 */
	public static function erase( $email ) {
		$removed = false;

		foreach ( self::find_by_email( $email ) as $reservation ) {
			update_post_meta(
				$reservation->ID,
				Spa_Reservation_Cpt::META_CUSTOMER,
				array(
					'name'  => __( 'Client anonymisé', 'spa-reservation' ),
					'email' => '',
					'phone' => '',
				)
			);

			delete_post_meta( $reservation->ID, Spa_Reservation_Cpt::META_REQUESTS );

			wp_update_post(
				array(
					'ID'         => $reservation->ID,
					'post_title' => __( 'Réservation anonymisée', 'spa-reservation' ),
				)
			);

			$removed = true;
		}

		return array(
			'items_removed'  => $removed,
			'items_retained' => false,
			'messages'       => array(),
			'done'           => true,
		);
	}

	/**
	 * Efface les demandes spécifiques au-delà du délai configuré.
	 *
	 * @return int Nombre de réservations purgées.
	 */
	public static function purge_health_data() {
		$months = (int) spa_reservation_get_setting( 'health_purge_months' );

		if ( $months <= 0 ) {
			return 0;
		}

		$limit = current_datetime()->modify( '-' . $months . ' months' )->format( 'Y-m-d H:i:s' );

		$reservations = get_posts(
			array(
				'post_type'      => Spa_Reservation_Cpt::POST_TYPE,
				'post_status'    => array_keys( Spa_Reservation_Cpt::statuses() ),
				'posts_per_page' => 200,
				'no_found_rows'  => true,
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					'relation' => 'AND',
					array(
						'key'     => Spa_Reservation_Cpt::META_STARTS_AT,
						'value'   => $limit,
						'compare' => '<',
						'type'    => 'DATETIME',
					),
					array(
						'key'     => Spa_Reservation_Cpt::META_REQUESTS,
						'value'   => '',
						'compare' => '!=',
					),
				),
			)
		);

		foreach ( $reservations as $reservation ) {
			delete_post_meta( $reservation->ID, Spa_Reservation_Cpt::META_REQUESTS );
			Spa_Reservation_History::log( $reservation->ID, Spa_Reservation_History::EVENT_PURGED );
		}

		return count( $reservations );
	}
}
