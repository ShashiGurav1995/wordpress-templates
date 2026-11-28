<?php
/**
 * Contact form: [hemkind_contact] → {prefix}hk_messages, admin email with Reply-To,
 * honeypot + nonce + per-IP rate limit. Managed under Hemkind → Messages.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Topics.
 *
 * @return array
 */
function hemkind_core_contact_topics() {
	return array(
		'sizing'        => __( 'Sizing & fit', 'hemkind-core' ),
		'product'       => __( 'A product or closure', 'hemkind-core' ),
		'order'         => __( 'An existing order', 'hemkind-core' ),
		'returns'       => __( 'Returns & exchanges', 'hemkind-core' ),
		'accessibility' => __( 'Website accessibility', 'hemkind-core' ),
		'trade'         => __( 'Clinics, care homes & trade', 'hemkind-core' ),
		'other'         => __( 'Something else', 'hemkind-core' ),
	);
}

/**
 * Preferred reply channels.
 *
 * @return array
 */
function hemkind_core_contact_reply_options() {
	return array(
		'email' => __( 'Email', 'hemkind-core' ),
		'phone' => __( 'Phone call', 'hemkind-core' ),
		'text'  => __( 'Text message', 'hemkind-core' ),
	);
}

/**
 * Shortcode.
 *
 * @return string
 */
function hemkind_core_contact_shortcode() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$state  = isset( $_GET['contact'] ) ? sanitize_key( $_GET['contact'] ) : '';
	$token  = isset( $_GET['ck'] ) ? sanitize_key( $_GET['ck'] ) : '';
	// phpcs:enable
	$old  = $token ? get_transient( 'hk_ct_' . $token ) : array();
	$old  = is_array( $old ) ? $old : array();
	$user = wp_get_current_user();
	$val  = function ( $key, $default = '' ) use ( $old ) {
		return isset( $old[ $key ] ) ? $old[ $key ] : $default;
	};

	$errors = array(
		'missing' => __( 'Please add your name, a valid email and a message, and tick the consent box.', 'hemkind-core' ),
		'phone'   => __( 'Please add a phone number so we can call or text you back.', 'hemkind-core' ),
		'slow'    => __( 'You’ve sent several messages in a short time — please wait a few minutes, or call us.', 'hemkind-core' ),
		'nonce'   => __( 'Your session expired. Please send the form again.', 'hemkind-core' ),
		'spam'    => __( 'Something went wrong. Please try again or call us.', 'hemkind-core' ),
	);

	ob_start();
	echo '<div id="contact" class="hk-contact">';
	if ( 'sent' === $state ) {
		echo '<div class="hk-form-msg hk-form-msg--ok" role="status" tabindex="-1">' . esc_html__( 'Thank you — your message is with our care team. We reply within one business day, in the way you asked.', 'hemkind-core' ) . '</div>';
		echo '</div>';
		return ob_get_clean();
	}
	if ( 'error' === $state ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$reason = isset( $_GET['reason'] ) ? sanitize_key( $_GET['reason'] ) : 'spam';
		echo '<div class="hk-form-msg hk-form-msg--err" role="alert">' . esc_html( isset( $errors[ $reason ] ) ? $errors[ $reason ] : $errors['spam'] ) . '</div>';
	}
	?>
	<form class="hk-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<input type="hidden" name="action" value="hemkind_contact">
		<?php wp_nonce_field( 'hemkind_contact', 'hk_contact_nonce' ); ?>
		<p class="hk-hp" aria-hidden="true"><label>Website <input type="text" name="hk_website" tabindex="-1" autocomplete="off"></label></p>

		<div class="hk-field-row">
			<p class="hk-field"><label for="hkc_name"><?php esc_html_e( 'Your name', 'hemkind-core' ); ?> <span aria-hidden="true">*</span></label><input id="hkc_name" type="text" name="hkc_name" autocomplete="name" required aria-required="true" value="<?php echo esc_attr( $val( 'name', $user->exists() ? $user->display_name : '' ) ); ?>"></p>
			<p class="hk-field"><label for="hkc_email"><?php esc_html_e( 'Email', 'hemkind-core' ); ?> <span aria-hidden="true">*</span></label><input id="hkc_email" type="email" name="hkc_email" autocomplete="email" required aria-required="true" value="<?php echo esc_attr( $val( 'email', $user->exists() ? $user->user_email : '' ) ); ?>"></p>
		</div>
		<div class="hk-field-row">
			<p class="hk-field">
				<label for="hkc_topic"><?php esc_html_e( 'What is it about?', 'hemkind-core' ); ?></label>
				<select id="hkc_topic" name="hkc_topic">
					<?php foreach ( hemkind_core_contact_topics() as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $val( 'topic', 'sizing' ), $key ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="hk-field"><label for="hkc_order"><?php esc_html_e( 'Order number', 'hemkind-core' ); ?> <span class="hint"><?php esc_html_e( '(if you have one)', 'hemkind-core' ); ?></span></label><input id="hkc_order" type="text" name="hkc_order" inputmode="numeric" value="<?php echo esc_attr( $val( 'order_ref' ) ); ?>"></p>
		</div>
		<p class="hk-field"><label for="hkc_message"><?php esc_html_e( 'Your message', 'hemkind-core' ); ?> <span aria-hidden="true">*</span></label><textarea id="hkc_message" name="hkc_message" required aria-required="true"><?php echo esc_textarea( $val( 'message' ) ); ?></textarea></p>

		<div class="hk-field">
			<fieldset>
				<legend><?php esc_html_e( 'How should we reply?', 'hemkind-core' ); ?></legend>
				<div class="hk-radio-cards">
					<?php foreach ( hemkind_core_contact_reply_options() as $key => $label ) : ?>
						<label><input type="radio" name="hkc_reply" value="<?php echo esc_attr( $key ); ?>" <?php checked( $val( 'reply_by', 'email' ), $key ); ?>><?php echo esc_html( $label ); ?></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
		</div>
		<p class="hk-field"><label for="hkc_phone"><?php esc_html_e( 'Phone', 'hemkind-core' ); ?> <span class="hint"><?php esc_html_e( '(needed for a call or text back)', 'hemkind-core' ); ?></span></label><input id="hkc_phone" type="tel" name="hkc_phone" autocomplete="tel" value="<?php echo esc_attr( $val( 'phone' ) ); ?>"></p>

		<label class="hk-consent"><input type="checkbox" name="hkc_consent" value="1" required aria-required="true"><span><?php esc_html_e( 'I agree that Hemkind can store these details to answer my message.', 'hemkind-core' ); ?></span></label>

		<p><button type="submit" class="button button--dark button--lg"><?php esc_html_e( 'Send message', 'hemkind-core' ); ?></button></p>
	</form>
	<?php
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'hemkind_contact', 'hemkind_core_contact_shortcode' );

/**
 * Handle submissions.
 */
function hemkind_core_contact_submit() {
	global $wpdb;
	$back = remove_query_arg( array( 'contact', 'reason', 'ck' ), hemkind_core_back_url() );
	$fail = function ( $reason, $data = array() ) use ( $back ) {
		$args = array( 'contact' => 'error', 'reason' => $reason );
		if ( $data ) {
			$token = strtolower( wp_generate_password( 12, false ) );
			set_transient( 'hk_ct_' . $token, $data, 10 * MINUTE_IN_SECONDS );
			$args['ck'] = $token;
		}
		wp_safe_redirect( add_query_arg( $args, $back ) . '#contact' );
		exit;
	};

	if ( ! isset( $_POST['hk_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['hk_contact_nonce'] ) ), 'hemkind_contact' ) ) {
		$fail( 'nonce' );
	}
	if ( ! empty( $_POST['hk_website'] ) ) {
		$fail( 'spam' );
	}

	$topics  = hemkind_core_contact_topics();
	$replies = hemkind_core_contact_reply_options();
	$topic   = isset( $_POST['hkc_topic'] ) ? sanitize_key( wp_unslash( $_POST['hkc_topic'] ) ) : 'other';
	$reply   = isset( $_POST['hkc_reply'] ) ? sanitize_key( wp_unslash( $_POST['hkc_reply'] ) ) : 'email';
	$data    = array(
		'name'      => isset( $_POST['hkc_name'] ) ? sanitize_text_field( wp_unslash( $_POST['hkc_name'] ) ) : '',
		'email'     => isset( $_POST['hkc_email'] ) ? sanitize_email( wp_unslash( $_POST['hkc_email'] ) ) : '',
		'phone'     => isset( $_POST['hkc_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['hkc_phone'] ) ) : '',
		'topic'     => isset( $topics[ $topic ] ) ? $topic : 'other',
		'order_ref' => isset( $_POST['hkc_order'] ) ? substr( sanitize_text_field( wp_unslash( $_POST['hkc_order'] ) ), 0, 40 ) : '',
		'reply_by'  => isset( $replies[ $reply ] ) ? $reply : 'email',
		'message'   => isset( $_POST['hkc_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['hkc_message'] ) ) : '',
	);

	if ( '' === $data['name'] || ! is_email( $data['email'] ) || '' === trim( $data['message'] ) || empty( $_POST['hkc_consent'] ) ) {
		$fail( 'missing', $data );
	}
	if ( 'email' !== $data['reply_by'] && '' === $data['phone'] ) {
		$fail( 'phone', $data );
	}

	// Rate limit: 3 messages per 10 minutes per IP.
	$ip    = hemkind_core_ip_hash();
	$table = hemkind_core_table( 'messages' );
	$count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE ip_hash = %s AND created_at > %s", $ip, gmdate( 'Y-m-d H:i:s', time() - 10 * MINUTE_IN_SECONDS ) ) ); // phpcs:ignore WordPress.DB
	if ( $count >= 3 ) {
		$fail( 'slow', $data );
	}

	$ok = $wpdb->insert( // phpcs:ignore WordPress.DB
		$table,
		array_merge(
			$data,
			array(
				'status'     => 'new',
				'user_id'    => get_current_user_id(),
				'ip_hash'    => $ip,
				'created_at' => current_time( 'mysql', true ),
			)
		)
	);
	if ( ! $ok ) {
		$fail( 'spam', $data );
	}
	$id = (int) $wpdb->insert_id;

	hemkind_core_mail(
		get_option( 'admin_email' ),
		/* translators: 1: topic, 2: name */
		sprintf( __( '[Contact] %1$s — %2$s', 'hemkind-core' ), $topics[ $data['topic'] ], $data['name'] ),
		__( 'New message from the website', 'hemkind-core' ),
		'<p><strong>' . esc_html( $data['name'] ) . '</strong> &lt;' . esc_html( $data['email'] ) . '&gt;' . ( $data['phone'] ? ' · ' . esc_html( $data['phone'] ) : '' ) . '</p>' .
		/* translators: %s: reply channel */
		'<p>' . esc_html( sprintf( __( 'Prefers a reply by: %s', 'hemkind-core' ), $replies[ $data['reply_by'] ] ) ) . ( $data['order_ref'] ? ' · ' . esc_html__( 'Order', 'hemkind-core' ) . ' #' . esc_html( $data['order_ref'] ) : '' ) . '</p>' .
		'<blockquote>' . nl2br( esc_html( $data['message'] ) ) . '</blockquote>' .
		'<p><a href="' . esc_url( admin_url( 'admin.php?page=hemkind&view=' . $id ) ) . '">' . esc_html__( 'Open in Hemkind → Messages', 'hemkind-core' ) . '</a></p>',
		array( 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>' )
	);

	/**
	 * Fires after a contact message is stored.
	 *
	 * @param int   $id   Message ID.
	 * @param array $data Message data.
	 */
	do_action( 'hemkind_contact_received', $id, $data );

	wp_safe_redirect( add_query_arg( 'contact', 'sent', $back ) . '#contact' );
	exit;
}
add_action( 'admin_post_nopriv_hemkind_contact', 'hemkind_core_contact_submit' );
add_action( 'admin_post_hemkind_contact', 'hemkind_core_contact_submit' );
