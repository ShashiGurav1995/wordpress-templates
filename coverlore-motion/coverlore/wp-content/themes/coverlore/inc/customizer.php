<?php
/**
 * Customizer: Appearance → Customize → Coverlore store.
 *
 * @package Coverlore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Option defaults.
 *
 * @return array
 */
function coverlore_defaults() {
	return array(
		'announcement'    => __( 'Complimentary shipping over $45 · New here? Save 10% with code HELLO10', 'coverlore' ),
		'hero_eyebrow'    => __( 'Custom made, well carried', 'coverlore' ),
		'hero_title'      => __( 'Make your phone feel more you.', 'coverlore' ),
		'hero_text'       => __( 'Protective cases, clever add-ons and a little room for personality, made to fit your everyday.', 'coverlore' ),
		'free_ship'       => 45,
		'session_price'   => 25,
		'club_price'      => 12,
		'personal_fee'    => 6,
		'contact_email'   => 'hello@coverlore.example',
		'contact_phone'   => '+1 (555) 017-4410',
		'studio_address'  => __( 'Case Studio, 41 Foundry Lane, Portland, OR', 'coverlore' ),
		'home_meta'       => __( 'Custom phone cases and accessories for iPhone, Samsung Galaxy and Google Pixel: personalised, clear, slim and rugged cases, MagSafe wallets, straps and screen protectors, with free model swaps.', 'coverlore' ),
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
function coverlore_opt( $key ) {
	$defaults = coverlore_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'coverlore_' . $key, $default );
}

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function coverlore_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'coverlore_store',
		array(
			'title'    => __( 'Coverlore store', 'coverlore' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'announcement'   => array( __( 'Announcement bar (empty hides it)', 'coverlore' ), 'text', 'sanitize_text_field' ),
		'hero_eyebrow'   => array( __( 'Hero eyebrow', 'coverlore' ), 'text', 'sanitize_text_field' ),
		'hero_title'     => array( __( 'Hero headline', 'coverlore' ), 'text', 'sanitize_text_field' ),
		'hero_text'      => array( __( 'Hero text', 'coverlore' ), 'textarea', 'sanitize_textarea_field' ),
		'free_ship'      => array( __( 'Free-shipping threshold (store currency, 0 hides the bar)', 'coverlore' ), 'number', 'absint' ),
		'session_price'  => array( __( 'Studio print night price (per person)', 'coverlore' ), 'number', 'absint' ),
		'club_price'     => array( __( 'Upgrade Pass price', 'coverlore' ), 'number', 'absint' ),
		'personal_fee'   => array( __( 'Personalisation fee (initials or a name)', 'coverlore' ), 'number', 'absint' ),
		'contact_email'  => array( __( 'Contact email', 'coverlore' ), 'email', 'sanitize_email' ),
		'contact_phone'  => array( __( 'Contact phone', 'coverlore' ), 'text', 'sanitize_text_field' ),
		'studio_address' => array( __( 'Studio address', 'coverlore' ), 'text', 'sanitize_text_field' ),
		'home_meta'      => array( __( 'Home page meta description', 'coverlore' ), 'textarea', 'sanitize_textarea_field' ),
		'instagram'      => array( __( 'Instagram URL', 'coverlore' ), 'url', 'esc_url_raw' ),
		'youtube'        => array( __( 'YouTube URL', 'coverlore' ), 'url', 'esc_url_raw' ),
		'pinterest'      => array( __( 'Pinterest URL', 'coverlore' ), 'url', 'esc_url_raw' ),
	);

	$defaults = coverlore_defaults();
	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'coverlore_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $field[2],
			)
		);
		$wp_customize->add_control(
			'coverlore_' . $key,
			array(
				'label'   => $field[0],
				'section' => 'coverlore_store',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'coverlore_customize_register' );
