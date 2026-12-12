<?php
/**
 * [pairloom_compare] side-by-side table for up to 3 Pairs (?ids=1,2,3). The theme's compare tray
 * builds the link; without ids the three best-rated Pairs are shown.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shortcode.
 *
 * @return string
 */
function pairloom_compare_shortcode() {
	if ( ! pairloom_has_wc() ) {
		return '';
	}
	// phpcs:ignore WordPress.Security.NonceVerification
	$ids = isset( $_GET['ids'] ) ? array_slice( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['ids'] ) ) ) ) ), 0, 3 ) : array();
	$picked = (bool) $ids;
	if ( ! $ids ) {
		$ids = pairloom_top_rated_ids( 3 );
	}
	$products = array_values(
		array_filter(
			array_map( 'wc_get_product', $ids ),
			function ( $p ) {
				return $p && 'publish' === $p->get_status() && $p->is_visible();
			}
		)
	);
	if ( ! $products ) {
		return '<p>' . esc_html__( 'Nothing to compare yet.', 'pairloom-core' ) . '</p>';
	}

	$rows = array(
		'price'    => __( 'Price', 'pairloom-core' ),
		'rating'   => __( 'Rating', 'pairloom-core' ),
		'physical' => __( 'Physical half', 'pairloom-core' ),
		'digital'  => __( 'Digital half', 'pairloom-core' ),
		'formats'  => __( 'Digital formats', 'pairloom-core' ),
		'personal' => __( 'You personalise', 'pairloom-core' ),
		'schedule' => __( 'Schedule the digital half', 'pairloom-core' ),
		'proof'    => __( 'Free proof first', 'pairloom-core' ),
		'ships'    => __( 'Ships by', 'pairloom-core' ),
	);

	ob_start();
	if ( ! $picked ) {
		echo '<p class="pl-compare-hint">' . esc_html__( 'Showing our three best-rated Pairs. Tick "Compare" on up to three Pairs in the shop to line them up here.', 'pairloom-core' ) . '</p>';
	}
	echo '<div class="pl-compare" role="region" aria-label="' . esc_attr__( 'Pair comparison', 'pairloom-core' ) . '" tabindex="0"><table class="pl-compare-table">';
	echo '<thead><tr><td></td>';
	foreach ( $products as $p ) {
		echo '<th scope="col"><a href="' . esc_url( $p->get_permalink() ) . '">' . wp_kses_post( $p->get_image( 'woocommerce_thumbnail' ) ) . '<span>' . esc_html( $p->get_name() ) . '</span></a></th>';
	}
	echo '</tr></thead><tbody>';
	foreach ( $rows as $key => $label ) {
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th>';
		foreach ( $products as $p ) {
			$b = pairloom_bundle( $p );
			echo '<td>';
			switch ( $key ) {
				case 'price':
					echo wp_kses_post( $p->get_price_html() );
					break;
				case 'rating':
					echo $p->get_review_count() ? esc_html( sprintf( /* translators: 1: rating, 2: count */ __( '%1$s / 5 (%2$d)', 'pairloom-core' ), number_format_i18n( (float) $p->get_average_rating(), 1 ), $p->get_review_count() ) ) : '&ndash;';
					break;
				case 'physical':
				case 'digital':
					echo $b[ $key ] ? '<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $b[ $key ] ) ) . '</li></ul>' : '&ndash;';
					break;
				case 'formats':
					$terms = get_the_terms( $p->get_id(), 'pl_format' );
					echo $terms && ! is_wp_error( $terms ) ? esc_html( implode( ', ', wp_list_pluck( $terms, 'name' ) ) ) : '&ndash;';
					break;
				case 'personal':
					$bits = array();
					if ( $b['ask_name'] ) {
						$bits[] = __( 'name', 'pairloom-core' );
					}
					if ( $b['ask_date'] ) {
						$bits[] = __( 'date', 'pairloom-core' );
					}
					if ( $b['ask_message'] ) {
						$bits[] = __( 'message', 'pairloom-core' );
					}
					if ( $b['styles'] ) {
						/* translators: %d: count */
						$bits[] = sprintf( _n( '%d style', '%d styles', count( $b['styles'] ), 'pairloom-core' ), count( $b['styles'] ) );
					}
					echo $bits ? esc_html( ucfirst( implode( ', ', $bits ) ) ) : '&ndash;';
					break;
				case 'schedule':
				case 'proof':
					$yes = 'schedule' === $key ? ( $b['schedule'] && $p->is_downloadable() ) : $b['proof'];
					echo $yes ? '<span class="pl-yes">' . esc_html__( 'Yes', 'pairloom-core' ) . '</span>' : '<span class="pl-no">' . esc_html__( 'No', 'pairloom-core' ) . '</span>';
					break;
				case 'ships':
					echo esc_html( pairloom_ship_by_label( $b['lead_days'] ) );
					break;
			}
			echo '</td>';
		}
		echo '</tr>';
	}
	echo '<tr><th scope="row"></th>';
	foreach ( $products as $p ) {
		echo '<td><a class="button alt" href="' . esc_url( $p->get_permalink() ) . '">' . esc_html( pairloom_needs_personalising( $p ) ? __( 'Personalise', 'pairloom-core' ) : __( 'View', 'pairloom-core' ) ) . '</a></td>';
	}
	echo '</tr></tbody></table></div>';
	return ob_get_clean();
}
add_shortcode( 'pairloom_compare', 'pairloom_compare_shortcode' );
