<?php
/**
 * Home page texts and photos in Appearance > Customize.
 *
 * @package Nearvein
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_panel(
			'nearvein_home',
			array(
				'title'    => __( 'Home page', 'nearvein' ),
				'priority' => 25,
			)
		);
		foreach ( nearvein_texts() as $id => $section ) {
			$wp_customize->add_section(
				'nearvein_' . $id,
				array(
					'title' => $section['title'],
					'panel' => 'nearvein_home',
				)
			);
			foreach ( $section['fields'] as $key => $field ) {
				$type = $field[2] ?? 'text';
				$wp_customize->add_setting(
					$key,
					array(
						'default'           => 'image' === $type ? 0 : $field[1],
						'sanitize_callback' => 'image' === $type ? 'absint' : ( 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
					)
				);
				if ( 'image' === $type ) {
					$wp_customize->add_control(
						new WP_Customize_Media_Control(
							$wp_customize,
							$key,
							array(
								'label'     => $field[0],
								'section'   => 'nearvein_' . $id,
								'mime_type' => 'image',
							)
						)
					);
				} else {
					$wp_customize->add_control(
						$key,
						array(
							'label'   => $field[0],
							'section' => 'nearvein_' . $id,
							'type'    => $type,
						)
					);
				}
			}
		}
	}
);

/** This theme has no widget areas, so the Widgets panel is not loaded. */
add_filter(
	'customize_loaded_components',
	function ( $components ) {
		return array_diff( $components, array( 'widgets' ) );
	}
);
