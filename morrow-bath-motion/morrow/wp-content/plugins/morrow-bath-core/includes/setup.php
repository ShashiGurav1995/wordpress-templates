<?php
/**
 * Idempotent store setup: morrow_core_setup_store().
 *
 * Creates whatever is missing — categories, starter products with drawn
 * artwork, reviews, pages, journal posts, menus, shop widgets, payments,
 * shipping zones and the WELCOME10 coupon. Existing content is never
 * overwritten, so it is safe to run again from Morrow → Settings.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function morrow_core_setup_store() {
	if ( ! function_exists( 'WC' ) ) {
		return false;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 600 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	morrow_db_install();
	morrow_setup_options();
	$cats     = morrow_setup_categories();
	$products = morrow_setup_products( $cats );
	morrow_setup_reviews( $products );
	$pages = morrow_setup_pages();
	morrow_setup_posts();
	morrow_setup_menus( $pages, $cats );
	morrow_setup_widgets();
	morrow_setup_payments();
	morrow_setup_shipping();
	morrow_setup_coupon();

	foreach ( array( 'sample-page' ) as $slug ) {
		$p = get_page_by_path( $slug );
		if ( $p && 'trash' !== $p->post_status ) {
			wp_trash_post( $p->ID );
		}
	}
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 'trash' !== $hello->post_status ) {
		wp_trash_post( $hello->ID );
	}
	update_option( 'morrow_setup_done', current_time( 'mysql' ) );
	flush_rewrite_rules();
	return true;
}

/* ------------------------------------------------------------- options */

function morrow_setup_options() {
	$opts = array(
		'blogname'                                => 'Morrow Bath',
		'blogdescription'                         => 'Refillable, zero-waste bathroom essentials',
		'timezone_string'                         => 'America/Los_Angeles',
		'date_format'                             => 'F j, Y',
		'time_format'                             => 'g:i a',
		'start_of_week'                           => 1,
		'woocommerce_currency'                    => 'USD',
		'woocommerce_default_country'             => 'US:CA',
		'woocommerce_store_address'               => '418 Alder Street',
		'woocommerce_store_city'                  => 'Berkeley',
		'woocommerce_store_postcode'              => '94710',
		'woocommerce_allowed_countries'           => 'specific',
		'woocommerce_specific_allowed_countries'  => array( 'US', 'CA' ),
		'woocommerce_ship_to_countries'           => '',
		'woocommerce_calc_shipping'               => 'yes',
		'woocommerce_calc_taxes'                  => 'no',
		'woocommerce_weight_unit'                 => 'oz',
		'woocommerce_dimension_unit'              => 'in',
		'woocommerce_coming_soon'                 => 'no',
		'woocommerce_store_pages_only'            => 'yes',
		'woocommerce_enable_guest_checkout'       => 'yes',
		'woocommerce_enable_checkout_login_reminder' => 'yes',
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_enable_myaccount_registration' => 'yes',
		'woocommerce_registration_generate_password' => 'yes',
		'woocommerce_enable_reviews'              => 'yes',
		'woocommerce_review_rating_verification_required' => 'no',
		'woocommerce_enable_review_rating'        => 'yes',
		'woocommerce_enable_coupons'              => 'yes',
		'woocommerce_email_from_name'             => 'Morrow Bath',
		'woocommerce_email_base_color'            => '#18423c',
		'woocommerce_email_background_color'      => '#f8f5ed',
		'woocommerce_email_footer_text'           => 'Morrow Bath · Less plastic. More ritual.',
		'woocommerce_onboarding_profile'          => array( 'skipped' => true ),
		'woocommerce_task_list_hidden'            => 'yes',
		'woocommerce_show_marketplace_suggestions' => 'no',
		'woocommerce_thumbnail_cropping'          => '1:1',
		'blog_public'                             => 0,
		'default_comment_status'                  => 'closed',
	);
	foreach ( $opts as $k => $v ) {
		update_option( $k, $v );
	}
	if ( ! get_option( 'morrow_settings' ) ) {
		update_option( 'morrow_settings', morrow_default_settings() );
	}
	if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
}

/* ---------------------------------------------------------- categories */

function morrow_setup_categories() {
	$defs = array(
		'hair'    => array( 'Hair care', 'Shampoo and conditioner bars, scalp care and the refills that go with them.' ),
		'body'    => array( 'Body care', 'Daily wash, scrub and hand soap in forever bottles made to be refilled.' ),
		'face'    => array( 'Face care', 'Simple, skin-kind cleansers, oils and masks with short ingredient lists.' ),
		'refills' => array( 'Refill sets', 'Concentrated refill pouches, forever bottles and starter sets — the easy way to begin.' ),
	);
	$ids  = array();
	$i    = 0;
	foreach ( $defs as $slug => $d ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			$res  = wp_insert_term( $d[0], 'product_cat', array( 'slug' => $slug, 'description' => $d[1] ) );
			$term = is_wp_error( $res ) ? null : get_term( $res['term_id'], 'product_cat' );
		}
		if ( $term ) {
			$ids[ $slug ] = (int) $term->term_id;
			update_term_meta( $term->term_id, 'order', $i++ );
		}
	}
	return $ids;
}

/* ------------------------------------------------------------- artwork */

function morrow_hex( $img, $hex, $alpha = 0 ) {
	$hex = ltrim( $hex, '#' );
	return imagecolorallocatealpha( $img, hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ), $alpha );
}

/** Opaque blend of two hex colours (avoids alpha build-up where shapes overlap). */
function morrow_mix( $img, $a, $b, $t ) {
	$a = ltrim( $a, '#' );
	$b = ltrim( $b, '#' );
	$c = array();
	for ( $i = 0; $i < 3; $i++ ) {
		$x   = hexdec( substr( $a, $i * 2, 2 ) );
		$y   = hexdec( substr( $b, $i * 2, 2 ) );
		$c[] = (int) round( $x + ( $y - $x ) * $t );
	}
	return imagecolorallocate( $img, $c[0], $c[1], $c[2] );
}

function morrow_rrect( $img, $x1, $y1, $x2, $y2, $r, $color ) {
	list( $x1, $y1, $x2, $y2 ) = array_map( 'intval', array( $x1, $y1, $x2, $y2 ) );
	$r = (int) max( 0, min( $r, ( $x2 - $x1 ) / 2, ( $y2 - $y1 ) / 2 ) );
	imagefilledrectangle( $img, $x1 + $r, $y1, $x2 - $r, $y2, $color );
	imagefilledrectangle( $img, $x1, $y1 + $r, $x2, $y2 - $r, $color );
	if ( $r > 0 ) {
		imagefilledellipse( $img, $x1 + $r, $y1 + $r, $r * 2, $r * 2, $color );
		imagefilledellipse( $img, $x2 - $r, $y1 + $r, $r * 2, $r * 2, $color );
		imagefilledellipse( $img, $x1 + $r, $y2 - $r, $r * 2, $r * 2, $color );
		imagefilledellipse( $img, $x2 - $r, $y2 - $r, $r * 2, $r * 2, $color );
	}
}

/** Rounded rectangle with an ink outline of $t px. */
function morrow_outlined( $img, $x1, $y1, $x2, $y2, $r, $fill, $ink, $t = 6 ) {
	morrow_rrect( $img, $x1 - $t, $y1 - $t, $x2 + $t, $y2 + $t, $r + $t, $ink );
	morrow_rrect( $img, $x1, $y1, $x2, $y2, $r, $fill );
}

function morrow_font( $bold = true, $serif = false ) {
	$dir   = defined( 'MORROW_FONT_DIR' ) ? MORROW_FONT_DIR : 'C:/Windows/Fonts/';
	$names = $serif ? array( 'georgia.ttf', 'DejaVuSerif.ttf' ) : ( $bold ? array( 'arialbd.ttf', 'segoeuib.ttf', 'DejaVuSans-Bold.ttf' ) : array( 'arial.ttf', 'DejaVuSans.ttf' ) );
	foreach ( $names as $n ) {
		foreach ( array( $dir, '/usr/share/fonts/truetype/dejavu/' ) as $d ) {
			if ( is_readable( $d . $n ) ) {
				return $d . $n;
			}
		}
	}
	return '';
}

/** Centered multi-line text inside a box. */
function morrow_text_center( $img, $text, $cx, $cy, $size, $color, $font, $line = 1.25, $angle = 0 ) {
	$lines = explode( "\n", $text );
	$h     = $size * $line;
	$y0    = $cy - ( count( $lines ) - 1 ) * $h / 2;
	foreach ( $lines as $i => $l ) {
		if ( $font && function_exists( 'imagettftext' ) ) {
			$box = imagettfbbox( $size, 0, $font, $l );
			$w   = $box[2] - $box[0];
			imagettftext( $img, $size, $angle, (int) ( $cx - $w / 2 ), (int) ( $y0 + $i * $h + $size / 2 ), $color, $font, $l );
		} else {
			imagestring( $img, 5, (int) ( $cx - strlen( $l ) * 4.5 ), (int) ( $y0 + $i * $h - 7 ), $l, $color );
		}
	}
}

/** Tile-wall background + halo, shared by product and journal art. */
function morrow_art_canvas( $w, $h, $bg, $halo ) {
	$img = imagecreatetruecolor( $w, $h );
	imagealphablending( $img, true );
	imagefilledrectangle( $img, 0, 0, $w, $h, morrow_hex( $img, $bg ) );
	$grid = morrow_hex( $img, '18423c', 116 );
	for ( $x = 0; $x < $w; $x += 100 ) {
		imagefilledrectangle( $img, $x, 0, $x + 1, $h, $grid );
	}
	for ( $y = 0; $y < $h; $y += 100 ) {
		imagefilledrectangle( $img, 0, $y, $w, $y + 1, $grid );
	}
	if ( $halo ) {
		imagefilledellipse( $img, (int) ( $w * 0.72 ), (int) ( $h * 0.24 ), (int) ( min( $w, $h ) * 0.34 ), (int) ( min( $w, $h ) * 0.34 ), morrow_hex( $img, $halo ) );
	}
	return $img;
}

/**
 * Draw a product: $a = [shape, bg, body, label_bg, label, halo, cap].
 * Shapes: pump, bottle, dropper, bar, jar, pouch, set.
 */
function morrow_draw_product( $a ) {
	$W    = 900;
	$img  = morrow_art_canvas( $W, $W, $a['bg'], isset( $a['halo'] ) ? $a['halo'] : 'f3ce96' );
	$ink  = morrow_hex( $img, '18423c' );
	$shad = morrow_mix( $img, $a['bg'], '18423c', 0.16 );
	$body = morrow_hex( $img, $a['body'] );
	$lab  = morrow_hex( $img, $a['label_bg'] );
	$cap  = morrow_hex( $img, isset( $a['cap'] ) ? $a['cap'] : 'e7d4b8' );
	$font = morrow_font( true );
	$floor = morrow_mix( $img, $a['bg'], '18423c', 0.1 );
	imagefilledellipse( $img, 450, 770, 620, 70, $floor );

	$draw_bottle = function ( $x1, $y1, $x2, $y2, $r, $neck_w, $neck_h, $pump ) use ( $img, $ink, $shad, $body, $cap ) {
		morrow_rrect( $img, $x1 + 26, $y1 + 30, $x2 + 26, $y2 + 30, $r, $shad );
		$cx = (int) ( ( $x1 + $x2 ) / 2 );
		morrow_outlined( $img, $cx - $neck_w / 2, $y1 - $neck_h, $cx + $neck_w / 2, $y1 + 20, 10, $cap, $ink );
		if ( $pump ) {
			morrow_outlined( $img, $cx - 14, $y1 - $neck_h - 70, $cx + 14, $y1 - $neck_h, 4, $cap, $ink, 5 );
			morrow_outlined( $img, $cx - 14, $y1 - $neck_h - 92, $cx + 92, $y1 - $neck_h - 62, 8, $cap, $ink, 5 );
		}
		morrow_outlined( $img, $x1, $y1, $x2, $y2, $r, $body, $ink );
	};

	switch ( $a['shape'] ) {
		case 'bar':
			morrow_rrect( $img, 215, 425, 715, 715, 70, $shad );
			morrow_outlined( $img, 190, 395, 690, 685, 70, $body, $ink );
			morrow_rrect( $img, 250, 470, 630, 610, 26, $lab );
			morrow_text_center( $img, $a['label'], 440, 540, 34, $ink, $font );
			break;
		case 'jar':
			morrow_rrect( $img, 256, 420, 680, 730, 40, $shad );
			morrow_outlined( $img, 230, 300, 650, 380, 18, $cap, $ink );
			morrow_outlined( $img, 220, 390, 660, 700, 40, $body, $ink );
			morrow_rrect( $img, 260, 470, 620, 610, 6, $lab );
			morrow_text_center( $img, $a['label'], 440, 540, 32, $ink, $font );
			break;
		case 'pouch':
			$pts = array( 300, 250, 600, 250, 660, 720, 240, 720 );
			$sh  = array( 326, 280, 626, 280, 686, 750, 266, 750 );
			imagefilledpolygon( $img, $sh, $shad );
			$out = array( 294, 244, 606, 244, 667, 726, 233, 726 );
			imagefilledpolygon( $img, $out, $ink );
			imagefilledpolygon( $img, $pts, $body );
			morrow_outlined( $img, 410, 170, 490, 250, 10, $cap, $ink );
			morrow_rrect( $img, 300, 420, 600, 580, 6, $lab );
			morrow_text_center( $img, $a['label'], 450, 500, 32, $ink, $font );
			imagefilledrectangle( $img, 300, 300, 600, 306, morrow_hex( $img, '18423c', 90 ) );
			break;
		case 'dropper':
			$draw_bottle( 350, 380, 550, 720, 30, 90, 60, false );
			morrow_outlined( $img, 420, 220, 480, 320, 24, morrow_hex( $img, '2c684f' ), $ink, 5 );
			morrow_rrect( $img, 372, 480, 528, 620, 4, $lab );
			morrow_text_center( $img, $a['label'], 450, 550, 26, $ink, $font );
			break;
		case 'set':
			// Bottle on the left, pouch on the right.
			$draw_bottle( 190, 330, 400, 720, 36, 90, 70, true );
			morrow_rrect( $img, 215, 470, 375, 600, 4, $lab );
			morrow_text_center( $img, "BODY\nWASH", 295, 535, 26, $ink, $font );
			$out = array( 474, 354, 726, 354, 772, 726, 428, 726 );
			imagefilledpolygon( $img, $out, $ink );
			imagefilledpolygon( $img, array( 480, 360, 720, 360, 765, 720, 435, 720 ), morrow_hex( $img, 'd9c58e' ) );
			morrow_outlined( $img, 570, 290, 630, 354, 8, $cap, $ink );
			morrow_rrect( $img, 482, 480, 718, 600, 4, morrow_hex( $img, 'f9f1da' ) );
			morrow_text_center( $img, "REFILL\n32 OZ", 600, 540, 26, $ink, $font );
			break;
		case 'pump':
		case 'bottle':
		default:
			$pump = 'pump' === $a['shape'];
			$draw_bottle( 320, $pump ? 330 : 300, 580, 720, $pump ? 46 : 40, 110, $pump ? 70 : 90, $pump );
			morrow_rrect( $img, 350, 450, 550, 610, 4, $lab );
			morrow_text_center( $img, $a['label'], 450, 530, 32, $ink, $font );
			break;
	}

	if ( 'set' === $a['shape'] ) {
		return $img;
	}
	// Leaf sprig in the corner for a bit of life.
	$leaf = morrow_hex( $img, '4b8a69' );
	imagefilledrectangle( $img, 760, 520, 766, 760, morrow_hex( $img, '3d745e' ) );
	imagefilledellipse( $img, 735, 580, 46, 120, $leaf );
	imagefilledellipse( $img, 795, 540, 46, 120, morrow_hex( $img, '2c684f' ) );
	imagefilledellipse( $img, 730, 470, 40, 100, $leaf );
	return $img;
}

/** Journal artwork: a calm still life with a headline word. */
function morrow_draw_journal( $bg, $halo, $word, $shape ) {
	$img  = morrow_art_canvas( 1200, 750, $bg, $halo );
	$ink  = morrow_hex( $img, '18423c' );
	$font = morrow_font( false, true );
	imagefilledellipse( $img, 600, 860, 1700, 420, morrow_hex( $img, 'ffffff', 90 ) );
	if ( 'bottles' === $shape ) {
		morrow_outlined( $img, 330, 300, 470, 600, 30, morrow_hex( $img, 'f9f1da' ), $ink );
		morrow_outlined( $img, 370, 230, 430, 300, 8, morrow_hex( $img, 'e7d4b8' ), $ink );
		morrow_outlined( $img, 520, 380, 640, 600, 50, morrow_hex( $img, 'f5c795' ), $ink );
		morrow_outlined( $img, 555, 320, 605, 380, 8, morrow_hex( $img, 'e7d4b8' ), $ink );
	} elseif ( 'bars' === $shape ) {
		morrow_outlined( $img, 300, 470, 560, 600, 46, morrow_hex( $img, 'a8c8a0' ), $ink );
		morrow_outlined( $img, 340, 360, 600, 470, 46, morrow_hex( $img, 'f6efe1' ), $ink );
		imagefilledellipse( $img, 760, 560, 160, 70, morrow_hex( $img, 'bfdadd' ) );
	} else {
		imagefilledpolygon( $img, array( 344, 284, 576, 284, 626, 606, 294, 606 ), $ink );
		imagefilledpolygon( $img, array( 350, 290, 570, 290, 619, 600, 301, 600 ), morrow_hex( $img, 'd9c58e' ) );
		imagefilledpolygon( $img, array( 604, 324, 806, 324, 846, 606, 564, 606 ), $ink );
		imagefilledpolygon( $img, array( 610, 330, 800, 330, 839, 600, 571, 600 ), morrow_hex( $img, 'f9f1da' ) );
	}
	morrow_text_center( $img, $word, 900, 200, 54, $ink, $font );
	return $img;
}

/** Save a GD image to the media library once (keyed by $key). */
function morrow_attach_image( $img, $key, $title, $parent = 0 ) {
	$existing = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => '_morrow_art',
			'meta_value'  => $key,
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( $existing ) {
		imagedestroy( $img );
		return (int) $existing[0];
	}
	ob_start();
	imagejpeg( $img, null, 88 );
	$bytes = ob_get_clean();
	imagedestroy( $img );
	$up = wp_upload_bits( 'morrow-' . sanitize_title( $key ) . '.jpg', null, $bytes );
	if ( ! empty( $up['error'] ) ) {
		return 0;
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$up['file'],
		$parent
	);
	if ( $id && ! is_wp_error( $id ) ) {
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
		update_post_meta( $id, '_wp_attachment_image_alt', $title );
		update_post_meta( $id, '_morrow_art', $key );
		return (int) $id;
	}
	return 0;
}

/* ------------------------------------------------------------ products */

function morrow_setup_product_defs() {
	return array(
		'MB-BODY-01' => array( 'Everyday Body Wash', 'body', 18, null, 160, 'Warm citrus', '16 oz forever bottle', array( 'shape' => 'pump', 'bg' => 'f1dda2', 'body' => 'f9f1da', 'label_bg' => 'd6e994', 'label' => "BODY\nWASH" ),
			'A gentle, low-foam daily wash with bright sweet orange and bergamot. It comes in a weighty forever bottle with a steel pump, so every refill after this one is just a pouch.',
			'Aqua, coco-glucoside, glycerin, decyl glucoside, sweet orange peel oil, bergamot oil (bergapten-free), sodium chloride, citric acid.',
			'Pump onto a wet cloth or hands, lather and rinse. When it runs low, top up with the Body Wash Refill Pouch.', 'MB-REFILL-01' ),
		'MB-REFILL-03' => array( 'Starter Refill Set', 'refills', 56, 48, 150, 'Warm citrus', 'Forever bottle + 32 oz refill', array( 'shape' => 'set', 'bg' => 'eaf0e2', 'body' => 'f9f1da', 'label_bg' => 'd6e994', 'label' => '', 'halo' => 'd2e59e' ),
			'Everything you need to make the switch: our Everyday Body Wash in its forever bottle plus a 32 oz refill pouch — about four months of showers for most people.',
			'See the Everyday Body Wash for the full ingredient list.',
			'Use the bottle as normal. When it’s empty, snip the pouch spout, pour, and send the empty pouch back to us for store credit.', 'MB-REFILL-01' ),
		'MB-HAIR-01' => array( 'Quiet Morning Shampoo Bar', 'hair', 14, null, 140, 'Oat + cedar', '3.8 oz bar', array( 'shape' => 'bar', 'bg' => 'c7ddc1', 'body' => 'a8c8a0', 'label_bg' => 'f7efdc', 'label' => "SHAMPOO\nBAR" ),
			'A soap-free shampoo bar that lathers fast and rinses clean, even in hard water. One bar replaces roughly two to three bottles of liquid shampoo.',
			'Sodium cocoyl isethionate, cetearyl alcohol, colloidal oat flour, glycerin, cedarwood oil, panthenol, lactic acid.',
			'Wet hair, glide the bar over your scalp four or five times, then work into a lather. Let it dry between uses on a draining dish.', '' ),
		'MB-BODY-02' => array( 'Countertop Hand Soap', 'body', 16, null, 120, 'Fig leaf + salt', '16 oz forever bottle', array( 'shape' => 'pump', 'bg' => 'f4ccb6', 'body' => 'f6e3c0', 'label_bg' => 'e9a87d', 'label' => "HAND\nSOAP" ),
			'A soft, green fig-leaf hand wash that won’t leave hands tight. The glass-look bottle is made to live by the sink for years.',
			'Aqua, potassium olivate, glycerin, coco-glucoside, fig leaf fragrance (phthalate-free), sea salt, aloe leaf juice.',
			'Pump, lather for twenty seconds, rinse. Refill with the Hand Soap Refill Pouch.', 'MB-REFILL-02' ),
		'MB-REFILL-01' => array( 'Body Wash Refill Pouch', 'refills', 26, null, 110, 'Warm citrus', '32 oz · two refills', array( 'shape' => 'pouch', 'bg' => 'f1dda5', 'body' => 'd9c58e', 'label_bg' => 'f9f1da', 'label' => "BODY WASH\nREFILL" ),
			'Two full top-ups of Everyday Body Wash in one flat, light pouch — about 80% less packaging by weight than buying two new bottles.',
			'Same formula as the Everyday Body Wash.',
			'Snip the spout, pour into your forever bottle, then rinse the pouch and send it back with your next empties return.', '' ),
		'MB-REFILL-02' => array( 'Hand Soap Refill Pouch', 'refills', 22, null, 90, 'Fig leaf + salt', '32 oz · two refills', array( 'shape' => 'pouch', 'bg' => 'f4ccb6', 'body' => 'efbf90', 'label_bg' => 'f6e3c0', 'label' => "HAND SOAP\nREFILL" ),
			'Two refills of Countertop Hand Soap in a returnable pouch.',
			'Same formula as the Countertop Hand Soap.',
			'Snip, pour, rinse the pouch and send it back to us for credit.', '' ),
		'MB-FACE-01' => array( 'Soft Light Face Oil', 'face', 28, null, 80, 'Jojoba + blue tansy', '1 oz glass dropper', array( 'shape' => 'dropper', 'bg' => 'c9e0e1', 'body' => '9dc5c6', 'label_bg' => 'faecd2', 'label' => "FACE\nOIL" ),
			'A light, fast-absorbing oil for morning and night. Calming blue tansy gives it a soft sea-glass colour.',
			'Simmondsia chinensis (jojoba) seed oil, squalane (olive-derived), rosehip seed oil, blue tansy oil, tocopherol.',
			'Warm three drops between your palms and press into damp skin.', '' ),
		'MB-FACE-02' => array( 'Gentle Cleansing Balm', 'face', 24, null, 70, 'Calendula + oat', '3 oz aluminium tin', array( 'shape' => 'jar', 'bg' => 'd9e9c6', 'body' => 'f8f1df', 'label_bg' => 'd2e59e', 'label' => "CLEANSING\nBALM", 'cap' => 'c9cfc4' ),
			'A melting balm that lifts sunscreen and makeup, then rinses milky. Comes in a recyclable aluminium tin — or send it back to us.',
			'Caprylic/capric triglyceride, sunflower seed oil, polyglyceryl-4 oleate, calendula extract, oat kernel oil, shea butter, tocopherol.',
			'Massage a small scoop onto dry skin, add water to emulsify, rinse or wipe with a warm cloth.', '' ),
		'MB-HAIR-02' => array( 'Soft Rinse Conditioner Bar', 'hair', 15, null, 95, 'Pear + shea', '2.6 oz bar', array( 'shape' => 'bar', 'bg' => 'dfe9cf', 'body' => 'd2e59e', 'label_bg' => 'f9f1da', 'label' => "CONDITIONER\nBAR" ),
			'A creamy conditioner bar that detangles without weighing hair down. Pairs with the Quiet Morning Shampoo Bar.',
			'Behentrimonium methosulfate, cetyl alcohol, shea butter, glycerin, pear fragrance (phthalate-free), panthenol.',
			'Glide over wet lengths, leave for a minute, rinse. Store dry.', '' ),
		'MB-BODY-03' => array( 'Salt & Oat Body Scrub', 'body', 21, null, 60, 'Sea salt + oat milk', '8 oz glass jar', array( 'shape' => 'jar', 'bg' => 'e9dcc4', 'body' => 'efbf90', 'label_bg' => 'f9ebd1', 'label' => "BODY\nSCRUB" ),
			'Fine sea salt in a soft oat-milk base for a weekly polish. The glass jar is ours to take back, too.',
			'Sea salt, sunflower seed oil, colloidal oat, shea butter, polysorbate 20, vanilla extract.',
			'Massage onto damp skin in the shower, then rinse. Keep water out of the jar.', '' ),
		'MB-REFILL-04' => array( 'Forever Amber Glass Bottle', 'refills', 12, null, 50, 'Glass + steel pump', '16 oz', array( 'shape' => 'pump', 'bg' => 'eaf0e2', 'body' => 'c98a4b', 'label_bg' => 'f9f1da', 'label' => "FOREVER\nBOTTLE", 'cap' => 'c9cfc4', 'halo' => 'f3ce96' ),
			'A heavy amber glass bottle with a stainless pump. Fill it with any of our refills and keep it for years.',
			'Amber soda-lime glass, stainless steel pump.',
			'Wash in warm soapy water between refills and let it dry fully.', '' ),
		'MB-HAIR-03' => array( 'Rosemary Scalp Tonic', 'hair', 22, null, 40, 'Rosemary + mint', '1.7 oz dropper', array( 'shape' => 'dropper', 'bg' => 'bfdadd', 'body' => '93c8c0', 'label_bg' => 'e2f0e4', 'label' => "SCALP\nTONIC" ),
			'A cooling leave-in tonic for a calmer, less itchy scalp between washes.',
			'Aqua, rosemary leaf water, propanediol, peppermint oil, niacinamide, panthenol.',
			'Part hair and apply a few drops directly to the scalp; massage in. No need to rinse.', '' ),
		'MB-FACE-03' => array( 'Rose Clay Mask', 'face', 19, null, 30, 'Rose clay + aloe', '2 oz glass jar', array( 'shape' => 'jar', 'bg' => 'f4d0b8', 'body' => 'e9a87d', 'label_bg' => 'f9f1da', 'label' => "CLAY\nMASK" ),
			'A soft pink clay mask that clarifies without that tight, over-dried feeling.',
			'Kaolin, rose clay, aloe leaf juice, glycerin, rosewater, xanthan gum.',
			'Smooth a thin layer onto clean skin, leave for 10 minutes, rinse with warm water.', '' ),
	);
}

function morrow_setup_products( $cats ) {
	$ids  = array();
	$defs = morrow_setup_product_defs();
	foreach ( $defs as $sku => $d ) {
		list( $name, $cat, $regular, $sale, $sales, $notes, $size, $art, $desc, $ingredients, $how ) = $d;
		$id = wc_get_product_id_by_sku( $sku );
		if ( ! $id ) {
			$p = new WC_Product_Simple();
			$p->set_name( $name );
			$p->set_sku( $sku );
			$p->set_status( 'publish' );
			$p->set_catalog_visibility( 'visible' );
			$p->set_regular_price( (string) $regular );
			if ( $sale ) {
				$p->set_sale_price( (string) $sale );
			}
			$p->set_description( '<p>' . $desc . '</p><p><em>Example product for this demo store — details are illustrative.</em></p>' );
			$p->set_short_description( '<p>' . wp_trim_words( $desc, 22 ) . '</p>' );
			$p->set_manage_stock( true );
			$p->set_stock_quantity( 40 );
			$p->set_reviews_allowed( true );
			$p->set_weight( (string) max( 3, (int) $size ) );
			if ( isset( $cats[ $cat ] ) ) {
				$p->set_category_ids( array( $cats[ $cat ] ) );
			}
			$id = $p->save();
		}
		$p = wc_get_product( $id );
		if ( ! $p->get_image_id() ) {
			$img_id = morrow_attach_image( morrow_draw_product( $art ), 'product-' . strtolower( $sku ), $name, $id );
			if ( $img_id ) {
				$p->set_image_id( $img_id );
			}
		}
		foreach ( array(
			'_morrow_size'        => $size,
			'_morrow_notes'       => $notes,
			'_morrow_ingredients' => $ingredients,
			'_morrow_how'         => $how,
		) as $k => $v ) {
			if ( '' === (string) $p->get_meta( $k ) ) {
				$p->update_meta_data( $k, $v );
			}
		}
		if ( ! $p->get_total_sales() ) {
			$p->set_total_sales( $sales );
		}
		$p->save();
		$ids[ $sku ] = $id;
	}
	// Link products to their refills once every SKU exists.
	foreach ( $defs as $sku => $d ) {
		$refill = isset( $d[11] ) ? $d[11] : '';
		if ( $refill && isset( $ids[ $refill ] ) ) {
			$p = wc_get_product( $ids[ $sku ] );
			if ( ! $p->get_meta( '_morrow_refill_id' ) ) {
				$p->update_meta_data( '_morrow_refill_id', $ids[ $refill ] );
				$p->save();
			}
		}
	}
	// Cross-sells: bottle ↔ refill.
	if ( isset( $ids['MB-BODY-01'], $ids['MB-REFILL-01'] ) ) {
		$p = wc_get_product( $ids['MB-BODY-01'] );
		if ( ! $p->get_cross_sell_ids() ) {
			$p->set_cross_sell_ids( array( $ids['MB-REFILL-01'] ) );
			$p->set_upsell_ids( array( $ids['MB-REFILL-03'] ) );
			$p->save();
		}
	}
	return $ids;
}

/* ------------------------------------------------------------- reviews */

function morrow_setup_reviews( $ids ) {
	$reviews = array(
		'MB-BODY-01'   => array( array( 'Priya N.', 5, 'Smells like a clementine without being sweet, and the pump bottle actually looks nice on our shelf. Two refills in and still happy.' ), array( 'Marcus L.', 4, 'Low foam took a day to get used to, but my skin is less itchy than with the supermarket stuff.' ) ),
		'MB-REFILL-03' => array( array( 'Hannah B.', 5, 'Easiest swap I’ve made. The pouch lasted far longer than I expected and sending it back was simple.' ), array( 'Jo W.', 5, 'Bought one for my sister and one for me. Great value for the bottle alone.' ) ),
		'MB-HAIR-01'   => array( array( 'Sam R.', 5, 'We have very hard water and this is the first bar that hasn’t left my hair waxy. One bar lasted me ten weeks.' ), array( 'Elena C.', 4, 'Lovely cedar scent. Keep it dry between uses and it lasts ages.' ) ),
		'MB-BODY-02'   => array( array( 'Tom A.', 5, 'Guests always ask what the hand soap is. Fig leaf is so fresh.' ) ),
		'MB-FACE-01'   => array( array( 'Aisha K.', 5, 'Sinks in quickly, no greasy shine. The blue colour is gorgeous.' ) ),
		'MB-FACE-02'   => array( array( 'Lena P.', 4, 'Takes off mineral sunscreen properly. The tin is handy for travel.' ) ),
		'MB-REFILL-01' => array( array( 'Chris D.', 5, 'Pours cleanly without a funnel. Love that the empty pouch goes back.' ) ),
	);
	foreach ( $reviews as $sku => $list ) {
		if ( empty( $ids[ $sku ] ) ) {
			continue;
		}
		$pid = $ids[ $sku ];
		if ( get_comments( array( 'post_id' => $pid, 'type' => 'review', 'count' => true ) ) ) {
			continue;
		}
		foreach ( $list as $i => $r ) {
			$cid = wp_insert_comment(
				array(
					'comment_post_ID'      => $pid,
					'comment_author'       => $r[0],
					'comment_author_email' => sanitize_title( $r[0] ) . '@example.com',
					'comment_content'      => $r[2],
					'comment_type'         => 'review',
					'comment_approved'     => 1,
					'comment_date'         => gmdate( 'Y-m-d H:i:s', strtotime( '-' . ( 3 + $i * 9 + strlen( $sku ) ) . ' days' ) ),
				)
			);
			if ( $cid ) {
				update_comment_meta( $cid, 'rating', $r[1] );
				update_comment_meta( $cid, 'verified', 1 );
			}
		}
		if ( class_exists( 'WC_Comments' ) ) {
			WC_Comments::clear_transients( $pid );
		}
	}
}

/* --------------------------------------------------------------- pages */

function morrow_upsert_page( $slug, $title, $content, $template = '', $existing_id = 0 ) {
	$page = $existing_id ? get_post( $existing_id ) : get_page_by_path( $slug );
	if ( $page && 'trash' !== $page->post_status ) {
		$update = array( 'ID' => $page->ID );
		if ( 'publish' !== $page->post_status ) {
			$update['post_status'] = 'publish';
		}
		if ( '' === trim( $page->post_content ) || false !== strpos( $page->post_content, 'wp:woocommerce/' ) && in_array( $slug, array( 'cart', 'checkout' ), true ) ) {
			$update['post_content'] = $content;
		}
		if ( count( $update ) > 1 ) {
			wp_update_post( $update );
		}
		$id = $page->ID;
	} else {
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_content' => $content,
			)
		);
	}
	if ( $template && $id ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return (int) $id;
}

function morrow_setup_pages() {
	$p = array();

	$p['home']    = morrow_upsert_page( 'home', 'Home', '<!-- The home page layout comes from the theme (front-page.php). -->' );
	$p['journal'] = morrow_upsert_page( 'journal', 'Journal', '' );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $p['home'] );
	update_option( 'page_for_posts', $p['journal'] );

	$p['consult'] = morrow_upsert_page( 'refill-consultation', 'Refill consultation', '[morrow_consultation]', 'page-refill-consultation.php' );

	$p['contact'] = morrow_upsert_page(
		'contact',
		'Contact us',
		"<p>Questions about an order, an ingredient, or how to start refilling? Send us a note — a real person in our Berkeley studio replies within one working day (Tuesday to Saturday).</p>\n<p><strong>Studio:</strong> 418 Alder Street, Berkeley, CA 94710 · open for drop-offs Tue–Sat, 10am–5pm.</p>\n[morrow_contact]"
	);

	$p['empties'] = morrow_upsert_page(
		'return-your-empties',
		'Return your empties',
		"<p class=\"mb-lede\">Every pouch, pump and tin you send back is cleaned and refilled or properly recycled — and you get store credit for each one.</p>\n<ol class=\"mb-steps\"><li><b>Collect</b> Rinse your empties and let them dry. Pack pouches flat.</li><li><b>Request</b> Fill in the form below. We email a free mail-back label, or bring them to the studio.</li><li><b>Earn credit</b> When they arrive, we email a single-use code worth \$1 for every empty.</li></ol>\n[morrow_pouch_return]"
	);

	$p['track'] = morrow_upsert_page( 'track-order', 'Track your order', "<p>Enter your order number and the email you used at checkout to see where your parcel is.</p>\n[woocommerce_order_tracking]" );

	$shipping_text = "<h2>Shipping</h2>\n<ul><li>Free standard shipping on US orders over \$50.</li><li>US flat rate \$5.95 under \$50 (3–5 working days). Canada flat rate \$14.95 (6–10 working days).</li><li>Local pickup from our Berkeley studio is free — we’ll email you when your order is ready.</li><li>Orders placed before 1pm Pacific (Tue–Sat) leave the studio the same day.</li></ul>\n<h2>Returns</h2>\n<p>Unopened products can be returned within 30 days for a full refund. If something isn’t right with an opened product, contact us within 30 days and we’ll replace it or refund you — no need to send it back.</p>\n<h2>Empties</h2>\n<p>Used pouches, pumps and tins are always welcome back for store credit — see <a href=\"" . esc_url( home_url( '/return-your-empties/' ) ) . "\">Return your empties</a>.</p>";
	$refund_id      = (int) get_option( 'woocommerce_refund_returns_page_id' );
	$refund         = $refund_id ? get_post( $refund_id ) : null;
	if ( $refund && 'trash' !== $refund->post_status && 'shipping-returns' !== $refund->post_name ) {
		wp_update_post(
			array(
				'ID'           => $refund_id,
				'post_title'   => 'Shipping & returns',
				'post_name'    => 'shipping-returns',
				'post_content' => $shipping_text,
				'post_status'  => 'publish',
			)
		);
		$p['shipping'] = $refund_id;
	} else {
		$p['shipping'] = morrow_upsert_page( 'shipping-returns', 'Shipping & returns', $shipping_text );
		update_option( 'woocommerce_refund_returns_page_id', $p['shipping'] );
	}

	$p['terms'] = morrow_upsert_page(
		'terms',
		'Terms and conditions',
		"<p>These terms apply to purchases from Morrow Bath (the “shop”). By placing an order you agree to them.</p>\n<h2>Orders and prices</h2><p>All prices are in US dollars. We confirm your order by email; a contract is formed when we dispatch it. If an item is out of stock after you order, we’ll refund it in full.</p>\n<h2>Payment</h2><p>We accept bank transfer and cash on local pickup. Orders paid by bank transfer are held for 5 days awaiting payment.</p>\n<h2>Delivery and returns</h2><p>See <a href=\"" . esc_url( home_url( '/shipping-returns/' ) ) . "\">Shipping &amp; returns</a>.</p>\n<h2>Consultations</h2><p>Refill consultations can be cancelled from your account or by emailing us up to the start time. Paid sessions cancelled more than 24 hours ahead are refunded in full.</p>\n<h2>Store credit</h2><p>Credit codes from empties returns are single use, tied to your email, and expire after 12 months. They have no cash value.</p>\n<h2>Contact</h2><p>Morrow Bath, 418 Alder Street, Berkeley, CA 94710 · <a href=\"" . esc_url( home_url( '/contact/' ) ) . "\">contact form</a>.</p>"
	);
	update_option( 'woocommerce_terms_page_id', $p['terms'] );

	$privacy_id = (int) get_option( 'wp_page_for_privacy_policy' );
	$privacy    = "<p>Morrow Bath collects only what we need to run the shop.</p>\n<h2>What we collect</h2><ul><li><strong>Orders:</strong> name, addresses, email, phone and what you bought, to fulfil and support your order.</li><li><strong>Consultations and empties returns:</strong> the details you give in those forms, stored in our own database so we can follow up.</li><li><strong>Contact messages:</strong> your message and email; we store a one-way hash of your IP address to block spam.</li><li><strong>Newsletter:</strong> your email, only if you opt in. Every email has a one-click unsubscribe link.</li></ul>\n<h2>Who sees it</h2><p>Our small team, and the payment and delivery providers needed to complete your order. We never sell your data.</p>\n<h2>How long we keep it</h2><p>Order records for 7 years (tax law). Messages and consultation notes for 2 years. You can ask us to see, correct or delete your data at any time via the <a href=\"" . esc_url( home_url( '/contact/' ) ) . "\">contact form</a>.</p>\n<h2>Cookies</h2><p>We use the cookies WooCommerce needs for the cart and your account. No advertising trackers.</p>";
	if ( $privacy_id && get_post( $privacy_id ) && 'trash' !== get_post_status( $privacy_id ) ) {
		$post = get_post( $privacy_id );
		wp_update_post(
			array(
				'ID'           => $privacy_id,
				'post_status'  => 'publish',
				'post_name'    => 'privacy-policy',
				'post_content' => ( 'publish' === $post->post_status && '' !== trim( $post->post_content ) && false === strpos( $post->post_content, 'Suggested text' ) ) ? $post->post_content : $privacy,
			)
		);
		$p['privacy'] = $privacy_id;
	} else {
		$p['privacy'] = morrow_upsert_page( 'privacy-policy', 'Privacy policy', $privacy );
		update_option( 'wp_page_for_privacy_policy', $p['privacy'] );
	}

	// WooCommerce pages: classic shortcodes, because the theme styles the classic cart/checkout markup.
	$p['shop']      = (int) wc_get_page_id( 'shop' );
	$p['cart']      = morrow_upsert_page( 'cart', 'Cart', '<!-- wp:shortcode -->[woocommerce_cart]<!-- /wp:shortcode -->', '', max( 0, (int) wc_get_page_id( 'cart' ) ) );
	$p['checkout']  = morrow_upsert_page( 'checkout', 'Checkout', '<!-- wp:shortcode -->[woocommerce_checkout]<!-- /wp:shortcode -->', '', max( 0, (int) wc_get_page_id( 'checkout' ) ) );
	$p['myaccount'] = (int) wc_get_page_id( 'myaccount' );
	update_option( 'woocommerce_cart_page_id', $p['cart'] );
	update_option( 'woocommerce_checkout_page_id', $p['checkout'] );
	return $p;
}

/* --------------------------------------------------------------- posts */

function morrow_setup_posts() {
	$cat = get_term_by( 'slug', 'refill-notes', 'category' );
	if ( ! $cat ) {
		$res = wp_insert_term( 'Refill notes', 'category', array( 'slug' => 'refill-notes' ) );
		$cat = is_wp_error( $res ) ? null : get_term( $res['term_id'], 'category' );
	}
	$posts = array(
		'start-a-refill-routine' => array(
			'How to start a refill routine without throwing anything away',
			'-20 days',
			array( 'f1dda2', 'f3ce96', 'begin', 'bottles' ),
			"<p>The greenest bottle in your bathroom is the one you already own. So the first rule of switching to refills is: <strong>don’t bin anything</strong>. Finish what you have, then replace one product at a time.</p>\n<h2>1. Make a shelf list</h2><p>Write down everything you use in a normal week. Most people find four or five things do all the work — body wash, shampoo, hand soap, a cleanser and maybe a moisturiser.</p>\n<h2>2. Swap the fastest-emptying product first</h2><p>Hand soap and body wash run out quickest, so a forever bottle and a refill pouch pay off soonest there.</p>\n<h2>3. Reuse the old bottles</h2><p>A rinsed pump bottle makes a fine refill vessel. Pour a Morrow refill straight in.</p>\n<h2>4. Send the empties back</h2><p>When a pouch is empty, rinse it, flatten it and add it to your next <a href=\"/return-your-empties/\">empties return</a> — every one earns credit.</p>",
		),
		'shampoo-bars-hard-water' => array(
			'Shampoo bars and hard water: what actually helps',
			'-11 days',
			array( 'c7ddc1', 'd2e59e', 'rinse', 'bars' ),
			"<p>If you’ve tried a shampoo bar and ended up with waxy, straw-like hair, the bar probably wasn’t the problem — the water was. Traditional soap bars react with the minerals in hard water and leave a film.</p>\n<h2>Choose a soap-free bar</h2><p>Bars made with gentle surfactants (like sodium cocoyl isethionate) rinse clean in any water. Our Quiet Morning bar is one of them.</p>\n<h2>Lather in your hands first</h2><p>A few strokes on the scalp, then work the lather through with your fingers. Rubbing the bar along the lengths can leave residue.</p>\n<h2>Finish with something acidic</h2><p>A conditioner bar or a splash of diluted apple cider vinegar closes the cuticle and cuts mineral build-up.</p>\n<h2>Keep it dry</h2><p>A draining dish doubles the life of a bar. A soggy bar is a short-lived bar.</p>",
		),
		'where-empties-go' => array(
			'Where your empties go after you send them back',
			'-3 days',
			array( 'f4ccb6', 'bfdadd', 'return', 'pouches' ),
			"<p>We get asked this a lot, so here is the honest version.</p>\n<h2>Pouches</h2><p>Returned pouches are washed, inspected and — if they pass — refilled for our studio refill bar. Pouches that can’t be reused go to a specialist flexible-plastics recycler, because kerbside recycling won’t take them.</p>\n<h2>Pumps and caps</h2><p>Steel-spring pumps are cleaned and reused on forever bottles. Damaged pumps are separated into metal and plastic and recycled.</p>\n<h2>Tins and jars</h2><p>Aluminium tins and glass jars are sterilised and reused for studio refills, or recycled locally.</p>\n<h2>Why credit?</h2><p>Because a loop only works if people close it. Every empty you return earns store credit — <a href=\"/return-your-empties/\">start a return</a>.</p>",
		),
	);
	foreach ( $posts as $slug => $d ) {
		$existing = get_page_by_path( $slug, OBJECT, 'post' );
		if ( $existing ) {
			$id = $existing->ID;
		} else {
			$id = wp_insert_post(
				array(
					'post_type'     => 'post',
					'post_status'   => 'publish',
					'post_name'     => $slug,
					'post_title'    => $d[0],
					'post_content'  => $d[3],
					'post_excerpt'  => wp_trim_words( wp_strip_all_tags( $d[3] ), 26 ),
					'post_date'     => gmdate( 'Y-m-d H:i:s', strtotime( $d[1] ) ),
					'post_category' => $cat ? array( $cat->term_id ) : array(),
				)
			);
		}
		if ( $id && ! has_post_thumbnail( $id ) ) {
			$img = morrow_attach_image( morrow_draw_journal( $d[2][0], $d[2][1], $d[2][2], $d[2][3] ), 'journal-' . $slug, $d[0], $id );
			if ( $img ) {
				set_post_thumbnail( $id, $img );
			}
		}
	}
}

/* --------------------------------------------------------------- menus */

function morrow_setup_menus( $pages, $cats ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );

	$build = function ( $name, $items ) {
		$menu = wp_get_nav_menu_object( $name );
		if ( $menu ) {
			return (int) $menu->term_id;
		}
		$menu_id = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			return 0;
		}
		foreach ( $items as $pos => $item ) {
			$args = array(
				'menu-item-title'    => $item[1],
				'menu-item-status'   => 'publish',
				'menu-item-position' => $pos + 1,
			);
			if ( 'page' === $item[0] ) {
				$args += array(
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $item[2],
					'menu-item-type'      => 'post_type',
				);
			} else {
				$args += array(
					'menu-item-object'    => 'product_cat',
					'menu-item-object-id' => $item[2],
					'menu-item-type'      => 'taxonomy',
				);
			}
			if ( $item[2] ) {
				wp_update_nav_menu_item( $menu_id, 0, $args );
			}
		}
		return (int) $menu_id;
	};

	$primary = $build(
		'Primary',
		array(
			array( 'page', 'Shop', $pages['shop'] ),
			array( 'cat', 'Hair', isset( $cats['hair'] ) ? $cats['hair'] : 0 ),
			array( 'cat', 'Body', isset( $cats['body'] ) ? $cats['body'] : 0 ),
			array( 'cat', 'Face', isset( $cats['face'] ) ? $cats['face'] : 0 ),
			array( 'cat', 'Refills', isset( $cats['refills'] ) ? $cats['refills'] : 0 ),
		)
	);
	$footer  = $build(
		'Footer help',
		array(
			array( 'page', 'Contact us', $pages['contact'] ),
			array( 'page', 'Return your empties', $pages['empties'] ),
			array( 'page', 'Shipping & returns', $pages['shipping'] ),
			array( 'page', 'Track an order', $pages['track'] ),
			array( 'page', 'Privacy', $pages['privacy'] ),
			array( 'page', 'Terms', $pages['terms'] ),
		)
	);
	if ( empty( $locations['primary'] ) && $primary ) {
		$locations['primary'] = $primary;
	}
	if ( empty( $locations['footer'] ) && $footer ) {
		$locations['footer'] = $footer;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
	// Keep the parent theme's mods in step so switching to it keeps the menus.
	$parent_mods = get_option( 'theme_mods_morrow-bath', array() );
	if ( is_array( $parent_mods ) && empty( $parent_mods['nav_menu_locations'] ) ) {
		$parent_mods['nav_menu_locations'] = $locations;
		update_option( 'theme_mods_morrow-bath', $parent_mods );
	}
}

/* ------------------------------------------------------------- widgets */

function morrow_setup_widgets() {
	$sidebars = get_option( 'sidebars_widgets', array() );
	if ( ! empty( $sidebars['shop-filters'] ) ) {
		return;
	}
	update_option(
		'widget_woocommerce_product_categories',
		array(
			2              => array(
				'title'              => 'Shop by ritual',
				'orderby'            => 'order',
				'dropdown'           => 0,
				'count'              => 1,
				'hierarchical'       => 1,
				'show_children_only' => 0,
				'hide_empty'         => 1,
				'max_depth'          => '',
			),
			'_multiwidget' => 1,
		)
	);
	update_option(
		'widget_woocommerce_price_filter',
		array(
			2              => array( 'title' => 'Price' ),
			'_multiwidget' => 1,
		)
	);
	$sidebars['shop-filters'] = array( 'woocommerce_product_categories-2', 'woocommerce_price_filter-2' );
	update_option( 'sidebars_widgets', $sidebars );
}

/* ------------------------------------------------------------ payments */

function morrow_setup_payments() {
	$bacs = get_option( 'woocommerce_bacs_settings', array() );
	if ( empty( $bacs['enabled'] ) || 'yes' !== $bacs['enabled'] ) {
		update_option(
			'woocommerce_bacs_settings',
			array_merge(
				is_array( $bacs ) ? $bacs : array(),
				array(
					'enabled'      => 'yes',
					'title'        => 'Bank transfer',
					'description'  => 'Pay by bank transfer. Use your order number as the reference — we ship as soon as it clears.',
					'instructions' => 'Please transfer the total to the account below using your order number as the reference. Orders are held for 5 days.',
				)
			)
		);
		update_option(
			'woocommerce_bacs_accounts',
			array(
				array(
					'account_name'   => 'Morrow Bath LLC',
					'account_number' => '000123456',
					'bank_name'      => 'Example Community Bank',
					'sort_code'      => '121000358',
					'iban'           => '',
					'bic'            => '',
				),
			)
		);
	}
	$cod = get_option( 'woocommerce_cod_settings', array() );
	if ( empty( $cod['enabled'] ) || 'yes' !== $cod['enabled'] ) {
		update_option(
			'woocommerce_cod_settings',
			array_merge(
				is_array( $cod ) ? $cod : array(),
				array(
					'enabled'            => 'yes',
					'title'              => 'Pay at pickup',
					'description'        => 'Pay by card or cash when you collect from the Berkeley studio.',
					'instructions'       => 'We’ll email you when your order is ready to collect.',
					'enable_for_methods' => array( 'local_pickup' ),
					'enable_for_virtual' => 'no',
				)
			)
		);
	}
	update_option( 'woocommerce_gateway_order', array( 'bacs' => 0, 'cod' => 1 ) );
}

/* ------------------------------------------------------------ shipping */

function morrow_setup_shipping() {
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return;
	}
	$zones = array();
	foreach ( WC_Shipping_Zones::get_zones() as $z ) {
		$zones[ $z['zone_name'] ] = $z;
	}

	if ( ! isset( $zones['United States'] ) ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'United States' );
		$zone->set_zone_order( 0 );
		$zone->add_location( 'US', 'country' );
		$zone->save();
		$free = $zone->add_shipping_method( 'free_shipping' );
		update_option(
			'woocommerce_free_shipping_' . $free . '_settings',
			array(
				'title'            => 'Free standard shipping',
				'requires'         => 'min_amount',
				'min_amount'       => '50',
				'ignore_discounts' => 'no',
			)
		);
		$flat = $zone->add_shipping_method( 'flat_rate' );
		update_option(
			'woocommerce_flat_rate_' . $flat . '_settings',
			array(
				'title'      => 'Standard shipping (3–5 days)',
				'tax_status' => 'none',
				'cost'       => '5.95',
			)
		);
		$pick = $zone->add_shipping_method( 'local_pickup' );
		update_option(
			'woocommerce_local_pickup_' . $pick . '_settings',
			array(
				'title'      => 'Pick up at the Berkeley studio',
				'tax_status' => 'none',
				'cost'       => '0',
			)
		);
	}
	if ( ! isset( $zones['Canada'] ) ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'Canada' );
		$zone->set_zone_order( 1 );
		$zone->add_location( 'CA', 'country' );
		$zone->save();
		$flat = $zone->add_shipping_method( 'flat_rate' );
		update_option(
			'woocommerce_flat_rate_' . $flat . '_settings',
			array(
				'title'      => 'Tracked shipping to Canada (6–10 days)',
				'tax_status' => 'none',
				'cost'       => '14.95',
			)
		);
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
}

/* -------------------------------------------------------------- coupon */

function morrow_setup_coupon() {
	if ( wc_get_coupon_id_by_code( MORROW_WELCOME_COUPON ) ) {
		return;
	}
	$c = new WC_Coupon();
	$c->set_code( MORROW_WELCOME_COUPON );
	$c->set_description( 'Newsletter welcome: 10% off a first order.' );
	$c->set_discount_type( 'percent' );
	$c->set_amount( 10 );
	$c->set_individual_use( true );
	$c->set_usage_limit_per_user( 1 );
	$c->save();
}
