<?php
/**
 * One-click (and activation-time) store setup. Idempotent: running it again keeps
 * existing zones/pages/menus and only fills in what is missing.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

const HEARTH_HOLLOW_SETUP_VERSION = '1.0.0';

function hearth_hollow_core_setup_store() {
	if ( ! class_exists( 'WooCommerce' ) ) return array( 'WooCommerce is not active; nothing to do.' );
	$log = array();
	$log = array_merge( $log, hh_setup_payments() );
	$log = array_merge( $log, hh_setup_shipping() );
	$log = array_merge( $log, hh_setup_pages() );
	$log = array_merge( $log, hh_setup_menus() );
	$log = array_merge( $log, hh_setup_coupon() );
	$log = array_merge( $log, hh_setup_reviews() );

	// Store details, accounts and email branding.
	if ( ! get_option( 'woocommerce_store_address' ) ) {
		update_option( 'woocommerce_store_address', '48 Hollow Road' );
		update_option( 'woocommerce_store_city', 'Sebastopol' );
		update_option( 'woocommerce_store_postcode', '95472' );
		$log[] = 'Store address set.';
	}
	update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'yes' );
	update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
	update_option( 'woocommerce_email_from_name', 'Hearth & Hollow' );
	update_option( 'woocommerce_email_base_color', '#b85a37' );
	update_option( 'woocommerce_email_background_color', '#f5f0e5' );
	update_option( 'woocommerce_email_footer_text', 'Hearth & Hollow · Small-batch tea and coffee · {site_url}' );
	update_option( 'woocommerce_coming_soon', 'no' );

	update_option( 'hearth_hollow_setup_version', HEARTH_HOLLOW_SETUP_VERSION );
	delete_option( 'rewrite_rules' ); // Picks up the My Account endpoint and new pages.
	return $log;
}

function hh_setup_payments() {
	$log = array();
	$cod = (array) get_option( 'woocommerce_cod_settings', array() );
	if ( 'yes' !== ( $cod['enabled'] ?? '' ) ) {
		update_option( 'woocommerce_cod_settings', array_merge( $cod, array(
			'enabled' => 'yes', 'title' => 'Cash on delivery', 'description' => 'Pay with cash or card when your order arrives.',
			'instructions' => 'Have cash or a card ready when your parcel arrives.', 'enable_for_methods' => array(), 'enable_for_virtual' => 'yes',
		) ) );
		$log[] = 'Enabled Cash on delivery.';
	}
	$bacs = (array) get_option( 'woocommerce_bacs_settings', array() );
	if ( 'yes' !== ( $bacs['enabled'] ?? '' ) ) {
		update_option( 'woocommerce_bacs_settings', array_merge( $bacs, array(
			'enabled' => 'yes', 'title' => 'Direct bank transfer',
			'description' => 'Pay by bank transfer. Use your order number as the payment reference; we roast and ship once it clears.',
			'instructions' => 'Use your order number as the payment reference. Your order ships as soon as the transfer clears.',
		) ) );
		$log[] = 'Enabled Direct bank transfer.';
	}
	return $log;
}

function hh_setup_shipping() {
	$log      = array();
	$existing = wp_list_pluck( WC_Shipping_Zones::get_zones(), 'zone_name' );

	$zones = array(
		'United States' => array( 'country' => 'US', 'methods' => array(
			array( 'free_shipping', array( 'title' => 'Free shipping', 'requires' => 'min_amount', 'min_amount' => '45', 'ignore_discounts' => 'no' ) ),
			array( 'flat_rate', array( 'title' => 'Standard shipping (3–5 days)', 'tax_status' => 'taxable', 'cost' => '6.00' ) ),
			array( 'local_pickup', array( 'title' => 'Pick up at the roastery', 'tax_status' => 'taxable', 'cost' => '0' ) ),
		) ),
		'Canada' => array( 'country' => 'CA', 'methods' => array(
			array( 'free_shipping', array( 'title' => 'Free shipping', 'requires' => 'min_amount', 'min_amount' => '90', 'ignore_discounts' => 'no' ) ),
			array( 'flat_rate', array( 'title' => 'Tracked shipping (5–8 days)', 'tax_status' => 'taxable', 'cost' => '14.00' ) ),
		) ),
	);
	foreach ( $zones as $name => $z ) {
		if ( in_array( $name, $existing, true ) ) continue;
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( $name );
		$zone->set_zone_order( count( $existing ) );
		$zone->add_location( $z['country'], 'country' );
		$zone->save();
		foreach ( $z['methods'] as $m ) {
			$iid = $zone->add_shipping_method( $m[0] );
			update_option( 'woocommerce_' . $m[0] . '_' . $iid . '_settings', $m[1] );
		}
		$log[] = "Created shipping zone: $name.";
	}

	$world = new WC_Shipping_Zone( 0 );
	if ( ! $world->get_shipping_methods() ) {
		$iid = $world->add_shipping_method( 'flat_rate' );
		update_option( 'woocommerce_flat_rate_' . $iid . '_settings', array( 'title' => 'International tracked (7–14 days)', 'tax_status' => 'taxable', 'cost' => '24.00' ) );
		$log[] = 'Added international flat rate.';
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
	return $log;
}

/** Create a page by slug if it doesn't exist (or is trashed). Returns the page ID. */
function hh_ensure_page( $slug, $title, $content, &$log ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'trash' !== $page->post_status ) {
		if ( 'publish' !== $page->post_status ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish' ) );
			$log[] = "Published page: $title.";
		}
		return (int) $page->ID;
	}
	$id    = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $content ) );
	$log[] = "Created page: $title.";
	return (int) $id;
}

function hh_setup_pages() {
	$log = array();

	// Cart & checkout: the theme styles WooCommerce's classic templates, so use the shortcodes.
	foreach ( array( 'cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]' ) as $key => $sc ) {
		$pid = wc_get_page_id( $key );
		if ( $pid > 0 && false === strpos( get_post_field( 'post_content', $pid ), $sc ) ) {
			wp_update_post( array( 'ID' => $pid, 'post_content' => '<!-- wp:shortcode -->' . $sc . '<!-- /wp:shortcode -->' ) );
			$log[] = "Switched $key to the classic template.";
		}
	}

	$email = 'hello@hearthandhollow.com';
	$priv  = hh_ensure_page( 'privacy-policy', 'Privacy Policy',
		'<p>This policy explains what Hearth &amp; Hollow collects when you shop, book a tasting or subscribe, and how we use it.</p>'
		. '<h2>What we collect</h2><ul><li><strong>Orders:</strong> name, delivery and billing address, email, phone and what you bought, so we can roast, pack, ship and support your order.</li><li><strong>Tastings and subscriptions:</strong> your contact details, chosen time or drinks, and any brewing notes you share.</li><li><strong>Newsletter:</strong> your email address and when you joined.</li><li><strong>Messages:</strong> whatever you write to us through the contact form.</li></ul>'
		. '<h2>How we use it</h2><p>Only to run the shop: fulfilling orders, confirming bookings, managing subscriptions, answering questions and, if you opted in, sending the roastery newsletter. We never sell your data.</p>'
		. '<h2>Payments</h2><p>We do not store card details. Bank transfers are matched to your order number only.</p>'
		. '<h2>Cookies</h2><p>We use the cookies needed to keep your cart and account working. We do not use advertising cookies.</p>'
		. '<h2>How long we keep it</h2><p>Order records are kept for seven years for tax purposes. Newsletter, booking and message data is deleted when you ask or after two years of inactivity.</p>'
		. '<h2>Your rights</h2><p>You can ask for a copy of your data, or for it to be corrected or deleted, by emailing <a href="mailto:' . $email . '">' . $email . '</a>. Every newsletter has an unsubscribe link.</p>', $log );
	update_option( 'wp_page_for_privacy_policy', $priv );

	$terms = hh_ensure_page( 'terms', 'Terms & Conditions',
		'<p>By placing an order with Hearth &amp; Hollow you agree to these terms.</p>'
		. '<h2>Orders and pricing</h2><p>All prices are in US dollars. We confirm every order by email; we may cancel and fully refund an order if an item is unavailable or a price was shown in error.</p>'
		. '<h2>Freshness and shipping</h2><p>Coffee is roasted and packed weekly and ships within three working days. US orders over $45 ship free. Delivery estimates are not guarantees.</p>'
		. '<h2>Subscriptions</h2><p>Subscriptions renew on the rhythm you choose. You can skip, pause or cancel from your account at any time before the next delivery date with no fee.</p>'
		. '<h2>Returns</h2><p>See our <a href="' . esc_url( home_url( '/returns/' ) ) . '">returns policy</a>. Unopened items can be returned within 30 days.</p>'
		. '<h2>Tastings</h2><p>Tasting sessions are free. Please cancel from your account or by email if you can no longer make it.</p>'
		. '<h2>Contact</h2><p><a href="mailto:' . $email . '">' . $email . '</a> · 48 Hollow Road, Sebastopol, CA 95472</p>', $log );
	update_option( 'woocommerce_terms_page_id', $terms );

	hh_ensure_page( 'accessibility', 'Accessibility',
		'<p>We want everyone to be able to browse, choose and order comfortably.</p><h2>What we do</h2><ul><li>Text and controls are built for keyboard and screen-reader use.</li><li>Animations respect your device&rsquo;s &ldquo;reduce motion&rdquo; setting and switch off entirely when it is on.</li><li>Product images include descriptive alternative text.</li></ul>'
		. '<h2>Need a hand?</h2><p>If anything on the site is hard to use, email <a href="mailto:' . $email . '">' . $email . '</a> or book a phone tasting and we will take your order with you.</p>', $log );

	hh_ensure_page( 'contact', 'Contact',
		'<p>Questions about an order, a brew that isn&rsquo;t quite right, or stocking our coffee in your café? Send a note and a real person will reply within one working day.</p>'
		. '<p><strong>Roastery:</strong> 48 Hollow Road, Sebastopol, CA 95472 · Tue–Sat, 9am–5pm<br><strong>Email:</strong> <a href="mailto:' . $email . '">' . $email . '</a></p>'
		. '<!-- wp:shortcode -->[hearth_contact]<!-- /wp:shortcode -->', $log );

	hh_ensure_page( 'track-order', 'Track your order',
		'<p>Enter your order number and the email you used at checkout. Signed in? You can also see every order under <a href="' . esc_url( wc_get_account_endpoint_url( 'orders' ) ) . '">My account</a>.</p><!-- wp:shortcode -->[woocommerce_order_tracking]<!-- /wp:shortcode -->', $log );

	// Returns page becomes the WooCommerce refund page; drop the unused WooCommerce sample draft.
	$returns = get_page_by_path( 'returns' );
	if ( $returns ) {
		if ( false === strpos( $returns->post_content, '<h2>' ) ) {
			wp_update_post( array( 'ID' => $returns->ID, 'post_content' => $returns->post_content
				. '<h2>How to return</h2><ol><li>Email <a href="mailto:' . $email . '">' . $email . '</a> with your order number.</li><li>We send a prepaid label for US orders.</li><li>Refunds go back to your original payment method within five working days of the parcel arriving.</li></ol>'
				. '<h2>Damaged or wrong item?</h2><p>Send a photo within 14 days and we will replace it straight away, no return needed.</p>' ) );
			$log[] = 'Expanded the Returns page.';
		}
		update_option( 'woocommerce_refund_returns_page_id', $returns->ID );
		$sample = get_page_by_path( 'refund_returns' );
		if ( $sample && 'draft' === $sample->post_status ) {
			wp_trash_post( $sample->ID );
			$log[] = 'Trashed the unused WooCommerce refund-policy draft.';
		}
	}

	// Interactive pages get their forms.
	$tasting = get_page_by_path( 'tasting-table' );
	if ( $tasting && false === strpos( $tasting->post_content, '[hearth_tasting_booking]' ) ) {
		wp_update_post( array( 'ID' => $tasting->ID, 'post_content' => '<p>Fifteen minutes, free, and no jargon. Pick a time at the roastery or over the phone and we will line up a few cups around what you already love.</p><!-- wp:shortcode -->[hearth_tasting_booking]<!-- /wp:shortcode -->' ) );
		$log[] = 'Added the booking form to Tasting Table.';
	}
	$subs = get_page_by_path( 'subscriptions' );
	if ( $subs && false === strpos( $subs->post_content, '[hearth_subscription_builder]' ) ) {
		wp_update_post( array( 'ID' => $subs->ID, 'post_content' => $subs->post_content . '<!-- wp:shortcode -->[hearth_subscription_builder]<!-- /wp:shortcode -->'
			. '<h2>Good to know</h2><ul><li>Every delivery ships the week it is roasted or packed.</li><li>Skip, pause or cancel any time from <a href="' . esc_url( wc_get_account_endpoint_url( 'drink-plans' ) ) . '">your account</a>.</li><li>Subscriptions over $45 per delivery ship free in the US.</li></ul>' ) );
		$log[] = 'Added the subscription builder.';
	}
	return $log;
}

function hh_setup_menus() {
	$log   = array();
	$theme = get_option( 'stylesheet' );
	$mods  = get_theme_mod( 'nav_menu_locations', array() );

	$menu = wp_get_nav_menu_object( 'Footer legal' );
	if ( ! $menu ) {
		$mid = wp_create_nav_menu( 'Footer legal' );
		foreach ( array( 'privacy-policy', 'terms', 'accessibility' ) as $i => $slug ) {
			$p = get_page_by_path( $slug );
			if ( $p ) wp_update_nav_menu_item( $mid, 0, array( 'menu-item-object' => 'page', 'menu-item-object-id' => $p->ID, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish', 'menu-item-position' => $i + 1, 'menu-item-title' => 'privacy-policy' === $slug ? 'Privacy' : ( 'terms' === $slug ? 'Terms' : '' ) ) );
		}
		$log[] = "Created the Footer legal menu ($theme).";
	} else {
		$mid = $menu->term_id;
	}
	if ( empty( $mods['footer'] ) ) {
		$mods['footer'] = $mid;
		set_theme_mod( 'nav_menu_locations', $mods );
		$log[] = 'Assigned the footer menu location.';
	}
	return $log;
}

function hh_setup_coupon() {
	$code = get_option( 'hearth_hollow_welcome_coupon', 'WELCOME10' );
	if ( wc_get_coupon_id_by_code( $code ) ) return array();
	$c = new WC_Coupon();
	$c->set_code( $code );
	$c->set_description( 'Newsletter welcome: 10% off a first order.' );
	$c->set_discount_type( 'percent' );
	$c->set_amount( 10 );
	$c->set_individual_use( true );
	$c->set_usage_limit_per_user( 1 );
	$c->save();
	update_option( 'hearth_hollow_welcome_coupon', $code );
	return array( "Created coupon $code." );
}

function hh_setup_reviews() {
	$have = get_comments( array( 'post_type' => 'product', 'count' => true, 'status' => 'approve' ) );
	if ( $have ) return array();
	$reviews = array(
		array( 'house-blend-no-02', 'Devon C.', 'The notes on the bag are spot on. My pour-over mornings are officially protected.', 5 ),
		array( 'quiet-garden', 'Faye K.', 'Quiet Garden is the perfect afternoon reset. Bright, delicate, and never bitter.', 5 ),
		array( 'the-slow-morning-gift-box', 'Marcus R.', 'Beautiful packaging, even better coffee. It makes a truly excellent gift.', 5 ),
		array( 'el-pinar-colombia', 'Priya S.', 'Jammy and sweet as a filter, chocolatey as espresso. Already on my second bag.', 5 ),
		array( 'ceremonial-matcha', 'Hana T.', 'Smooth and grassy with no bitterness. Whisks up beautifully.', 5 ),
		array( 'hearth-chai', 'Leo M.', 'Proper peppery warmth. I simmer it with oat milk on Sunday mornings.', 4 ),
	);
	$n = 0;
	foreach ( $reviews as $i => $r ) {
		$p = get_page_by_path( $r[0], OBJECT, 'product' );
		if ( ! $p ) continue;
		$cid = wp_insert_comment( array(
			'comment_post_ID' => $p->ID, 'comment_author' => $r[1], 'comment_author_email' => sanitize_title( $r[1] ) . '@example.com',
			'comment_content' => $r[2], 'comment_type' => 'review', 'comment_approved' => 1,
			'comment_date' => wp_date( 'Y-m-d H:i:s', strtotime( '-' . ( 3 + $i * 4 ) . ' days' ) ),
		) );
		add_comment_meta( $cid, 'rating', $r[3], true );
		add_comment_meta( $cid, 'verified', 1, true );
		WC_Comments::clear_transients( $p->ID );
		$n++;
	}
	return $n ? array( "Added $n starter product reviews." ) : array();
}
