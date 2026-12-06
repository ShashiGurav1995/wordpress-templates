<?php
/**
 * Customizer: Appearance → Customize → Quillbyte store.
 *
 * @package Quillbyte
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Option defaults.
 *
 * @return array
 */
function quillbyte_defaults() {
	return array(
		'announcement'   => __( 'Free tracked delivery over $60. Every physical keepsake comes with a free proof.', 'quillbyte' ),
		'hero_title'     => __( 'Personalised gifts that arrive in the post and play on their phone.', 'quillbyte' ),
		'hero_text'      => __( 'Every Quillbyte bundle has two halves: a keepsake you hold, printed or engraved by an independent studio, and a digital half you play, from a recorded message to an animated star map.', 'quillbyte' ),
		'free_ship'      => 60,
		'wrap_fee'       => 6,
		'voice_price'    => 25,
		'contact_email'  => 'studio@quillbyte.example',
		'contact_phone'  => '+1 (555) 014-7730',
		'studio_address' => __( 'Quillbyte Studio, 4 Paperworks Lane, Portland, OR', 'quillbyte' ),
		'home_meta'      => __( 'Personalised gift bundles with a physical keepsake and a digital half: voice message prints, star maps, name storybooks and engraved memory boxes. Free proofs, schedule the digital gift for the day.', 'quillbyte' ),
		'instagram'      => '',
		'pinterest'      => '',
		'tiktok'         => '',
	);
}

/**
 * Get a theme option.
 *
 * @param string $key Option key.
 * @return mixed
 */
function quillbyte_opt( $key ) {
	$defaults = quillbyte_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'quillbyte_' . $key, $default );
}

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function quillbyte_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'quillbyte_store',
		array(
			'title'    => __( 'Quillbyte store', 'quillbyte' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'announcement'   => array( __( 'Announcement bar (empty hides it)', 'quillbyte' ), 'text', 'sanitize_text_field' ),
		'hero_title'     => array( __( 'Hero headline', 'quillbyte' ), 'text', 'sanitize_text_field' ),
		'hero_text'      => array( __( 'Hero text', 'quillbyte' ), 'textarea', 'sanitize_textarea_field' ),
		'free_ship'      => array( __( 'Free-shipping threshold (store currency, 0 hides the bar)', 'quillbyte' ), 'number', 'absint' ),
		'wrap_fee'       => array( __( 'Gift wrap price (0 makes it free)', 'quillbyte' ), 'number', 'absint' ),
		'voice_price'    => array( __( 'Design Studio: voice recording session price', 'quillbyte' ), 'number', 'absint' ),
		'contact_email'  => array( __( 'Contact email', 'quillbyte' ), 'email', 'sanitize_email' ),
		'contact_phone'  => array( __( 'Contact phone', 'quillbyte' ), 'text', 'sanitize_text_field' ),
		'studio_address' => array( __( 'Studio address', 'quillbyte' ), 'text', 'sanitize_text_field' ),
		'home_meta'      => array( __( 'Home page meta description', 'quillbyte' ), 'textarea', 'sanitize_textarea_field' ),
		'instagram'      => array( __( 'Instagram URL', 'quillbyte' ), 'url', 'esc_url_raw' ),
		'pinterest'      => array( __( 'Pinterest URL', 'quillbyte' ), 'url', 'esc_url_raw' ),
		'tiktok'         => array( __( 'TikTok URL', 'quillbyte' ), 'url', 'esc_url_raw' ),
	);

	$defaults = quillbyte_defaults();
	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'quillbyte_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $field[2],
			)
		);
		$wp_customize->add_control(
			'quillbyte_' . $key,
			array(
				'label'   => $field[0],
				'section' => 'quillbyte_store',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'quillbyte_customize_register' );
