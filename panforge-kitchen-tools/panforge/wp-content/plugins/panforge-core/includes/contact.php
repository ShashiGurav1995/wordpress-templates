<?php
/**
 * Contact form: [panforge_contact]. Messages go to the {prefix}pf_messages
 * table (Panforge → Messages) and the store admin gets an email.
 *
 * @package PanforgeCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Topics offered on the form.
 *
 * @return array slug => label
 */
function panforge_core_contact_topics() {
	return apply_filters(
		'panforge_contact_topics',
		array(
			'order'     => __( 'An order I placed', 'panforge-core' ),
			'product'   => __( 'Choosing a tool', 'panforge-core' ),
			'classes'   => __( 'Classes & sharpening', 'panforge-core' ),
			'wholesale' => __( 'Restaurants & trade', 'panforge-core' ),
			'other'     => __( 'Something else', 'panforge-core' ),
		)
	);
}

/**
 * Shortcode markup.
 *
 * @return string
 */
function panforge_core_contact_shortcode() {
	$state    = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$messages = array(
		'sent'    => __( 'Thanks — your message is with our cooks. We reply within one business day.', 'panforge-core' ),
		'invalid' => __( 'Please add your name, a valid email and a message of at least 10 characters.', 'panforge-core' ),
		'expired' => __( 'Your session expired. Please send the form again.', 'panforge-core' ),
		'slow'    => __( 'You’ve sent a few messages in a row — please wait ten minutes and try again.', 'panforge-core' ),
	);
	$user  = wp_get_current_user();
	$name  = $user->exists() ? $user->display_name : '';
	$email = $user->exists() ? $user->user_email : '';
	ob_start();
	?>
	<div class="pf-booking pf-contact" id="pf-contact">
		<?php if ( isset( $messages[ $state ] ) ) : ?>
			<p class="pf-notice<?php echo 'sent' === $state ? ' pf-notice--ok' : ' pf-notice--error'; ?>" role="<?php echo 'sent' === $state ? 'status' : 'alert'; ?>"><?php echo esc_html( $messages[ $state ] ); ?></p>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="pf-booking__form">
			<fieldset>
				<legend><?php esc_html_e( 'Send us a note', 'panforge-core' ); ?></legend>
				<div class="pf-form-grid">
					<p>
						<label for="pf-c-name"><?php esc_html_e( 'Name', 'panforge-core' ); ?></label>
						<input id="pf-c-name" type="text" name="pf_name" autocomplete="name" maxlength="120" value="<?php echo esc_attr( $name ); ?>" required>
					</p>
					<p>
						<label for="pf-c-email"><?php esc_html_e( 'Email', 'panforge-core' ); ?></label>
						<input id="pf-c-email" type="email" name="pf_email" autocomplete="email" maxlength="190" value="<?php echo esc_attr( $email ); ?>" required>
					</p>
					<p>
						<label for="pf-c-topic"><?php esc_html_e( 'Topic', 'panforge-core' ); ?></label>
						<select id="pf-c-topic" name="pf_topic">
							<?php foreach ( panforge_core_contact_topics() as $slug => $label ) : ?>
								<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
					<p>
						<label for="pf-c-order"><?php esc_html_e( 'Order number (optional)', 'panforge-core' ); ?></label>
						<input id="pf-c-order" type="text" name="pf_order" maxlength="40" inputmode="numeric">
					</p>
				</div>
				<p>
					<label for="pf-c-message"><?php esc_html_e( 'Message', 'panforge-core' ); ?></label>
					<textarea id="pf-c-message" name="pf_message" rows="6" minlength="10" maxlength="5000" required placeholder="<?php esc_attr_e( 'Tell us what you cook and how we can help…', 'panforge-core' ); ?>"></textarea>
				</p>
			</fieldset>
			<input type="hidden" name="action" value="panforge_contact">
			<?php wp_nonce_field( 'panforge_contact', 'panforge_contact_nonce' ); ?>
			<div class="pf-hp" aria-hidden="true"><label>Website <input type="text" name="pf_website" tabindex="-1" autocomplete="off"></label></div>
			<button type="submit" class="pf-btn"><?php esc_html_e( 'Send message', 'panforge-core' ); ?></button>
			<p class="pf-small"><?php esc_html_e( 'We only use your details to answer this message.', 'panforge-core' ); ?></p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'panforge_contact', 'panforge_core_contact_shortcode' );

/**
 * Redirect back to the form.
 *
 * @param string $state State key.
 */
function panforge_core_contact_redirect( $state ) {
	$url = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'contact', $state, remove_query_arg( 'contact', $url ) ) . '#pf-contact' );
	exit;
}

/**
 * Handle submissions (admin-post, guests and members).
 */
function panforge_core_contact_submit() {
	if ( ! isset( $_POST['panforge_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['panforge_contact_nonce'] ) ), 'panforge_contact' ) ) {
		panforge_core_contact_redirect( 'expired' );
	}
	if ( ! empty( $_POST['pf_website'] ) ) { // Honeypot: pretend success.
		panforge_core_contact_redirect( 'sent' );
	}
	$name    = isset( $_POST['pf_name'] ) ? sanitize_text_field( wp_unslash( $_POST['pf_name'] ) ) : '';
	$email   = isset( $_POST['pf_email'] ) ? sanitize_email( wp_unslash( $_POST['pf_email'] ) ) : '';
	$topic   = isset( $_POST['pf_topic'] ) ? sanitize_key( wp_unslash( $_POST['pf_topic'] ) ) : 'other';
	$order   = isset( $_POST['pf_order'] ) ? sanitize_text_field( wp_unslash( $_POST['pf_order'] ) ) : '';
	$message = isset( $_POST['pf_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pf_message'] ) ) : '';
	$topics  = panforge_core_contact_topics();
	if ( ! isset( $topics[ $topic ] ) ) {
		$topic = 'other';
	}
	if ( ! $name || ! is_email( $email ) || mb_strlen( $message ) < 10 ) {
		panforge_core_contact_redirect( 'invalid' );
	}

	// Rate limit: 3 messages per visitor per 10 minutes.
	$key  = 'pf_contact_' . panforge_core_ip_hash();
	$sent = (int) get_transient( $key );
	if ( $sent >= 3 ) {
		panforge_core_contact_redirect( 'slow' );
	}
	set_transient( $key, $sent + 1, 10 * MINUTE_IN_SECONDS );

	$id = panforge_core_add_message(
		array(
			'name'      => $name,
			'email'     => $email,
			'topic'     => $topic,
			'order_ref' => $order,
			'message'   => mb_substr( $message, 0, 5000 ),
		)
	);
	if ( ! $id ) {
		panforge_core_contact_redirect( 'invalid' );
	}

	$body  = '<p><strong>' . esc_html( $name ) . '</strong> &lt;' . esc_html( $email ) . '&gt;</p>';
	$body .= '<p>' . esc_html__( 'Topic:', 'panforge-core' ) . ' ' . esc_html( $topics[ $topic ] ) . ( $order ? ' · ' . esc_html__( 'Order', 'panforge-core' ) . ' #' . esc_html( $order ) : '' ) . '</p>';
	$body .= '<blockquote>' . nl2br( esc_html( $message ) ) . '</blockquote>';
	$body .= '<p><a href="' . esc_url( admin_url( 'admin.php?page=panforge-messages' ) ) . '">' . esc_html__( 'Open in Panforge → Messages', 'panforge-core' ) . '</a></p>';
	panforge_core_send_mail( get_option( 'admin_email' ), __( 'New contact message', 'panforge-core' ) . ': ' . $topics[ $topic ], __( 'New contact message', 'panforge-core' ), $body );

	do_action( 'panforge_contact_received', $id, $email, $topic );
	panforge_core_contact_redirect( 'sent' );
}
add_action( 'admin_post_nopriv_panforge_contact', 'panforge_core_contact_submit' );
add_action( 'admin_post_panforge_contact', 'panforge_core_contact_submit' );
