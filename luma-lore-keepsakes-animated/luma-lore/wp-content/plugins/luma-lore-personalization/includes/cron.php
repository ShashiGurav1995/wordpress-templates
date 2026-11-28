<?php
/**
 * Daily job: email gift reminders whose nudge date is today, and remind the studio about
 * proofs that have waited on a customer for more than three days.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'llp_daily', 'llp_run_daily' );

function llp_schedule_cron() {
	if ( ! wp_next_scheduled( 'llp_daily' ) ) {
		wp_schedule_event( strtotime( 'tomorrow 08:00' ) - (int) ( get_option( 'gmt_offset' ) * HOUR_IN_SECONDS ), 'daily', 'llp_daily' );
	}
}
add_action( 'init', 'llp_schedule_cron' );

/** Next occurrence (today or later) of month/day; Feb 29 falls back to Feb 28 in common years. */
function llp_next_occurrence( $month, $day, DateTimeImmutable $from ) {
	foreach ( array( (int) $from->format( 'Y' ), (int) $from->format( 'Y' ) + 1 ) as $y ) {
		$d = checkdate( $month, $day, $y ) ? $day : 28;
		$c = $from->setDate( $y, $month, $d );
		if ( $c >= $from ) return $c;
	}
	return null;
}

function llp_due_reminders( DateTimeImmutable $today ) {
	global $wpdb;
	$rows = $wpdb->get_results( "SELECT * FROM " . llp_table( 'reminders' ) . " WHERE status='active'" );
	$due  = array();
	foreach ( $rows as $r ) {
		$next = llp_next_occurrence( (int) $r->occ_month, (int) $r->occ_day, $today );
		if ( ! $next ) continue;
		$days = (int) $today->diff( $next )->days;
		// Due when we're inside the window and haven't nudged for this year's occurrence yet.
		if ( $days <= (int) $r->days_before && ( ! $r->last_sent || $r->last_sent < $next->modify( '-60 days' )->format( 'Y-m-d' ) ) ) {
			$r->next_date = $next;
			$r->days_left = $days;
			$due[]        = $r;
		}
	}
	return $due;
}

function llp_run_daily() {
	global $wpdb;
	$today = llp_today();
	$sent  = 0;
	foreach ( llp_due_reminders( $today ) as $r ) {
		$ideas = wc_get_products( array( 'limit' => 3, 'status' => 'publish', 'orderby' => 'rand' ) );
		$lines = array(
			sprintf( 'Hi%s,', $r->name ? ' ' . $r->name : '' ),
			'',
			sprintf( 'A gentle nudge: %s’s %s is on %s (%s).', $r->recipient, strtolower( llp_occasion_label( $r->occasion ) ), date_i18n( 'F j', $r->next_date->getTimestamp() ), 0 === $r->days_left ? 'today' : sprintf( _n( 'in %d day', 'in %d days', $r->days_left, 'luma-lore-personalization' ), $r->days_left ) ),
			'Personalized pieces take 3–5 days to make and ship, so now is a lovely time to choose.',
			'',
			'A few ideas:',
		);
		foreach ( $ideas as $p ) $lines[] = '  • ' . $p->get_name() . ' — ' . get_permalink( $p->get_id() );
		$lines[] = '';
		$lines[] = 'Stuck? Book a free 15-minute Gift Concierge chat: ' . llp_page_url( 'gift-concierge', '/gift-concierge/' );
		$lines[] = 'Stop this reminder: ' . add_query_arg( 'llp_stop_reminder', $r->token, home_url( '/' ) );
		llp_mail( $r->email, sprintf( __( 'Coming up: %s’s %s', 'luma-lore-personalization' ), $r->recipient, strtolower( llp_occasion_label( $r->occasion ) ) ), $lines );
		$wpdb->update( llp_table( 'reminders' ), array( 'last_sent' => $today->format( 'Y-m-d' ) ), array( 'id' => $r->id ) );
		$sent++;
	}

	$stale = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM " . llp_table( 'proofs' ) . " WHERE status='sent' AND updated_at < %s", $today->modify( '-3 days' )->format( 'Y-m-d H:i:s' ) ) );
	if ( $stale ) {
		llp_mail( llp_notify_email(), sprintf( '%d proof(s) waiting on customers for 3+ days', $stale ), array( 'Consider a friendly follow-up:', admin_url( 'admin.php?page=llp-proofs&status=sent' ) ) );
	}
	update_option( 'llp_last_daily', array( 'time' => llp_now(), 'reminders' => $sent, 'stale_proofs' => $stale ), false );
	return $sent;
}
