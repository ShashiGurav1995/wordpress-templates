<?php
/**
 * Idempotent store setup: options, payments, shipping, coupon, pages, menus,
 * and (optionally) the starter catalogue with illustrations drawn by GD.
 *
 * Run from wp-admin (Mossmorrow → Setup) or CLI: mossmorrow_core_setup_store( array( 'demo' => true ) ).
 * Every step looks for what already exists first, so running it again never
 * duplicates content or overwrites edits.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mossmorrow_setup_status() {
	$gw = get_option( 'woocommerce_cod_settings', array() );
	return array(
		'Database tables'                 => get_option( 'mossmorrow_db_version' ) === MOSSMORROW_DB_VERSION,
		'Payment method enabled'          => ( isset( $gw['enabled'] ) && 'yes' === $gw['enabled'] ) || 'yes' === ( get_option( 'woocommerce_bacs_settings', array() )['enabled'] ?? 'no' ),
		'Shipping zones'                  => class_exists( 'WC_Shipping_Zones' ) && count( WC_Shipping_Zones::get_zones() ) > 0,
		'Workshops page'                  => (bool) get_page_by_path( 'workshops' ),
		'Legal pages (privacy, terms, returns)' => get_option( 'woocommerce_terms_page_id' ) && get_option( 'wp_page_for_privacy_policy' ) && 'publish' === get_post_status( (int) get_option( 'wp_page_for_privacy_policy' ) ),
		'Menus assigned'                  => (bool) array_filter( (array) get_nav_menu_locations() ),
		'Welcome coupon'                  => function_exists( 'wc_get_coupon_id_by_code' ) && wc_get_coupon_id_by_code( MOSSMORROW_WELCOME_CODE ),
		'Maker profiles'                  => (int) wp_count_posts( 'mossmorrow_maker' )->publish > 0,
		'Upcoming workshop sessions'      => count( mossmorrow_upcoming_workshops( 1 ) ) > 0,
		'Store visible (coming soon off)' => 'no' === get_option( 'woocommerce_coming_soon' ),
	);
}

function mossmorrow_core_setup_store( $args = array() ) {
	$args = wp_parse_args( $args, array( 'demo' => false ) );
	mossmorrow_db_install();
	mossmorrow_setup_options();
	mossmorrow_setup_payments();
	mossmorrow_setup_shipping();
	mossmorrow_setup_coupon();
	$cats = mossmorrow_setup_categories();
	if ( $args['demo'] ) {
		$makers = mossmorrow_setup_makers();
		mossmorrow_setup_products( $cats, $makers );
		mossmorrow_setup_workshops( $makers );
		mossmorrow_setup_stories();
		mossmorrow_setup_reviews();
	}
	mossmorrow_setup_pages();
	mossmorrow_setup_menus( $cats );
	mossmorrow_setup_cleanup();
	flush_rewrite_rules();
	update_option( 'mossmorrow_setup_done', current_time( 'mysql' ) );
}

/* ---------- Options ---------- */

function mossmorrow_setup_options() {
	$set_if_empty = array(
		'woocommerce_store_address'   => '88 Kiln Lane',
		'woocommerce_store_city'      => 'Petaluma',
		'woocommerce_store_postcode'  => '94952',
		'woocommerce_default_country' => 'US:CA',
		'mossmorrow_studio_address'   => 'The Mossmorrow Studio, 88 Kiln Lane, Petaluma',
	);
	foreach ( $set_if_empty as $key => $value ) {
		if ( ! get_option( $key ) ) {
			update_option( $key, $value );
		}
	}
	$set = array(
		'woocommerce_currency'                          => 'USD',
		'woocommerce_coming_soon'                       => 'no',
		'woocommerce_store_pages_only'                  => 'no',
		'woocommerce_allowed_countries'                 => 'specific',
		'woocommerce_specific_allowed_countries'        => array( 'US', 'CA' ),
		'woocommerce_ship_to_countries'                 => '',
		'woocommerce_calc_taxes'                        => 'no',
		'woocommerce_enable_reviews'                    => 'yes',
		'woocommerce_review_rating_verification_label'  => 'yes',
		'woocommerce_enable_guest_checkout'             => 'yes',
		'woocommerce_enable_checkout_login_reminder'    => 'yes',
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_enable_myaccount_registration'     => 'yes',
		'woocommerce_manage_stock'                      => 'yes',
		'woocommerce_email_from_name'                   => 'Mossmorrow Market',
		'woocommerce_email_base_color'                  => '#3a3026',
		'woocommerce_email_background_color'            => '#fbf7ef',
		'woocommerce_email_footer_text'                 => 'Mossmorrow Market — local hands, lovely homes.',
		'woocommerce_onboarding_profile'                => array( 'skipped' => true ),
		'blogname'                                      => 'Mossmorrow Market',
		'blogdescription'                               => 'Handmade decor and useful beauty from local makers',
	);
	foreach ( $set as $key => $value ) {
		update_option( $key, $value );
	}
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	$perma = (array) get_option( 'woocommerce_permalinks', array() );
	if ( empty( $perma['product_base'] ) ) {
		$perma['product_base']  = '/shop';
		$perma['category_base'] = 'collection';
		update_option( 'woocommerce_permalinks', $perma );
	}
	if ( ! get_option( 'woocommerce_email_from_address' ) ) {
		update_option( 'woocommerce_email_from_address', get_option( 'admin_email' ) );
	}
}

/* ---------- Payments ---------- */

function mossmorrow_setup_payments() {
	$cod = (array) get_option( 'woocommerce_cod_settings', array() );
	if ( empty( $cod['enabled'] ) || 'yes' !== $cod['enabled'] ) {
		update_option(
			'woocommerce_cod_settings',
			array_merge(
				$cod,
				array(
					'enabled'            => 'yes',
					'title'              => 'Pay on delivery or collection',
					'description'        => 'Pay by card or cash when your order arrives or when you collect it from the studio.',
					'instructions'       => 'Please have payment ready when your parcel arrives or when you collect from the studio.',
					'enable_for_methods' => array(),
					'enable_for_virtual' => 'no',
				)
			)
		);
	}
	$bacs = (array) get_option( 'woocommerce_bacs_settings', array() );
	if ( empty( $bacs['enabled'] ) || 'yes' !== $bacs['enabled'] ) {
		update_option(
			'woocommerce_bacs_settings',
			array_merge(
				$bacs,
				array(
					'enabled'      => 'yes',
					'title'        => 'Bank transfer',
					'description'  => 'Pay by bank transfer. Use your order number as the reference; we pack your order once the payment arrives.',
					'instructions' => 'Use your order number as the payment reference. Your order ships when the payment has cleared (usually 1–2 working days).',
				)
			)
		);
	}
	if ( ! get_option( 'woocommerce_bacs_accounts' ) ) {
		update_option(
			'woocommerce_bacs_accounts',
			array(
				array(
					'account_name'   => 'Mossmorrow Market LLC',
					'account_number' => '000123456789',
					'bank_name'      => 'Replace with your bank',
					'sort_code'      => '',
					'iban'           => '',
					'bic'            => '',
				),
			)
		);
	}
	update_option( 'woocommerce_gateway_order', array( 'cod' => 0, 'bacs' => 1 ) );
}

/* ---------- Shipping ---------- */

function mossmorrow_setup_shipping() {
	if ( ! class_exists( 'WC_Shipping_Zone' ) ) {
		return;
	}
	$existing = array();
	foreach ( WC_Shipping_Zones::get_zones() as $z ) {
		$existing[ $z['zone_name'] ] = true;
	}
	if ( empty( $existing['United States'] ) ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'United States' );
		$zone->set_zone_order( 1 );
		$zone->add_location( 'US', 'country' );
		$zone->save();
		$id = $zone->add_shipping_method( 'free_shipping' );
		update_option( 'woocommerce_free_shipping_' . $id . '_settings', array( 'title' => 'Free shipping', 'requires' => 'min_amount', 'min_amount' => '75', 'ignore_discounts' => 'no' ) );
		$id = $zone->add_shipping_method( 'flat_rate' );
		update_option( 'woocommerce_flat_rate_' . $id . '_settings', array( 'title' => 'Standard (3–5 days, carefully packed)', 'tax_status' => 'none', 'cost' => '8' ) );
		$id = $zone->add_shipping_method( 'local_pickup' );
		update_option( 'woocommerce_local_pickup_' . $id . '_settings', array( 'title' => 'Collect from the studio (Petaluma)', 'tax_status' => 'none', 'cost' => '0' ) );
	}
	if ( empty( $existing['Canada'] ) ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'Canada' );
		$zone->set_zone_order( 2 );
		$zone->add_location( 'CA', 'country' );
		$zone->save();
		$id = $zone->add_shipping_method( 'flat_rate' );
		update_option( 'woocommerce_flat_rate_' . $id . '_settings', array( 'title' => 'Tracked to Canada (6–10 days)', 'tax_status' => 'none', 'cost' => '18' ) );
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
}

function mossmorrow_setup_coupon() {
	if ( wc_get_coupon_id_by_code( MOSSMORROW_WELCOME_CODE ) ) {
		return;
	}
	$c = new WC_Coupon();
	$c->set_code( MOSSMORROW_WELCOME_CODE );
	$c->set_description( 'Newsletter welcome: 10% off a first order.' );
	$c->set_discount_type( 'percent' );
	$c->set_amount( 10 );
	$c->set_individual_use( true );
	$c->set_usage_limit_per_user( 1 );
	$c->save();
}

/* ---------- Categories ---------- */

function mossmorrow_setup_categories() {
	$cats = array(
		'table-kitchen' => array( 'Table & kitchen', 'Mugs, jugs, bowls and boards for the everyday rituals.' ),
		'wall-room'     => array( 'Wall & room', 'Prints, hooks, hangings and planters that make a room yours.' ),
		'textile-soft'  => array( 'Textile & soft', 'Handwoven rugs, throws and baskets with a softer touch.' ),
		'little-gifts'  => array( 'Little gifts', 'Candles, cards and small treasures under $40, plus gift cards.' ),
	);
	$ids = array();
	foreach ( $cats as $slug => $c ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			$res  = wp_insert_term( $c[0], 'product_cat', array( 'slug' => $slug, 'description' => $c[1] ) );
			$ids[ $slug ] = is_wp_error( $res ) ? 0 : (int) $res['term_id'];
		} else {
			$ids[ $slug ] = (int) $term->term_id;
		}
	}
	$order = 0;
	foreach ( $ids as $id ) {
		update_term_meta( $id, 'order', $order++ );
	}
	return $ids;
}

/* ---------- Illustration (GD) ---------- */

function mossmorrow_hex( $im, $hex, $alpha = 0 ) {
	$hex = ltrim( $hex, '#' );
	return imagecolorallocatealpha( $im, hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ), $alpha );
}

/** Ellipse with a thick ink outline. */
function mossmorrow_gd_ellipse( $im, $cx, $cy, $w, $h, $fill, $ink, $line = 8 ) {
	imagefilledellipse( $im, (int) $cx, (int) $cy, (int) ( $w + $line * 2 ), (int) ( $h + $line * 2 ), $ink );
	imagefilledellipse( $im, (int) $cx, (int) $cy, (int) $w, (int) $h, $fill );
}

function mossmorrow_gd_poly( $im, $pts, $fill, $ink, $line = 8 ) {
	$pts = array_map( 'intval', $pts );
	imagefilledpolygon( $im, $pts, $fill );
	imagesetthickness( $im, $line );
	imagepolygon( $im, $pts, $ink );
	imagesetthickness( $im, 1 );
}

function mossmorrow_gd_rect( $im, $x1, $y1, $x2, $y2, $fill, $ink, $line = 8 ) {
	mossmorrow_gd_poly( $im, array( $x1, $y1, $x2, $y1, $x2, $y2, $x1, $y2 ), $fill, $ink, $line );
}

function mossmorrow_gd_leaf( $im, $x, $y, $len, $angle, $color ) {
	$rad = deg2rad( $angle );
	$tx  = $x + cos( $rad ) * $len;
	$ty  = $y - sin( $rad ) * $len;
	$mx  = ( $x + $tx ) / 2;
	$my  = ( $y + $ty ) / 2;
	$nx  = -sin( $rad ) * $len * 0.22;
	$ny  = -cos( $rad ) * $len * 0.22;
	imagefilledpolygon( $im, array_map( 'intval', array( $x, $y, $mx + $nx, $my + $ny, $tx, $ty, $mx - $nx, $my - $ny ) ), $color );
}

/**
 * Draw one object centred at ($cx, $by) (bottom) at scale $s.
 * $c = array( fill, ink, accent, shadow, light ) colour ids.
 */
function mossmorrow_gd_object( $im, $motif, $cx, $by, $s, $c ) {
	list( $fill, $ink, $accent, $shadow, $light ) = $c;
	$L = max( 4, (int) round( 8 * $s ) );
	switch ( $motif ) {
		case 'vase':
			mossmorrow_gd_leaf( $im, $cx, $by - 330 * $s, 230 * $s, 70, $accent );
			mossmorrow_gd_leaf( $im, $cx, $by - 330 * $s, 200 * $s, 115, $accent );
			mossmorrow_gd_leaf( $im, $cx, $by - 330 * $s, 170 * $s, 40, $accent );
			imagefilledellipse( $im, (int) ( $cx + 26 * $s ), (int) ( $by - 150 * $s + 18 * $s ), (int) ( 300 * $s ), (int) ( 300 * $s ), $shadow );
			mossmorrow_gd_rect( $im, $cx - 45 * $s, $by - 380 * $s, $cx + 45 * $s, $by - 250 * $s, $fill, $ink, $L );
			mossmorrow_gd_ellipse( $im, $cx, $by - 150 * $s, 290 * $s, 290 * $s, $fill, $ink, $L );
			imagefilledrectangle( $im, (int) ( $cx - 37 * $s ), (int) ( $by - 300 * $s ), (int) ( $cx + 37 * $s ), (int) ( $by - 280 * $s ), $fill );
			imagefilledellipse( $im, (int) ( $cx - 60 * $s ), (int) ( $by - 200 * $s ), (int) ( 50 * $s ), (int) ( 90 * $s ), $light );
			break;
		case 'jug':
			imagefilledellipse( $im, (int) ( $cx + 24 * $s ), (int) ( $by - 150 * $s + 18 * $s ), (int) ( 310 * $s ), (int) ( 300 * $s ), $shadow );
			imagesetthickness( $im, (int) ( 30 * $s ) );
			imagearc( $im, (int) ( $cx + 150 * $s ), (int) ( $by - 200 * $s ), (int) ( 150 * $s ), (int) ( 200 * $s ), 270, 90, $ink );
			imagesetthickness( $im, 1 );
			mossmorrow_gd_poly( $im, array( $cx - 110 * $s, $by - 320 * $s, $cx - 190 * $s, $by - 360 * $s, $cx - 60 * $s, $by - 270 * $s ), $fill, $ink, $L );
			mossmorrow_gd_rect( $im, $cx - 110 * $s, $by - 360 * $s, $cx + 110 * $s, $by - 230 * $s, $fill, $ink, $L );
			mossmorrow_gd_ellipse( $im, $cx, $by - 140 * $s, 300 * $s, 270 * $s, $fill, $ink, $L );
			imagefilledrectangle( $im, (int) ( $cx - 102 * $s ), (int) ( $by - 300 * $s ), (int) ( $cx + 102 * $s ), (int) ( $by - 260 * $s ), $fill );
			imagefilledrectangle( $im, (int) ( $cx - 150 * $s ), (int) ( $by - 150 * $s ), (int) ( $cx + 150 * $s ), (int) ( $by - 128 * $s ), $accent );
			break;
		case 'mug':
			foreach ( array( -95, 95 ) as $i => $dx ) {
				$x = $cx + $dx * $s;
				imagesetthickness( $im, (int) ( 24 * $s ) );
				imagearc( $im, (int) ( $x + 85 * $s ), (int) ( $by - 120 * $s ), (int) ( 90 * $s ), (int) ( 110 * $s ), 270, 90, $ink );
				imagesetthickness( $im, 1 );
				imagefilledrectangle( $im, (int) ( $x - 70 * $s + 16 * $s ), (int) ( $by - 210 * $s + 16 * $s ), (int) ( $x + 70 * $s + 16 * $s ), (int) ( $by + 10 * $s ), $shadow );
				mossmorrow_gd_rect( $im, $x - 75 * $s, $by - 220 * $s, $x + 75 * $s, $by, $i ? $accent : $fill, $ink, $L );
				imagefilledrectangle( $im, (int) ( $x - 70 * $s ), (int) ( $by - 214 * $s ), (int) ( $x + 70 * $s ), (int) ( $by - 175 * $s ), $light );
			}
			break;
		case 'bowl':
			imagefilledellipse( $im, (int) ( $cx + 20 * $s ), (int) ( $by - 30 * $s ), (int) ( 440 * $s ), (int) ( 60 * $s ), $shadow );
			imagefilledarc( $im, (int) $cx, (int) ( $by - 160 * $s ), (int) ( 440 * $s + $L * 2 ), (int) ( 320 * $s + $L * 2 ), 0, 180, $ink, IMG_ARC_PIE );
			imagefilledarc( $im, (int) $cx, (int) ( $by - 160 * $s ), (int) ( 440 * $s ), (int) ( 320 * $s ), 0, 180, $fill, IMG_ARC_PIE );
			mossmorrow_gd_ellipse( $im, $cx, $by - 160 * $s, 440 * $s, 80 * $s, $light, $ink, $L );
			for ( $i = 0; $i < 9; $i++ ) {
				imagefilledellipse( $im, (int) ( $cx - 150 * $s + $i * 38 * $s ), (int) ( $by - 90 * $s + ( $i % 3 ) * 14 * $s ), (int) ( 12 * $s ), (int) ( 12 * $s ), $accent );
			}
			mossmorrow_gd_rect( $im, $cx - 70 * $s, $by - 8 * $s, $cx + 70 * $s, $by + 12 * $s, $fill, $ink, $L );
			break;
		case 'candles':
			foreach ( array( -110, 0, 110 ) as $i => $dx ) {
				$x = $cx + $dx * $s;
				$h = array( 330, 400, 360 )[ $i ];
				imagefilledrectangle( $im, (int) ( $x - 32 * $s + 14 * $s ), (int) ( $by - $h * $s + 14 * $s ), (int) ( $x + 32 * $s + 14 * $s ), (int) ( $by + 8 * $s ), $shadow );
				mossmorrow_gd_rect( $im, $x - 32 * $s, $by - $h * $s, $x + 32 * $s, $by, 1 === $i ? $accent : $fill, $ink, $L );
				imagesetthickness( $im, max( 2, (int) ( 6 * $s ) ) );
				imageline( $im, (int) $x, (int) ( $by - $h * $s ), (int) $x, (int) ( $by - ( $h + 28 ) * $s ), $ink );
				imagesetthickness( $im, 1 );
				imagefilledellipse( $im, (int) $x, (int) ( $by - ( $h + 60 ) * $s ), (int) ( 38 * $s ), (int) ( 70 * $s ), $light );
			}
			mossmorrow_gd_rect( $im, $cx - 190 * $s, $by - 10 * $s, $cx + 190 * $s, $by + 24 * $s, $fill, $ink, $L );
			break;
		case 'jar':
			imagefilledrectangle( $im, (int) ( $cx - 120 * $s + 18 * $s ), (int) ( $by - 250 * $s + 18 * $s ), (int) ( $cx + 120 * $s + 18 * $s ), (int) ( $by + 10 * $s ), $shadow );
			mossmorrow_gd_rect( $im, $cx - 120 * $s, $by - 250 * $s, $cx + 120 * $s, $by, $fill, $ink, $L );
			mossmorrow_gd_rect( $im, $cx - 85 * $s, $by - 170 * $s, $cx + 85 * $s, $by - 80 * $s, $light, $ink, max( 3, (int) ( 5 * $s ) ) );
			mossmorrow_gd_leaf( $im, $cx - 40 * $s, $by - 110 * $s, 80 * $s, 30, $accent );
			mossmorrow_gd_leaf( $im, $cx - 40 * $s, $by - 110 * $s, 70 * $s, 150, $accent );
			imagesetthickness( $im, max( 2, (int) ( 6 * $s ) ) );
			imageline( $im, (int) $cx, (int) ( $by - 250 * $s ), (int) $cx, (int) ( $by - 285 * $s ), $ink );
			imagesetthickness( $im, 1 );
			imagefilledellipse( $im, (int) $cx, (int) ( $by - 318 * $s ), (int) ( 40 * $s ), (int) ( 72 * $s ), $accent );
			break;
		case 'rug':
		case 'hanging':
			$w = 'rug' === $motif ? 520 : 360;
			$h = 'rug' === $motif ? 360 : 460;
			if ( 'hanging' === $motif ) {
				mossmorrow_gd_rect( $im, $cx - $w / 2 * $s - 40 * $s, $by - $h * $s - 30 * $s, $cx + $w / 2 * $s + 40 * $s, $by - $h * $s - 6 * $s, $light, $ink, $L );
			}
			imagefilledrectangle( $im, (int) ( $cx - $w / 2 * $s + 20 * $s ), (int) ( $by - $h * $s + 20 * $s ), (int) ( $cx + $w / 2 * $s + 20 * $s ), (int) ( $by + 20 * $s ), $shadow );
			mossmorrow_gd_rect( $im, $cx - $w / 2 * $s, $by - $h * $s, $cx + $w / 2 * $s, $by, $light, $ink, $L );
			for ( $y = $by - $h * $s + 30 * $s, $i = 0; $y < $by - 30 * $s; $y += 44 * $s, $i++ ) {
				imagefilledrectangle( $im, (int) ( $cx - $w / 2 * $s + $L ), (int) $y, (int) ( $cx + $w / 2 * $s - $L ), (int) ( $y + 20 * $s ), $i % 2 ? $accent : $fill );
			}
			imagesetthickness( $im, max( 2, (int) ( 5 * $s ) ) );
			for ( $x = $cx - $w / 2 * $s + 16 * $s; $x <= $cx + $w / 2 * $s - 10 * $s; $x += 26 * $s ) {
				imageline( $im, (int) $x, (int) ( $by + 4 * $s ), (int) $x, (int) ( $by + 48 * $s ), $ink );
			}
			imagesetthickness( $im, 1 );
			break;
		case 'throw':
			imagefilledrectangle( $im, (int) ( $cx - 230 * $s + 20 * $s ), (int) ( $by - 300 * $s + 20 * $s ), (int) ( $cx + 230 * $s + 20 * $s ), (int) ( $by + 16 * $s ), $shadow );
			for ( $i = 0; $i < 3; $i++ ) {
				$y1 = $by - 300 * $s + $i * 100 * $s;
				mossmorrow_gd_rect( $im, $cx - 230 * $s + $i * 10 * $s, $y1, $cx + 230 * $s - $i * 10 * $s, $y1 + 100 * $s, $i % 2 ? $light : $fill, $ink, $L );
				for ( $x = $cx - 200 * $s; $x < $cx + 200 * $s; $x += 50 * $s ) {
					imagefilledrectangle( $im, (int) $x, (int) ( $y1 + 40 * $s ), (int) ( $x + 22 * $s ), (int) ( $y1 + 60 * $s ), $accent );
				}
			}
			break;
		case 'hook':
			imagefilledrectangle( $im, (int) ( $cx - 280 * $s + 18 * $s ), (int) ( $by - 330 * $s + 18 * $s ), (int) ( $cx + 280 * $s + 18 * $s ), (int) ( $by - 250 * $s + 18 * $s ), $shadow );
			mossmorrow_gd_rect( $im, $cx - 280 * $s, $by - 330 * $s, $cx + 280 * $s, $by - 250 * $s, $fill, $ink, $L );
			foreach ( array( -170, 0, 170 ) as $dx ) {
				$x = $cx + $dx * $s;
				imagesetthickness( $im, (int) ( 22 * $s ) );
				imageline( $im, (int) $x, (int) ( $by - 260 * $s ), (int) $x, (int) ( $by - 140 * $s ), $ink );
				imagearc( $im, (int) ( $x + 35 * $s ), (int) ( $by - 140 * $s ), (int) ( 70 * $s ), (int) ( 70 * $s ), 0, 180, $ink );
				imagesetthickness( $im, (int) ( 12 * $s ) );
				imageline( $im, (int) $x, (int) ( $by - 255 * $s ), (int) $x, (int) ( $by - 145 * $s ), $accent );
				imagesetthickness( $im, 1 );
				imagefilledellipse( $im, (int) $x, (int) ( $by - 290 * $s ), (int) ( 22 * $s ), (int) ( 22 * $s ), $ink );
			}
			imagesetthickness( $im, (int) ( 10 * $s ) );
			imagearc( $im, (int) ( $cx + 205 * $s ), (int) ( $by - 20 * $s ), (int) ( 120 * $s ), (int) ( 230 * $s ), 180, 360, $accent );
			imagesetthickness( $im, 1 );
			break;
		case 'frame':
			imagefilledrectangle( $im, (int) ( $cx - 200 * $s + 22 * $s ), (int) ( $by - 480 * $s + 22 * $s ), (int) ( $cx + 200 * $s + 22 * $s ), (int) ( $by + 22 * $s ), $shadow );
			mossmorrow_gd_rect( $im, $cx - 200 * $s, $by - 480 * $s, $cx + 200 * $s, $by, $fill, $ink, $L );
			mossmorrow_gd_rect( $im, $cx - 150 * $s, $by - 430 * $s, $cx + 150 * $s, $by - 50 * $s, $light, $ink, max( 3, (int) ( 5 * $s ) ) );
			imagefilledellipse( $im, (int) ( $cx + 50 * $s ), (int) ( $by - 300 * $s ), (int) ( 110 * $s ), (int) ( 110 * $s ), $accent );
			imagefilledpolygon( $im, array_map( 'intval', array( $cx - 146 * $s, $by - 54 * $s, $cx - 146 * $s, $by - 170 * $s, $cx - 40 * $s, $by - 250 * $s, $cx + 60 * $s, $by - 160 * $s, $cx + 146 * $s, $by - 210 * $s, $cx + 146 * $s, $by - 54 * $s ) ), $ink );
			break;
		case 'basket':
			imagefilledellipse( $im, (int) ( $cx + 20 * $s ), (int) ( $by ), (int) ( 380 * $s ), (int) ( 50 * $s ), $shadow );
			mossmorrow_gd_poly( $im, array( $cx - 210 * $s, $by - 300 * $s, $cx + 210 * $s, $by - 300 * $s, $cx + 160 * $s, $by, $cx - 160 * $s, $by ), $fill, $ink, $L );
			imagesetthickness( $im, max( 2, (int) ( 6 * $s ) ) );
			for ( $y = $by - 260 * $s; $y < $by; $y += 45 * $s ) {
				$inset = ( $by - $y ) / ( 300 * $s ) * 50 * $s;
				imageline( $im, (int) ( $cx - 160 * $s - $inset ), (int) $y, (int) ( $cx + 160 * $s + $inset ), (int) $y, $accent );
			}
			imagesetthickness( $im, (int) ( 14 * $s ) );
			imagearc( $im, (int) $cx, (int) ( $by - 300 * $s ), (int) ( 300 * $s ), (int) ( 260 * $s ), 180, 360, $ink );
			imagesetthickness( $im, 1 );
			break;
		case 'planter':
			foreach ( array( 75, 95, 115, 60, 130 ) as $i => $a ) {
				mossmorrow_gd_leaf( $im, $cx, $by - 230 * $s, ( 230 - $i * 18 ) * $s, $a, $accent );
			}
			imagefilledrectangle( $im, (int) ( $cx - 150 * $s + 18 * $s ), (int) ( $by - 240 * $s + 18 * $s ), (int) ( $cx + 150 * $s + 18 * $s ), (int) ( $by + 12 * $s ), $shadow );
			mossmorrow_gd_poly( $im, array( $cx - 160 * $s, $by - 240 * $s, $cx + 160 * $s, $by - 240 * $s, $cx + 120 * $s, $by, $cx - 120 * $s, $by ), $fill, $ink, $L );
			imagefilledrectangle( $im, (int) ( $cx - 140 * $s ), (int) ( $by - 160 * $s ), (int) ( $cx + 140 * $s ), (int) ( $by - 140 * $s ), $light );
			break;
		case 'cards':
			foreach ( array( array( -60, 8 ), array( 0, -4 ), array( 60, 6 ) ) as $i => $p ) {
				$x = $cx + $p[0] * $s;
				$y = $by - 30 * $s * $i;
				$a = deg2rad( $p[1] );
				$hw = 150 * $s;
				$hh = 210 * $s;
				$pts = array();
				foreach ( array( array( -$hw, -$hh ), array( $hw, -$hh ), array( $hw, $hh ), array( -$hw, $hh ) ) as $q ) {
					$pts[] = $x + $q[0] * cos( $a ) - $q[1] * sin( $a );
					$pts[] = $y - 210 * $s + $q[0] * sin( $a ) + $q[1] * cos( $a );
				}
				mossmorrow_gd_poly( $im, $pts, 2 === $i ? $light : ( $i ? $accent : $fill ), $ink, $L );
			}
			imagefilledellipse( $im, (int) ( $cx + 60 * $s ), (int) ( $by - 300 * $s ), (int) ( 110 * $s ), (int) ( 110 * $s ), $fill );
			mossmorrow_gd_leaf( $im, $cx + 20 * $s, $by - 180 * $s, 110 * $s, 50, $accent );
			break;
		case 'board':
			imagefilledellipse( $im, (int) ( $cx + 20 * $s ), (int) ( $by - 10 * $s ), (int) ( 520 * $s ), (int) ( 50 * $s ), $shadow );
			mossmorrow_gd_ellipse( $im, $cx + 190 * $s, $by - 60 * $s, 120 * $s, 100 * $s, $fill, $ink, $L );
			mossmorrow_gd_rect( $im, $cx - 240 * $s, $by - 100 * $s, $cx + 160 * $s, $by - 20 * $s, $fill, $ink, $L );
			imagefilledellipse( $im, (int) ( $cx + 190 * $s ), (int) ( $by - 60 * $s ), (int) ( 34 * $s ), (int) ( 34 * $s ), $ink );
			imagesetthickness( $im, max( 2, (int) ( 4 * $s ) ) );
			imageline( $im, (int) ( $cx - 210 * $s ), (int) ( $by - 70 * $s ), (int) ( $cx + 120 * $s ), (int) ( $by - 74 * $s ), $accent );
			imageline( $im, (int) ( $cx - 200 * $s ), (int) ( $by - 50 * $s ), (int) ( $cx + 90 * $s ), (int) ( $by - 46 * $s ), $accent );
			imagesetthickness( $im, 1 );
			break;
		case 'giftcard':
			imagefilledrectangle( $im, (int) ( $cx - 260 * $s + 22 * $s ), (int) ( $by - 330 * $s + 22 * $s ), (int) ( $cx + 260 * $s + 22 * $s ), (int) ( $by + 22 * $s ), $shadow );
			mossmorrow_gd_rect( $im, $cx - 260 * $s, $by - 330 * $s, $cx + 260 * $s, $by, $fill, $ink, $L );
			mossmorrow_gd_rect( $im, $cx - 50 * $s, $by - 230 * $s, $cx + 50 * $s, $by - 140 * $s, $light, $ink, $L );
			mossmorrow_gd_poly( $im, array( $cx - 70 * $s, $by - 225 * $s, $cx, $by - 295 * $s, $cx + 70 * $s, $by - 225 * $s ), $accent, $ink, $L );
			imagefilledrectangle( $im, (int) ( $cx - 200 * $s ), (int) ( $by - 90 * $s ), (int) ( $cx + 200 * $s ), (int) ( $by - 70 * $s ), $ink );
			imagefilledrectangle( $im, (int) ( $cx - 200 * $s ), (int) ( $by - 55 * $s ), (int) ( $cx + 60 * $s ), (int) ( $by - 42 * $s ), $ink );
			break;
		case 'person':
			imagefilledellipse( $im, (int) ( $cx + 24 * $s ), (int) ( $by - 160 * $s ), (int) ( 400 * $s ), (int) ( 340 * $s ), $shadow );
			imagefilledarc( $im, (int) $cx, (int) $by, (int) ( 420 * $s + $L * 2 ), (int) ( 440 * $s + $L * 2 ), 180, 360, $ink, IMG_ARC_PIE );
			imagefilledarc( $im, (int) $cx, (int) $by, (int) ( 420 * $s ), (int) ( 440 * $s ), 180, 360, $fill, IMG_ARC_PIE );
			mossmorrow_gd_ellipse( $im, $cx, $by - 330 * $s, 170 * $s, 190 * $s, $light, $ink, $L );
			imagefilledarc( $im, (int) $cx, (int) ( $by - 360 * $s ), (int) ( 190 * $s ), (int) ( 150 * $s ), 180, 360, $accent, IMG_ARC_PIE );
			break;
	}
}

/**
 * Render a PNG illustration and add it to the media library (once per $key).
 *
 * @param array $objects list of array( motif, x 0..1, scale ).
 */
function mossmorrow_make_image( $key, $title, $palette, $objects, $w = 1000, $h = 1000, $parent = 0 ) {
	$existing = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_mm_seed_image', 'meta_value' => $key, 'numberposts' => 1, 'fields' => 'ids' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $existing ) {
		return (int) $existing[0];
	}
	if ( ! function_exists( 'imagecreatetruecolor' ) ) {
		return 0;
	}
	$im = imagecreatetruecolor( $w, $h );
	imagealphablending( $im, true );
	$bg     = mossmorrow_hex( $im, $palette['bg'] );
	$floor  = mossmorrow_hex( $im, $palette['floor'] );
	$colors = array(
		mossmorrow_hex( $im, $palette['fill'] ),
		mossmorrow_hex( $im, '#3a3026' ),
		mossmorrow_hex( $im, $palette['accent'] ),
		mossmorrow_hex( $im, '#3a3026', 100 ),
		mossmorrow_hex( $im, '#fbf7ef' ),
	);
	imagefilledrectangle( $im, 0, 0, $w, $h, $bg );
	$floor_y = (int) ( $h * 0.8 );
	imagefilledrectangle( $im, 0, $floor_y, $w, $h, $floor );
	// A soft arch behind the objects, echoing the theme's hero art.
	imagefilledellipse( $im, (int) ( $w * 0.5 ), (int) ( $h * 0.42 ), (int) ( min( $w, $h ) * 0.78 ), (int) ( min( $w, $h ) * 0.78 ), mossmorrow_hex( $im, '#ffffff', 95 ) );
	$spark = mossmorrow_hex( $im, '#3a3026', 60 );
	foreach ( array( array( 0.12, 0.16 ), array( 0.86, 0.22 ), array( 0.8, 0.62 ) ) as $p ) {
		$x = (int) ( $w * $p[0] );
		$y = (int) ( $h * $p[1] );
		imagefilledpolygon( $im, array( $x, $y - 18, $x + 5, $y - 5, $x + 18, $y, $x + 5, $y + 5, $x, $y + 18, $x - 5, $y + 5, $x - 18, $y, $x - 5, $y - 5 ), $spark );
	}
	foreach ( $objects as $o ) {
		mossmorrow_gd_object( $im, $o[0], $w * $o[1], $floor_y + 6, $o[2] * min( $w, $h ) / 1000, $colors );
	}
	$upload = wp_upload_dir();
	wp_mkdir_p( $upload['path'] );
	$file = trailingslashit( $upload['path'] ) . 'mossmorrow-' . sanitize_file_name( $key ) . '.png';
	imagepng( $im, $file, 6 );
	imagedestroy( $im );

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$attach_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/png',
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$file,
		$parent
	);
	if ( ! $attach_id || is_wp_error( $attach_id ) ) {
		return 0;
	}
	wp_update_attachment_metadata( $attach_id, wp_generate_attachment_metadata( $attach_id, $file ) );
	update_post_meta( $attach_id, '_wp_attachment_image_alt', $title );
	update_post_meta( $attach_id, '_mm_seed_image', $key );
	return (int) $attach_id;
}

function mossmorrow_palettes() {
	return array(
		'rose'  => array( 'bg' => '#edd1b9', 'floor' => '#e2bba0', 'fill' => '#d99076', 'accent' => '#829b78' ),
		'sky'   => array( 'bg' => '#d3e2e0', 'floor' => '#b9d5d5', 'fill' => '#b9d5d5', 'accent' => '#d99076' ),
		'gold'  => array( 'bg' => '#f1dc9f', 'floor' => '#e7bd65', 'fill' => '#e7bd65', 'accent' => '#d99076' ),
		'moss'  => array( 'bg' => '#cbdcc5', 'floor' => '#b3c9aa', 'fill' => '#829b78', 'accent' => '#e7bd65' ),
		'clay'  => array( 'bg' => '#e7dfd3', 'floor' => '#d8ccbb', 'fill' => '#c47a5a', 'accent' => '#b9d5d5' ),
		'oak'   => array( 'bg' => '#efe3cf', 'floor' => '#e1cfb1', 'fill' => '#c99a64', 'accent' => '#3a3026' ),
	);
}

/* ---------- Makers ---------- */

function mossmorrow_setup_makers() {
	$makers = array(
		'etta-clay'    => array( 'Etta Clay', 'clay', 'Hollow Creek', '2014', 'Wheel-thrown stoneware for slow mornings', 'rose', 'jug', "Etta throws every jug and mug on a kick wheel in a converted dairy barn at the edge of Hollow Creek. Her clay is dug within forty miles of the studio and her glazes are mixed from wood ash, iron and a little patience.\n\nShe makes in small runs of twenty or so, which means each batch is slightly different — a deeper rust here, a thinner rim there. \"I want things to feel like they were made by somebody,\" she says, \"because they were.\"\n\nEtta also leads our Saturday Clay Table workshop, where she has taught more than six hundred people their first centred pot." ),
		'roan-studio'  => array( 'Roan Studio', 'clay', 'Fernbridge', '2017', 'Glazed vessels in meadow colours', 'sky', 'vase', "Roan Studio is two sisters, Mae and June, and one very temperamental gas kiln. Their vases and planters take their colours from the hills around Fernbridge: sage in spring, wheat in late summer, slate-blue after rain.\n\nEvery Roan piece is glazed by hand and signed on the base. Seconds go to the local school's art room rather than the landfill." ),
		'form-found'   => array( 'Form Found', 'wood', 'Alder Point', '2012', 'Oak and brass, built to outlast us', 'oak', 'hook', "Theo Marsh started Form Found with fallen oak from a neighbour's storm-felled tree. A decade later he still works mostly with reclaimed and locally milled timber, finished with oil and beeswax instead of lacquer.\n\nHis hooks, boards and bowls are turned and carved in a tin-roofed workshop at Alder Point, and the brass is cut and bent by hand." ),
		'light-field'  => array( 'Light Field', 'candle', 'Wrenford', '2019', 'Hand-dipped beeswax and soy candles', 'gold', 'candles', "Light Field's candles are dipped one layer at a time in a small Wrenford kitchen-turned-studio. The beeswax comes from three hives up the road; the scents are blended from essential oils — cedar, fig leaf, wild mint — never synthetic fragrance.\n\nFounder Priya Nair runs our Thursday candle-pouring evenings and swears the secret is \"a slow pour and a good playlist.\"" ),
		'loomhouse'    => array( 'Loomhouse', 'textile', 'Bramble Hill', '2015', 'Handwoven rugs, throws and baskets', 'moss', 'rug', "Loomhouse is a weaving cooperative of five makers who share two floor looms and one long table in an old schoolhouse on Bramble Hill. They weave with undyed wool, linen and seagrass, and dye with plants they grow out back.\n\nA single Loomhouse rug takes about four days at the loom. They'll happily tell you which of them wove yours." ),
		'paper-pine'   => array( 'Paper & Pine', 'paper', 'Cedar Row', '2018', 'Letterpress cards and risograph prints', 'clay', 'frame', "Paper & Pine prints on a 1950s letterpress and a slightly less vintage risograph in a shared studio on Cedar Row. Their cards and prints celebrate small, local things: the ferry, the bakery queue, the first fog of autumn.\n\nThey print on recycled cotton paper and package everything plastic-free." ),
	);
	$palettes = mossmorrow_palettes();
	$ids      = array();
	$order    = 0;
	foreach ( $makers as $slug => $m ) {
		$post = get_page_by_path( $slug, OBJECT, 'mossmorrow_maker' );
		if ( $post ) {
			$ids[ $slug ] = $post->ID;
			$order++;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'mossmorrow_maker',
				'post_status'  => 'publish',
				'post_title'   => $m[0],
				'post_name'    => $slug,
				'post_excerpt' => $m[4] . '.',
				'post_content' => '<!-- wp:paragraph --><p>' . implode( '</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>', array_map( 'esc_html', explode( "\n\n", $m[7] ) ) ) . '</p><!-- /wp:paragraph -->',
				'menu_order'   => $order++,
			)
		);
		update_post_meta( $id, '_mm_craft', $m[1] );
		update_post_meta( $id, '_mm_location', $m[2] );
		update_post_meta( $id, '_mm_since', $m[3] );
		update_post_meta( $id, '_mm_signature', $m[4] );
		$img = mossmorrow_make_image( 'maker-' . $slug, $m[0] . ' studio', $palettes[ $m[5] ], array( array( 'person', 0.36, 0.95 ), array( $m[6], 0.74, 0.62 ) ), 1000, 800, $id );
		if ( $img ) {
			set_post_thumbnail( $id, $img );
		}
		$ids[ $slug ] = $id;
	}
	return $ids;
}

/* ---------- Products ---------- */

function mossmorrow_setup_products( $cats, $makers ) {
	$products = array(
		// slug => name, cat, maker, price, sale, motif, palette, material, care, featured, stock, short, long.
		'burnt-clay-jug'        => array( 'Burnt Clay Jug', 'table-kitchen', 'etta-clay', 64, 0, 'jug', 'rose', 'Local stoneware, iron glaze', 'Dishwasher safe; avoid sudden temperature changes', 1, 9, 'A generous pouring jug with a rust-dark iron glaze and a thumb-shaped handle.', 'Thrown on the kick wheel and glazed in a rust-dark iron wash, this jug holds 1.2 litres — enough for water at the table, a big bunch of garden stems, or Sunday-morning orange juice. The handle is pulled by hand, so it fits the curve of your fingers rather than a factory mould.' ),
		'meadow-vase'           => array( 'Meadow Vase', 'table-kitchen', 'roan-studio', 58, 0, 'vase', 'sky', 'Glazed stoneware', 'Wipe clean; watertight', 1, 7, 'A round-bellied vase in a soft rain-blue glaze, sized for a handful of stems.', 'The Meadow Vase is Roan Studio’s best-loved shape: a full belly, a short neck and a glaze that pools darker at the shoulder. It looks just as good empty on a shelf as it does with three stems of something you picked on a walk.' ),
		'morning-mug-pair'      => array( 'Morning Mug Pair', 'table-kitchen', 'etta-clay', 46, 39, 'mug', 'clay', 'Local stoneware', 'Dishwasher and microwave safe', 1, 14, 'Two 300 ml mugs, one speckled oat and one sage, made to be held with both hands.', 'A matched-but-not-matching pair of everyday mugs. Each holds 300 ml and has a wide, comfortable handle. Because every mug is thrown individually, yours will vary slightly in height and glaze — that’s the point.' ),
		'speckled-serving-bowl' => array( 'Speckled Serving Bowl', 'table-kitchen', 'roan-studio', 72, 0, 'bowl', 'gold', 'Speckled stoneware', 'Dishwasher safe', 0, 5, 'A wide, low bowl for salads, fruit and the middle of the table.', 'At 28 cm across, this is the bowl that ends up in the centre of every meal. The speckled clay body shows through a satin white glaze, with a honey-coloured rim.' ),
		'oak-serving-board'     => array( 'Oak Serving Board', 'table-kitchen', 'form-found', 54, 0, 'board', 'oak', 'Reclaimed white oak', 'Hand wash, oil monthly', 0, 11, 'A long oak board with a hanging loop, finished in oil and beeswax.', 'Cut from reclaimed white oak and finished with food-safe oil and beeswax. Long enough for a loaf and a wedge of cheese, slim enough to hang on the wall between uses.' ),
		'skyline-wall-hook'     => array( 'Skyline Wall Hook', 'wall-room', 'form-found', 42, 0, 'hook', 'oak', 'Oak and solid brass', 'Dust; brass will patina naturally', 1, 12, 'A solid oak rail with three hand-bent brass hooks for coats, bags and dog leads.', 'Theo bends each brass hook by hand and sets it into a solid oak rail. Screws and wall plugs are included, and the rail holds up to 15 kg once fixed into a stud.' ),
		'hillside-print'        => array( 'Hillside Risograph Print', 'wall-room', 'paper-pine', 36, 0, 'frame', 'clay', 'Recycled cotton paper', 'Frame behind glass; keep out of direct sun', 0, 30, 'A two-colour A3 risograph of the hills at golden hour.', 'Printed in two colours on recycled cotton paper, in an edition of 200. Ships flat, unframed, in a plastic-free card mailer. Fits a standard A3 frame.' ),
		'woven-wall-hanging'    => array( 'Woven Wall Hanging', 'wall-room', 'loomhouse', 88, 0, 'hanging', 'moss', 'Undyed wool and linen on an oak dowel', 'Shake out; spot clean', 0, 4, 'A small loom-woven hanging in moss, cream and clay stripes.', 'Woven on a floor loom and finished on an oak dowel from Form Found. About 40 × 55 cm with fringe. It brings texture to a blank wall and softens the sound of a room.' ),
		'stoneware-planter'     => array( 'Stoneware Planter', 'wall-room', 'roan-studio', 49, 0, 'planter', 'moss', 'Glazed stoneware with drainage hole', 'Wipe clean; use a saucer indoors', 0, 8, 'A tapered planter in sage glaze with a drainage hole and matching saucer.', 'Sized for a 15 cm nursery pot, with a drainage hole and a little saucer so your windowsill stays dry.' ),
		'stripe-rug'            => array( 'Handwoven Stripe Rug', 'textile-soft', 'loomhouse', 148, 0, 'rug', 'gold', 'Undyed wool and plant-dyed linen', 'Vacuum gently; spot clean', 0, 3, 'A flat-weave runner in honey, cream and clay stripes, 60 × 180 cm.', 'Four days at the loom, give or take. Woven from undyed wool and plant-dyed linen, this runner is reversible and soft underfoot. A non-slip underlay is recommended on hard floors.' ),
		'waffle-linen-throw'    => array( 'Waffle Linen Throw', 'textile-soft', 'loomhouse', 96, 82, 'throw', 'sky', 'Washed linen', 'Machine wash cool; line dry', 0, 6, 'A light, waffle-weave linen throw that gets softer with every wash.', 'Generous at 130 × 180 cm and light enough for summer. The waffle weave traps warmth on cool evenings and the washed linen only gets softer with time.' ),
		'seagrass-basket'       => array( 'Seagrass Basket', 'textile-soft', 'loomhouse', 52, 0, 'basket', 'oak', 'Seagrass and cotton cord', 'Brush clean', 0, 10, 'A sturdy woven basket for throws, toys or a big plant.', 'Coiled and stitched by hand from seagrass and cotton cord, with two carry handles. 35 cm across and 30 cm tall.' ),
		'sunbeam-taper-set'     => array( 'Sunbeam Taper Set', 'little-gifts', 'light-field', 28, 0, 'candles', 'gold', 'Beeswax, cotton wick', 'Trim wick to 5 mm; never leave unattended', 0, 25, 'Three hand-dipped beeswax tapers in sunshine, honey and cream.', 'Each taper is dipped about thirty times to build up its gentle shape. Pure beeswax burns slowly and cleanly with a faint honey scent — about 8 hours per candle.' ),
		'moss-cedar-candle'     => array( 'Moss & Cedar Candle', 'little-gifts', 'light-field', 32, 0, 'jar', 'moss', 'Soy and beeswax in a reusable jar', 'Trim wick; burn 2–3 hours at a time', 0, 20, 'A green, woody candle in a reusable glass jar — about 45 hours of burn time.', 'Cedarwood, vetiver and a little wild mint, blended from essential oils and poured into a reusable jar. The label is printed by Paper & Pine.' ),
		'letterpress-card-set'  => array( 'Letterpress Card Set', 'little-gifts', 'paper-pine', 18, 0, 'cards', 'rose', 'Recycled cotton card', '', 0, 40, 'Six blank letterpress cards with kraft envelopes.', 'Six designs, each pressed by hand on a 1950s letterpress — botanicals, the ferry, the bakery queue. Blank inside for your own words.' ),
		'mini-bud-vase'         => array( 'Mini Bud Vase', 'little-gifts', 'roan-studio', 24, 0, 'vase', 'gold', 'Glazed stoneware', 'Wipe clean', 0, 18, 'A palm-sized bud vase for a single stem.', 'Small enough for a windowsill, a desk or a bedside table. Glazed in whichever meadow colour came out of the kiln best that week.' ),
	);
	$palettes = mossmorrow_palettes();
	foreach ( $products as $slug => $p ) {
		if ( get_page_by_path( $slug, OBJECT, 'product' ) ) {
			continue;
		}
		$product = new WC_Product_Simple();
		$product->set_name( $p[0] );
		$product->set_slug( $slug );
		$product->set_status( 'publish' );
		$product->set_regular_price( (string) $p[3] );
		if ( $p[4] ) {
			$product->set_sale_price( (string) $p[4] );
		}
		$product->set_category_ids( array_filter( array( $cats[ $p[1] ] ?? 0 ) ) );
		$product->set_featured( (bool) $p[9] );
		$product->set_manage_stock( true );
		$product->set_stock_quantity( $p[10] );
		$product->set_short_description( $p[11] );
		$product->set_description( $p[12] );
		$product->set_weight( 'stripe-rug' === $slug ? '2.4' : '0.8' );
		$product->set_reviews_allowed( true );
		$id = $product->save();
		$scale = in_array( $p[5], array( 'rug', 'throw', 'hook', 'giftcard', 'board' ), true ) ? 1.0 : 1.15;
		if ( 'mini-bud-vase' === $slug ) {
			$scale = 0.8;
		}
		$img = mossmorrow_make_image( 'product-' . $slug, $p[0], $palettes[ $p[6] ], array( array( $p[5], 0.5, $scale ) ), 1000, 1000, $id );
		if ( $img ) {
			$product->set_image_id( $img );
			$product->save();
		}
		$maker_id = $makers[ $p[2] ] ?? 0;
		update_post_meta( $id, '_mossmorrow_maker_id', $maker_id );
		update_post_meta( $id, '_mossmorrow_maker', $maker_id ? get_the_title( $maker_id ) : '' );
		update_post_meta( $id, '_mossmorrow_place', $maker_id ? get_post_meta( $maker_id, '_mm_location', true ) : '' );
		update_post_meta( $id, '_mossmorrow_material', $p[7] );
		update_post_meta( $id, '_mossmorrow_care', $p[8] );
	}

	// Gift card: a virtual variable product; paid orders generate a coupon code (see store.php).
	if ( ! get_page_by_path( 'mossmorrow-gift-card', OBJECT, 'product' ) ) {
		$attr = new WC_Product_Attribute();
		$attr->set_name( 'Amount' );
		$attr->set_options( array( '$25', '$50', '$100' ) );
		$attr->set_visible( true );
		$attr->set_variation( true );
		$gc = new WC_Product_Variable();
		$gc->set_name( 'Mossmorrow Gift Card' );
		$gc->set_slug( 'mossmorrow-gift-card' );
		$gc->set_status( 'publish' );
		$gc->set_category_ids( array_filter( array( $cats['little-gifts'] ?? 0 ) ) );
		$gc->set_attributes( array( $attr ) );
		$gc->set_short_description( 'Let them choose their own handmade something. Delivered by email with a code they can use on anything in the market.' );
		$gc->set_description( 'Gift cards are emailed as soon as your payment is confirmed, with a unique code that works on everything in the market — including workshop vouchers on request. Codes never expire.' );
		$gc_id = $gc->save();
		foreach ( array( 25, 50, 100 ) as $amount ) {
			$v = new WC_Product_Variation();
			$v->set_parent_id( $gc_id );
			$v->set_attributes( array( 'amount' => '$' . $amount ) );
			$v->set_regular_price( (string) $amount );
			$v->set_virtual( true );
			$v->save();
		}
		update_post_meta( $gc_id, '_mm_gift_card', 'yes' );
		$img = mossmorrow_make_image( 'product-gift-card', 'Mossmorrow Gift Card', $palettes['rose'], array( array( 'giftcard', 0.5, 1.1 ) ), 1000, 1000, $gc_id );
		if ( $img ) {
			$gc = wc_get_product( $gc_id );
			$gc->set_image_id( $img );
			$gc->save();
		}
		WC_Product_Variable::sync( $gc_id );
	}
}

/* ---------- Workshops ---------- */

function mossmorrow_setup_workshops( $makers ) {
	global $wpdb;
	$table = mossmorrow_table( 'workshops' );
	if ( (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table" ) > 0 ) { // phpcs:ignore
		return;
	}
	$where = get_option( 'mossmorrow_studio_address', 'The Mossmorrow Studio' );
	$plans = array(
		array( 'Saturday Clay Table', 'clay', 'etta-clay', 'saturday', '10:00', 120, 48, 8, 6, 'Centre, open and pull your first pots on the wheel. We fire and glaze your two best pieces and have them ready to collect in three weeks.' ),
		array( 'Candle Pouring Evening', 'candle', 'light-field', 'thursday', '18:30', 90, 38, 10, 5, 'Blend your own scent from essential oils and pour two candles to take home. Herbal tea and something sweet included.' ),
		array( 'Weaving Basics: Wall Hanging', 'textile', 'loomhouse', 'sunday', '11:00', 180, 65, 6, 4, 'Warp a frame loom and weave a small wall hanging with undyed wool and linen. Frame loom included to keep.' ),
		array( 'Linocut Card Making', 'paper', 'paper-pine', 'wednesday', '18:00', 120, 35, 10, 3, 'Carve a lino block and print a set of eight cards on the studio press. No drawing skills needed.' ),
	);
	$now = current_time( 'timestamp' );
	foreach ( $plans as $plan ) {
		$ts = strtotime( 'next ' . $plan[3], $now );
		for ( $i = 0; $i < $plan[8]; $i++ ) {
			$date = gmdate( 'Y-m-d', $ts + $i * ( 'wednesday' === $plan[3] || 'sunday' === $plan[3] ? 14 : 7 ) * DAY_IN_SECONDS );
			$wpdb->insert(
				$table,
				array(
					'title'            => $plan[0],
					'craft'            => $plan[1],
					'maker_id'         => $makers[ $plan[2] ] ?? 0,
					'session_date'     => $date,
					'start_time'       => $plan[4],
					'duration_minutes' => $plan[5],
					'price'            => $plan[6],
					'capacity'         => $plan[7],
					'location'         => $where,
					'description'      => $plan[9],
					'status'           => 'open',
					'created_at'       => current_time( 'mysql' ),
				)
			);
		}
	}
	// A few sample bookings so seat counts look lived-in (example.com addresses).
	$first = $wpdb->get_results( "SELECT id FROM $table ORDER BY session_date ASC LIMIT 3" ); // phpcs:ignore
	$names = array( array( 'Jordan Pike', 3 ), array( 'Sam Okafor', 2 ), array( 'Riley Chen', 1 ) );
	foreach ( $first as $i => $row ) {
		$wpdb->insert(
			mossmorrow_table( 'bookings' ),
			array(
				'reference'   => mossmorrow_new_reference(),
				'workshop_id' => $row->id,
				'name'        => $names[ $i ][0],
				'email'       => sanitize_title( $names[ $i ][0] ) . '@example.com',
				'seats'       => $names[ $i ][1],
				'status'      => 'confirmed',
				'admin_note'  => 'Sample booking added by the store setup.',
				'created_at'  => current_time( 'mysql' ),
				'updated_at'  => current_time( 'mysql' ),
			)
		);
	}
}

/* ---------- Stories (posts) ---------- */

function mossmorrow_setup_stories() {
	$palettes = mossmorrow_palettes();
	$stories  = array(
		'inside-the-tiny-clay-studio' => array( 'Inside the tiny clay studio making big everyday joy', 'Studio visit', 'rose', array( array( 'jug', 0.28, 0.75 ), array( 'mug', 0.62, 0.7 ), array( 'vase', 0.86, 0.55 ) ), 'We spent a muddy, happy morning with Etta Clay in her converted dairy barn.', array( 'The first thing you notice in Etta Clay’s studio is the sound: the soft thump of the kick wheel, the radio turned low, rain on the tin roof. The second thing is the shelves — rows and rows of jugs and mugs waiting for their second firing, each one a little different from its neighbour.', 'Etta digs much of her clay within forty miles of Hollow Creek. “It’s stubborn,” she laughs, “but it has character.” She mixes her glazes from wood ash and iron oxide, which is why her Burnt Clay Jug comes out of the kiln in a different shade of rust every time.', 'She works in runs of about twenty pieces. When a batch sells out, the next one will be close, but never identical. We think that’s the best thing about buying from a maker: you get the one that was made, not one of a million.' ) ),
		'warmth-in-rooms-you-love'    => array( 'How to bring warmth to the rooms you already love', 'At home', 'sky', array( array( 'throw', 0.32, 0.6 ), array( 'planter', 0.72, 0.65 ) ), 'Five small changes — none of them a renovation — that make a room feel lived-in.', array( 'You don’t need a new sofa to fall back in love with your living room. Most of the warmth in a room comes from texture, light and the few objects that carry a story.', '<strong>Layer textiles.</strong> A linen throw over the arm of a chair or a woven runner in the hallway adds softness you can feel. <strong>Lower the light.</strong> Swap one overhead bulb for two or three candles in the evening. <strong>Bring something living in.</strong> A single planter on a windowsill changes how a room breathes.', '<strong>Hang one thing you love.</strong> A print or a small wall hanging at eye level gives the room a focal point. <strong>Use the good mugs.</strong> Handmade pieces aren’t for special occasions — they make ordinary Tuesday mornings feel a little more special.' ) ),
		'why-we-pay-makers-first'     => array( 'Why we pay makers first', 'Our way', 'moss', array( array( 'basket', 0.3, 0.65 ), array( 'cards', 0.7, 0.6 ) ), 'Makers on Mossmorrow keep 75% of every sale, paid within seven days. Here’s why.', array( 'When we started Mossmorrow, we asked our first ten makers what made selling online so hard. The answer was almost always the same: waiting months to be paid, and fees that ate their margins.', 'So we built the market the other way round. Makers keep 75% of every sale and are paid within seven days of an order shipping. We handle photography, customer service and packaging materials, and we never ask for exclusivity.', 'It means our prices are honest rather than rock-bottom. We think that’s a fair trade for objects made carefully, by people who live down the road.' ) ),
		'caring-for-handmade-ceramics' => array( 'A beginner’s guide to caring for handmade ceramics', 'Care guides', 'gold', array( array( 'bowl', 0.35, 0.7 ), array( 'mug', 0.75, 0.6 ) ), 'Most of our stoneware is dishwasher safe. Here’s how to keep it looking its best for decades.', array( 'Handmade stoneware is tougher than it looks. Fired to over 1,200°C, most of the pieces in our market are dishwasher and microwave safe — check the care note on each product page.', 'The one thing ceramics dislike is sudden temperature change. Don’t pour boiling water into a mug straight from a cold windowsill, and let baking dishes come to room temperature before they go into a hot oven.', 'Unglazed bases can pick up marks from the table; a quick rub with a fine sanding sponge brings them back. And if something does chip, tell us — several of our makers offer repairs.' ) ),
	);
	foreach ( $stories as $slug => $s ) {
		if ( get_page_by_path( $slug, OBJECT, 'post' ) ) {
			continue;
		}
		$cat = get_term_by( 'name', $s[1], 'category' );
		$cat = $cat ? (int) $cat->term_id : (int) wp_insert_term( $s[1], 'category' )['term_id'];
		$content = '';
		foreach ( $s[5] as $para ) {
			$content .= '<!-- wp:paragraph --><p>' . wp_kses_post( $para ) . '</p><!-- /wp:paragraph -->' . "\n";
		}
		$id  = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $s[0],
				'post_name'     => $slug,
				'post_excerpt'  => $s[4],
				'post_content'  => $content,
				'post_category' => array( $cat ),
				'post_date'     => gmdate( 'Y-m-d H:i:s', current_time( 'timestamp' ) - ( count( $stories ) - array_search( $slug, array_keys( $stories ), true ) ) * 9 * DAY_IN_SECONDS ),
			)
		);
		$img = mossmorrow_make_image( 'story-' . $slug, $s[0], $palettes[ $s[2] ], $s[3], 1400, 900, $id );
		if ( $img ) {
			set_post_thumbnail( $id, $img );
		}
	}
}

/* ---------- Reviews ---------- */

function mossmorrow_setup_reviews() {
	if ( get_option( 'mossmorrow_reviews_seeded' ) ) {
		return;
	}
	$reviews = array(
		'burnt-clay-jug'        => array( array( 'Alex J.', 5, 'Everything feels like it was chosen by someone who really cares how a room feels. The jug is even more beautiful in person.' ), array( 'Morgan T.', 5, 'Heavy, balanced, pours without a drip. Lives on our table now.' ) ),
		'meadow-vase'           => array( array( 'Casey L.', 5, 'The glaze changes colour depending on the light. Gorgeous.' ), array( 'Dana P.', 4, 'Smaller than I imagined but perfect for a few stems.' ) ),
		'morning-mug-pair'      => array( array( 'Robin S.', 5, 'Bought these for my partner and now I’m not allowed to use the sage one.' ), array( 'Jamie K.', 5, 'Lovely weight and the handle fits three fingers. Coffee tastes better, honestly.' ) ),
		'skyline-wall-hook'     => array( array( 'Taylor R.', 5, 'Solid oak, proper brass and it went up in ten minutes. Finally a home for the dog leads.' ) ),
		'stripe-rug'            => array( array( 'Avery M.', 5, 'You can tell it was woven by hand. Loomhouse even included a note saying who made it.' ) ),
		'waffle-linen-throw'    => array( array( 'Quinn D.', 4, 'Softer after every wash, as promised. Lovely colour.' ) ),
		'sunbeam-taper-set'     => array( array( 'Frankie W.', 5, 'Burn slowly with no drips and smell faintly of honey. Ordering more for gifts.' ) ),
		'moss-cedar-candle'     => array( array( 'Harper G.', 5, 'Smells like a walk in the woods after rain. My favourite candle, full stop.' ) ),
		'letterpress-card-set'  => array( array( 'Elliot B.', 5, 'Beautiful deep impression on thick paper. Almost too nice to send.' ) ),
		'hillside-print'        => array( array( 'Sasha N.', 5, 'The colours are so warm. Arrived perfectly flat and packed without plastic.' ) ),
	);
	$t = current_time( 'timestamp' ) - 40 * DAY_IN_SECONDS;
	foreach ( $reviews as $slug => $list ) {
		$product = get_page_by_path( $slug, OBJECT, 'product' );
		if ( ! $product ) {
			continue;
		}
		foreach ( $list as $r ) {
			$t += 2 * DAY_IN_SECONDS;
			$cid = wp_insert_comment(
				array(
					'comment_post_ID'      => $product->ID,
					'comment_author'       => $r[0],
					'comment_author_email' => sanitize_title( $r[0] ) . '@example.com',
					'comment_content'      => $r[2],
					'comment_type'         => 'review',
					'comment_approved'     => 1,
					'comment_date'         => gmdate( 'Y-m-d H:i:s', $t ),
				)
			);
			update_comment_meta( $cid, 'rating', $r[1] );
			update_comment_meta( $cid, 'verified', 1 );
		}
		WC_Comments::clear_transients( $product->ID );
	}
	update_option( 'mossmorrow_reviews_seeded', 1 );
}

/* ---------- Pages ---------- */

function mossmorrow_p( $html ) {
	return '<!-- wp:paragraph --><p>' . $html . '</p><!-- /wp:paragraph -->' . "\n";
}

function mossmorrow_h( $text ) {
	return '<!-- wp:heading --><h2 class="wp-block-heading">' . $text . '</h2><!-- /wp:heading -->' . "\n";
}

function mossmorrow_sc( $code ) {
	return '<!-- wp:shortcode -->' . $code . '<!-- /wp:shortcode -->' . "\n";
}

function mossmorrow_ensure_page( $slug, $title, $content, $template = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		if ( 'publish' !== $page->post_status && 'trash' !== $page->post_status ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish' ) );
		}
		return (int) $page->ID;
	}
	$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_content' => $content ) );
	if ( $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return (int) $id;
}

function mossmorrow_setup_pages() {
	$gift = get_page_by_path( 'mossmorrow-gift-card', OBJECT, 'product' );

	$home = mossmorrow_ensure_page( 'home', 'Home', '' );
	$blog = mossmorrow_ensure_page( 'stories', 'Stories', '' );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );
	update_option( 'page_for_posts', $blog );

	mossmorrow_ensure_page(
		'workshops',
		'Workshops',
		mossmorrow_p( 'Small, friendly classes led by the makers in our market. Every workshop includes materials, aprons and tea — you just bring yourself. Book a seat below and pay at the studio on the day.' )
		. mossmorrow_sc( '[mossmorrow_workshop_form]' )
		. mossmorrow_h( 'Good to know' )
		. mossmorrow_p( '<strong>All levels welcome.</strong> Most people who come have never tried the craft before. <strong>Private groups:</strong> birthdays, team days and hen parties of 6–12 people can book the studio on weekday evenings — <a href="' . esc_url( home_url( '/contact/?topic=workshop' ) ) . '">ask us here</a>. <strong>Changes:</strong> cancel free of charge up to 48 hours before from your account or by replying to your confirmation email.' )
	);
	mossmorrow_ensure_page(
		'sell-with-us',
		'Sell with us',
		mossmorrow_p( 'Mossmorrow is a market for independent makers working close to home. If you make things by hand in small batches, we’d love to meet you.' )
		. mossmorrow_h( 'How it works' )
		. mossmorrow_p( '<strong>You keep 75% of every sale</strong>, paid within seven days of the order shipping. We photograph your work, handle customer service and supply plastic-free packaging. There are no listing fees and no exclusivity.' )
		. mossmorrow_p( 'We look for work that is made by hand (or by small hand-operated machines), uses thoughtful materials, and has a point of view. We reply to every application within two weeks.' )
		. mossmorrow_h( 'Apply' )
		. mossmorrow_sc( '[mossmorrow_maker_application]' )
	);
	mossmorrow_ensure_page(
		'gift-cards',
		'Gift cards',
		mossmorrow_p( 'Not sure what they’d love? Let them choose. Mossmorrow gift cards are emailed with a unique code as soon as your payment is confirmed, work on everything in the market and never expire.' )
		. ( $gift ? mossmorrow_sc( '[products ids="' . (int) $gift->ID . '" columns="1"]' ) : '' )
		. mossmorrow_p( 'Want to gift a workshop seat instead? <a href="' . esc_url( home_url( '/contact/?topic=workshop' ) ) . '">Send us a note</a> and we’ll make you a printable voucher.' )
	);
	mossmorrow_ensure_page( 'reviews', 'Reviews', mossmorrow_p( 'Every review here comes from a verified customer. We publish the four-star ones too.' ) . mossmorrow_sc( '[mossmorrow_reviews]' ) );
	mossmorrow_ensure_page( 'track-order', 'Track your order', mossmorrow_p( 'Enter your order number and the email you used at checkout to see where your parcel is.' ) . mossmorrow_sc( '[woocommerce_order_tracking]' ) );
	$returns = mossmorrow_ensure_page(
		'shipping-returns',
		'Shipping & returns',
		mossmorrow_h( 'Shipping' )
		. mossmorrow_p( 'Orders are packed by hand in plastic-free materials and leave the studio within 2 working days. <strong>US:</strong> standard delivery $8 (3–5 days), <strong>free on orders over $75</strong>. <strong>Canada:</strong> tracked delivery $18 (6–10 days). You can also collect free from our Petaluma studio — choose “Collect from the studio” at checkout.' )
		. mossmorrow_h( '30-day friendly returns' )
		. mossmorrow_p( 'Changed your mind? Send unused items back within 30 days of delivery for a full refund of the item price. <a href="' . esc_url( home_url( '/contact/?topic=returns' ) ) . '">Start a return here</a> and we’ll send you a label. Return shipping is deducted from your refund unless the item arrived damaged.' )
		. mossmorrow_h( 'Arrived damaged?' )
		. mossmorrow_p( 'Handmade pieces are packed with care, but accidents happen. Send us a photo within 7 days and we’ll replace or refund it — no need to send it back.' )
		. mossmorrow_p( 'Gift cards and workshop seats are not returnable, but workshop seats can be cancelled free of charge up to 48 hours before the session.' )
	);
	mossmorrow_ensure_page(
		'contact',
		'Contact',
		mossmorrow_p( 'Questions about an order, a custom piece or a private workshop? Send us a note — a real person replies within one working day.' )
		. mossmorrow_p( '<strong>Studio:</strong> 88 Kiln Lane, Petaluma, CA 94952 · Open Wed–Sun, 10am–5pm<br><strong>Email:</strong> ' . esc_html( mossmorrow_store_email() ) )
		. mossmorrow_sc( '[mossmorrow_contact]' )
	);
	mossmorrow_ensure_page(
		'our-story',
		'Our story',
		mossmorrow_p( 'Mossmorrow began as a Saturday table at the farmers’ market: six makers, one borrowed gazebo and a lot of bubble wrap. Today we work with dozens of independent studios within a day’s drive of our Petaluma workshop.' )
		. mossmorrow_p( 'We believe in buying fewer, better things — and in knowing who made them. Every maker in our market is visited in person before we list their work, and makers keep 75% of every sale.' )
		. mossmorrow_sc( '[mossmorrow_makers limit="6"]' )
	);
	$privacy = mossmorrow_ensure_page(
		'privacy-policy',
		'Privacy policy',
		mossmorrow_p( 'Mossmorrow Market (“we”) collects only the information needed to run the shop: your name, email, shipping address and order details when you buy; your name, email and booking details when you book a workshop; and your email if you join our newsletter.' )
		. mossmorrow_h( 'How we use it' )
		. mossmorrow_p( 'To fulfil orders and bookings, reply to your messages, and — only if you opt in — send our monthly newsletter. We never sell your data. Payment is handled on delivery or by bank transfer; we do not store card details.' )
		. mossmorrow_h( 'Your choices' )
		. mossmorrow_p( 'Every newsletter has an unsubscribe link. You can ask us to see, correct or delete your data at any time via the <a href="' . esc_url( home_url( '/contact/' ) ) . '">contact page</a>. We keep order records for seven years for tax purposes.' )
		. mossmorrow_h( 'Cookies' )
		. mossmorrow_p( 'We use essential cookies to keep your basket and account working. We do not use advertising cookies.' )
	);
	$terms = mossmorrow_ensure_page(
		'terms',
		'Terms & conditions',
		mossmorrow_p( 'These terms apply to purchases and workshop bookings made at Mossmorrow Market. By placing an order you agree to them.' )
		. mossmorrow_h( 'Handmade variation' )
		. mossmorrow_p( 'Every item is made by hand, so colour, size and glaze vary slightly from the photos. These variations are part of the piece and are not defects.' )
		. mossmorrow_h( 'Orders & payment' )
		. mossmorrow_p( 'Prices are in US dollars. We accept payment on delivery/collection and by bank transfer. Bank transfer orders ship once payment clears. We may cancel an order if an item turns out to be unavailable and will refund any payment in full.' )
		. mossmorrow_h( 'Workshops' )
		. mossmorrow_p( 'Workshop seats are paid at the studio on the day. Cancel free of charge up to 48 hours before; later cancellations may be charged in full. If we have to cancel a session, we’ll offer another date or a full refund.' )
		. mossmorrow_h( 'Returns' )
		. mossmorrow_p( 'See our <a href="' . esc_url( home_url( '/shipping-returns/' ) ) . '">shipping & returns</a> page.' )
	);
	update_option( 'wp_page_for_privacy_policy', $privacy );
	update_option( 'woocommerce_terms_page_id', $terms );
	update_option( 'woocommerce_refund_returns_page_id', $returns );

	// Classic cart & checkout: the gift note, newsletter opt-in and free-shipping bar use classic hooks.
	foreach ( array( 'woocommerce_cart_page_id' => '[woocommerce_cart]', 'woocommerce_checkout_page_id' => '[woocommerce_checkout]' ) as $opt => $sc ) {
		$pid = (int) get_option( $opt );
		if ( $pid && false === strpos( get_post_field( 'post_content', $pid ), '[woocommerce_' ) ) {
			wp_update_post( array( 'ID' => $pid, 'post_content' => mossmorrow_sc( $sc ) ) );
		}
	}
}

/* ---------- Menus ---------- */

function mossmorrow_menu_item( $menu_id, $title, $args ) {
	$items = wp_get_nav_menu_items( $menu_id );
	foreach ( (array) $items as $item ) {
		if ( $item->title === $title ) {
			return;
		}
	}
	wp_update_nav_menu_item( $menu_id, 0, array_merge( array( 'menu-item-title' => $title, 'menu-item-status' => 'publish' ), $args ) );
}

function mossmorrow_page_item( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? array( 'menu-item-object' => 'page', 'menu-item-object-id' => $page->ID, 'menu-item-type' => 'post_type' ) : array( 'menu-item-url' => home_url( '/' . $slug . '/' ), 'menu-item-type' => 'custom' );
}

function mossmorrow_setup_menus( $cats ) {
	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	$menus     = array(
		'primary'         => 'Main menu',
		'footer_shop'     => 'Footer — Shop',
		'footer_discover' => 'Footer — Discover',
		'footer_help'     => 'Footer — Help',
	);
	$ids = array();
	foreach ( $menus as $loc => $name ) {
		$menu      = wp_get_nav_menu_object( $name );
		$ids[ $loc ] = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu( $name );
		if ( empty( $locations[ $loc ] ) ) {
			$locations[ $loc ] = $ids[ $loc ];
		}
	}
	set_theme_mod( 'nav_menu_locations', $locations );

	$shop = (int) wc_get_page_id( 'shop' );
	mossmorrow_menu_item( $ids['primary'], 'Shop handmade', array( 'menu-item-object' => 'page', 'menu-item-object-id' => $shop, 'menu-item-type' => 'post_type' ) );
	mossmorrow_menu_item( $ids['primary'], 'Makers', array( 'menu-item-url' => home_url( '/makers/' ), 'menu-item-type' => 'custom' ) );
	mossmorrow_menu_item( $ids['primary'], 'Workshops', mossmorrow_page_item( 'workshops' ) );
	mossmorrow_menu_item( $ids['primary'], 'Stories', mossmorrow_page_item( 'stories' ) );

	foreach ( $cats as $slug => $term_id ) {
		$term = get_term( $term_id, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			mossmorrow_menu_item( $ids['footer_shop'], $term->name, array( 'menu-item-object' => 'product_cat', 'menu-item-object-id' => $term_id, 'menu-item-type' => 'taxonomy' ) );
		}
	}
	mossmorrow_menu_item( $ids['footer_shop'], 'Everything', array( 'menu-item-object' => 'page', 'menu-item-object-id' => $shop, 'menu-item-type' => 'post_type' ) );

	mossmorrow_menu_item( $ids['footer_discover'], 'Our makers', array( 'menu-item-url' => home_url( '/makers/' ), 'menu-item-type' => 'custom' ) );
	foreach ( array( 'workshops' => 'Workshops', 'gift-cards' => 'Gift cards', 'reviews' => 'Reviews', 'our-story' => 'Our story', 'sell-with-us' => 'Sell with us' ) as $slug => $title ) {
		mossmorrow_menu_item( $ids['footer_discover'], $title, mossmorrow_page_item( $slug ) );
	}
	foreach ( array( 'track-order' => 'Track order', 'shipping-returns' => 'Shipping & returns', 'contact' => 'Contact', 'privacy-policy' => 'Privacy', 'terms' => 'Terms' ) as $slug => $title ) {
		mossmorrow_menu_item( $ids['footer_help'], $title, mossmorrow_page_item( $slug ) );
	}
	$account = (int) wc_get_page_id( 'myaccount' );
	if ( $account > 0 ) {
		mossmorrow_menu_item( $ids['footer_help'], 'My account', array( 'menu-item-object' => 'page', 'menu-item-object-id' => $account, 'menu-item-type' => 'post_type' ) );
	}
}

function mossmorrow_setup_cleanup() {
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample && 'publish' === $sample->post_status ) {
		wp_trash_post( $sample->ID );
	}
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 'publish' === $hello->post_status ) {
		wp_trash_post( $hello->ID );
	}
	$uncat = get_term_by( 'slug', 'uncategorized', 'product_cat' );
	if ( $uncat ) {
		update_option( 'default_product_cat', (int) get_option( 'default_product_cat', $uncat->term_id ) );
	}
}
