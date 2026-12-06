<?php
/**
 * Tools → Fretkeep setup: one-click demo store (idempotent) and sample-review removal.
 *
 * @package FretkeepCore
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
		add_management_page( __( 'Fretkeep setup', 'fretkeep-core' ), __( 'Fretkeep setup', 'fretkeep-core' ), 'manage_options', 'fretkeep-setup', 'fretkeep_core_setup_page' );
	}
);

/**
 * Render the setup page.
 */
function fretkeep_core_setup_page() {
	$done    = get_option( 'fretkeep_core_setup_done' );
	$samples = fretkeep_core_sample_review_ids();
	// phpcs:disable WordPress.Security.NonceVerification
	$msg = isset( $_GET['fk_msg'] ) ? sanitize_key( wp_unslash( $_GET['fk_msg'] ) ) : '';
	// phpcs:enable
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Fretkeep setup', 'fretkeep-core' ); ?></h1>
		<?php if ( 'setup' === $msg ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Done! Your demo store is ready. Visit the site to have a look.', 'fretkeep-core' ); ?></p></div>
		<?php elseif ( 'reviews' === $msg ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Sample reviews removed.', 'fretkeep-core' ); ?></p></div>
		<?php elseif ( 'nowc' === $msg ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'Please install and activate WooCommerce first.', 'fretkeep-core' ); ?></p></div>
		<?php endif; ?>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( 'Create the demo store', 'fretkeep-core' ); ?></h2>
			<p><?php esc_html_e( 'Creates 8 categories, 4 instruments and 25 products with gear specs and product photos; the Setup Bench, pricing, reviews, compare, track-order and promise pages; a static home page; 3 journal posts; menus; flat-rate and free shipping; and sample reviews. Existing items with the same slug or SKU are left alone, so it is safe to run again.', 'fretkeep-core' ); ?></p>
			<?php if ( $done ) : ?>
				<?php /* translators: %s: date */ ?>
				<p><em><?php echo esc_html( sprintf( __( 'Last run: %s', 'fretkeep-core' ), wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $done ) ) ); ?></em></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="fretkeep_setup">
				<?php wp_nonce_field( 'fretkeep_setup' ); ?>
				<p><label><input type="checkbox" name="with_reviews" value="1" checked> <?php esc_html_e( 'Add sample reviews (for previewing the design only)', 'fretkeep-core' ); ?></label></p>
				<?php submit_button( __( 'Run setup', 'fretkeep-core' ), 'primary', 'submit', false ); ?>
			</form>
		</div>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( 'Remove sample reviews', 'fretkeep-core' ); ?></h2>
			<?php /* translators: %d: count */ ?>
			<p><?php echo esc_html( sprintf( _n( '%d sample review is live.', '%d sample reviews are live.', count( $samples ), 'fretkeep-core' ), count( $samples ) ) ); ?> <strong><?php esc_html_e( 'Remove them before launch: publishing invented reviews misleads customers and breaks consumer-protection rules in many countries.', 'fretkeep-core' ); ?></strong></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="fretkeep_remove_samples">
				<?php wp_nonce_field( 'fretkeep_remove_samples' ); ?>
				<?php submit_button( __( 'Remove sample reviews', 'fretkeep-core' ), 'secondary', 'submit', false, $samples ? array() : array( 'disabled' => 'disabled' ) ); ?>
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
		if ( ! current_user_can( 'manage_options' ) || ( isset( $_GET['page'] ) && 'fretkeep-setup' === $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$url = admin_url( 'tools.php?page=fretkeep-setup' );
		if ( ! get_option( 'fretkeep_core_setup_done' ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'Fretkeep Core is active.', 'fretkeep-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Run the one-click demo setup', 'fretkeep-core' ) . '</a></p></div>';
		} elseif ( fretkeep_core_sample_review_ids() ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Your store still shows Fretkeep sample reviews.', 'fretkeep-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Remove them before launch', 'fretkeep-core' ) . '</a></p></div>';
		}
	}
);

/**
 * IDs of sample reviews.
 *
 * @return int[]
 */
function fretkeep_core_sample_review_ids() {
	return get_comments(
		array(
			'fields'     => 'ids',
			'status'     => 'all',
			'meta_key'   => '_fk_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}

/**
 * Handle "Run setup".
 */
function fretkeep_core_handle_setup() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'fretkeep_setup' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'fretkeep-core' ) );
	}
	if ( ! fretkeep_core_has_wc() ) {
		wp_safe_redirect( admin_url( 'tools.php?page=fretkeep-setup&fk_msg=nowc' ) );
		exit;
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	fretkeep_core_run_setup( ! empty( $_POST['with_reviews'] ) );
	wp_safe_redirect( admin_url( 'tools.php?page=fretkeep-setup&fk_msg=setup' ) );
	exit;
}
add_action( 'admin_post_fretkeep_setup', 'fretkeep_core_handle_setup' );

/**
 * Handle "Remove sample reviews".
 */
function fretkeep_core_handle_remove_samples() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'fretkeep_remove_samples' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'fretkeep-core' ) );
	}
	$products = array();
	foreach ( fretkeep_core_sample_review_ids() as $cid ) {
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
	fretkeep_core_flush_rating_counts();
	wp_safe_redirect( admin_url( 'tools.php?page=fretkeep-setup&fk_msg=reviews' ) );
	exit;
}
add_action( 'admin_post_fretkeep_remove_samples', 'fretkeep_core_handle_remove_samples' );


/* ---------------------------------------------------------------------------
 * Demo data
 * ------------------------------------------------------------------------- */

/**
 * Categories: slug => [name, description].
 *
 * @return array
 */
function fretkeep_core_demo_categories() {
	return array(
		'strings'        => array( __( 'Strings', 'fretkeep-core' ), __( 'Electric, acoustic, bass and ukulele strings in every common gauge, from 9–42 super lights to 13–56 mediums. Join the Restring Club and save 10% every time you reorder.', 'fretkeep-core' ) ),
		'picks'          => array( __( 'Picks', 'fretkeep-core' ), __( 'Guitar picks from 0.46 mm thin to 1.5 mm heavy: celluloid tins, textured nylon, felt ukulele picks and hand-cut bone picks you can engrave.', 'fretkeep-core' ) ),
		'capos-slides'   => array( __( 'Capos & slides', 'fretkeep-core' ), __( 'Trigger and screw-tension capos for curved and flat fretboards, plus glass bottleneck slides in three ring sizes.', 'fretkeep-core' ) ),
		'straps'         => array( __( 'Straps & strap locks', 'fretkeep-core' ), __( 'Leather and padded guitar and bass straps, hand-stamped straps from independent makers and strap locks that keep your instrument off the floor.', 'fretkeep-core' ) ),
		'tuners'         => array( __( 'Tuners & metronomes', 'fretkeep-core' ), __( 'Clip-on chromatic tuners that read guitar, bass and ukulele, and pocket metronomes for practice that sticks.', 'fretkeep-core' ) ),
		'cables-power'   => array( __( 'Cables & pedal power', 'fretkeep-core' ), __( 'Braided instrument cables, patch cables and isolated pedalboard power supplies that keep hum out of your signal.', 'fretkeep-core' ) ),
		'care-tools'     => array( __( 'Care & setup tools', 'fretkeep-core' ), __( 'Fretboard conditioner, string winders, cutters and setup toolkits for restringing and adjusting your guitar at home.', 'fretkeep-core' ) ),
		'stands-bags'    => array( __( 'Stands & gig bags', 'fretkeep-core' ), __( 'Folding guitar stands and padded gig bags for electric, acoustic and bass, built for the trip from home to stage.', 'fretkeep-core' ) ),
	);
}

/**
 * Products.
 *
 * Keys: name, slug, sku, cat, inst (instrument slugs), price, sale, kind, spec, choice_label, choices, maker,
 * badge, featured, sales, custom, club, short, features, materials, visibility.
 *
 * @return array
 */
function fretkeep_core_demo_products() {
	$six  = array( 'electric-guitar', 'acoustic-guitar' );
	$all  = array( 'electric-guitar', 'acoustic-guitar', 'bass', 'ukulele' );
	$gb   = array( 'electric-guitar', 'acoustic-guitar', 'bass' );
	$plug = array( 'electric-guitar', 'bass' );
	return array(
		// Strings.
		array( 'name' => 'Nickel Roundwound Electric Strings', 'slug' => 'nickel-roundwound-electric-strings', 'sku' => 'FK-SR-001', 'cat' => 'strings', 'inst' => array( 'electric-guitar' ), 'price' => 8.5, 'kind' => 'strings', 'spec' => 'Nickel-plated steel, round wound', 'choice_label' => 'Gauge', 'choices' => "9–42 Super light\n10–46 Regular light\n11–49 Medium", 'badge' => 'Best seller', 'featured' => true, 'sales' => 940, 'club' => true,
			'short' => 'The everyday electric set: bright, even and easy on the fingers. Most players start at 10–46.',
			'features' => "Hex steel core for steady tuning\nCorrosion-resistant packaging, one string per envelope\nBall ends colour-coded by string",
			'materials' => "Plain strings: tin-plated high-carbon steel\nWound strings: nickel-plated steel wrap" ),
		array( 'name' => 'Coated Phosphor Bronze Acoustic Strings', 'slug' => 'coated-phosphor-bronze-acoustic-strings', 'sku' => 'FK-SR-002', 'cat' => 'strings', 'inst' => array( 'acoustic-guitar' ), 'price' => 15, 'kind' => 'strings', 'spec' => 'Phosphor bronze, thin polymer coating', 'choice_label' => 'Gauge', 'choices' => "11–52 Custom light\n12–53 Light\n13–56 Medium", 'badge' => 'Staff pick', 'featured' => true, 'sales' => 610, 'club' => true,
			'short' => 'Warm, balanced acoustic tone that lasts about three times longer than uncoated strings, thanks to a coating you will not feel.',
			'features' => "Ultra-thin coating keeps sweat and grime out of the windings\nLess finger squeak on chord changes\nPlain strings coated against rust too",
			'materials' => "Wound strings: 92/8 phosphor bronze on hex steel core\nPlain strings: coated high-carbon steel" ),
		array( 'name' => 'Stainless Roundwound Bass Strings', 'slug' => 'stainless-roundwound-bass-strings', 'sku' => 'FK-SR-003', 'cat' => 'strings', 'inst' => array( 'bass' ), 'price' => 29, 'kind' => 'strings', 'spec' => 'Stainless steel, round wound, long scale', 'choice_label' => 'Gauge', 'choices' => "45–100 Light (4-string)\n45–105 Medium (4-string)\n45–130 Medium (5-string)", 'badge' => '', 'featured' => false, 'sales' => 222, 'club' => true,
			'short' => 'Punchy, growly bass strings with a bright top end that cuts through a loud band.',
			'features' => "Fits 34 in long-scale basses\nTapered ends seat cleanly in the bridge saddles\nSilk wraps colour-coded by string",
			'materials' => "Stainless steel wrap on hex steel core" ),
		array( 'name' => 'Fluorocarbon Ukulele Strings', 'slug' => 'fluorocarbon-ukulele-strings', 'sku' => 'FK-SR-004', 'cat' => 'strings', 'inst' => array( 'ukulele' ), 'price' => 9, 'kind' => 'strings', 'spec' => 'Fluorocarbon, clear', 'choice_label' => 'Size', 'choices' => "Soprano / concert (high G)\nTenor (high G)\nTenor (low G, wound)", 'badge' => '', 'featured' => false, 'sales' => 318, 'club' => true,
			'short' => 'Bright, bell-like ukulele strings that settle in a day and hold their tuning in humid rooms.',
			'features' => "Stretches in faster than nylon\nTuning stays put through temperature swings\nPrinted string order on the pack",
			'materials' => "Fluorocarbon monofilament\nLow G: silver-plated copper on nylon core" ),
		array( 'name' => 'Flatwound Jazz Electric Strings', 'slug' => 'flatwound-jazz-electric-strings', 'sku' => 'FK-SR-005', 'cat' => 'strings', 'inst' => array( 'electric-guitar' ), 'price' => 22, 'sale' => 19, 'kind' => 'strings', 'spec' => 'Nickel flatwound, round core', 'choice_label' => 'Gauge', 'choices' => "11–50 Light\n12–52 Medium", 'badge' => '', 'featured' => false, 'sales' => 104, 'club' => true,
			'short' => 'Smooth, warm and almost silent under the fingers. The set for jazz, soul and anyone tired of string squeak.',
			'features' => "Polished flat surface, no finger noise\nLong life: many players change them twice a year\nWound G string for a fuller chord sound",
			'materials' => "Pure nickel flat ribbon wrap on round steel core" ),
		// Picks.
		array( 'name' => 'Celluloid Pick Tin (12 picks)', 'slug' => 'celluloid-pick-tin', 'sku' => 'FK-PK-001', 'cat' => 'picks', 'inst' => $gb, 'price' => 6, 'kind' => 'picks', 'spec' => 'Classic 351 shape, tortoise celluloid', 'choice_label' => 'Thickness', 'choices' => "Thin 0.46 mm\nMedium 0.71 mm\nHeavy 0.96 mm", 'badge' => 'Best seller', 'featured' => true, 'sales' => 720,
			'short' => 'A dozen classic-shape picks in a tin that fits your gig-bag pocket. Thin for strumming, heavy for lead lines.',
			'features' => "Reusable flip-top tin\nThickness printed on every pick\nSnappy, warm attack",
			'materials' => "Celluloid\nTin: recycled steel" ),
		array( 'name' => 'Hand-Cut Bone Picks (set of 3)', 'slug' => 'hand-cut-bone-picks', 'sku' => 'FK-PK-002', 'cat' => 'picks', 'inst' => $gb, 'price' => 24, 'kind' => 'picks', 'spec' => '2 mm bevelled bone, hand-polished', 'choice_label' => 'Shape', 'choices' => "Standard\nJazz (small, pointed)\nTriangle", 'maker' => 'Okafor Pickworks', 'badge' => 'Handmade', 'featured' => false, 'sales' => 96, 'custom' => true,
			'short' => 'Three picks cut and bevelled by hand in a two-person workshop. Bone gives a round, woody tone and a grip that warms up as you play.',
			'features' => "Bevelled edges glide off the strings\nEach set slightly different in colour\nEngrave initials or a band name on all three",
			'materials' => "Ethically sourced cattle bone, a by-product of the food industry\nFinished with beeswax" ),
		array( 'name' => 'Textured Nylon Picks (24 pack)', 'slug' => 'textured-nylon-picks', 'sku' => 'FK-PK-003', 'cat' => 'picks', 'inst' => $gb, 'price' => 7, 'kind' => 'picks', 'spec' => 'Raised-dot grip, matte nylon', 'choice_label' => 'Thickness', 'choices' => "0.60 mm\n0.88 mm\n1.00 mm", 'badge' => '', 'featured' => false, 'sales' => 288,
			'short' => 'Picks that stay put in sweaty hands, with a raised-dot grip and a bright, fast attack.',
			'features' => "Raised grip on both sides\nFlexible, hard-wearing nylon",
			'materials' => "Nylon" ),
		array( 'name' => 'Wool Felt Ukulele Picks (6)', 'slug' => 'wool-felt-ukulele-picks', 'sku' => 'FK-PK-004', 'cat' => 'picks', 'inst' => array( 'ukulele' ), 'price' => 5, 'kind' => 'picks', 'spec' => 'Pressed wool felt', 'badge' => '', 'featured' => false, 'sales' => 140,
			'short' => 'Soft felt picks that sound like your thumb, only louder. Kind to nylon and fluorocarbon strings.',
			'features' => "No click on the strings\nSix colours in one pack",
			'materials' => "100% wool felt" ),
		// Capos and slides.
		array( 'name' => 'Trigger-Spring Capo', 'slug' => 'trigger-spring-capo', 'sku' => 'FK-CP-001', 'cat' => 'capos-slides', 'inst' => $six, 'price' => 16, 'kind' => 'capo', 'spec' => 'Aluminium, silicone pads', 'choice_label' => 'Neck', 'choices' => "Curved (steel-string)\nFlat (classical)", 'badge' => '', 'featured' => true, 'sales' => 410,
			'short' => 'One hand on, one hand off, between songs. Clips to the headstock when you do not need it.',
			'features' => "Even pressure across all six strings\nPads will not mark your finish\nParks on the headstock",
			'materials' => "Aircraft-grade aluminium\nSilicone rubber pads" ),
		array( 'name' => 'Screw-Tension Capo', 'slug' => 'screw-tension-capo', 'sku' => 'FK-CP-002', 'cat' => 'capos-slides', 'inst' => $six, 'price' => 28, 'kind' => 'capo', 'spec' => 'Machined brass, adjustable tension', 'badge' => 'Staff pick', 'featured' => false, 'sales' => 133,
			'short' => 'Dial in just enough pressure to fret cleanly, so the capo never pulls your strings sharp.',
			'features' => "Fine-thread tension screw\nFits curved and flat fretboards\nPads replaceable",
			'materials' => "Machined brass\nNatural rubber pads" ),
		array( 'name' => 'Glass Bottleneck Slide', 'slug' => 'glass-bottleneck-slide', 'sku' => 'FK-CP-003', 'cat' => 'capos-slides', 'inst' => $six, 'price' => 12, 'kind' => 'slide', 'spec' => 'Borosilicate glass, 60 mm long', 'choice_label' => 'Ring size', 'choices' => "Small 19 mm\nMedium 21 mm\nLarge 23 mm", 'maker' => 'Lakeshore Glass Studio', 'badge' => 'Handmade', 'featured' => false, 'sales' => 89,
			'short' => 'Hand-blown slides with a smooth, singing tone. Measure the finger you slide with and pick the ring size that fits.',
			'features' => "Fire-polished ends\nThick walls for sustain",
			'materials' => "Borosilicate glass" ),
		// Straps.
		array( 'name' => 'Hand-Stamped Leather Strap', 'slug' => 'hand-stamped-leather-strap', 'sku' => 'FK-ST-001', 'cat' => 'straps', 'inst' => $gb, 'price' => 68, 'kind' => 'strap', 'spec' => '2.5 in veg-tan leather, 42–56 in', 'choice_label' => 'Colour', 'choices' => "Saddle tan\nOxblood\nBlack", 'maker' => 'Mesa Leatherworks', 'badge' => 'Handmade', 'featured' => true, 'sales' => 156, 'custom' => true,
			'short' => 'Cut, edged and stamped by hand. Add your initials at no extra cost and it will soften to your shoulder within a month.',
			'features' => "Initials stamped free\nSlotted end adjusts from 42 to 56 in\nFree strap repairs for life",
			'materials' => "Vegetable-tanned full-grain leather\nWaxed linen stitching" ),
		array( 'name' => 'Padded Bass Strap (3 in)', 'slug' => 'padded-bass-strap', 'sku' => 'FK-ST-002', 'cat' => 'straps', 'inst' => array( 'bass' ), 'price' => 42, 'kind' => 'strap', 'spec' => '3 in wide, memory-foam pad', 'badge' => '', 'featured' => false, 'sales' => 77,
			'short' => 'Spreads the weight of a heavy bass across your shoulder for long sets and rehearsals.',
			'features' => "Memory-foam pad\nNon-slip backing\nAdjusts 44 to 58 in",
			'materials' => "Recycled polyester webbing\nLeather ends" ),
		array( 'name' => 'Strap Lock Pair', 'slug' => 'strap-lock-pair', 'sku' => 'FK-ST-003', 'cat' => 'straps', 'inst' => $gb, 'price' => 14, 'kind' => 'strap', 'spec' => 'Push-button locks, fit most strap buttons', 'choice_label' => 'Finish', 'choices' => "Chrome\nBlack", 'badge' => '', 'featured' => false, 'sales' => 205,
			'short' => 'Keeps your strap on the instrument, not the floor. Swaps onto your existing strap buttons in five minutes.',
			'features' => "Push-button release\nFelt washers protect the finish\nScrews included",
			'materials' => "Plated zinc alloy" ),
		// Tuners.
		array( 'name' => 'Clip-On Chromatic Tuner', 'slug' => 'clip-on-chromatic-tuner', 'sku' => 'FK-TN-001', 'cat' => 'tuners', 'inst' => $all, 'price' => 18, 'kind' => 'tuner', 'spec' => 'Vibration sensor, ±0.5 cent', 'badge' => 'Best seller', 'featured' => true, 'sales' => 860,
			'short' => 'Clip it on the headstock and tune on a loud stage. Reads guitar, bass, ukulele and anything chromatic.',
			'features' => "Bright, high-contrast display\nRotates to face you\nAuto-off after 3 minutes",
			'materials' => "ABS housing\nCR2032 battery included" ),
		array( 'name' => 'Pocket Metronome & Tuner', 'slug' => 'pocket-metronome-tuner', 'sku' => 'FK-TN-002', 'cat' => 'tuners', 'inst' => $all, 'price' => 26, 'kind' => 'tuner', 'spec' => '30–250 bpm, built-in mic', 'badge' => '', 'featured' => false, 'sales' => 120,
			'short' => 'Practise in time and in tune with one small box. Loud enough for a drum-less rehearsal room.',
			'features' => "Tap tempo\nSubdivisions and accents\nHeadphone output",
			'materials' => "Rechargeable via USB-C" ),
		// Cables and power.
		array( 'name' => 'Braided Instrument Cable', 'slug' => 'braided-instrument-cable', 'sku' => 'FK-CB-001', 'cat' => 'cables-power', 'inst' => $plug, 'price' => 24, 'kind' => 'cable', 'spec' => 'Low-capacitance, braided jacket', 'choice_label' => 'Length and ends', 'choices' => "10 ft straight to straight\n10 ft straight to right angle\n20 ft straight to straight", 'badge' => '', 'featured' => true, 'sales' => 390,
			'short' => 'A quiet cable that does not tangle. Lifetime guarantee: if it crackles, we replace it.',
			'features' => "Lifetime guarantee\nBraided jacket resists kinks\nGold-plated plugs",
			'materials' => "Oxygen-free copper conductor\nCotton-blend braided jacket" ),
		array( 'name' => 'Isolated Pedal Power Supply (8 outputs)', 'slug' => 'isolated-pedal-power-supply', 'sku' => 'FK-CB-002', 'cat' => 'cables-power', 'inst' => $plug, 'price' => 119, 'kind' => 'power', 'spec' => '8 isolated 9 V outputs, 2 switchable to 12/18 V', 'badge' => '', 'featured' => false, 'sales' => 64,
			'short' => 'Every pedal on its own isolated output, so no more hum from a daisy chain. Fits under most pedalboards.',
			'features' => "Fully isolated outputs\nShort-circuit protection on every output\nAll cables included",
			'materials' => "Steel enclosure\nUniversal 100–240 V input" ),
		array( 'name' => 'Patch Cable 6-Pack', 'slug' => 'patch-cable-6-pack', 'sku' => 'FK-CB-003', 'cat' => 'cables-power', 'inst' => $plug, 'price' => 29, 'kind' => 'cable', 'spec' => 'Flat right-angle plugs', 'choice_label' => 'Length', 'choices' => "6 in\n12 in", 'badge' => '', 'featured' => false, 'sales' => 98,
			'short' => 'Low-profile plugs that let you pack pedals tight on the board.',
			'features' => "Pancake plugs\nColour bands for quick tracing",
			'materials' => "Oxygen-free copper" ),
		// Care and setup.
		array( 'name' => 'Fretboard Conditioner & Polish Kit', 'slug' => 'fretboard-conditioner-polish-kit', 'sku' => 'FK-CR-001', 'cat' => 'care-tools', 'inst' => $all, 'price' => 17, 'kind' => 'care', 'spec' => 'Conditioner, polish and two cloths', 'badge' => '', 'featured' => false, 'sales' => 244,
			'short' => 'Feeds dry rosewood and ebony and brings back the shine on the body. Use it every second string change.',
			'features' => "Lemon-oil-free conditioner, safe for unfinished boards\nSilicone-free polish\nTwo microfibre cloths",
			'materials' => "Plant oils and beeswax\nRecycled microfibre" ),
		array( 'name' => 'String Winder & Cutter', 'slug' => 'string-winder-cutter', 'sku' => 'FK-CR-002', 'cat' => 'care-tools', 'inst' => $all, 'price' => 9, 'kind' => 'care', 'spec' => '3-in-1: winder, cutter, bridge-pin puller', 'badge' => '', 'featured' => false, 'sales' => 470,
			'short' => 'Restring in half the time. Cuts every gauge up to a bass E.',
			'features' => "Hardened steel cutter\nBridge-pin notch for acoustics",
			'materials' => "Steel and recycled ABS" ),
		array( 'name' => 'Home Setup Toolkit', 'slug' => 'home-setup-toolkit', 'sku' => 'FK-CR-003', 'cat' => 'care-tools', 'inst' => $gb, 'price' => 39, 'kind' => 'care', 'spec' => 'Feeler gauges, radius gauges, rulers, hex keys', 'badge' => 'New', 'featured' => false, 'sales' => 58,
			'short' => 'Everything you need to check action, neck relief and intonation at home, with a printed step-by-step guide.',
			'features' => "Printed setup guide\nRoll-up canvas case",
			'materials' => "Stainless steel gauges\nWaxed canvas" ),
		// Stands and bags.
		array( 'name' => 'Folding A-Frame Guitar Stand', 'slug' => 'folding-a-frame-guitar-stand', 'sku' => 'FK-SB-001', 'cat' => 'stands-bags', 'inst' => $gb, 'price' => 27, 'kind' => 'stand', 'spec' => 'Folds flat to 30 cm', 'badge' => '', 'featured' => false, 'sales' => 300,
			'short' => 'Keeps your guitar in reach, which means you play it more. Folds flat into the gig bag pocket.',
			'features' => "Finish-safe foam\nLocking legs",
			'materials' => "Powder-coated steel\nFinish-safe foam" ),
		array( 'name' => 'Padded Gig Bag', 'slug' => 'padded-gig-bag', 'sku' => 'FK-SB-002', 'cat' => 'stands-bags', 'inst' => $gb, 'price' => 79, 'kind' => 'bag', 'spec' => '20 mm padding, backpack straps', 'choice_label' => 'Fits', 'choices' => "Electric guitar\nAcoustic dreadnought\nBass", 'badge' => '', 'featured' => false, 'sales' => 140,
			'short' => 'Thick padding, a rigid neck support and backpack straps comfortable enough for a long walk to the venue.',
			'features' => "20 mm foam padding\nPadded neck support\nThree outer pockets",
			'materials' => "Recycled polyester shell\nWater-resistant base" ),
	);
}

/**
 * Sample reviews (clearly flagged; removable in one click).
 *
 * @return array [author, rating, text]
 */
function fretkeep_core_demo_reviews() {
	return array(
		array( 'Dani R.', 5, 'Ordered on Monday, played them at Thursday rehearsal. They settled in after two retunes and stayed put all night.' ),
		array( 'Sam O.', 5, 'The Restring Club reminder landed right when my strings went dull. One click, same gauge, done.' ),
		array( 'Kofi A.', 4, 'Great tone and feel. One star off because the tin is a little tight to open with cold hands.' ),
		array( 'Mei L.', 5, 'The bone picks are beautiful, and my band name engraving came out crisp. Lovely gift.' ),
		array( 'Jordan P.', 4, 'Does exactly what it should. I would like a longer cable option, but 10 ft covers my pedalboard.' ),
		array( 'Ruth B.', 5, 'Booked the setup bench. They lowered my action and fixed a buzzing G string, and it plays like a new guitar.' ),
		array( 'Alex T.', 3, 'Solid, but I ordered the wrong gauge. They swapped the set without fuss, so no complaints.' ),
		array( 'Priya N.', 5, 'The free video consult talked me into lighter strings for my small hands. Best advice I have had.' ),
	);
}

/**
 * Run the full setup.
 *
 * @param bool $with_reviews Add sample reviews.
 */
function fretkeep_core_run_setup( $with_reviews = true ) {
	fretkeep_core_register_taxonomy();

	// Categories.
	$cat_ids = array();
	foreach ( fretkeep_core_demo_categories() as $slug => $c ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			$res              = wp_insert_term(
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

	// Instruments.
	foreach ( fretkeep_core_instrument_terms() as $slug => $s ) {
		if ( ! get_term_by( 'slug', $slug, 'fk_instrument' ) ) {
			wp_insert_term(
				$s[0],
				'fk_instrument',
				array(
					'slug'        => $slug,
					'description' => $s[1],
				)
			);
		}
	}

	// Products.
	$product_ids = array();
	foreach ( fretkeep_core_demo_products() as $d ) {
		$d        = wp_parse_args(
			$d,
			array(
				'sale'         => '',
				'choice_label' => '',
				'choices'      => '',
				'maker'        => '',
				'custom'       => false,
				'club'         => false,
				'visibility'   => 'visible',
			)
		);
		$existing = wc_get_product_id_by_sku( $d['sku'] );
		if ( $existing ) {
			fretkeep_core_demo_product_image( $existing, $d['sku'], $d['name'] );
			$product_ids[] = $existing;
			continue;
		}
		$p = new WC_Product_Simple();
		$p->set_name( $d['name'] );
		$p->set_slug( $d['slug'] );
		$p->set_status( 'publish' );
		$p->set_sku( $d['sku'] );
		$p->set_regular_price( (string) $d['price'] );
		if ( '' !== $d['sale'] ) {
			$p->set_sale_price( (string) $d['sale'] );
		}
		$p->set_short_description( $d['short'] );
		$p->set_description( fretkeep_core_demo_description( $d ) );
		$p->set_category_ids( ! empty( $cat_ids[ $d['cat'] ] ) ? array( $cat_ids[ $d['cat'] ] ) : array() );
		$p->set_featured( ! empty( $d['featured'] ) );
		$p->set_reviews_allowed( true );
		$p->set_catalog_visibility( $d['visibility'] );
		$p->set_manage_stock( true );
		$p->set_stock_quantity( 'FK-CB-002' === $d['sku'] ? 3 : 120 );
		$p->set_weight( 'strings' === $d['cat'] || 'picks' === $d['cat'] ? '0.05' : '0.4' );
		$p->update_meta_data( '_fk_badge', $d['badge'] );
		$p->update_meta_data( '_fk_kind', $d['kind'] );
		$p->update_meta_data( '_fk_spec', $d['spec'] );
		$p->update_meta_data( '_fk_choice_label', $d['choice_label'] );
		$p->update_meta_data( '_fk_choices', $d['choices'] );
		$p->update_meta_data( '_fk_maker', $d['maker'] );
		$p->update_meta_data( '_fk_features', $d['features'] );
		$p->update_meta_data( '_fk_materials', $d['materials'] );
		$p->update_meta_data( '_fk_custom', $d['custom'] ? 'yes' : 'no' );
		$p->update_meta_data( '_fk_club', $d['club'] ? 'yes' : 'no' );
		$id = $p->save();
		if ( $id ) {
			if ( $d['inst'] ) {
				wp_set_object_terms( $id, $d['inst'], 'fk_instrument' );
			}
			update_post_meta( $id, 'total_sales', (int) $d['sales'] );
			fretkeep_core_demo_product_image( $id, $d['sku'], $d['name'] );
			$product_ids[] = $id;
		}
	}

	// Category thumbnails: the photo of a typical product in each category.
	foreach ( fretkeep_core_demo_category_images() as $slug => $sku ) {
		if ( empty( $cat_ids[ $slug ] ) || get_term_meta( $cat_ids[ $slug ], 'thumbnail_id', true ) ) {
			continue;
		}
		$att = fretkeep_core_demo_attachment( strtolower( $sku ) . '.jpg' );
		if ( $att ) {
			update_term_meta( $cat_ids[ $slug ], 'thumbnail_id', $att );
		}
	}

	// Sample reviews.
	if ( $with_reviews && ! fretkeep_core_sample_review_ids() ) {
		$reviews = fretkeep_core_demo_reviews();
		$n       = 0;
		foreach ( array_slice( $product_ids, 0, 18 ) as $i => $pid ) {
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
					add_comment_meta( $cid, '_fk_sample', '1' );
				}
				++$n;
			}
			if ( class_exists( 'WC_Comments' ) ) {
				WC_Comments::clear_transients( $pid );
			}
		}
		fretkeep_core_flush_rating_counts();
	}

	// Pages.
	$pages    = array(
		'home'    => array( __( 'Home', 'fretkeep-core' ), 'home', '', '' ),
		'booking' => array( __( 'Book a Guitar Setup, Restring or Free Gear Consult', 'fretkeep-core' ), 'setup-bench', 'page-templates/template-booking.php', '' ),
		'pricing' => array( __( 'Guitar Setup Prices & Restring Club Savings', 'fretkeep-core' ), 'guitar-setup-prices', 'page-templates/template-pricing.php', '' ),
		'reviews' => array( __( 'Guitar Strings & Accessories Reviews from Real Players', 'fretkeep-core' ), 'musician-accessories-reviews', 'page-templates/template-reviews.php', '' ),
		'compare' => array( __( 'Compare Guitar Strings, Picks & Accessories Side by Side', 'fretkeep-core' ), 'compare-guitar-strings', 'page-templates/template-compare.php', '' ),
		'track'   => array( __( 'Track Your Order', 'fretkeep-core' ), 'track-order', 'page-templates/template-track-order.php', '' ),
		'promise' => array( __( 'The Fretkeep Promise: Returns, Strap Repairs & String Recycling', 'fretkeep-core' ), 'fretkeep-promise', '', fretkeep_core_promise_content() ),
		'notes'   => array( __( 'Journal', 'fretkeep-core' ), 'journal', '', '' ),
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
	foreach ( fretkeep_core_demo_posts() as $post ) {
		$found   = get_page_by_path( $post[0], OBJECT, 'post' );
		$post_id = $found ? $found->ID : wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_name'    => $post[0],
				'post_title'   => $post[1],
				'post_excerpt' => $post[2],
				'post_content' => $post[3],
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) && ! empty( $post[4] ) && ! has_post_thumbnail( $post_id ) ) {
			$att = fretkeep_core_demo_attachment( $post[4], $post[1], $post_id );
			if ( $att ) {
				set_post_thumbnail( $post_id, $att );
			}
		}
	}

	// Trash the default "Hello world!" post, but only if nobody has edited it.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 'publish' === $hello->post_status && $hello->post_modified === $hello->post_date ) {
		wp_trash_post( $hello->ID );
	}

	fretkeep_core_setup_menus( $page_ids, $cat_ids );
	fretkeep_core_setup_shipping();

	// Review settings.
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_enable_review_rating', 'yes' );
	update_option( 'woocommerce_review_rating_required', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );

	fretkeep_core_brand_emails();
	flush_rewrite_rules();
	update_option( 'fretkeep_core_setup_done', time() );
}

/**
 * Category slug => SKU of the product whose photo becomes the category thumbnail.
 *
 * @return array
 */
function fretkeep_core_demo_category_images() {
	return array(
		'strings'      => 'FK-SR-001',
		'picks'        => 'FK-PK-001',
		'capos-slides' => 'FK-CP-001',
		'straps'       => 'FK-ST-001',
		'tuners'       => 'FK-TN-001',
		'cables-power' => 'FK-CB-001',
		'care-tools'   => 'FK-CR-001',
		'stands-bags'  => 'FK-SB-002',
	);
}

/**
 * Import a demo image from assets/demo into the Media Library, once.
 * Later calls return the same attachment (matched by the _fk_demo_image meta).
 *
 * @param string $file   File name in assets/demo.
 * @param string $title  Attachment title and alt text.
 * @param int    $parent Post to attach to.
 * @return int Attachment ID, or 0.
 */
function fretkeep_core_demo_attachment( $file, $title = '', $parent = 0 ) {
	$file = sanitize_file_name( $file );
	$src  = FRETKEEP_CORE_DIR . 'assets/demo/' . $file;
	if ( ! $file || ! is_readable( $src ) ) {
		return 0;
	}
	$found = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_fk_demo_image', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $file, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	// media_handle_sideload() moves the file, so hand it a temporary copy.
	$tmp = wp_tempnam( $file );
	if ( ! $tmp || ! copy( $src, $tmp ) ) {
		return 0;
	}
	$id = media_handle_sideload(
		array(
			'name'     => 'fretkeep-' . $file,
			'tmp_name' => $tmp,
		),
		(int) $parent,
		$title
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_fk_demo_image', $file );
	if ( $title ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $title );
	}
	return (int) $id;
}

/**
 * Give a demo product its photo, unless it already has one.
 *
 * @param int    $product_id Product ID.
 * @param string $sku        SKU (the image is named after it).
 * @param string $name       Product name (alt text).
 */
function fretkeep_core_demo_product_image( $product_id, $sku, $name ) {
	if ( ! $product_id || get_post_thumbnail_id( $product_id ) ) {
		return;
	}
	$att = fretkeep_core_demo_attachment( strtolower( $sku ) . '.jpg', $name, $product_id );
	if ( $att ) {
		set_post_thumbnail( $product_id, $att );
	}
}

/**
 * Long description for a demo product.
 *
 * @param array $d Product data.
 * @return string
 */
function fretkeep_core_demo_description( $d ) {
	$html  = '<p>' . esc_html( $d['short'] ) . '</p>';
	$html .= '<h3>' . esc_html__( 'Why players pick it', 'fretkeep-core' ) . '</h3><ul>';
	foreach ( fretkeep_core_split_lines( $d['features'] ) as $line ) {
		$html .= '<li>' . esc_html( $line ) . '</li>';
	}
	$html .= '</ul>';
	if ( ! empty( $d['maker'] ) ) {
		/* translators: %s: maker name */
		$html .= '<p>' . esc_html( sprintf( __( 'Made by hand by %s, an independent workshop we buy from directly. Small differences between pieces are part of the charm.', 'fretkeep-core' ), $d['maker'] ) ) . '</p>';
	}
	$html .= '<p>' . esc_html__( 'Not right for you? Send it back within 60 days for a refund, even if you have opened the pack.', 'fretkeep-core' ) . '</p>';
	return $html;
}

/**
 * Promise page content (blocks).
 *
 * @return string
 */
function fretkeep_core_promise_content() {
	$sections = array(
		array( __( '60-day returns, even on opened strings', 'fretkeep-core' ), __( 'Tried a gauge and it is not for you? Send back the rest of the set within 60 days and we refund it. You only find out how strings feel by playing them.', 'fretkeep-core' ) ),
		array( __( 'Free strap repairs for life', 'fretkeep-core' ), __( 'If a stitch, slot or end on a strap we sold you gives way, post it to us and the maker repairs it free. We pay the return postage.', 'fretkeep-core' ) ),
		array( __( 'Lifetime cable guarantee', 'fretkeep-core' ), __( 'If one of our instrument or patch cables starts to crackle, we replace it. No receipt needed.', 'fretkeep-core' ) ),
		array( __( 'Old strings recycled', 'fretkeep-core' ), __( 'Coil your old strings, pop them in any envelope and send them to the bench address. We sort the steel, nickel and bronze and send it for recycling.', 'fretkeep-core' ) ),
		array( __( 'Makers paid fairly', 'fretkeep-core' ), __( 'Our handmade picks, slides and straps come from small workshops we buy from directly. They set their own prices, and their names are on every product page.', 'fretkeep-core' ) ),
	);
	$html = '<!-- wp:paragraph {"className":"lede"} --><p class="lede">' . esc_html__( 'Gear should keep working gig after gig, and be easy to send back if it is not right. These are the promises behind every Fretkeep order.', 'fretkeep-core' ) . '</p><!-- /wp:paragraph -->';
	foreach ( $sections as $s ) {
		$html .= '<!-- wp:heading --><h2>' . esc_html( $s[0] ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html( $s[1] ) . '</p><!-- /wp:paragraph -->';
	}
	return $html;
}

/**
 * Demo posts: [slug, title, excerpt, content, featured image file in assets/demo].
 *
 * @return array
 */
function fretkeep_core_demo_posts() {
	$p = static function ( $text ) {
		return '<!-- wp:paragraph --><p>' . esc_html( $text ) . '</p><!-- /wp:paragraph -->';
	};
	$h = static function ( $text ) {
		return '<!-- wp:heading --><h2>' . esc_html( $text ) . '</h2><!-- /wp:heading -->';
	};
	return array(
		array(
			'how-often-to-change-guitar-strings',
			__( 'How Often Should You Change Guitar Strings?', 'fretkeep-core' ),
			__( 'Every 6 to 12 weeks for most players, sooner if you gig or sweat. Here is how to tell your strings are done.', 'fretkeep-core' ),
			$p( __( 'There is no fixed date, but there are clear signs. Strings that sound dull, will not stay in tune or feel rough under your fingers have had their day.', 'fretkeep-core' ) )
			. $h( __( 'A rough guide', 'fretkeep-core' ) )
			. $p( __( 'Playing an hour a day: every 6 to 8 weeks. A few times a week: every 10 to 12 weeks. Gigging regularly: before every important show. Coated strings last roughly three times longer.', 'fretkeep-core' ) )
			. $h( __( 'Make them last longer', 'fretkeep-core' ) )
			. $p( __( 'Wash your hands before you play and wipe the strings with a dry cloth afterwards. Sweat and skin oil corrode the windings faster than anything else.', 'fretkeep-core' ) ),
			'journal-change-strings.jpg',
		),
		array(
			'guitar-string-gauges-explained',
			__( 'Guitar String Gauges Explained: What 10–46 Actually Means', 'fretkeep-core' ),
			__( 'The numbers on the pack are the thickness of the thinnest and thickest strings. Here is how gauge changes tone, feel and tuning.', 'fretkeep-core' ),
			$p( __( 'A 10–46 set has a high E string 0.010 inches thick and a low E string 0.046 inches thick. Higher numbers mean heavier strings.', 'fretkeep-core' ) )
			. $h( __( 'Lighter strings', 'fretkeep-core' ) )
			. $p( __( 'Easier to bend and fret, kinder to beginners and small hands, but a little thinner in tone and more likely to buzz with low action.', 'fretkeep-core' ) )
			. $h( __( 'Heavier strings', 'fretkeep-core' ) )
			. $p( __( 'Fuller, louder tone and steadier tuning, especially when you tune down. They take more finger strength, and a big jump may need a setup.', 'fretkeep-core' ) )
			. $p( __( 'Changing more than one step in gauge? Book the Setup Bench so we can adjust the neck relief and intonation to match.', 'fretkeep-core' ) ),
			'journal-gauges.jpg',
		),
		array(
			'guitar-pick-thickness-guide',
			__( 'Pick Thickness Guide: Which Pick for Which Style', 'fretkeep-core' ),
			__( 'Thin, medium or heavy? Pick thickness changes your attack, your tone and how fast you can play.', 'fretkeep-core' ),
			$p( __( 'Thin picks (under 0.6 mm) flex against the strings, which smooths out strumming. Medium picks (0.6 to 0.8 mm) do a bit of everything. Heavy picks (0.9 mm and up) give precise, loud single notes for lead lines and bass.', 'fretkeep-core' ) )
			. $h( __( 'Material matters too', 'fretkeep-core' ) )
			. $p( __( 'Celluloid sounds warm and classic. Nylon is flexible and grippy. Bone and other dense materials give a round, woody tone and glide off the string.', 'fretkeep-core' ) )
			. $p( __( 'The easiest way to find yours: buy a mixed set and play each one for a week.', 'fretkeep-core' ) ),
			'journal-picks.jpg',
		),
	);
}

/**
 * Create menus and assign locations.
 *
 * @param array $page_ids Page IDs.
 * @param array $cat_ids  Category term IDs.
 */
function fretkeep_core_setup_menus( $page_ids, $cat_ids ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );

	$make     = static function ( $name ) {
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
	$page     = static function ( $key ) use ( $page_ids ) {
		return isset( $page_ids[ $key ] ) ? $page_ids[ $key ] : 0;
	};

	list( $primary, $new ) = $make( 'Fretkeep primary' );
	if ( $new && $primary ) {
		$add_page( $primary, wc_get_page_id( 'shop' ), __( 'Shop', 'fretkeep-core' ) );
		$add_page( $primary, $page( 'booking' ), __( 'Setup Bench', 'fretkeep-core' ) );
		$add_page( $primary, $page( 'pricing' ), __( 'Prices', 'fretkeep-core' ) );
		$add_page( $primary, $page( 'compare' ), __( 'Compare', 'fretkeep-core' ) );
		$add_page( $primary, $page( 'reviews' ), __( 'Reviews', 'fretkeep-core' ) );
		$add_page( $primary, $page( 'notes' ), __( 'Journal', 'fretkeep-core' ) );
	}
	if ( $primary ) {
		$locations['primary'] = $primary;
	}

	list( $shop, $new ) = $make( 'Fretkeep footer shop' );
	if ( $new && $shop ) {
		foreach ( array_slice( $cat_ids, 0, 8, true ) as $term_id ) {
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

	list( $help, $new ) = $make( 'Fretkeep footer help' );
	if ( $new && $help ) {
		$add_page( $help, $page( 'track' ), __( 'Track your order', 'fretkeep-core' ) );
		$add_page( $help, $page( 'promise' ), __( 'Returns & repairs', 'fretkeep-core' ) );
		$add_page( $help, $page( 'booking' ), __( 'Book a setup', 'fretkeep-core' ) );
		$add_page( $help, $page( 'pricing' ), __( 'Restring Club', 'fretkeep-core' ) );
		$add_page( $help, wc_get_page_id( 'myaccount' ), __( 'My account', 'fretkeep-core' ) );
	}
	if ( $help ) {
		$locations['footer-help'] = $help;
	}

	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Flat rate + free shipping over the theme threshold on the "rest of world" zone.
 */
function fretkeep_core_setup_shipping() {
	if ( ! class_exists( 'WC_Shipping_Zone' ) ) {
		return;
	}
	$zone    = new WC_Shipping_Zone( 0 );
	$methods = $zone->get_shipping_methods();
	if ( $methods ) {
		return;
	}
	$min  = (float) get_theme_mod( 'fretkeep_free_ship', 39 );
	$flat = $zone->add_shipping_method( 'flat_rate' );
	if ( $flat ) {
		update_option(
			'woocommerce_flat_rate_' . $flat . '_settings',
			array(
				'title'      => __( 'Tracked delivery', 'fretkeep-core' ),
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
				'title'      => __( 'Free tracked delivery', 'fretkeep-core' ),
				'requires'   => 'min_amount',
				'min_amount' => (string) $min,
			)
		);
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
}
