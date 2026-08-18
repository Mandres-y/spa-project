<?php
/**
 * Historique d'une réservation.
 *
 * Une réservation change d'état sur décision humaine et avec des conséquences
 * financières. Savoir qui a confirmé, qui a annulé et quand n'est pas un confort :
 * c'est ce qui permet de trancher un litige avec un client.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Journalise et restitue les évènements d'une réservation.
 */
class Spa_Reservation_History {

	const META_KEY = '_spa_history';

	const EVENT_CREATED   = 'created';
	const EVENT_CONFIRMED = 'confirmed';
	const EVENT_CANCELLED = 'cancelled';
	const EVENT_NOSHOW    = 'noshow';
	const EVENT_TRASHED   = 'trashed';
	const EVENT_RESTORED  = 'restored';
	const EVENT_CONFLICT  = 'conflict';
	const EVENT_NOTIFIED  = 'notified';
	const EVENT_PURGED    = 'purged';

	/**
	 * Accroche la journalisation de la création.
	 */
	public static function init() {
		add_action( 'spa_reservation_created', array( __CLASS__, 'on_created' ), 5, 2 );
	}

	/**
	 * Libellés et pictogrammes des évènements.
	 *
	 * @return array
	 */
	public static function labels() {
		return array(
			self::EVENT_CREATED   => array( __( 'Réservation reçue', 'spa-reservation' ), 'dashicons-plus-alt', '#2271b1' ),
			self::EVENT_CONFIRMED => array( __( 'Confirmée', 'spa-reservation' ), 'dashicons-yes-alt', '#00a32a' ),
			self::EVENT_CANCELLED => array( __( 'Annulée', 'spa-reservation' ), 'dashicons-dismiss', '#d63638' ),
			self::EVENT_NOSHOW    => array( __( 'Non présentée', 'spa-reservation' ), 'dashicons-warning', '#dba617' ),
			self::EVENT_TRASHED   => array( __( 'Mise à la corbeille', 'spa-reservation' ), 'dashicons-trash', '#787c82' ),
			self::EVENT_RESTORED  => array( __( 'Restaurée', 'spa-reservation' ), 'dashicons-backup', '#2271b1' ),
			self::EVENT_CONFLICT  => array( __( 'Créneau repris entre-temps', 'spa-reservation' ), 'dashicons-warning', '#d63638' ),
			self::EVENT_NOTIFIED  => array( __( 'Client prévenu par email', 'spa-reservation' ), 'dashicons-email', '#787c82' ),
			self::EVENT_PURGED    => array( __( 'Données de santé effacées', 'spa-reservation' ), 'dashicons-privacy', '#787c82' ),
		);
	}

	/**
	 * Ajoute une entrée.
	 *
	 * L'auteur est figé au moment de l'écriture : un compte supprimé plus tard ne
	 * doit pas rendre l'historique illisible.
	 *
	 * @param int    $reservation_id Réservation.
	 * @param string $event          Clé d'évènement.
	 * @param string $note           Précision libre (motif d'annulation…).
	 */
	public static function log( $reservation_id, $event, $note = '' ) {
		$reservation_id = (int) $reservation_id;

		if ( ! $reservation_id ) {
			return;
		}

		$user = wp_get_current_user();

		$entries   = self::all( $reservation_id );
		$entries[] = array(
			'time'   => current_time( 'mysql' ),
			'event'  => (string) $event,
			'note'   => sanitize_textarea_field( (string) $note ),
			'author' => ( $user && $user->ID )
				? $user->display_name
				: __( 'Réservation en ligne', 'spa-reservation' ),
		);

		update_post_meta( $reservation_id, self::META_KEY, $entries );
	}

	/**
	 * Entrées d'une réservation, de la plus ancienne à la plus récente.
	 *
	 * @param int $reservation_id Réservation.
	 * @return array
	 */
	public static function all( $reservation_id ) {
		$entries = get_post_meta( (int) $reservation_id, self::META_KEY, true );

		return is_array( $entries ) ? $entries : array();
	}

	/**
	 * Journalise la création.
	 *
	 * @param int   $reservation_id Réservation.
	 * @param array $quote          Devis.
	 */
	public static function on_created( $reservation_id, $quote ) {
		self::log(
			$reservation_id,
			self::EVENT_CREATED,
			sprintf(
				/* translators: 1 : nombre de soins, 2 : montant total. */
				__( '%1$d soin(s), %2$s €', 'spa-reservation' ),
				count( $quote['lines'] ),
				number_format_i18n( $quote['total'], 2 )
			)
		);
	}

	/**
	 * Rend la frise dans une métaboîte.
	 *
	 * @param WP_Post $post Réservation.
	 */
	public static function render( $post ) {
		$entries = self::all( $post->ID );

		if ( ! $entries ) {
			echo '<p class="description">' . esc_html__( 'Aucun évènement enregistré.', 'spa-reservation' ) . '</p>';

			return;
		}

		$labels = self::labels();

		echo '<ul style="margin:0;">';

		foreach ( array_reverse( $entries ) as $entry ) {
			$meta = isset( $labels[ $entry['event'] ] )
				? $labels[ $entry['event'] ]
				: array( $entry['event'], 'dashicons-marker', '#787c82' );

			printf(
				'<li style="display:flex;gap:.6rem;padding:.6rem 0;border-bottom:1px solid #f0f0f1;">
					<span class="dashicons %1$s" style="color:%2$s;flex-shrink:0;" aria-hidden="true"></span>
					<span>
						<strong>%3$s</strong>%4$s
						<br><span class="description">%5$s — %6$s</span>
					</span>
				</li>',
				esc_attr( $meta[1] ),
				esc_attr( $meta[2] ),
				esc_html( $meta[0] ),
				! empty( $entry['note'] ) ? '<br>' . esc_html( $entry['note'] ) : '',
				esc_html( spa_reservation_format_datetime( $entry['time'], 'd/m/Y H:i' ) ),
				esc_html( isset( $entry['author'] ) ? $entry['author'] : '—' )
			);
		}

		echo '</ul>';
	}
}
