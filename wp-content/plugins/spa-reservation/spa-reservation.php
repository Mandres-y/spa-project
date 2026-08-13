<?php
/**
 * Plugin Name:       Spa Réservation
 * Description:       Tunnel de réservation en ligne du spa : soins issus du CPT « soin », créneaux calculés côté serveur, coordonnées client et paiement.
 * Version:           0.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Lumeo Spa
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       spa-reservation
 * Domain Path:       /languages
 *
 * Les données de réservation sont volontairement portées par un plugin et non par
 * le thème : ce sont des données transactionnelles, elles doivent survivre à un
 * changement de thème.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SPA_RESERVATION_VERSION', '0.1.0' );
define( 'SPA_RESERVATION_FILE', __FILE__ );
define( 'SPA_RESERVATION_PATH', plugin_dir_path( __FILE__ ) );
define( 'SPA_RESERVATION_URL', plugin_dir_url( __FILE__ ) );

require_once SPA_RESERVATION_PATH . 'includes/class-installer.php';
require_once SPA_RESERVATION_PATH . 'includes/class-reservation-cpt.php';
require_once SPA_RESERVATION_PATH . 'includes/class-pricing.php';
require_once SPA_RESERVATION_PATH . 'includes/class-availability.php';
require_once SPA_RESERVATION_PATH . 'includes/class-settings.php';
require_once SPA_RESERVATION_PATH . 'includes/gateways/interface-gateway.php';
require_once SPA_RESERVATION_PATH . 'includes/gateways/class-gateway-onsite.php';
require_once SPA_RESERVATION_PATH . 'includes/class-gateways.php';
require_once SPA_RESERVATION_PATH . 'includes/class-rest.php';
require_once SPA_RESERVATION_PATH . 'includes/class-shortcode.php';
require_once SPA_RESERVATION_PATH . 'includes/class-mailer.php';
require_once SPA_RESERVATION_PATH . 'includes/class-dashboard.php';
require_once SPA_RESERVATION_PATH . 'includes/class-privacy.php';
require_once SPA_RESERVATION_PATH . 'includes/class-history.php';
require_once SPA_RESERVATION_PATH . 'includes/class-admin.php';

Spa_Reservation_Settings::init();
Spa_Reservation_Rest::init();
Spa_Reservation_Shortcode::init();
Spa_Reservation_Mailer::init();
Spa_Reservation_Dashboard::init();
Spa_Reservation_Privacy::init();
Spa_Reservation_History::init();
Spa_Reservation_Admin::init_lifecycle();

if ( is_admin() ) {
	Spa_Reservation_Admin::init();
}

register_activation_hook( __FILE__, array( 'Spa_Reservation_Installer', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'Spa_Reservation_Installer', 'deactivate' ) );

/**
 * Rattrape une montée de version faite sans repasser par l'activation
 * (copie de fichiers, déploiement git…).
 */
add_action( 'plugins_loaded', array( 'Spa_Reservation_Installer', 'maybe_upgrade' ) );

/**
 * Enregistrements dépendant de `init`.
 */
function spa_reservation_init() {
	load_plugin_textdomain(
		'spa-reservation',
		false,
		dirname( plugin_basename( SPA_RESERVATION_FILE ) ) . '/languages'
	);

	Spa_Reservation_Cpt::register();
}
add_action( 'init', 'spa_reservation_init' );

/**
 * Réglages du plugin, fusionnés avec les valeurs par défaut.
 *
 * Permet de lire un réglage sans se soucier des clés absentes lorsque de
 * nouveaux paramètres sont ajoutés après l'installation initiale.
 *
 * @param string|null $key     Clé recherchée, ou null pour tout le tableau.
 * @param mixed       $default Valeur de repli si la clé est inconnue.
 * @return mixed
 */
function spa_reservation_get_setting( $key = null, $default = null ) {
	$settings = get_option( Spa_Reservation_Installer::SETTINGS_OPTION, array() );

	if ( ! is_array( $settings ) ) {
		$settings = array();
	}

	$settings = array_merge( Spa_Reservation_Installer::default_settings(), $settings );

	if ( null === $key ) {
		return $settings;
	}

	return array_key_exists( $key, $settings ) ? $settings[ $key ] : $default;
}

/**
 * Convertit une date MySQL stockée par le plugin en objet daté.
 *
 * Les créneaux sont stockés en **heure locale** (celle du spa). PHP tourne en UTC
 * sous WordPress, donc `strtotime()` les interpréterait comme de l'UTC et
 * `wp_date()` les décalerait une seconde fois — un rendez-vous de 10:00 s'affichant
 * à 12:00 en Europe/Paris. Ce helper est le seul point de conversion autorisé.
 *
 * @param string $mysql Date au format `Y-m-d H:i:s`.
 * @return DateTimeImmutable|null
 */
function spa_reservation_datetime( $mysql ) {
	$mysql = trim( (string) $mysql );

	if ( '' === $mysql ) {
		return null;
	}

	try {
		return new DateTimeImmutable( $mysql, wp_timezone() );
	} catch ( Exception $e ) {
		return null;
	}
}

/**
 * Formate une date MySQL locale pour l'affichage.
 *
 * @param string $mysql  Date au format `Y-m-d H:i:s`.
 * @param string $format Format accepté par `wp_date()`.
 * @param string $empty  Valeur de repli.
 * @return string
 */
function spa_reservation_format_datetime( $mysql, $format = 'd/m/Y H:i', $empty = '—' ) {
	$date = spa_reservation_datetime( $mysql );

	return $date ? wp_date( $format, $date->getTimestamp() ) : $empty;
}

/**
 * URL de la page de réservation.
 *
 * Permet au thème de pointer vers le tunnel sans coder d'URL en dur. Si la page
 * a été supprimée, on retombe sur l'accueil plutôt que de produire un lien mort.
 *
 * @return string
 */
function spa_reservation_get_url() {
	$page_id = (int) get_option( Spa_Reservation_Installer::PAGE_OPTION );

	if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
		return (string) get_permalink( $page_id );
	}

	$page = get_page_by_path( 'reservation' );

	return $page ? (string) get_permalink( $page ) : home_url( '/' );
}
