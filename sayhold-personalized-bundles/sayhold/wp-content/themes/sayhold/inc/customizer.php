<?php
/**
 * Customizer: announcement bar, home hero, shop intro and footer text.
 *
 * @package Sayhold
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Defaults for every theme option.
 *
 * @return array
 */
function sayhold_mod_defaults() {
	return array(
		'announcement'     => __( 'Free US shipping over $75 · Every piece is proofed before we make it', 'sayhold' ),
		'hero_eyebrow'     => __( 'Personalised gifts that play your voice', 'sayhold' ),
		'hero_title'       => __( 'Something to hold that says something.', 'sayhold' ),
		'hero_text'        => __( 'A walnut board, a ceramic dish or a linen album, made by a small studio and engraved for them. Tap it with a phone and it plays your video, voice note or playlist. Hosted for life, re-recordable any time.', 'sayhold' ),
		'hero_cta'         => __( 'Find their gift', 'sayhold' ),
		'shop_intro'       => __( 'Every piece comes in two halves: something to hold, made by one of our six partner studios, and a Say page its tap tag opens. Filter by occasion, Say format, price or how soon you need it.', 'sayhold' ),
		'footer_text'      => __( 'Personalised keepsakes with a video message, voice note or playlist inside. Made by independent studios, proofed before making, hosted for life.', 'sayhold' ),
		'contact_email'    => 'hello@sayhold.example',
		'instagram'        => '',
		'pinterest'        => '',
		'show_quiz'        => 1,
	);
}

/**
 * A theme option with its default.
 *
 * @param string $key Key.
 * @return mixed
 */
function sayhold_mod( $key ) {
	$d = sayhold_mod_defaults();
	return get_theme_mod( 'sayhold_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section(
			'sayhold_theme',
			array(
				'title'    => __( 'Sayhold', 'sayhold' ),
				'priority' => 30,
			)
		);
		$fields = array(
			'announcement'  => array( __( 'Announcement bar (empty to hide)', 'sayhold' ), 'text' ),
			'hero_eyebrow'  => array( __( 'Home hero: small line', 'sayhold' ), 'text' ),
			'hero_title'    => array( __( 'Home hero: headline', 'sayhold' ), 'text' ),
			'hero_text'     => array( __( 'Home hero: text', 'sayhold' ), 'textarea' ),
			'hero_cta'      => array( __( 'Home hero: button', 'sayhold' ), 'text' ),
			'shop_intro'    => array( __( 'Shop intro', 'sayhold' ), 'textarea' ),
			'footer_text'   => array( __( 'Footer text', 'sayhold' ), 'textarea' ),
			'contact_email' => array( __( 'Contact email', 'sayhold' ), 'email' ),
			'instagram'     => array( __( 'Instagram URL', 'sayhold' ), 'url' ),
			'pinterest'     => array( __( 'Pinterest URL', 'sayhold' ), 'url' ),
			'show_quiz'     => array( __( 'Show the gift finder on the home page', 'sayhold' ), 'checkbox' ),
		);
		$defaults = sayhold_mod_defaults();
		foreach ( $fields as $key => $f ) {
			$sanitize = 'sanitize_text_field';
			if ( 'textarea' === $f[1] ) {
				$sanitize = 'sanitize_textarea_field';
			} elseif ( 'url' === $f[1] ) {
				$sanitize = 'esc_url_raw';
			} elseif ( 'email' === $f[1] ) {
				$sanitize = 'sanitize_email';
			} elseif ( 'checkbox' === $f[1] ) {
				$sanitize = 'absint';
			}
			$wp_customize->add_setting(
				'sayhold_' . $key,
				array(
					'default'           => $defaults[ $key ],
					'sanitize_callback' => $sanitize,
				)
			);
			$wp_customize->add_control(
				'sayhold_' . $key,
				array(
					'label'   => $f[0],
					'section' => 'sayhold_theme',
					'type'    => $f[1],
				)
			);
		}
	}
);
