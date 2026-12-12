<?php
/**
 * Shared helpers: settings, page lookup, money, labels, user/maker lookups.
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default marketplace settings.
 *
 * @return array<string,mixed>
 */
function wynd_default_settings() {
	return array(
		'city'             => 'Hollinsford',
		'radius'           => __( 'within 15 miles', 'wyndwares-core' ),
		'currency'         => '£',
		'fee_percent'      => 6,
		'studio_fee'       => 9,
		'studio_percent'   => 3,
		'signups_open'     => 1,
		'auto_publish'     => 1, // Verified makers skip the listing queue.
		'hold_reviews'     => 0,
		'moderation_email' => '',
	);
}

/**
 * Read one setting.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function wynd_opt( $key ) {
	$all = wp_parse_args( (array) get_option( 'wynd_settings', array() ), wynd_default_settings() );
	return isset( $all[ $key ] ) ? $all[ $key ] : null;
}

/**
 * Marketplace town / city name.
 *
 * @return string
 */
function wynd_city() {
	return (string) wynd_opt( 'city' );
}

/**
 * Address for moderation emails.
 *
 * @return string
 */
function wynd_moderation_email() {
	$e = (string) wynd_opt( 'moderation_email' );
	return is_email( $e ) ? $e : (string) get_option( 'admin_email' );
}

/**
 * Format money.
 *
 * @param float|string $amount Amount.
 * @return string
 */
function wynd_money( $amount ) {
	$amount = (float) $amount;
	$dec    = ( floor( $amount ) == $amount ) ? 0 : 2; // phpcs:ignore Universal.Operators.StrictComparisons
	return wynd_opt( 'currency' ) . number_format_i18n( $amount, $dec );
}

/**
 * ID of a marketplace page created by setup.
 *
 * @param string $key Page key (dashboard, join, sign-in, pricing …).
 * @return int
 */
function wynd_page_id( $key ) {
	$pages = (array) get_option( 'wynd_pages', array() );
	if ( ! empty( $pages[ $key ] ) && get_post( $pages[ $key ] ) ) {
		return (int) $pages[ $key ];
	}
	$p = get_page_by_path( $key );
	return $p ? (int) $p->ID : 0;
}

/**
 * URL of a marketplace page, falling back to home.
 *
 * @param string $key  Page key.
 * @param array  $args Query args.
 * @return string
 */
function wynd_page_url( $key, $args = array() ) {
	$id  = wynd_page_id( $key );
	$url = $id ? get_permalink( $id ) : home_url( '/' . $key . '/' );
	return $args ? add_query_arg( $args, $url ) : $url;
}

/**
 * Dashboard URL for a tab.
 *
 * @param string $tab  Tab.
 * @param array  $args Extra args.
 * @return string
 */
function wynd_dashboard_url( $tab = '', $args = array() ) {
	if ( $tab ) {
		$args = array_merge( array( 'tab' => $tab ), $args );
	}
	return wynd_page_url( 'dashboard', $args );
}

/**
 * Sign-in URL that returns to a page.
 *
 * @param string $redirect Return URL.
 * @return string
 */
function wynd_login_url( $redirect = '' ) {
	return wynd_page_url( 'sign-in', $redirect ? array( 'redirect_to' => rawurlencode( $redirect ) ) : array() );
}

/**
 * Listings archive URL.
 *
 * @param array $args Filter args.
 * @return string
 */
function wynd_browse_url( $args = array() ) {
	$url = get_post_type_archive_link( 'wynd_listing' );
	if ( ! $url ) {
		$url = home_url( '/listings/' );
	}
	return $args ? add_query_arg( $args, $url ) : $url;
}

/**
 * Listing kinds.
 *
 * @return array<string,string>
 */
function wynd_kinds() {
	return array(
		'product'  => __( 'Ready to buy', 'wyndwares-core' ),
		'custom'   => __( 'Made to order', 'wyndwares-core' ),
		'workshop' => __( 'Workshop', 'wyndwares-core' ),
	);
}

/**
 * Fulfilment options.
 *
 * @return array<string,string>
 */
function wynd_fulfilment_options() {
	return array(
		'pickup'   => __( 'Collect from the maker', 'wyndwares-core' ),
		'delivery' => __( 'Local hand delivery', 'wyndwares-core' ),
		'post'     => __( 'Posted', 'wyndwares-core' ),
	);
}

/**
 * Short fulfilment labels.
 *
 * @return array<string,string>
 */
function wynd_fulfilment_short() {
	return array(
		'pickup'   => __( 'Collection', 'wyndwares-core' ),
		'delivery' => __( 'Local delivery', 'wyndwares-core' ),
		'post'     => __( 'Post', 'wyndwares-core' ),
	);
}

/**
 * Order / booking statuses.
 *
 * @return array<string,string>
 */
function wynd_order_statuses() {
	return array(
		'requested' => __( 'Awaiting maker', 'wyndwares-core' ),
		'accepted'  => __( 'Accepted', 'wyndwares-core' ),
		'ready'     => __( 'Ready', 'wyndwares-core' ),
		'completed' => __( 'Completed', 'wyndwares-core' ),
		'declined'  => __( 'Declined', 'wyndwares-core' ),
		'cancelled' => __( 'Cancelled', 'wyndwares-core' ),
	);
}

/**
 * Report reasons.
 *
 * @return array<string,string>
 */
function wynd_report_reasons() {
	return array(
		'not-handmade' => __( 'Not handmade / resold item', 'wyndwares-core' ),
		'not-local'    => __( 'Maker is not local', 'wyndwares-core' ),
		'prohibited'   => __( 'Prohibited or unsafe item', 'wyndwares-core' ),
		'ip'           => __( 'Copies someone else’s work', 'wyndwares-core' ),
		'misleading'   => __( 'Misleading description or photos', 'wyndwares-core' ),
		'abuse'        => __( 'Harassment, spam or scam', 'wyndwares-core' ),
		'other'        => __( 'Something else', 'wyndwares-core' ),
	);
}

/**
 * Maker profile post ID for a user.
 *
 * @param int $user_id User ID (0 = current).
 * @return int
 */
function wynd_maker_id_for_user( $user_id = 0 ) {
	$user_id = $user_id ? (int) $user_id : get_current_user_id();
	if ( ! $user_id ) {
		return 0;
	}
	$id = (int) get_user_meta( $user_id, '_wynd_maker_id', true );
	return ( $id && 'wynd_maker' === get_post_type( $id ) ) ? $id : 0;
}

/**
 * Does the user sell on the marketplace?
 *
 * @param int $user_id User ID (0 = current).
 * @return bool
 */
function wynd_is_maker( $user_id = 0 ) {
	$user_id = $user_id ? (int) $user_id : get_current_user_id();
	return $user_id && user_can( $user_id, 'wynd_sell' ) && wynd_maker_id_for_user( $user_id );
}

/**
 * Can the current user moderate?
 *
 * @return bool
 */
function wynd_can_moderate() {
	return current_user_can( 'wynd_moderate' );
}

/**
 * Maker post for a listing.
 *
 * @param int $listing_id Listing ID.
 * @return int
 */
function wynd_listing_maker( $listing_id ) {
	$m = (int) get_post_meta( $listing_id, '_wynd_maker', true );
	if ( ! $m ) {
		$m = wynd_maker_id_for_user( (int) get_post_field( 'post_author', $listing_id ) );
	}
	return $m;
}

/**
 * Is a maker verified?
 *
 * @param int $maker_id Maker post ID.
 * @return bool
 */
function wynd_is_verified( $maker_id ) {
	return (bool) get_post_meta( $maker_id, '_wynd_verified', true );
}

/**
 * Read typed listing data in one go.
 *
 * @param int $id Listing ID.
 * @return array<string,mixed>
 */
function wynd_listing_data( $id ) {
	$kind    = get_post_meta( $id, '_wynd_kind', true );
	$stock   = get_post_meta( $id, '_wynd_stock', true );
	$fulfil  = (array) get_post_meta( $id, '_wynd_fulfil', true );
	$gallery = array_filter( array_map( 'intval', (array) get_post_meta( $id, '_wynd_gallery', true ) ) );
	return array(
		'kind'         => isset( wynd_kinds()[ $kind ] ) ? $kind : 'product',
		'price'        => (float) get_post_meta( $id, '_wynd_price', true ),
		'price_from'   => (bool) get_post_meta( $id, '_wynd_price_from', true ),
		'stock'        => ( '' === $stock || null === $stock ) ? null : (int) $stock,
		'lead_days'    => (int) get_post_meta( $id, '_wynd_lead_days', true ),
		'fulfil'       => array_values( array_intersect( array_keys( wynd_fulfilment_options() ), $fulfil ) ),
		'delivery_fee' => (float) get_post_meta( $id, '_wynd_delivery_fee', true ),
		'post_fee'     => (float) get_post_meta( $id, '_wynd_post_fee', true ),
		'materials'    => (string) get_post_meta( $id, '_wynd_materials', true ),
		'dimensions'   => (string) get_post_meta( $id, '_wynd_dimensions', true ),
		'care'         => (string) get_post_meta( $id, '_wynd_care', true ),
		'duration'     => (int) get_post_meta( $id, '_wynd_duration', true ),
		'venue'        => (string) get_post_meta( $id, '_wynd_venue', true ),
		'sessions'     => wynd_listing_sessions( $id ),
		'gallery'      => $gallery,
		'rating'       => (float) get_post_meta( $id, '_wynd_rating_avg', true ),
		'reviews'      => (int) get_post_meta( $id, '_wynd_rating_count', true ),
		'maker'        => wynd_listing_maker( $id ),
	);
}

/**
 * Workshop sessions, sorted, with seats left.
 *
 * @param int  $id          Listing ID.
 * @param bool $future_only Only upcoming sessions.
 * @return array<int,array{start:string,seats:int,left:int,ts:int}>
 */
function wynd_listing_sessions( $id, $future_only = true ) {
	$raw = (array) get_post_meta( $id, '_wynd_sessions', true );
	$out = array();
	$now = time();
	foreach ( $raw as $s ) {
		if ( empty( $s['start'] ) ) {
			continue;
		}
		$ts = wynd_session_ts( $s['start'] );
		if ( ! $ts || ( $future_only && $ts < $now ) ) {
			continue;
		}
		$seats = max( 1, (int) ( isset( $s['seats'] ) ? $s['seats'] : 1 ) );
		$out[] = array(
			'start' => $s['start'],
			'seats' => $seats,
			'left'  => max( 0, $seats - wynd_seats_taken( $id, $s['start'] ) ),
			'ts'    => $ts,
		);
	}
	usort(
		$out,
		function ( $a, $b ) {
			return $a['ts'] - $b['ts'];
		}
	);
	return $out;
}

/**
 * Seats held on a session by accepted / ready / completed bookings.
 *
 * @param int    $listing_id Listing ID.
 * @param string $start      Session start (Y-m-d H:i).
 * @return int
 */
function wynd_seats_taken( $listing_id, $start ) {
	global $wpdb;
	$sql = "SELECT COALESCE(SUM(q.meta_value),0) FROM {$wpdb->posts} p
		INNER JOIN {$wpdb->postmeta} l ON l.post_id = p.ID AND l.meta_key = '_wynd_listing' AND l.meta_value = %d
		INNER JOIN {$wpdb->postmeta} s ON s.post_id = p.ID AND s.meta_key = '_wynd_session' AND s.meta_value = %s
		INNER JOIN {$wpdb->postmeta} st ON st.post_id = p.ID AND st.meta_key = '_wynd_status' AND st.meta_value IN ('accepted','ready','completed')
		INNER JOIN {$wpdb->postmeta} q ON q.post_id = p.ID AND q.meta_key = '_wynd_qty'
		WHERE p.post_type = 'wynd_order'";
	return (int) $wpdb->get_var( $wpdb->prepare( $sql, $listing_id, $start ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery
}

/**
 * Human price label for a listing.
 *
 * @param int $id Listing ID.
 * @return string
 */
function wynd_price_label( $id ) {
	$d = wynd_listing_data( $id );
	if ( $d['price'] <= 0 ) {
		return __( 'Price on request', 'wyndwares-core' );
	}
	$p = wynd_money( $d['price'] );
	if ( 'workshop' === $d['kind'] ) {
		/* translators: %s: price */
		return sprintf( __( '%s / seat', 'wyndwares-core' ), $p );
	}
	/* translators: %s: price */
	return $d['price_from'] ? sprintf( __( 'From %s', 'wyndwares-core' ), $p ) : $p;
}

/**
 * Format a session start for display.
 *
 * @param string $start Y-m-d H:i.
 * @return string
 */
function wynd_session_label( $start ) {
	$ts = wynd_session_ts( $start );
	return $ts ? wp_date( 'D j M · H:i', $ts ) : $start;
}

/**
 * Unix timestamp of a session start written in the site's local time.
 *
 * @param string $start Y-m-d H:i (site time).
 * @return int 0 when invalid.
 */
function wynd_session_ts( $start ) {
	$d = date_create_immutable_from_format( 'Y-m-d H:i', trim( (string) $start ), wp_timezone() );
	return $d ? $d->getTimestamp() : 0;
}

/**
 * Star rating markup (accessible).
 *
 * @param float $avg   Average.
 * @param int   $count Count (0 hides the count).
 * @return string
 */
function wynd_stars( $avg, $count = 0 ) {
	$avg  = max( 0, min( 5, (float) $avg ) );
	$pct  = $avg / 5 * 100;
	/* translators: %s: rating */
	$out  = '<span class="wynd-stars" role="img" aria-label="' . esc_attr( sprintf( __( 'Rated %s out of 5', 'wyndwares-core' ), number_format_i18n( $avg, 1 ) ) ) . '"><span class="wynd-stars__fill" style="width:' . esc_attr( round( $pct, 1 ) ) . '%"></span></span>';
	if ( $count ) {
		$out .= ' <span class="wynd-stars__n">' . esc_html( number_format_i18n( $avg, 1 ) ) . ' <span>(' . esc_html( number_format_i18n( $count ) ) . ')</span></span>';
	}
	return $out;
}

/**
 * Initials for avatar placeholders.
 *
 * @param string $name Name.
 * @return string
 */
function wynd_initials( $name ) {
	$parts = preg_split( '/[\s&\-]+/u', trim( wp_strip_all_tags( $name ) ) );
	$i     = '';
	foreach ( array_slice( array_filter( $parts ), 0, 2 ) as $p ) {
		$i .= mb_strtoupper( mb_substr( $p, 0, 1 ) );
	}
	return $i ? $i : '•';
}

/**
 * Maker avatar markup: uploaded logo or initials disc.
 *
 * @param int    $maker_id Maker post ID.
 * @param string $size     small|large.
 * @return string
 */
function wynd_maker_avatar( $maker_id, $size = 'small' ) {
	$att = (int) get_post_meta( $maker_id, '_wynd_avatar', true );
	$cls = 'wynd-avatar wynd-avatar--' . sanitize_html_class( $size );
	if ( $att ) {
		return '<span class="' . esc_attr( $cls ) . '">' . wp_get_attachment_image( $att, 'thumbnail', false, array( 'alt' => '' ) ) . '</span>';
	}
	$hue = absint( crc32( (string) $maker_id ) ) % 360;
	return '<span class="' . esc_attr( $cls ) . ' wynd-avatar--initials" style="--hue:' . esc_attr( $hue ) . '" aria-hidden="true">' . esc_html( wynd_initials( get_the_title( $maker_id ) ) ) . '</span>';
}

/**
 * First area term of a post.
 *
 * @param int $post_id Post ID.
 * @return WP_Term|null
 */
function wynd_post_area( $post_id ) {
	$t = get_the_terms( $post_id, 'wynd_area' );
	return ( $t && ! is_wp_error( $t ) ) ? $t[0] : null;
}

/**
 * First craft term of a post.
 *
 * @param int $post_id Post ID.
 * @return WP_Term|null
 */
function wynd_post_craft( $post_id ) {
	$t = get_the_terms( $post_id, 'wynd_craft' );
	return ( $t && ! is_wp_error( $t ) ) ? $t[0] : null;
}

/**
 * Store a one-shot flash notice for the current user.
 *
 * @param string $msg  Message.
 * @param string $type success|error|info.
 */
function wynd_flash( $msg, $type = 'success' ) {
	$uid = get_current_user_id();
	$key = $uid ? 'wynd_flash_' . $uid : 'wynd_flash_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$all = (array) get_transient( $key );
	$all[] = array(
		'msg'  => $msg,
		'type' => $type,
	);
	set_transient( $key, array_filter( $all ), 120 );
}

/**
 * Print and clear flash notices.
 *
 * @return string
 */
function wynd_flash_render() {
	$uid = get_current_user_id();
	$key = $uid ? 'wynd_flash_' . $uid : 'wynd_flash_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$all = array_filter( (array) get_transient( $key ) );
	if ( ! $all ) {
		return '';
	}
	delete_transient( $key );
	$out = '';
	foreach ( $all as $n ) {
		$out .= '<div class="wynd-notice wynd-notice--' . esc_attr( $n['type'] ) . '" role="' . ( 'error' === $n['type'] ? 'alert' : 'status' ) . '">' . esc_html( $n['msg'] ) . '</div>';
	}
	return $out;
}

/**
 * Redirect back (or to a fallback) and exit.
 *
 * @param string $fallback Fallback URL.
 */
function wynd_back( $fallback = '' ) {
	$to = wp_get_referer();
	if ( ! $to ) {
		$to = $fallback ? $fallback : home_url( '/' );
	}
	wp_safe_redirect( $to );
	exit;
}

/**
 * Trimmed, single-line text from a POST field.
 *
 * @param string $key Field.
 * @return string
 */
function wynd_post_text( $key ) {
	return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
}

/**
 * Multi-line text from a POST field.
 *
 * @param string $key Field.
 * @return string
 */
function wynd_post_textarea( $key ) {
	return isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
}

/**
 * Relative time ("3 hours ago").
 *
 * @param string $gmt_date Date in GMT (Y-m-d H:i:s).
 * @return string
 */
function wynd_ago( $gmt_date ) {
	$ts = strtotime( $gmt_date . ' UTC' );
	/* translators: %s: human time difference */
	return $ts ? sprintf( __( '%s ago', 'wyndwares-core' ), human_time_diff( $ts, time() ) ) : '';
}

/**
 * "2.5 hours" / "45 min".
 *
 * @param int $minutes Minutes.
 * @return string
 */
function wynd_duration_label( $minutes ) {
	$minutes = (int) $minutes;
	if ( $minutes < 60 ) {
		/* translators: %d: minutes */
		return sprintf( __( '%d min', 'wyndwares-core' ), $minutes );
	}
	$h = $minutes / 60;
	/* translators: %s: hours */
	return sprintf( _n( '%s hour', '%s hours', (int) ceil( $h ), 'wyndwares-core' ), number_format_i18n( $h, fmod( $minutes, 60 ) ? 1 : 0 ) );
}
