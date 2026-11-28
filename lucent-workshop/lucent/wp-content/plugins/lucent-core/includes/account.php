<?php
/**
 * My Account → Workshops tab: a customer's bookings, with self-service cancel.
 *
 * @package Lucent_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function lucent_core_register_account_endpoint() {
	add_rewrite_endpoint( 'workshops', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'lucent_core_register_account_endpoint' );

add_filter( 'woocommerce_get_query_vars', static function ( $vars ) {
	$vars['workshops'] = 'workshops';
	return $vars;
} );

add_filter( 'woocommerce_account_menu_items', static function ( $items ) {
	$new = array();
	foreach ( $items as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'orders' === $key ) {
			$new['workshops'] = __( 'Workshops', 'lucent-core' );
		}
	}
	if ( ! isset( $new['workshops'] ) ) {
		$new['workshops'] = __( 'Workshops', 'lucent-core' );
	}
	return $new;
} );

add_filter( 'woocommerce_endpoint_workshops_title', static function () {
	return __( 'Workshop bookings', 'lucent-core' );
} );

/**
 * Bookings that belong to a user (by account or by the account email).
 */
function lucent_core_user_bookings( $user_id ) {
	global $wpdb;
	$user = get_userdata( $user_id );
	if ( ! $user ) {
		return array();
	}
	$b = lucent_core_table( 'bookings' );
	$w = lucent_core_table( 'workshops' );
	return (array) $wpdb->get_results( $wpdb->prepare( "SELECT b.*, w.title AS workshop_title, w.start_time FROM {$b} b LEFT JOIN {$w} w ON w.id = b.workshop_id WHERE b.user_id = %d OR b.email = %s ORDER BY b.session_date DESC, b.id DESC", $user_id, $user->user_email ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/** Can the guest still cancel this booking themselves (48h rule)? */
function lucent_core_can_self_cancel( $b ) {
	if ( ! in_array( $b->status, array( 'pending', 'confirmed' ), true ) ) {
		return false;
	}
	$start = new DateTimeImmutable( $b->session_date . ' ' . ( $b->start_time ? $b->start_time : '00:00:00' ), wp_timezone() );
	return $start->getTimestamp() - time() > 48 * HOUR_IN_SECONDS;
}

add_action( 'woocommerce_account_workshops_endpoint', 'lucent_core_account_workshops' );
function lucent_core_account_workshops() {
	$rows     = lucent_core_user_bookings( get_current_user_id() );
	$statuses = lucent_core_booking_statuses();
	echo lucent_core_render_notice( array( 'booking_cancelled', 'invalid' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	if ( ! $rows ) {
		echo '<div class="woocommerce-info">' . esc_html__( 'You have not booked a workshop yet.', 'lucent-core' ) . ' <a class="button" href="' . esc_url( home_url( '/workshops/' ) ) . '">' . esc_html__( 'See workshop dates', 'lucent-core' ) . '</a></div>';
		return;
	}
	?>
	<table class="woocommerce-orders-table shop_table shop_table_responsive lucent-bookings-table">
		<thead><tr>
			<th><?php esc_html_e( 'Reference', 'lucent-core' ); ?></th>
			<th><?php esc_html_e( 'Workshop', 'lucent-core' ); ?></th>
			<th><?php esc_html_e( 'When', 'lucent-core' ); ?></th>
			<th><?php esc_html_e( 'Seats', 'lucent-core' ); ?></th>
			<th><?php esc_html_e( 'Status', 'lucent-core' ); ?></th>
			<th><span class="screen-reader-text"><?php esc_html_e( 'Actions', 'lucent-core' ); ?></span></th>
		</tr></thead>
		<tbody>
		<?php foreach ( $rows as $b ) : ?>
			<tr>
				<td data-title="<?php esc_attr_e( 'Reference', 'lucent-core' ); ?>"><strong><?php echo esc_html( $b->ref ); ?></strong></td>
				<td data-title="<?php esc_attr_e( 'Workshop', 'lucent-core' ); ?>"><?php echo esc_html( $b->workshop_title ); ?></td>
				<td data-title="<?php esc_attr_e( 'When', 'lucent-core' ); ?>"><?php echo esc_html( lucent_core_booking_when( $b ) ); ?></td>
				<td data-title="<?php esc_attr_e( 'Seats', 'lucent-core' ); ?>"><?php echo esc_html( $b->seats ); ?> · <?php echo esc_html( lucent_core_money( $b->total ) ); ?></td>
				<td data-title="<?php esc_attr_e( 'Status', 'lucent-core' ); ?>"><span class="lucent-status lucent-status--<?php echo esc_attr( $b->status ); ?>"><?php echo esc_html( $statuses[ $b->status ] ?? $b->status ); ?></span></td>
				<td>
					<?php if ( lucent_core_can_self_cancel( $b ) ) : ?>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Cancel this booking?', 'lucent-core' ) ); ?>');">
							<input type="hidden" name="action" value="lucent_cancel_booking">
							<input type="hidden" name="booking" value="<?php echo esc_attr( $b->id ); ?>">
							<?php wp_nonce_field( 'lucent_cancel_' . $b->id, 'lucent_nonce' ); ?>
							<button type="submit" class="button button--light lucent-btn-small"><?php esc_html_e( 'Cancel', 'lucent-core' ); ?></button>
						</form>
					<?php endif; ?>
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	<p class="lucent-small"><?php esc_html_e( 'You can cancel up to 48 hours before a session. For later changes, please contact the studio.', 'lucent-core' ); ?></p>
	<?php
}

add_action( 'admin_post_lucent_cancel_booking', 'lucent_core_handle_self_cancel' );
function lucent_core_handle_self_cancel() {
	$id = isset( $_POST['booking'] ) ? absint( $_POST['booking'] ) : 0;
	if ( ! $id || ! isset( $_POST['lucent_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lucent_nonce'] ) ), 'lucent_cancel_' . $id ) ) {
		lucent_core_redirect_notice( 'invalid' );
	}
	$user = wp_get_current_user();
	$b    = lucent_core_get_booking( $id );
	$mine = $b && ( (int) $b->user_id === $user->ID || 0 === strcasecmp( $b->email, $user->user_email ) );
	if ( ! $mine || ! lucent_core_can_self_cancel( $b ) ) {
		lucent_core_redirect_notice( 'invalid' );
	}
	lucent_core_set_booking_status( $id, 'cancelled' );
	lucent_core_redirect_notice( 'booking_cancelled' );
}
