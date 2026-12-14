<?php
/**
 * BringChange theme bootstrap.
 *
 * @package BringChange
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BRINGCHANGE_VERSION', '1.0.0' );

/**
 * Theme supports.
 */
function bringchange_setup() {
	load_theme_textdomain( 'bringchange', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-logo' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script' )
	);

	// Make the editor canvas look like the front end.
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'style.css', 'assets/css/editor.css' ) );
}
add_action( 'after_setup_theme', 'bringchange_setup' );

/**
 * Front-end styles and scripts.
 */
function bringchange_enqueue_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	wp_enqueue_style(
		'bringchange-style',
		get_stylesheet_uri(),
		array(),
		(string) filemtime( $dir . '/style.css' )
	);

	// Animation stack — local copies, no CDN calls.
	wp_enqueue_script( 'bringchange-gsap', $uri . '/assets/vendor/gsap.min.js', array(), '3.15.0', true );
	wp_enqueue_script( 'bringchange-scrolltrigger', $uri . '/assets/vendor/ScrollTrigger.min.js', array( 'bringchange-gsap' ), '3.15.0', true );
	wp_enqueue_script( 'bringchange-lenis', $uri . '/assets/vendor/lenis.min.js', array(), '1.3.25', true );

	wp_enqueue_script(
		'bringchange-main',
		$uri . '/assets/js/main.js',
		array( 'bringchange-gsap', 'bringchange-scrolltrigger', 'bringchange-lenis' ),
		(string) filemtime( $dir . '/assets/js/main.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'bringchange_enqueue_assets' );

/**
 * Flag JS availability as early as possible (prevents reveal-flash).
 */
function bringchange_js_flag() {
	echo "<script>document.documentElement.classList.add('bc-js');</script>\n";
}
add_action( 'wp_head', 'bringchange_js_flag', 0 );

/**
 * Pattern category for the landing page pattern (patterns/ folder is
 * auto-registered by WordPress).
 */
function bringchange_pattern_category() {
	register_block_pattern_category(
		'bringchange',
		array( 'label' => __( 'BringChange', 'bringchange' ) )
	);
}
add_action( 'init', 'bringchange_pattern_category' );

/**
 * Read the landing pattern file and return its block markup.
 *
 * @return string
 */
function bringchange_get_landing_content() {
	$file = get_template_directory() . '/patterns/landing-page.php';

	if ( ! file_exists( $file ) ) {
		return '';
	}

	ob_start();
	include $file;
	$content = (string) ob_get_clean();

	// Strip the pattern header comment.
	return trim( preg_replace( '/^<\?php.*?\?>/s', '', $content ) );
}

/**
 * On first activation: create the landing page from the pattern and set it
 * as the static front page, so the site previews instantly.
 */
function bringchange_setup_front_page() {
	if ( get_option( 'bringchange_front_page_created' ) ) {
		return;
	}

	$existing = get_page_by_path( 'home' );

	if ( ! $existing ) {
		$page_id = wp_insert_post(
			array(
				'post_title'   => __( 'Home', 'bringchange' ),
				'post_name'    => 'home',
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => bringchange_get_landing_content(),
			)
		);
	} else {
		$page_id = $existing->ID;
	}

	if ( $page_id && ! is_wp_error( $page_id ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_id );
		update_option( 'bringchange_front_page_created', 1 );
	}
}
add_action( 'after_switch_theme', 'bringchange_setup_front_page' );

/**
 * Never lazy-load the hero video poster / first images.
 */
add_filter(
	'wp_get_loading_optimization_attributes',
	function ( $attrs, $tag_name, $context ) {
		unset( $context );
		if ( 'img' === $tag_name && isset( $attrs['class'] ) && false !== strpos( (string) $attrs['class'], 'bc-eager' ) ) {
			$attrs['loading']       = 'eager';
			$attrs['fetchpriority'] = 'high';
		}
		return $attrs;
	},
	10,
	3
);
