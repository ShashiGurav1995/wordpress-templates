<?php
/** REST routes under /wp-json/frontdesk/v1. Public routes are rate limited; guest routes need the private booking token; staff routes need a capability. */
defined( 'ABSPATH' ) || exit;

function fdc_rate_ok( $bucket, $limit, $seconds ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'fdc_rl_' . substr( hash_hmac( 'sha256', $bucket . '|' . $ip, fdc_key() ), 0, 30 );
	$n   = (int) get_transient( $key );
	if ( $n >= $limit ) {
		return new WP_Error( 'slow_down', __( 'Too many tries in a short time. Wait a few minutes and try again.', 'frontdesk-care' ), array( 'status' => 429 ) );
	}
	set_transient( $key, $n + 1, $seconds );
	return true;
}

function fdc_guest( WP_REST_Request $q ) {
	$ok = fdc_rate_ok( 'guest', 120, 600 );
	if ( is_wp_error( $ok ) ) {
		return $ok;
	}
	$b = fdc_booking_by_token( strtoupper( sanitize_text_field( (string) $q['ref'] ) ), (string) $q['token'] );
	return $b ? $b : new WP_Error( 'not_found', __( 'We could not find that booking. Check that you used the full link from your email.', 'frontdesk-care' ), array( 'status' => 404 ) );
}

/** Staff see every booking or only their own listing's, depending on role. */
function fdc_staff_providers() {
	if ( current_user_can( 'fdc_all_bookings' ) ) {
		return null;
	}
	return get_posts( array( 'post_type' => 'fdc_provider', 'post_status' => 'any', 'numberposts' => 50, 'fields' => 'ids', 'meta_key' => '_fdc_user', 'meta_value' => get_current_user_id() ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
}
function fdc_staff_booking( $id ) {
	$b   = fdc_booking( (int) $id );
	$own = fdc_staff_providers();
	if ( ! $b || ( null !== $own && ! in_array( (int) $b->provider_id, array_map( 'intval', $own ), true ) ) ) {
		return new WP_Error( 'not_found', __( 'Booking not found.', 'frontdesk-care' ), array( 'status' => 404 ) );
	}
	return $b;
}

function fdc_public_booking( $b ) {
	$st    = fdc_statuses();
	$modes = fdc_profile( 'modes' );
	$term  = $b->service_id ? get_term( $b->service_id ) : null;
	return array(
		'id'       => (int) $b->id,
		'ref'      => $b->ref,
		'status'   => $b->status,
		'statusLabel' => isset( $st[ $b->status ] ) ? $st[ $b->status ] : $b->status,
		'with'     => html_entity_decode( get_the_title( $b->provider_id ), ENT_QUOTES ),
		'withUrl'  => get_permalink( $b->provider_id ),
		'title'    => $b->class_id ? html_entity_decode( get_the_title( $b->class_id ), ENT_QUOTES ) : ( $term && ! is_wp_error( $term ) ? html_entity_decode( $term->name, ENT_QUOTES ) : '' ),
		'when'     => fdc_when( $b->starts_at, 'l j F, ' . get_option( 'time_format' ) ),
		'day'      => fdc_when( $b->starts_at, 'Y-m-d' ),
		'time'     => fdc_when( $b->starts_at, get_option( 'time_format' ) ),
		'startUtc' => gmdate( 'Ymd\THis\Z', strtotime( $b->starts_at . ' UTC' ) ),
		'endUtc'   => gmdate( 'Ymd\THis\Z', strtotime( $b->starts_at . ' UTC' ) + 60 * $b->duration ),
		'past'     => strtotime( $b->starts_at . ' UTC' ) < time(),
		'minutes'  => (int) $b->duration,
		'mode'     => isset( $modes[ $b->mode ] ) ? $modes[ $b->mode ] : '',
		'seats'    => (int) $b->seats,
		'address'  => 'clinic' === $b->mode || $b->class_id ? (string) ( $b->class_id ? fdc_meta( $b->class_id, 'place' ) : fdc_meta( $b->provider_id, 'address' ) ) : '',
		'name'     => $b->name,
		'sample'   => (bool) $b->is_sample,
	);
}
function fdc_booking_consents( $id ) {
	$state = fdc_consent_state( $id );
	$out   = array();
	foreach ( fdc_consents() as $k => $c ) {
		if ( isset( $state[ $k ] ) ) {
			$out[] = array( 'id' => $k, 'label' => $c['label'], 'text' => $state[ $k ]->wording, 'version' => (int) $state[ $k ]->version, 'required' => ! empty( $c['required'] ), 'granted' => (bool) (int) $state[ $k ]->granted, 'when' => fdc_when( $state[ $k ]->created_at ) );
		}
	}
	return $out;
}
function fdc_guest_view( $b ) {
	global $wpdb;
	$reviewed = (bool) get_posts( array( 'post_type' => 'fdc_review', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_fdc_booking', 'meta_value' => $b->id ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	return array( 'booking' => fdc_public_booking( $b ), 'messages' => fdc_messages( $b->id, 'guest' ), 'reminders' => fdc_reminders( $b->id ), 'consents' => fdc_booking_consents( $b->id ), 'reviewed' => $reviewed );
}

function fdc_clean_message( $q ) {
	$body = trim( sanitize_textarea_field( (string) $q['body'] ) );
	return '' === $body || mb_strlen( $body ) > 4000 ? new WP_Error( 'message', __( 'Write a message of up to 4,000 characters.', 'frontdesk-care' ), array( 'status' => 400 ) ) : $body;
}

add_action( 'rest_api_init', function () {
	$ns     = 'frontdesk/v1';
	$public = '__return_true';
	$staff  = function () { return current_user_can( 'fdc_workspace' ); };

	register_rest_route( $ns, '/slots', array( 'methods' => 'GET', 'permission_callback' => $public, 'callback' => function ( $q ) {
		$id = (int) $q['provider'];
		if ( 'publish' !== get_post_status( $id ) || 'fdc_provider' !== get_post_type( $id ) ) {
			return new WP_Error( 'provider', __( 'Listing not found.', 'frontdesk-care' ), array( 'status' => 404 ) );
		}
		return array( 'days' => fdc_slots( $id, sanitize_text_field( (string) $q['from'] ), min( 28, max( 1, (int) $q['days'] ) ) ) );
	} ) );
	register_rest_route( $ns, '/class-dates', array( 'methods' => 'GET', 'permission_callback' => $public, 'callback' => function ( $q ) {
		$id = (int) $q['class'];
		return 'fdc_class' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ? array( 'dates' => fdc_class_dates( $id, 6 ) ) : new WP_Error( 'class', __( 'Class not found.', 'frontdesk-care' ), array( 'status' => 404 ) );
	} ) );

	register_rest_route( $ns, '/bookings', array( 'methods' => 'POST', 'permission_callback' => $public, 'callback' => 'fdc_rest_create' ) );
	register_rest_route( $ns, '/manage', array( 'methods' => 'POST', 'permission_callback' => $public, 'callback' => function ( $q ) {
		$b = fdc_guest( $q );
		return is_wp_error( $b ) ? $b : fdc_guest_view( $b );
	} ) );
	register_rest_route( $ns, '/manage/message', array( 'methods' => 'POST', 'permission_callback' => $public, 'callback' => function ( $q ) {
		$b    = fdc_guest( $q );
		$body = fdc_clean_message( $q );
		if ( is_wp_error( $b ) || is_wp_error( $body ) ) {
			return is_wp_error( $b ) ? $b : $body;
		}
		fdc_add_message( $b, 'guest', $body );
		fdc_notify( 'message_guest', $b );
		return fdc_guest_view( $b );
	} ) );
	register_rest_route( $ns, '/manage/cancel', array( 'methods' => 'POST', 'permission_callback' => $public, 'callback' => function ( $q ) {
		$b = fdc_guest( $q );
		if ( is_wp_error( $b ) ) {
			return $b;
		}
		if ( ! in_array( $b->status, array( 'requested', 'confirmed' ), true ) ) {
			return new WP_Error( 'state', __( 'This booking can no longer be cancelled here.', 'frontdesk-care' ), array( 'status' => 409 ) );
		}
		$b = fdc_set_status( $b, 'cancelled', 'guest' );
		fdc_notify( 'cancelled', $b );
		return fdc_guest_view( $b );
	} ) );
	register_rest_route( $ns, '/manage/consent', array( 'methods' => 'POST', 'permission_callback' => $public, 'callback' => function ( $q ) {
		$b = fdc_guest( $q );
		if ( is_wp_error( $b ) ) {
			return $b;
		}
		$all = fdc_consents();
		$id  = sanitize_key( (string) $q['purpose'] );
		if ( ! isset( $all[ $id ] ) || ! empty( $all[ $id ]['required'] ) ) {
			return new WP_Error( 'consent', __( 'To withdraw this one, cancel the booking.', 'frontdesk-care' ), array( 'status' => 400 ) );
		}
		fdc_change_consent( $b, $id, rest_sanitize_boolean( $q['granted'] ) );
		return fdc_guest_view( $b );
	} ) );
	register_rest_route( $ns, '/manage/review', array( 'methods' => 'POST', 'permission_callback' => $public, 'callback' => 'fdc_rest_review' ) );
	register_rest_route( $ns, '/join', array( 'methods' => 'POST', 'permission_callback' => $public, 'callback' => 'fdc_rest_join' ) );

	register_rest_route( $ns, '/staff/overview', array( 'methods' => 'GET', 'permission_callback' => $staff, 'callback' => 'fdc_rest_overview' ) );
	register_rest_route( $ns, '/staff/bookings', array( 'methods' => 'GET', 'permission_callback' => $staff, 'callback' => 'fdc_rest_staff_list' ) );
	register_rest_route( $ns, '/staff/bookings/(?P<id>\d+)', array( 'methods' => 'GET', 'permission_callback' => $staff, 'callback' => function ( $q ) {
		$b = fdc_staff_booking( $q['id'] );
		if ( ! is_wp_error( $b ) ) {
			fdc_audit( $b->id, 'opened' );
		}
		return is_wp_error( $b ) ? $b : fdc_staff_view( $b );
	} ) );
	register_rest_route( $ns, '/staff/bookings/(?P<id>\d+)/status', array( 'methods' => 'POST', 'permission_callback' => $staff, 'callback' => function ( $q ) {
		$b = fdc_staff_booking( $q['id'] );
		if ( is_wp_error( $b ) ) {
			return $b;
		}
		$next  = sanitize_key( (string) $q['status'] );
		$moves = array( 'requested' => array( 'confirmed', 'declined' ), 'confirmed' => array( 'completed', 'no_show', 'cancelled' ), 'no_show' => array( 'completed' ), 'completed' => array( 'no_show' ) );
		if ( ! isset( $moves[ $b->status ] ) || ! in_array( $next, $moves[ $b->status ], true ) ) {
			return new WP_Error( 'state', __( 'Someone already changed this booking. Refresh to see it.', 'frontdesk-care' ), array( 'status' => 409 ) );
		}
		$b = fdc_set_status( $b, $next );
		fdc_notify( $next, $b );
		return fdc_staff_view( $b );
	} ) );
	register_rest_route( $ns, '/staff/bookings/(?P<id>\d+)/message', array( 'methods' => 'POST', 'permission_callback' => $staff, 'callback' => function ( $q ) {
		$b    = fdc_staff_booking( $q['id'] );
		$body = fdc_clean_message( $q );
		if ( is_wp_error( $b ) || is_wp_error( $body ) ) {
			return is_wp_error( $b ) ? $b : $body;
		}
		fdc_add_message( $b, 'staff', $body );
		fdc_notify( 'message_staff', $b );
		return fdc_staff_view( $b );
	} ) );
	register_rest_route( $ns, '/staff/reviews', array( 'methods' => 'GET', 'permission_callback' => function () { return current_user_can( 'fdc_moderate' ); }, 'callback' => function () {
		return array( 'reviews' => array_map( function ( $r ) {
			return array( 'id' => $r->ID, 'rating' => (int) fdc_meta( $r->ID, 'rating', 5 ), 'body' => wp_strip_all_tags( $r->post_content ), 'name' => $r->post_title, 'provider' => get_the_title( (int) fdc_meta( $r->ID, 'provider', 0 ) ), 'sample' => (bool) fdc_meta( $r->ID, 'sample', 0 ), 'verified' => (bool) fdc_meta( $r->ID, 'booking', 0 ) );
		}, get_posts( array( 'post_type' => 'fdc_review', 'post_status' => 'pending', 'numberposts' => 50 ) ) ) );
	} ) );
	register_rest_route( $ns, '/staff/reviews/(?P<id>\d+)', array( 'methods' => 'POST', 'permission_callback' => function () { return current_user_can( 'fdc_moderate' ); }, 'callback' => function ( $q ) {
		if ( 'fdc_review' !== get_post_type( (int) $q['id'] ) ) {
			return new WP_Error( 'not_found', __( 'Review not found.', 'frontdesk-care' ), array( 'status' => 404 ) );
		}
		wp_update_post( array( 'ID' => (int) $q['id'], 'post_status' => 'publish' === $q['decision'] ? 'publish' : 'trash' ) );
		fdc_audit( 0, 'review_' . ( 'publish' === $q['decision'] ? 'published' : 'removed' ), '#' . (int) $q['id'] );
		return array( 'ok' => true );
	} ) );
	register_rest_route( $ns, '/staff/log', array( 'methods' => 'GET', 'permission_callback' => function () { return current_user_can( 'fdc_all_bookings' ); }, 'callback' => 'fdc_rest_log' ) );
} );

function fdc_rest_create( WP_REST_Request $q ) {
	if ( '' !== (string) $q['website'] ) { // Honeypot field, hidden from people.
		return new WP_Error( 'blocked', __( 'The request could not be sent.', 'frontdesk-care' ), array( 'status' => 400 ) );
	}
	$ok = fdc_rate_ok( 'book', 8, 900 );
	if ( is_wp_error( $ok ) ) {
		return $ok;
	}
	$in = array(
		'provider_id' => (int) $q['provider_id'],
		'class_id'    => (int) $q['class_id'],
		'service_id'  => (int) $q['service_id'],
		'when'        => sanitize_text_field( (string) $q['when'] ),
		'seats'       => (int) $q['seats'],
		'mode'        => sanitize_key( (string) $q['mode'] ),
		'name'        => mb_substr( sanitize_text_field( (string) $q['name'] ), 0, 120 ),
		'email'       => sanitize_email( (string) $q['email'] ),
		'phone'       => mb_substr( sanitize_text_field( (string) $q['phone'] ), 0, 40 ),
		'for_whom'    => sanitize_key( (string) $q['for_whom'] ),
	);
	$bad = array();
	if ( mb_strlen( $in['name'] ) < 2 ) {
		$bad['name'] = __( 'Enter your name.', 'frontdesk-care' );
	}
	if ( ! is_email( $in['email'] ) ) {
		$bad['email'] = __( 'Enter an email address like name@example.com.', 'frontdesk-care' );
	}
	$given = (array) $q['consents'];
	foreach ( fdc_consents() as $k => $c ) {
		if ( ! empty( $c['required'] ) && empty( $given[ $k ] ) ) {
			/* translators: %s: consent name */
			$bad[ 'consent-' . $k ] = sprintf( __( 'We need your agreement to “%s” to send this.', 'frontdesk-care' ), $c['label'] );
		}
	}
	$intake = ! empty( $given['health'] ) ? (array) $q['intake'] : array();
	if ( ! empty( $given['health'] ) ) {
		foreach ( (array) fdc_profile( 'intake' ) as $f ) {
			if ( ! empty( $f['required'] ) && empty( $intake[ $f['id'] ] ) ) {
				$bad[ 'intake-' . $f['id'] ] = __( 'Answer this question or turn off sharing health details.', 'frontdesk-care' );
			}
		}
	}
	if ( $bad ) {
		return new WP_Error( 'check', __( 'Check the highlighted answers.', 'frontdesk-care' ), array( 'status' => 400, 'fields' => $bad ) );
	}
	$r = fdc_create_booking( $in );
	if ( is_wp_error( $r ) ) {
		return $r;
	}
	$b = $r['booking'];
	foreach ( fdc_consents() as $k => $c ) {
		fdc_record_consent( $b->id, $k, ! empty( $given[ $k ] ) );
	}
	if ( $intake ) {
		fdc_save_intake( $b, $intake );
	}
	if ( ! empty( $given['reminders'] ) ) {
		$allowed = array_map( 'intval', (array) fdc_setting( 'reminders' ) );
		$chosen  = isset( $q['reminders'] ) ? array_intersect( array_map( 'intval', (array) $q['reminders'] ), $allowed ) : $allowed;
		fdc_plan_reminders( $b, $chosen );
	}
	$note = trim( sanitize_textarea_field( (string) $q['note'] ) );
	if ( $note ) {
		fdc_add_message( $b, 'guest', mb_substr( $note, 0, 2000 ) );
	}
	fdc_audit( $b->id, 'requested', 'web' );
	fdc_notify( 'requested', $b );
	return new WP_REST_Response( array( 'booking' => fdc_public_booking( $b ), 'manage' => fdc_manage_url( $b ), 'reminders' => fdc_reminders( $b->id ) ), 201 );
}

/** Reviews only come from completed bookings. Name shown is first name and initial. */
function fdc_rest_review( WP_REST_Request $q ) {
	$b = fdc_guest( $q );
	if ( is_wp_error( $b ) ) {
		return $b;
	}
	if ( 'completed' !== $b->status ) {
		return new WP_Error( 'state', __( 'You can leave a review once the visit is marked as completed.', 'frontdesk-care' ), array( 'status' => 409 ) );
	}
	$view = fdc_guest_view( $b );
	if ( $view['reviewed'] ) {
		return new WP_Error( 'state', __( 'You have already reviewed this visit.', 'frontdesk-care' ), array( 'status' => 409 ) );
	}
	$rating = (int) $q['rating'];
	$body   = trim( sanitize_textarea_field( (string) $q['body'] ) );
	if ( $rating < 1 || $rating > 5 || mb_strlen( $body ) < 10 ) {
		return new WP_Error( 'review', __( 'Choose 1 to 5 stars and write at least a sentence.', 'frontdesk-care' ), array( 'status' => 400 ) );
	}
	$parts = preg_split( '/\s+/', $b->name );
	$name  = $parts[0] . ( count( $parts ) > 1 ? ' ' . mb_strtoupper( mb_substr( end( $parts ), 0, 1 ) ) . '.' : '' );
	wp_insert_post( array( 'post_type' => 'fdc_review', 'post_status' => fdc_setting( 'auto_reviews' ) ? 'publish' : 'pending', 'post_title' => $name, 'post_content' => mb_substr( $body, 0, 2000 ), 'meta_input' => array( '_fdc_rating' => $rating, '_fdc_provider' => (int) $b->provider_id, '_fdc_booking' => (int) $b->id, '_fdc_sample' => (int) $b->is_sample ) ) );
	delete_transient( 'fdc_rating_0' );
	delete_transient( 'fdc_rating_' . $b->provider_id );
	return fdc_guest_view( $b );
}

/** "List your practice": creates a pending listing for an admin to check. */
function fdc_rest_join( WP_REST_Request $q ) {
	$ok = '' === (string) $q['website'] ? fdc_rate_ok( 'join', 4, 3600 ) : new WP_Error( 'blocked', __( 'The request could not be sent.', 'frontdesk-care' ), array( 'status' => 400 ) );
	if ( is_wp_error( $ok ) ) {
		return $ok;
	}
	$name  = sanitize_text_field( (string) $q['name'] );
	$email = sanitize_email( (string) $q['email'] );
	if ( mb_strlen( $name ) < 2 || ! is_email( $email ) ) {
		return new WP_Error( 'check', __( 'Enter a name and a working email address.', 'frontdesk-care' ), array( 'status' => 400 ) );
	}
	$id = wp_insert_post( array( 'post_type' => 'fdc_provider', 'post_status' => 'pending', 'post_title' => $name, 'post_content' => sanitize_textarea_field( (string) $q['about'] ), 'meta_input' => array( '_fdc_credential' => sanitize_text_field( (string) $q['credential'] ), '_fdc_reg' => sanitize_text_field( (string) $q['reg'] ), '_fdc_contact' => $email, '_fdc_slot' => 30, '_fdc_modes' => array( key( fdc_profile( 'modes' ) ) ) ) ) );
	$city = get_term_by( 'slug', sanitize_title( (string) $q['city'] ), 'fdc_city' );
	if ( $id && $city ) {
		wp_set_object_terms( $id, (int) $city->term_id, 'fdc_city' );
	}
	$inbox = fdc_setting( 'inbox' ) ? fdc_setting( 'inbox' ) : get_option( 'admin_email' );
	fdc_send( $inbox, __( 'New listing to check', 'frontdesk-care' ), array( $name, __( 'Check their registration before you publish it.', 'frontdesk-care' ) ), array( __( 'Open listing', 'frontdesk-care' ), admin_url( 'post.php?action=edit&post=' . (int) $id ) ) );
	return array( 'ok' => true );
}

/* ---------- Staff ---------- */

function fdc_staff_view( $b ) {
	global $wpdb;
	$log = $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . fdc_table( 'audit' ) . ' WHERE booking_id = %d ORDER BY id DESC LIMIT 12', $b->id ) ); // phpcs:ignore WordPress.DB
	$who = fdc_profile( 'for_whom' );
	return array(
		'booking'  => fdc_public_booking( $b ) + array( 'email' => $b->email, 'phone' => $b->phone, 'forWhom' => isset( $who[ $b->for_whom ] ) ? $who[ $b->for_whom ] : '', 'asked' => fdc_when( $b->created_at ) ),
		'intake'   => fdc_read_intake( $b->id ),
		'health'   => fdc_has_consent( $b->id, 'health' ),
		'messages' => fdc_messages( $b->id, 'staff' ),
		'reminders'=> fdc_reminders( $b->id ),
		'consents' => fdc_booking_consents( $b->id ),
		'log'      => array_map( 'fdc_log_row', $log ),
	);
}
function fdc_log_row( $r ) {
	$names = array( 'requested' => 'Request sent', 'opened' => 'Record opened', 'status_confirmed' => 'Confirmed', 'status_declined' => 'Declined', 'status_cancelled' => 'Cancelled', 'status_completed' => 'Marked completed', 'status_no_show' => 'Marked missed', 'message_guest' => 'Message received', 'message_staff' => 'Message sent', 'consent_given' => 'Consent given', 'consent_withdrawn' => 'Consent withdrawn', 'reminder_sent' => 'Reminder sent', 'reminder_failed' => 'Reminder failed to send', 'intake_purged' => 'Old intake answers deleted', 'review_published' => 'Review published', 'review_removed' => 'Review removed', 'erased' => 'Personal data erased' );
	$u     = $r->user_id ? get_userdata( $r->user_id ) : null;
	return array( 'what' => isset( $names[ $r->action ] ) ? $names[ $r->action ] : $r->action, 'detail' => $r->detail, 'who' => $u ? $u->display_name : '', 'when' => fdc_when( $r->created_at ), 'booking' => (int) $r->booking_id );
}
function fdc_scope_sql() {
	$own = fdc_staff_providers();
	if ( null === $own ) {
		return '1=1';
	}
	return $own ? 'provider_id IN (' . implode( ',', array_map( 'intval', $own ) ) . ')' : '1=0';
}
function fdc_rest_overview() {
	global $wpdb;
	$t     = fdc_table( 'bookings' );
	$s     = fdc_scope_sql();
	$tz    = wp_timezone();
	$utc   = new DateTimeZone( 'UTC' );
	$today = new DateTimeImmutable( 'today', $tz );
	$a     = $today->setTimezone( $utc )->format( 'Y-m-d H:i:s' );
	$z     = $today->modify( '+1 day' )->setTimezone( $utc )->format( 'Y-m-d H:i:s' );
	// phpcs:disable WordPress.DB
	return array(
		'requested' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM $t WHERE $s AND status = 'requested'" ),
		'today'     => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $t WHERE $s AND status = 'confirmed' AND starts_at >= %s AND starts_at < %s", $a, $z ) ),
		'unread'    => (int) $wpdb->get_var( 'SELECT COUNT(DISTINCT booking_id) FROM ' . fdc_table( 'messages' ) . " WHERE sender = 'guest' AND read_at IS NULL AND booking_id IN (SELECT id FROM $t WHERE $s)" ),
		'reminders' => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . fdc_table( 'reminders' ) . " WHERE status = 'waiting' AND booking_id IN (SELECT id FROM $t WHERE $s)" ),
		'reviews'   => current_user_can( 'fdc_moderate' ) ? (int) wp_count_posts( 'fdc_review' )->pending : 0,
		'listings'  => current_user_can( 'fdc_moderate' ) ? (int) wp_count_posts( 'fdc_provider' )->pending : 0,
	);
	// phpcs:enable
}
function fdc_rest_staff_list( $q ) {
	global $wpdb;
	$t     = fdc_table( 'bookings' );
	$m     = fdc_table( 'messages' );
	$s     = fdc_scope_sql();
	$view  = sanitize_key( (string) $q['view'] );
	$where = "status = 'requested'";
	$order = 'starts_at ASC';
	if ( 'schedule' === $view ) {
		$where = $wpdb->prepare( "status IN ('confirmed','completed','no_show') AND starts_at >= %s", gmdate( 'Y-m-d H:i:s', time() - DAY_IN_SECONDS ) );
	} elseif ( 'messages' === $view ) {
		$where = "id IN (SELECT booking_id FROM $m)";
		$order = "(SELECT MAX(id) FROM $m WHERE booking_id = $t.id) DESC";
	} elseif ( 'all' === $view ) {
		$where = '1=1';
		$order = 'id DESC';
		if ( $q['q'] ) {
			$like  = '%' . $wpdb->esc_like( sanitize_text_field( $q['q'] ) ) . '%';
			$where = $wpdb->prepare( '(name LIKE %s OR ref LIKE %s OR email LIKE %s)', $like, $like, $like );
		}
	}
	$rows = $wpdb->get_results( "SELECT *, (SELECT COUNT(*) FROM $m WHERE booking_id = $t.id AND sender = 'guest' AND read_at IS NULL) AS unread FROM $t WHERE $s AND $where ORDER BY $order LIMIT 100" ); // phpcs:ignore WordPress.DB
	return array( 'bookings' => array_map( function ( $b ) {
		return fdc_public_booking( $b ) + array( 'unread' => (int) $b->unread, 'asked' => fdc_when( $b->created_at ) );
	}, $rows ) );
}
function fdc_rest_log() {
	global $wpdb;
	return array( 'log' => array_map( 'fdc_log_row', $wpdb->get_results( 'SELECT * FROM ' . fdc_table( 'audit' ) . ' ORDER BY id DESC LIMIT 100' ) ) ); // phpcs:ignore WordPress.DB
}
