<?php
/**
 * Idempotent store setup: morrow_core_setup_store() creates or repairs the
 * settings, catalogue, pages, menus, widgets, shipping, payments and coupon
 * the Morrow Bath theme expects. Safe to run repeatedly (Morrow → Store setup).
 * Product and journal art is drawn with GD in the theme's palette.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function morrow_setup_catalogue() {
	// sku => [ name, cat, regular, sale, shape, bg, body, label, scent, size, refill_days, short, ingredients, how, sales, featured ]
	return array(
		'MB-HR-01' => array( 'Quiet Morning Shampoo Bar', 'hair', '14', '', 'bar', '#c7ddc1', '#a8c8a0', 'SHAMPOO BAR', 'Oat + cedar', '3.8 oz', 60, 'A gentle, low-lather shampoo bar that lasts about 60 washes and leaves nothing behind but a clean scalp.', "Coconut-derived surfactants (SCI)\nColloidal oat\nCedarwood and sweet orange essential oils\nPanthenol (pro-vitamin B5)", "Keep the bar on a draining dish between washes so it dries fully.\nThe paper wrap is home-compostable.", 41, true ),
		'MB-HR-02' => array( 'Soft Rinse Conditioner Bar', 'hair', '15', '', 'bar', '#f1dda2', '#f6efe1', 'CONDITIONER', 'Shea + pear', '2.6 oz', 60, 'A melt-on-contact conditioner bar for soft, detangled lengths, with no bottle to finish.', "Behentrimonium methosulfate (plant-derived)\nShea butter\nCetearyl alcohol\nPear and green tea fragrance", "Glide over wet lengths, leave for one minute, rinse.\nStore dry; the bar lasts about 50 uses.", 23, false ),
		'MB-HR-03' => array( 'Scalp Reset Serum', 'hair', '24', '', 'dropper', '#c9e0e1', '#9dc5c6', 'SCALP SERUM', 'Rosemary + mint', '1.7 oz', 45, 'A lightweight, leave-in scalp serum in a refillable amber glass dropper bottle.', "Rosemary leaf extract\nNiacinamide\nPeppermint oil\nAloe leaf juice", "Return the glass bottle with any order and we will clean and refill it.\nDropper refills are sold in the Refills range.", 12, false ),
		'MB-BD-01' => array( 'Everyday Body Wash', 'body', '18', '', 'bottle', '#f1dda2', '#f9f1da', 'BODY WASH', 'Warm citrus', '16 fl oz', 45, 'A rich, skin-kind daily body wash in our forever bottle: refill it from a pouch, never replace it.', "Glycerin\nCoco glucoside\nSweet orange and grapefruit oils\nAloe vera", "Unscrew the pump, pour in half a refill pouch, screw the pump back on.\nRecycle the empty pouch through our free returns label.", 64, true ),
		'MB-BD-02' => array( 'Countertop Hand Soap', 'body', '16', '', 'bottle', '#f4ccb6', '#f6e3c0', 'HAND SOAP', 'Fig leaf + salt', '16 fl oz', 30, 'A gentle foaming-free hand soap that looks good next to the sink and refills in seconds.', "Potassium olivate\nGlycerin\nFig leaf accord\nSea salt", "Refill from the Hand Soap Refill Pouch; one pouch fills the bottle twice.", 57, true ),
		'MB-BD-03' => array( 'Salt & Oat Body Scrub', 'body', '22', '', 'jar', '#e7d5b8', '#f8f1df', 'BODY SCRUB', 'Sea salt + oat', '8 oz', 60, 'A softening salt scrub in a returnable glass jar. Two scoops a week is all you need.', "Sea salt\nColloidal oat\nSunflower and jojoba oils\nVitamin E", "Keep water out of the jar and use the wooden scoop.\nSend the empty jar back for a refill.", 19, false ),
		'MB-BD-04' => array( 'Draining Soap Dish', 'body', '12', '', 'dish', '#bfdadd', '#e2f0e4', 'SOAP DISH', 'Natural ceramic', '4.5 in', 0, 'A slatted ceramic dish that keeps shampoo and soap bars dry so they last twice as long.', '', '', 28, false ),
		'MB-FC-01' => array( 'Soft Light Face Oil', 'face', '28', '', 'dropper', '#c6e0dd', '#93c8c0', 'FACE OIL', 'Jojoba + blue tansy', '1 fl oz', 60, 'A fast-absorbing face oil that calms and softens, in a refillable glass dropper bottle.', "Jojoba seed oil\nSqualane (olive-derived)\nBlue tansy oil\nRosehip seed oil", "A few drops last about two months.\nReturn the bottle for a refill, or reuse it.", 33, true ),
		'MB-FC-02' => array( 'Gentle Cleansing Balm', 'face', '24', '20', 'jar', '#f4d0b8', '#f6e3c0', 'CLEANSING BALM', 'Unscented', '3.4 oz', 60, 'A melting balm that lifts sunscreen and makeup and rinses clean, with no wipes needed.', "Sunflower seed oil\nPlant-derived emulsifier\nCamellia oil\nCalendula extract", "Massage onto dry skin, add water to emulsify, rinse.\nThe aluminium tin is endlessly recyclable.", 26, false ),
		'MB-FC-03' => array( 'Clay Mask Powder', 'face', '19', '', 'tin', '#d9e9c6', '#c7ddc1', 'CLAY MASK', 'Kaolin + matcha', '2 oz', 90, 'A water-free clay mask you mix fresh each time: no preservatives, no plastic tube.', "Kaolin clay\nMatcha powder\nOat flour\nBentonite", "Mix one teaspoon with a little water.\nOne tin makes about 25 masks.", 15, false ),
		'MB-RF-01' => array( 'Body Wash Refill Pouch', 'refills', '26', '24', 'pouch', '#f1dda5', '#d2e59e', 'REFILL 32 OZ', 'Warm citrus', '32 fl oz', 60, 'Two full refills for the Everyday Body Wash bottle in one recyclable pouch.', "Same formula as the Everyday Body Wash.", "Pour half into your forever bottle.\nPrint the free returns label from your account to send empty pouches back.", 48, true ),
		'MB-RF-02' => array( 'Hand Soap Refill Pouch', 'refills', '22', '', 'pouch', '#f4ccb6', '#ecae86', 'REFILL 32 OZ', 'Fig leaf + salt', '32 fl oz', 60, 'Two refills for the Countertop Hand Soap bottle, 70% less plastic than two new bottles.', "Same formula as the Countertop Hand Soap.", "Pour half into your hand soap bottle.\nSend empty pouches back with any order.", 39, false ),
		'MB-RF-03' => array( 'The Starter Refill Set', 'refills', '54', '48', 'set', '#d2e59e', '#f9f1da', 'STARTER SET', 'Warm citrus', '3 pieces', 60, 'Everything you need to begin: a forever body wash bottle, a matching hand soap bottle and a body wash refill pouch.', "Everyday Body Wash 16 fl oz\nCountertop Hand Soap 16 fl oz\nBody Wash Refill Pouch 32 fl oz", "Start with the bottles; refill the body wash from the pouch when it runs low.\nWe will remind you when it is time.", 52, true ),
	);
}

/** Draw product packaging art in the theme's illustration style. */
function morrow_setup_draw_product( $shape, $bg, $body, $label ) {
	$w  = 900;
	$im = imagecreatetruecolor( $w, $w );
	imageantialias( $im, true );
	$hex = function ( $h ) use ( $im ) {
		$h = ltrim( $h, '#' );
		return imagecolorallocate( $im, hexdec( substr( $h, 0, 2 ) ), hexdec( substr( $h, 2, 2 ) ), hexdec( substr( $h, 4, 2 ) ) );
	};
	$ink    = $hex( '#18423c' );
	$shadow = imagecolorallocatealpha( $im, 24, 66, 60, 100 );
	$cap    = $hex( '#e7d4b8' );
	$lime   = $hex( '#d2e59e' );
	$cream  = $hex( '#fffefa' );
	imagefill( $im, 0, 0, $hex( $bg ) );

	// Soft tile grid + halo, like the hero art.
	$grid = imagecolorallocatealpha( $im, 24, 66, 60, 118 );
	for ( $x = 0; $x < $w; $x += 112 ) {
		imageline( $im, $x, 0, $x, $w, $grid );
		imageline( $im, 0, $x, $w, $x, $grid );
	}
	imagefilledellipse( $im, 690, 210, 250, 250, imagecolorallocatealpha( $im, 255, 255, 255, 80 ) );
	imagefilledellipse( $im, 450, 980, 1300, 420, imagecolorallocatealpha( $im, 24, 66, 60, 108 ) );

	$box = function ( $x1, $y1, $x2, $y2, $r, $fill, $stroke = true ) use ( $im, $ink ) {
		// Rounded rectangle with a 4px ink outline.
		foreach ( $stroke ? array( array( 0, $ink ), array( 4, $fill ) ) : array( array( 0, $fill ) ) as $pass ) {
			list( $d, $col ) = $pass;
			$a = $x1 + $d;
			$b = $y1 + $d;
			$c = $x2 - $d;
			$e = $y2 - $d;
			$rr = max( 1, $r - $d );
			imagefilledrectangle( $im, $a + $rr, $b, $c - $rr, $e, $col );
			imagefilledrectangle( $im, $a, $b + $rr, $c, $e - $rr, $col );
			foreach ( array( array( $a + $rr, $b + $rr ), array( $c - $rr, $b + $rr ), array( $a + $rr, $e - $rr ), array( $c - $rr, $e - $rr ) ) as $p ) {
				imagefilledellipse( $im, $p[0], $p[1], $rr * 2, $rr * 2, $col );
			}
		}
	};
	$font = 'C:/Windows/Fonts/arialbd.ttf';
	if ( ! file_exists( $font ) ) {
		$font = '';
	}
	$text = function ( $str, $cx, $cy, $size, $col ) use ( $im, $font ) {
		$lines = explode( ' ', $str, 2 );
		$lh    = $size * 1.35;
		$y0    = $cy - ( count( $lines ) - 1 ) * $lh / 2;
		foreach ( $lines as $i => $line ) {
			if ( $font ) {
				$bb = imagettfbbox( $size, 0, $font, $line );
				imagettftext( $im, $size, 0, (int) ( $cx - ( $bb[2] - $bb[0] ) / 2 ), (int) ( $y0 + $i * $lh + $size / 2 ), $col, $font, $line );
			} else {
				imagestring( $im, 5, (int) ( $cx - strlen( $line ) * 4.5 ), (int) ( $y0 + $i * $lh - 7 ), $line, $col );
			}
		}
	};
	$bodyc = $hex( $body );

	switch ( $shape ) {
		case 'bar':
			$box( 250 + 22, 380 + 22, 650 + 22, 610 + 22, 70, $shadow, false );
			$box( 250, 380, 650, 610, 70, $bodyc );
			$box( 300, 450, 600, 540, 8, $cream );
			$text( $label, 450, 495, 26, $ink );
			break;
		case 'jar':
		case 'tin':
			$tall = 'jar' === $shape ? 300 : 170;
			$top  = 640 - $tall;
			$box( 270 + 22, $top + 22, 630 + 22, 640 + 22, 36, $shadow, false );
			$box( 270, $top, 630, 640, 36, $bodyc );
			$box( 255, $top - 70, 645, $top + 10, 18, $cap );
			$box( 310, $top + ( $tall / 2 ) - 50, 590, $top + ( $tall / 2 ) + 50, 6, $lime );
			$text( $label, 450, $top + ( $tall / 2 ), 24, $ink );
			break;
		case 'dropper':
			$box( 350 + 20, 360 + 20, 550 + 20, 680 + 20, 30, $shadow, false );
			$box( 350, 360, 550, 680, 30, $bodyc );
			$box( 405, 290, 495, 365, 8, $hex( '#2c684f' ) );
			$box( 425, 190, 475, 295, 25, $cap );
			$box( 370, 470, 530, 580, 4, $cream );
			$text( $label, 450, 525, 19, $ink );
			break;
		case 'pouch':
			$pts = array( 300, 270, 600, 270, 650, 690, 250, 690 );
			imagefilledpolygon( $im, array( 322, 292, 622, 292, 672, 712, 272, 712 ), $shadow );
			imagefilledpolygon( $im, $pts, $ink );
			imagefilledpolygon( $im, array( 305, 275, 595, 275, 643, 685, 257, 685 ), $bodyc );
			$box( 410, 225, 490, 285, 10, $cap );
			$box( 300, 450, 600, 560, 6, $cream );
			$text( $label, 450, 505, 24, $ink );
			break;
		case 'dish':
			imagefilledellipse( $im, 470, 600, 520, 140, $shadow );
			$box( 220, 470, 680, 580, 50, $bodyc );
			for ( $x = 280; $x <= 620; $x += 56 ) {
				imagefilledrectangle( $im, $x, 492, $x + 18, 520, $ink );
			}
			$box( 330, 370, 570, 480, 40, $hex( '#a8c8a0' ) );
			$text( $label, 450, 650, 22, $ink );
			break;
		case 'set':
			foreach ( array( array( 170, '#f9f1da', 'BODY' ), array( 520, '#f6e3c0', 'HAND' ) ) as $b ) {
				$box( $b[0] + 18, 330 + 18, $b[0] + 190 + 18, 690 + 18, 32, $shadow, false );
				$box( $b[0], 330, $b[0] + 190, 690, 32, $hex( $b[1] ) );
				$box( $b[0] + 60, 250, $b[0] + 130, 335, 8, $cap );
				$box( $b[0] + 20, 440, $b[0] + 170, 520, 4, $lime );
				$text( $b[2], $b[0] + 95, 480, 22, $ink );
			}
			imagefilledpolygon( $im, array( 385, 430, 515, 430, 545, 720, 355, 720 ), $ink );
			imagefilledpolygon( $im, array( 389, 434, 511, 434, 540, 716, 360, 716 ), $hex( '#d2e59e' ) );
			$text( 'REFILL', 450, 580, 20, $ink );
			break;
		default: // Pump bottle.
			$box( 330 + 24, 330 + 24, 570 + 24, 720 + 24, 40, $shadow, false );
			$box( 330, 330, 570, 720, 40, $bodyc );
			$box( 400, 250, 500, 335, 10, $cap );
			$box( 430, 170, 470, 255, 6, $ink );
			$box( 380, 160, 470, 190, 8, $ink );
			$box( 355, 450, 545, 570, 4, $lime );
			$text( $label, 450, 510, 23, $ink );
	}

	ob_start();
	imagejpeg( $im, null, 86 );
	imagedestroy( $im );
	return ob_get_clean();
}

/** Abstract botanical art for journal posts. */
function morrow_setup_draw_journal( $seed, $bg ) {
	$im = imagecreatetruecolor( 1200, 760 );
	$h  = ltrim( $bg, '#' );
	imagefill( $im, 0, 0, imagecolorallocate( $im, hexdec( substr( $h, 0, 2 ) ), hexdec( substr( $h, 2, 2 ) ), hexdec( substr( $h, 4, 2 ) ) ) );
	mt_srand( $seed );
	$cols = array( array( 75, 138, 105 ), array( 44, 104, 79 ), array( 243, 206, 150 ), array( 236, 174, 134 ), array( 255, 254, 250 ) );
	for ( $i = 0; $i < 14; $i++ ) {
		$c = $cols[ mt_rand( 0, 4 ) ];
		imagefilledellipse( $im, mt_rand( 0, 1200 ), mt_rand( 0, 760 ), mt_rand( 90, 380 ), mt_rand( 90, 380 ), imagecolorallocatealpha( $im, $c[0], $c[1], $c[2], mt_rand( 30, 80 ) ) );
	}
	$ink = imagecolorallocate( $im, 24, 66, 60 );
	imagesetthickness( $im, 6 );
	for ( $i = 0; $i < 4; $i++ ) {
		$x = 250 + $i * 230;
		imageline( $im, $x, 760, $x + mt_rand( -40, 40 ), 330 + mt_rand( 0, 120 ), $ink );
	}
	ob_start();
	imagejpeg( $im, null, 84 );
	imagedestroy( $im );
	return ob_get_clean();
}

function morrow_setup_attach( $bytes, $filename, $title, $parent = 0, $tag = '' ) {
	if ( $tag ) {
		$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_morrow_art', 'meta_value' => $tag, 'fields' => 'ids', 'numberposts' => 1 ) );
		if ( $found ) {
			return (int) $found[0];
		}
	}
	$up = wp_upload_bits( $filename, null, $bytes );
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
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	if ( $tag ) {
		update_post_meta( $id, '_morrow_art', $tag );
	}
	return (int) $id;
}

function morrow_setup_page( $slug, $title, $content, $template = '' ) {
	$p  = get_page_by_path( $slug );
	$id = $p ? $p->ID : wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_content' => $content,
		)
	);
	if ( $p && 'publish' !== $p->post_status ) {
		wp_update_post( array( 'ID' => $p->ID, 'post_status' => 'publish' ) );
	}
	if ( $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return (int) $id;
}

function morrow_core_setup_store() {
	$log = array();
	if ( ! function_exists( 'WC' ) ) {
		return array( 'WooCommerce is not active.' );
	}
	$p = function ( $t ) {
		return '<!-- wp:paragraph --><p>' . $t . '</p><!-- /wp:paragraph -->';
	};
	$h = function ( $t ) {
		return '<!-- wp:heading --><h2 class="wp-block-heading">' . $t . '</h2><!-- /wp:heading -->';
	};
	$list = function ( $items ) {
		return '<!-- wp:list --><ul class="wp-block-list"><li>' . implode( '</li><li>', $items ) . '</li></ul><!-- /wp:list -->';
	};

	/* ---------- Settings ---------- */
	$opts = array(
		'blogname'                                 => 'Morrow Bath',
		'blogdescription'                          => 'Refillable, zero-waste bathroom essentials',
		'blog_public'                              => '0',
		'timezone_string'                          => 'America/Los_Angeles',
		'woocommerce_coming_soon'                  => 'no',
		'woocommerce_store_pages_only'             => 'no',
		'woocommerce_currency'                     => 'USD',
		'woocommerce_default_country'              => 'US:OR',
		'woocommerce_store_address'                => '48 Juniper Street',
		'woocommerce_store_address_2'              => 'Studio 3',
		'woocommerce_store_city'                   => 'Portland',
		'woocommerce_store_postcode'               => '97214',
		'woocommerce_allowed_countries'            => 'specific',
		'woocommerce_specific_allowed_countries'   => array( 'US', 'CA' ),
		'woocommerce_ship_to_countries'            => '',
		'woocommerce_calc_taxes'                   => 'no',
		'woocommerce_enable_guest_checkout'        => 'yes',
		'woocommerce_enable_checkout_login_reminder' => 'yes',
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_enable_myaccount_registration' => 'yes',
		'woocommerce_enable_reviews'               => 'yes',
		'woocommerce_review_rating_verification_label' => 'yes',
		'woocommerce_enable_review_rating'         => 'yes',
		'woocommerce_manage_stock'                 => 'yes',
		'woocommerce_enable_ajax_add_to_cart'      => 'yes',
		'woocommerce_task_list_hidden'             => 'yes',
		'woocommerce_show_marketplace_suggestions' => 'no',
		'woocommerce_allow_tracking'               => 'no',
		'woocommerce_onboarding_profile'           => array( 'skipped' => true, 'completed' => true ),
		'woocommerce_email_from_name'              => 'Morrow Bath',
		'woocommerce_email_base_color'             => '#18423c',
		'woocommerce_email_background_color'       => '#f8f5ed',
		'woocommerce_email_footer_text'            => 'Morrow Bath · 48 Juniper Street, Portland OR · Less plastic. More ritual.',
		'woocommerce_cod_settings'                 => array( 'enabled' => 'yes', 'title' => 'Cash on delivery', 'description' => 'Pay in cash when your order arrives (US only).', 'instructions' => 'Please have the exact amount ready for the courier.', 'enable_for_methods' => array(), 'enable_for_virtual' => 'yes' ),
		'woocommerce_bacs_settings'                => array( 'enabled' => 'yes', 'title' => 'Direct bank transfer', 'description' => 'Pay by bank transfer and use your order number as the reference. We ship as soon as the payment clears.', 'instructions' => 'Use your order number as the payment reference. Your order ships once the funds arrive.' ),
	);
	foreach ( $opts as $k => $v ) {
		update_option( $k, $v );
	}
	if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	$log[] = 'Settings: store details, US+CA selling, COD and bank transfer enabled, emails branded.';

	/* ---------- Shipping zones ---------- */
	$zones = array(
		'United States' => array(
			'locations' => array( array( 'code' => 'US', 'type' => 'country' ) ),
			'methods'   => array(
				'free_shipping' => array( 'title' => 'Free shipping', 'requires' => 'min_amount', 'min_amount' => '50', 'ignore_discounts' => 'no' ),
				'flat_rate'     => array( 'title' => 'Standard shipping (3–5 days)', 'tax_status' => 'none', 'cost' => '6.95' ),
				'local_pickup'  => array( 'title' => 'Pick up at the Portland studio', 'tax_status' => 'none', 'cost' => '0' ),
			),
		),
		'Canada'        => array(
			'locations' => array( array( 'code' => 'CA', 'type' => 'country' ) ),
			'methods'   => array(
				'free_shipping' => array( 'title' => 'Free shipping', 'requires' => 'min_amount', 'min_amount' => '90', 'ignore_discounts' => 'no' ),
				'flat_rate'     => array( 'title' => 'Tracked shipping (5–9 days)', 'tax_status' => 'none', 'cost' => '14' ),
			),
		),
	);
	$existing = array();
	foreach ( WC_Shipping_Zones::get_zones() as $z ) {
		$existing[ $z['zone_name'] ] = $z['id'];
	}
	$order = 0;
	foreach ( $zones as $name => $cfg ) {
		$zone = isset( $existing[ $name ] ) ? new WC_Shipping_Zone( $existing[ $name ] ) : new WC_Shipping_Zone();
		$zone->set_zone_name( $name );
		$zone->set_zone_order( $order++ );
		$zone->set_locations( $cfg['locations'] );
		$zone->save();
		$have = wp_list_pluck( $zone->get_shipping_methods(), 'id' );
		foreach ( $cfg['methods'] as $type => $settings ) {
			if ( in_array( $type, $have, true ) ) {
				continue;
			}
			$instance = $zone->add_shipping_method( $type );
			update_option( "woocommerce_{$type}_{$instance}_settings", $settings );
		}
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
	$log[] = 'Shipping: US (free over $50, $6.95 flat, studio pickup) and Canada (free over $90, $14 flat).';

	/* ---------- WooCommerce pages (classic cart/checkout: the theme styles them) ---------- */
	WC_Install::create_pages();
	foreach ( array( 'cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]' ) as $key => $sc ) {
		$id = wc_get_page_id( $key );
		if ( $id > 0 && false === strpos( get_post_field( 'post_content', $id ), $sc ) ) {
			wp_update_post( array( 'ID' => $id, 'post_content' => '<!-- wp:shortcode -->' . $sc . '<!-- /wp:shortcode -->' ) );
		}
	}
	$log[] = 'Pages: Shop, Cart and Checkout (classic shortcodes), My account.';

	/* ---------- Clean defaults ---------- */
	foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page' ) as $slug => $type ) {
		$old = get_page_by_path( $slug, OBJECT, $type );
		if ( $old ) {
			wp_trash_post( $old->ID );
		}
	}
	$hello_comment = get_comments( array( 'author_email' => 'wapuu@wordpress.example', 'fields' => 'ids' ) );
	foreach ( $hello_comment as $cid ) {
		wp_delete_comment( $cid, true );
	}

	/* ---------- Content pages ---------- */
	$home    = morrow_setup_page( 'home', 'Home', '' );
	$journal = morrow_setup_page( 'journal', 'Journal', '' );
	morrow_setup_page( 'refill-consultation', 'Refill consultation', '<!-- wp:shortcode -->[morrow_consultation]<!-- /wp:shortcode -->', 'page-refill-consultation.php' );
	morrow_setup_page(
		'contact',
		'Contact',
		$p( 'Questions about an order, a refill or an ingredient? Send us a note and a real person will reply within one working day.' )
		. $p( '<strong>Email</strong> hello@morrowbath.example · <strong>Studio</strong> 48 Juniper Street, Studio 3, Portland OR 97214 · Tuesday to Saturday, 10am–5pm' )
		. '<!-- wp:shortcode -->[morrow_contact]<!-- /wp:shortcode -->'
	);
	morrow_setup_page(
		'shipping-returns',
		'Shipping & returns',
		$h( 'Shipping' ) . $list( array( 'United States: free over $50, otherwise $6.95. Orders leave our Portland studio within 2 working days and arrive in 3–5 days.', 'Canada: free over $90, otherwise $14 tracked (5–9 days).', 'Local pickup from the studio is free, Tuesday to Saturday.' ) )
		. $h( 'Send back your empties' ) . $p( 'Glass bottles, jars, droppers and refill pouches can come back to us for free. Request a returns label from your account or include them with a pickup. We clean and refill the glass and recycle the pouches through a specialist partner.' )
		. $h( 'Returns' ) . $p( 'Unopened products can be returned within 30 days for a full refund. If something arrives damaged or does not suit your skin, contact us within 30 days and we will replace or refund it; no need to send back a used product.' )
	);
	$terms = morrow_setup_page(
		'terms',
		'Terms & conditions',
		$p( 'These terms apply to orders placed at Morrow Bath. By placing an order you agree to them.' )
		. $h( 'Orders and pricing' ) . $p( 'Prices are in US dollars. We confirm every order by email; a contract is formed when your order ships. If a product is mispriced or unavailable we will contact you before charging.' )
		. $h( 'Payment' ) . $p( 'We accept direct bank transfer and cash on delivery within the US. Bank-transfer orders ship once payment clears.' )
		. $h( 'Consultations' ) . $p( 'Refill consultations are advice about routines and products, not medical advice. You can cancel or reschedule up to 24 hours before your session.' )
		. $h( 'Returns' ) . $p( 'See our Shipping &amp; returns page for return windows and the free empties-back service.' )
	);
	update_option( 'woocommerce_terms_page_id', $terms );

	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	$privacy_content = $p( 'Morrow Bath collects only what we need to run the shop: your name, contact and delivery details for orders; your email for consultations, refill reminders and (if you opt in) our newsletter.' )
		. $h( 'How we use your data' ) . $list( array( 'Orders: to process payment, ship and support your purchase.', 'Consultations and refill reminders: to contact you about the bookings and reminders you asked for. Every reminder email has a one-click stop link.', 'Newsletter: one email a month, only if you subscribed. Unsubscribe from any email.' ) )
		. $h( 'Your rights' ) . $p( 'You can ask for a copy of your data or for it to be erased at any time via the Contact page. We never sell personal data.' );
	if ( $privacy && get_post( $privacy ) ) {
		wp_update_post( array( 'ID' => $privacy, 'post_status' => 'publish', 'post_title' => 'Privacy policy', 'post_content' => $privacy_content ) );
	} else {
		$privacy = morrow_setup_page( 'privacy-policy', 'Privacy policy', $privacy_content );
		update_option( 'wp_page_for_privacy_policy', $privacy );
	}
	$about = morrow_setup_page(
		'our-story',
		'Our story',
		$p( 'Morrow started on a crowded bathroom shelf: twelve half-finished plastic bottles and no idea which ones were worth it. We wanted fewer, better products, in containers you keep for years.' )
		. $h( 'Refill-first, always' ) . $p( 'Every liquid we make comes in a forever bottle and a lighter refill pouch. Every bar is plastic-free. Glass comes back to us to be cleaned and refilled.' )
		. $h( 'Small batches in Portland' ) . $p( 'We blend and pour in small batches at our studio, using short ingredient lists and clear labels. If we would not use it every day, we do not sell it.' )
	);
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );
	update_option( 'page_for_posts', $journal );
	$log[] = 'Pages: Home, Journal, Refill consultation, Contact, Shipping & returns, Terms, Privacy policy, Our story.';

	/* ---------- Categories ---------- */
	$cats    = array(
		'hair'    => array( 'Hair care', 'Shampoo and conditioner bars, scalp care and refills.' ),
		'body'    => array( 'Body care', 'Daily wash, scrub and hand soap in forever bottles.' ),
		'face'    => array( 'Face care', 'Simple, skin-kind cleansing and care in glass and tin.' ),
		'refills' => array( 'Refill sets', 'Refill pouches and starter sets: the easy way to begin.' ),
	);
	$cat_ids = array();
	foreach ( $cats as $slug => $c ) {
		$t = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $t ) {
			$r               = wp_insert_term( $c[0], 'product_cat', array( 'slug' => $slug, 'description' => $c[1] ) );
			$cat_ids[ $slug ] = is_wp_error( $r ) ? 0 : $r['term_id'];
		} else {
			$cat_ids[ $slug ] = $t->term_id;
		}
	}
	$uncat = get_term_by( 'slug', 'uncategorized', 'product_cat' );
	if ( $uncat ) {
		update_option( 'default_product_cat', $uncat->term_id );
	}

	/* ---------- Products ---------- */
	$made = 0;
	$ids  = array();
	foreach ( morrow_setup_catalogue() as $sku => $d ) {
		$pid = wc_get_product_id_by_sku( $sku );
		if ( ! $pid ) {
			$product = new WC_Product_Simple();
			$product->set_name( $d[0] );
			$product->set_sku( $sku );
			$product->set_status( 'publish' );
			$product->set_regular_price( $d[2] );
			if ( $d[3] ) {
				$product->set_sale_price( $d[3] );
			}
			$product->set_short_description( $d[11] );
			$product->set_description( $d[11] . "\n\n" . 'Made in small batches in Portland. Ships plastic-free in recycled paper.' );
			$product->set_category_ids( array_filter( array( $cat_ids[ $d[1] ] ) ) );
			$product->set_manage_stock( true );
			$product->set_stock_quantity( 40 + ( crc32( $sku ) % 60 ) );
			$product->set_featured( (bool) $d[15] );
			$product->set_weight( '0.5' );
			$pid = $product->save();
			++$made;
		}
		$ids[ $sku ] = $pid;
		$product     = wc_get_product( $pid );
		if ( ! $product->get_image_id() ) {
			$img = morrow_setup_attach( morrow_setup_draw_product( $d[4], $d[5], $d[6], $d[7] ), sanitize_title( $d[0] ) . '.jpg', $d[0], $pid, 'product-' . $sku );
			if ( $img ) {
				$product->set_image_id( $img );
				$product->save();
			}
		}
		$meta = array(
			'_morrow_scent'       => $d[8],
			'_morrow_size'        => $d[9],
			'_morrow_refill_days' => $d[10] ? (string) $d[10] : '',
			'_morrow_ingredients' => $d[12],
			'_morrow_refill_how'  => $d[13],
		);
		foreach ( $meta as $k => $v ) {
			if ( '' !== $v && '' === (string) get_post_meta( $pid, $k, true ) ) {
				update_post_meta( $pid, $k, $v );
			}
		}
		if ( ! get_post_meta( $pid, 'total_sales', true ) ) {
			update_post_meta( $pid, 'total_sales', $d[14] );
		}
	}
	// Cross-sells: bottles ↔ their refill pouches.
	$pairs = array(
		'MB-BD-01' => array( 'MB-RF-01' ),
		'MB-BD-02' => array( 'MB-RF-02' ),
		'MB-HR-01' => array( 'MB-HR-02', 'MB-BD-04' ),
		'MB-RF-03' => array( 'MB-RF-01', 'MB-RF-02' ),
	);
	foreach ( $pairs as $from => $to ) {
		$prod = wc_get_product( $ids[ $from ] );
		if ( $prod && ! $prod->get_cross_sell_ids() ) {
			$prod->set_cross_sell_ids( array_map( fn( $s ) => $ids[ $s ], $to ) );
			$prod->set_upsell_ids( array_map( fn( $s ) => $ids[ $s ], $to ) );
			$prod->save();
		}
	}
	$log[] = sprintf( 'Catalogue: %d products (%d new) in hair, body, face and refills, with drawn packaging art and refill details.', count( $ids ), $made );

	/* ---------- Reviews ---------- */
	$reviews = array(
		'MB-BD-01' => array( array( 'Hannah R.', 5, 'The citrus scent is lovely without being loud, and the bottle looks so much nicer than what I had. Refilling took ten seconds.' ), array( 'Marcus T.', 4, 'Lathers well and my skin is not tight afterwards. Would love a larger pouch size.' ) ),
		'MB-HR-01' => array( array( 'Priya S.', 5, 'I was nervous about shampoo bars but this one rinses clean. Six weeks in and it is barely half gone.' ), array( 'Jo K.', 5, 'Cedar scent is perfect. Pair it with the soap dish so it dries out.' ) ),
		'MB-FC-01' => array( array( 'Elena V.', 5, 'Three drops at night and my skin is calm in the morning. The dropper is glass, which I love.' ) ),
		'MB-RF-03' => array( array( 'Sam W.', 5, 'The easiest way to start. Everything matched, nothing was wrapped in plastic, and the reminder email came right when the body wash ran low.' ), array( 'Dana L.', 4, 'Great value set. The hand soap bottle is heavier and nicer than expected.' ) ),
		'MB-BD-02' => array( array( 'Chris P.', 5, 'Guests always ask about it. Fig and salt smells fresh and not soapy.' ) ),
	);
	$rev_made = 0;
	foreach ( $reviews as $sku => $list_r ) {
		$pid = $ids[ $sku ];
		if ( get_comments( array( 'post_id' => $pid, 'type' => 'review', 'count' => true ) ) ) {
			continue;
		}
		foreach ( $list_r as $i => $r ) {
			$cid = wp_insert_comment(
				array(
					'comment_post_ID'      => $pid,
					'comment_author'       => $r[0],
					'comment_author_email' => sanitize_title( $r[0] ) . '@example.com',
					'comment_content'      => $r[2],
					'comment_type'         => 'review',
					'comment_approved'     => 1,
					'comment_date'         => gmdate( 'Y-m-d H:i:s', strtotime( '-' . ( 3 + $i * 6 + $rev_made ) . ' days' ) ),
				)
			);
			update_comment_meta( $cid, 'rating', $r[1] );
			update_comment_meta( $cid, 'verified', 1 );
			++$rev_made;
		}
		WC_Comments::clear_transients( $pid );
	}
	$log[] = sprintf( 'Reviews: %d new verified reviews.', $rev_made );

	/* ---------- Journal posts ---------- */
	$cat = get_term_by( 'slug', 'refill-notes', 'category' );
	$cat = $cat ? $cat->term_id : wp_insert_term( 'Refill notes', 'category', array( 'slug' => 'refill-notes' ) )['term_id'];
	$posts = array(
		'how-to-switch-to-a-refill-routine' => array( 'How to switch to a refill routine (without binning what you have)', 'Finish first, then swap: a gentle, one-product-at-a-time way to a lighter bathroom.', '#d2e59e', array( 'The greenest product is the one you already own. So the first rule of a refill routine is simple: finish what is on your shelf.', 'When something runs out, replace it with a forever version. Start with what you use fastest, usually hand soap and body wash, because that is where the plastic adds up.', 'Within three or four months most people have swapped their daily basics without wasting a drop.' ) ),
		'shampoo-bars-the-first-two-weeks'  => array( 'Shampoo bars: what to expect in the first two weeks', 'Bars feel different at first. Here is why, and how to get great results from day one.', '#c9e0e1', array( 'Bars have very little water in them, so they lather differently from bottled shampoo. Rub the bar directly on wet hair a few times, then work it in with your fingertips.', 'If your hair feels heavy for the first week, that is usually leftover silicone from old products rinsing out. It passes.', 'Keep the bar dry between washes and it will last around 60 washes.' ) ),
		'where-your-empties-go'             => array( 'Where your empties go', 'Every bottle and pouch you send back gets a second life. We followed one from doorstep to shelf.', '#f4ccb6', array( 'Glass bottles and jars are washed, sterilised and inspected at our Portland studio, then refilled and sent out again; most go round six times or more.', 'Refill pouches go to a specialist recycling partner that turns flexible packaging into outdoor furniture board.', 'Request a free returns label from your account and pop your empties in any box.' ) ),
	);
	$i = 0;
	foreach ( $posts as $slug => $d ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		$pid  = $post ? $post->ID : wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_name'     => $slug,
				'post_title'    => $d[0],
				'post_excerpt'  => $d[1],
				'post_content'  => implode( '', array_map( $p, $d[3] ) ),
				'post_category' => array( $cat ),
				'post_date'     => gmdate( 'Y-m-d H:i:s', strtotime( '-' . ( 4 + $i * 9 ) . ' days' ) ),
			)
		);
		if ( ! has_post_thumbnail( $pid ) ) {
			$img = morrow_setup_attach( morrow_setup_draw_journal( 40 + $i, $d[2] ), $slug . '.jpg', $d[0], $pid, 'post-' . $slug );
			if ( $img ) {
				set_post_thumbnail( $pid, $img );
			}
		}
		++$i;
	}
	$log[] = 'Journal: 3 Refill notes posts with art.';

	/* ---------- Menus ---------- */
	$menus = array(
		'primary' => array(
			'name'  => 'Primary menu',
			'items' => array(
				array( 'Shop', 'page', wc_get_page_id( 'shop' ) ),
				array( 'Hair', 'cat', $cat_ids['hair'] ),
				array( 'Body', 'cat', $cat_ids['body'] ),
				array( 'Face', 'cat', $cat_ids['face'] ),
				array( 'Refill help', 'page', get_page_by_path( 'refill-consultation' )->ID ),
			),
		),
		'footer'  => array(
			'name'  => 'Footer help',
			'items' => array(
				array( 'Our story', 'page', $about ),
				array( 'Contact us', 'page', get_page_by_path( 'contact' )->ID ),
				array( 'Shipping & returns', 'page', get_page_by_path( 'shipping-returns' )->ID ),
				array( 'Journal', 'page', $journal ),
			),
		),
	);
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $menus as $loc => $m ) {
		$menu = wp_get_nav_menu_object( $m['name'] );
		if ( ! $menu ) {
			$menu_id = wp_create_nav_menu( $m['name'] );
			foreach ( $m['items'] as $pos => $it ) {
				$args = array(
					'menu-item-title'    => $it[0],
					'menu-item-status'   => 'publish',
					'menu-item-position' => $pos + 1,
				);
				if ( 'cat' === $it[1] ) {
					$args += array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => 'product_cat', 'menu-item-object-id' => $it[2] );
				} else {
					$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $it[2] );
				}
				wp_update_nav_menu_item( $menu_id, 0, $args );
			}
		} else {
			$menu_id = $menu->term_id;
		}
		$locations[ $loc ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
	$log[] = 'Menus: Primary menu and Footer help assigned.';

	/* ---------- Shop filter widgets (classic widgets render in the theme sidebar) ---------- */
	$sidebars = get_option( 'sidebars_widgets', array() );
	if ( empty( $sidebars['shop-filters'] ) ) {
		update_option( 'widget_woocommerce_product_categories', array( 1 => array( 'title' => 'Categories', 'orderby' => 'order', 'dropdown' => 0, 'count' => 1, 'hierarchical' => 1, 'show_children_only' => 0, 'hide_empty' => 1, 'max_depth' => '' ), '_multiwidget' => 1 ) );
		update_option( 'widget_woocommerce_price_filter', array( 1 => array( 'title' => 'Price' ), '_multiwidget' => 1 ) );
		update_option( 'widget_woocommerce_rating_filter', array( 1 => array( 'title' => 'Rating' ), '_multiwidget' => 1 ) );
		$sidebars['shop-filters'] = array( 'woocommerce_product_categories-1', 'woocommerce_price_filter-1', 'woocommerce_rating_filter-1' );
		update_option( 'sidebars_widgets', $sidebars );
	}
	$log[] = 'Widgets: category, price and rating filters in Shop filters.';

	/* ---------- Welcome coupon ---------- */
	if ( ! wc_get_coupon_id_by_code( MORROW_WELCOME_COUPON ) ) {
		$coupon = new WC_Coupon();
		$coupon->set_code( MORROW_WELCOME_COUPON );
		$coupon->set_discount_type( 'percent' );
		$coupon->set_amount( 10 );
		$coupon->set_individual_use( true );
		$coupon->set_usage_limit_per_user( 1 );
		$coupon->set_description( 'Newsletter welcome code: 10% off a first order.' );
		$coupon->save();
	}
	$log[] = 'Coupon: ' . MORROW_WELCOME_COUPON . ' (10% off, once per customer).';

	/* ---------- Plugin tables, endpoints, cron ---------- */
	morrow_db_install();
	morrow_account_endpoints();
	morrow_reminder_ensure_cron();
	flush_rewrite_rules();
	$log[] = 'Database tables checked; rewrite rules flushed.';

	update_option( 'morrow_setup_log', array_merge( array( 'Run at ' . current_time( 'mysql' ) ), $log ), false );
	return $log;
}
