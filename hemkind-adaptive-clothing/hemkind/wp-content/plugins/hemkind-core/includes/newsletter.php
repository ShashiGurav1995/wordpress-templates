<?php
/**
 * Newsletter sign-ups stored in the {prefix}hk_subscribers table, with a welcome email
 * carrying the first-order code, signed one-click unsubscribe links and CSV export
 * (Hemkind → Subscribers). Swap for Mailchimp/Klaviyo/MailPoet any time via the theme's
 * `hemkind_newsletter_action` filter or the `hemkind_newsletter_subscribed` action.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * First-order coupon code promised by the sign-up form.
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
 * Signed unsubscribe URL.
 *
 * @param string $email Email.
 * @return string
 */
function hemkind_core_unsubscribe_url( $email ) {
	$email = strtolower( $email );
	return add_query_arg(
		array(
			'action' => 'hemkind_unsubscribe',
			'e'      => rawurlencode( $email ),
			't'      => substr( hash_hmac( 'sha256', $email, wp_salt( 'auth' ) ), 0, 20 ),
		),
		admin_url( 'admin-post.php' )
	);
}

/**
 * Add (or re-activate) a subscriber.
 *
 * @param string $email  Email.
 * @param string $source Where they signed up.
 * @return string new|existing|reactivated|error
 */
function hemkind_core_subscribe( $email, $source = 'footer' ) {
	global $wpdb;
	$table = hemkind_core_table( 'subscribers' );
	$email = strtolower( sanitize_email( $email ) );
	if ( ! is_email( $email ) ) {
		return 'error';
	}
	$row = $wpdb->get_row( $wpdb->prepare( "SELECT id, status FROM {$table} WHERE email = %s", $email ) ); // phpcs:ignore WordPress.DB
	if ( $row && 'subscribed' === $row->status ) {
		return 'existing';
	}
	if ( $row ) {
		$wpdb->update( $table, array( 'status' => 'subscribed', 'unsubscribed_at' => null, 'source' => $source ), array( 'id' => $row->id ) ); // phpcs:ignore WordPress.DB
		$result = 'reactivated';
	} else {
		$user = get_user_by( 'email', $email );
		$ok   = $wpdb->insert( // phpcs:ignore WordPress.DB
			$table,
			array(
				'email'      => $email,
				'status'     => 'subscribed',
				'source'     => sanitize_key( $source ),
				'user_id'    => $user ? $user->ID : 0,
				'ip_hash'    => hemkind_core_ip_hash(),
				'created_at' => current_time( 'mysql', true ),
			)
		);
		if ( ! $ok ) {
			return 'error';
		}
		$result = 'new';
	}

	if ( function_exists( 'hemkind_core_mail' ) ) {
		$code = hemkind_core_welcome_code();
		hemkind_core_mail(
			$email,
			/* translators: %s: site name */
			sprintf( __( 'Welcome to %s — here’s 15%% off', 'hemkind-core' ), get_bloginfo( 'name' ) ),
			__( 'Welcome to the Hemkind community', 'hemkind-core' ),
			'<p>' . esc_html__( 'Thanks for joining. Expect dressing tips from occupational therapists, new adaptive styles and members-only offers — one email a fortnight.', 'hemkind-core' ) . '</p>' .
			/* translators: %s: coupon code */
			'<p style="font-size:18px"><strong>' . esc_html( sprintf( __( 'Your first-order code: %s', 'hemkind-core' ), $code ) ) . '</strong></p>' .
			'<p><a href="' . esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ) . '">' . esc_html__( 'Start shopping', 'hemkind-core' ) . '</a></p>' .
			'<p style="font-size:12px;color:#666"><a href="' . esc_url( hemkind_core_unsubscribe_url( $email ) ) . '">' . esc_html__( 'Unsubscribe', 'hemkind-core' ) . '</a></p>'
		);
	}

	/**
	 * Fires after a new newsletter sign-up — hook your email platform here.
	 *
	 * @param string $email Email address.
	 */
	do_action( 'hemkind_newsletter_subscribed', $email );
	return $result;
}

/**
 * Handle the sign-up form.
 */
function hemkind_core_newsletter_submit() {
	$back = remove_query_arg( 'subscribed', hemkind_core_back_url() );
	if ( ! isset( $_POST['hk_news_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['hk_news_nonce'] ) ), 'hemkind_newsletter' ) || ! empty( $_POST['hk_company'] ) ) {
		wp_safe_redirect( add_query_arg( 'subscribed', 'invalid', $back ) . '#newsletter' );
		exit;
	}
	$email  = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$source = isset( $_POST['hk_source'] ) ? sanitize_key( wp_unslash( $_POST['hk_source'] ) ) : 'home';
	$result = hemkind_core_subscribe( $email, $source );
	wp_safe_redirect( add_query_arg( 'subscribed', 'error' === $result ? 'invalid' : 'yes', $back ) . '#newsletter' );
	exit;
}
add_action( 'admin_post_nopriv_hemkind_newsletter', 'hemkind_core_newsletter_submit' );
add_action( 'admin_post_hemkind_newsletter', 'hemkind_core_newsletter_submit' );

/**
 * One-click unsubscribe (link in every newsletter email).
 */
function hemkind_core_newsletter_unsubscribe() {
	global $wpdb;
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- signed link, no session.
	$email = isset( $_GET['e'] ) ? strtolower( sanitize_email( rawurldecode( wp_unslash( $_GET['e'] ) ) ) ) : '';
	$token = isset( $_GET['t'] ) ? sanitize_key( wp_unslash( $_GET['t'] ) ) : '';
	// phpcs:enable
	$ok = $email && hash_equals( substr( hash_hmac( 'sha256', $email, wp_salt( 'auth' ) ), 0, 20 ), $token );
	if ( $ok ) {
		$wpdb->update( hemkind_core_table( 'subscribers' ), array( 'status' => 'unsubscribed', 'unsubscribed_at' => current_time( 'mysql', true ) ), array( 'email' => $email ) ); // phpcs:ignore WordPress.DB
	}
	wp_safe_redirect( add_query_arg( 'subscribed', $ok ? 'removed' : 'invalid', home_url( '/' ) ) . '#newsletter' );
	exit;
}
add_action( 'admin_post_nopriv_hemkind_unsubscribe', 'hemkind_core_newsletter_unsubscribe' );
add_action( 'admin_post_hemkind_unsubscribe', 'hemkind_core_newsletter_unsubscribe' );

/**
 * Optional newsletter tick-box on checkout (classic checkout).
 *
 * @param WC_Checkout $checkout Checkout.
 */
function hemkind_core_checkout_optin( $checkout ) {
	woocommerce_form_field(
		'hk_newsletter',
		array(
			'type'  => 'checkbox',
			'class' => array( 'form-row-wide' ),
			'label' => __( 'Send me dressing tips and new adaptive styles (one email a fortnight, unsubscribe anytime).', 'hemkind-core' ),
		),
		$checkout->get_value( 'hk_newsletter' )
	);
}
add_action( 'woocommerce_after_order_notes', 'hemkind_core_checkout_optin', 20 );

/**
 * Subscribe on order creation when ticked.
 *
 * @param WC_Order $order Order.
 */
function hemkind_core_checkout_optin_save( $order ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce verifies the checkout nonce.
	if ( ! empty( $_POST['hk_newsletter'] ) && $order->get_billing_email() ) {
		hemkind_core_subscribe( $order->get_billing_email(), 'checkout' );
	}
}
add_action( 'woocommerce_checkout_order_created', 'hemkind_core_checkout_optin_save' );

/**
 * Old Users → Newsletter sign-ups screen now lives under Hemkind → Subscribers.
 */
function hemkind_core_newsletter_legacy_redirect() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['page'] ) && 'hemkind-subscribers' === $_GET['page'] && false !== strpos( isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', 'users.php' ) ) {
		wp_safe_redirect( admin_url( 'admin.php?page=hemkind-subscribers' ) );
		exit;
	}
}
add_action( 'admin_init', 'hemkind_core_newsletter_legacy_redirect' );
