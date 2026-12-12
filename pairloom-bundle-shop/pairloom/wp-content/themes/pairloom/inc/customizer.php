<?php
/**
 * Customizer: announcement bar, home hero, contact and social links.
 *
 * @package Pairloom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Defaults.
 *
 * @param string $key Setting.
 * @return string
 */
function pairloom_default( $key ) {
	$defaults = array(
		'announcement'  => __( 'Free proof on every Pair · Free US shipping over $75 · New here? FIRSTPAIR takes 10% off', 'pairloom' ),
		'hero_eyebrow'  => __( 'Personalised digital-physical gifts', 'pairloom' ),
		'hero_title'    => __( 'One gift to hold. <em>One to play.</em>', 'pairloom' ),
		'hero_text'     => __( 'Every Pair is a keepsake printed, bound or engraved for one person, paired with a film, voice note or playlist that brings it to life. You see a free proof before we make a thing.', 'pairloom' ),
		'footer_blurb'  => __( 'Personalised Pairs made in small batches in Portland: one half to hold, one half to play. Plastic-free packaging, files you keep forever.', 'pairloom' ),
		'email'         => 'hello@pairloom.example',
		'phone'         => '(503) 555-0142',
		'instagram'     => '',
		'pinterest'     => '',
		'tiktok'        => '',
		'shop_intro'    => __( 'Personalised digital-physical bundles: a keepsake to hold, a digital half to play. Filter by occasion, who it is for, or the kind of digital half.', 'pairloom' ),
	);
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Get a theme mod with its default.
 *
 * @param string $key Key without prefix.
 * @return string
 */
function pairloom_mod( $key ) {
	return (string) get_theme_mod( 'pairloom_' . $key, pairloom_default( $key ) );
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_panel(
			'pairloom',
			array(
				'title'    => __( 'Pairloom', 'pairloom' ),
				'priority' => 30,
			)
		);
		$sections = array(
			'pairloom_header' => array(
				__( 'Announcement bar', 'pairloom' ),
				array( 'announcement' => array( __( 'Announcement text (empty hides the bar)', 'pairloom' ), 'text' ) ),
			),
			'pairloom_home'   => array(
				__( 'Home hero', 'pairloom' ),
				array(
					'hero_eyebrow' => array( __( 'Eyebrow', 'pairloom' ), 'text' ),
					'hero_title'   => array( __( 'Title (wrap words in <em> for the italic accent)', 'pairloom' ), 'text' ),
					'hero_text'    => array( __( 'Text', 'pairloom' ), 'textarea' ),
				),
			),
			'pairloom_shop'   => array(
				__( 'Shop', 'pairloom' ),
				array( 'shop_intro' => array( __( 'Shop intro', 'pairloom' ), 'textarea' ) ),
			),
			'pairloom_footer' => array(
				__( 'Contact and social', 'pairloom' ),
				array(
					'footer_blurb' => array( __( 'Footer blurb', 'pairloom' ), 'textarea' ),
					'email'        => array( __( 'Email', 'pairloom' ), 'email' ),
					'phone'        => array( __( 'Phone', 'pairloom' ), 'text' ),
					'instagram'    => array( __( 'Instagram URL', 'pairloom' ), 'url' ),
					'pinterest'    => array( __( 'Pinterest URL', 'pairloom' ), 'url' ),
					'tiktok'       => array( __( 'TikTok URL', 'pairloom' ), 'url' ),
				),
			),
		);
		foreach ( $sections as $section => $def ) {
			$wp_customize->add_section(
				$section,
				array(
					'title' => $def[0],
					'panel' => 'pairloom',
				)
			);
			foreach ( $def[1] as $key => $field ) {
				$sanitize = 'url' === $field[1] ? 'esc_url_raw' : ( 'email' === $field[1] ? 'sanitize_email' : ( 'hero_title' === $key ? 'pairloom_sanitize_em' : ( 'textarea' === $field[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ) ) );
				$wp_customize->add_setting(
					'pairloom_' . $key,
					array(
						'default'           => pairloom_default( $key ),
						'sanitize_callback' => $sanitize,
					)
				);
				$wp_customize->add_control(
					'pairloom_' . $key,
					array(
						'label'   => $field[0],
						'section' => $section,
						'type'    => $field[1],
					)
				);
			}
		}
		$wp_customize->add_setting(
			'pairloom_hero_image',
			array(
				'default'           => '',
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'pairloom_hero_image',
				array(
					'label'     => __( 'Hero image', 'pairloom' ),
					'section'   => 'pairloom_home',
					'mime_type' => 'image',
				)
			)
		);
	}
);

/**
 * Allow only <em> in the hero title.
 *
 * @param string $value Value.
 * @return string
 */
function pairloom_sanitize_em( $value ) {
	return wp_kses( $value, array( 'em' => array() ) );
}
