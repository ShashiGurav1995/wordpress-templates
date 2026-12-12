<?php
/**
 * Customizer: home hero copy and footer note.
 *
 * @package Wyndwares
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Defaults.
 *
 * @return array<string,string>
 */
function wyndwares_mod_defaults() {
	$city = function_exists( 'wynd_city' ) ? wynd_city() : 'town';
	return array(
		/* translators: %s: city */
		'hero_title'  => sprintf( __( 'Handmade a few streets from you in %s', 'wyndwares' ), $city ),
		'hero_text'   => __( 'Buy from potters, woodturners, knitters and jewellers who live nearby. Collect from their workshop, or book a seat at their bench.', 'wyndwares' ),
		'footer_note' => __( 'Every maker on Wyndwares lives locally and is checked by a person before their shop opens.', 'wyndwares' ),
	);
}

/**
 * Read a theme mod with its default.
 *
 * @param string $key Key.
 * @return string
 */
function wyndwares_mod( $key ) {
	$d = wyndwares_mod_defaults();
	$v = get_theme_mod( 'wyndwares_' . $key, '' );
	return '' !== $v ? $v : ( isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section(
			'wyndwares_home',
			array(
				'title'    => __( 'Wyndwares home page', 'wyndwares' ),
				'priority' => 30,
			)
		);
		$fields = array(
			'hero_title'  => array( __( 'Hero headline', 'wyndwares' ), 'text' ),
			'hero_text'   => array( __( 'Hero text', 'wyndwares' ), 'textarea' ),
			'footer_note' => array( __( 'Footer note', 'wyndwares' ), 'textarea' ),
		);
		foreach ( $fields as $key => $f ) {
			$wp_customize->add_setting(
				'wyndwares_' . $key,
				array(
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
				)
			);
			$wp_customize->add_control(
				'wyndwares_' . $key,
				array(
					'label'       => $f[0],
					'section'     => 'wyndwares_home',
					'type'        => $f[1],
					'description' => __( 'Leave empty to use the default.', 'wyndwares' ),
				)
			);
		}
	}
);
