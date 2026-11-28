<?php
/**
 * Tools → Coverlore setup: one-click demo store (idempotent) and sample-review removal.
 *
 * @package CoverloreCore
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
		add_management_page( __( 'Coverlore setup', 'coverlore-core' ), __( 'Coverlore setup', 'coverlore-core' ), 'manage_options', 'coverlore-setup', 'coverlore_core_setup_page' );
	}
);

/**
 * Render the setup page.
 */
function coverlore_core_setup_page() {
	$done    = get_option( 'coverlore_core_setup_done' );
	$samples = coverlore_core_sample_review_ids();
	// phpcs:disable WordPress.Security.NonceVerification
	$msg = isset( $_GET['cl_msg'] ) ? sanitize_key( wp_unslash( $_GET['cl_msg'] ) ) : '';
	// phpcs:enable
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Coverlore setup', 'coverlore-core' ); ?></h1>
		<?php if ( 'setup' === $msg ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Done! Your demo store is ready. Visit the site to have a look.', 'coverlore-core' ); ?></p></div>
		<?php elseif ( 'reviews' === $msg ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Sample reviews removed.', 'coverlore-core' ); ?></p></div>
		<?php elseif ( 'nowc' === $msg ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'Please install and activate WooCommerce first.', 'coverlore-core' ); ?></p></div>
		<?php endif; ?>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( 'Create the demo store', 'coverlore-core' ); ?></h2>
			<p><?php esc_html_e( 'Creates 8 categories, 4 phone models and 21 products with case specs; the Case Studio, pricing, reviews, compare, track-order and promise pages; a static home page; 3 journal posts; menus; flat-rate and free shipping; and sample reviews. Existing items with the same slug or SKU are left alone, so it is safe to run again.', 'coverlore-core' ); ?></p>
			<?php if ( $done ) : ?>
				<?php /* translators: %s: date */ ?>
				<p><em><?php echo esc_html( sprintf( __( 'Last run: %s', 'coverlore-core' ), wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $done ) ) ); ?></em></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="coverlore_setup">
				<?php wp_nonce_field( 'coverlore_setup' ); ?>
				<p><label><input type="checkbox" name="with_reviews" value="1" checked> <?php esc_html_e( 'Add sample reviews (for previewing the design only)', 'coverlore-core' ); ?></label></p>
				<?php submit_button( __( 'Run setup', 'coverlore-core' ), 'primary', 'submit', false ); ?>
			</form>
		</div>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( 'Remove sample reviews', 'coverlore-core' ); ?></h2>
			<?php /* translators: %d: count */ ?>
			<p><?php echo esc_html( sprintf( _n( '%d sample review is live.', '%d sample reviews are live.', count( $samples ), 'coverlore-core' ), count( $samples ) ) ); ?> <strong><?php esc_html_e( 'Remove them before launch: publishing invented reviews misleads customers and breaks consumer-protection rules in many countries.', 'coverlore-core' ); ?></strong></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="coverlore_remove_samples">
				<?php wp_nonce_field( 'coverlore_remove_samples' ); ?>
				<?php submit_button( __( 'Remove sample reviews', 'coverlore-core' ), 'secondary', 'submit', false, $samples ? array() : array( 'disabled' => 'disabled' ) ); ?>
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
		if ( ! current_user_can( 'manage_options' ) || ( isset( $_GET['page'] ) && 'coverlore-setup' === $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$url = admin_url( 'tools.php?page=coverlore-setup' );
		if ( ! get_option( 'coverlore_core_setup_done' ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'Coverlore Core is active.', 'coverlore-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Run the one-click demo setup', 'coverlore-core' ) . '</a></p></div>';
		} elseif ( coverlore_core_sample_review_ids() ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Your store still shows Coverlore sample reviews.', 'coverlore-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Remove them before launch', 'coverlore-core' ) . '</a></p></div>';
		}
	}
);

/**
 * IDs of sample reviews.
 *
 * @return int[]
 */
function coverlore_core_sample_review_ids() {
	return get_comments(
		array(
			'fields'     => 'ids',
			'status'     => 'all',
			'meta_key'   => '_cl_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}

/**
 * Handle "Run setup".
 */
function coverlore_core_handle_setup() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'coverlore_setup' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'coverlore-core' ) );
	}
	if ( ! coverlore_core_has_wc() ) {
		wp_safe_redirect( admin_url( 'tools.php?page=coverlore-setup&cl_msg=nowc' ) );
		exit;
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	coverlore_core_run_setup( ! empty( $_POST['with_reviews'] ) );
	wp_safe_redirect( admin_url( 'tools.php?page=coverlore-setup&cl_msg=setup' ) );
	exit;
}
add_action( 'admin_post_coverlore_setup', 'coverlore_core_handle_setup' );

/**
 * Handle "Remove sample reviews".
 */
function coverlore_core_handle_remove_samples() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'coverlore_remove_samples' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'coverlore-core' ) );
	}
	$products = array();
	foreach ( coverlore_core_sample_review_ids() as $cid ) {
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
	coverlore_core_flush_rating_counts();
	wp_safe_redirect( admin_url( 'tools.php?page=coverlore-setup&cl_msg=reviews' ) );
	exit;
}
add_action( 'admin_post_coverlore_remove_samples', 'coverlore_core_handle_remove_samples' );

/* ---------------------------------------------------------------------------
 * Demo data
 * ------------------------------------------------------------------------- */

/**
 * Categories: slug => [name, description].
 *
 * @return array
 */
function coverlore_core_demo_categories() {
	return array(
		'everyday-cases'    => array( __( 'Everyday cases', 'coverlore-core' ), __( 'Protective phone cases for everyday life: soft-touch, drop-tested to 10 ft and made with recycled materials, in colours you will want to show off.', 'coverlore-core' ) ),
		'slim-clear'        => array( __( 'Slim & clear', 'coverlore-core' ), __( 'Slim phone cases and anti-yellowing clear cases that add almost no bulk but still guard corners, cameras and screens.', 'coverlore-core' ) ),
		'rugged-cases'      => array( __( 'Rugged cases', 'coverlore-core' ), __( 'Rugged phone cases drop-tested up to 20 ft, with raised camera lips and grippy sides for hikes, building sites and busy hands.', 'coverlore-core' ) ),
		'custom-cases'      => array( __( 'Make it your own', 'coverlore-core' ), __( 'Custom phone cases with your initials, name or a favourite photo. Personalised in our studio and shipped in three working days.', 'coverlore-core' ) ),
		'wallets-folios'    => array( __( 'Wallets & folios', 'coverlore-core' ), __( 'MagSafe card wallets and vegan leather folio cases that carry your cards, cash and ID with your phone.', 'coverlore-core' ) ),
		'straps-charms'     => array( __( 'Straps & charms', 'coverlore-core' ), __( 'Phone straps, crossbody cords and beaded phone charms that clip into any Coverlore case.', 'coverlore-core' ) ),
		'chargers-magsafe'  => array( __( 'Chargers & MagSafe', 'coverlore-core' ), __( 'MagSafe and Qi2 wireless chargers, magnetic grips and stands that work through every Coverlore magnetic case.', 'coverlore-core' ) ),
		'screen-protection' => array( __( 'Screen protection', 'coverlore-core' ), __( 'Tempered-glass and privacy screen protectors with an alignment frame, so they go on straight and bubble-free first time.', 'coverlore-core' ) ),
	);
}

/**
 * Products.
 *
 * Keys: name, slug, sku, cat, device (array of device slugs, empty for universal accessories), price, sale, style, finish,
 * drop, recycled, badge, short, features, materials, featured, sales, custom, virtual, visibility.
 *
 * @return array
 */
function coverlore_core_demo_products() {
	$all  = array( 'iphone-16-pro', 'iphone-16', 'galaxy-s25', 'pixel-9' );
	$mags = "Built-in magnet ring for MagSafe and Qi2 chargers and wallets\nRaised lip around the camera and screen\nClicky, easy-press buttons\nWireless charging works straight through";
	return array(
		array( 'name' => 'Soft Orbit Case', 'slug' => 'soft-orbit-case', 'sku' => 'CL-EV-001', 'cat' => 'everyday-cases', 'device' => $all, 'price' => 38, 'style' => 'everyday', 'finish' => 'Buttercream, soft-touch matte', 'drop' => 10, 'recycled' => 60, 'badge' => 'Best seller', 'featured' => true, 'sales' => 520, 'custom' => true,
			'short' => 'Our everyday favourite: a soft-touch case with a cushioned core, a magnetic ring and a raised camera lip. Add your initials for a few dollars more.',
			'features' => $mags,
			'materials' => "Shell: 60% recycled TPU and polycarbonate\nLining: microfibre\nMagnets: N52 neodymium ring" ),
		array( 'name' => 'Cherry Check Case', 'slug' => 'cherry-check-case', 'sku' => 'CL-EV-002', 'cat' => 'everyday-cases', 'device' => $all, 'price' => 42, 'style' => 'everyday', 'finish' => 'Cherry and cream check, gloss', 'drop' => 10, 'recycled' => 55, 'badge' => '', 'featured' => true, 'sales' => 344, 'custom' => true,
			'short' => 'A cheerful red-and-cream check, printed edge to edge so it never peels. Same protection as our Soft Orbit Case.',
			'features' => $mags . "\nScratch-resistant UV print",
			'materials' => "Shell: 55% recycled TPU and polycarbonate\nInk: UV-cured, low-odour" ),
		array( 'name' => 'Lilac Grip Case', 'slug' => 'lilac-grip-case', 'sku' => 'CL-EV-003', 'cat' => 'everyday-cases', 'device' => $all, 'price' => 44, 'style' => 'everyday', 'finish' => 'Lilac with ridged side grips', 'drop' => 12, 'recycled' => 50, 'badge' => 'New', 'featured' => false, 'sales' => 128, 'custom' => true,
			'short' => 'Ridged sides you can feel without looking, for one-handed scrolling on the bus. Drop-tested to 12 ft.',
			'features' => $mags . "\nRidged, non-slip side grips",
			'materials' => "Shell: 50% recycled TPU and polycarbonate\nGrips: plant-based TPE" ),
		array( 'name' => 'Featherweight Slim Case', 'slug' => 'featherweight-slim-case', 'sku' => 'CL-SC-001', 'cat' => 'slim-clear', 'device' => $all, 'price' => 32, 'style' => 'slim', 'finish' => 'Smoke grey, frosted', 'drop' => 6, 'recycled' => 70, 'badge' => '', 'featured' => false, 'sales' => 212, 'custom' => false,
			'short' => 'Just 1.1 mm thin and 18 g light. Keeps scratches and scuffs off without hiding the shape of your phone.',
			'features' => "Under 1.2 mm thin\nRaised camera lip\nWorks with wireless charging",
			'materials' => "70% recycled polycarbonate\nFrosted, fingerprint-resistant finish" ),
		array( 'name' => 'Crystal Clear MagSafe Case', 'slug' => 'crystal-clear-magsafe-case', 'sku' => 'CL-SC-002', 'cat' => 'slim-clear', 'device' => $all, 'price' => 36, 'style' => 'clear', 'finish' => 'Crystal clear', 'drop' => 8, 'recycled' => 40, 'badge' => 'Stays clear', 'featured' => true, 'sales' => 401, 'custom' => false,
			'short' => 'Show off your phone colour. An anti-yellowing coating keeps it clear for longer, and the magnet ring snaps onto MagSafe accessories.',
			'features' => $mags . "\nAnti-yellowing coating",
			'materials' => "40% recycled polycarbonate back\nTPU bumper" ),
		array( 'name' => 'Pressed Petals Clear Case', 'slug' => 'pressed-petals-clear-case', 'sku' => 'CL-SC-003', 'cat' => 'slim-clear', 'device' => $all, 'price' => 46, 'style' => 'clear', 'finish' => 'Clear with printed wildflowers', 'drop' => 8, 'recycled' => 40, 'badge' => '', 'featured' => false, 'sales' => 163, 'custom' => false,
			'short' => 'Hand-drawn meadow flowers printed inside a clear case, so the design sits safely under the surface.',
			'features' => "Print sealed inside the case\nRaised camera lip\nWorks with wireless charging",
			'materials' => "40% recycled polycarbonate\nTPU bumper" ),
		array( 'name' => 'Trailproof Rugged Case', 'slug' => 'trailproof-rugged-case', 'sku' => 'CL-RG-001', 'cat' => 'rugged-cases', 'device' => $all, 'price' => 52, 'style' => 'rugged', 'finish' => 'Moss green', 'drop' => 20, 'recycled' => 40, 'badge' => '20 ft drop', 'featured' => true, 'sales' => 287, 'custom' => false,
			'short' => 'Two layers, air-cushion corners and a sliding camera cover. Built for trails, worksites and toddlers.',
			'features' => "Air-cushion corners\nSliding camera cover\nLanyard loop\nMagnet ring for MagSafe and Qi2",
			'materials' => "Outer: 40% recycled polycarbonate\nInner: shock-absorbing TPU" ),
		array( 'name' => 'Bumper Shield Case', 'slug' => 'bumper-shield-case', 'sku' => 'CL-RG-002', 'cat' => 'rugged-cases', 'device' => $all, 'price' => 48, 'style' => 'rugged', 'finish' => 'Ink black with peach bumpers', 'drop' => 16, 'recycled' => 35, 'badge' => '', 'featured' => false, 'sales' => 96, 'custom' => false,
			'short' => 'Chunky colour-pop bumpers soak up knocks while the slim back stays pocketable.',
			'features' => "Thick corner bumpers\nRaised lip around the camera and screen\nGrippy texture",
			'materials' => "35% recycled polycarbonate\nTPU bumpers" ),
		array( 'name' => 'Monogram Case', 'slug' => 'monogram-case', 'sku' => 'CL-CU-001', 'cat' => 'custom-cases', 'device' => $all, 'price' => 46, 'style' => 'everyday', 'finish' => 'Cream with your initials in ink', 'drop' => 10, 'recycled' => 60, 'badge' => 'Make it yours', 'featured' => true, 'sales' => 412, 'custom' => true,
			'short' => 'Your initials set in our serif or script, printed in our studio and shipped in three working days. Personalisation is included in the price.',
			'features' => $mags . "\nPersonalised in our studio",
			'materials' => "Shell: 60% recycled TPU and polycarbonate\nInk: UV-cured, scratch-resistant" ),
		array( 'name' => 'Photo Print Case', 'slug' => 'photo-print-case', 'sku' => 'CL-CU-002', 'cat' => 'custom-cases', 'device' => $all, 'price' => 54, 'style' => 'everyday', 'finish' => 'Your photo, gloss print', 'drop' => 10, 'recycled' => 55, 'badge' => '', 'featured' => false, 'sales' => 230, 'custom' => true,
			'short' => 'Your favourite photo, printed edge to edge. After checkout we email you a link to upload it and send a proof before we print.',
			'features' => $mags . "\nFree digital proof before printing",
			'materials' => "Shell: 55% recycled TPU and polycarbonate\nInk: UV-cured, scratch-resistant" ),
		array( 'name' => 'Name Script Clear Case', 'slug' => 'name-script-clear-case', 'sku' => 'CL-CU-003', 'cat' => 'custom-cases', 'device' => $all, 'price' => 44, 'style' => 'clear', 'finish' => 'Clear with your name in script', 'drop' => 8, 'recycled' => 40, 'badge' => '', 'featured' => false, 'sales' => 151, 'custom' => true,
			'short' => 'Your name in flowing script on an anti-yellowing clear case. Choose the name at checkout.',
			'features' => "Anti-yellowing coating\nPersonalised in our studio\nWorks with wireless charging",
			'materials' => "40% recycled polycarbonate\nTPU bumper" ),
		array( 'name' => 'MagSafe Card Wallet', 'slug' => 'magsafe-card-wallet', 'sku' => 'CL-WA-001', 'cat' => 'wallets-folios', 'device' => array(), 'price' => 34, 'style' => 'wallet', 'finish' => 'Peach vegan leather', 'drop' => 0, 'recycled' => 30, 'badge' => '', 'featured' => false, 'sales' => 266, 'custom' => true,
			'short' => 'Holds three cards and snaps onto any MagSafe or Coverlore magnetic case. A thumb cut-out pushes cards out easily.',
			'features' => "Holds 3 cards\nStrong N52 magnets\nRFID-blocking layer",
			'materials' => "Plant-based vegan leather (30% cactus)\nRecycled polyester lining" ),
		array( 'name' => 'Vegan Leather Folio', 'slug' => 'vegan-leather-folio', 'sku' => 'CL-WA-002', 'cat' => 'wallets-folios', 'device' => $all, 'price' => 58, 'style' => 'wallet', 'finish' => 'Espresso brown', 'drop' => 6, 'recycled' => 30, 'badge' => '', 'featured' => false, 'sales' => 88, 'custom' => true,
			'short' => 'A book-style folio with three card slots, a cash pocket and a cover that folds into a stand. We emboss your initials for free.',
			'features' => "3 card slots and a cash pocket\nFolds into a viewing stand\nMagnetic clasp",
			'materials' => "Plant-based vegan leather (30% cactus)\nMicrofibre lining" ),
		array( 'name' => 'Loop & Link Strap Set', 'slug' => 'loop-and-link-strap-set', 'sku' => 'CL-ST-001', 'cat' => 'straps-charms', 'device' => array(), 'price' => 29, 'style' => 'strap', 'finish' => 'Lilac and lime', 'drop' => 0, 'recycled' => 80, 'badge' => 'New', 'featured' => true, 'sales' => 190, 'custom' => false,
			'short' => 'A wrist loop and a detachable chain link that clip into the lanyard tab of any Coverlore case, or any case with a strap hole.',
			'features' => "Wrist loop and chain link\nUniversal strap tab included\nQuick-release clip",
			'materials' => "80% recycled polyester webbing\nZinc-alloy clip" ),
		array( 'name' => 'Letter Bead Charm', 'slug' => 'letter-bead-charm', 'sku' => 'CL-ST-002', 'cat' => 'straps-charms', 'device' => array(), 'price' => 18, 'style' => 'strap', 'finish' => 'Pastel beads', 'drop' => 0, 'recycled' => 0, 'badge' => '', 'featured' => false, 'sales' => 205, 'custom' => true,
			'short' => 'A short beaded charm spelling a name or word of up to 8 letters. Strung by hand in our studio.',
			'features' => "Up to 8 letters\nStrung by hand\nFits any strap tab",
			'materials' => "Glass and acrylic beads\nNylon cord" ),
		array( 'name' => 'Crossbody Cord', 'slug' => 'crossbody-cord', 'sku' => 'CL-ST-003', 'cat' => 'straps-charms', 'device' => array(), 'price' => 32, 'style' => 'strap', 'finish' => 'Ink black', 'drop' => 0, 'recycled' => 80, 'badge' => '', 'featured' => false, 'sales' => 74, 'custom' => false,
			'short' => 'An adjustable braided cord that turns your phone into a hands-free crossbody bag.',
			'features' => "Adjusts from 90 to 150 cm\nUniversal strap tab included",
			'materials' => "80% recycled polyester cord\nZinc-alloy hardware" ),
		array( 'name' => 'Orbit MagSafe Charger (15W)', 'slug' => 'orbit-magsafe-charger', 'sku' => 'CL-PW-001', 'cat' => 'chargers-magsafe', 'device' => array(), 'price' => 45, 'style' => 'power', 'finish' => 'Cream', 'drop' => 0, 'recycled' => 20, 'badge' => '', 'featured' => false, 'sales' => 140, 'custom' => false,
			'short' => 'A Qi2-certified magnetic charging puck that snaps into place and charges at up to 15W. USB-C cable included.',
			'features' => "Qi2 certified, up to 15W\nWorks through Coverlore magnetic cases\n1 m braided USB-C cable",
			'materials' => "Aluminium and recycled plastic housing" ),
		array( 'name' => 'Ring Grip Stand', 'slug' => 'ring-grip-stand', 'sku' => 'CL-PW-002', 'cat' => 'chargers-magsafe', 'device' => array(), 'price' => 22, 'style' => 'power', 'finish' => 'Lime', 'drop' => 0, 'recycled' => 0, 'badge' => '', 'featured' => false, 'sales' => 118, 'custom' => false,
			'short' => 'A magnetic finger ring that doubles as a landscape or portrait stand. Pop it off before you charge.',
			'features' => "Magnetic, no adhesive\nWorks as a stand in two directions",
			'materials' => "Zinc alloy and silicone" ),
		array( 'name' => 'Clear Glass Screen Protector (2 pack)', 'slug' => 'clear-glass-screen-protector', 'sku' => 'CL-SP-001', 'cat' => 'screen-protection', 'device' => $all, 'price' => 24, 'style' => 'screen', 'finish' => 'Clear, 9H tempered glass', 'drop' => 0, 'recycled' => 0, 'badge' => '', 'featured' => false, 'sales' => 298, 'custom' => false,
			'short' => 'Two tempered-glass protectors with an alignment frame, so they go on straight and bubble-free first time.',
			'features' => "2 protectors in the pack\nAlignment frame included\nCase-friendly edges",
			'materials' => "9H tempered glass\nOleophobic coating" ),
		array( 'name' => 'Privacy Glass Screen Protector', 'slug' => 'privacy-glass-screen-protector', 'sku' => 'CL-SP-002', 'cat' => 'screen-protection', 'device' => array( 'iphone-16-pro', 'iphone-16' ), 'price' => 29, 'style' => 'screen', 'finish' => 'Privacy tint', 'drop' => 0, 'recycled' => 0, 'badge' => '', 'featured' => false, 'sales' => 87, 'custom' => false,
			'short' => 'Looks clear head-on and dark from the side, so your messages stay yours on the train.',
			'features' => "Privacy view from 30 degrees\nAlignment frame included\nCase-friendly edges",
			'materials' => "9H tempered glass with privacy filter" ),
		array( 'name' => 'Upgrade Pass (2 years)', 'slug' => 'upgrade-pass', 'sku' => 'CL-PASS-1', 'cat' => 'custom-cases', 'device' => array(), 'price' => 12, 'style' => '', 'finish' => '', 'drop' => 0, 'recycled' => 0, 'badge' => '', 'featured' => false, 'sales' => 0, 'custom' => false, 'virtual' => true, 'visibility' => 'search',
			'short' => 'Change phones within two years and swap your Coverlore case for a new one in the same design, free. Send the old case back and we recycle it.',
			'features' => '',
			'materials' => '' ),
	);
}

/**
 * Sample reviews (clearly flagged; removable in one click).
 *
 * @return array [author, rating, text]
 */
function coverlore_core_demo_reviews() {
	return array(
		array( 'Kai L.', 5, 'The first case that feels like an accessory, not an afterthought. The soft-touch finish still looks new after three months.' ),
		array( 'Priya S.', 5, 'Dropped my phone down the stairs on day two. Not a scratch on the phone, and only a scuff on the corner of the case.' ),
		array( 'Tom H.', 4, 'Fits perfectly and the magnets are strong. One star off because the buttons were a bit stiff for the first week.' ),
		array( 'Lena M.', 5, 'My initials came out crisp and the case arrived in three days. It made a lovely birthday present.' ),
		array( 'Jordan B.', 4, 'Clear case is still clear after two months, which never happened with my old one. Slightly slippery in the hand.' ),
		array( 'Aisha K.', 5, 'The design session was so helpful. They talked me out of a busy photo and the monogram looks far better.' ),
		array( 'Marco D.', 3, 'Nice case, but I ordered the wrong model. They swapped it quickly and paid for the return, so no complaints.' ),
		array( 'Ruth A.', 5, 'Used the Upgrade Pass when I changed phones and had the same design for my new one within a week.' ),
	);
}

/**
 * Run the full setup.
 *
 * @param bool $with_reviews Add sample reviews.
 */
function coverlore_core_run_setup( $with_reviews = true ) {
	coverlore_core_register_taxonomy();

	// Categories.
	$cat_ids = array();
	foreach ( coverlore_core_demo_categories() as $slug => $c ) {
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

	// Devices.
	foreach ( coverlore_core_device_terms() as $slug => $s ) {
		if ( ! get_term_by( 'slug', $slug, 'cl_device' ) ) {
			wp_insert_term(
				$s[0],
				'cl_device',
				array(
					'slug'        => $slug,
					'description' => $s[1],
				)
			);
		}
	}

	// Products.
	$product_ids = array();
	foreach ( coverlore_core_demo_products() as $d ) {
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
		$p->set_description( coverlore_core_demo_description( $d ) );
		$p->set_category_ids( ! empty( $cat_ids[ $d['cat'] ] ) ? array( $cat_ids[ $d['cat'] ] ) : array() );
		$p->set_featured( ! empty( $d['featured'] ) );
		$p->set_reviews_allowed( true );
		$p->set_catalog_visibility( isset( $d['visibility'] ) ? $d['visibility'] : 'visible' );
		if ( ! empty( $d['virtual'] ) ) {
			$p->set_virtual( true );
			$p->set_sold_individually( true );
		} else {
			$p->set_manage_stock( true );
			$p->set_stock_quantity( 'CL-RG-002' === $d['sku'] ? 4 : 80 );
			$p->set_weight( '0.12' );
		}
		$p->update_meta_data( '_cl_badge', $d['badge'] );
		$p->update_meta_data( '_cl_style', $d['style'] );
		$p->update_meta_data( '_cl_finish', $d['finish'] );
		if ( $d['drop'] ) {
			$p->update_meta_data( '_cl_drop', $d['drop'] );
		}
		if ( $d['recycled'] ) {
			$p->update_meta_data( '_cl_recycled', $d['recycled'] );
		}
		$p->update_meta_data( '_cl_features', $d['features'] );
		$p->update_meta_data( '_cl_materials', $d['materials'] );
		$p->update_meta_data( '_cl_custom', ! empty( $d['custom'] ) ? 'yes' : 'no' );
		$id = $p->save();
		if ( $id ) {
			if ( $d['device'] ) {
				wp_set_object_terms( $id, $d['device'], 'cl_device' );
			}
			update_post_meta( $id, 'total_sales', (int) $d['sales'] );
			$product_ids[] = $id;
		}
	}

	// Sample reviews.
	if ( $with_reviews && ! coverlore_core_sample_review_ids() ) {
		$reviews = coverlore_core_demo_reviews();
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
					add_comment_meta( $cid, '_cl_sample', '1' );
				}
				++$n;
			}
			if ( class_exists( 'WC_Comments' ) ) {
				WC_Comments::clear_transients( $pid );
			}
		}
		coverlore_core_flush_rating_counts();
	}

	// Pages.
	$pages = array(
		'home'    => array( __( 'Home', 'coverlore-core' ), 'home', '', '' ),
		'booking' => array( __( 'Book a Free Custom Phone Case Design Session', 'coverlore-core' ), 'case-studio', 'page-templates/template-booking.php', '' ),
		'pricing' => array( __( 'Custom Phone Case Prices & the Upgrade Pass', 'coverlore-core' ), 'phone-case-prices', 'page-templates/template-pricing.php', '' ),
		'reviews' => array( __( 'Phone Case Reviews from Real Customers', 'coverlore-core' ), 'phone-case-reviews', 'page-templates/template-reviews.php', '' ),
		'compare' => array( __( 'Compare Phone Cases Side by Side', 'coverlore-core' ), 'compare-phone-cases', 'page-templates/template-compare.php', '' ),
		'track'   => array( __( 'Track Your Order', 'coverlore-core' ), 'track-order', 'page-templates/template-track-order.php', '' ),
		'promise' => array( __( 'The Coverlore Promise: Fit, Returns & Warranty', 'coverlore-core' ), 'coverlore-promise', '', coverlore_core_promise_content() ),
		'notes'   => array( __( 'Journal', 'coverlore-core' ), 'journal', '', '' ),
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
	foreach ( coverlore_core_demo_posts() as $post ) {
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

	coverlore_core_setup_menus( $page_ids, $cat_ids );
	coverlore_core_setup_shipping();

	// Review settings.
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_enable_review_rating', 'yes' );
	update_option( 'woocommerce_review_rating_required', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );

	coverlore_core_brand_emails();
	flush_rewrite_rules();
	update_option( 'coverlore_core_setup_done', time() );
}

/**
 * Long description for a demo product.
 *
 * @param array $d Product data.
 * @return string
 */
function coverlore_core_demo_description( $d ) {
	$html  = '<p>' . esc_html( $d['short'] ) . '</p>';
	$html .= '<h3>' . esc_html__( 'Made to be carried', 'coverlore-core' ) . '</h3><ul>';
	$html .= '<li>' . esc_html__( 'Cut for your exact phone model, with precise openings for cameras, buttons and ports.', 'coverlore-core' ) . '</li>';
	$html .= '<li>' . esc_html__( 'Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.', 'coverlore-core' ) . '</li>';
	$html .= '<li>' . esc_html__( 'Ordered the wrong model? We swap it free within 30 days.', 'coverlore-core' ) . '</li>';
	$html .= '</ul>';
	$html .= '<p>' . esc_html__( 'Designed in our studio. Personalised orders are printed by hand and ship in three working days.', 'coverlore-core' ) . '</p>';
	return $html;
}

/**
 * Promise page content (blocks).
 *
 * @return string
 */
function coverlore_core_promise_content() {
	return '<!-- wp:paragraph {"className":"lede"} --><p class="lede">' . esc_html__( 'A case should fit perfectly, last for years and be easy to send back if it is not right. These are the promises we make on every Coverlore order.', 'coverlore-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'Perfect fit, or a free swap', 'coverlore-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Ordered the wrong model or changed your mind about the colour? Tell us within 30 days and we send the right case free. Personalised cases are included.', 'coverlore-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'One-year wear warranty', 'coverlore-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'If a seam lifts, a print peels or a magnet weakens with normal use in the first year, we replace the case. No receipts needed.', 'coverlore-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( '30-day returns', 'coverlore-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Return anything unused within 30 days for a full refund. We email a free return label.', 'coverlore-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'Upgrade Pass and case recycling', 'coverlore-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Changing phones? With the Upgrade Pass, swap your case for the same design in your new size, free. Without it, send any old case back and we recycle it and give you 15% off your next one.', 'coverlore-core' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'Honest materials', 'coverlore-core' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Every product page lists what the case is made of and how much is recycled. If we cannot document a figure, we do not print it.', 'coverlore-core' ) . '</p><!-- /wp:paragraph -->';
}

/**
 * Demo posts: [slug, title, excerpt, content].
 *
 * @return array
 */
function coverlore_core_demo_posts() {
	return array(
		array(
			'find-your-phone-model',
			__( 'How to Find Your Exact Phone Model in 10 Seconds', 'coverlore-core' ),
			__( 'Cases are cut to the millimetre, so “iPhone 16” and “iPhone 16 Pro” are not the same. Here is how to check yours.', 'coverlore-core' ),
			'<!-- wp:paragraph --><p>' . esc_html__( 'Phones in the same family can differ by a millimetre or two, and a camera bump that is slightly larger is enough to stop a case fitting. Check before you order.', 'coverlore-core' ) . '</p><!-- /wp:paragraph --><!-- wp:heading --><h2>' . esc_html__( 'On an iPhone', 'coverlore-core' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Open Settings, then General, then About. The Model Name line shows exactly which iPhone you have.', 'coverlore-core' ) . '</p><!-- /wp:paragraph --><!-- wp:heading --><h2>' . esc_html__( 'On Android', 'coverlore-core' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Open Settings, then About phone. Samsung lists the model name at the top, and Pixel shows it under Device name or Model.', 'coverlore-core' ) . '</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>' . esc_html__( 'Still not sure? Book a free Case Studio call and we will check it with you.', 'coverlore-core' ) . '</p><!-- /wp:paragraph -->',
		),
		array(
			'why-clear-cases-turn-yellow',
			__( 'Why Clear Cases Turn Yellow (and How Ours Stay Clear)', 'coverlore-core' ),
			__( 'Sunlight, heat and skin oils all play a part. Here is what actually happens and what we do about it.', 'coverlore-core' ),
			'<!-- wp:paragraph --><p>' . esc_html__( 'Most clear cases are made of TPU, a soft plastic that slowly yellows when UV light and heat break down its molecules. Oils from your hands speed it up.', 'coverlore-core' ) . '</p><!-- /wp:paragraph --><!-- wp:heading --><h2>' . esc_html__( 'What we do differently', 'coverlore-core' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Our clear cases use a stiffer polycarbonate back with an anti-yellowing coating, and only the bumper is soft TPU, so there is far less material to discolour.', 'coverlore-core' ) . '</p><!-- /wp:paragraph --><!-- wp:heading --><h2>' . esc_html__( 'How to help it last', 'coverlore-core' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Keep it out of a hot car, and wipe it weekly with mild soap and water. Avoid alcohol wipes, which strip the coating.', 'coverlore-core' ) . '</p><!-- /wp:paragraph -->',
		),
		array(
			'how-to-clean-your-phone-case',
			__( 'How to Clean Your Phone Case Without Ruining It', 'coverlore-core' ),
			__( 'Phones pick up a surprising amount of grime. A two-minute clean that is gentle on prints and soft-touch finishes.', 'coverlore-core' ),
			'<!-- wp:paragraph --><p>' . esc_html__( 'Take the case off the phone first. Mix a drop of washing-up liquid into warm water and wipe the case inside and out with a soft cloth.', 'coverlore-core' ) . '</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>' . esc_html__( 'Use a soft toothbrush on the corners and button cut-outs, rinse, and let the case dry fully before putting it back on.', 'coverlore-core' ) . '</p><!-- /wp:paragraph --><!-- wp:heading --><h2>' . esc_html__( 'What to avoid', 'coverlore-core' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Skip bleach, nail-polish remover and abrasive sponges. They dull soft-touch finishes and can lift printed designs.', 'coverlore-core' ) . '</p><!-- /wp:paragraph -->',
		),
	);
}

/**
 * Create menus and assign locations.
 *
 * @param array $page_ids Page IDs.
 * @param array $cat_ids  Category term IDs.
 */
function coverlore_core_setup_menus( $page_ids, $cat_ids ) {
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

	list( $primary, $new ) = $make( 'Coverlore primary' );
	if ( $new && $primary ) {
		$add_page( $primary, wc_get_page_id( 'shop' ), __( 'Shop', 'coverlore-core' ) );
		$add_page( $primary, isset( $page_ids['pricing'] ) ? $page_ids['pricing'] : 0, __( 'Prices', 'coverlore-core' ) );
		$add_page( $primary, isset( $page_ids['compare'] ) ? $page_ids['compare'] : 0, __( 'Compare', 'coverlore-core' ) );
		$add_page( $primary, isset( $page_ids['reviews'] ) ? $page_ids['reviews'] : 0, __( 'Reviews', 'coverlore-core' ) );
		$add_page( $primary, isset( $page_ids['booking'] ) ? $page_ids['booking'] : 0, __( 'Case Studio', 'coverlore-core' ) );
		$add_page( $primary, isset( $page_ids['notes'] ) ? $page_ids['notes'] : 0, __( 'Journal', 'coverlore-core' ) );
	}
	if ( $primary ) {
		$locations['primary'] = $primary;
	}

	list( $shop, $new ) = $make( 'Coverlore footer shop' );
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

	list( $help, $new ) = $make( 'Coverlore footer help' );
	if ( $new && $help ) {
		$add_page( $help, isset( $page_ids['track'] ) ? $page_ids['track'] : 0, __( 'Track your order', 'coverlore-core' ) );
		$add_page( $help, isset( $page_ids['promise'] ) ? $page_ids['promise'] : 0, __( 'Returns & warranty', 'coverlore-core' ) );
		$add_page( $help, isset( $page_ids['booking'] ) ? $page_ids['booking'] : 0, __( 'Book a design session', 'coverlore-core' ) );
		$add_page( $help, isset( $page_ids['pricing'] ) ? $page_ids['pricing'] : 0, __( 'Prices & Upgrade Pass', 'coverlore-core' ) );
		$add_page( $help, wc_get_page_id( 'myaccount' ), __( 'My account', 'coverlore-core' ) );
	}
	if ( $help ) {
		$locations['footer-help'] = $help;
	}

	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Flat rate + free shipping over the theme threshold on the "rest of world" zone.
 */
function coverlore_core_setup_shipping() {
	if ( ! class_exists( 'WC_Shipping_Zone' ) ) {
		return;
	}
	$zone    = new WC_Shipping_Zone( 0 );
	$methods = $zone->get_shipping_methods();
	if ( $methods ) {
		return;
	}
	$min  = (float) get_theme_mod( 'coverlore_free_ship', 45 );
	$flat = $zone->add_shipping_method( 'flat_rate' );
	if ( $flat ) {
		update_option(
			'woocommerce_flat_rate_' . $flat . '_settings',
			array(
				'title'      => __( 'Tracked delivery', 'coverlore-core' ),
				'tax_status' => 'taxable',
				'cost'       => '3.95',
			)
		);
	}
	$free = $zone->add_shipping_method( 'free_shipping' );
	if ( $free ) {
		update_option(
			'woocommerce_free_shipping_' . $free . '_settings',
			array(
				'title'      => __( 'Free tracked delivery', 'coverlore-core' ),
				'requires'   => 'min_amount',
				'min_amount' => (string) $min,
			)
		);
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
}
