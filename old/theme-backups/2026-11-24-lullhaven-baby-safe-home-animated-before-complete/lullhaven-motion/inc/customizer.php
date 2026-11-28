<?php
/**
 * Customizer: Appearance → Customize → Lullhaven.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default theme mod values.
 *
 * @return array
 */
function lullhaven_defaults() {
	return array(
		'lh_announcement'         => __( 'Free shipping over $75 · 60-day returns · Every product safety-checked', 'lullhaven-motion' ),
		'lh_free_ship_threshold'  => 75,
		'lh_support_text'         => __( 'Real humans, 7 days a week', 'lullhaven-motion' ),
		'lh_support_email'        => '',
		'lh_hero_eyebrow'         => __( 'Baby-safe home essentials', 'lullhaven-motion' ),
		'lh_hero_title'           => __( 'Safety-checked before it touches tiny hands.', 'lullhaven-motion' ),
		'lh_hero_text'            => __( 'A small, carefully chosen range of nursery, feeding, bath and play essentials — each with a safety passport that shows exactly what it’s made of and what it’s tested to.', 'lullhaven-motion' ),
		'lh_hero_cta'             => __( 'Shop safe essentials', 'lullhaven-motion' ),
		'lh_hero_image'           => lullhaven_unsplash( '1566004100631-35d015d6a491', 1400, 1400 ),
		'lh_consult_title'        => __( 'Not sure what’s safe? Ask us on a free 20-minute call.', 'lullhaven-motion' ),
		'lh_consult_text'         => __( 'Walk us through your nursery on video. A Lullhaven safety specialist checks your sleep setup and babyproofing, then emails you a personal shortlist — no sales pitch.', 'lullhaven-motion' ),
		'lh_consult_image'        => lullhaven_unsplash( '1530047625168-4b29bfbbe1fc', 1200, 900 ),
		'lh_footer_about'         => __( 'Lullhaven is a small shop for baby-safe home goods. We check every product against recognised safety standards and publish what we find.', 'lullhaven-motion' ),
		'lh_load_fonts'           => true,
		'lh_seo_home_description' => __( 'Shop baby-safe, non-toxic home essentials — organic crib sheets, GREENGUARD Gold mattresses, PVC-free play mats and fragrance-free bath care. Every product safety-checked.', 'lullhaven-motion' ),
	);
}

/**
 * Get a theme mod with our default.
 *
 * @param string $key Key.
 * @return mixed
 */
function lullhaven_mod( $key ) {
	$defaults = lullhaven_defaults();
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function lullhaven_customize_register( $wp_customize ) {
	$defaults = lullhaven_defaults();

	$wp_customize->add_panel(
		'lullhaven',
		array(
			'title'    => __( 'Lullhaven', 'lullhaven-motion' ),
			'priority' => 25,
		)
	);

	$sections = array(
		'lh_store'   => __( 'Store bar & support', 'lullhaven-motion' ),
		'lh_home'    => __( 'Homepage hero', 'lullhaven-motion' ),
		'lh_consult' => __( 'Safety consult banner', 'lullhaven-motion' ),
		'lh_footer'  => __( 'Footer, fonts & SEO', 'lullhaven-motion' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title' => $title,
				'panel' => 'lullhaven',
			)
		);
	}

	$fields = array(
		'lh_announcement'         => array( 'lh_store', __( 'Announcement bar text', 'lullhaven-motion' ), 'text', 'sanitize_text_field' ),
		'lh_free_ship_threshold'  => array( 'lh_store', __( 'Free-shipping threshold for the progress bar (0 hides it). Match your WooCommerce Free shipping method.', 'lullhaven-motion' ), 'number', 'absint' ),
		'lh_support_text'         => array( 'lh_store', __( 'Support promise (header)', 'lullhaven-motion' ), 'text', 'sanitize_text_field' ),
		'lh_support_email'        => array( 'lh_store', __( 'Support email', 'lullhaven-motion' ), 'email', 'sanitize_email' ),
		'lh_hero_eyebrow'         => array( 'lh_home', __( 'Eyebrow', 'lullhaven-motion' ), 'text', 'sanitize_text_field' ),
		'lh_hero_title'           => array( 'lh_home', __( 'Headline', 'lullhaven-motion' ), 'text', 'sanitize_text_field' ),
		'lh_hero_text'            => array( 'lh_home', __( 'Intro text', 'lullhaven-motion' ), 'textarea', 'sanitize_textarea_field' ),
		'lh_hero_cta'             => array( 'lh_home', __( 'Button label', 'lullhaven-motion' ), 'text', 'sanitize_text_field' ),
		'lh_hero_image'           => array( 'lh_home', __( 'Hero image', 'lullhaven-motion' ), 'image', 'esc_url_raw' ),
		'lh_consult_title'        => array( 'lh_consult', __( 'Title', 'lullhaven-motion' ), 'text', 'sanitize_text_field' ),
		'lh_consult_text'         => array( 'lh_consult', __( 'Text', 'lullhaven-motion' ), 'textarea', 'sanitize_textarea_field' ),
		'lh_consult_image'        => array( 'lh_consult', __( 'Image', 'lullhaven-motion' ), 'image', 'esc_url_raw' ),
		'lh_footer_about'         => array( 'lh_footer', __( 'Footer about text', 'lullhaven-motion' ), 'textarea', 'sanitize_textarea_field' ),
		'lh_load_fonts'           => array( 'lh_footer', __( 'Load Google Fonts (Fraunces + Nunito Sans). Untick to use system fonts.', 'lullhaven-motion' ), 'checkbox', 'wp_validate_boolean' ),
		'lh_seo_home_description' => array( 'lh_footer', __( 'Homepage meta description (used when no SEO plugin is active)', 'lullhaven-motion' ), 'textarea', 'sanitize_textarea_field' ),
	);

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $field[3],
				'transport'         => 'refresh',
			)
		);
		if ( 'image' === $field[2] ) {
			$wp_customize->add_control(
				new WP_Customize_Image_Control(
					$wp_customize,
					$key,
					array(
						'label'   => $field[1],
						'section' => $field[0],
					)
				)
			);
		} else {
			$wp_customize->add_control(
				$key,
				array(
					'label'   => $field[1],
					'section' => $field[0],
					'type'    => $field[2],
				)
			);
		}
	}
}
add_action( 'customize_register', 'lullhaven_customize_register' );
