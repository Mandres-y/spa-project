<?php
/**
 * Emails transactionnels.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Envoie la confirmation au client et la notification au spa.
 */
class Spa_Reservation_Mailer {

	/**
	 * Accroche l'envoi sur la création d'une réservation.
	 */
	public static function init() {
		add_action( 'spa_reservation_created', array( __CLASS__, 'send_all' ), 10, 2 );
	}

	/**
	 * Envoie les deux messages.
	 *
	 * @param int   $reservation_id Réservation.
	 * @param array $quote          Devis recalculé.
	 */
	public static function send_all( $reservation_id, array $quote ) {
		self::send_customer( $reservation_id, $quote );
		self::send_spa( $reservation_id, $quote );
	}

	/**
	 * Force le type HTML le temps d'un envoi, puis le retire.
	 *
	 * Laisser le filtre en place affecterait tous les emails du site, y compris
	 * ceux de WordPress et des autres extensions.
	 *
	 * @param string $to      Destinataire.
	 * @param string $subject Sujet.
	 * @param string $body    Corps HTML.
	 * @return bool
	 */
	private static function send_html( $to, $subject, $body ) {
		$content_type = static function () {
			return 'text/html';
		};

		add_filter( 'wp_mail_content_type', $content_type );

		$sent = wp_mail( $to, $subject, $body );

		remove_filter( 'wp_mail_content_type', $content_type );

		return $sent;
	}

	/**
	 * Données d'affichage d'une réservation.
	 *
	 * @param int $reservation_id Réservation.
	 * @return array
	 */
	private static function context( $reservation_id ) {
		$customer  = get_post_meta( $reservation_id, Spa_Reservation_Cpt::META_CUSTOMER, true );
		$starts_at = get_post_meta( $reservation_id, Spa_Reservation_Cpt::META_STARTS_AT, true );

		return array(
			'customer'  => is_array( $customer ) ? $customer : array(),
			'starts_at' => $starts_at,
			'when'      => spa_reservation_format_datetime( $starts_at, 'l j F Y \à H:i', '' ),
			'requests'  => (string) get_post_meta( $reservation_id, Spa_Reservation_Cpt::META_REQUESTS, true ),
			'site'      => get_bloginfo( 'name' ),
		);
	}

	/**
	 * Tableau récapitulatif des soins, réutilisé par les deux messages.
	 *
	 * @param array $quote Devis.
	 * @return string
	 */
	private static function lines_table( array $quote ) {
		$rows = '';

		foreach ( $quote['lines'] as $line ) {
			$rows .= sprintf(
				'<tr><td style="padding:6px 12px 6px 0;">%1$s <small style="color:#777;">(%2$d min)</small></td><td style="padding:6px 0;text-align:right;">%3$s</td></tr>',
				esc_html( $line['title'] ),
				(int) $line['duration'],
				esc_html( number_format_i18n( $line['price'], 2 ) . ' €' )
			);
		}

		return sprintf(
			'<table style="border-collapse:collapse;width:100%%;max-width:32rem;">%1$s<tr><td style="padding:10px 12px 0 0;border-top:1px solid #ddd;"><strong>%2$s</strong></td><td style="padding:10px 0 0;border-top:1px solid #ddd;text-align:right;"><strong>%3$s</strong></td></tr></table>',
			$rows,
			esc_html__( 'Total', 'spa-reservation' ),
			esc_html( number_format_i18n( $quote['total'], 2 ) . ' €' )
		);
	}

	/**
	 * Confirmation envoyée au client.
	 *
	 * @param int   $reservation_id Réservation.
	 * @param array $quote          Devis.
	 * @return bool
	 */
	public static function send_customer( $reservation_id, array $quote ) {
		$ctx = self::context( $reservation_id );

		if ( empty( $ctx['customer']['email'] ) ) {
			return false;
		}

		$reschedule = (int) spa_reservation_get_setting( 'free_reschedule_hours' );

		$body = sprintf(
			'<p>%1$s</p><p>%2$s</p>%3$s<p style="margin-top:1.5rem;">%4$s</p><p style="color:#777;font-size:13px;">%5$s</p>',
			sprintf(
				/* translators: %s : prénom ou nom du client. */
				esc_html__( 'Bonjour %s,', 'spa-reservation' ),
				esc_html( $ctx['customer']['name'] )
			),
			sprintf(
				/* translators: 1 : nom du spa, 2 : date et heure du rendez-vous. */
				esc_html__( 'Votre réservation au %1$s est enregistrée pour le %2$s.', 'spa-reservation' ),
				esc_html( $ctx['site'] ),
				esc_html( $ctx['when'] )
			),
			self::lines_table( $quote ),
			sprintf(
				/* translators: %d : nombre d'heures. */
				esc_html__( 'Vous pouvez reporter ou annuler gratuitement jusqu\'à %d h avant votre venue.', 'spa-reservation' ),
				$reschedule
			),
			esc_html__( 'Merci de vous présenter 10 minutes avant l\'heure du rendez-vous.', 'spa-reservation' )
		);

		return self::send_html(
			$ctx['customer']['email'],
			sprintf(
				/* translators: %s : nom du spa. */
				__( 'Votre réservation au %s', 'spa-reservation' ),
				$ctx['site']
			),
			$body
		);
	}

	/**
	 * Prévient le client d'un changement d'état décidé par le spa.
	 *
	 * @param int    $reservation_id Réservation.
	 * @param string $status         Nouveau statut.
	 * @param string $reason         Motif éventuel, repris tel quel dans le message.
	 * @return bool Vrai si un message est parti.
	 */
	public static function send_status_change( $reservation_id, $status, $reason = '' ) {
		$ctx = self::context( $reservation_id );

		if ( empty( $ctx['customer']['email'] ) ) {
			return false;
		}

		if ( Spa_Reservation_Cpt::STATUS_CONFIRMED === $status ) {
			$sujet   = __( 'Votre réservation est confirmée', 'spa-reservation' );
			$message = sprintf(
				/* translators: %s : date et heure du rendez-vous. */
				__( 'Votre réservation du %s est confirmée. Nous avons hâte de vous accueillir.', 'spa-reservation' ),
				$ctx['when']
			);
		} elseif ( Spa_Reservation_Cpt::STATUS_CANCELLED === $status ) {
			$sujet   = __( 'Votre réservation a été annulée', 'spa-reservation' );
			$message = sprintf(
				/* translators: %s : date et heure du rendez-vous. */
				__( 'Votre réservation du %s a été annulée.', 'spa-reservation' ),
				$ctx['when']
			);
		} else {
			// Un « non présentée » ne se notifie pas : le message serait au mieux
			// inutile, au pire vexant. C'est une donnée interne.
			return false;
		}

		$corps = sprintf(
			'<p>%1$s</p><p>%2$s</p>%3$s<p>%4$s</p>',
			sprintf(
				/* translators: %s : nom du client. */
				esc_html__( 'Bonjour %s,', 'spa-reservation' ),
				esc_html( $ctx['customer']['name'] )
			),
			esc_html( $message ),
			$reason
				? '<p style="background:#f6f7f7;padding:10px;border-left:3px solid #c3c4c7;">'
					. nl2br( esc_html( $reason ) ) . '</p>'
				: '',
			esc_html__( 'Pour toute question, répondez simplement à cet email.', 'spa-reservation' )
		);

		return self::send_html( $ctx['customer']['email'], $sujet, $corps );
	}

	/**
	 * Notification interne au spa.
	 *
	 * @param int   $reservation_id Réservation.
	 * @param array $quote          Devis.
	 * @return bool
	 */
	public static function send_spa( $reservation_id, array $quote ) {
		$to = spa_reservation_get_setting( 'notification_email' );

		if ( ! is_email( $to ) ) {
			return false;
		}

		$ctx = self::context( $reservation_id );

		$body = sprintf(
			'<p><strong>%1$s</strong></p><p>%2$s<br>%3$s<br>%4$s</p>%5$s%6$s<p><a href="%7$s">%8$s</a></p>',
			esc_html( $ctx['when'] ),
			esc_html( $ctx['customer']['name'] ?? '' ),
			esc_html( $ctx['customer']['email'] ?? '' ),
			esc_html( $ctx['customer']['phone'] ?? '' ),
			self::lines_table( $quote ),
			$ctx['requests']
				? '<p style="background:#fff8e5;padding:10px;border-left:3px solid #e0a800;"><strong>'
					. esc_html__( 'Demandes spécifiques :', 'spa-reservation' ) . '</strong><br>'
					. nl2br( esc_html( $ctx['requests'] ) ) . '</p>'
				: '',
			// `get_edit_post_link()` renvoie null si l'utilisateur courant n'a pas
			// le droit d'éditer — ce qui est toujours le cas ici, la réservation
			// étant créée par un visiteur anonyme. On construit donc l'URL.
			esc_url( admin_url( 'post.php?post=' . (int) $reservation_id . '&action=edit' ) ),
			esc_html__( 'Ouvrir la réservation', 'spa-reservation' )
		);

		return self::send_html(
			$to,
			sprintf(
				/* translators: %s : date et heure du rendez-vous. */
				__( '[Réservation] %s', 'spa-reservation' ),
				$ctx['when']
			),
			$body
		);
	}
}
