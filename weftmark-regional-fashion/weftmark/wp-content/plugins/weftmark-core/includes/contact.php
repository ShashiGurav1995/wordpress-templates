<?php
/**
 * Contact form: [weftmark_contact]. Messages go to the {prefix}wm_messages
 * table (Weftmark → Messages) and the store admin gets an email.
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Topics offered on the form.
 *
 * @return array slug => label
 */
function weftmark_core_contact_topics() {
	return apply_filters(
		'weftmark_contact_topics',
		array(
			'order'    => __( 'An order I placed', 'weftmark-core' ),
			'size'     => __( 'Sizing & fit help', 'weftmark-core' ),
			'exchange' => __( 'Exchanges & returns', 'weftmark-core' ),
			'tryon'    => __( 'Home Try-On & studio visits', 'weftmark-core' ),
			'maker'    => __( 'I’m a maker / co-op', 'weftmark-core' ),
			'other'    => __( 'Something else', 'weftmark-core' ),
		)
	);
}

/**
 * Shortcode markup.
 *
 * @return string
 */
function weftmark_core_contact_shortcode() {
	$state    = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$messages = array(
		'sent'    => __( 'Thank you — your message is with our studio team. We reply within one working day.', 'weftmark-core' ),
		'invalid' => __( 'Please add your name, a valid email and a message of at least 10 characters.', 'weftmark-core' ),
		'expired' => __( 'Your session expired. Please send the form again.', 'weftmark-core' ),
		'slow'    => __( 'You’ve sent a few messages in a row — please wait ten minutes and try again.', 'weftmark-core' ),
	);
	$user  = wp_get_current_user();
	$name  = $user->exists() ? $user->display_name : '';
	$email = $user->exists() ? $user->user_email : '';
	ob_start();
	?>
	<div class="wm-booking wm-contact" id="wm-contact">
		<?php if ( isset( $messages[ $state ] ) ) : ?>
			<p class="wm-notice<?php echo 'sent' === $state ? ' wm-notice--ok' : ' wm-notice--error'; ?>" role="<?php echo 'sent' === $state ? 'status' : 'alert'; ?>"><?php echo esc_html( $messages[ $state ] ); ?></p>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="wm-booking__form">
			<fieldset>
				<legend><?php esc_html_e( 'Send us a note', 'weftmark-core' ); ?></legend>
				<div class="wm-form-grid">
					<p>
						<label for="wm-c-name"><?php esc_html_e( 'Name', 'weftmark-core' ); ?></label>
						<input id="wm-c-name" type="text" name="wm_name" autocomplete="name" maxlength="120" value="<?php echo esc_attr( $name ); ?>" required>
					</p>
					<p>
						<label for="wm-c-email"><?php esc_html_e( 'Email', 'weftmark-core' ); ?></label>
						<input id="wm-c-email" type="email" name="wm_email" autocomplete="email" maxlength="190" value="<?php echo esc_attr( $email ); ?>" required>
					</p>
					<p>
						<label for="wm-c-topic"><?php esc_html_e( 'Topic', 'weftmark-core' ); ?></label>
						<select id="wm-c-topic" name="wm_topic">
							<?php foreach ( weftmark_core_contact_topics() as $slug => $label ) : ?>
								<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
					<p>
						<label for="wm-c-order"><?php esc_html_e( 'Order number (optional)', 'weftmark-core' ); ?></label>
						<input id="wm-c-order" type="text" name="wm_order" maxlength="40" inputmode="numeric">
					</p>
				</div>
				<p>
					<label for="wm-c-message"><?php esc_html_e( 'Message', 'weftmark-core' ); ?></label>
					<textarea id="wm-c-message" name="wm_message" rows="6" minlength="10" maxlength="5000" required placeholder="<?php esc_attr_e( 'Tell us your height and usual size if it’s about fit — it helps us answer in one go.', 'weftmark-core' ); ?>"></textarea>
				</p>
			</fieldset>
			<input type="hidden" name="action" value="weftmark_contact">
			<?php wp_nonce_field( 'weftmark_contact', 'weftmark_contact_nonce' ); ?>
			<div class="wm-hp" aria-hidden="true"><label>Website <input type="text" name="wm_website" tabindex="-1" autocomplete="off"></label></div>
			<button type="submit" class="wm-btn"><?php esc_html_e( 'Send message', 'weftmark-core' ); ?></button>
			<p class="wm-small"><?php esc_html_e( 'We only use your details to answer this message.', 'weftmark-core' ); ?></p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'weftmark_contact', 'weftmark_core_contact_shortcode' );

/**
 * Redirect back to the form.
 *
 * @param string $state State key.
 */
function weftmark_core_contact_redirect( $state ) {
	$url = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'contact', $state, remove_query_arg( 'contact', $url ) ) . '#wm-contact' );
	exit;
}

/**
 * Handle submissions (admin-post, guests and members).
 */
function weftmark_core_contact_submit() {
	if ( ! isset( $_POST['weftmark_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['weftmark_contact_nonce'] ) ), 'weftmark_contact' ) ) {
		weftmark_core_contact_redirect( 'expired' );
	}
	if ( ! empty( $_POST['wm_website'] ) ) { // Honeypot: pretend success.
		weftmark_core_contact_redirect( 'sent' );
	}
	$name    = isset( $_POST['wm_name'] ) ? sanitize_text_field( wp_unslash( $_POST['wm_name'] ) ) : '';
	$email   = isset( $_POST['wm_email'] ) ? sanitize_email( wp_unslash( $_POST['wm_email'] ) ) : '';
	$topic   = isset( $_POST['wm_topic'] ) ? sanitize_key( wp_unslash( $_POST['wm_topic'] ) ) : 'other';
	$order   = isset( $_POST['wm_order'] ) ? sanitize_text_field( wp_unslash( $_POST['wm_order'] ) ) : '';
	$message = isset( $_POST['wm_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['wm_message'] ) ) : '';
	$topics  = weftmark_core_contact_topics();
	if ( ! isset( $topics[ $topic ] ) ) {
		$topic = 'other';
	}
	if ( ! $name || ! is_email( $email ) || mb_strlen( $message ) < 10 ) {
		weftmark_core_contact_redirect( 'invalid' );
	}

	// Rate limit: 3 messages per visitor per 10 minutes.
	$key  = 'wm_contact_' . weftmark_core_ip_hash();
	$sent = (int) get_transient( $key );
	if ( $sent >= 3 ) {
		weftmark_core_contact_redirect( 'slow' );
	}
	set_transient( $key, $sent + 1, 10 * MINUTE_IN_SECONDS );

	$id = weftmark_core_add_message(
		array(
			'name'      => $name,
			'email'     => $email,
			'topic'     => $topic,
			'order_ref' => $order,
			'message'   => mb_substr( $message, 0, 5000 ),
		)
	);
	if ( ! $id ) {
		weftmark_core_contact_redirect( 'invalid' );
	}

	$body  = '<p><strong>' . esc_html( $name ) . '</strong> &lt;' . esc_html( $email ) . '&gt;</p>';
	$body .= '<p>' . esc_html__( 'Topic:', 'weftmark-core' ) . ' ' . esc_html( $topics[ $topic ] ) . ( $order ? ' · ' . esc_html__( 'Order', 'weftmark-core' ) . ' #' . esc_html( $order ) : '' ) . '</p>';
	$body .= '<blockquote>' . nl2br( esc_html( $message ) ) . '</blockquote>';
	$body .= '<p><a href="' . esc_url( admin_url( 'admin.php?page=weftmark-messages' ) ) . '">' . esc_html__( 'Open in Weftmark → Messages', 'weftmark-core' ) . '</a></p>';
	weftmark_core_send_mail( get_option( 'admin_email' ), __( 'New contact message', 'weftmark-core' ) . ': ' . $topics[ $topic ], __( 'New contact message', 'weftmark-core' ), $body );

	do_action( 'weftmark_contact_received', $id, $email, $topic );
	weftmark_core_contact_redirect( 'sent' );
}
add_action( 'admin_post_nopriv_weftmark_contact', 'weftmark_core_contact_submit' );
add_action( 'admin_post_weftmark_contact', 'weftmark_core_contact_submit' );
