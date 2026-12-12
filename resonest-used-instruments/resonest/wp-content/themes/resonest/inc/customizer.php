<?php
/**
 * Customizer: announcement bar, home hero, footer text, social links and home description.
 *
 * @package Resonest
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
function resonest_mod( $key ) {
	$defaults = array(
		'resonest_announcement'    => __( 'Every payment is held until you confirm the instrument arrived as described.', 'resonest' ),
		'resonest_hero_title'      => __( 'Used instruments, ready for their next player', 'resonest' ),
		'resonest_hero_text'       => __( 'Buy from independent sellers near you. Play-test before you pay, rent for a week to be sure, and have a pro check it over.', 'resonest' ),
		'resonest_footer_text'     => __( 'Resonest is a marketplace for pre-owned musical instruments. Sellers and pros are independent. Payments are held by Resonest until each deal is done.', 'resonest' ),
		'resonest_home_description' => '',
		'resonest_instagram'       => '',
		'resonest_youtube'         => '',
		'resonest_facebook'        => '',
	);
	return (string) get_theme_mod( $key, $defaults[ $key ] ?? '' );
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section(
			'resonest',
			array(
				'title'    => __( 'Resonest', 'resonest' ),
				'priority' => 30,
			)
		);
		$fields = array(
			'resonest_announcement'     => array( __( 'Announcement bar (leave empty to hide)', 'resonest' ), 'text' ),
			'resonest_hero_title'       => array( __( 'Home headline', 'resonest' ), 'text' ),
			'resonest_hero_text'        => array( __( 'Home intro', 'resonest' ), 'textarea' ),
			'resonest_home_description' => array( __( 'Home meta description', 'resonest' ), 'textarea' ),
			'resonest_footer_text'      => array( __( 'Footer text', 'resonest' ), 'textarea' ),
			'resonest_instagram'        => array( __( 'Instagram URL', 'resonest' ), 'url' ),
			'resonest_youtube'          => array( __( 'YouTube URL', 'resonest' ), 'url' ),
			'resonest_facebook'         => array( __( 'Facebook URL', 'resonest' ), 'url' ),
		);
		foreach ( $fields as $id => $f ) {
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => resonest_mod( $id ),
					'sanitize_callback' => 'url' === $f[1] ? 'esc_url_raw' : ( 'textarea' === $f[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
				)
			);
			$wp_customize->add_control(
				$id,
				array(
					'label'   => $f[0],
					'section' => 'resonest',
					'type'    => $f[1],
				)
			);
		}
	}
);
