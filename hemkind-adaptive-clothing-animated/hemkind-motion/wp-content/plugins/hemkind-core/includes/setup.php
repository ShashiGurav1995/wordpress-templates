<?php
/**
 * Tools → Hemkind setup: one-click starter content (idempotent — safe to run more than once).
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin page.
 */
function hemkind_core_setup_menu() {
	add_management_page( __( 'Hemkind setup', 'hemkind-core' ), __( 'Hemkind setup', 'hemkind-core' ), 'manage_woocommerce', 'hemkind-setup', 'hemkind_core_setup_page' );
}
add_action( 'admin_menu', 'hemkind_core_setup_menu' );

/**
 * Setup tasks.
 *
 * @return array key => label
 */
function hemkind_core_setup_tasks() {
	return array(
		'terms'    => __( 'Create “Shop by need” and “Adaptive feature” terms plus product categories', 'hemkind-core' ),
		'products' => __( 'Create 13 starter products with adaptive details (illustrated until you add photos)', 'hemkind-core' ),
		'pages'    => __( 'Create Home, Fit consultation, Pricing, Reviews, Compare, Track order and Accessibility pages; set the static home page', 'hemkind-core' ),
		'menus'    => __( 'Create and assign the Primary and Footer menus', 'hemkind-core' ),
		'classic'  => __( 'Switch Cart & Checkout to the classic shortcodes (enables the free-delivery bar and trust row)', 'hemkind-core' ),
		'emails'   => __( 'Apply Hemkind colours to WooCommerce emails', 'hemkind-core' ),
		'store'    => __( 'Launch settings: payments, US shipping (Standard/Express/free), WELCOME15 coupon, Privacy/Returns/Terms/Contact pages, starter reviews, store options', 'hemkind-core' ),
	);
}

/**
 * Render the page.
 */
function hemkind_core_setup_page() {
	$report = get_transient( 'hemkind_setup_report_' . get_current_user_id() );
	delete_transient( 'hemkind_setup_report_' . get_current_user_id() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Hemkind setup', 'hemkind-core' ); ?></h1>
		<p><?php esc_html_e( 'Build a working adaptive-clothing shop in one click. Existing pages, terms and products with the same names are left untouched.', 'hemkind-core' ); ?></p>
		<?php if ( $report ) : ?>
			<div class="notice notice-success"><ul style="list-style:disc;padding-left:20px">
				<?php foreach ( (array) $report as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul></div>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="hemkind_setup">
			<?php wp_nonce_field( 'hemkind_setup' ); ?>
			<fieldset>
				<legend class="screen-reader-text"><?php esc_html_e( 'Tasks', 'hemkind-core' ); ?></legend>
				<?php foreach ( hemkind_core_setup_tasks() as $key => $label ) : ?>
					<p><label><input type="checkbox" name="tasks[]" value="<?php echo esc_attr( $key ); ?>" checked> <?php echo esc_html( $label ); ?></label></p>
				<?php endforeach; ?>
			</fieldset>
			<?php submit_button( __( 'Run setup', 'hemkind-core' ) ); ?>
		</form>
		<hr>
		<h2><?php esc_html_e( 'Remove starter products', 'hemkind-core' ); ?></h2>
		<p><?php esc_html_e( 'Deletes only products created by this tool. Pages, menus and terms stay.', 'hemkind-core' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Delete all starter products permanently?', 'hemkind-core' ) ); ?>');">
			<input type="hidden" name="action" value="hemkind_remove_starter">
			<?php wp_nonce_field( 'hemkind_remove_starter' ); ?>
			<?php submit_button( __( 'Remove starter products', 'hemkind-core' ), 'delete' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Run selected tasks.
 */
function hemkind_core_run_setup() {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'hemkind_setup' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'hemkind-core' ) );
	}
	$tasks  = isset( $_POST['tasks'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['tasks'] ) ) : array();
	$report = array();

	if ( in_array( 'terms', $tasks, true ) || in_array( 'products', $tasks, true ) ) {
		$report[] = hemkind_core_setup_terms();
	}
	if ( in_array( 'products', $tasks, true ) ) {
		$report[] = hemkind_core_setup_products();
	}
	$pages = array();
	if ( in_array( 'pages', $tasks, true ) || in_array( 'menus', $tasks, true ) ) {
		$pages    = hemkind_core_setup_pages( in_array( 'pages', $tasks, true ) );
		$report[] = in_array( 'pages', $tasks, true ) ? __( 'Landing pages ready and home page set.', 'hemkind-core' ) : __( 'Found existing landing pages for menus.', 'hemkind-core' );
	}
	if ( in_array( 'menus', $tasks, true ) ) {
		$report[] = hemkind_core_setup_menus( $pages );
	}
	if ( in_array( 'classic', $tasks, true ) ) {
		$report[] = hemkind_core_setup_classic_checkout();
	}
	if ( in_array( 'emails', $tasks, true ) ) {
		update_option( 'woocommerce_email_base_color', '#13303A' );
		update_option( 'woocommerce_email_background_color', '#FBF7F0' );
		update_option( 'woocommerce_email_body_background_color', '#FFFFFF' );
		update_option( 'woocommerce_email_text_color', '#13303A' );
		$report[] = __( 'Email colours updated (WooCommerce → Settings → Emails).', 'hemkind-core' );
	}
	if ( in_array( 'store', $tasks, true ) ) {
		$report = array_merge( $report, hemkind_core_setup_store() );
	}

	$tagline = get_option( 'blogdescription' );
	if ( ! $tagline || 'Just another WordPress site' === $tagline ) {
		update_option( 'blogdescription', __( 'Adaptive clothing & accessories that open the way you do', 'hemkind-core' ) );
	}
	flush_rewrite_rules();

	set_transient( 'hemkind_setup_report_' . get_current_user_id(), array_filter( $report ), 5 * MINUTE_IN_SECONDS );
	wp_safe_redirect( admin_url( 'tools.php?page=hemkind-setup' ) );
	exit;
}
add_action( 'admin_post_hemkind_setup', 'hemkind_core_run_setup' );

/**
 * Create taxonomy terms.
 *
 * @return string
 */
function hemkind_core_setup_terms() {
	$created = 0;
	foreach ( hemkind_core_vocabulary() as $taxonomy => $terms ) {
		foreach ( $terms as $slug => $data ) {
			if ( term_exists( $slug, $taxonomy ) ) {
				continue;
			}
			$result = wp_insert_term(
				$data[0],
				$taxonomy,
				array(
					'slug'        => $slug,
					'description' => $data[1],
				)
			);
			if ( ! is_wp_error( $result ) ) {
				++$created;
			}
		}
	}
	/* translators: %d: count */
	return sprintf( __( '%d terms and categories created.', 'hemkind-core' ), $created );
}

/**
 * Starter catalogue.
 *
 * @return array
 */
function hemkind_core_starter_products() {
	return array(
		array(
			'key'      => 'magnet-oxford',
			'name'     => __( 'Easy Magnet Oxford Shirt', 'hemkind-core' ),
			'cat'      => 'tops',
			'price'    => '58',
			'needs'    => array( 'limited-dexterity', 'dressing-assistance' ),
			'features' => array( 'magnetic-closures', 'one-handed' ),
			'badge'    => __( 'Best seller', 'hemkind-core' ),
			'ease'     => 5,
			'one_hand' => true,
			'featured' => true,
			'closure'  => __( 'Hidden magnets behind every button (7 pairs) and on the cuffs', 'hemkind-core' ),
			'sensory'  => __( 'Printed neck label, soft brushed oxford cotton', 'hemkind-core' ),
			'care'     => __( 'Machine wash 30°C. Close the placket before washing.', 'hemkind-core' ),
			'steps'    => "Slip on like a jacket — the cuffs are already open.\nBring the two front edges together; the magnets line themselves up.\nRun a hand down the placket to close every magnet.",
			'short'    => __( 'A classic button-front shirt where the buttons are just for show: hidden magnets close it in seconds, one-handed.', 'hemkind-core' ),
		),
		array(
			'key'      => 'cloud-tee',
			'name'     => __( 'Tagless Cloud Tee', 'hemkind-core' ),
			'cat'      => 'tops',
			'price'    => '32',
			'needs'    => array( 'sensory-friendly' ),
			'features' => array( 'tagless', 'pull-on' ),
			'ease'     => 4,
			'closure'  => __( 'None — wide, stretchy neckline', 'hemkind-core' ),
			'sensory'  => __( 'No labels, flat-lock seams on the outside, brushed modal blend', 'hemkind-core' ),
			'care'     => __( 'Machine wash 30°C, tumble dry low.', 'hemkind-core' ),
			'short'    => __( 'An everyday tee with every seam on the outside and no label at all — made for sensitive skin.', 'hemkind-core' ),
		),
		array(
			'key'      => 'recovery-top',
			'name'     => __( 'Open-Shoulder Recovery Top', 'hemkind-core' ),
			'cat'      => 'tops',
			'price'    => '49',
			'needs'    => array( 'recovery', 'medical-devices' ),
			'features' => array( 'easy-access', 'magnetic-closures' ),
			'badge'    => __( 'Post-surgery', 'hemkind-core' ),
			'ease'     => 4,
			'closure'  => __( 'Magnetic openings along both shoulders and upper sleeves', 'hemkind-core' ),
			'sensory'  => __( 'Soft jersey, no seams over the shoulder joint', 'hemkind-core' ),
			'care'     => __( 'Machine wash 40°C.', 'hemkind-core' ),
			'steps'    => "Open the shoulder on the affected side fully.\nPut the unaffected arm in first, then lay the open side over the shoulder.\nClose the magnets from the neck outwards.",
			'short'    => __( 'Opens across the shoulder for slings, drains, ports and dressings — no lifting arms overhead.', 'hemkind-core' ),
		),
		array(
			'key'      => 'seated-chino',
			'name'     => __( 'Seated-Rise Chino', 'hemkind-core' ),
			'cat'      => 'bottoms',
			'price'    => '64',
			'needs'    => array( 'seated-wear' ),
			'features' => array( 'seated-cut', 'side-zip' ),
			'badge'    => __( 'Seated fit', 'hemkind-core' ),
			'ease'     => 4,
			'seated'   => true,
			'featured' => true,
			'closure'  => __( 'Elastic-back waist, magnetic fly, zips along both outer seams', 'hemkind-core' ),
			'sensory'  => __( 'No back pockets or rivets to press on skin', 'hemkind-core' ),
			'care'     => __( 'Machine wash 30°C.', 'hemkind-core' ),
			'steps'    => "Unzip both side seams fully.\nFeed one leg at a time while seated.\nZip up from the ankle; the longer back rise stays put when sitting.",
			'short'    => __( 'Smart chinos cut for sitting: higher at the back, lower at the front, nothing to press on skin.', 'hemkind-core' ),
		),
		array(
			'key'      => 'side-zip-jogger',
			'name'     => __( 'Side-Zip Jogger', 'hemkind-core' ),
			'cat'      => 'bottoms',
			'price'    => '54',
			'needs'    => array( 'seated-wear', 'recovery', 'medical-devices' ),
			'features' => array( 'side-zip', 'pull-on' ),
			'ease'     => 5,
			'seated'   => true,
			'closure'  => __( 'Full-length two-way zips on both legs with large pull loops', 'hemkind-core' ),
			'sensory'  => __( 'Brushed fleece-back jersey, printed label', 'hemkind-core' ),
			'care'     => __( 'Machine wash 30°C. Close zips before washing.', 'hemkind-core' ),
			'short'    => __( 'Joggers that open completely down each leg — perfect over casts, braces and prosthetics.', 'hemkind-core' ),
		),
		array(
			'key'      => 'wrap-dress',
			'name'     => __( 'Open-Back Wrap Dress', 'hemkind-core' ),
			'cat'      => 'dresses-wraps',
			'price'    => '72',
			'needs'    => array( 'dressing-assistance', 'seated-wear' ),
			'features' => array( 'open-back', 'hook-and-loop' ),
			'badge'    => __( 'New', 'hemkind-core' ),
			'ease'     => 5,
			'seated'   => true,
			'featured' => true,
			'closure'  => __( 'Overlapping open back with soft hook-and-loop tabs at the neck', 'hemkind-core' ),
			'sensory'  => __( 'Smooth viscose crepe, flat seams', 'hemkind-core' ),
			'care'     => __( 'Gentle wash 30°C. Close tabs before washing.', 'hemkind-core' ),
			'steps'    => "Slide arms into the sleeves from the front.\nA carer wraps the two back panels across.\nPress the neck tabs to close — no need to stand up.",
			'short'    => __( 'A flattering wrap dress that goes on from the front and fastens at the back — ideal for assisted dressing.', 'hemkind-core' ),
		),
		array(
			'key'      => 'wrap-cardigan',
			'name'     => __( 'Soft Magnetic Cardigan', 'hemkind-core' ),
			'cat'      => 'outerwear',
			'price'    => '68',
			'needs'    => array( 'limited-dexterity', 'sensory-friendly' ),
			'features' => array( 'magnetic-closures', 'tagless' ),
			'ease'     => 5,
			'one_hand' => true,
			'closure'  => __( 'Four hidden magnets down the front', 'hemkind-core' ),
			'sensory'  => __( 'Non-itch cotton-cashmere blend, no labels', 'hemkind-core' ),
			'care'     => __( 'Hand or wool-cycle wash, dry flat.', 'hemkind-core' ),
			'short'    => __( 'A cosy cardigan that closes itself — and never itches.', 'hemkind-core' ),
		),
		array(
			'key'      => 'zip-trainer',
			'name'     => __( 'Zip-Around Trainer', 'hemkind-core' ),
			'cat'      => 'footwear',
			'price'    => '89',
			'needs'    => array( 'limited-dexterity', 'medical-devices' ),
			'features' => array( 'side-zip', 'one-handed', 'hook-and-loop' ),
			'badge'    => __( 'Wide opening', 'hemkind-core' ),
			'ease'     => 5,
			'one_hand' => true,
			'featured' => true,
			'closure'  => __( 'Zip runs around the heel so the whole upper opens; hook-and-loop strap', 'hemkind-core' ),
			'sensory'  => __( 'Padded, seam-free lining', 'hemkind-core' ),
			'care'     => __( 'Wipe clean. Removable insole.', 'hemkind-core' ),
			'steps'    => "Unzip around the heel — the top folds open.\nStep in flat (works with AFOs and orthotics).\nZip closed and press the strap.",
			'short'    => __( 'A trainer that opens like a clamshell for AFOs, orthotics and swollen feet.', 'hemkind-core' ),
		),
		array(
			'key'      => 'rain-cape',
			'name'     => __( 'Wheelchair Rain Cape', 'hemkind-core' ),
			'cat'      => 'outerwear',
			'price'    => '96',
			'needs'    => array( 'seated-wear' ),
			'features' => array( 'seated-cut', 'hook-and-loop' ),
			'ease'     => 4,
			'seated'   => true,
			'closure'  => __( 'Hook-and-loop at the neck and sides', 'hemkind-core' ),
			'sensory'  => __( 'Quiet, soft-touch waterproof fabric', 'hemkind-core' ),
			'care'     => __( 'Wipe clean or wash 30°C.', 'hemkind-core' ),
			'short'    => __( 'A waterproof cape that covers you and your lap without catching in the wheels.', 'hemkind-core' ),
		),
		array(
			'key'      => 'rain-jacket',
			'name'     => __( 'Magnet-Front Rain Jacket', 'hemkind-core' ),
			'cat'      => 'outerwear',
			'price'    => '118',
			'needs'    => array( 'limited-dexterity' ),
			'features' => array( 'magnetic-closures', 'one-handed' ),
			'ease'     => 4,
			'one_hand' => true,
			'closure'  => __( 'Self-aligning magnetic zip start plus magnetic storm flap', 'hemkind-core' ),
			'care'     => __( 'Machine wash 30°C, do not tumble dry.', 'hemkind-core' ),
			'short'    => __( 'A lightweight waterproof with a zip that starts itself — no fiddly pin to line up.', 'hemkind-core' ),
		),
		array(
			'key'      => 'side-bag',
			'name'     => __( 'Wheelchair Side Bag', 'hemkind-core' ),
			'cat'      => 'accessories',
			'price'    => '46',
			'needs'    => array( 'seated-wear' ),
			'features' => array( 'hook-and-loop', 'magnetic-closures' ),
			'ease'     => 5,
			'featured' => true,
			'closure'  => __( 'Magnetic flap; hook-and-loop straps fit most armrests', 'hemkind-core' ),
			'care'     => __( 'Wipe clean.', 'hemkind-core' ),
			'short'    => __( 'Keeps phone, keys and meds within reach on the armrest.', 'hemkind-core' ),
		),
		array(
			'key'      => 'button-hook',
			'name'     => __( 'Button Hook & Zip Pull', 'hemkind-core' ),
			'cat'      => 'accessories',
			'price'    => '14',
			'needs'    => array( 'limited-dexterity' ),
			'features' => array( 'one-handed' ),
			'ease'     => 4,
			'one_hand' => true,
			'closure'  => __( 'Wire button hook on one end, zip hook on the other', 'hemkind-core' ),
			'care'     => __( 'Wipe clean.', 'hemkind-core' ),
			'short'    => __( 'A chunky, easy-grip dressing aid for buttons and small zips.', 'hemkind-core' ),
		),
		array(
			'key'      => 'elastic-laces',
			'name'     => __( 'No-Tie Elastic Laces', 'hemkind-core' ),
			'cat'      => 'accessories',
			'price'    => '12',
			'needs'    => array( 'limited-dexterity', 'sensory-friendly' ),
			'features' => array( 'pull-on', 'one-handed' ),
			'ease'     => 5,
			'one_hand' => true,
			'closure'  => __( 'Lock-in elastic laces — fit once, then slip on forever', 'hemkind-core' ),
			'care'     => __( 'Machine washable.', 'hemkind-core' ),
			'short'    => __( 'Turn any lace-up into a slip-on. Two pairs per pack.', 'hemkind-core' ),
		),
	);
}

/**
 * Create starter products.
 *
 * @return string
 */
function hemkind_core_setup_products() {
	$created = 0;
	foreach ( hemkind_core_starter_products() as $def ) {
		$existing = get_posts(
			array(
				'post_type'   => 'product',
				'post_status' => 'any',
				'numberposts' => 1,
				'fields'      => 'ids',
				'meta_key'    => '_hk_starter_key', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'  => $def['key'], // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		if ( $existing ) {
			continue;
		}

		$product = new WC_Product_Simple();
		$product->set_name( $def['name'] );
		$product->set_status( 'publish' );
		$product->set_catalog_visibility( 'visible' );
		$product->set_regular_price( $def['price'] );
		$product->set_short_description( $def['short'] );
		$product->set_description(
			$def['short'] . "\n\n" .
			__( 'Designed with disabled wearers, carers and occupational therapists, then tested seated and standing. See the “Adaptive design” tab for closure details and step-by-step dressing tips.', 'hemkind-core' )
		);
		$product->set_featured( ! empty( $def['featured'] ) );
		$product->set_reviews_allowed( true );
		$product->set_stock_status( 'instock' );
		try {
			$product->set_sku( 'HK-' . strtoupper( $def['key'] ) );
		} catch ( Exception $e ) {
			// SKU already used — leave empty.
			unset( $e );
		}
		$cat = get_term_by( 'slug', $def['cat'], 'product_cat' );
		if ( $cat ) {
			$product->set_category_ids( array( (int) $cat->term_id ) );
		}

		$meta = array(
			'_hk_starter_key'  => $def['key'],
			'_hk_badge'        => isset( $def['badge'] ) ? $def['badge'] : '',
			'_hk_ease'         => (string) $def['ease'],
			'_hk_seated'       => ! empty( $def['seated'] ) ? 'yes' : 'no',
			'_hk_one_hand'     => ! empty( $def['one_hand'] ) ? 'yes' : 'no',
			'_hk_ot_reviewed'  => 'no',
			'_hk_closure_note' => isset( $def['closure'] ) ? $def['closure'] : '',
			'_hk_sensory'      => isset( $def['sensory'] ) ? $def['sensory'] : '',
			'_hk_care'         => isset( $def['care'] ) ? $def['care'] : '',
			'_hk_dressing_tip' => isset( $def['steps'] ) ? $def['steps'] : '',
		);
		foreach ( $meta as $key => $value ) {
			$product->update_meta_data( $key, $value );
		}
		$id = $product->save();
		if ( $id ) {
			wp_set_object_terms( $id, $def['needs'], 'hk_need' );
			wp_set_object_terms( $id, $def['features'], 'hk_feature' );
			++$created;
		}
	}
	/* translators: %d: count */
	return sprintf( __( '%d starter products created.', 'hemkind-core' ), $created );
}

/**
 * Create (or find) landing pages.
 *
 * @param bool $create Whether to create missing pages and set the home page.
 * @return array key => page ID
 */
function hemkind_core_setup_pages( $create = true ) {
	$defs = array(
		'home'          => array( __( 'Home', 'hemkind-core' ), 'home', '' ),
		'booking'       => array( __( 'Book a free fit consultation', 'hemkind-core' ), 'fit-consultation', 'page-templates/template-booking.php' ),
		'pricing'       => array( __( 'Pricing, shipping & returns', 'hemkind-core' ), 'pricing', 'page-templates/template-pricing.php' ),
		'reviews'       => array( __( 'Adaptive clothing reviews', 'hemkind-core' ), 'reviews', 'page-templates/template-reviews.php' ),
		'compare'       => array( __( 'Compare adaptive clothing', 'hemkind-core' ), 'compare', 'page-templates/template-compare.php' ),
		'track'         => array( __( 'Track your order', 'hemkind-core' ), 'track-order', 'page-templates/template-track-order.php' ),
		'accessibility' => array( __( 'Accessibility statement', 'hemkind-core' ), 'accessibility', '' ),
	);
	$content = array(
		'accessibility' => '<!-- wp:paragraph --><p>' . esc_html__( 'We want everyone to be able to shop with us. This site aims to meet WCAG 2.2 level AA: it supports keyboard navigation, screen readers, larger text, high contrast and reduced motion (use the accessibility button in the header).', 'hemkind-core' ) . '</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>' . esc_html__( 'If anything is hard to use, please tell us by email or phone and we will help you complete your order and fix the problem.', 'hemkind-core' ) . '</p><!-- /wp:paragraph -->',
	);
	$ids = array();
	foreach ( $defs as $key => $def ) {
		$page = get_page_by_path( $def[1] );
		if ( $page ) {
			$ids[ $key ] = $page->ID;
			continue;
		}
		if ( ! $create ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $def[0],
				'post_name'    => $def[1],
				'post_content' => isset( $content[ $key ] ) ? $content[ $key ] : '',
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			if ( $def[2] ) {
				update_post_meta( $id, '_wp_page_template', $def[2] );
			}
			$ids[ $key ] = $id;
		}
	}
	if ( $create && ! empty( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}
	return $ids;
}

/**
 * Create menus.
 *
 * @param array $pages Landing page IDs.
 * @return string
 */
function hemkind_core_setup_menus( $pages ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );

	// Primary.
	$primary = wp_get_nav_menu_object( 'Hemkind primary' );
	if ( ! $primary ) {
		$menu_id = wp_create_nav_menu( 'Hemkind primary' );
		if ( ! is_wp_error( $menu_id ) ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => __( 'Shop all', 'hemkind-core' ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => wc_get_page_id( 'shop' ),
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
			$parent = wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => __( 'Shop by need', 'hemkind-core' ),
					'menu-item-url'    => home_url( '/#needs' ),
					'menu-item-type'   => 'custom',
					'menu-item-status' => 'publish',
				)
			);
			$needs = get_terms( array( 'taxonomy' => 'hk_need', 'hide_empty' => false ) );
			if ( $needs && ! is_wp_error( $needs ) && ! is_wp_error( $parent ) ) {
				foreach ( $needs as $term ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'     => $term->name,
							'menu-item-object'    => 'hk_need',
							'menu-item-object-id' => $term->term_id,
							'menu-item-type'      => 'taxonomy',
							'menu-item-parent-id' => $parent,
							'menu-item-status'    => 'publish',
						)
					);
				}
			}
			foreach ( array( 'booking' => __( 'Free fit call', 'hemkind-core' ), 'compare' => __( 'Compare', 'hemkind-core' ), 'reviews' => __( 'Reviews', 'hemkind-core' ), 'pricing' => __( 'Pricing', 'hemkind-core' ) ) as $key => $title ) {
				if ( empty( $pages[ $key ] ) ) {
					continue;
				}
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $title,
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $pages[ $key ],
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
					)
				);
			}
			$locations['primary'] = $menu_id;
		}
	} else {
		$locations['primary'] = $primary->term_id;
	}

	// Footer help.
	$footer = wp_get_nav_menu_object( 'Hemkind help' );
	if ( ! $footer ) {
		$menu_id = wp_create_nav_menu( 'Hemkind help' );
		if ( ! is_wp_error( $menu_id ) ) {
			foreach ( array( 'track', 'booking', 'pricing', 'compare', 'accessibility' ) as $key ) {
				if ( empty( $pages[ $key ] ) ) {
					continue;
				}
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $pages[ $key ],
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
					)
				);
			}
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-object'    => 'page',
					'menu-item-object-id' => wc_get_page_id( 'myaccount' ),
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
			$locations['footer'] = $menu_id;
		}
	} else {
		$locations['footer'] = $footer->term_id;
	}

	set_theme_mod( 'nav_menu_locations', $locations );
	return __( 'Primary and footer menus assigned.', 'hemkind-core' );
}

/**
 * Swap block cart/checkout for classic shortcodes so theme hooks run.
 *
 * @return string
 */
function hemkind_core_setup_classic_checkout() {
	$changed = 0;
	foreach ( array( 'cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]' ) as $page => $shortcode ) {
		$id = wc_get_page_id( $page );
		if ( $id <= 0 ) {
			continue;
		}
		$content = (string) get_post_field( 'post_content', $id );
		if ( false === strpos( $content, '<!-- wp:woocommerce/' . $page ) && false !== strpos( $content, $shortcode ) ) {
			continue;
		}
		wp_update_post(
			array(
				'ID'           => $id,
				'post_content' => '<!-- wp:shortcode -->' . $shortcode . '<!-- /wp:shortcode -->',
			)
		);
		++$changed;
	}
	/* translators: %d: count */
	return sprintf( __( '%d of Cart/Checkout switched to classic shortcodes.', 'hemkind-core' ), $changed );
}

/**
 * Delete starter products.
 */
function hemkind_core_remove_starter() {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'hemkind_remove_starter' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'hemkind-core' ) );
	}
	$ids = get_posts(
		array(
			'post_type'   => 'product',
			'post_status' => 'any',
			'numberposts' => -1,
			'fields'      => 'ids',
			'meta_key'    => '_hk_starter_key', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	foreach ( $ids as $id ) {
		$product = wc_get_product( $id );
		if ( $product ) {
			$product->delete( true );
		}
	}
	/* translators: %d: count */
	set_transient( 'hemkind_setup_report_' . get_current_user_id(), array( sprintf( __( '%d starter products deleted.', 'hemkind-core' ), count( $ids ) ) ), 5 * MINUTE_IN_SECONDS );
	wp_safe_redirect( admin_url( 'tools.php?page=hemkind-setup' ) );
	exit;
}
add_action( 'admin_post_hemkind_remove_starter', 'hemkind_core_remove_starter' );
