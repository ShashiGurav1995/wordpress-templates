<?php
/**
 * Store setup: launch gaps the demo importer leaves open (payments, legal
 * pages, contact page, classic cart/checkout, store address), plus the
 * "free shipping wins" shipping rule.
 *
 * Run from Tools → Panforge Setup → Finish store setup. Idempotent.
 *
 * @package PanforgeCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * When free shipping qualifies, hide paid courier rates (keep pickup) so
 * WooCommerce doesn't pre-select the $6.95 flat rate.
 *
 * @param array $rates Rates.
 * @return array
 */
function panforge_core_free_shipping_wins( $rates ) {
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
add_filter( 'woocommerce_package_rates', 'panforge_core_free_shipping_wins', 100 );

/**
 * Create or refresh a page we own. Pages edited after we wrote them are left alone.
 *
 * @param string $slug     Slug.
 * @param string $title    Title.
 * @param string $content  Content.
 * @param string $excerpt  SEO excerpt.
 * @param int    $id       Existing page ID to adopt (e.g. WP's privacy page).
 * @param array  $replace_if Content fragments that mark the existing copy as placeholder text.
 * @return int
 */
function panforge_core_store_page( $slug, $title, $content, $excerpt, $id = 0, $replace_if = array() ) {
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
			update_post_meta( $new, '_pf_setup_hash', md5( $content ) );
		}
		return is_wp_error( $new ) ? 0 : (int) $new;
	}
	$ours        = get_post_meta( $page->ID, '_pf_setup_hash', true ) === md5( $page->post_content );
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
		update_post_meta( $page->ID, '_pf_setup_hash', md5( $content ) );
	}
	return (int) $page->ID;
}

/**
 * Wrap paragraphs/headings as block markup.
 *
 * @param array $parts Pairs of array( 'h'|'p'|'ul', text|array ).
 * @return string
 */
function panforge_core_blocks( $parts ) {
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
function panforge_core_setup_store() {
	$log  = array();
	$name = get_bloginfo( 'name' );

	// 1. Payments: offline methods so checkout works before a card processor is connected.
	$cod = (array) get_option( 'woocommerce_cod_settings', array() );
	update_option(
		'woocommerce_cod_settings',
		array_merge(
			$cod,
			array(
				'enabled'            => 'yes',
				'title'              => __( 'Cash on delivery or pickup', 'panforge-core' ),
				'description'        => __( 'Pay in cash when your parcel arrives, or at the kitchen door when you collect.', 'panforge-core' ),
				'instructions'       => __( 'Please have the exact amount ready — our couriers and kitchen team carry little change.', 'panforge-core' ),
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
				'title'        => __( 'Direct bank transfer', 'panforge-core' ),
				'description'  => __( 'Pay by bank transfer. Use your order number as the reference; we weigh and pack as soon as the payment clears.', 'panforge-core' ),
				'instructions' => __( 'Use your order number as the payment reference. Your order ships once the transfer clears (usually 1–2 business days).', 'panforge-core' ),
			)
		)
	);
	update_option( 'woocommerce_gateway_order', array( 'cod' => 0, 'bacs' => 1 ) );
	update_option( 'woocommerce_default_gateway', 'cod' );
	$log[] = 'payments';

	// 2. Store details + accounts.
	$opts = array(
		'woocommerce_store_address'                         => '12 Mill Lane',
		'woocommerce_store_address_2'                       => '',
		'woocommerce_store_city'                            => 'Sacramento',
		'woocommerce_store_postcode'                        => '95814',
		'woocommerce_default_country'                       => 'US:CA',
		'woocommerce_email_from_name'                       => $name,
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_enable_myaccount_registration'         => 'yes',
		'woocommerce_registration_generate_password'        => 'yes',
		'woocommerce_enable_checkout_login_reminder'        => 'yes',
	);
	foreach ( $opts as $k => $v ) {
		update_option( $k, $v );
	}
	$log[] = 'store details';

	// 3. Classic cart/checkout: the theme's free-shipping bar, reassurance and sharp-edge notices hook the classic templates.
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

	// 4. Legal, returns and contact pages.
	$shipping = get_page_by_path( 'shipping-delivery' );
	$ship_url = $shipping ? get_permalink( $shipping ) : home_url( '/' );
	$privacy  = panforge_core_store_page(
		'privacy-policy',
		__( 'Privacy Policy', 'panforge-core' ),
		panforge_core_blocks(
			array(
				array( 'p', esc_html( sprintf( /* translators: %s: store name */ __( '%s ("we") sells specialty kitchen tools online and runs sharpening and cooking classes from our workshop at 40 Foundry Row. This policy explains what we collect, why, and how long we keep it.', 'panforge-core' ), $name ) ) ),
				array( 'h', __( 'What we collect', 'panforge-core' ) ),
				array(
					'ul',
					array(
						__( '<strong>Orders:</strong> your name, delivery and billing address, email, phone and what you bought — needed to pack, ship and support your order.', 'panforge-core' ),
						__( '<strong>Accounts:</strong> if you create one, your login email and saved addresses.', 'panforge-core' ),
						__( '<strong>Class, sharpening and consult bookings:</strong> your name, email, optional phone and any notes about what you cook or are bringing in.', 'panforge-core' ),
						__( '<strong>Contact messages:</strong> your name, email, topic, optional order number and message.', 'panforge-core' ),
						__( '<strong>The Sharp Letter:</strong> your email and, if you tell us, what you cook most.', 'panforge-core' ),
						__( '<strong>Reviews:</strong> your display name, rating, review and the optional “What did you cook first?” answer, which are public.', 'panforge-core' ),
					)
				),
				array( 'p', __( 'We do not store full card numbers. When a card processor is connected, payment details go directly to it. To limit spam we keep a one-way hash of your IP address with contact messages, never the address itself.', 'panforge-core' ) ),
				array( 'h', __( 'Cookies', 'panforge-core' ) ),
				array( 'p', __( 'We use essential cookies to keep your cart, your login and your “Compare” tray working. We do not use advertising cookies.', 'panforge-core' ) ),
				array( 'h', __( 'Who we share it with', 'panforge-core' ) ),
				array( 'p', __( 'Only the carriers that deliver your order and the payment provider that processes it. We never sell your data.', 'panforge-core' ) ),
				array( 'h', __( 'How long we keep it', 'panforge-core' ) ),
				array( 'p', __( 'Order records for 7 years (tax law). Contact messages for 2 years. Newsletter details until you unsubscribe. Class bookings for 1 year after the session.', 'panforge-core' ) ),
				array( 'h', __( 'Your rights', 'panforge-core' ) ),
				array( 'p', __( 'You can ask for a copy of your data, or for it to be corrected or deleted, through our Contact page. Every newsletter has a one-click unsubscribe link.', 'panforge-core' ) ),
			)
		),
		__( 'How Panforge collects, uses and protects your data when you order, book a class or sharpening slot, contact us or subscribe to the Sharp Letter.', 'panforge-core' ),
		(int) get_option( 'wp_page_for_privacy_policy' ),
		array( 'Suggested text:', 'wp-block-heading">Who we are' )
	);
	update_option( 'wp_page_for_privacy_policy', $privacy );

	$returns = panforge_core_store_page(
		'refund_returns',
		__( 'Returns & the Forged-for-Life Promise', 'panforge-core' ),
		panforge_core_blocks(
			array(
				array( 'p', __( 'Use it, cook with it, and if it isn’t right for your kitchen, send it back within <strong>60 days</strong> — even if it’s been used. Defects are covered for the life of the tool, and every knife we sell gets free sharpening for life.', 'panforge-core' ) ),
				array( 'h', __( 'How to claim', 'panforge-core' ) ),
				array(
					'ul',
					array(
						__( 'Send us your order number and a photo through the Contact page.', 'panforge-core' ),
						__( 'Tell us what happened and how you were using it. It helps us choose better tools.', 'panforge-core' ),
						__( 'We email a prepaid label within one business day, then refund your original payment method when the tool arrives.', 'panforge-core' ),
					)
				),
				array( 'h', __( 'Used items', 'panforge-core' ) ),
				array( 'p', __( 'Clean, undamaged tools can come back within 60 days even after use. Wear from normal cooking is fine; chips, bent tips and dishwasher damage on hand-wash-only items aren’t covered.', 'panforge-core' ) ),
				array( 'h', __( 'Exceptions', 'panforge-core' ) ),
				array( 'p', __( 'Engraved items can only be returned if faulty. Class seats and sharpening slots can be cancelled free up to 48 hours before the session.', 'panforge-core' ) ),
				array( 'p', sprintf( /* translators: %s: URL */ __( 'Delivery and blade-safe shipping details are on our <a href="%s">Shipping &amp; Delivery</a> page.', 'panforge-core' ), esc_url( $ship_url ) ) ),
			)
		),
		__( 'Panforge’s Forged-for-Life Promise: 60-day returns even after use, lifetime defect cover and free sharpening for life on every knife.', 'panforge-core' ),
		(int) get_option( 'woocommerce_refund_returns_page_id' ),
		array( 'This is a sample page.' )
	);
	update_option( 'woocommerce_refund_returns_page_id', $returns );

	$terms = panforge_core_store_page(
		'terms',
		__( 'Terms & Conditions', 'panforge-core' ),
		panforge_core_blocks(
			array(
				array( 'p', esc_html( sprintf( /* translators: %s: store name */ __( 'These terms apply to orders placed with %s. By placing an order you agree to them.', 'panforge-core' ), $name ) ) ),
				array( 'h', __( 'Orders and prices', 'panforge-core' ) ),
				array( 'p', __( 'Prices are in US dollars. Build-a-kit savings and engraving fees are calculated in your cart before you pay. We confirm every order by email; a contract is formed when we dispatch it.', 'panforge-core' ) ),
				array( 'h', __( 'Payment', 'panforge-core' ) ),
				array( 'p', __( 'We accept the payment methods shown at checkout. Orders paid by bank transfer ship once the payment clears; unpaid orders are cancelled after 7 days.', 'panforge-core' ) ),
				array( 'h', __( 'Delivery', 'panforge-core' ) ),
				array( 'p', sprintf( /* translators: %s: URL */ __( 'Rates and the free-shipping threshold are on our <a href="%s">Shipping &amp; Delivery</a> page. Delivery dates are estimates.', 'panforge-core' ), esc_url( $ship_url ) ) ),
				array( 'h', __( 'Knives and age checks', 'panforge-core' ) ),
				array( 'p', __( 'You must be 18 or over to buy knives and other bladed tools. Bladed items ship with an adult-signature service and cannot be left in a safe place or collected by a minor.', 'panforge-core' ) ),
				array( 'h', __( 'Classes, sharpening and consults', 'panforge-core' ) ),
				array( 'p', __( 'Booking requests are confirmed by email. Paid classes are invoiced after confirmation and can be cancelled free up to 48 hours before the session.', 'panforge-core' ) ),
				array( 'h', __( 'Returns', 'panforge-core' ) ),
				array( 'p', __( 'Our Forged-for-Life Promise and returns policy are described on the Returns page and do not affect your statutory rights.', 'panforge-core' ) ),
			)
		),
		__( 'Panforge terms and conditions: ordering, prices, payment, delivery, knife age checks, class bookings and returns.', 'panforge-core' ),
		(int) get_option( 'woocommerce_terms_page_id' )
	);
	update_option( 'woocommerce_terms_page_id', $terms );

	$contact = panforge_core_store_page(
		'contact',
		__( 'Contact Us', 'panforge-core' ),
		panforge_core_blocks(
			array(
				array( 'p', __( 'Questions about an order, which knife to choose or a class? Real cooks answer every message, usually within one business day.', 'panforge-core' ) ),
				array( 'sc', '[panforge_contact]' ),
				array( 'h', __( 'Visit the workshop', 'panforge-core' ) ),
				array( 'p', __( 'Panforge Workshop, 40 Foundry Row (look for the copper pan sign). Sharpening drop-off Tuesday to Saturday, 9 am – 5 pm; classes by booking.', 'panforge-core' ) ),
			)
		),
		__( 'Contact Panforge’s cooks about orders, choosing a knife or pan, classes, sharpening or trade. We reply within one business day.', 'panforge-core' )
	);
	$log[] = 'pages';

	// 5. Help menu: add the new pages once.
	$menu = wp_get_nav_menu_object( 'Panforge help' );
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
						'menu-item-title'     => 'refund_returns' === get_post_field( 'post_name', $pid ) ? __( 'Returns & promise', 'panforge-core' ) : '',
					)
				);
			}
		}
		$log[] = 'menu';
	}

	// 6. WordPress sample content.
	foreach ( array( array( 'sample-page', 'page' ), array( 'hello-world', 'post' ) ) as $sample ) {
		$p = get_page_by_path( $sample[0], OBJECT, $sample[1] );
		if ( $p && 'publish' === $p->post_status ) {
			wp_trash_post( $p->ID );
		}
	}

	flush_rewrite_rules();
	update_option(
		'panforge_store_setup_log',
		array(
			'date'  => current_time( 'mysql' ),
			'steps' => $log,
		),
		false
	);
	return $log;
}
