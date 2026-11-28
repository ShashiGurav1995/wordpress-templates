<?php
/**
 * Customizer options (Appearance → Customize → Hemkind store).
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default option values.
 *
 * @return array
 */
function hemkind_option_defaults() {
	return array(
		'hemkind_announcement'   => __( 'Free delivery over $75 · 60-day try-at-home returns · Free fit consultations', 'hemkind' ),
		'hemkind_free_shipping'  => 75,
		'hemkind_return_days'    => 60,
		'hemkind_hero_title'     => __( 'Clothes that open the way you do.', 'hemkind' ),
		'hemkind_hero_text'      => __( 'Magnetic shirts, seated-cut trousers, open-back wraps and zip-around shoes — designed with wearers, carers and occupational therapists so getting dressed takes less effort and keeps your style.', 'hemkind' ),
		'hemkind_support_email'  => 'care@example.com',
		'hemkind_support_phone'  => '+1 (555) 010-2040',
		'hemkind_support_hours'  => __( 'Mon–Fri, 9am–6pm', 'hemkind' ),
		'hemkind_meta_desc'      => __( 'Hemkind is an adaptive clothing and accessories shop: magnetic-closure shirts, wheelchair-friendly trousers, sensory-friendly basics, easy shoes and dressing aids, with free fit consultations and 60-day returns.', 'hemkind' ),
	);
}

/**
 * Get an option with its default.
 *
 * @param string $key Option key.
 * @return mixed
 */
function hemkind_option( $key ) {
	$defaults = hemkind_option_defaults();
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Register Customizer controls.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function hemkind_customize_register( $wp_customize ) {
	$defaults = hemkind_option_defaults();

	$wp_customize->add_section(
		'hemkind_store',
		array(
			'title'    => __( 'Hemkind store', 'hemkind' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'hemkind_announcement'  => array( __( 'Announcement bar', 'hemkind' ), 'text', 'sanitize_text_field' ),
		'hemkind_hero_title'    => array( __( 'Home hero heading', 'hemkind' ), 'text', 'sanitize_text_field' ),
		'hemkind_hero_text'     => array( __( 'Home hero text', 'hemkind' ), 'textarea', 'sanitize_textarea_field' ),
		'hemkind_free_shipping' => array( __( 'Free-shipping threshold shown in cart (0 hides the bar)', 'hemkind' ), 'number', 'absint' ),
		'hemkind_return_days'   => array( __( 'Return window (days)', 'hemkind' ), 'number', 'absint' ),
		'hemkind_support_email' => array( __( 'Support email', 'hemkind' ), 'email', 'sanitize_email' ),
		'hemkind_support_phone' => array( __( 'Support phone', 'hemkind' ), 'text', 'sanitize_text_field' ),
		'hemkind_support_hours' => array( __( 'Support hours', 'hemkind' ), 'text', 'sanitize_text_field' ),
		'hemkind_meta_desc'     => array( __( 'Home meta description (ignored when an SEO plugin is active)', 'hemkind' ), 'textarea', 'sanitize_textarea_field' ),
	);

	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $defaults[ $id ],
				'sanitize_callback' => $field[2],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field[0],
				'section' => 'hemkind_store',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'hemkind_customize_register' );
