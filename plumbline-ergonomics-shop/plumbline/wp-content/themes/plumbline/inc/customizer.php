<?php
/**
 * Customizer settings (Appearance → Customize → Plumbline store).
 *
 * @package Plumbline
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Defaults.
 *
 * @return array
 */
function plumbline_option_defaults() {
	return array(
		'announcement'            => __( 'Free shipping over $150 · 30-night home trial on chairs & desks · Free 20-min video fit sessions', 'plumbline' ),
		'hero_eyebrow'            => __( 'Home office ergonomics, edited', 'plumbline' ),
		'hero_title'              => __( 'Work *aligned*, at home.', 'plumbline' ),
		'hero_text'               => __( 'A short list of chairs, desks, arms and input tools that genuinely change how your workday feels — each one sized, specced and backed by people who will help you set it up.', 'plumbline' ),
		'free_shipping_threshold' => 150,
		'trial_nights'            => 30,
		'consult_price'           => 49,
		'support_email'           => 'hello@example.com',
		'support_phone'           => '+1 (555) 014-2290',
		'support_hours'           => __( 'Mon–Fri, 9am–6pm', 'plumbline' ),
		'seo_home_description'    => __( 'Shop ergonomic chairs, standing desks and monitor arms for your home office. Free 20-minute fit sessions, transparent pricing, side-by-side comparisons and verified reviews.', 'plumbline' ),
	);
}

/**
 * Read a theme option.
 *
 * @param string $key Key. "free_shipping" returns the formatted threshold.
 * @return mixed
 */
function plumbline_opt( $key ) {
	$defaults = plumbline_option_defaults();
	if ( 'free_shipping' === $key ) {
		$amount = (float) plumbline_opt( 'free_shipping_threshold' );
		$symbol = function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) : '$';
		return $symbol . number_format_i18n( $amount, floor( $amount ) == $amount ? 0 : 2 ); // phpcs:ignore Universal.Operators.StrictComparisons
	}
	$default = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'plumbline_' . $key, $default );
}

/**
 * Hero title with *emphasis* converted to <em>.
 *
 * @return string Safe HTML.
 */
function plumbline_hero_title_html() {
	$title = esc_html( plumbline_opt( 'hero_title' ) );
	return preg_replace( '/\*(.+?)\*/', '<em>$1</em>', $title );
}

/**
 * Register Customizer controls.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function plumbline_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'plumbline_store',
		array(
			'title'       => __( 'Plumbline store', 'plumbline' ),
			'priority'    => 30,
			'description' => __( 'Store-wide messages, home page hero, promises and SEO defaults.', 'plumbline' ),
		)
	);

	$fields = array(
		'announcement'            => array( __( 'Announcement bar', 'plumbline' ), 'text', 'sanitize_text_field' ),
		'hero_eyebrow'            => array( __( 'Hero eyebrow', 'plumbline' ), 'text', 'sanitize_text_field' ),
		'hero_title'              => array( __( 'Hero title (wrap a word in *asterisks* to italicise)', 'plumbline' ), 'text', 'sanitize_text_field' ),
		'hero_text'               => array( __( 'Hero text', 'plumbline' ), 'textarea', 'sanitize_textarea_field' ),
		'free_shipping_threshold' => array( __( 'Free shipping threshold', 'plumbline' ), 'number', 'absint' ),
		'trial_nights'            => array( __( 'Home trial length (nights)', 'plumbline' ), 'number', 'absint' ),
		'consult_price'           => array( __( 'In-depth setup review price', 'plumbline' ), 'number', 'absint' ),
		'support_email'           => array( __( 'Support email', 'plumbline' ), 'email', 'sanitize_email' ),
		'support_phone'           => array( __( 'Support phone', 'plumbline' ), 'text', 'sanitize_text_field' ),
		'support_hours'           => array( __( 'Support hours', 'plumbline' ), 'text', 'sanitize_text_field' ),
		'seo_home_description'    => array( __( 'Home page meta description', 'plumbline' ), 'textarea', 'sanitize_textarea_field' ),
	);
	$defaults = plumbline_option_defaults();

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'plumbline_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $field[2],
			)
		);
		$wp_customize->add_control(
			'plumbline_' . $key,
			array(
				'label'   => $field[0],
				'section' => 'plumbline_store',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'plumbline_customize_register' );
