<?php
/**
 * Reports against spaces and reviews.
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Report reasons.
 *
 * @return array<string,string>
 */
function spw_report_reasons() {
	return array(
		'not-theirs' => __( 'Host does not seem to control this space', 'spotwren' ),
		'misleading' => __( 'Photos or details are misleading', 'spotwren' ),
		'unsafe'     => __( 'Unsafe or illegal to park here', 'spotwren' ),
		'no-access'  => __( 'Could not access the booked space', 'spotwren' ),
		'offsite'    => __( 'Asked to pay or talk off the platform', 'spotwren' ),
		'abusive'    => __( 'Abusive or fake review', 'spotwren' ),
		'other'      => __( 'Something else', 'spotwren' ),
	);
}

/**
 * AJAX: file a report. Signed-out visitors may report too; rate-limited per IP hash.
 */
function spw_ajax_report() {
	check_ajax_referer( 'spw_ajax', 'nonce' );
	$type   = isset( $_POST['object_type'] ) && 'review' === $_POST['object_type'] ? 'review' : 'space';
	$id     = isset( $_POST['object_id'] ) ? absint( $_POST['object_id'] ) : 0;
	$reason = isset( $_POST['reason'] ) ? sanitize_key( wp_unslash( $_POST['reason'] ) ) : '';
	$detail = isset( $_POST['details'] ) ? sanitize_textarea_field( wp_unslash( $_POST['details'] ) ) : '';
	if ( ! $id || ! isset( spw_report_reasons()[ $reason ] ) ) {
		wp_send_json_error( array( 'message' => __( 'Choose a reason.', 'spotwren' ) ) );
	}
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'spw_rep_' . md5( $ip . wp_salt() );
	if ( (int) get_transient( $key ) >= 5 ) {
		wp_send_json_error( array( 'message' => __( 'Too many reports. Try again later.', 'spotwren' ) ) );
	}
	set_transient( $key, (int) get_transient( $key ) + 1, HOUR_IN_SECONDS );
	global $wpdb;
	$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		spw_table( 'reports' ),
		array(
			'object_type' => $type,
			'object_id'   => $id,
			'reporter_id' => get_current_user_id(),
			'reason'      => $reason,
			'details'     => mb_substr( $detail, 0, 1000 ),
			'created_at'  => spw_now(),
		)
	);
	wp_send_json_success( array( 'message' => spw_notice_texts()['reported'] ) );
}
add_action( 'wp_ajax_spw_report', 'spw_ajax_report' );
add_action( 'wp_ajax_nopriv_spw_report', 'spw_ajax_report' );

/**
 * Report dialog markup (printed once in the footer).
 */
add_action(
	'wp_footer',
	function () {
		?>
		<dialog class="spw-dialog" id="spw-report" aria-labelledby="spw-report-title">
			<form method="dialog" class="spw-report-form">
				<h2 id="spw-report-title"><?php esc_html_e( 'Report to moderators', 'spotwren' ); ?></h2>
				<input type="hidden" name="object_type" value="space"><input type="hidden" name="object_id" value="0">
				<?php foreach ( spw_report_reasons() as $k => $label ) : ?>
					<label class="spw-radio"><input type="radio" name="reason" value="<?php echo esc_attr( $k ); ?>" required> <?php echo esc_html( $label ); ?></label>
				<?php endforeach; ?>
				<p class="spw-field"><label for="spw-report-details"><?php esc_html_e( 'Details', 'spotwren' ); ?> <span class="spw-opt"><?php esc_html_e( 'optional', 'spotwren' ); ?></span></label><textarea id="spw-report-details" name="details" rows="3" maxlength="1000"></textarea></p>
				<p class="spw-report-status" role="status"></p>
				<div class="spw-dialog__actions"><button class="btn btn--ghost" value="cancel" formnovalidate><?php esc_html_e( 'Cancel', 'spotwren' ); ?></button><button class="btn btn--primary" value="send"><?php esc_html_e( 'Send report', 'spotwren' ); ?></button></div>
			</form>
		</dialog>
		<?php
	}
);
