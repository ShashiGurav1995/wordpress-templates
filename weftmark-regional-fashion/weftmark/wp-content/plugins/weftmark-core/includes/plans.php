<?php
/**
 * Weftmark Circle membership: [weftmark_plans] and [weftmark_bundle_table].
 * Each paid tier links to a hidden simple product found by SKU (WM-PLAN-*-M monthly, WM-PLAN-*-Y yearly),
 * so checkout works out of the box. A paid order grants the tier to the customer's account until it lapses;
 * members then get their discount, free hem tailoring and free standard shipping automatically.
 * Swap the products for WooCommerce Subscriptions for recurring billing.
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plan definitions (filterable). monthly / yearly prices; discount = member % off.
 *
 * @return array
 */
function weftmark_core_plans() {
	return apply_filters(
		'weftmark_plans',
		array(
			'friend' => array(
				'name'     => __( 'Friend', 'weftmark-core' ),
				'tagline'  => __( 'A free account: save sizes, track orders, review what you wear.', 'weftmark-core' ),
				'monthly'  => 0,
				'yearly'   => 0,
				'discount' => 0,
				'features' => array(
					__( 'Free Home Try-On boxes in 9 cities', 'weftmark-core' ),
					__( 'Your sizes and wishlist saved', 'weftmark-core' ),
					__( 'The Loom Letter: new regional drops', 'weftmark-core' ),
				),
				'featured' => false,
			),
			'circle' => array(
				'name'     => __( 'Circle', 'weftmark-core' ),
				'tagline'  => __( 'For people who’d rather buy fewer, better, traceable clothes.', 'weftmark-core' ),
				'monthly'  => 199,
				'yearly'   => 1990,
				'discount' => 5,
				'features' => array(
					__( '5% off everything, on top of wardrobe savings', 'weftmark-core' ),
					__( 'Free standard shipping on every order', 'weftmark-core' ),
					__( 'Free hem tailoring', 'weftmark-core' ),
					__( 'Members-only studio fitting evenings', 'weftmark-core' ),
					__( '48-hour early access to small-batch drops', 'weftmark-core' ),
				),
				'featured' => true,
			),
			'patron' => array(
				'name'     => __( 'Patron', 'weftmark-core' ),
				'tagline'  => __( 'Back the looms directly — and come and meet them.', 'weftmark-core' ),
				'monthly'  => 499,
				'yearly'   => 4990,
				'discount' => 10,
				'features' => array(
					__( '10% off everything', 'weftmark-core' ),
					__( 'Everything in Circle', 'weftmark-core' ),
					__( 'A free saree draping or maker workshop seat each year', 'weftmark-core' ),
					__( '₹100 a month added to the artisans’ healthcare fund', 'weftmark-core' ),
					__( 'Invitation to our annual maker-village trip', 'weftmark-core' ),
				),
				'featured' => false,
			),
		)
	);
}

/**
 * Add-to-cart (or account) URL for a plan.
 *
 * @param string $slug   Plan slug.
 * @param string $period M or Y.
 * @return string
 */
function weftmark_core_plan_url( $slug, $period = 'M' ) {
	$plans = weftmark_core_plans();
	if ( empty( $plans[ $slug ]['monthly'] ) ) {
		return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_registration_url();
	}
	$id = function_exists( 'wc_get_product_id_by_sku' ) ? wc_get_product_id_by_sku( 'WM-PLAN-' . strtoupper( $slug ) . '-' . $period ) : 0;
	if ( $id ) {
		return add_query_arg( 'add-to-cart', $id, wc_get_cart_url() );
	}
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

/**
 * Active membership tier for a user ('' when none or lapsed).
 *
 * @param int $user_id User id (0 = current user).
 * @return string
 */
function weftmark_core_member_tier( $user_id = 0 ) {
	$user_id = $user_id ? $user_id : get_current_user_id();
	if ( ! $user_id ) {
		return '';
	}
	$tier  = (string) get_user_meta( $user_id, 'wm_circle_tier', true );
	$until = (int) get_user_meta( $user_id, 'wm_circle_until', true );
	$plans = weftmark_core_plans();
	return ( $tier && isset( $plans[ $tier ] ) && $until > time() ) ? $tier : '';
}

/**
 * Grant (or extend) a tier when an order containing a plan is paid.
 *
 * @param int $order_id Order id.
 */
function weftmark_core_grant_membership( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || ! $order->get_customer_id() || $order->get_meta( '_wm_plan_granted' ) ) {
		return;
	}
	$user_id = $order->get_customer_id();
	foreach ( $order->get_items() as $item ) {
		$product = $item->get_product();
		$sku     = $product ? (string) $product->get_sku() : '';
		if ( ! preg_match( '/^WM-PLAN-([A-Z]+)-(M|Y)$/', $sku, $m ) ) {
			continue;
		}
		$slug  = strtolower( $m[1] );
		$days  = 'Y' === $m[2] ? 365 : 31;
		$from  = max( time(), (int) get_user_meta( $user_id, 'wm_circle_until', true ) );
		$until = $from + $days * DAY_IN_SECONDS * max( 1, (int) $item->get_quantity() );
		update_user_meta( $user_id, 'wm_circle_tier', $slug );
		update_user_meta( $user_id, 'wm_circle_until', $until );
		$order->update_meta_data( '_wm_plan_granted', $slug );
		/* translators: 1: tier, 2: date */
		$order->add_order_note( sprintf( __( 'Weftmark %1$s membership active until %2$s.', 'weftmark-core' ), ucfirst( $slug ), wp_date( get_option( 'date_format' ), $until ) ) );
		$order->save();
		break;
	}
}
add_action( 'woocommerce_order_status_processing', 'weftmark_core_grant_membership' );
add_action( 'woocommerce_order_status_completed', 'weftmark_core_grant_membership' );

/**
 * Plans need an account, so require one at checkout when a plan is in the cart.
 *
 * @param bool $required Registration required.
 * @return bool
 */
function weftmark_core_plan_requires_account( $required ) {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		foreach ( WC()->cart->get_cart() as $item ) {
			if ( isset( $item['data'] ) && 0 === strpos( (string) $item['data']->get_sku(), 'WM-PLAN-' ) ) {
				return true;
			}
		}
	}
	return $required;
}
add_filter( 'woocommerce_checkout_registration_required', 'weftmark_core_plan_requires_account' );

/**
 * Member perks in the cart: discount and free tailoring (refunds the tailoring fee as a credit line).
 *
 * @param WC_Cart $cart Cart.
 */
function weftmark_core_member_fees( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}
	$tier = weftmark_core_member_tier();
	if ( ! $tier ) {
		return;
	}
	$plans    = weftmark_core_plans();
	$pct      = (float) $plans[ $tier ]['discount'];
	$base     = 0.0;
	$tailored = 0;
	foreach ( $cart->get_cart() as $item ) {
		$product = isset( $item['data'] ) ? $item['data'] : null;
		if ( $product && 0 !== strpos( (string) $product->get_sku(), 'WM-PLAN-' ) ) {
			$base += (float) $item['line_subtotal'];
		}
		if ( ! empty( $item['wm_tailor'] ) ) {
			$tailored += (int) $item['quantity'];
		}
	}
	if ( $pct > 0 && $base > 0 ) {
		/* translators: 1: tier name, 2: percent */
		$cart->add_fee( sprintf( __( '%1$s member (%2$s%%)', 'weftmark-core' ), $plans[ $tier ]['name'], number_format_i18n( $pct ) ), -1 * round( $base * $pct / 100, wc_get_price_decimals() ), false );
	}
	if ( $tailored && weftmark_core_tailor_fee() > 0 ) {
		$cart->add_fee( __( 'Free tailoring for members', 'weftmark-core' ), -1 * $tailored * weftmark_core_tailor_fee(), true );
	}
}
add_action( 'woocommerce_cart_calculate_fees', 'weftmark_core_member_fees', 20 );

/**
 * Members ship free: zero the flat rate.
 *
 * @param array $rates Rates.
 * @return array
 */
function weftmark_core_member_shipping( $rates ) {
	if ( ! weftmark_core_member_tier() ) {
		return $rates;
	}
	foreach ( $rates as $rate ) {
		if ( 'flat_rate' === $rate->get_method_id() ) {
			$rate->set_cost( 0 );
			$rate->set_taxes( array() );
			/* translators: %s: rate label */
			$rate->set_label( sprintf( __( '%s — free for members', 'weftmark-core' ), $rate->get_label() ) );
		}
	}
	return $rates;
}
add_filter( 'woocommerce_package_rates', 'weftmark_core_member_shipping', 110 );

/**
 * Shortcode output.
 *
 * @return string
 */
function weftmark_core_plans_shortcode() {
	$plans   = weftmark_core_plans();
	$current = weftmark_core_member_tier();
	ob_start();
	?>
	<div class="wm-plans" data-wm-plans>
		<div class="wm-plan-toggle" role="radiogroup" aria-label="<?php esc_attr_e( 'Billing period', 'weftmark-core' ); ?>">
			<label><input type="radio" name="wm_period" value="monthly" checked> <?php esc_html_e( 'Monthly', 'weftmark-core' ); ?></label>
			<label><input type="radio" name="wm_period" value="yearly"> <?php esc_html_e( 'Yearly', 'weftmark-core' ); ?> <em><?php esc_html_e( '2 months free', 'weftmark-core' ); ?></em></label>
		</div>
		<div class="wm-plan-grid">
			<?php foreach ( $plans as $slug => $plan ) : ?>
				<?php $free = empty( $plan['monthly'] ); ?>
				<article class="wm-plan<?php echo $plan['featured'] ? ' is-featured' : ''; ?>">
					<?php if ( $current === $slug ) : ?>
						<span class="wm-plan__flag"><?php esc_html_e( 'Your plan', 'weftmark-core' ); ?></span>
					<?php elseif ( $plan['featured'] ) : ?>
						<span class="wm-plan__flag"><?php esc_html_e( 'Most chosen', 'weftmark-core' ); ?></span>
					<?php endif; ?>
					<h3><?php echo esc_html( $plan['name'] ); ?></h3>
					<p><?php echo esc_html( $plan['tagline'] ); ?></p>
					<?php if ( $free ) : ?>
						<p class="wm-plan__price"><strong><?php esc_html_e( 'Free', 'weftmark-core' ); ?></strong> <span><?php esc_html_e( 'forever', 'weftmark-core' ); ?></span></p>
					<?php else : ?>
						<p class="wm-plan__price" data-period="monthly">
							<strong><?php echo wp_kses_post( wc_price( $plan['monthly'], array( 'decimals' => 0 ) ) ); ?></strong> <span><?php esc_html_e( '/ month', 'weftmark-core' ); ?></span>
						</p>
						<p class="wm-plan__price" data-period="yearly" hidden>
							<strong><?php echo wp_kses_post( wc_price( $plan['yearly'], array( 'decimals' => 0 ) ) ); ?></strong> <span><?php esc_html_e( '/ year', 'weftmark-core' ); ?></span>
						</p>
					<?php endif; ?>
					<ul>
						<?php foreach ( $plan['features'] as $feature ) : ?>
							<li><?php echo esc_html( $feature ); ?></li>
						<?php endforeach; ?>
					</ul>
					<?php if ( $free ) : ?>
						<a class="wm-btn wm-btn--ghost" href="<?php echo esc_url( weftmark_core_plan_url( $slug ) ); ?>"><?php echo is_user_logged_in() ? esc_html__( 'Go to my account', 'weftmark-core' ) : esc_html__( 'Create a free account', 'weftmark-core' ); ?></a>
					<?php else : ?>
						<a class="wm-btn<?php echo $plan['featured'] ? '' : ' wm-btn--ghost'; ?>" data-period="monthly" href="<?php echo esc_url( weftmark_core_plan_url( $slug, 'M' ) ); ?>" rel="nofollow"><?php esc_html_e( 'Join monthly', 'weftmark-core' ); ?></a>
						<a class="wm-btn<?php echo $plan['featured'] ? '' : ' wm-btn--ghost'; ?>" data-period="yearly" hidden href="<?php echo esc_url( weftmark_core_plan_url( $slug, 'Y' ) ); ?>" rel="nofollow"><?php esc_html_e( 'Join yearly', 'weftmark-core' ); ?></a>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="wm-small wm-center"><?php esc_html_e( 'Perks apply automatically when you’re signed in. Cancel any time from your account — no questions, no clawbacks.', 'weftmark-core' ); ?></p>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'weftmark_plans', 'weftmark_core_plans_shortcode' );

/**
 * Wardrobe tiers table: [weftmark_bundle_table].
 *
 * @return string
 */
function weftmark_core_bundle_table_shortcode() {
	$tiers = array_reverse( weftmark_core_bundle_tiers(), true );
	$out   = '<table class="wm-tier-table"><thead><tr><th>' . esc_html__( 'Different pieces in your bag', 'weftmark-core' ) . '</th><th>' . esc_html__( 'You save', 'weftmark-core' ) . '</th></tr></thead><tbody>';
	$out  .= '<tr><td>1–' . ( (int) key( $tiers ) - 1 ) . '</td><td>' . esc_html__( 'Everyday price', 'weftmark-core' ) . '</td></tr>';
	foreach ( $tiers as $min => $pct ) {
		/* translators: %d: quantity */
		$out .= '<tr><td>' . esc_html( sprintf( __( '%d or more', 'weftmark-core' ), $min ) ) . '</td><td><strong>' . esc_html( number_format_i18n( $pct ) ) . '%</strong></td></tr>';
	}
	$out .= '</tbody></table>';
	return $out;
}
add_shortcode( 'weftmark_bundle_table', 'weftmark_core_bundle_table_shortcode' );
