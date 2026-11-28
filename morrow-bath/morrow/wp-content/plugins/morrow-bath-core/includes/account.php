<?php
/**
 * My account → "Refills & consultations": the customer's refill reminders
 * (change interval, pause, resume, stop) and consultations (cancel upcoming).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function morrow_account_endpoints() {
	add_rewrite_endpoint( 'refills', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'morrow_account_endpoints' );

function morrow_account_query_vars( $vars ) {
	$vars['refills'] = 'refills';
	return $vars;
}
add_filter( 'woocommerce_get_query_vars', 'morrow_account_query_vars' );

function morrow_account_menu( $items ) {
	$new = array();
	foreach ( $items as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'orders' === $key ) {
			$new['refills'] = 'Refills & consultations';
		}
	}
	if ( ! isset( $new['refills'] ) ) {
		$new['refills'] = 'Refills & consultations';
	}
	return $new;
}
add_filter( 'woocommerce_account_menu_items', 'morrow_account_menu' );

function morrow_account_title( $title ) {
	return 'Refills & consultations';
}
add_filter( 'woocommerce_endpoint_refills_title', 'morrow_account_title' );

/** Rows that belong to the logged-in customer (matched by user id or email). */
function morrow_account_rows( $table, $order_by ) {
	global $wpdb;
	$user = wp_get_current_user();
	$t    = morrow_table( $table );
	return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE user_id = %d OR email = %s ORDER BY $order_by", $user->ID, $user->user_email ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

function morrow_account_owns( $row ) {
	$user = wp_get_current_user();
	return $row && $user->exists() && ( (int) $row['user_id'] === $user->ID || strtolower( $row['email'] ) === strtolower( $user->user_email ) );
}

function morrow_account_handle_post() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['morrow_account_action'] ) || ! is_user_logged_in() ) {
		return;
	}
	$action = sanitize_key( wp_unslash( $_POST['morrow_account_action'] ) );
	$id     = absint( $_POST['id'] ?? 0 );
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_mbnonce'] ?? '' ) ), 'morrow_account_' . $action . '_' . $id ) ) {
		wc_add_notice( 'That link expired. Please try again.', 'error' );
		return;
	}
	global $wpdb;
	$rt = morrow_table( 'refill_reminders' );

	if ( 'cancel_consult' === $action ) {
		$c = morrow_get_consult( $id );
		if ( ! morrow_account_owns( $c ) || ! in_array( $c['status'], array( 'pending', 'confirmed' ), true ) ) {
			wc_add_notice( 'That consultation can no longer be changed.', 'error' );
		} elseif ( strtotime( $c['consult_date'] . ' ' . $c['time_slot'] ) - current_time( 'timestamp' ) < DAY_IN_SECONDS ) { // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested
			wc_add_notice( 'Consultations within 24 hours can\'t be cancelled online. Please reply to your confirmation email.', 'error' );
		} else {
			morrow_set_consult_status( $id, 'cancelled' );
			wc_add_notice( 'Your consultation was cancelled. We have emailed you a confirmation.' );
		}
	} elseif ( in_array( $action, array( 'pause_reminder', 'resume_reminder', 'stop_reminder', 'interval_reminder' ), true ) ) {
		$r = morrow_reminder_get( $id );
		if ( ! morrow_account_owns( $r ) ) {
			wc_add_notice( 'Reminder not found.', 'error' );
		} elseif ( 'interval_reminder' === $action ) {
			$days = absint( $_POST['interval'] ?? 0 );
			if ( isset( morrow_reminder_intervals()[ $days ] ) ) {
				$next = ( new DateTimeImmutable( 'today', wp_timezone() ) )->modify( '+' . $days . ' days' )->format( 'Y-m-d' );
				$wpdb->update( $rt, array( 'interval_days' => $days, 'next_send' => $next, 'status' => 'active' ), array( 'id' => $id ) );
				wc_add_notice( 'Reminder updated: next email on ' . morrow_date_label( $next ) . '.' );
			}
		} else {
			$map = array(
				'pause_reminder'  => 'paused',
				'resume_reminder' => 'active',
				'stop_reminder'   => 'stopped',
			);
			$data = array( 'status' => $map[ $action ] );
			if ( 'resume_reminder' === $action && $r['next_send'] < current_time( 'Y-m-d' ) ) {
				$data['next_send'] = ( new DateTimeImmutable( 'today', wp_timezone() ) )->modify( '+' . (int) $r['interval_days'] . ' days' )->format( 'Y-m-d' );
			}
			$wpdb->update( $rt, $data, array( 'id' => $id ) );
			wc_add_notice( 'Reminder ' . ( 'active' === $map[ $action ] ? 'resumed' : $map[ $action ] ) . '.' );
		}
	}
	wp_safe_redirect( wc_get_account_endpoint_url( 'refills' ) );
	exit;
}
add_action( 'template_redirect', 'morrow_account_handle_post' );

function morrow_account_button( $action, $id, $label, $class = 'button', $extra = '' ) {
	return '<form method="post" class="mb-inline-form">' . $extra
		. '<input type="hidden" name="morrow_account_action" value="' . esc_attr( $action ) . '"><input type="hidden" name="id" value="' . (int) $id . '">'
		. wp_nonce_field( 'morrow_account_' . $action . '_' . $id, '_mbnonce', false, false )
		. '<button type="submit" class="' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>';
}

function morrow_account_content() {
	$reminders = morrow_account_rows( 'refill_reminders', "FIELD(status,'active','paused','stopped'), next_send ASC" );
	$consults  = morrow_account_rows( 'consultations', 'consult_date DESC, time_slot DESC' );
	$sessions  = morrow_consult_sessions();
	$statuses  = morrow_consult_statuses();
	$today     = current_time( 'Y-m-d' );

	echo '<section class="mb-account"><h2>Refill reminders</h2>';
	$reminders = array_filter(
		$reminders,
		function ( $r ) {
			return 'stopped' !== $r['status'];
		}
	);
	if ( ! $reminders ) {
		echo '<p class="mb-empty">No refill reminders yet. Look for <b>“Remind me to refill”</b> on any refillable product, or tick the box at checkout.</p>';
	} else {
		echo '<table class="shop_table shop_table_responsive mb-table"><thead><tr><th>Product</th><th>Rhythm</th><th>Next email</th><th>Status</th><th></th></tr></thead><tbody>';
		foreach ( $reminders as $r ) {
			$product = wc_get_product( $r['product_id'] );
			$name    = $product ? '<a href="' . esc_url( get_permalink( $product->get_id() ) ) . '">' . esc_html( $product->get_name() ) . '</a>' : 'Product removed';
			$select  = '<select name="interval" aria-label="Reminder rhythm" onchange="this.form.submit()">';
			foreach ( morrow_reminder_intervals() as $n => $label ) {
				$select .= '<option value="' . (int) $n . '"' . selected( (int) $r['interval_days'], $n, false ) . '>' . esc_html( $label ) . '</option>';
			}
			$select .= '</select>';
			echo '<tr><td data-title="Product">' . $name . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput
			echo '<td data-title="Rhythm">' . morrow_account_button( 'interval_reminder', $r['id'], 'Save', 'button mb-noscript', $select ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput
			echo '<td data-title="Next email">' . ( 'active' === $r['status'] ? esc_html( morrow_date_label( $r['next_send'] ) ) : '—' ) . '</td>';
			echo '<td data-title="Status"><span class="mb-pill mb-pill--' . esc_attr( $r['status'] ) . '">' . esc_html( morrow_reminder_statuses()[ $r['status'] ] ?? $r['status'] ) . '</span></td><td class="mb-actions">';
			echo 'active' === $r['status'] ? morrow_account_button( 'pause_reminder', $r['id'], 'Pause', 'button mb-ghost' ) : morrow_account_button( 'resume_reminder', $r['id'], 'Resume', 'button mb-ghost' ); // phpcs:ignore WordPress.Security.EscapeOutput
			echo morrow_account_button( 'stop_reminder', $r['id'], 'Stop', 'button mb-ghost' ); // phpcs:ignore WordPress.Security.EscapeOutput
			echo '</td></tr>';
		}
		echo '</tbody></table>';
	}

	echo '<h2>Consultations</h2>';
	if ( ! $consults ) {
		echo '<p class="mb-empty">You have not booked a refill consultation yet. <a href="' . esc_url( morrow_page_url( 'refill-consultation' ) ) . '">Book a free routine reset →</a></p>';
	} else {
		echo '<table class="shop_table shop_table_responsive mb-table"><thead><tr><th>Reference</th><th>Session</th><th>When</th><th>Status</th><th></th></tr></thead><tbody>';
		foreach ( $consults as $c ) {
			$upcoming = $c['consult_date'] >= $today && in_array( $c['status'], array( 'pending', 'confirmed' ), true );
			echo '<tr><td data-title="Reference">' . esc_html( $c['reference'] ) . '</td>';
			echo '<td data-title="Session">' . esc_html( $sessions[ $c['session_type'] ][0] ?? $c['session_type'] ) . '</td>';
			echo '<td data-title="When">' . esc_html( morrow_date_label( $c['consult_date'] ) . ', ' . morrow_time_label( $c['time_slot'] ) ) . '</td>';
			echo '<td data-title="Status"><span class="mb-pill mb-pill--' . esc_attr( $c['status'] ) . '">' . esc_html( $statuses[ $c['status'] ] ?? $c['status'] ) . '</span></td><td class="mb-actions">';
			if ( $upcoming ) {
				echo morrow_account_button( 'cancel_consult', $c['id'], 'Cancel', 'button mb-ghost' ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</td></tr>';
		}
		echo '</tbody></table>';
	}
	echo '<p><a class="button" href="' . esc_url( morrow_page_url( 'refill-consultation' ) ) . '">Book a consultation</a></p></section>';
}
add_action( 'woocommerce_account_refills_endpoint', 'morrow_account_content' );
