<?php
/**
 * Contact form and the Lucent letter (newsletter).
 *
 * @package Lucent_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Contact topics. */
function lucent_core_contact_topics() {
	return array(
		'general'   => __( 'A general question', 'lucent-core' ),
		'order'     => __( 'An order I placed', 'lucent-core' ),
		'kit-help'  => __( 'Help with a kit', 'lucent-core' ),
		'workshop'  => __( 'Workshops and private groups', 'lucent-core' ),
		'wholesale' => __( 'Wholesale and stockists', 'lucent-core' ),
	);
}

/**
 * [lucent_contact]
 */
add_shortcode( 'lucent_contact', 'lucent_core_contact_shortcode' );
function lucent_core_contact_shortcode() {
	$user = wp_get_current_user();
	ob_start();
	?>
	<form class="lucent-form lucent-form--contact" id="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php echo lucent_core_render_notice( array( 'sent', 'invalid', 'email', 'slow', 'expired' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<input type="hidden" name="action" value="lucent_contact">
		<?php wp_nonce_field( 'lucent_contact', 'lucent_nonce' ); ?>
		<div class="lucent-field">
			<label for="lc-name"><?php esc_html_e( 'Your name', 'lucent-core' ); ?> <span aria-hidden="true">*</span></label>
			<input id="lc-name" name="name" type="text" required maxlength="120" autocomplete="name" value="<?php echo esc_attr( $user->exists() ? $user->display_name : '' ); ?>">
		</div>
		<div class="lucent-field">
			<label for="lc-email"><?php esc_html_e( 'Email', 'lucent-core' ); ?> <span aria-hidden="true">*</span></label>
			<input id="lc-email" name="email" type="email" required maxlength="190" autocomplete="email" value="<?php echo esc_attr( $user->exists() ? $user->user_email : '' ); ?>">
		</div>
		<div class="lucent-field">
			<label for="lc-topic"><?php esc_html_e( 'What is it about?', 'lucent-core' ); ?></label>
			<select id="lc-topic" name="topic">
				<?php foreach ( lucent_core_contact_topics() as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="lucent-field">
			<label for="lc-order"><?php esc_html_e( 'Order number (optional)', 'lucent-core' ); ?></label>
			<input id="lc-order" name="order_number" type="text" maxlength="40" inputmode="numeric">
		</div>
		<div class="lucent-field lucent-field--full">
			<label for="lc-message"><?php esc_html_e( 'Message', 'lucent-core' ); ?> <span aria-hidden="true">*</span></label>
			<textarea id="lc-message" name="message" rows="6" required maxlength="4000"></textarea>
		</div>
		<?php echo lucent_core_honeypot(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="lucent-field--full lucent-actions">
			<span class="lucent-small"><?php esc_html_e( 'We reply within two working days.', 'lucent-core' ); ?></span>
			<button class="button" type="submit"><?php esc_html_e( 'Send message', 'lucent-core' ); ?></button>
		</div>
	</form>
	<?php
	return ob_get_clean();
}

add_action( 'admin_post_lucent_contact', 'lucent_core_handle_contact' );
add_action( 'admin_post_nopriv_lucent_contact', 'lucent_core_handle_contact' );
function lucent_core_handle_contact() {
	global $wpdb;
	$anchor = 'contact-form';
	if ( ! isset( $_POST['lucent_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lucent_nonce'] ) ), 'lucent_contact' ) ) {
		lucent_core_redirect_notice( 'expired', $anchor );
	}
	if ( lucent_core_is_bot() ) {
		lucent_core_redirect_notice( 'sent', $anchor );
	}
	if ( ! lucent_core_rate_ok( 'contact', 3, 600 ) ) {
		lucent_core_redirect_notice( 'slow', $anchor );
	}
	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$topic   = isset( $_POST['topic'] ) ? sanitize_key( wp_unslash( $_POST['topic'] ) ) : 'general';
	$order   = isset( $_POST['order_number'] ) ? sanitize_text_field( wp_unslash( $_POST['order_number'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $name || '' === trim( $message ) ) {
		lucent_core_redirect_notice( 'invalid', $anchor );
	}
	if ( ! is_email( $email ) ) {
		lucent_core_redirect_notice( 'email', $anchor );
	}
	if ( ! array_key_exists( $topic, lucent_core_contact_topics() ) ) {
		$topic = 'general';
	}
	$wpdb->insert(
		lucent_core_table( 'messages' ),
		array(
			'name'         => $name,
			'email'        => $email,
			'topic'        => $topic,
			'order_number' => substr( $order, 0, 40 ),
			'message'      => $message,
			'status'       => 'new',
			'user_id'      => get_current_user_id(),
			'ip_hash'      => lucent_core_ip_hash(),
			'created_at'   => current_time( 'mysql' ),
		),
		array( '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s' )
	);
	$site   = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$topics = lucent_core_contact_topics();
	lucent_core_mail(
		get_option( 'admin_email' ),
		sprintf( '[%s] %s: %s', $site, $topics[ $topic ], $name ),
		implode( "\n", array( "From: {$name} <{$email}>", $order ? "Order: {$order}" : '', '', $message, '', admin_url( 'admin.php?page=lucent-messages' ) ) )
	);
	lucent_core_redirect_notice( 'sent', $anchor );
}

/**
 * Newsletter form markup (used by the theme's home page and [lucent_newsletter]).
 */
function lucent_core_newsletter_form( $source = 'home' ) {
	ob_start();
	?>
	<form class="newsletter-form" id="lucent-letter" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="lucent_subscribe">
		<input type="hidden" name="source" value="<?php echo esc_attr( $source ); ?>">
		<?php wp_nonce_field( 'lucent_subscribe', 'lucent_nonce', false ); ?>
		<label class="screen-reader-text" for="lucent-newsletter-email-<?php echo esc_attr( $source ); ?>"><?php esc_html_e( 'Email address', 'lucent-core' ); ?></label>
		<input id="lucent-newsletter-email-<?php echo esc_attr( $source ); ?>" name="email" type="email" required autocomplete="email" placeholder="<?php esc_attr_e( 'Your email address', 'lucent-core' ); ?>">
		<?php echo lucent_core_honeypot(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<button type="submit"><?php esc_html_e( 'Sign up', 'lucent-core' ); ?></button>
	</form>
	<?php
	echo lucent_core_render_notice( array( 'subscribed', 'already', 'unsubscribed', 'email', 'slow', 'expired' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	return ob_get_clean();
}

add_shortcode( 'lucent_newsletter', static function () {
	return lucent_core_newsletter_form( 'shortcode' );
} );

/**
 * Add an email to the subscribers table.
 *
 * @return string subscribed|already
 */
function lucent_core_subscribe( $email, $source = 'home', $name = '' ) {
	global $wpdb;
	$table    = lucent_core_table( 'subscribers' );
	$existing = $wpdb->get_row( $wpdb->prepare( "SELECT id, status FROM {$table} WHERE email = %s", $email ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	if ( $existing && 'subscribed' === $existing->status ) {
		return 'already';
	}
	if ( $existing ) {
		$wpdb->update( $table, array( 'status' => 'subscribed', 'source' => $source, 'unsubscribed_at' => null ), array( 'id' => $existing->id ) );
	} else {
		$wpdb->insert(
			$table,
			array(
				'email'      => $email,
				'name'       => $name,
				'status'     => 'subscribed',
				'source'     => sanitize_key( $source ),
				'token'      => wp_generate_password( 32, false ),
				'created_at' => current_time( 'mysql' ),
			)
		);
	}
	$token = $wpdb->get_var( $wpdb->prepare( "SELECT token FROM {$table} WHERE email = %s", $email ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	lucent_core_mail(
		$email,
		sprintf( /* translators: %s: site */ __( 'Welcome to the %s letter', 'lucent-core' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ),
		implode(
			"\n",
			array(
				__( 'Thank you for joining the Lucent letter: one short email a month with new kits, workshop dates and a project to try.', 'lucent-core' ),
				'',
				__( 'Here is 10% off your next kit: LETTER10', 'lucent-core' ),
				'',
				__( 'Unsubscribe any time:', 'lucent-core' ) . ' ' . add_query_arg( 'lucent_unsub', $token, home_url( '/' ) ),
			)
		)
	);
	return 'subscribed';
}

add_action( 'admin_post_lucent_subscribe', 'lucent_core_handle_subscribe' );
add_action( 'admin_post_nopriv_lucent_subscribe', 'lucent_core_handle_subscribe' );
function lucent_core_handle_subscribe() {
	$anchor = 'lucent-letter';
	if ( ! isset( $_POST['lucent_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lucent_nonce'] ) ), 'lucent_subscribe' ) ) {
		lucent_core_redirect_notice( 'expired', $anchor );
	}
	if ( lucent_core_is_bot() ) {
		lucent_core_redirect_notice( 'subscribed', $anchor );
	}
	if ( ! lucent_core_rate_ok( 'subscribe', 5, 600 ) ) {
		lucent_core_redirect_notice( 'slow', $anchor );
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		lucent_core_redirect_notice( 'email', $anchor );
	}
	$source = isset( $_POST['source'] ) ? sanitize_key( wp_unslash( $_POST['source'] ) ) : 'home';
	lucent_core_redirect_notice( lucent_core_subscribe( $email, $source ), $anchor );
}

/**
 * One-click unsubscribe: /?lucent_unsub=<token>.
 */
add_action( 'template_redirect', 'lucent_core_handle_unsubscribe' );
function lucent_core_handle_unsubscribe() {
	if ( empty( $_GET['lucent_unsub'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	global $wpdb;
	$token = preg_replace( '/[^A-Za-z0-9]/', '', wp_unslash( $_GET['lucent_unsub'] ) ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
	if ( 32 === strlen( $token ) ) {
		$wpdb->update( lucent_core_table( 'subscribers' ), array( 'status' => 'unsubscribed', 'unsubscribed_at' => current_time( 'mysql' ) ), array( 'token' => $token ) );
	}
	wp_safe_redirect( add_query_arg( 'lucent_notice', 'unsubscribed', home_url( '/' ) ) . '#lucent-letter' );
	exit;
}
