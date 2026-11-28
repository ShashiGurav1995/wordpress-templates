<?php
/**
 * Setup step 4, "Store essentials" (idempotent): shipping, payments, welcome coupon,
 * menus, policy pages and starter Field Notes articles.
 *
 * @package CairnwildCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Run every essentials task.
 */
function cairnwild_setup_store() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	cairnwild_setup_shipping();
	cairnwild_setup_payments();
	cairnwild_welcome_coupon_code();
	cairnwild_setup_policy_pages();
	cairnwild_setup_menus();
	cairnwild_setup_field_notes();
	update_option( 'woocommerce_coming_soon', 'no' );
	flush_rewrite_rules( false );
}

/**
 * US zone: flat rate, free over threshold, workshop pickup. Rest of world: flat rate.
 */
function cairnwild_setup_shipping() {
	$threshold = function_exists( 'cairnwild_opt' ) ? (float) cairnwild_opt( 'free_ship' ) : 75;
	$threshold = $threshold > 0 ? $threshold : 75;

	$zone_id = 0;
	foreach ( WC_Shipping_Zones::get_zones() as $z ) {
		if ( 'United States' === $z['zone_name'] ) {
			$zone_id = (int) $z['id'];
		}
	}
	if ( ! $zone_id ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'United States' );
		$zone->set_zone_order( 0 );
		$zone->add_location( 'US', 'country' );
		$zone->save();
		$zone_id = $zone->get_id();
	}
	$zone = new WC_Shipping_Zone( $zone_id );
	// Free first, so it is pre-selected whenever the cart qualifies.
	cairnwild_ensure_method( $zone, 'free_shipping', array( 'title' => 'Free standard shipping', 'requires' => 'min_amount', 'min_amount' => (string) $threshold, 'ignore_discounts' => 'no' ) );
	cairnwild_ensure_method( $zone, 'flat_rate', array( 'title' => 'Standard shipping (3–5 days)', 'cost' => '6.95', 'tax_status' => 'taxable' ) );
	cairnwild_ensure_method( $zone, 'local_pickup', array( 'title' => 'Workshop pickup (free)', 'cost' => '' ) );

	$world = new WC_Shipping_Zone( 0 );
	cairnwild_ensure_method( $world, 'flat_rate', array( 'title' => 'International shipping (7–14 days)', 'cost' => '24.95', 'tax_status' => 'taxable' ) );
}

/**
 * Add a shipping method to a zone once and save its settings.
 *
 * @param WC_Shipping_Zone $zone     Zone.
 * @param string           $type     Method id.
 * @param array            $settings Settings.
 */
function cairnwild_ensure_method( $zone, $type, $settings ) {
	foreach ( $zone->get_shipping_methods() as $m ) {
		if ( $m->id === $type ) {
			return;
		}
	}
	$instance_id = $zone->add_shipping_method( $type );
	if ( ! $instance_id ) {
		return;
	}
	$key     = 'woocommerce_' . $type . '_' . $instance_id . '_settings';
	$current = get_option( $key, array() );
	update_option( $key, array_merge( is_array( $current ) ? $current : array(), $settings ) );
}

/**
 * Enable offline payments so checkout works out of the box.
 */
function cairnwild_setup_payments() {
	$gateways = array(
		'cod'  => array(
			'enabled'            => 'yes',
			'title'              => 'Pay on delivery or at pickup',
			'description'        => 'Pay by card or cash when your gear arrives, or when you collect it from the workshop.',
			'instructions'       => 'Please have your payment ready when your order arrives or when you pick it up.',
			'enable_for_methods' => array(),
			'enable_for_virtual' => 'yes',
		),
		'bacs' => array(
			'enabled'      => 'yes',
			'title'        => 'Direct bank transfer',
			'description'  => 'Pay by bank transfer and use your order number as the reference. Your gear ships once the payment clears.',
			'instructions' => 'Use your order number as the payment reference. We ship as soon as it clears.',
		),
	);
	foreach ( $gateways as $id => $settings ) {
		$current = get_option( 'woocommerce_' . $id . '_settings', array() );
		$current = is_array( $current ) ? $current : array();
		if ( isset( $current['enabled'] ) && 'yes' === $current['enabled'] ) {
			continue; // Keep whatever the shop owner configured.
		}
		update_option( 'woocommerce_' . $id . '_settings', array_merge( $current, $settings ) );
	}
	update_option( 'woocommerce_gateway_order', array( 'cod' => 0, 'bacs' => 1 ) );
}

/**
 * Publish the privacy and refund pages WordPress/WooCommerce left as drafts, and retire
 * the untouched "Sample Page" / "Hello world!" placeholders (moved to trash, restorable).
 */
function cairnwild_setup_policy_pages() {
	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( $privacy && 'draft' === get_post_status( $privacy ) ) {
		wp_update_post( array( 'ID' => $privacy, 'post_status' => 'publish' ) );
	}
	$refund = get_page_by_path( 'refund_returns' );
	if ( $refund && 'draft' === $refund->post_status ) {
		// Our Shipping & Returns page is the real policy; point the WooCommerce one at it.
		wp_update_post(
			array(
				'ID'           => $refund->ID,
				'post_status'  => 'publish',
				'post_content' => "<!-- wp:paragraph -->\n<p>Every order is covered by our 60-day trail-tested returns. Use it outside; if it is not right, send it back for a refund or exchange. Full details, plus our lifetime repair program, are on the <a href=\"" . esc_url( cairnwild_core_page_url( 'shipping-returns' ) ) . "\">Shipping, Returns &amp; Repairs</a> page.</p>\n<!-- /wp:paragraph -->",
			)
		);
	}
	if ( $refund && ! get_option( 'woocommerce_terms_page_id' ) ) {
		update_option( 'woocommerce_terms_page_id', $refund->ID );
	}
	foreach ( array( array( 'sample-page', 'page', 'Sample Page' ), array( 'hello-world', 'post', 'Hello world!' ) ) as $p ) {
		$post = get_page_by_path( $p[0], OBJECT, $p[1] );
		if ( $post && 'publish' === $post->post_status && $p[2] === $post->post_title ) {
			wp_trash_post( $post->ID );
		}
	}
}

/**
 * Header category bar + three footer menus (only for locations that are still empty).
 */
function cairnwild_setup_menus() {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$locations = is_array( $locations ) ? $locations : array();
	$pages     = get_option( 'cairnwild_pages', array() );
	$page_item = function ( $key, $title, $classes = '' ) use ( $pages ) {
		if ( empty( $pages[ $key ] ) ) {
			return null;
		}
		return array( 'type' => 'post_type', 'object' => 'page', 'object_id' => (int) $pages[ $key ], 'title' => $title, 'classes' => $classes );
	};
	$cats = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => false,
			'exclude'    => array( absint( get_option( 'default_product_cat' ) ) ),
			'orderby'    => 'term_id',
		)
	);
	$cat_items = array();
	foreach ( is_wp_error( $cats ) ? array() : $cats as $t ) {
		$cat_items[] = array( 'type' => 'taxonomy', 'object' => 'product_cat', 'object_id' => $t->term_id, 'title' => $t->name );
	}
	$shop    = wc_get_page_permalink( 'shop' );
	$blog    = (int) get_option( 'page_for_posts' );
	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );

	$menus = array(
		'primary'      => array(
			'Category bar',
			array_merge(
				$cat_items,
				array(
					array( 'type' => 'custom', 'url' => add_query_arg( 'availability', 'on-sale', $shop ), 'title' => 'Deals', 'classes' => 'is-highlight' ),
					$page_item( 'rentals', 'Rentals & Clinics', 'is-service' ),
					$page_item( 'compare', 'Compare Gear', 'is-service' ),
				)
			),
		),
		'footer_shop'  => array( 'Footer: Shop', array_merge( array_slice( $cat_items, 0, 6 ), array( array( 'type' => 'custom', 'url' => $shop, 'title' => 'All gear' ) ) ) ),
		'footer_help'  => array(
			'Footer: Help',
			array(
				$page_item( 'order-status', 'Track your order' ),
				$page_item( 'shipping-returns', 'Shipping & returns' ),
				$page_item( 'fit-guide', 'Pack & bag fit guide' ),
				$page_item( 'rentals', 'Rentals & clinics' ),
				$page_item( 'contact', 'Contact us' ),
				array( 'type' => 'post_type', 'object' => 'page', 'object_id' => (int) wc_get_page_id( 'myaccount' ), 'title' => 'My account' ),
			),
		),
		'footer_about' => array(
			'Footer: Explore',
			array(
				$page_item( 'compare', 'Compare gear' ),
				$page_item( 'tent-comparison', 'Best tents compared' ),
				$blog ? array( 'type' => 'post_type', 'object' => 'page', 'object_id' => $blog, 'title' => 'Field notes' ) : null,
				! empty( $pages['shipping-returns'] ) ? array( 'type' => 'custom', 'url' => get_permalink( $pages['shipping-returns'] ) . '#repairs', 'title' => 'Repair program' ) : null,
				$privacy ? array( 'type' => 'post_type', 'object' => 'page', 'object_id' => $privacy, 'title' => 'Privacy policy' ) : null,
			),
		),
	);

	foreach ( $menus as $location => $def ) {
		if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
			continue;
		}
		$existing = wp_get_nav_menu_object( $def[0] );
		$menu_id  = $existing ? $existing->term_id : wp_create_nav_menu( $def[0] );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		if ( ! $existing ) {
			$pos = 0;
			foreach ( array_filter( $def[1] ) as $item ) {
				if ( 'post_type' === $item['type'] && empty( $item['object_id'] ) ) {
					continue;
				}
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $item['title'],
						'menu-item-type'      => $item['type'],
						'menu-item-object'    => isset( $item['object'] ) ? $item['object'] : 'custom',
						'menu-item-object-id' => isset( $item['object_id'] ) ? $item['object_id'] : 0,
						'menu-item-url'       => isset( $item['url'] ) ? $item['url'] : '',
						'menu-item-classes'   => isset( $item['classes'] ) ? $item['classes'] : '',
						'menu-item-status'    => 'publish',
						'menu-item-position'  => ++$pos,
					)
				);
			}
		}
		$locations[ $location ] = (int) $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Three starter Field Notes articles (each skipped if its slug exists).
 */
function cairnwild_setup_field_notes() {
	$cat = get_term_by( 'slug', 'trail-guides', 'category' );
	if ( $cat ) {
		$cat_id = $cat->term_id;
	} else {
		$res    = wp_insert_term( 'Trail Guides', 'category', array( 'slug' => 'trail-guides' ) );
		$cat_id = is_wp_error( $res ) ? 0 : $res['term_id'];
	}
	$compare = esc_url( cairnwild_core_page_url( 'tent-comparison' ) );
	$rentals = esc_url( cairnwild_core_page_url( 'rentals' ) );
	$fit     = esc_url( cairnwild_core_page_url( 'fit-guide' ) );

	$posts = array(
		array(
			'how-to-choose-a-backpacking-tent',
			'How to Choose a Backpacking Tent: Weight, Space and Weather',
			'Three questions decide almost every tent purchase. Here is how our guides answer them.',
			'<!-- wp:paragraph --><p>Most tent advice drowns you in fabric deniers and pole alloys. Out on the trail, three questions matter: how far you carry it, how many people (and dogs) sleep in it, and what the sky is likely to throw at you.</p><!-- /wp:paragraph -->'
			. '<!-- wp:heading --><h2>1. How far will you carry it?</h2><!-- /wp:heading -->'
			. '<!-- wp:paragraph --><p>If the tent rides in your pack for more than a few miles, aim for under 1.5 kg per two people. Below that, every 100 g saved costs more, so stop when the tent still pitches quickly in the rain.</p><!-- /wp:paragraph -->'
			. '<!-- wp:heading --><h2>2. How do you sleep?</h2><!-- /wp:heading -->'
			. '<!-- wp:paragraph --><p>Tent capacity assumes shoulder-to-shoulder sleeping. Couples who like elbow room, or anyone with a big dog, should size up one person. Two doors stop the 2 am climb-over.</p><!-- /wp:paragraph -->'
			. '<!-- wp:heading --><h2>3. What weather will you meet?</h2><!-- /wp:heading -->'
			. '<!-- wp:paragraph --><p>Three-season tents handle spring-to-autumn storms. Choose four-season only if you camp on snow or above the tree line in wind, because the extra poles and fabric add weight you carry all year.</p><!-- /wp:paragraph -->'
			. '<!-- wp:paragraph --><p>See our three best sellers side by side in <a href="' . $compare . '">Best Backpacking Tents Compared</a>, or <a href="' . $rentals . '">rent one for a weekend</a> first.</p><!-- /wp:paragraph -->',
		),
		array(
			'pack-fitting-in-five-minutes',
			'Pack Fitting in Five Minutes: Torso, Hips, Load Lifters',
			'A well-fitted 45 L pack feels lighter than a badly fitted 30 L one. Here is the five-minute routine we use in the shop.',
			'<!-- wp:paragraph --><p>Height tells you very little about pack size. Torso length, from the bony bump at the base of your neck (C7) to the top of your hip bones, decides it.</p><!-- /wp:paragraph -->'
			. '<!-- wp:list --><ul><li><strong>Load it first.</strong> Put 8–10 kg in the pack, because an empty pack fits everyone.</li><li><strong>Hips:</strong> centre the hipbelt padding on your hip bones and cinch it until about 80% of the weight sits there.</li><li><strong>Shoulders:</strong> snug the straps so they wrap your shoulders with no gap at the top.</li><li><strong>Load lifters:</strong> pull to roughly 45°. They steady the load; they do not carry it.</li><li><strong>Sternum strap:</strong> about 5 cm below the collarbone, just tight enough to keep the straps in place.</li></ul><!-- /wp:list -->'
			. '<!-- wp:paragraph --><p>Check your size on the <a href="' . $fit . '">fit guide</a>, or book a free 1:1 pack fitting on our <a href="' . $rentals . '">rentals &amp; clinics</a> page.</p><!-- /wp:paragraph -->',
		),
		array(
			'shoulder-season-sleep-system',
			'Staying Warm in Shoulder Season: Bag, Pad and Layers',
			'Cold nights are usually a pad problem, not a bag problem. Build a sleep system that works together.',
			'<!-- wp:paragraph --><p>Most of the heat you lose at night goes into the ground. A 20° bag on a thin summer pad feels colder than a 30° bag on a properly insulated one.</p><!-- /wp:paragraph -->'
			. '<!-- wp:heading --><h2>The pad comes first</h2><!-- /wp:heading -->'
			. '<!-- wp:paragraph --><p>For spring and autumn nights near freezing, use a pad of R-value 4 or more. R-values add up, so a closed-cell foam mat under an air pad is a cheap way to extend your season.</p><!-- /wp:paragraph -->'
			. '<!-- wp:heading --><h2>Then choose the bag</h2><!-- /wp:heading -->'
			. '<!-- wp:paragraph --><p>Buy for the comfort rating, not the limit rating, and pick one at least 5 °C below the coldest night you expect. Down packs smaller; synthetic keeps more warmth when damp.</p><!-- /wp:paragraph -->'
			. '<!-- wp:heading --><h2>Small habits, big difference</h2><!-- /wp:heading -->'
			. '<!-- wp:list --><ul><li>Eat a fatty snack before bed: your body is the furnace.</li><li>Sleep in a dry base layer, never the one you hiked in.</li><li>A hat and dry socks beat cinching the hood tight.</li></ul><!-- /wp:list -->',
		),
	);
	$author = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
	foreach ( $posts as $i => $p ) {
		if ( get_page_by_path( $p[0], OBJECT, 'post' ) ) {
			continue;
		}
		$date = time() - ( 3 - $i ) * 6 * DAY_IN_SECONDS;
		wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_name'     => $p[0],
				'post_title'    => $p[1],
				'post_excerpt'  => $p[2],
				'post_content'  => $p[3],
				'post_author'   => $author ? (int) $author[0] : 1,
				'post_date'     => wp_date( 'Y-m-d H:i:s', $date ),
				'post_date_gmt' => gmdate( 'Y-m-d H:i:s', $date ),
				'post_category' => $cat_id ? array( (int) $cat_id ) : array(),
			)
		);
	}
}
