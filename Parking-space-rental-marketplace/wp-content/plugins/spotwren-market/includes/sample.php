<?php
/**
 * Demo catalog: fictional hosts, drivers, spaces, bookings, reviews and guides.
 *
 * Load from Moderation → Settings & demo, or call spw_load_demo() from a script.
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_post_spw_demo',
	function () {
		check_admin_referer( 'spw_demo' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'spotwren' ) );
		}
		if ( isset( $_POST['do'] ) && 'remove' === $_POST['do'] ) {
			spw_remove_demo();
		} else {
			spw_load_demo();
		}
		wp_safe_redirect( admin_url( 'admin.php?page=spw-settings&done=1' ) );
		exit;
	}
);

/**
 * Demo people.
 *
 * @return array<string,array>
 */
function spw_demo_people() {
	return array(
		'marisol' => array( 'Marisol', 'Reyes', 'host', true, 'hour', 'Two-flat owner a few blocks from the ballpark. I rent the second garage bay on game days and to a monthly commuter in the off-season.' ),
		'tomasz'  => array( 'Tomasz', 'Kowalczyk', 'host', true, 'few', 'Bridgeport born and raised. Our family garage row has more bays than cars now, so they are yours on Sox nights.' ),
		'priya'   => array( 'Priya', 'Nair', 'host', false, 'hour', 'EV driver and townhouse owner. Both my spaces have charging, so bring a J1772 or NACS adapter.' ),
		'darnell' => array( 'Darnell', 'Washington', 'host', false, 'day', 'Wicker Park landlord with a carport and a motorcycle corner that my tenants do not use.' ),
		'hannah'  => array( 'Hannah', 'Lindqvist', 'host', true, 'few', 'I manage parking for two small condo associations. Every bay is on the association’s rental program.' ),
		'kenji'   => array( 'Kenji', 'Mori', 'host', true, 'hour', 'Loft owner in the West Loop with deeded stalls downtown. I answer fast and keep access codes up to date.' ),
		'adams'   => array( 'Adams Street', 'Garage Co.', 'host', true, 'hour', 'An independent, family-run garage operator with four Loop and South Loop decks. Evening, weekend and event bays.' ),
		'jordan'  => array( 'Jordan', 'Price', 'driver', false, '', '' ),
		'aaliyah' => array( 'Aaliyah', 'Moore', 'driver', false, '', '' ),
		'chris'   => array( 'Chris', 'Duarte', 'driver', false, '', '' ),
		'sofia'   => array( 'Sofia', 'Greco', 'driver', false, '', '' ),
		'ben'     => array( 'Ben', 'Tran', 'driver', false, '', '' ),
	);
}

/**
 * Demo spaces.
 *
 * @return array<int,array>
 */
function spw_demo_spaces() {
	return array(
		array( 'Heritage garage bay, four blocks from Wrigley Field', 'marisol', 'wrigleyville', 'private-garage', 'sw-garage-ardmore.webp', 9, 38, 245, 2, 'standard', array( 'covered', 'gated', 'keyless', 'well-lit' ), 'Clark St & Grace St', '24/7', 'moderate', true, "A 1920s brick garage with a roll-up door and a keypad. Bay two is yours: smooth concrete, 7 ft clearance, and room for a mid-size SUV.\n\nIt is a nine-minute walk to the Gate D entrance, and you leave the post-game crowd heading north instead of fighting Addison." ),
		array( 'Gated townhouse driveway, five minutes to the ballpark', 'priya', 'wrigleyville', 'driveway', 'sw-driveway-brick.webp', 8, 32, 0, 1, 'large', array( 'gated', 'ev-charger', 'cctv', 'well-lit' ), 'Sheffield Ave & Waveland Ave', '6am – midnight', 'flexible', false, "Private driveway behind a gated forecourt. There is a Level 2 charger on the wall (bring your own cable for NACS). The gate opens with a code shared once your booking is confirmed.\n\nPerfect for concerts at the Friendly Confines or an evening on Clark Street." ),
		array( 'Three-car alley garage row near Rate Field', 'tomasz', 'bridgeport', 'private-garage', 'sw-alley-bridgeport.webp', 7, 25, 160, 3, 'large', array( 'covered', 'keyless', 'in-out' ), '31st Pl & Halsted St', '24/7', 'flexible', true, "Three separate garages off a quiet alley. Each has its own smart lock, and the code arrives in your booking.\n\nIt is a 15-minute walk to Rate Field and two minutes to the Dan Ryan on-ramp, so you are home before the parking-lot traffic clears." ),
		array( 'Covered carport by the 606 trail', 'darnell', 'wicker-park', 'carport', 'sw-carport-garages.webp', 5, 20, 140, 1, 'standard', array( 'covered', '24-7', 'in-out' ), 'Bloomingdale Ave & Damen Ave', '24/7', 'flexible', true, "A timber carport in front of the garages, keeping snow and sun off. It is a good fit for residents who need a monthly spot without a street permit.\n\nThe Damen Blue Line is seven minutes away on foot. Come and go as often as you like." ),
		array( 'Motorcycle corner off Milwaukee Avenue', 'darnell', 'wicker-park', 'motorcycle-bay', 'sw-moto.webp', 3, 9, 60, 4, 'moto', array( '24-7', 'cctv', 'well-lit' ), 'Milwaukee Ave & North Ave', '24/7', 'flexible', true, "Four painted motorcycle bays in a camera-covered courtyard, with ground anchors for your own chain.\n\nYou are steps from the six-corner bars and the Damen Blue Line." ),
		array( 'Level 2 EV charging bay, Lincoln Park', 'hannah', 'lincoln-park', 'surface-lot', 'sw-ev-bay.webp', 8, 30, 0, 1, 'standard', array( 'ev-charger', '24-7', 'well-lit' ), 'Fullerton Pkwy & Lincoln Ave', '24/7', 'moderate', true, "A reserved bay with a networked Level 2 charger (J1772). Charging is included for bookings under 8 hours.\n\nIt is a short walk to the zoo, DePaul and the Fullerton Red, Brown and Purple Line station." ),
		array( 'Architect-designed covered deck in Hyde Park', 'hannah', 'hyde-park', 'garage-deck', 'sw-milwaukee-garage.webp', 6, 18, 130, 3, 'van', array( 'covered', 'well-lit', 'tall-ok' ), '57th St & Lake Park Ave', '6am – 11pm', 'moderate', true, "Wide bays under a sculpted concrete canopy with 8 ft 2 in clearance, so vans and roof boxes fit.\n\nWalk to the Museum of Science and Industry, the University of Chicago and the 57th Street Metra." ),
		array( 'EV-ready loft garage stall, Fulton Market', 'kenji', 'west-loop', 'garage-deck', 'sw-ev-structure.webp', 10, 32, 260, 4, 'standard', array( 'ev-charger', 'covered', 'gated', 'cctv', 'in-out' ), 'Fulton Market & Green St', '24/7', 'moderate', true, "Deeded stalls in a gated loft garage with wall chargers at every bay. A fob is handed over for monthly bookings. Daily and hourly drivers use a gate code.\n\nFive minutes on foot to Fulton Market restaurants, and an easy walk to the United Center." ),
		array( 'Reserved stall in a River North tower', 'kenji', 'river-north', 'garage-deck', 'sw-garage-chicago.webp', 12, 42, 325, 2, 'standard', array( 'covered', 'gated', 'cctv', '24-7', 'keyless' ), 'Wells St & Kinzie St', '24/7', 'strict', false, "Two deeded stalls on level three of a staffed residential garage. Your plate is added to the gate list, so there is no ticket to lose.\n\nWalk to the Riverwalk, Merchandise Mart and the Brown and Purple Line at Merchandise Mart." ),
		array( 'Spiral-ramp tower stall on the river', 'kenji', 'river-north', 'garage-deck', 'sw-marina-city.webp', 14, 45, 360, 1, 'compact', array( 'covered', '24-7', 'cctv' ), 'State St & the Riverwalk', '24/7', 'strict', false, "A compact-car stall on one of the city’s most photographed parking ramps. Bays are tight, so compact cars only. You get a dramatic view and a one-minute walk to the Riverwalk.\n\nThe host confirms each request personally and shares ramp etiquette before your arrival." ),
		array( 'Loop office garage: evenings and weekends', 'adams', 'the-loop', 'garage-deck', 'sw-garage-downtown.webp', 11, 36, 0, 6, 'van', array( 'covered', 'cctv', 'well-lit', 'tall-ok' ), 'Adams St & Wells St', 'Mon–Fri 5pm – 7am, weekends 24h', 'flexible', true, "Our office tenants leave at five, and the bays are yours until morning. The garage is staffed, the lighting is bright, and clearance is 7 ft 6 in.\n\nYou are two blocks from the Theatre District and Union Station." ),
		array( 'Historic LaSalle Street garage stall', 'adams', 'the-loop', 'garage-deck', 'sw-lasalle-neon.webp', 13, 40, 340, 4, 'standard', array( 'covered', 'cctv', 'well-lit', '24-7' ), 'LaSalle St & Madison St', '24/7', 'moderate', true, "A stall under the famous neon arrow, with an attendant on site from 6am to midnight and keyless exit after hours.\n\nMonthly bays suit Financial District commuters. Hourly bays suit dinner and a show." ),
		array( 'Covered deck stall near Soldier Field', 'adams', 'south-loop', 'garage-deck', 'sw-garage-indoor.webp', 9, 30, 210, 5, 'standard', array( 'covered', 'in-out', 'cctv' ), 'Roosevelt Rd & Indiana Ave', '24/7', 'moderate', true, "A wide covered deck with in-and-out privileges. Park for the day, visit the Museum Campus and come back for your jacket.\n\nIt is a 15-minute walk to Soldier Field. Event-day bays sell out early, so book ahead." ),
		array( 'Open-air rooftop deck with skyline views', 'adams', 'south-loop', 'garage-deck', 'sw-rooftop-chicago.webp', 7, 24, 175, 8, 'large', array( 'well-lit', 'in-out', 'tall-ok' ), 'Wabash Ave & 13th St', '24/7', 'flexible', true, "The top level of our South Loop deck: open sky, no height limit, and a ramp wide enough for pickups.\n\nThe Roosevelt Red, Orange and Green Line station is around the corner." ),
		array( 'Solar carport bay with charger, Logan Square', 'priya', 'logan-square', 'carport', 'sw-solar-carport.webp', 0, 21, 155, 2, 'standard', array( 'covered', 'ev-charger', 'gated' ), 'Kedzie Blvd & Logan Blvd', '24/7', 'moderate', false, "A covered bay under a solar canopy, with daytime charging powered by the panels. It suits long stays: daily and monthly only.\n\nThe Logan Square Blue Line is a six-minute walk away." ),
	);
}

/**
 * Review snippets keyed by rating.
 *
 * @return array<int,string[]>
 */
function spw_demo_review_texts() {
	return array(
		5 => array(
			'Exactly as described. The gate code worked first time and the bay was clear when I arrived. Will book again for the next home stand.',
			'Saved me from circling for 30 minutes. The host messaged the access steps the night before, which made it painless.',
			'Clean, well lit and safe. I booked monthly while my building garage was being resurfaced, and there were zero issues in four weeks.',
			'Walked out of the stadium, was at my car in ten minutes and home before the traffic broke. Way cheaper than the event lots.',
			'Host answered within minutes when I asked about clearance for my roof box. Plenty of room.',
			'Charger worked, spot was easy to find, and instructions were spot on. This is how EV parking should work.',
			'Booked last minute for a dinner reservation. Instant confirmation and the spot was right where the photos showed.',
			'Really easy for a first-timer. The map pin and the cross streets were enough to find it, and the host was friendly.',
		),
		4 => array(
			'Great location and fair price. The alley is a little narrow for a big SUV but the host warned me in advance.',
			'Good spot. It took a minute to find the bay number in the dark, but everything else was smooth.',
			'Solid option for weekday commuting. I would love slightly longer access hours, but it is great for the price.',
		),
		3 => array(
			'Spot was fine, but someone else’s bike was partly in the bay when I arrived. The host sorted it out quickly by message.',
		),
	);
}

/**
 * Import a bundled photo into the media library.
 *
 * @param string $file    File in assets/photos.
 * @param int    $parent  Parent post.
 * @param array  $credits Credits by file.
 * @return int
 */
function spw_demo_image( $file, $parent, $credits ) {
	$existing = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_spw_demo_file', 'meta_value' => $file, 'fields' => 'ids', 'numberposts' => 1 ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $existing ) {
		return (int) $existing[0];
	}
	$path = SPW_DIR . 'assets/photos/' . $file;
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$up = wp_upload_bits( $file, null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $up['error'] ) ) {
		return 0;
	}
	$c   = $credits[ $file ] ?? array();
	$id  = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/webp',
			'post_title'     => $c['title'] ?? $file,
			'post_excerpt'   => $c ? sprintf( 'Photo: %s, %s', $c['creator'], $c['license'] ) : '',
			'post_status'    => 'inherit',
		),
		$up['file'],
		$parent
	);
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	update_post_meta( $id, '_spw_demo', 1 );
	update_post_meta( $id, '_spw_demo_file', $file );
	if ( $c ) {
		update_post_meta( $id, '_spw_credit', array( 'creator' => $c['creator'], 'license' => $c['license'], 'source' => $c['source'] ) );
		$alt = $parent ? get_the_title( $parent ) : trim( preg_replace( array( '/^File:/', '/\.(jpe?g|png|webp)$/i', '/\s*\(\d+\)/', '/[_-]+/' ), array( '', '', '', ' ' ), $c['title'] ) );
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return (int) $id;
}

/**
 * Demo inbox: two booking requests waiting on hosts, and an enquiry with a reply.
 *
 * @param int[]        $spaces  Demo space IDs.
 * @param int[]        $drivers Demo driver IDs.
 * @param DateTimeZone $tz      Site timezone.
 */
function spw_demo_conversations( $spaces, $drivers, $tz ) {
	global $wpdb;
	$ago = function ( $minutes ) use ( $tz ) {
		return ( new DateTimeImmutable( 'now', $tz ) )->modify( '-' . (int) $minutes . ' minutes' )->format( 'Y-m-d H:i:s' );
	};
	$msg = function ( $space, $driver, $from, $to, $body, $kind, $when, $booking = 0, $read = true ) use ( $wpdb ) {
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			spw_table( 'messages' ),
			array(
				'thread'       => spw_thread_key( $space, $driver ),
				'space_id'     => $space,
				'booking_id'   => $booking,
				'sender_id'    => $from,
				'recipient_id' => $to,
				'body'         => $body,
				'kind'         => $kind,
				'read_at'      => $read ? $when : null,
				'created_at'   => $when,
			)
		);
	};

	// Requests on the first two spaces that are not instant-book.
	$request = array_values( array_filter( $spaces, fn( $id ) => ! get_post_meta( $id, '_spw_instant', true ) && (float) get_post_meta( $id, '_spw_daily', true ) > 0 ) );
	$notes   = array(
		'Hi! I have a 9am appointment nearby. Is the spot easy to reach from the alley?',
		'Visiting family for the weekend. Our car is a compact, so it should fit fine.',
	);
	foreach ( array_slice( $request, 0, 2 ) as $k => $sid ) {
		$host   = (int) get_post_field( 'post_author', $sid );
		$driver = $drivers[ ( $k + 1 ) % count( $drivers ) ];
		$daily  = (float) get_post_meta( $sid, '_spw_daily', true );
		$start  = ( new DateTimeImmutable( 'today', $tz ) )->modify( '+' . ( 3 + $k * 2 ) . ' days' );
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			spw_table( 'bookings' ),
			array(
				'space_id' => $sid, 'host_id' => $host, 'driver_id' => $driver, 'mode' => 'daily', 'units' => 1 + $k,
				'start_at' => $start->format( 'Y-m-d H:i:s' ), 'end_at' => $start->modify( '+' . ( 1 + $k ) . ' days' )->format( 'Y-m-d H:i:s' ),
				'rate' => $daily, 'subtotal' => $daily * ( 1 + $k ), 'driver_fee' => spw_driver_fee( $daily * ( 1 + $k ) ), 'host_fee' => spw_host_fee( $daily * ( 1 + $k ) ),
				'total' => $daily * ( 1 + $k ) + spw_driver_fee( $daily * ( 1 + $k ) ), 'vehicle' => array( 'Honda Fit', 'Kia Soul' )[ $k ], 'plate' => 'DEMO ' . ( 800 + $k ),
				'note' => $notes[ $k ], 'status' => 'requested', 'instant' => 0, 'created_at' => $ago( 90 - $k * 40 ), 'updated_at' => $ago( 90 - $k * 40 ),
			)
		);
		$bid = (int) $wpdb->insert_id;
		$msg( $sid, $driver, $driver, $host, __( 'Booking requested. The host can accept or decline before the start time.', 'spotwren' ), 'system', $ago( 90 - $k * 40 ), $bid, false );
		$msg( $sid, $driver, $driver, $host, $notes[ $k ], 'text', $ago( 89 - $k * 40 ), $bid, false );
	}

	// An enquiry before booking, answered by the host.
	$sid    = $spaces[0];
	$host   = (int) get_post_field( 'post_author', $sid );
	$driver = $drivers[0];
	$msg( $sid, $driver, $driver, $host, 'Hi Marisol, would a mid-size SUV fit? It is a Subaru Outback with a roof box.', 'text', $ago( 60 * 26 ) );
	$msg( $sid, $driver, $host, $driver, 'Yes, it fits. The garage door is 7 ft, so the roof box clears with a few inches to spare. Back in so you can pull straight out.', 'text', $ago( 60 * 25 ) );
	$msg( $sid, $driver, $driver, $host, 'Perfect, thank you! I will book for Saturday.', 'text', $ago( 60 * 24 ), 0, false );
}

/**
 * Load the demo catalog. Safe to call twice: existing demo spaces are skipped.
 */
function spw_load_demo() {
	global $wpdb;
	$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
	if ( ! current_user_can( 'publish_posts' ) && $admins ) {
		wp_set_current_user( (int) $admins[0] );
	}
	spw_seed_terms();
	$credits = array();
	$file    = SPW_DIR . 'assets/photos/credits.json';
	foreach ( (array) json_decode( (string) file_get_contents( $file ), true ) as $c ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$credits[ $c['file'] ] = $c;
	}

	$users = array();
	foreach ( spw_demo_people() as $key => $p ) {
		$login = 'demo-' . $key;
		$uid   = username_exists( $login );
		if ( ! $uid ) {
			$uid = wp_insert_user(
				array(
					'user_login'   => $login,
					'user_email'   => $login . '@example.com',
					'user_pass'    => wp_generate_password( 24 ),
					'first_name'   => $p[0],
					'last_name'    => $p[1],
					'display_name' => 'adams' === $key ? 'Adams Street Garage Co.' : $p[0] . ' ' . substr( $p[1], 0, 1 ) . '.',
					'description'  => $p[5],
					'role'         => 'host' === $p[2] ? 'spw_host' : 'spw_driver',
				)
			);
		}
		if ( is_wp_error( $uid ) ) {
			continue;
		}
		// Spread "member since" dates over the past few years.
		$wpdb->update( $wpdb->users, array( 'user_registered' => gmdate( 'Y-m-d H:i:s', time() - ( 4 + crc32( $key ) % 40 ) * MONTH_IN_SECONDS ) ), array( 'ID' => $uid ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		clean_user_cache( $uid );
		update_user_meta( $uid, 'spw_demo', 1 );
		update_user_meta( $uid, 'spw_demo_avatar', $key . '.svg' );
		if ( $p[3] ) {
			update_user_meta( $uid, 'spw_verified', 1 );
		}
		if ( $p[4] ) {
			update_user_meta( $uid, 'spw_response', $p[4] );
		}
		$users[ $key ] = (int) $uid;
	}
	if ( isset( $users['darnell'] ) ) {
		update_user_meta( $users['darnell'], 'spw_verify_requested', spw_now() );
	}

	$drivers = array_values( array_intersect_key( $users, array_flip( array( 'jordan', 'aaliyah', 'chris', 'sofia', 'ben' ) ) ) );
	$texts   = spw_demo_review_texts();
	$tz      = wp_timezone();
	$n       = 0;
	$spaces  = array();

	foreach ( spw_demo_spaces() as $i => $s ) {
		list( $title, $host, $area, $type, $photo, $hourly, $daily, $monthly, $cap, $vehicle, $feats, $cross, $access, $cancel, $instant, $desc ) = $s;
		if ( ! isset( $users[ $host ] ) ) {
			continue;
		}
		$found = get_posts( array( 'post_type' => 'spw_space', 'title' => $title, 'post_status' => 'any', 'fields' => 'ids', 'numberposts' => 1 ) );
		if ( $found ) {
			$spaces[] = (int) $found[0];
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'spw_space',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => $desc,
				'post_excerpt' => wp_trim_words( $desc, 24, '…' ),
				'post_author'  => $users[ $host ],
				'post_date'    => wp_date( 'Y-m-d H:i:s', time() - ( 90 - $i * 5 ) * DAY_IN_SECONDS ),
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$a = spw_areas()[ $area ];
		update_post_meta( $id, '_spw_hourly', $hourly );
		update_post_meta( $id, '_spw_daily', $daily );
		update_post_meta( $id, '_spw_monthly', $monthly );
		update_post_meta( $id, '_spw_capacity', $cap );
		update_post_meta( $id, '_spw_vehicle', $vehicle );
		update_post_meta( $id, '_spw_cross', $cross );
		update_post_meta( $id, '_spw_access', $access );
		update_post_meta( $id, '_spw_cancel', $cancel );
		update_post_meta( $id, '_spw_instant', $instant ? 1 : 0 );
		update_post_meta( $id, '_spw_address', 'Demo address, ' . $cross . ', Chicago, IL' );
		update_post_meta( $id, '_spw_instructions', 'Demo listing: no real access details. On a live site the host writes the gate code and bay number here.' );
		update_post_meta( $id, '_spw_lat', round( $a['lat'] + ( ( $i * 37 ) % 60 - 30 ) / 10000, 5 ) );
		update_post_meta( $id, '_spw_lng', round( $a['lng'] + ( ( $i * 53 ) % 60 - 30 ) / 10000, 5 ) );
		update_post_meta( $id, '_spw_area_seed', $area );
		update_post_meta( $id, '_spw_demo', 1 );
		wp_set_object_terms( $id, $area, 'spw_area' );
		wp_set_object_terms( $id, $type, 'spw_type' );
		wp_set_object_terms( $id, $feats, 'spw_feature' );
		$att = spw_demo_image( $photo, $id, $credits );
		if ( $att ) {
			set_post_thumbnail( $id, $att );
		}
		$spaces[] = (int) $id;

		// Past completed bookings with approved reviews.
		$past = 2 + ( $i % 3 );
		for ( $k = 0; $k < $past; $k++ ) {
			$driver = $drivers[ ( $i + $k ) % count( $drivers ) ];
			$mode   = $hourly && 0 === $k % 2 ? 'hourly' : ( $daily ? 'daily' : 'monthly' );
			$days   = 6 + $k * 11 + $i;
			$start  = ( new DateTimeImmutable( 'today', $tz ) )->modify( "-{$days} days" )->setTime( 'hourly' === $mode ? 18 : 0, 0 );
			$units  = 'hourly' === $mode ? 3 + $k : ( 'daily' === $mode ? 1 + $k : 1 );
			$rate   = 'hourly' === $mode ? $hourly : ( 'daily' === $mode ? $daily : $monthly );
			$end    = $start->modify( '+' . $units . ' ' . array( 'hourly' => 'hours', 'daily' => 'days', 'monthly' => 'months' )[ $mode ] );
			if ( $end->getTimestamp() > time() ) {
				$end = ( new DateTimeImmutable( 'yesterday', $tz ) );
			}
			$sub = $rate * $units;
			$wpdb->insert(
				spw_table( 'bookings' ),
				array(
					'space_id'   => $id,
					'host_id'    => $users[ $host ],
					'driver_id'  => $driver,
					'mode'       => $mode,
					'units'      => $units,
					'start_at'   => $start->format( 'Y-m-d H:i:s' ),
					'end_at'     => $end->format( 'Y-m-d H:i:s' ),
					'rate'       => $rate,
					'subtotal'   => $sub,
					'driver_fee' => spw_driver_fee( $sub ),
					'host_fee'   => spw_host_fee( $sub ),
					'total'      => $sub + spw_driver_fee( $sub ),
					'vehicle'    => array( 'Honda CR-V', 'Tesla Model 3', 'Subaru Outback', 'Ford F-150', 'Mazda 3' )[ ( $i + $k ) % 5 ],
					'plate'      => 'DEMO ' . ( 100 + $n ),
					'status'     => 'confirmed',
					'instant'    => $instant ? 1 : 0,
					'created_at' => $start->modify( '-2 days' )->format( 'Y-m-d H:i:s' ),
					'updated_at' => $start->modify( '-2 days' )->format( 'Y-m-d H:i:s' ),
				)
			); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$bid = (int) $wpdb->insert_id;
			$n++;
			// Leave the very last past booking unreviewed for the moderation demo.
			if ( 14 === $i && $k === $past - 1 ) {
				$wpdb->insert( spw_table( 'reviews' ), array( 'booking_id' => $bid, 'space_id' => $id, 'host_id' => $users[ $host ], 'driver_id' => $driver, 'rating' => 5, 'access_rating' => 5, 'body' => 'Charging overnight under the solar canopy was so easy. The host left clear instructions and the gate code worked.', 'status' => 'pending', 'created_at' => $end->format( 'Y-m-d H:i:s' ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				continue;
			}
			$rating = ( 3 === $i && 1 === $k ) ? 3 : ( ( 0 === ( $i + $k ) % 4 ) ? 4 : 5 );
			$pool   = $texts[ $rating ];
			$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				spw_table( 'reviews' ),
				array(
					'booking_id'    => $bid,
					'space_id'      => $id,
					'host_id'       => $users[ $host ],
					'driver_id'     => $driver,
					'rating'        => $rating,
					'access_rating' => min( 5, $rating + 1 ),
					'body'          => $pool[ ( $i * 3 + $k ) % count( $pool ) ],
					'reply'         => 0 === $k % 3 ? 'Thanks for parking with us. Come back any time!' : null,
					'status'        => 'approved',
					'created_at'    => $end->modify( '+1 day' )->format( 'Y-m-d H:i:s' ),
				)
			);
		}
		// One upcoming confirmed booking on even spaces.
		if ( 0 === $i % 2 && $daily ) {
			$start = ( new DateTimeImmutable( 'today', $tz ) )->modify( '+' . ( 2 + $i % 5 ) . ' days' );
			$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				spw_table( 'bookings' ),
				array(
					'space_id' => $id, 'host_id' => $users[ $host ], 'driver_id' => $drivers[ $i % count( $drivers ) ], 'mode' => 'daily', 'units' => 1,
					'start_at' => $start->format( 'Y-m-d H:i:s' ), 'end_at' => $start->modify( '+1 day' )->format( 'Y-m-d H:i:s' ),
					'rate' => $daily, 'subtotal' => $daily, 'driver_fee' => spw_driver_fee( $daily ), 'host_fee' => spw_host_fee( $daily ), 'total' => $daily + spw_driver_fee( $daily ),
					'vehicle' => 'Toyota RAV4', 'plate' => 'DEMO ' . ( 500 + $i ), 'status' => 'confirmed', 'instant' => 1, 'created_at' => spw_now(), 'updated_at' => spw_now(),
				)
			);
		}
		spw_recalc_ratings( $id );
	}

	// A pending space and an open report for the moderation queue.
	if ( isset( $users['darnell'] ) && ! get_posts( array( 'post_type' => 'spw_space', 'title' => 'Tandem driveway spot behind a Wicker Park two-flat', 'post_status' => 'any', 'fields' => 'ids' ) ) ) {
		$pid = wp_insert_post( array( 'post_type' => 'spw_space', 'post_status' => 'pending', 'post_title' => 'Tandem driveway spot behind a Wicker Park two-flat', 'post_content' => 'Rear spot of a tandem driveway. You may need to swap keys with the front car on weekday mornings.', 'post_author' => $users['darnell'] ) );
		update_post_meta( $pid, '_spw_daily', 16 );
		update_post_meta( $pid, '_spw_monthly', 110 );
		update_post_meta( $pid, '_spw_cross', 'Hoyne Ave & Schiller St' );
		update_post_meta( $pid, '_spw_address', 'Demo address, Hoyne Ave & Schiller St, Chicago, IL' );
		update_post_meta( $pid, '_spw_demo', 1 );
		wp_set_object_terms( $pid, 'wicker-park', 'spw_area' );
		wp_set_object_terms( $pid, 'driveway', 'spw_type' );
		$att = spw_demo_image( 'sw-carport-garages.webp', $pid, $credits );
		if ( $att ) {
			set_post_thumbnail( $pid, $att );
		}
	}
	if ( $spaces && $drivers && ! $wpdb->get_var( 'SELECT COUNT(*) FROM ' . spw_table( 'messages' ) ) ) { // phpcs:ignore WordPress.DB
		spw_demo_conversations( $spaces, $drivers, $tz );
	}
	if ( $spaces && ! $wpdb->get_var( "SELECT COUNT(*) FROM " . spw_table( 'reports' ) . " WHERE details LIKE 'Demo report%'" ) ) { // phpcs:ignore WordPress.DB
		$wpdb->insert( spw_table( 'reports' ), array( 'object_type' => 'space', 'object_id' => $spaces[9] ?? $spaces[0], 'reporter_id' => $drivers[0] ?? 0, 'reason' => 'misleading', 'details' => 'Demo report: photos look like a different level of the ramp.', 'created_at' => spw_now() ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}

	spw_demo_image( 'sw-westloop-skyline.webp', 0, $credits );
	spw_load_demo_posts( $credits );
	delete_transient( 'spotwren_area_prices' );
	update_option( 'spw_demo_loaded', time() );
}

/**
 * Journal guides with SEO-focused topics.
 *
 * @param array $credits Credits.
 */
function spw_load_demo_posts( $credits ) {
	require_once ABSPATH . 'wp-admin/includes/taxonomy.php';
	$cat   = wp_create_category( 'Parking guides' );
	$posts = array(
		array(
			'Wrigley Field parking: a block-by-block guide for game days',
			'sw-garage-ardmore.webp',
			"<p>Parking near Wrigley Field is one of the most-searched driving questions in Chicago. The ballpark sits in a dense residential neighborhood, so garages are few and many surrounding streets are permit-only on game days and nights.</p>\n<h2>Book a private bay instead of circling</h2>\n<p>Homeowners within a ten-minute walk rent out garage bays and driveways on Spotwren for the hours of the game. You know the exact price before you leave, the bay is held for you, and you avoid the gridlock on Addison and Clark.</p>\n<h2>Where to look</h2>\n<ul><li><strong>North of Irving Park</strong>: a slightly longer walk, a much faster exit.</li><li><strong>West of Ashland</strong>: lower hourly rates and easy access to Lake Shore Drive alternatives.</li><li><strong>Monthly bays</strong>: in the off-season, several hosts rent the same spaces to commuters.</li></ul>\n<h2>Tips</h2>\n<p>Book at least a day ahead for weekend games and concerts, check the clearance if you drive an SUV with a roof box, and give yourself fifteen minutes to walk to the gate.</p>",
		),
		array(
			'Dibs, explained: Chicago’s winter parking tradition',
			'sw-dibs-chairs.webp',
			"<p>After a big snowfall, Chicagoans who dig out a street spot often mark it with a lawn chair, a cone or an old table. This is <em>dibs</em>. It is a neighborhood tradition that the city discourages and cannot enforce.</p>\n<h2>Why it causes friction</h2>\n<p>Dibs has no legal standing on a public street, and the chairs often stay long after the snow has melted. Arguments over a shovelled spot are an annual Chicago story.</p>\n<h2>A calmer option</h2>\n<p>If you need a guaranteed spot through the winter, a monthly garage or alley pad booking removes the guesswork. Covered bays also save you the scraping. Filter by <strong>Covered</strong> and <strong>Monthly</strong> to see what is available near you.</p>",
		),
		array(
			'Hourly, daily or monthly: how to choose the cheapest way to park',
			'sw-lasalle-neon.webp',
			"<p>Most Spotwren spaces offer more than one rate. Which one is cheapest depends on how long you stay and how often you come back.</p>\n<h2>Hourly</h2>\n<p>Best for dinner, a show or an appointment. On many listings, four to five hours costs about the same as a full day. The booking panel shows both, so compare before you check out.</p>\n<h2>Daily</h2>\n<p>Best for commuting a few days a week, airport runs or visiting family. Daily bookings run midnight to midnight, so you can come and go if the space has in-and-out access.</p>\n<h2>Monthly</h2>\n<p>Best for residents without a garage and for regular commuters. A monthly bay in the Loop often costs less than twelve weekday parking sessions. See our <a href=\"/parking-prices/\">Chicago parking price guide</a> for typical rates by neighborhood.</p>",
		),
		array(
			'How to rent out your driveway or garage in Chicago',
			'sw-alley-bridgeport.webp',
			"<p>An empty driveway, garage bay or alley pad can earn steady income, especially near ballparks, hospitals, transit and nightlife.</p>\n<h2>Before you list</h2>\n<ul><li>Check that you own the space or have written permission from your landlord, building or association.</li><li>Measure the bay and its clearance, and decide the largest vehicle it fits.</li><li>Decide on access: a keypad or lockbox makes instant booking possible.</li></ul>\n<h2>Set your prices</h2>\n<p>Start a little under nearby garages. Spotwren keeps a commission from the booking subtotal. The listing form shows what you keep for each rate as you type.</p>\n<h2>Get approved</h2>\n<p>A moderator reviews every new space and every edit. Clear photos of the bay and entrance, and honest descriptions, get approved fastest. Ask for host verification to earn the badge.</p>",
		),
	);
	foreach ( $posts as $i => $p ) {
		if ( get_posts( array( 'post_type' => 'post', 'title' => $p[0], 'post_status' => 'any', 'fields' => 'ids' ) ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $p[0],
				'post_content'  => $p[2],
				'post_category' => array( $cat ),
				'post_date'     => wp_date( 'Y-m-d H:i:s', time() - ( 40 - $i * 9 ) * DAY_IN_SECONDS ),
			)
		);
		update_post_meta( $id, '_spw_demo', 1 );
		$att = spw_demo_image( $p[1], $id, $credits );
		if ( $att ) {
			set_post_thumbnail( $id, $att );
		}
	}
}

/**
 * Remove all demo content.
 */
function spw_remove_demo() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/user.php';
	$ids = get_posts( array( 'post_type' => array( 'spw_space', 'post', 'attachment' ), 'post_status' => 'any', 'meta_key' => '_spw_demo', 'fields' => 'ids', 'numberposts' => -1 ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	foreach ( $ids as $id ) {
		if ( 'spw_space' === get_post_type( $id ) ) {
			foreach ( array( 'bookings', 'messages', 'reviews' ) as $t ) {
				$wpdb->delete( spw_table( $t ), array( 'space_id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			}
			$wpdb->delete( spw_table( 'reports' ), array( 'object_type' => 'space', 'object_id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
		'attachment' === get_post_type( $id ) ? wp_delete_attachment( $id, true ) : wp_delete_post( $id, true );
	}
	foreach ( get_users( array( 'meta_key' => 'spw_demo', 'fields' => 'ID' ) ) as $uid ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		wp_delete_user( (int) $uid );
	}
	delete_option( 'spw_demo_loaded' );
}
