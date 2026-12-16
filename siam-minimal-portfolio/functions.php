<?php
/**
 * Siam Minimal Portfolio Theme Functions
 *
 * @package Siam_Minimal_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SIAM_PORTFOLIO_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function siam_portfolio_setup() {
	load_theme_textdomain( 'siam-portfolio', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );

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

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 64,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'siam-portfolio' ),
			'footer'  => __( 'Footer Menu', 'siam-portfolio' ),
		)
	);
}
add_action( 'after_setup_theme', 'siam_portfolio_setup' );

/**
 * Enqueue fonts, styles, and scripts.
 */
function siam_portfolio_assets() {
	wp_enqueue_style(
		'siam-portfolio-fonts',
		'https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'siam-portfolio-style',
		get_stylesheet_uri(),
		array( 'siam-portfolio-fonts' ),
		filemtime( get_stylesheet_directory() . '/style.css' )
	);

	wp_enqueue_script(
		'siam-portfolio-script',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		filemtime( get_template_directory() . '/assets/js/main.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'siam_portfolio_assets' );

/**
 * Clean up unnecessary WordPress head bloat for performance and SEO.
 */
function siam_portfolio_cleanup_head() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
}
add_action( 'init', 'siam_portfolio_cleanup_head' );

/**
 * Helper to retrieve Customizer profile option with sensible default.
 */
function siam_portfolio_opt( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/cpt-portfolio.php';
require_once get_template_directory() . '/inc/seo.php';
