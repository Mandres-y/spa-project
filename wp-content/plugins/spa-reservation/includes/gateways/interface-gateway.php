<?php
/**
 * Contrat des moyens de paiement.
 *
 * Le pays d'encaissement (Madagascar) exclut les prestataires par défaut du
 * marché. Cette interface isole cette décision : le tunnel, les endpoints et le
 * moteur de disponibilité ignorent totalement comment l'argent est encaissé.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Un moyen de paiement proposable à l'étape 4.
 */
interface Spa_Reservation_Gateway_Interface {

	/**
	 * Identifiant technique, unique et stable.
	 *
	 * @return string
	 */
	public function get_id();

	/**
	 * Libellé affiché au client.
	 *
	 * @return string
	 */
	public function get_label();

	/**
	 * Explication affichée sous le libellé.
	 *
	 * @return string
	 */
	public function get_description();

	/**
	 * Le moyen est-il utilisable en l'état ?
	 *
	 * Permet de masquer un prestataire mal configuré plutôt que de laisser le
	 * client échouer au dernier écran.
	 *
	 * @return bool
	 */
	public function is_available();

	/**
	 * Champs propres au moyen de paiement, rendus dans l'étape 4.
	 *
	 * @return void
	 */
	public function render_fields();

	/**
	 * Traite le règlement d'une réservation déjà créée.
	 *
	 * @param int   $reservation_id Réservation concernée.
	 * @param array $quote          Devis recalculé côté serveur.
	 * @return array|WP_Error Tableau avec au moins `status` et `message`.
	 */
	public function process( $reservation_id, array $quote );
}
