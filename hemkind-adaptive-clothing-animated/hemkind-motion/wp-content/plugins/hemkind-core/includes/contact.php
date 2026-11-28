<?php
/**
 * [hemkind_contact] — accessible contact form stored in `{prefix}hk_messages`, with honeypot,
 * an IP-hash rate limit, a copy to the store and an acknowledgement to the customer.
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
		'general' => __( 'A general question', 'hemkind-core' ),
		'fit'     => __( 'Fit, sizing or which closure suits me', 'hemkind-core' ),
		'order'   => __( 'An order, delivery or return', 'hemkind-core' ),
		'access'  => __( 'Help using this website', 'hemkind-core' ),
		'trade'   => __( 'Care homes, clinics and bulk orders', 'hemkind-core' ),
	);
}

/**
 * Preferred ways to reply.
 *
 * @return array
 */
function hemkind_core_contact_methods() {
	return array(
		'email' => __( 'Email', 'hemkind-core' ),
		'phone' => __( 'Phone call', 'hemkind-core' ),
		'text'  => __( 'Text message', 'hemkind-core' ),
	);
}

/**
 * Shortcode output.
 *
 * @return string
 */
function hemkind_core_contact_shortcode() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$state  = isset( $_GET['contact'] ) ? sanitize_key( $_GET['contact'] ) : '';
	$reason = isset( $_GET['reason'] ) ? sanitize_key( $_GET['reason'] ) : '';
	$token  = isset( $_GET['ct'] ) ? sanitize_key( $_GET['ct'] ) : '';
	// phpcs:enable
	$old  = $token ? get_transient( 'hk_ct_' . $token ) : array();
	$old  = is_array( $old ) ? $old : array();
	$user = wp_get_current_user();
	$val  = function ( $key, $default = '' ) use ( $old ) {
		return isset( $old[ $key ] ) ? $old[ $key ] : $default;
	};

	$messages = array(
		'missing' => __( 'Please add your name, a valid email address and a message.', 'hemkind-core' ),
		'nonce'   => __( 'Your session expired. Please send the form again.', 'hemkind-core' ),
		'slow'    => __( 'You’ve sent a few messages already — please wait a few minutes, or call us.', 'hemkind-core' ),
		'spam'    => __( 'Something went wrong. Please try again or call us.', 'hemkind-core' ),
	);

	ob_start();
	if ( 'sent' === $state ) {
		echo '<div class="hk-form-msg hk-form-msg--ok" role="status" tabindex="-1">' . esc_html__( 'Thank you — your message is with our care team. We reply within one business day, in the way you asked.', 'hemkind-core' ) . '</div>';
		return ob_get_clean();
	}
	if ( 'error' === $state ) {
		echo '<div class="hk-form-msg hk-form-msg--err" role="alert" tabindex="-1">' . esc_html( isset( $messages[ $reason ] ) ? $messages[ $reason ] : $messages['spam'] ) . '</div>';
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$topic = $val( 'topic', isset( $_GET['topic'] ) ? sanitize_key( $_GET['topic'] ) : 'general' );
	?>
	<form class="hk-form hk-contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<input type="hidden" name="action" value="hemkind_contact">
		<?php wp_nonce_field( 'hemkind_contact', 'hk_contact_nonce' ); ?>
		<p class="hk-hp" aria-hidden="true"><label>Website <input type="text" name="hk_website" tabindex="-1" autocomplete="off"></label></p>

		<div class="hk-field-row">
			<p class="hk-field"><label for="hkc_name"><?php esc_html_e( 'Your name', 'hemkind-core' ); ?> <span aria-hidden="true">*</span></label><input id="hkc_name" type="text" name="hkc_name" autocomplete="name" required aria-required="true" value="<?php echo esc_attr( $val( 'name', $user->exists() ? $user->display_name : '' ) ); ?>"></p>
			<p class="hk-field"><label for="hkc_email"><?php esc_html_e( 'Email', 'hemkind-core' ); ?> <span aria-hidden="true">*</span></label><input id="hkc_email" type="email" name="hkc_email" autocomplete="email" required aria-required="true" value="<?php echo esc_attr( $val( 'email', $user->exists() ? $user->user_email : '' ) ); ?>"></p>
		</div>
		<div class="hk-field-row">
			<p class="hk-field"><label for="hkc_phone"><?php esc_html_e( 'Phone', 'hemkind-core' ); ?> <span class="hint"><?php esc_html_e( '(optional)', 'hemkind-core' ); ?></span></label><input id="hkc_phone" type="tel" name="hkc_phone" autocomplete="tel" value="<?php echo esc_attr( $val( 'phone' ) ); ?>"></p>
			<p class="hk-field"><label for="hkc_order"><?php esc_html_e( 'Order number', 'hemkind-core' ); ?> <span class="hint"><?php esc_html_e( '(if it’s about an order)', 'hemkind-core' ); ?></span></label><input id="hkc_order" type="text" name="hkc_order" inputmode="numeric" value="<?php echo esc_attr( $val( 'order_ref' ) ); ?>"></p>
		</div>
		<p class="hk-field">
			<label for="hkc_topic"><?php esc_html_e( 'What is it about?', 'hemkind-core' ); ?></label>
			<select id="hkc_topic" name="hkc_topic">
				<?php foreach ( hemkind_core_contact_topics() as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $topic, $key ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<div class="hk-field">
			<fieldset>
				<legend><?php esc_html_e( 'How should we reply?', 'hemkind-core' ); ?></legend>
				<div class="hk-radio-cards">
					<?php foreach ( hemkind_core_contact_methods() as $key => $label ) : ?>
						<label><input type="radio" name="hkc_method" value="<?php echo esc_attr( $key ); ?>" <?php checked( $val( 'preferred_contact', 'email' ), $key ); ?>><?php echo esc_html( $label ); ?></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
		</div>
		<p class="hk-field"><label for="hkc_message"><?php esc_html_e( 'Your message', 'hemkind-core' ); ?> <span aria-hidden="true">*</span></label><textarea id="hkc_message" name="hkc_message" rows="6" required aria-required="true"><?php echo esc_textarea( $val( 'message' ) ); ?></textarea></p>
		<p><button type="submit" class="button button--dark button--lg"><?php esc_html_e( 'Send message', 'hemkind-core' ); ?></button></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'hemkind_contact', 'hemkind_core_contact_shortcode' );

/**
 * Handle the form.
 */
function hemkind_core_contact_submit() {
	global $wpdb;
	$back = remove_query_arg( array( 'contact', 'reason', 'ct', 'topic' ), hemkind_core_back_url() );
	$fail = function ( $reason, $data = array() ) use ( $back ) {
		$args = array( 'contact' => 'error', 'reason' => $reason );
		if ( $data ) {
			$token = strtolower( wp_generate_password( 12, false ) );
			set_transient( 'hk_ct_' . $token, $data, 10 * MINUTE_IN_SECONDS );
			$args['ct'] = $token;
		}
		wp_safe_redirect( add_query_arg( $args, $back ) . '#contact-form' );
		exit;
	};

	if ( ! isset( $_POST['hk_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['hk_contact_nonce'] ) ), 'hemkind_contact' ) ) {
		$fail( 'nonce' );
	}
	if ( ! empty( $_POST['hk_website'] ) ) {
		$fail( 'spam' );
	}
	$topics  = hemkind_core_contact_topics();
	$methods = hemkind_core_contact_methods();
	$topic   = isset( $_POST['hkc_topic'] ) ? sanitize_key( wp_unslash( $_POST['hkc_topic'] ) ) : 'general';
	$method  = isset( $_POST['hkc_method'] ) ? sanitize_key( wp_unslash( $_POST['hkc_method'] ) ) : 'email';
	$data    = array(
		'name'              => isset( $_POST['hkc_name'] ) ? sanitize_text_field( wp_unslash( $_POST['hkc_name'] ) ) : '',
		'email'             => isset( $_POST['hkc_email'] ) ? sanitize_email( wp_unslash( $_POST['hkc_email'] ) ) : '',
		'phone'             => isset( $_POST['hkc_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['hkc_phone'] ) ) : '',
		'order_ref'         => isset( $_POST['hkc_order'] ) ? sanitize_text_field( wp_unslash( $_POST['hkc_order'] ) ) : '',
		'topic'             => isset( $topics[ $topic ] ) ? $topic : 'general',
		'preferred_contact' => isset( $methods[ $method ] ) ? $method : 'email',
		'message'           => isset( $_POST['hkc_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['hkc_message'] ) ) : '',
	);
	$data['name']      = mb_substr( $data['name'], 0, 120 );
	$data['phone']     = mb_substr( $data['phone'], 0, 40 );
	$data['order_ref'] = mb_substr( $data['order_ref'], 0, 40 );
	$data['message']   = mb_substr( $data['message'], 0, 5000 );

	if ( '' === $data['name'] || ! is_email( $data['email'] ) || '' === trim( $data['message'] ) ) {
		$fail( 'missing', $data );
	}

	// Rate limit: 3 messages per 10 minutes per IP.
	$ip     = hemkind_core_ip_hash();
	$recent = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM ' . hemkind_core_table( 'messages' ) . ' WHERE ip_hash = %s AND created_at > %s', $ip, gmdate( 'Y-m-d H:i:s', time() - 10 * MINUTE_IN_SECONDS ) ) ); // phpcs:ignore WordPress.DB
	if ( $recent >= 3 ) {
		$fail( 'slow', $data );
	}

	$ok = $wpdb->insert( // phpcs:ignore WordPress.DB
		hemkind_core_table( 'messages' ),
		array_merge(
			$data,
			array(
				'user_id'    => get_current_user_id(),
				'status'     => 'new',
				'ip_hash'    => $ip,
				'created_at' => current_time( 'mysql', true ),
			)
		)
	);
	if ( ! $ok ) {
		$fail( 'spam', $data );
	}
	$id = (int) $wpdb->insert_id;

	$summary = '<ul><li><strong>' . esc_html__( 'Topic', 'hemkind-core' ) . ':</strong> ' . esc_html( $topics[ $data['topic'] ] ) . '</li><li><strong>' . esc_html__( 'Reply by', 'hemkind-core' ) . ':</strong> ' . esc_html( $methods[ $data['preferred_contact'] ] ) . ( $data['phone'] ? ' (' . esc_html( $data['phone'] ) . ')' : '' ) . '</li>' . ( $data['order_ref'] ? '<li><strong>' . esc_html__( 'Order', 'hemkind-core' ) . ':</strong> ' . esc_html( $data['order_ref'] ) . '</li>' : '' ) . '</ul><blockquote>' . nl2br( esc_html( $data['message'] ) ) . '</blockquote>';

	hemkind_core_mail(
		get_option( 'admin_email' ),
		/* translators: 1: name, 2: topic */
		sprintf( __( 'New message from %1$s — %2$s', 'hemkind-core' ), $data['name'], $topics[ $data['topic'] ] ),
		__( 'New customer message', 'hemkind-core' ),
		$summary . '<p><a href="' . esc_url( admin_url( 'admin.php?page=hemkind-messages&view=' . $id ) ) . '">' . esc_html__( 'Open in wp-admin', 'hemkind-core' ) . '</a></p>',
		array( 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>' )
	);
	hemkind_core_mail(
		$data['email'],
		/* translators: %s: site name */
		sprintf( __( 'We’ve got your message — %s', 'hemkind-core' ), get_bloginfo( 'name' ) ),
		__( 'Thanks for getting in touch', 'hemkind-core' ),
		/* translators: %s: name */
		'<p>' . esc_html( sprintf( __( 'Hi %s,', 'hemkind-core' ), $data['name'] ) ) . '</p><p>' . esc_html__( 'Our care team will reply within one business day. Here’s a copy of what you sent:', 'hemkind-core' ) . '</p>' . $summary
	);

	wp_safe_redirect( add_query_arg( 'contact', 'sent', $back ) . '#contact-form' );
	exit;
}
add_action( 'admin_post_nopriv_hemkind_contact', 'hemkind_core_contact_submit' );
add_action( 'admin_post_hemkind_contact', 'hemkind_core_contact_submit' );
