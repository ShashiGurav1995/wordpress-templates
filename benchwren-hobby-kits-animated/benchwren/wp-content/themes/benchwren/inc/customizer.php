<?php
/**
 * Customizer: Appearance → Customize → Benchwren store.
 *
 * @package Benchwren
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Option defaults.
 *
 * @return array
 */
function benchwren_defaults() {
	return array(
		'brand_word'      => 'Benchwren',
		'brand_tagline'   => __( 'Hobby kits · made to be finished', 'benchwren' ),
		'announcement'    => __( 'Free shipping over $75 · Missing a part? We send it free, for life.', 'benchwren' ),
		'hero_eyebrow'    => __( 'Premium hobby kits from independent studios', 'benchwren' ),
		'hero_title'      => __( 'Kits worth clearing the weekend for.', 'benchwren' ),
		'hero_text'       => __( 'Every Benchwren kit arrives with numbered parts, the right tools and a free live build-along, so the only thing you need to bring is an evening and a cup of tea.', 'benchwren' ),
		'free_ship'       => 75,
		'session_price'   => 35,
		'club_price'      => 49,
		'contact_email'   => 'hello@benchwren.example',
		'contact_phone'   => '+1 (555) 014-2290',
		'studio_address'  => __( '214 Workshop Lane, Portland, OR', 'benchwren' ),
		'home_meta'       => __( 'Premium hobby kits for adults: mechanical wood models, ship models, miniature painting, embroidery, leathercraft and terrariums. Numbered parts, free build-along sessions and a lifetime missing-parts promise.', 'benchwren' ),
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
function benchwren_opt( $key ) {
	$defaults = benchwren_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'benchwren_' . $key, $default );
}

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function benchwren_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'benchwren_store',
		array(
			'title'    => __( 'Benchwren store', 'benchwren' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'brand_word'     => array( __( 'Logo wordmark (shown next to the wren)', 'benchwren' ), 'text', 'sanitize_text_field' ),
		'brand_tagline'  => array( __( 'Logo tagline (empty hides it)', 'benchwren' ), 'text', 'sanitize_text_field' ),
		'announcement'   => array( __( 'Announcement bar (empty hides it)', 'benchwren' ), 'text', 'sanitize_text_field' ),
		'hero_eyebrow'   => array( __( 'Hero eyebrow', 'benchwren' ), 'text', 'sanitize_text_field' ),
		'hero_title'     => array( __( 'Hero headline', 'benchwren' ), 'text', 'sanitize_text_field' ),
		'hero_text'      => array( __( 'Hero text', 'benchwren' ), 'textarea', 'sanitize_textarea_field' ),
		'free_ship'      => array( __( 'Free-shipping threshold (store currency, 0 hides the bar)', 'benchwren' ), 'number', 'absint' ),
		'session_price'  => array( __( 'In-studio bench night price', 'benchwren' ), 'number', 'absint' ),
		'club_price'     => array( __( 'Bench Club monthly price', 'benchwren' ), 'number', 'absint' ),
		'contact_email'  => array( __( 'Contact email', 'benchwren' ), 'email', 'sanitize_email' ),
		'contact_phone'  => array( __( 'Contact phone', 'benchwren' ), 'text', 'sanitize_text_field' ),
		'studio_address' => array( __( 'Studio address', 'benchwren' ), 'text', 'sanitize_text_field' ),
		'home_meta'      => array( __( 'Home page meta description', 'benchwren' ), 'textarea', 'sanitize_textarea_field' ),
		'instagram'      => array( __( 'Instagram URL', 'benchwren' ), 'url', 'esc_url_raw' ),
		'youtube'        => array( __( 'YouTube URL', 'benchwren' ), 'url', 'esc_url_raw' ),
		'pinterest'      => array( __( 'Pinterest URL', 'benchwren' ), 'url', 'esc_url_raw' ),
	);

	$defaults = benchwren_defaults();
	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'benchwren_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $field[2],
			)
		);
		$wp_customize->add_control(
			'benchwren_' . $key,
			array(
				'label'   => $field[0],
				'section' => 'benchwren_store',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'benchwren_customize_register' );
