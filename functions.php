<?php
/**
 * Gilbert Water Heater Repair functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Gilbert_WHR
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function gilbert_whr_setup() {
	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails on posts and pages.
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'gilbert-whr' ),
			'footer-1' => esc_html__( 'Footer Menu', 'gilbert-whr' ),
            'footer-services' => esc_html__( 'Footer Services', 'gilbert-whr' ),
		)
	);

	// Switch default core markup for search form, comment form, and comments to output valid HTML5.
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
}
add_action( 'after_setup_theme', 'gilbert_whr_setup' );

/**
 * Enqueue scripts and styles.
 */
function gilbert_whr_scripts() {
	wp_enqueue_style( 'gilbert-whr-style', get_stylesheet_uri(), array(), _S_VERSION );
    wp_enqueue_style( 'gilbert-whr-main-style', get_template_directory_uri() . '/assets/css/main.css', array(), _S_VERSION );

    // Enqueue Google Fonts
    wp_enqueue_style( 'gilbert-whr-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap', array(), null );

    // Main JS
	wp_enqueue_script( 'gilbert-whr-main-script', get_template_directory_uri() . '/assets/js/main.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'gilbert_whr_scripts' );

/**
 * Remove standard WP block library css to keep theme lightweight if blocks aren't fully utilized
 * This is a premium custom theme so we rely on our main.css
 */
function gilbert_whr_remove_wp_block_library_css(){
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'wc-blocks-style' ); // Remove WooCommerce block CSS
} 
add_action( 'wp_enqueue_scripts', 'gilbert_whr_remove_wp_block_library_css', 100 );
