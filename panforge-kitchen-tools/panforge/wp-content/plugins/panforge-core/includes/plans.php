<?php
/**
 * Keep Sharp sharpening plans: [panforge_plans].
 * Each plan links to a hidden simple product found by SKU (PF-PLAN-*-M monthly, PF-PLAN-*-Q yearly),
 * so checkout works out of the box. Swap them for WooCommerce Subscriptions products for recurring billing.
 *
 * @package PanforgeCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plan definitions (filterable). Prices: monthly and yearly (12 months for the price of ~10).
 *
 * @return array
 */
function panforge_core_plans() {
	return apply_filters(
		'panforge_plans',
		array(
			'home' => array(
				'name'      => __( 'Home Edge', 'panforge-core' ),
				'tagline'   => __( 'For the two or three knives that do all the work.', 'panforge-core' ),
				'monthly'   => 9,
				'quarterly' => 90,
				'features'  => array(
					__( '3 knives sharpened every quarter', 'panforge-core' ),
					__( 'Prepaid, padded post-in sleeve', 'panforge-core' ),
					__( '5% off everything in the shop', 'panforge-core' ),
					__( 'Pause or cancel any month', 'panforge-core' ),
				),
				'featured'  => false,
			),
			'cook' => array(
				'name'      => __( 'Cook’s Edge', 'panforge-core' ),
				'tagline'   => __( 'A full block kept sharp, plus a seat in a knife-skills class.', 'panforge-core' ),
				'monthly'   => 19,
				'quarterly' => 190,
				'features'  => array(
					__( '6 knives sharpened every quarter', 'panforge-core' ),
					__( 'Scissors & peelers included', 'panforge-core' ),
					__( 'One free Knife Skills 101 seat a year', 'panforge-core' ),
					__( '10% off everything in the shop', 'panforge-core' ),
					__( 'Free shipping on every order', 'panforge-core' ),
				),
				'featured'  => true,
			),
			'pro'  => array(
				'name'      => __( 'Line Cook', 'panforge-core' ),
				'tagline'   => __( 'For chefs, caterers and the seriously obsessed.', 'panforge-core' ),
				'monthly'   => 39,
				'quarterly' => 390,
				'features'  => array(
					__( 'Up to 12 knives every month', 'panforge-core' ),
					__( 'Chip & tip repair, re-profiling', 'panforge-core' ),
					__( '48-hour turnaround', 'panforge-core' ),
					__( '12% off everything in the shop', 'panforge-core' ),
					__( 'Free shipping + priority class seats', 'panforge-core' ),
				),
				'featured'  => false,
			),
		)
	);
}

/**
 * Add-to-cart (or shop) URL for a plan SKU.
 *
 * @param string $sku SKU.
 * @return string
 */
function panforge_core_plan_url( $sku ) {
	$id = function_exists( 'wc_get_product_id_by_sku' ) ? wc_get_product_id_by_sku( $sku ) : 0;
	if ( $id ) {
		return add_query_arg( 'add-to-cart', $id, wc_get_cart_url() );
	}
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

/**
 * Shortcode output.
 *
 * @return string
 */
function panforge_core_plans_shortcode() {
	$plans = panforge_core_plans();
	ob_start();
	?>
	<div class="pf-plans" data-pf-plans>
		<div class="pf-plan-toggle" role="radiogroup" aria-label="<?php esc_attr_e( 'Billing period', 'panforge-core' ); ?>">
			<label><input type="radio" name="pf_period" value="monthly" checked> <?php esc_html_e( 'Monthly', 'panforge-core' ); ?></label>
			<label><input type="radio" name="pf_period" value="quarterly"> <?php esc_html_e( 'Yearly', 'panforge-core' ); ?> <em><?php esc_html_e( '2 months free', 'panforge-core' ); ?></em></label>
		</div>
		<div class="pf-plan-grid">
			<?php foreach ( $plans as $slug => $plan ) : ?>
				<?php
				$sku_m = 'PF-PLAN-' . strtoupper( $slug ) . '-M';
				$sku_q = 'PF-PLAN-' . strtoupper( $slug ) . '-Q';
				?>
				<article class="pf-plan<?php echo $plan['featured'] ? ' is-featured' : ''; ?>">
					<?php if ( $plan['featured'] ) : ?>
						<span class="pf-plan__flag"><?php esc_html_e( 'Most chosen', 'panforge-core' ); ?></span>
					<?php endif; ?>
					<h3><?php echo esc_html( $plan['name'] ); ?></h3>
					<p><?php echo esc_html( $plan['tagline'] ); ?></p>
					<p class="pf-plan__price" data-period="monthly">
						<strong><?php echo wp_kses_post( wc_price( $plan['monthly'], array( 'decimals' => 0 ) ) ); ?></strong> <span><?php esc_html_e( '/ month', 'panforge-core' ); ?></span>
					</p>
					<p class="pf-plan__price" data-period="quarterly" hidden>
						<strong><?php echo wp_kses_post( wc_price( $plan['quarterly'], array( 'decimals' => 0 ) ) ); ?></strong> <span><?php esc_html_e( '/ year', 'panforge-core' ); ?></span>
					</p>
					<ul>
						<?php foreach ( $plan['features'] as $feature ) : ?>
							<li><?php echo esc_html( $feature ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a class="pf-btn<?php echo $plan['featured'] ? '' : ' pf-btn--ghost'; ?>" data-period="monthly" href="<?php echo esc_url( panforge_core_plan_url( $sku_m ) ); ?>"><?php esc_html_e( 'Start monthly', 'panforge-core' ); ?></a>
					<a class="pf-btn<?php echo $plan['featured'] ? '' : ' pf-btn--ghost'; ?>" data-period="quarterly" hidden href="<?php echo esc_url( panforge_core_plan_url( $sku_q ) ); ?>"><?php esc_html_e( 'Start yearly', 'panforge-core' ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="pf-small pf-center"><?php esc_html_e( 'We email a prepaid sleeve when your knives are due. Sharpened, inspected and back in your drawer within 5 working days.', 'panforge-core' ); ?></p>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'panforge_plans', 'panforge_core_plans_shortcode' );

/**
 * Build-a-kit tiers table: [panforge_bulk_table].
 *
 * @return string
 */
function panforge_core_bulk_table_shortcode() {
	$tiers = array_reverse( panforge_core_bulk_tiers(), true );
	$out   = '<table class="pf-tier-table"><thead><tr><th>' . esc_html__( 'Different tools in cart', 'panforge-core' ) . '</th><th>' . esc_html__( 'You save', 'panforge-core' ) . '</th></tr></thead><tbody>';
	$out  .= '<tr><td>1–' . ( (int) key( $tiers ) - 1 ) . '</td><td>' . esc_html__( 'Everyday price', 'panforge-core' ) . '</td></tr>';
	foreach ( $tiers as $min => $pct ) {
		/* translators: %d: quantity */
		$out .= '<tr><td>' . esc_html( sprintf( __( '%d or more', 'panforge-core' ), $min ) ) . '</td><td><strong>' . esc_html( number_format_i18n( $pct ) ) . '%</strong></td></tr>';
	}
	$out .= '</tbody></table>';
	return $out;
}
add_shortcode( 'panforge_bulk_table', 'panforge_core_bulk_table_shortcode' );
