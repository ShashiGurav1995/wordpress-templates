<?php
/**
 * Cairnwild Outdoor Gear: complete store setup (idempotent). Run with PHP CLI.
 */
$_SERVER['HTTP_HOST']   = 'localhost';
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/sites/cairnwild-outdoor-gear/cairnwild/';
$_SERVER['SERVER_PORT'] = 80;
define( 'WP_ADMIN', true );
require 'C:/wamp64/www/sites/cairnwild-outdoor-gear/cairnwild/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/admin.php';
wp_set_current_user( 1 );

function out( $m ) { echo $m, "\n"; }

/* 1. Brand order emails (same values as Cairnwild -> Setup step 3). */
update_option( 'woocommerce_email_base_color', '#1e3a2f' );
update_option( 'woocommerce_email_background_color', '#f3ede1' );
update_option( 'woocommerce_email_body_background_color', '#ffffff' );
update_option( 'woocommerce_email_text_color', '#1b211e' );
update_option( 'woocommerce_email_footer_text', '{site_title} · Gear that earns its place in your pack. · 60-day trail returns & lifetime repairs.' );
update_option( 'woocommerce_email_from_name', 'Cairnwild Outfitters' );
out( 'emails branded' );

/* 2. Store address + general settings. */
update_option( 'woocommerce_store_address', '418 Trailhead Way' );
update_option( 'woocommerce_store_city', 'Truckee' );
update_option( 'woocommerce_store_postcode', '96161' );
update_option( 'woocommerce_default_country', 'US:CA' );
update_option( 'woocommerce_currency', 'USD' );
update_option( 'woocommerce_ship_to_countries', '' );
update_option( 'woocommerce_enable_guest_checkout', 'yes' );
update_option( 'woocommerce_enable_checkout_login_reminder', 'yes' );
update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'yes' );
update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
update_option( 'woocommerce_review_rating_verification_label', 'yes' );
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'blogdescription', 'Trail-tested outdoor gear, rentals and skills clinics' );
out( 'store settings set' );

/* 3. Payment methods: bank transfer + cash/pay on pickup (offline, work locally). */
$bacs = get_option( 'woocommerce_bacs_settings', array() );
update_option( 'woocommerce_bacs_settings', array_merge( (array) $bacs, array(
	'enabled'      => 'yes',
	'title'        => 'Direct bank transfer',
	'description'  => 'Pay by bank transfer. Use your order number as the reference; your gear ships once the payment clears.',
	'instructions' => 'Use your order number as the payment reference. Your gear ships as soon as the transfer clears (usually 1–2 business days).',
) ) );
update_option( 'woocommerce_bacs_accounts', array( array(
	'account_name' => 'Cairnwild Outfitters', 'account_number' => '00012345678', 'bank_name' => 'Sierra Community Bank',
	'sort_code' => '', 'iban' => '', 'bic' => '',
) ) );
$cod = get_option( 'woocommerce_cod_settings', array() );
update_option( 'woocommerce_cod_settings', array_merge( (array) $cod, array(
	'enabled'            => 'yes',
	'title'              => 'Pay on delivery or in-store pickup',
	'description'        => 'Pay with card or cash when your gear arrives, or when you collect it from our Truckee workshop.',
	'instructions'       => 'Have your payment ready when your gear arrives or when you collect it.',
	'enable_for_methods' => array(),
	'enable_for_virtual' => 'yes',
) ) );
update_option( 'woocommerce_gateway_order', array( 'bacs' => 0, 'cod' => 1, 'cheque' => 2, 'paypal' => 3 ) );
out( 'payments enabled: bacs, cod' );

/* 4. Shipping zones. Free threshold matches the theme cart meter ($75). */
function cw_zone( $name, $order, $locations ) {
	foreach ( WC_Shipping_Zones::get_zones() as $z ) {
		if ( $z['zone_name'] === $name ) {
			return new WC_Shipping_Zone( $z['id'] );
		}
	}
	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( $name );
	$zone->set_zone_order( $order );
	foreach ( $locations as $l ) {
		$zone->add_location( $l[0], $l[1] );
	}
	$zone->save();
	return $zone;
}
function cw_method( $zone, $type, $settings ) {
	foreach ( $zone->get_shipping_methods() as $m ) {
		if ( $m->id === $type ) {
			$iid = $m->instance_id;
			break;
		}
	}
	if ( empty( $iid ) ) {
		$iid = $zone->add_shipping_method( $type );
	}
	$opt = 'woocommerce_' . $type . '_' . $iid . '_settings';
	update_option( $opt, array_merge( (array) get_option( $opt, array() ), $settings ) );
}
$us = cw_zone( 'United States', 0, array( array( 'US', 'country' ) ) );
cw_method( $us, 'flat_rate', array( 'title' => 'Standard shipping (3–5 business days)', 'tax_status' => 'taxable', 'cost' => '7.95' ) );
cw_method( $us, 'free_shipping', array( 'title' => 'Free standard shipping', 'requires' => 'min_amount', 'min_amount' => '75', 'ignore_discounts' => 'no' ) );
cw_method( $us, 'local_pickup', array( 'title' => 'Pick up at our Truckee workshop', 'tax_status' => 'taxable', 'cost' => '' ) );
$ca = cw_zone( 'Canada', 1, array( array( 'CA', 'country' ) ) );
cw_method( $ca, 'flat_rate', array( 'title' => 'Tracked shipping to Canada (5–8 business days)', 'tax_status' => 'taxable', 'cost' => '19.00' ) );
$row = new WC_Shipping_Zone( 0 );
cw_method( $row, 'flat_rate', array( 'title' => 'International tracked shipping (7–14 business days)', 'tax_status' => 'taxable', 'cost' => '34.00' ) );
WC_Cache_Helper::get_transient_version( 'shipping', true );
out( 'shipping zones: US (flat/free over $75/pickup), Canada, rest of world' );

/* 5. Pages: remove WP defaults, publish legal pages, add About. */
foreach ( array( 'sample-page' => 'page', 'hello-world' => 'post' ) as $slug => $type ) {
	$p = get_page_by_path( $slug, OBJECT, $type );
	if ( $p && 'trash' !== $p->post_status ) {
		wp_trash_post( $p->ID );
		out( "trashed $slug" );
	}
}
$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
if ( $privacy && 'publish' !== get_post_status( $privacy ) ) {
	$pp = get_post( $privacy );
	$content = str_replace( 'http://localhost/sites/cairnwild-outdoor-gear/cairnwild', home_url(), $pp->post_content );
	wp_update_post( array( 'ID' => $privacy, 'post_status' => 'publish', 'post_content' => $content ) );
	out( 'privacy policy published' );
}
// Shipping & Returns page doubles as the WooCommerce refund/terms page; the empty WC draft goes.
$rr = get_page_by_path( 'refund_returns' );
if ( $rr && 'draft' === $rr->post_status ) {
	wp_trash_post( $rr->ID );
	out( 'trashed empty refund_returns draft' );
}
$pages = get_option( 'cairnwild_pages', array() );
update_option( 'woocommerce_terms_page_id', (int) $pages['shipping-returns'] );

$about_content = <<<'HTML'
<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">A cairn is a small stack of stones that tells the next person on the trail: <em>this way</em>. That is what we want to be for your kit.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Fewer products, tested harder</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Cairnwild Outfitters started as a rental shed behind a guiding business in the Sierra. We still work that way. Every tent, pack, bag and stove we list has spent 30+ nights outside with our guides before it goes on sale, and we stock one or two great options per job instead of forty average ones.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>What we promise</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><li><strong>60-day trail-tested returns.</strong> Use it outside. If it is not right, send it back.</li><li><strong>Lifetime repairs.</strong> Our workshop fixes Cairnwild gear for life: free for defects, at cost for accidents.</li><li><strong>Honest specs.</strong> Real trail weights, comfort (not limit) temperatures and packed sizes measured on our own scales.</li><li><strong>Try before you buy.</strong> Rent a tent or a full overnight kit, and get the fee credited if you buy within 30 days.</li></ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2>Visit the workshop</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>418 Trailhead Way, Truckee, CA 96161. Open Thursday to Monday, 9 am–6 pm, for pickups, rentals, pack fittings and repairs.</p>
<!-- /wp:paragraph -->
HTML;
$about = get_page_by_path( 'about' );
if ( ! $about ) {
	$about_id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'about', 'post_title' => 'About Cairnwild Outfitters', 'post_content' => $about_content, 'post_excerpt' => 'Guide-tested outdoor gear, lifetime repairs and rentals from the Sierra.' ) );
	out( "about page $about_id" );
} else {
	$about_id = $about->ID;
}
$pages['about'] = $about_id;
update_option( 'cairnwild_pages', $pages );

/* 6. Field Notes: three guide kit lists that match the homepage cards. */
$cat = get_term_by( 'slug', 'uncategorized', 'category' );
if ( $cat ) {
	wp_update_term( $cat->term_id, 'category', array( 'name' => 'Kit Lists', 'slug' => 'kit-lists', 'description' => 'Trip-specific gear lists from Cairnwild guides.' ) );
	$cat_id = $cat->term_id;
} else {
	$cat_id = get_term_by( 'slug', 'kit-lists', 'category' )->term_id;
}
$guides = get_term_by( 'slug', 'trail-skills', 'category' );
$guides_id = $guides ? $guides->term_id : wp_insert_term( 'Trail Skills', 'category', array( 'slug' => 'trail-skills' ) )['term_id'];

function cw_p( $sku ) {
	$id = wc_get_product_id_by_sku( $sku );
	$p  = wc_get_product( $id );
	return array( $id, $p ? $p->get_name() : $sku, $id ? get_permalink( $id ) : '#', $p ? $p->get_image_id() : 0, $p ? wc_price( $p->get_price() ) : '' );
}
function cw_item( $sku, $why ) {
	list( , $name, $url, , $price ) = cw_p( $sku );
	return '<li><strong><a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a></strong> (' . wp_strip_all_tags( $price ) . '). ' . $why . '</li>';
}
function cw_block_list( $items ) {
	return "<!-- wp:list -->\n<ul>" . implode( '', $items ) . "</ul>\n<!-- /wp:list -->";
}
function cw_para( $t ) { return "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->"; }
function cw_h( $t ) { return "<!-- wp:heading -->\n<h2>$t</h2>\n<!-- /wp:heading -->"; }

$posts = array(
	array(
		'sub-5kg-base-weight-thru-hiker-kit-list', 'Sub-5 kg base weight: a thru-hiker list', 'Maya A., trail guide', 'CW-TNT-RL2', '-6 days', $cat_id,
		'The exact shelter, sleep and carry system our lead trail guide uses to stay under 5 kg before food and water.',
		array(
			cw_para( 'I have walked a little over 6,000 trail miles with a pack on, and the lesson is always the same: weight you never use is weight you carry every step. This is the list I hand clients who want to go lighter without going cold or wet. Everything here comes in under <strong>4.9 kg base weight</strong>.' ),
			cw_h( 'The big three (3.2 kg)' ),
			cw_block_list( array(
				cw_item( 'CW-TNT-RL2', 'At 1.28 kg it is the lightest freestanding tent we stock. Freestanding matters on rocky tent pads where stakes will not go in.' ),
				cw_item( 'CW-PCK-SB45', 'Forty-five litres is enough if the rest of the list is honest. The adjustable torso is why it carries 12 kg comfortably.' ),
				cw_item( 'CW-SLP-EM20', 'Rated −7 °C comfort, so it covers frosty shoulder-season nights at altitude. Down packs small enough to leave room for food.' ),
			) ),
			cw_h( 'Sleep and kitchen' ),
			cw_block_list( array(
				cw_item( 'CW-SLP-LF42', 'R-value 4.2 at 480 g. Cold ground steals more heat than cold air, so do not skimp here.' ),
				cw_item( 'CW-KIT-KTI', 'Stove nested in the pot: one item, 210 g, a litre boiled in 3.5 minutes.' ),
				cw_item( 'CW-KIT-FUEL', 'One canister covers two people for about three days. Solo, it lasts me five.' ),
			) ),
			cw_h( 'What I leave at home' ),
			cw_para( 'Camp chairs, a second pair of trousers, full-size toiletries and "just in case" cookware. If an item has not been used on three trips in a row, it stays home on the fourth.' ),
			cw_para( 'Want to try the system before you buy it? <a href="' . esc_url( cairnwild_page_link( 'rentals' ) ) . '">Rent the overnight kit</a> for a weekend; the fee is credited if you buy within 30 days.' ),
		),
	),
	array(
		'first-winter-camp-kit-list', 'Your first winter camp, without the misery', 'Jonah R., alpine instructor', 'CW-TNT-SL2', '-4 days', $guides_id,
		'A calm, step-by-step kit list for your first night on snow, from the instructor who runs our winter clinics.',
		array(
			cw_para( 'Most bad first winter nights come down to three mistakes: a tent that cannot handle wind, a pad that lets the snow pull heat out of you, and a stove that will not light in the cold. Fix those three and winter camping becomes the quietest, most beautiful camping there is.' ),
			cw_h( 'Shelter that shrugs off wind' ),
			cw_block_list( array(
				cw_item( 'CW-TNT-SL2', 'A true four-season geodesic shelter. The snow skirts and extra guy-outs are what keep spindrift out at 2 am.' ),
			) ),
			cw_h( 'Stay warm from the ground up' ),
			cw_block_list( array(
				cw_item( 'CW-SLP-LF42', 'On snow, stack this R4.2 pad on top of a closed-cell foam mat. The combined R-value is what keeps you warm.' ),
				cw_item( 'CW-SLP-EM20', 'Good to about −7 °C comfort. Below that, add a liner and sleep in your dry base layers.' ),
			) ),
			cw_h( 'Kitchen and light' ),
			cw_block_list( array(
				cw_item( 'CW-KIT-KTI', 'Melting snow for water takes far longer than you think, so plan about twice your summer fuel.' ),
				cw_item( 'CW-KIT-FUEL', 'Keep tomorrow morning\'s canister in your sleeping bag overnight. A warm canister lights first time.' ),
				cw_item( 'CW-LGT-L400', 'Winter nights are 14 hours long. A bright, warm-tone lantern makes camp feel like a living room.' ),
			) ),
			cw_para( 'Our winter skills clinic covers site selection, snow anchors and staying dry. <a href="' . esc_url( cairnwild_page_link( 'rentals' ) ) . '">See clinic dates and prices</a>.' ),
		),
	),
	array(
		'family-car-camping-kit-list', 'Family car camping that kids actually love', 'Priya S., parent of three', 'CW-TNT-BC4', '-2 days', $cat_id,
		'Room to stand up, light after dark and a hammock for the restless one: a family list that keeps everyone happy.',
		array(
			cw_para( 'With kids, the gear is not about grams. It is about comfort, simple setup and a few things that turn a campsite into an adventure. Here is what lives in the back of our car from May to October.' ),
			cw_h( 'The base camp' ),
			cw_block_list( array(
				cw_item( 'CW-TNT-BC4', 'Stand-up headroom means changing three kids without three backaches. Two doors mean nobody climbs over anybody at night.' ),
				cw_item( 'CW-LGT-L400', 'Hang it from the gear loft. The warm mode is calm enough for bedtime stories, and it charges a phone in a pinch.' ),
			) ),
			cw_h( 'The fun stuff' ),
			cw_block_list( array(
				cw_item( 'CW-HAM-DR', 'Up in 60 seconds. It is the most fought-over item on every trip we take.' ),
				cw_item( 'CW-PDL-DB20', 'Lake days, river crossings and soggy toddlers: spare clothes stay dry in here.' ),
				cw_item( 'CW-PCK-DB22', 'For the short hike to the waterfall. Water, snacks, sunscreen and a first-aid kit fit with room to spare.' ),
			) ),
			cw_h( 'Dinner, sorted' ),
			cw_block_list( array(
				cw_item( 'CW-KIT-KTI', 'Hot chocolate in under four minutes stops a cold-kid meltdown before it starts.' ),
			) ),
			cw_para( 'Not sure a family tent is worth buying yet? <a href="' . esc_url( cairnwild_page_link( 'rentals' ) ) . '">Rent the Basecamp 4P</a> for a weekend first.' ),
		),
	),
);
foreach ( $posts as $p ) {
	list( $slug, $title, $author_line, $hero_sku, $when, $cid, $excerpt, $blocks ) = $p;
	$content = cw_para( '<em>Curated by ' . esc_html( $author_line ) . '.</em>' ) . "\n\n" . implode( "\n\n", $blocks );
	$existing = get_page_by_path( $slug, OBJECT, 'post' );
	$args = array(
		'post_type' => 'post', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title,
		'post_content' => $content, 'post_excerpt' => $excerpt, 'post_category' => array( $cid ), 'post_author' => 1,
		'post_date' => gmdate( 'Y-m-d 09:00:00', strtotime( $when ) ),
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
	}
	$id = wp_insert_post( $args );
	$img = cw_p( $hero_sku )[3];
	if ( $img ) {
		set_post_thumbnail( $id, $img );
	}
	update_post_meta( $id, '_cw_curator', $author_line );
	out( "post $id $slug" );
}

/* 7. Menus (editable in Appearance -> Menus; mirror the theme fallbacks plus About/Privacy). */
function cw_menu( $name, $items ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		foreach ( (array) wp_get_nav_menu_items( $menu->term_id ) as $old ) {
			wp_delete_post( $old->ID, true );
		}
		$mid = $menu->term_id;
	} else {
		$mid = wp_create_nav_menu( $name );
	}
	$pos = 0;
	foreach ( $items as $it ) {
		$args = array( 'menu-item-status' => 'publish', 'menu-item-position' => ++$pos, 'menu-item-title' => $it['title'] ?? '' );
		if ( 'cat' === $it['t'] ) {
			$term = get_term_by( 'slug', $it['v'], 'product_cat' );
			if ( ! $term ) { continue; }
			$args += array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => 'product_cat', 'menu-item-object-id' => $term->term_id );
		} elseif ( 'page' === $it['t'] ) {
			if ( ! $it['v'] ) { continue; }
			$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => (int) $it['v'] );
		} else {
			$args += array( 'menu-item-type' => 'custom', 'menu-item-url' => $it['v'] );
		}
		if ( ! empty( $it['class'] ) ) {
			$args['menu-item-classes'] = $it['class'];
		}
		wp_update_nav_menu_item( $mid, 0, $args );
	}
	return $mid;
}
$pg   = get_option( 'cairnwild_pages' );
$shop = wc_get_page_id( 'shop' );
$cats = array( 'tents-shelter', 'backpacks', 'sleep-systems', 'camp-kitchen', 'lighting-navigation', 'hammocks', 'climbing', 'paddle' );
$primary = array();
foreach ( $cats as $c ) { $primary[] = array( 't' => 'cat', 'v' => $c ); }
$primary[] = array( 't' => 'url', 'v' => add_query_arg( 'availability', 'on-sale', get_permalink( $shop ) ), 'title' => 'Deals', 'class' => 'is-highlight' );
$primary[] = array( 't' => 'page', 'v' => $pg['rentals'], 'title' => 'Rentals & Clinics', 'class' => 'is-service' );
$primary[] = array( 't' => 'page', 'v' => $pg['compare'], 'title' => 'Compare Gear', 'class' => 'is-service' );
$locs = array();
$locs['primary'] = cw_menu( 'Category bar', $primary );
$fshop = array( array( 't' => 'page', 'v' => $shop, 'title' => 'Shop all gear' ) );
foreach ( array_slice( $cats, 0, 6 ) as $c ) { $fshop[] = array( 't' => 'cat', 'v' => $c ); }
$locs['footer_shop'] = cw_menu( 'Footer: Shop', $fshop );
$locs['footer_help'] = cw_menu( 'Footer: Help', array(
	array( 't' => 'page', 'v' => $pg['order-status'], 'title' => 'Track your order' ),
	array( 't' => 'page', 'v' => $pg['shipping-returns'], 'title' => 'Shipping & returns' ),
	array( 't' => 'page', 'v' => $pg['fit-guide'], 'title' => 'Pack & bag fit guide' ),
	array( 't' => 'page', 'v' => $pg['rentals'], 'title' => 'Rentals & clinics' ),
	array( 't' => 'page', 'v' => wc_get_page_id( 'myaccount' ), 'title' => 'My account' ),
) );
$locs['footer_about'] = cw_menu( 'Footer: Company', array(
	array( 't' => 'page', 'v' => $pg['about'], 'title' => 'About us' ),
	array( 't' => 'page', 'v' => (int) get_option( 'page_for_posts' ), 'title' => 'Field notes' ),
	array( 't' => 'page', 'v' => $pg['compare'], 'title' => 'Compare gear' ),
	array( 't' => 'page', 'v' => $pg['tent-comparison'], 'title' => 'Best tents compared' ),
	array( 't' => 'url', 'v' => get_permalink( $pg['shipping-returns'] ) . '#repairs', 'title' => 'Repair program' ),
	array( 't' => 'page', 'v' => (int) get_option( 'wp_page_for_privacy_policy' ), 'title' => 'Privacy policy' ),
) );
set_theme_mod( 'nav_menu_locations', $locs );
out( 'menus assigned: ' . wp_json_encode( $locs ) );

flush_rewrite_rules( false );
wc_delete_product_transients();
out( 'done' );
