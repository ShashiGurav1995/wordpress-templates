<?php
/**
 * Customizer: Appearance → Customize → Fettlebox store.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Defaults.
 *
 * @return array
 */
function fettlebox_defaults() {
	return array(
		'announcement' => __( 'Free shipping over $49 · Order by 3pm, ships today · 365-day returns', 'fettlebox' ),
		'hero_eyebrow' => __( 'DIY repair parts, matched by model number', 'fettlebox' ),
		'hero_title'   => __( 'Fix it yourself. With the exact part.', 'fettlebox' ),
		'hero_text'    => __( 'Type the model number from your washer, fridge, oven or vacuum. We show only the parts that fit, with a step-by-step guide and a real person on video if you get stuck.', 'fettlebox' ),
		'free_ship'    => 49,
		'cutoff'       => __( '3pm', 'fettlebox' ),
		'phone'        => '(555) 014-2290',
		'email'        => 'help@example.com',
		'hours'        => __( 'Mon–Sat, 8am–7pm', 'fettlebox' ),
		'fund_note'    => __( 'We set aside part of every order for community repair cafés. Template copy: replace with your real commitment.', 'fettlebox' ),
		'home_meta'    => __( 'DIY appliance repair parts matched to your model number: washer, dryer, dishwasher, fridge, oven, vacuum and plumbing parts with install guides, fit guarantee and free repair help.', 'fettlebox' ),
		'instagram'    => '',
		'youtube'      => '',
		'facebook'     => '',
	);
}

/**
 * Option getter.
 *
 * @param string $key Key.
 * @return mixed
 */
function fettlebox_opt( $key ) {
	$d = fettlebox_defaults();
	return get_theme_mod( 'fettlebox_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function fettlebox_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'fettlebox_store',
		array(
			'title'    => __( 'Fettlebox store', 'fettlebox' ),
			'priority' => 30,
		)
	);
	$fields = array(
		'announcement' => array( __( 'Announcement bar (empty to hide)', 'fettlebox' ), 'text' ),
		'hero_eyebrow' => array( __( 'Home: hero eyebrow', 'fettlebox' ), 'text' ),
		'hero_title'   => array( __( 'Home: hero title', 'fettlebox' ), 'text' ),
		'hero_text'    => array( __( 'Home: hero text', 'fettlebox' ), 'textarea' ),
		'free_ship'    => array( __( 'Free-shipping threshold (progress bar and demo shipping)', 'fettlebox' ), 'number' ),
		'cutoff'       => array( __( 'Same-day dispatch cut-off', 'fettlebox' ), 'text' ),
		'phone'        => array( __( 'Help phone', 'fettlebox' ), 'text' ),
		'email'        => array( __( 'Help email', 'fettlebox' ), 'email' ),
		'hours'        => array( __( 'Help hours', 'fettlebox' ), 'text' ),
		'fund_note'    => array( __( 'Footer: community note', 'fettlebox' ), 'textarea' ),
		'home_meta'    => array( __( 'Home page meta description', 'fettlebox' ), 'textarea' ),
		'instagram'    => array( __( 'Instagram URL', 'fettlebox' ), 'url' ),
		'youtube'      => array( __( 'YouTube URL', 'fettlebox' ), 'url' ),
		'facebook'     => array( __( 'Facebook URL', 'fettlebox' ), 'url' ),
	);
	$d      = fettlebox_defaults();
	foreach ( $fields as $key => $f ) {
		switch ( $f[1] ) {
			case 'number':
				$san = 'absint';
				break;
			case 'url':
				$san = 'esc_url_raw';
				break;
			case 'email':
				$san = 'sanitize_email';
				break;
			case 'textarea':
				$san = 'sanitize_textarea_field';
				break;
			default:
				$san = 'sanitize_text_field';
		}
		$wp_customize->add_setting(
			'fettlebox_' . $key,
			array(
				'default'           => $d[ $key ],
				'sanitize_callback' => $san,
			)
		);
		$wp_customize->add_control(
			'fettlebox_' . $key,
			array(
				'label'   => $f[0],
				'section' => 'fettlebox_store',
				'type'    => $f[1],
			)
		);
	}
}
add_action( 'customize_register', 'fettlebox_customize_register' );
