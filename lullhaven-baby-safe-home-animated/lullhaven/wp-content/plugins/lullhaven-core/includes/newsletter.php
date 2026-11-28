<?php
/**
 * Newsletter capture stored in {prefix}lh_subscribers, with a welcome email,
 * one-click unsubscribe links and CSV export (Lullhaven → Subscribers).
 * Hook an email-marketing service to the "lhc_newsletter_subscribed" action.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Newsletter form markup.
 *
 * @param string $context Optional context class.
 * @return string
 */
function lhc_newsletter_form( $context = 'footer' ) {
	$state = isset( $_GET['lh_news'] ) ? sanitize_key( wp_unslash( $_GET['lh_news'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$msgs  = array(
		'ok'   => array( __( 'You’re in! Look out for our safe-swap guide in your inbox.', 'lullhaven-core' ), false ),
		'back' => array( __( 'Welcome back — you’re subscribed again.', 'lullhaven-core' ), false ),
		'dupe' => array( __( 'You’re already on the list — thank you!', 'lullhaven-core' ), false ),
		'bye'  => array( __( 'You’ve been unsubscribed. Sorry to see you go!', 'lullhaven-core' ), false ),
		'bad'  => array( __( 'Please enter a valid email address.', 'lullhaven-core' ), true ),
		'slow' => array( __( 'Too many attempts — please try again in a few minutes.', 'lullhaven-core' ), true ),
	);
	ob_start();
	?>
	<form class="lh-newsletter lh-newsletter--<?php echo esc_attr( $context ); ?>" id="lh-newsletter-<?php echo esc_attr( $context ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="lh_subscribe">
		<input type="hidden" name="lh_source" value="<?php echo esc_attr( $context ); ?>">
		<?php wp_nonce_field( 'lh_subscribe', 'lh_news_nonce' ); ?>
		<p class="lh-hp" aria-hidden="true"><label>Leave empty<input type="text" name="lh_company" tabindex="-1" autocomplete="off"></label></p>
		<label for="lh-news-email-<?php echo esc_attr( $context ); ?>" class="screen-reader-text"><?php esc_html_e( 'Email address', 'lullhaven-core' ); ?></label>
		<div class="lh-newsletter__row">
			<input id="lh-news-email-<?php echo esc_attr( $context ); ?>" type="email" name="lh_email" required maxlength="190" placeholder="<?php esc_attr_e( 'you@example.com', 'lullhaven-core' ); ?>" autocomplete="email">
			<button type="submit" class="button lh-btn lh-btn--primary"><?php esc_html_e( 'Subscribe', 'lullhaven-core' ); ?></button>
		</div>
		<?php if ( isset( $msgs[ $state ] ) ) : ?>
			<p class="lh-newsletter__msg<?php echo $msgs[ $state ][1] ? ' lh-newsletter__msg--error' : ''; ?>" role="<?php echo $msgs[ $state ][1] ? 'alert' : 'status'; ?>"><?php echo esc_html( $msgs[ $state ][0] ); ?></p>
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
 * Subscribe an email address.
 *
 * @param string $email  Address.
 * @param string $source Where it came from.
 * @return string ok|back|dupe|bad
 */
function lhc_subscribe( $email, $source = '' ) {
	global $wpdb;
	$email = strtolower( sanitize_email( $email ) );
	if ( ! is_email( $email ) ) {
		return 'bad';
	}
	$table = lhc_table( 'subscribers' );
	$row   = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE email = %s", $email ) ); // phpcs:ignore
	if ( $row && 'subscribed' === $row->status ) {
		return 'dupe';
	}
	$token = wp_generate_password( 32, false );
	if ( $row ) {
		$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$table,
			array(
				'status'          => 'subscribed',
				'token'           => $token,
				'unsubscribed_at' => null,
			),
			array( 'id' => $row->id )
		);
		$result = 'back';
	} else {
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$table,
			array(
				'email'      => $email,
				'status'     => 'subscribed',
				'source'     => sanitize_key( $source ),
				'token'      => $token,
				'ip_hash'    => lhc_ip_hash(),
				'created_at' => current_time( 'mysql', true ),
			)
		);
		$result = 'ok';
	}

	$unsub = lhc_unsubscribe_url( $token );
	lhc_send_mail(
		$email,
		/* translators: %s: site name */
		sprintf( __( 'Welcome to %s safe-swap tips', 'lullhaven-core' ), get_bloginfo( 'name' ) ),
		__( 'You’re on the list!', 'lullhaven-core' ),
		'<p>' . esc_html__( 'Once a month we’ll send one short email: a safe swap for something in your home, what to babyproof next for your little one’s age, and early access to restocks.', 'lullhaven-core' ) . '</p>'
		. '<p><a href="' . esc_url( lhc_booking_page_url() ) . '">' . esc_html__( 'Want personal advice? Book a free 20-minute safety consult.', 'lullhaven-core' ) . '</a></p>'
		. '<p style="font-size:12px;color:#5e6b69">' . esc_html__( 'Changed your mind?', 'lullhaven-core' ) . ' <a href="' . esc_url( $unsub ) . '">' . esc_html__( 'Unsubscribe in one click', 'lullhaven-core' ) . '</a>.</p>'
	);

	/**
	 * Fires after a subscriber is stored — hook your email-marketing integration here.
	 *
	 * @param string $email Email address.
	 */
	do_action( 'lhc_newsletter_subscribed', $email );
	return $result;
}

/**
 * One-click unsubscribe URL.
 *
 * @param string $token Subscriber token.
 * @return string
 */
function lhc_unsubscribe_url( $token ) {
	return add_query_arg(
		array(
			'action' => 'lh_unsubscribe',
			't'      => rawurlencode( $token ),
		),
		admin_url( 'admin-post.php' )
	);
}

/**
 * Handle subscription.
 */
function lhc_handle_subscribe() {
	$back = wp_validate_redirect( wp_get_raw_referer(), home_url( '/' ) );
	$back = remove_query_arg( 'lh_news', $back );
	$src  = isset( $_POST['lh_source'] ) ? sanitize_key( wp_unslash( $_POST['lh_source'] ) ) : 'footer'; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$hash = '#lh-newsletter-' . ( in_array( $src, array( 'footer', 'inline' ), true ) ? $src : 'footer' );
	if ( ! isset( $_POST['lh_news_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['lh_news_nonce'] ) ), 'lh_subscribe' ) || ! empty( $_POST['lh_company'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}
	if ( lhc_rate_limited( 'news', 5, 600 ) ) {
		wp_safe_redirect( add_query_arg( 'lh_news', 'slow', $back ) . $hash );
		exit;
	}
	$email = isset( $_POST['lh_email'] ) ? wp_unslash( $_POST['lh_email'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized in lhc_subscribe().
	$state = lhc_subscribe( $email, $src );
	wp_safe_redirect( add_query_arg( 'lh_news', $state, $back ) . $hash );
	exit;
}
add_action( 'admin_post_lh_subscribe', 'lhc_handle_subscribe' );
add_action( 'admin_post_nopriv_lh_subscribe', 'lhc_handle_subscribe' );

/**
 * One-click unsubscribe (GET link from emails).
 */
function lhc_handle_unsubscribe() {
	global $wpdb;
	$token = isset( $_GET['t'] ) ? preg_replace( '/[^A-Za-z0-9]/', '', wp_unslash( $_GET['t'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( 32 === strlen( $token ) ) {
		$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			lhc_table( 'subscribers' ),
			array(
				'status'          => 'unsubscribed',
				'unsubscribed_at' => current_time( 'mysql', true ),
			),
			array(
				'token'  => $token,
				'status' => 'subscribed',
			)
		);
	}
	wp_safe_redirect( add_query_arg( 'lh_news', 'bye', home_url( '/' ) ) . '#lh-newsletter-footer' );
	exit;
}
add_action( 'admin_post_lh_unsubscribe', 'lhc_handle_unsubscribe' );
add_action( 'admin_post_nopriv_lh_unsubscribe', 'lhc_handle_unsubscribe' );
