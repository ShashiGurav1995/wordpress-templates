<?php
/**
 * One-click demo setup: families, members, listings, pro services, deals, reviews, pages, posts and menus.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_submenu_page( 'boomyard', __( 'Demo setup', 'boomyard-core' ), __( 'Demo setup', 'boomyard-core' ), 'manage_options', 'boomyard-setup', 'boomyard_setup_page' );
	},
	20
);

/**
 * Setup screen.
 */
function boomyard_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$done = get_option( 'boomyard_demo_done' );
	$pass = get_option( 'boomyard_demo_password' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Boomyard demo setup', 'boomyard-core' ); ?></h1>
		<?php if ( isset( $_GET['ran'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Demo content is ready.', 'boomyard-core' ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'View the site', 'boomyard-core' ); ?></a></p></div>
		<?php endif; ?>
		<?php if ( isset( $_GET['removed'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Sample content removed.', 'boomyard-core' ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Creates equipment categories, service types, demo members, 16 listings with photos, 6 pro services, rental and service bookings, messages, sample reviews, all marketplace pages, 3 journal posts and the menus. Safe to run more than once: existing items are left alone.', 'boomyard-core' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="boomyard_setup">
			<?php wp_nonce_field( 'boomyard_setup' ); ?>
			<p><label><input type="checkbox" name="with_reviews" value="1" checked> <?php esc_html_e( 'Add sample deals and reviews (for previewing only)', 'boomyard-core' ); ?></label></p>
			<?php submit_button( $done ? __( 'Run setup again', 'boomyard-core' ) : __( 'Run setup', 'boomyard-core' ), 'primary', 'submit', false ); ?>
		</form>
		<?php if ( $done && $pass ) : ?>
			<h2><?php esc_html_e( 'Demo member accounts', 'boomyard-core' ); ?></h2>
			<p><?php esc_html_e( 'Sign in on the front end as any demo member to try the renter, owner and operator flows. Demo members never receive email.', 'boomyard-core' ); ?></p>
			<table class="widefat striped" style="max-width:720px"><thead><tr><th><?php esc_html_e( 'Member', 'boomyard-core' ); ?></th><th><?php esc_html_e( 'Role', 'boomyard-core' ); ?></th><th><?php esc_html_e( 'Email', 'boomyard-core' ); ?></th></tr></thead><tbody>
			<?php foreach ( get_users( array( 'meta_key' => '_by_demo', 'meta_value' => 1 ) ) as $u ) : // phpcs:ignore WordPress.DB.SlowDBQuery ?>
				<tr><td><?php echo esc_html( boomyard_member_name( $u->ID ) ); ?></td><td><?php echo esc_html( boomyard_member_kind( $u->ID ) ); ?></td><td><code><?php echo esc_html( $u->user_email ); ?></code></td></tr>
			<?php endforeach; ?>
			</tbody></table>
			<p><?php esc_html_e( 'Password for every demo account:', 'boomyard-core' ); ?> <code><?php echo esc_html( $pass ); ?></code></p>
		<?php endif; ?>
		<hr>
		<h2><?php esc_html_e( 'Before launch', 'boomyard-core' ); ?></h2>
		<p><?php esc_html_e( 'Sample reviews exist only to preview the design. Publishing invented reviews misleads customers and is illegal in many countries. Remove them, and the demo members, deals and listings, before you open the marketplace.', 'boomyard-core' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Delete all demo members, their listings, services, deals, messages and reviews?', 'boomyard-core' ) ); ?>')">
			<input type="hidden" name="action" value="boomyard_remove_demo">
			<?php wp_nonce_field( 'boomyard_remove_demo' ); ?>
			<?php submit_button( __( 'Remove demo members and sample reviews', 'boomyard-core' ), 'delete', 'submit', false ); ?>
		</form>
	</div>
	<?php
}

add_action(
	'admin_post_boomyard_setup',
	function () {
		check_admin_referer( 'boomyard_setup' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'boomyard-core' ) );
		}
		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 300 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions.Discouraged
		}
		boomyard_run_setup( ! empty( $_POST['with_reviews'] ) );
		wp_safe_redirect( admin_url( 'admin.php?page=boomyard-setup&ran=1' ) );
		exit;
	}
);

add_action(
	'admin_post_boomyard_remove_demo',
	function () {
		check_admin_referer( 'boomyard_remove_demo' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'boomyard-core' ) );
		}
		boomyard_remove_demo();
		wp_safe_redirect( admin_url( 'admin.php?page=boomyard-setup&removed=1' ) );
		exit;
	}
);

/**
 * Remove demo members and everything they own, plus sample reviews and messages.
 */
function boomyard_remove_demo() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/user.php';
	$users = get_users( array( 'meta_key' => '_by_demo', 'meta_value' => 1, 'fields' => 'ID' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	foreach ( $users as $uid ) {
		$uid = (int) $uid;
		foreach ( get_posts( array( 'post_type' => array( 'by_listing', 'by_service', 'by_deal' ), 'author' => $uid, 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) ) as $pid ) {
			wp_delete_post( $pid, true );
		}
		// phpcs:disable WordPress.DB.DirectDatabaseQuery
		$wpdb->delete( boomyard_table( 'reviews' ), array( 'reviewer_id' => $uid ) );
		$wpdb->delete( boomyard_table( 'reviews' ), array( 'reviewee_id' => $uid ) );
		$wpdb->delete( boomyard_table( 'messages' ), array( 'sender_id' => $uid ) );
		$wpdb->delete( boomyard_table( 'messages' ), array( 'recipient_id' => $uid ) );
		$wpdb->delete( boomyard_table( 'reports' ), array( 'reporter_id' => $uid ) );
		// phpcs:enable
		wp_delete_user( $uid );
	}
	foreach ( get_posts( array( 'post_type' => 'by_deal', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_by_demo', 'meta_value' => 1 ) ) as $pid ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		wp_delete_post( $pid, true );
	}
	delete_option( 'boomyard_demo_password' );
	delete_option( 'boomyard_demo_deals_done' );
	delete_transient( 'by_price_guide' );
}

/**
 * Import a bundled demo image once and return its attachment ID.
 *
 * @param string $file   File name in assets/demo.
 * @param string $title  Title and alt text.
 * @param int    $parent Parent post.
 * @return int
 */
function boomyard_demo_attachment( $file, $title = '', $parent = 0 ) {
	$map = (array) get_option( 'boomyard_demo_media', array() );
	if ( ! empty( $map[ $file ] ) && get_post( $map[ $file ] ) ) {
		if ( $parent && ! wp_get_post_parent_id( $map[ $file ] ) ) {
			wp_update_post( array( 'ID' => $map[ $file ], 'post_parent' => $parent ) );
		}
		return (int) $map[ $file ];
	}
	$path = BOOMYARD_CORE_DIR . 'assets/demo/' . $file;
	if ( ! is_readable( $path ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$upload = wp_upload_bits( $file, null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => $title ? $title : $file,
			'post_status'    => 'inherit',
		),
		$upload['file'],
		$parent
	);
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	$map[ $file ] = $id;
	update_option( 'boomyard_demo_media', $map );
	return (int) $id;
}

function boomyard_demo_categories() {
	return array(
		'excavators' => array( 'Excavators', 'Compact and full-size excavators for trenches, footings and drainage.', 0 ),
		'loaders'    => array( 'Loaders', 'Move aggregate, soil and pallets across the job site.', 0 ),
		'lifts'      => array( 'Access lifts', 'Scissor lifts and articulated platforms for elevated work.', 0 ),
		'handling'   => array( 'Material handling', 'Forklifts and telehandlers for yards and building sites.', 0 ),
		'compaction' => array( 'Compaction', 'Rollers and plates for paths, foundations and roadbeds.', 0 ),
		'haulage'    => array( 'Haulage', 'Trucks and trailers for bulk materials and equipment moves.', 0 ),
		'concrete'   => array( 'Concrete', 'Mixers and pumps for scheduled pours.', 0 ),
		'grading'    => array( 'Dozers', 'Tracked machines for clearing and finish grading.', 0 ),
	);
}

function boomyard_demo_skills() {
	return array(
		'operator'   => array( 'Operators', 'Book a local equipment operator.' ),
		'haulage'    => array( 'Transport', 'Arrange a move between the yard and your site.' ),
		'inspection' => array( 'Inspections', 'Request a condition report before handover.' ),
		'crew'       => array( 'Site crews', 'Schedule extra crew for busy days.' ),
		'compaction' => array( 'Compaction', 'Book a crew to prepare a base.' ),
		'training'   => array( 'Training', 'Arrange a session with a trainer.' ),
	);
}

function boomyard_demo_members() {
	return array(
		'mara' => array( 'Mara Ruiz', 'by_seller', 'Austin, TX', 'Creekside Plant', 'Earthmoving and grading', 'We rent compact machines and larger diggers from our east Austin yard.', 'verified', 2 ),
		'theo' => array( 'Theo Hill', 'by_seller', 'Denver, CO', 'Range Rental', 'Access and handling', 'We supply lifting and loading equipment to sites across the metro area.', 'verified', 1 ),
		'ines' => array( 'Ines Lee', 'by_seller', 'Portland, OR', 'Bridge Yard', 'Roadwork and concrete', 'Our fleet supports paving contractors, builders and landscapers.', 'verified', 3 ),
		'jun'  => array( 'Jun Park', 'by_pro', 'Austin, TX', 'Jun Site Services', 'Field support', 'Our team coordinates operators, inspections and site logistics.', 'verified', 2 ),
		'sam'  => array( 'Sam Rivers', 'by_buyer', 'Austin, TX', '', 'General contractor', 'I manage small commercial projects and site improvements.', '', 1 ),
	);
}

function boomyard_demo_listings() {
	// Image, title, category, day rate, yard, specification.
	return array(
		array( 'excavator-orange', 'Tracked excavator', 'excavators', 480, 'mara', 'Operating weight: 21 t' ),
		array( 'skid-steer-white', 'Compact skid steer', 'loaders', 195, 'theo', 'Rated capacity: 800 kg' ),
		array( 'boom-articulating', 'Articulating boom lift', 'lifts', 290, 'theo', 'Platform height: 16 m' ),
		array( 'mini-ex-yellow', 'Mini excavator', 'excavators', 210, 'mara', 'Operating weight: 3.5 t' ),
		array( 'roller-tandem', 'Tandem road roller', 'compaction', 260, 'ines', 'Drum width: 1.2 m' ),
		array( 'telehandler', 'Rough terrain telehandler', 'handling', 395, 'theo', 'Lift height: 12 m' ),
		array( 'dump-truck', 'Site dump truck', 'haulage', 430, 'ines', 'Payload: 15 t' ),
		array( 'dozer', 'Crawler dozer', 'grading', 510, 'mara', 'Blade width: 3.4 m' ),
		array( 'scissor-indoor', 'Electric scissor lift', 'lifts', 130, 'theo', 'Platform height: 8 m' ),
		array( 'plate-compactor', 'Vibrating plate compactor', 'compaction', 65, 'ines', 'Plate width: 450 mm' ),
		array( 'mixer-truck', 'Concrete mixer truck', 'concrete', 490, 'ines', 'Drum capacity: 8 cubic metres' ),
		array( 'wheel-loader', 'Wheel loader', 'loaders', 440, 'mara', 'Bucket volume: 3 cubic metres' ),
		array( 'forklift', 'Yard forklift', 'handling', 165, 'theo', 'Lift capacity: 2.5 t' ),
		array( 'backhoe', 'Backhoe loader', 'loaders', 310, 'mara', 'Dig depth: 4.2 m' ),
		array( 'concrete-pump', 'Truck mounted concrete pump', 'concrete', 620, 'ines', 'Reach: 32 m' ),
		array( 'lowboy', 'Lowboy equipment trailer', 'haulage', 215, 'ines', 'Payload: 25 t' ),
	);
}

function boomyard_demo_services() {
	$services = array();
	foreach ( boomyard_demo_skills() as $key => $skill ) {
		$services[ $key ] = array(
			'jun', 'by-svc-' . $key, $skill[0] . ' in Austin', $key, 'Austin metro', 0, 1, 0, $skill[1] . ' Include the site address, equipment and preferred dates with your request.',
			array(
				'basic'    => array( 'Site visit', 125, 1, 'Site walk and written scope' ),
				'standard' => array( 'One shift', 480, 1, 'Planning and one day on site' ),
				'premium'  => array( 'Three shifts', 1320, 3, 'Planning and three days on site' ),
			),
		);
	}
	return $services;
}

function boomyard_demo_completed() {
	return array(
		array( 'rental', 'excavator-orange', 'sam', 22, 1440, array( 5, 'The excavator was ready for pickup at seven. The bucket matched our trench plan.' ), array( 5, 'Sam returned the machine on time and sent photos at handover.' ) ),
		array( 'rental', 'mini-ex-yellow', 'sam', 15, 630, array( 5, 'The compact machine fit through the narrow access gate.' ), array( 5, 'Clear directions and an easy return.' ) ),
		array( 'service', 'inspection', 'sam', 11, 125, array( 5, 'The photos and report arrived the same afternoon.' ), array( 5, 'The machine and records were ready when we arrived.' ), 'basic' ),
	);
}


function boomyard_run_setup( $with_reviews = true ) {
	global $wpdb;
	boomyard_core_install_tables();
	boomyard_core_add_roles();
	boomyard_register_content_types();

	// Families and skills.
	$fam_ids = array();
	foreach ( boomyard_demo_categories() as $slug => $f ) {
		$exists = get_term_by( 'slug', $slug, 'by_category' );
		if ( $exists ) {
			$fam_ids[ $slug ] = $exists->term_id;
			continue;
		}
		$t = wp_insert_term( $f[0], 'by_category', array( 'slug' => $slug, 'description' => $f[1], 'parent' => $f[2] ? (int) ( $fam_ids[ $f[2] ] ?? 0 ) : 0 ) );
		if ( ! is_wp_error( $t ) ) {
			$fam_ids[ $slug ] = $t['term_id'];
		}
	}
	$skill_ids = array();
	foreach ( boomyard_demo_skills() as $slug => $s ) {
		$exists = get_term_by( 'slug', $slug, 'by_skill' );
		if ( $exists ) {
			$skill_ids[ $slug ] = $exists->term_id;
			continue;
		}
		$t = wp_insert_term( $s[0], 'by_skill', array( 'slug' => $slug, 'description' => $s[1] ) );
		if ( ! is_wp_error( $t ) ) {
			$skill_ids[ $slug ] = $t['term_id'];
		}
	}

	// Members.
	$pass = get_option( 'boomyard_demo_password' );
	if ( ! $pass ) {
		$pass = wp_generate_password( 14, false );
		update_option( 'boomyard_demo_password', $pass );
	}
	$users = array();
	foreach ( boomyard_demo_members() as $key => $m ) {
		$email = 'demo-' . $key . '@example.com';
		$u     = get_user_by( 'email', $email );
		if ( $u ) {
			$users[ $key ] = $u->ID;
			continue;
		}
		$id = wp_insert_user(
			array(
				'user_login'      => 'demo_' . $key,
				'user_email'      => $email,
				'user_pass'       => $pass,
				'display_name'    => $m[0],
				'first_name'      => strtok( $m[0], ' ' ),
				'role'            => $m[1],
				'user_registered' => 'kit' === $key ? gmdate( 'Y-m-d H:i:s' ) : gmdate( 'Y-m-d H:i:s', time() - wp_rand( 200, 900 ) * DAY_IN_SECONDS ),
			)
		);
		if ( is_wp_error( $id ) ) {
			continue;
		}
		$users[ $key ] = $id;
		update_user_meta( $id, '_by_demo', 1 );
		update_user_meta( $id, '_by_city', $m[2] );
		update_user_meta( $id, '_by_shop', $m[3] );
		update_user_meta( $id, '_by_tagline', $m[4] );
		update_user_meta( $id, '_by_bio', $m[5] );
		update_user_meta( $id, '_by_verified', $m[6] );
		if ( 'pending' === $m[6] ) {
			update_user_meta( $id, '_by_phone_private', '+1 512 555 0142' );
			update_user_meta( $id, '_by_verify_requested', gmdate( 'Y-m-d H:i:s', time() - DAY_IN_SECONDS ) );
		}
		if ( $m[7] ) {
			update_user_meta( $id, '_by_reply_hours', $m[7] );
		}
		update_user_meta( $id, '_by_notify', array( 'messages' => 0, 'deals' => 0 ) );
	}

	// Listings.
	$listing_ids = array();
	$i           = 0;
	foreach ( boomyard_demo_listings() as $row ) {
		list( $key, $title, $category, $price, $owner, $spec ) = $row;
		++$i;
		$found = get_posts( array( 'post_type' => 'by_listing', 'post_status' => 'any', 'meta_key' => '_by_demo_key', 'meta_value' => $key, 'fields' => 'ids', 'numberposts' => 1 ) );
		if ( $found ) {
			$listing_ids[ $key ] = $found[0];
			continue;
		}
		if ( empty( $users[ $owner ] ) || empty( $fam_ids[ $category ] ) ) {
			continue;
		}
		$yard = boomyard_demo_members()[ $owner ];
		$id = wp_insert_post(
			array(
				'post_type'    => 'by_listing',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => $spec . '. Available from ' . $yard[3] . ' in ' . $yard[2] . '. Message the yard about attachments, access requirements and transport before reserving your dates.',
				'post_author'  => $users[ $owner ],
				'post_date'    => wp_date( 'Y-m-d H:i:s', time() - $i * 8 * HOUR_IN_SECONDS ),
			)
		);
		if ( ! $id ) {
			continue;
		}
		$listing_ids[ $key ] = $id;
		$meta = array(
			'demo_key'     => $key,
			'year'         => 2025 - $i % 4,
			'hours'        => 210 * $i,
			'condition'    => $i % 2 ? 'excellent' : 'good',
			'price'        => $price,
			'week_rate'    => $price * 5,
			'month_rate'   => $price * 16,
			'city'         => $yard[2],
			'fulfil'       => 'both',
			'delivery_fee' => $price > 300 ? 180 : 75,
			'radius'       => 35,
			'quotes'       => 1,
			'instant'      => $i % 2,
			'viewing'      => 1,
			'operator'     => $price > 200 ? 1 : 0,
			'operator_day' => $price > 200 ? 360 : 0,
			'deposit'      => $price * 2,
			'specs'        => $spec,
			'flaws'        => 'Minor scuffs from normal yard use.',
			'views'        => 40 + ( $i * 37 ) % 260,
		);
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, '_by_' . $k, $v );
		}
		wp_set_object_terms( $id, array( (int) $fam_ids[ $category ] ), 'by_category' );
		$img = boomyard_demo_attachment( 'by-' . $key . '.jpg', $title, $id );
		if ( $img ) {
			set_post_thumbnail( $id, $img );
		}
	}

	// Services.
	$service_ids = array();
	foreach ( boomyard_demo_services() as $key => $s ) {
		$found = get_posts( array( 'post_type' => 'by_service', 'post_status' => 'any', 'meta_key' => '_by_demo_key', 'meta_value' => $key, 'fields' => 'ids', 'numberposts' => 1 ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( $found ) {
			$service_ids[ $key ] = $found[0];
			continue;
		}
		if ( empty( $users[ $s[0] ] ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'by_service',
				'post_status'  => 'publish',
				'post_title'   => $s[2],
				'post_content' => $s[8],
				'post_excerpt' => wp_trim_words( $s[8], 26, '…' ),
				'post_author'  => $users[ $s[0] ],
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$service_ids[ $key ] = $id;
		$pk                  = array();
		foreach ( $s[9] as $tier => $p ) {
			$pk[ $tier ] = array( 'name' => $p[0], 'price' => $p[1], 'days' => $p[2], 'includes' => $p[3] );
		}
		update_post_meta( $id, '_by_demo_key', $key );
		update_post_meta( $id, '_by_packages', $pk );
		update_post_meta( $id, '_by_from', min( wp_list_pluck( $pk, 'price' ) ) );
		update_post_meta( $id, '_by_area', $s[4] );
		update_post_meta( $id, '_by_dropoff', $s[5] );
		update_post_meta( $id, '_by_onsite', $s[6] );
		update_post_meta( $id, '_by_remote', $s[7] );
		wp_set_object_terms( $id, array( (int) $skill_ids[ $s[3] ] ), 'by_skill' );
		$img = boomyard_demo_attachment( $s[1] . '.jpg', $s[2], $id );
		if ( $img ) {
			set_post_thumbnail( $id, $img );
		}
	}

	// Sample deals, reviews and messages.
	if ( $with_reviews && ! get_option( 'boomyard_demo_deals_done' ) ) {
		boomyard_demo_deals( $users, $listing_ids, $service_ids );
		update_option( 'boomyard_demo_deals_done', 1 );
	}


	$page_ids = boomyard_demo_pages();
	boomyard_demo_posts();
	boomyard_demo_menus( $page_ids, $fam_ids );

	update_option( 'boomyard_test_payments', get_option( 'boomyard_test_payments', 1 ) );
	update_option( 'boomyard_demo_done', 1 );
	delete_transient( 'by_price_guide' );
	flush_rewrite_rules();
}

/**
 * Create a demo deal with history.
 *
 * @param array $a kind, item, buyer, seller, status, amount, days_ago, extra meta.
 * @return int
 */
function boomyard_demo_make_deal( $a ) {
	$item  = get_post( $a['item'] );
	$kinds = boomyard_deal_kinds();
	$when  = time() - $a['days'] * DAY_IN_SECONDS;
	$id    = wp_insert_post(
		array(
			'post_type'   => 'by_deal',
			'post_status' => 'publish',
			'post_title'  => $kinds[ $a['kind'] ] . ': ' . $item->post_title,
			'post_author' => $a['buyer'],
			'post_date'   => gmdate( 'Y-m-d H:i:s', $when ),
		)
	);
	$meta = array_merge(
		array(
			'kind'   => $a['kind'],
			'item'   => $a['item'],
			'buyer'  => $a['buyer'],
			'seller' => (int) $item->post_author,
			'amount' => $a['amount'],
			'total'  => $a['amount'],
			'status' => $a['status'],
			'fee'    => $a['amount'] > 0 ? boomyard_fee_for( $a['amount'], 'service' === $a['kind'] ? 'service' : 'rental' ) : 0,
			'demo'   => 1,
		),
		$a['meta'] ?? array()
	);
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, '_by_' . $k, $v );
	}
	$path = array( 'requested' );
	if ( in_array( $a['status'], array( 'accepted', 'paid', 'shipped', 'completed' ), true ) ) {
		$path[] = 'accepted';
	}
	if ( in_array( $a['status'], array( 'paid', 'shipped', 'completed' ), true ) && 'viewing' !== $a['kind'] ) {
		$path[] = 'paid';
	}
	if ( in_array( $a['status'], array( 'shipped', 'completed' ), true ) && 'viewing' !== $a['kind'] ) {
		$path[] = 'shipped';
	}
	if ( 'completed' === $a['status'] ) {
		$path[] = 'completed';
	}
	if ( 'countered' === $a['status'] ) {
		$path[] = 'countered';
	}
	$log = array();
	foreach ( $path as $n => $s ) {
		$log[] = array(
			't' => gmdate( 'Y-m-d H:i:s', $when + $n * 9 * HOUR_IN_SECONDS ),
			's' => $s,
			'a' => 'requested' === $s || 'completed' === $s || 'paid' === $s ? $a['buyer'] : (int) $item->post_author,
			'n' => '',
		);
	}
	update_post_meta( $id, '_by_log', $log );
	if ( 'shipped' === $a['status'] ) {
		update_post_meta( $id, '_by_shipped_at', gmdate( 'Y-m-d H:i:s', time() - HOUR_IN_SECONDS ) );
	}
	return $id;
}

/**
 * Insert a message with a set time.
 *
 * @param int    $from   Sender.
 * @param int    $to     Recipient.
 * @param int    $obj    Item.
 * @param string $body   Text.
 * @param int    $ago    Minutes ago.
 * @param bool   $read   Read.
 * @param string $kind   text|event.
 * @param int    $deal   Deal.
 */
function boomyard_demo_message( $from, $to, $obj, $body, $ago, $read = true, $kind = 'text', $deal = 0 ) {
	global $wpdb;
	$t = gmdate( 'Y-m-d H:i:s', time() - $ago * MINUTE_IN_SECONDS );
	$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		boomyard_table( 'messages' ),
		array(
			'thread'       => boomyard_thread_key( $obj, $from, $to ),
			'object_id'    => $obj,
			'deal_id'      => $deal,
			'sender_id'    => $from,
			'recipient_id' => $to,
			'body'         => $body,
			'kind'         => $kind,
			'created_at'   => $t,
			'read_at'      => $read ? $t : null,
		)
	);
}

/**
 * Sample rental and service bookings, reviews and message threads.
 *
 * @param array $u Users.
 * @param array $l Listings.
 * @param array $s Services.
 */
function boomyard_demo_deals( $u, $l, $s ) {
	global $wpdb;
	$sample = array();
	foreach ( boomyard_demo_completed() as $row ) {
		$item = 'service' === $row[0] ? ( $s[ $row[1] ] ?? 0 ) : ( $l[ $row[1] ] ?? 0 );
		if ( ! $item || empty( $u[ $row[2] ] ) ) {
			continue;
		}
		$extra = array();
		if ( 'service' === $row[0] ) {
			$extra = array( 'package' => $row[7], 'date' => gmdate( 'Y-m-d', time() - ( $row[3] - 2 ) * DAY_IN_SECONDS ) );
		} elseif ( 'rental' === $row[0] ) {
			$extra = array( 'start' => gmdate( 'Y-m-d', time() - ( $row[3] - 3 ) * DAY_IN_SECONDS ), 'end' => gmdate( 'Y-m-d', time() - ( $row[3] - 5 ) * DAY_IN_SECONDS ), 'days' => 3, 'fulfil' => 'pickup' );
		} else {
			$extra = array( 'fulfil' => 'ship' );
		}
		$deal   = boomyard_demo_make_deal(
			array(
				'kind'   => $row[0],
				'item'   => $item,
				'buyer'  => $u[ $row[2] ],
				'status' => 'completed',
				'amount' => $row[4],
				'days'   => $row[3],
				'meta'   => $extra,
			)
		);
		$seller = (int) get_post_field( 'post_author', $item );
		$when   = time() - ( $row[3] - 4 ) * DAY_IN_SECONDS;
		foreach ( array( array( $u[ $row[2] ], $seller, $row[5], 'service' === $row[0] ? 'pro' : 'seller' ), array( $seller, $u[ $row[2] ], $row[6], 'buyer' ) ) as $rv ) {
			$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				boomyard_table( 'reviews' ),
				array(
					'deal_id'     => $deal,
					'object_id'   => $item,
					'reviewer_id' => $rv[0],
					'reviewee_id' => $rv[1],
					'role'        => $rv[3],
					'rating'      => $rv[2][0],
					'body'        => $rv[2][1],
					'status'      => 'approved',
					'created_at'  => gmdate( 'Y-m-d H:i:s', $when ),
				)
			);
			$sample[] = (int) $wpdb->insert_id;
		}
		update_user_meta( $seller, '_by_sales', (int) get_user_meta( $seller, '_by_sales', true ) + 1 );
	}
	update_option( 'boomyard_demo_reviews', $sample );
	foreach ( $u as $uid ) {
		boomyard_recalc_rating( $uid );
	}

	if ( isset( $u['sam'], $u['mara'], $l['excavator-orange'] ) ) {
		boomyard_demo_message( $u['sam'], $u['mara'], $l['excavator-orange'], 'Is delivery available to south Austin next week?', 90 );
		boomyard_demo_message( $u['mara'], $u['sam'], $l['excavator-orange'], 'Yes, send the site postcode with the rental request so we can confirm the route.', 55, false );
	}
}

function boomyard_demo_pages() {
	$pages = (array) get_option( 'boomyard_pages', array() );
	$defs  = array(
		'home'      => array( __( 'Home', 'boomyard-core' ), '', '' ),
		'journal'   => array( __( 'Journal', 'boomyard-core' ), '', '' ),
		'account'   => array( boomyard_page_keys()['account'], '[boomyard_account]', 'page-templates/template-app.php' ),
		'dashboard' => array( boomyard_page_keys()['dashboard'], '[boomyard_dashboard]', 'page-templates/template-app.php' ),
		'sell'      => array( boomyard_page_keys()['sell'], '[boomyard_sell]', 'page-templates/template-app.php' ),
		'how'       => array( boomyard_page_keys()['how'], '<p>Compare day rates, check availability and request equipment directly from its owner. You can also book local crews or arrange a yard inspection.</p>', 'page-templates/template-how.php' ),
		'pricing'   => array( boomyard_page_keys()['pricing'], '<p>Compare current rates by machine type. See daily and weekly prices or estimate your monthly earnings as an owner.</p>', 'page-templates/template-pricing.php' ),
		'compare'   => array( boomyard_page_keys()['compare'], '<p>Compare up to four machines by rate, hours, condition, deposit and delivery options.</p>', 'page-templates/template-compare.php' ),
		'reviews'   => array( boomyard_page_keys()['reviews'], '<p>Renters, owners and operators can review each other after a completed booking.</p>', 'page-templates/template-reviews.php' ),
		'booking'   => array( boomyard_page_keys()['booking'], '<p>Choose a machine, select your dates and check pickup or delivery options. For longer projects, request a quote from the yard.</p>', 'page-templates/template-booking.php' ),
		'safety'    => array( boomyard_page_keys()['safety'], boomyard_demo_safety_content(), '' ),
	);
	$ids   = array();
	foreach ( $defs as $key => $d ) {
		if ( ! empty( $pages[ $key ] ) && get_post( $pages[ $key ] ) && 'trash' !== get_post_status( $pages[ $key ] ) ) {
			$ids[ $key ] = (int) $pages[ $key ];
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $d[0],
				'post_content' => $d[1],
				'post_name'    => array(
					'home'      => 'home',
					'journal'   => 'journal',
					'account'   => 'account',
					'dashboard' => 'dashboard',
					'sell'      => 'sell',
					'how'       => 'how-it-works',
					'pricing'   => 'fees-and-price-guide',
					'compare'   => 'compare-equipment',
					'reviews'   => 'reviews',
					'booking'   => 'book-equipment',
					'safety'    => 'trust-and-safety',
				)[ $key ],
			)
		);
		if ( $d[2] ) {
			update_post_meta( $id, '_wp_page_template', $d[2] );
		}
		$ids[ $key ] = $id;
	}
	update_option( 'boomyard_pages', $ids );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	update_option( 'page_for_posts', $ids['journal'] );
	return $ids;
}

/**
 * Trust and safety page content.
 *
 * @return string
 */
function boomyard_demo_safety_content() {
	return '<h2>Before you book</h2><p>Confirm site access, delivery arrangements and operator requirements with the owner. Check which damage cover applies to the rental and what the deposit covers.</p><h2>At handover</h2><p>Record the hour meter and photograph any existing damage together. Keep messages and handover details in the booking thread.</p><h2>On return</h2><p>Review the condition with the owner and record the final hours. Report any discrepancy through the dashboard before confirming the return.</p>';
}

function boomyard_demo_posts() {
	$posts = array(
		'crane' => array( 'Planning a site delivery', 'Send the yard a site contact, a delivery window and the exact entrance. Include gate measurements and any access restrictions. Confirm who will meet the driver and where the handover will take place.' ),
		'pump' => array( 'Comparing daily and weekly hire', 'A five-day booking can cost the same as a full week. Compare the quote for both periods and include delivery, operator time and protection. The refundable deposit is shown separately.' ),
		'scaffold' => array( 'What to record at handover', 'Keep a copy of the inspection notes, agreed attachments and return time. Photograph the hour meter and any existing marks with the owner before the rental begins.' ),
	);
	foreach ( $posts as $slug => $entry ) {
		$name = sanitize_title( $entry[0] );
		if ( get_page_by_path( $name, OBJECT, 'post' ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_title' => $entry[0], 'post_content' => $entry[1], 'post_status' => 'publish', 'post_name' => $name ) );
		if ( $id ) {
			set_post_thumbnail( $id, boomyard_demo_attachment( 'by-journal-' . $slug . '.jpg', $entry[0], $id ) );
		}
	}
}

function boomyard_demo_menus( $page_ids, $fam_ids ) {
	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	$make      = static function ( $name ) {
		$menu = wp_get_nav_menu_object( $name );
		if ( $menu ) {
			return array( $menu->term_id, false );
		}
		return array( wp_create_nav_menu( $name ), true );
	};
	$page      = static function ( $menu, $id, $title = '' ) {
		wp_update_nav_menu_item( $menu, 0, array( 'menu-item-object-id' => $id, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish', 'menu-item-title' => $title ) );
	};
	$custom    = static function ( $menu, $url, $title, $parent = 0 ) {
		return wp_update_nav_menu_item( $menu, 0, array( 'menu-item-url' => $url, 'menu-item-title' => $title, 'menu-item-status' => 'publish', 'menu-item-type' => 'custom', 'menu-item-parent-id' => $parent ) );
	};
	$term      = static function ( $menu, $id, $parent = 0 ) {
		return wp_update_nav_menu_item( $menu, 0, array( 'menu-item-object-id' => $id, 'menu-item-object' => 'by_category', 'menu-item-type' => 'taxonomy', 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent ) );
	};

	list( $primary, $new ) = $make( 'Boomyard primary' );
	if ( $new ) {
		$top = $custom( $primary, get_post_type_archive_link( 'by_listing' ), __( 'Equipment', 'boomyard-core' ) );
		foreach ( array_keys( $fam_ids ) as $slug ) {
			if ( ! empty( $fam_ids[ $slug ] ) ) {
				$term( $primary, $fam_ids[ $slug ], $top );
			}
		}
		$custom( $primary, get_post_type_archive_link( 'by_service' ), __( 'Site services', 'boomyard-core' ) );
		$page( $primary, $page_ids['booking'], __( 'Book equipment', 'boomyard-core' ) );
		$page( $primary, $page_ids['pricing'], __( 'Price guide', 'boomyard-core' ) );
		$page( $primary, $page_ids['how'], __( 'How it works', 'boomyard-core' ) );
	}
	list( $buy, $new ) = $make( 'Boomyard footer: buy' );
	if ( $new ) {
		$custom( $buy, get_post_type_archive_link( 'by_listing' ), __( 'All equipment', 'boomyard-core' ) );
		$page( $buy, $page_ids['booking'], __( 'Book a rental', 'boomyard-core' ) );
		$page( $buy, $page_ids['compare'], __( 'Compare machines', 'boomyard-core' ) );
		$page( $buy, $page_ids['pricing'], __( 'Rental rate guide', 'boomyard-core' ) );
		$custom( $buy, get_post_type_archive_link( 'by_service' ), __( 'Operators and inspections', 'boomyard-core' ) );
	}
	list( $sell, $new ) = $make( 'Boomyard footer: sell' );
	if ( $new ) {
		$page( $sell, $page_ids['sell'], __( 'List equipment', 'boomyard-core' ) );
		$custom( $sell, boomyard_page_url( 'account', array( 'mode' => 'join', 'as' => 'pro' ) ), __( 'Offer pro services', 'boomyard-core' ) );
		$page( $sell, $page_ids['pricing'], __( 'Owner fees', 'boomyard-core' ) );
		$page( $sell, $page_ids['dashboard'], __( 'Your dashboard', 'boomyard-core' ) );
	}
	list( $help, $new ) = $make( 'Boomyard footer: help' );
	if ( $new ) {
		$page( $help, $page_ids['how'], __( 'How Boomyard works', 'boomyard-core' ) );
		$page( $help, $page_ids['safety'], __( 'Trust and safety', 'boomyard-core' ) );
		$page( $help, $page_ids['reviews'], __( 'Reviews', 'boomyard-core' ) );
		$page( $help, $page_ids['journal'], __( 'Journal', 'boomyard-core' ) );
	}
	$locations['primary']     = $primary;
	$locations['footer_buy']  = $buy;
	$locations['footer_sell'] = $sell;
	$locations['footer_help'] = $help;
	set_theme_mod( 'nav_menu_locations', $locations );
}
