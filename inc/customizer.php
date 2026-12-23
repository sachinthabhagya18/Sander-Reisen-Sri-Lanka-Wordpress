<?php

defined( 'ABSPATH' ) || exit;

function sr_customize_register( $wp_customize ) {
	$wp_customize->add_panel( 'sr_theme_options', array(
		'title'       => __( 'Sander Reisen Settings', 'sanderreisen' ),
		'description' => __( 'Manage dual logos, contact details, hero video URL, Contact Form 7 shortcode, language preference, and trust badges.', 'sanderreisen' ),
		'priority'    => 30,
	) );

	$wp_customize->add_section( 'sr_logo_section', array(
		'title'       => __( 'Brand Logos (Header & Footer)', 'sanderreisen' ),
		'description' => __( 'Paste Media Library image URLs for your White/Light logo (dark transparent hero header & footer) and Red/Colored logo (white scrolled header & mobile menu). Both render inside a crisp fixed bounding box.', 'sanderreisen' ),
		'panel'       => 'sr_theme_options',
		'priority'    => 10,
	) );

	$wp_customize->add_setting( 'sr_logo_light_url', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'sr_logo_light_url', array(
		'label'       => __( 'White / Light Logo URL (Transparent Header & Footer)', 'sanderreisen' ),
		'description' => __( 'Shown on the dark transparent hero navbar and in the crimson footer. Paste the image URL from Media Library.', 'sanderreisen' ),
		'section'     => 'sr_logo_section',
		'type'        => 'url',
	) );

	$wp_customize->add_setting( 'sr_logo_dark_url', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'sr_logo_dark_url', array(
		'label'       => __( 'Red / Colored Logo URL (White Scrolled Header)', 'sanderreisen' ),
		'description' => __( 'Shown when the navbar turns white on scroll and in the mobile menu drawer. Paste the image URL from Media Library.', 'sanderreisen' ),
		'section'     => 'sr_logo_section',
		'type'        => 'url',
	) );

	$wp_customize->add_setting( 'sr_logo_width', array(
		'default'           => 165,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( 'sr_logo_width', array(
		'label'       => __( 'Fixed Logo Width (px)', 'sanderreisen' ),
		'description' => __( 'Fixed container width for header & footer logos (default: 165px).', 'sanderreisen' ),
		'section'     => 'sr_logo_section',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 80, 'max' => 300, 'step' => 5 ),
	) );

	$wp_customize->add_setting( 'sr_logo_height', array(
		'default'           => 48,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( 'sr_logo_height', array(
		'label'       => __( 'Fixed Logo Height (px)', 'sanderreisen' ),
		'description' => __( 'Fixed container height for header & footer logos (default: 48px). Image scales cleanly inside without stretching.', 'sanderreisen' ),
		'section'     => 'sr_logo_section',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 28, 'max' => 100, 'step' => 2 ),
	) );

	$wp_customize->add_section( 'sr_contact_section', array(
		'title'    => __( 'Contact & Office Details', 'sanderreisen' ),
		'panel'    => 'sr_theme_options',
		'priority' => 20,
	) );

	$contact_fields = array(
		'sr_phone'     => array( 'Phone Number', '+94 77 761 5974' ),
		'sr_whatsapp'  => array( 'WhatsApp Number (with country code)', '+94 77 761 5974' ),
		'sr_email'     => array( 'Contact Email', 'info@sanderreisen-srilanka.de' ),
		'sr_address'   => array( 'Office Address', '23/7A Lokuwatta Gangagawa watta, Sirimalwatta, Gunnapana, Sirimalwatta 20000' ),
		'sr_facebook'  => array( 'Facebook URL', 'https://facebook.com/' ),
		'sr_instagram' => array( 'Instagram URL', 'https://instagram.com/' ),
	);

	foreach ( $contact_fields as $id => $data ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $data[1],
			'sanitize_callback' => ( strpos( $id, 'facebook' ) !== false || strpos( $id, 'instagram' ) !== false ) ? 'esc_url_raw' : 'sanitize_text_field',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $data[0],
			'section' => 'sr_contact_section',
			'type'    => 'text',
		) );
	}

	$wp_customize->add_section( 'sr_hero_section', array(
		'title'    => __( 'Hero Video & Shortcoder Slides', 'sanderreisen' ),
		'panel'    => 'sr_theme_options',
		'priority' => 30,
	) );

	$wp_customize->add_setting( 'sr_hero_shortcode', array(
		'default'           => '[sc name="hero-slides"]',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'sr_hero_shortcode', array(
		'label'       => __( 'Hero Slides Shortcoder Shortcode', 'sanderreisen' ),
		'description' => __( 'Default: [sc name="hero-slides"]. Supports [sr_hero_slide ...] or plain <img> tags inside Shortcoder.', 'sanderreisen' ),
		'section'     => 'sr_hero_section',
		'type'        => 'text',
	) );

	$wp_customize->add_setting( 'sr_hero_video_url', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'sr_hero_video_url', array(
		'label'       => __( 'Hero Silent MP4 Video URL', 'sanderreisen' ),
		'description' => __( 'Paste your optimized MP4 video URL (e.g. from Media Library or CDN). It plays silently on Slide 1 and auto-pauses when scrolled out of view.', 'sanderreisen' ),
		'section'     => 'sr_hero_section',
		'type'        => 'url',
	) );

	$wp_customize->add_setting( 'sr_hero_poster_url', array(
		'default'           => 'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=1800&q=80',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'sr_hero_poster_url', array(
		'label'       => __( 'Hero Video Poster / Fallback Image URL', 'sanderreisen' ),
		'description' => __( 'Shown instantly while the video loads (fast LCP) or if no video URL is set.', 'sanderreisen' ),
		'section'     => 'sr_hero_section',
		'type'        => 'url',
	) );

	$wp_customize->add_section( 'sr_cf7_section', array(
		'title'    => __( 'Dream Builder Quiz (Contact Form 7)', 'sanderreisen' ),
		'panel'    => 'sr_theme_options',
		'priority' => 40,
	) );

	$wp_customize->add_setting( 'sr_cf7_shortcode', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'sr_cf7_shortcode', array(
		'label'       => __( 'Contact Form 7 Shortcode', 'sanderreisen' ),
		'description' => __( 'Paste your CF7 shortcode here, e.g. [contact-form-7 id="123" title="Dream Builder Quiz"].', 'sanderreisen' ),
		'section'     => 'sr_cf7_section',
		'type'        => 'text',
	) );

	$wp_customize->add_section( 'sr_trust_lang_section', array(
		'title'    => __( 'Trust Badges & Language (DE/EN)', 'sanderreisen' ),
		'panel'    => 'sr_theme_options',
		'priority' => 50,
	) );

	$wp_customize->add_setting( 'sr_sltda_license', array(
		'default'           => 'SLTDA Licensed & Certified • 1st Batch NTGL',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'sr_sltda_license', array(
		'label'   => __( 'SLTDA License Label', 'sanderreisen' ),
		'section' => 'sr_trust_lang_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'sr_ceylon_today_url', array(
		'default'           => '#',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'sr_ceylon_today_url', array(
		'label'   => __( 'Ceylon Today 2023 German Delegation Article URL', 'sanderreisen' ),
		'section' => 'sr_trust_lang_section',
		'type'    => 'url',
	) );

	$wp_customize->add_setting( 'sr_default_lang', array(
		'default'           => 'auto',
		'sanitize_callback' => 'sanitize_key',
	) );
	$wp_customize->add_control( 'sr_default_lang', array(
		'label'   => __( 'Language Priority', 'sanderreisen' ),
		'section' => 'sr_trust_lang_section',
		'type'    => 'select',
		'choices' => array(
			'auto' => __( 'Auto-detect German Browser (DE/EN Toggle)', 'sanderreisen' ),
			'de'   => __( 'German Default (DE)', 'sanderreisen' ),
			'en'   => __( 'English Default (EN)', 'sanderreisen' ),
		),
	) );
}
add_action( 'customize_register', 'sr_customize_register' );
