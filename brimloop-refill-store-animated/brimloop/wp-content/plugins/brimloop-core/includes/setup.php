<?php
/**
 * Tools → Brimloop setup: one-click demo store (idempotent) and sample-review removal.
 *
 * @package BrimloopCore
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
		add_management_page( __( 'Brimloop setup', 'brimloop-core' ), __( 'Brimloop setup', 'brimloop-core' ), 'manage_options', 'brimloop-setup', 'brimloop_core_setup_page' );
	}
);

/**
 * Render the setup page.
 */
function brimloop_core_setup_page() {
	$done    = get_option( 'brimloop_core_setup_done' );
	$samples = brimloop_core_sample_review_ids();
	// phpcs:disable WordPress.Security.NonceVerification
	$msg = isset( $_GET['bl_msg'] ) ? sanitize_key( wp_unslash( $_GET['bl_msg'] ) ) : '';
	// phpcs:enable
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Brimloop setup', 'brimloop-core' ); ?></h1>
		<?php if ( 'setup' === $msg ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Done! Your demo store is ready. Visit the site to have a look.', 'brimloop-core' ); ?></p></div>
		<?php elseif ( 'reviews' === $msg ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Sample reviews removed.', 'brimloop-core' ); ?></p></div>
		<?php elseif ( 'nowc' === $msg ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'Please install and activate WooCommerce first.', 'brimloop-core' ); ?></p></div>
		<?php endif; ?>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( 'Create the demo store', 'brimloop-core' ); ?></h2>
			<p><?php esc_html_e( 'Creates 8 categories, 4 scents and 21 products with refill specs; the consultation, pricing, reviews, compare, track-order and refill-promise pages; a static home page; 3 journal posts; menus; flat-rate and free shipping; and sample reviews. Existing items with the same slug or SKU are left alone, so it is safe to run again.', 'brimloop-core' ); ?></p>
			<?php if ( $done ) : ?>
				<?php /* translators: %s: date */ ?>
				<p><em><?php echo esc_html( sprintf( __( 'Last run: %s', 'brimloop-core' ), wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $done ) ) ); ?></em></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="brimloop_setup">
				<?php wp_nonce_field( 'brimloop_setup' ); ?>
				<p><label><input type="checkbox" name="with_reviews" value="1" checked> <?php esc_html_e( 'Add sample reviews (for previewing the design only)', 'brimloop-core' ); ?></label></p>
				<?php submit_button( __( 'Run setup', 'brimloop-core' ), 'primary', 'submit', false ); ?>
			</form>
		</div>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( 'Remove sample reviews', 'brimloop-core' ); ?></h2>
			<?php /* translators: %d: count */ ?>
			<p><?php echo esc_html( sprintf( _n( '%d sample review is live.', '%d sample reviews are live.', count( $samples ), 'brimloop-core' ), count( $samples ) ) ); ?> <strong><?php esc_html_e( 'Remove them before launch: publishing invented reviews misleads customers and breaks consumer-protection rules in many countries.', 'brimloop-core' ); ?></strong></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="brimloop_remove_samples">
				<?php wp_nonce_field( 'brimloop_remove_samples' ); ?>
				<?php submit_button( __( 'Remove sample reviews', 'brimloop-core' ), 'secondary', 'submit', false, $samples ? array() : array( 'disabled' => 'disabled' ) ); ?>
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
		if ( ! current_user_can( 'manage_options' ) || ( isset( $_GET['page'] ) && 'brimloop-setup' === $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$url = admin_url( 'tools.php?page=brimloop-setup' );
		if ( ! get_option( 'brimloop_core_setup_done' ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'Brimloop Core is active.', 'brimloop-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Run the one-click demo setup', 'brimloop-core' ) . '</a></p></div>';
		} elseif ( brimloop_core_sample_review_ids() ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Your store still shows Brimloop sample reviews.', 'brimloop-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Remove them before launch', 'brimloop-core' ) . '</a></p></div>';
		}
	}
);

/**
 * IDs of sample reviews.
 *
 * @return int[]
 */
function brimloop_core_sample_review_ids() {
	return get_comments(
		array(
			'fields'     => 'ids',
			'status'     => 'all',
			'meta_key'   => '_bl_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}

/**
 * Handle "Run setup".
 */
function brimloop_core_handle_setup() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'brimloop_setup' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'brimloop-core' ) );
	}
	if ( ! brimloop_core_has_wc() ) {
		wp_safe_redirect( admin_url( 'tools.php?page=brimloop-setup&bl_msg=nowc' ) );
		exit;
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	brimloop_core_run_setup( ! empty( $_POST['with_reviews'] ) );
	wp_safe_redirect( admin_url( 'tools.php?page=brimloop-setup&bl_msg=setup' ) );
	exit;
}
add_action( 'admin_post_brimloop_setup', 'brimloop_core_handle_setup' );

/**
 * Handle "Remove sample reviews".
 */
function brimloop_core_handle_remove_samples() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'brimloop_remove_samples' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'brimloop-core' ) );
	}
	$products = array();
	foreach ( brimloop_core_sample_review_ids() as $cid ) {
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
	brimloop_core_flush_rating_counts();
	wp_safe_redirect( admin_url( 'tools.php?page=brimloop-setup&bl_msg=reviews' ) );
	exit;
}
add_action( 'admin_post_brimloop_remove_samples', 'brimloop_core_handle_remove_samples' );

/* ---------------------------------------------------------------------------
 * Demo data
 * ------------------------------------------------------------------------- */

/**
 * Categories: slug => [name, description].
 *
 * @return array
 */
function brimloop_core_demo_categories() {
	return array(
		'kitchen'           => array( __( 'Kitchen', 'brimloop-core' ), __( 'Refillable kitchen cleaning products: plant-based surface spray, dish soap and solid dish blocks in forever bottles you never throw away.', 'brimloop-core' ) ),
		'bathroom'          => array( __( 'Bathroom', 'brimloop-core' ), __( 'Eco bathroom cleaners that refill from tablets: limescale-busting bathroom spray, glass and mirror cleaner and plastic-free toilet tabs.', 'brimloop-core' ) ),
		'laundry'           => array( __( 'Laundry', 'brimloop-core' ), __( 'Refillable laundry liquid and powder that is gentle on fabrics and skin, with refill boxes that ship plastic-free.', 'brimloop-core' ) ),
		'floors-surfaces'   => array( __( 'Floors & surfaces', 'brimloop-core' ), __( 'Floor wash concentrate and wood and stone polish for a calm, streak-free home without a cupboard full of plastic.', 'brimloop-core' ) ),
		'hand-soap'         => array( __( 'Hand soap', 'brimloop-core' ), __( 'Foaming hand soap in glass bottles that you refill with dissolving tablets and tap water.', 'brimloop-core' ) ),
		'refills'           => array( __( 'Refill pouches & tablets', 'brimloop-core' ), __( 'Cleaning refills: concentrate tablets, compostable-lined pouches and refill boxes for every Brimloop bottle.', 'brimloop-core' ) ),
		'starter-kits'      => array( __( 'Starter kits', 'brimloop-core' ), __( 'Low-waste cleaning starter kits with forever bottles and first refills, ready to replace the plastic under your sink.', 'brimloop-core' ) ),
		'tools-accessories' => array( __( 'Brushes & tools', 'brimloop-core' ), __( 'Plastic-free cleaning tools: coconut-fibre brushes, compostable sponge cloths and bottle accessories.', 'brimloop-core' ) ),
	);
}

/**
 * Products.
 *
 * Keys: name, slug, sku, cat, scent, price, sale, format, size, makes, saved, badge, short, works, ingredients, featured, sales, refill, virtual, visibility.
 *
 * @return array
 */
function brimloop_core_demo_products() {
	$surfaces_all = "Counters and sealed stone\nStovetops and splashbacks\nTables and high chairs\nFridges and cupboard doors";
	return array(
		array( 'name' => 'Everyday Surface Spray', 'slug' => 'everyday-surface-spray', 'sku' => 'BL-KI-001', 'cat' => 'kitchen', 'scent' => 'lemon-leaf', 'price' => 12, 'format' => 'spray', 'size' => '16 fl oz / 473 ml', 'makes' => 0, 'saved' => 0, 'badge' => 'Best seller', 'featured' => true, 'sales' => 412, 'refill' => true,
			'short' => 'Our all-purpose spray in a forever aluminium bottle. Cuts grease and grime on almost every surface, then refills from a tablet or pouch.',
			'works' => $surfaces_all,
			'ingredients' => "Plant-derived surfactant (from coconut)\nCitric acid\nLemon peel and lemon-leaf essential oils\nWater" ),
		array( 'name' => 'Everyday Surface Refill Pouch', 'slug' => 'everyday-surface-refill-pouch', 'sku' => 'BL-RF-001', 'cat' => 'refills', 'scent' => 'lemon-leaf', 'price' => 14, 'format' => 'concentrate', 'size' => '32 fl oz / 946 ml', 'makes' => 2, 'saved' => 90, 'badge' => 'Refill', 'featured' => false, 'sales' => 288, 'refill' => true,
			'short' => 'Two full refills of Everyday Surface Spray in one lightweight pouch. Send the empty pouch back free and we clean and reuse it.',
			'works' => $surfaces_all,
			'ingredients' => "Plant-derived surfactant (from coconut)\nCitric acid\nLemon peel and lemon-leaf essential oils\nWater" ),
		array( 'name' => 'Surface Concentrate Tablets (10 pack)', 'slug' => 'surface-concentrate-tablets', 'sku' => 'BL-RF-002', 'cat' => 'refills', 'scent' => 'lemon-leaf', 'price' => 16, 'format' => 'tablet', 'size' => '10 tablets', 'makes' => 10, 'saved' => 450, 'badge' => 'Least plastic', 'featured' => true, 'sales' => 356, 'refill' => true,
			'short' => 'Drop one tablet in warm water, wait ten minutes and you have a full bottle of surface spray. Ten refills in a paper envelope that fits in your letterbox.',
			'works' => $surfaces_all,
			'ingredients' => "Sodium bicarbonate\nCitric acid\nPlant-derived surfactant\nLemon-leaf essential oil" ),
		array( 'name' => 'Cloudy Day Dish Soap', 'slug' => 'cloudy-day-dish-soap', 'sku' => 'BL-KI-002', 'cat' => 'kitchen', 'scent' => 'bergamot-garden', 'price' => 14, 'format' => 'liquid', 'size' => '16 fl oz / 473 ml', 'makes' => 0, 'saved' => 0, 'badge' => '', 'featured' => true, 'sales' => 301, 'refill' => true,
			'short' => 'A thick, gentle washing-up liquid with bergamot and eucalyptus. Lifts baked-on grease, rinses clean and is kind to hands.',
			'works' => "Dishes and glassware\nPots and pans (including cast iron, rinsed and dried)\nReusable bottles and lunch boxes",
			'ingredients' => "Plant-derived surfactants\nGlycerin\nBergamot and eucalyptus essential oils\nWater" ),
		array( 'name' => 'Solid Dish Block', 'slug' => 'solid-dish-block', 'sku' => 'BL-KI-003', 'cat' => 'kitchen', 'scent' => 'fragrance-free', 'price' => 9, 'format' => 'bar', 'size' => '6 oz / 170 g', 'makes' => 0, 'saved' => 60, 'badge' => '', 'featured' => false, 'sales' => 174, 'refill' => false,
			'short' => 'A zero-waste dish soap block that lasts about as long as three bottles of liquid. Rub a damp brush across it and scrub.',
			'works' => "Dishes and pans\nStained mugs\nSink and draining board",
			'ingredients' => "Saponified coconut and rapeseed oils\nSodium bicarbonate\nNo added fragrance" ),
		array( 'name' => 'Bathroom Reset Spray', 'slug' => 'bathroom-reset-spray', 'sku' => 'BL-BA-001', 'cat' => 'bathroom', 'scent' => 'mint-mineral', 'price' => 12, 'format' => 'spray', 'size' => '16 fl oz / 473 ml', 'makes' => 0, 'saved' => 0, 'badge' => 'New', 'featured' => true, 'sales' => 244, 'refill' => true,
			'short' => 'A limescale-lifting bathroom cleaner with lactic acid and spearmint. Leaves taps shining and the room smelling fresh, not perfumed.',
			'works' => "Taps and shower screens\nTiles and grout\nSinks, baths and toilets (outside)",
			'ingredients' => "Lactic acid (plant-derived)\nPlant-derived surfactant\nSpearmint essential oil\nWater" ),
		array( 'name' => 'Bathroom Reset Tablets (6 pack)', 'slug' => 'bathroom-reset-tablets', 'sku' => 'BL-RF-003', 'cat' => 'refills', 'scent' => 'mint-mineral', 'price' => 11, 'format' => 'tablet', 'size' => '6 tablets', 'makes' => 6, 'saved' => 270, 'badge' => 'Refill', 'featured' => false, 'sales' => 198, 'refill' => true,
			'short' => 'Six refills of Bathroom Reset Spray. Each tablet dissolves in warm tap water in about ten minutes.',
			'works' => "Taps and shower screens\nTiles and grout\nSinks and baths",
			'ingredients' => "Lactic acid\nSodium bicarbonate\nSpearmint essential oil" ),
		array( 'name' => 'Toilet Bowl Tabs (30)', 'slug' => 'toilet-bowl-tabs', 'sku' => 'BL-BA-002', 'cat' => 'bathroom', 'scent' => 'mint-mineral', 'price' => 13, 'format' => 'tablet', 'size' => '30 tabs in a card tube', 'makes' => 0, 'saved' => 140, 'badge' => '', 'featured' => false, 'sales' => 167, 'refill' => true,
			'short' => 'Drop one in, wait five minutes, brush and flush. A month of fizzing, limescale-busting cleans with no plastic bottle at all.',
			'works' => 'Toilet bowls',
			'ingredients' => "Citric acid\nSodium bicarbonate\nSpearmint essential oil" ),
		array( 'name' => 'Glass & Mirror Spray', 'slug' => 'glass-and-mirror-spray', 'sku' => 'BL-BA-003', 'cat' => 'bathroom', 'scent' => 'fragrance-free', 'price' => 12, 'format' => 'spray', 'size' => '16 fl oz / 473 ml', 'makes' => 0, 'saved' => 0, 'badge' => '', 'featured' => false, 'sales' => 133, 'refill' => true,
			'short' => 'A streak-free glass cleaner with no added scent. Great on mirrors, windows and screens (spray the cloth, not the screen).',
			'works' => "Mirrors and windows\nGlass shower screens\nStainless steel",
			'ingredients' => "Plant-derived alcohol\nPlant-derived surfactant\nWater" ),
		array( 'name' => 'Sunny Laundry Liquid', 'slug' => 'sunny-laundry-liquid', 'sku' => 'BL-LA-001', 'cat' => 'laundry', 'scent' => 'bergamot-garden', 'price' => 18, 'format' => 'liquid', 'size' => '32 fl oz / 946 ml · 64 loads', 'makes' => 0, 'saved' => 0, 'badge' => 'Best seller', 'featured' => true, 'sales' => 339, 'refill' => true,
			'short' => 'Concentrated laundry liquid that works from 30°C. Cleans brilliantly, rinses out fully and smells softly of bergamot.',
			'works' => "Everyday cottons and synthetics\nBaby clothes\nGym kit (add an extra half-dose)",
			'ingredients' => "Plant-derived surfactants\nEnzymes\nBergamot essential oil\nWater" ),
		array( 'name' => 'Laundry Powder Tin', 'slug' => 'laundry-powder-tin', 'sku' => 'BL-LA-002', 'cat' => 'laundry', 'scent' => 'fragrance-free', 'price' => 22, 'format' => 'powder', 'size' => '2.2 lb / 1 kg · 50 loads', 'makes' => 0, 'saved' => 120, 'badge' => '', 'featured' => false, 'sales' => 112, 'refill' => true,
			'short' => 'A fragrance-free, non-bio laundry powder in a steel tin with a wooden scoop. Refill it from our paper refill sacks.',
			'works' => "Whites and light colours\nTowels and bedding\nSensitive skin",
			'ingredients' => "Sodium carbonate\nSodium percarbonate\nPlant-derived surfactant" ),
		array( 'name' => 'Laundry Refill Box', 'slug' => 'laundry-refill-box', 'sku' => 'BL-RF-004', 'cat' => 'refills', 'scent' => 'bergamot-garden', 'price' => 34, 'sale' => 30, 'format' => 'concentrate', 'size' => '96 fl oz / 2.8 l · 192 loads', 'makes' => 3, 'saved' => 180, 'badge' => 'Refill', 'featured' => false, 'sales' => 151, 'refill' => true,
			'short' => 'Three refills of Sunny Laundry Liquid in a card box with a tap. The liner inside goes back to us in the free return mailer.',
			'works' => "Everyday cottons and synthetics\nBaby clothes",
			'ingredients' => "Plant-derived surfactants\nEnzymes\nBergamot essential oil\nWater" ),
		array( 'name' => 'Floor Wash Concentrate', 'slug' => 'floor-wash-concentrate', 'sku' => 'BL-FL-001', 'cat' => 'floors-surfaces', 'scent' => 'lemon-leaf', 'price' => 16, 'format' => 'concentrate', 'size' => '16 fl oz / 473 ml · 40 buckets', 'makes' => 0, 'saved' => 0, 'badge' => '', 'featured' => false, 'sales' => 126, 'refill' => true,
			'short' => 'One capful in a bucket of warm water cleans a whole floor. Safe on sealed wood, tile, vinyl and laminate.',
			'works' => "Sealed wood and laminate\nTile and vinyl\nSealed stone",
			'ingredients' => "Plant-derived surfactant\nCitric acid\nLemon-leaf essential oil\nWater" ),
		array( 'name' => 'Wood & Stone Polish', 'slug' => 'wood-and-stone-polish', 'sku' => 'BL-FL-002', 'cat' => 'floors-surfaces', 'scent' => 'bergamot-garden', 'price' => 15, 'format' => 'spray', 'size' => '12 fl oz / 355 ml', 'makes' => 0, 'saved' => 0, 'badge' => '', 'featured' => false, 'sales' => 84, 'refill' => false,
			'short' => 'A light beeswax-free polish that cleans and adds a soft sheen to sealed wood and stone in one wipe.',
			'works' => "Sealed wooden furniture\nStone worktops\nDoors and banisters",
			'ingredients' => "Plant-derived oils\nPlant-derived surfactant\nBergamot essential oil\nWater" ),
		array( 'name' => 'Foaming Hand Soap', 'slug' => 'foaming-hand-soap', 'sku' => 'BL-HS-001', 'cat' => 'hand-soap', 'scent' => 'bergamot-garden', 'price' => 14, 'format' => 'liquid', 'size' => '9 fl oz / 266 ml glass', 'makes' => 0, 'saved' => 0, 'badge' => '', 'featured' => false, 'sales' => 222, 'refill' => true,
			'short' => 'A soft, creamy foam in a heavy glass pump bottle that looks lovely by the sink. Refill it from a tablet and tap water.',
			'works' => 'Hands (kitchen and bathroom)',
			'ingredients' => "Plant-derived surfactants\nGlycerin\nAloe vera\nBergamot essential oil" ),
		array( 'name' => 'Hand Soap Refill Tablets (4 pack)', 'slug' => 'hand-soap-refill-tablets', 'sku' => 'BL-RF-005', 'cat' => 'refills', 'scent' => 'mint-mineral', 'price' => 9, 'format' => 'tablet', 'size' => '4 tablets', 'makes' => 4, 'saved' => 160, 'badge' => 'Refill', 'featured' => false, 'sales' => 205, 'refill' => true,
			'short' => 'Four refills of foaming hand soap in spearmint. Each tablet makes a full bottle in about fifteen minutes.',
			'works' => 'Hands',
			'ingredients' => "Plant-derived surfactants\nGlycerin\nSpearmint essential oil" ),
		array( 'name' => 'Whole-Home Starter Kit', 'slug' => 'whole-home-starter-kit', 'sku' => 'BL-KIT-001', 'cat' => 'starter-kits', 'scent' => '', 'price' => 64, 'sale' => 56, 'format' => 'kit', 'size' => '3 bottles + 6 tablets', 'makes' => 6, 'saved' => 270, 'badge' => 'Gift-ready', 'featured' => true, 'sales' => 263, 'refill' => false,
			'short' => 'Everything you need to clear the plastic from under your sink: three forever bottles (surface, bathroom, glass) and six refill tablets.',
			'works' => "Kitchen\nBathroom\nGlass and mirrors",
			'ingredients' => 'See each product page for full ingredients.' ),
		array( 'name' => 'Kitchen Starter Duo', 'slug' => 'kitchen-starter-duo', 'sku' => 'BL-KIT-002', 'cat' => 'starter-kits', 'scent' => 'lemon-leaf', 'price' => 32, 'format' => 'kit', 'size' => '2 bottles + 2 tablets', 'makes' => 2, 'saved' => 90, 'badge' => '', 'featured' => false, 'sales' => 141, 'refill' => false,
			'short' => 'Everyday Surface Spray and Cloudy Day Dish Soap in their forever bottles, plus two surface refill tablets to get you started.',
			'works' => "Kitchen surfaces\nDishes",
			'ingredients' => 'See each product page for full ingredients.' ),
		array( 'name' => 'Coconut-Fibre Dish Brush', 'slug' => 'coconut-fibre-dish-brush', 'sku' => 'BL-TL-001', 'cat' => 'tools-accessories', 'scent' => '', 'price' => 9, 'format' => 'tool', 'size' => 'Beech handle, replaceable head', 'makes' => 0, 'saved' => 0, 'badge' => '', 'featured' => false, 'sales' => 119, 'refill' => false,
			'short' => 'A sturdy beech-handled dish brush with coconut-fibre bristles. Swap the head when it wears out and compost the old one.',
			'works' => "Dishes and pans\nVeg scrubbing",
			'ingredients' => "FSC beech wood\nCoconut fibre\nGalvanised wire" ),
		array( 'name' => 'Plant-Cellulose Sponge Cloths (5)', 'slug' => 'plant-cellulose-sponge-cloths', 'sku' => 'BL-TL-002', 'cat' => 'tools-accessories', 'scent' => '', 'price' => 10, 'format' => 'tool', 'size' => '5 cloths, 7 × 8 in', 'makes' => 0, 'saved' => 0, 'badge' => '', 'featured' => false, 'sales' => 97, 'refill' => false,
			'short' => 'Super-absorbent cloths made from cellulose and cotton. Each one replaces stacks of paper towel and goes in the compost at the end.',
			'works' => "Counters and spills\nGlass and mirrors",
			'ingredients' => "Plant cellulose\nCotton" ),
		array( 'name' => 'Refill Club (Every 8 Weeks)', 'slug' => 'refill-club', 'sku' => 'BL-CLUB-1', 'cat' => 'refills', 'scent' => '', 'price' => 29, 'format' => '', 'size' => '', 'makes' => 0, 'saved' => 0, 'badge' => '', 'featured' => false, 'sales' => 0, 'refill' => false, 'virtual' => true, 'visibility' => 'search',
			'short' => 'Your favourite refills delivered every 8 weeks at 15% off, with free shipping, a free return mailer and the option to skip or pause any time.',
			'works' => '',
			'ingredients' => '' ),
	);
}

/**
 * Sample reviews (clearly flagged; removable in one click).
 *
 * @return array [author, rating, text]
 */
function brimloop_core_demo_reviews() {
	return array(
		array( 'Maya R.', 5, 'Finally, cleaning products I do not feel the need to hide under the sink. The bottle looks lovely on the counter.' ),
		array( 'Daniel P.', 5, 'The tablets dissolved in about ten minutes and the spray works as well as the big-brand one I used before.' ),
		array( 'Sofia L.', 4, 'Gentle scent, cleans well. I knocked a star off because the trigger was a little stiff for the first week.' ),
		array( 'Grace O.', 5, 'I have cut a whole recycling bag of plastic a month. The return mailer for pouches is such a simple idea.' ),
		array( 'Ben T.', 4, 'Great on glass and steel. Needed two sprays on greasy hob marks, but no streaks at all.' ),
		array( 'Amara N.', 5, 'Fragrance-free option is perfect for my eczema. No itchy hands after washing up for the first time in years.' ),
		array( 'Liam K.', 3, 'Cleans fine, but I prefer a stronger scent. Customer service offered to swap it for lemon leaf, which was kind.' ),
		array( 'Hannah W.', 5, 'Signed up to Refill Club and forgot about it, in a good way. Refills just turn up before I run out.' ),
	);
}

/**
 * Run the full setup.
 *
 * @param bool $with_reviews Add sample reviews.
 */
function brimloop_core_run_setup( $with_reviews = true ) {
	brimloop_core_register_taxonomy();

	// Categories.
	$cat_ids = array();
	foreach ( brimloop_core_demo_categories() as $slug => $c ) {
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

	// Scents.
	foreach ( brimloop_core_scent_terms() as $slug => $s ) {
		if ( ! get_term_by( 'slug', $slug, 'bl_scent' ) ) {
			wp_insert_term(
				$s[0],
				'bl_scent',
				array(
					'slug'        => $slug,
					'description' => $s[1],
				)
			);
		}
	}

	// Products.
	$product_ids = array();
	foreach ( brimloop_core_demo_products() as $d ) {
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
		$p->set_description( brimloop_core_demo_description( $d ) );
		$p->set_category_ids( ! empty( $cat_ids[ $d['cat'] ] ) ? array( $cat_ids[ $d['cat'] ] ) : array() );
		$p->set_featured( ! empty( $d['featured'] ) );
		$p->set_reviews_allowed( true );
		$p->set_catalog_visibility( isset( $d['visibility'] ) ? $d['visibility'] : 'visible' );
		if ( ! empty( $d['virtual'] ) ) {
			$p->set_virtual( true );
			$p->set_sold_individually( true );
		} else {
			$p->set_manage_stock( true );
			$p->set_stock_quantity( 'BL-BA-002' === $d['sku'] ? 5 : 60 );
			$p->set_weight( '0.6' );
		}
		$p->update_meta_data( '_bl_badge', $d['badge'] );
		$p->update_meta_data( '_bl_format', $d['format'] );
		$p->update_meta_data( '_bl_size', $d['size'] );
		if ( $d['makes'] ) {
			$p->update_meta_data( '_bl_makes', $d['makes'] );
		}
		if ( $d['saved'] ) {
			$p->update_meta_data( '_bl_plastic_saved', $d['saved'] );
		}
		$p->update_meta_data( '_bl_surfaces', $d['works'] );
		$p->update_meta_data( '_bl_ingredients', $d['ingredients'] );
		$p->update_meta_data( '_bl_refillable', ! empty( $d['refill'] ) ? 'yes' : 'no' );
		$id = $p->save();
		if ( $id ) {
			if ( $d['scent'] ) {
				wp_set_object_terms( $id, $d['scent'], 'bl_scent' );
			}
			update_post_meta( $id, 'total_sales', (int) $d['sales'] );
			$product_ids[] = $id;
		}
	}

	// Sample reviews.
	if ( $with_reviews && ! brimloop_core_sample_review_ids() ) {
		$reviews = brimloop_core_demo_reviews();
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
					add_comment_meta( $cid, '_bl_sample', '1' );
				}
				++$n;
			}
			if ( class_exists( 'WC_Comments' ) ) {
				WC_Comments::clear_transients( $pid );
			}
		}
		brimloop_core_flush_rating_counts();
	}

	// Pages.
	$pages = array(
		'home'    => array( __( 'Home', 'brimloop-core' ), 'home', '', '' ),
		'booking' => array( __( 'Book a Free Low-Waste Home Consultation', 'brimloop-core' ), 'refill-consultation', 'page-templates/template-booking.php', '' ),
		'pricing' => array( __( 'Refill Cleaning Prices & Refill Club Subscription', 'brimloop-core' ), 'refill-pricing', 'page-templates/template-pricing.php', '' ),
		'reviews' => array( __( 'Eco Cleaning Product Reviews from Real Homes', 'brimloop-core' ), 'eco-cleaning-reviews', 'page-templates/template-reviews.php', '' ),
		'compare' => array( __( 'Compare Refillable Cleaning Products', 'brimloop-core' ), 'compare-refills', 'page-templates/template-compare.php', '' ),
		'track'   => array( __( 'Track Your Order', 'brimloop-core' ), 'track-order', 'page-templates/template-track-order.php', '' ),
		'promise' => array( __( 'The Refill Promise: Bottles for Life', 'brimloop-core' ), 'refill-promise', '', brimloop_core_promise_content() ),
		'notes'   => array( __( 'Journal', 'brimloop-core' ), 'journal', '', '' ),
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

	// Journal posts.
	foreach ( brimloop_core_demo_posts() as $post ) {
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

	brimloop_core_setup_menus( $page_ids, $cat_ids );
	brimloop_core_setup_shipping();
	brimloop_core_setup_store_pages();
	brimloop_core_setup_payments();

	// Review settings.
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_enable_review_rating', 'yes' );
	update_option( 'woocommerce_review_rating_required', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );

	brimloop_core_brand_emails();
	flush_rewrite_rules();
	update_option( 'brimloop_core_setup_done', time() );
}

/**
 * Long description for a demo product.
 *
 * @param array $d Product data.
 * @return string
 */
function brimloop_core_demo_description( $d ) {
	$html  = '<p>' . esc_html( $d['short'] ) . '</p>';
	$html .= '<h3>' . esc_html__( 'Why it is better', 'brimloop-core' ) . '</h3><ul>';
	$html .= '<li>' . esc_html__( 'Plant-powered formulas, tested to clean as well as the products they replace.', 'brimloop-core' ) . '</li>';
	$html .= '<li>' . esc_html__( 'Forever bottles in aluminium or glass: buy once, refill for years.', 'brimloop-core' ) . '</li>';
	$html .= '<li>' . esc_html__( 'Refills ship in paper and card, and empty pouches come back to us free.', 'brimloop-core' ) . '</li>';
	$html .= '</ul>';
	$html .= '<p>' . esc_html__( 'Not tested on animals. Packed by hand and shipped plastic-free.', 'brimloop-core' ) . '</p>';
	return $html;
}

/**
 * Refill promise page content (blocks).
 *
 * @return string
 */
function brimloop_core_promise_content() {
	return '<!-- wp:paragraph {"className":"lede"} --><p class="lede">' . esc_html__( 'Switching to refills only works if it is easy and it lasts. These are the promises we make on every Brimloop order.', 'brimloop-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'Bottles for life', 'brimloop-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'If a Brimloop bottle or trigger ever breaks with normal use, tell us and we send a new one free. No receipts and no photos needed.', 'brimloop-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'Pouches back free', 'brimloop-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Every refill box doubles as a return mailer. Post your empty pouches and liners back to us for free and we clean and reuse them, or recycle them properly.', 'brimloop-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'Plastic-free shipping', 'brimloop-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Card boxes, paper tape and paper padding. Everything we ship in can go in your home recycling.', 'brimloop-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( '30-day happy home promise', 'brimloop-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Not in love with a scent or a formula? Tell us within 30 days and we refund it or swap it, even if it is opened.', 'brimloop-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'Honest ingredients', 'brimloop-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'We list every key ingredient on every product page, in plain words. If you have a question about one, just ask.', 'brimloop-core' ) . '</p><!-- /wp:paragraph -->';
}

/**
 * Demo posts: [slug, title, excerpt, content].
 *
 * @return array
 */
function brimloop_core_demo_posts() {
	return array(
		array(
			'switch-to-refillable-cleaning-products',
			__( 'How to Switch to Refillable Cleaning Products (Without Wasting What You Have)', 'brimloop-core' ),
			__( 'Use up, then refill: a calm, room-by-room plan for swapping single-use plastic bottles for forever bottles.', 'brimloop-core' ),
			'<!-- wp:paragraph --><p>' . esc_html__( 'The greenest bottle is the one you already own. Finish what is under the sink first, then replace each product with a refillable one as it runs out.', 'brimloop-core' ) . '</p><!-- /wp:paragraph --><!-- wp:heading --><h2>' . esc_html__( 'Start with the product you use most', 'brimloop-core' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'For most homes that is the kitchen spray. One forever bottle and a pack of tablets replaces about ten plastic bottles a year.', 'brimloop-core' ) . '</p><!-- /wp:paragraph --><!-- wp:heading --><h2>' . esc_html__( 'Set a refill reminder', 'brimloop-core' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Refill Club sends your refills every eight weeks, or you can pop a reminder in your calendar. Either way, you never run out mid-clean.', 'brimloop-core' ) . '</p><!-- /wp:paragraph -->',
		),
		array(
			'tablets-concentrates-or-pouches',
			__( 'Tablets, Concentrates or Pouches: Which Refill Is Right for You?', 'brimloop-core' ),
			__( 'Tablets are lightest, pouches are quickest and concentrates go furthest. Here is how to choose.', 'brimloop-core' ),
			'<!-- wp:paragraph --><p>' . esc_html__( 'All three refill the same forever bottle. The difference is how much you carry, store and send back.', 'brimloop-core' ) . '</p><!-- /wp:paragraph --><!-- wp:list --><ul><li>' . esc_html__( 'Tablets: the least packaging and they fit through a letterbox. Wait ten minutes for them to dissolve.', 'brimloop-core' ) . '</li><li>' . esc_html__( 'Pouches: pour and go. Send the empty pouch back free.', 'brimloop-core' ) . '</li><li>' . esc_html__( 'Concentrates: best for floors and laundry, where you use a little at a time.', 'brimloop-core' ) . '</li></ul><!-- /wp:list -->',
		),
		array(
			'fifteen-minute-sunday-reset',
			__( 'The 15-Minute Sunday Reset', 'brimloop-core' ),
			__( 'Three rooms, one playlist and a timer. How to make your home feel lighter before the week starts.', 'brimloop-core' ),
			'<!-- wp:paragraph --><p>' . esc_html__( 'Set a timer for fifteen minutes and work from the top of each room down: shelves, counters, then floors. Open a window while you go.', 'brimloop-core' ) . '</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>' . esc_html__( 'Keep one spray and one cloth per room so nothing has to be fetched. It is the small habit that makes the reset stick.', 'brimloop-core' ) . '</p><!-- /wp:paragraph -->',
		),
	);
}

/**
 * Create menus and assign locations.
 *
 * @param array $page_ids Page IDs.
 * @param array $cat_ids  Category term IDs.
 */
function brimloop_core_setup_menus( $page_ids, $cat_ids ) {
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

	list( $primary, $new ) = $make( 'Brimloop primary' );
	if ( $new && $primary ) {
		$add_page( $primary, wc_get_page_id( 'shop' ), __( 'Shop', 'brimloop-core' ) );
		$add_page( $primary, isset( $page_ids['pricing'] ) ? $page_ids['pricing'] : 0, __( 'Refill Club', 'brimloop-core' ) );
		$add_page( $primary, isset( $page_ids['compare'] ) ? $page_ids['compare'] : 0, __( 'Compare', 'brimloop-core' ) );
		$add_page( $primary, isset( $page_ids['reviews'] ) ? $page_ids['reviews'] : 0, __( 'Reviews', 'brimloop-core' ) );
		$add_page( $primary, isset( $page_ids['booking'] ) ? $page_ids['booking'] : 0, __( 'Free consult', 'brimloop-core' ) );
		$add_page( $primary, isset( $page_ids['notes'] ) ? $page_ids['notes'] : 0, __( 'Journal', 'brimloop-core' ) );
	}
	if ( $primary ) {
		$locations['primary'] = $primary;
	}

	list( $shop, $new ) = $make( 'Brimloop footer shop' );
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

	list( $help, $new ) = $make( 'Brimloop footer help' );
	if ( $new && $help ) {
		$add_page( $help, isset( $page_ids['track'] ) ? $page_ids['track'] : 0, __( 'Track your order', 'brimloop-core' ) );
		$add_page( $help, isset( $page_ids['promise'] ) ? $page_ids['promise'] : 0, __( 'Refill promise & returns', 'brimloop-core' ) );
		$add_page( $help, isset( $page_ids['booking'] ) ? $page_ids['booking'] : 0, __( 'Book a free consultation', 'brimloop-core' ) );
		$add_page( $help, isset( $page_ids['pricing'] ) ? $page_ids['pricing'] : 0, __( 'Pricing & Refill Club', 'brimloop-core' ) );
		$add_page( $help, wc_get_page_id( 'myaccount' ), __( 'My account', 'brimloop-core' ) );
	}
	if ( $help ) {
		$locations['footer-help'] = $help;
	}

	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Flat rate + free shipping over the theme threshold on the "rest of world" zone.
 */
function brimloop_core_setup_shipping() {
	if ( ! class_exists( 'WC_Shipping_Zone' ) ) {
		return;
	}
	$zone    = new WC_Shipping_Zone( 0 );
	$methods = $zone->get_shipping_methods();
	if ( $methods ) {
		return;
	}
	$min  = (float) get_theme_mod( 'brimloop_free_ship', 40 );
	$flat = $zone->add_shipping_method( 'flat_rate' );
	if ( $flat ) {
		update_option(
			'woocommerce_flat_rate_' . $flat . '_settings',
			array(
				'title'      => __( 'Plastic-free tracked delivery', 'brimloop-core' ),
				'tax_status' => 'taxable',
				'cost'       => '4.95',
			)
		);
	}
	$free = $zone->add_shipping_method( 'free_shipping' );
	if ( $free ) {
		update_option(
			'woocommerce_free_shipping_' . $free . '_settings',
			array(
				'title'      => __( 'Free plastic-free delivery', 'brimloop-core' ),
				'requires'   => 'min_amount',
				'min_amount' => (string) $min,
			)
		);
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
}

/**
 * Cart, checkout and privacy pages.
 *
 * The Brimloop theme styles and extends the classic cart and checkout (free-shipping
 * bar, secure-payment note, empty-cart suggestions), which the block versions never
 * render. Pages still holding WooCommerce's default cart/checkout block are switched
 * to the classic shortcodes; pages built some other way are left alone.
 */
function brimloop_core_setup_store_pages() {
	$classic = array(
		'cart'     => array( 'woocommerce/cart', 'woocommerce_cart' ),
		'checkout' => array( 'woocommerce/checkout', 'woocommerce_checkout' ),
	);
	foreach ( $classic as $key => $c ) {
		$page = get_post( wc_get_page_id( $key ) );
		if ( ! $page || 'page' !== $page->post_type ) {
			continue;
		}
		$content = trim( $page->post_content );
		if ( '' === $content || 0 === strpos( $content, '<!-- wp:' . $c[0] . ' ' ) ) {
			wp_update_post(
				array(
					'ID'           => $page->ID,
					'post_content' => '<!-- wp:shortcode -->[' . $c[1] . ']<!-- /wp:shortcode -->',
				)
			);
		}
	}

	// Privacy page: the footer links to it, but WordPress creates it as a draft.
	$privacy_id = (int) get_option( 'wp_page_for_privacy_policy' );
	$privacy    = $privacy_id ? get_post( $privacy_id ) : null;
	if ( $privacy && 'draft' === $privacy->post_status && $privacy->post_modified === $privacy->post_date ) {
		wp_update_post(
			array(
				'ID'           => $privacy->ID,
				'post_status'  => 'publish',
				'post_content' => brimloop_core_privacy_content(),
			)
		);
	}

	// The default "Sample Page" has no place in the store.
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample && 'publish' === $sample->post_status && $sample->post_modified === $sample->post_date ) {
		wp_trash_post( $sample->ID );
	}
}

/**
 * Plain-language privacy policy (blocks). Review it before launch.
 *
 * @return string
 */
function brimloop_core_privacy_content() {
	$sections = array(
		__( 'What we collect', 'brimloop-core' )      => __( 'When you order, we collect your name, email, phone number and delivery address so we can ship your refills and keep you updated. When you book a consultation or join the newsletter, we keep the details you type into that form.', 'brimloop-core' ),
		__( 'How we use it', 'brimloop-core' )        => __( 'We use your details to process and deliver orders, send order and shipping emails, run your Refill Club deliveries, answer your questions and, only if you asked for it, send the Brimloop newsletter.', 'brimloop-core' ),
		__( 'Payments', 'brimloop-core' )             => __( 'Card payments are handled by our payment provider. We never see or store your full card number.', 'brimloop-core' ),
		__( 'Cookies', 'brimloop-core' )              => __( 'We use the cookies a shop needs to work, such as keeping items in your bag and keeping you signed in. The site also remembers small preferences in your browser, like whether you paused the animations.', 'brimloop-core' ),
		__( 'Who we share it with', 'brimloop-core' ) => __( 'Only the companies that help us run the shop: our payment provider, our delivery partners and our email service. We never sell your data.', 'brimloop-core' ),
		__( 'Your choices', 'brimloop-core' )         => __( 'You can unsubscribe from emails at any time, and you can ask us to see, correct or delete the personal data we hold about you. Just reply to any Brimloop email.', 'brimloop-core' ),
	);
	$html = '<!-- wp:paragraph {"className":"lede"} --><p class="lede">' . esc_html__( 'We keep only the information we need to get refills to your door, and we look after it carefully.', 'brimloop-core' ) . '</p><!-- /wp:paragraph -->';
	foreach ( $sections as $heading => $text ) {
		$html .= '<!-- wp:heading --><h2>' . esc_html( $heading ) . '</h2><!-- /wp:heading -->';
		$html .= '<!-- wp:paragraph --><p>' . esc_html( $text ) . '</p><!-- /wp:paragraph -->';
	}
	return $html;
}

/**
 * Turn on "Pay on delivery" when no payment method is enabled, so the demo
 * store can take an order end to end. Connect a real gateway before launch.
 */
function brimloop_core_setup_payments() {
	if ( ! function_exists( 'WC' ) || ! WC()->payment_gateways() ) {
		return;
	}
	foreach ( WC()->payment_gateways()->payment_gateways() as $gateway ) {
		if ( 'yes' === $gateway->enabled ) {
			return;
		}
	}
	$settings = get_option( 'woocommerce_cod_settings', array() );
	$settings = is_array( $settings ) ? $settings : array();
	update_option(
		'woocommerce_cod_settings',
		array_merge(
			$settings,
			array(
				'enabled'      => 'yes',
				'title'        => __( 'Pay on delivery', 'brimloop-core' ),
				'description'  => __( 'Pay when your refills arrive.', 'brimloop-core' ),
				'instructions' => __( 'Please have payment ready when your Brimloop order arrives.', 'brimloop-core' ),
			)
		)
	);
}
