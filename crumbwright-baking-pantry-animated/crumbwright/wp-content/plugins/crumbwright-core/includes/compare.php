<?php
/**
 * Product comparison: [crumbwright_compare skus="A,B,C" title="…"].
 * Shopper-built comparisons arrive as ?compare=12,34,56 from the theme's "+ Compare" tray;
 * without that, the shortcode shows the featured SKUs.
 *
 * @package CrumbwrightCore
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
function crumbwright_core_compare_products( $skus = '', $allow_shopper = true ) {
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
function crumbwright_core_compare_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'skus'    => '',
			'title'   => '',
			'shopper' => 'yes',
		),
		$atts,
		'crumbwright_compare'
	);
	list( $products, $shopper ) = crumbwright_core_compare_products( $atts['skus'], 'no' !== $atts['shopper'] );
	if ( ! $products ) {
		return '<p class="cw-notice">' . esc_html__( 'Tap “+ Compare” on up to four products in the shop to line them up here.', 'crumbwright-core' ) . '</p>';
	}
	$storage_opts = crumbwright_core_storage_options();
	$rows         = array(
		__( 'Price', 'crumbwright-core' )      => static function ( $p ) {
			return $p->get_price_html();
		},
		__( 'Per 100 g/ml', 'crumbwright-core' ) => static function ( $p ) {
			$u = crumbwright_core_unit_price( $p );
			return $u ? $u : '—';
		},
		__( 'Key spec', 'crumbwright-core' )   => static function ( $p ) {
			return esc_html( $p->get_meta( '_cw_keyspec' ) ? $p->get_meta( '_cw_keyspec' ) : '—' );
		},
		__( 'Origin', 'crumbwright-core' )     => static function ( $p ) {
			return esc_html( $p->get_meta( '_cw_origin' ) ? $p->get_meta( '_cw_origin' ) : '—' );
		},
		__( 'Pack size', 'crumbwright-core' )  => static function ( $p ) {
			return esc_html( $p->get_meta( '_cw_size' ) ? $p->get_meta( '_cw_size' ) : '—' );
		},
		__( 'Dietary', 'crumbwright-core' )    => static function ( $p ) {
			$l = crumbwright_core_term_list( $p->get_id(), 'cw_diet' );
			return esc_html( $l ? $l : '—' );
		},
		__( 'Best for', 'crumbwright-core' )   => static function ( $p ) {
			$l = crumbwright_core_term_list( $p->get_id(), 'cw_bake' );
			return esc_html( $l ? $l : '—' );
		},
		__( 'Storage', 'crumbwright-core' )    => static function ( $p ) use ( $storage_opts ) {
			$s = $p->get_meta( '_cw_storage' );
			return esc_html( $s && isset( $storage_opts[ $s ] ) ? $storage_opts[ $s ] : '—' );
		},
		__( 'Ships', 'crumbwright-core' )      => static function ( $p ) {
			return 'yes' === $p->get_meta( '_cw_heat' ) ? esc_html__( '❄ With cold pack in summer', 'crumbwright-core' ) : esc_html__( 'Any time', 'crumbwright-core' );
		},
		__( 'Rating', 'crumbwright-core' )     => static function ( $p ) {
			return $p->get_review_count() ? crumbwright_core_stars( $p->get_average_rating() ) . ' <small>(' . (int) $p->get_review_count() . ')</small>' : '—';
		},
	);

	ob_start();
	?>
	<div class="cw-compare" id="cw-compare">
		<?php if ( $atts['title'] || $shopper ) : ?>
			<h3 class="cw-compare__title"><?php echo esc_html( $shopper ? __( 'Your comparison', 'crumbwright-core' ) : $atts['title'] ); ?></h3>
		<?php endif; ?>
		<div class="cw-table-scroll" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Comparison table', 'crumbwright-core' ); ?>">
			<table class="cw-compare-table">
				<thead>
					<tr>
						<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'crumbwright-core' ); ?></span></th>
						<?php foreach ( $products as $p ) : ?>
							<th scope="col">
								<a href="<?php echo esc_url( $p->get_permalink() ); ?>" class="cw-compare__product">
									<span class="cw-compare__media"><?php echo crumbwright_core_product_media( $p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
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
						<th scope="row"><span class="screen-reader-text"><?php esc_html_e( 'Buy', 'crumbwright-core' ); ?></span></th>
						<?php foreach ( $products as $p ) : ?>
							<td>
								<?php if ( $p->is_purchasable() && $p->is_in_stock() && $p->is_type( 'simple' ) ) : ?>
									<a class="cw-btn cw-btn--small add_to_cart_button ajax_add_to_cart" href="<?php echo esc_url( $p->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $p->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $p->get_sku() ); ?>" rel="nofollow"><?php esc_html_e( 'Add to cart', 'crumbwright-core' ); ?></a>
								<?php else : ?>
									<a class="cw-btn cw-btn--ghost cw-btn--small" href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php esc_html_e( 'View', 'crumbwright-core' ); ?></a>
								<?php endif; ?>
							</td>
						<?php endforeach; ?>
					</tr>
				</tbody>
			</table>
		</div>
		<?php if ( $shopper ) : ?>
			<p class="cw-small"><a href="<?php echo esc_url( remove_query_arg( 'compare' ) ); ?>" data-cw-compare-clear><?php esc_html_e( 'Clear comparison', 'crumbwright-core' ); ?></a></p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'crumbwright_compare', 'crumbwright_core_compare_shortcode' );
