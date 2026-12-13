<?php
/**
 * Customizer options (Appearance → Customize → Seedlark).
 *
 * @package Seedlark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function seedlark_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'seedlark_home',
		array(
			'title'    => __( 'Seedlark storefront', 'seedlark' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'seedlark_announce'   => array( __( 'Announcement bar', 'seedlark' ), 'Free carbon-neutral shipping over $49 · <strong>Autoship & save 10%</strong> on soil, feed and seed-starting staples', 'textarea' ),
		'seedlark_hero_kicker'=> array( __( 'Hero eyebrow', 'seedlark' ), 'Certified organic · OMRI-listed · Peat-free', 'text' ),
		'seedlark_hero_title' => array( __( 'Hero heading (use <em> for accent)', 'seedlark' ), 'Grow more with <em>less</em> — organic supplies, chosen by growers.', 'textarea' ),
		'seedlark_hero_text'  => array( __( 'Hero text', 'seedlark' ), 'A short, trusted range of living soils, gentle feeds, heirloom seeds and tools that last. No synthetic shortcuts, no 400-item aisles — just what works in real gardens.', 'textarea' ),
		'seedlark_free_ship'  => array( __( 'Free shipping threshold ($)', 'seedlark' ), '49', 'text' ),
	);

	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $field[1],
				'sanitize_callback' => 'wp_kses_post',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field[0],
				'section' => 'seedlark_home',
				'type'    => $field[2],
			)
		);
	}
}
add_action( 'customize_register', 'seedlark_customize_register' );

/**
 * Get a storefront text option with its default.
 *
 * @param string $key Setting id.
 * @return string
 */
function seedlark_opt( $key ) {
	$defaults = array(
		'seedlark_announce'    => 'Free carbon-neutral shipping over $49 · <strong>Autoship & save 10%</strong> on soil, feed and seed-starting staples',
		'seedlark_hero_kicker' => 'Certified organic · OMRI-listed · Peat-free',
		'seedlark_hero_title'  => 'Grow more with <em>less</em> — organic supplies, chosen by growers.',
		'seedlark_hero_text'   => 'A short, trusted range of living soils, gentle feeds, heirloom seeds and tools that last. No synthetic shortcuts, no 400-item aisles — just what works in real gardens.',
		'seedlark_free_ship'   => '49',
	);
	return (string) get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}
