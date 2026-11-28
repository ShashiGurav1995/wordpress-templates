<?php
/**
 * Newsletter ("Game Night Letter") sign-ups: [fableboard_newsletter], the footer form,
 * a welcome email with the first-order coupon, and signed unsubscribe links.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the sign-up form.
 *
 * @param string $source Where the form is shown (stored with the subscriber).
 */
function fableboard_newsletter_form( $source = 'footer' ) {
	$status = isset( $_GET['subscribed'] ) ? sanitize_key( wp_unslash( $_GET['subscribed'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$errors = fableboard_form_errors( 'newsletter' );
	$coupon = fableboard_settings()['welcome_coupon'];
	$id     = 'newsletter-' . sanitize_html_class( $source );

	ob_start();
	echo '<div class="fb-newsletter" id="' . esc_attr( $id ) . '">';
	if ( in_array( $status, array( 'new', 'resubscribed' ), true ) ) {
		/* translators: %s: coupon code */
		echo '<p class="fb-alert fb-alert--success" role="status"><strong>' . esc_html__( 'You are on the list!', 'fableboard' ) . '</strong> ' . sprintf( esc_html__( 'Use %s for 10%% off your first order.', 'fableboard' ), '<code>' . esc_html( $coupon ) . '</code>' ) . '</p>';
	} elseif ( 'existing' === $status ) {
		echo '<p class="fb-alert fb-alert--success" role="status">' . esc_html__( 'You are already subscribed — thanks for playing along.', 'fableboard' ) . '</p>';
	} elseif ( 'unsubscribed' === $status ) {
		echo '<p class="fb-alert" role="status">' . esc_html__( 'You have been unsubscribed. Sorry to see you go!', 'fableboard' ) . '</p>';
	}
	if ( $errors && fableboard_form_value( 'newsletter', 'source' ) === $source ) {
		echo '<p class="fb-alert fb-alert--error" role="alert">' . esc_html( implode( ' ', $errors ) ) . '</p>';
	}
	?>
	<form method="post" class="fb-newsletter-form" action="#<?php echo esc_attr( $id ); ?>">
		<?php wp_nonce_field( 'fableboard_newsletter', 'fableboard_newsletter_nonce' ); ?>
		<input type="hidden" name="fableboard_newsletter_submit" value="1">
		<input type="hidden" name="fbn_source" value="<?php echo esc_attr( $source ); ?>">
		<label class="screen-reader-text" for="fbn-email-<?php echo esc_attr( $source ); ?>"><?php esc_html_e( 'Email address', 'fableboard' ); ?></label>
		<input id="fbn-email-<?php echo esc_attr( $source ); ?>" type="email" name="fbn_email" required maxlength="190" autocomplete="email" placeholder="<?php esc_attr_e( 'you@example.com', 'fableboard' ); ?>">
		<?php echo fableboard_honeypot_html(); // phpcs:ignore ?>
		<button type="submit" class="button"><?php esc_html_e( 'Sign up', 'fableboard' ); ?></button>
	</form>
	<?php
	echo '</div>';
	return ob_get_clean();
}

function fableboard_newsletter_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'source' => 'page' ), $atts );
	return fableboard_newsletter_form( sanitize_key( $atts['source'] ) );
}
add_shortcode( 'fableboard_newsletter', 'fableboard_newsletter_shortcode' );

function fableboard_submit_newsletter() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['fableboard_newsletter_submit'] ) ) { // phpcs:ignore
		return;
	}
	$nonce  = isset( $_POST['fableboard_newsletter_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['fableboard_newsletter_nonce'] ) ) : ''; // phpcs:ignore
	$email  = fableboard_post( 'fbn_email', 'email' );
	$source = sanitize_key( fableboard_post( 'fbn_source' ) );
	$source = $source ? $source : 'footer';
	if ( fableboard_is_spam() ) {
		return;
	}
	$errors = array();
	if ( ! wp_verify_nonce( $nonce, 'fableboard_newsletter' ) ) {
		$errors[] = __( 'Your session expired. Please try again.', 'fableboard' );
	} elseif ( ! is_email( $email ) ) {
		$errors[] = __( 'Please enter a valid email address.', 'fableboard' );
	} elseif ( ! fableboard_throttle( 'newsletter', 8, 600 ) ) {
		$errors[] = __( 'Too many sign-ups from your connection. Please try again later.', 'fableboard' );
	}
	if ( $errors ) {
		fableboard_form_set(
			'newsletter',
			$errors,
			array(
				'email'  => $email,
				'source' => $source,
			)
		);
		return;
	}

	$result = fableboard_add_subscriber( $email, '', $source );
	if ( 'error' === $result ) {
		fableboard_form_set( 'newsletter', array( __( 'We could not sign you up just now. Please try again.', 'fableboard' ) ), array( 'source' => $source ) );
		return;
	}
	if ( 'new' === $result || 'resubscribed' === $result ) {
		fableboard_newsletter_welcome( $email );
	}
	wp_safe_redirect( add_query_arg( 'subscribed', $result, fableboard_form_return_url() ) . '#newsletter-' . sanitize_html_class( $source ) );
	exit;
}
add_action( 'template_redirect', 'fableboard_submit_newsletter' );

function fableboard_unsubscribe_token( $email ) {
	return hash_hmac( 'sha256', strtolower( $email ), wp_salt( 'auth' ) . 'fableboard-unsubscribe' );
}

function fableboard_unsubscribe_url( $email ) {
	return add_query_arg(
		array(
			'fb_unsubscribe' => rawurlencode( $email ),
			'token'          => fableboard_unsubscribe_token( $email ),
		),
		home_url( '/' )
	);
}

function fableboard_newsletter_welcome( $email ) {
	$coupon = fableboard_settings()['welcome_coupon'];
	$shop   = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	fableboard_mail(
		$email,
		__( 'Welcome to the Game Night Letter 🎲', 'fableboard' ),
		__( 'Welcome to the table', 'fableboard' ),
		'<p>' . esc_html__( 'Thanks for signing up. Once a month we send new arrivals, staff picks and Game Table dates — never more.', 'fableboard' ) . '</p>'
		/* translators: %s: coupon code */
		. '<p>' . sprintf( esc_html__( 'Here is 10%% off your first order: %s', 'fableboard' ), '<strong>' . esc_html( $coupon ) . '</strong>' ) . '</p>'
		. '<p><a href="' . esc_url( $shop ) . '">' . esc_html__( 'Browse the shop', 'fableboard' ) . '</a></p>'
		. '<p style="font-size:12px;color:#777"><a href="' . esc_url( fableboard_unsubscribe_url( $email ) ) . '">' . esc_html__( 'Unsubscribe', 'fableboard' ) . '</a></p>'
	);
}

/**
 * Handle signed unsubscribe links.
 */
function fableboard_handle_unsubscribe() {
	if ( empty( $_GET['fb_unsubscribe'] ) || empty( $_GET['token'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	global $wpdb;
	$email = sanitize_email( rawurldecode( wp_unslash( $_GET['fb_unsubscribe'] ) ) ); // phpcs:ignore
	$token = sanitize_text_field( wp_unslash( $_GET['token'] ) ); // phpcs:ignore
	if ( $email && hash_equals( fableboard_unsubscribe_token( $email ), $token ) ) {
		$wpdb->update( fableboard_table( 'subscribers' ), array( 'status' => 'unsubscribed' ), array( 'email' => $email ) );
	}
	wp_safe_redirect( add_query_arg( 'subscribed', 'unsubscribed', home_url( '/' ) ) . '#newsletter-footer' );
	exit;
}
add_action( 'template_redirect', 'fableboard_handle_unsubscribe', 5 );
