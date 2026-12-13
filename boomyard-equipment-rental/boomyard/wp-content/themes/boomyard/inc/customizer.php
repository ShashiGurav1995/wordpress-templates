<?php
/**
 * Customizer: announcement bar, home hero, footer text, social links and home description.
 *
 * @package Boomyard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default text for theme mods.
 *
 * @param string $key Mod.
 * @return string
 */
function boomyard_mod( $key ) {
	$defaults = array(
		'boomyard_announcement'    => __( 'Every payment is held until you confirm the instrument arrived as described.', 'boomyard' ),
		'boomyard_hero_title'      => __( 'Used instruments, ready for their next player', 'boomyard' ),
		'boomyard_hero_text'       => __( 'Buy from independent sellers near you. Play-test before you pay, rent for a week to be sure, and have a pro check it over.', 'boomyard' ),
		'boomyard_footer_text'     => __( 'Boomyard is a marketplace for pre-owned musical instruments. Sellers and pros are independent. Payments are held by Boomyard until each deal is done.', 'boomyard' ),
		'boomyard_home_description' => '',
		'boomyard_instagram'       => '',
		'boomyard_youtube'         => '',
		'boomyard_facebook'        => '',
	);
	return (string) get_theme_mod( $key, $defaults[ $key ] ?? '' );
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section(
			'boomyard',
			array(
				'title'    => __( 'Boomyard', 'boomyard' ),
				'priority' => 30,
			)
		);
		$fields = array(
			'boomyard_announcement'     => array( __( 'Announcement bar (leave empty to hide)', 'boomyard' ), 'text' ),
			'boomyard_hero_title'       => array( __( 'Home headline', 'boomyard' ), 'text' ),
			'boomyard_hero_text'        => array( __( 'Home intro', 'boomyard' ), 'textarea' ),
			'boomyard_home_description' => array( __( 'Home meta description', 'boomyard' ), 'textarea' ),
			'boomyard_footer_text'      => array( __( 'Footer text', 'boomyard' ), 'textarea' ),
			'boomyard_instagram'        => array( __( 'Instagram URL', 'boomyard' ), 'url' ),
			'boomyard_youtube'          => array( __( 'YouTube URL', 'boomyard' ), 'url' ),
			'boomyard_facebook'         => array( __( 'Facebook URL', 'boomyard' ), 'url' ),
		);
		foreach ( $fields as $id => $f ) {
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => boomyard_mod( $id ),
					'sanitize_callback' => 'url' === $f[1] ? 'esc_url_raw' : ( 'textarea' === $f[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
				)
			);
			$wp_customize->add_control(
				$id,
				array(
					'label'   => $f[0],
					'section' => 'boomyard',
					'type'    => $f[1],
				)
			);
		}
	}
);
