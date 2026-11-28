<?php
// Phase 3: WooCommerce setup, store settings, pages, categories, products, posts, menus.
require __DIR__ . '/boot.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/nav-menu.php';
wp_set_current_user( 1 );

/* ---------- WooCommerce install + core pages ---------- */
WC_Install::install();
WC_Install::create_pages();
echo "WC installed, pages: shop=" . wc_get_page_id( 'shop' ) . ' cart=' . wc_get_page_id( 'cart' ) . ' checkout=' . wc_get_page_id( 'checkout' ) . ' account=' . wc_get_page_id( 'myaccount' ) . "\n";

/* ---------- Settings ---------- */
$opts = array(
	'blogdescription'                      => 'Artisan tea & coffee, roasted and packed fresh each week',
	'blog_public'                          => '0',
	'permalink_structure'                  => '/%postname%/',
	'timezone_string'                      => 'America/Los_Angeles',
	'woocommerce_coming_soon'              => 'no',
	'woocommerce_store_pages_only'         => 'no',
	'woocommerce_currency'                 => 'USD',
	'woocommerce_default_country'          => 'US:CA',
	'woocommerce_store_address'            => '214 Hollow Lane',
	'woocommerce_store_city'               => 'Sacramento',
	'woocommerce_store_postcode'           => '95814',
	'woocommerce_calc_taxes'               => 'no',
	'woocommerce_enable_guest_checkout'    => 'yes',
	'woocommerce_enable_reviews'           => 'yes',
	'woocommerce_manage_stock'             => 'yes',
	'woocommerce_task_list_hidden'         => 'yes',
	'woocommerce_show_marketplace_suggestions' => 'no',
	'woocommerce_allow_tracking'           => 'no',
	'woocommerce_onboarding_profile'       => array( 'skipped' => true, 'completed' => true ),
	'woocommerce_cod_settings'             => array( 'enabled' => 'yes', 'title' => 'Cash on delivery', 'description' => 'Pay when your order arrives.', 'instructions' => 'Pay with cash upon delivery.', 'enable_for_methods' => array(), 'enable_for_virtual' => 'yes' ),
	'woocommerce_bacs_settings'            => array( 'enabled' => 'yes', 'title' => 'Direct bank transfer', 'description' => 'Use your order number as the payment reference. Orders ship once funds clear.', 'instructions' => '' ),
);
foreach ( $opts as $k => $v ) {
	update_option( $k, $v );
}

/* Shipping: flat $6, free over $45 (matches the header announcement). */
$zone    = new WC_Shipping_Zone( 0 );
$methods = wp_list_pluck( $zone->get_shipping_methods(), 'id' );
if ( ! in_array( 'flat_rate', $methods, true ) ) {
	$id = $zone->add_shipping_method( 'flat_rate' );
	update_option( "woocommerce_flat_rate_{$id}_settings", array( 'title' => 'Standard shipping', 'tax_status' => 'none', 'cost' => '6' ) );
}
if ( ! in_array( 'free_shipping', $methods, true ) ) {
	$id = $zone->add_shipping_method( 'free_shipping' );
	update_option( "woocommerce_free_shipping_{$id}_settings", array( 'title' => 'Free shipping', 'requires' => 'min_amount', 'min_amount' => '45', 'ignore_discounts' => 'no' ) );
}

/* ---------- Clean defaults ---------- */
foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page' ) as $slug => $type ) {
	$p = get_page_by_path( $slug, OBJECT, $type );
	if ( $p ) {
		wp_delete_post( $p->ID, true );
	}
}

/* ---------- Pages ---------- */
function hh_page( $slug, $title, $content, $template = '' ) {
	$p = get_page_by_path( $slug );
	$id = $p ? $p->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $content ) );
	if ( $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return $id;
}
$p = function ( $t ) { return '<!-- wp:paragraph --><p>' . $t . '</p><!-- /wp:paragraph -->'; };
$h = function ( $t ) { return '<!-- wp:heading --><h2 class="wp-block-heading">' . $t . '</h2><!-- /wp:heading -->'; };

$home    = hh_page( 'home', 'Home', '' );
$journal = hh_page( 'journal', 'Journal', '' );
hh_page( 'our-sourcing', 'Our Sourcing', $p( 'We buy green coffee and loose-leaf tea directly from a small circle of growers we visit, taste with, and pay well above commodity price.' ) . $h( 'Coffee' ) . $p( 'Our coffees come from family farms and washing stations in Colombia, Ethiopia and Brazil. Every lot is cupped before we commit, then roasted in small batches every Tuesday and Friday.' ) . $h( 'Tea' ) . $p( 'Our teas are picked in Assam, Fujian, Alishan and Uji, and shipped in nitrogen-flushed bags so the leaf arrives as fresh as it left the garden.' ) . $h( 'Packaging' ) . $p( 'Bags are home-compostable, tins are refillable, and every shipping box is recycled cardboard.' ) );
hh_page( 'subscriptions', 'Subscriptions', $p( 'Fresh coffee or tea on your schedule. Choose a roast or leaf, pick a rhythm, and skip, swap or pause any time from your account.' ) . $h( 'How it works' ) . $p( 'Every 2, 3 or 4 weeks we roast or pack your order and ship it the same day. Subscribers save 12% and always ship free.' ) . $h( 'Roaster’s Choice' ) . $p( 'Let us surprise you with a rotating single origin, chosen at the cupping table each month.' ) );
hh_page( 'tasting-table', 'Tasting Table', $p( 'Book a free 30-minute virtual tasting with our roaster. We will help you find a coffee or tea you love before you buy.' ) . $p( 'Booking form coming soon. In the meantime, email <a href="mailto:hello@example.com">hello@example.com</a> with two or three times that suit you.' ), 'template-tasting-table.php' );
hh_page( 'find-your-cup', 'Find Your Cup', '', 'template-find-your-cup.php' );
hh_page( 'returns', 'Returns & Freshness Promise', $p( 'Not in love with your cup? Tell us within 30 days and we will send a different roast or tea, or refund you in full. No need to send anything back.' ) . $h( 'Damaged or late orders' ) . $p( 'If a parcel arrives damaged or is more than five days late, we will reship it free of charge.' ) );
hh_page( 'brewing-guides', 'Brewing Guides', $h( 'Pour-over' ) . $p( '20 g coffee, 320 g water at 94°C. Bloom for 40 seconds, then pour in slow circles. Aim to finish around 3:00.' ) . $h( 'French press' ) . $p( '30 g coarse coffee, 500 g water just off the boil. Steep 4 minutes, break the crust, wait 5 more, then pour gently.' ) . $h( 'Black tea' ) . $p( '3 g leaf per 250 ml at 95°C for 3–4 minutes.' ) . $h( 'Matcha' ) . $p( '2 g matcha, 70 ml water at 80°C. Whisk briskly in a W shape until a fine foam forms.' ) );

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
update_option( 'page_for_posts', $journal );

/* ---------- Journal posts ---------- */
$posts = array(
	'how-we-choose-a-new-roast' => array( 'How we choose a new roast', 'Every new coffee starts on the cupping table. Here is what we taste for, and why only one in ten samples makes it into a bag.' ),
	'a-slower-morning-with-loose-leaf-tea' => array( 'A slower morning with loose-leaf tea', 'Five minutes, one pot and a good black tea. A small ritual that makes the whole day feel calmer.' ),
	'matcha-from-uji-the-harvest-diary' => array( 'Matcha from Uji: the harvest diary', 'We spent a week with the family that grows our ceremonial matcha. Shade-growing, stone-milling and a lot of tea.' ),
);
foreach ( $posts as $slug => $d ) {
	if ( ! get_page_by_path( $slug, OBJECT, 'post' ) ) {
		wp_insert_post( array( 'post_type' => 'post', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $d[0], 'post_excerpt' => $d[1], 'post_content' => $p( $d[1] ) . $p( 'Thanks for reading. Find the beans and leaves from this story in the shop.' ) ) );
	}
}

/* ---------- Categories ---------- */
$cats = array(
	'coffee'    => array( 'Coffee', 'Small-batch roasts, from comforting blends to bright single origins.', '#563a2c' ),
	'tea'       => array( 'Tea', 'Loose-leaf black, white, oolong and herbal teas.', '#7f8f5f' ),
	'matcha'    => array( 'Matcha', 'Stone-milled green tea from Uji and Kagoshima.', '#6f8f3f' ),
	'gifts'     => array( 'Gifts', 'Ready-to-give boxes and samplers.', '#b85a37' ),
	'equipment' => array( 'Equipment', 'Simple tools for a better cup at home.', '#271a16' ),
);
$cat_ids = array();
foreach ( $cats as $slug => $c ) {
	$t = get_term_by( 'slug', $slug, 'product_cat' );
	if ( ! $t ) {
		$r = wp_insert_term( $c[0], 'product_cat', array( 'slug' => $slug, 'description' => $c[1] ) );
		$cat_ids[ $slug ] = $r['term_id'];
	} else {
		$cat_ids[ $slug ] = $t->term_id;
	}
}

/* ---------- Product images (generated packaging art) ---------- */
function hh_image( $sku, $name, $cat, $color, $sub ) {
	$existing = get_posts( array( 'post_type' => 'attachment', 'meta_key' => '_hh_sku', 'meta_value' => $sku, 'fields' => 'ids' ) );
	if ( $existing ) {
		return $existing[0];
	}
	$W   = 900;
	$im  = imagecreatetruecolor( $W, $W );
	imagesavealpha( $im, true );
	imagealphablending( $im, false );
	imagefill( $im, 0, 0, imagecolorallocatealpha( $im, 255, 255, 255, 127 ) );
	imagealphablending( $im, true );
	$hex = function ( $h ) use ( $im ) { $h = ltrim( $h, '#' ); return imagecolorallocate( $im, hexdec( substr( $h, 0, 2 ) ), hexdec( substr( $h, 2, 2 ) ), hexdec( substr( $h, 4, 2 ) ) ); };
	$main  = $hex( $color );
	$cream = $hex( '#f5f0e5' );
	$ink   = $hex( '#271a16' );
	$rust  = $hex( '#b85a37' );
	$shade = imagecolorallocatealpha( $im, 0, 0, 0, 100 );
	$serif = 'C:/Windows/Fonts/georgia.ttf';
	$sans  = 'C:/Windows/Fonts/arialbd.ttf';
	imagefilledellipse( $im, 450, 815, 520, 50, $shade );
	if ( 'equipment' === $cat || 'gifts' === $cat ) {
		// Box.
		imagefilledrectangle( $im, 215, 300, 685, 790, $main );
		imagefilledpolygon( $im, array( 215, 300, 275, 230, 745, 230, 685, 300 ), $hex( '#e9dfca' ) );
		imagefilledpolygon( $im, array( 685, 300, 745, 230, 745, 720, 685, 790 ), imagecolorallocatealpha( $im, 0, 0, 0, 70 ) );
		if ( 'gifts' === $cat ) {
			imagefilledrectangle( $im, 420, 300, 480, 790, $hex( '#dfb7ae' ) );
			imagefilledpolygon( $im, array( 420, 300, 480, 300, 540, 230, 480, 230 ), $hex( '#dfb7ae' ) );
			imagefilledellipse( $im, 420, 225, 110, 60, $hex( '#dfb7ae' ) );
			imagefilledellipse( $im, 540, 225, 110, 60, $hex( '#dfb7ae' ) );
		}
		$ly = 420;
	} elseif ( 'matcha' === $cat || 'tea' === $cat ) {
		// Tin.
		imagefilledrectangle( $im, 245, 250, 655, 780, $main );
		imagefilledellipse( $im, 450, 780, 410, 70, $main );
		imagefilledrectangle( $im, 235, 200, 665, 270, $hex( '#c9b99a' ) );
		imagefilledellipse( $im, 450, 200, 430, 66, $hex( '#ddd0b4' ) );
		imagefilledrectangle( $im, 600, 270, 655, 780, imagecolorallocatealpha( $im, 0, 0, 0, 90 ) );
		$ly = 380;
	} else {
		// Coffee pouch with folded top + valve.
		imagefilledpolygon( $im, array( 250, 230, 650, 230, 690, 790, 210, 790 ), $main );
		imagefilledrectangle( $im, 250, 170, 650, 240, $hex( '#e9dfca' ) );
		for ( $x = 260; $x < 650; $x += 22 ) {
			imageline( $im, $x, 172, $x, 238, $hex( '#d6c7a8' ) );
		}
		imagefilledellipse( $im, 450, 290, 34, 34, $hex( '#e9dfca' ) );
		imagefilledpolygon( $im, array( 620, 240, 650, 240, 690, 790, 650, 790 ), imagecolorallocatealpha( $im, 0, 0, 0, 90 ) );
		$ly = 360;
	}
	// Label.
	imagefilledrectangle( $im, 275, $ly, 625, $ly + 300, $cream );
	imagerectangle( $im, 287, $ly + 12, 613, $ly + 288, $rust );
	$center = function ( $text, $size, $font, $y, $col ) use ( $im ) {
		$b = imagettfbbox( $size, 0, $font, $text );
		imagettftext( $im, $size, 0, (int) ( 450 - ( $b[2] - $b[0] ) / 2 ), $y, $col, $font, $text );
	};
	$center( 'HEARTH & HOLLOW', 13, $sans, $ly + 52, $rust );
	$words = explode( ' ', $name );
	$lines = array( '' );
	foreach ( $words as $w ) {
		$try = trim( end( $lines ) . ' ' . $w );
		$b   = imagettfbbox( 34, 0, $serif, $try );
		if ( $b[2] - $b[0] > 300 && '' !== end( $lines ) ) {
			$lines[] = $w;
		} else {
			$lines[ count( $lines ) - 1 ] = $try;
		}
	}
	$fs = count( $lines ) > 2 ? 28 : 34;
	$lh = count( $lines ) > 2 ? 38 : 46;
	$y  = $ly + 150 - ( count( $lines ) - 1 ) * $lh / 2 + $fs / 2;
	foreach ( $lines as $l ) {
		$center( $l, $fs, $serif, (int) $y, $ink );
		$y += $lh;
	}
	$center( strtoupper( $sub ), 12, $sans, $ly + 262, $hex( '#786a61' ) );

	ob_start();
	imagepng( $im, null, 6 );
	$png = ob_get_clean();
	imagedestroy( $im );
	$up = wp_upload_bits( sanitize_title( $name ) . '.png', null, $png );
	if ( ! empty( $up['error'] ) ) {
		echo 'upload error: ' . $up['error'] . "\n";
		return 0;
	}
	$aid = wp_insert_attachment( array( 'post_mime_type' => 'image/png', 'post_title' => $name, 'post_status' => 'inherit' ), $up['file'] );
	wp_update_attachment_metadata( $aid, wp_generate_attachment_metadata( $aid, $up['file'] ) );
	update_post_meta( $aid, '_hh_sku', $sku );
	update_post_meta( $aid, '_wp_attachment_image_alt', $name . ' packaging' );
	return $aid;
}

/* ---------- Products ---------- */
// sku => [name, cat, price, sale, badge, origin, notes, brew, stock, color, short]
$products = array(
	'HH-C01' => array( 'Hearthside House Blend', 'coffee', '16', '', 'Fan favorite', 'Mogiana, Brazil & Huila, Colombia', 'Milk chocolate · caramel · toasted almond', 'Drip or French press, 1:15 ratio, 93°C water.', 60, '#563a2c', 'Our everyday blend: round, sweet and comforting, black or with milk.' ),
	'HH-C02' => array( 'Nariño Single Origin', 'coffee', '19.50', '17', 'New roast', 'La Unión, Nariño, Colombia', 'Apricot · honey · black tea', 'Best as pour-over, 94°C water, 1:16 ratio.', 40, '#8a4b2f', 'A bright, juicy light roast from high-altitude farms in southern Colombia.' ),
	'HH-C03' => array( 'Ember Espresso', 'coffee', '18', '', '', 'Cerrado, Brazil & Sidama, Ethiopia', 'Dark cocoa · molasses · cherry', 'Espresso: 18 g in, 36 g out, 27–30 seconds.', 55, '#3b2620', 'A syrupy espresso roast that sings through milk.' ),
	'HH-C04' => array( 'Yirgacheffe Washed', 'coffee', '21', '', 'Limited lot', 'Gedeo, Yirgacheffe, Ethiopia', 'Jasmine · lemon · bergamot', 'Pour-over, 93°C water, 1:16.5 ratio.', 18, '#a8643f', 'Floral and tea-like: a classic washed Ethiopian, roasted light.' ),
	'HH-C05' => array( 'Midnight Decaf', 'coffee', '17', '', '', 'Huila, Colombia (Swiss Water process)', 'Cocoa · brown sugar · walnut', 'Any brewer; French press is our favorite, 1:15.', 35, '#2f3a3a', 'All the comfort of a cup after dinner, none of the caffeine.' ),
	'HH-T01' => array( 'Hollow Breakfast Black', 'tea', '14', '', 'Fan favorite', 'Assam, India', 'Malt · honey · warm spice', '3 g per 250 ml, 95°C, 3–4 minutes.', 70, '#7a3b2e', 'A brisk, full-bodied morning tea that takes milk beautifully.' ),
	'HH-T02' => array( 'Silver Needle White', 'tea', '24', '', 'Limited lot', 'Fuding, Fujian, China', 'Melon · hay · soft florals', '4 g per 250 ml, 80°C, 4–5 minutes.', 20, '#c3b79a', 'Hand-picked downy buds with a delicate, honeyed sweetness.' ),
	'HH-T03' => array( 'Alishan High Mountain Oolong', 'tea', '19', '', '', 'Alishan, Taiwan', 'Orchid · butter · stone fruit', '5 g per 200 ml, 90°C, 1 minute; re-steep 4–5 times.', 30, '#6f7f4f', 'A creamy, floral oolong grown above 1,000 m.' ),
	'HH-T04' => array( 'Chamomile & Honeybush', 'tea', '12', '', 'Caffeine free', 'Egypt & Eastern Cape, South Africa', 'Apple · honey · soft vanilla', '3 g per 250 ml, just off the boil, 5–7 minutes.', 45, '#c99a3f', 'A soothing evening blend of whole chamomile flowers and honeybush.' ),
	'HH-M01' => array( 'Ceremonial Uji Matcha', 'matcha', '32', '', 'New harvest', 'Uji, Kyoto, Japan', 'Umami · sweet cream · fresh greens', '2 g matcha, 70 ml water at 80°C, whisk until frothy.', 25, '#5f7f36', 'Shade-grown, stone-milled first-flush matcha for whisking straight.' ),
	'HH-M02' => array( 'Everyday Latte Matcha', 'matcha', '22', '', '', 'Kagoshima, Japan', 'Grassy · nutty · smooth', '3 g matcha, 40 ml hot water, top with 200 ml steamed milk.', 40, '#7f9a4a', 'A vibrant, forgiving matcha made for lattes and iced drinks.' ),
	'HH-G01' => array( 'Slow Morning Gift Box', 'gifts', '48', '42', 'Gift ready', '', 'House Blend · Breakfast Black · stoneware mug', 'Includes a printed brew card for each.', 15, '#b85a37', 'Our best-loved coffee and tea with a hand-thrown stoneware mug, wrapped and ready to give.' ),
	'HH-G02' => array( 'Tea Explorer Sampler', 'gifts', '28', '', '', '', 'Six teas · 25 g each', 'Brew notes for every tea inside the lid.', 22, '#8f5a4a', 'Six of our favorite loose-leaf teas in small tins: the easiest way to find your cup.' ),
	'HH-E01' => array( 'Glass Pour-Over Set', 'equipment', '38', '', '', '', 'Borosilicate dripper · 600 ml server · 40 filters', 'Fits 1–3 cups. Dishwasher safe.', 18, '#271a16', 'Everything you need to brew a clean, sweet cup of pour-over at home.' ),
	'HH-E02' => array( 'Hand Burr Grinder', 'equipment', '64', '', 'Staff pick', '', 'Stainless conical burrs · 30 grind settings', 'Grind fresh, just before brewing.', 12, '#4a3a33', 'A compact grinder with steel burrs for an even grind from espresso to French press.' ),
);
foreach ( $products as $sku => $d ) {
	$pid = wc_get_product_id_by_sku( $sku );
	$prod = $pid ? wc_get_product( $pid ) : new WC_Product_Simple();
	$prod->set_name( $d[0] );
	$prod->set_sku( $sku );
	$prod->set_status( 'publish' );
	$prod->set_regular_price( $d[2] );
	$prod->set_sale_price( $d[3] );
	$prod->set_category_ids( array( $cat_ids[ $d[1] ] ) );
	$prod->set_manage_stock( true );
	$prod->set_stock_quantity( $d[8] );
	$prod->set_short_description( $d[10] );
	$prod->set_description( '<p>' . $d[10] . '</p><p>Tasting notes: ' . $d[6] . '.</p>' );
	$prod->set_weight( 'equipment' === $d[1] ? '0.8' : '0.35' );
	$sub = $d[5] ? explode( ',', $d[5] ) : array( ucfirst( $d[1] ) );
	$img = hh_image( $sku, $d[0], $d[1], $d[9], trim( end( $sub ) ) );
	if ( $img ) {
		$prod->set_image_id( $img );
	}
	$pid = $prod->save();
	update_post_meta( $pid, '_hearth_badge', $d[4] );
	update_post_meta( $pid, '_hearth_origin', $d[5] );
	update_post_meta( $pid, '_hearth_notes', $d[6] );
	update_post_meta( $pid, '_hearth_brew', $d[7] );
	echo "product $sku #$pid\n";
}

/* ---------- Menus ---------- */
function hh_menu( $name, $items ) {
	$m = wp_get_nav_menu_object( $name );
	if ( $m ) {
		wp_delete_nav_menu( $m->term_id );
	}
	$mid = wp_create_nav_menu( $name );
	foreach ( $items as $i => $it ) {
		$args = array( 'menu-item-status' => 'publish', 'menu-item-position' => $i + 1, 'menu-item-title' => $it[1] );
		if ( 'cat' === $it[0] ) {
			$t = get_term_by( 'slug', $it[2], 'product_cat' );
			$args += array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => 'product_cat', 'menu-item-object-id' => $t->term_id );
		} else {
			$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $it[2] );
		}
		wp_update_nav_menu_item( $mid, 0, $args );
	}
	return $mid;
}
$pg = function ( $slug ) { $x = get_page_by_path( $slug ); return $x ? $x->ID : 0; };
$primary = hh_menu( 'Primary', array(
	array( 'page', 'Shop', wc_get_page_id( 'shop' ) ),
	array( 'cat', 'Coffee', 'coffee' ),
	array( 'cat', 'Tea', 'tea' ),
	array( 'cat', 'Matcha', 'matcha' ),
	array( 'cat', 'Gifts', 'gifts' ),
	array( 'page', 'Tasting Table', $pg( 'tasting-table' ) ),
) );
$footer = hh_menu( 'Footer', array(
	array( 'page', 'Our sourcing', $pg( 'our-sourcing' ) ),
	array( 'page', 'Subscriptions', $pg( 'subscriptions' ) ),
	array( 'page', 'Find your cup', $pg( 'find-your-cup' ) ),
	array( 'page', 'Brewing guides', $pg( 'brewing-guides' ) ),
	array( 'page', 'Returns', $pg( 'returns' ) ),
	array( 'page', 'Journal', $pg( 'journal' ) ),
) );
set_theme_mod( 'nav_menu_locations', array( 'primary' => $primary, 'footer' => $footer ) );

flush_rewrite_rules( false );
wc_delete_product_transients();
echo "done\n";
