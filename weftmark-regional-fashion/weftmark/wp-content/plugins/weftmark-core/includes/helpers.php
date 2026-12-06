<?php
/**
 * Shared helpers.
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Send a branded HTML email (WooCommerce wrapper when available).
 *
 * @param string $to      Recipient.
 * @param string $subject Subject.
 * @param string $heading Email heading.
 * @param string $body    HTML body.
 * @return bool
 */
function weftmark_core_send_mail( $to, $subject, $heading, $body ) {
	if ( function_exists( 'WC' ) && WC()->mailer() ) {
		$mailer  = WC()->mailer();
		$message = $mailer->wrap_message( $heading, $body );
		return (bool) $mailer->send( $to, $subject, $message );
	}
	return wp_mail( $to, $subject, '<h2>' . esc_html( $heading ) . '</h2>' . $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
}

/**
 * URL of the first page using a Weftmark page template.
 *
 * @param string $slug     booking|pricing|reviews|compare|order-status.
 * @param string $fallback Fallback URL.
 * @return string
 */
function weftmark_core_page_url( $slug, $fallback = '' ) {
	if ( function_exists( 'weftmark_page_url_by_template' ) ) {
		return weftmark_page_url_by_template( 'page-templates/template-' . $slug . '.php', $fallback );
	}
	$ids = get_posts(
		array(
			'post_type'      => 'page',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => 'page-templates/template-' . $slug . '.php', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	return $ids ? get_permalink( $ids[0] ) : ( $fallback ? $fallback : home_url( '/' ) );
}

/**
 * CSS-only star rating.
 *
 * @param float $rating 0–5.
 * @return string
 */
function weftmark_core_stars( $rating ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	/* translators: %s: rating out of 5 */
	$label = sprintf( __( 'Rated %s out of 5', 'weftmark-core' ), number_format_i18n( $rating, 1 ) );
	return '<span class="wm-stars" style="--wm-rating:' . esc_attr( $rating ) . '" role="img" aria-label="' . esc_attr( $label ) . '">★★★★★</span>';
}

/**
 * Product photo, or the theme's illustration when there is no photo.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function weftmark_core_product_media( $product ) {
	if ( $product->get_image_id() ) {
		return $product->get_image( 'woocommerce_thumbnail' );
	}
	if ( function_exists( 'weftmark_product_illustration' ) ) {
		return weftmark_product_illustration( $product );
	}
	return $product->get_image( 'woocommerce_thumbnail' );
}

/**
 * Comma list of term names.
 *
 * @param int    $post_id  Post id.
 * @param string $taxonomy Taxonomy.
 * @return string
 */
function weftmark_core_term_list( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	return implode( ', ', wp_list_pluck( $terms, 'name' ) );
}

/**
 * The parent product for a variation (or the product itself).
 *
 * @param WC_Product|null $product Product or variation.
 * @return WC_Product|null
 */
function weftmark_core_parent( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return null;
	}
	if ( $product->get_parent_id() ) {
		$parent = wc_get_product( $product->get_parent_id() );
		return $parent ? $parent : $product;
	}
	return $product;
}

/**
 * Is a product eligible for the free Home Try-On box?
 *
 * @param WC_Product|null $product Product or variation.
 * @return bool
 */
function weftmark_core_is_tryon( $product ) {
	$parent = weftmark_core_parent( $product );
	return $parent && 'yes' === $parent->get_meta( '_wm_tryon' );
}

/**
 * Garment care options.
 *
 * @return array
 */
function weftmark_core_care_options() {
	return array(
		''          => __( 'Not set', 'weftmark-core' ),
		'handwash'  => __( 'Hand wash cold, separately; dry in shade', 'weftmark-core' ),
		'gentle'    => __( 'Gentle machine wash cold, inside out; line dry', 'weftmark-core' ),
		'dryclean'  => __( 'Dry clean only; store folded in muslin', 'weftmark-core' ),
		'natural'   => __( 'Natural dye: first 3 washes alone in cold water with mild soap', 'weftmark-core' ),
		'wool'      => __( 'Hand wash in wool wash or dry clean; dry flat', 'weftmark-core' ),
		'leather'   => __( 'Wipe clean; condition with leather balm; keep dry', 'weftmark-core' ),
		'jewellery' => __( 'Keep dry; store in the cloth pouch; wipe with soft cloth', 'weftmark-core' ),
	);
}

/**
 * Size-guide tables (cm). Filterable.
 *
 * @return array key => array( label, headers[], rows[][] )
 */
function weftmark_core_size_charts() {
	return (array) apply_filters(
		'weftmark_size_charts',
		array(
			'tops'    => array(
				__( 'Kurtas, tops, dresses & jackets', 'weftmark-core' ),
				array( __( 'Size', 'weftmark-core' ), __( 'Bust', 'weftmark-core' ), __( 'Waist', 'weftmark-core' ), __( 'Hip', 'weftmark-core' ), __( 'Shoulder', 'weftmark-core' ) ),
				array(
					array( 'XS', '81', '66', '89', '35' ),
					array( 'S', '86', '71', '94', '36' ),
					array( 'M', '91', '76', '99', '37.5' ),
					array( 'L', '97', '81', '104', '39' ),
					array( 'XL', '102', '86', '109', '40.5' ),
					array( 'XXL', '109', '94', '117', '42' ),
				),
			),
			'shirts'  => array(
				__( 'Shirts & menswear', 'weftmark-core' ),
				array( __( 'Size', 'weftmark-core' ), __( 'Chest', 'weftmark-core' ), __( 'Waist', 'weftmark-core' ), __( 'Shoulder', 'weftmark-core' ), __( 'Sleeve', 'weftmark-core' ) ),
				array(
					array( 'S', '97', '86', '43', '61' ),
					array( 'M', '102', '91', '45', '62' ),
					array( 'L', '107', '97', '47', '63' ),
					array( 'XL', '112', '102', '49', '64' ),
					array( 'XXL', '119', '109', '51', '65' ),
				),
			),
			'shoes'   => array(
				__( 'Footwear', 'weftmark-core' ),
				array( __( 'UK', 'weftmark-core' ), __( 'EU', 'weftmark-core' ), __( 'US (women)', 'weftmark-core' ), __( 'Foot length', 'weftmark-core' ) ),
				array(
					array( '4', '37', '6', '23.0' ),
					array( '5', '38', '7', '23.8' ),
					array( '6', '39', '8', '24.6' ),
					array( '7', '40/41', '9', '25.4' ),
					array( '8', '42', '10', '26.2' ),
					array( '9', '43', '11', '27.1' ),
					array( '10', '44', '12', '27.9' ),
				),
			),
			'drapes'  => array(
				__( 'Sarees, dupattas & stoles', 'weftmark-core' ),
				array( __( 'Piece', 'weftmark-core' ), __( 'Length', 'weftmark-core' ), __( 'Width', 'weftmark-core' ), __( 'Blouse piece', 'weftmark-core' ) ),
				array(
					array( __( 'Saree', 'weftmark-core' ), '5.5 m', '1.12 m', __( '0.8 m, unstitched', 'weftmark-core' ) ),
					array( __( 'Dupatta', 'weftmark-core' ), '2.4 m', '0.9 m', '—' ),
					array( __( 'Stole', 'weftmark-core' ), '2.0 m', '0.7 m', '—' ),
					array( __( 'Shawl', 'weftmark-core' ), '2.0 m', '1.0 m', '—' ),
				),
			),
		)
	);
}

/**
 * Size-chart choices for the product editor.
 *
 * @return array
 */
function weftmark_core_size_chart_options() {
	$out = array( '' => __( 'None', 'weftmark-core' ) );
	foreach ( weftmark_core_size_charts() as $key => $chart ) {
		$out[ $key ] = $chart[0];
	}
	return $out;
}

/**
 * Sizes offered by a product (from its variation attributes), e.g. "XS–XL".
 *
 * @param WC_Product $product Product.
 * @return string
 */
function weftmark_core_size_range( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return '';
	}
	if ( ! $product->is_type( 'variable' ) ) {
		$label = $product->get_meta( '_wm_length' );
		return $label ? $label : __( 'One size', 'weftmark-core' );
	}
	foreach ( array( 'pa_size', 'pa_shoe-size' ) as $tax ) {
		$terms = wc_get_product_terms( $product->get_id(), $tax, array( 'fields' => 'names' ) );
		if ( $terms ) {
			$terms = array_values( $terms );
			$label = count( $terms ) > 2 ? $terms[0] . '–' . end( $terms ) : implode( ', ', $terms );
			return 'pa_shoe-size' === $tax ? 'UK ' . str_replace( 'UK ', '', $label ) : $label;
		}
	}
	return '';
}

/**
 * Transparent price breakdown: where each rupee of a product goes.
 * The maker's share is set per product; the other slices are store-wide defaults (filterable).
 *
 * @param WC_Product $product Product.
 * @return array key => array( label, percent, amount, colour )
 */
function weftmark_core_price_breakdown( $product ) {
	$parent = weftmark_core_parent( $product );
	if ( ! $parent ) {
		return array();
	}
	$price = (float) wc_get_price_to_display( $product );
	if ( $price <= 0 && $parent->is_type( 'variable' ) ) {
		$price = (float) $parent->get_variation_price( 'min', true );
	}
	$share = (float) $parent->get_meta( '_wm_share' );
	if ( $price <= 0 || $share <= 0 ) {
		return array();
	}
	$slices = (array) apply_filters(
		'weftmark_price_slices',
		array(
			'maker'     => array( __( 'Artisan wages & co-op fund', 'weftmark-core' ), $share, '#26305a' ),
			'materials' => array( __( 'Yarn, fabric & natural dyes', 'weftmark-core' ), 18, '#b8452f' ),
			'finishing' => array( __( 'Finishing, quality check & packing', 'weftmark-core' ), 7, '#e0a63a' ),
			'shipping'  => array( __( 'Shipping & free returns', 'weftmark-core' ), 6, '#6b8f71' ),
		),
		$parent
	);
	$used = 0;
	foreach ( $slices as $slice ) {
		$used += (float) $slice[1];
	}
	$slices['weftmark'] = array( __( 'Weftmark: design, photos, team & tax', 'weftmark-core' ), max( 0, 100 - $used ), '#d9cfbf' );
	$out = array();
	foreach ( $slices as $key => $slice ) {
		$out[ $key ] = array(
			'label'   => $slice[0],
			'percent' => round( (float) $slice[1] ),
			'amount'  => round( $price * (float) $slice[1] / 100 ),
			'colour'  => $slice[2],
		);
	}
	return $out;
}

/**
 * Breakdown bar markup.
 *
 * @param WC_Product $product Product.
 * @param bool       $legend  Include the legend list.
 * @return string
 */
function weftmark_core_breakdown_html( $product, $legend = true ) {
	$parts = weftmark_core_price_breakdown( $product );
	if ( ! $parts ) {
		return '';
	}
	$bar = '<span class="wm-split__bar" aria-hidden="true">';
	foreach ( $parts as $p ) {
		$bar .= '<span style="width:' . esc_attr( $p['percent'] ) . '%;background:' . esc_attr( $p['colour'] ) . '"></span>';
	}
	$bar .= '</span>';
	$html = '<div class="wm-split">' . $bar;
	if ( $legend ) {
		$html .= '<ul class="wm-split__legend">';
		foreach ( $parts as $p ) {
			$html .= '<li><i style="background:' . esc_attr( $p['colour'] ) . '"></i><span>' . esc_html( $p['label'] ) . '</span><strong>' . wp_kses_post( wc_price( $p['amount'], array( 'decimals' => 0 ) ) ) . ' <small>' . esc_html( $p['percent'] ) . '%</small></strong></li>';
		}
		$html .= '</ul>';
	}
	return $html . '</div>';
}

/**
 * Hand-work days label.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function weftmark_core_days_label( $product ) {
	$parent = weftmark_core_parent( $product );
	$days   = $parent ? (int) $parent->get_meta( '_wm_days' ) : 0;
	if ( $days <= 0 ) {
		return '';
	}
	/* translators: %d: days of hand work */
	return sprintf( _n( '%d day by hand', '%d days by hand', $days, 'weftmark-core' ), $days );
}
