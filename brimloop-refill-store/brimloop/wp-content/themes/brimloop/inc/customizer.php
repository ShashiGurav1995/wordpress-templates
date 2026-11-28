<?php
/**
 * Customizer: Appearance → Customize → Brimloop store.
 *
 * @package Brimloop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Option defaults.
 *
 * @return array
 */
function brimloop_defaults() {
	return array(
		'announcement'    => __( 'Free plastic-free shipping over $40 · New here? Save 15% with code HELLO15', 'brimloop' ),
		'hero_eyebrow'    => __( 'The refill ritual, reimagined', 'brimloop' ),
		'hero_title'      => __( 'A happier home starts here.', 'brimloop' ),
		'hero_text'       => __( 'Plant-powered cleaning essentials in forever bottles. They work beautifully, look lovely on the counter and refill from tablets and pouches that ship plastic-free.', 'brimloop' ),
		'free_ship'       => 40,
		'session_price'   => 25,
		'club_price'      => 29,
		'contact_email'   => 'hello@brimloop.example',
		'contact_phone'   => '+1 (555) 017-4410',
		'studio_address'  => __( 'Refill Bar, 88 Market Row, Asheville, NC', 'brimloop' ),
		'home_meta'       => __( 'Refillable, plant-powered cleaning products: surface spray, dish soap, bathroom cleaner and laundry liquid in forever bottles, with refill tablets and pouches that ship plastic-free.', 'brimloop' ),
		'instagram'       => '',
		'youtube'         => '',
		'pinterest'       => '',
	);
}

/**
 * Get a theme option.
 *
 * @param string $key Option key.
 * @return mixed
 */
function brimloop_opt( $key ) {
	$defaults = brimloop_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'brimloop_' . $key, $default );
}

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function brimloop_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'brimloop_store',
		array(
			'title'    => __( 'Brimloop store', 'brimloop' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'announcement'   => array( __( 'Announcement bar (empty hides it)', 'brimloop' ), 'text', 'sanitize_text_field' ),
		'hero_eyebrow'   => array( __( 'Hero eyebrow', 'brimloop' ), 'text', 'sanitize_text_field' ),
		'hero_title'     => array( __( 'Hero headline', 'brimloop' ), 'text', 'sanitize_text_field' ),
		'hero_text'      => array( __( 'Hero text', 'brimloop' ), 'textarea', 'sanitize_textarea_field' ),
		'free_ship'      => array( __( 'Free-shipping threshold (store currency, 0 hides the bar)', 'brimloop' ), 'number', 'absint' ),
		'session_price'  => array( __( 'Refill bar workshop price', 'brimloop' ), 'number', 'absint' ),
		'club_price'     => array( __( 'Refill Club price per delivery', 'brimloop' ), 'number', 'absint' ),
		'contact_email'  => array( __( 'Contact email', 'brimloop' ), 'email', 'sanitize_email' ),
		'contact_phone'  => array( __( 'Contact phone', 'brimloop' ), 'text', 'sanitize_text_field' ),
		'studio_address' => array( __( 'Refill bar address', 'brimloop' ), 'text', 'sanitize_text_field' ),
		'home_meta'      => array( __( 'Home page meta description', 'brimloop' ), 'textarea', 'sanitize_textarea_field' ),
		'instagram'      => array( __( 'Instagram URL', 'brimloop' ), 'url', 'esc_url_raw' ),
		'youtube'        => array( __( 'YouTube URL', 'brimloop' ), 'url', 'esc_url_raw' ),
		'pinterest'      => array( __( 'Pinterest URL', 'brimloop' ), 'url', 'esc_url_raw' ),
	);

	$defaults = brimloop_defaults();
	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'brimloop_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $field[2],
			)
		);
		$wp_customize->add_control(
			'brimloop_' . $key,
			array(
				'label'   => $field[0],
				'section' => 'brimloop_store',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'brimloop_customize_register' );
