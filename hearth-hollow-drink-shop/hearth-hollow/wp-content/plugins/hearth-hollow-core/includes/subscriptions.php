<?php
/**
 * Drink subscriptions without a third-party plugin.
 *
 * Flow: the [hearth_subscription_builder] form adds the first delivery to the cart with
 * `hh_sub` cart-item data → subscriber pricing is applied in the cart → on checkout the
 * line items keep the delivery details and one row per subscription is written to
 * {prefix}hh_subscriptions → customers pause/skip/cancel from My account, and the team
 * creates renewal orders (payment link sent by WooCommerce) from the admin screen.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function hearth_hollow_core_frequencies() {
	return array( 2 => __( 'Every 2 weeks', 'hearth-hollow-core' ), 3 => __( 'Every 3 weeks', 'hearth-hollow-core' ), 4 => __( 'Every 4 weeks', 'hearth-hollow-core' ), 6 => __( 'Every 6 weeks', 'hearth-hollow-core' ) );
}

function hearth_hollow_core_grinds() {
	return array( 'whole-bean' => __( 'Whole bean', 'hearth-hollow-core' ), 'espresso' => __( 'Espresso grind', 'hearth-hollow-core' ), 'filter' => __( 'Filter / pour-over grind', 'hearth-hollow-core' ), 'french-press' => __( 'French press grind', 'hearth-hollow-core' ) );
}

function hearth_hollow_core_subscribable_products() {
	$products = wc_get_products( array(
		'status'     => 'publish',
		'limit'      => -1,
		'type'       => 'simple',
		'orderby'    => 'menu_order',
		'order'      => 'ASC',
		'meta_key'   => '_hearth_subscribable', // phpcs:ignore
		'meta_value' => 'yes', // phpcs:ignore
	) );
	// Coffee first, then tea, matcha and anything else; keep catalogue order within each group.
	$rank = function ( $p ) {
		foreach ( array( 'coffee', 'tea', 'matcha' ) as $i => $slug ) {
			if ( has_term( $slug, 'product_cat', $p->get_id() ) ) return $i;
		}
		return 9;
	};
	usort( $products, function ( $a, $b ) use ( $rank ) {
		return array( $rank( $a ), $a->get_menu_order(), $a->get_id() ) <=> array( $rank( $b ), $b->get_menu_order(), $b->get_id() );
	} );
	return $products;
}

function hearth_hollow_core_product_is_coffee( $product_id ) {
	return has_term( 'coffee', 'product_cat', $product_id );
}

/* ---------------------------------------------------------------- Builder */

function hearth_hollow_core_subscription_builder() {
	if ( ! function_exists( 'WC' ) ) return '';
	$products = hearth_hollow_core_subscribable_products();
	if ( ! $products ) return '<p class="hearth-note">' . esc_html__( 'Subscriptions open again soon.', 'hearth-hollow-core' ) . '</p>';
	$selected = isset( $_GET['product'] ) ? absint( $_GET['product'] ) : 0;
	$ids      = array_map( function ( $p ) { return $p->get_id(); }, $products );
	if ( ! in_array( $selected, $ids, true ) ) $selected = $ids[0];
	$one = (float) hearth_hollow_core_setting( 'sub_discount' );
	$two = (float) hearth_hollow_core_setting( 'sub_discount_two' );

	ob_start();
	?>
	<form id="build" class="hh-form hh-builder" method="post" action="<?php echo esc_url( wc_get_cart_url() ); ?>" data-one="<?php echo esc_attr( $one ); ?>" data-two="<?php echo esc_attr( $two ); ?>" data-currency="<?php echo esc_attr( html_entity_decode( get_woocommerce_currency_symbol() ) ); ?>">
		<input type="hidden" name="hh_subscribe" value="1">
		<fieldset class="hh-fieldset">
			<legend><?php esc_html_e( '1. Choose your regular', 'hearth-hollow-core' ); ?></legend>
			<div class="hh-sub-products">
				<?php foreach ( $products as $p ) : $is_coffee = hearth_hollow_core_product_is_coffee( $p->get_id() ); ?>
					<label class="hh-sub-product">
						<input type="radio" name="add-to-cart" value="<?php echo esc_attr( $p->get_id() ); ?>" data-price="<?php echo esc_attr( wc_get_price_to_display( $p ) ); ?>" data-coffee="<?php echo $is_coffee ? '1' : '0'; ?>" <?php checked( $selected, $p->get_id() ); ?> required>
						<span class="hh-sub-card">
							<?php echo $p->get_image( 'woocommerce_gallery_thumbnail' ); // phpcs:ignore ?>
							<span class="hh-sub-text"><strong><?php echo esc_html( $p->get_name() ); ?></strong><small><?php echo esc_html( get_post_meta( $p->get_id(), '_hearth_notes', true ) ); ?></small></span>
							<span class="hh-sub-price"><?php echo wp_kses_post( wc_price( wc_get_price_to_display( $p ) ) ); ?></span>
						</span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>
		<div class="hh-grid">
			<fieldset class="hh-fieldset">
				<legend><?php esc_html_e( '2. Bags per delivery', 'hearth-hollow-core' ); ?></legend>
				<div class="hh-choices hh-choices--row">
					<?php foreach ( array( 1, 2, 3 ) as $q ) : ?>
						<label class="hh-choice"><input type="radio" name="quantity" value="<?php echo esc_attr( $q ); ?>" <?php checked( 1, $q ); ?>><span><?php echo esc_html( $q ); ?></span></label>
					<?php endforeach; ?>
				</div>
				<p class="hh-help"><?php echo esc_html( sprintf( __( '%1$d%% off one bag, %2$d%% off when you subscribe to two or more.', 'hearth-hollow-core' ), $one, $two ) ); ?></p>
			</fieldset>
			<fieldset class="hh-fieldset">
				<legend><label for="hh-freq"><?php esc_html_e( '3. How often?', 'hearth-hollow-core' ); ?></label></legend>
				<select id="hh-freq" name="hh_sub_freq"><?php foreach ( hearth_hollow_core_frequencies() as $w => $l ) echo '<option value="' . esc_attr( $w ) . '"' . selected( 4, $w, false ) . '>' . esc_html( $l ) . '</option>'; ?></select>
				<div class="hh-grind-field">
					<label for="hh-grind"><?php esc_html_e( 'Grind', 'hearth-hollow-core' ); ?></label>
					<select id="hh-grind" name="hh_sub_grind"><?php foreach ( hearth_hollow_core_grinds() as $k => $l ) echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $l ) . '</option>'; ?></select>
				</div>
			</fieldset>
		</div>
		<div class="hh-sub-summary" aria-live="polite">
			<div><small><?php esc_html_e( 'Per delivery', 'hearth-hollow-core' ); ?></small><strong class="hh-sub-total">—</strong> <del class="hh-sub-was"></del></div>
			<button class="button button--dark" type="submit"><?php esc_html_e( 'Start with my first delivery →', 'hearth-hollow-core' ); ?></button>
		</div>
		<p class="hh-help"><?php esc_html_e( 'You pay for the first delivery today. Before each next one we email a payment link — pause, skip or cancel any time from My account.', 'hearth-hollow-core' ); ?></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'hearth_subscription_builder', 'hearth_hollow_core_subscription_builder' );

/** Attach subscription details when the builder form adds to the cart. */
function hearth_hollow_core_add_cart_item_data( $data, $product_id ) {
	if ( empty( $_POST['hh_subscribe'] ) ) return $data; // phpcs:ignore WordPress.Security.NonceVerification
	$product = wc_get_product( $product_id );
	if ( ! hearth_hollow_core_is_subscribable( $product ) ) return $data;
	$freq  = isset( $_POST['hh_sub_freq'] ) ? absint( $_POST['hh_sub_freq'] ) : 4; // phpcs:ignore
	$grind = isset( $_POST['hh_sub_grind'] ) ? sanitize_key( wp_unslash( $_POST['hh_sub_grind'] ) ) : ''; // phpcs:ignore
	if ( ! isset( hearth_hollow_core_frequencies()[ $freq ] ) ) $freq = 4;
	if ( ! hearth_hollow_core_product_is_coffee( $product_id ) || ! isset( hearth_hollow_core_grinds()[ $grind ] ) ) $grind = '';
	$data['hh_sub'] = array( 'freq' => $freq, 'grind' => $grind );
	return $data;
}
add_filter( 'woocommerce_add_cart_item_data', 'hearth_hollow_core_add_cart_item_data', 10, 2 );

function hearth_hollow_core_sub_redirect( $url ) {
	return empty( $_POST['hh_subscribe'] ) ? $url : wc_get_cart_url(); // phpcs:ignore
}
add_filter( 'woocommerce_add_to_cart_redirect', 'hearth_hollow_core_sub_redirect' );

/** Subscriber pricing: one discount for a single bag, a bigger one for 2+ bags across subscription lines. */
function hearth_hollow_core_sub_pricing( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) return;
	$bags = 0;
	foreach ( $cart->get_cart() as $item ) {
		if ( ! empty( $item['hh_sub'] ) ) $bags += (int) $item['quantity'];
	}
	if ( ! $bags ) return;
	$pct = $bags >= 2 ? (float) hearth_hollow_core_setting( 'sub_discount_two' ) : (float) hearth_hollow_core_setting( 'sub_discount' );
	foreach ( $cart->get_cart() as $key => $item ) {
		if ( empty( $item['hh_sub'] ) ) continue;
		$fresh = wc_get_product( $item['data']->get_id() );
		if ( ! $fresh ) continue;
		$item['data']->set_price( round( (float) $fresh->get_price( 'edit' ) * ( 1 - $pct / 100 ), wc_get_price_decimals() ) );
		$cart->cart_contents[ $key ]['hh_sub']['pct'] = $pct;
	}
}
add_action( 'woocommerce_before_calculate_totals', 'hearth_hollow_core_sub_pricing', 20 );

function hearth_hollow_core_sub_item_data( $data, $item ) {
	if ( empty( $item['hh_sub'] ) ) return $data;
	$freqs  = hearth_hollow_core_frequencies();
	$grinds = hearth_hollow_core_grinds();
	$data[] = array( 'key' => __( 'Subscription', 'hearth-hollow-core' ), 'value' => $freqs[ (int) $item['hh_sub']['freq'] ] ?? '' );
	if ( ! empty( $item['hh_sub']['grind'] ) ) $data[] = array( 'key' => __( 'Grind', 'hearth-hollow-core' ), 'value' => $grinds[ $item['hh_sub']['grind'] ] ?? '' );
	if ( ! empty( $item['hh_sub']['pct'] ) ) $data[] = array( 'key' => __( 'Subscriber saving', 'hearth-hollow-core' ), 'value' => (float) $item['hh_sub']['pct'] . '%' );
	return $data;
}
add_filter( 'woocommerce_get_item_data', 'hearth_hollow_core_sub_item_data', 10, 2 );

function hearth_hollow_core_sub_line_meta( $item, $cart_item_key, $values ) {
	if ( empty( $values['hh_sub'] ) ) return;
	$sub = $values['hh_sub'];
	$item->add_meta_data( __( 'Subscription', 'hearth-hollow-core' ), hearth_hollow_core_frequencies()[ (int) $sub['freq'] ] ?? '', true );
	if ( ! empty( $sub['grind'] ) ) $item->add_meta_data( __( 'Grind', 'hearth-hollow-core' ), hearth_hollow_core_grinds()[ $sub['grind'] ] ?? '', true );
	$item->add_meta_data( '_hh_sub_freq', (int) $sub['freq'], true );
	$item->add_meta_data( '_hh_sub_grind', (string) $sub['grind'], true );
	$item->add_meta_data( '_hh_sub_pct', isset( $sub['pct'] ) ? (float) $sub['pct'] : (float) hearth_hollow_core_setting( 'sub_discount' ), true );
}
add_action( 'woocommerce_checkout_create_order_line_item', 'hearth_hollow_core_sub_line_meta', 10, 3 );

/* ---------------------------------------------------------------- Orders → subscription rows */

function hearth_hollow_core_create_subs_from_order( $order ) {
	global $wpdb;
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order );
	if ( ! $order || $order->get_meta( '_hh_subs_created' ) || $order->get_meta( '_hh_renewal_of' ) ) return;
	$t       = hearth_hollow_core_table( 'subscriptions' );
	$now     = current_time( 'mysql' );
	$created = 0;
	foreach ( $order->get_items() as $item ) {
		$freq = (int) $item->get_meta( '_hh_sub_freq' );
		if ( ! $freq ) continue;
		$next = ( new DateTimeImmutable( 'today', wp_timezone() ) )->modify( '+' . ( $freq * 7 ) . ' days' )->format( 'Y-m-d' );
		$wpdb->insert( $t, array(
			'customer_id'     => $order->get_customer_id(),
			'email'           => strtolower( $order->get_billing_email() ),
			'name'            => trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ),
			'order_id'        => $order->get_id(),
			'last_order_id'   => $order->get_id(),
			'product_id'      => $item->get_product_id(),
			'quantity'        => $item->get_quantity(),
			'frequency_weeks' => $freq,
			'grind'           => (string) $item->get_meta( '_hh_sub_grind' ),
			'discount_pct'    => (float) $item->get_meta( '_hh_sub_pct' ),
			'status'          => 'active',
			'next_ship_date'  => $next,
			'created_at'      => $now,
			'updated_at'      => $now,
		) );
		$item->update_meta_data( '_hh_subscription_id', $wpdb->insert_id );
		$item->save();
		$created++;
	}
	if ( $created ) {
		$order->update_meta_data( '_hh_subs_created', $created );
		$order->add_order_note( sprintf( _n( '%d drink subscription started.', '%d drink subscriptions started.', $created, 'hearth-hollow-core' ), $created ) );
		$order->save();
	}
}
add_action( 'woocommerce_checkout_order_processed', function ( $order_id, $posted = array(), $order = null ) { hearth_hollow_core_create_subs_from_order( $order ? $order : $order_id ); }, 20, 3 );
add_action( 'woocommerce_store_api_checkout_order_processed', 'hearth_hollow_core_create_subs_from_order', 20 );

/** A cancelled, refunded or failed first order cancels the subscriptions it started. */
function hearth_hollow_core_cancel_subs_for_order( $order_id ) {
	global $wpdb;
	$wpdb->query( $wpdb->prepare( 'UPDATE ' . hearth_hollow_core_table( 'subscriptions' ) . " SET status = 'cancelled', updated_at = %s WHERE order_id = %d AND renewals = 0 AND status <> 'cancelled'", current_time( 'mysql' ), $order_id ) );
}
add_action( 'woocommerce_order_status_cancelled', 'hearth_hollow_core_cancel_subs_for_order' );
add_action( 'woocommerce_order_status_refunded', 'hearth_hollow_core_cancel_subs_for_order' );
add_action( 'woocommerce_order_status_failed', 'hearth_hollow_core_cancel_subs_for_order' );

/** Create the next delivery's order (pending payment) and move the next ship date on. */
function hearth_hollow_core_create_renewal( $sub_id ) {
	global $wpdb;
	$t   = hearth_hollow_core_table( 'subscriptions' );
	$sub = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t} WHERE id = %d", $sub_id ) );
	if ( ! $sub || 'active' !== $sub->status ) return new WP_Error( 'hh_sub', __( 'Only active subscriptions can be renewed.', 'hearth-hollow-core' ) );
	$product = wc_get_product( $sub->product_id );
	if ( ! $product || ! $product->is_purchasable() ) return new WP_Error( 'hh_sub', __( 'The product is no longer available.', 'hearth-hollow-core' ) );
	if ( ! $product->is_in_stock() ) return new WP_Error( 'hh_sub', __( 'The product is out of stock.', 'hearth-hollow-core' ) );

	$source = wc_get_order( $sub->last_order_id ? $sub->last_order_id : $sub->order_id );
	$order  = wc_create_order( array( 'customer_id' => (int) $sub->customer_id, 'created_via' => 'hearth-subscription' ) );
	if ( is_wp_error( $order ) ) return $order;

	$unit     = round( (float) $product->get_price( 'edit' ) * ( 1 - (float) $sub->discount_pct / 100 ), wc_get_price_decimals() );
	$item_id  = $order->add_product( $product, (int) $sub->quantity, array( 'subtotal' => $unit * $sub->quantity, 'total' => $unit * $sub->quantity ) );
	$item     = $order->get_item( $item_id );
	$item->add_meta_data( __( 'Subscription', 'hearth-hollow-core' ), hearth_hollow_core_frequencies()[ (int) $sub->frequency_weeks ] ?? '', true );
	if ( $sub->grind ) $item->add_meta_data( __( 'Grind', 'hearth-hollow-core' ), hearth_hollow_core_grinds()[ $sub->grind ] ?? $sub->grind, true );
	$item->add_meta_data( '_hh_subscription_id', (int) $sub->id, true );
	$item->save();

	if ( $source ) {
		$order->set_address( $source->get_address( 'billing' ), 'billing' );
		$order->set_address( $source->get_address( 'shipping' ), 'shipping' );
		$order->set_payment_method( $source->get_payment_method() );
		$order->set_payment_method_title( $source->get_payment_method_title() );
		if ( $source->get_shipping_methods() ) {
			$line = hearth_hollow_core_renewal_shipping_line( $source, $unit * $sub->quantity );
			if ( $line ) $order->add_item( $line );
		}
	} else {
		$order->set_billing_email( $sub->email );
	}
	$order->update_meta_data( '_hh_renewal_of', (int) $sub->id );
	$order->calculate_totals();
	$order->update_status( 'pending', sprintf( __( 'Renewal for drink subscription #%d.', 'hearth-hollow-core' ), $sub->id ) );

	$next = ( new DateTimeImmutable( max( (string) $sub->next_ship_date, current_time( 'Y-m-d' ) ), wp_timezone() ) )->modify( '+' . ( (int) $sub->frequency_weeks * 7 ) . ' days' )->format( 'Y-m-d' );
	$wpdb->update( $t, array( 'last_order_id' => $order->get_id(), 'renewals' => (int) $sub->renewals + 1, 'next_ship_date' => $next, 'updated_at' => current_time( 'mysql' ) ), array( 'id' => $sub->id ) );

	// Email the customer a payment link (WooCommerce "Order details" / invoice email).
	if ( function_exists( 'WC' ) ) {
		$mails = WC()->mailer()->get_emails();
		if ( isset( $mails['WC_Email_Customer_Invoice'] ) ) $mails['WC_Email_Customer_Invoice']->trigger( $order->get_id(), $order );
	}
	return $order;
}

/**
 * Shipping for a renewal: use the zone that matches the customer's shipping address and pick
 * free shipping when the renewal alone meets its minimum, otherwise the cheapest flat rate.
 */
function hearth_hollow_core_renewal_shipping_line( $source, $subtotal ) {
	$package = array( 'destination' => array(
		'country'  => $source->get_shipping_country() ?: $source->get_billing_country(),
		'state'    => $source->get_shipping_state() ?: $source->get_billing_state(),
		'postcode' => $source->get_shipping_postcode() ?: $source->get_billing_postcode(),
	) );
	$zone   = WC_Shipping_Zones::get_zone_matching_package( $package );
	$chosen = null;
	$cost   = null;
	foreach ( $zone->get_shipping_methods( true ) as $method ) {
		if ( 'free_shipping' === $method->id ) {
			$min = (float) $method->get_option( 'min_amount', 0 );
			if ( in_array( $method->get_option( 'requires' ), array( '', 'min_amount', 'either' ), true ) && $subtotal >= $min ) {
				$chosen = $method; $cost = 0; break;
			}
		} elseif ( 'flat_rate' === $method->id ) {
			$c = (float) $method->get_option( 'cost', 0 );
			if ( null === $cost || $c < $cost ) { $chosen = $method; $cost = $c; }
		}
	}
	if ( ! $chosen ) return null;
	$line = new WC_Order_Item_Shipping();
	$line->set_method_title( $chosen->get_title() );
	$line->set_method_id( $chosen->id );
	$line->set_instance_id( $chosen->get_instance_id() );
	$line->set_total( $cost );
	return $line;
}

/** Subscriptions whose next delivery is due (today or earlier). */
function hearth_hollow_core_due_subscriptions() {
	global $wpdb;
	return $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . hearth_hollow_core_table( 'subscriptions' ) . " WHERE status = 'active' AND next_ship_date <= %s ORDER BY next_ship_date", current_time( 'Y-m-d' ) ) );
}

/* ---------------------------------------------------------------- My account */

function hearth_hollow_core_register_endpoints() {
	add_rewrite_endpoint( 'drink-subscriptions', EP_ROOT | EP_PAGES );
}

add_filter( 'woocommerce_get_query_vars', function ( $vars ) {
	$vars['drink-subscriptions'] = 'drink-subscriptions';
	return $vars;
} );

add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	$out = array();
	foreach ( $items as $k => $v ) {
		$out[ $k ] = $v;
		if ( 'orders' === $k ) $out['drink-subscriptions'] = __( 'Subscriptions', 'hearth-hollow-core' );
	}
	return $out;
} );

add_filter( 'woocommerce_endpoint_drink-subscriptions_title', function () { return __( 'Your subscriptions', 'hearth-hollow-core' ); } );

function hearth_hollow_core_customer_subs( $user ) {
	global $wpdb;
	return $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . hearth_hollow_core_table( 'subscriptions' ) . ' WHERE customer_id = %d OR email = %s ORDER BY FIELD(status, "active", "paused", "cancelled"), next_ship_date', $user->ID, strtolower( $user->user_email ) ) );
}

function hearth_hollow_core_account_subscriptions() {
	$subs = hearth_hollow_core_customer_subs( wp_get_current_user() );
	echo hearth_hollow_core_notice( 'sub', array( // phpcs:ignore
		'ok-pause'  => __( 'Paused. Nothing will ship until you resume.', 'hearth-hollow-core' ),
		'ok-resume' => __( 'Welcome back — your subscription is active again.', 'hearth-hollow-core' ),
		'ok-skip'   => __( 'Done — we&rsquo;ve skipped the next delivery.', 'hearth-hollow-core' ),
		'ok-cancel' => __( 'Your subscription has been cancelled.', 'hearth-hollow-core' ),
		'ok-freq'   => __( 'Delivery rhythm updated.', 'hearth-hollow-core' ),
		'denied'    => __( 'We couldn&rsquo;t update that subscription.', 'hearth-hollow-core' ),
	) );
	$page = get_page_by_path( 'subscriptions' );
	if ( ! $subs ) {
		echo '<div class="woocommerce-info">' . esc_html__( 'You don’t have any subscriptions yet.', 'hearth-hollow-core' ) . ( $page ? ' <a class="button" href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html__( 'Build one', 'hearth-hollow-core' ) . '</a>' : '' ) . '</div>';
		return;
	}
	echo '<table class="shop_table shop_table_responsive hh-subs-table"><thead><tr><th>' . esc_html__( 'Drink', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Delivery', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Next', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Status', 'hearth-hollow-core' ) . '</th><th><span class="screen-reader-text">' . esc_html__( 'Actions', 'hearth-hollow-core' ) . '</span></th></tr></thead><tbody>';
	foreach ( $subs as $s ) {
		$p     = wc_get_product( $s->product_id );
		$name  = $p ? $p->get_name() : '#' . $s->product_id;
		$grind = $s->grind ? ' · ' . ( hearth_hollow_core_grinds()[ $s->grind ] ?? $s->grind ) : '';
		echo '<tr>';
		echo '<td data-title="' . esc_attr__( 'Drink', 'hearth-hollow-core' ) . '"><strong>' . esc_html( $s->quantity . ' × ' . $name ) . '</strong><br><small>' . esc_html( sprintf( __( '%s%% subscriber saving', 'hearth-hollow-core' ), (float) $s->discount_pct ) . $grind ) . '</small></td>';
		echo '<td data-title="' . esc_attr__( 'Delivery', 'hearth-hollow-core' ) . '">';
		if ( 'cancelled' !== $s->status ) {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="hh-inline-form"><input type="hidden" name="action" value="hh_sub_customer"><input type="hidden" name="op" value="freq"><input type="hidden" name="sub" value="' . esc_attr( $s->id ) . '">' . wp_nonce_field( 'hh_sub_' . $s->id, '_hhnonce', false, false );
			echo '<select name="freq" aria-label="' . esc_attr__( 'Delivery rhythm', 'hearth-hollow-core' ) . '" onchange="this.form.submit()">';
			foreach ( hearth_hollow_core_frequencies() as $w => $l ) echo '<option value="' . esc_attr( $w ) . '"' . selected( (int) $s->frequency_weeks, $w, false ) . '>' . esc_html( $l ) . '</option>';
			echo '</select><noscript><button class="button" type="submit">' . esc_html__( 'Save', 'hearth-hollow-core' ) . '</button></noscript></form>';
		} else {
			echo esc_html( hearth_hollow_core_frequencies()[ (int) $s->frequency_weeks ] ?? '' );
		}
		echo '</td>';
		echo '<td data-title="' . esc_attr__( 'Next', 'hearth-hollow-core' ) . '">' . esc_html( 'active' === $s->status && $s->next_ship_date ? hearth_hollow_core_format_slot( $s->next_ship_date ) : '—' ) . '</td>';
		echo '<td data-title="' . esc_attr__( 'Status', 'hearth-hollow-core' ) . '"><span class="hh-status hh-status--' . esc_attr( $s->status ) . '">' . esc_html( hearth_hollow_core_status_label( $s->status ) ) . '</span></td><td class="hh-sub-actions">';
		$ops = 'active' === $s->status ? array( 'skip' => __( 'Skip next', 'hearth-hollow-core' ), 'pause' => __( 'Pause', 'hearth-hollow-core' ), 'cancel' => __( 'Cancel', 'hearth-hollow-core' ) ) : ( 'paused' === $s->status ? array( 'resume' => __( 'Resume', 'hearth-hollow-core' ), 'cancel' => __( 'Cancel', 'hearth-hollow-core' ) ) : array() );
		foreach ( $ops as $op => $label ) {
			$confirm = 'cancel' === $op ? ' onsubmit="return confirm(\'' . esc_js( __( 'Cancel this subscription?', 'hearth-hollow-core' ) ) . '\')"' : '';
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="hh-inline-form"' . $confirm . '><input type="hidden" name="action" value="hh_sub_customer"><input type="hidden" name="op" value="' . esc_attr( $op ) . '"><input type="hidden" name="sub" value="' . esc_attr( $s->id ) . '">' . wp_nonce_field( 'hh_sub_' . $s->id, '_hhnonce', false, false ) . '<button class="button" type="submit">' . esc_html( $label ) . '</button></form>'; // phpcs:ignore
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	if ( $page ) echo '<p><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html__( 'Add another subscription →', 'hearth-hollow-core' ) . '</a></p>';
}
add_action( 'woocommerce_account_drink-subscriptions_endpoint', 'hearth_hollow_core_account_subscriptions' );

/** Apply a status/frequency change to one subscription. Shared by My account and admin. */
function hearth_hollow_core_change_subscription( $sub, $op, $freq = 0 ) {
	global $wpdb;
	$t    = hearth_hollow_core_table( 'subscriptions' );
	$now  = current_time( 'mysql' );
	$data = array( 'updated_at' => $now );
	$base = new DateTimeImmutable( max( (string) $sub->next_ship_date, current_time( 'Y-m-d' ) ), wp_timezone() );
	switch ( $op ) {
		case 'pause':  if ( 'active' !== $sub->status ) return false; $data['status'] = 'paused'; break;
		case 'cancel': if ( 'cancelled' === $sub->status ) return false; $data['status'] = 'cancelled'; break;
		case 'resume':
			if ( 'paused' !== $sub->status ) return false;
			$data['status']         = 'active';
			$data['next_ship_date'] = ( new DateTimeImmutable( 'today', wp_timezone() ) )->modify( '+3 days' )->format( 'Y-m-d' );
			break;
		case 'skip':
			if ( 'active' !== $sub->status ) return false;
			$data['next_ship_date'] = $base->modify( '+' . ( (int) $sub->frequency_weeks * 7 ) . ' days' )->format( 'Y-m-d' );
			break;
		case 'freq':
			if ( ! isset( hearth_hollow_core_frequencies()[ $freq ] ) || 'cancelled' === $sub->status ) return false;
			$data['frequency_weeks'] = $freq;
			break;
		default: return false;
	}
	return false !== $wpdb->update( $t, $data, array( 'id' => $sub->id ) );
}

function hearth_hollow_core_handle_customer_sub() {
	global $wpdb;
	$id   = isset( $_POST['sub'] ) ? absint( $_POST['sub'] ) : 0;
	$op   = isset( $_POST['op'] ) ? sanitize_key( wp_unslash( $_POST['op'] ) ) : '';
	$back = wc_get_account_endpoint_url( 'drink-subscriptions' );
	if ( ! is_user_logged_in() || ! isset( $_POST['_hhnonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['_hhnonce'] ) ), 'hh_sub_' . $id ) ) {
		wp_safe_redirect( add_query_arg( 'hh', 'sub-denied', $back ) ); exit;
	}
	$user = wp_get_current_user();
	$sub  = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . hearth_hollow_core_table( 'subscriptions' ) . ' WHERE id = %d AND ( customer_id = %d OR email = %s )', $id, $user->ID, strtolower( $user->user_email ) ) );
	$ok   = $sub && hearth_hollow_core_change_subscription( $sub, $op, isset( $_POST['freq'] ) ? absint( $_POST['freq'] ) : 0 );
	if ( $ok && in_array( $op, array( 'pause', 'cancel' ), true ) ) {
		$p = wc_get_product( $sub->product_id );
		hearth_hollow_core_notify_admin( 'Subscription ' . ( 'pause' === $op ? 'paused' : 'cancelled' ) . ' by customer', array( 'Subscription' => '#' . $sub->id, 'Customer' => $sub->email, 'Product' => $p ? $p->get_name() : $sub->product_id ) );
	}
	wp_safe_redirect( add_query_arg( 'hh', $ok ? 'sub-ok-' . $op : 'sub-denied', $back ) );
	exit;
}
add_action( 'admin_post_hh_sub_customer', 'hearth_hollow_core_handle_customer_sub' );
