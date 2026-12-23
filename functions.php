<?php

defined( 'ABSPATH' ) || exit;

define( 'SR_THEME_VERSION', '3.2.0' );
define( 'SR_THEME_DIR', get_template_directory() );
define( 'SR_THEME_URI', get_template_directory_uri() );

function sr_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 48,
		'width'       => 165,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus( array(
		'primary' => __( 'Primary Navigation', 'sanderreisen' ),
		'footer'  => __( 'Footer Main Pages', 'sanderreisen' ),
		'legal'   => __( 'Footer Legal Links', 'sanderreisen' ),
	) );

	add_image_size( 'sr-hero', 1920, 1080, true );
	add_image_size( 'sr-card', 800, 600, true );
	add_image_size( 'sr-portrait', 640, 840, true );
}
add_action( 'after_setup_theme', 'sr_theme_setup' );

function sr_enqueue_assets() {
	wp_enqueue_style(
		'sr-google-fonts',
		'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'bootstrap-5',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
		array(),
		'5.3.3'
	);

	wp_enqueue_style(
		'bootstrap-icons',
		'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
		array(),
		'1.11.3'
	);

	wp_enqueue_style(
		'sr-theme-css',
		SR_THEME_URI . '/assets/css/theme.css',
		array( 'bootstrap-5', 'sr-google-fonts' ),
		SR_THEME_VERSION
	);

	$logo_w = absint( get_theme_mod( 'sr_logo_width', 165 ) );
	$logo_h = absint( get_theme_mod( 'sr_logo_height', 48 ) );
	if ( $logo_w < 80 ) { $logo_w = 165; }
	if ( $logo_h < 28 ) { $logo_h = 48; }
	wp_add_inline_style(
		'sr-theme-css',
		sprintf( ':root { --sr-logo-w: %dpx; --sr-logo-h: %dpx; }', $logo_w, $logo_h )
	);

	wp_enqueue_script(
		'bootstrap-5-js',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
		array(),
		'5.3.3',
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	wp_enqueue_script(
		'sr-theme-js',
		SR_THEME_URI . '/assets/js/theme.js',
		array( 'bootstrap-5-js' ),
		SR_THEME_VERSION,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	if ( ! is_admin() ) {
		if ( ! is_user_logged_in() ) {
			wp_deregister_style( 'dashicons' );
		}
		if ( is_front_page() || is_page_template() ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'wp-block-library-theme' );
			wp_dequeue_style( 'global-styles' );
			wp_dequeue_style( 'classic-theme-styles' );
		}
	}

	$default_lang  = get_theme_mod( 'sr_default_lang', 'auto' );
	$detected_lang = 'en';
	if ( 'de' === $default_lang ) {
		$detected_lang = 'de';
	} elseif ( 'auto' === $default_lang && ! empty( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) ) {
		$accept_lang = sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) );
		if ( stripos( substr( $accept_lang, 0, 5 ), 'de' ) !== false ) {
			$detected_lang = 'de';
		}
	}

	wp_localize_script( 'sr-theme-js', 'SRThemeData', array(
		'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
		'nonce'        => wp_create_nonce( 'sr_dream_builder_nonce' ),
		'detectedLang' => $detected_lang,
		'whatsappNum'  => preg_replace( '/[^0-9]/', '', get_theme_mod( 'sr_whatsapp', '+94777615974' ) ),
		'contactUrl'   => sr_get_page_url_by_template( 'page-templates/page-contact.php', home_url( '/contact/' ) ),
	) );
}
add_action( 'wp_enqueue_scripts', 'sr_enqueue_assets', 20 );

add_filter( 'wpcf7_autop_or_not', '__return_false' );

function sr_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
		$urls[] = array( 'href' => 'https://cdn.jsdelivr.net', 'crossorigin' => 'anonymous' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'sr_resource_hints', 10, 2 );

function sr_performance_cleanup() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
}
add_action( 'init', 'sr_performance_cleanup' );

function sr_get_page_url_by_template( $template_file, $fallback = '' ) {
	$pages = get_pages( array(
		'meta_key'   => '_wp_page_template',
		'meta_value' => $template_file,
		'number'     => 1,
	) );
	if ( ! empty( $pages ) ) {
		return get_permalink( $pages[0]->ID );
	}
	return $fallback ? $fallback : home_url( '/' );
}

function sr_option( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

function sr_auto_setup_pages() {
	if ( get_option( 'sr_pages_initialized' ) ) {
		return;
	}

	$pages_to_create = array(
		'home'         => array( 'title' => 'Home', 'slug' => 'home', 'template' => '' ),
		'about'        => array( 'title' => 'About Us', 'slug' => 'about-us', 'template' => 'page-templates/page-about.php' ),
		'inspirations' => array( 'title' => 'Inspirations', 'slug' => 'inspirations', 'template' => 'page-templates/page-inspirations.php' ),
		'promise'      => array( 'title' => 'Our Promise', 'slug' => 'our-promise', 'template' => 'page-templates/page-our-promise.php' ),
		'gallery'      => array( 'title' => 'Gallery', 'slug' => 'gallery', 'template' => 'page-templates/page-gallery.php' ),
		'contact'      => array( 'title' => 'Contact', 'slug' => 'contact', 'template' => 'page-templates/page-contact.php' ),
		'impressum'    => array( 'title' => 'Impressum', 'slug' => 'impressum', 'template' => 'page-templates/page-legal.php' ),
		'datenschutz'  => array( 'title' => 'Datenschutz', 'slug' => 'datenschutz', 'template' => 'page-templates/page-legal.php' ),
	);

	$created_ids = array();
	foreach ( $pages_to_create as $key => $page ) {
		$existing = get_page_by_path( $page['slug'] );
		$page_id  = $existing ? $existing->ID : wp_insert_post( array(
			'post_title'   => $page['title'],
			'post_name'    => $page['slug'],
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		) );

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			if ( ! empty( $page['template'] ) ) {
				update_post_meta( $page_id, '_wp_page_template', $page['template'] );
			}
			$created_ids[ $key ] = $page_id;
		}
	}

	if ( ! empty( $created_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $created_ids['home'] );
	}

	update_option( 'sr_pages_initialized', 1 );
}
add_action( 'after_switch_theme', 'sr_auto_setup_pages' );

require_once SR_THEME_DIR . '/inc/customizer.php';
require_once SR_THEME_DIR . '/inc/custom-post-types.php';
require_once SR_THEME_DIR . '/inc/default-content.php';
require_once SR_THEME_DIR . '/inc/dream-builder-handler.php';
