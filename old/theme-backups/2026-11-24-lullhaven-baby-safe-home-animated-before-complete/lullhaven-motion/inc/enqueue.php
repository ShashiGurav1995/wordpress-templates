<?php
/**
 * Styles and scripts.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

/**
 * Google Fonts URL (or empty when disabled).
 *
 * @return string
 */
function lullhaven_fonts_url() {
	if ( ! lullhaven_mod( 'lh_load_fonts' ) ) {
		return '';
	}
	return 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Nunito+Sans:wght@400;600;700;800&display=swap';
}

/**
 * Front-end assets.
 */
function lullhaven_enqueue() {
	$fonts = lullhaven_fonts_url();
	if ( $fonts ) {
		wp_enqueue_style( 'lullhaven-fonts', $fonts, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}
	// Enqueued at priority 20, so it prints after WooCommerce's own styles and can refine them.
	wp_enqueue_style( 'lullhaven', LULLHAVEN_URI . '/assets/css/main.css', array(), LULLHAVEN_VERSION );

	wp_enqueue_script( 'lullhaven', LULLHAVEN_URI . '/assets/js/main.js', array(), LULLHAVEN_VERSION, true );
	wp_localize_script(
		'lullhaven',
		'lhTheme',
		array(
			'storeApi' => class_exists( 'WooCommerce' ) ? esc_url_raw( rest_url( 'wc/store/v1/products' ) ) : '',
			'cartPage' => function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ),
			'i18n'     => array(
				'noResults' => __( 'No products found — try “sheet”, “toy” or “GREENGUARD”.', 'lullhaven-motion' ),
				'seeAll'    => __( 'See all results', 'lullhaven-motion' ),
				'searching' => __( 'Searching…', 'lullhaven-motion' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) && ! is_singular( 'product' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
	// Mini-cart drawer stays in sync after AJAX add-to-cart.
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_script( 'wc-cart-fragments' );
	}
}
add_action( 'wp_enqueue_scripts', 'lullhaven_enqueue', 20 );

/**
 * Preconnect for fonts and demo imagery.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function lullhaven_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		if ( lullhaven_fonts_url() ) {
			$urls[] = array(
				'href' => 'https://fonts.gstatic.com',
				'crossorigin',
			);
		}
		$urls[] = 'https://images.unsplash.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'lullhaven_resource_hints', 10, 2 );

/**
 * Block editor fonts.
 */
add_action(
	'enqueue_block_editor_assets',
	function () {
		$fonts = lullhaven_fonts_url();
		if ( $fonts ) {
			wp_enqueue_style( 'lullhaven-editor-fonts', $fonts, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		}
	}
);
