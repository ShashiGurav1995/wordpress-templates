<?php
/**
 * Autoship plans pricing grid: [seedlark_plans].
 * Each plan links to a WooCommerce product by SKU (created by the demo setup as hidden products).
 * For true recurring billing, convert those products with WooCommerce Subscriptions — the grid keeps working.
 *
 * @package SeedlarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plan definitions (filterable).
 *
 * @return array
 */
function seedlark_core_plans() {
	return apply_filters(
		'seedlark_plans',
		array(
			'seedling'  => array(
				'name'     => __( 'Seedling Box', 'seedlark-core' ),
				'tagline'  => __( 'Balconies, patios and first gardens', 'seedlark-core' ),
				'monthly'  => 24,
				'season'   => 66,
				'sku'      => 'SL-PLAN-SEEDLING',
				'featured' => false,
				'features' => array(
					__( '3–4 seasonal seed packets', 'seedlark-core' ),
					__( 'Liquid kelp & fish feed refill', 'seedlark-core' ),
					__( 'Monthly planting card for your zone', 'seedlark-core' ),
					__( 'Free shipping on every box', 'seedlark-core' ),
				),
			),
			'grower'    => array(
				'name'     => __( 'Grower Box', 'seedlark-core' ),
				'tagline'  => __( '2–4 raised beds', 'seedlark-core' ),
				'monthly'  => 42,
				'season'   => 115,
				'sku'      => 'SL-PLAN-GROWER',
				'featured' => true,
				'features' => array(
					__( 'Everything in Seedling', 'seedlark-core' ),
					__( 'Granular feed or worm castings each month', 'seedlark-core' ),
					__( 'Seasonal pest-control essential', 'seedlark-core' ),
					__( 'One free 20-min grower call per season', 'seedlark-core' ),
				),
			),
			'homestead' => array(
				'name'     => __( 'Homestead Box', 'seedlark-core' ),
				'tagline'  => __( 'Big plots and serious harvests', 'seedlark-core' ),
				'monthly'  => 68,
				'season'   => 185,
				'sku'      => 'SL-PLAN-HOMESTEAD',
				'featured' => false,
				'features' => array(
					__( 'Everything in Grower', 'seedlark-core' ),
					__( 'Bulk compost or soil amendment drop', 'seedlark-core' ),
					__( 'Cover-crop seed in fall', 'seedlark-core' ),
					__( 'Free soil test each spring', 'seedlark-core' ),
				),
			),
		)
	);
}

/**
 * Resolve price + CTA for one billing variant of a plan.
 *
 * @param array  $plan Plan.
 * @param string $mode monthly|season.
 * @return array{price:string,url:string}
 */
function seedlark_core_plan_variant( $plan, $mode ) {
	$sku   = 'season' === $mode ? $plan['sku'] . '-SEASON' : $plan['sku'];
	$price = 'season' === $mode ? $plan['season'] : $plan['monthly'];
	$url   = seedlark_core_page_url( 'booking' );
	if ( function_exists( 'wc_get_product_id_by_sku' ) ) {
		$pid     = wc_get_product_id_by_sku( $sku );
		$product = $pid ? wc_get_product( $pid ) : null;
		if ( $product && $product->is_purchasable() ) {
			$price = (float) $product->get_price();
			$url   = add_query_arg( 'add-to-cart', $pid, wc_get_cart_url() );
		}
	}
	$formatted = function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( $price, array( 'decimals' => ( floor( $price ) == $price ) ? 0 : 2 ) ) ) : '$' . $price; // phpcs:ignore Universal.Operators.StrictComparisons
	return array(
		'price' => $formatted,
		'url'   => $url,
	);
}

/**
 * Shortcode.
 *
 * @return string
 */
function seedlark_core_plans_shortcode() {
	ob_start();
	?>
	<div class="sl-plans-wrap">
		<div class="sl-billing-toggle" role="group" aria-label="<?php esc_attr_e( 'Billing period', 'seedlark-core' ); ?>">
			<button type="button" data-billing="monthly" aria-pressed="true"><?php esc_html_e( 'Monthly', 'seedlark-core' ); ?></button>
			<button type="button" data-billing="season" aria-pressed="false"><?php esc_html_e( 'Prepay a season · save more', 'seedlark-core' ); ?></button>
		</div>
		<div class="sl-plans" data-billing="monthly">
			<?php foreach ( seedlark_core_plans() as $plan ) : ?>
				<?php
				$monthly = seedlark_core_plan_variant( $plan, 'monthly' );
				$season  = seedlark_core_plan_variant( $plan, 'season' );
				?>
				<article class="sl-plan<?php echo $plan['featured'] ? ' sl-plan--featured' : ''; ?>">
					<?php if ( $plan['featured'] ) : ?>
						<span class="sl-plan__flag"><?php esc_html_e( 'Most popular', 'seedlark-core' ); ?></span>
					<?php endif; ?>
					<h3><?php echo esc_html( $plan['name'] ); ?></h3>
					<p style="color:var(--sl-muted);margin:0"><?php echo esc_html( $plan['tagline'] ); ?></p>
					<div class="sl-plan__price is-monthly"><?php echo esc_html( $monthly['price'] ); ?> <small><?php esc_html_e( '/ month', 'seedlark-core' ); ?></small></div>
					<div class="sl-plan__price is-season"><?php echo esc_html( $season['price'] ); ?> <small><?php esc_html_e( '/ season (3 boxes)', 'seedlark-core' ); ?></small></div>
					<ul class="sl-checklist">
						<?php foreach ( $plan['features'] as $feature ) : ?>
							<li><?php echo esc_html( $feature ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a class="sl-btn is-monthly<?php echo $plan['featured'] ? '' : ' sl-btn--ghost'; ?>" href="<?php echo esc_url( $monthly['url'] ); ?>"><?php esc_html_e( 'Start monthly', 'seedlark-core' ); ?></a>
					<a class="sl-btn is-season<?php echo $plan['featured'] ? '' : ' sl-btn--ghost'; ?>" href="<?php echo esc_url( $season['url'] ); ?>"><?php esc_html_e( 'Prepay this season', 'seedlark-core' ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'seedlark_plans', 'seedlark_core_plans_shortcode' );
