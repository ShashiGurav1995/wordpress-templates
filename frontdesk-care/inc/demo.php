<?php
/** Builds a complete starter site from a theme's /demo/site.json. Everything it invents is flagged as a sample. */
defined( 'ABSPATH' ) || exit;

/** Swaps {city1}, {emergency} and {cur} for the chosen region, all the way down. */
function fdc_fill( $v, $region ) {
	if ( is_array( $v ) ) {
		return array_map( function ( $x ) use ( $region ) { return fdc_fill( $x, $region ); }, $v );
	}
	if ( ! is_string( $v ) ) {
		return $v;
	}
	$map = array( '{emergency}' => $region['emergency'], '{cur}' => $region['currency'], '{home}' => untrailingslashit( home_url() ) );
	foreach ( $region['cities'] as $i => $c ) {
		$map[ '{city' . ( $i + 1 ) . '}' ]     = $c;
		$map[ '{city' . ( $i + 1 ) . 'slug}' ] = sanitize_title( $c );
	}
	$v = strtr( $v, $map );
	return preg_replace_callback( '/\{p:(\d+)\}/', function ( $m ) use ( $region ) { return $region['currency'] . number_format( fdc_scale( $m[1], $region ) ); }, $v );
}
function fdc_scale( $n, $region ) {
	$v    = $n * $region['factor'];
	$step = $v < 60 ? 1 : $region['round'];
	return $n ? max( $step, round( $v / $step ) * $step ) : 0;
}

function fdc_attach( $file, $title, $parent = 0 ) {
	if ( ! $file || ! file_exists( $file ) ) {
		return 0;
	}
	$key  = md5( $file . filesize( $file ) );
	$have = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_fdc_file', 'meta_value' => $key ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $have ) {
		return $have[0];
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$up = wp_upload_bits( basename( $file ), null, file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $up['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $up['file'] );
	$id   = wp_insert_attachment( array( 'post_title' => $title, 'post_mime_type' => $type['type'], 'post_status' => 'inherit' ), $up['file'], $parent );
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	update_post_meta( $id, '_fdc_file', $key );
	return $id;
}

/** Optional: fetch the suggested Pexels photo for a slot. Returns a media library id or 0. */
function fdc_stock_photo( $pexels, $title ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$pexels = (int) $pexels;
	$tmp    = download_url( "https://images.pexels.com/photos/$pexels/pexels-photo-$pexels.jpeg?auto=compress&cs=tinysrgb&w=1600", 20 );
	if ( is_wp_error( $tmp ) ) {
		return 0;
	}
	$info = @getimagesize( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	$dest = dirname( $tmp ) . "/pexels-$pexels.jpg";
	$id   = 0;
	if ( $info && IMAGETYPE_JPEG === $info[2] && copy( $tmp, $dest ) ) {
		$id = fdc_attach( $dest, $title );
		wp_update_post( array( 'ID' => $id, 'post_content' => "Photo from Pexels: https://www.pexels.com/photo/$pexels/" ) );
		wp_delete_file( $dest );
	}
	wp_delete_file( $tmp );
	return $id;
}

function fdc_find( $type, $slug ) {
	$p = get_posts( array( 'post_type' => $type, 'name' => $slug, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
	return $p ? $p[0] : 0;
}

/**
 * @param array  $site   Decoded site.json.
 * @param string $dir    Theme demo directory.
 * @param array  $opt    region, sample, photos.
 * @return array Summary counts.
 */
function fdc_import_site( $site, $dir, $opt ) {
	$regions = fdc_regions();
	$key     = isset( $regions[ $opt['region'] ] ) ? $opt['region'] : 'us';
	$region  = $regions[ $key ];
	$site    = fdc_fill( $site, $region );
	$done    = array( 'pages' => 0, 'listings' => 0, 'articles' => 0, 'photos' => 0 );

	update_option( 'fdc_profile', $site['profile'] );
	$GLOBALS['fdc_profile_reset'] = true;
	update_option( 'fdc_settings', array_merge( fdc_default_settings(), (array) get_option( 'fdc_settings', array() ), array( 'region' => $key, 'currency' => $region['currency'], 'emergency' => $region['emergency'] ) ) );
	foreach ( array( 'fdc_provider', 'fdc_class', 'fdc_review' ) as $t ) {
		post_type_exists( $t ) && unregister_post_type( $t );
	}
	unregister_taxonomy( 'fdc_service' );
	unregister_taxonomy( 'fdc_city' );
	fdc_register_types();

	$swap = array();
	if ( ! empty( $opt['photos'] ) ) {
		foreach ( (array) ( isset( $site['stock'] ) ? $site['stock'] : array() ) as $file => $s ) {
			$id = fdc_stock_photo( $s[0], $s[1] );
			if ( $id ) {
				$swap[ get_theme_file_uri( 'assets/img/' . $file ) ] = wp_get_attachment_image_url( $id, 'full' );
				++$done['photos'];
			}
		}
	}

	$terms = array();
	foreach ( $site['services'] as $i => $s ) {
		$t = term_exists( $s['slug'], 'fdc_service' );
		$t = $t ? $t : wp_insert_term( $s['name'], 'fdc_service', array( 'slug' => $s['slug'], 'description' => $s['text'] ) );
		if ( is_wp_error( $t ) ) {
			continue;
		}
		$terms[ $s['slug'] ] = (int) $t['term_id'];
		foreach ( array( 'low' => fdc_scale( $s['low'], $region ), 'high' => fdc_scale( $s['high'], $region ), 'unit' => isset( $s['unit'] ) ? $s['unit'] : '', 'minutes' => isset( $s['minutes'] ) ? $s['minutes'] : '', 'affects' => isset( $s['affects'] ) ? $s['affects'] : '', 'order' => $i ) as $k => $v ) {
			update_term_meta( $t['term_id'], 'fdc_' . $k, $v );
		}
	}
	foreach ( $region['cities'] as $c ) {
		if ( ! term_exists( sanitize_title( $c ), 'fdc_city' ) ) {
			/* translators: 1: providers 2: city */
			wp_insert_term( $c, 'fdc_city', array( 'description' => sprintf( __( 'Compare %1$s in %2$s by price, reviews and the next free time, then send a request online.', 'frontdesk-care' ), $site['profile']['provider']['many'], $c ) ) );
		}
	}

	if ( ! empty( $opt['sample'] ) ) {
		$done['listings'] = fdc_import_sample( $site, $dir, $region, $terms );
	}

	// WordPress adds two placeholder items to every new site. Bin them if nobody has edited them.
	foreach ( array( 'post' => 'hello-world', 'page' => 'sample-page' ) as $type => $slug ) {
		$id = fdc_find( $type, $slug );
		if ( $id && get_post_field( 'post_date_gmt', $id ) === get_post_field( 'post_modified_gmt', $id ) ) {
			wp_trash_post( $id );
		}
	}

	foreach ( $site['posts'] as $n => $p ) {
		if ( fdc_find( 'post', $p['slug'] ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'post', 'post_status' => 'publish', 'post_title' => $p['title'], 'post_name' => $p['slug'], 'post_excerpt' => $p['excerpt'], 'post_content' => wp_slash( fdc_fill( file_get_contents( $dir . '/posts/' . $p['slug'] . '.html' ), $region ) ), 'post_date' => wp_date( 'Y-m-d H:i:s', time() - DAY_IN_SECONDS * ( 3 + 9 * $n ) ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$cat = fdc_category( $p['category'] );
		wp_set_post_categories( $id, array( $cat ) );
		set_post_thumbnail( $id, fdc_attach( get_theme_file_path( 'assets/img/' . $p['image'] ), $p['alt'], $id ) );
		++$done['articles'];
	}

	$pages    = (array) get_option( 'fdc_pages', array() );
	$registry = WP_Block_Patterns_Registry::get_instance();
	foreach ( $site['pages'] as $slug => $p ) {
		$id = fdc_find( 'page', $slug );
		if ( ! $id ) {
			$body = '';
			if ( ! empty( $p['pattern'] ) && $registry->is_registered( $p['pattern'] ) ) {
				$body = strtr( fdc_fill( $registry->get_registered( $p['pattern'] )['content'], $region ), $swap );
			}
			$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $p['title'], 'post_name' => $slug, 'post_excerpt' => isset( $p['excerpt'] ) ? $p['excerpt'] : '', 'post_content' => wp_slash( $body ), 'page_template' => '', 'comment_status' => 'closed' ) );
			if ( ! empty( $p['template'] ) ) {
				update_post_meta( $id, '_wp_page_template', $p['template'] );
			}
			++$done['pages'];
		}
		$pages[ $slug ] = $id;
	}
	update_option( 'fdc_pages', $pages );
	if ( ! empty( $pages['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $pages['home'] );
	}
	if ( ! empty( $pages['guides'] ) ) {
		update_option( 'page_for_posts', $pages['guides'] );
	}
	if ( ! empty( $pages['privacy'] ) ) {
		update_option( 'wp_page_for_privacy_policy', $pages['privacy'] );
	}
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$GLOBALS['wp_rewrite']->init();
	}
	if ( ! empty( $opt['title'] ) ) {
		update_option( 'blogname', $site['name'] );
		update_option( 'blogdescription', $site['tagline'] );
	}
	delete_option( 'rewrite_rules' );
	return $done;
}

function fdc_category( $name ) {
	$t = term_exists( $name, 'category' );
	$t = $t ? $t : wp_insert_term( $name, 'category' );
	return is_wp_error( $t ) ? (int) get_option( 'default_category' ) : (int) $t['term_id'];
}

function fdc_import_sample( $site, $dir, $region, $terms ) {
	$n    = 0;
	$ids  = array();
	$cities = $region['cities'];
	foreach ( $site['providers'] as $i => $p ) {
		$slug = sanitize_title( $p['name'] );
		$id   = fdc_find( 'fdc_provider', $slug );
		if ( ! $id ) {
			$id = wp_insert_post( array( 'post_type' => 'fdc_provider', 'post_status' => 'publish', 'post_title' => $p['name'], 'post_name' => $slug, 'post_content' => $p['about'], 'post_excerpt' => $p['headline'], 'menu_order' => $i ) );
			++$n;
		}
		$ids[ $slug ] = $id;
		$city = $cities[ $p['city'] - 1 ];
		wp_set_object_terms( $id, sanitize_title( $city ), 'fdc_city' );
		$prices = array();
		$mine   = array();
		foreach ( $p['services'] as $s => $price ) {
			if ( isset( $terms[ $s ] ) ) {
				$mine[]                 = $terms[ $s ];
				$prices[ $terms[ $s ] ] = fdc_scale( $price, $region );
			}
		}
		wp_set_object_terms( $id, $mine, 'fdc_service' );
		$hours = array();
		foreach ( $p['hours'] as $days => $span ) {
			foreach ( str_split( (string) $days ) as $d ) {
				$hours[ (int) $d ] = fdc_parse_hours( $span );
			}
		}
		$meta = array( 'headline' => $p['headline'], 'credential' => $p['credential'], 'reg' => 'SAMPLE-' . ( 1040 + 17 * $i ), 'area' => $p['area'], 'address' => $p['address'] . ', ' . $city, 'languages' => $p['languages'], 'since' => $p['since'], 'price' => fdc_scale( $p['price'], $region ), 'unit' => isset( $p['unit'] ) ? $p['unit'] : '', 'prices' => $prices, 'slot' => $p['slot'], 'hours' => $hours, 'modes' => $p['modes'], 'features' => $p['features'], 'colour' => isset( $p['colour'] ) ? $p['colour'] : '', 'sample' => 1 );
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, '_fdc_' . $k, $v );
		}
		if ( ! empty( $p['photo'] ) && ! has_post_thumbnail( $id ) ) {
			set_post_thumbnail( $id, fdc_attach( get_theme_file_path( 'assets/img/people/' . $p['photo'] ), $p['name'], $id ) );
		}
	}
	foreach ( isset( $site['classes'] ) ? $site['classes'] : array() as $i => $c ) {
		$slug = sanitize_title( $c['title'] );
		if ( fdc_find( 'fdc_class', $slug ) ) {
			continue;
		}
		$pid = isset( $ids[ sanitize_title( $c['with'] ) ] ) ? $ids[ sanitize_title( $c['with'] ) ] : 0;
		$id  = wp_insert_post( array( 'post_type' => 'fdc_class', 'post_status' => 'publish', 'post_title' => $c['title'], 'post_name' => $slug, 'post_content' => $c['text'], 'post_excerpt' => $c['short'], 'menu_order' => $i ) );
		if ( isset( $terms[ $c['service'] ] ) ) {
			wp_set_object_terms( $id, $terms[ $c['service'] ], 'fdc_service' );
		}
		$city = get_the_terms( $pid, 'fdc_city' );
		if ( $city ) {
			wp_set_object_terms( $id, (int) $city[0]->term_id, 'fdc_city' );
		}
		foreach ( array( 'provider' => $pid, 'day' => $c['day'], 'time' => $c['time'], 'minutes' => $c['minutes'], 'weeks' => $c['weeks'], 'capacity' => $c['capacity'], 'price' => fdc_scale( $c['price'], $region ), 'mode' => $c['mode'], 'from' => isset( $c['from'] ) ? $c['from'] : 0, 'to' => isset( $c['to'] ) ? $c['to'] : 0, 'level' => isset( $c['level'] ) ? $c['level'] : '', 'place' => $c['place'], 'sample' => 1 ) as $k => $v ) {
			update_post_meta( $id, '_fdc_' . $k, $v );
		}
		if ( ! empty( $c['image'] ) ) {
			set_post_thumbnail( $id, fdc_attach( get_theme_file_path( 'assets/img/' . $c['image'] ), $c['alt'], $id ) );
		}
		++$n;
	}
	if ( ! wp_count_posts( 'fdc_review' )->publish ) {
		foreach ( $site['reviews'] as $i => $r ) {
			wp_insert_post( array( 'post_type' => 'fdc_review', 'post_status' => 'publish', 'post_title' => $r[1], 'post_content' => $r[3], 'post_date' => wp_date( 'Y-m-d H:i:s', time() - DAY_IN_SECONDS * ( 2 + 5 * $i ) ), 'meta_input' => array( '_fdc_provider' => isset( $ids[ sanitize_title( $r[0] ) ] ) ? $ids[ sanitize_title( $r[0] ) ] : 0, '_fdc_rating' => $r[2], '_fdc_sample' => 1 ) ) );
		}
	}
	delete_transient( 'fdc_rating_0' );
	foreach ( $ids as $id ) {
		delete_transient( 'fdc_rating_' . $id );
		fdc_forget_slots( $id );
		fdc_rating( $id );
	}
	fdc_sample_bookings( $site, array_values( $ids ) );
	return $n;
}

/** A handful of invented requests so the workspace is not empty on first look. No emails are sent for them. */
function fdc_sample_bookings( $site, $ids ) {
	global $wpdb;
	if ( $wpdb->get_var( 'SELECT COUNT(*) FROM ' . fdc_table( 'bookings' ) . ' WHERE is_sample = 1' ) ) { // phpcs:ignore WordPress.DB
		return;
	}
	foreach ( (array) $site['requests'] as $i => $r ) {
		$pid  = $ids[ $i % count( $ids ) ];
		$days = fdc_slots( $pid, '', 14 );
		if ( ! $days ) {
			continue;
		}
		$d    = $days[ min( count( $days ) - 1, (int) ( $i / 2 ) ) ];
		$slot = $d['slots'][ ( 3 * $i ) % count( $d['slots'] ) ];
		$t    = wp_get_post_terms( $pid, 'fdc_service', array( 'fields' => 'ids' ) );
		$m    = (array) fdc_meta( $pid, 'modes', array() );
		$b    = fdc_create_booking( array( 'provider_id' => $pid, 'service_id' => $t ? $t[ $i % count( $t ) ] : 0, 'when' => $slot['iso'], 'seats' => 1, 'mode' => reset( $m ), 'name' => $r['name'], 'email' => 'sample' . ( $i + 1 ) . '@example.com', 'phone' => '', 'for_whom' => $r['for'], 'sample' => 1 ) );
		if ( is_wp_error( $b ) ) {
			continue;
		}
		$b = $b['booking'];
		foreach ( fdc_consents() as $k => $c ) {
			fdc_record_consent( $b->id, $k, ! empty( $c['required'] ) || ! empty( $r['intake'] ) || 'reminders' === $k );
		}
		if ( ! empty( $r['intake'] ) ) {
			fdc_save_intake( $b, $r['intake'] );
		}
		fdc_plan_reminders( $b, (array) fdc_setting( 'reminders' ) );
		fdc_audit( $b->id, 'requested', 'sample' );
		foreach ( (array) $r['messages'] as $msg ) {
			fdc_add_message( $b, $msg[0], $msg[1] );
		}
		if ( 'requested' !== $r['status'] ) {
			fdc_set_status( $b, $r['status'] );
		}
	}
}

function fdc_remove_sample() {
	global $wpdb;
	$n    = 0;
	$gone = get_posts( array( 'post_type' => 'fdc_provider', 'post_status' => 'any', 'numberposts' => 500, 'fields' => 'ids', 'meta_key' => '_fdc_sample', 'meta_value' => '1' ) );
	// Reviews and trial bookings made with an invented listing go with it.
	if ( $gone ) {
		foreach ( get_posts( array( 'post_type' => 'fdc_review', 'post_status' => 'any', 'numberposts' => 500, 'fields' => 'ids', 'meta_query' => array( array( 'key' => '_fdc_provider', 'value' => $gone, 'compare' => 'IN' ) ) ) ) as $id ) {
			wp_delete_post( $id, true );
			++$n;
		}
	}
	foreach ( get_posts( array( 'post_type' => array( 'fdc_provider', 'fdc_class', 'fdc_review' ), 'post_status' => 'any', 'numberposts' => 500, 'fields' => 'ids', 'meta_key' => '_fdc_sample', 'meta_value' => '1' ) ) as $id ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		$img = get_post_thumbnail_id( $id );
		if ( $img && get_post_meta( $img, '_fdc_file', true ) ) {
			wp_delete_attachment( $img, true );
		}
		wp_delete_post( $id, true );
		++$n;
	}
	// phpcs:disable WordPress.DB
	foreach ( $wpdb->get_col( 'SELECT id FROM ' . fdc_table( 'bookings' ) . ' WHERE is_sample = 1' . ( $gone ? ' OR provider_id IN (' . implode( ',', array_map( 'intval', $gone ) ) . ')' : '' ) ) as $b ) {
		foreach ( array( 'intake', 'consents', 'messages', 'reminders', 'audit' ) as $t ) {
			$wpdb->delete( fdc_table( $t ), array( 'booking_id' => $b ) );
		}
		$wpdb->delete( fdc_table( 'bookings' ), array( 'id' => $b ) );
		++$n;
	}
	// phpcs:enable
	delete_transient( 'fdc_rating_0' );
	return $n;
}
