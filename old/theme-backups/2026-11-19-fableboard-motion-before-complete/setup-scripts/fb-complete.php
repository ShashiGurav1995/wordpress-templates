<?php
/**
 * Fableboard Motion — complete the store (idempotent; safe to re-run).
 * php -d xdebug.mode=off fb-complete.php
 */
$GLOBALS['FB_ADMIN'] = true;
require __DIR__ . '/fb-boot.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/post.php';
require_once ABSPATH . 'wp-admin/includes/nav-menu.php';
wp_set_current_user( 1 );

function say( $m ) { echo $m, "\n"; }

/* ------------------------------------------------------------ 1. Tables */
fableboard_db_install();
global $wpdb;
foreach ( array( 'bookings', 'messages', 'subscribers' ) as $t ) {
	say( 'table ' . fableboard_table( $t ) . ': ' . ( $wpdb->get_var( "SHOW TABLES LIKE '" . fableboard_table( $t ) . "'" ) ? 'ok' : 'MISSING' ) );
}

/* ------------------------------------------------------------ 2. Settings */
$opts = array(
	'blogname'                                         => 'Fableboard',
	'blogdescription'                                  => 'Independent board games and a game table you can book',
	'timezone_string'                                  => 'America/Los_Angeles',
	'date_format'                                      => 'F j, Y',
	'default_comment_status'                           => 'closed',
	'woocommerce_enable_myaccount_registration'        => 'yes',
	'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
	'woocommerce_registration_generate_password'       => 'yes',
	'woocommerce_email_from_name'                      => 'Fableboard',
	'woocommerce_review_rating_required'               => 'yes',
	'woocommerce_coming_soon'                          => 'no',
	'woocommerce_store_pages_only'                     => 'no',
	'woocommerce_cart_redirect_after_add'              => 'no',
	'woocommerce_enable_ajax_add_to_cart'              => 'yes',
);
foreach ( $opts as $k => $v ) {
	update_option( $k, $v );
}
say( 'settings updated' );

/* ------------------------------------------------------------ 3. Images (GD) */
$FONT_SERIF = 'C:/Windows/Fonts/georgia.ttf';
$FONT_BOLD  = 'C:/Windows/Fonts/arialbd.ttf';

function hexc( $im, $hex, $alpha = 0 ) {
	$hex = ltrim( $hex, '#' );
	return imagecolorallocatealpha( $im, hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ), $alpha );
}
function rot( $cx, $cy, $dx, $dy, $deg ) {
	$a = deg2rad( $deg );
	return array( $cx + $dx * cos( $a ) - $dy * sin( $a ), $cy + $dx * sin( $a ) + $dy * cos( $a ) );
}
function rrect( $cx, $cy, $w, $h, $deg ) {
	$pts = array();
	foreach ( array( array( -1, -1 ), array( 1, -1 ), array( 1, 1 ), array( -1, 1 ) ) as $c ) {
		list( $x, $y ) = rot( $cx, $cy, $c[0] * $w / 2, $c[1] * $h / 2, $deg );
		$pts[]         = (int) round( $x );
		$pts[]         = (int) round( $y );
	}
	return $pts;
}
function poly( $im, $pts, $col ) {
	imagefilledpolygon( $im, $pts, $col );
}
function sparkle( $im, $cx, $cy, $R, $col, $deg = 0 ) {
	$pts = array();
	for ( $i = 0; $i < 8; $i++ ) {
		$r             = $i % 2 ? $R * 0.28 : $R;
		list( $x, $y ) = rot( $cx, $cy, 0, -$r, $deg + $i * 45 );
		$pts[]         = (int) $x;
		$pts[]         = (int) $y;
	}
	poly( $im, $pts, $col );
}
function meeple( $im, $x, $y, $w, $h, $col ) {
	$p   = array( 38, 0, 62, 0, 70, 20, 64, 38, 83, 60, 73, 72, 61, 64, 61, 100, 39, 100, 39, 64, 27, 72, 17, 60, 36, 38, 30, 20 );
	$pts = array();
	for ( $i = 0; $i < count( $p ); $i += 2 ) {
		$pts[] = (int) ( $x + $p[ $i ] / 100 * $w );
		$pts[] = (int) ( $y + $p[ $i + 1 ] / 100 * $h );
	}
	poly( $im, $pts, $col );
}
/** Centered rotated text around (cx,cy) offset (dx,dy) in the box's frame. */
function rtext( $im, $size, $deg, $cx, $cy, $dx, $dy, $col, $font, $text ) {
	$bb            = imagettfbbox( $size, 0, $font, $text );
	$w             = $bb[2] - $bb[0];
	list( $x, $y ) = rot( $cx, $cy, $dx - $w / 2, $dy, $deg );
	imagettftext( $im, $size, -$deg, (int) $x, (int) $y, $col, $font, $text );
}
function wrap_words( $text, $size, $font, $max ) {
	$lines = array();
	$line  = '';
	foreach ( explode( ' ', $text ) as $word ) {
		$try = trim( $line . ' ' . $word );
		$bb  = imagettfbbox( $size, 0, $font, $try );
		if ( $line && $bb[2] - $bb[0] > $max ) {
			$lines[] = $line;
			$line    = $word;
		} else {
			$line = $try;
		}
	}
	$lines[] = $line;
	return $lines;
}
function save_png( $im, $name ) {
	ob_start();
	imagepng( $im, null, 6 );
	$bits = ob_get_clean();
	imagedestroy( $im );
	return $bits;
}
/** Upload PNG bytes as an attachment once (keyed by _fb_image_key meta). */
function attach_png( $key, $bits, $title, $parent = 0, $alt = '' ) {
	$existing = get_posts( array( 'post_type' => 'attachment', 'meta_key' => '_fb_image_key', 'meta_value' => $key, 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( $existing ) {
		return $existing[0];
	}
	$up = wp_upload_bits( $key . '.png', null, $bits );
	if ( $up['error'] ) {
		say( 'upload error ' . $up['error'] );
		return 0;
	}
	$id = wp_insert_attachment( array( 'post_mime_type' => 'image/png', 'post_title' => $title, 'post_status' => 'inherit' ), $up['file'], $parent );
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	update_post_meta( $id, '_fb_image_key', $key );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt ? $alt : $title );
	return $id;
}

function box_art( $title, $line, $bg, $boxc, $accent, $deg, $seed ) {
	global $FONT_SERIF, $FONT_BOLD;
	mt_srand( $seed );
	$S  = 1000;
	$im = imagecreatetruecolor( $S, $S );
	imageantialias( $im, true );
	imagefill( $im, 0, 0, hexc( $im, $bg ) );
	$ink = hexc( $im, '#18312d' );
	// Confetti tokens in the background.
	for ( $i = 0; $i < 9; $i++ ) {
		$r = mt_rand( 18, 42 );
		imagefilledellipse( $im, mt_rand( 40, 960 ), mt_rand( 40, 960 ), $r * 2, $r * 2, hexc( $im, '#ffffff', 85 ) );
	}
	$cx = 500;
	$cy = 520;
	poly( $im, rrect( $cx + 26, $cy + 28, 600, 720, $deg ), hexc( $im, '#18312d', 95 ) );
	poly( $im, rrect( $cx, $cy, 600, 720, $deg ), $ink );
	poly( $im, rrect( $cx, $cy, 568, 688, $deg ), hexc( $im, $boxc ) );
	poly( $im, rrect( $cx, $cy + 230, 568, 150, $deg ), hexc( $im, '#f8f3e9' ) );
	// Title.
	$lines = wrap_words( strtoupper( $title ), 64, $FONT_SERIF, 460 );
	$y0    = -210 + ( 2 - count( $lines ) ) * 30;
	foreach ( $lines as $i => $l ) {
		rtext( $im, 64, $deg, $cx, $cy, 0, $y0 + $i * 84, $ink, $FONT_SERIF, $l );
	}
	list( $sx, $sy ) = rot( $cx, $cy, 0, 60, $deg );
	sparkle( $im, (int) $sx, (int) $sy, 92, hexc( $im, $accent ), $deg );
	sparkle( $im, (int) $sx, (int) $sy, 34, hexc( $im, '#f8f3e9' ), $deg + 22 );
	rtext( $im, 26, $deg, $cx, $cy, 0, 245, $ink, $FONT_BOLD, strtoupper( $line ) );
	meeple( $im, 90, 690, 150, 214, $ink );
	return save_png( $im, $title );
}

function gift_art( $amount ) {
	global $FONT_SERIF, $FONT_BOLD;
	$im = imagecreatetruecolor( 1000, 1000 );
	imagefill( $im, 0, 0, hexc( $im, '#c7ddc6' ) );
	$ink = hexc( $im, '#18312d' );
	poly( $im, rrect( 524, 524, 760, 480, -7 ), hexc( $im, '#18312d', 95 ) );
	poly( $im, rrect( 500, 500, 760, 480, -7 ), $ink );
	poly( $im, rrect( 500, 500, 732, 452, -7 ), hexc( $im, '#f2c653' ) );
	rtext( $im, 30, -7, 500, 500, 0, -120, $ink, $FONT_BOLD, 'FABLEBOARD GIFT CARD' );
	rtext( $im, 150, -7, 500, 500, 0, 90, $ink, $FONT_SERIF, '$' . $amount );
	list( $x, $y ) = rot( 500, 500, 270, 150, -7 );
	sparkle( $im, (int) $x, (int) $y, 60, hexc( $im, '#e36f56' ), -7 );
	return save_png( $im, 'gift' );
}

function scene_art( $seed, $bg ) {
	mt_srand( $seed );
	$W  = 1600;
	$H  = 1000;
	$im = imagecreatetruecolor( $W, $H );
	imagefill( $im, 0, 0, hexc( $im, $bg ) );
	$ink    = hexc( $im, '#18312d' );
	$colors = array( '#e36f56', '#f2c653', '#aab6df', '#acd29c', '#f8f3e9', '#f2c9b6' );
	// Board.
	poly( $im, rrect( 820, 520, 900, 620, -4 ), $ink );
	poly( $im, rrect( 820, 520, 870, 590, -4 ), hexc( $im, '#f8f3e9' ) );
	for ( $i = 0; $i < 7; $i++ ) {
		for ( $j = 0; $j < 5; $j++ ) {
			if ( ( $i + $j ) % 2 ) {
				list( $x, $y ) = rot( 820, 520, -360 + $i * 120, -230 + $j * 115, -4 );
				poly( $im, rrect( (int) $x, (int) $y, 96, 92, -4 ), hexc( $im, $colors[ ( $i * 3 + $j ) % 4 ] ) );
			}
		}
	}
	// Cards.
	for ( $i = 0; $i < 5; $i++ ) {
		$x = mt_rand( 80, 1520 );
		$y = mt_rand( 60, 940 );
		$d = mt_rand( -30, 30 );
		poly( $im, rrect( $x, $y, 150, 210, $d ), $ink );
		poly( $im, rrect( $x, $y, 130, 190, $d ), hexc( $im, $colors[ $i % 6 ] ) );
		sparkle( $im, $x, $y, 40, $ink, $d );
	}
	// Tokens + meeples + dice.
	for ( $i = 0; $i < 7; $i++ ) {
		$r = mt_rand( 26, 40 );
		$x = mt_rand( 300, 1300 );
		$y = mt_rand( 220, 820 );
		imagefilledellipse( $im, $x, $y, $r * 2 + 10, $r * 2 + 10, $ink );
		imagefilledellipse( $im, $x, $y, $r * 2, $r * 2, hexc( $im, $colors[ $i % 4 ] ) );
	}
	for ( $i = 0; $i < 4; $i++ ) {
		meeple( $im, mt_rand( 380, 1150 ), mt_rand( 230, 640 ), 90, 128, $i % 2 ? $ink : hexc( $im, '#e36f56' ) );
	}
	for ( $i = 0; $i < 2; $i++ ) {
		$x = mt_rand( 200, 1400 );
		$y = mt_rand( 150, 850 );
		$d = mt_rand( -25, 25 );
		poly( $im, rrect( $x, $y, 110, 110, $d ), $ink );
		poly( $im, rrect( $x, $y, 94, 94, $d ), hexc( $im, '#ffffff' ) );
		foreach ( array( array( -24, -24 ), array( 24, 24 ), array( 0, 0 ) ) as $p ) {
			list( $px, $py ) = rot( $x, $y, $p[0], $p[1], $d );
			imagefilledellipse( $im, (int) $px, (int) $py, 18, 18, $ink );
		}
	}
	return save_png( $im, 'scene' );
}

/* ------------------------------------------------------------ 4. Products */
$art = array(
	'moss-myth'        => array( '#c7ddc6', '#acd29c', '#e36f56', -6, true ),
	'little-kingdoms'  => array( '#f2c9b6', '#f2c653', '#e36f56', 5, true ),
	'night-market'     => array( '#d4d4ed', '#aab6df', '#f2c653', -5, true ),
	'small-worlds'     => array( '#f3d07d', '#e36f56', '#f8f3e9', 6, false ),
	'lantern-duel'     => array( '#18312d', '#f2c653', '#e36f56', -4, true ),
	'picnic-panic'     => array( '#c4dccc', '#f2c9b6', '#e36f56', 4, false ),
	'whisper-relay'    => array( '#f2c653', '#aab6df', '#e36f56', -6, false ),
	'tidepool-tactics' => array( '#aab6df', '#c7ddc6', '#e36f56', 5, false ),
);
$i = 0;
foreach ( $art as $slug => $a ) {
	$post = get_page_by_path( $slug, OBJECT, 'product' );
	if ( ! $post ) {
		say( "product $slug missing" );
		continue;
	}
	$product = wc_get_product( $post->ID );
	if ( ! $product->get_image_id() ) {
		$line = function_exists( 'fableboard_game_meta_line' ) ? fableboard_game_meta_line( $post->ID ) : '';
		$img  = attach_png( 'fableboard-' . $slug, box_art( $product->get_name(), $line, $a[0], $a[1], $a[2], $a[3], ++$i ), $product->get_name() . ' board game box', $post->ID, $product->get_name() . ' game box illustration' );
		$product->set_image_id( $img );
	}
	$product->set_featured( $a[4] );
	$product->set_reviews_allowed( true );
	$product->save();
	say( "product $slug image " . $product->get_image_id() . ( $a[4] ? ' featured' : '' ) );
}

/* Gift cards */
$gift_cat = term_exists( 'gift-cards', 'product_cat' );
if ( ! $gift_cat ) {
	$gift_cat = wp_insert_term( 'Gift cards', 'product_cat', array( 'slug' => 'gift-cards', 'description' => 'Let them choose their own adventure. Fableboard gift cards are emailed within one working day and work online and in store.' ) );
}
$gift_cat_id = (int) ( is_array( $gift_cat ) ? $gift_cat['term_id'] : $gift_cat );
foreach ( array( 25, 50, 100 ) as $amt ) {
	$slug = 'fableboard-gift-card-' . $amt;
	if ( get_page_by_path( $slug, OBJECT, 'product' ) ) {
		continue;
	}
	$p = new WC_Product_Simple();
	$p->set_name( 'Fableboard Gift Card — $' . $amt );
	$p->set_slug( $slug );
	$p->set_regular_price( (string) $amt );
	$p->set_virtual( true );
	$p->set_sold_individually( false );
	$p->set_short_description( 'A $' . $amt . ' gift card for games, accessories or Game Table snacks. Emailed to you within one working day, ready to forward or print.' );
	$p->set_description( '<p>Not sure which game they would love? Let them choose. Fableboard gift cards can be spent online and in our Oakland shop, never expire and can be used across several orders.</p><p>After you place your order we email you the gift card code within one working day. Forward it, print it, or tuck it inside a birthday card. To redeem it online, enter the code in the coupon box at checkout.</p>' );
	$p->set_category_ids( array( $gift_cat_id ) );
	$p->set_menu_order( 50 );
	$id = $p->save();
	$p->set_image_id( attach_png( 'fableboard-gift-card-' . $amt, gift_art( $amt ), 'Fableboard $' . $amt . ' gift card', $id ) );
	$p->save();
	say( "gift card $amt created #$id" );
}

/* Category descriptions (shown on category pages) */
$cat_desc = array(
	'strategy-games'   => 'Games to chew on: engine builders, area control and quiet puzzles that reward a plan.',
	'party-games'      => 'Big groups, loud laughs and rules you can teach in two minutes.',
	'two-player-games' => 'Head-to-head duels and cosy co-ops for a table of two.',
	'family-games'     => 'Easy to learn, fun across ages, and short enough for one more round.',
);
foreach ( $cat_desc as $slug => $d ) {
	$t = get_term_by( 'slug', $slug, 'product_cat' );
	if ( $t && ! $t->description ) {
		wp_update_term( $t->term_id, 'product_cat', array( 'description' => $d ) );
	}
}

/* ------------------------------------------------------------ 5. Pages */
function upsert_page( $slug, $title, $content, $id = 0, $template = '' ) {
	$page = $id ? get_post( $id ) : get_page_by_path( $slug );
	$data = array( 'post_type' => 'page', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $content, 'post_status' => 'publish', 'comment_status' => 'closed' );
	if ( $page ) {
		$data['ID'] = $page->ID;
		wp_update_post( $data );
		return $page->ID;
	}
	return wp_insert_post( $data );
}
function p( $html ) { return "<!-- wp:paragraph -->\n<p>$html</p>\n<!-- /wp:paragraph -->\n\n"; }
function h2( $t, $anchor = '' ) { return '<!-- wp:heading' . ( $anchor ? ' {"anchor":"' . $anchor . '"}' : '' ) . " -->\n<h2 class=\"wp-block-heading\"" . ( $anchor ? " id=\"$anchor\"" : '' ) . ">$t</h2>\n<!-- /wp:heading -->\n\n"; }
function h3( $t ) { return "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">$t</h3>\n<!-- /wp:heading -->\n\n"; }
function ul( $items ) { return "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . implode( '', array_map( fn( $i ) => "<!-- wp:list-item -->\n<li>$i</li>\n<!-- /wp:list-item -->", $items ) ) . "</ul>\n<!-- /wp:list -->\n\n"; }
function raw( $html ) { return "<!-- wp:html -->\n$html\n<!-- /wp:html -->\n\n"; }
function sc( $code ) { return "<!-- wp:shortcode -->\n$code\n<!-- /wp:shortcode -->\n\n"; }

$home_id    = upsert_page( 'home', 'Home', '' );
$stories_id = upsert_page( 'stories', 'Stories', '' );

$shop   = esc_url( wc_get_page_permalink( 'shop' ) );
$gt_id  = upsert_page(
	'game-table',
	'Game Table',
	p( 'Reserve our in-store game table for 90 minutes: a low-key afternoon, a birthday, or a guided “what should we play?” session. The table seats 2–6 people, Wednesday to Sunday, and every booking includes a <strong>$10 store credit</strong> to spend on the day.' )
	. raw( '<div class="info-cards"><div><b>90 minutes</b>Plenty of time for one big game or a few small ones.</div><div><b>$10 credit</b>Included with every booking, to spend on games or snacks.</div><div><b>200+ games</b>Borrow anything from our library shelf, or bring your own.</div></div>' )
	. h2( 'How it works' )
	. ul( array( 'Pick a date and time below. Weekdays from 4 pm, weekends from noon.', 'We hold the slot and email you within one working day to confirm.', 'Arrive five minutes early. A game guide will set up the table and teach the rules if you want.', 'Need to change plans? Cancel from your account up to 24 hours before, or just reply to the confirmation email.' ) )
	. h2( 'Events at the shop', 'events' )
	. raw( '<ul class="event-list"><li><b>Wednesdays, 6–9 pm</b><span>Learn-to-Play night: two new releases taught by our guides. Free, drop in.</span></li><li><b>Thursdays, 7–10 pm</b><span>Strategy club: longer games for experienced players. Free, drop in.</span></li><li><b>First Saturday, 11 am</b><span>Family morning: quick games for ages 6+, with juice and pastries.</span></li><li><b>Last Sunday, 2 pm</b><span>Maker meet-up: an indie designer demos a game in progress.</span></li></ul>' )
	. p( 'Events use the shop floor, not the bookable game table, so you can book the table on event nights too.' )
	. h2( 'Book the table', 'book' )
	. sc( '[fableboard_table_booking]' )
);
$contact_id = upsert_page(
	'contact',
	'Contact',
	p( 'Questions about an order, a game recommendation, or stocking your game with us? Send a message and a real person from the shop will reply within one working day.' )
	. raw( '<div class="info-cards"><div><b>Visit</b>12 Meeple Lane<br>Oakland, CA 94607</div><div><b>Opening hours</b>Wed–Fri 12–9 pm<br>Sat–Sun 10 am–9 pm<br>Closed Mon–Tue</div><div><b>Quick answers</b><a href="' . esc_url( home_url( '/shipping-returns/' ) ) . '">Shipping &amp; returns</a><br><a href="' . esc_url( home_url( '/game-table/' ) ) . '">Book the game table</a></div></div>' )
	. h2( 'Send us a message' )
	. sc( '[fableboard_contact]' )
);
$reviews_id = upsert_page(
	'reviews',
	'Reviews',
	p( 'What players say about the games on our shelves. Bought something from us? Leave a review on the game’s page in the <a href="' . $shop . '">shop</a>.' )
	. sc( '[fableboard_reviews limit="30"]' )
);

$refund_page = get_page_by_path( 'refund_returns' );
$returns_id  = upsert_page(
	'shipping-returns',
	'Shipping & Returns',
	h2( 'Shipping' )
	. ul( array( '<strong>Free US shipping</strong> on orders of $60 or more.', 'Standard US shipping is $6.50 and usually arrives in 3–5 working days.', 'International shipping is a flat $18. Delivery times vary by country, and any import duties are paid on delivery.', 'Orders placed by 1 pm Pacific, Wednesday to Sunday, leave the shop the same day.', 'Gift cards are emailed, so they never need shipping.' ) )
	. h2( 'Returns' )
	. p( 'Changed your mind? Unopened games can be returned within <strong>30 days</strong> of delivery for a full refund. Opened games can be returned within 30 days if every component is there, for store credit.' )
	. ul( array( 'Start a return through our <a href="' . esc_url( home_url( '/contact/?topic=order' ) ) . '">contact form</a> with your order number.', 'We email you a return label. Return postage is free for faulty or incorrect items and $6.50 otherwise (deducted from the refund).', 'Refunds go back to the original payment method within 5 working days of the game reaching us.' ) )
	. h2( 'Missing pieces or damaged games' )
	. p( 'If something arrives damaged or a component is missing, let us know within 30 days and we will send a replacement part or a new copy free of charge. A photo helps us sort it out faster.' ),
	$refund_page ? $refund_page->ID : 0
);
$privacy_id = upsert_page(
	'privacy-policy',
	'Privacy Policy',
	p( 'This policy explains what Fableboard (“we”) collects when you use this website and how we use it.' )
	. h2( 'What we collect' )
	. ul( array( '<strong>Orders:</strong> your name, addresses, email, phone and order history, so we can deliver your games and handle returns.', '<strong>Game Table bookings:</strong> your name, email, optional phone, group size, chosen time and any note, so we can hold and confirm your table.', '<strong>Messages:</strong> what you send through the contact form, so we can reply.', '<strong>Newsletter:</strong> your email address and the date you joined, if you sign up for Table Talk.', '<strong>Reviews:</strong> the name, rating and text you choose to publish on a product.' ) )
	. h2( 'How we use it' )
	. p( 'We use this information only to run the shop: to fulfil orders, confirm bookings, answer questions and, if you asked for it, send the newsletter. We do not sell or rent personal information. Payment on delivery means we never see or store card details on this website.' )
	. h2( 'Cookies' )
	. p( 'The site uses essential cookies to keep your cart and account signed in. We do not use advertising cookies.' )
	. h2( 'Your choices' )
	. p( 'You can unsubscribe from the newsletter at any time, cancel bookings from your account, and ask us to see, correct or delete your data through the <a href="' . esc_url( home_url( '/contact/' ) ) . '">contact form</a>. We keep order records for as long as tax law requires.' )
);
$terms_id = upsert_page(
	'terms',
	'Terms & Conditions',
	p( 'These terms apply to purchases and bookings made with Fableboard, 12 Meeple Lane, Oakland, CA 94607.' )
	. h2( 'Orders and prices' )
	. p( 'Prices are in US dollars. An order is accepted when we send the shipping confirmation; if a game turns out to be out of stock we will refund it in full. Online orders are paid on delivery or in store when you collect.' )
	. h2( 'Game Table bookings' )
	. p( 'A booking request holds the chosen slot until we confirm it by email. Bookings are for 90 minutes and up to six people. Please cancel at least 24 hours before so another group can use the table. The $10 store credit must be used on the day.' )
	. h2( 'Gift cards' )
	. p( 'Gift cards are emailed within one working day of payment, do not expire and cannot be exchanged for cash.' )
	. h2( 'Returns' )
	. p( 'See <a href="' . esc_url( home_url( '/shipping-returns/' ) ) . '">Shipping &amp; Returns</a>. Your statutory rights are not affected.' )
);

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_id );
update_option( 'page_for_posts', $stories_id );
update_option( 'wp_page_for_privacy_policy', $privacy_id );
update_option( 'woocommerce_terms_page_id', $terms_id );
update_option( 'woocommerce_refund_returns_page_id', $returns_id );
say( "pages: home $home_id stories $stories_id game-table $gt_id contact $contact_id reviews $reviews_id returns $returns_id privacy $privacy_id terms $terms_id" );

/* ------------------------------------------------------------ 6. Stories */
$story_cats = array();
foreach ( array( 'game-night-guide' => 'Game night guide', 'maker-spotlight' => 'Maker spotlight', 'beginners-corner' => 'Beginner’s corner' ) as $slug => $name ) {
	$t                   = term_exists( $slug, 'category' );
	$t                   = $t ? $t : wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
	$story_cats[ $slug ] = (int) $t['term_id'];
}
$plink = fn( $slug ) => esc_url( get_permalink( get_page_by_path( $slug, OBJECT, 'product' ) ) );
$stories = array(
	array(
		'five-games-for-a-table-of-mixed-tastes',
		'Five excellent games for a table of mixed tastes.',
		'game-night-guide',
		'#f2c9b6',
		'-45 days',
		p( 'Every game night has one: the friend who wants a brain-burner, the friend who just wants to laugh, and the friend who has never played anything newer than Monopoly. These five games keep all three of them at the table.' )
		. h3( '1. Little Kingdoms' ) . p( 'Drafting tiny castles and dragons is instantly understandable, but choosing what to pass to your neighbour gives strategic players something to chew on. <a href="' . $plink( 'little-kingdoms' ) . '">Little Kingdoms</a> plays in 30 minutes and seats five.' )
		. h3( '2. Whisper Relay' ) . p( 'The great equaliser. Nobody needs to be good at drawing, and the worse the drawings, the better the round. <a href="' . $plink( 'whisper-relay' ) . '">Whisper Relay</a> handles up to ten players.' )
		. h3( '3. Moss & Myth' ) . p( 'For the planners. Bargaining with woodland spirits adds just enough table talk that nobody disappears into their own board. Teach it in ten minutes; master it over months.' )
		. h3( '4. Picnic Panic' ) . p( 'Fifteen minutes, big gestures and a lot of shrieking. A perfect opener while everyone is still arriving.' )
		. h3( '5. Night Market' ) . p( 'Bluffing and trading put the focus on the people instead of the rules, so new players are on an equal footing straight away.' )
		. p( '<strong>Our tip:</strong> start with something short and loud, then move to the bigger game once everyone has a drink and is warmed up. Not sure where to start? <a href="' . esc_url( home_url( '/game-table/' ) ) . '">Book a guided pick</a> and we will bring the shortlist to your table.' ),
	),
	array(
		'why-a-well-made-rulebook-changes-everything',
		'Why a well-made rulebook changes everything.',
		'maker-spotlight',
		'#d4d4ed',
		'-24 days',
		p( 'We have taught hundreds of games at the Game Table, and the single biggest predictor of a good first play is not the theme or the artwork. It is the rulebook.' )
		. h2( 'What great rulebooks do' )
		. ul( array( 'They start with the goal. “You win by…” in the first paragraph saves twenty minutes of confusion.', 'They show a turn before they explain every exception.', 'They put a one-page reference on the back cover, so nobody has to flip back mid-game.', 'They are tested on strangers, not just on the designer’s friends.' ) )
		. p( 'The designers of <a href="' . $plink( 'small-worlds' ) . '">Small Worlds</a> rewrote their rules six times after blind playtests with groups who had never seen the game. The result is a book you can learn from in one read, with a solo mode explained on a single page.' )
		. h2( 'What we do about it' )
		. p( 'Every game on our shelves has been taught at least once by our staff. When the rulebook lets players down, we write a one-page quick start and tuck it in the box for free. Ask for one at the counter, or mention it in your order notes.' ),
	),
	array(
		'teach-a-new-game-in-ten-minutes',
		'How to teach a new game in ten minutes.',
		'beginners-corner',
		'#c7ddc6',
		'-9 days',
		p( 'Teaching is a skill, and the good news is that it is learnable. Our game guides follow the same five-step routine for almost every game they teach.' )
		. h3( '1. Say how to win' ) . p( 'One sentence. Everything else makes more sense once players know what they are aiming for.' )
		. h3( '2. Show the turn' ) . p( 'Play an open example turn instead of reading out options. People remember what they have seen.' )
		. h3( '3. Skip the edge cases' ) . p( 'Explain exceptions when they come up, not before. Nobody remembers rule 7.4.2 on their first turn.' )
		. h3( '4. Play a practice round' ) . p( 'Tell everyone the first round does not count. It takes the pressure off and catches misunderstandings early.' )
		. h3( '5. Hand out the reference' ) . p( 'If the game has player aids, give them out before you start, not halfway through.' )
		. p( 'Two-player games like <a href="' . $plink( 'lantern-duel' ) . '">Lantern Duel</a> and <a href="' . $plink( 'tidepool-tactics' ) . '">Tidepool Tactics</a> are great for practising: short rules, quick rounds and an opponent who is happy to replay. Want a guide to do the teaching? Book a <a href="' . esc_url( home_url( '/game-table/' ) ) . '">guided pick at the Game Table</a>.' ),
	),
);
foreach ( $stories as $k => $s ) {
	list( $slug, $title, $cat, $bg, $when, $content ) = $s;
	$existing = get_page_by_path( $slug, OBJECT, 'post' );
	$date     = wp_date( 'Y-m-d 10:00:00', strtotime( $when ) );
	$id       = wp_insert_post(
		array(
			'ID'             => $existing ? $existing->ID : 0,
			'post_type'      => 'post',
			'post_name'      => $slug,
			'post_title'     => $title,
			'post_content'   => $content,
			'post_excerpt'   => wp_trim_words( wp_strip_all_tags( $content ), 26 ),
			'post_status'    => 'publish',
			'post_date'      => $date,
			'comment_status' => 'closed',
			'post_category'  => array( $story_cats[ $cat ] ),
		)
	);
	if ( ! has_post_thumbnail( $id ) ) {
		set_post_thumbnail( $id, attach_png( 'fableboard-story-' . $slug, scene_art( 100 + $k, $bg ), $title, $id, 'Illustration of a board game table with cards, tokens and meeples' ) );
	}
	say( "story $slug #$id" );
}
foreach ( array( 'hello-world', 'sample-page' ) as $slug ) {
	foreach ( array( 'post', 'page' ) as $type ) {
		$p = get_page_by_path( $slug, OBJECT, $type );
		if ( $p && 'trash' !== $p->post_status ) {
			wp_trash_post( $p->ID );
			say( "trashed $type $slug" );
		}
	}
}

/* ------------------------------------------------------------ 7. Reviews */
$reviews = array(
	array( 'moss-myth', 'Priya S.', 5, 'Our new favourite. The spirit bargaining makes every turn feel like a little story, and my partner who usually hates strategy games asked to play again immediately.', '-60 days' ),
	array( 'moss-myth', 'Tom H.', 4, 'Gorgeous components and a clever engine. Took one game to click, then it really sang. Knocked off a star because the box insert is a bit tight.', '-33 days' ),
	array( 'little-kingdoms', 'Marisol V.', 5, 'Perfect family game. My eight-year-old beat all of us on her second try and has not let us forget it.', '-52 days' ),
	array( 'little-kingdoms', 'Dev K.', 5, 'Quick to teach, the drafting is genuinely interesting, and the little dragons are adorable. Lives on our coffee table now.', '-18 days' ),
	array( 'night-market', 'Hannah L.', 5, 'The best bluffing game we own. Every round ends with someone yelling “I KNEW it!” Ideal for five or six players.', '-40 days' ),
	array( 'small-worlds', 'Owen P.', 4, 'The solo mode alone is worth it. A calm, satisfying puzzle for a weeknight. Two-player is great too.', '-27 days' ),
	array( 'lantern-duel', 'Aisha R.', 5, 'Tense, quick and so replayable. My partner and I play three rounds every night after dinner.', '-21 days' ),
	array( 'picnic-panic', 'Grace M.', 5, 'Absolute chaos in the best way. We brought it to a family reunion and grandparents and kids were all crying with laughter.', '-15 days' ),
	array( 'whisper-relay', 'Luis F.', 5, 'The funniest party game on our shelf. Works brilliantly with people who “don’t play board games”.', '-12 days' ),
	array( 'tidepool-tactics', 'Sam W.', 4, 'An elegant little abstract with a lovely theme. Feels like chess on a beach. The currents keep it fresh every game.', '-8 days' ),
	array( 'night-market', 'Jamie R.', 5, 'The staff recommended this for our group and they nailed it. This shop sends you home with exactly the game you didn’t know you needed.', '-4 days' ),
);
foreach ( $reviews as $r ) {
	list( $slug, $author, $rating, $text, $when ) = $r;
	$post = get_page_by_path( $slug, OBJECT, 'product' );
	if ( ! $post || get_comments( array( 'post_id' => $post->ID, 'author_email' => sanitize_title( $author ) . '@example.com', 'count' => true ) ) ) {
		continue;
	}
	$date = wp_date( 'Y-m-d H:i:s', strtotime( $when ) );
	$cid  = wp_insert_comment(
		array(
			'comment_post_ID'      => $post->ID,
			'comment_author'       => $author,
			'comment_author_email' => sanitize_title( $author ) . '@example.com',
			'comment_content'      => $text,
			'comment_type'         => 'review',
			'comment_approved'     => 1,
			'comment_date'         => $date,
			'comment_date_gmt'     => get_gmt_from_date( $date ),
		)
	);
	update_comment_meta( $cid, 'rating', $rating );
	update_comment_meta( $cid, 'verified', 0 );
}
foreach ( array_keys( $art ) as $slug ) {
	$post = get_page_by_path( $slug, OBJECT, 'product' );
	if ( $post ) {
		WC_Comments::clear_transients( $post->ID );
	}
}
say( 'reviews: ' . get_comments( array( 'type' => 'review', 'count' => true ) ) );

/* ------------------------------------------------------------ 8. Coupon */
if ( ! wc_get_coupon_id_by_code( 'WELCOME10' ) ) {
	$c = new WC_Coupon();
	$c->set_code( 'WELCOME10' );
	$c->set_description( 'Newsletter welcome: 10% off a first order (not gift cards).' );
	$c->set_discount_type( 'percent' );
	$c->set_amount( 10 );
	$c->set_individual_use( true );
	$c->set_usage_limit_per_user( 1 );
	$c->set_excluded_product_categories( array( $gift_cat_id ) );
	$c->save();
	say( 'coupon WELCOME10 created' );
}

/* ------------------------------------------------------------ 9. Shipping order (free first) */
$wpdb->update( $wpdb->prefix . 'woocommerce_shipping_zone_methods', array( 'method_order' => 0 ), array( 'instance_id' => 2 ) );
$wpdb->update( $wpdb->prefix . 'woocommerce_shipping_zone_methods', array( 'method_order' => 1 ), array( 'instance_id' => 1 ) );
WC_Cache_Helper::get_transient_version( 'shipping', true );

/* ------------------------------------------------------------ 10. Menu */
$menu_name = 'Primary';
$menu      = wp_get_nav_menu_object( $menu_name );
$menu_id   = $menu ? $menu->term_id : wp_create_nav_menu( $menu_name );
if ( ! wp_get_nav_menu_items( $menu_id ) ) {
	$add = function ( $args ) use ( $menu_id ) {
		wp_update_nav_menu_item( $menu_id, 0, array_merge( array( 'menu-item-status' => 'publish' ), $args ) );
	};
	$add( array( 'menu-item-title' => 'Shop games', 'menu-item-object' => 'page', 'menu-item-object-id' => wc_get_page_id( 'shop' ), 'menu-item-type' => 'post_type' ) );
	$add( array( 'menu-item-title' => 'Game Table', 'menu-item-object' => 'page', 'menu-item-object-id' => $gt_id, 'menu-item-type' => 'post_type' ) );
	$add( array( 'menu-item-title' => 'Stories', 'menu-item-object' => 'page', 'menu-item-object-id' => $stories_id, 'menu-item-type' => 'post_type' ) );
	$add( array( 'menu-item-title' => 'Gift cards', 'menu-item-object' => 'product_cat', 'menu-item-object-id' => $gift_cat_id, 'menu-item-type' => 'taxonomy' ) );
	$add( array( 'menu-item-title' => 'Contact', 'menu-item-object' => 'page', 'menu-item-object-id' => $contact_id, 'menu-item-type' => 'post_type' ) );
}
$locations            = get_theme_mod( 'nav_menu_locations', array() );
$locations['primary'] = $menu_id;
set_theme_mod( 'nav_menu_locations', $locations );
say( "menu $menu_id assigned" );

/* ------------------------------------------------------------ 11. Rewrites */
fableboard_account_endpoint();
flush_rewrite_rules( false );
wc_delete_product_transients();
say( 'done' );
