<?php
/**
 * Customizer: Appearance → Customize → Fretkeep store.
 *
 * @package Fretkeep
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Option defaults.
 *
 * @return array
 */
function fretkeep_defaults() {
	return array(
		'announcement'    => __( 'Free tracked shipping over $39. Restring Club members save 10% on every set.', 'fretkeep' ),
		'hero_title'      => __( 'Strings, picks and the small parts that keep you playing.', 'fretkeep' ),
		'hero_text'       => __( 'A short, well-chosen range for guitar, bass and ukulele, with reorder reminders for your strings and a real setup bench behind the shop.', 'fretkeep' ),
		'free_ship'       => 39,
		'restring_price'  => 20,
		'setup_price'     => 65,
		'club_discount'   => 10,
		'personal_fee'    => 5,
		'contact_email'   => 'bench@fretkeep.example',
		'contact_phone'   => '+1 (555) 014-2290',
		'studio_address'  => __( 'The Setup Bench, 18 Linden Yard, Nashville, TN', 'fretkeep' ),
		'home_meta'       => __( 'Musician accessories for guitar, bass and ukulele: strings in every gauge, picks, capos, straps, tuners, cables and setup tools, plus guitar setups and a Restring Club that saves 10%.', 'fretkeep' ),
		'instagram'       => '',
		'youtube'         => '',
		'tiktok'          => '',
	);
}

/**
 * Get a theme option.
 *
 * @param string $key Option key.
 * @return mixed
 */
function fretkeep_opt( $key ) {
	$defaults = fretkeep_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'fretkeep_' . $key, $default );
}

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function fretkeep_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'fretkeep_store',
		array(
			'title'    => __( 'Fretkeep store', 'fretkeep' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'announcement'   => array( __( 'Announcement bar (empty hides it)', 'fretkeep' ), 'text', 'sanitize_text_field' ),
		'hero_title'     => array( __( 'Hero headline', 'fretkeep' ), 'text', 'sanitize_text_field' ),
		'hero_text'      => array( __( 'Hero text', 'fretkeep' ), 'textarea', 'sanitize_textarea_field' ),
		'free_ship'      => array( __( 'Free-shipping threshold (store currency, 0 hides the bar)', 'fretkeep' ), 'number', 'absint' ),
		'restring_price' => array( __( 'Setup Bench: restring and clean (per instrument, strings extra)', 'fretkeep' ), 'number', 'absint' ),
		'setup_price'    => array( __( 'Setup Bench: full setup (per instrument)', 'fretkeep' ), 'number', 'absint' ),
		'club_discount'  => array( __( 'Restring Club discount (%)', 'fretkeep' ), 'number', 'absint' ),
		'personal_fee'   => array( __( 'Engraving fee (initials or a short name)', 'fretkeep' ), 'number', 'absint' ),
		'contact_email'  => array( __( 'Contact email', 'fretkeep' ), 'email', 'sanitize_email' ),
		'contact_phone'  => array( __( 'Contact phone', 'fretkeep' ), 'text', 'sanitize_text_field' ),
		'studio_address' => array( __( 'Setup Bench address', 'fretkeep' ), 'text', 'sanitize_text_field' ),
		'home_meta'      => array( __( 'Home page meta description', 'fretkeep' ), 'textarea', 'sanitize_textarea_field' ),
		'instagram'      => array( __( 'Instagram URL', 'fretkeep' ), 'url', 'esc_url_raw' ),
		'youtube'        => array( __( 'YouTube URL', 'fretkeep' ), 'url', 'esc_url_raw' ),
		'tiktok'         => array( __( 'TikTok URL', 'fretkeep' ), 'url', 'esc_url_raw' ),
	);

	$defaults = fretkeep_defaults();
	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'fretkeep_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $field[2],
			)
		);
		$wp_customize->add_control(
			'fretkeep_' . $key,
			array(
				'label'   => $field[0],
				'section' => 'fretkeep_store',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'fretkeep_customize_register' );
