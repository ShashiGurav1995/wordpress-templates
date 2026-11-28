<?php
/**
 * Contact form: [lullhaven_contact] → {prefix}lh_messages, emailed to the team,
 * read and answered from Lullhaven → Messages.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Message topics.
 *
 * @return array
 */
function lhc_contact_topics() {
	return array(
		'order'   => __( 'An order or delivery', 'lullhaven-core' ),
		'product' => __( 'A product question', 'lullhaven-core' ),
		'safety'  => __( 'A safety concern or recall', 'lullhaven-core' ),
		'returns' => __( 'Returns & exchanges', 'lullhaven-core' ),
		'other'   => __( 'Something else', 'lullhaven-core' ),
	);
}

/**
 * Shortcode: [lullhaven_contact]
 *
 * @return string
 */
function lhc_contact_shortcode() {
	$state  = isset( $_GET['lh_contact'] ) ? sanitize_key( wp_unslash( $_GET['lh_contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$user   = wp_get_current_user();
	$errors = array(
		'error' => __( 'Please add your name, a valid email and a message (at least 10 characters).', 'lullhaven-core' ),
		'slow'  => __( 'You’ve sent a few messages already — please wait a few minutes before sending another.', 'lullhaven-core' ),
	);
	ob_start();
	?>
	<div class="lh-contact" id="contact-form">
		<?php if ( 'sent' === $state ) : ?>
			<div class="lh-alert lh-alert--success" role="status">
				<?php echo lhc_icon( 'check' ); // phpcs:ignore ?>
				<div>
					<strong><?php esc_html_e( 'Message sent — thank you!', 'lullhaven-core' ); ?></strong>
					<p><?php esc_html_e( 'A real person on the Lullhaven team will reply by email, usually within one business day.', 'lullhaven-core' ); ?></p>
				</div>
			</div>
		<?php elseif ( isset( $errors[ $state ] ) ) : ?>
			<div class="lh-alert lh-alert--error" role="alert"><p><?php echo esc_html( $errors[ $state ] ); ?></p></div>
		<?php endif; ?>

		<form class="lh-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="lh_contact">
			<input type="hidden" name="redirect" value="<?php echo esc_url( get_permalink() ); ?>">
			<?php wp_nonce_field( 'lh_contact', 'lh_contact_nonce' ); ?>
			<p class="lh-hp" aria-hidden="true"><label>Leave empty<input type="text" name="lh_url" tabindex="-1" autocomplete="off"></label></p>
			<div class="lh-form__grid">
				<p class="lh-field">
					<label for="lhc_name"><?php esc_html_e( 'Your name', 'lullhaven-core' ); ?> <span aria-hidden="true">*</span></label>
					<input id="lhc_name" name="lh_name" type="text" required maxlength="190" autocomplete="name" value="<?php echo esc_attr( $user->exists() ? $user->display_name : '' ); ?>">
				</p>
				<p class="lh-field">
					<label for="lhc_email"><?php esc_html_e( 'Email', 'lullhaven-core' ); ?> <span aria-hidden="true">*</span></label>
					<input id="lhc_email" name="lh_email" type="email" required maxlength="190" autocomplete="email" value="<?php echo esc_attr( $user->exists() ? $user->user_email : '' ); ?>">
				</p>
				<p class="lh-field">
					<label for="lhc_topic"><?php esc_html_e( 'What’s it about?', 'lullhaven-core' ); ?></label>
					<select id="lhc_topic" name="lh_topic">
						<?php foreach ( lhc_contact_topics() as $k => $label ) : ?>
							<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<p class="lh-field">
					<label for="lhc_order"><?php esc_html_e( 'Order number (optional)', 'lullhaven-core' ); ?></label>
					<input id="lhc_order" name="lh_order" type="text" maxlength="40" inputmode="numeric">
				</p>
			</div>
			<p class="lh-field">
				<label for="lhc_message"><?php esc_html_e( 'Message', 'lullhaven-core' ); ?> <span aria-hidden="true">*</span></label>
				<textarea id="lhc_message" name="lh_message" rows="6" required minlength="10" maxlength="5000"></textarea>
			</p>
			<button type="submit" class="button lh-btn lh-btn--primary lh-btn--lg"><?php esc_html_e( 'Send message', 'lullhaven-core' ); ?></button>
			<p class="lh-form__note"><?php esc_html_e( 'For an urgent product-safety issue, stop using the product and tell us right away — choose “A safety concern or recall”.', 'lullhaven-core' ); ?></p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'lullhaven_contact', 'lhc_contact_shortcode' );

/**
 * Handle the contact form.
 */
function lhc_handle_contact() {
	global $wpdb;
	$redirect = isset( $_POST['redirect'] ) ? esc_url_raw( wp_unslash( $_POST['redirect'] ) ) : home_url( '/' );
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );
	$back     = function ( $state ) use ( $redirect ) {
		wp_safe_redirect( add_query_arg( 'lh_contact', $state, $redirect ) . '#contact-form' );
		exit;
	};
	if ( ! isset( $_POST['lh_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['lh_contact_nonce'] ) ), 'lh_contact' ) ) {
		$back( 'error' );
	}
	if ( ! empty( $_POST['lh_url'] ) ) {
		$back( 'sent' );
	}
	$name    = isset( $_POST['lh_name'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['lh_name'] ) ), 0, 190 ) : '';
	$email   = isset( $_POST['lh_email'] ) ? sanitize_email( wp_unslash( $_POST['lh_email'] ) ) : '';
	$topic   = isset( $_POST['lh_topic'] ) ? sanitize_key( wp_unslash( $_POST['lh_topic'] ) ) : 'other';
	$topic   = isset( lhc_contact_topics()[ $topic ] ) ? $topic : 'other';
	$order   = isset( $_POST['lh_order'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['lh_order'] ) ), 0, 40 ) : '';
	$message = isset( $_POST['lh_message'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['lh_message'] ) ), 0, 5000 ) : '';

	if ( '' === $name || ! is_email( $email ) || mb_strlen( $message ) < 10 ) {
		$back( 'error' );
	}
	if ( lhc_rate_limited( 'contact', 3, 600 ) ) {
		$back( 'slow' );
	}

	$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		lhc_table( 'messages' ),
		array(
			'user_id'    => get_current_user_id(),
			'name'       => $name,
			'email'      => $email,
			'topic'      => $topic,
			'order_ref'  => $order,
			'message'    => $message,
			'status'     => 'unread',
			'ip_hash'    => lhc_ip_hash(),
			'created_at' => current_time( 'mysql', true ),
		)
	);
	$id = (int) $wpdb->insert_id;

	$prefix = 'safety' === $topic ? '[SAFETY] ' : '';
	lhc_send_mail(
		get_option( 'admin_email' ),
		/* translators: 1: optional safety prefix, 2: topic, 3: name */
		sprintf( __( '%1$sNew message: %2$s — %3$s', 'lullhaven-core' ), $prefix, lhc_contact_topics()[ $topic ], $name ),
		__( 'New contact message', 'lullhaven-core' ),
		'<p><strong>' . esc_html( $name ) . '</strong> &lt;' . esc_html( $email ) . '&gt;' . ( $order ? ' · ' . esc_html__( 'Order', 'lullhaven-core' ) . ' #' . esc_html( $order ) : '' ) . '</p><p>' . nl2br( esc_html( $message ) ) . '</p><p><a href="' . esc_url( admin_url( 'admin.php?page=lhc-messages&message=' . $id ) ) . '">' . esc_html__( 'Open in dashboard', 'lullhaven-core' ) . '</a></p>'
	);
	$back( 'sent' );
}
add_action( 'admin_post_lh_contact', 'lhc_handle_contact' );
add_action( 'admin_post_nopriv_lh_contact', 'lhc_handle_contact' );
