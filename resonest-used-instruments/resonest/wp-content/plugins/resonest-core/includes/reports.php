<?php
/**
 * Reports: anyone signed in can flag a listing, service, member or review for moderators.
 *
 * @package ResonestCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Report reasons.
 *
 * @return array
 */
function resonest_report_reasons() {
	return array(
		'misdescribed' => __( 'Not as described or misleading photos', 'resonest-core' ),
		'stolen'       => __( 'May be stolen', 'resonest-core' ),
		'scam'         => __( 'Asks to pay or talk off Resonest', 'resonest-core' ),
		'counterfeit'  => __( 'Fake or counterfeit', 'resonest-core' ),
		'prohibited'   => __( 'Not allowed on Resonest', 'resonest-core' ),
		'abuse'        => __( 'Rude or abusive', 'resonest-core' ),
		'other'        => __( 'Something else', 'resonest-core' ),
	);
}

/**
 * Report form (collapsed).
 *
 * @param string $type    listing|service|member.
 * @param int    $id      Object ID.
 */
function resonest_report_form( $type, $id ) {
	if ( ! is_user_logged_in() ) {
		return;
	}
	?>
	<details class="rn-report">
		<summary><?php esc_html_e( 'Report this', 'resonest-core' ); ?></summary>
		<form class="rn-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="resonest_report">
			<input type="hidden" name="type" value="<?php echo esc_attr( $type ); ?>">
			<input type="hidden" name="id" value="<?php echo esc_attr( $id ); ?>">
			<?php wp_nonce_field( 'resonest_report', 'rn_nonce' ); ?>
			<p class="rn-field"><label for="rn-reason-<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Reason', 'resonest-core' ); ?></label>
				<select id="rn-reason-<?php echo esc_attr( $id ); ?>" name="reason"><?php foreach ( resonest_report_reasons() as $k => $v ) { printf( '<option value="%1$s">%2$s</option>', esc_attr( $k ), esc_html( $v ) ); } ?></select></p>
			<p class="rn-field"><label for="rn-rdetails-<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Details', 'resonest-core' ); ?></label>
				<textarea id="rn-rdetails-<?php echo esc_attr( $id ); ?>" name="details" rows="2" maxlength="800"></textarea></p>
			<button type="submit" class="rn-btn rn-btn--small"><?php esc_html_e( 'Send report', 'resonest-core' ); ?></button>
		</form>
	</details>
	<?php
}

/**
 * Save a report.
 */
function resonest_handle_report() {
	global $wpdb;
	if ( ! is_user_logged_in() || ! isset( $_POST['rn_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_nonce'] ) ), 'resonest_report' ) ) {
		resonest_back();
	}
	if ( ! resonest_rate_ok( 'report', 10, HOUR_IN_SECONDS ) ) {
		resonest_notice( __( 'You have sent several reports already. Our team is looking at them.', 'resonest-core' ), 'info' );
		resonest_back();
	}
	$type   = isset( $_POST['type'] ) ? sanitize_key( $_POST['type'] ) : '';
	$id     = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	$reason = isset( $_POST['reason'] ) ? sanitize_key( $_POST['reason'] ) : 'other';
	if ( ! in_array( $type, array( 'listing', 'service', 'member' ), true ) || ! $id || ! isset( resonest_report_reasons()[ $reason ] ) ) {
		resonest_back();
	}
	$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		resonest_table( 'reports' ),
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
	foreach ( resonest_moderator_emails() as $email ) {
		resonest_mail(
			$email,
			__( 'New report', 'resonest-core' ),
			__( 'Something was reported', 'resonest-core' ),
			array( resonest_report_reasons()[ $reason ] ),
			array( __( 'Open reports', 'resonest-core' ), admin_url( 'admin.php?page=resonest&tab=reports' ) )
		);
	}
	resonest_notice( __( 'Thanks. A moderator will look at your report within one working day.', 'resonest-core' ) );
	resonest_back();
}
add_action( 'admin_post_resonest_report', 'resonest_handle_report' );

/**
 * Open report count.
 *
 * @return int
 */
function resonest_open_reports() {
	global $wpdb;
	return (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . resonest_table( 'reports' ) . " WHERE status = 'open'" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
}
