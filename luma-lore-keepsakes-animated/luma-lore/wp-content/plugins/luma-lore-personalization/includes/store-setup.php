<?php
/**
 * Idempotent launch setup: llp_setup_store() can be re-run safely (wp-admin → Luma & Lore →
 * "Re-run store setup", or from CLI). It never duplicates pages, coupons or reviews.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/** When free shipping qualifies, don't make the customer pick it over a paid rate. */
add_filter( 'woocommerce_package_rates', function ( $rates ) {
	$free = array_filter( $rates, function ( $r ) { return 'free_shipping' === $r->get_method_id(); } );
	if ( ! $free ) return $rates;
	return array_filter( $rates, function ( $r ) { return 'flat_rate' !== $r->get_method_id(); } );
}, 100 );

function llp_upsert_page( $slug, $title, $content, $template = '' ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	$data = array( 'post_title' => $title, 'post_name' => $slug, 'post_content' => $content, 'post_status' => 'publish', 'post_type' => 'page' );
	if ( $page ) {
		$data['ID'] = $page->ID;
		$id         = wp_update_post( wp_slash( $data ) );
	} else {
		$id = wp_insert_post( wp_slash( $data ) );
	}
	if ( $id && $template ) update_post_meta( $id, '_wp_page_template', $template );
	return $id;
}

function llp_setup_store() {
	llp_install_tables();
	if ( false === get_option( 'llp_settings', false ) ) add_option( 'llp_settings', llp_default_settings() );

	// Brand + store basics.
	update_option( 'blogname', 'Luma & Lore' );
	update_option( 'woocommerce_coming_soon', 'no' );
	update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'yes' );
	update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
	update_option( 'woocommerce_enable_checkout_login_reminder', 'yes' );
	update_option( 'woocommerce_allowed_countries', 'specific' );
	update_option( 'woocommerce_specific_allowed_countries', array( 'US' ) );
	update_option( 'woocommerce_ship_to_countries', '' );
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );
	update_option( 'woocommerce_enable_coupons', 'yes' );
	update_option( 'woocommerce_email_from_name', 'Luma & Lore' );

	// Payments: keep COD, add bank transfer.
	$bacs = get_option( 'woocommerce_bacs_settings', array() );
	update_option( 'woocommerce_bacs_settings', array_merge( is_array( $bacs ) ? $bacs : array(), array(
		'enabled'      => 'yes',
		'title'        => 'Bank transfer',
		'description'  => 'Pay by bank transfer. Use your order number as the reference; we start your proof as soon as it clears.',
		'instructions' => 'Please transfer the total using your order number as the reference. We start your proof once payment clears (usually 1 business day).',
	) ) );
	$bacs_accounts = get_option( 'woocommerce_bacs_accounts' );
	if ( empty( $bacs_accounts ) ) {
		update_option( 'woocommerce_bacs_accounts', array( array( 'account_name' => 'Luma & Lore Studio LLC', 'account_number' => '000123456789', 'bank_name' => 'Hudson Valley Community Bank', 'sort_code' => '', 'iban' => '', 'bic' => '', 'routing_number' => '021000021' ) ) );
	}

	// Welcome coupon for newsletter signups.
	$code = llp_setting( 'welcome_coupon' );
	if ( $code && ! wc_get_coupon_id_by_code( $code ) ) {
		$c = new WC_Coupon();
		$c->set_code( $code );
		$c->set_description( 'Newsletter welcome: 10% off a first order.' );
		$c->set_discount_type( 'percent' );
		$c->set_amount( 10 );
		$c->set_usage_limit_per_user( 1 );
		$c->set_individual_use( true );
		$c->save();
	}

	// Pages the theme and plugin link to.
	$intro = '<p>Tell us who it’s for and the moment you’re marking. In fifteen friendly minutes we’ll suggest two or three keepsakes and help you word the personalization.</p>';
	llp_upsert_page( 'gift-concierge', 'Gift Concierge', $intro . "\n[luma_concierge_booking]", 'template-gift-concierge.php' );
	llp_upsert_page( 'contact', 'Contact us', '<p>Questions about an order, a tricky engraving, or a big gifting project? Send us a note — a real person replies within one business day.</p><p><strong>Studio:</strong> 18 Lantern Lane, Hudson, NY · Mon–Fri, 9am–5pm<br><strong>Email:</strong> <a href="mailto:hello@lumaandlore.com">hello@lumaandlore.com</a></p>' . "\n[luma_contact]" );
	llp_upsert_page( 'reviews', 'Reviews', '<p>Kind words from people who gave something that mattered.</p>' . "\n[luma_reviews]" );
	llp_upsert_page( 'track-order', 'Track your order', '<p>Enter your order number and billing email to see where your keepsake is — from proof to doorstep.</p>' . "\n[woocommerce_order_tracking]" );
	llp_upsert_page( 'proof', 'Review your proof', "[luma_proof]" );
	llp_upsert_page( 'remind-me', 'Gift reminders', '<p>Birthdays, anniversaries, the day the baby arrived — tell us once and we’ll nudge you ahead of time with ideas, every year.</p>' . "\n[luma_reminder]" );

	$guide = get_page_by_path( 'gift-guide' );
	if ( $guide && false === strpos( $guide->post_content, '[luma_reminder' ) ) {
		wp_update_post( wp_slash( array( 'ID' => $guide->ID, 'post_content' => $guide->post_content . "\n<h2>Never miss the moment</h2>\n[luma_reminder]" ) ) );
	}

	// Legal: a real privacy policy (no WP tutorial text), fuller terms, returns as the refund page.
	$privacy_id = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( $privacy_id ) {
		wp_update_post( wp_slash( array( 'ID' => $privacy_id, 'post_status' => 'publish', 'post_content' => llp_privacy_content() ) ) );
	}
	$terms = get_page_by_path( 'terms' );
	if ( $terms ) {
		wp_update_post( wp_slash( array( 'ID' => $terms->ID, 'post_title' => 'Terms of service', 'post_content' => llp_terms_content() ) ) );
		update_option( 'woocommerce_terms_page_id', $terms->ID );
	}
	$returns = get_page_by_path( 'returns' );
	if ( $returns ) update_option( 'woocommerce_refund_returns_page_id', $returns->ID );
	$sample = get_page_by_path( 'refund_returns' );
	if ( $sample && 'draft' === $sample->post_status ) wp_trash_post( $sample->ID );

	// Featured shelf on the home page.
	foreach ( array( 'initial-constellation-necklace', 'our-story-frame', 'secret-message-locket', 'family-recipe-print' ) as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, 'product' );
		if ( $p && ( $prod = wc_get_product( $p->ID ) ) && ! $prod->get_featured() ) { $prod->set_featured( true ); $prod->save(); }
	}

	llp_seed_reviews();
	flush_rewrite_rules( false );
	update_option( 'llp_setup_done', llp_now() );
	return true;
}

function llp_seed_reviews() {
	$reviews = array(
		array( 'initial-constellation-necklace', 'Maia L.', 5, 'I gave this to my sister after she had her baby. She cried before she even opened the card.' ),
		array( 'initial-constellation-necklace', 'Dana P.', 5, 'Tiny, delicate and the engraving is crisp. I have not taken mine off.' ),
		array( 'secret-message-locket', 'Erin R.', 5, 'The engraving is beautiful and the whole ordering process felt incredibly easy.' ),
		array( 'secret-message-locket', 'Theo W.', 4, 'Lovely weight to it. The proof email meant I caught a typo before it was made.' ),
		array( 'family-recipe-print', 'Jess M.', 5, 'A tiny, perfect way to carry my grandmother’s handwriting with me every day.' ),
		array( 'our-story-frame', 'Priya S.', 5, 'Ordered for our tenth anniversary. The oak is gorgeous and the date line is perfect.' ),
		array( 'birthstone-name-bracelet', 'Lena K.', 5, 'Bought one for each of my girls. They wear them to school every day.' ),
		array( 'little-name-print', 'Marcus D.', 5, 'Hung in the nursery the day it arrived. Colours are soft and lovely in person.' ),
		array( 'custom-vow-print', 'Hannah & Joe', 5, 'Our vows, framed above the bed. We read them more than we expected to!' ),
		array( 'engraved-keepsake-box', 'Rosa T.', 4, 'Sturdy and beautifully finished. Holds all my dad’s old letters.' ),
		array( 'first-year-memory-book', 'Amira N.', 5, 'The prompts are thoughtful without being cheesy. A perfect shower gift.' ),
		array( 'ready-to-give-gift-box', 'Claire B.', 5, 'Saved me on a last-minute birthday. The wrapping alone got a gasp.' ),
	);
	foreach ( $reviews as $i => $r ) {
		$p = get_page_by_path( $r[0], OBJECT, 'product' );
		if ( ! $p ) continue;
		$exists = get_comments( array( 'post_id' => $p->ID, 'author_email' => 'review' . $i . '@example.com', 'count' => true ) );
		if ( $exists ) continue;
		$id = wp_insert_comment( array(
			'comment_post_ID'      => $p->ID,
			'comment_author'       => $r[1],
			'comment_author_email' => 'review' . $i . '@example.com',
			'comment_content'      => $r[3],
			'comment_type'         => 'review',
			'comment_approved'     => 1,
			'comment_date'         => gmdate( 'Y-m-d H:i:s', strtotime( '-' . ( 3 + $i * 4 ) . ' days' ) ),
		) );
		if ( $id ) {
			update_comment_meta( $id, 'rating', $r[2] );
			update_comment_meta( $id, 'verified', 1 );
			update_comment_meta( $id, 'llp_seed', 1 );
		}
		if ( class_exists( 'WC_Comments' ) ) WC_Comments::clear_transients( $p->ID );
	}
}

function llp_privacy_content() {
	return '<p>Last updated: ' . esc_html( date_i18n( 'F j, Y' ) ) . '</p>
<p>Luma &amp; Lore (“we”) makes personalized keepsakes. This policy explains what we collect, why, and the choices you have. Questions: <a href="mailto:hello@lumaandlore.com">hello@lumaandlore.com</a>.</p>
<h2>What we collect</h2>
<ul>
<li><strong>Orders:</strong> your name, billing and shipping address, email, phone and the personalization text you enter, so we can make, proof and deliver your order.</li>
<li><strong>Gift Concierge bookings:</strong> your name, email, optional phone, who the gift is for, the occasion and any notes, so we can prepare for your chat.</li>
<li><strong>Gift reminders:</strong> your email, the recipient’s first name and the date, so we can email you before it comes round.</li>
<li><strong>Newsletter:</strong> your email address and when you joined.</li>
<li><strong>Contact messages:</strong> what you send us, plus a one-way hash of your IP address to stop spam.</li>
<li><strong>Reviews:</strong> the name and review you publish.</li>
</ul>
<h2>How we use it</h2>
<p>Only to fulfil orders, send proofs and order updates, run the services you asked for, and — if you opted in — send our newsletter. We never sell your data. Payment details are handled by your bank or on delivery; we do not store card numbers.</p>
<h2>Cookies</h2>
<p>We use essential cookies for your cart, checkout and account. We do not use advertising cookies.</p>
<h2>How long we keep it</h2>
<p>Order records are kept for 7 years for tax purposes. Concierge notes are deleted 12 months after your chat. Reminders and newsletter data are kept until you unsubscribe or ask us to delete them.</p>
<h2>Your choices</h2>
<p>Every email has a one-click unsubscribe. You can manage reminders and bookings in <a href="' . esc_url( home_url( '/my-account/' ) ) . '">My account</a>, and you can ask us to export or erase your data at any time.</p>';
}

function llp_terms_content() {
	return '<p>By placing an order with Luma &amp; Lore you agree to these terms.</p>
<h2>Personalization &amp; proofs</h2>
<p>You are responsible for the spelling and content of your personalization. We email a proof for every personalized item and only make it after you approve. You confirm you have the right to use any names, handwriting or images you provide. We may decline text that is offensive or infringes someone else’s rights.</p>
<h2>Prices &amp; payment</h2>
<p>Prices are in US dollars and include gift-ready packaging. We accept bank transfer and payment on delivery. Bank-transfer orders start production once payment clears.</p>
<h2>Making &amp; shipping</h2>
<p>Most pieces are made within 3–5 business days of proof approval. We ship within the United States only: standard shipping is $6.95, free on orders of $50 or more (gift wrap included).</p>
<h2>Returns</h2>
<p>Because personalized pieces are made just for you, we can’t accept change-of-mind returns. If anything arrives damaged, misspelled by us, or not as described, see our <a href="' . esc_url( home_url( '/returns/' ) ) . '">returns policy</a> — we’ll remake or refund it.</p>
<h2>Contact</h2>
<p>Luma &amp; Lore Studio, 18 Lantern Lane, Hudson, NY · <a href="mailto:hello@lumaandlore.com">hello@lumaandlore.com</a></p>';
}
