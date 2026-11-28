<?php
/**
 * Contact form: [crumbwright_contact]. Messages are stored in {prefix}cw_messages
 * (see db.php), emailed to the store, and acknowledged to the customer.
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shortcode markup (reuses the booking form styles).
 *
 * @return string
 */
function crumbwright_core_contact_shortcode() {
	// phpcs:disable WordPress.Security.NonceVerification
	$state = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';
	$topic = isset( $_GET['topic'] ) ? sanitize_key( wp_unslash( $_GET['topic'] ) ) : '';
	// phpcs:enable
	$messages = array(
		'sent'    => __( 'Thanks — your message is with our bakers. We reply within one business day (usually much sooner).', 'crumbwright-core' ),
		'invalid' => __( 'Please add your name, a valid email and a message of at least 10 characters.', 'crumbwright-core' ),
		'expired' => __( 'Your session expired. Please send the form again.', 'crumbwright-core' ),
		'slow'    => __( 'You’ve sent a few messages in a short time. Please wait a little and try again.', 'crumbwright-core' ),
		'error'   => __( 'Sorry, something went wrong saving your message. Please email us instead.', 'crumbwright-core' ),
	);
	$user = wp_get_current_user();
	ob_start();
	?>
	<div class="cw-booking cw-contact" id="cw-contact">
		<?php if ( isset( $messages[ $state ] ) ) : ?>
			<p class="cw-notice<?php echo 'sent' === $state ? ' cw-notice--ok' : ' cw-notice--error'; ?>" role="<?php echo 'sent' === $state ? 'status' : 'alert'; ?>"><?php echo esc_html( $messages[ $state ] ); ?></p>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="cw-booking__form">
			<fieldset>
				<legend><?php esc_html_e( 'Write to the bakehouse', 'crumbwright-core' ); ?></legend>
				<div class="cw-form-grid">
					<p>
						<label for="cw-c-name"><?php esc_html_e( 'Name', 'crumbwright-core' ); ?></label>
						<input id="cw-c-name" type="text" name="cw_name" autocomplete="name" required maxlength="120" value="<?php echo esc_attr( $user->exists() ? $user->display_name : '' ); ?>">
					</p>
					<p>
						<label for="cw-c-email"><?php esc_html_e( 'Email', 'crumbwright-core' ); ?></label>
						<input id="cw-c-email" type="email" name="cw_email" autocomplete="email" required value="<?php echo esc_attr( $user->exists() ? $user->user_email : '' ); ?>">
					</p>
					<p>
						<label for="cw-c-topic"><?php esc_html_e( 'Topic', 'crumbwright-core' ); ?></label>
						<select id="cw-c-topic" name="cw_topic">
							<?php foreach ( crumbwright_core_contact_topics() as $key => $label ) : ?>
								<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $topic, $key ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
					<p>
						<label for="cw-c-order"><?php esc_html_e( 'Order number (optional)', 'crumbwright-core' ); ?></label>
						<input id="cw-c-order" type="text" name="cw_order" inputmode="numeric" maxlength="40">
					</p>
				</div>
				<p>
					<label for="cw-c-message"><?php esc_html_e( 'Message', 'crumbwright-core' ); ?></label>
					<textarea id="cw-c-message" name="cw_message" rows="5" required minlength="10" maxlength="5000" placeholder="<?php esc_attr_e( 'Tell us what you’re baking, what arrived, or what you need…', 'crumbwright-core' ); ?>"></textarea>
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
 * Redirect back with a state flag.
 *
 * @param string $state State key.
 */
function crumbwright_core_contact_redirect( $state ) {
	$url = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$url = remove_query_arg( array( 'contact', 'topic' ), $url );
	wp_safe_redirect( add_query_arg( 'contact', $state, $url ) . '#cw-contact' );
	exit;
}

/**
 * Handle the post (admin-post, guests and logged-in users).
 */
function crumbwright_core_contact_submit() {
	if ( ! isset( $_POST['crumbwright_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['crumbwright_contact_nonce'] ) ), 'crumbwright_contact' ) ) {
		crumbwright_core_contact_redirect( 'expired' );
	}
	if ( ! empty( $_POST['cw_website'] ) ) { // Honeypot: pretend success.
		crumbwright_core_contact_redirect( 'sent' );
	}
	$data = array(
		'name'      => isset( $_POST['cw_name'] ) ? sanitize_text_field( wp_unslash( $_POST['cw_name'] ) ) : '',
		'email'     => isset( $_POST['cw_email'] ) ? sanitize_email( wp_unslash( $_POST['cw_email'] ) ) : '',
		'topic'     => isset( $_POST['cw_topic'] ) ? sanitize_key( wp_unslash( $_POST['cw_topic'] ) ) : 'general',
		'order_ref' => isset( $_POST['cw_order'] ) ? sanitize_text_field( wp_unslash( $_POST['cw_order'] ) ) : '',
		'message'   => isset( $_POST['cw_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['cw_message'] ) ) : '',
	);
	if ( '' === $data['name'] || ! is_email( $data['email'] ) || mb_strlen( $data['message'] ) < 10 ) {
		crumbwright_core_contact_redirect( 'invalid' );
	}

	// Light rate limit: 5 messages per hour per IP.
	$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key  = 'cw_contact_' . md5( $ip );
	$hits = (int) get_transient( $key );
	if ( $hits >= 5 ) {
		crumbwright_core_contact_redirect( 'slow' );
	}
	set_transient( $key, $hits + 1, HOUR_IN_SECONDS );

	$data['message'] = mb_substr( $data['message'], 0, 5000 );
	$id              = crumbwright_core_add_message( $data );
	if ( ! $id ) {
		crumbwright_core_contact_redirect( 'error' );
	}

	$topics = crumbwright_core_contact_topics();
	$topic  = isset( $topics[ $data['topic'] ] ) ? $topics[ $data['topic'] ] : $topics['general'];
	$body   = '<p><strong>' . esc_html( $data['name'] ) . '</strong> &lt;' . esc_html( $data['email'] ) . '&gt;</p>'
		. '<p>' . esc_html__( 'Topic:', 'crumbwright-core' ) . ' ' . esc_html( $topic ) . ( $data['order_ref'] ? ' · ' . esc_html__( 'Order', 'crumbwright-core' ) . ' ' . esc_html( $data['order_ref'] ) : '' ) . '</p>'
		. '<p>' . nl2br( esc_html( $data['message'] ) ) . '</p>'
		. '<p><a href="' . esc_url( admin_url( 'admin.php?page=crumbwright-messages' ) ) . '">' . esc_html__( 'Open in the Messages inbox', 'crumbwright-core' ) . '</a></p>';
	/* translators: %s: topic */
	crumbwright_core_send_mail( get_option( 'admin_email' ), sprintf( __( 'New message: %s', 'crumbwright-core' ), $topic ), __( 'A baker wrote in', 'crumbwright-core' ), $body );
	crumbwright_core_send_mail(
		$data['email'],
		__( 'We’ve got your message', 'crumbwright-core' ),
		__( 'Thanks for writing to Crumbwright', 'crumbwright-core' ),
		'<p>' . esc_html__( 'A real baker will reply within one business day. Here’s a copy of what you sent:', 'crumbwright-core' ) . '</p><blockquote>' . nl2br( esc_html( $data['message'] ) ) . '</blockquote>'
	);
	do_action( 'crumbwright_contact_received', $id, $data );
	crumbwright_core_contact_redirect( 'sent' );
}
add_action( 'admin_post_nopriv_crumbwright_contact', 'crumbwright_core_contact_submit' );
add_action( 'admin_post_crumbwright_contact', 'crumbwright_core_contact_submit' );
