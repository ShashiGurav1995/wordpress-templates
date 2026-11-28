<?php
/**
 * Customizer: Appearance → Customize → Cairnwild.
 *
 * @package Cairnwild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function cairnwild_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'cairnwild',
		array(
			'title'    => __( 'Cairnwild Outfitters', 'cairnwild' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'cairnwild_home'  => __( 'Homepage hero', 'cairnwild' ),
		'cairnwild_store' => __( 'Store details', 'cairnwild' ),
		'cairnwild_seo'   => __( 'SEO & social proof', 'cairnwild' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section( $id, array( 'title' => $title, 'panel' => 'cairnwild' ) );
	}

	$defaults = cairnwild_defaults();
	$fields   = array(
		'announcement'  => array( 'cairnwild_store', __( 'Announcement bar', 'cairnwild' ), 'text', 'wp_kses_post' ),
		'free_ship'     => array( 'cairnwild_store', __( 'Free-shipping threshold (cart meter, 0 to hide)', 'cairnwild' ), 'number', 'absint' ),
		'support_email' => array( 'cairnwild_store', __( 'Support email', 'cairnwild' ), 'email', 'sanitize_email' ),
		'support_phone' => array( 'cairnwild_store', __( 'Support phone', 'cairnwild' ), 'text', 'sanitize_text_field' ),
		'instagram'     => array( 'cairnwild_store', __( 'Instagram URL', 'cairnwild' ), 'url', 'esc_url_raw' ),
		'youtube'       => array( 'cairnwild_store', __( 'YouTube URL', 'cairnwild' ), 'url', 'esc_url_raw' ),
		'hero_eyebrow'  => array( 'cairnwild_home', __( 'Hero eyebrow', 'cairnwild' ), 'text', 'sanitize_text_field' ),
		'hero_title'    => array( 'cairnwild_home', __( 'Hero heading (wrap words in <em> for the ember accent)', 'cairnwild' ), 'text', 'wp_kses_post' ),
		'hero_text'     => array( 'cairnwild_home', __( 'Hero text', 'cairnwild' ), 'textarea', 'sanitize_textarea_field' ),
		'meta_desc'     => array( 'cairnwild_seo', __( 'Homepage meta description (ignored when an SEO plugin is active)', 'cairnwild' ), 'textarea', 'sanitize_textarea_field' ),
		'rating_value'  => array( 'cairnwild_seo', __( 'Store rating override (leave blank to use real WooCommerce reviews; only enter a rating you can verify, e.g. from a third-party review platform)', 'cairnwild' ), 'text', 'sanitize_text_field' ),
		'rating_count'  => array( 'cairnwild_seo', __( 'Review count for the override', 'cairnwild' ), 'text', 'sanitize_text_field' ),
	);

	foreach ( $fields as $key => $f ) {
		$wp_customize->add_setting(
			'cairnwild_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $f[3],
			)
		);
		$wp_customize->add_control(
			'cairnwild_' . $key,
			array(
				'label'   => $f[1],
				'section' => $f[0],
				'type'    => $f[2],
			)
		);
	}

	$wp_customize->add_setting(
		'cairnwild_hero_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'cairnwild_hero_image',
			array(
				'label'     => __( 'Hero image', 'cairnwild' ),
				'section'   => 'cairnwild_home',
				'mime_type' => 'image',
			)
		)
	);
}
add_action( 'customize_register', 'cairnwild_customize_register' );
