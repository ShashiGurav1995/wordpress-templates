<?php
/**
 * One-click (and CLI) store setup. Every step is idempotent: it fills gaps and keeps
 * anything the shop owner has already changed.
 *
 * Run from wp-admin: Fableboard → Settings → "Run store setup", or from PHP:
 * fableboard_core_setup_store().
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Run every setup step and return a log of what happened.
 *
 * @return string[]
 */
function fableboard_core_setup_store() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return array( 'WooCommerce is not active — nothing done.' );
	}
	require_once FABLEBOARD_CORE_DIR . 'includes/demo-content.php';

	$log   = array();
	$steps = array(
		'fableboard_setup_database',
		'fableboard_setup_general',
		'fableboard_setup_payments',
		'fableboard_setup_shipping',
		'fableboard_setup_pages',
		'fableboard_setup_coupon',
		'fableboard_setup_products',
		'fableboard_setup_reviews',
		'fableboard_setup_posts',
		'fableboard_setup_menu',
	);
	foreach ( $steps as $step ) {
		$result = call_user_func( $step );
		$log[]  = $step . ': ' . ( is_string( $result ) ? $result : 'ok' );
	}
	update_option( 'fableboard_setup_done', current_time( 'mysql' ) );
	flush_rewrite_rules( false );
	return $log;
}

function fableboard_setup_database() {
	fableboard_db_install();
	return 'tables ' . implode( ', ', fableboard_tables() );
}

function fableboard_setup_general() {
	if ( ! get_option( 'timezone_string' ) && ! (float) get_option( 'gmt_offset' ) ) {
		update_option( 'timezone_string', 'America/Los_Angeles' );
	}
	$defaults = array(
		'woocommerce_store_address'                         => '214 Meeple Lane',
		'woocommerce_store_city'                            => 'Oakland',
		'woocommerce_store_postcode'                        => '94612',
		'woocommerce_enable_myaccount_registration'         => 'yes',
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_enable_guest_checkout'                 => 'yes',
		'woocommerce_registration_generate_password'        => 'yes',
		'woocommerce_coming_soon'                           => 'no',
		'woocommerce_email_from_name'                       => 'Fableboard Game Shop',
	);
	foreach ( $defaults as $key => $value ) {
		$current = get_option( $key, '' );
		if ( '' === $current || in_array( $key, array( 'woocommerce_coming_soon', 'woocommerce_enable_myaccount_registration', 'woocommerce_enable_signup_and_login_from_checkout' ), true ) ) {
			update_option( $key, $value );
		}
	}
	update_option( 'fableboard_free_shipping_min', 60 );
	return 'store address, accounts, timezone';
}

function fableboard_setup_payments() {
	$enabled = array();
	foreach ( array( 'cod', 'bacs' ) as $id ) {
		$key      = 'woocommerce_' . $id . '_settings';
		$settings = get_option( $key, array() );
		$settings = is_array( $settings ) ? $settings : array();
		if ( empty( $settings['enabled'] ) || 'yes' !== $settings['enabled'] ) {
			$settings['enabled'] = 'yes';
			if ( 'cod' === $id ) {
				$settings += array(
					'title'              => 'Pay on delivery or pickup',
					'description'        => 'Pay with cash or card when your games arrive, or when you collect them from the shop.',
					'instructions'       => 'Please have payment ready when your order arrives or when you pick it up.',
					'enable_for_methods' => array(),
					'enable_for_virtual' => 'yes',
				);
			} else {
				$settings += array(
					'title'        => 'Direct bank transfer',
					'description'  => 'Pay by bank transfer. Use your order number as the payment reference — we ship as soon as it clears.',
					'instructions' => 'Use your order number as the payment reference. Your games ship as soon as the funds clear.',
				);
			}
			update_option( $key, $settings );
			$enabled[] = $id;
		}
	}
	if ( ! get_option( 'woocommerce_bacs_accounts' ) ) {
		update_option(
			'woocommerce_bacs_accounts',
			array(
				array(
					'account_name'   => 'Fableboard Game Shop LLC',
					'account_number' => '000123456',
					'bank_name'      => 'Replace with your bank',
					'sort_code'      => '',
					'iban'           => '',
					'bic'            => '',
				),
			)
		);
	}
	update_option( 'woocommerce_gateway_order', array( 'cod' => 0, 'bacs' => 1 ) );
	return $enabled ? 'enabled ' . implode( ', ', $enabled ) : 'already enabled';
}

/**
 * Add a shipping method to a zone with settings.
 */
function fableboard_add_zone_method( WC_Shipping_Zone $zone, $type, array $settings ) {
	$instance = $zone->add_shipping_method( $type );
	if ( $instance ) {
		update_option( 'woocommerce_' . $type . '_' . $instance . '_settings', $settings );
	}
	return $instance;
}

function fableboard_setup_shipping() {
	$names = wp_list_pluck( WC_Shipping_Zones::get_zones(), 'zone_name' );
	$done  = array();

	if ( ! in_array( 'United States', $names, true ) ) {
		$us = new WC_Shipping_Zone();
		$us->set_zone_name( 'United States' );
		$us->set_zone_order( 1 );
		$us->add_location( 'US', 'country' );
		$us->save();
		fableboard_add_zone_method( $us, 'free_shipping', array( 'title' => 'Free shipping (orders over $60)', 'requires' => 'min_amount', 'min_amount' => '60', 'ignore_discounts' => 'no' ) );
		fableboard_add_zone_method( $us, 'flat_rate', array( 'title' => 'Standard shipping (3–5 days)', 'tax_status' => 'taxable', 'cost' => '6.95' ) );
		fableboard_add_zone_method( $us, 'local_pickup', array( 'title' => 'Pick up at the shop (Oakland)', 'tax_status' => 'taxable', 'cost' => '0' ) );
		$done[] = 'US';
	}
	if ( ! in_array( 'Canada', $names, true ) ) {
		$ca = new WC_Shipping_Zone();
		$ca->set_zone_name( 'Canada' );
		$ca->set_zone_order( 2 );
		$ca->add_location( 'CA', 'country' );
		$ca->save();
		fableboard_add_zone_method( $ca, 'flat_rate', array( 'title' => 'Tracked shipping to Canada', 'tax_status' => 'taxable', 'cost' => '14.95' ) );
		$done[] = 'Canada';
	}
	$rest = new WC_Shipping_Zone( 0 );
	if ( ! $rest->get_shipping_methods() ) {
		fableboard_add_zone_method( $rest, 'flat_rate', array( 'title' => 'International tracked shipping', 'tax_status' => 'taxable', 'cost' => '24.95' ) );
		$done[] = 'rest of world';
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
	return $done ? 'zones ' . implode( ', ', $done ) : 'zones already present';
}

/**
 * Create or update a page by slug.
 *
 * @param bool $overwrite Replace content only when the page is still WooCommerce/WordPress sample text.
 */
function fableboard_upsert_page( $slug, $title, $content, $overwrite_if = null ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	if ( ! $page ) {
		return wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_content' => $content,
			)
		);
	}
	$update = array( 'ID' => $page->ID );
	if ( 'publish' !== $page->post_status ) {
		$update['post_status'] = 'publish';
	}
	if ( $overwrite_if && is_callable( $overwrite_if ) && call_user_func( $overwrite_if, $page->post_content ) ) {
		$update['post_content'] = $content;
		$update['post_title']   = $title;
	}
	if ( count( $update ) > 1 ) {
		wp_update_post( $update );
	}
	return $page->ID;
}

function fableboard_setup_pages() {
	$c = fableboard_demo_page_content();

	// Privacy: replace the WordPress template (it contains "Suggested text").
	$privacy_id = (int) get_option( 'wp_page_for_privacy_policy' );
	$privacy    = $privacy_id ? get_post( $privacy_id ) : null;
	if ( $privacy ) {
		$update = array( 'ID' => $privacy->ID, 'post_status' => 'publish' );
		if ( false !== strpos( $privacy->post_content, 'Suggested text' ) || '' === trim( $privacy->post_content ) ) {
			$update['post_content'] = $c['privacy'];
		}
		wp_update_post( $update );
	} else {
		$privacy_id = fableboard_upsert_page( 'privacy-policy', 'Privacy Policy', $c['privacy'] );
		update_option( 'wp_page_for_privacy_policy', $privacy_id );
	}

	// Refund & returns: replace WooCommerce's "This is a sample page" text.
	$refund = fableboard_upsert_page(
		'refund_returns',
		'Refund and Returns Policy',
		$c['returns'],
		static fn( $content ) => false !== strpos( $content, 'This is a sample page' ) || '' === trim( $content )
	);
	wp_update_post( array( 'ID' => $refund, 'post_name' => 'refund-returns' ) );

	$terms = fableboard_upsert_page( 'terms', 'Terms & Conditions', $c['terms'] );
	update_option( 'woocommerce_terms_page_id', $terms );

	fableboard_upsert_page( 'track-order', 'Track your order', $c['track'] );

	// Contact: add the form under the existing intro.
	$contact = get_page_by_path( 'contact' );
	if ( $contact && false === strpos( $contact->post_content, '[fableboard_contact]' ) ) {
		wp_update_post( array( 'ID' => $contact->ID, 'post_content' => $c['contact'] ) );
	} elseif ( ! $contact ) {
		fableboard_upsert_page( 'contact', 'Contact us', $c['contact'] );
	}

	// Game table: add the "how it works" details above the form once.
	$table = get_page_by_path( 'game-table' );
	if ( $table && false === strpos( $table->post_content, 'fb-steps' ) ) {
		wp_update_post( array( 'ID' => $table->ID, 'post_content' => $c['game_table'] ) );
	} elseif ( ! $table ) {
		fableboard_upsert_page( 'game-table', 'Game Table', $c['game_table'] );
	}

	// Shipping & returns: richer copy if it is still the two-paragraph starter.
	$ship = get_page_by_path( 'shipping-returns' );
	if ( $ship && false === strpos( $ship->post_content, 'wp:heading' ) ) {
		wp_update_post( array( 'ID' => $ship->ID, 'post_content' => $c['shipping'] ) );
	}

	// Leftover samples.
	foreach ( array( 'sample-page' ) as $slug ) {
		$p = get_page_by_path( $slug );
		if ( $p ) {
			wp_trash_post( $p->ID );
		}
	}
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello ) {
		wp_trash_post( $hello->ID );
	}
	return 'privacy, returns, terms, track-order, contact, game-table, shipping';
}

function fableboard_setup_coupon() {
	$code = fableboard_settings()['welcome_coupon'];
	if ( wc_get_coupon_id_by_code( $code ) ) {
		return 'coupon exists';
	}
	$coupon = new WC_Coupon();
	$coupon->set_code( $code );
	$coupon->set_description( 'Newsletter welcome offer: 10% off a first order.' );
	$coupon->set_discount_type( 'percent' );
	$coupon->set_amount( 10 );
	$coupon->set_individual_use( true );
	$coupon->set_usage_limit_per_user( 1 );
	$coupon->save();
	return 'created ' . $code;
}

function fableboard_setup_products() {
	$games   = fableboard_demo_games();
	$updated = 0;
	foreach ( $games as $sku => $g ) {
		$id = wc_get_product_id_by_sku( $sku );
		if ( ! $id ) {
			continue;
		}
		$product = wc_get_product( $id );
		$changed = false;

		if ( strlen( wp_strip_all_tags( $product->get_description() ) ) < 300 ) {
			$product->set_description( $g['description'] );
			$changed = true;
		}
		if ( ! $product->get_image_id() ) {
			$image = fableboard_generate_box_art( $product->get_name(), $g['colors'], $sku, $g['tagline'] );
			if ( $image ) {
				$product->set_image_id( $image );
				$changed = true;
			}
		}
		if ( ! empty( $g['featured'] ) && ! $product->get_featured() ) {
			$product->set_featured( true );
			$changed = true;
		}
		if ( ! $product->get_weight() ) {
			$product->set_weight( $g['weight'] );
			$product->set_length( $g['size'][0] );
			$product->set_width( $g['size'][1] );
			$product->set_height( $g['size'][2] );
			$changed = true;
		}
		if ( $changed ) {
			$product->save();
			++$updated;
		}
		if ( ! get_post_meta( $id, 'total_sales', true ) && ! empty( $g['sales'] ) ) {
			update_post_meta( $id, 'total_sales', (int) $g['sales'] );
		}
	}
	// Remove the empty default product category from the catalogue.
	$uncat = get_term_by( 'slug', 'uncategorized', 'product_cat' );
	if ( $uncat && ! $uncat->count && (int) get_option( 'default_product_cat' ) !== (int) $uncat->term_id ) {
		wp_delete_term( $uncat->term_id, 'product_cat' );
	}
	foreach ( fableboard_demo_category_descriptions() as $slug => $desc ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && '' === $term->description ) {
			wp_update_term( $term->term_id, 'product_cat', array( 'description' => $desc ) );
		}
	}
	return $updated . ' products updated';
}

function fableboard_setup_reviews() {
	$added = 0;
	foreach ( fableboard_demo_reviews() as $sku => $reviews ) {
		$id = wc_get_product_id_by_sku( $sku );
		if ( ! $id || get_comments( array( 'post_id' => $id, 'type' => 'review', 'count' => true ) ) ) {
			continue;
		}
		foreach ( $reviews as $i => $r ) {
			$cid = wp_insert_comment(
				array(
					'comment_post_ID'      => $id,
					'comment_author'       => $r[0],
					'comment_author_email' => sanitize_title( $r[0] ) . '@example.com',
					'comment_content'      => $r[2],
					'comment_type'         => 'review',
					'comment_approved'     => 1,
					'comment_date'         => gmdate( 'Y-m-d H:i:s', strtotime( '-' . ( 6 + $i * 9 ) . ' days' ) ),
				)
			);
			if ( $cid ) {
				add_comment_meta( $cid, 'rating', (int) $r[1], true );
				add_comment_meta( $cid, 'verified', 1, true );
				++$added;
			}
		}
		WC_Comments::clear_transients( $id );
	}
	return $added . ' reviews added';
}

function fableboard_setup_posts() {
	$done = 0;
	foreach ( fableboard_demo_posts() as $slug => $p ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		if ( ! $post ) {
			$id = wp_insert_post(
				array(
					'post_type'    => 'post',
					'post_status'  => 'publish',
					'post_name'    => $slug,
					'post_title'   => $p['title'],
					'post_excerpt' => $p['excerpt'],
					'post_content' => $p['content'],
					'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( $p['date'] ) ),
				)
			);
		} else {
			$id     = $post->ID;
			$update = array( 'ID' => $id );
			if ( strlen( wp_strip_all_tags( $post->post_content ) ) < 400 ) {
				$update['post_content'] = $p['content'];
			}
			if ( '' === $post->post_excerpt ) {
				$update['post_excerpt'] = $p['excerpt'];
			}
			if ( count( $update ) > 1 ) {
				wp_update_post( $update );
			}
		}
		if ( $id && ! has_post_thumbnail( $id ) ) {
			$img = fableboard_generate_story_art( $p['title'], $p['colors'], $slug, $p['eyebrow'] );
			if ( $img ) {
				set_post_thumbnail( $id, $img );
			}
		}
		$cat = get_term_by( 'slug', $p['category'], 'category' );
		if ( ! $cat ) {
			$res = wp_insert_term( $p['category_name'], 'category', array( 'slug' => $p['category'] ) );
			$cat = is_wp_error( $res ) ? null : get_term( $res['term_id'], 'category' );
		}
		if ( $cat && $id ) {
			wp_set_post_categories( $id, array( $cat->term_id ) );
		}
		++$done;
	}
	return $done . ' stories';
}

function fableboard_setup_menu() {
	$menu = wp_get_nav_menu_object( 'Primary' );
	if ( ! $menu ) {
		return 'no primary menu';
	}
	// Keep the header to five links (it wraps otherwise); Contact lives in the footer.
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) ) {
		$locations['primary'] = $menu->term_id;
		set_theme_mod( 'nav_menu_locations', $locations );
		return 'assigned primary menu';
	}
	return 'menu ok';
}

/* ------------------------------------------------------------------ *
 * Generated artwork (GD) — original flat illustrations, no external images.
 * ------------------------------------------------------------------ */

function fableboard_font( $bold = false ) {
	$candidates = $bold
		? array( FABLEBOARD_CORE_DIR . 'assets/fonts/serif-bold.ttf', 'C:/Windows/Fonts/georgiab.ttf', '/usr/share/fonts/truetype/dejavu/DejaVuSerif-Bold.ttf' )
		: array( FABLEBOARD_CORE_DIR . 'assets/fonts/serif.ttf', 'C:/Windows/Fonts/georgia.ttf', '/usr/share/fonts/truetype/dejavu/DejaVuSerif.ttf' );
	foreach ( $candidates as $f ) {
		if ( file_exists( $f ) ) {
			return $f;
		}
	}
	return '';
}

function fableboard_hex( $img, $hex, $alpha = 0 ) {
	$hex = ltrim( $hex, '#' );
	return imagecolorallocatealpha( $img, hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ), $alpha );
}

/**
 * Draw a filled polygon rotated around a centre point.
 */
function fableboard_rot_poly( $img, array $pts, $cx, $cy, $deg, $color, $filled = true ) {
	$r   = deg2rad( $deg );
	$out = array();
	for ( $i = 0; $i < count( $pts ); $i += 2 ) {
		$x     = $pts[ $i ] - $cx;
		$y     = $pts[ $i + 1 ] - $cy;
		$out[] = (int) round( $cx + $x * cos( $r ) - $y * sin( $r ) );
		$out[] = (int) round( $cy + $x * sin( $r ) + $y * cos( $r ) );
	}
	if ( $filled ) {
		imagefilledpolygon( $img, $out, $color );
	} else {
		imagepolygon( $img, $out, $color );
	}
}

function fableboard_text_center( $img, $size, $angle, $cx, $y, $color, $font, $text ) {
	if ( ! $font ) {
		imagestring( $img, 5, (int) ( $cx - strlen( $text ) * 4.5 ), (int) $y, $text, $color );
		return;
	}
	$box = imagettfbbox( $size, 0, $font, $text );
	$w   = $box[2] - $box[0];
	imagettftext( $img, $size, $angle, (int) ( $cx - $w / 2 ), (int) $y, $color, $font, $text );
}

/**
 * Save a GD image to uploads and register it as an attachment.
 */
function fableboard_save_art( $img, $slug, $title ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$existing = get_posts(
		array(
			'post_type'   => 'attachment',
			'name'        => $slug,
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( $existing ) {
		imagedestroy( $img );
		return (int) $existing[0];
	}
	ob_start();
	imagejpeg( $img, null, 86 );
	$data = ob_get_clean();
	imagedestroy( $img );
	$upload = wp_upload_bits( $slug . '.jpg', null, $data );
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => $title,
			'post_name'      => $slug,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( $id && ! is_wp_error( $id ) ) {
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
		update_post_meta( $id, '_wp_attachment_image_alt', $title );
		return (int) $id;
	}
	return 0;
}

/**
 * Product image: a tilted game box on a pastel table with a meeple and dice.
 *
 * @param array $colors [background, box, accent]
 */
function fableboard_generate_box_art( $name, array $colors, $sku, $tagline ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) ) {
		return 0;
	}
	$s   = 900;
	$img = imagecreatetruecolor( $s, $s );
	imagealphablending( $img, true );
	$ink    = fableboard_hex( $img, '18312d' );
	$paper  = fableboard_hex( $img, 'f8f3e9' );
	$bg     = fableboard_hex( $img, $colors[0] );
	$box    = fableboard_hex( $img, $colors[1] );
	$accent = fableboard_hex( $img, $colors[2] );
	$shadow = fableboard_hex( $img, '18312d', 100 );
	imagefill( $img, 0, 0, $bg );

	// Arch backdrop like the theme hero.
	imagefilledellipse( $img, 450, 330, 620, 620, $accent );
	imagefilledrectangle( $img, 140, 330, 760, 900, $accent );
	imagefilledrectangle( $img, 0, 760, 900, 900, $paper );
	imagefilledrectangle( $img, 0, 756, 900, 762, $ink );

	$deg  = ( crc32( $sku ) % 2 ) ? 7 : -6;
	$cx   = 470;
	$cy   = 470;
	$box_pts = array( 280, 190, 660, 190, 660, 740, 280, 740 );
	fableboard_rot_poly( $img, array_map( static fn( $v ) => $v + 22, $box_pts ), $cx, $cy, $deg, $shadow );
	fableboard_rot_poly( $img, array( 268, 178, 672, 178, 672, 752, 268, 752 ), $cx, $cy, $deg, $ink );
	fableboard_rot_poly( $img, $box_pts, $cx, $cy, $deg, $box );
	// Inner frame.
	fableboard_rot_poly( $img, array( 305, 215, 635, 215, 635, 715, 305, 715 ), $cx, $cy, $deg, $ink, false );
	fableboard_rot_poly( $img, array( 306, 216, 634, 216, 634, 714, 306, 714 ), $cx, $cy, $deg, $ink, false );

	$font  = fableboard_font( true );
	$small = fableboard_font();
	$words = explode( ' ', strtoupper( str_replace( '&', '+', $name ) ) );
	$lines = array();
	$line  = '';
	foreach ( $words as $w ) {
		$try = trim( $line . ' ' . $w );
		if ( $font && $line && ( imagettfbbox( 46, 0, $font, $try )[2] > 300 ) ) {
			$lines[] = $line;
			$line    = $w;
		} else {
			$line = $try;
		}
	}
	$lines[] = $line;
	$y       = 330 - ( count( $lines ) - 1 ) * 28;
	foreach ( $lines as $l ) {
		// Approximate rotation of text centre around the box centre.
		$r  = deg2rad( $deg );
		$tx = $cx + ( 470 - $cx ) * cos( $r ) - ( $y - $cy ) * sin( $r );
		$ty = $cy + ( 470 - $cx ) * sin( $r ) + ( $y - $cy ) * cos( $r );
		if ( $font ) {
			$bb = imagettfbbox( 46, -$deg, $font, $l );
			$tw = ( $bb[2] - $bb[0] );
			imagettftext( $img, 46, -$deg, (int) ( $tx - $tw / 2 ), (int) $ty, $ink, $font, $l );
		} else {
			imagestring( $img, 5, (int) ( $tx - strlen( $l ) * 4.5 ), (int) $ty, $l, $ink );
		}
		$y += 58;
	}
	// Star motif + tagline on the box.
	$r  = deg2rad( $deg );
	$sx = $cx + ( 470 - $cx ) * cos( $r ) - ( 560 - $cy ) * sin( $r );
	$sy = $cy + ( 470 - $cx ) * sin( $r ) + ( 560 - $cy ) * cos( $r );
	$star = array();
	for ( $i = 0; $i < 8; $i++ ) {
		$a      = deg2rad( $i * 45 + $deg );
		$rad    = $i % 2 ? 22 : 70;
		$star[] = (int) ( $sx + $rad * sin( $a ) );
		$star[] = (int) ( $sy - $rad * cos( $a ) );
	}
	imagefilledpolygon( $img, $star, $ink );
	if ( $small ) {
		$bb = imagettfbbox( 17, -$deg, $small, $tagline );
		$tx = $cx + ( 470 - $cx ) * cos( $r ) - ( 680 - $cy ) * sin( $r );
		$ty = $cy + ( 470 - $cx ) * sin( $r ) + ( 680 - $cy ) * cos( $r );
		imagettftext( $img, 17, -$deg, (int) ( $tx - ( $bb[2] - $bb[0] ) / 2 ), (int) $ty, $ink, $small, $tagline );
	}

	// Meeple.
	$mx   = 150;
	$base = 820;
	$m    = array( 38, 0, 62, 0, 70, 20, 64, 38, 83, 60, 73, 72, 61, 64, 61, 100, 39, 100, 39, 64, 27, 72, 17, 60, 36, 38, 30, 20 );
	$pts  = array();
	for ( $i = 0; $i < count( $m ); $i += 2 ) {
		$pts[] = (int) ( $mx + ( $m[ $i ] - 50 ) * 1.5 );
		$pts[] = (int) ( $base - 150 + $m[ $i + 1 ] * 1.5 );
	}
	imagefilledpolygon( $img, $pts, $ink );
	// Die.
	imagefilledrectangle( $img, 712, 742, 800, 830, $paper );
	imagesetthickness( $img, 5 );
	imagerectangle( $img, 712, 742, 800, 830, $ink );
	imagesetthickness( $img, 1 );
	foreach ( array( array( 735, 765 ), array( 756, 786 ), array( 777, 807 ) ) as $pip ) {
		imagefilledellipse( $img, $pip[0], $pip[1], 14, 14, $ink );
	}

	return fableboard_save_art( $img, 'fableboard-box-' . strtolower( $sku ), $name . ' board game box' );
}

/**
 * Story / blog image: wide card with scattered game pieces.
 */
function fableboard_generate_story_art( $title, array $colors, $slug, $eyebrow ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) ) {
		return 0;
	}
	$w   = 1400;
	$h   = 800;
	$img = imagecreatetruecolor( $w, $h );
	$ink = fableboard_hex( $img, '18312d' );
	$bg  = fableboard_hex( $img, $colors[0] );
	$a   = fableboard_hex( $img, $colors[1] );
	$b   = fableboard_hex( $img, $colors[2] );
	$pap = fableboard_hex( $img, 'f8f3e9' );
	imagefill( $img, 0, 0, $bg );

	mt_srand( crc32( $slug ) );
	// Board grid.
	fableboard_rot_poly( $img, array( 620, 120, 1240, 120, 1240, 740, 620, 740 ), 930, 430, -8, $ink );
	fableboard_rot_poly( $img, array( 632, 132, 1228, 132, 1228, 728, 632, 728 ), 930, 430, -8, $pap );
	for ( $i = 0; $i < 6; $i++ ) {
		for ( $j = 0; $j < 6; $j++ ) {
			if ( ( $i + $j ) % 2 ) {
				$x0 = 632 + $i * 99;
				$y0 = 132 + $j * 99;
				fableboard_rot_poly( $img, array( $x0, $y0, $x0 + 99, $y0, $x0 + 99, $y0 + 99, $x0, $y0 + 99 ), 930, 430, -8, ( $i * $j ) % 3 ? $a : $b );
			}
		}
	}
	// Tokens.
	for ( $k = 0; $k < 7; $k++ ) {
		$x = mt_rand( 80, 560 );
		$y = mt_rand( 420, 740 );
		imagefilledellipse( $img, $x, $y, 86, 86, $ink );
		imagefilledellipse( $img, $x, $y, 70, 70, $k % 2 ? $a : $b );
	}
	// A big die in the open corner (the card shows the title, so the art stays text-free).
	fableboard_rot_poly( $img, array( 150, 90, 400, 90, 400, 340, 150, 340 ), 275, 215, 12, $ink );
	fableboard_rot_poly( $img, array( 162, 102, 388, 102, 388, 328, 162, 328 ), 275, 215, 12, $pap );
	$r = deg2rad( 12 );
	foreach ( array( array( -65, -65 ), array( 65, -65 ), array( 0, 0 ), array( -65, 65 ), array( 65, 65 ) ) as $pip ) {
		imagefilledellipse( $img, (int) ( 275 + $pip[0] * cos( $r ) - $pip[1] * sin( $r ) ), (int) ( 215 + $pip[0] * sin( $r ) + $pip[1] * cos( $r ) ), 40, 40, $ink );
	}
	return fableboard_save_art( $img, 'fableboard-story-' . $slug, $title );
}
