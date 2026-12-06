<?php
/**
 * Product comparison: [panforge_compare skus="A,B,C" title="…"].
 * Shopper-built comparisons arrive as ?compare=12,34,56 from the theme's "+ Compare" tray;
 * without that, the shortcode shows the featured SKUs.
 *
 * @package PanforgeCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Products for a comparison.
 *
 * @param string $skus          Comma list of SKUs (fallback).
 * @param bool   $allow_shopper Read ?compare= from the URL.
 * @return array [ WC_Product[], bool is_shopper_built ]
 */
function panforge_core_compare_products( $skus = '', $allow_shopper = true ) {
	$ids     = array();
	$shopper = false;
	if ( $allow_shopper && ! empty( $_GET['compare'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$ids     = array_slice( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['compare'] ) ) ) ) ), 0, 4 ); // phpcs:ignore WordPress.Security.NonceVerification
		$shopper = (bool) $ids;
	}
	if ( ! $ids && $skus ) {
		foreach ( array_map( 'trim', explode( ',', $skus ) ) as $sku ) {
			$id = wc_get_product_id_by_sku( $sku );
			if ( $id ) {
				$ids[] = $id;
			}
		}
	}
	$products = array();
	foreach ( array_unique( $ids ) as $id ) {
		$p = wc_get_product( $id );
		if ( $p && 'publish' === $p->get_status() && $p->is_visible() ) {
			$products[] = $p;
		}
	}
	return array( $products, $shopper );
}

/**
 * Comparison table.
 *
 * @param array $atts Attributes.
 * @return string
 */
function panforge_core_compare_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'skus'    => '',
			'title'   => '',
			'shopper' => 'yes',
		),
		$atts,
		'panforge_compare'
	);
	list( $products, $shopper ) = panforge_core_compare_products( $atts['skus'], 'no' !== $atts['shopper'] );
	if ( ! $products ) {
		return '<p class="pf-notice">' . esc_html__( 'Tap “+ Compare” on up to four products in the shop to line them up here.', 'panforge-core' ) . '</p>';
	}
	$care_opts = panforge_core_care_options();
	$rows      = array(
		__( 'Price', 'panforge-core' )       => static function ( $p ) {
			return $p->get_price_html();
		},
		__( 'Key spec', 'panforge-core' )    => static function ( $p ) {
			return esc_html( $p->get_meta( '_pf_keyspec' ) ? $p->get_meta( '_pf_keyspec' ) : '—' );
		},
		__( 'Weight', 'panforge-core' )      => static function ( $p ) {
			$w = panforge_core_weight( $p );
			return $w ? $w : '—';
		},
		__( 'Size', 'panforge-core' )        => static function ( $p ) {
			return esc_html( $p->get_meta( '_pf_size' ) ? $p->get_meta( '_pf_size' ) : '—' );
		},
		__( 'Material', 'panforge-core' )    => static function ( $p ) {
			$l = panforge_core_term_list( $p->get_id(), 'pf_material' );
			return esc_html( $l ? $l : '—' );
		},
		__( 'Maker', 'panforge-core' )       => static function ( $p ) {
			$l = panforge_core_term_list( $p->get_id(), 'pf_maker' );
			$o = $p->get_meta( '_pf_origin' );
			return esc_html( trim( $l . ( $o ? ' · ' . $o : '' ), ' ·' ) ? trim( $l . ( $o ? ' · ' . $o : '' ), ' ·' ) : '—' );
		},
		__( 'Heat & oven', 'panforge-core' ) => static function ( $p ) {
			$h = $p->get_meta( '_pf_heatsrc' );
			if ( 'yes' === $p->get_meta( '_pf_induction' ) ) {
				$h = $h ? $h : __( 'Induction-ready', 'panforge-core' );
			}
			return esc_html( $h ? $h : '—' );
		},
		__( 'Care', 'panforge-core' )        => static function ( $p ) use ( $care_opts ) {
			$c = $p->get_meta( '_pf_care' );
			return esc_html( $c && isset( $care_opts[ $c ] ) ? $care_opts[ $c ] : '—' );
		},
		__( 'Warranty', 'panforge-core' )    => static function ( $p ) {
			$w = $p->get_meta( '_pf_warranty' );
			if ( 'yes' === $p->get_meta( '_pf_sharpen' ) ) {
				$w = trim( $w . ' · ' . __( 'free sharpening', 'panforge-core' ), ' ·' );
			}
			return esc_html( $w ? $w : '—' );
		},
		__( 'Rating', 'panforge-core' )     => static function ( $p ) {
			return $p->get_review_count() ? panforge_core_stars( $p->get_average_rating() ) . ' <small>(' . (int) $p->get_review_count() . ')</small>' : '—';
		},
	);

	ob_start();
	?>
	<div class="pf-compare" id="pf-compare">
		<?php if ( $atts['title'] || $shopper ) : ?>
			<h3 class="pf-compare__title"><?php echo esc_html( $shopper ? __( 'Your comparison', 'panforge-core' ) : $atts['title'] ); ?></h3>
		<?php endif; ?>
		<div class="pf-table-scroll" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Comparison table', 'panforge-core' ); ?>">
			<table class="pf-compare-table">
				<thead>
					<tr>
						<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'panforge-core' ); ?></span></th>
						<?php foreach ( $products as $p ) : ?>
							<th scope="col">
								<a href="<?php echo esc_url( $p->get_permalink() ); ?>" class="pf-compare__product">
									<span class="pf-compare__media"><?php echo panforge_core_product_media( $p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<span><?php echo esc_html( $p->get_name() ); ?></span>
								</a>
							</th>
						<?php endforeach; ?>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $rows as $label => $cb ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $label ); ?></th>
							<?php foreach ( $products as $p ) : ?>
								<td><?php echo wp_kses_post( $cb( $p ) ); ?></td>
							<?php endforeach; ?>
						</tr>
					<?php endforeach; ?>
					<tr>
						<th scope="row"><span class="screen-reader-text"><?php esc_html_e( 'Buy', 'panforge-core' ); ?></span></th>
						<?php foreach ( $products as $p ) : ?>
							<td>
								<?php if ( $p->is_purchasable() && $p->is_in_stock() && $p->is_type( 'simple' ) ) : ?>
									<a class="pf-btn pf-btn--small add_to_cart_button ajax_add_to_cart" href="<?php echo esc_url( $p->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $p->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $p->get_sku() ); ?>" rel="nofollow"><?php esc_html_e( 'Add to cart', 'panforge-core' ); ?></a>
								<?php else : ?>
									<a class="pf-btn pf-btn--ghost pf-btn--small" href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php esc_html_e( 'View', 'panforge-core' ); ?></a>
								<?php endif; ?>
							</td>
						<?php endforeach; ?>
					</tr>
				</tbody>
			</table>
		</div>
		<?php if ( $shopper ) : ?>
			<p class="pf-small"><a href="<?php echo esc_url( remove_query_arg( 'compare' ) ); ?>" data-pf-compare-clear><?php esc_html_e( 'Clear comparison', 'panforge-core' ); ?></a></p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'panforge_compare', 'panforge_core_compare_shortcode' );
