<?php
/**
 * Idempotent store setup: settings, shipping, payments, the welcome coupon,
 * content pages and menus. Run from Moss & Mutt → Setup (or WP-CLI/PHP).
 * Safe to run again: it only creates what is missing and never overwrites a
 * page that staff have edited.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmc_setup_store() {
	$log = array();
	$log = array_merge( $log, mmc_setup_settings() );
	$log = array_merge( $log, mmc_setup_shipping() );
	$log = array_merge( $log, mmc_setup_coupon() );
	$log = array_merge( $log, mmc_setup_pages() );
	$log = array_merge( $log, mmc_setup_menus() );
	update_option( 'mmc_setup_done', current_time( 'mysql' ) );
	flush_rewrite_rules();
	return $log;
}

function mmc_setup_settings() {
	$defaults = array(
		'blogname'                                    => 'Moss & Mutt',
		'blogdescription'                             => 'Sustainable pet supplies. Good for pets, lighter on the planet.',
		'woocommerce_currency'                        => 'USD',
		'woocommerce_default_country'                 => 'US:OR',
		'woocommerce_store_address'                   => '418 SE Fern Street',
		'woocommerce_store_city'                      => 'Portland',
		'woocommerce_store_postcode'                  => '97214',
		'woocommerce_allowed_countries'               => 'specific',
		'woocommerce_specific_allowed_countries'      => array( 'US' ),
		'woocommerce_ship_to_countries'               => '',
		'woocommerce_calc_taxes'                      => 'no',
		'woocommerce_coming_soon'                     => 'no',
		'woocommerce_store_pages_only'                => 'no',
		'woocommerce_enable_guest_checkout'           => 'yes',
		'woocommerce_enable_checkout_login_reminder'  => 'yes',
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_enable_myaccount_registration'   => 'yes',
		'woocommerce_enable_reviews'                  => 'yes',
		'woocommerce_review_rating_verification_label' => 'yes',
		'woocommerce_manage_stock'                    => 'yes',
		'woocommerce_notify_low_stock_amount'         => '4',
		'woocommerce_email_from_name'                 => 'Moss & Mutt',
		'woocommerce_email_base_color'                => '#35634b',
		'woocommerce_email_background_color'          => '#f9f6ef',
		'woocommerce_email_footer_text'               => 'Moss & Mutt · 418 SE Fern Street, Portland · Good for pets, lighter on the planet.',
		'woocommerce_task_list_hidden'                => 'yes',
		'woocommerce_show_marketplace_suggestions'    => 'no',
		'woocommerce_allow_tracking'                  => 'no',
		'woocommerce_onboarding_profile'              => array(
			'skipped'   => true,
			'completed' => true,
		),
		'woocommerce_cod_settings'                    => array(
			'enabled'            => 'yes',
			'title'              => 'Pay on delivery',
			'description'        => 'Pay in cash or by card when your order arrives (local delivery and shop pickup).',
			'instructions'       => 'Please have the order total ready when your parcel arrives.',
			'enable_for_methods' => array(),
			'enable_for_virtual' => 'yes',
		),
		'woocommerce_bacs_settings'                   => array(
			'enabled'      => 'yes',
			'title'        => 'Direct bank transfer',
			'description'  => 'Use your order number as the payment reference. We ship as soon as the funds arrive.',
			'instructions' => 'Use your order number as the payment reference. Your order ships once the transfer clears (usually 1–2 working days).',
		),
		'mmc_impact_percent'                          => 1,
		'mmc_swap_capacity'                           => 1,
		'mmc_welcome_coupon'                          => 'WELCOME10',
		'mmc_free_shipping_min'                       => 55,
		'blog_public'                                 => '0',
		'timezone_string'                             => 'America/Los_Angeles',
		'date_format'                                 => 'F j, Y',
		'posts_per_page'                              => 9,
	);
	$log = array();
	foreach ( $defaults as $key => $value ) {
		// Gateways and store basics are always enforced; other options only when unset.
		$force = in_array( $key, array( 'woocommerce_cod_settings', 'woocommerce_bacs_settings', 'woocommerce_coming_soon', 'blogname' ), true );
		if ( $force || false === get_option( $key, false ) || '' === get_option( $key ) ) {
			update_option( $key, $value );
		}
	}
	if ( ! get_option( 'woocommerce_email_from_address' ) || 'admin@example.com' === get_option( 'woocommerce_email_from_address' ) ) {
		update_option( 'woocommerce_email_from_address', 'hello@mossandmutt.com' );
	}
	if ( ! is_array( get_option( 'mmc_rescue_partners' ) ) ) {
		update_option( 'mmc_rescue_partners', mmc_default_rescue_partners() );
	}
	$log[] = 'Settings: store address, USD, US-only shipping, guest + account checkout, pay on delivery and bank transfer enabled.';
	return $log;
}

function mmc_setup_shipping() {
	$log   = array();
	$zones = WC_Shipping_Zones::get_zones();
	$zone  = null;
	foreach ( $zones as $z ) {
		if ( 'United States' === $z['zone_name'] ) {
			$zone = new WC_Shipping_Zone( $z['id'] );
		}
	}
	if ( ! $zone ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'United States' );
		$zone->set_zone_order( 1 );
		$zone->add_location( 'US', 'country' );
		$zone->save();
		$log[] = 'Shipping zone "United States" created.';
	}
	$have = wp_list_pluck( $zone->get_shipping_methods(), 'id' );
	$min  = (string) get_option( 'mmc_free_shipping_min', 55 );
	// Free first, so it is pre-selected when it qualifies.
	if ( ! in_array( 'free_shipping', $have, true ) ) {
		$id = $zone->add_shipping_method( 'free_shipping' );
		update_option(
			"woocommerce_free_shipping_{$id}_settings",
			array(
				'title'            => 'Free carbon-neutral shipping',
				'requires'         => 'min_amount',
				'min_amount'       => $min,
				'ignore_discounts' => 'no',
			)
		);
		$log[] = "Free shipping over \${$min} added.";
	}
	if ( ! in_array( 'flat_rate', $have, true ) ) {
		$id = $zone->add_shipping_method( 'flat_rate' );
		update_option(
			"woocommerce_flat_rate_{$id}_settings",
			array(
				'title'      => 'Carbon-neutral standard (3–5 days)',
				'tax_status' => 'none',
				'cost'       => '6.50',
			)
		);
		$log[] = 'Flat rate $6.50 added.';
	}
	if ( ! in_array( 'local_pickup', $have, true ) ) {
		$id = $zone->add_shipping_method( 'local_pickup' );
		update_option(
			"woocommerce_local_pickup_{$id}_settings",
			array(
				'title'      => 'Pick up at our Fern Street shop',
				'tax_status' => 'none',
				'cost'       => '0',
			)
		);
		$log[] = 'Shop pickup added.';
	}
	return $log;
}

function mmc_setup_coupon() {
	$code = mmc_welcome_coupon();
	if ( wc_get_coupon_id_by_code( $code ) ) {
		return array();
	}
	$coupon = new WC_Coupon();
	$coupon->set_code( $code );
	$coupon->set_description( 'Newsletter welcome: 10% off a first order.' );
	$coupon->set_discount_type( 'percent' );
	$coupon->set_amount( 10 );
	$coupon->set_individual_use( true );
	$coupon->set_usage_limit_per_user( 1 );
	$coupon->set_exclude_sale_items( true );
	$coupon->save();
	return array( "Coupon {$code} created." );
}

/** slug => array( title, content, template ). */
function mmc_setup_page_definitions() {
	$email = 'hello@mossandmutt.com';
	return array(
		'eco-swap-session' => array( 'Eco Swap Session', '[moss_swap_session]', 'template-eco-swap-session.php' ),
		'choose-better'    => array( 'Choose Better', '', 'template-choose-better.php' ),
		'our-materials'    => array( 'Our materials', '', 'template-materials.php' ),
		'our-impact'       => array(
			'Our impact',
			"<p class=\"mm-lead\">Every order sends 1% of its item total to a local rescue. You choose which one at checkout, and we publish the running total right here.</p>\n\n[moss_impact]\n\n<h2>How it works</h2>\n<ol>\n<li><strong>You pick a partner at checkout.</strong> Or choose \"where it is needed most\" and we split it evenly.</li>\n<li><strong>We pledge 1% when your order is paid.</strong> It is calculated on the items, after any discount, before shipping.</li>\n<li><strong>We pay out every quarter.</strong> Cancelled or refunded orders are taken off the total before we do.</li>\n</ol>\n<h2>Plastic-light, always</h2>\n<p>Orders ship in recycled cardboard with paper tape and no plastic fill. Shipping is carbon-neutral through verified offset projects while we work on lower-impact delivery.</p>",
			'',
		),
		'contact'          => array(
			'Contact us',
			"<p class=\"mm-lead\">Questions about an order, a material, or what will survive your chewer? A real human replies within one working day.</p>\n\n[moss_contact]\n\n<h2>Other ways to reach us</h2>\n<p><strong>Email:</strong> <a href=\"mailto:{$email}\">{$email}</a><br><strong>Shop:</strong> 418 SE Fern Street, Portland, OR 97214<br><strong>Hours:</strong> Tuesday to Saturday, 10 am to 5 pm</p>",
			'',
		),
		'track-order'      => array( 'Track your order', "<p>Enter your order number and the email you used at checkout. Signed in? Your orders are also in <a href=\"{home}/my-account/orders/\">your account</a>.</p>\n\n[woocommerce_order_tracking]", '' ),
		'returns'          => array(
			'Returns & exchanges',
			"<p class=\"mm-lead\">If something isn't right for your pet, send it back within 30 days of delivery.</p>\n<h2>The basics</h2>\n<ul>\n<li>Unused items in their original packaging can be returned within 30 days for a refund or exchange.</li>\n<li>Toys and chews that have been used can't be resold, but if one fails early, tell us. Our durable pieces are covered by a one-year repair-or-replace promise.</li>\n<li>Beds and bedding with removable covers can be returned if the cover is unwashed and the tags are attached.</li>\n</ul>\n<h2>How to start a return</h2>\n<ol>\n<li><a href=\"{home}/contact/?topic=returns\">Send us a message</a> with your order number.</li>\n<li>We email a prepaid, carbon-neutral return label (free for faulty items; \$5 is deducted otherwise).</li>\n<li>Refunds go back to your original payment method within 5 working days of the parcel reaching us.</li>\n</ol>",
			'',
		),
		'shipping'         => array(
			'Shipping & delivery',
			"<ul>\n<li><strong>Free carbon-neutral shipping</strong> on US orders over \$55.</li>\n<li><strong>Standard shipping</strong> is \$6.50 and arrives in 3 to 5 working days.</li>\n<li><strong>Shop pickup</strong> at 418 SE Fern Street, Portland, is free. We email you when your order is ready.</li>\n</ul>\n<p>We currently ship within the United States only. Every parcel is packed in recycled cardboard with paper tape and paper fill.</p>",
			'',
		),
		'privacy-policy'   => array(
			'Privacy policy',
			"<p>Last updated: " . date_i18n( 'F j, Y' ) . "</p>\n<h2>What we collect</h2>\n<p>When you order, we collect your name, email, phone, billing and shipping address and order details so we can deliver it. When you book an Eco Swap Session, send a message or join our newsletter, we store what you enter in that form.</p>\n<h2>How we use it</h2>\n<ul>\n<li>To process orders, deliveries, returns and your chosen rescue donation.</li>\n<li>To answer your messages and run swap sessions you book.</li>\n<li>To send our newsletter, only if you sign up. Every email has an unsubscribe link.</li>\n</ul>\n<h2>Who we share it with</h2>\n<p>Only the services needed to run the shop: our payment and delivery partners. We never sell your data. Rescue partners receive a total amount, not your details.</p>\n<h2>How long we keep it</h2>\n<p>Order records are kept for 7 years for tax purposes. Messages and session notes are deleted after 2 years. Newsletter details are removed when you unsubscribe and ask us to delete them.</p>\n<h2>Your choices</h2>\n<p>You can ask to see, correct or delete your data at any time: email <a href=\"mailto:{$email}\">{$email}</a>.</p>\n<h2>Cookies</h2>\n<p>We use the cookies needed for your cart, checkout and account. We do not use advertising cookies.</p>",
			'',
		),
		'terms'            => array(
			'Terms & conditions',
			"<h2>Ordering</h2>\n<p>By placing an order you confirm that the details you give are correct. Your order is accepted when we email a confirmation. Prices are in US dollars and include all charges except shipping, which is shown before you pay.</p>\n<h2>Payment</h2>\n<p>We accept direct bank transfer and pay on delivery. Bank transfer orders ship once payment clears; unpaid orders are cancelled after 7 days.</p>\n<h2>Delivery</h2>\n<p>See our <a href=\"{home}/shipping/\">shipping page</a> for times and costs. Risk passes to you on delivery.</p>\n<h2>Returns</h2>\n<p>You may return items within 30 days as described in our <a href=\"{home}/returns/\">returns policy</a>. This does not affect your statutory rights.</p>\n<h2>Product care and safety</h2>\n<p>Supervise pets with toys and chews and replace them when worn. Our material claims describe the product as supplied; see each product's Materials &amp; impact tab.</p>\n<h2>Eco Swap Sessions</h2>\n<p>Sessions are free advice with no obligation to buy. Recommendations are general guidance and not veterinary advice.</p>\n<h2>Rescue donations</h2>\n<p>Our 1% pledge is paid by Moss &amp; Mutt from its revenue; it is not a charitable donation by you and is not tax-deductible for you.</p>\n<h2>Contact</h2>\n<p>Moss &amp; Mutt, 418 SE Fern Street, Portland, OR 97214 · <a href=\"mailto:{$email}\">{$email}</a></p>",
			'',
		),
		'accessibility'    => array(
			'Accessibility',
			"<p>We want everyone to be able to shop with us. This site aims to meet WCAG 2.1 level AA: it works with a keyboard and screen readers, respects your reduced-motion setting (animations are switched off when you ask your device for less motion), and keeps text readable at 200% zoom.</p>\n<p>If anything gets in your way, <a href=\"{home}/contact/\">tell us</a> or email <a href=\"mailto:{$email}\">{$email}</a> and we will help you complete your order by email or phone.</p>",
			'',
		),
		'journal'          => array( 'Journal', '', '' ),
		'home'             => array( 'Home', '', '' ),
	);
}

function mmc_setup_pages() {
	$log = array();
	$ids = array();
	$home = untrailingslashit( home_url() );
	foreach ( mmc_setup_page_definitions() as $slug => $def ) {
		$def[1] = str_replace( '{home}', $home, $def[1] );
		$page   = get_page_by_path( $slug );
		if ( ! $page && 'privacy-policy' === $slug && get_option( 'wp_page_for_privacy_policy' ) ) {
			$page = get_post( (int) get_option( 'wp_page_for_privacy_policy' ) );
		}
		if ( $page ) {
			$update = array( 'ID' => $page->ID );
			if ( 'publish' !== $page->post_status ) {
				$update['post_status'] = 'publish';
			}
			// Replace WordPress's privacy template text, but leave staff edits alone.
			if ( 'privacy-policy' === $slug && false !== strpos( $page->post_content, 'wp-block-heading' ) && false !== strpos( $page->post_content, 'Suggested text' ) ) {
				$update['post_content'] = $def[1];
				$update['post_title']   = $def[0];
				$update['post_name']    = 'privacy-policy';
			}
			if ( count( $update ) > 1 ) {
				wp_update_post( $update );
				$log[] = "Page {$slug} updated.";
			}
			$ids[ $slug ] = $page->ID;
		} else {
			$ids[ $slug ] = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $def[0],
					'post_name'    => $slug,
					'post_content' => $def[1],
				)
			);
			$log[] = "Page {$slug} created.";
		}
		if ( $def[2] ) {
			update_post_meta( $ids[ $slug ], '_wp_page_template', $def[2] );
		}
	}

	// Static front page + journal, WooCommerce policy pages.
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	update_option( 'page_for_posts', $ids['journal'] );
	update_option( 'wp_page_for_privacy_policy', $ids['privacy-policy'] );
	update_option( 'woocommerce_terms_page_id', $ids['terms'] );
	update_option( 'woocommerce_refund_returns_page_id', $ids['returns'] );

	// The theme styles WooCommerce's classic cart and checkout markup.
	foreach ( array(
		'cart'     => '[woocommerce_cart]',
		'checkout' => '[woocommerce_checkout]',
	) as $key => $shortcode ) {
		$pid = wc_get_page_id( $key );
		if ( $pid > 0 && false === strpos( get_post_field( 'post_content', $pid ), $shortcode ) ) {
			wp_update_post(
				array(
					'ID'           => $pid,
					'post_content' => '<!-- wp:shortcode -->' . $shortcode . '<!-- /wp:shortcode -->',
				)
			);
			$log[] = "WooCommerce {$key} switched to the classic shortcode.";
		}
	}

	// WordPress's starter content.
	foreach ( array(
		'hello-world' => 'post',
		'sample-page' => 'page',
	) as $slug => $type ) {
		$p = get_page_by_path( $slug, OBJECT, $type );
		if ( $p && 'trash' !== $p->post_status ) {
			wp_trash_post( $p->ID );
			$log[] = "Trashed {$slug}.";
		}
	}
	// The draft refund page WooCommerce makes on install, now replaced by /returns/.
	$wc_refund = get_page_by_path( 'refund_returns' );
	if ( $wc_refund && 'trash' !== $wc_refund->post_status ) {
		wp_trash_post( $wc_refund->ID );
	}
	return $log;
}

function mmc_setup_menu( $name, $location, $items ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		$menu_id = $menu->term_id;
	} else {
		$menu_id = wp_create_nav_menu( $name );
		foreach ( $items as $i => $item ) {
			$args = array(
				'menu-item-title'    => $item[0],
				'menu-item-status'   => 'publish',
				'menu-item-position' => $i + 1,
			);
			if ( 'page' === $item[1] ) {
				$args += array(
					'menu-item-type'      => 'post_type',
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $item[2],
				);
			} elseif ( 'cat' === $item[1] ) {
				$args += array(
					'menu-item-type'      => 'taxonomy',
					'menu-item-object'    => 'product_cat',
					'menu-item-object-id' => $item[2],
				);
			} else {
				$args += array(
					'menu-item-type' => 'custom',
					'menu-item-url'  => $item[2],
				);
			}
			wp_update_nav_menu_item( $menu_id, 0, $args );
		}
	}
	$locations              = get_theme_mod( 'nav_menu_locations', array() );
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	return $menu ? array() : array( "Menu {$name} created." );
}

function mmc_setup_menus() {
	$page = function ( $slug ) {
		$p = get_page_by_path( $slug );
		return $p ? $p->ID : 0;
	};
	$cat  = function ( $slug ) {
		$t = get_term_by( 'slug', $slug, 'product_cat' );
		return $t ? $t->term_id : 0;
	};
	$primary = array( array( 'Shop all', 'page', wc_get_page_id( 'shop' ) ) );
	foreach ( array(
		'dogs' => 'Dogs',
		'cats' => 'Cats',
	) as $slug => $label ) {
		$primary[] = $cat( $slug ) ? array( $label, 'cat', $cat( $slug ) ) : array( $label, 'custom', home_url( '/product-category/' . $slug . '/' ) );
	}
	$primary[] = array( 'Our materials', 'page', $page( 'our-materials' ) );
	$primary[] = array( 'Swap session', 'page', $page( 'eco-swap-session' ) );

	$footer = array(
		array( 'Privacy', 'page', $page( 'privacy-policy' ) ),
		array( 'Terms', 'page', $page( 'terms' ) ),
		array( 'Accessibility', 'page', $page( 'accessibility' ) ),
	);
	return array_merge(
		mmc_setup_menu( 'Primary', 'primary', $primary ),
		mmc_setup_menu( 'Footer legal', 'footer', $footer )
	);
}
