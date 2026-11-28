<?php
/**
 * Tools → Plumbline setup: one-click demo store (catalogue, pages, menus, guides,
 * shipping), demo-review removal and newsletter export.
 *
 * @package PlumblineCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_management_page( __( 'Plumbline setup', 'plumbline-core' ), __( 'Plumbline setup', 'plumbline-core' ), 'manage_options', 'plumbline-setup', 'plumbline_core_setup_page' );
	}
);

/* -------------------------------------------------------------------------
 * Demo data
 * ---------------------------------------------------------------------- */

/**
 * Product categories.
 *
 * @return array slug => [name, description]
 */
function plumbline_core_demo_categories() {
	return array(
		'chairs'         => array( __( 'Ergonomic Chairs', 'plumbline-core' ), __( 'Ergonomic office chairs for the home, each with a published user-height range, adjustable lumbar support and a 12-year warranty. Compare seat height, depth and capacity, then try one at home for 30 nights.', 'plumbline-core' ) ),
		'standing-desks' => array( __( 'Standing Desks', 'plumbline-core' ), __( 'Quiet dual-motor sit-stand desks with memory presets and anti-collision. Choose a height range that reaches true elbow height for you, sitting and standing.', 'plumbline-core' ) ),
		'monitor-arms'   => array( __( 'Monitor Arms', 'plumbline-core' ), __( 'Gas-spring monitor arms that put the top of your screen at eye level and free up desk space. Single and dual options for 17–34″ displays.', 'plumbline-core' ) ),
		'keyboards-mice' => array( __( 'Keyboards & Mice', 'plumbline-core' ), __( 'Split, tented keyboards and vertical mice that keep wrists and forearms in a neutral position during long typing days.', 'plumbline-core' ) ),
		'footrests-mats' => array( __( 'Footrests & Mats', 'plumbline-core' ), __( 'Rocking footrests and anti-fatigue standing mats that keep your legs moving and support shorter users at standard-height desks.', 'plumbline-core' ) ),
		'lighting'       => array( __( 'Task Lighting', 'plumbline-core' ), __( 'Glare-free, dimmable task lamps with adjustable colour temperature to reduce eye strain at the desk.', 'plumbline-core' ) ),
		'accessories'    => array( __( 'Stands & Accessories', 'plumbline-core' ), __( 'Laptop stands, lumbar cushions and small upgrades that fix posture without replacing your furniture.', 'plumbline-core' ) ),
		'kits'           => array( __( 'Ergonomic Kits', 'plumbline-core' ), __( 'Bundled home-office setups priced below the sum of their parts, each with a free fit session.', 'plumbline-core' ) ),
	);
}

/**
 * Body-focus terms.
 *
 * @return array slug => [name, description]
 */
function plumbline_core_demo_focus() {
	return array(
		'neck-shoulders'   => array( __( 'Neck & shoulders', 'plumbline-core' ), __( 'Ergonomic products for neck and shoulder strain at a home desk: monitor arms and laptop stands that raise screens to eye level, plus chairs with proper upper-back support.', 'plumbline-core' ) ),
		'lower-back'       => array( __( 'Lower back', 'plumbline-core' ), __( 'Ergonomic chairs, lumbar cushions and sit-stand desks that support the natural curve of your lower back through long working days.', 'plumbline-core' ) ),
		'wrists-hands'     => array( __( 'Wrists & hands', 'plumbline-core' ), __( 'Split keyboards, vertical mice and correct desk height to reduce wrist extension and forearm tension.', 'plumbline-core' ) ),
		'legs-circulation' => array( __( 'Legs & circulation', 'plumbline-core' ), __( 'Standing desks, rocking footrests and anti-fatigue mats that keep you moving and improve circulation while you work.', 'plumbline-core' ) ),
		'eyes-focus'       => array( __( 'Eyes & focus', 'plumbline-core' ), __( 'Task lighting and monitor positioning tools that reduce glare and eye strain during screen work.', 'plumbline-core' ) ),
	);
}

/**
 * Products.
 *
 * @return array
 */
function plumbline_core_demo_products() {
	$p = function ( $sku, $name, $cat, $regular, $sale, $focus, $featured, $meta, $short, $desc ) {
		return compact( 'sku', 'name', 'cat', 'regular', 'sale', 'focus', 'featured', 'meta', 'short', 'desc' );
	};
	return array(
		$p(
			'PL-CH-PLUMB', 'Plumb Task Chair', 'chairs', 649, '', array( 'lower-back', 'neck-shoulders' ), true,
			array( '_pl_fit_min_cm' => 157, '_pl_fit_max_cm' => 193, '_pl_height_range' => 'Seat 42–54 cm', '_pl_capacity' => '136 kg / 300 lb', '_pl_adjustments' => 9, '_pl_dimensions' => 'W 68 × D 66 × H 104–124 cm', '_pl_materials' => 'Recycled-nylon frame, knitted 3D mesh, aluminium base', '_pl_assembly_min' => 10, '_pl_warranty_years' => 12, '_pl_trial_nights' => 30, '_pl_best_for' => 'All-day focused work', '_pl_badge' => 'Editor’s pick', '_pl_illustration' => 'chair' ),
			'Our flagship task chair: height-adjustable lumbar, sliding seat depth and a tilt that follows you instead of fighting you.',
			'<p>The Plumb Task Chair is built around one idea: support should move with you. A height-adjustable lumbar pad meets the curve of your lower back, the seat slides 6 cm to fit your thigh length, and the synchro-tilt keeps your feet planted as you recline.</p><ul><li>9 adjustment points including 4D armrests</li><li>Breathable knitted mesh back, high-resilience foam seat</li><li>Every part replaceable — casters, gas lift, pads, mesh</li></ul>'
		),
		$p(
			'PL-CH-KEEL', 'Keel Mesh Chair', 'chairs', 479, 429, array( 'lower-back' ), true,
			array( '_pl_fit_min_cm' => 152, '_pl_fit_max_cm' => 185, '_pl_height_range' => 'Seat 40–51 cm', '_pl_capacity' => '120 kg / 265 lb', '_pl_adjustments' => 6, '_pl_dimensions' => 'W 63 × D 60 × H 98–112 cm', '_pl_materials' => 'Steel frame, mesh back, recycled-PET fabric seat', '_pl_assembly_min' => 8, '_pl_warranty_years' => 12, '_pl_trial_nights' => 30, '_pl_best_for' => 'Smaller rooms & shorter frames', '_pl_illustration' => 'chair' ),
			'A compact, lighter chair with fixed lumbar and a lower seat — ideal for smaller rooms and shorter frames.',
			'<p>Keel packs the essentials into a smaller footprint: a fixed, well-placed lumbar curve, a lower minimum seat height for shorter users, and simple controls you will actually use.</p><ul><li>Seat lowers to 40 cm — feet flat without a footrest for most</li><li>Weighted tilt with lock</li><li>Ships 90% assembled</li></ul>'
		),
		$p(
			'PL-CH-PLUMB-T', 'Plumb Task Chair Tall', 'chairs', 699, '', array( 'lower-back', 'neck-shoulders' ), false,
			array( '_pl_fit_min_cm' => 178, '_pl_fit_max_cm' => 205, '_pl_height_range' => 'Seat 47–60 cm', '_pl_capacity' => '159 kg / 350 lb', '_pl_adjustments' => 9, '_pl_dimensions' => 'W 70 × D 70 × H 112–134 cm', '_pl_materials' => 'Reinforced recycled-nylon frame, knitted 3D mesh', '_pl_assembly_min' => 10, '_pl_warranty_years' => 12, '_pl_trial_nights' => 30, '_pl_best_for' => 'Taller people', '_pl_illustration' => 'chair' ),
			'The Plumb, re-proportioned for taller people: deeper seat, taller back, longer gas lift.',
			'<p>Taller users often perch on the front edge of standard chairs. The Tall version adds 4 cm of seat depth, a taller backrest and a longer gas lift so your thighs are supported and your lumbar lands in the right place.</p>'
		),
		$p(
			'PL-DK-LEDGER', 'Ledger Standing Desk', 'standing-desks', 799, '', array( 'legs-circulation', 'lower-back', 'wrists-hands' ), true,
			array( '_pl_fit_min_cm' => 150, '_pl_fit_max_cm' => 200, '_pl_height_range' => '64–129 cm', '_pl_capacity' => '125 kg / 275 lb', '_pl_adjustments' => 4, '_pl_dimensions' => 'Top 140 × 70 cm', '_pl_materials' => 'FSC oak veneer or linoleum top, steel dual-motor frame', '_pl_assembly_min' => 25, '_pl_warranty_years' => 10, '_pl_trial_nights' => 30, '_pl_best_for' => 'Daily sit-stand switching', '_pl_illustration' => 'desk' ),
			'A whisper-quiet dual-motor sit-stand desk with 4 memory presets and a range that suits almost everyone.',
			'<p>Ledger rises from 64 to 129 cm in under 20 seconds at 45 dB. Save your sitting and standing heights to presets and switching becomes a habit, not a chore.</p><ul><li>Dual motors, anti-collision, child lock</li><li>Integrated cable tray</li><li>Top options: oak veneer or linoleum</li></ul>'
		),
		$p(
			'PL-DK-COMPACT', 'Ledger Compact Desk', 'standing-desks', 549, '', array( 'legs-circulation' ), false,
			array( '_pl_fit_min_cm' => 155, '_pl_fit_max_cm' => 190, '_pl_height_range' => '70–118 cm', '_pl_capacity' => '80 kg / 175 lb', '_pl_adjustments' => 4, '_pl_dimensions' => 'Top 110 × 60 cm', '_pl_materials' => 'Linoleum top, steel single-motor frame', '_pl_assembly_min' => 20, '_pl_warranty_years' => 10, '_pl_trial_nights' => 30, '_pl_best_for' => 'Small rooms & laptop setups', '_pl_illustration' => 'desk' ),
			'Sit-stand for small spaces: 110 cm wide, single quiet motor, the same four presets.',
			'<p>For box rooms, bedrooms and corners. Ledger Compact keeps the presets and the quiet motor in a frame that fits where a full desk will not.</p>'
		),
		$p(
			'PL-AR-HALO', 'Halo Monitor Arm', 'monitor-arms', 189, '', array( 'neck-shoulders', 'eyes-focus' ), true,
			array( '_pl_height_range' => '0–52 cm lift', '_pl_capacity' => '2–9 kg per screen', '_pl_adjustments' => 5, '_pl_dimensions' => 'Reach up to 63 cm', '_pl_materials' => 'Die-cast aluminium, steel clamp', '_pl_assembly_min' => 15, '_pl_warranty_years' => 10, '_pl_best_for' => 'One 17–34″ screen', '_pl_illustration' => 'arm' ),
			'A gas-spring arm that floats one screen exactly where your eyes want it.',
			'<p>Raise the top of your screen to eye level and set it an arm’s length away. Halo clamps or grommet-mounts to desks up to 9 cm thick and moves with a fingertip.</p>'
		),
		$p(
			'PL-AR-DUO', 'Duo Monitor Arm', 'monitor-arms', 289, '', array( 'neck-shoulders', 'eyes-focus' ), false,
			array( '_pl_height_range' => '0–50 cm lift', '_pl_capacity' => '2–8 kg per screen', '_pl_adjustments' => 8, '_pl_dimensions' => 'Reach up to 60 cm each', '_pl_materials' => 'Die-cast aluminium, steel clamp', '_pl_assembly_min' => 20, '_pl_warranty_years' => 10, '_pl_best_for' => 'Two screens side by side', '_pl_illustration' => 'arm' ),
			'Two independent gas-spring arms on one pole — align dual screens perfectly.',
			'<p>Mismatched screen heights pull your neck all day. Duo lets you level two monitors and angle them into a gentle curve around you.</p>'
		),
		$p(
			'PL-KB-HINGE', 'Hinge Split Keyboard', 'keyboards-mice', 159, '', array( 'wrists-hands' ), false,
			array( '_pl_adjustments' => 3, '_pl_dimensions' => '2 × 18 × 14 cm halves', '_pl_materials' => 'Recycled aluminium, PBT keycaps', '_pl_warranty_years' => 2, '_pl_best_for' => 'Typing-heavy work', '_pl_illustration' => 'keyboard' ),
			'A split, tentable low-profile keyboard that lets your shoulders open and wrists straighten.',
			'<p>Position each half at shoulder width and tent up to 12° to reduce forearm rotation. Wireless, three devices, rechargeable via USB-C.</p>'
		),
		$p(
			'PL-MS-PEBBLE', 'Pebble Vertical Mouse', 'keyboards-mice', 79, '', array( 'wrists-hands' ), false,
			array( '_pl_adjustments' => 1, '_pl_materials' => 'Soft-touch recycled plastic', '_pl_warranty_years' => 2, '_pl_best_for' => 'Wrist & forearm strain', '_pl_illustration' => 'mouse' ),
			'A 57° vertical mouse that keeps your forearm in a handshake position.',
			'<p>Most mice twist the forearm flat. Pebble keeps it at a relaxed 57° handshake angle — available in right- and left-handed versions.</p>'
		),
		$p(
			'PL-FR-ROCKER', 'Rocker Footrest', 'footrests-mats', 89, '', array( 'legs-circulation' ), false,
			array( '_pl_height_range' => '8–14 cm', '_pl_adjustments' => 2, '_pl_materials' => 'Cork top, recycled-plastic base', '_pl_warranty_years' => 5, '_pl_best_for' => 'Shorter users & high desks', '_pl_illustration' => 'footrest' ),
			'A cork-topped rocking footrest that keeps your legs gently moving.',
			'<p>When your desk is fixed and your feet do not reach the floor, a footrest fixes the chain. Rocker adds gentle movement to help circulation through long sitting stretches.</p>'
		),
		$p(
			'PL-MT-GROUND', 'Ground Standing Mat', 'footrests-mats', 99, '', array( 'legs-circulation' ), false,
			array( '_pl_dimensions' => '90 × 55 × 2 cm', '_pl_materials' => 'Natural rubber, cork surface', '_pl_warranty_years' => 3, '_pl_best_for' => 'Standing more than an hour a day', '_pl_illustration' => 'mat' ),
			'A contoured anti-fatigue mat with ridges that invite micro-movement while you stand.',
			'<p>Standing still is nearly as hard on the body as sitting still. Ground’s contoured terrain encourages small shifts in stance that keep you comfortable longer.</p>'
		),
		$p(
			'PL-LP-LUMEN', 'Lumen Task Lamp', 'lighting', 129, '', array( 'eyes-focus' ), false,
			array( '_pl_adjustments' => 4, '_pl_materials' => 'Aluminium, linen-finish diffuser', '_pl_warranty_years' => 5, '_pl_best_for' => 'Late days & video calls', '_pl_illustration' => 'lamp' ),
			'An asymmetric, glare-free task lamp with dimming and 2700–5000 K colour control.',
			'<p>Lumen throws light across your desk instead of into your eyes or onto your screen. Warm it down for evenings, cool it up for detail work.</p>'
		),
		$p(
			'PL-AC-TILT', 'Tilt Laptop Stand', 'accessories', 69, '', array( 'neck-shoulders' ), false,
			array( '_pl_height_range' => '12–28 cm', '_pl_capacity' => 'Up to 8 kg', '_pl_adjustments' => 2, '_pl_materials' => 'Recycled aluminium', '_pl_warranty_years' => 5, '_pl_best_for' => 'Laptop-only setups', '_pl_illustration' => 'stand' ),
			'Lifts your laptop screen to eye level and folds flat for the bag.',
			'<p>Pair with a separate keyboard and mouse and your laptop becomes a proper workstation — no more looking down for eight hours.</p>'
		),
		$p(
			'PL-AC-CURVE', 'Curve Lumbar Cushion', 'accessories', 49, '', array( 'lower-back' ), false,
			array( '_pl_dimensions' => '36 × 30 × 9 cm', '_pl_materials' => 'Memory foam, washable recycled-PET cover', '_pl_warranty_years' => 2, '_pl_best_for' => 'Upgrading an existing chair', '_pl_illustration' => 'cushion' ),
			'A strap-on lumbar cushion that adds proper lower-back support to any chair.',
			'<p>Not ready for a new chair? Curve straps to almost any backrest and fills the gap behind your lower back.</p>'
		),
		$p(
			'PL-KIT-LAPTOP', 'Laptop Reset Kit', 'kits', 307, 269, array( 'neck-shoulders', 'wrists-hands' ), false,
			array( '_pl_best_for' => 'Laptop-only workers', '_pl_illustration' => 'stand', '_pl_badge' => 'Kit' ),
			'Tilt Laptop Stand, Hinge Split Keyboard and Pebble Vertical Mouse — the fastest fix for laptop posture.',
			'<p>Everything a laptop needs to become an ergonomic workstation, plus a free 20-minute fit session to set it up.</p>'
		),
		$p(
			'PL-KIT-DESK', 'Full Desk Fit Kit', 'kits', 1467, 1349, array( 'lower-back', 'legs-circulation', 'neck-shoulders' ), false,
			array( '_pl_best_for' => 'Complete sit-stand setup', '_pl_illustration' => 'desk', '_pl_badge' => 'Kit', '_pl_trial_nights' => 30 ),
			'Ledger Standing Desk, Keel Mesh Chair and Halo Monitor Arm with white-glove assembly.',
			'<p>The complete setup most people need, delivered, assembled and followed up with a setup call after delivery.</p>'
		),
		$p(
			'PL-KIT-STUDIO', 'Studio Pro Kit', 'kits', 1955, 1749, array( 'lower-back', 'neck-shoulders', 'eyes-focus', 'legs-circulation' ), false,
			array( '_pl_best_for' => 'Long days, dual screens', '_pl_illustration' => 'chair', '_pl_badge' => 'Kit', '_pl_trial_nights' => 30 ),
			'Plumb Task Chair, Ledger Standing Desk, Duo Monitor Arm, Lumen Task Lamp and Rocker Footrest, plus a 45-minute setup review.',
			'<p>For people who spend the most hours at their desk. Includes an in-depth video setup review once everything arrives.</p>'
		),
	);
}

/**
 * Placeholder review copy per category (clearly flagged as demo content).
 *
 * @return array
 */
function plumbline_core_demo_review_pool() {
	return array(
		'chairs'         => array( 'Took about a week to dial in the lumbar height, now my 3pm back ache is gone.', 'Seat depth adjustment is the feature I did not know I needed. Thighs fully supported for the first time.', 'Solid and quiet. Armrests could go a touch lower for me, otherwise excellent.' ),
		'standing-desks' => array( 'Presets changed everything — I actually stand for a couple of hours a day now.', 'Very quiet motor, steady at full height even with two monitors.', 'Assembly took me 35 minutes rather than 25, but the instructions were clear.' ),
		'monitor-arms'   => array( 'Screen finally at eye level. Neck feels noticeably better after a fortnight.', 'Smooth movement and it freed up half my desk.', 'Needed to tweak the gas spring tension for my heavier monitor, easy enough.' ),
		'keyboards-mice' => array( 'Two days to adjust, then my wrists stopped aching by Friday.', 'Love the build quality. Battery lasts weeks.', 'Great once you are used to it — the learning curve is real.' ),
		'footrests-mats' => array( 'As a shorter person this fixed my dangling feet completely.', 'The gentle movement keeps me from fidgeting all day.', 'Good quality, slightly bigger than I expected under my desk.' ),
		'lighting'       => array( 'No more glare on my screen and the warm setting is lovely in the evening.', 'Looks great on video calls too.', 'Excellent light, I wish the cable were a bit longer.' ),
		'accessories'    => array( 'Simple fix that made my laptop setup bearable.', 'Folds flat, sturdy, does exactly what it says.', 'Good support, the strap took a moment to get right on my chair.' ),
		'kits'           => array( 'Easier than choosing everything separately, and the setup call was genuinely useful.', 'Great value compared with buying the pieces one by one.', 'Delivery team assembled everything quickly and took the packaging.' ),
	);
}

/* -------------------------------------------------------------------------
 * Importers
 * ---------------------------------------------------------------------- */

/**
 * Create categories and focus terms.
 *
 * @return array slug => term_id
 */
function plumbline_core_import_terms() {
	$ids = array();
	foreach ( plumbline_core_demo_categories() as $slug => $data ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			$res = wp_insert_term( $data[0], 'product_cat', array( 'slug' => $slug, 'description' => $data[1] ) );
			if ( ! is_wp_error( $res ) ) {
				$ids[ $slug ] = (int) $res['term_id'];
			}
		} else {
			$ids[ $slug ] = (int) $term->term_id;
		}
	}
	foreach ( plumbline_core_demo_focus() as $slug => $data ) {
		if ( ! get_term_by( 'slug', $slug, 'body_focus' ) ) {
			wp_insert_term( $data[0], 'body_focus', array( 'slug' => $slug, 'description' => $data[1] ) );
		}
	}
	return $ids;
}

/**
 * Create products and placeholder reviews.
 *
 * @param bool $with_reviews Add demo reviews.
 * @return int Products created.
 */
function plumbline_core_import_products( $with_reviews = true ) {
	if ( ! class_exists( 'WC_Product_Simple' ) ) {
		return 0;
	}
	$cats    = plumbline_core_import_terms();
	$pool    = plumbline_core_demo_review_pool();
	$names   = array( 'Amara K.', 'Jonah P.', 'Priya S.', 'Lena M.', 'Tomás R.', 'Grace O.', 'Wei L.', 'Sam D.', 'Noor H.', 'Elliot B.' );
	$ratings = array( array( 5, 5, 4 ), array( 5, 4, 4 ), array( 4, 5, 3 ) );
	$created = 0;

	foreach ( plumbline_core_demo_products() as $i => $d ) {
		if ( wc_get_product_id_by_sku( $d['sku'] ) ) {
			continue;
		}
		$product = new WC_Product_Simple();
		$product->set_name( $d['name'] );
		$product->set_status( 'publish' );
		$product->set_sku( $d['sku'] );
		$product->set_regular_price( (string) $d['regular'] );
		if ( '' !== $d['sale'] ) {
			$product->set_sale_price( (string) $d['sale'] );
		}
		$product->set_short_description( $d['short'] );
		$product->set_description( $d['desc'] );
		$product->set_featured( (bool) $d['featured'] );
		$product->set_manage_stock( true );
		$product->set_stock_quantity( 'PL-CH-PLUMB-T' === $d['sku'] ? 0 : 25 + ( $i * 3 ) );
		$product->set_backorders( 'no' );
		$product->set_reviews_allowed( true );
		$product->set_menu_order( $i );
		if ( isset( $cats[ $d['cat'] ] ) ) {
			$product->set_category_ids( array( $cats[ $d['cat'] ] ) );
		}
		foreach ( $d['meta'] as $key => $value ) {
			$product->update_meta_data( $key, $value );
		}
		$id = $product->save();
		if ( ! $id ) {
			continue;
		}
		wp_set_object_terms( $id, $d['focus'], 'body_focus' );
		$created++;

		if ( $with_reviews && isset( $pool[ $d['cat'] ] ) ) {
			$set = $ratings[ $i % count( $ratings ) ];
			foreach ( $pool[ $d['cat'] ] as $r => $text ) {
				$author = $names[ ( $i + $r * 3 ) % count( $names ) ];
				$cid    = wp_insert_comment(
					array(
						'comment_post_ID'      => $id,
						'comment_author'       => $author,
						'comment_author_email' => 'demo-review-' . $id . '-' . $r . '@example.com',
						'comment_content'      => $text,
						'comment_type'         => 'review',
						'comment_approved'     => 1,
						'comment_date'         => wp_date( 'Y-m-d H:i:s', time() - ( ( $i + 1 ) * ( $r + 2 ) * DAY_IN_SECONDS ) ),
					)
				);
				if ( $cid ) {
					add_comment_meta( $cid, 'rating', $set[ $r ] );
					add_comment_meta( $cid, '_pl_demo', 1 );
				}
			}
			if ( class_exists( 'WC_Comments' ) ) {
				WC_Comments::clear_transients( $id );
			}
		}
	}
	delete_transient( 'plumbline_review_stats' );
	return $created;
}

/**
 * Create or find a page.
 *
 * @param string $slug     Slug.
 * @param string $title    Title.
 * @param string $template Template file.
 * @param string $excerpt  Excerpt / meta description.
 * @param string $content  Content.
 * @return int Page id.
 */
function plumbline_core_ensure_page( $slug, $title, $template = '', $excerpt = '', $content = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		$id = $page->ID;
	} else {
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_excerpt' => $excerpt,
				'post_content' => $content,
			)
		);
	}
	if ( $id && $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return (int) $id;
}

/**
 * Pages, front page, menus.
 */
function plumbline_core_import_pages() {
	$pages = array(
		'booking' => plumbline_core_ensure_page( 'book-a-fit-session', __( 'Book a Free Ergonomic Fit Session', 'plumbline-core' ), 'page-templates/template-booking.php' ),
		'pricing' => plumbline_core_ensure_page( 'pricing', __( 'Home Office Ergonomics Pricing & Kits', 'plumbline-core' ), 'page-templates/template-pricing.php' ),
		'reviews' => plumbline_core_ensure_page( 'reviews', __( 'Ergonomic Chair & Desk Reviews', 'plumbline-core' ), 'page-templates/template-reviews.php' ),
		'compare' => plumbline_core_ensure_page( 'compare', __( 'Compare Ergonomic Chairs, Desks & Monitor Arms', 'plumbline-core' ), 'page-templates/template-compare.php' ),
		'track'   => plumbline_core_ensure_page( 'track-order', __( 'Track Your Order', 'plumbline-core' ), 'page-templates/template-track-order.php' ),
	);
	update_option( 'plumbline_pages', $pages );

	$home  = plumbline_core_ensure_page( 'home', __( 'Home', 'plumbline-core' ) );
	$blog  = plumbline_core_ensure_page( 'guides', __( 'Setup Guides', 'plumbline-core' ) );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );
	update_option( 'page_for_posts', $blog );

	if ( class_exists( 'WC_Install' ) && function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) < 1 ) {
		WC_Install::create_pages();
	}

	// Menus.
	$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	$cat_link = function ( $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		$link = $term ? get_term_link( $term ) : '';
		return is_wp_error( $link ) ? '' : $link;
	};

	$menus = array(
		'primary'     => array(
			'name'  => 'Plumbline Primary',
			'items' => array(
				array( __( 'Shop all', 'plumbline-core' ), $shop_url ),
				array( __( 'Chairs', 'plumbline-core' ), $cat_link( 'chairs' ) ),
				array( __( 'Standing desks', 'plumbline-core' ), $cat_link( 'standing-desks' ) ),
				array( __( 'Kits', 'plumbline-core' ), $cat_link( 'kits' ) ),
				array( __( 'Compare', 'plumbline-core' ), get_permalink( $pages['compare'] ) ),
				array( __( 'Pricing', 'plumbline-core' ), get_permalink( $pages['pricing'] ) ),
				array( __( 'Reviews', 'plumbline-core' ), get_permalink( $pages['reviews'] ) ),
			),
		),
		'footer-shop' => array(
			'name'  => 'Plumbline Footer Shop',
			'items' => array(),
		),
		'footer-help' => array(
			'name'  => 'Plumbline Footer Help',
			'items' => array(
				array( __( 'Book a fit session', 'plumbline-core' ), get_permalink( $pages['booking'] ) ),
				array( __( 'Track your order', 'plumbline-core' ), get_permalink( $pages['track'] ) ),
				array( __( 'Pricing & kits', 'plumbline-core' ), get_permalink( $pages['pricing'] ) ),
				array( __( 'Compare products', 'plumbline-core' ), get_permalink( $pages['compare'] ) ),
				array( __( 'Customer reviews', 'plumbline-core' ), get_permalink( $pages['reviews'] ) ),
				array( __( 'Setup guides', 'plumbline-core' ), get_permalink( $blog ) ),
			),
		),
	);
	foreach ( plumbline_core_demo_categories() as $slug => $data ) {
		$menus['footer-shop']['items'][] = array( $data[0], $cat_link( $slug ) );
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $menus as $location => $menu ) {
		$existing = wp_get_nav_menu_object( $menu['name'] );
		if ( $existing ) {
			$locations[ $location ] = $existing->term_id;
			continue;
		}
		$menu_id = wp_create_nav_menu( $menu['name'] );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		foreach ( $menu['items'] as $item ) {
			if ( empty( $item[1] ) ) {
				continue;
			}
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => $item[0],
					'menu-item-url'    => $item[1],
					'menu-item-status' => 'publish',
					'menu-item-type'   => 'custom',
				)
			);
		}
		$locations[ $location ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Starter setup guides (SEO content).
 */
function plumbline_core_import_guides() {
	$guides = array(
		'how-high-should-a-desk-be' => array(
			__( 'How High Should Your Desk Be? A 3-Minute Measuring Guide', 'plumbline-core' ),
			__( 'Find your ideal sitting and standing desk height with a tape measure and three simple checks.', 'plumbline-core' ),
			'<p>The right desk height is set by your elbows, not a standard number. Sit with your shoulders relaxed and your upper arms hanging by your sides, then bend your elbows to about 90°.</p><h2>Sitting height</h2><p>Measure from the floor to the underside of your forearm. That is your target desk-surface height while seated — typically 64–76 cm depending on your height and chair.</p><h2>Standing height</h2><p>Repeat while standing in the shoes you usually wear. Save both heights as presets if you use a sit-stand desk.</p><h2>Then check your screen</h2><p>The top edge of your monitor should sit at or slightly below eye level, roughly an arm’s length away.</p>',
		),
		'monitor-height-and-distance' => array(
			__( 'Monitor Height and Distance: Getting It Right for Your Neck', 'plumbline-core' ),
			__( 'Where your screen should sit for single, dual and laptop setups — and how to fix it for free.', 'plumbline-core' ),
			'<p>A screen that is too low is the most common cause of neck and shoulder strain at home desks.</p><h2>Single monitor</h2><p>Top edge at eye level, centred in front of you, about 50–75 cm away.</p><h2>Two monitors</h2><p>If you use both equally, centre the join. If one is primary, centre it and angle the second beside it.</p><h2>Laptops</h2><p>Raise the laptop so the screen is at eye level and use a separate keyboard and mouse. A stack of books works; a stand works better.</p>',
		),
		'sitting-vs-standing' => array(
			__( 'Sitting vs. Standing: How Often Should You Switch?', 'plumbline-core' ),
			__( 'Standing all day is not the answer. Here is a simple rhythm for moving through your workday.', 'plumbline-core' ),
			'<p>The best posture is your next posture. Long periods in any single position — sitting or standing — lead to discomfort.</p><h2>A simple rhythm</h2><p>Try 30–45 minutes sitting, then 10–15 minutes standing or moving. Build up gradually over two weeks.</p><h2>Make it easy</h2><p>Memory presets, an anti-fatigue mat and a reminder on your calendar make the habit stick.</p>',
		),
	);
	foreach ( $guides as $slug => $g ) {
		if ( get_page_by_path( $slug, OBJECT, 'post' ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $g[0],
				'post_excerpt' => $g[1],
				'post_content' => $g[2],
			)
		);
	}
}

/**
 * Default shipping: flat rate + free over the theme threshold (only if the default zone is empty).
 */
function plumbline_core_import_shipping() {
	if ( ! class_exists( 'WC_Shipping_Zone' ) ) {
		return;
	}
	$zone = new WC_Shipping_Zone( 0 );
	if ( $zone->get_shipping_methods() ) {
		return;
	}
	$threshold = function_exists( 'plumbline_opt' ) ? (float) plumbline_opt( 'free_shipping_threshold' ) : 150;

	$free_id = $zone->add_shipping_method( 'free_shipping' );
	if ( $free_id ) {
		update_option(
			'woocommerce_free_shipping_' . $free_id . '_settings',
			array(
				'title'      => __( 'Free shipping', 'plumbline-core' ),
				'requires'   => 'min_amount',
				'min_amount' => (string) $threshold,
			)
		);
	}
	$flat_id = $zone->add_shipping_method( 'flat_rate' );
	if ( $flat_id ) {
		update_option(
			'woocommerce_flat_rate_' . $flat_id . '_settings',
			array(
				'title'      => __( 'Standard delivery', 'plumbline-core' ),
				'tax_status' => 'taxable',
				'cost'       => '15',
			)
		);
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
}

/* -------------------------------------------------------------------------
 * Admin page & handlers
 * ---------------------------------------------------------------------- */

/**
 * Render Tools → Plumbline setup.
 */
function plumbline_core_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$has_wc   = class_exists( 'WooCommerce' );
	$theme_ok = 'plumbline' === get_template();
	$pages    = get_option( 'plumbline_pages', array() );
	$subs     = get_option( 'plumbline_subscribers', array() );
	$demo     = get_comments(
		array(
			'meta_key' => '_pl_demo', // phpcs:ignore WordPress.DB.SlowDBQuery
			'count'    => true,
		)
	);
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$done = isset( $_GET['done'] ) ? sanitize_key( $_GET['done'] ) : '';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Plumbline setup', 'plumbline-core' ); ?></h1>
		<?php if ( 'setup' === $done ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Setup complete. Visit your site to see the store.', 'plumbline-core' ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'View site', 'plumbline-core' ); ?></a></p></div>
		<?php elseif ( 'reviews' === $done ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Demo reviews removed.', 'plumbline-core' ); ?></p></div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Checklist', 'plumbline-core' ); ?></h2>
		<ul style="list-style:disc;padding-left:20px">
			<li><?php echo $theme_ok ? '✅ ' : '⚠️ '; esc_html_e( 'Plumbline theme active', 'plumbline-core' ); ?></li>
			<li><?php echo $has_wc ? '✅ ' : '⚠️ '; esc_html_e( 'WooCommerce active (catalogue, cart, checkout, payments, order emails)', 'plumbline-core' ); ?></li>
			<li><?php echo $pages ? '✅ ' : '⬜ '; esc_html_e( 'Booking, pricing, reviews, compare and track-order pages', 'plumbline-core' ); ?></li>
			<li>⬜ <?php esc_html_e( 'Configure a payment gateway (WooCommerce → Settings → Payments)', 'plumbline-core' ); ?></li>
			<li>⬜ <?php esc_html_e( 'Check taxes, shipping zones and your transactional email sender', 'plumbline-core' ); ?></li>
		</ul>

		<h2><?php esc_html_e( 'One-click demo store', 'plumbline-core' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="plumbline_setup">
			<?php wp_nonce_field( 'plumbline_setup' ); ?>
			<fieldset>
				<label><input type="checkbox" name="parts[]" value="catalogue" <?php disabled( ! $has_wc ); ?> checked> <?php esc_html_e( 'Catalogue: 7 categories + kits, 5 body-focus areas, 17 products with ergonomic specs', 'plumbline-core' ); ?></label><br>
				<label><input type="checkbox" name="parts[]" value="reviews" <?php disabled( ! $has_wc ); ?> checked> <?php esc_html_e( 'Placeholder reviews for previewing (remove before launch)', 'plumbline-core' ); ?></label><br>
				<label><input type="checkbox" name="parts[]" value="pages" checked> <?php esc_html_e( 'Pages, static front page and menus', 'plumbline-core' ); ?></label><br>
				<label><input type="checkbox" name="parts[]" value="guides" checked> <?php esc_html_e( 'Three starter setup guides (blog posts)', 'plumbline-core' ); ?></label><br>
				<label><input type="checkbox" name="parts[]" value="shipping" <?php disabled( ! $has_wc ); ?> checked> <?php esc_html_e( 'Default shipping: flat rate + free shipping over the threshold (only if none set)', 'plumbline-core' ); ?></label>
			</fieldset>
			<?php submit_button( __( 'Run setup', 'plumbline-core' ) ); ?>
		</form>

		<h2><?php esc_html_e( 'Placeholder reviews', 'plumbline-core' ); ?></h2>
		<p>
		<?php
		/* translators: %d: count */
		printf( esc_html__( '%d placeholder reviews installed. Publishing invented reviews to real customers is misleading and may be unlawful — remove them before launch.', 'plumbline-core' ), (int) $demo );
		?>
		</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="plumbline_remove_demo_reviews">
			<?php wp_nonce_field( 'plumbline_remove_demo_reviews' ); ?>
			<?php submit_button( __( 'Remove placeholder reviews', 'plumbline-core' ), 'delete', 'submit', false, $demo ? array() : array( 'disabled' => 'disabled' ) ); ?>
		</form>

		<h2><?php esc_html_e( 'Newsletter subscribers', 'plumbline-core' ); ?></h2>
		<p>
		<?php
		/* translators: %d: count */
		printf( esc_html__( '%d subscribers collected.', 'plumbline-core' ), count( $subs ) );
		?>
		</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="plumbline_export_subscribers">
			<?php wp_nonce_field( 'plumbline_export_subscribers' ); ?>
			<?php submit_button( __( 'Download CSV', 'plumbline-core' ), 'secondary', 'submit', false, $subs ? array() : array( 'disabled' => 'disabled' ) ); ?>
		</form>
	</div>
	<?php
}

add_action(
	'admin_post_plumbline_setup',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'plumbline-core' ) );
		}
		check_admin_referer( 'plumbline_setup' );
		$parts = isset( $_POST['parts'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['parts'] ) ) : array();
		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 120 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions
		}

		if ( class_exists( 'WooCommerce' ) && in_array( 'catalogue', $parts, true ) ) {
			plumbline_core_import_products( in_array( 'reviews', $parts, true ) );
			update_option( 'woocommerce_enable_reviews', 'yes' );
			update_option( 'woocommerce_enable_review_rating', 'yes' );
			update_option( 'woocommerce_review_rating_verification_label', 'yes' );
		}
		if ( in_array( 'pages', $parts, true ) ) {
			plumbline_core_import_pages();
		}
		if ( in_array( 'guides', $parts, true ) ) {
			plumbline_core_import_guides();
		}
		if ( class_exists( 'WooCommerce' ) && in_array( 'shipping', $parts, true ) ) {
			plumbline_core_import_shipping();
		}
		flush_rewrite_rules();
		wp_safe_redirect( admin_url( 'tools.php?page=plumbline-setup&done=setup' ) );
		exit;
	}
);

add_action(
	'admin_post_plumbline_remove_demo_reviews',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'plumbline-core' ) );
		}
		check_admin_referer( 'plumbline_remove_demo_reviews' );
		$ids      = get_comments(
			array(
				'meta_key' => '_pl_demo', // phpcs:ignore WordPress.DB.SlowDBQuery
				'fields'   => 'ids',
				'number'   => 0,
			)
		);
		$products = array();
		foreach ( $ids as $cid ) {
			$c = get_comment( $cid );
			if ( $c ) {
				$products[ $c->comment_post_ID ] = true;
			}
			wp_delete_comment( $cid, true );
		}
		if ( class_exists( 'WC_Comments' ) ) {
			foreach ( array_keys( $products ) as $pid ) {
				WC_Comments::clear_transients( $pid );
			}
		}
		delete_transient( 'plumbline_review_stats' );
		wp_safe_redirect( admin_url( 'tools.php?page=plumbline-setup&done=reviews' ) );
		exit;
	}
);

add_action(
	'admin_post_plumbline_export_subscribers',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'plumbline-core' ) );
		}
		check_admin_referer( 'plumbline_export_subscribers' );
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=plumbline-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		fputcsv( $out, array( 'email', 'subscribed_at' ) );
		foreach ( get_option( 'plumbline_subscribers', array() ) as $email => $ts ) {
			fputcsv( $out, array( $email, gmdate( 'c', (int) $ts ) ) );
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
);
