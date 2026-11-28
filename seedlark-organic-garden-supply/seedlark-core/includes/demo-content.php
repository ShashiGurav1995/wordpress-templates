<?php
/**
 * One-click demo store: departments, certifications, ~22 products, plan products, sample reviews,
 * SEO landing pages, journal posts, menus and reading settings. Safe to run more than once.
 *
 * @package SeedlarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Departments.
 *
 * @return array slug => array( name, description )
 */
function seedlark_core_demo_categories() {
	return array(
		'soil-compost'           => array( 'Soil & Compost', 'Peat-free potting mixes, aged compost and worm castings that build living soil for raised beds and containers. Every bag is OMRI-listed or made from certified organic inputs.' ),
		'organic-fertilizers'    => array( 'Organic Fertilizers', 'OMRI-listed granular and liquid organic fertilizers for vegetables, herbs and flowers. Compare N-P-K ratios, coverage and price per feeding before you buy.' ),
		'heirloom-seeds'         => array( 'Heirloom Seeds', 'Open-pollinated, certified organic heirloom vegetable, herb and cover-crop seed — germination-tested every lot.' ),
		'seed-starting'          => array( 'Seed Starting', 'Everything to start seeds indoors: peat-free seed-starting mix, reusable cell trays and gentle feeds for strong seedlings.' ),
		'natural-pest-control'   => array( 'Natural Pest Control', 'Organic pest control that works: cold-pressed neem oil, insecticidal soap and row covers — no harsh synthetic pesticides.' ),
		'tools-gear'             => array( 'Tools & Gear', 'Hand-forged garden tools from small workshops, built to last a lifetime and be passed on.' ),
		'raised-beds-containers' => array( 'Raised Beds & Containers', 'Untreated cedar raised bed kits and breathable fabric grow pots for every size of garden, balcony to backyard.' ),
		'grow-kits'              => array( 'Grow Kits', 'Curated organic grow kits and soil tests — the easiest way to start a new bed or fix a tired one.' ),
	);
}

/**
 * Products.
 *
 * @return array
 */
function seedlark_core_demo_products() {
	// name, sku, category, regular, sale, short, certs, gardens, meta(badge,npk,size,coverage,season,autoship), featured, stock, grow guide.
	return array(
		array( 'Living Soil Raised Bed Mix', 'SL-SOIL-RB15', 'soil-compost', '24.95', '', 'Peat-free, compost-rich raised bed soil with worm castings, biochar and mycorrhizae. Ready to plant the day it arrives.', array( 'omri-listed', 'peat-free' ), array( 'raised-bed', 'in-ground' ), array( 'Best seller', '', '1.5 cu ft', 'Fills a 4×1 ft bed 4 in deep', 'all-year', 'yes' ), true, 80, 'Fill new beds to within 2 in of the top and water well. For existing beds, mix 2–3 in into the top 6 in each spring.' ),
		array( 'Peat-Free Potting Mix', 'SL-SOIL-PF12', 'soil-compost', '18.50', '', 'Light, fluffy coir-and-compost potting mix for containers, hanging baskets and houseplants.', array( 'omri-listed', 'peat-free' ), array( 'container-balcony', 'indoor' ), array( '', '', '12 qt', 'Fills two 10-in pots', 'all-year', 'yes' ), false, 60, 'Pre-moisten before filling pots. Feed with liquid kelp every 2–3 weeks once plants are established.' ),
		array( 'Riverbend Worm Castings', 'SL-SOIL-WC10', 'soil-compost', '21.00', '', 'Slow-cured worm castings from a small Vermont farm. Gentle, microbe-rich and impossible to over-apply.', array( 'omri-listed', 'plastic-free' ), array( 'raised-bed', 'container-balcony', 'in-ground' ), array( 'Maker made', '1-0-0', '10 lb', 'Top-dresses 40 sq ft', 'all-year', 'yes' ), true, 45, 'Top-dress ½ in around plants, or mix 1 part castings to 4 parts potting mix.' ),
		array( 'Aged Compost Blend', 'SL-SOIL-AC1', 'soil-compost', '14.95', '12.95', 'Screened, 12-month aged plant and manure compost to rebuild tired beds.', array( 'omri-listed' ), array( 'raised-bed', 'in-ground' ), array( '', '', '1 cu ft', 'Covers 12 sq ft 1 in deep', 'fall', 'no' ), false, 70, 'Spread 1–2 in over beds in fall or early spring and lightly fork in.' ),
		array( 'All-Purpose Granular Feed 4-4-4', 'SL-FERT-444', 'organic-fertilizers', '19.95', '', 'Balanced, slow-release organic fertilizer for vegetables, herbs and flowers.', array( 'omri-listed' ), array( 'raised-bed', 'in-ground', 'container-balcony' ), array( 'Staff pick', '4-4-4', '4 lb', 'Feeds 100 sq ft for 8 weeks', 'spring', 'yes' ), true, 90, 'Apply 1 cup per 10 sq ft at planting, then side-dress every 6–8 weeks. Water in after applying.' ),
		array( 'Liquid Kelp & Fish Feed 2-3-1', 'SL-FERT-KF', 'organic-fertilizers', '22.00', '', 'Fast-acting liquid feed with cold-processed kelp and fish hydrolysate for quick green-up.', array( 'omri-listed' ), array( 'container-balcony', 'indoor', 'raised-bed' ), array( '', '2-3-1', '32 fl oz', 'Makes 64 gallons', 'summer', 'yes' ), false, 55, 'Mix 1 tbsp per gallon of water. Feed every 2 weeks during active growth; half strength for seedlings.' ),
		array( 'Tomato & Veg Booster 3-4-6', 'SL-FERT-TV', 'organic-fertilizers', '17.95', '', 'Potassium-rich granular feed for heavy fruiting crops: tomatoes, peppers, squash and beans.', array( 'omri-listed' ), array( 'raised-bed', 'in-ground' ), array( '', '3-4-6', '4 lb', 'Feeds 80 sq ft for 6 weeks', 'summer', 'yes' ), false, 40, 'Work ¼ cup into each planting hole, then side-dress monthly from first flowers.' ),
		array( 'Bone Meal 3-15-0', 'SL-FERT-BM', 'organic-fertilizers', '12.95', '', 'Phosphorus-rich amendment for strong roots, bulbs and fall garlic.', array( 'omri-listed' ), array( 'in-ground', 'raised-bed' ), array( '', '3-15-0', '3 lb', 'Treats 50 sq ft', 'fall', 'no' ), false, 35, 'Mix 1 tsp into each bulb or garlic hole, or 1 cup per 10 sq ft before planting.' ),
		array( 'Heirloom Tomato Collection', 'SL-SEED-TOM5', 'heirloom-seeds', '16.00', '', 'Five open-pollinated favourites — Brandywine, Cherokee Purple, Sungold-type cherry, San Marzano and Green Zebra.', array( 'usda-organic', 'non-gmo' ), array( 'raised-bed', 'in-ground', 'container-balcony' ), array( 'New', '', '5 packets · ~150 seeds', '', 'spring', 'no' ), true, 120, 'Start indoors 6–8 weeks before last frost, ¼ in deep at 21–27 °C. Transplant deep — tomatoes root along the buried stem.' ),
		array( 'Culinary Herb Seed Collection', 'SL-SEED-HERB', 'heirloom-seeds', '14.00', '', 'Basil, parsley, cilantro, dill, chives and thyme — six easy herbs for pots and beds.', array( 'usda-organic', 'non-gmo' ), array( 'container-balcony', 'indoor' ), array( '', '', '6 packets', '', 'spring', 'no' ), false, 100, 'Sow cilantro and dill direct every 3 weeks for a steady supply; start basil and thyme indoors.' ),
		array( 'Crimson Clover Cover Crop Seed', 'SL-SEED-CLOVER', 'heirloom-seeds', '11.50', '', 'Nitrogen-fixing cover crop that protects bare beds over winter and feeds next season’s crops.', array( 'usda-organic', 'non-gmo' ), array( 'raised-bed', 'in-ground' ), array( '', '', '1 lb', 'Sows 500 sq ft', 'fall', 'no' ), false, 50, 'Broadcast 6–8 weeks before first frost and rake in lightly. Cut down 3 weeks before spring planting.' ),
		array( 'Peat-Free Seed Starting Mix', 'SL-START-MIX', 'seed-starting', '12.95', '', 'Fine-textured coir and compost mix that holds moisture without damping off.', array( 'omri-listed', 'peat-free' ), array( 'indoor' ), array( '', '', '8 qt', 'Fills ~4 x 72-cell trays', 'winter', 'yes' ), false, 75, 'Moisten until it feels like a wrung-out sponge before filling cells. Bottom-water to keep the surface dry.' ),
		array( 'Reusable Seed Cell Trays (2-pack)', 'SL-START-TRAY', 'seed-starting', '15.00', '', 'Heavy-duty 72-cell trays designed to last 10+ seasons — not one.', array(), array( 'indoor' ), array( '', '', '2 × 72 cells', '', 'winter', 'no' ), false, 40, 'Wash with mild soapy water between uses; dry fully before storing.' ),
		array( 'Cold-Pressed Neem Oil', 'SL-PEST-NEEM', 'natural-pest-control', '16.95', '', 'Pure cold-pressed neem for aphids, whitefly, mites and powdery mildew.', array( 'omri-listed' ), array( 'raised-bed', 'container-balcony', 'indoor', 'in-ground' ), array( 'Best seller', '', '16 fl oz', 'Makes 8 gallons of spray', 'summer', 'no' ), true, 65, 'Mix 2 tsp neem + ½ tsp mild soap per quart of warm water. Spray leaf undersides at dusk every 7 days.' ),
		array( 'Insecticidal Soap Concentrate', 'SL-PEST-SOAP', 'natural-pest-control', '13.50', '', 'Fast knock-down of soft-bodied pests with potassium salts of fatty acids.', array( 'omri-listed' ), array( 'container-balcony', 'indoor', 'raised-bed' ), array( '', '', '16 fl oz', 'Makes 6 gallons of spray', 'summer', 'no' ), false, 30, 'Spray to drip on direct contact with pests. Repeat every 5–7 days; avoid spraying in full sun.' ),
		array( 'Lightweight Row Cover Fabric', 'SL-PEST-ROW', 'natural-pest-control', '19.00', '', 'Breathable insect barrier and light frost protection for brassicas, greens and squash.', array(), array( 'raised-bed', 'in-ground' ), array( '', '', '10 × 25 ft', 'Covers two 4×8 beds', 'spring', 'no' ), false, 0, 'Drape loosely over hoops and weigh down edges. Remove from squash once it flowers for pollination.' ),
		array( 'Hand-Forged Hori-Hori Knife', 'SL-TOOL-HORI', 'tools-gear', '48.00', '', 'Carbon-steel digging knife with depth markings and an ash handle, forged in Michigan.', array( 'plastic-free' ), array( 'raised-bed', 'in-ground', 'container-balcony' ), array( 'Maker made', '', '12 in', '', 'all-year', 'no' ), true, 25, 'Wipe clean and dry after use; oil the blade lightly before winter storage.' ),
		array( 'Ash-Handle Trowel', 'SL-TOOL-TROWEL', 'tools-gear', '32.00', '', 'A narrow, stainless transplanting trowel that slices through compacted soil.', array( 'plastic-free' ), array( 'raised-bed', 'container-balcony' ), array( '', '', '11 in', '', 'all-year', 'no' ), false, 30, 'Rinse after use and rub the handle with linseed oil once a season.' ),
		array( 'Fabric Grow Pots 7-gal (5-pack)', 'SL-BED-FAB5', 'raised-beds-containers', '27.00', '', 'Breathable recycled-fabric pots that air-prune roots — perfect for tomatoes and potatoes on patios.', array(), array( 'container-balcony' ), array( '', '', '5 × 7 gal', '', 'all-year', 'no' ), false, 50, 'Fill with peat-free potting mix; water more often than plastic pots in summer.' ),
		array( 'Cedar Raised Bed Kit 4×8', 'SL-BED-CEDAR48', 'raised-beds-containers', '189.00', '169.00', 'Untreated western red cedar bed, 11 in tall, tool-free assembly in under 20 minutes.', array( 'plastic-free' ), array( 'raised-bed' ), array( 'Sale', '', '4 × 8 ft × 11 in', 'Holds ~29 cu ft of soil', 'spring', 'no' ), true, 12, 'Site in 6–8 hours of sun. Line the base with cardboard to smother grass, then fill with Living Soil mix.' ),
		array( 'Home Soil Test Kit', 'SL-KIT-SOIL', 'grow-kits', '24.00', '', 'Lab-grade test for pH, N-P-K and organic matter with a personalised organic amendment plan.', array(), array( 'raised-bed', 'in-ground' ), array( '', '', '1 kit', '', 'spring', 'no' ), false, 40, 'Sample 6 spots 6 in deep, mix, dry and mail with the prepaid envelope. Results in about 10 days.' ),
		array( 'Balcony Herb Garden Starter Kit', 'SL-KIT-HERB', 'grow-kits', '39.00', '', 'Two fabric pots, peat-free mix, six herb seed packets and liquid feed — just add sun.', array( 'peat-free' ), array( 'container-balcony' ), array( 'Gift idea', '', 'Complete kit', '', 'spring', 'no' ), false, 35, 'Place in 6+ hours of sun. Harvest little and often to keep herbs bushy.' ),
	);
}

/**
 * Sample reviews: sku => array of [author, rating, text].
 *
 * @return array
 */
function seedlark_core_demo_reviews() {
	return array(
		'SL-SOIL-RB15' => array( array( 'Dana R.', 5, 'Filled two new beds with this and the difference from last year’s big-box soil is night and day. Earthworms showed up within a month.' ), array( 'Marcus L.', 5, 'No weird sticks or plastic bits, smells like a forest floor. Will autoship every spring.' ) ),
		'SL-FERT-444'  => array( array( 'Priya S.', 5, 'Gentle, doesn’t burn, and my peppers have never looked better. Easy to measure too.' ), array( 'Tom W.', 4, 'Works well. Wish it came in a bigger bag for my allotment.' ) ),
		'SL-PEST-NEEM' => array( array( 'Alicia G.', 5, 'Cleared aphids off my kale in two applications. Strong smell for a day but then it’s gone.' ), array( 'Ben K.', 4, 'Good stuff — remember to add soap or it won’t mix.' ) ),
		'SL-SEED-TOM5' => array( array( 'Hannah P.', 5, 'Every single variety germinated. Cherokee Purple was the star of the summer.' ) ),
		'SL-SOIL-WC10' => array( array( 'Owen T.', 5, 'You can tell these are small-batch — fine, dark and alive. Seedlings loved them.' ), array( 'Jess M.', 3, 'Great quality but the bag arrived a little damp. Customer service sorted it fast.' ) ),
		'SL-TOOL-HORI' => array( array( 'Sam D.', 5, 'Beautiful tool, perfectly balanced. Used it daily for dividing perennials.' ) ),
		'SL-BED-CEDAR48' => array( array( 'Lena F.', 5, 'Went together in 15 minutes, solid and smells amazing. Second one ordered.' ) ),
		'SL-FERT-KF'   => array( array( 'Chris N.', 4, 'Fast results on my container herbs. Fishy smell fades within an hour.' ) ),
	);
}

/**
 * Run the import.
 *
 * @return array Log lines.
 */
function seedlark_core_run_demo_import() {
	$log = array();
	if ( ! class_exists( 'WC_Product_Simple' ) ) {
		return array( __( 'WooCommerce must be active.', 'seedlark-core' ) );
	}
	seedlark_core_register_taxonomies();

	// Taxonomy terms.
	$cat_ids = array();
	foreach ( seedlark_core_demo_categories() as $slug => $cat ) {
		$existing = term_exists( $slug, 'product_cat' );
		if ( $existing ) {
			$cat_ids[ $slug ] = (int) $existing['term_id'];
		} else {
			$t                = wp_insert_term( $cat[0], 'product_cat', array( 'slug' => $slug, 'description' => $cat[1] ) );
			$cat_ids[ $slug ] = is_wp_error( $t ) ? 0 : (int) $t['term_id'];
		}
	}
	$certs   = array( 'omri-listed' => 'OMRI Listed', 'usda-organic' => 'USDA Organic', 'peat-free' => 'Peat-Free', 'non-gmo' => 'Non-GMO', 'plastic-free' => 'Plastic-Free Pack' );
	$gardens = array( 'raised-bed' => 'Raised Bed', 'container-balcony' => 'Container & Balcony', 'in-ground' => 'In-Ground', 'indoor' => 'Indoor & Seed Starting' );
	foreach ( $certs as $slug => $name ) {
		if ( ! term_exists( $slug, 'sl_cert' ) ) {
			wp_insert_term( $name, 'sl_cert', array( 'slug' => $slug ) );
		}
	}
	foreach ( $gardens as $slug => $name ) {
		if ( ! term_exists( $slug, 'sl_garden' ) ) {
			wp_insert_term( $name, 'sl_garden', array( 'slug' => $slug ) );
		}
	}
	$log[] = __( 'Departments, certifications and garden types ready.', 'seedlark-core' );

	// Products.
	$created = 0;
	foreach ( seedlark_core_demo_products() as $row ) {
		list( $name, $sku, $cat, $regular, $sale, $short, $p_certs, $p_gardens, $meta, $featured, $stock, $guide ) = $row;
		if ( wc_get_product_id_by_sku( $sku ) ) {
			continue;
		}
		$product = new WC_Product_Simple();
		$product->set_name( $name );
		$product->set_sku( $sku );
		$product->set_status( 'publish' );
		$product->set_regular_price( $regular );
		if ( $sale ) {
			$product->set_sale_price( $sale );
		}
		$product->set_short_description( $short );
		$product->set_description( $short . "\n\n" . $guide );
		$product->set_category_ids( array_filter( array( $cat_ids[ $cat ] ?? 0 ) ) );
		$product->set_featured( (bool) $featured );
		$product->set_manage_stock( true );
		$product->set_stock_quantity( (int) $stock );
		$product->set_stock_status( $stock > 0 ? 'instock' : 'outofstock' );
		$product->set_reviews_allowed( true );
		$keys = array( '_seedlark_badge', '_seedlark_npk', '_seedlark_size', '_seedlark_coverage', '_seedlark_season', '_seedlark_autoship' );
		foreach ( $keys as $i => $key ) {
			$product->update_meta_data( $key, $meta[ $i ] );
		}
		$product->update_meta_data( '_seedlark_grow_guide', $guide );
		$id = $product->save();
		if ( $id ) {
			wp_set_object_terms( $id, $p_certs, 'sl_cert' );
			wp_set_object_terms( $id, $p_gardens, 'sl_garden' );
			$created++;
		}
	}
	/* translators: %d: number */
	$log[] = sprintf( __( '%d products created.', 'seedlark-core' ), $created );

	// Plan products (hidden from the catalogue, purchasable from the Pricing page).
	$plan_count = 0;
	foreach ( seedlark_core_plans() as $plan ) {
		foreach ( array( 'monthly', 'season' ) as $mode ) {
			$sku = 'season' === $mode ? $plan['sku'] . '-SEASON' : $plan['sku'];
			if ( wc_get_product_id_by_sku( $sku ) ) {
				continue;
			}
			$p = new WC_Product_Simple();
			/* translators: 1: plan name, 2: billing */
			$p->set_name( sprintf( '%1$s — %2$s', $plan['name'], 'season' === $mode ? __( 'Season prepay (3 boxes)', 'seedlark-core' ) : __( 'Monthly', 'seedlark-core' ) ) );
			$p->set_sku( $sku );
			$p->set_status( 'publish' );
			$p->set_regular_price( (string) ( 'season' === $mode ? $plan['season'] : $plan['monthly'] ) );
			$p->set_catalog_visibility( 'hidden' );
			$p->set_short_description( $plan['tagline'] . '. ' . implode( ' · ', $plan['features'] ) );
			$p->set_category_ids( array_filter( array( $cat_ids['grow-kits'] ?? 0 ) ) );
			$p->set_sold_individually( true );
			if ( $p->save() ) {
				$plan_count++;
			}
		}
	}
	/* translators: %d: number */
	$log[] = sprintf( __( '%d plan products created (hidden from catalogue).', 'seedlark-core' ), $plan_count );

	// Sample reviews (unverified — real purchases earn the Verified badge).
	$review_count = 0;
	foreach ( seedlark_core_demo_reviews() as $sku => $reviews ) {
		$pid = wc_get_product_id_by_sku( $sku );
		if ( ! $pid || get_comments( array( 'post_id' => $pid, 'type' => 'review', 'count' => true ) ) ) {
			continue;
		}
		foreach ( $reviews as $i => $r ) {
			wp_insert_comment(
				array(
					'comment_post_ID'      => $pid,
					'comment_author'       => $r[0],
					'comment_author_email' => 'demo-review-' . $review_count . '@example.com',
					'comment_content'      => $r[2],
					'comment_type'         => 'review',
					'comment_approved'     => 1,
					'comment_date'         => gmdate( 'Y-m-d H:i:s', time() - ( ( $review_count + 2 ) * 5 + $i ) * DAY_IN_SECONDS ),
					'comment_meta'         => array( 'rating' => $r[1], 'verified' => 0 ),
				)
			);
			$review_count++;
		}
		if ( class_exists( 'WC_Comments' ) ) {
			WC_Comments::clear_transients( $pid );
		}
	}
	seedlark_core_flush_review_stats();
	/* translators: %d: number */
	$log[] = sprintf( __( '%d sample reviews added.', 'seedlark-core' ), $review_count );

	// Pages.
	$pages = array(
		'home'             => array( 'Home', '', '', '' ),
		'journal'          => array( 'Grow Journal', '', '', 'Seasonal organic gardening guides, product comparisons and planting calendars.' ),
		'book-a-consult'   => array( 'Book an Organic Garden Consultation', 'page-templates/template-booking.php', '', 'Book a free 20-minute organic garden planning call, a soil test with an amendment plan, or a curbside pickup slot for your organic supplies.' ),
		'pricing'          => array( 'Organic Garden Supply Plans & Pricing', 'page-templates/template-pricing.php', '', 'Compare Autoship organic gardening subscription boxes, shipping costs and grower service prices. Save 10% on every delivery, cancel any time.' ),
		'reviews'          => array( 'Organic Gardening Supplies Reviews', 'page-templates/template-reviews.php', '', 'Read honest reviews of organic soils, fertilizers, heirloom seeds and garden tools from gardeners who grew with them.' ),
		'compare'          => array( 'Compare Organic Fertilizers, Soils & Seeds', 'page-templates/template-compare.php', '', 'Compare organic fertilizers by N-P-K and coverage, see OMRI vs USDA Organic explained, and line up any garden supplies side by side.' ),
		'track-order'      => array( 'Track Your Order', 'page-templates/template-order-status.php', '', 'Check the status of your organic garden supplies order — from packing to delivery — with your order number and email.' ),
		'shipping-returns' => array( 'Shipping, Returns & Grow Guarantee', '', "<!-- wp:heading --><h2>Shipping</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Standard carbon-neutral shipping is $6.95 and free over \$49. Orders ship within 1–2 business days in compostable or recyclable packaging. Bulky soils ship by freight; local curbside pickup is always free.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Returns</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Unopened items can be returned within 30 days for a full refund. Live plants and opened soils are covered by our Grow Guarantee instead.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>60-day Grow Guarantee</h2><!-- /wp:heading --><!-- wp:paragraph --><p>If seeds don’t germinate or a product doesn’t perform as described within 60 days, reply to your order email and we’ll replace it or refund you. No photos of sad seedlings required.</p><!-- /wp:paragraph -->", 'Shipping costs, returns and the 60-day Grow Guarantee for Seedlark organic garden supplies.' ),
	);
	$page_ids = array();
	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$page_ids[ $slug ] = $existing->ID;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $page[0],
				'post_content' => $page[2],
				'post_excerpt' => $page[3],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$page_ids[ $slug ] = $id;
			if ( $page[1] ) {
				update_post_meta( $id, '_wp_page_template', $page[1] );
			}
		}
	}
	$log[] = __( 'Home, Journal, Booking, Pricing, Reviews, Compare, Track Order and Shipping pages ready.', 'seedlark-core' );

	// Journal posts (SEO comparison angle).
	$posts = array(
		'omri-vs-usda-organic'           => array( 'OMRI Listed vs USDA Organic: What Garden Labels Really Mean', "<!-- wp:paragraph --><p>Shopping for organic garden supplies means decoding a lot of labels. Here’s the short version: <strong>OMRI Listed</strong> means an input — a fertilizer, soil amendment or pest control — is allowed in certified organic farming. <strong>USDA Organic</strong> certifies how something was grown and handled, which is why you’ll see it on seed.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Which one should you look for?</h2><!-- /wp:heading --><!-- wp:paragraph --><p>For anything you add to the soil, look for OMRI. For seeds and cover crops, look for USDA Organic. Peat-free and Non-GMO are useful extras, but they aren’t organic certifications on their own.</p><!-- /wp:paragraph -->" ),
		'how-to-compare-organic-fertilizers' => array( 'How to Compare Organic Fertilizers (Without a Chemistry Degree)', "<!-- wp:paragraph --><p>The three numbers on a bag — N-P-K — tell you the percentage of nitrogen, phosphorus and potassium. Leafy crops love nitrogen, roots and bulbs want phosphorus, and fruiting crops like tomatoes need potassium.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Look at coverage, not just price</h2><!-- /wp:heading --><!-- wp:paragraph --><p>A cheaper bag that feeds 40 sq ft can cost more per feeding than a pricier one that feeds 100 sq ft. Our comparison tool shows coverage side by side so you can see the real price per use.</p><!-- /wp:paragraph -->" ),
		'fall-garden-checklist'          => array( 'The Organic Fall Garden Checklist', "<!-- wp:list --><ul><li>Pull spent summer crops and compost the healthy ones.</li><li>Spread 1–2 in of aged compost over every bed.</li><li>Sow crimson clover or another cover crop 6–8 weeks before frost.</li><li>Plant garlic with a pinch of bone meal in each hole.</li><li>Clean, dry and oil your hand tools before winter.</li></ul><!-- /wp:list -->" ),
	);
	foreach ( $posts as $slug => $post ) {
		if ( get_page_by_path( $slug, OBJECT, 'post' ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $post[0],
				'post_content' => $post[1],
			)
		);
	}
	$log[] = __( 'Journal posts added.', 'seedlark-core' );

	// Reading settings.
	if ( ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}
	if ( ! empty( $page_ids['journal'] ) ) {
		update_option( 'page_for_posts', $page_ids['journal'] );
	}
	$tagline = get_option( 'blogdescription' );
	if ( ! $tagline || 'Just another WordPress site' === $tagline ) {
		update_option( 'blogdescription', 'Organic gardening supplies chosen by growers' );
	}
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );
	update_option( 'woocommerce_enable_review_rating', 'yes' );

	// Menus.
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( ! wp_get_nav_menu_object( 'Seedlark Departments' ) ) {
		$menu_id = wp_create_nav_menu( 'Seedlark Departments' );
		if ( ! is_wp_error( $menu_id ) ) {
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => __( 'Shop all', 'seedlark-core' ), 'menu-item-url' => wc_get_page_permalink( 'shop' ), 'menu-item-status' => 'publish' ) );
			foreach ( $cat_ids as $term_id ) {
				if ( $term_id ) {
					wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-object-id' => $term_id, 'menu-item-object' => 'product_cat', 'menu-item-type' => 'taxonomy', 'menu-item-status' => 'publish' ) );
				}
			}
			foreach ( array( 'pricing' => array( __( 'Autoship & Save', 'seedlark-core' ), 'sl-nav__highlight' ), 'book-a-consult' => array( __( 'Book a consult', 'seedlark-core' ), '' ), 'compare' => array( __( 'Compare', 'seedlark-core' ), '' ) ) as $slug => $item ) {
				if ( ! empty( $page_ids[ $slug ] ) ) {
					wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $item[0], 'menu-item-object-id' => $page_ids[ $slug ], 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-classes' => $item[1], 'menu-item-status' => 'publish' ) );
				}
			}
			$locations['primary'] = $menu_id;
		}
	}
	if ( ! wp_get_nav_menu_object( 'Seedlark Help' ) ) {
		$help_id = wp_create_nav_menu( 'Seedlark Help' );
		if ( ! is_wp_error( $help_id ) ) {
			foreach ( array( 'track-order', 'shipping-returns', 'reviews' ) as $slug ) {
				if ( ! empty( $page_ids[ $slug ] ) ) {
					wp_update_nav_menu_item( $help_id, 0, array( 'menu-item-object-id' => $page_ids[ $slug ], 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
				}
			}
			wp_update_nav_menu_item( $help_id, 0, array( 'menu-item-title' => __( 'My account', 'seedlark-core' ), 'menu-item-url' => wc_get_page_permalink( 'myaccount' ), 'menu-item-status' => 'publish' ) );
			$locations['footer'] = $help_id;
		}
	}
	set_theme_mod( 'nav_menu_locations', $locations );
	$log[] = __( 'Menus created and assigned.', 'seedlark-core' );

	seedlark_core_apply_email_branding();
	$log[] = __( 'Order email colours set to the Seedlark palette.', 'seedlark-core' );

	update_option( 'seedlark_demo_imported', gmdate( 'c' ) );
	flush_rewrite_rules();
	return $log;
}

/**
 * Apply brand colours to WooCommerce email settings.
 */
function seedlark_core_apply_email_branding() {
	foreach ( seedlark_core_email_brand_options() as $option => $value ) {
		update_option( $option, $value );
	}
}
