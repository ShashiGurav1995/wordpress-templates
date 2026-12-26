<?php
/**
 * Idempotent store setup. Safe to run repeatedly (Hearth & Hollow → Settings → Run store setup, or CLI).
 * Never overwrites content an editor has changed; it only creates what is missing.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function hearth_hollow_core_setup_store() {
	$log = array();

	hearth_hollow_core_install_tables();
	hearth_hollow_core_register_endpoints();

	// Store is in Sacramento: booking times should be Pacific.
	$tz = get_option( 'timezone_string' );
	if ( ! $tz || 'UTC' === $tz ) {
		update_option( 'timezone_string', 'America/Los_Angeles' );
		update_option( 'gmt_offset', '' );
		$log[] = 'timezone set to America/Los_Angeles';
	}

	// Accounts: needed so subscribers can manage subscriptions from My account.
	foreach ( array(
		'woocommerce_enable_myaccount_registration'      => 'yes',
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_registration_generate_password'     => 'yes',
		'woocommerce_registration_generate_username'     => 'yes',
	) as $k => $v ) {
		if ( get_option( $k ) !== $v ) { update_option( $k, $v ); $log[] = "{$k}={$v}"; }
	}

	// ---- Pages.
	$pages = array(
		'contact'       => array( 'Contact', hearth_hollow_core_setup_content( 'contact' ) ),
		'terms'         => array( 'Terms of Service', hearth_hollow_core_setup_content( 'terms' ) ),
		'accessibility' => array( 'Accessibility', hearth_hollow_core_setup_content( 'accessibility' ) ),
		'track-order'   => array( 'Track Your Order', hearth_hollow_core_setup_content( 'track' ) ),
	);
	foreach ( $pages as $slug => $def ) {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $def[0], 'post_content' => $def[1] ) );
			$log[] = "page {$slug} created";
		} elseif ( 'publish' !== $page->post_status ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish' ) );
			$log[] = "page {$slug} published";
		}
	}
	$terms = get_page_by_path( 'terms' );
	if ( $terms && (int) get_option( 'woocommerce_terms_page_id' ) !== $terms->ID ) {
		update_option( 'woocommerce_terms_page_id', $terms->ID );
		$log[] = 'checkout terms page set';
	}

	// Privacy policy: replace WordPress's draft template with the shop's policy, then publish.
	$privacy_id = (int) get_option( 'wp_page_for_privacy_policy' );
	$privacy    = $privacy_id ? get_post( $privacy_id ) : null;
	if ( $privacy && 'publish' !== $privacy->post_status ) {
		wp_update_post( array( 'ID' => $privacy->ID, 'post_status' => 'publish', 'post_content' => hearth_hollow_core_setup_content( 'privacy' ) ) );
		$log[] = 'privacy policy published';
	}

	// WooCommerce's sample "Refund and Returns Policy" draft duplicates our Returns page.
	$returns = get_page_by_path( 'returns' );
	$sample  = get_page_by_path( 'refund_returns' );
	if ( $returns ) {
		if ( (int) get_option( 'woocommerce_refund_returns_page_id' ) !== $returns->ID ) {
			update_option( 'woocommerce_refund_returns_page_id', $returns->ID );
			$log[] = 'refund page set to Returns';
		}
		if ( $sample && 'trash' !== $sample->post_status ) {
			wp_trash_post( $sample->ID );
			$log[] = 'sample refund page trashed';
		}
	}

	// Booking + subscription forms go into the existing pages (appended once).
	foreach ( array( 'tasting-table' => '[hearth_tasting_booking]', 'subscriptions' => '[hearth_subscription_builder]' ) as $slug => $code ) {
		$page = get_page_by_path( $slug );
		if ( $page && false === strpos( $page->post_content, $code ) ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_content' => $page->post_content . "\n<!-- wp:shortcode -->{$code}<!-- /wp:shortcode -->" ) );
			$log[] = "{$code} added to {$slug}";
		}
	}

	// ---- Welcome coupon for newsletter sign-ups (first order only, enforced in forms.php).
	$code = hearth_hollow_core_setting( 'welcome_coupon' );
	if ( $code && ! wc_get_coupon_id_by_code( $code ) ) {
		$c = new WC_Coupon();
		$c->set_code( $code );
		$c->set_description( 'Newsletter welcome: 10% off a first order.' );
		$c->set_discount_type( 'percent' );
		$c->set_amount( 10 );
		$c->set_individual_use( true );
		$c->set_usage_limit_per_user( 1 );
		$c->set_exclude_sale_items( false );
		$c->save();
		$log[] = "coupon {$code} created";
	}

	// ---- Coffee, tea and matcha can be subscribed to (unless an editor already chose).
	$ids = wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'return' => 'ids', 'category' => array( 'coffee', 'tea', 'matcha' ) ) );
	$n   = 0;
	foreach ( $ids as $id ) {
		if ( '' === get_post_meta( $id, '_hearth_subscribable', true ) ) { update_post_meta( $id, '_hearth_subscribable', 'yes' ); $n++; }
	}
	if ( $n ) $log[] = "{$n} products made subscribable";

	// ---- A few demo reviews so product ratings and the home-page review strip have real data.
	if ( ! get_option( 'hearth_hollow_reviews_seeded' ) ) {
		$n = hearth_hollow_core_seed_reviews();
		update_option( 'hearth_hollow_reviews_seeded', 1 );
		if ( $n ) $log[] = "{$n} demo reviews added";
	}

	flush_rewrite_rules( false );
	update_option( 'hearth_hollow_setup_version', HEARTH_HOLLOW_CORE_VERSION );
	return $log;
}

function hearth_hollow_core_seed_reviews() {
	$reviews = array(
		'hearthside-house-blend'  => array( array( 'Devon C.', 5, 'The notes on the bag are spot on. My pour-over mornings are officially protected.' ), array( 'Priya N.', 4, 'Easy-drinking and sweet. Great with oat milk.' ) ),
		'silver-needle-white'     => array( array( 'Faye K.', 5, 'The perfect afternoon reset. Bright, delicate, and never bitter.' ) ),
		'slow-morning-gift-box'   => array( array( 'Marcus R.', 5, 'Beautiful packaging, even better coffee. It makes a truly excellent gift.' ) ),
		'ember-espresso'          => array( array( 'Lena B.', 5, 'Thick crema, dark chocolate finish. Dialled in on the second shot.' ) ),
		'ceremonial-uji-matcha'   => array( array( 'Hiro T.', 5, 'Vivid green and properly sweet — no bitterness even at 80°C.' ) ),
		'hollow-breakfast-black'  => array( array( 'Sam W.', 4, 'Strong enough for milk, smooth enough without. My new everyday tea.' ) ),
	);
	$count = 0;
	$day   = 2;
	foreach ( $reviews as $slug => $list ) {
		$p = get_page_by_path( $slug, OBJECT, 'product' );
		if ( ! $p ) continue;
		foreach ( $list as $r ) {
			$date = gmdate( 'Y-m-d H:i:s', time() - DAY_IN_SECONDS * ( $day += 3 ) );
			$cid  = wp_insert_comment( array(
				'comment_post_ID'      => $p->ID,
				'comment_author'       => $r[0],
				'comment_author_email' => sanitize_title( $r[0] ) . '@example.com',
				'comment_content'      => $r[2],
				'comment_type'         => 'review',
				'comment_approved'     => 1,
				'comment_date'         => get_date_from_gmt( $date ),
				'comment_date_gmt'     => $date,
			) );
			if ( $cid ) { update_comment_meta( $cid, 'rating', $r[1] ); $count++; }
		}
		WC_Comments::clear_transients( $p->ID );
	}
	return $count;
}

function hearth_hollow_core_setup_content( $which ) {
	$p = function ( $t ) { return "<!-- wp:paragraph --><p>{$t}</p><!-- /wp:paragraph -->\n"; };
	$h = function ( $t ) { return "<!-- wp:heading --><h2 class=\"wp-block-heading\">{$t}</h2><!-- /wp:heading -->\n"; };
	switch ( $which ) {
		case 'contact':
			return $p( 'Questions about an order, a subscription or how to brew something? Send us a note — a real person at the roastery replies within one working day.' )
				. $p( '<strong>Roastery &amp; tasting room:</strong> 214 Hollow Lane, Sacramento, CA 95814 · Tue–Sat, 9am–5pm' )
				. "<!-- wp:shortcode -->[hearth_contact]<!-- /wp:shortcode -->\n";
		case 'track':
			return $p( 'Enter your order number and the email you used at checkout. You can find both in your order confirmation email. Have an account? Your full order history lives under <a href="/my-account/orders/">My account → Orders</a>.' )
				. "<!-- wp:shortcode -->[woocommerce_order_tracking]<!-- /wp:shortcode -->\n";
		case 'terms':
			return $p( 'These terms apply to purchases from Hearth &amp; Hollow. By placing an order you agree to them.' )
				. $h( 'Orders &amp; pricing' ) . $p( 'Prices are in US dollars. We confirm every order by email; if an item is unavailable we will refund it in full. We may correct obvious pricing errors before dispatch.' )
				. $h( 'Shipping' ) . $p( 'Coffee is roasted to order and ships within two working days. Standard shipping is $6, and free on orders of $45 or more.' )
				. $h( 'Subscriptions' ) . $p( 'Subscriptions renew on the rhythm you choose. Before each delivery we email a payment link; nothing ships until it is paid. You can skip, pause, change the rhythm or cancel at any time from My account, with no fees.' )
				. $h( 'Returns' ) . $p( 'See our <a href="/returns/">Returns &amp; Freshness Promise</a>.' )
				. $h( 'Contact' ) . $p( 'Hearth &amp; Hollow, 214 Hollow Lane, Sacramento, CA 95814 · <a href="/contact/">Contact us</a>.' );
		case 'accessibility':
			return $p( 'We want everyone to be able to browse, choose and buy from Hearth &amp; Hollow. This site aims to meet WCAG 2.1 level AA.' )
				. $h( 'What we do' ) . $p( 'Semantic headings and landmarks, keyboard-reachable menus and forms, visible focus, text alternatives for images, and colour contrast checked against AA.' )
				. $h( 'Tell us what is not working' ) . $p( 'If something gets in your way, please <a href="/contact/">contact us</a> and tell us the page and what happened. We will help you complete your order by phone or email in the meantime.' );
		case 'privacy':
			return $h( 'Who we are' ) . $p( 'Hearth &amp; Hollow, 214 Hollow Lane, Sacramento, CA 95814. Website: ' . esc_html( home_url( '/' ) ) . '.' )
				. $h( 'What we collect' ) . $p( 'When you order: your name, addresses, email, phone and order details. When you book a tasting, contact us or join the newsletter: the details you type into that form. Payments are handled by the payment method you choose; we never store card numbers.' )
				. $h( 'Why we use it' ) . $p( 'To fulfil and support your orders and subscriptions, run tastings you book, reply to messages, and — only if you opt in — send the newsletter. You can unsubscribe from any newsletter email in one click.' )
				. $h( 'How long we keep it' ) . $p( 'Order records are kept as long as tax law requires. Messages and booking details are deleted after two years; newsletter details are kept until you unsubscribe.' )
				. $h( 'Cookies' ) . $p( 'We use cookies that keep your cart and login working. We do not use advertising trackers.' )
				. $h( 'Your rights' ) . $p( 'You can ask for a copy of your data or for it to be deleted by <a href="/contact/">contacting us</a>.' );
	}
	return '';
}
