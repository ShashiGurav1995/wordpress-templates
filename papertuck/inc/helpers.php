<?php
/**
 * Small template helpers.
 *
 * @package Papertuck
 */

defined( 'ABSPATH' ) || exit;

/** Is the Care Portal Kit plugin active? */
function papertuck_portal() {
	return function_exists( 'cpk_profile' );
}

/** Home page texts: key => array( label, default, type ). Grouped by section. */
function papertuck_texts() {
	static $texts = null;
	if ( null === $texts ) {
		$texts = require get_template_directory() . '/inc/texts.php';
	}
	return $texts;
}

/** A home page text, as edited in the Customizer or by default. */
function papertuck_t( $key ) {
	static $flat = null;
	if ( null === $flat ) {
		$flat = array();
		foreach ( papertuck_texts() as $section ) {
			foreach ( $section['fields'] as $name => $field ) {
				$flat[ $name ] = $field[1];
			}
		}
	}
	return get_theme_mod( $key, $flat[ $key ] ?? '' );
}

/** Print an escaped home page text. */
function papertuck_e( $key ) {
	echo esc_html( papertuck_t( $key ) );
}

/** Print a photo: the Customizer choice, or the one that ships with the theme. */
function papertuck_photo( $key, $file, $alt, $sizes = '100vw', $lazy = true ) {
	$id = absint( get_theme_mod( $key ) );
	if ( $id ) {
		echo wp_get_attachment_image(
			$id,
			'large',
			false,
			array(
				'sizes'   => $sizes,
				'loading' => $lazy ? 'lazy' : 'eager',
			)
		);
		return;
	}
	$dir = get_template_directory_uri() . '/assets/img/';
	printf(
		'<img src="%1$s.jpg" srcset="%1$s-700.jpg 700w, %1$s.jpg 1392w" sizes="%2$s" width="1392" height="862" alt="%3$s" %4$s decoding="async">',
		esc_url( $dir . $file ),
		esc_attr( $sizes ),
		esc_attr( $alt ),
		$lazy ? 'loading="lazy"' : 'fetchpriority="high"'
	);
}

/** Link to a page the plugin created. */
function papertuck_url( $role, $args = array() ) {
	if ( papertuck_portal() ) {
		if ( in_array( $role, array( 'cpk_provider', 'cpk_resource' ), true ) ) {
			$url = get_post_type_archive_link( $role );
			return $args ? add_query_arg( $args, $url ) : $url;
		}
		return cpk_page_url( $role, $args );
	}
	return home_url( '/' );
}

/** Brand: uploaded logo, or the theme's own mark with the site title. */
function papertuck_brand( $class = 'brand' ) {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	echo '<a class="' . esc_attr( $class ) . '" href="' . esc_url( home_url( '/' ) ) . '" rel="home">';
	get_template_part( 'parts/mark' );
	echo '<span>' . esc_html( get_bloginfo( 'name' ) ) . '</span></a>';
}

/** Posts of a type for home page sections. */
function papertuck_items( $type, $count, $args = array() ) {
	if ( ! post_type_exists( $type ) ) {
		return array();
	}
	return get_posts(
		array_merge(
			array(
				'post_type'      => $type,
				'posts_per_page' => $count,
				'orderby'        => 'menu_order title',
				'order'          => 'ASC',
			),
			$args
		)
	);
}

/** Questions from the questions page, for the home page. */
function papertuck_questions( $limit = 5 ) {
	$pages = get_option( 'cpk_pages', array() );
	$page  = ! empty( $pages['faq'] ) ? get_post( (int) $pages['faq'] ) : null;
	if ( ! $page || ! preg_match_all( '#<details[^>]*>.*?</details>#s', $page->post_content, $found ) ) {
		return;
	}
	foreach ( array_slice( $found[0], 0, $limit ) as $item ) {
		echo wp_kses_post( $item );
	}
}

/** Previous and next pages of a list. */
function papertuck_paging() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => __( 'Previous', 'papertuck' ),
			'next_text' => __( 'Next', 'papertuck' ),
		)
	);
}
