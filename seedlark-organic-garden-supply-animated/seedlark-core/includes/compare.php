<?php
/**
 * Product comparison table: [seedlark_compare ids="1,2,3" category="organic-fertilizers"].
 * Shopper picks (?compare=1,2,3 from the compare tray) take priority over attributes.
 *
 * @package SeedlarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shortcode.
 *
 * @param array $atts Attributes.
 * @return string
 */
function seedlark_core_compare_shortcode( $atts ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return '';
	}
	$atts = shortcode_atts(
		array(
			'ids'      => '',
			'category' => '',
			'limit'    => 3,
		),
		$atts,
		'seedlark_compare'
	);

	$from_shopper = ! empty( $_GET['compare'] ); // phpcs:ignore WordPress.Security.NonceVerification
	$raw_ids      = $from_shopper ? sanitize_text_field( wp_unslash( $_GET['compare'] ) ) : $atts['ids']; // phpcs:ignore WordPress.Security.NonceVerification
	$ids          = array_slice( array_unique( array_filter( array_map( 'absint', explode( ',', (string) $raw_ids ) ) ) ), 0, 4 );

	if ( ! $ids && $atts['category'] ) {
		$ids = wc_get_products(
			array(
				'status'   => 'publish',
				'limit'    => max( 2, min( 4, (int) $atts['limit'] ) ),
				'category' => array( sanitize_title( $atts['category'] ) ),
				'orderby'  => 'popularity',
				'return'   => 'ids',
			)
		);
	}

	$products = array();
	foreach ( $ids as $id ) {
		$product = wc_get_product( $id );
		if ( $product && $product->is_visible() ) {
			$products[] = $product;
		}
	}

	ob_start();
	if ( count( $products ) < 2 ) {
		echo '<p class="sl-notice">' . esc_html__( 'Pick at least two products with “+ Compare” to see them side by side.', 'seedlark-core' ) . '</p>';
		return ob_get_clean();
	}

	$heading = $from_shopper ? __( 'Your comparison', 'seedlark-core' ) : __( 'Featured comparison', 'seedlark-core' );
	if ( ! $from_shopper && $atts['category'] ) {
		$term = get_term_by( 'slug', sanitize_title( $atts['category'] ), 'product_cat' );
		if ( $term ) {
			/* translators: %s: category name */
			$heading = sprintf( __( 'Featured comparison: %s', 'seedlark-core' ), $term->name );
		}
	}
	$id_list = implode( ',', array_map( static function ( $p ) { return $p->get_id(); }, $products ) );
	$seasons = seedlark_core_seasons();

	$rows = array(
		__( 'Price', 'seedlark-core' )         => static function ( $p ) { return wp_kses_post( $p->get_price_html() ); },
		__( 'Rating', 'seedlark-core' )        => static function ( $p ) {
			return $p->get_rating_count()
				? seedlark_core_stars( $p->get_average_rating() ) . ' <small>(' . (int) $p->get_review_count() . ')</small>'
				: '<span class="sl-no">' . esc_html__( 'No reviews yet', 'seedlark-core' ) . '</span>';
		},
		__( 'Certification', 'seedlark-core' ) => static function ( $p ) { $v = seedlark_core_term_list( $p->get_id(), 'sl_cert' ); return $v ? esc_html( $v ) : '<span class="sl-no">—</span>'; },
		__( 'N-P-K', 'seedlark-core' )         => static function ( $p ) { $v = $p->get_meta( '_seedlark_npk' ); return $v ? esc_html( $v ) : '<span class="sl-no">—</span>'; },
		__( 'Pack size', 'seedlark-core' )     => static function ( $p ) { $v = $p->get_meta( '_seedlark_size' ); return $v ? esc_html( $v ) : '<span class="sl-no">—</span>'; },
		__( 'Coverage', 'seedlark-core' )      => static function ( $p ) { $v = $p->get_meta( '_seedlark_coverage' ); return $v ? esc_html( $v ) : '<span class="sl-no">—</span>'; },
		__( 'Best season', 'seedlark-core' )   => static function ( $p ) use ( $seasons ) { $v = $p->get_meta( '_seedlark_season' ); return ( $v && isset( $seasons[ $v ] ) ) ? esc_html( $seasons[ $v ] ) : esc_html__( 'Any', 'seedlark-core' ); },
		__( 'Garden type', 'seedlark-core' )   => static function ( $p ) { $v = seedlark_core_term_list( $p->get_id(), 'sl_garden' ); return $v ? esc_html( $v ) : '<span class="sl-no">—</span>'; },
		__( 'Autoship', 'seedlark-core' )      => static function ( $p ) { return 'yes' === $p->get_meta( '_seedlark_autoship' ) ? '<span class="sl-yes">✓ ' . esc_html__( 'Save 10%', 'seedlark-core' ) . '</span>' : '<span class="sl-no">—</span>'; },
		__( 'Availability', 'seedlark-core' )  => static function ( $p ) { return $p->is_in_stock() ? '<span class="sl-yes">' . esc_html__( 'In stock', 'seedlark-core' ) . '</span>' : '<span class="sl-no">' . esc_html__( 'Out of stock', 'seedlark-core' ) . '</span>'; },
	);

	echo '<h2>' . esc_html( $heading ) . '</h2>';
	echo '<div class="sl-table-wrap"><table class="sl-table sl-compare-table"><thead><tr><th scope="col"><span class="screen-reader-text">' . esc_html__( 'Feature', 'seedlark-core' ) . '</span></th>';
	foreach ( $products as $p ) {
		echo '<th scope="col"><div class="sl-compare-media">' . seedlark_core_product_media( $p ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<a href="' . esc_url( $p->get_permalink() ) . '">' . esc_html( $p->get_name() ) . '</a>';
		if ( $from_shopper ) {
			echo '<br><button type="button" class="sl-compare-remove" data-compare-remove="' . esc_attr( $p->get_id() ) . '" data-compare-ids="' . esc_attr( $id_list ) . '">' . esc_html__( 'Remove', 'seedlark-core' ) . '</button>';
		}
		echo '</th>';
	}
	echo '</tr></thead><tbody>';
	foreach ( $rows as $label => $cb ) {
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th>';
		foreach ( $products as $p ) {
			echo '<td>' . $cb( $p ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</tr>';
	}
	echo '<tr><th scope="row"><span class="screen-reader-text">' . esc_html__( 'Buy', 'seedlark-core' ) . '</span></th>';
	foreach ( $products as $p ) {
		$GLOBALS['product'] = $p; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		echo '<td>';
		woocommerce_template_loop_add_to_cart();
		echo '</td>';
	}
	echo '</tr></tbody></table></div>';
	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode( 'seedlark_compare', 'seedlark_core_compare_shortcode' );
