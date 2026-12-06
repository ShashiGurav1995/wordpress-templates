<?php
/**
 * Customizer: storefront copy and free-shipping threshold.
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Defaults.
 *
 * @return array
 */
function weftmark_mod_defaults() {
	return array(
		'weftmark_announce'     => __( 'Free shipping over ₹2,999 · Free Home Try-On in 9 cities · 15-day Fair Fit exchanges', 'weftmark' ),
		'weftmark_hero_eyebrow' => __( 'Curated regional fashion', 'weftmark' ),
		'weftmark_hero_title'   => __( 'Clothes with a place of origin.', 'weftmark' ),
		'weftmark_hero_text'    => __( 'Ajrakh from Kutch, ikat from Pochampally, chikan from Lucknow and Kolhapuris from Kolhapur — a short, curated edit from 11 artisan collectives in 10 regions. Every piece names its maker, its hand-work days and the share of the price they receive.', 'weftmark' ),
		'weftmark_free_ship'    => '2999',
		'weftmark_phone'        => '+91 80 4718 2290',
		'weftmark_hours'        => __( 'Studio open Tue–Sun, 11 am – 8 pm', 'weftmark' ),
	);
}

/**
 * Theme mod with default.
 *
 * @param string $key Key.
 * @return string
 */
function weftmark_mod( $key ) {
	$defaults = weftmark_mod_defaults();
	return (string) get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Formatted free-shipping threshold, e.g. ₹2,999.
 *
 * @return string
 */
function weftmark_free_ship_label() {
	$amount = (float) weftmark_mod( 'weftmark_free_ship' );
	if ( function_exists( 'wc_price' ) ) {
		return html_entity_decode( wp_strip_all_tags( wc_price( $amount, array( 'decimals' => 0 ) ) ), ENT_QUOTES, 'UTF-8' );
	}
	return '₹' . number_format_i18n( $amount );
}

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function weftmark_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'weftmark_storefront',
		array(
			'title'    => __( 'Weftmark storefront', 'weftmark' ),
			'priority' => 30,
		)
	);
	$fields   = array(
		'weftmark_announce'     => array( __( 'Announcement bar', 'weftmark' ), 'text', 'sanitize_text_field' ),
		'weftmark_hero_eyebrow' => array( __( 'Hero eyebrow', 'weftmark' ), 'text', 'sanitize_text_field' ),
		'weftmark_hero_title'   => array( __( 'Hero title', 'weftmark' ), 'text', 'sanitize_text_field' ),
		'weftmark_hero_text'    => array( __( 'Hero text', 'weftmark' ), 'textarea', 'sanitize_textarea_field' ),
		'weftmark_free_ship'    => array( __( 'Free-shipping threshold (number, used in copy, the cart progress bar and the India shipping zone)', 'weftmark' ), 'number', 'absint' ),
		'weftmark_phone'        => array( __( 'Studio phone', 'weftmark' ), 'text', 'sanitize_text_field' ),
		'weftmark_hours'        => array( __( 'Studio hours', 'weftmark' ), 'text', 'sanitize_text_field' ),
	);
	$defaults = weftmark_mod_defaults();
	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $defaults[ $id ],
				'sanitize_callback' => $f[2],
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $f[0],
				'section' => 'weftmark_storefront',
				'type'    => $f[1],
			)
		);
	}
}
add_action( 'customize_register', 'weftmark_customize_register' );
