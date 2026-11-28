<?php
/**
 * Tools → Benchwren setup: one-click demo store (idempotent) and sample-review removal.
 *
 * @package BenchwrenCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin page.
 */
add_action(
	'admin_menu',
	function () {
		add_management_page( __( 'Benchwren setup', 'benchwren-core' ), __( 'Benchwren setup', 'benchwren-core' ), 'manage_options', 'benchwren-setup', 'benchwren_core_setup_page' );
	}
);

/**
 * Render the setup page.
 */
function benchwren_core_setup_page() {
	$done    = get_option( 'benchwren_core_setup_done' );
	$samples = benchwren_core_sample_review_ids();
	// phpcs:disable WordPress.Security.NonceVerification
	$msg = isset( $_GET['bw_msg'] ) ? sanitize_key( wp_unslash( $_GET['bw_msg'] ) ) : '';
	// phpcs:enable
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Benchwren setup', 'benchwren-core' ); ?></h1>
		<?php if ( 'setup' === $msg ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Done! Your demo store is ready. Visit the site to have a look.', 'benchwren-core' ); ?></p></div>
		<?php elseif ( 'reviews' === $msg ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Sample reviews removed.', 'benchwren-core' ); ?></p></div>
		<?php elseif ( 'nowc' === $msg ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'Please install and activate WooCommerce first.', 'benchwren-core' ); ?></p></div>
		<?php endif; ?>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( 'Create the demo store', 'benchwren-core' ); ?></h2>
			<p><?php esc_html_e( 'Creates 8 kit categories, 3 skill levels and 19 products with kit specs; the build-along, pricing, reviews, compare, track-order and bench-promise pages; a static home page; 3 build-notes posts; menus; flat-rate and free shipping; and sample reviews. Existing items with the same slug or SKU are left alone, so it is safe to run again.', 'benchwren-core' ); ?></p>
			<?php if ( $done ) : ?>
				<?php /* translators: %s: date */ ?>
				<p><em><?php echo esc_html( sprintf( __( 'Last run: %s', 'benchwren-core' ), wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $done ) ) ); ?></em></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="benchwren_setup">
				<?php wp_nonce_field( 'benchwren_setup' ); ?>
				<p><label><input type="checkbox" name="with_reviews" value="1" checked> <?php esc_html_e( 'Add sample reviews (for previewing the design only)', 'benchwren-core' ); ?></label></p>
				<?php submit_button( __( 'Run setup', 'benchwren-core' ), 'primary', 'submit', false ); ?>
			</form>
		</div>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( 'Remove sample reviews', 'benchwren-core' ); ?></h2>
			<?php /* translators: %d: count */ ?>
			<p><?php echo esc_html( sprintf( _n( '%d sample review is live.', '%d sample reviews are live.', count( $samples ), 'benchwren-core' ), count( $samples ) ) ); ?> <strong><?php esc_html_e( 'Remove them before launch: publishing invented reviews misleads customers and breaks consumer-protection rules in many countries.', 'benchwren-core' ); ?></strong></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="benchwren_remove_samples">
				<?php wp_nonce_field( 'benchwren_remove_samples' ); ?>
				<?php submit_button( __( 'Remove sample reviews', 'benchwren-core' ), 'secondary', 'submit', false, $samples ? array() : array( 'disabled' => 'disabled' ) ); ?>
			</form>
		</div>
	</div>
	<?php
}

/**
 * Admin notice nudging towards setup / sample-review removal.
 */
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ( isset( $_GET['page'] ) && 'benchwren-setup' === $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$url = admin_url( 'tools.php?page=benchwren-setup' );
		if ( ! get_option( 'benchwren_core_setup_done' ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'Benchwren Core is active.', 'benchwren-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Run the one-click demo setup', 'benchwren-core' ) . '</a></p></div>';
		} elseif ( benchwren_core_sample_review_ids() ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Your store still shows Benchwren sample reviews.', 'benchwren-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Remove them before launch', 'benchwren-core' ) . '</a></p></div>';
		}
	}
);

/**
 * IDs of sample reviews.
 *
 * @return int[]
 */
function benchwren_core_sample_review_ids() {
	return get_comments(
		array(
			'fields'     => 'ids',
			'status'     => 'all',
			'meta_key'   => '_bw_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}

/**
 * Handle "Run setup".
 */
function benchwren_core_handle_setup() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'benchwren_setup' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'benchwren-core' ) );
	}
	if ( ! benchwren_core_has_wc() ) {
		wp_safe_redirect( admin_url( 'tools.php?page=benchwren-setup&bw_msg=nowc' ) );
		exit;
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	benchwren_core_run_setup( ! empty( $_POST['with_reviews'] ) );
	wp_safe_redirect( admin_url( 'tools.php?page=benchwren-setup&bw_msg=setup' ) );
	exit;
}
add_action( 'admin_post_benchwren_setup', 'benchwren_core_handle_setup' );

/**
 * Handle "Remove sample reviews".
 */
function benchwren_core_handle_remove_samples() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'benchwren_remove_samples' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'benchwren-core' ) );
	}
	$products = array();
	foreach ( benchwren_core_sample_review_ids() as $cid ) {
		$c = get_comment( $cid );
		if ( $c ) {
			$products[] = (int) $c->comment_post_ID;
		}
		wp_delete_comment( $cid, true );
	}
	foreach ( array_unique( $products ) as $pid ) {
		if ( class_exists( 'WC_Comments' ) ) {
			WC_Comments::clear_transients( $pid );
		}
	}
	benchwren_core_flush_rating_counts();
	wp_safe_redirect( admin_url( 'tools.php?page=benchwren-setup&bw_msg=reviews' ) );
	exit;
}
add_action( 'admin_post_benchwren_remove_samples', 'benchwren_core_handle_remove_samples' );

/* ---------------------------------------------------------------------------
 * Demo data
 * ------------------------------------------------------------------------- */

/**
 * Categories: slug => [name, description].
 *
 * @return array
 */
function benchwren_core_demo_categories() {
	return array(
		'mechanical-wood-models' => array( __( 'Mechanical wood models', 'benchwren-core' ), __( 'Laser-cut birch plywood model kits with working gears, escapements and cranks. No glue for most builds, and every part is numbered.', 'benchwren-core' ) ),
		'ship-scale-models'      => array( __( 'Ships & scale models', 'benchwren-core' ), __( 'Wooden ship model kits for adults, from ship-in-a-bottle starters to plank-on-frame clippers with brass fittings and full rigging.', 'benchwren-core' ) ),
		'miniature-painting'     => array( __( 'Miniature painting', 'benchwren-core' ), __( 'Miniature painting kits with sculpted resin figures, curated paint sets and fine brushes, plus step-by-step colour guides.', 'benchwren-core' ) ),
		'embroidery-stitch'      => array( __( 'Embroidery & stitch', 'benchwren-core' ), __( 'Modern embroidery kits for beginners and beyond: printed linen, hand-dyed threads, a beech hoop and a stitch guide.', 'benchwren-core' ) ),
		'leathercraft'           => array( __( 'Leathercraft', 'benchwren-core' ), __( 'Leathercraft kits with pre-punched vegetable-tanned leather, waxed thread and needles. Make a wallet or wash bag in an afternoon.', 'benchwren-core' ) ),
		'terrariums-botanicals'  => array( __( 'Terrariums & botanicals', 'benchwren-core' ), __( 'DIY terrarium kits with glass vessels, live mosses and layered substrates, plus kokedama and botanical projects.', 'benchwren-core' ) ),
		'watercolour-ink'        => array( __( 'Watercolour & ink', 'benchwren-core' ), __( 'Watercolour kits for adults with artist pan paints, cotton paper, brushes and guided projects you can finish in a weekend.', 'benchwren-core' ) ),
		'refills-tools'          => array( __( 'Refills & tools', 'benchwren-core' ), __( 'Hobby tools, paint refills, threads, blades and spare parts to keep every Benchwren kit going.', 'benchwren-core' ) ),
	);
}

/**
 * Products.
 *
 * Keys: name, slug, sku, cat, skill, price, sale, hours, pieces, age, size, designer, short, desc, box, tools, featured, sales, stock, extra.
 *
 * @return array
 */
function benchwren_core_demo_products() {
	$std_tools = "A sharp hobby knife\nFine sandpaper (240 grit)";
	return array(
		array( 'name' => 'Brass-Gear Orrery', 'slug' => 'brass-gear-orrery', 'sku' => 'BW-MW-007', 'cat' => 'mechanical-wood-models', 'skill' => 'weekend-maker', 'price' => 89, 'hours' => 9, 'pieces' => 312, 'age' => '14+', 'size' => '28 × 24 × 24 cm', 'designer' => 'Cog & Quill', 'featured' => true, 'sales' => 214,
			'short' => 'Turn the crank and watch the planets circle the sun. A hand-cranked wooden orrery with brass-tone gear hubs and a walnut-stained base.',
			'box'   => "12 laser-cut birch sheets in numbered bags\nBrass-tone axles and gear hubs\nWax stick for smooth gears\nWalnut-stain pen\nIllustrated 48-page booklet",
			'tools' => $std_tools ),
		array( 'name' => 'Tick-Tock Pendulum Clock', 'slug' => 'tick-tock-pendulum-clock', 'sku' => 'BW-MW-011', 'cat' => 'mechanical-wood-models', 'skill' => 'master-bench', 'price' => 139, 'hours' => 18, 'pieces' => 486, 'age' => '16+', 'size' => '42 × 30 × 18 cm', 'designer' => 'Cog & Quill', 'featured' => false, 'sales' => 96,
			'short' => 'A working wooden pendulum clock with an anchor escapement that really ticks. Keeps time for about 40 minutes per wind.',
			'box'   => "18 laser-cut birch sheets\nSteel weight and chain\nPre-cut brass bushings\nClock face print on card\nIllustrated 72-page booklet",
			'tools' => "A sharp hobby knife\nWood glue (PVA)\nFine sandpaper (240 grit)" ),
		array( 'name' => 'Cascade Marble Run Tower', 'slug' => 'cascade-marble-run-tower', 'sku' => 'BW-MW-003', 'cat' => 'mechanical-wood-models', 'skill' => 'first-build', 'price' => 49, 'hours' => 4, 'pieces' => 158, 'age' => '12+', 'size' => '30 × 16 × 16 cm', 'designer' => 'Cog & Quill', 'featured' => false, 'sales' => 268,
			'short' => 'A spiral marble run with a hand-cranked lift. Slots together without glue, so it is the perfect first mechanical build.',
			'box'   => "6 laser-cut birch sheets\n10 glass marbles\nWax stick\nIllustrated booklet",
			'tools' => 'Nothing else. Everything is included.' ),
		array( 'name' => 'Harbour Pilot Cutter', 'slug' => 'harbour-pilot-cutter', 'sku' => 'BW-SH-004', 'cat' => 'ship-scale-models', 'skill' => 'weekend-maker', 'price' => 119, 'hours' => 14, 'pieces' => 420, 'age' => '14+', 'size' => '46 × 12 × 40 cm', 'designer' => 'Halyard & Pine', 'featured' => true, 'sales' => 133,
			'short' => 'A 1:48 pilot cutter with a pre-shaped keel, lime-wood planking and cotton sails. Our most popular first ship model.',
			'box'   => "Pre-shaped keel and bulkheads\nLime-wood planking strips\nBrass fittings and pins\nPrinted cotton sails\nRigging thread in 3 weights\nDisplay stand",
			'tools' => "A sharp hobby knife\nWood glue (PVA)\nSmall clamps or clothes pegs\nTweezers" ),
		array( 'name' => 'Northsea Clipper, Plank-on-Frame', 'slug' => 'northsea-clipper-plank-on-frame', 'sku' => 'BW-SH-009', 'cat' => 'ship-scale-models', 'skill' => 'master-bench', 'price' => 249, 'sale' => 219, 'hours' => 48, 'pieces' => 1240, 'age' => '16+', 'size' => '78 × 22 × 58 cm', 'designer' => 'Halyard & Pine', 'featured' => true, 'sales' => 41,
			'short' => 'An heirloom plank-on-frame clipper drawn from archive plans, with walnut planking, cast-brass deck fittings and full standing rigging.',
			'box'   => "Laser-cut frames and keel\nWalnut and lime planking\nCast-brass deck fittings\nPre-sewn sails\nRigging blocks and 5 thread weights\nHardwood display cradle\nPlans on 6 large sheets",
			'tools' => "A sharp hobby knife and spare blades\nWood glue (PVA) and CA glue\nPin vice and fine drills\nPlank bender or soldering iron\nTweezers and small clamps" ),
		array( 'name' => 'Ship-in-a-Bottle Starter', 'slug' => 'ship-in-a-bottle-starter', 'sku' => 'BW-SH-001', 'cat' => 'ship-scale-models', 'skill' => 'first-build', 'price' => 39, 'hours' => 3, 'pieces' => 64, 'age' => '12+', 'size' => 'Bottle 21 × 8 cm', 'designer' => 'Halyard & Pine', 'featured' => false, 'sales' => 302,
			'short' => 'The classic sailor\'s puzzle made friendly. Rig the masts flat, slide the ship in and raise it with one pull of the thread.',
			'box'   => "Glass bottle and cork\nPre-carved hull\nMasts, spars and paper sails\nBlue putty sea\nLong tweezers and a wire tool\nIllustrated booklet",
			'tools' => 'Nothing else. Everything is included.' ),
		array( 'name' => 'Wayfarer\'s Camp Miniature Set', 'slug' => 'wayfarers-camp-miniature-set', 'sku' => 'BW-MP-002', 'cat' => 'miniature-painting', 'skill' => 'first-build', 'price' => 45, 'hours' => 5, 'pieces' => 9, 'age' => '14+', 'size' => '32 mm scale figures', 'designer' => 'Fernlight Minis', 'featured' => true, 'sales' => 187,
			'short' => 'Four travellers, a campfire and a pack mule, pre-primed and ready to paint. Comes with 10 paints and two brushes.',
			'box'   => "9 pre-primed resin miniatures\n10 paints in dropper bottles\nSize 0 and 2/0 brushes\nWet palette sheet\nColour-by-step guide",
			'tools' => "A cup of water\nKitchen paper" ),
		array( 'name' => 'Dragon\'s Roost Diorama', 'slug' => 'dragons-roost-diorama', 'sku' => 'BW-MP-006', 'cat' => 'miniature-painting', 'skill' => 'weekend-maker', 'price' => 79, 'hours' => 10, 'pieces' => 34, 'age' => '14+', 'size' => '12 × 12 × 15 cm', 'designer' => 'Fernlight Minis', 'featured' => false, 'sales' => 104,
			'short' => 'A sleeping dragon on a ruined tower, with basing materials and a 14-colour set for glazing, dry-brushing and weathering.',
			'box'   => "Resin dragon in 6 parts\nRuined tower base\n14 paints and 2 washes\nBasing sand and static grass\n3 brushes\nTechnique booklet",
			'tools' => "Superglue for miniatures\nA cup of water" ),
		array( 'name' => 'Wildflower Meadow Embroidery Kit', 'slug' => 'wildflower-meadow-embroidery-kit', 'sku' => 'BW-ST-001', 'cat' => 'embroidery-stitch', 'skill' => 'first-build', 'price' => 34, 'hours' => 6, 'pieces' => 0, 'age' => '12+', 'size' => '15 cm hoop', 'designer' => 'Thimble North', 'featured' => false, 'sales' => 251,
			'short' => 'Seven stitches, nineteen wildflowers and one calm afternoon. Printed linen means no tracing.',
			'box'   => "Printed natural linen\n15 cm beech hoop\n12 hand-dyed cotton threads\n2 needles and a threader\nStitch guide with QR videos",
			'tools' => 'Small scissors' ),
		array( 'name' => 'Northern Lights Sampler', 'slug' => 'northern-lights-sampler', 'sku' => 'BW-ST-004', 'cat' => 'embroidery-stitch', 'skill' => 'weekend-maker', 'price' => 58, 'hours' => 12, 'pieces' => 0, 'age' => '14+', 'size' => '20 cm hoop', 'designer' => 'Thimble North', 'featured' => false, 'sales' => 89,
			'short' => 'A sky of satin-stitch gradients over a pine forest, with metallic thread stars. Learn shading, couching and French knots.',
			'box'   => "Printed navy cotton\n20 cm beech hoop\n18 threads including metallic\nNeedles and threader\nFelt backing and finishing guide",
			'tools' => "Small scissors\nA daylight lamp helps with dark fabric" ),
		array( 'name' => 'Everyday Card Wallet Kit', 'slug' => 'everyday-card-wallet-kit', 'sku' => 'BW-LC-001', 'cat' => 'leathercraft', 'skill' => 'first-build', 'price' => 42, 'hours' => 3, 'pieces' => 12, 'age' => '14+', 'size' => '10 × 7.5 cm', 'designer' => 'Saddle & Awl', 'featured' => false, 'sales' => 176,
			'short' => 'Saddle-stitch a slim card wallet from pre-punched veg-tan leather. Ages beautifully, lasts for decades.',
			'box'   => "Pre-cut, pre-punched veg-tan leather\nWaxed linen thread\n2 harness needles\nEdge burnishing wax\nBeeswax balm",
			'tools' => 'Small scissors' ),
		array( 'name' => 'Weekender Dopp Kit', 'slug' => 'weekender-dopp-kit', 'sku' => 'BW-LC-003', 'cat' => 'leathercraft', 'skill' => 'weekend-maker', 'price' => 98, 'hours' => 8, 'pieces' => 22, 'age' => '16+', 'size' => '26 × 14 × 13 cm', 'designer' => 'Saddle & Awl', 'featured' => false, 'sales' => 72,
			'short' => 'A zipped wash bag in thick veg-tan with a waxed-canvas lining. Teaches gusset stitching and zip setting.',
			'box'   => "Pre-cut leather panels\nWaxed canvas lining\nBrass YKK zip\nWaxed thread and needles\nStitching clam (loan-free, yours to keep)\nEdge wax and slicker",
			'tools' => "Binder clips\nA mallet (or a heavy book)" ),
		array( 'name' => 'Closed Woodland Terrarium', 'slug' => 'closed-woodland-terrarium', 'sku' => 'BW-TR-002', 'cat' => 'terrariums-botanicals', 'skill' => 'first-build', 'price' => 64, 'hours' => 2, 'pieces' => 0, 'age' => '12+', 'size' => 'Jar 22 × 15 cm', 'designer' => 'Mossgrove', 'featured' => true, 'sales' => 198,
			'short' => 'A self-watering woodland in a cork-topped jar. Layered substrates, live cushion moss and a tiny fern.',
			'box'   => "Glass jar with cork lid\nDrainage pebbles, charcoal and substrate\nLive cushion and sheet moss\nOne small fern (ships Mon–Wed)\nLong tweezers and a mister\nCare card",
			'tools' => 'Nothing else. Everything is included.' ),
		array( 'name' => 'Kokedama Trio', 'slug' => 'kokedama-trio', 'sku' => 'BW-TR-001', 'cat' => 'terrariums-botanicals', 'skill' => 'first-build', 'price' => 36, 'hours' => 2, 'pieces' => 0, 'age' => '10+', 'size' => '3 × 8 cm moss balls', 'designer' => 'Mossgrove', 'featured' => false, 'sales' => 121,
			'short' => 'Wrap three plants in moss-covered soil balls and hang them or sit them on slate. A calm, mucky, joyful evening.',
			'box'   => "Akadama soil mix\nSheet moss\nJute twine\n3 slate coasters\nGuide (plants not included)",
			'tools' => "3 small houseplants\nA bowl of water" ),
		array( 'name' => 'Coastal Watercolour Course Kit', 'slug' => 'coastal-watercolour-course-kit', 'sku' => 'BW-WC-001', 'cat' => 'watercolour-ink', 'skill' => 'first-build', 'price' => 52, 'hours' => 6, 'pieces' => 0, 'age' => '12+', 'size' => '6 paintings, A5', 'designer' => 'Inkwell & Wash', 'featured' => false, 'sales' => 143,
			'short' => 'Six guided seaside paintings that build skills step by step: washes, wet-in-wet, lifting and soft edges.',
			'box'   => "12 artist pan colours in a tin\nCold-pressed cotton paper pad\nRound brushes (6 and 10)\nMasking tape\nGuided project cards",
			'tools' => "Two jars of water\nKitchen paper" ),
		array( 'name' => 'Botanical Ink & Wash Set', 'slug' => 'botanical-ink-and-wash-set', 'sku' => 'BW-WC-003', 'cat' => 'watercolour-ink', 'skill' => 'weekend-maker', 'price' => 74, 'hours' => 8, 'pieces' => 0, 'age' => '14+', 'size' => '4 plates, A4', 'designer' => 'Inkwell & Wash', 'featured' => false, 'sales' => 64,
			'short' => 'Draw four botanical plates in waterproof ink, then glaze colour over the top. Includes a dip pen and nibs.',
			'box'   => "Waterproof sepia ink\nDip pen with 3 nibs\n8 pan colours\nHot-pressed cotton paper\nTracing sheets and project plates",
			'tools' => "Two jars of water\nA pencil and eraser" ),
		array( 'name' => 'Precision Hobby Tool Roll', 'slug' => 'precision-hobby-tool-roll', 'sku' => 'BW-TL-001', 'cat' => 'refills-tools', 'skill' => 'first-build', 'price' => 59, 'hours' => 0, 'pieces' => 9, 'age' => '16+', 'size' => 'Roll 34 × 24 cm', 'designer' => 'Benchwren Studio', 'featured' => false, 'sales' => 158,
			'short' => 'Everything for your bench in one waxed-canvas roll: hobby knife, spare blades, tweezers, sanding sticks and a steel rule.',
			'box'   => "Hobby knife and 10 spare blades\nStraight and curved tweezers\nSanding sticks (3 grits)\n15 cm steel rule\nPin vice with 4 drills\nWaxed-canvas tool roll",
			'tools' => '' ),
		array( 'name' => 'Miniature Paint Refill Set', 'slug' => 'miniature-paint-refill-set', 'sku' => 'BW-TL-004', 'cat' => 'refills-tools', 'skill' => '', 'price' => 28, 'hours' => 0, 'pieces' => 12, 'age' => '14+', 'size' => '12 × 17 ml', 'designer' => 'Fernlight Minis', 'featured' => false, 'sales' => 117,
			'short' => 'Twelve dropper-bottle paints that match our miniature kits, so you never run out of the colours you love.',
			'box'   => '12 dropper-bottle paints (17 ml)',
			'tools' => '' ),
		array( 'name' => 'Bench Club Membership (Monthly)', 'slug' => 'bench-club-membership', 'sku' => 'BW-CLUB-1', 'cat' => 'refills-tools', 'skill' => '', 'price' => 49, 'hours' => 0, 'pieces' => 0, 'age' => '', 'size' => '', 'designer' => 'Benchwren Studio', 'featured' => false, 'sales' => 0, 'virtual' => true, 'visibility' => 'search', 'session' => false,
			'short' => 'One surprise signature kit a month chosen for your skill level, members-only sessions, free shipping and 10% off refills.',
			'box'   => '',
			'tools' => '' ),
	);
}

/**
 * Sample reviews (clearly flagged; removable in one click).
 *
 * @return array [author, rating, text]
 */
function benchwren_core_demo_reviews() {
	return array(
		array( 'Priya N.', 5, 'Every bag was numbered and matched the booklet exactly. I finished over two evenings and it now lives on my desk.' ),
		array( 'Tom H.', 5, 'The live build-along saved me at the fiddly step. The designer spotted my mistake on camera in seconds.' ),
		array( 'Aisha K.', 4, 'Beautiful kit and clear steps. Took me longer than the box says, but I am slow and enjoyed every minute.' ),
		array( 'Marco D.', 5, 'I snapped a tiny part and the replacement arrived three days later, free. That alone earns five stars.' ),
		array( 'Hannah L.', 4, 'Lovely materials and a calm, satisfying build. I wish the booklet had one more photo for the final assembly.' ),
		array( 'Jonas W.', 5, 'Bought it as a gift for my dad and ended up building it with him. Best Sunday we have had in ages.' ),
		array( 'Chloe R.', 3, 'Good kit overall, but the glue that came with it was nearly dry. Support sent a new one straight away.' ),
		array( 'Sam O.', 5, 'Plastic-free packaging, sharp printing, and the finished piece looks far more expensive than it was.' ),
	);
}

/**
 * Run the full setup.
 *
 * @param bool $with_reviews Add sample reviews.
 */
function benchwren_core_run_setup( $with_reviews = true ) {
	benchwren_core_register_taxonomy();

	// Categories.
	$cat_ids = array();
	foreach ( benchwren_core_demo_categories() as $slug => $c ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			$res = wp_insert_term(
				$c[0],
				'product_cat',
				array(
					'slug'        => $slug,
					'description' => $c[1],
				)
			);
			$cat_ids[ $slug ] = is_wp_error( $res ) ? 0 : (int) $res['term_id'];
		} else {
			$cat_ids[ $slug ] = (int) $term->term_id;
		}
	}

	// Skill levels.
	foreach ( benchwren_core_skill_terms() as $slug => $s ) {
		if ( ! get_term_by( 'slug', $slug, 'bw_skill' ) ) {
			wp_insert_term(
				$s[0],
				'bw_skill',
				array(
					'slug'        => $slug,
					'description' => $s[1],
				)
			);
		}
	}

	// Products.
	$product_ids = array();
	foreach ( benchwren_core_demo_products() as $d ) {
		$existing = wc_get_product_id_by_sku( $d['sku'] );
		if ( $existing ) {
			$product_ids[] = $existing;
			continue;
		}
		$p = new WC_Product_Simple();
		$p->set_name( $d['name'] );
		$p->set_slug( $d['slug'] );
		$p->set_status( 'publish' );
		$p->set_sku( $d['sku'] );
		$p->set_regular_price( (string) $d['price'] );
		if ( ! empty( $d['sale'] ) ) {
			$p->set_sale_price( (string) $d['sale'] );
		}
		$p->set_short_description( $d['short'] );
		$p->set_description( benchwren_core_demo_description( $d ) );
		$p->set_category_ids( ! empty( $cat_ids[ $d['cat'] ] ) ? array( $cat_ids[ $d['cat'] ] ) : array() );
		$p->set_featured( ! empty( $d['featured'] ) );
		$p->set_reviews_allowed( true );
		$p->set_catalog_visibility( isset( $d['visibility'] ) ? $d['visibility'] : 'visible' );
		if ( ! empty( $d['virtual'] ) ) {
			$p->set_virtual( true );
			$p->set_sold_individually( true );
		} else {
			$p->set_manage_stock( true );
			$p->set_stock_quantity( 'BW-SH-009' === $d['sku'] ? 6 : 40 );
			$p->set_weight( '1.2' );
		}
		$p->update_meta_data( '_bw_designer', $d['designer'] );
		if ( $d['hours'] ) {
			$p->update_meta_data( '_bw_build_hours', $d['hours'] );
		}
		if ( $d['pieces'] ) {
			$p->update_meta_data( '_bw_pieces', $d['pieces'] );
		}
		$p->update_meta_data( '_bw_age', $d['age'] );
		$p->update_meta_data( '_bw_finished_size', $d['size'] );
		$p->update_meta_data( '_bw_in_box', $d['box'] );
		$p->update_meta_data( '_bw_tools_needed', $d['tools'] );
		$p->update_meta_data( '_bw_build_along', ( isset( $d['session'] ) && ! $d['session'] ) || 'refills-tools' === $d['cat'] ? 'no' : 'yes' );
		$id = $p->save();
		if ( $id ) {
			if ( $d['skill'] ) {
				wp_set_object_terms( $id, $d['skill'], 'bw_skill' );
			}
			update_post_meta( $id, 'total_sales', (int) $d['sales'] );
			$product_ids[] = $id;
		}
	}

	// Sample reviews.
	if ( $with_reviews && ! benchwren_core_sample_review_ids() ) {
		$reviews = benchwren_core_demo_reviews();
		$n       = 0;
		foreach ( array_slice( $product_ids, 0, 16 ) as $i => $pid ) {
			$count = 2 + ( $i % 2 );
			for ( $k = 0; $k < $count; $k++ ) {
				$r   = $reviews[ $n % count( $reviews ) ];
				$cid = wp_insert_comment(
					array(
						'comment_post_ID'      => $pid,
						'comment_author'       => $r[0],
						'comment_author_email' => 'sample-review@example.com',
						'comment_content'      => $r[2],
						'comment_type'         => 'review',
						'comment_approved'     => 1,
						'comment_date'         => gmdate( 'Y-m-d H:i:s', time() - ( $n + 1 ) * 3 * DAY_IN_SECONDS ),
					)
				);
				if ( $cid ) {
					add_comment_meta( $cid, 'rating', $r[1] );
					add_comment_meta( $cid, 'verified', 0 );
					add_comment_meta( $cid, '_bw_sample', '1' );
				}
				++$n;
			}
			if ( class_exists( 'WC_Comments' ) ) {
				WC_Comments::clear_transients( $pid );
			}
		}
		benchwren_core_flush_rating_counts();
	}

	// Pages.
	$pages = array(
		'home'    => array( __( 'Home', 'benchwren-core' ), 'home', '', '' ),
		'booking' => array( __( 'Book a Hobby Kit Build-Along Session', 'benchwren-core' ), 'build-along-sessions', 'page-templates/template-booking.php', '' ),
		'pricing' => array( __( 'Hobby Kit Prices & Bench Club Membership', 'benchwren-core' ), 'hobby-kit-pricing', 'page-templates/template-pricing.php', '' ),
		'reviews' => array( __( 'Hobby Kit Reviews from Real Builders', 'benchwren-core' ), 'hobby-kit-reviews', 'page-templates/template-reviews.php', '' ),
		'compare' => array( __( 'Compare Hobby Kits Side by Side', 'benchwren-core' ), 'compare-hobby-kits', 'page-templates/template-compare.php', '' ),
		'track'   => array( __( 'Track Your Order', 'benchwren-core' ), 'track-order', 'page-templates/template-track-order.php', '' ),
		'promise' => array( __( 'The Bench Promise: Spare Parts for Life', 'benchwren-core' ), 'bench-promise', '', benchwren_core_promise_content() ),
		'notes'   => array( __( 'Build Notes', 'benchwren-core' ), 'build-notes', '', '' ),
	);
	$page_ids = array();
	foreach ( $pages as $key => $pg ) {
		$existing = get_page_by_path( $pg[1] );
		if ( $existing ) {
			$page_ids[ $key ] = $existing->ID;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $pg[0],
				'post_name'    => $pg[1],
				'post_content' => $pg[3],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			if ( $pg[2] ) {
				update_post_meta( $id, '_wp_page_template', $pg[2] );
			}
			$page_ids[ $key ] = $id;
		}
	}
	if ( ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}
	if ( ! empty( $page_ids['notes'] ) ) {
		update_option( 'page_for_posts', $page_ids['notes'] );
	}

	// Build notes posts.
	foreach ( benchwren_core_demo_posts() as $post ) {
		if ( ! get_page_by_path( $post[0], OBJECT, 'post' ) ) {
			wp_insert_post(
				array(
					'post_type'    => 'post',
					'post_status'  => 'publish',
					'post_name'    => $post[0],
					'post_title'   => $post[1],
					'post_excerpt' => $post[2],
					'post_content' => $post[3],
				)
			);
		}
	}

	// Trash the default "Hello world!" post, but only if nobody has edited it.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 'publish' === $hello->post_status && $hello->post_modified === $hello->post_date ) {
		wp_trash_post( $hello->ID );
	}

	benchwren_core_setup_menus( $page_ids, $cat_ids );
	benchwren_core_setup_shipping();

	// Review settings.
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_enable_review_rating', 'yes' );
	update_option( 'woocommerce_review_rating_required', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );

	benchwren_core_brand_emails();
	flush_rewrite_rules();
	update_option( 'benchwren_core_setup_done', time() );
}

/**
 * Long description for a demo product.
 *
 * @param array $d Product data.
 * @return string
 */
function benchwren_core_demo_description( $d ) {
	$html  = '<p>' . esc_html( $d['short'] ) . '</p>';
	$html .= '<h3>' . esc_html__( 'Why you will enjoy it', 'benchwren-core' ) . '</h3><ul>';
	$html .= '<li>' . esc_html__( 'Parts arrive in numbered bags that match each step of the booklet.', 'benchwren-core' ) . '</li>';
	$html .= '<li>' . esc_html__( 'Designed and tested by an independent studio, who earn a royalty on every kit.', 'benchwren-core' ) . '</li>';
	$html .= '<li>' . esc_html__( 'Lost or broken a part? Send the part number and we post a replacement free, for life.', 'benchwren-core' ) . '</li>';
	$html .= '</ul>';
	/* translators: %s: studio name */
	$html .= '<p>' . esc_html( sprintf( __( 'Designed by %s. Packed by hand in plastic-free packaging.', 'benchwren-core' ), $d['designer'] ) ) . '</p>';
	return $html;
}

/**
 * Bench promise page content (blocks).
 *
 * @return string
 */
function benchwren_core_promise_content() {
	return '<!-- wp:paragraph {"className":"lede"} --><p class="lede">' . esc_html__( 'A kit is only worth buying if you can finish it. These are the promises we make on every Benchwren kit.', 'benchwren-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'Spare parts for life', 'benchwren-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Every part has a number. If one goes missing, snaps or warps, email us the number and we post a replacement free of charge for as long as you own the kit. No receipts, no photos of the damage, no questions.', 'benchwren-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'Help within one working day', 'benchwren-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Stuck on a step? Send a photo. A maker who has built the kit replies with a fix, usually the same day.', 'benchwren-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'A free live build-along with every kit', 'benchwren-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Join a live online session with the designer and build alongside other people. Book any time from the build-along page.', 'benchwren-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'Plastic-free packaging', 'benchwren-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Paper-pulp trays, card parts bags and paper tape. Everything in the box can go in your home recycling.', 'benchwren-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( '30-day returns', 'benchwren-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Changed your mind? Return any unopened kit within 30 days for a full refund.', 'benchwren-core' ) . '</p><!-- /wp:paragraph -->';
}

/**
 * Demo posts: [slug, title, excerpt, content].
 *
 * @return array
 */
function benchwren_core_demo_posts() {
	return array(
		array(
			'first-hobby-kit-for-adults',
			__( 'How to Choose Your First Hobby Kit as an Adult', 'benchwren-core' ),
			__( 'Skill level, build time and the tools you really need: a no-fuss guide to picking a kit you will actually finish.', 'benchwren-core' ),
			'<!-- wp:paragraph --><p>' . esc_html__( 'The best first kit is the one you finish. Start with a First build kit that takes an evening or two, and save the 1,000-piece clipper for later.', 'benchwren-core' ) . '</p><!-- /wp:paragraph --><!-- wp:heading --><h2>' . esc_html__( 'Match the kit to your evenings', 'benchwren-core' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'If you have two free hours a week, a 4-hour kit is a satisfying fortnight. A 48-hour kit is a six-month project, which is wonderful if that is what you want.', 'benchwren-core' ) . '</p><!-- /wp:paragraph --><!-- wp:heading --><h2>' . esc_html__( 'Check the tool list', 'benchwren-core' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Every product page lists exactly what is in the box and what you might want to add. Most First build kits need nothing else.', 'benchwren-core' ) . '</p><!-- /wp:paragraph -->',
		),
		array(
			'set-up-a-small-hobby-bench',
			__( 'Set Up a Hobby Bench in a Small Flat', 'benchwren-core' ),
			__( 'A cutting mat, a good lamp and a tray with sides. Here is how to build a tiny workbench that packs away in seconds.', 'benchwren-core' ),
			'<!-- wp:paragraph --><p>' . esc_html__( 'You do not need a shed. A kitchen table, an A3 cutting mat and a daylight lamp will take you a long way.', 'benchwren-core' ) . '</p><!-- /wp:paragraph --><!-- wp:list --><ul><li>' . esc_html__( 'A tray with raised edges stops tiny parts escaping.', 'benchwren-core' ) . '</li><li>' . esc_html__( 'Keep parts in their numbered bags until the step that needs them.', 'benchwren-core' ) . '</li><li>' . esc_html__( 'Good light matters more than any tool.', 'benchwren-core' ) . '</li></ul><!-- /wp:list -->',
		),
		array(
			'meet-halyard-and-pine',
			__( 'Studio Visit: Halyard & Pine', 'benchwren-core' ),
			__( 'A retired shipwright and his daughter draw our ship models from archive plans. We visited their workshop.', 'benchwren-core' ),
			'<!-- wp:paragraph --><p>' . esc_html__( 'Every Halyard & Pine kit starts with a real hull. The pair spend weeks with archive plans before a single part is cut, then test-build each kit three times.', 'benchwren-core' ) . '</p><!-- /wp:paragraph -->',
		),
	);
}

/**
 * Create menus and assign locations.
 *
 * @param array $page_ids Page IDs.
 * @param array $cat_ids  Category term IDs.
 */
function benchwren_core_setup_menus( $page_ids, $cat_ids ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );

	$make = static function ( $name ) {
		$menu = wp_get_nav_menu_object( $name );
		if ( $menu ) {
			return array( (int) $menu->term_id, false );
		}
		$id = wp_create_nav_menu( $name );
		return array( is_wp_error( $id ) ? 0 : (int) $id, true );
	};
	$add_page = static function ( $menu_id, $page_id, $title = '' ) {
		if ( $menu_id && $page_id ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $title,
					'menu-item-object-id' => $page_id,
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}
	};

	list( $primary, $new ) = $make( 'Benchwren primary' );
	if ( $new && $primary ) {
		$add_page( $primary, wc_get_page_id( 'shop' ), __( 'Shop kits', 'benchwren-core' ) );
		$add_page( $primary, isset( $page_ids['booking'] ) ? $page_ids['booking'] : 0, __( 'Build-along', 'benchwren-core' ) );
		$add_page( $primary, isset( $page_ids['pricing'] ) ? $page_ids['pricing'] : 0, __( 'Pricing', 'benchwren-core' ) );
		$add_page( $primary, isset( $page_ids['compare'] ) ? $page_ids['compare'] : 0, __( 'Compare', 'benchwren-core' ) );
		$add_page( $primary, isset( $page_ids['reviews'] ) ? $page_ids['reviews'] : 0, __( 'Reviews', 'benchwren-core' ) );
		$add_page( $primary, isset( $page_ids['notes'] ) ? $page_ids['notes'] : 0, __( 'Build notes', 'benchwren-core' ) );
	}
	if ( $primary ) {
		$locations['primary'] = $primary;
	}

	list( $shop, $new ) = $make( 'Benchwren footer shop' );
	if ( $new && $shop ) {
		foreach ( array_slice( $cat_ids, 0, 7, true ) as $term_id ) {
			if ( $term_id ) {
				wp_update_nav_menu_item(
					$shop,
					0,
					array(
						'menu-item-object-id' => $term_id,
						'menu-item-object'    => 'product_cat',
						'menu-item-type'      => 'taxonomy',
						'menu-item-status'    => 'publish',
					)
				);
			}
		}
	}
	if ( $shop ) {
		$locations['footer-shop'] = $shop;
	}

	list( $help, $new ) = $make( 'Benchwren footer help' );
	if ( $new && $help ) {
		$add_page( $help, isset( $page_ids['track'] ) ? $page_ids['track'] : 0, __( 'Track your order', 'benchwren-core' ) );
		$add_page( $help, isset( $page_ids['promise'] ) ? $page_ids['promise'] : 0, __( 'Bench promise & spare parts', 'benchwren-core' ) );
		$add_page( $help, isset( $page_ids['booking'] ) ? $page_ids['booking'] : 0, __( 'Book a build-along', 'benchwren-core' ) );
		$add_page( $help, isset( $page_ids['pricing'] ) ? $page_ids['pricing'] : 0, __( 'Pricing & Bench Club', 'benchwren-core' ) );
		$add_page( $help, wc_get_page_id( 'myaccount' ), __( 'My account', 'benchwren-core' ) );
	}
	if ( $help ) {
		$locations['footer-help'] = $help;
	}

	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Flat rate + free shipping over the theme threshold on the "rest of world" zone.
 */
function benchwren_core_setup_shipping() {
	if ( ! class_exists( 'WC_Shipping_Zone' ) ) {
		return;
	}
	$zone    = new WC_Shipping_Zone( 0 );
	$methods = $zone->get_shipping_methods();
	if ( $methods ) {
		return;
	}
	$min  = (float) get_theme_mod( 'benchwren_free_ship', 75 );
	$flat = $zone->add_shipping_method( 'flat_rate' );
	if ( $flat ) {
		update_option(
			'woocommerce_flat_rate_' . $flat . '_settings',
			array(
				'title'      => __( 'Tracked delivery', 'benchwren-core' ),
				'tax_status' => 'taxable',
				'cost'       => '6.95',
			)
		);
	}
	$free = $zone->add_shipping_method( 'free_shipping' );
	if ( $free ) {
		update_option(
			'woocommerce_free_shipping_' . $free . '_settings',
			array(
				'title'      => __( 'Free tracked delivery', 'benchwren-core' ),
				'requires'   => 'min_amount',
				'min_amount' => (string) $min,
			)
		);
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
}
