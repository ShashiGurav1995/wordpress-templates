<?php
/**
 * Pantry Box plans: [crumbwright_plans].
 * Each plan links to a hidden simple product found by SKU (CW-PLAN-*-M monthly, CW-PLAN-*-Q quarterly),
 * so checkout works out of the box. Swap them for WooCommerce Subscriptions products for recurring billing.
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plan definitions (filterable).
 *
 * @return array
 */
function crumbwright_core_plans() {
	return apply_filters(
		'crumbwright_plans',
		array(
			'starter' => array(
				'name'      => __( 'Weekend Baker', 'crumbwright-core' ),
				'tagline'   => __( 'Two specialty ingredients and a tested recipe card each month.', 'crumbwright-core' ),
				'monthly'   => 24,
				'quarterly' => 65,
				'features'  => array(
					__( '2 full-size specialty ingredients', 'crumbwright-core' ),
					__( 'Recipe card written by our pastry team', 'crumbwright-core' ),
					__( '5% off everything in the shop', 'crumbwright-core' ),
					__( 'Skip or cancel any month', 'crumbwright-core' ),
				),
				'featured'  => false,
			),
			'bread'   => array(
				'name'      => __( 'Bread Bench', 'crumbwright-core' ),
				'tagline'   => __( 'Heritage flours, a rotating grain of the month and starter support.', 'crumbwright-core' ),
				'monthly'   => 39,
				'quarterly' => 105,
				'features'  => array(
					__( '3 kg of stone-milled & heritage flour', 'crumbwright-core' ),
					__( 'Grain-of-the-month + baker’s notes', 'crumbwright-core' ),
					__( 'Free sourdough starter clinic seat', 'crumbwright-core' ),
					__( '10% off everything in the shop', 'crumbwright-core' ),
					__( 'Free shipping on every box', 'crumbwright-core' ),
				),
				'featured'  => true,
			),
			'pastry'  => array(
				'name'      => __( 'Pastry Pro', 'crumbwright-core' ),
				'tagline'   => __( 'Couverture, real vanilla and pastry essentials in pro quantities.', 'crumbwright-core' ),
				'monthly'   => 59,
				'quarterly' => 159,
				'features'  => array(
					__( '1 kg couverture + a monthly pastry essential', 'crumbwright-core' ),
					__( 'Vanilla, nut paste or freeze-dried fruit rotation', 'crumbwright-core' ),
					__( 'Priority seats for lamination classes', 'crumbwright-core' ),
					__( '12% off everything in the shop', 'crumbwright-core' ),
					__( 'Free shipping + summer cold packs', 'crumbwright-core' ),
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
function crumbwright_core_plan_url( $sku ) {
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
function crumbwright_core_plans_shortcode() {
	$plans = crumbwright_core_plans();
	ob_start();
	?>
	<div class="cw-plans" data-cw-plans>
		<div class="cw-plan-toggle" role="radiogroup" aria-label="<?php esc_attr_e( 'Billing period', 'crumbwright-core' ); ?>">
			<label><input type="radio" name="cw_period" value="monthly" checked> <?php esc_html_e( 'Monthly', 'crumbwright-core' ); ?></label>
			<label><input type="radio" name="cw_period" value="quarterly"> <?php esc_html_e( 'Quarterly', 'crumbwright-core' ); ?> <em><?php esc_html_e( 'save ~10%', 'crumbwright-core' ); ?></em></label>
		</div>
		<div class="cw-plan-grid">
			<?php foreach ( $plans as $slug => $plan ) : ?>
				<?php
				$sku_m = 'CW-PLAN-' . strtoupper( $slug ) . '-M';
				$sku_q = 'CW-PLAN-' . strtoupper( $slug ) . '-Q';
				?>
				<article class="cw-plan<?php echo $plan['featured'] ? ' is-featured' : ''; ?>">
					<?php if ( $plan['featured'] ) : ?>
						<span class="cw-plan__flag"><?php esc_html_e( 'Most loved', 'crumbwright-core' ); ?></span>
					<?php endif; ?>
					<h3><?php echo esc_html( $plan['name'] ); ?></h3>
					<p><?php echo esc_html( $plan['tagline'] ); ?></p>
					<p class="cw-plan__price" data-period="monthly">
						<strong><?php echo wp_kses_post( wc_price( $plan['monthly'], array( 'decimals' => 0 ) ) ); ?></strong> <span><?php esc_html_e( '/ month', 'crumbwright-core' ); ?></span>
					</p>
					<p class="cw-plan__price" data-period="quarterly" hidden>
						<strong><?php echo wp_kses_post( wc_price( $plan['quarterly'], array( 'decimals' => 0 ) ) ); ?></strong> <span><?php esc_html_e( '/ quarter (3 boxes)', 'crumbwright-core' ); ?></span>
					</p>
					<ul>
						<?php foreach ( $plan['features'] as $feature ) : ?>
							<li><?php echo esc_html( $feature ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a class="cw-btn<?php echo $plan['featured'] ? '' : ' cw-btn--ghost'; ?>" data-period="monthly" href="<?php echo esc_url( crumbwright_core_plan_url( $sku_m ) ); ?>"><?php esc_html_e( 'Start monthly', 'crumbwright-core' ); ?></a>
					<a class="cw-btn<?php echo $plan['featured'] ? '' : ' cw-btn--ghost'; ?>" data-period="quarterly" hidden href="<?php echo esc_url( crumbwright_core_plan_url( $sku_q ) ); ?>"><?php esc_html_e( 'Start quarterly', 'crumbwright-core' ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="cw-small cw-center"><?php esc_html_e( 'Boxes ship on the 1st business day of each month. Skip, swap or cancel from My Account before the 25th.', 'crumbwright-core' ); ?></p>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'crumbwright_plans', 'crumbwright_core_plans_shortcode' );

/**
 * Bulk tiers table: [crumbwright_bulk_table].
 *
 * @return string
 */
function crumbwright_core_bulk_table_shortcode() {
	$tiers = array_reverse( crumbwright_core_bulk_tiers(), true );
	$out   = '<table class="cw-tier-table"><thead><tr><th>' . esc_html__( 'Same item in cart', 'crumbwright-core' ) . '</th><th>' . esc_html__( 'You save', 'crumbwright-core' ) . '</th></tr></thead><tbody>';
	$out  .= '<tr><td>1–' . ( (int) key( $tiers ) - 1 ) . '</td><td>' . esc_html__( 'Everyday price', 'crumbwright-core' ) . '</td></tr>';
	foreach ( $tiers as $min => $pct ) {
		/* translators: %d: quantity */
		$out .= '<tr><td>' . esc_html( sprintf( __( '%d or more', 'crumbwright-core' ), $min ) ) . '</td><td><strong>' . esc_html( number_format_i18n( $pct ) ) . '%</strong></td></tr>';
	}
	$out .= '</tbody></table>';
	return $out;
}
add_shortcode( 'crumbwright_bulk_table', 'crumbwright_core_bulk_table_shortcode' );
