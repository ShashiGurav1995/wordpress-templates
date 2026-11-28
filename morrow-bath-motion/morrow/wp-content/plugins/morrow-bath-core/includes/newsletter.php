<?php
/**
 * Newsletter: [morrow_newsletter] (used in the home-page "Choose one good swap"
 * band), a checkout opt-in, a WELCOME10 code for new sign-ups and a signed
 * one-click unsubscribe link.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MORROW_WELCOME_COUPON', 'welcome10' );

function morrow_subscriber_statuses() {
	return array(
		'subscribed'   => __( 'Subscribed', 'morrow-bath-core' ),
		'unsubscribed' => __( 'Unsubscribed', 'morrow-bath-core' ),
	);
}

/**
 * Add or re-subscribe an email. Returns 'new', 'resubscribed' or 'exists'.
 */
function morrow_subscribe( $email, $source = 'footer', $first_name = '' ) {
	global $wpdb;
	$table = morrow_table( 'subscribers' );
	$email = strtolower( sanitize_email( $email ) );
	if ( ! is_email( $email ) ) {
		return false;
	}
	$row = $wpdb->get_row( $wpdb->prepare( "SELECT id, status FROM {$table} WHERE email = %s", $email ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$now = current_time( 'mysql' );
	if ( $row ) {
		if ( 'subscribed' === $row->status ) {
			return 'exists';
		}
		$wpdb->update(
			$table,
			array(
				'status'     => 'subscribed',
				'source'     => $source,
				'updated_at' => $now,
			),
			array( 'id' => $row->id )
		);
		return 'resubscribed';
	}
	$wpdb->insert(
		$table,
		array(
			'email'      => $email,
			'first_name' => sanitize_text_field( $first_name ),
			'source'     => $source,
			'status'     => 'subscribed',
			'created_at' => $now,
			'updated_at' => $now,
		)
	);
	morrow_newsletter_welcome( $email );
	return 'new';
}

function morrow_unsubscribe_token( $email ) {
	return hash_hmac( 'sha256', strtolower( $email ), wp_salt( 'auth' ) . 'morrow-unsub' );
}

function morrow_unsubscribe_url( $email ) {
	return add_query_arg(
		array(
			'morrow_unsub' => rawurlencode( strtolower( $email ) ),
			't'            => morrow_unsubscribe_token( $email ),
		),
		home_url( '/' )
	);
}

function morrow_newsletter_welcome( $email ) {
	morrow_mail(
		$email,
		__( 'Welcome to Morrow notes — your 10% off code', 'morrow-bath-core' ),
		__( 'One good swap at a time', 'morrow-bath-core' ),
		'<p>' . esc_html__( 'Thanks for joining. Once a month we send one useful refill tip, new arrivals and the occasional studio note — nothing more.', 'morrow-bath-core' ) . '</p>'
		. '<p>' . sprintf( esc_html__( 'Your welcome code: %s — 10%% off your first order.', 'morrow-bath-core' ), '<b style="font-size:18px">' . esc_html( strtoupper( MORROW_WELCOME_COUPON ) ) . '</b>' ) . '</p>'
		. '<p style="font-size:12px"><a href="' . esc_url( morrow_unsubscribe_url( $email ) ) . '">' . esc_html__( 'Unsubscribe', 'morrow-bath-core' ) . '</a></p>'
	);
}

add_shortcode( 'morrow_newsletter', 'morrow_newsletter_shortcode' );
function morrow_newsletter_shortcode( $atts = array() ) {
	$atts = shortcode_atts( array( 'source' => 'home' ), $atts, 'morrow_newsletter' );
	ob_start();
	?>
	<form class="mb-newsletter" id="newsletter" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php echo morrow_form_fields( 'morrow_newsletter' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<input type="hidden" name="source" value="<?php echo esc_attr( sanitize_key( $atts['source'] ) ); ?>">
		<label class="screen-reader-text" for="mb-newsletter-email"><?php esc_html_e( 'Email address', 'morrow-bath-core' ); ?></label>
		<input id="mb-newsletter-email" type="email" name="email" required maxlength="190" autocomplete="email" placeholder="<?php esc_attr_e( 'Your email address', 'morrow-bath-core' ); ?>">
		<button type="submit"><?php esc_html_e( 'Join →', 'morrow-bath-core' ); ?></button>
		<small><?php esc_html_e( 'One useful note a month, plus 10% off your first order. Unsubscribe anytime.', 'morrow-bath-core' ); ?></small>
	</form>
	<?php
	echo morrow_form_notice( 'newsletter' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return ob_get_clean();
}

add_filter(
	'morrow_form_messages',
	function ( $messages, $form, $ref, $code ) {
		if ( 'newsletter' !== $form ) {
			return $messages;
		}
		$ok = 'exists' === $code
			? __( 'You’re already on the list — thank you!', 'morrow-bath-core' )
			: sprintf( /* translators: %s coupon */ __( 'You’re in. Use <b>%s</b> for 10%% off your first order.', 'morrow-bath-core' ), esc_html( strtoupper( MORROW_WELCOME_COUPON ) ) );
		return array(
			'ok'      => $ok,
			'missing' => __( 'Please enter a valid email address.', 'morrow-bath-core' ),
			'busy'    => __( 'Please wait a few minutes before trying again.', 'morrow-bath-core' ),
			'invalid' => __( 'Your session expired. Please try again.', 'morrow-bath-core' ),
		);
	},
	10,
	4
);

add_action( 'admin_post_morrow_newsletter', 'morrow_newsletter_handle' );
add_action( 'admin_post_nopriv_morrow_newsletter', 'morrow_newsletter_handle' );
function morrow_newsletter_handle() {
	$fail = function ( $code ) {
		morrow_redirect_back(
			array(
				'mb_form'   => 'newsletter',
				'mb_status' => 'error',
				'mb_err'    => $code,
			),
			'newsletter'
		);
	};
	if ( ! morrow_form_valid( 'morrow_newsletter' ) ) {
		$fail( 'invalid' );
	}
	$email = morrow_post( 'email', 'email' );
	if ( ! is_email( $email ) ) {
		$fail( 'missing' );
	}
	if ( morrow_rate_limited( 'newsletter', 5, 600 ) ) {
		$fail( 'busy' );
	}
	$result = morrow_subscribe( $email, morrow_post( 'source', 'key' ) ? morrow_post( 'source', 'key' ) : 'home' );
	morrow_redirect_back(
		array(
			'mb_form'   => 'newsletter',
			'mb_status' => 'ok',
			'mb_code'   => 'exists' === $result ? 'exists' : 'new',
		),
		'newsletter'
	);
}

/* One-click unsubscribe from the link in emails. */
add_action(
	'template_redirect',
	function () {
		if ( empty( $_GET['morrow_unsub'] ) || empty( $_GET['t'] ) ) {
			return;
		}
		$email = strtolower( sanitize_email( rawurldecode( wp_unslash( $_GET['morrow_unsub'] ) ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$token = sanitize_text_field( wp_unslash( $_GET['t'] ) );
		$ok    = is_email( $email ) && hash_equals( morrow_unsubscribe_token( $email ), $token );
		if ( $ok ) {
			global $wpdb;
			$wpdb->update(
				morrow_table( 'subscribers' ),
				array(
					'status'     => 'unsubscribed',
					'updated_at' => current_time( 'mysql' ),
				),
				array( 'email' => $email )
			);
		}
		wp_die(
			$ok
				? '<h1>' . esc_html__( 'You’re unsubscribed', 'morrow-bath-core' ) . '</h1><p>' . esc_html__( 'We won’t send you Morrow notes any more. Order emails still arrive as usual.', 'morrow-bath-core' ) . '</p><p><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Back to the shop', 'morrow-bath-core' ) . '</a></p>'
				: '<h1>' . esc_html__( 'That link didn’t work', 'morrow-bath-core' ) . '</h1><p>' . esc_html__( 'Please use the latest link from your email, or contact us and we’ll remove you.', 'morrow-bath-core' ) . '</p>',
			esc_html__( 'Newsletter', 'morrow-bath-core' ),
			array( 'response' => $ok ? 200 : 400 )
		);
	}
);

/* Checkout opt-in (classic checkout). */
add_action(
	'woocommerce_review_order_before_submit',
	function () {
		echo '<p class="form-row mb-checkout-optin"><label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox"><input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="morrow_newsletter_optin" value="1"> <span>' . esc_html__( 'Send me one useful refill note a month (unsubscribe anytime).', 'morrow-bath-core' ) . '</span></label></p>';
	}
);
add_action(
	'woocommerce_checkout_order_processed',
	function ( $order_id ) {
		if ( empty( $_POST['morrow_newsletter_optin'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return;
		}
		$order = wc_get_order( $order_id );
		if ( $order ) {
			morrow_subscribe( $order->get_billing_email(), 'checkout', $order->get_billing_first_name() );
			$order->update_meta_data( '_morrow_newsletter_optin', 'yes' );
			$order->save();
		}
	}
);
