<?php
/**
 * Store setup: launch gaps the demo importer leaves open (payments, legal
 * pages, contact page, classic cart/checkout, store address), plus the
 * "free shipping wins" shipping rule.
 *
 * Run from Tools → Crumbwright Setup → Finish store setup. Idempotent.
 *
 * @package CrumbwrightCore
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
function crumbwright_core_free_shipping_wins( $rates ) {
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
add_filter( 'woocommerce_package_rates', 'crumbwright_core_free_shipping_wins', 100 );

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
function crumbwright_core_store_page( $slug, $title, $content, $excerpt, $id = 0, $replace_if = array() ) {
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
			update_post_meta( $new, '_cw_setup_hash', md5( $content ) );
		}
		return is_wp_error( $new ) ? 0 : (int) $new;
	}
	$ours        = get_post_meta( $page->ID, '_cw_setup_hash', true ) === md5( $page->post_content );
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
		update_post_meta( $page->ID, '_cw_setup_hash', md5( $content ) );
	}
	return (int) $page->ID;
}

/**
 * Wrap paragraphs/headings as block markup.
 *
 * @param array $parts Pairs of array( 'h'|'p'|'ul', text|array ).
 * @return string
 */
function crumbwright_core_blocks( $parts ) {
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
function crumbwright_core_setup_store() {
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
				'title'              => __( 'Cash on delivery or pickup', 'crumbwright-core' ),
				'description'        => __( 'Pay in cash when your parcel arrives, or at the kitchen door when you collect.', 'crumbwright-core' ),
				'instructions'       => __( 'Please have the exact amount ready — our couriers and kitchen team carry little change.', 'crumbwright-core' ),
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
				'title'        => __( 'Direct bank transfer', 'crumbwright-core' ),
				'description'  => __( 'Pay by bank transfer. Use your order number as the reference; we weigh and pack as soon as the payment clears.', 'crumbwright-core' ),
				'instructions' => __( 'Use your order number as the payment reference. Your order ships once the transfer clears (usually 1–2 business days).', 'crumbwright-core' ),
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

	// 3. Classic cart/checkout: the theme's free-shipping bar, reassurance and cold-pack notices hook the classic templates.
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
	$shipping = get_page_by_path( 'shipping-cold-packs' );
	$ship_url = $shipping ? get_permalink( $shipping ) : home_url( '/' );
	$privacy  = crumbwright_core_store_page(
		'privacy-policy',
		__( 'Privacy Policy', 'crumbwright-core' ),
		crumbwright_core_blocks(
			array(
				array( 'p', esc_html( sprintf( /* translators: %s: store name */ __( '%s ("we") sells specialty baking ingredients online and runs classes from our kitchen at 12 Mill Lane. This policy explains what we collect, why, and how long we keep it.', 'crumbwright-core' ), $name ) ) ),
				array( 'h', __( 'What we collect', 'crumbwright-core' ) ),
				array(
					'ul',
					array(
						__( '<strong>Orders:</strong> your name, delivery and billing address, email, phone and what you bought — needed to pack, ship and support your order.', 'crumbwright-core' ),
						__( '<strong>Accounts:</strong> if you create one, your login email and saved addresses.', 'crumbwright-core' ),
						__( '<strong>Class bookings and chef consults:</strong> your name, email, optional phone and any notes about what you are baking.', 'crumbwright-core' ),
						__( '<strong>Contact messages:</strong> your name, email, topic, optional order number and message.', 'crumbwright-core' ),
						__( '<strong>The baker’s letter:</strong> your email and, if you tell us, what you bake most.', 'crumbwright-core' ),
						__( '<strong>Reviews:</strong> your display name, rating, review and the optional “What did you bake?” answer, which are public.', 'crumbwright-core' ),
					)
				),
				array( 'p', __( 'We do not store full card numbers. When a card processor is connected, payment details go directly to it. To limit spam we keep a one-way hash of your IP address with contact messages, never the address itself.', 'crumbwright-core' ) ),
				array( 'h', __( 'Cookies', 'crumbwright-core' ) ),
				array( 'p', __( 'We use essential cookies to keep your cart, your login and your “Compare” tray working. We do not use advertising cookies.', 'crumbwright-core' ) ),
				array( 'h', __( 'Who we share it with', 'crumbwright-core' ) ),
				array( 'p', __( 'Only the carriers that deliver your order and the payment provider that processes it. We never sell your data.', 'crumbwright-core' ) ),
				array( 'h', __( 'How long we keep it', 'crumbwright-core' ) ),
				array( 'p', __( 'Order records for 7 years (tax law). Contact messages for 2 years. Newsletter details until you unsubscribe. Class bookings for 1 year after the session.', 'crumbwright-core' ) ),
				array( 'h', __( 'Your rights', 'crumbwright-core' ) ),
				array( 'p', __( 'You can ask for a copy of your data, or for it to be corrected or deleted, through our Contact page. Every newsletter has a one-click unsubscribe link.', 'crumbwright-core' ) ),
			)
		),
		__( 'How Crumbwright collects, uses and protects your data when you order, book a class, contact us or subscribe to the baker’s letter.', 'crumbwright-core' ),
		(int) get_option( 'wp_page_for_privacy_policy' ),
		array( 'Suggested text:', 'wp-block-heading">Who we are' )
	);
	update_option( 'wp_page_for_privacy_policy', $privacy );

	$returns = crumbwright_core_store_page(
		'refund_returns',
		__( 'Returns & the Bake-Happy Promise', 'crumbwright-core' ),
		crumbwright_core_blocks(
			array(
				array( 'p', __( 'If an ingredient arrives damaged, bloomed, stale or simply doesn’t perform in your bake, tell us within <strong>30 days</strong> of delivery and we’ll replace it or refund it. No need to send opened food back.', 'crumbwright-core' ) ),
				array( 'h', __( 'How to claim', 'crumbwright-core' ) ),
				array(
					'ul',
					array(
						__( 'Send us your order number and a photo through the Contact page.', 'crumbwright-core' ),
						__( 'Tell us what happened — and what you were baking. It helps us test the batch.', 'crumbwright-core' ),
						__( 'We reply within one business day with a replacement or refund to your original payment method.', 'crumbwright-core' ),
					)
				),
				array( 'h', __( 'Unopened items', 'crumbwright-core' ) ),
				array( 'p', __( 'Changed your mind? Unopened, in-date items can be returned within 30 days for a full refund of the item price. Return postage is paid by you unless the item was faulty.', 'crumbwright-core' ) ),
				array( 'h', __( 'Exceptions', 'crumbwright-core' ) ),
				array( 'p', __( 'Fresh cultures and starters can’t be returned once dispatched, but they are covered by the promise if they don’t revive. Class seats can be cancelled free up to 48 hours before the session.', 'crumbwright-core' ) ),
				array( 'p', sprintf( /* translators: %s: URL */ __( 'Shipping and cold-pack details are on our <a href="%s">Shipping &amp; Cold Packs</a> page.', 'crumbwright-core' ), esc_url( $ship_url ) ) ),
			)
		),
		__( 'Crumbwright’s 30-day Bake-Happy Promise: free replacements or refunds for damaged or underperforming baking ingredients, plus returns on unopened items.', 'crumbwright-core' ),
		(int) get_option( 'woocommerce_refund_returns_page_id' ),
		array( 'This is a sample page.' )
	);
	update_option( 'woocommerce_refund_returns_page_id', $returns );

	$terms = crumbwright_core_store_page(
		'terms',
		__( 'Terms & Conditions', 'crumbwright-core' ),
		crumbwright_core_blocks(
			array(
				array( 'p', esc_html( sprintf( /* translators: %s: store name */ __( 'These terms apply to orders placed with %s. By placing an order you agree to them.', 'crumbwright-core' ), $name ) ) ),
				array( 'h', __( 'Orders and prices', 'crumbwright-core' ) ),
				array( 'p', __( 'Prices are in US dollars. Bulk savings and the summer cold-pack fee are calculated in your cart before you pay. We confirm every order by email; a contract is formed when we dispatch it.', 'crumbwright-core' ) ),
				array( 'h', __( 'Payment', 'crumbwright-core' ) ),
				array( 'p', __( 'We accept the payment methods shown at checkout. Orders paid by bank transfer ship once the payment clears; unpaid orders are cancelled after 7 days.', 'crumbwright-core' ) ),
				array( 'h', __( 'Delivery', 'crumbwright-core' ) ),
				array( 'p', sprintf( /* translators: %s: URL */ __( 'Rates, free-shipping thresholds and heat-safe shipping windows are on our <a href="%s">Shipping &amp; Cold Packs</a> page. Delivery dates are estimates.', 'crumbwright-core' ), esc_url( $ship_url ) ) ),
				array( 'h', __( 'Allergens', 'crumbwright-core' ) ),
				array( 'p', __( 'Each product lists its allergens, and our kitchen handles nuts, gluten, milk, soy and eggs. If you have a severe allergy, please contact us before ordering.', 'crumbwright-core' ) ),
				array( 'h', __( 'Classes and consults', 'crumbwright-core' ) ),
				array( 'p', __( 'Booking requests are confirmed by email. Paid classes are invoiced after confirmation and can be cancelled free up to 48 hours before the session.', 'crumbwright-core' ) ),
				array( 'h', __( 'Returns', 'crumbwright-core' ) ),
				array( 'p', __( 'Our 30-day Bake-Happy Promise and returns policy are described on the Returns page and do not affect your statutory rights.', 'crumbwright-core' ) ),
			)
		),
		__( 'Crumbwright terms and conditions: ordering, prices, payment, delivery, allergens, class bookings and returns.', 'crumbwright-core' ),
		(int) get_option( 'woocommerce_terms_page_id' )
	);
	update_option( 'woocommerce_terms_page_id', $terms );

	$contact = crumbwright_core_store_page(
		'contact',
		__( 'Contact Us', 'crumbwright-core' ),
		crumbwright_core_blocks(
			array(
				array( 'p', __( 'Questions about an order, an ingredient swap or a class? Real bakers answer every message, usually within one business day.', 'crumbwright-core' ) ),
				array( 'sc', '[crumbwright_contact]' ),
				array( 'h', __( 'Visit the kitchen', 'crumbwright-core' ) ),
				array( 'p', __( 'Crumbwright Kitchen, 12 Mill Lane (rear door — look for the wheat sign). Pickup and classes by booking; the kitchen door is open Tuesday to Saturday, 9 am – 4 pm.', 'crumbwright-core' ) ),
			)
		),
		__( 'Contact Crumbwright’s bakers about orders, ingredient choices, classes or wholesale. We reply within one business day.', 'crumbwright-core' )
	);
	$log[] = 'pages';

	// 5. Help menu: add the new pages once.
	$menu = wp_get_nav_menu_object( 'Crumbwright help' );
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
						'menu-item-title'     => 'refund_returns' === get_post_field( 'post_name', $pid ) ? __( 'Returns & promise', 'crumbwright-core' ) : '',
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
		'crumbwright_store_setup_log',
		array(
			'date'  => current_time( 'mysql' ),
			'steps' => $log,
		),
		false
	);
	return $log;
}
