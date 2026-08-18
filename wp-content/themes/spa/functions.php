<?php
/**
 * spa functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package spa
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function spa_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on spa, use a find and replace
		* to change 'spa' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'spa', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu' => esc_html__( 'Primary', 'spa' ),
			'footer_nav' => esc_html__( 'Footer Navigation', 'spa' ),
			'mention' => esc_html__( 'Mention légale', 'spa' )
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'spa_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Load the theme stylesheet in the block editor canvas.
	add_theme_support( 'editor-styles' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'spa_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function spa_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'spa_content_width', 640 );
}
add_action( 'after_setup_theme', 'spa_content_width', 0 );


function spa_scripts() {

	// Bootstrap CSS
	wp_enqueue_style(
		'bootstrap',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
		array(),
		'5.3.3'
	);

	// Bootstrap Icons
	wp_enqueue_style(
		'bootstrap-icons',
		'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
		array(),
		'1.11.3'
	);

	// Style du thème
	wp_enqueue_style(
		'spa-style',
		get_template_directory_uri() . '/assets/css/style.css',
		array('bootstrap'),
		filemtime(get_template_directory() . '/assets/css/style.css')
	);

	// Bootstrap JS
	wp_enqueue_script(
		'bootstrap',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
		array(),
		'5.3.3',
		true
	);

	// JS du thème
	wp_enqueue_script(
		'spa-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array('bootstrap'),
		filemtime(get_template_directory() . '/assets/js/main.js'),
		true
	);

}
add_action( 'wp_enqueue_scripts', 'spa_scripts' );

function spa_editor_assets() {
	wp_enqueue_style(
		'bootstrap-editor',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
		array(),
		'5.3.3'
	);

	wp_enqueue_style(
		'bootstrap-icons-editor',
		'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
		array(),
		'1.11.3'
	);

	wp_enqueue_style(
		'spa-editor-style',
		get_template_directory_uri() . '/assets/css/style.css',
		array( 'bootstrap-editor' ),
		filemtime( get_template_directory() . '/assets/css/style.css' )
	);
}
add_action( 'enqueue_block_editor_assets', 'spa_editor_assets' );


/**
 * URL du tunnel de réservation.
 *
 * Le plugin spa-reservation fournit `spa_reservation_get_url()`. Le thème doit
 * rester affichable sans lui : on retombe alors sur la page au slug attendu.
 *
 * @param string $soin_slug Slug d'un soin à pré-sélectionner (optionnel).
 * @return string
 */
function spa_reservation_link( $soin_slug = '' ) {
	$url = function_exists( 'spa_reservation_get_url' )
		? spa_reservation_get_url()
		: home_url( '/reservation/' );

	return $soin_slug ? add_query_arg( 'soin', rawurlencode( $soin_slug ), $url ) : $url;
}

/**
 * Résout un lien interne du thème.
 *
 * Les blocs héritaient des `*.html` de la maquette statique comme valeurs par
 * défaut. Elles produisaient des liens morts, et pire : `esc_url()` préfixe une
 * chaîne sans schéma ni barre oblique, donc « contact.html » sortait en
 * « http://contact.html », vers un domaine externe inexistant.
 *
 * @param string $cible Destination logique.
 * @return string URL absolue, l'accueil si la cible n'existe pas.
 */
function spa_link( $cible = 'home' ) {
	switch ( $cible ) {
		case 'reservation':
			return spa_reservation_link();

		case 'soins':
			$url = get_post_type_archive_link( 'soin' );
			break;

		case 'offres':
			$url = get_post_type_archive_link( 'offre' );
			break;

		case 'galerie':
		case 'contact':
			$page = get_page_by_path( $cible );
			$url  = $page ? get_permalink( $page ) : '';
			break;

		default:
			$url = '';
	}

	return $url ? (string) $url : home_url( '/' );
}

require get_template_directory() . '/inc/custom-fields.php';
require get_template_directory() . '/inc/theme-options.php';
require get_template_directory() . '/inc/register-blocks.php';
require get_template_directory() . '/inc/post-types/soins.php';
require get_template_directory() . '/inc/post-types/offre.php';