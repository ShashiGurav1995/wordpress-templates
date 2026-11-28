<?php
/**
 * Newsletter sign-ups stored in the `{prefix}hk_subscribers` table, with a first-order welcome code,
 * a welcome email, signed one-click unsubscribe links and CSV export.
 *
 * Swap for Mailchimp/Klaviyo/MailPoet any time via the theme's `hemkind_newsletter_action` filter.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Welcome coupon code promised by the sign-up block ("15% off your first order").
 *
 * @return string
 */
function hemkind_core_welcome_code() {
	return (string) apply_filters( 'hemkind_welcome_code', 'WELCOME15' );
}

/**
 * Point the theme's sign-up form at admin-post.php unless something else already claimed it.
 *
 * @param string $action Current action URL.
 * @return string
 */
function hemkind_core_newsletter_action( $action ) {
	return $action ? $action : admin_url( 'admin-post.php' );
}
add_filter( 'hemkind_newsletter_action', 'hemkind_core_newsletter_action', 5 );

/**
 * Hidden fields for the theme's form.
 */
function hemkind_core_newsletter_fields() {
	echo '<input type="hidden" name="action" value="hemkind_newsletter">';
	wp_nonce_field( 'hemkind_newsletter', 'hk_news_nonce', false );
	echo '<span class="hk-hp" aria-hidden="true"><input type="text" name="hk_company" tabindex="-1" autocomplete="off"></span>';
}
add_action( 'hemkind_newsletter_fields', 'hemkind_core_newsletter_fields' );

/**
 * Find a subscriber row.
 *
 * @param string $email Email.
 * @return object|null
 */
function hemkind_core_get_subscriber( $email ) {
	global $wpdb;
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . hemkind_core_table( 'subscribers' ) . ' WHERE email = %s', strtolower( $email ) ) ); // phpcs:ignore WordPress.DB
}

/**
 * Add (or re-activate) a subscriber.
 *
 * @param string $email  Email.
 * @param string $source Where they signed up.
 * @return string new|resubscribed|existing|error
 */
function hemkind_core_add_subscriber( $email, $source = 'footer' ) {
	global $wpdb;
	$email    = strtolower( sanitize_email( $email ) );
	$existing = hemkind_core_get_subscriber( $email );
	if ( $existing && 'subscribed' === $existing->status ) {
		return 'existing';
	}
	if ( $existing ) {
		$wpdb->update( hemkind_core_table( 'subscribers' ), array( 'status' => 'subscribed', 'unsubscribed_at' => null ), array( 'id' => $existing->id ) ); // phpcs:ignore WordPress.DB
		return 'resubscribed';
	}
	$user = get_user_by( 'email', $email );
	$ok   = $wpdb->insert( // phpcs:ignore WordPress.DB
		hemkind_core_table( 'subscribers' ),
		array(
			'email'      => $email,
			'user_id'    => $user ? $user->ID : 0,
			'source'     => sanitize_key( $source ),
			'status'     => 'subscribed',
			'coupon'     => hemkind_core_welcome_code(),
			'ip_hash'    => hemkind_core_ip_hash(),
			'created_at' => current_time( 'mysql', true ),
		)
	);
	return $ok ? 'new' : 'error';
}

/**
 * Signed unsubscribe URL.
 *
 * @param string $email Email.
 * @return string
 */
function hemkind_core_unsubscribe_url( $email ) {
	$email = strtolower( $email );
	return add_query_arg(
		array(
			'hk_unsubscribe' => rawurlencode( $email ),
			't'              => hash_hmac( 'sha256', $email, wp_salt( 'auth' ) ),
		),
		home_url( '/' )
	);
}

/**
 * Store a sign-up.
 */
function hemkind_core_newsletter_submit() {
	$back = remove_query_arg( array( 'subscribed', 'code' ), hemkind_core_back_url() );
	if ( ! isset( $_POST['hk_news_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['hk_news_nonce'] ) ), 'hemkind_newsletter' ) || ! empty( $_POST['hk_company'] ) ) {
		wp_safe_redirect( add_query_arg( 'subscribed', 'invalid', $back ) . '#newsletter' );
		exit;
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'subscribed', 'invalid', $back ) . '#newsletter' );
		exit;
	}
	$source = isset( $_POST['hk_source'] ) ? sanitize_key( wp_unslash( $_POST['hk_source'] ) ) : 'home';
	$result = hemkind_core_add_subscriber( $email, $source );
	if ( 'error' === $result ) {
		wp_safe_redirect( add_query_arg( 'subscribed', 'invalid', $back ) . '#newsletter' );
		exit;
	}
	if ( 'new' === $result ) {
		$code = hemkind_core_welcome_code();
		hemkind_core_mail(
			$email,
			/* translators: %s: site name */
			sprintf( __( 'Welcome to %s — here’s 15%% off your first order', 'hemkind-core' ), get_bloginfo( 'name' ) ),
			__( 'Welcome to Hemkind', 'hemkind-core' ),
			'<p>' . esc_html__( 'Thanks for joining. Every fortnight we’ll send dressing tips from occupational therapists, new adaptive styles and members-only offers.', 'hemkind-core' ) . '</p>'
			/* translators: %s: coupon code */
			. '<p style="font-size:18px">' . wp_kses_post( sprintf( __( 'Your first-order code: %s', 'hemkind-core' ), '<strong>' . esc_html( $code ) . '</strong>' ) ) . '</p>'
			. '<p><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Start shopping', 'hemkind-core' ) . '</a></p>'
			. '<p style="font-size:12px;color:#666"><a href="' . esc_url( hemkind_core_unsubscribe_url( $email ) ) . '">' . esc_html__( 'Unsubscribe', 'hemkind-core' ) . '</a></p>'
		);
		/**
		 * Fires after a new newsletter sign-up is stored.
		 *
		 * @param string $email Email address.
		 */
		do_action( 'hemkind_newsletter_subscribed', $email );
	}
	$args = array( 'subscribed' => 'existing' === $result ? 'already' : 'yes' );
	if ( 'new' === $result ) {
		$args['code'] = hemkind_core_welcome_code();
	}
	wp_safe_redirect( add_query_arg( $args, $back ) . '#newsletter' );
	exit;
}
add_action( 'admin_post_nopriv_hemkind_newsletter', 'hemkind_core_newsletter_submit' );
add_action( 'admin_post_hemkind_newsletter', 'hemkind_core_newsletter_submit' );

/**
 * One-click unsubscribe from the email link.
 */
function hemkind_core_newsletter_unsubscribe() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- signed with an HMAC instead of a nonce (links live in emails).
	if ( empty( $_GET['hk_unsubscribe'] ) || empty( $_GET['t'] ) ) {
		return;
	}
	$email = strtolower( sanitize_email( rawurldecode( wp_unslash( $_GET['hk_unsubscribe'] ) ) ) );
	$token = sanitize_text_field( wp_unslash( $_GET['t'] ) );
	// phpcs:enable
	$ok = is_email( $email ) && hash_equals( hash_hmac( 'sha256', $email, wp_salt( 'auth' ) ), $token );
	if ( $ok ) {
		global $wpdb;
		$wpdb->update( hemkind_core_table( 'subscribers' ), array( 'status' => 'unsubscribed', 'unsubscribed_at' => current_time( 'mysql', true ) ), array( 'email' => $email ) ); // phpcs:ignore WordPress.DB
	}
	wp_safe_redirect( add_query_arg( 'subscribed', $ok ? 'unsubscribed' : 'invalid', home_url( '/' ) ) . '#newsletter' );
	exit;
}
add_action( 'template_redirect', 'hemkind_core_newsletter_unsubscribe', 1 );

/**
 * The welcome code is for a first order only: block it for customers who already bought.
 *
 * @param bool      $valid  Valid.
 * @param WC_Coupon $coupon Coupon.
 * @return bool
 * @throws Exception When the customer already has an order.
 */
function hemkind_core_welcome_code_valid( $valid, $coupon ) {
	if ( ! $valid || strtolower( $coupon->get_code() ) !== strtolower( hemkind_core_welcome_code() ) || ! is_user_logged_in() ) {
		return $valid;
	}
	$orders = wc_get_orders(
		array(
			'customer_id' => get_current_user_id(),
			'status'      => array( 'wc-processing', 'wc-completed', 'wc-shipped', 'wc-on-hold' ),
			'limit'       => 1,
			'return'      => 'ids',
		)
	);
	if ( $orders ) {
		throw new Exception( esc_html__( 'This welcome code is for your first order only.', 'hemkind-core' ) );
	}
	return $valid;
}
add_filter( 'woocommerce_coupon_is_valid', 'hemkind_core_welcome_code_valid', 10, 2 );

/**
 * Optional sign-up tick box at checkout.
 *
 * @param WC_Checkout $checkout Checkout.
 */
function hemkind_core_checkout_optin( $checkout ) {
	unset( $checkout );
	echo '<p class="form-row hk-optin"><label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox"><input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="hk_newsletter_optin" value="1"> <span>' . esc_html__( 'Send me dressing tips and new adaptive styles (about one email a fortnight).', 'hemkind-core' ) . '</span></label></p>';
}
add_action( 'woocommerce_after_order_notes', 'hemkind_core_checkout_optin', 20 );

/**
 * Store the checkout opt-in.
 *
 * @param WC_Order $order Order.
 */
function hemkind_core_checkout_optin_save( $order ) {
	if ( empty( $_POST['hk_newsletter_optin'] ) || ! is_email( $order->get_billing_email() ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- WC verifies the checkout nonce.
		return;
	}
	hemkind_core_add_subscriber( $order->get_billing_email(), 'checkout' );
}
add_action( 'woocommerce_checkout_order_created', 'hemkind_core_checkout_optin_save' );

/**
 * CSV export.
 */
function hemkind_core_newsletter_export() {
	if ( ! current_user_can( 'list_users' ) || ! check_admin_referer( 'hemkind_export' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'hemkind-core' ) );
	}
	global $wpdb;
	$rows = $wpdb->get_results( 'SELECT email, source, status, created_at, unsubscribed_at FROM ' . hemkind_core_table( 'subscribers' ) . ' ORDER BY created_at DESC', ARRAY_A ); // phpcs:ignore WordPress.DB
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=hemkind-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	fputcsv( $out, array( 'email', 'source', 'status', 'signed_up_utc', 'unsubscribed_utc' ) );
	foreach ( (array) $rows as $row ) {
		foreach ( $row as $k => $v ) {
			$row[ $k ] = preg_match( '/^[=+\-@]/', (string) $v ) ? "'" . $v : $v; // Guard against spreadsheet formula injection.
		}
		fputcsv( $out, array_values( $row ) );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}
add_action( 'admin_post_hemkind_export_subscribers', 'hemkind_core_newsletter_export' );
