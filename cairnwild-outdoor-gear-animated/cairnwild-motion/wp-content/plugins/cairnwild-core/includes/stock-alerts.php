<?php
/**
 * Back-in-stock alerts → {prefix}cw_stock_alerts.
 * Out-of-stock product pages get an "Email me when it's back" form; when the product
 * goes back in stock everyone waiting is emailed once (Cairnwild → Stock alerts).
 *
 * @package CairnwildCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Form on out-of-stock simple products.
 */
function cairnwild_stock_alert_form() {
	global $product;
	if ( ! $product instanceof WC_Product || $product->is_in_stock() || $product->is_type( 'variable' ) ) {
		return;
	}
	$state = isset( $_GET['stock_alert'] ) ? sanitize_key( wp_unslash( $_GET['stock_alert'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$user  = wp_get_current_user();
	?>
	<div class="cw-stock-alert" id="cw-stock-alert">
		<?php if ( 'saved' === $state ) : ?>
			<p class="cw-stock-alert__done" role="status"><?php esc_html_e( 'You are on the list. We will email you once, the moment it is back.', 'cairnwild-core' ); ?></p>
		<?php else : ?>
			<p class="cw-stock-alert__title"><strong><?php esc_html_e( 'Out of stock, but not for long.', 'cairnwild-core' ); ?></strong> <?php esc_html_e( 'Get one email when it is back on the shelf.', 'cairnwild-core' ); ?></p>
			<?php if ( 'error' === $state ) : ?>
				<p class="cw-stock-alert__error" role="alert"><?php esc_html_e( 'Please enter a valid email address.', 'cairnwild-core' ); ?></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="cw-stock-alert__form">
				<input type="hidden" name="action" value="cairnwild_stock_alert">
				<input type="hidden" name="product_id" value="<?php echo esc_attr( $product->get_id() ); ?>">
				<?php wp_nonce_field( 'cairnwild_stock_alert', 'cairnwild_sa_nonce' ); ?>
				<label class="screen-reader-text" for="cw-sa-email"><?php esc_html_e( 'Email address', 'cairnwild-core' ); ?></label>
				<input id="cw-sa-email" type="email" name="email" required placeholder="<?php esc_attr_e( 'you@trailhead.com', 'cairnwild-core' ); ?>" value="<?php echo esc_attr( $user->exists() ? $user->user_email : '' ); ?>" autocomplete="email">
				<input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="cw-hp" aria-hidden="true">
				<button type="submit" class="button"><?php esc_html_e( 'Notify me', 'cairnwild-core' ); ?></button>
			</form>
		<?php endif; ?>
	</div>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'cairnwild_stock_alert_form', 31 );

/**
 * Save a request.
 */
function cairnwild_handle_stock_alert() {
	$pid  = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$back = $pid ? get_permalink( $pid ) : home_url( '/' );
	$back = $back ? $back : home_url( '/' );
	if ( ! isset( $_POST['cairnwild_sa_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cairnwild_sa_nonce'] ), 'cairnwild_stock_alert' ) ) {
		wp_safe_redirect( add_query_arg( 'stock_alert', 'error', $back ) . '#cw-stock-alert' );
		exit;
	}
	$email   = isset( $_POST['email'] ) ? strtolower( sanitize_email( wp_unslash( $_POST['email'] ) ) ) : '';
	$product = $pid ? wc_get_product( $pid ) : false;
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'stock_alert', 'saved', $back ) . '#cw-stock-alert' );
		exit;
	}
	if ( ! $product || ! is_email( $email ) || ! cairnwild_throttle( 'stock', 10, 600 ) ) {
		wp_safe_redirect( add_query_arg( 'stock_alert', 'error', $back ) . '#cw-stock-alert' );
		exit;
	}
	global $wpdb;
	$table = cairnwild_table( 'stock_alerts' );
	// Re-arm an old "notified" request, or create a new one.
	$wpdb->query( $wpdb->prepare( "INSERT INTO {$table} (product_id, email, status, created_at) VALUES (%d, %s, 'waiting', %s) ON DUPLICATE KEY UPDATE status = 'waiting', notified_at = NULL", $pid, $email, current_time( 'mysql' ) ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	wp_safe_redirect( add_query_arg( 'stock_alert', 'saved', $back ) . '#cw-stock-alert' );
	exit;
}
add_action( 'admin_post_cairnwild_stock_alert', 'cairnwild_handle_stock_alert' );
add_action( 'admin_post_nopriv_cairnwild_stock_alert', 'cairnwild_handle_stock_alert' );

/**
 * Email everyone waiting when a product comes back in stock.
 *
 * @param int    $product_id Product.
 * @param string $status     New stock status.
 */
function cairnwild_stock_alerts_send( $product_id, $status ) {
	if ( 'instock' !== $status ) {
		return;
	}
	global $wpdb;
	$table = cairnwild_table( 'stock_alerts' );
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT id, email FROM {$table} WHERE product_id = %d AND status = 'waiting' LIMIT 500", $product_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	if ( ! $rows ) {
		return;
	}
	$name = get_the_title( $product_id );
	$url  = get_permalink( $product_id );
	$site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	foreach ( $rows as $row ) {
		wp_mail(
			$row->email,
			/* translators: %s: product */
			sprintf( __( 'Back in stock: %s', 'cairnwild-core' ), $name ),
			/* translators: 1: product 2: url */
			sprintf( __( "Good news: %1\$s is back on the shelf.\n\n%2\$s\n\nStock is limited, so we only send this once.", 'cairnwild-core' ), $name, $url ) . "\n\n" . $site
		);
		$wpdb->update( $table, array( 'status' => 'notified', 'notified_at' => current_time( 'mysql' ) ), array( 'id' => $row->id ) );
	}
}
add_action( 'woocommerce_product_set_stock_status', 'cairnwild_stock_alerts_send', 10, 2 );
