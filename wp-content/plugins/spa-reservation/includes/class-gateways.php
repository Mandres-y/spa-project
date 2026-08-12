<?php
/**
 * Registre des moyens de paiement.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Expose les moyens de paiement disponibles.
 */
class Spa_Reservation_Gateways {

	/**
	 * Instances, mises en cache par requête.
	 *
	 * @var Spa_Reservation_Gateway_Interface[]|null
	 */
	private static $cache = null;

	/**
	 * Moyens de paiement utilisables.
	 *
	 * @return Spa_Reservation_Gateway_Interface[] Indexés par identifiant.
	 */
	public static function all() {
		if ( null !== self::$cache ) {
			return self::$cache;
		}

		$gateways = array( new Spa_Reservation_Gateway_Onsite() );

		/**
		 * Permet d'ajouter un prestataire sans modifier le cœur du plugin.
		 *
		 * @param Spa_Reservation_Gateway_Interface[] $gateways Moyens déclarés.
		 */
		$gateways = apply_filters( 'spa_reservation_gateways', $gateways );

		$available = array();

		foreach ( $gateways as $gateway ) {
			if ( ! $gateway instanceof Spa_Reservation_Gateway_Interface ) {
				continue;
			}

			if ( ! $gateway->is_available() ) {
				continue;
			}

			$available[ $gateway->get_id() ] = $gateway;
		}

		self::$cache = $available;

		return self::$cache;
	}

	/**
	 * Récupère un moyen par identifiant, ou le premier disponible.
	 *
	 * @param string $id Identifiant demandé.
	 * @return Spa_Reservation_Gateway_Interface|null
	 */
	public static function get( $id = '' ) {
		$gateways = self::all();

		if ( $id && isset( $gateways[ $id ] ) ) {
			return $gateways[ $id ];
		}

		return $gateways ? reset( $gateways ) : null;
	}
}
