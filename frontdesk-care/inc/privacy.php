<?php
/** Plugs into Tools > Export / Erase Personal Data, and suggests privacy policy text. */
defined( 'ABSPATH' ) || exit;
// phpcs:disable WordPress.DB

add_filter( 'wp_privacy_personal_data_exporters', function ( $e ) {
	$e['frontdesk-care'] = array( 'exporter_friendly_name' => 'Frontdesk Care bookings', 'callback' => function ( $email ) {
		global $wpdb;
		$out = array();
		foreach ( $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . fdc_table( 'bookings' ) . ' WHERE email = %s', $email ) ) as $b ) {
			$d = array( array( 'name' => 'Reference', 'value' => $b->ref ), array( 'name' => 'Booking', 'value' => fdc_booking_line( $b ) ), array( 'name' => 'Name', 'value' => $b->name ), array( 'name' => 'Phone', 'value' => $b->phone ), array( 'name' => 'Status', 'value' => $b->status ) );
			foreach ( fdc_read_intake( $b->id ) as $q ) {
				$d[] = array( 'name' => $q['label'], 'value' => $q['answer'] );
			}
			foreach ( fdc_messages( $b->id ) as $m ) {
				$d[] = array( 'name' => 'Message, ' . $m['when'], 'value' => $m['body'] );
			}
			foreach ( fdc_booking_consents( $b->id ) as $c ) {
				$d[] = array( 'name' => 'Consent: ' . $c['label'], 'value' => ( $c['granted'] ? 'Yes' : 'No' ) . ', ' . $c['when'] );
			}
			$out[] = array( 'group_id' => 'fdc', 'group_label' => 'Bookings', 'item_id' => 'fdc-' . $b->id, 'data' => $d );
		}
		return array( 'data' => $out, 'done' => true );
	} );
	return $e;
} );

add_filter( 'wp_privacy_personal_data_erasers', function ( $e ) {
	$e['frontdesk-care'] = array( 'eraser_friendly_name' => 'Frontdesk Care bookings', 'callback' => function ( $email ) {
		global $wpdb;
		$n = 0;
		foreach ( $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . fdc_table( 'bookings' ) . ' WHERE email = %s', $email ) ) as $b ) {
			foreach ( array( 'intake', 'messages', 'reminders' ) as $t ) {
				$wpdb->delete( fdc_table( $t ), array( 'booking_id' => $b->id ) );
			}
			if ( in_array( $b->status, array( 'requested', 'confirmed' ), true ) ) {
				fdc_set_status( $b, 'cancelled', 'erased' );
			}
			$wpdb->update( fdc_table( 'bookings' ), array( 'name' => 'Erased', 'email' => '', 'phone' => '', 'user_id' => 0, 'token_hash' => hash( 'sha256', random_bytes( 16 ) ) ), array( 'id' => $b->id ) );
			fdc_audit( $b->id, 'erased' );
			++$n;
		}
		return array( 'items_removed' => $n, 'items_retained' => false, 'messages' => array(), 'done' => true );
	} );
	return $e;
} );

add_action( 'admin_init', function () {
	if ( function_exists( 'wp_add_privacy_policy_content' ) ) {
		wp_add_privacy_policy_content( 'Frontdesk Care', wp_kses_post( '<p>When you send a booking request we store your name, contact details, the time you asked for, what you agreed to and any messages. Health answers are optional, encrypted, shown only to the person you book and their coordinators, and deleted ' . (int) fdc_setting( 'retention' ) . ' days after the visit. Emails from us never include health details.</p>' ) );
	}
} );
