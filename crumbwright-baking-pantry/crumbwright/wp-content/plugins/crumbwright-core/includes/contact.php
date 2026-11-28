<?php
/**
 * Contact form: [crumbwright_contact]. Messages go to the {prefix}cw_messages
 * table (Crumbwright → Messages) and the store admin gets an email.
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Topics offered on the form.
 *
 * @return array slug => label
 */
function crumbwright_core_contact_topics() {
	return apply_filters(
		'crumbwright_contact_topics',
		array(
			'order'     => __( 'An order I placed', 'crumbwright-core' ),
			'product'   => __( 'Choosing an ingredient', 'crumbwright-core' ),
			'classes'   => __( 'Classes & bookings', 'crumbwright-core' ),
			'wholesale' => __( 'Wholesale & bakeries', 'crumbwright-core' ),
			'other'     => __( 'Something else', 'crumbwright-core' ),
		)
	);
}

/**
 * Shortcode markup.
 *
 * @return string
 */
function crumbwright_core_contact_shortcode() {
	$state    = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$messages = array(
		'sent'    => __( 'Thanks — your message is with our bakers. We reply within one business day.', 'crumbwright-core' ),
		'invalid' => __( 'Please add your name, a valid email and a message of at least 10 characters.', 'crumbwright-core' ),
		'expired' => __( 'Your session expired. Please send the form again.', 'crumbwright-core' ),
		'slow'    => __( 'You’ve sent a few messages in a row — please wait ten minutes and try again.', 'crumbwright-core' ),
	);
	$user  = wp_get_current_user();
	$name  = $user->exists() ? $user->display_name : '';
	$email = $user->exists() ? $user->user_email : '';
	ob_start();
	?>
	<div class="cw-booking cw-contact" id="cw-contact">
		<?php if ( isset( $messages[ $state ] ) ) : ?>
			<p class="cw-notice<?php echo 'sent' === $state ? ' cw-notice--ok' : ' cw-notice--error'; ?>" role="<?php echo 'sent' === $state ? 'status' : 'alert'; ?>"><?php echo esc_html( $messages[ $state ] ); ?></p>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="cw-booking__form">
			<fieldset>
				<legend><?php esc_html_e( 'Send us a note', 'crumbwright-core' ); ?></legend>
				<div class="cw-form-grid">
					<p>
						<label for="cw-c-name"><?php esc_html_e( 'Name', 'crumbwright-core' ); ?></label>
						<input id="cw-c-name" type="text" name="cw_name" autocomplete="name" maxlength="120" value="<?php echo esc_attr( $name ); ?>" required>
					</p>
					<p>
						<label for="cw-c-email"><?php esc_html_e( 'Email', 'crumbwright-core' ); ?></label>
						<input id="cw-c-email" type="email" name="cw_email" autocomplete="email" maxlength="190" value="<?php echo esc_attr( $email ); ?>" required>
					</p>
					<p>
						<label for="cw-c-topic"><?php esc_html_e( 'Topic', 'crumbwright-core' ); ?></label>
						<select id="cw-c-topic" name="cw_topic">
							<?php foreach ( crumbwright_core_contact_topics() as $slug => $label ) : ?>
								<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
					<p>
						<label for="cw-c-order"><?php esc_html_e( 'Order number (optional)', 'crumbwright-core' ); ?></label>
						<input id="cw-c-order" type="text" name="cw_order" maxlength="40" inputmode="numeric">
					</p>
				</div>
				<p>
					<label for="cw-c-message"><?php esc_html_e( 'Message', 'crumbwright-core' ); ?></label>
					<textarea id="cw-c-message" name="cw_message" rows="6" minlength="10" maxlength="5000" required placeholder="<?php esc_attr_e( 'Tell us what you’re baking and how we can help…', 'crumbwright-core' ); ?>"></textarea>
				</p>
			</fieldset>
			<input type="hidden" name="action" value="crumbwright_contact">
			<?php wp_nonce_field( 'crumbwright_contact', 'crumbwright_contact_nonce' ); ?>
			<div class="cw-hp" aria-hidden="true"><label>Website <input type="text" name="cw_website" tabindex="-1" autocomplete="off"></label></div>
			<button type="submit" class="cw-btn"><?php esc_html_e( 'Send message', 'crumbwright-core' ); ?></button>
			<p class="cw-small"><?php esc_html_e( 'We only use your details to answer this message.', 'crumbwright-core' ); ?></p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'crumbwright_contact', 'crumbwright_core_contact_shortcode' );

/**
 * Redirect back to the form.
 *
 * @param string $state State key.
 */
function crumbwright_core_contact_redirect( $state ) {
	$url = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'contact', $state, remove_query_arg( 'contact', $url ) ) . '#cw-contact' );
	exit;
}

/**
 * Handle submissions (admin-post, guests and members).
 */
function crumbwright_core_contact_submit() {
	if ( ! isset( $_POST['crumbwright_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['crumbwright_contact_nonce'] ) ), 'crumbwright_contact' ) ) {
		crumbwright_core_contact_redirect( 'expired' );
	}
	if ( ! empty( $_POST['cw_website'] ) ) { // Honeypot: pretend success.
		crumbwright_core_contact_redirect( 'sent' );
	}
	$name    = isset( $_POST['cw_name'] ) ? sanitize_text_field( wp_unslash( $_POST['cw_name'] ) ) : '';
	$email   = isset( $_POST['cw_email'] ) ? sanitize_email( wp_unslash( $_POST['cw_email'] ) ) : '';
	$topic   = isset( $_POST['cw_topic'] ) ? sanitize_key( wp_unslash( $_POST['cw_topic'] ) ) : 'other';
	$order   = isset( $_POST['cw_order'] ) ? sanitize_text_field( wp_unslash( $_POST['cw_order'] ) ) : '';
	$message = isset( $_POST['cw_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['cw_message'] ) ) : '';
	$topics  = crumbwright_core_contact_topics();
	if ( ! isset( $topics[ $topic ] ) ) {
		$topic = 'other';
	}
	if ( ! $name || ! is_email( $email ) || mb_strlen( $message ) < 10 ) {
		crumbwright_core_contact_redirect( 'invalid' );
	}

	// Rate limit: 3 messages per visitor per 10 minutes.
	$key  = 'cw_contact_' . crumbwright_core_ip_hash();
	$sent = (int) get_transient( $key );
	if ( $sent >= 3 ) {
		crumbwright_core_contact_redirect( 'slow' );
	}
	set_transient( $key, $sent + 1, 10 * MINUTE_IN_SECONDS );

	$id = crumbwright_core_add_message(
		array(
			'name'      => $name,
			'email'     => $email,
			'topic'     => $topic,
			'order_ref' => $order,
			'message'   => mb_substr( $message, 0, 5000 ),
		)
	);
	if ( ! $id ) {
		crumbwright_core_contact_redirect( 'invalid' );
	}

	$body  = '<p><strong>' . esc_html( $name ) . '</strong> &lt;' . esc_html( $email ) . '&gt;</p>';
	$body .= '<p>' . esc_html__( 'Topic:', 'crumbwright-core' ) . ' ' . esc_html( $topics[ $topic ] ) . ( $order ? ' · ' . esc_html__( 'Order', 'crumbwright-core' ) . ' #' . esc_html( $order ) : '' ) . '</p>';
	$body .= '<blockquote>' . nl2br( esc_html( $message ) ) . '</blockquote>';
	$body .= '<p><a href="' . esc_url( admin_url( 'admin.php?page=crumbwright-messages' ) ) . '">' . esc_html__( 'Open in Crumbwright → Messages', 'crumbwright-core' ) . '</a></p>';
	crumbwright_core_send_mail( get_option( 'admin_email' ), __( 'New contact message', 'crumbwright-core' ) . ': ' . $topics[ $topic ], __( 'New contact message', 'crumbwright-core' ), $body );

	do_action( 'crumbwright_contact_received', $id, $email, $topic );
	crumbwright_core_contact_redirect( 'sent' );
}
add_action( 'admin_post_nopriv_crumbwright_contact', 'crumbwright_core_contact_submit' );
add_action( 'admin_post_crumbwright_contact', 'crumbwright_core_contact_submit' );
