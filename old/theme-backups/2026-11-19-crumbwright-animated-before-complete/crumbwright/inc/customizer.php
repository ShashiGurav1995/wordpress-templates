<?php
/**
 * Customizer: storefront copy and free-shipping threshold.
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Defaults.
 *
 * @return array
 */
function crumbwright_mod_defaults() {
	return array(
		'crumbwright_announce'     => __( 'Free shipping over $59 · Chocolate ships with a cold pack all summer', 'crumbwright' ),
		'crumbwright_hero_eyebrow' => __( 'Specialty baking pantry', 'crumbwright' ),
		'crumbwright_hero_title'   => __( 'The ingredients pastry chefs hoard, in home-baker sizes.', 'crumbwright' ),
		'crumbwright_hero_text'    => __( 'Stone-milled flours, single-origin couverture, Grade A vanilla and the pastry-kitchen essentials you can’t find at the supermarket — each listed with its origin, key spec and price per 100 g.', 'crumbwright' ),
		'crumbwright_free_ship'    => '59',
	);
}

/**
 * Theme mod with default.
 *
 * @param string $key Key.
 * @return string
 */
function crumbwright_mod( $key ) {
	$defaults = crumbwright_mod_defaults();
	return (string) get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function crumbwright_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'crumbwright_storefront',
		array(
			'title'    => __( 'Crumbwright storefront', 'crumbwright' ),
			'priority' => 30,
		)
	);
	$fields = array(
		'crumbwright_announce'     => array( __( 'Announcement bar', 'crumbwright' ), 'text', 'sanitize_text_field' ),
		'crumbwright_hero_eyebrow' => array( __( 'Hero eyebrow', 'crumbwright' ), 'text', 'sanitize_text_field' ),
		'crumbwright_hero_title'   => array( __( 'Hero title', 'crumbwright' ), 'text', 'sanitize_text_field' ),
		'crumbwright_hero_text'    => array( __( 'Hero text', 'crumbwright' ), 'textarea', 'sanitize_textarea_field' ),
		'crumbwright_free_ship'    => array( __( 'Free-shipping threshold (number, used in copy and the cart progress bar)', 'crumbwright' ), 'number', 'absint' ),
	);
	$defaults = crumbwright_mod_defaults();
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
				'section' => 'crumbwright_storefront',
				'type'    => $f[1],
			)
		);
	}
}
add_action( 'customize_register', 'crumbwright_customize_register' );
