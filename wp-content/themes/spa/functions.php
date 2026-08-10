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

function spa_register_blocks() {
	register_block_type( get_template_directory() . '/blocks/hero' );
	register_block_type( get_template_directory() . '/blocks/atouts' );
	register_block_type( get_template_directory() . '/blocks/gallery' );
	register_block_type( get_template_directory() . '/blocks/acces' );
	register_block_type( get_template_directory() . '/blocks/avis' );
	register_block_type( get_template_directory() . '/blocks/lumeo-soins-phares' );
	register_block_type( get_template_directory() . '/blocks/header');
	register_block_type( get_template_directory() . '/blocks/philosophie');
}
add_action( 'init', 'spa_register_blocks' );

require get_template_directory() . '/inc/custom-fields.php';
require get_template_directory() . '/inc/theme-options.php';
require get_template_directory() . '/inc/post-types/soins.php';
require get_template_directory() . '/inc/post-types/gallery.php';
require get_template_directory() . '/inc/post-types/offre.php';