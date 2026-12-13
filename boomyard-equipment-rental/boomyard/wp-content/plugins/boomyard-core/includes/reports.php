<?php
/**
 * Reports: anyone signed in can flag a listing, service, member or review for moderators.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Report reasons.
 *
 * @return array
 */
function boomyard_report_reasons() {
	return array(
		'misdescribed' => __( 'Not as described or misleading photos', 'boomyard-core' ),
		'stolen'       => __( 'May be stolen', 'boomyard-core' ),
		'scam'         => __( 'Asks to pay or talk off Boomyard', 'boomyard-core' ),
		'counterfeit'  => __( 'Fake or counterfeit', 'boomyard-core' ),
		'prohibited'   => __( 'Not allowed on Boomyard', 'boomyard-core' ),
		'abuse'        => __( 'Rude or abusive', 'boomyard-core' ),
		'other'        => __( 'Something else', 'boomyard-core' ),
	);
}

/**
 * Report form (collapsed).
 *
 * @param string $type    listing|service|member.
 * @param int    $id      Object ID.
 */
function boomyard_report_form( $type, $id ) {
	if ( ! is_user_logged_in() ) {
		return;
	}
	?>
	<details class="by-report">
		<summary><?php esc_html_e( 'Report this', 'boomyard-core' ); ?></summary>
		<form class="by-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="boomyard_report">
			<input type="hidden" name="type" value="<?php echo esc_attr( $type ); ?>">
			<input type="hidden" name="id" value="<?php echo esc_attr( $id ); ?>">
			<?php wp_nonce_field( 'boomyard_report', 'by_nonce' ); ?>
			<p class="by-field"><label for="by-reason-<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Reason', 'boomyard-core' ); ?></label>
				<select id="by-reason-<?php echo esc_attr( $id ); ?>" name="reason"><?php foreach ( boomyard_report_reasons() as $k => $v ) { printf( '<option value="%1$s">%2$s</option>', esc_attr( $k ), esc_html( $v ) ); } ?></select></p>
			<p class="by-field"><label for="by-rdetails-<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Details', 'boomyard-core' ); ?></label>
				<textarea id="by-rdetails-<?php echo esc_attr( $id ); ?>" name="details" rows="2" maxlength="800"></textarea></p>
			<button type="submit" class="by-btn by-btn--small"><?php esc_html_e( 'Send report', 'boomyard-core' ); ?></button>
		</form>
	</details>
	<?php
}

/**
 * Save a report.
 */
function boomyard_handle_report() {
	global $wpdb;
	if ( ! is_user_logged_in() || ! isset( $_POST['by_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_nonce'] ) ), 'boomyard_report' ) ) {
		boomyard_back();
	}
	if ( ! boomyard_rate_ok( 'report', 10, HOUR_IN_SECONDS ) ) {
		boomyard_notice( __( 'You have sent several reports already. Our team is looking at them.', 'boomyard-core' ), 'info' );
		boomyard_back();
	}
	$type   = isset( $_POST['type'] ) ? sanitize_key( $_POST['type'] ) : '';
	$id     = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	$reason = isset( $_POST['reason'] ) ? sanitize_key( $_POST['reason'] ) : 'other';
	if ( ! in_array( $type, array( 'listing', 'service', 'member' ), true ) || ! $id || ! isset( boomyard_report_reasons()[ $reason ] ) ) {
		boomyard_back();
	}
	$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		boomyard_table( 'reports' ),
		array(
			'object_type' => $type,
			'object_id'   => $id,
			'reporter_id' => get_current_user_id(),
			'reason'      => $reason,
			'details'     => isset( $_POST['details'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['details'] ) ), 0, 800 ) : '',
			'status'      => 'open',
			'created_at'  => current_time( 'mysql', true ),
		)
	);
	foreach ( boomyard_moderator_emails() as $email ) {
		boomyard_mail(
			$email,
			__( 'New report', 'boomyard-core' ),
			__( 'Something was reported', 'boomyard-core' ),
			array( boomyard_report_reasons()[ $reason ] ),
			array( __( 'Open reports', 'boomyard-core' ), admin_url( 'admin.php?page=boomyard&tab=reports' ) )
		);
	}
	boomyard_notice( __( 'Thanks. A moderator will look at your report within one working day.', 'boomyard-core' ) );
	boomyard_back();
}
add_action( 'admin_post_boomyard_report', 'boomyard_handle_report' );

/**
 * Open report count.
 *
 * @return int
 */
function boomyard_open_reports() {
	global $wpdb;
	return (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . boomyard_table( 'reports' ) . " WHERE status = 'open'" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
}
