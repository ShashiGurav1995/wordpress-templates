<?php
/**
 * Product comparison: [weftmark_compare skus="A,B,C" title="…"].
 * Shopper-built comparisons arrive as ?compare=12,34,56 from the theme's "Compare" tray;
 * without that, the shortcode shows the SKUs given.
 *
 * @package WeftmarkCore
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
function weftmark_core_compare_products( $skus = '', $allow_shopper = true ) {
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
 * Comparison rows.
 *
 * @return array label => callable( WC_Product ): string (HTML)
 */
function weftmark_core_compare_rows() {
	$care_opts = weftmark_core_care_options();
	$dash      = static function ( $v ) {
		return '' !== trim( (string) $v ) ? esc_html( $v ) : '—';
	};
	return (array) apply_filters(
		'weftmark_compare_rows',
		array(
			__( 'Price', 'weftmark-core' )          => static function ( $p ) {
				return $p->get_price_html();
			},
			__( 'Region & maker', 'weftmark-core' ) => static function ( $p ) use ( $dash ) {
				return $dash( trim( weftmark_core_term_list( $p->get_id(), 'wm_region' ) . ' · ' . weftmark_core_term_list( $p->get_id(), 'wm_maker' ), ' ·' ) );
			},
			__( 'Craft', 'weftmark-core' )          => static function ( $p ) use ( $dash ) {
				return $dash( $p->get_meta( '_wm_craftnote' ) ? $p->get_meta( '_wm_craftnote' ) : weftmark_core_term_list( $p->get_id(), 'wm_craft' ) );
			},
			__( 'Fabric', 'weftmark-core' )         => static function ( $p ) use ( $dash ) {
				return $dash( $p->get_meta( '_wm_fabric' ) );
			},
			__( 'Fit', 'weftmark-core' )            => static function ( $p ) use ( $dash ) {
				$fit = weftmark_core_fit_html( $p->get_id(), true );
				return $dash( $p->get_meta( '_wm_fit' ) ) . ( $fit ? '<br><small>' . $fit . '</small>' : '' );
			},
			__( 'Sizes', 'weftmark-core' )          => static function ( $p ) use ( $dash ) {
				return $dash( weftmark_core_size_range( $p ) );
			},
			__( 'Hand work', 'weftmark-core' )      => static function ( $p ) use ( $dash ) {
				return $dash( weftmark_core_days_label( $p ) );
			},
			__( 'Maker’s share', 'weftmark-core' )  => static function ( $p ) {
				$share = (int) $p->get_meta( '_wm_share' );
				$parts = weftmark_core_price_breakdown( $p );
				if ( ! $share || ! $parts ) {
					return '—';
				}
				return '<strong>' . esc_html( $share ) . '%</strong> · ' . wc_price( $parts['maker']['amount'], array( 'decimals' => 0 ) );
			},
			__( 'Care', 'weftmark-core' )           => static function ( $p ) use ( $care_opts ) {
				$c = $p->get_meta( '_wm_care' );
				return esc_html( $c && isset( $care_opts[ $c ] ) ? $care_opts[ $c ] : '—' );
			},
			__( 'Try at home', 'weftmark-core' )    => static function ( $p ) {
				return 'yes' === $p->get_meta( '_wm_tryon' ) ? esc_html__( 'Yes, free', 'weftmark-core' ) : '—';
			},
			__( 'Rating', 'weftmark-core' )         => static function ( $p ) {
				return $p->get_review_count() ? weftmark_core_stars( $p->get_average_rating() ) . ' <small>(' . (int) $p->get_review_count() . ')</small>' : '—';
			},
		)
	);
}

/**
 * Comparison table.
 *
 * @param array $atts Attributes.
 * @return string
 */
function weftmark_core_compare_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'skus'    => '',
			'title'   => '',
			'shopper' => 'yes',
		),
		$atts,
		'weftmark_compare'
	);
	list( $products, $shopper ) = weftmark_core_compare_products( $atts['skus'], 'no' !== $atts['shopper'] );
	if ( ! $products ) {
		return '<p class="wm-notice">' . esc_html__( 'Tap “Compare” on up to four pieces in the shop to line them up here.', 'weftmark-core' ) . '</p>';
	}
	$rows = weftmark_core_compare_rows();

	ob_start();
	?>
	<div class="wm-compare" id="wm-compare">
		<?php if ( $atts['title'] || $shopper ) : ?>
			<h3 class="wm-compare__title"><?php echo esc_html( $shopper ? __( 'Your comparison', 'weftmark-core' ) : $atts['title'] ); ?></h3>
		<?php endif; ?>
		<div class="wm-table-scroll" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Comparison table', 'weftmark-core' ); ?>">
			<table class="wm-compare-table">
				<thead>
					<tr>
						<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'weftmark-core' ); ?></span></th>
						<?php foreach ( $products as $p ) : ?>
							<th scope="col">
								<a href="<?php echo esc_url( $p->get_permalink() ); ?>" class="wm-compare__product">
									<span class="wm-compare__media"><?php echo weftmark_core_product_media( $p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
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
						<th scope="row"><span class="screen-reader-text"><?php esc_html_e( 'Buy', 'weftmark-core' ); ?></span></th>
						<?php foreach ( $products as $p ) : ?>
							<td>
								<?php if ( $p->is_purchasable() && $p->is_in_stock() && $p->is_type( 'simple' ) ) : ?>
									<a class="wm-btn wm-btn--small add_to_cart_button ajax_add_to_cart" href="<?php echo esc_url( $p->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $p->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $p->get_sku() ); ?>" rel="nofollow"><?php esc_html_e( 'Add to bag', 'weftmark-core' ); ?></a>
								<?php else : ?>
									<a class="wm-btn wm-btn--ghost wm-btn--small" href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php echo esc_html( $p->is_type( 'variable' ) ? __( 'Choose size', 'weftmark-core' ) : __( 'View', 'weftmark-core' ) ); ?></a>
								<?php endif; ?>
							</td>
						<?php endforeach; ?>
					</tr>
				</tbody>
			</table>
		</div>
		<?php if ( $shopper ) : ?>
			<p class="wm-small"><a href="<?php echo esc_url( remove_query_arg( 'compare' ) ); ?>" data-wm-compare-clear><?php esc_html_e( 'Clear comparison', 'weftmark-core' ); ?></a></p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'weftmark_compare', 'weftmark_core_compare_shortcode' );
