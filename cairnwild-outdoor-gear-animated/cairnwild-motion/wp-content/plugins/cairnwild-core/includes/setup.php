<?php
/**
 * Admin: Cairnwild → Setup. One-click starter pages, catalogue and email branding.
 *
 * @package CairnwildCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Menu.
 */
function cairnwild_setup_menu() {
	add_menu_page( __( 'Cairnwild', 'cairnwild-core' ), __( 'Cairnwild', 'cairnwild-core' ), 'manage_options', 'cairnwild-setup', 'cairnwild_setup_page', 'dashicons-palmtree', 57 );
}
add_action( 'admin_menu', 'cairnwild_setup_menu' );

/**
 * Starter categories (descriptions double as SEO copy: first paragraph = intro, rest = buying guide).
 *
 * @return array
 */
function cairnwild_starter_categories() {
	return array(
		'tents-shelter'       => array( 'Tents & Shelter', '<p>Ultralight backpacking tents, roomy family domes and storm-ready four-season shelters, each pitched in wind and rain by our guides.</p><p><strong>How to choose:</strong> match capacity to how you sleep (most couples prefer a 2P under 1.5 kg, or a 3P for comfort), choose 3-season unless you camp on snow, and compare packed size if you carry it far. Freestanding tents pitch anywhere; trekking-pole shelters save weight.</p>' ),
		'backpacks'           => array( 'Backpacks', '<p>Day packs, overnight packs and expedition haulers that carry well when they are full, not just on the shop floor.</p><p><strong>How to choose:</strong> 18–30 L suits day hikes, 40–55 L covers most overnights and lightweight multi-day trips, and 60 L+ is for winter or long resupply gaps. Torso length matters more than height, so book a free pack fitting.</p>' ),
		'sleep-systems'       => array( 'Sleep Systems', '<p>Down and synthetic sleeping bags, quilts and insulated pads, rated with honest comfort temperatures.</p><p><strong>How to choose:</strong> pick a bag rated at least 5 °C below the coldest night you expect, and pair it with a pad of R-value 4+ for shoulder seasons. Down packs smaller; synthetic stays warmer when damp.</p>' ),
		'camp-kitchen'        => array( 'Camp Kitchen', '<p>Stoves, fuel, pots and trail-ready kitchen kit, plus refills you can put on repeat delivery.</p><p><strong>How to choose:</strong> canister stoves are fast and simple; integrated systems boil fastest in wind; titanium saves grams at a price. One 230 g canister covers about two people for a three-day trip.</p>' ),
		'lighting-navigation' => array( 'Light & Navigation', '<p>Headlamps, lanterns, compasses and GPS so you can find camp, and find your way home.</p><p><strong>How to choose:</strong> 300+ lumens with a red mode covers most trips. Rechargeable lights save money and waste. Always carry a paper map and compass as backup.</p>' ),
		'hammocks'            => array( 'Hammocks', '<p>Packable hammocks, tree-friendly straps and bug nets for lazy lunches and lighter nights.</p>' ),
		'climbing'            => array( 'Climbing', '<p>Dynamic ropes, harnesses and hardware, inspected and stored to manufacturer standards.</p>' ),
		'paddle'              => array( 'Paddle & Water', '<p>Dry bags, PFDs and paddling essentials for rivers, lakes and coastlines.</p>' ),
	);
}

/**
 * Starter products. Unsplash photo ids are used for images (free to use).
 *
 * @return array
 */
function cairnwild_starter_products() {
	return array(
		array( 'CW-TNT-RL2', 'Ridgeline 2P Ultralight Tent', 'tents-shelter', 389, '', '1508873696983-2dfd5898f08b', 'A freestanding two-person tent at just 1.28 kg, with two doors, two vestibules and a fly that sheds 40 mph gusts.', array( '1.28 kg', '2 person', '', '3-season', '46 × 14 cm', '15D recycled ripstop nylon, DAC poles', 'Thru-hikes & fast-packing', 'Lifetime repair' ) ),
		array( 'CW-TNT-BC4', 'Basecamp 4P Family Dome', 'tents-shelter', 279, '', '1537225228614-56cc3556d7ed', 'Stand-up headroom, two big doors and a gear loft. The car-camping tent that turns a weekend into a tradition.', array( '3.90 kg', '4 person', '', '3-season', '64 × 22 cm', '68D polyester, aluminium poles', 'Car camping & families', '5 years' ) ),
		array( 'CW-TNT-SL2', 'Snowline 2P Mountain Tent', 'tents-shelter', 549, '', '1455496231601-e6195da1f841', 'A four-season geodesic shelter with snow skirts, a dual-wall build and guy-outs for exposed alpine camps.', array( '2.60 kg', '2 person', '', '4-season', '50 × 18 cm', '30D silnylon, DAC Featherlite poles', 'Snow, wind & alpine', 'Lifetime repair' ) ),
		array( 'CW-PCK-SB45', 'Switchback 45L Trail Pack', 'backpacks', 219, '', '1622260614153-03223fb72052', 'An adjustable-torso overnight pack with a ventilated back panel, stretch pockets and hipbelt storage you can reach on the move.', array( '1.10 kg', '45 L', '', '', '', '210D recycled nylon', 'Overnights & lightweight multi-day', 'Lifetime repair' ) ),
		array( 'CW-PCK-DB22', 'Daybreak 22L Daypack', 'backpacks', 109, '', '1547949003-9792a18a2601', 'A daypack with a hydration sleeve, padded hipbelt and a weatherproof top pocket for maps and snacks.', array( '0.62 kg', '22 L', '', '', '', 'Waxed canvas & recycled nylon', 'Day hikes & travel', '5 years' ) ),
		array( 'CW-SLP-EM20', 'Ember 20° Down Sleeping Bag', 'sleep-systems', 329, 279, '1504280390367-361c6d9f38f4', '800-fill responsibly sourced down in a mummy cut with a draft collar and a two-way zip. Warm, light and compressible.', array( '1.05 kg', 'Regular (to 183 cm)', '−7 °C comfort / −13 °C limit', '3-season', '20 × 34 cm', '800FP RDS down, 10D shell', 'Shoulder-season backpacking', 'Lifetime repair' ) ),
		array( 'CW-SLP-LF42', 'Loft R4.2 Insulated Pad', 'sleep-systems', 149, '', '1532339142463-fd0a8979791a', 'A quiet, reflective-core air pad with R-value 4.2 and a fast flat valve. Three-season warmth at 480 g.', array( '0.48 kg', '183 × 51 cm', 'R-value 4.2', '3-season', '23 × 10 cm', '30D ripstop, reflective film', 'Backpacking', '5 years' ) ),
		array( 'CW-KIT-KTI', 'Kindle Ti Stove & Pot Kit', 'camp-kitchen', 89, '', '1525811902-f2342640856e', 'A titanium canister stove nested in a 750 ml pot with a lid and folding handles. Boils 1 L in 3.5 minutes.', array( '210 g', '750 ml', '', '', '11 × 9 cm', 'Titanium', 'Solo & duo trips', '5 years' ) ),
		array( 'CW-KIT-FUEL', 'Isobutane Fuel Canister 230 g', 'camp-kitchen', 8, '', '1497906539264-eb74442e37a9', 'Isobutane-propane blend for reliable cold-weather performance. Add it to repeat delivery and never run dry.', array( '360 g (full)', '230 g fuel', '', '', '', '', 'Refills', '' ) ),
		array( 'CW-LGT-L400', 'Lumen 400 Rechargeable Lantern', 'lighting-navigation', 49, 39, '1487730116645-74489c95b41b', 'A USB-C lantern with warm and cool modes, 400 lumens, a hook and a power-bank mode for your phone.', array( '180 g', '400 lumens', '', '', '9 × 12 cm', 'Recycled ABS, silicone', 'Camp & tent light', '2 years' ) ),
		array( 'CW-HAM-DR', 'Drift Hammock & Tree Straps', 'hammocks', 79, '', '1445307806294-bff7f67ff225', 'A breathable parachute-nylon hammock with tree-friendly straps and aluminium carabiners. Sets up in 60 seconds.', array( '540 g', '1 person · 180 kg rated', '', '', '14 × 12 cm', '70D parachute nylon', 'Lunch breaks & warm nights', '5 years' ) ),
		array( 'CW-CLB-G98', 'Granite 9.8 mm Dynamic Rope 60 m', 'climbing', 239, '', '1516592673884-4a382d1124c2', 'A UIAA-certified single rope with a dry-treated sheath and middle mark, for crag days and multi-pitch routes.', array( '3.70 kg', '60 m', '', '', '', 'Nylon, dry-treated sheath', 'Sport & multi-pitch', '' ) ),
		array( 'CW-PDL-DB20', 'Riverlite 20L Dry Bag', 'paddle', 39, '', '1530866495561-507c9faab2ed', 'A roll-top dry bag with welded seams and a shoulder strap that keeps your layers dry from riverbank to campsite.', array( '210 g', '20 L', '', '', '', 'TPU-coated recycled nylon', 'Rafting, kayaking & wet trails', '2 years' ) ),
	);
}

/**
 * Starter pages.
 *
 * @return array key => [slug, title, content, excerpt]
 */
function cairnwild_starter_pages() {
	return array(
		'compare'          => array( 'compare-gear', 'Compare Outdoor Gear Side by Side', "<!-- wp:paragraph -->\n<p>Line up to four tents, packs, sleeping bags or stoves and compare what matters on the trail: trail weight, capacity, temperature rating, packed size, materials, warranty, price and real customer ratings.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:shortcode -->\n[cairnwild_compare]\n<!-- /wp:shortcode -->", 'Trail weight, capacity, temperature rating and price, all in one table.' ),
		'tent-comparison'  => array( 'best-backpacking-tents-compared', 'Best Backpacking Tents Compared (Ultralight vs. Family vs. 4-Season)', "<!-- wp:paragraph -->\n<p>Choosing a tent comes down to three trade-offs: weight, space and weather protection. We tested our three best-selling tents over 90+ trail nights. Here is how they compare.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:shortcode -->\n[cairnwild_compare category=\"tents-shelter\" limit=\"3\"]\n<!-- /wp:shortcode -->\n\n<!-- wp:heading -->\n<h2>Which tent should you buy?</h2>\n<!-- /wp:heading -->\n\n<!-- wp:list -->\n<ul><li><strong>Thru-hiking or fast-packing:</strong> Ridgeline 2P. At 1.28 kg it is the lightest freestanding option we stock.</li><li><strong>Car camping with family:</strong> Basecamp 4P. Stand-up height and two doors keep everyone sane.</li><li><strong>Snow, wind or alpine:</strong> Snowline 2P. It is a true four-season build with snow skirts.</li></ul>\n<!-- /wp:list -->\n\n<!-- wp:paragraph -->\n<p>Not sure yet? <a href=\"/rentals/\">Rent one for a weekend</a>. Your rental fee is credited if you buy within 30 days.</p>\n<!-- /wp:paragraph -->", 'Ultralight vs. family vs. four-season tents: weight, space, price and verdicts from our guides.' ),
		'rentals'          => array( 'rentals', 'Gear Rentals & Skills Clinics', "<!-- wp:paragraph -->\n<p>Try before you buy, or skip buying altogether. Rent clean, inspected gear by the day, or learn the skills with our guides. Rental fees are credited if you purchase the same item within 30 days.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:shortcode -->\n[cairnwild_rental_pricing]\n<!-- /wp:shortcode -->\n\n<!-- wp:heading -->\n<h2>Request a booking</h2>\n<!-- /wp:heading -->\n\n<!-- wp:shortcode -->\n[cairnwild_booking]\n<!-- /wp:shortcode -->", 'Rent tents, packs and complete overnight kits, or book a backcountry skills clinic.' ),
		'order-status'     => array( 'order-status', 'Track Your Order', "<!-- wp:paragraph -->\n<p>Enter the order number from your confirmation email and the email you used at checkout.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:shortcode -->\n[cairnwild_order_status]\n<!-- /wp:shortcode -->", 'See where your gear is, from packing to your doorstep.' ),
		'shipping-returns' => array( 'shipping-returns', 'Shipping, 60-Day Trail Returns & Repairs', "<!-- wp:heading -->\n<h2>Shipping</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Free standard shipping on orders over $75. Orders placed before 2 pm ship the same business day in recycled, plastic-free packaging.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>60-day trail-tested returns</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Use it outside. If it is not right within 60 days, return it for a refund or exchange. Start a return from your account or reply to your order email.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading {\"anchor\":\"repairs\"} -->\n<h2 id=\"repairs\">Lifetime repair program</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Broken zip, torn mesh or snapped pole? Our in-house workshop repairs Cairnwild gear for life: free for defects, at cost for accidents.</p>\n<!-- /wp:paragraph -->", 'Free shipping over $75, 60-day returns, and repairs for life.' ),
		'fit-guide'        => array( 'fit-guide', 'Pack & Sleeping Bag Fit Guide', "<!-- wp:paragraph -->\n<p>Fit beats features. Use these charts, or book a free 1:1 pack fitting.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>Backpack torso sizing</h2>\n<!-- /wp:heading -->\n\n<!-- wp:table -->\n<figure class=\"wp-block-table\"><table><thead><tr><th>Size</th><th>Torso length</th><th>Hip belt</th></tr></thead><tbody><tr><td>S</td><td>38–44 cm</td><td>66–91 cm</td></tr><tr><td>M</td><td>43–49 cm</td><td>76–102 cm</td></tr><tr><td>L</td><td>48–54 cm</td><td>86–117 cm</td></tr></tbody></table></figure>\n<!-- /wp:table -->\n\n<!-- wp:heading -->\n<h2>Sleeping bag length</h2>\n<!-- /wp:heading -->\n\n<!-- wp:table -->\n<figure class=\"wp-block-table\"><table><thead><tr><th>Bag</th><th>Fits up to</th></tr></thead><tbody><tr><td>Regular</td><td>183 cm / 6 ft</td></tr><tr><td>Long</td><td>198 cm / 6 ft 6 in</td></tr></tbody></table></figure>\n<!-- /wp:table -->", 'Find the right pack torso size and sleeping bag length.' ),
		'contact'          => array( 'contact', 'Contact Us', "<!-- wp:paragraph -->
<p>Gear question, order issue or repair? Talk to a real human who has slept in the tent you are asking about. We reply within one business day.</p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[cairnwild_contact]
<!-- /wp:shortcode -->

<!-- wp:heading -->
<h2>Visit the shop</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Rental pickups and free pack fittings happen at our workshop, Tuesday to Saturday, 9 am to 6 pm. <a href=\"/rentals/\">Book a fitting or rental</a> so we have your gear ready.</p>
<!-- /wp:paragraph -->", 'Questions about gear, orders, returns or repairs? Send us a message.' ),
	);
}

/**
 * Setup screen.
 */
function cairnwild_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$done   = isset( $_GET['cw_done'] ) ? sanitize_key( wp_unslash( $_GET['cw_done'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$count  = isset( $_GET['cw_count'] ) ? absint( $_GET['cw_count'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$has_wc = class_exists( 'WooCommerce' );
	$msgs   = array(
		'pages'    => __( 'Starter pages are ready, and your homepage and Field notes blog are assigned.', 'cairnwild-core' ),
		/* translators: %d products */
		'products' => sprintf( __( 'Catalogue imported: %d new products.', 'cairnwild-core' ), $count ),
		'email'    => __( 'WooCommerce emails now use the Cairnwild colours.', 'cairnwild-core' ),
		'store'    => __( 'Store essentials are set: shipping, payments, menus, policy pages, welcome coupon and Field Notes articles.', 'cairnwild-core' ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Cairnwild setup', 'cairnwild-core' ); ?></h1>
		<?php if ( $done && isset( $msgs[ $done ] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $msgs[ $done ] ); ?></p></div>
		<?php endif; ?>
		<?php if ( ! $has_wc ) : ?>
			<div class="notice notice-warning"><p><?php esc_html_e( 'Install and activate WooCommerce to enable the catalogue, cart, checkout, payments, order emails, reviews and the specs/compare/order-tracking features.', 'cairnwild-core' ); ?></p></div>
		<?php endif; ?>

		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px;max-width:1100px;margin-top:16px">
			<?php
			$cards = array(
				array( 'pages', __( '1. Create starter pages', 'cairnwild-core' ), __( 'Compare Gear, Best Tents Compared (SEO), Rentals & Clinics, Track Order, Shipping & Returns and Fit Guide. Also sets a static homepage and a "Field notes" blog page. Existing pages with the same slug are reused.', 'cairnwild-core' ), true ),
				array( 'products', __( '2. Import starter catalogue', 'cairnwild-core' ), __( '8 categories with SEO buying-guide copy and 13 products with prices, gear specs and photos (downloaded from Unsplash). Products whose SKU already exists are skipped. This can take a minute.', 'cairnwild-core' ), $has_wc ),
				array( 'email', __( '3. Brand order emails', 'cairnwild-core' ), __( 'Applies Cairnwild colours and footer text to WooCommerce emails. Status notes, tracking and review requests are added automatically.', 'cairnwild-core' ), $has_wc ),
				array( 'store', __( '4. Store essentials', 'cairnwild-core' ), __( 'US shipping zone (flat rate, free over the free-shipping threshold, workshop pickup), pay-on-delivery and bank-transfer payments, header and footer menus, published privacy and returns pages, the TRAILMAIL10 welcome coupon and three Field Notes articles. Safe to re-run: existing items are kept.', 'cairnwild-core' ), $has_wc ),
			);
			foreach ( $cards as $c ) :
				?>
				<div class="card" style="max-width:none;margin:0">
					<h2 style="margin-top:.6em"><?php echo esc_html( $c[1] ); ?></h2>
					<p><?php echo esc_html( $c[2] ); ?></p>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="cairnwild_setup">
						<input type="hidden" name="step" value="<?php echo esc_attr( $c[0] ); ?>">
						<?php wp_nonce_field( 'cairnwild_setup' ); ?>
						<?php if ( 'products' === $c[0] ) : ?>
							<p><label><input type="checkbox" name="images" value="1" checked> <?php esc_html_e( 'Download product photos', 'cairnwild-core' ); ?></label></p>
						<?php endif; ?>
						<?php submit_button( __( 'Run', 'cairnwild-core' ), 'primary', 'submit', false, $c[3] ? array() : array( 'disabled' => 'disabled' ) ); ?>
					</form>
				</div>
			<?php endforeach; ?>
		</div>

		<h2 style="margin-top:32px"><?php esc_html_e( 'Shortcodes', 'cairnwild-core' ); ?></h2>
		<table class="widefat striped" style="max-width:1100px">
			<tbody>
				<tr><td><code>[cairnwild_compare]</code></td><td><?php esc_html_e( 'Comparison table fed by the shopper’s "Compare" ticks (?ids=). Also takes ids="1,2,3" or category="tents-shelter" limit="3" for fixed SEO comparison pages.', 'cairnwild-core' ); ?></td></tr>
				<tr><td><code>[cairnwild_rental_pricing]</code></td><td><?php esc_html_e( 'Rental & clinic pricing cards. Change prices with the cairnwild_booking_services filter.', 'cairnwild-core' ); ?></td></tr>
				<tr><td><code>[cairnwild_booking]</code></td><td><?php esc_html_e( 'Booking request form with a live price estimate. Requests appear under Bookings.', 'cairnwild-core' ); ?></td></tr>
				<tr><td><code>[cairnwild_contact]</code></td><td><?php esc_html_e( 'Contact form. Messages are stored under Cairnwild → Messages and emailed to the admin address.', 'cairnwild-core' ); ?></td></tr>
				<tr><td><code>[cairnwild_order_status]</code></td><td><?php esc_html_e( 'Guest order tracking by order number + email, with tracking number and timeline.', 'cairnwild-core' ); ?></td></tr>
			</tbody>
		</table>

		<h2 style="margin-top:32px"><?php esc_html_e( 'Store database', 'cairnwild-core' ); ?></h2>
		<table class="widefat striped" style="max-width:1100px">
			<tbody>
				<?php
				foreach ( array(
					array( 'messages', __( 'Contact messages', 'cairnwild-core' ), 'cairnwild-messages' ),
					array( 'subscribers', __( 'Trail Mail subscribers', 'cairnwild-core' ), 'cairnwild-subscribers' ),
					array( 'stock_alerts', __( 'Back-in-stock alerts', 'cairnwild-core' ), 'cairnwild-stock-alerts' ),
				) as $t ) :
					?>
					<tr><td><code><?php echo esc_html( cairnwild_table( $t[0] ) ); ?></code></td><td><?php echo esc_html( $t[1] ); ?></td><td><?php echo absint( cairnwild_db_count( $t[0] ) ); ?></td><td><a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $t[2] ) ); ?>"><?php esc_html_e( 'Manage', 'cairnwild-core' ); ?></a></td></tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<p class="description"><?php echo esc_html( sprintf( /* translators: %s version */ __( 'Schema version %s. Tables are created and upgraded automatically.', 'cairnwild-core' ), get_option( 'cairnwild_db_version' ) ) ); ?></p>
	</div>
	<?php
}

/**
 * Run a setup step.
 */
function cairnwild_run_setup() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'cairnwild-core' ) );
	}
	check_admin_referer( 'cairnwild_setup' );
	$step  = isset( $_POST['step'] ) ? sanitize_key( wp_unslash( $_POST['step'] ) ) : '';
	$count = 0;

	if ( 'pages' === $step ) {
		cairnwild_setup_pages();
	} elseif ( 'products' === $step && class_exists( 'WooCommerce' ) ) {
		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 300 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions
		}
		$count = cairnwild_setup_products( ! empty( $_POST['images'] ) );
	} elseif ( 'email' === $step && class_exists( 'WooCommerce' ) ) {
		update_option( 'woocommerce_email_base_color', '#1e3a2f' );
		update_option( 'woocommerce_email_background_color', '#f3ede1' );
		update_option( 'woocommerce_email_body_background_color', '#ffffff' );
		update_option( 'woocommerce_email_text_color', '#1b211e' );
		update_option( 'woocommerce_email_footer_text', '{site_title} · Gear that earns its place in your pack. · 60-day trail returns & lifetime repairs.' );
	} elseif ( 'store' === $step && class_exists( 'WooCommerce' ) ) {
		cairnwild_setup_pages();
		cairnwild_setup_store();
	}

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'     => 'cairnwild-setup',
				'cw_done'  => $step,
				'cw_count' => $count,
			),
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_post_cairnwild_setup', 'cairnwild_run_setup' );

/**
 * Create starter pages (idempotent).
 */
function cairnwild_setup_pages() {
	$ids = get_option( 'cairnwild_pages', array() );
	$ids = is_array( $ids ) ? $ids : array();

	foreach ( cairnwild_starter_pages() as $key => $p ) {
		$existing = get_page_by_path( $p[0] );
		if ( $existing ) {
			$ids[ $key ] = $existing->ID;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $p[0],
				'post_title'   => $p[1],
				'post_content' => $p[2],
				'post_excerpt' => $p[3],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$ids[ $key ] = $id;
		}
	}
	update_option( 'cairnwild_pages', $ids );

	// Static homepage + Field notes blog page.
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		$home = get_page_by_path( 'home' );
		$home = $home ? $home->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Home', 'post_name' => 'home' ) );
		$blog = get_page_by_path( 'field-notes' );
		$blog = $blog ? $blog->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Field Notes', 'post_name' => 'field-notes' ) );
		if ( $home && ! is_wp_error( $home ) && $blog && ! is_wp_error( $blog ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home );
			update_option( 'page_for_posts', $blog );
		}
	}
	flush_rewrite_rules( false );
}

/**
 * Import categories + products. Returns number of products created.
 *
 * @param bool $with_images Download photos.
 * @return int
 */
function cairnwild_setup_products( $with_images ) {
	$term_ids = array();
	foreach ( cairnwild_starter_categories() as $slug => $cat ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term ) {
			$term_ids[ $slug ] = $term->term_id;
			continue;
		}
		$res = wp_insert_term( $cat[0], 'product_cat', array( 'slug' => $slug, 'description' => $cat[1] ) );
		if ( ! is_wp_error( $res ) ) {
			$term_ids[ $slug ] = $res['term_id'];
		}
	}

	if ( $with_images ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}

	$keys    = array_keys( cairnwild_spec_fields_static() );
	$created = 0;
	foreach ( cairnwild_starter_products() as $p ) {
		list( $sku, $name, $cat, $price, $sale, $photo, $desc, $specs ) = $p;
		if ( wc_get_product_id_by_sku( $sku ) ) {
			continue;
		}
		$product = new WC_Product_Simple();
		$product->set_name( $name );
		$product->set_sku( $sku );
		$product->set_status( 'publish' );
		$product->set_regular_price( (string) $price );
		if ( $sale ) {
			$product->set_sale_price( (string) $sale );
		}
		$product->set_short_description( $desc );
		$product->set_description( '<p>' . esc_html( $desc ) . '</p><p>Every Cairnwild product is tested for 30+ nights by our guides before we list it, and is covered by our 60-day trail-tested returns and lifetime repair program.</p>' );
		$product->set_manage_stock( true );
		$product->set_stock_quantity( wp_rand( 6, 40 ) );
		$product->set_reviews_allowed( true );
		if ( isset( $term_ids[ $cat ] ) ) {
			$product->set_category_ids( array( $term_ids[ $cat ] ) );
		}
		foreach ( $keys as $i => $key ) {
			if ( ! empty( $specs[ $i ] ) ) {
				$product->update_meta_data( $key, $specs[ $i ] );
			}
		}
		$product->update_meta_data( '_cw_guide_tested', 'yes' );
		$product_id = $product->save();

		if ( $with_images && $product_id ) {
			$url = 'https://images.unsplash.com/photo-' . $photo . '?auto=format&fit=crop&w=1200&h=1200&q=80&fm=jpg';
			$tmp = download_url( $url, 30 );
			if ( ! is_wp_error( $tmp ) ) {
				$file = array(
					'name'     => sanitize_file_name( strtolower( $sku ) ) . '.jpg',
					'tmp_name' => $tmp,
				);
				$att  = media_handle_sideload( $file, $product_id, $name );
				if ( is_wp_error( $att ) ) {
					wp_delete_file( $tmp );
				} else {
					update_post_meta( $att, '_wp_attachment_image_alt', $name );
					$product->set_image_id( $att );
					$product->save();
				}
			}
		}
		++$created;
	}
	return $created;
}

/**
 * Spec keys in a fixed order (setup must not depend on WooCommerce-only includes being loaded).
 *
 * @return array
 */
function cairnwild_spec_fields_static() {
	return array(
		'_cw_weight'   => 1,
		'_cw_capacity' => 1,
		'_cw_temp'     => 1,
		'_cw_season'   => 1,
		'_cw_packed'   => 1,
		'_cw_material' => 1,
		'_cw_best_for' => 1,
		'_cw_warranty' => 1,
	);
}
