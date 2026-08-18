<?php
/**
 * Exposition du tunnel : shortcode et bloc.
 *
 * Le shortcode est la forme portable — il fonctionne quel que soit le thème. Le
 * bloc n'est qu'un habillage éditeur qui appelle le même rendu, pour rester
 * cohérent avec le reste du site, entièrement composé en blocs.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Rend le tunnel et charge ses assets.
 */
class Spa_Reservation_Shortcode {

	const SHORTCODE = 'spa_reservation';
	const HANDLE    = 'spa-reservation-tunnel';

	/**
	 * Accroche les enregistrements.
	 */
	public static function init() {
		add_shortcode( self::SHORTCODE, array( __CLASS__, 'render' ) );
		add_action( 'init', array( __CLASS__, 'register_block' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
	}

	/**
	 * Déclare les assets sans les charger : ils ne partent que si le tunnel
	 * est réellement rendu sur la page.
	 */
	public static function register_assets() {
		wp_register_script(
			self::HANDLE,
			SPA_RESERVATION_URL . 'assets/js/tunnel.js',
			array(),
			SPA_RESERVATION_VERSION,
			true
		);

		// États d'attente : ils appartiennent au plugin et ne dépendent d'aucun
		// thème, donc toujours chargés.
		wp_register_style(
			self::HANDLE . '-ui',
			SPA_RESERVATION_URL . 'assets/css/tunnel.css',
			array(),
			SPA_RESERVATION_VERSION
		);

		// Feuille de secours : le thème « spa » porte déjà toutes les classes
		// utilisées ici. Elle ne sert qu'aux autres thèmes.
		if ( 'spa' !== get_template() ) {
			wp_register_style(
				self::HANDLE,
				SPA_RESERVATION_URL . 'assets/css/fallback.css',
				array(),
				SPA_RESERVATION_VERSION
			);
		}
	}

	/**
	 * Enregistre le bloc, rendu par le même code que le shortcode.
	 */
	public static function register_block() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}

		register_block_type(
			'spa-reservation/tunnel',
			array(
				'api_version'     => 2,
				'title'           => __( 'Tunnel de réservation', 'spa-reservation' ),
				'category'        => 'widgets',
				'icon'            => 'calendar-alt',
				'description'     => __( 'Réservation en ligne : soins, créneau, coordonnées et confirmation.', 'spa-reservation' ),
				'editor_script'   => 'spa-reservation-block',
				'render_callback' => array( __CLASS__, 'render' ),
				'supports'        => array( 'html' => false, 'multiple' => false ),
			)
		);

		wp_register_script(
			'spa-reservation-block',
			SPA_RESERVATION_URL . 'assets/js/block.js',
			array( 'wp-blocks', 'wp-element', 'wp-i18n', 'wp-block-editor' ),
			SPA_RESERVATION_VERSION,
			true
		);
	}

	/**
	 * Rend le tunnel.
	 *
	 * @return string
	 */
	public static function render() {
		$catalogue = Spa_Reservation_Pricing::get_catalogue();
		$gateway   = Spa_Reservation_Gateways::get();

		wp_enqueue_script( self::HANDLE );
		wp_enqueue_style( self::HANDLE . '-ui' );

		if ( wp_style_is( self::HANDLE, 'registered' ) ) {
			wp_enqueue_style( self::HANDLE );
		}

		wp_localize_script(
			self::HANDLE,
			'spaReservation',
			array(
				'root'     => esc_url_raw( rest_url( Spa_Reservation_Rest::NAMESPACE_V1 ) ),
				'nonce'    => wp_create_nonce( Spa_Reservation_Rest::NONCE_ACTION ),
				// Indispensable pour les visiteurs connectés : sans en-tête
				// `X-WP-Nonce`, `rest_cookie_check_errors()` bascule la requête en
				// anonyme (`wp_set_current_user( 0 )`). Le nonce du plugin, généré
				// pour l'utilisateur connecté, ne serait alors plus vérifiable.
				'restNonce' => wp_create_nonce( 'wp_rest' ),
				'settings' => array(
					'openDays'    => array_map( 'intval', (array) spa_reservation_get_setting( 'open_days' ) ),
					'windowDays'  => (int) spa_reservation_get_setting( 'booking_window_days' ),
					'holdMinutes' => (int) spa_reservation_get_setting( 'hold_minutes' ),
				),
				'i18n'     => array(
					'chooseSoin'    => __( 'Veuillez sélectionner au moins un soin pour continuer.', 'spa-reservation' ),
					'chooseSlot'    => __( 'Veuillez choisir une date et un créneau horaire.', 'spa-reservation' ),
					'chooseDate'    => __( 'Choisissez d\'abord une date pour afficher les créneaux disponibles.', 'spa-reservation' ),
					'noSlot'        => __( 'Aucun créneau disponible ce jour-là pour cette durée.', 'spa-reservation' ),
					'loading'       => __( 'Chargement des disponibilités…', 'spa-reservation' ),
					'holding'       => __( 'Blocage de votre créneau…', 'spa-reservation' ),
					'confirming'    => __( 'Confirmation de votre réservation…', 'spa-reservation' ),
					'submitting'    => __( 'Confirmation en cours…', 'spa-reservation' ),
					'full'          => __( 'complet', 'spa-reservation' ),
					'holdActive'    => __( 'Votre créneau est bloqué pendant %s minutes, le temps de finaliser.', 'spa-reservation' ),
					'genericError'  => __( 'Une erreur est survenue. Merci de réessayer.', 'spa-reservation' ),
					'perPerson'     => __( 'min', 'spa-reservation' ),
				),
			)
		);

		ob_start();
		require SPA_RESERVATION_PATH . 'templates/tunnel.php';

		return ob_get_clean();
	}
}
