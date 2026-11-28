<?php
/**
 * Store setup (Tools → Crumbwright Setup → step 3): shipping, payments,
 * classic cart/checkout, legal + contact pages and Help-menu links.
 * Idempotent: zones, methods, pages and menu items are matched and reused.
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create or update a page by slug.
 *
 * @param string $slug    Slug.
 * @param string $title   Title.
 * @param string $content Content.
 * @param int    $id      Existing page id to reuse (optional).
 * @return int
 */
function crumbwright_core_setup_page_upsert( $slug, $title, $content, $id = 0 ) {
	$page = $id ? get_post( $id ) : get_page_by_path( $slug );
	$data = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_content' => $content,
	);
	if ( $page && 'page' === $page->post_type ) {
		// Only replace untouched WooCommerce/WordPress sample copy; keep edited pages as they are.
		$sample = false !== strpos( $page->post_content, 'This is a sample page' ) || false !== strpos( $page->post_content, 'Suggested text:' ) || '' === trim( $page->post_content );
		if ( ! $sample ) {
			unset( $data['post_content'], $data['post_title'] );
		}
		$data['ID'] = $page->ID;
		return (int) wp_update_post( $data );
	}
	return (int) wp_insert_post( $data );
}

/**
 * Legal and contact copy.
 *
 * @return array slug => [title, content]
 */
function crumbwright_core_setup_legal_copy() {
	$p = static function ( $text ) {
		return '<!-- wp:paragraph --><p>' . $text . '</p><!-- /wp:paragraph -->' . "\n";
	};
	$h = static function ( $text ) {
		return '<!-- wp:heading --><h2 class="wp-block-heading">' . $text . '</h2><!-- /wp:heading -->' . "\n";
	};
	$contact = home_url( '/contact/' );
	return array(
		'privacy-policy' => array(
			'Privacy Policy',
			$h( 'Who we are' ) . $p( 'Crumbwright is a small online pantry of specialty baking ingredients. This policy explains what we collect when you shop, book a class or join our letter, and what we do with it.' )
			. $h( 'What we collect' ) . $p( 'When you order: your name, billing and shipping address, email, phone and the items you bought. When you book a class or consult: your name, email, optional phone and notes. When you join the baker’s letter: your email and, if you tell us, what you bake most. When you write to us: the details you put in the contact form.' )
			. $h( 'Why we use it' ) . $p( 'To pack and ship your order, send order and booking emails, answer your messages, and — only if you opted in — send the baker’s letter. We never sell your data.' )
			. $h( 'Payments' ) . $p( 'Card payments, when offered, are processed by our payment provider; we never see or store full card numbers.' )
			. $h( 'Cookies' ) . $p( 'We use essential cookies to keep your cart and account working, and to remember small preferences such as paused animations. We don’t run advertising trackers.' )
			. $h( 'How long we keep it' ) . $p( 'Order records are kept for as long as tax law requires. Newsletter sign-ups are kept until you unsubscribe. Contact messages are deleted after two years.' )
			. $h( 'Your rights' ) . $p( 'You can ask for a copy of your data, ask us to correct or delete it, or unsubscribe at any time. <a href="' . esc_url( $contact ) . '">Contact us</a> and a real person will help within 30 days.' ),
		),
		'returns'        => array(
			'Returns & Bake-Happy Promise',
			$h( 'The Bake-Happy Promise' ) . $p( 'If an ingredient arrives damaged, bloomed or simply doesn’t perform the way we said it would, tell us within 30 days of delivery and we’ll replace it or refund it — your choice. A photo helps, but you don’t need to send anything back.' )
			. $h( 'Unopened items' ) . $p( 'Changed your mind? Unopened, sealed items can be returned within 30 days for a full refund of the item price. Return shipping is paid by you unless the mistake was ours.' )
			. $h( 'What we can’t take back' ) . $p( 'Opened food items (unless covered by the promise), live cultures after day 7, and Pantry Box contents after the box has shipped.' )
			. $h( 'Classes and consults' ) . $p( 'Free cancellation up to 48 hours before a class. Inside 48 hours we’ll gladly move you to another date.' )
			. $h( 'How to start a return' ) . $p( 'Use our <a href="' . esc_url( add_query_arg( 'topic', 'promise', $contact ) ) . '">contact form</a> with your order number. Refunds go back to the original payment method within 5 business days of approval.' ),
		),
		'terms'          => array(
			'Terms & Conditions',
			$h( 'Orders' ) . $p( 'Placing an order is an offer to buy. We confirm it by email when it is accepted. Prices are in US dollars and include the price per 100 g shown for comparison; shipping and any summer cold-pack fee are shown before you pay.' )
			. $h( 'Bulk pricing' ) . $p( 'Bulk discounts are applied automatically in the cart on eligible ingredients and can’t be combined with other promotional prices on the same line.' )
			. $h( 'Pantry Box plans' ) . $p( 'Plans are billed per box (monthly) or per quarter. You can skip or cancel before the next box is packed.' )
			. $h( 'Shipping' ) . $p( 'We ship within the United States. Heat-sensitive items travel with a cold pack from May to September and ship Monday to Wednesday only. Delivery estimates are not guarantees.' )
			. $h( 'Allergens' ) . $p( 'Allergen information is listed on every product. Our packing room handles nuts, gluten, milk and soy; if you have a severe allergy, please check with us before ordering.' )
			. $h( 'Returns' ) . $p( 'See our Returns & Bake-Happy Promise page.' )
			. $h( 'Contact' ) . $p( 'Questions about these terms? <a href="' . esc_url( $contact ) . '">Write to us</a>.' ),
		),
		'contact'        => array(
			'Contact Us',
			$p( 'Questions about an order, an ingredient, the Bake-Happy Promise or a wholesale account? Our bakers read every message and reply within one business day. For live help choosing ingredients, book a free 20-minute call with a pastry chef on the Classes page.' )
			. "<!-- wp:shortcode -->\n[crumbwright_contact]\n<!-- /wp:shortcode -->",
		),
	);
}

/**
 * Add a page to a nav menu if it is not already there.
 *
 * @param int $menu_id Menu id.
 * @param int $page_id Page id.
 * @param string $label Label.
 */
function crumbwright_core_setup_menu_page( $menu_id, $page_id, $label ) {
	foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
		if ( (int) $item->object_id === (int) $page_id && 'page' === $item->object ) {
			return;
		}
	}
	wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'     => $label,
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $page_id,
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
		)
	);
}

/**
 * Shipping: one United States zone (free over threshold first, flat, pickup).
 */
function crumbwright_core_setup_shipping() {
	$threshold = function_exists( 'crumbwright_mod' ) ? (float) crumbwright_mod( 'crumbwright_free_ship' ) : 59;
	$threshold = $threshold > 0 ? $threshold : 59;

	$zone = null;
	foreach ( WC_Shipping_Zones::get_zones() as $z ) {
		if ( 'United States' === $z['zone_name'] ) {
			$zone = new WC_Shipping_Zone( $z['id'] );
			break;
		}
	}
	if ( ! $zone ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'United States' );
		$zone->set_zone_order( 1 );
		$zone->add_location( 'US', 'country' );
		$zone->save();
	}

	$have = array();
	foreach ( $zone->get_shipping_methods() as $m ) {
		$have[ $m->id ] = $m;
	}
	$wanted = array(
		'free_shipping' => array(
			'title'      => 'Free shipping',
			'requires'   => 'min_amount',
			'min_amount' => wc_format_decimal( $threshold ),
		),
		'flat_rate'     => array(
			'title'      => 'Standard shipping',
			'tax_status' => 'none',
			'cost'       => '6.95',
		),
		'local_pickup'  => array(
			'title'      => 'Kitchen-door pickup',
			'tax_status' => 'none',
			'cost'       => '0',
		),
	);
	$order = 1;
	foreach ( $wanted as $method_id => $settings ) {
		if ( isset( $have[ $method_id ] ) ) {
			$instance_id = $have[ $method_id ]->instance_id;
		} else {
			$instance_id = $zone->add_shipping_method( $method_id );
		}
		$method = WC_Shipping_Zones::get_shipping_method( $instance_id );
		if ( $method ) {
			$opt = $method->get_instance_option_key();
			update_option( $opt, array_merge( (array) get_option( $opt, array() ), $settings ) );
		}
		global $wpdb;
		$wpdb->update( $wpdb->prefix . 'woocommerce_shipping_zone_methods', array( 'method_order' => $order++, 'is_enabled' => 1 ), array( 'instance_id' => $instance_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}

	update_option( 'woocommerce_ship_to_countries', 'specific' );
	update_option( 'woocommerce_specific_ship_to_countries', array( 'US' ) );
	update_option( 'woocommerce_shipping_cost_requires_address', 'no' );
	WC_Cache_Helper::get_transient_version( 'shipping', true );
}

/**
 * Payments: cash on delivery + bank transfer (no external account needed).
 */
function crumbwright_core_setup_payments() {
	$cod = (array) get_option( 'woocommerce_cod_settings', array() );
	update_option(
		'woocommerce_cod_settings',
		array_merge(
			$cod,
			array(
				'enabled'            => 'yes',
				'title'              => 'Cash on delivery',
				'description'        => 'Pay the courier in cash or by card when your ingredients arrive.',
				'instructions'       => 'Please have the order total ready when your parcel arrives.',
				'enable_for_methods' => array(),
				'enable_for_virtual' => 'yes',
			)
		)
	);
	$bacs = (array) get_option( 'woocommerce_bacs_settings', array() );
	update_option(
		'woocommerce_bacs_settings',
		array_merge(
			$bacs,
			array(
				'enabled'      => 'yes',
				'title'        => 'Direct bank transfer',
				'description'  => 'Pay by bank transfer and use your order number as the reference. We pack your order as soon as the money arrives.',
				'instructions' => 'Use your order number as the payment reference. Your order ships once the transfer clears (usually 1–2 business days).',
			)
		)
	);
	$order = (array) get_option( 'woocommerce_gateway_order', array() );
	update_option( 'woocommerce_gateway_order', array_merge( $order, array( 'cod' => 0, 'bacs' => 1 ) ) );
}

/**
 * Run everything.
 *
 * @return array Summary.
 */
function crumbwright_core_run_store_setup() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return array();
	}
	crumbwright_core_maybe_install_db();
	crumbwright_core_setup_shipping();
	crumbwright_core_setup_payments();

	// Classic cart + checkout: the theme's free-shipping bar, cold-pack notice,
	// reassurance line and newsletter opt-in hook into the classic templates.
	$cart_id     = wc_get_page_id( 'cart' );
	$checkout_id = wc_get_page_id( 'checkout' );
	if ( $cart_id > 0 && has_block( 'woocommerce/cart', get_post( $cart_id ) ) ) {
		wp_update_post( array( 'ID' => $cart_id, 'post_content' => "<!-- wp:shortcode -->\n[woocommerce_cart]\n<!-- /wp:shortcode -->" ) );
	}
	if ( $checkout_id > 0 && has_block( 'woocommerce/checkout', get_post( $checkout_id ) ) ) {
		wp_update_post( array( 'ID' => $checkout_id, 'post_content' => "<!-- wp:shortcode -->\n[woocommerce_checkout]\n<!-- /wp:shortcode -->" ) );
	}

	// Legal + contact pages.
	$copy  = crumbwright_core_setup_legal_copy();
	$ids   = array();
	$ids['privacy-policy'] = crumbwright_core_setup_page_upsert( 'privacy-policy', $copy['privacy-policy'][0], $copy['privacy-policy'][1], (int) get_option( 'wp_page_for_privacy_policy' ) );
	$ids['returns']        = crumbwright_core_setup_page_upsert( 'returns', $copy['returns'][0], $copy['returns'][1], (int) get_option( 'woocommerce_refund_returns_page_id' ) );
	$ids['terms']          = crumbwright_core_setup_page_upsert( 'terms', $copy['terms'][0], $copy['terms'][1], (int) get_option( 'woocommerce_terms_page_id' ) );
	$ids['contact']        = crumbwright_core_setup_page_upsert( 'contact', $copy['contact'][0], $copy['contact'][1] );
	update_option( 'wp_page_for_privacy_policy', $ids['privacy-policy'] );
	update_option( 'woocommerce_refund_returns_page_id', $ids['returns'] );
	update_option( 'woocommerce_terms_page_id', $ids['terms'] );

	// Help menu.
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( ! empty( $locations['footer'] ) ) {
		crumbwright_core_setup_menu_page( $locations['footer'], $ids['contact'], 'Contact us' );
		crumbwright_core_setup_menu_page( $locations['footer'], $ids['returns'], 'Returns & promise' );
		crumbwright_core_setup_menu_page( $locations['footer'], $ids['privacy-policy'], 'Privacy policy' );
		crumbwright_core_setup_menu_page( $locations['footer'], $ids['terms'], 'Terms & conditions' );
	}

	// Accounts + store basics.
	update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'yes' );
	update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
	update_option( 'woocommerce_enable_checkout_login_reminder', 'yes' );
	update_option( 'woocommerce_coming_soon', 'no' );
	if ( 'Crumbwright Motion' === get_option( 'blogname' ) ) {
		update_option( 'blogname', 'Crumbwright' ); // "Motion" is the theme edition, not the store name.
	}
	update_option( 'woocommerce_email_from_name', get_option( 'blogname' ) );
	if ( '' === (string) get_option( 'woocommerce_store_address' ) ) {
		update_option( 'woocommerce_store_address', '1200 Mill Street' ); // Placeholder — replace with the real bakehouse.
		update_option( 'woocommerce_store_city', 'Oakland' );
		update_option( 'woocommerce_store_postcode', '94607' );
	}

	flush_rewrite_rules();
	$log = array(
		'date' => current_time( 'mysql' ),
		'ids'  => $ids,
	);
	update_option( 'crumbwright_store_setup_log', $log, false );
	return $log;
}
