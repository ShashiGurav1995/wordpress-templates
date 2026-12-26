<?php
/**
 * Appearance, Customize: home page text and colours.
 *
 * @package Ladlewise
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section( 'cbt_text', array( 'title' => __( 'Home page text', 'ladlewise' ), 'priority' => 30 ) );
		foreach ( cbt_get( 'text', array() ) as $key => $field ) {
			$long = isset( $field[2] );
			$wp_customize->add_setting( 'cbt_' . $key, array( 'default' => $field[1], 'sanitize_callback' => $long ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
			$wp_customize->add_control( 'cbt_' . $key, array( 'label' => $field[0], 'section' => 'cbt_text', 'type' => $long ? 'textarea' : 'text' ) );
		}
		$photos = cbt_get( 'photos', array() );
		if ( $photos ) {
			$wp_customize->add_section( 'cbt_photos', array( 'title' => __( 'Home page photos', 'ladlewise' ), 'priority' => 31, 'description' => __( 'Swap any photo for your own. Remember to write alt text for it in the media library.', 'ladlewise' ) ) );
			foreach ( $photos as $key => $photo ) {
				$wp_customize->add_setting( 'cbt_photo_' . $key, array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
				$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'cbt_photo_' . $key, array( 'label' => $photo[1], 'section' => 'cbt_photos', 'mime_type' => 'image' ) ) );
			}
		}
		foreach ( cbt_get( 'colours', array() ) as $key => $colour ) {
			$wp_customize->add_setting( 'cbt_colour_' . $key, array( 'default' => $colour[1], 'sanitize_callback' => 'sanitize_hex_color' ) );
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cbt_colour_' . $key, array( 'label' => $colour[0], 'section' => 'colors' ) ) );
		}
	}
);

/** Black or white text, whichever reads better on a colour. */
function cbt_on( $hex ) {
	$hex = ltrim( $hex, '#' );
	$hex = 3 === strlen( $hex ) ? $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2] : $hex;
	$sum = 0;
	foreach ( array( 0.2126, 0.7152, 0.0722 ) as $i => $weight ) {
		$c    = hexdec( substr( $hex, $i * 2, 2 ) ) / 255;
		$sum += $weight * ( $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 ) );
	}
	return ( $sum + 0.05 ) / 0.05 > 1.05 / ( $sum + 0.05 ) ? '#111111' : '#ffffff';
}

/** Colour variables chosen in the Customizer. */
function cbt_colour_css() {
	$css = '';
	foreach ( cbt_get( 'colours', array() ) as $key => $colour ) {
		$value = sanitize_hex_color( get_theme_mod( 'cbt_colour_' . $key, $colour[1] ) );
		if ( $value && strtolower( $value ) !== strtolower( $colour[1] ) ) {
			$css .= '--' . $key . ':' . $value . ';';
			if ( 'accent' === $key ) {
				$css .= '--on-accent:' . cbt_on( $value ) . ';';
			}
		}
	}
	return $css ? ':root{' . $css . '}' : '';
}
