<?php
/**
 * Store setup: the launch gaps a fresh WooCommerce leaves open — rupee pricing, an India
 * shipping zone (flat rate, free over the threshold, studio pickup), offline payments,
 * legal + returns + contact pages, classic cart/checkout and the store address — plus the
 * "free shipping wins" rate rule.
 *
 * Run from Tools → Weftmark Setup → Finish store setup. Idempotent.
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * When free shipping qualifies, hide the paid flat rate (keep pickup)
 * so WooCommerce doesn't pre-select it.
 *
 * @param array $rates Rates.
 * @return array
 */
function weftmark_core_free_shipping_wins( $rates ) {
	$has_free = false;
	foreach ( $rates as $rate ) {
		if ( 'free_shipping' === $rate->get_method_id() ) {
			$has_free = true;
			break;
		}
	}
	if ( ! $has_free ) {
		return $rates;
	}
	foreach ( $rates as $id => $rate ) {
		if ( 'flat_rate' === $rate->get_method_id() ) {
			unset( $rates[ $id ] );
		}
	}
	return $rates;
}
add_filter( 'woocommerce_package_rates', 'weftmark_core_free_shipping_wins', 100 );

/**
 * Store currency and number format (rupees, no paise).
 */
function weftmark_core_currency_settings() {
	$opts = array(
		'woocommerce_currency'           => 'INR',
		'woocommerce_currency_pos'       => 'left',
		'woocommerce_price_num_decimals' => '0',
		'woocommerce_price_thousand_sep' => ',',
		'woocommerce_price_decimal_sep'  => '.',
		'woocommerce_default_country'    => 'IN:KA',
		'woocommerce_weight_unit'        => 'g',
		'woocommerce_dimension_unit'     => 'cm',
	);
	foreach ( $opts as $k => $v ) {
		update_option( $k, $v );
	}
}

/**
 * Create the India shipping zone once (flat rate, free over the threshold, studio pickup).
 *
 * @return bool True when created.
 */
function weftmark_core_shipping_zone() {
	if ( ! class_exists( 'WC_Shipping_Zones' ) || ! class_exists( 'WC_Shipping_Zone' ) ) {
		return false;
	}
	foreach ( WC_Shipping_Zones::get_zones() as $zone ) {
		foreach ( (array) $zone['zone_locations'] as $loc ) {
			if ( 'country' === $loc->type && 'IN' === $loc->code ) {
				return false;
			}
		}
	}
	$threshold = function_exists( 'weftmark_mod' ) ? (int) weftmark_mod( 'weftmark_free_ship' ) : 2999;
	$zone      = new WC_Shipping_Zone();
	$zone->set_zone_name( __( 'India', 'weftmark-core' ) );
	$zone->add_location( 'IN', 'country' );
	$zone->save();

	$flat = $zone->add_shipping_method( 'flat_rate' );
	update_option(
		'woocommerce_flat_rate_' . $flat . '_settings',
		array(
			'title'      => __( 'Standard (3–6 working days)', 'weftmark-core' ),
			'tax_status' => 'taxable',
			'cost'       => '99',
		)
	);
	$free = $zone->add_shipping_method( 'free_shipping' );
	update_option(
		'woocommerce_free_shipping_' . $free . '_settings',
		array(
			'title'      => __( 'Free standard shipping', 'weftmark-core' ),
			'requires'   => 'min_amount',
			'min_amount' => (string) max( 0, $threshold ),
		)
	);
	$pickup = $zone->add_shipping_method( 'local_pickup' );
	update_option(
		'woocommerce_local_pickup_' . $pickup . '_settings',
		array(
			'title'      => __( 'Pick up at the Weftmark studio, Indiranagar', 'weftmark-core' ),
			'tax_status' => 'none',
			'cost'       => '',
		)
	);
	return true;
}

/**
 * Create or refresh a page we own. Pages edited after we wrote them are left alone.
 *
 * @param string $slug       Slug.
 * @param string $title      Title.
 * @param string $content    Content.
 * @param string $excerpt    SEO excerpt.
 * @param int    $id         Existing page ID to adopt (e.g. WP's privacy page).
 * @param array  $replace_if Content fragments that mark the existing copy as placeholder text.
 * @return int
 */
function weftmark_core_store_page( $slug, $title, $content, $excerpt, $id = 0, $replace_if = array() ) {
	$page = $id ? get_post( $id ) : get_page_by_path( $slug );
	if ( $page && 'trash' === $page->post_status ) {
		$page = null;
	}
	if ( ! $page ) {
		$new = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_content' => $content,
				'post_excerpt' => $excerpt,
			)
		);
		if ( $new && ! is_wp_error( $new ) ) {
			update_post_meta( $new, '_wm_setup_hash', md5( $content ) );
		}
		return is_wp_error( $new ) ? 0 : (int) $new;
	}
	$ours        = get_post_meta( $page->ID, '_wm_setup_hash', true ) === md5( $page->post_content );
	$placeholder = false;
	foreach ( $replace_if as $needle ) {
		if ( false !== strpos( $page->post_content, $needle ) ) {
			$placeholder = true;
		}
	}
	$update = array(
		'ID'          => $page->ID,
		'post_status' => 'publish',
	);
	if ( $ours || $placeholder ) {
		$update['post_title']   = $title;
		$update['post_content'] = $content;
		$update['post_excerpt'] = $excerpt;
		$update['post_name']    = $slug;
	}
	wp_update_post( $update );
	if ( $ours || $placeholder ) {
		update_post_meta( $page->ID, '_wm_setup_hash', md5( $content ) );
	}
	return (int) $page->ID;
}

/**
 * Wrap paragraphs/headings/lists/shortcodes as block markup.
 *
 * @param array $parts Pairs of array( 'h'|'p'|'ul'|'sc', text|array ).
 * @return string
 */
function weftmark_core_blocks( $parts ) {
	$out = array();
	foreach ( $parts as $part ) {
		list( $type, $text ) = $part;
		if ( 'h' === $type ) {
			$out[] = '<!-- wp:heading --><h2 class="wp-block-heading">' . $text . '</h2><!-- /wp:heading -->';
		} elseif ( 'ul' === $type ) {
			$out[] = '<!-- wp:list --><ul class="wp-block-list"><li>' . implode( '</li><li>', $text ) . '</li></ul><!-- /wp:list -->';
		} elseif ( 'sc' === $type ) {
			$out[] = '<!-- wp:shortcode -->' . $text . '<!-- /wp:shortcode -->';
		} else {
			$out[] = '<!-- wp:paragraph --><p>' . $text . '</p><!-- /wp:paragraph -->';
		}
	}
	return implode( "\n", $out );
}

/**
 * Run the store setup.
 *
 * @return array Summary.
 */
function weftmark_core_setup_store() {
	$log  = array();
	$name = get_bloginfo( 'name' );

	// 1. Rupees + shipping zone.
	weftmark_core_currency_settings();
	$log[] = 'currency';
	if ( weftmark_core_shipping_zone() ) {
		$log[] = 'shipping zone';
	}

	// 2. Payments: offline methods so checkout works before a card/UPI processor is connected.
	$cod = (array) get_option( 'woocommerce_cod_settings', array() );
	update_option(
		'woocommerce_cod_settings',
		array_merge(
			$cod,
			array(
				'enabled'            => 'yes',
				'title'              => __( 'Cash or UPI on delivery', 'weftmark-core' ),
				'description'        => __( 'Pay the courier in cash or by scanning their UPI QR when your parcel arrives.', 'weftmark-core' ),
				'instructions'       => __( 'Please keep the exact amount or your UPI app ready when the courier arrives.', 'weftmark-core' ),
				'enable_for_methods' => isset( $cod['enable_for_methods'] ) ? $cod['enable_for_methods'] : array(),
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
				'title'        => __( 'Bank transfer (NEFT / IMPS / UPI)', 'weftmark-core' ),
				'description'  => __( 'Transfer to our account with your order number as the reference. We pack as soon as it clears.', 'weftmark-core' ),
				'instructions' => __( 'Use your order number as the payment reference. Your order ships once the transfer clears (usually same day).', 'weftmark-core' ),
			)
		)
	);
	update_option(
		'woocommerce_gateway_order',
		array(
			'cod'  => 0,
			'bacs' => 1,
		)
	);
	update_option( 'woocommerce_default_gateway', 'cod' );
	$log[] = 'payments';

	// 3. Store details + accounts.
	$opts = array(
		'woocommerce_store_address'                         => '14 Weavers Lane, HAL 2nd Stage',
		'woocommerce_store_address_2'                       => 'Indiranagar',
		'woocommerce_store_city'                            => 'Bengaluru',
		'woocommerce_store_postcode'                        => '560038',
		'woocommerce_email_from_name'                       => $name,
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_enable_myaccount_registration'         => 'yes',
		'woocommerce_registration_generate_password'        => 'yes',
		'woocommerce_enable_checkout_login_reminder'        => 'yes',
		'woocommerce_calc_taxes'                            => 'no',
		'woocommerce_prices_include_tax'                    => 'yes',
	);
	foreach ( $opts as $k => $v ) {
		update_option( $k, $v );
	}
	$log[] = 'store details';

	// 4. Classic cart/checkout: the theme's free-shipping bar, maker meter and gift wrap hook the classic templates.
	$swap = array(
		'woocommerce_cart_page_id'     => array( 'wp:woocommerce/cart', '[woocommerce_cart]' ),
		'woocommerce_checkout_page_id' => array( 'wp:woocommerce/checkout', '[woocommerce_checkout]' ),
	);
	foreach ( $swap as $option => $pair ) {
		$pid = (int) get_option( $option );
		$p   = $pid ? get_post( $pid ) : null;
		if ( $p && false !== strpos( $p->post_content, $pair[0] ) ) {
			wp_update_post(
				array(
					'ID'           => $pid,
					'post_content' => '<!-- wp:shortcode -->' . $pair[1] . '<!-- /wp:shortcode -->',
				)
			);
			$log[] = $pair[1];
		}
	}

	// 5. Legal, returns and contact pages.
	$shipping = get_page_by_path( 'shipping-delivery' );
	$ship_url = $shipping ? get_permalink( $shipping ) : home_url( '/' );
	$privacy  = weftmark_core_store_page(
		'privacy-policy',
		__( 'Privacy Policy', 'weftmark-core' ),
		weftmark_core_blocks(
			array(
				array( 'p', esc_html( sprintf( /* translators: %s: store name */ __( '%s ("we") sells handmade regional clothing online and runs fittings, Try-On deliveries and workshops from our studio in Bengaluru. This policy explains what we collect, why, and how long we keep it, in line with India’s Digital Personal Data Protection Act, 2023.', 'weftmark-core' ), $name ) ) ),
				array( 'h', __( 'What we collect', 'weftmark-core' ) ),
				array(
					'ul',
					array(
						__( '<strong>Orders:</strong> your name, delivery and billing address, email, phone and what you bought — needed to pack, ship and support your order.', 'weftmark-core' ),
						__( '<strong>Accounts and membership:</strong> your login email, saved addresses and your Circle tier.', 'weftmark-core' ),
						__( '<strong>Bookings and Home Try-On:</strong> your name, email, phone, usual size, notes and — for Try-On — your delivery address.', 'weftmark-core' ),
						__( '<strong>Contact messages:</strong> your name, email, topic, optional order number and message.', 'weftmark-core' ),
						__( '<strong>The Loom Letter:</strong> your email and, if you tell us, your favourite region.', 'weftmark-core' ),
						__( '<strong>Reviews:</strong> your display name, rating, review and optional size, fit and occasion, which are public.', 'weftmark-core' ),
					)
				),
				array( 'p', __( 'We do not store card or UPI details. When a payment processor is connected, payment details go directly to it. To limit spam we keep a one-way hash of your IP address with contact messages, never the address itself.', 'weftmark-core' ) ),
				array( 'h', __( 'Cookies', 'weftmark-core' ) ),
				array( 'p', __( 'We use essential cookies to keep your bag, your login and your Compare and Try-On trays working. We do not use advertising cookies.', 'weftmark-core' ) ),
				array( 'h', __( 'Who we share it with', 'weftmark-core' ) ),
				array( 'p', __( 'Only the courier that delivers your order or Try-On box, and the payment provider that processes your payment. Makers see your first name and city on their thank-you card, nothing more. We never sell your data.', 'weftmark-core' ) ),
				array( 'h', __( 'How long we keep it', 'weftmark-core' ) ),
				array( 'p', __( 'Order records for 8 years (GST law). Contact messages for 2 years. Newsletter details until you unsubscribe. Bookings for 1 year after the date.', 'weftmark-core' ) ),
				array( 'h', __( 'Your rights', 'weftmark-core' ) ),
				array( 'p', __( 'You can ask for a copy of your data, or for it to be corrected or erased, through our Contact page. Every newsletter has a one-click unsubscribe link.', 'weftmark-core' ) ),
			)
		),
		__( 'How Weftmark collects, uses and protects your data when you order, book a fitting or Home Try-On, contact us or subscribe to the Loom Letter.', 'weftmark-core' ),
		(int) get_option( 'wp_page_for_privacy_policy' ),
		array( 'Suggested text:', 'wp-block-heading">Who we are' )
	);
	update_option( 'wp_page_for_privacy_policy', $privacy );

	$returns = weftmark_core_store_page(
		'refund_returns',
		__( 'Exchanges, Returns & the Fair Fit Promise', 'weftmark-core' ),
		weftmark_core_blocks(
			array(
				array( 'p', __( 'Handmade sizing can surprise anyone. If it doesn’t fit, <strong>exchanges are free within 30 days</strong> and we collect from your door. Prefer a refund? Return unworn pieces with tags within 15 days.', 'weftmark-core' ) ),
				array( 'h', __( 'How to exchange or return', 'weftmark-core' ) ),
				array(
					'ul',
					array(
						__( 'Send your order number, the piece and the size you’d like through the Contact page.', 'weftmark-core' ),
						__( 'We book a free pickup within two working days and ship the new size as soon as the courier scans the parcel.', 'weftmark-core' ),
						__( 'Refunds go back to your original payment method (or by bank transfer for cash-on-delivery orders) within 5 working days of the piece reaching us.', 'weftmark-core' ),
					)
				),
				array( 'h', __( 'What can’t come back', 'weftmark-core' ) ),
				array( 'p', __( 'Hem-tailored pieces can be exchanged for size but not refunded. Earrings and worn items can’t be returned for hygiene reasons. Natural colour variation, slubs and small printing irregularities are part of handmade cloth and aren’t defects.', 'weftmark-core' ) ),
				array( 'h', __( 'Home Try-On', 'weftmark-core' ) ),
				array( 'p', __( 'Keep a Try-On box for 5 days. You pay only for what you keep; we collect the rest free.', 'weftmark-core' ) ),
				array( 'p', sprintf( /* translators: %s: URL */ __( 'Delivery details are on our <a href="%s">Shipping &amp; Delivery</a> page.', 'weftmark-core' ), esc_url( $ship_url ) ) ),
			)
		),
		__( 'Weftmark’s Fair Fit Promise: free size exchanges within 30 days with doorstep pickup, refunds within 15 days, and free Home Try-On.', 'weftmark-core' ),
		(int) get_option( 'woocommerce_refund_returns_page_id' ),
		array( 'This is a sample page.' )
	);
	update_option( 'woocommerce_refund_returns_page_id', $returns );

	$terms = weftmark_core_store_page(
		'terms',
		__( 'Terms & Conditions', 'weftmark-core' ),
		weftmark_core_blocks(
			array(
				array( 'p', esc_html( sprintf( /* translators: %s: store name */ __( 'These terms apply to orders placed with %s. By placing an order you agree to them.', 'weftmark-core' ), $name ) ) ),
				array( 'h', __( 'Orders and prices', 'weftmark-core' ) ),
				array( 'p', __( 'Prices are in Indian rupees and include GST. Wardrobe savings, member discounts, tailoring and gift-wrap fees are calculated in your bag before you pay. We confirm every order by email; a contract is formed when we dispatch it.', 'weftmark-core' ) ),
				array( 'h', __( 'Handmade goods', 'weftmark-core' ) ),
				array( 'p', __( 'Every piece is made by hand. Photos are of a sample; your piece may differ slightly in colour, print placement and texture. Measurements can vary by up to 2 cm.', 'weftmark-core' ) ),
				array( 'h', __( 'Payment', 'weftmark-core' ) ),
				array( 'p', __( 'We accept the payment methods shown at checkout. Bank-transfer orders ship once the payment clears; unpaid orders are cancelled after 5 days.', 'weftmark-core' ) ),
				array( 'h', __( 'Delivery', 'weftmark-core' ) ),
				array( 'p', sprintf( /* translators: %s: URL */ __( 'Rates and the free-shipping threshold are on our <a href="%s">Shipping &amp; Delivery</a> page. Delivery dates are estimates.', 'weftmark-core' ), esc_url( $ship_url ) ) ),
				array( 'h', __( 'Membership', 'weftmark-core' ) ),
				array( 'p', __( 'Circle and Patron memberships start when the payment is received and run for the month or year paid. Perks apply when you are signed in to the account that bought them.', 'weftmark-core' ) ),
				array( 'h', __( 'Bookings and Home Try-On', 'weftmark-core' ) ),
				array( 'p', __( 'Booking requests are confirmed by email and can be changed or cancelled free up to 24 hours before. Try-On pieces stay our property until you choose to keep and pay for them; please return them unworn outside the house and with tags.', 'weftmark-core' ) ),
				array( 'h', __( 'Returns', 'weftmark-core' ) ),
				array( 'p', __( 'Our Fair Fit Promise is described on the Exchanges & Returns page and does not affect your rights under the Consumer Protection Act, 2019.', 'weftmark-core' ) ),
			)
		),
		__( 'Weftmark terms and conditions: ordering, prices in rupees, handmade variation, payment, delivery, membership, Home Try-On and returns.', 'weftmark-core' ),
		(int) get_option( 'woocommerce_terms_page_id' )
	);
	update_option( 'woocommerce_terms_page_id', $terms );

	$contact = weftmark_core_store_page(
		'contact',
		__( 'Contact Us', 'weftmark-core' ),
		weftmark_core_blocks(
			array(
				array( 'p', __( 'Questions about sizing, an order, a Try-On box or a maker? Our studio team answers every message, usually within one working day.', 'weftmark-core' ) ),
				array( 'sc', '[weftmark_contact]' ),
				array( 'h', __( 'Visit the studio', 'weftmark-core' ) ),
				array( 'p', __( 'Weftmark Studio, 14 Weavers Lane, HAL 2nd Stage, Indiranagar, Bengaluru 560038. Tuesday to Sunday, 11 am – 8 pm. Fittings and draping sessions by booking; walk-ins welcome.', 'weftmark-core' ) ),
			)
		),
		__( 'Contact Weftmark about sizing, orders, Home Try-On, studio fittings or becoming a maker partner. We reply within one working day.', 'weftmark-core' )
	);
	$log[] = 'pages';

	// 6. Help menu: add the new pages once.
	$menu = wp_get_nav_menu_object( 'Weftmark help' );
	if ( $menu ) {
		$have = array();
		foreach ( (array) wp_get_nav_menu_items( $menu->term_id ) as $item ) {
			$have[] = (int) $item->object_id;
		}
		foreach ( array( $contact, $returns, $privacy, $terms ) as $pid ) {
			if ( $pid && ! in_array( $pid, $have, true ) ) {
				wp_update_nav_menu_item(
					$menu->term_id,
					0,
					array(
						'menu-item-object-id' => $pid,
						'menu-item-object'    => 'page',
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-title'     => 'refund_returns' === get_post_field( 'post_name', $pid ) ? __( 'Exchanges & returns', 'weftmark-core' ) : '',
					)
				);
			}
		}
		$log[] = 'menu';
	}

	// 7. WordPress sample content.
	foreach ( array( array( 'sample-page', 'page' ), array( 'hello-world', 'post' ) ) as $sample ) {
		$p = get_page_by_path( $sample[0], OBJECT, $sample[1] );
		if ( $p && 'publish' === $p->post_status ) {
			wp_trash_post( $p->ID );
		}
	}

	flush_rewrite_rules();
	update_option(
		'weftmark_store_setup_log',
		array(
			'date'  => current_time( 'mysql' ),
			'steps' => $log,
		),
		false
	);
	return $log;
}
