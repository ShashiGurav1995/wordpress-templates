<?php
/**
 * Newsletter capture.
 *
 * Subscribers live in the {prefix}lh_subscribers table (managed under Lullhaven →
 * Subscribers, CSV export). New subscribers get a welcome email with the welcome coupon
 * (created by Store setup) and a signed one-click unsubscribe link. Classic checkout has
 * an opt-in checkbox. Hook "lhc_newsletter_subscribed" to sync with an email platform.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Welcome coupon code, or '' when the coupon doesn't exist / isn't published.
 *
 * @return string
 */
function lhc_welcome_coupon_code() {
	$code = (string) get_option( 'lhc_welcome_coupon', '' );
	if ( '' === $code || ! function_exists( 'wc_get_coupon_id_by_code' ) ) {
		return '';
	}
	$id = wc_get_coupon_id_by_code( $code );
	return ( $id && 'publish' === get_post_status( $id ) ) ? $code : '';
}

/**
 * Signed unsubscribe URL.
 *
 * @param string $email Email.
 * @return string
 */
function lhc_unsubscribe_url( $email ) {
	$email = strtolower( $email );
	return add_query_arg(
		array(
			'action' => 'lh_unsubscribe',
			'e'      => rawurlencode( $email ),
			'k'      => substr( hash_hmac( 'sha256', $email, wp_salt( 'auth' ) ), 0, 24 ),
		),
		admin_url( 'admin-post.php' )
	);
}

/**
 * Add (or re-activate) a subscriber.
 *
 * @param string $email  Email.
 * @param string $source footer|inline|checkout|account.
 * @return string new|exists|resubscribed|error
 */
function lhc_add_subscriber( $email, $source = 'footer' ) {
	global $wpdb;
	$email = strtolower( sanitize_email( $email ) );
	if ( ! is_email( $email ) || ! lhc_db_ready() ) {
		return 'error';
	}
	$table = lhc_table( 'subscribers' );
	$row   = $wpdb->get_row( $wpdb->prepare( "SELECT id, status FROM {$table} WHERE email = %s", $email ) ); // phpcs:ignore
	if ( $row && 'subscribed' === $row->status ) {
		return 'exists';
	}
	$user = get_user_by( 'email', $email );
	if ( $row ) {
		$wpdb->update( $table, array( 'status' => 'subscribed', 'source' => $source, 'unsubscribed_at' => null ), array( 'id' => $row->id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$result = 'resubscribed';
	} else {
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$table,
			array(
				'email'      => $email,
				'status'     => 'subscribed',
				'source'     => $source,
				'user_id'    => $user ? $user->ID : 0,
				'ip_hash'    => lhc_ip_hash(),
				'created_at' => current_time( 'mysql', true ),
			)
		);
		$result = 'new';
		lhc_send_welcome_email( $email );
	}
	/**
	 * Fires after a subscriber is stored — hook your email-marketing integration here.
	 *
	 * @param string $email  Email address.
	 * @param string $source Where they signed up.
	 */
	do_action( 'lhc_newsletter_subscribed', $email, $source );
	return $result;
}

/**
 * Welcome email (with coupon when one is set up).
 *
 * @param string $email Email.
 */
function lhc_send_welcome_email( $email ) {
	$code = lhc_welcome_coupon_code();
	$body = '<p>' . esc_html__( 'Thanks for joining! Once a month we’ll send one safe-swap idea, a short product-safety explainer and first news of restocks — never more.', 'lullhaven-core' ) . '</p>';
	if ( $code ) {
		$body .= '<p>' . esc_html__( 'Here’s 10% off your first order:', 'lullhaven-core' ) . '</p><p style="font-size:22px;letter-spacing:2px"><strong>' . esc_html( $code ) . '</strong></p>';
	}
	$body .= '<p><a href="' . esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ) . '">' . esc_html__( 'Browse the shop', 'lullhaven-core' ) . '</a></p>';
	$body .= '<p style="font-size:12px;color:#5e6b69"><a href="' . esc_url( lhc_unsubscribe_url( $email ) ) . '">' . esc_html__( 'Unsubscribe', 'lullhaven-core' ) . '</a></p>';
	/* translators: %s: site name */
	lhc_send_mail( $email, sprintf( __( 'Welcome to %s', 'lullhaven-core' ), get_bloginfo( 'name' ) ), __( 'Welcome to the safe-swap list', 'lullhaven-core' ), $body );
}

/**
 * Newsletter form markup.
 *
 * @param string $context Optional context class.
 * @return string
 */
function lhc_newsletter_form( $context = 'footer' ) {
	$state = isset( $_GET['lh_news'] ) ? sanitize_key( wp_unslash( $_GET['lh_news'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$code  = lhc_welcome_coupon_code();
	$self  = ( is_ssl() ? 'https://' : 'http://' ) . ( isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '' ) . ( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/' );
	ob_start();
	?>
	<form class="lh-newsletter lh-newsletter--<?php echo esc_attr( $context ); ?>" id="lh-newsletter-<?php echo esc_attr( $context ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="lh_subscribe">
		<input type="hidden" name="lh_source" value="<?php echo esc_attr( $context ); ?>">
		<input type="hidden" name="lh_return" value="<?php echo esc_url( remove_query_arg( 'lh_news', $self ) ); ?>">
		<?php wp_nonce_field( 'lh_subscribe', 'lh_news_nonce', false ); ?>
		<p class="lh-hp" aria-hidden="true"><label>Leave empty<input type="text" name="lh_company" tabindex="-1" autocomplete="off"></label></p>
		<label for="lh-news-email-<?php echo esc_attr( $context ); ?>" class="screen-reader-text"><?php esc_html_e( 'Email address', 'lullhaven-core' ); ?></label>
		<div class="lh-newsletter__row">
			<input id="lh-news-email-<?php echo esc_attr( $context ); ?>" type="email" name="lh_email" required maxlength="190" placeholder="<?php esc_attr_e( 'you@example.com', 'lullhaven-core' ); ?>" autocomplete="email">
			<button type="submit" class="button lh-btn lh-btn--primary"><?php esc_html_e( 'Subscribe', 'lullhaven-core' ); ?></button>
		</div>
		<?php if ( $code && ! $state ) : ?>
			<p class="lh-newsletter__perk"><?php esc_html_e( 'Get 10% off your first order when you join.', 'lullhaven-core' ); ?></p>
		<?php endif; ?>
		<?php if ( 'ok' === $state || 'again' === $state ) : ?>
			<p class="lh-newsletter__msg" role="status">
				<?php echo 'again' === $state ? esc_html__( 'You’re already on the list — thank you!', 'lullhaven-core' ) : esc_html__( 'You’re in! Look out for our safe-swap guide in your inbox.', 'lullhaven-core' ); ?>
				<?php if ( $code && 'ok' === $state ) : ?>
					<?php /* translators: %s: coupon code */ ?>
					<br><?php printf( esc_html__( 'Your 10%% welcome code: %s', 'lullhaven-core' ), '<strong class="lh-code">' . esc_html( $code ) . '</strong>' ); ?>
				<?php endif; ?>
			</p>
		<?php elseif ( 'bad' === $state ) : ?>
			<p class="lh-newsletter__msg lh-newsletter__msg--error" role="alert"><?php esc_html_e( 'Please enter a valid email address.', 'lullhaven-core' ); ?></p>
		<?php elseif ( 'bye' === $state ) : ?>
			<p class="lh-newsletter__msg" role="status"><?php esc_html_e( 'You’ve been unsubscribed. Sorry to see you go!', 'lullhaven-core' ); ?></p>
		<?php endif; ?>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode(
	'lullhaven_newsletter',
	function () {
		return lhc_newsletter_form( 'inline' );
	}
);

/**
 * Handle subscription.
 */
function lhc_handle_subscribe() {
	$source = isset( $_POST['lh_source'] ) ? sanitize_key( wp_unslash( $_POST['lh_source'] ) ) : 'footer'; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$source = in_array( $source, array( 'footer', 'inline' ), true ) ? $source : 'footer';
	$back   = remove_query_arg( 'lh_news', lhc_form_return_url() );
	$anchor = '#lh-newsletter-' . $source;
	if ( ! isset( $_POST['lh_news_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['lh_news_nonce'] ) ), 'lh_subscribe' ) || ! empty( $_POST['lh_company'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}
	$email = isset( $_POST['lh_email'] ) ? sanitize_email( wp_unslash( $_POST['lh_email'] ) ) : '';
	if ( ! is_email( $email ) || lhc_rate_limited( 'news', 5, 600 ) ) {
		wp_safe_redirect( add_query_arg( 'lh_news', 'bad', $back ) . $anchor );
		exit;
	}
	$result = lhc_add_subscriber( $email, $source );
	$state  = 'exists' === $result ? 'again' : ( 'error' === $result ? 'bad' : 'ok' );
	wp_safe_redirect( add_query_arg( 'lh_news', $state, $back ) . $anchor );
	exit;
}
add_action( 'admin_post_lh_subscribe', 'lhc_handle_subscribe' );
add_action( 'admin_post_nopriv_lh_subscribe', 'lhc_handle_subscribe' );

/**
 * One-click unsubscribe (signed link from emails).
 */
function lhc_handle_unsubscribe() {
	global $wpdb;
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- the HMAC is the capability.
	$email = isset( $_GET['e'] ) ? strtolower( sanitize_email( rawurldecode( wp_unslash( $_GET['e'] ) ) ) ) : '';
	$key   = isset( $_GET['k'] ) ? sanitize_key( wp_unslash( $_GET['k'] ) ) : '';
	// phpcs:enable
	if ( $email && hash_equals( substr( hash_hmac( 'sha256', $email, wp_salt( 'auth' ) ), 0, 24 ), $key ) && lhc_db_ready() ) {
		$wpdb->update( lhc_table( 'subscribers' ), array( 'status' => 'unsubscribed', 'unsubscribed_at' => current_time( 'mysql', true ) ), array( 'email' => $email ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		do_action( 'lhc_newsletter_unsubscribed', $email );
		wp_safe_redirect( add_query_arg( 'lh_news', 'bye', home_url( '/' ) ) . '#lh-newsletter-footer' );
		exit;
	}
	wp_safe_redirect( home_url( '/' ) );
	exit;
}
add_action( 'admin_post_lh_unsubscribe', 'lhc_handle_unsubscribe' );
add_action( 'admin_post_nopriv_lh_unsubscribe', 'lhc_handle_unsubscribe' );

/* --------------------------------------------------------------------------
 * Checkout opt-in (classic checkout)
 * ------------------------------------------------------------------------ */

add_action(
	'woocommerce_review_order_before_submit',
	function () {
		echo '<p class="form-row lh-checkout-optin"><label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox"><input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="lh_newsletter_optin" value="1"> <span>' . esc_html__( 'Send me monthly safe-swap tips and restock news (unsubscribe any time).', 'lullhaven-core' ) . '</span></label></p>';
	}
);

add_action(
	'woocommerce_checkout_order_processed',
	function ( $order_id ) {
		if ( empty( $_POST['lh_newsletter_optin'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce verified the checkout nonce.
			return;
		}
		$order = wc_get_order( $order_id );
		if ( $order && $order->get_billing_email() ) {
			lhc_add_subscriber( $order->get_billing_email(), 'checkout' );
			$order->update_meta_data( '_lh_newsletter_optin', 'yes' );
			$order->save();
		}
	}
);
