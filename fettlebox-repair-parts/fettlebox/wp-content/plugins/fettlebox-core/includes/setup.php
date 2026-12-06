<?php
/**
 * Tools → Fettlebox setup: one-click demo store (safe to re-run) and
 * sample-review removal.
 *
 * All brands and model numbers in the demo are invented. Replace them with
 * your real catalogue before launch.
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_management_page( __( 'Fettlebox setup', 'fettlebox-core' ), __( 'Fettlebox setup', 'fettlebox-core' ), 'manage_options', 'fettlebox-setup', 'fettlebox_core_setup_page' );
	}
);

/**
 * Setup page.
 */
function fettlebox_core_setup_page() {
	$done    = get_option( 'fettlebox_core_setup_done' );
	$samples = fettlebox_core_sample_review_ids();
	$msg     = isset( $_GET['fb_msg'] ) ? sanitize_key( wp_unslash( $_GET['fb_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Fettlebox setup', 'fettlebox-core' ); ?></h1>
		<?php if ( 'setup' === $msg ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Done! Your demo parts store is ready. Visit the site to have a look.', 'fettlebox-core' ); ?></p></div>
		<?php elseif ( 'reviews' === $msg ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Sample reviews removed.', 'fettlebox-core' ); ?></p></div>
		<?php elseif ( 'nowc' === $msg ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'Please install and activate WooCommerce first.', 'fettlebox-core' ); ?></p></div>
		<?php endif; ?>

		<div class="card" style="max-width:780px">
			<h2><?php esc_html_e( 'Create the demo store', 'fettlebox-core' ); ?></h2>
			<p><?php esc_html_e( 'Creates 8 appliance categories, 6 example brands, part types and repair symptoms; 22 parts with model fitment, install steps and specs; the model lookup, repair-call booking, pricing, reviews, compare, track-order and fit-guarantee pages; a static home page and a Repair guides blog with 3 posts; all three menus; flat-rate and free shipping; and optional sample reviews. Items with the same slug or SKU are left alone, so it is safe to run again.', 'fettlebox-core' ); ?></p>
			<?php if ( $done ) : ?>
				<?php /* translators: %s: date */ ?>
				<p><em><?php echo esc_html( sprintf( __( 'Last run: %s', 'fettlebox-core' ), wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $done ) ) ); ?></em></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="fettlebox_setup">
				<?php wp_nonce_field( 'fettlebox_setup' ); ?>
				<p><label><input type="checkbox" name="with_images" value="1" checked> <?php esc_html_e( 'Add demo images (product, spec-sheet, category and guide images bundled with the plugin, ~5 MB)', 'fettlebox-core' ); ?></label></p>
				<p><label><input type="checkbox" name="with_reviews" value="1" checked> <?php esc_html_e( 'Add sample reviews (for previewing the design only)', 'fettlebox-core' ); ?></label></p>
				<?php submit_button( __( 'Run setup', 'fettlebox-core' ), 'primary', 'submit', false ); ?>
			</form>
		</div>

		<div class="card" style="max-width:780px">
			<h2><?php esc_html_e( 'Remove sample reviews', 'fettlebox-core' ); ?></h2>
			<?php /* translators: %d: count */ ?>
			<p><?php echo esc_html( sprintf( _n( '%d sample review is live.', '%d sample reviews are live.', count( $samples ), 'fettlebox-core' ), count( $samples ) ) ); ?> <strong><?php esc_html_e( 'Remove them before launch: publishing invented reviews misleads customers and breaks consumer-protection law in many countries.', 'fettlebox-core' ); ?></strong></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="fettlebox_remove_samples">
				<?php wp_nonce_field( 'fettlebox_remove_samples' ); ?>
				<?php submit_button( __( 'Remove sample reviews', 'fettlebox-core' ), 'secondary', 'submit', false, $samples ? array() : array( 'disabled' => 'disabled' ) ); ?>
			</form>
		</div>
	</div>
	<?php
}

/**
 * Nudge admins towards setup and sample-review removal.
 */
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ( isset( $_GET['page'] ) && 'fettlebox-setup' === $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$url = admin_url( 'tools.php?page=fettlebox-setup' );
		if ( ! get_option( 'fettlebox_core_setup_done' ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'Fettlebox is active.', 'fettlebox-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Create the demo parts store in one click →', 'fettlebox-core' ) . '</a></p></div>';
		} elseif ( fettlebox_core_sample_review_ids() ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Sample reviews are still live. Remove them before launch.', 'fettlebox-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Fettlebox setup', 'fettlebox-core' ) . '</a></p></div>';
		}
	}
);

/**
 * IDs of sample reviews.
 *
 * @return int[]
 */
function fettlebox_core_sample_review_ids() {
	return array_map(
		'intval',
		get_comments(
			array(
				'meta_key' => '_fb_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
				'fields'   => 'ids',
				'status'   => 'all',
			)
		)
	);
}

/**
 * Run setup.
 */
add_action(
	'admin_post_fettlebox_setup',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'fettlebox_setup' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'fettlebox-core' ) );
		}
		if ( ! fettlebox_core_has_wc() ) {
			wp_safe_redirect( admin_url( 'tools.php?page=fettlebox-setup&fb_msg=nowc' ) );
			exit;
		}
		fettlebox_core_run_setup( ! empty( $_POST['with_reviews'] ), ! empty( $_POST['with_images'] ) );
		wp_safe_redirect( admin_url( 'tools.php?page=fettlebox-setup&fb_msg=setup' ) );
		exit;
	}
);

/**
 * Remove sample reviews.
 */
add_action(
	'admin_post_fettlebox_remove_samples',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'fettlebox_remove_samples' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'fettlebox-core' ) );
		}
		$touched = array();
		foreach ( fettlebox_core_sample_review_ids() as $id ) {
			$c = get_comment( $id );
			if ( $c ) {
				$touched[ $c->comment_post_ID ] = true;
			}
			wp_delete_comment( $id, true );
		}
		foreach ( array_keys( $touched ) as $pid ) {
			delete_post_meta( $pid, '_fb_fixed_stats' );
			if ( class_exists( 'WC_Comments' ) ) {
				WC_Comments::clear_transients( $pid );
			}
		}
		delete_transient( 'fettlebox_core_review_totals' );
		wp_safe_redirect( admin_url( 'tools.php?page=fettlebox-setup&fb_msg=reviews' ) );
		exit;
	}
);

/* -------------------------------------------------------------------------
 * Demo data.
 * ---------------------------------------------------------------------- */

/**
 * Appliance categories (product_cat).
 *
 * @return array<string,array{name:string,desc:string}>
 */
function fettlebox_core_demo_categories() {
	return apply_filters(
		'fettlebox_default_categories',
		array(
			'laundry'      => array(
				'name' => __( 'Washer & Dryer', 'fettlebox-core' ),
				'desc' => __( 'Washing machine and tumble dryer repair parts: drive belts, door gaskets, drum rollers, thermal fuses, pumps and lint screens, matched to your model number.', 'fettlebox-core' ),
			),
			'dishwasher'   => array(
				'name' => __( 'Dishwasher', 'fettlebox-core' ),
				'desc' => __( 'Dishwasher replacement parts: drain pumps, rack wheels, door seals and spray arms. Find the part for your dishwasher model and fix it in under an hour.', 'fettlebox-core' ),
			),
			'refrigerator' => array(
				'name' => __( 'Fridge & Freezer', 'fettlebox-core' ),
				'desc' => __( 'Refrigerator and freezer parts: water filters, ice makers, door bins and gaskets, all fit-checked against your fridge model.', 'fettlebox-core' ),
			),
			'cooking'      => array(
				'name' => __( 'Oven & Range', 'fettlebox-core' ),
				'desc' => __( 'Oven and range repair parts: bake elements, igniters and burner knobs for electric and gas cookers.', 'fettlebox-core' ),
			),
			'vacuum'       => array(
				'name' => __( 'Vacuum & Floorcare', 'fettlebox-core' ),
				'desc' => __( 'Vacuum cleaner parts: brush rolls, HEPA filters, belts and replacement batteries for corded and cordless vacuums.', 'fettlebox-core' ),
			),
			'plumbing'     => array(
				'name' => __( 'Faucet & Toilet', 'fettlebox-core' ),
				'desc' => __( 'Plumbing repair parts: faucet cartridges, toilet fill valves and flappers to stop drips and running toilets yourself.', 'fettlebox-core' ),
			),
			'outdoor'      => array(
				'name' => __( 'Lawn & Garden', 'fettlebox-core' ),
				'desc' => __( 'Lawn mower and trimmer parts: blades, spools and line, matched to your machine.', 'fettlebox-core' ),
			),
			'tools'        => array(
				'name' => __( 'Repair Tools', 'fettlebox-core' ),
				'desc' => __( 'The handful of tools that cover most home appliance repairs.', 'fettlebox-core' ),
			),
		)
	);
}

/**
 * Demo brands (invented).
 *
 * @return string[]
 */
function fettlebox_core_demo_brands() {
	return array( 'Arcwell', 'Nordvik', 'Calder', 'Brightmoor', 'Kestrel', 'Vantor' );
}

/**
 * Demo symptoms.
 *
 * @return string[]
 */
function fettlebox_core_demo_symptoms() {
	return array( 'Won\'t spin', 'Won\'t drain', 'Leaking', 'Not heating', 'Noisy', 'No ice', 'Won\'t start', 'Poor suction', 'Dripping', 'Door won\'t close' );
}

/**
 * Demo products.
 *
 * Keys: name, sku, cat, brand, type, symptoms, price, sale, oem, replaces, models,
 * universal, kind, diff, min, warranty, tools, steps, safety, months, kg, stock, short, desc, art.
 *
 * @return array[]
 */
function fettlebox_core_demo_products() {
	$unplug = __( 'Unplug the appliance and turn off the water before you start.', 'fettlebox-core' );
	$gas    = __( 'Turn off the gas supply and unplug the range. If you smell gas, stop and call your gas provider.', 'fettlebox-core' );
	return array(
		array( 'name' => 'Washer Drive Belt', 'sku' => 'FB-1001', 'cat' => 'laundry', 'brand' => 'Arcwell', 'type' => 'Belts', 'symptoms' => array( 'Won\'t spin', 'Noisy' ), 'price' => 18.95, 'oem' => 'AW-8541', 'replaces' => 'AW-8540, 85-4100', 'models' => "AWT-5200\nAWT-5200B\nAWT-5400\nAWT-5400W", 'kind' => 'oem', 'diff' => 2, 'min' => 30, 'warranty' => 12, 'tools' => "5/16\" nut driver\nFlat screwdriver\nTorch", 'steps' => "Unplug the washer and pull it away from the wall.\nRemove the two screws at the back of the top panel and lift it off.\nRoll the old belt off the motor pulley, then the drum pulley.\nLoop the new belt over the drum pulley first, then roll it onto the motor pulley while turning the drum by hand.\nSpin the drum to check the belt sits centred, refit the panel and run a rinse cycle.", 'safety' => $unplug, 'kg' => 68, 'stock' => 42, 'short' => 'Ribbed drive belt that turns the drum on Arcwell top-loaders. Fixes a drum that hums but will not spin.', 'art' => 'belt' ),
		array( 'name' => 'Front-Load Door Boot Gasket', 'sku' => 'FB-1002', 'cat' => 'laundry', 'brand' => 'Arcwell', 'type' => 'Seals & gaskets', 'symptoms' => array( 'Leaking' ), 'price' => 64.50, 'oem' => 'AW-2210', 'replaces' => 'AW-2208', 'models' => "AWF-7100\nAWF-7100S\nAWF-7300", 'kind' => 'oem', 'diff' => 3, 'min' => 75, 'warranty' => 12, 'tools' => "Flat screwdriver\nNeedle-nose pliers\nSpring clamp tool or pliers", 'steps' => "Unplug the washer and drain any water through the filter hatch.\nPrise off the outer clamp spring with a flat screwdriver.\nRemove the front panel and release the inner clamp.\nPeel off the old gasket, noting the drain hole at the bottom.\nSeat the new gasket on the drum lip with the drain hole at six o'clock.\nRefit the inner clamp, front panel and outer spring, then run a short wash to check for leaks.", 'safety' => $unplug, 'kg' => 72, 'stock' => 9, 'short' => 'Rubber door seal for Arcwell front-loaders. Stops water pooling at the front of the machine.', 'art' => 'gasket' ),
		array( 'name' => 'Dryer Drum Roller Kit (2-pack)', 'sku' => 'FB-1003', 'cat' => 'laundry', 'brand' => 'Nordvik', 'type' => 'Rollers & wheels', 'symptoms' => array( 'Noisy' ), 'price' => 24.99, 'oem' => 'ND-3390K', 'replaces' => 'ND-3388, ND-3389', 'models' => "NDR-300\nNDR-320\nNDR-320G", 'kind' => 'compatible', 'diff' => 2, 'min' => 45, 'warranty' => 24, 'tools' => "1/4\" nut driver\nPutty knife\nNeedle-nose pliers", 'steps' => "Unplug the dryer.\nRelease the top panel clips with a putty knife and lift the top.\nRemove the front panel and lift the drum out, slipping off the belt.\nPull the retaining clips and slide off the worn rollers.\nFit the new rollers and clips, then refit the drum, belt and panels.", 'safety' => __( 'Unplug the dryer. Gas dryers: turn off the gas valve first.', 'fettlebox-core' ), 'kg' => 40, 'stock' => 31, 'short' => 'Two drum support rollers with shafts and clips. Ends the thumping or squealing while the drum turns.', 'art' => 'wheel' ),
		array( 'name' => 'Dryer Thermal Fuse', 'sku' => 'FB-1004', 'cat' => 'laundry', 'brand' => 'Nordvik', 'type' => 'Fuses & thermostats', 'symptoms' => array( 'Not heating', 'Won\'t start' ), 'price' => 9.49, 'oem' => 'ND-1185', 'replaces' => 'ND-1180, 11-85TF', 'models' => "NDR-300\nNDR-320\nCD-90\nCD-95", 'kind' => 'oem', 'diff' => 1, 'min' => 20, 'warranty' => 12, 'tools' => "1/4\" nut driver\nMultimeter (to test the old fuse)", 'steps' => "Unplug the dryer and remove the back panel.\nFind the fuse on the blower housing and test it for continuity.\nPull off the two wires, remove the screw and the old fuse.\nFit the new fuse, reconnect the wires and refit the panel.\nClear the vent duct: a blown fuse usually means a blocked vent.", 'safety' => __( 'Unplug the dryer. Clean the vent duct too, or the new fuse will blow again.', 'fettlebox-core' ), 'kg' => 40, 'stock' => 120, 'short' => 'One-shot safety fuse for the dryer heater. The most common reason a dryer stops heating.', 'art' => 'fuse' ),
		array( 'name' => 'Dryer Lint Screen', 'sku' => 'FB-1005', 'cat' => 'laundry', 'brand' => 'Calder', 'type' => 'Filters', 'symptoms' => array( 'Not heating' ), 'price' => 21.00, 'oem' => 'CL-5050', 'replaces' => '', 'models' => "CD-90\nCD-95", 'kind' => 'oem', 'diff' => 1, 'min' => 2, 'warranty' => 12, 'tools' => '', 'steps' => "Pull the old screen straight up out of the slot.\nSlide the new screen in with the handle facing you.", 'safety' => '', 'kg' => 40, 'stock' => 55, 'short' => 'Fine-mesh lint screen. A torn screen lets lint into the vent and stretches drying times.', 'art' => 'screen' ),
		array( 'name' => 'Dishwasher Drain Pump', 'sku' => 'FB-2001', 'cat' => 'dishwasher', 'brand' => 'Nordvik', 'type' => 'Pumps & motors', 'symptoms' => array( 'Won\'t drain', 'Noisy' ), 'price' => 46.00, 'sale' => 39.90, 'oem' => 'ND-6612', 'replaces' => 'ND-6610', 'models' => "NDW-210\nNDW-240\nNDW-240X", 'kind' => 'oem', 'diff' => 2, 'min' => 40, 'warranty' => 12, 'tools' => "T20 Torx driver\nPliers\nTowels and a shallow tray", 'steps' => "Unplug the dishwasher and turn off its water supply.\nScoop out standing water and remove the filter.\nTake off the kick plate and lay the machine on its back on towels.\nUnplug the pump wiring, release the hose clamp and twist the pump anticlockwise.\nTwist in the new pump, reconnect the hose and wiring, stand the machine up and run a rinse.", 'safety' => $unplug, 'kg' => 45, 'stock' => 14, 'short' => 'Replacement drain pump. Fixes standing water after a cycle and a buzzing sound with no draining.', 'art' => 'pump' ),
		array( 'name' => 'Lower Rack Wheel Set (8-pack)', 'sku' => 'FB-2002', 'cat' => 'dishwasher', 'brand' => 'Brightmoor', 'type' => 'Rollers & wheels', 'symptoms' => array( 'Door won\'t close' ), 'price' => 14.25, 'oem' => 'BM-0408', 'replaces' => 'BM-0405', 'models' => "BD-14\nBD-16\nBD-16S", 'kind' => 'compatible', 'diff' => 1, 'min' => 10, 'warranty' => 24, 'tools' => 'None', 'steps' => "Slide out the lower rack.\nPop off the old wheels by pulling them outward.\nPress the new wheels onto the axles until they click.", 'safety' => '', 'kg' => 45, 'stock' => 88, 'short' => 'Eight clip-on rack wheels with axles. Gets a wobbly lower rack rolling smoothly again.', 'art' => 'wheel' ),
		array( 'name' => 'Dishwasher Door Gasket', 'sku' => 'FB-2003', 'cat' => 'dishwasher', 'brand' => 'Brightmoor', 'type' => 'Seals & gaskets', 'symptoms' => array( 'Leaking' ), 'price' => 29.90, 'oem' => 'BM-1716', 'replaces' => '', 'models' => "BD-16\nBD-16S", 'kind' => 'oem', 'diff' => 1, 'min' => 15, 'warranty' => 12, 'tools' => 'None', 'steps' => "Open the door fully and pull out the old gasket from the tub channel.\nWarm the new gasket in hot water for a minute so it is supple.\nPress it into the channel starting at the top centre, working down both sides.", 'safety' => '', 'kg' => 45, 'stock' => 26, 'short' => 'Tub door seal. Stops water seeping out under the door during a wash.', 'art' => 'gasket' ),
		array( 'name' => 'Refrigerator Water Filter', 'sku' => 'FB-3001', 'cat' => 'refrigerator', 'brand' => 'Arcwell', 'type' => 'Filters', 'symptoms' => array(), 'price' => 34.95, 'oem' => 'AW-WF26', 'replaces' => 'AW-WF22, WF-22', 'models' => "ARF-2200\nARF-2600\nARF-2600X", 'kind' => 'compatible', 'diff' => 1, 'min' => 5, 'warranty' => 6, 'tools' => 'None', 'steps' => "Turn the old filter a quarter turn anticlockwise and pull it out.\nRemove the cap from the new filter and push it in.\nTurn clockwise until it locks.\nRun 4 litres of water through the dispenser to flush it.", 'safety' => '', 'months' => 6, 'kg' => 85, 'stock' => 160, 'short' => 'Twist-in fridge water filter. Reduces chlorine taste and odour. Replace every six months.', 'art' => 'filter' ),
		array( 'name' => 'Ice Maker Assembly', 'sku' => 'FB-3002', 'cat' => 'refrigerator', 'brand' => 'Kestrel', 'type' => 'Ice makers', 'symptoms' => array( 'No ice' ), 'price' => 89.00, 'oem' => 'KS-4470', 'replaces' => 'KS-4468', 'models' => "KF-36S\nKF-36SX", 'kind' => 'oem', 'diff' => 2, 'min' => 30, 'warranty' => 12, 'tools' => "1/4\" nut driver\nTowel", 'steps' => "Unplug the fridge and empty the ice bin.\nRemove the three mounting screws and slide the ice maker forward.\nUnplug the wiring harness.\nConnect the new unit, slot it onto the fill tube and refit the screws.\nPlug in and wait 24 hours for the first batch.", 'safety' => __( 'Unplug the fridge first.', 'fettlebox-core' ), 'kg' => 85, 'stock' => 7, 'short' => 'Complete ice maker with mould, motor and arm. For freezers that have stopped making ice.', 'art' => 'icemaker' ),
		array( 'name' => 'Fridge Door Shelf Bin', 'sku' => 'FB-3003', 'cat' => 'refrigerator', 'brand' => 'Arcwell', 'type' => 'Shelves & bins', 'symptoms' => array(), 'price' => 27.40, 'oem' => 'AW-2634', 'replaces' => '', 'models' => "ARF-2600\nARF-2600X", 'kind' => 'oem', 'diff' => 1, 'min' => 1, 'warranty' => 12, 'tools' => 'None', 'steps' => "Lift the old bin up and out of the door ribs.\nLower the new bin onto the same ribs until it seats.", 'safety' => '', 'kg' => 85, 'stock' => 33, 'short' => 'Clear door bin. Replaces a cracked one so the whole fridge does not have to go.', 'art' => 'bin' ),
		array( 'name' => 'Oven Bake Element', 'sku' => 'FB-4001', 'cat' => 'cooking', 'brand' => 'Calder', 'type' => 'Heating elements', 'symptoms' => array( 'Not heating' ), 'price' => 38.75, 'oem' => 'CL-3311', 'replaces' => 'CL-3309', 'models' => "CR-30E\nCR-30EB", 'kind' => 'oem', 'diff' => 2, 'min' => 25, 'warranty' => 12, 'tools' => "1/4\" nut driver\nMultimeter", 'steps' => "Switch off the range at the breaker.\nRemove the two screws holding the element to the back wall of the oven.\nPull the element forward and disconnect the two wires.\nConnect the new element, push it back and refit the screws.\nRestore power and test on bake.", 'safety' => __( 'Switch off the range at the breaker, not just the dial.', 'fettlebox-core' ), 'kg' => 55, 'stock' => 19, 'short' => 'Lower bake element for Calder electric ranges. Fixes an oven that will not reach temperature.', 'art' => 'element' ),
		array( 'name' => 'Surface Burner Control Knob', 'sku' => 'FB-4002', 'cat' => 'cooking', 'brand' => 'Brightmoor', 'type' => 'Knobs & handles', 'symptoms' => array(), 'price' => 11.20, 'oem' => 'BM-0920', 'replaces' => '', 'models' => "BR-500\nBR-500G", 'kind' => 'compatible', 'diff' => 1, 'min' => 1, 'warranty' => 24, 'tools' => 'None', 'steps' => "Pull the old knob straight off the shaft.\nLine up the flat side of the shaft and push the new knob on.", 'safety' => '', 'kg' => 55, 'stock' => 64, 'short' => 'Heat-resistant burner knob with a D-shaft fitting. Sold individually.', 'art' => 'knob' ),
		array( 'name' => 'Gas Oven Igniter', 'sku' => 'FB-4003', 'cat' => 'cooking', 'brand' => 'Calder', 'type' => 'Igniters', 'symptoms' => array( 'Not heating', 'Won\'t start' ), 'price' => 42.60, 'oem' => 'CL-7702', 'replaces' => 'CL-7700', 'models' => "CR-30G\nCR-30GB", 'kind' => 'oem', 'diff' => 3, 'min' => 45, 'warranty' => 12, 'tools' => "1/4\" nut driver\nWire connectors", 'steps' => "Turn off the gas and unplug the range.\nRemove the oven floor and the burner baffle.\nUnscrew the igniter from the burner bracket and cut the wires, leaving slack.\nJoin the new igniter with ceramic wire connectors and mount it.\nRefit the baffle and floor, restore gas and power and test: the igniter should glow, then the gas should light within 60 seconds.", 'safety' => $gas, 'kg' => 55, 'stock' => 11, 'short' => 'Glow-bar igniter for Calder gas ovens. Fixes an oven that clicks or glows but never lights.', 'art' => 'igniter' ),
		array( 'name' => 'Vacuum Brush Roll', 'sku' => 'FB-5001', 'cat' => 'vacuum', 'brand' => 'Kestrel', 'type' => 'Brushes', 'symptoms' => array( 'Poor suction', 'Noisy' ), 'price' => 31.50, 'oem' => 'KS-0911', 'replaces' => '', 'models' => "KV-9\nKV-11", 'kind' => 'compatible', 'diff' => 1, 'min' => 10, 'warranty' => 24, 'tools' => 'Coin or flat screwdriver', 'steps' => "Unplug the vacuum or remove the battery.\nTurn the end-cap lock with a coin and slide out the old brush roll.\nSlide in the new roll and lock the end cap.", 'safety' => '', 'kg' => 7, 'stock' => 47, 'short' => 'Bristle brush roll with sealed bearings. Brings back pick-up on carpets.', 'art' => 'brush' ),
		array( 'name' => 'Vacuum HEPA Filter', 'sku' => 'FB-5002', 'cat' => 'vacuum', 'brand' => 'Kestrel', 'type' => 'Filters', 'symptoms' => array( 'Poor suction' ), 'price' => 19.99, 'oem' => 'KS-HF11', 'replaces' => 'VX-HF2', 'models' => "KV-11\nVX-2", 'kind' => 'compatible', 'diff' => 1, 'min' => 2, 'warranty' => 6, 'tools' => 'None', 'steps' => "Twist off the filter cap at the back of the motor housing.\nPull out the old filter and tap any dust into a bin.\nPush in the new filter and refit the cap.", 'safety' => '', 'months' => 3, 'kg' => 7, 'stock' => 140, 'short' => 'Washable HEPA filter. Replace every three months to keep suction strong.', 'art' => 'filter' ),
		array( 'name' => 'Cordless Vacuum Battery 21.6V', 'sku' => 'FB-5003', 'cat' => 'vacuum', 'brand' => 'Kestrel', 'type' => 'Batteries', 'symptoms' => array( 'Won\'t start' ), 'price' => 74.00, 'oem' => 'KS-B216', 'replaces' => 'KS-B214', 'models' => 'KV-11', 'kind' => 'compatible', 'diff' => 1, 'min' => 5, 'warranty' => 12, 'tools' => 'Small Phillips screwdriver', 'steps' => "Remove the two screws under the handle.\nSlide out the old battery.\nSlide in the new battery, refit the screws and charge fully before first use.", 'safety' => __( 'Recycle the old battery at a battery drop-off point. Never put it in household waste.', 'fettlebox-core' ), 'kg' => 3, 'stock' => 22, 'short' => '2,500 mAh lithium-ion pack with cell protection. About 40 minutes of run time.', 'art' => 'battery' ),
		array( 'name' => 'Single-Handle Faucet Cartridge', 'sku' => 'FB-6001', 'cat' => 'plumbing', 'brand' => 'Vantor', 'type' => 'Valves & cartridges', 'symptoms' => array( 'Dripping', 'Leaking' ), 'price' => 22.80, 'oem' => 'VT-C100', 'replaces' => 'VT-C098', 'models' => "VF-100\nVF-110\nVF-120", 'kind' => 'oem', 'diff' => 2, 'min' => 20, 'warranty' => 24, 'tools' => "2.5 mm hex key\nAdjustable wrench\nPlumber's grease", 'steps' => "Turn off the supply valves under the sink and open the tap to drain.\nPop off the cap and remove the handle screw with the hex key.\nUnscrew the bonnet nut and pull the old cartridge straight up.\nGrease the new cartridge's O-rings and seat it with the tab facing forward.\nRefit the nut and handle, turn the water back on and check hot and cold.", 'safety' => __( 'Turn off the water supply before you start.', 'fettlebox-core' ), 'kg' => 3, 'stock' => 58, 'short' => 'Ceramic-disc cartridge for Vantor single-lever taps. Stops a dripping spout for good.', 'art' => 'cartridge' ),
		array( 'name' => 'Universal Toilet Fill Valve', 'sku' => 'FB-6002', 'cat' => 'plumbing', 'brand' => 'Vantor', 'type' => 'Valves & cartridges', 'symptoms' => array( 'Leaking' ), 'price' => 16.40, 'oem' => 'VT-FV9', 'replaces' => '', 'models' => '', 'universal' => true, 'kind' => 'compatible', 'diff' => 1, 'min' => 20, 'warranty' => 24, 'tools' => "Adjustable wrench\nSponge and bucket", 'steps' => "Turn off the toilet's supply valve and flush to empty the tank.\nSponge out the remaining water and disconnect the supply hose.\nUnscrew the lock nut under the tank and lift out the old valve.\nAdjust the new valve height, fit it and tighten the lock nut hand-tight plus a quarter turn.\nReconnect the supply, turn it on and set the water level.", 'safety' => '', 'kg' => 20, 'stock' => 75, 'short' => 'Height-adjustable fill valve that fits most two-piece toilets. Ends the constantly running cistern.', 'art' => 'valve' ),
		array( 'name' => '21" Mower Blade', 'sku' => 'FB-7001', 'cat' => 'outdoor', 'brand' => 'Vantor', 'type' => 'Blades', 'symptoms' => array(), 'price' => 26.00, 'oem' => 'VT-MB21', 'replaces' => 'VT-MB20', 'models' => "VM-160\nVM-160S", 'kind' => 'oem', 'diff' => 2, 'min' => 15, 'warranty' => 12, 'tools' => "Socket wrench\nWood block\nGloves", 'steps' => "Disconnect the spark plug lead.\nTip the mower with the air filter facing up.\nWedge a wood block against the blade and undo the centre bolt.\nFit the new blade with the cutting edges facing the deck and the wings pointing up.\nTighten the bolt firmly, reconnect the plug lead.", 'safety' => __( 'Always disconnect the spark plug lead and wear gloves.', 'fettlebox-core' ), 'kg' => 30, 'stock' => 29, 'short' => 'High-lift mulching blade. A sharp blade cuts cleanly instead of tearing the grass.', 'art' => 'blade' ),
		array( 'name' => 'Trimmer Spool & Line', 'sku' => 'FB-7002', 'cat' => 'outdoor', 'brand' => 'Kestrel', 'type' => 'Spools & line', 'symptoms' => array(), 'price' => 12.95, 'oem' => 'KS-SP25', 'replaces' => '', 'models' => "KT-25\nKT-25C", 'kind' => 'compatible', 'diff' => 1, 'min' => 5, 'warranty' => 6, 'tools' => 'None', 'steps' => "Remove the battery.\nPress the tabs on the spool cover and lift it off.\nSwap the spool, feeding the line ends through the eyelets.\nRefit the cover until it clicks.", 'safety' => '', 'months' => 3, 'kg' => 4, 'stock' => 96, 'short' => 'Pre-wound 1.65 mm twin-line spool. Replace each season or when the line runs out.', 'art' => 'spool' ),
		array( 'name' => 'Essential Appliance Repair Toolkit', 'sku' => 'FB-9001', 'cat' => 'tools', 'brand' => '', 'type' => 'Tools', 'symptoms' => array(), 'price' => 58.00, 'oem' => '', 'replaces' => '', 'models' => '', 'universal' => true, 'kind' => 'tool', 'diff' => 1, 'min' => 0, 'warranty' => 24, 'tools' => '', 'steps' => '', 'safety' => '', 'kg' => 0, 'stock' => 40, 'short' => 'Nut drivers (1/4" and 5/16"), Torx bits, hex keys, putty knife, needle-nose pliers and a basic multimeter in a roll-up case.', 'art' => 'toolkit' ),
	);
}

/**
 * Sample reviews (product SKU => [author, rating, fixed, text]).
 *
 * @return array
 */
function fettlebox_core_demo_reviews() {
	return array(
		'FB-1001' => array(
			array( 'Dana R.', 5, 'yes', 'The model lookup said it fitted my AWT-5400 and it did. The install guide was spot on: twenty minutes, most of which was moving the washer.' ),
			array( 'Marcus T.', 4, 'yes', 'Fixed the no-spin problem. Fiddly to roll onto the motor pulley but the tip about turning the drum by hand worked.' ),
		),
		'FB-1004' => array(
			array( 'Priya S.', 5, 'yes', 'Dryer heating again for under ten dollars. Good reminder to clean the vent too: mine was packed.' ),
		),
		'FB-2001' => array(
			array( 'Leon W.', 5, 'yes', 'Standing water gone. Laying the machine on its back felt scary but the guide covers it.' ),
			array( 'Hannah P.', 3, 'no', 'Pump fitted fine, but my problem turned out to be a blocked hose. The free fit-check call helped me find that.' ),
		),
		'FB-3001' => array(
			array( 'Sam O.', 5, '', 'Clicked in perfectly. Water tastes fine. Set the reminder for six months.' ),
		),
		'FB-5001' => array(
			array( 'Ines G.', 5, 'yes', 'Like a new vacuum. Bristles are stiffer than the original.' ),
		),
		'FB-6001' => array(
			array( 'Tom B.', 4, 'yes', 'Drip stopped. Took a while to get the old cartridge out, use the grease.' ),
		),
	);
}

/**
 * Create or fetch a term.
 *
 * @param string $name     Name.
 * @param string $taxonomy Taxonomy.
 * @param string $slug     Slug.
 * @param string $desc     Description.
 * @return int Term ID or 0.
 */
function fettlebox_core_ensure_term( $name, $taxonomy, $slug = '', $desc = '' ) {
	$slug = $slug ? $slug : sanitize_title( $name );
	$term = get_term_by( 'slug', $slug, $taxonomy );
	if ( $term ) {
		return (int) $term->term_id;
	}
	$r = wp_insert_term(
		$name,
		$taxonomy,
		array(
			'slug'        => $slug,
			'description' => $desc,
		)
	);
	return is_wp_error( $r ) ? 0 : (int) $r['term_id'];
}

/**
 * Create or fetch a page.
 *
 * @param string $slug     Slug.
 * @param string $title    Title.
 * @param string $content  Content.
 * @param string $template Page template.
 * @param string $excerpt  Excerpt (used as meta description).
 * @return int
 */
function fettlebox_core_ensure_page( $slug, $title, $content = '', $template = '', $excerpt = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return (int) $page->ID;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_content' => $content,
			'post_excerpt' => $excerpt,
		)
	);
	if ( $id && ! is_wp_error( $id ) && $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return is_wp_error( $id ) ? 0 : (int) $id;
}

/**
 * Build the demo store.
 *
 * @param bool $with_reviews Add sample reviews.
 * @param bool $with_images  Attach the bundled demo images.
 */
function fettlebox_core_run_setup( $with_reviews = true, $with_images = true ) {
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions
	}
	fettlebox_core_register_taxonomies();

	// Taxonomies.
	$cat_ids = array();
	foreach ( fettlebox_core_demo_categories() as $slug => $c ) {
		$cat_ids[ $slug ] = fettlebox_core_ensure_term( $c['name'], 'product_cat', $slug, $c['desc'] );
	}
	foreach ( fettlebox_core_demo_brands() as $b ) {
		/* translators: %s: brand */
		fettlebox_core_ensure_term( $b, 'fb_brand', '', sprintf( __( 'Fit-checked replacement parts for %s appliances, matched by model number.', 'fettlebox-core' ), $b ) );
	}
	foreach ( fettlebox_core_demo_symptoms() as $s ) {
		/* translators: %s: symptom */
		fettlebox_core_ensure_term( $s, 'fb_symptom', '', sprintf( __( 'Parts that most often fix an appliance that is "%s".', 'fettlebox-core' ), strtolower( $s ) ) );
	}

	// Products.
	$product_ids = array();
	foreach ( fettlebox_core_demo_products() as $d ) {
		$existing = wc_get_product_id_by_sku( $d['sku'] );
		if ( $existing ) {
			$product_ids[ $d['sku'] ] = $existing;
			continue;
		}
		$p = new WC_Product_Simple();
		$p->set_name( $d['name'] );
		$p->set_sku( $d['sku'] );
		$p->set_status( 'publish' );
		$p->set_regular_price( (string) $d['price'] );
		if ( ! empty( $d['sale'] ) ) {
			$p->set_sale_price( (string) $d['sale'] );
		}
		$p->set_short_description( $d['short'] );
		$p->set_description( fettlebox_core_demo_description( $d ) );
		$p->set_manage_stock( true );
		$p->set_stock_quantity( (int) $d['stock'] );
		$p->set_weight( 'tools' === $d['cat'] ? '1.2' : '0.5' );
		$p->set_category_ids( array_filter( array( isset( $cat_ids[ $d['cat'] ] ) ? $cat_ids[ $d['cat'] ] : 0 ) ) );
		$p->set_reviews_allowed( true );
		$meta = array(
			'_fb_oem_part'       => $d['oem'],
			'_fb_replaces'       => $d['replaces'],
			'_fb_models'         => $d['models'],
			'_fb_universal'      => empty( $d['universal'] ) ? 'no' : 'yes',
			'_fb_kind'           => $d['kind'],
			'_fb_difficulty'     => (string) $d['diff'],
			'_fb_minutes'        => (string) $d['min'],
			'_fb_warranty'       => (string) $d['warranty'],
			'_fb_tools'          => $d['tools'],
			'_fb_steps'          => $d['steps'],
			'_fb_safety'         => $d['safety'],
			'_fb_replace_months' => empty( $d['months'] ) ? '' : (string) $d['months'],
			'_fb_saved_kg'       => (string) $d['kg'],
			'_fb_art'            => $d['art'],
		);
		foreach ( $meta as $k => $v ) {
			$p->update_meta_data( $k, $v );
		}
		$id = $p->save();
		if ( ! $id ) {
			continue;
		}
		$product_ids[ $d['sku'] ] = $id;
		if ( $d['brand'] ) {
			wp_set_object_terms( $id, $d['brand'], 'fb_brand' );
		}
		if ( $d['type'] ) {
			wp_set_object_terms( $id, fettlebox_core_ensure_term( $d['type'], 'fb_part_type' ), 'fb_part_type' );
		}
		if ( $d['symptoms'] ) {
			$ids = array();
			foreach ( $d['symptoms'] as $s ) {
				$ids[] = fettlebox_core_ensure_term( $s, 'fb_symptom' );
			}
			wp_set_object_terms( $id, array_filter( $ids ), 'fb_symptom' );
		}
	}

	// Related parts: the toolkit as a cross-sell for anything with tools.
	if ( isset( $product_ids['FB-9001'] ) ) {
		foreach ( $product_ids as $sku => $pid ) {
			if ( 'FB-9001' === $sku ) {
				continue;
			}
			$p = wc_get_product( $pid );
			if ( $p && ! $p->get_cross_sell_ids() ) {
				$p->set_cross_sell_ids( array( $product_ids['FB-9001'] ) );
				$p->save();
			}
		}
	}

	// Sample reviews.
	if ( $with_reviews ) {
		foreach ( fettlebox_core_demo_reviews() as $sku => $reviews ) {
			if ( empty( $product_ids[ $sku ] ) ) {
				continue;
			}
			$pid = $product_ids[ $sku ];
			if ( get_comments(
				array(
					'post_id'  => $pid,
					'meta_key' => '_fb_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
					'count'    => true,
				)
			) ) {
				continue;
			}
			foreach ( $reviews as $i => $r ) {
				$cid = wp_insert_comment(
					array(
						'comment_post_ID'      => $pid,
						'comment_author'       => $r[0],
						'comment_author_email' => 'sample' . $i . '@example.com',
						'comment_content'      => $r[3],
						'comment_type'         => 'review',
						'comment_approved'     => 1,
						'comment_date'         => wp_date( 'Y-m-d H:i:s', time() - ( 3 + $i * 9 ) * DAY_IN_SECONDS ),
					)
				);
				if ( $cid ) {
					add_comment_meta( $cid, 'rating', $r[1], true );
					add_comment_meta( $cid, 'verified', 0, true );
					add_comment_meta( $cid, '_fb_sample', 1, true );
					if ( $r[2] ) {
						add_comment_meta( $cid, 'fb_fixed', $r[2], true );
					}
				}
			}
			delete_post_meta( $pid, '_fb_fixed_stats' );
			if ( class_exists( 'WC_Comments' ) ) {
				WC_Comments::clear_transients( $pid );
			}
		}
		delete_transient( 'fettlebox_core_review_totals' );
	}

	// Pages.
	$pages = array(
		'home'      => fettlebox_core_ensure_page( 'home', __( 'Home', 'fettlebox-core' ) ),
		'lookup'    => fettlebox_core_ensure_page( 'find-parts-by-model-number', __( 'Find Appliance Parts by Model Number', 'fettlebox-core' ), '', 'page-templates/template-model-lookup.php', __( 'Enter your appliance model number to see every fit-checked repair part for it. Includes where to find the model label on washers, dryers, dishwashers, fridges, ovens and vacuums.', 'fettlebox-core' ) ),
		'booking'   => fettlebox_core_ensure_page( 'book-a-repair-call', __( 'Book a Repair Video Call', 'fettlebox-core' ), '', 'page-templates/template-booking.php', __( 'Book a free 15-minute part fit check, a guided repair video call with a technician, or a local fixer visit for your washer, dryer, dishwasher, fridge, oven or vacuum.', 'fettlebox-core' ) ),
		'pricing'   => fettlebox_core_ensure_page( 'repair-parts-pricing', __( 'Repair Parts Pricing & Repair vs Replace Calculator', 'fettlebox-core' ), '', 'page-templates/template-pricing.php', __( 'Typical DIY repair part prices by appliance, our fit guarantee and price promise, and a calculator that shows whether to repair or replace your appliance.', 'fettlebox-core' ) ),
		'reviews'   => fettlebox_core_ensure_page( 'repair-part-reviews', __( 'Repair Part Reviews', 'fettlebox-core' ), '', 'page-templates/template-reviews.php', __( 'Reviews of appliance repair parts from people who fitted them, including whether the part actually fixed the problem.', 'fettlebox-core' ) ),
		'compare'   => fettlebox_core_ensure_page( 'compare-repair-parts', __( 'Compare Repair Parts: OEM vs Compatible', 'fettlebox-core' ), '', 'page-templates/template-compare.php', __( 'Compare genuine OEM and fit-tested compatible appliance parts side by side: price, warranty, difficulty, fix time and how often they fixed the problem.', 'fettlebox-core' ) ),
		'track'     => fettlebox_core_ensure_page( 'track-order', __( 'Track Your Order', 'fettlebox-core' ), '', 'page-templates/template-track-order.php' ),
		'guarantee' => fettlebox_core_ensure_page( 'fit-guarantee', __( 'The Fettlebox Fit Guarantee', 'fettlebox-core' ), fettlebox_core_guarantee_content(), '', __( 'If a part we matched to your model number does not fit, we pay the return shipping and send the right one free.', 'fettlebox-core' ) ),
		'blog'      => fettlebox_core_ensure_page( 'repair-guides', __( 'Repair Guides', 'fettlebox-core' ) ),
	);
	update_option( 'fettlebox_pages', $pages );

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $pages['home'] );
	update_option( 'page_for_posts', $pages['blog'] );

	// Default store settings for a parts shop.
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );
	update_option( 'woocommerce_enable_review_rating', 'yes' );
	if ( ! get_option( 'woocommerce_catalog_columns' ) ) {
		update_option( 'woocommerce_catalog_columns', 3 );
	}

	fettlebox_core_demo_posts();
	if ( $with_images ) {
		fettlebox_core_demo_images( $product_ids, $cat_ids, $pages );
	}
	fettlebox_core_setup_menus( $pages, $cat_ids );
	fettlebox_core_setup_shipping();
	fettlebox_core_brand_emails();

	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	fettlebox_core_model_rewrite();
	flush_rewrite_rules();
	delete_transient( 'fettlebox_core_model_registry' );
	delete_transient( 'fettlebox_core_avg_saving' );
	update_option( 'fettlebox_core_setup_done', time() );
}

/**
 * Long description for a demo product.
 *
 * @param array $d Product data.
 * @return string
 */
function fettlebox_core_demo_description( $d ) {
	$html = '<p>' . esc_html( $d['short'] ) . '</p>';
	if ( 'tool' === $d['kind'] ) {
		return $html . '<p>' . esc_html__( 'Every tool is chosen because one of our install guides calls for it. Nothing in the roll is filler.', 'fettlebox-core' ) . '</p>';
	}
	$html .= '<h3>' . esc_html__( 'Why this part fails', 'fettlebox-core' ) . '</h3>';
	$html .= '<p>' . esc_html__( 'Wear, heat and age. This part does a lot of work in a small space, and replacing it is far cheaper than replacing the appliance it lives in.', 'fettlebox-core' ) . '</p>';
	$html .= '<h3>' . esc_html__( 'Check before you buy', 'fettlebox-core' ) . '</h3>';
	$html .= '<p>' . esc_html__( 'Type your model number in the fit checker above. If it is not on the list, book a free fit-check call and we will find the right part.', 'fettlebox-core' ) . '</p>';
	return $html;
}

/**
 * Fit guarantee page content (blocks).
 *
 * @return string
 */
function fettlebox_core_guarantee_content() {
	$p = array(
		__( 'Every part we sell is matched to model numbers, not guessed from photos. If a part we matched to your model does not fit, we cover the return shipping and send the right part free.', 'fettlebox-core' ),
		__( 'Changed your mind? Unused parts in their original packaging can come back within 365 days for a full refund.', 'fettlebox-core' ),
		__( 'Fitted it and it did not fix the problem? Tell us. If our guide or fit check pointed you to the wrong part, we will make it right, and a free fit-check call can usually find the real cause.', 'fettlebox-core' ),
	);
	$out = '';
	foreach ( $p as $t ) {
		$out .= "<!-- wp:paragraph -->\n<p>" . esc_html( $t ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	$out .= "<!-- wp:paragraph -->\n<p><em>" . esc_html__( 'Template copy: replace with your real returns policy before launch.', 'fettlebox-core' ) . "</em></p>\n<!-- /wp:paragraph -->";
	return $out;
}

/**
 * Starter repair-guide posts.
 */
function fettlebox_core_demo_posts() {
	$cat = fettlebox_core_ensure_term( __( 'Repair guides', 'fettlebox-core' ), 'category', 'repair-guides' );
	$posts = array(
		'washer-wont-spin'         => array(
			__( 'Washer won\'t spin? Check these 4 parts first', 'fettlebox-core' ),
			__( 'A drum that hums but will not spin is usually a worn drive belt, a failed lid switch, a stuck drain pump or a jammed coin. Here is how to tell which in ten minutes, with a torch and a screwdriver.', 'fettlebox-core' ),
		),
		'find-your-model-number'   => array(
			__( 'Where to find the model number on any appliance', 'fettlebox-core' ),
			__( 'The model number is on the rating label, a small sticker or metal plate. On washers it is usually inside the door rim, on dishwashers along the edge of the door, on fridges inside on the side wall, and on ovens behind the drawer.', 'fettlebox-core' ),
		),
		'oem-vs-compatible-parts'  => array(
			__( 'OEM or compatible parts: which should you buy?', 'fettlebox-core' ),
			__( 'Genuine OEM parts come from the appliance maker. Fit-tested compatible parts are made to the same dimensions, often with a longer warranty and a lower price. Here is when each makes sense.', 'fettlebox-core' ),
		),
	);
	foreach ( $posts as $slug => $p ) {
		if ( get_page_by_path( $slug, OBJECT, 'post' ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_name'     => $slug,
				'post_title'    => $p[0],
				'post_excerpt'  => $p[1],
				'post_content'  => "<!-- wp:paragraph -->\n<p>" . esc_html( $p[1] ) . "</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>" . esc_html__( 'Starter post from the Fettlebox demo. Expand it into a full guide with photos of each step.', 'fettlebox-core' ) . "</p>\n<!-- /wp:paragraph -->",
				'post_category' => array( $cat ),
			)
		);
	}
}

/**
 * Menus.
 *
 * @param array $pages   Page IDs.
 * @param array $cat_ids Category IDs.
 */
function fettlebox_core_setup_menus( $pages, $cat_ids ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$make      = function ( $name ) {
		$menu = wp_get_nav_menu_object( $name );
		if ( $menu ) {
			return array( (int) $menu->term_id, false );
		}
		$id = wp_create_nav_menu( $name );
		return array( is_wp_error( $id ) ? 0 : (int) $id, true );
	};

	list( $primary, $new ) = $make( 'Fettlebox primary' );
	if ( $primary && $new ) {
		$shop = wc_get_page_id( 'shop' );
		$parent = wp_update_nav_menu_item(
			$primary,
			0,
			array(
				'menu-item-title'     => __( 'Shop parts', 'fettlebox-core' ),
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $shop,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);
		foreach ( $cat_ids as $tid ) {
			if ( $tid ) {
				wp_update_nav_menu_item(
					$primary,
					0,
					array(
						'menu-item-object'    => 'product_cat',
						'menu-item-object-id' => $tid,
						'menu-item-type'      => 'taxonomy',
						'menu-item-parent-id' => $parent,
						'menu-item-status'    => 'publish',
					)
				);
			}
		}
		foreach ( array( 'lookup' => __( 'Model lookup', 'fettlebox-core' ), 'booking' => __( 'Repair help', 'fettlebox-core' ), 'compare' => __( 'Compare', 'fettlebox-core' ), 'blog' => __( 'Guides', 'fettlebox-core' ) ) as $k => $label ) {
			wp_update_nav_menu_item(
				$primary,
				0,
				array(
					'menu-item-title'     => $label,
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $pages[ $k ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}
	}

	list( $fshop, $new ) = $make( 'Fettlebox footer shop' );
	if ( $fshop && $new ) {
		foreach ( array_slice( $cat_ids, 0, 6, true ) as $tid ) {
			if ( $tid ) {
				wp_update_nav_menu_item(
					$fshop,
					0,
					array(
						'menu-item-object'    => 'product_cat',
						'menu-item-object-id' => $tid,
						'menu-item-type'      => 'taxonomy',
						'menu-item-status'    => 'publish',
					)
				);
			}
		}
	}

	list( $fhelp, $new ) = $make( 'Fettlebox footer help' );
	if ( $fhelp && $new ) {
		foreach ( array( 'track', 'guarantee', 'pricing', 'reviews', 'booking' ) as $k ) {
			wp_update_nav_menu_item(
				$fhelp,
				0,
				array(
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $pages[ $k ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}
		$acc = wc_get_page_id( 'myaccount' );
		if ( $acc > 0 ) {
			wp_update_nav_menu_item(
				$fhelp,
				0,
				array(
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $acc,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}
	}

	$locations['primary']     = $primary;
	$locations['footer-shop'] = $fshop;
	$locations['footer-help'] = $fhelp;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Flat-rate and free shipping in a "Domestic" zone (or the rest-of-world zone).
 */
function fettlebox_core_setup_shipping() {
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return;
	}
	$zone = null;
	foreach ( WC_Shipping_Zones::get_zones() as $z ) {
		if ( 'Fettlebox domestic' === $z['zone_name'] ) {
			$zone = new WC_Shipping_Zone( $z['id'] );
		}
	}
	if ( ! $zone ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'Fettlebox domestic' );
		$zone->set_zone_order( 0 );
		$country = WC()->countries ? WC()->countries->get_base_country() : 'US';
		$zone->add_location( $country ? $country : 'US', 'country' );
		$zone->save();
	}
	$have = array();
	foreach ( $zone->get_shipping_methods() as $m ) {
		$have[] = $m->id;
	}
	$threshold = function_exists( 'fettlebox_core_free_ship_threshold' ) ? fettlebox_core_free_ship_threshold() : 49;
	if ( ! in_array( 'flat_rate', $have, true ) ) {
		$iid = $zone->add_shipping_method( 'flat_rate' );
		update_option(
			'woocommerce_flat_rate_' . $iid . '_settings',
			array(
				'title'      => __( 'Standard (2–4 days)', 'fettlebox-core' ),
				'tax_status' => 'taxable',
				'cost'       => '5.95',
			)
		);
	}
	if ( ! in_array( 'free_shipping', $have, true ) ) {
		$iid = $zone->add_shipping_method( 'free_shipping' );
		update_option(
			'woocommerce_free_shipping_' . $iid . '_settings',
			array(
				'title'      => __( 'Free standard shipping', 'fettlebox-core' ),
				'requires'   => 'min_amount',
				'min_amount' => (string) $threshold,
			)
		);
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
}

/**
 * Free-shipping threshold (the theme's Customizer value when available).
 *
 * @return float
 */
function fettlebox_core_free_ship_threshold() {
	$v = get_theme_mod( 'fettlebox_free_ship', 49 );
	return (float) apply_filters( 'fettlebox_free_ship_threshold', $v );
}

/* -------------------------------------------------------------------------
 * Demo images (bundled in assets/demo, original artwork).
 * ---------------------------------------------------------------------- */

/**
 * Import one bundled demo image into the media library (once) and return its ID.
 *
 * Imported files are remembered in the `fettlebox_core_demo_media` option, so
 * running setup again reuses them instead of duplicating.
 *
 * @param string $rel    Path inside assets/demo, e.g. products/fb-1001.jpg.
 * @param int    $parent Post the attachment belongs to.
 * @param string $alt    Alt text.
 * @return int Attachment ID or 0.
 */
function fettlebox_core_demo_media( $rel, $parent = 0, $alt = '' ) {
	$map = get_option( 'fettlebox_core_demo_media', array() );
	if ( ! is_array( $map ) ) {
		$map = array();
	}
	if ( ! empty( $map[ $rel ] ) && 'attachment' === get_post_type( (int) $map[ $rel ] ) ) {
		return (int) $map[ $rel ];
	}
	$src = FETTLEBOX_CORE_DIR . 'assets/demo/' . $rel;
	if ( ! is_readable( $src ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	// media_handle_sideload() moves the file, so hand it a temporary copy.
	$tmp = wp_tempnam( basename( $rel ) );
	if ( ! $tmp || ! copy( $src, $tmp ) ) {
		return 0;
	}
	$file = array(
		'name'     => 'fettlebox-' . basename( $rel ),
		'tmp_name' => $tmp,
	);
	$id = media_handle_sideload( $file, $parent, $alt );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	update_post_meta( $id, '_fb_demo_image', $rel );
	$map[ $rel ] = (int) $id;
	update_option( 'fettlebox_core_demo_media', $map, false );
	return (int) $id;
}

/**
 * Attach demo images to products, categories, guide posts and the booking page.
 * Anything that already has an image is left alone.
 *
 * @param array $product_ids SKU => product ID.
 * @param array $cat_ids     Category slug => term ID.
 * @param array $pages       Page role => page ID.
 */
function fettlebox_core_demo_images( $product_ids, $cat_ids, $pages ) {
	foreach ( $product_ids as $sku => $pid ) {
		$product = wc_get_product( $pid );
		if ( ! $product || $product->get_image_id() ) {
			continue;
		}
		$slug = strtolower( $sku );
		$main = fettlebox_core_demo_media( 'products/' . $slug . '.jpg', $pid, $product->get_name() );
		if ( ! $main ) {
			continue;
		}
		$product->set_image_id( $main );
		/* translators: %s: product name */
		$spec = fettlebox_core_demo_media( 'products/' . $slug . '-spec.jpg', $pid, sprintf( __( '%s: spec sheet and install steps', 'fettlebox-core' ), $product->get_name() ) );
		if ( $spec && ! $product->get_gallery_image_ids() ) {
			$product->set_gallery_image_ids( array( $spec ) );
		}
		$product->save();
	}

	foreach ( $cat_ids as $slug => $tid ) {
		if ( ! $tid || get_term_meta( $tid, 'thumbnail_id', true ) ) {
			continue;
		}
		$term = get_term( $tid, 'product_cat' );
		/* translators: %s: appliance category */
		$att = fettlebox_core_demo_media( 'categories/' . $slug . '.jpg', 0, $term && ! is_wp_error( $term ) ? sprintf( __( '%s parts', 'fettlebox-core' ), $term->name ) : '' );
		if ( $att ) {
			update_term_meta( $tid, 'thumbnail_id', $att );
		}
	}

	foreach ( array( 'washer-wont-spin', 'find-your-model-number', 'oem-vs-compatible-parts' ) as $slug ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		if ( $post && ! has_post_thumbnail( $post ) ) {
			$att = fettlebox_core_demo_media( 'posts/' . $slug . '.jpg', $post->ID, get_the_title( $post ) );
			if ( $att ) {
				set_post_thumbnail( $post, $att );
			}
		}
	}

	if ( ! empty( $pages['booking'] ) && ! has_post_thumbnail( $pages['booking'] ) ) {
		$att = fettlebox_core_demo_media( 'pages/repair-call.jpg', $pages['booking'], __( 'A technician on a video call confirming a replacement drive belt fits the customer\'s washer', 'fettlebox-core' ) );
		if ( $att ) {
			set_post_thumbnail( $pages['booking'], $att );
		}
	}

	// Branded header image for WooCommerce emails (theme ships the PNG).
	if ( ! get_option( 'woocommerce_email_header_image' ) && 'fettlebox' === get_template() ) {
		$logo = get_template_directory() . '/assets/img/logo-email.png';
		if ( is_readable( $logo ) ) {
			update_option( 'woocommerce_email_header_image', get_template_directory_uri() . '/assets/img/logo-email.png' );
		}
	}
}
