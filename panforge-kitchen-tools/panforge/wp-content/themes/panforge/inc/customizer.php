<?php
/**
 * Customizer: storefront copy and free-shipping threshold.
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Defaults.
 *
 * @return array
 */
function panforge_mod_defaults() {
	return array(
		'panforge_announce'     => __( 'Free shipping over $99 · Free knife sharpening for life · 60-day Forged-for-Life returns', 'panforge' ),
		'panforge_hero_eyebrow' => __( 'Specialty kitchen tools', 'panforge' ),
		'panforge_hero_title'   => __( 'Fewer, better tools. Kept sharp for life.', 'panforge' ),
		'panforge_hero_text'    => __( 'Hand-forged knives, carbon-steel and cast-iron pans, whetstones and the small prep tools cooks reach for daily — every one named by its maker and listed with its steel, weight and care. We sharpen every knife we sell, free, forever.', 'panforge' ),
		'panforge_free_ship'    => '99',
	);
}

/**
 * Theme mod with default.
 *
 * @param string $key Key.
 * @return string
 */
function panforge_mod( $key ) {
	$defaults = panforge_mod_defaults();
	return (string) get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function panforge_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'panforge_storefront',
		array(
			'title'    => __( 'Panforge storefront', 'panforge' ),
			'priority' => 30,
		)
	);
	$fields = array(
		'panforge_announce'     => array( __( 'Announcement bar', 'panforge' ), 'text', 'sanitize_text_field' ),
		'panforge_hero_eyebrow' => array( __( 'Hero eyebrow', 'panforge' ), 'text', 'sanitize_text_field' ),
		'panforge_hero_title'   => array( __( 'Hero title', 'panforge' ), 'text', 'sanitize_text_field' ),
		'panforge_hero_text'    => array( __( 'Hero text', 'panforge' ), 'textarea', 'sanitize_textarea_field' ),
		'panforge_free_ship'    => array( __( 'Free-shipping threshold (number, used in copy and the cart progress bar)', 'panforge' ), 'number', 'absint' ),
	);
	$defaults = panforge_mod_defaults();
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
				'section' => 'panforge_storefront',
				'type'    => $f[1],
			)
		);
	}
}
add_action( 'customize_register', 'panforge_customize_register' );
