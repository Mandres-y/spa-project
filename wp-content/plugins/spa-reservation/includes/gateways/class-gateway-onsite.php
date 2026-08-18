<?php
/**
 * Paiement sur place.
 *
 * Solution d'attente assumée : le cahier des charges impose le règlement intégral
 * en ligne, mais le prestataire n'est pas arrêté (entité malgache, ce qui exclut
 * les plateformes par défaut). Ce moyen permet de faire tourner et de recetter
 * tout le tunnel sans bloquer sur cette décision.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enregistre la réservation sans encaissement immédiat.
 */
class Spa_Reservation_Gateway_Onsite implements Spa_Reservation_Gateway_Interface {

	const ID = 'onsite';

	/**
	 * {@inheritDoc}
	 */
	public function get_id() {
		return self::ID;
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_label() {
		return __( 'Règlement sur place', 'spa-reservation' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_description() {
		return __(
			'Votre créneau est bloqué immédiatement. Le règlement s\'effectue à l\'accueil du spa le jour de votre venue.',
			'spa-reservation'
		);
	}

	/**
	 * {@inheritDoc}
	 */
	public function is_available() {
		return true;
	}

	/**
	 * Aucun champ à saisir.
	 */
	public function render_fields() {
		echo '<p class="soin-meta mb-0">' . esc_html( $this->get_description() ) . '</p>';
	}

	/**
	 * La réservation reste en attente : c'est le spa qui la confirmera à
	 * l'encaissement. Le créneau, lui, est déjà bloqué.
	 *
	 * {@inheritDoc}
	 */
	public function process( $reservation_id, array $quote ) {
		update_post_meta( $reservation_id, '_spa_payment_method', self::ID );

		return array(
			'status'  => Spa_Reservation_Cpt::STATUS_PENDING,
			'message' => __(
				'Votre réservation est enregistrée. Le règlement se fera sur place à votre arrivée.',
				'spa-reservation'
			),
		);
	}
}
