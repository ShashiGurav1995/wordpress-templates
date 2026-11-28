<?php
/**
 * Contact form → {prefix}cw_messages inbox (Cairnwild → Messages) + email to the shop.
 *
 * Shortcode: [cairnwild_contact]
 *
 * @package CairnwildCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Topics.
 *
 * @return array
 */
function cairnwild_contact_topics() {
	return apply_filters(
		'cairnwild_contact_topics',
		array(
			'general'  => __( 'Gear advice / general question', 'cairnwild-core' ),
			'order'    => __( 'An order I placed', 'cairnwild-core' ),
			'return'   => __( 'Return or exchange', 'cairnwild-core' ),
			'repair'   => __( 'Repair program', 'cairnwild-core' ),
			'rental'   => __( 'Rentals & clinics', 'cairnwild-core' ),
			'wholesale' => __( 'Groups, clubs & wholesale', 'cairnwild-core' ),
		)
	);
}

/**
 * Message statuses.
 *
 * @return array
 */
function cairnwild_message_statuses() {
	return array(
		'new'      => __( 'New', 'cairnwild-core' ),
		'read'     => __( 'Read', 'cairnwild-core' ),
		'replied'  => __( 'Replied', 'cairnwild-core' ),
		'archived' => __( 'Archived', 'cairnwild-core' ),
	);
}

/**
 * Contact form shortcode.
 *
 * @return string
 */
function cairnwild_contact_shortcode() {
	$status = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$topic  = isset( $_GET['topic'] ) ? sanitize_key( wp_unslash( $_GET['topic'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification
	$user   = wp_get_current_user();
	ob_start();
	?>
	<section class="cw-contact" id="cw-contact">
		<?php if ( 'sent' === $status ) : ?>
			<div class="woocommerce-message" role="status"><?php esc_html_e( 'Thanks, your message is in. A real human from our team will reply within one business day.', 'cairnwild-core' ); ?></div>
		<?php elseif ( 'error' === $status ) : ?>
			<div class="woocommerce-error" role="alert"><?php esc_html_e( 'Please add your name, a valid email and a message (at least 10 characters).', 'cairnwild-core' ); ?></div>
		<?php elseif ( 'slow' === $status ) : ?>
			<div class="woocommerce-error" role="alert"><?php esc_html_e( 'You have sent several messages in a short time. Please wait a few minutes and try again.', 'cairnwild-core' ); ?></div>
		<?php endif; ?>
		<form class="cw-form cw-contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="cairnwild_contact">
			<input type="hidden" name="return" value="<?php echo esc_url( get_permalink() ); ?>">
			<?php wp_nonce_field( 'cairnwild_contact', 'cairnwild_contact_nonce' ); ?>
			<div class="cw-form__grid">
				<p>
					<label for="cw-c-name"><?php esc_html_e( 'Full name', 'cairnwild-core' ); ?></label>
					<input id="cw-c-name" type="text" name="name" required maxlength="120" autocomplete="name" value="<?php echo esc_attr( $user->exists() ? $user->display_name : '' ); ?>">
				</p>
				<p>
					<label for="cw-c-email"><?php esc_html_e( 'Email', 'cairnwild-core' ); ?></label>
					<input id="cw-c-email" type="email" name="email" required maxlength="190" autocomplete="email" value="<?php echo esc_attr( $user->exists() ? $user->user_email : '' ); ?>">
				</p>
				<p>
					<label for="cw-c-topic"><?php esc_html_e( 'Topic', 'cairnwild-core' ); ?></label>
					<select id="cw-c-topic" name="topic">
						<?php foreach ( cairnwild_contact_topics() as $key => $label ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $topic, $key ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<p>
					<label for="cw-c-order"><?php esc_html_e( 'Order number (optional)', 'cairnwild-core' ); ?></label>
					<input id="cw-c-order" type="text" name="order_ref" maxlength="40" inputmode="numeric">
				</p>
				<p class="cw-span-2">
					<label for="cw-c-phone"><?php esc_html_e( 'Phone (optional)', 'cairnwild-core' ); ?></label>
					<input id="cw-c-phone" type="tel" name="phone" maxlength="40" autocomplete="tel">
				</p>
				<p class="cw-span-2">
					<label for="cw-c-message"><?php esc_html_e( 'How can we help?', 'cairnwild-core' ); ?></label>
					<textarea id="cw-c-message" name="message" rows="5" required minlength="10" maxlength="5000"></textarea>
				</p>
				<p class="cw-hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
			</div>
			<button class="button alt" type="submit"><?php esc_html_e( 'Send message', 'cairnwild-core' ); ?></button>
			<p class="cw-form__note"><?php esc_html_e( 'We reply within one business day, Monday to Saturday.', 'cairnwild-core' ); ?></p>
		</form>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cairnwild_contact', 'cairnwild_contact_shortcode' );

/**
 * Handle submissions (PRG).
 */
function cairnwild_handle_contact() {
	$return = isset( $_POST['return'] ) ? esc_url_raw( wp_unslash( $_POST['return'] ) ) : home_url( '/' );
	$return = wp_validate_redirect( remove_query_arg( 'contact', $return ), home_url( '/' ) );
	$go     = function ( $state ) use ( $return ) {
		wp_safe_redirect( add_query_arg( 'contact', $state, $return ) . '#cw-contact' );
		exit;
	};

	if ( ! isset( $_POST['cairnwild_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cairnwild_contact_nonce'] ), 'cairnwild_contact' ) ) {
		$go( 'error' );
	}
	if ( ! empty( $_POST['website'] ) ) {
		$go( 'sent' ); // Honeypot: pretend success.
	}

	$topics  = cairnwild_contact_topics();
	$name    = isset( $_POST['name'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['name'] ) ), 0, 120 ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['phone'] ) ), 0, 40 ) : '';
	$topic   = isset( $_POST['topic'] ) ? sanitize_key( wp_unslash( $_POST['topic'] ) ) : 'general';
	$order   = isset( $_POST['order_ref'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['order_ref'] ) ), 0, 40 ) : '';
	$message = isset( $_POST['message'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['message'] ) ), 0, 5000 ) : '';
	$topic   = isset( $topics[ $topic ] ) ? $topic : 'general';

	if ( ! $name || ! is_email( $email ) || mb_strlen( $message ) < 10 ) {
		$go( 'error' );
	}
	if ( ! cairnwild_throttle( 'contact', 4, 900 ) ) {
		$go( 'slow' );
	}

	global $wpdb;
	$wpdb->insert(
		cairnwild_table( 'messages' ),
		array(
			'name'       => $name,
			'email'      => strtolower( $email ),
			'phone'      => $phone,
			'topic'      => $topic,
			'order_ref'  => $order,
			'message'    => $message,
			'status'     => 'new',
			'ip_hash'    => cairnwild_ip_hash(),
			'created_at' => current_time( 'mysql' ),
		)
	);
	$id = (int) $wpdb->insert_id;

	$body = sprintf( "%s: %s\n%s: %s\n%s: %s\n%s: %s\n%s: %s\n\n%s\n\n%s", __( 'From', 'cairnwild-core' ), $name, __( 'Email', 'cairnwild-core' ), $email, __( 'Phone', 'cairnwild-core' ), $phone ? $phone : '-', __( 'Topic', 'cairnwild-core' ), $topics[ $topic ], __( 'Order', 'cairnwild-core' ), $order ? $order : '-', $message, admin_url( 'admin.php?page=cairnwild-messages&view=' . $id ) );
	wp_mail(
		get_option( 'admin_email' ),
		/* translators: %s: topic */
		sprintf( __( 'New message: %s', 'cairnwild-core' ), $topics[ $topic ] ),
		$body,
		array( 'Reply-To: ' . $name . ' <' . $email . '>' )
	);
	do_action( 'cairnwild_new_message', $id );
	$go( 'sent' );
}
add_action( 'admin_post_cairnwild_contact', 'cairnwild_handle_contact' );
add_action( 'admin_post_nopriv_cairnwild_contact', 'cairnwild_handle_contact' );
