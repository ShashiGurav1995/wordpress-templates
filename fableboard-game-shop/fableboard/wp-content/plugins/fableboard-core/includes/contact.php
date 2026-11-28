<?php
/**
 * [fableboard_contact] — contact form saved to the messages table and emailed to the shop.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fableboard_contact_form() {
	$form = 'contact';
	if ( isset( $_GET['contact'] ) && 'sent' === $_GET['contact'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		return '<div class="fb-alert fb-alert--success" id="contact-form" role="status"><strong>' . esc_html__( 'Message sent!', 'fableboard' ) . '</strong> '
			. esc_html__( 'A game guide will reply within one business day.', 'fableboard' )
			. ' <a href="' . esc_url( remove_query_arg( 'contact' ) ) . '#contact-form">' . esc_html__( 'Send another message', 'fableboard' ) . '</a></div>';
	}
	$user  = wp_get_current_user();
	$topic = fableboard_form_value( $form, 'topic', isset( $_GET['topic'] ) ? sanitize_key( wp_unslash( $_GET['topic'] ) ) : 'game-advice' ); // phpcs:ignore

	$options = '';
	foreach ( fableboard_message_topics() as $key => $label ) {
		$options .= '<option value="' . esc_attr( $key ) . '"' . selected( $topic, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}

	ob_start();
	?>
	<form method="post" class="fableboard-contact fb-form" id="contact-form" novalidate>
		<?php echo fableboard_form_error_html( $form ); // phpcs:ignore ?>
		<?php wp_nonce_field( 'fableboard_contact', 'fableboard_contact_nonce' ); ?>
		<input type="hidden" name="fableboard_contact_submit" value="1">
		<div class="fb-grid">
			<p class="fb-field"><label for="fbc-name"><?php esc_html_e( 'Name', 'fableboard' ); ?> <span aria-hidden="true">*</span></label>
				<input id="fbc-name" name="fbc_name" required maxlength="120" autocomplete="name" value="<?php echo esc_attr( fableboard_form_value( $form, 'name', $user->exists() ? $user->display_name : '' ) ); ?>"></p>
			<p class="fb-field"><label for="fbc-email"><?php esc_html_e( 'Email', 'fableboard' ); ?> <span aria-hidden="true">*</span></label>
				<input id="fbc-email" type="email" name="fbc_email" required maxlength="190" autocomplete="email" value="<?php echo esc_attr( fableboard_form_value( $form, 'email', $user->exists() ? $user->user_email : '' ) ); ?>"></p>
			<p class="fb-field"><label for="fbc-topic"><?php esc_html_e( 'What is it about?', 'fableboard' ); ?></label>
				<select id="fbc-topic" name="fbc_topic"><?php echo $options; // phpcs:ignore ?></select></p>
			<p class="fb-field"><label for="fbc-order"><?php esc_html_e( 'Order number (if any)', 'fableboard' ); ?></label>
				<input id="fbc-order" name="fbc_order" maxlength="40" inputmode="numeric" value="<?php echo esc_attr( fableboard_form_value( $form, 'order_number' ) ); ?>"></p>
		</div>
		<p class="fb-field"><label for="fbc-message"><?php esc_html_e( 'Message', 'fableboard' ); ?> <span aria-hidden="true">*</span></label>
			<textarea id="fbc-message" name="fbc_message" rows="6" required maxlength="3000" placeholder="<?php esc_attr_e( 'Tell us who you play with and what they love — we will suggest a few games.', 'fableboard' ); ?>"><?php echo esc_textarea( fableboard_form_value( $form, 'message' ) ); ?></textarea></p>
		<?php echo fableboard_honeypot_html(); // phpcs:ignore ?>
		<p class="fb-actions"><button type="submit" class="button"><?php esc_html_e( 'Send message', 'fableboard' ); ?></button></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'fableboard_contact', 'fableboard_contact_form' );

function fableboard_submit_contact() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['fableboard_contact_submit'] ) ) { // phpcs:ignore
		return;
	}
	$nonce  = isset( $_POST['fableboard_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['fableboard_contact_nonce'] ) ) : ''; // phpcs:ignore
	$values = array(
		'name'         => fableboard_post( 'fbc_name' ),
		'email'        => fableboard_post( 'fbc_email', 'email' ),
		'topic'        => sanitize_key( fableboard_post( 'fbc_topic' ) ),
		'order_number' => preg_replace( '/[^0-9A-Za-z\-#]/', '', fableboard_post( 'fbc_order' ) ),
		'message'      => fableboard_post( 'fbc_message', 'textarea' ),
	);
	if ( fableboard_is_spam() ) {
		return;
	}
	$errors = array();
	if ( ! wp_verify_nonce( $nonce, 'fableboard_contact' ) ) {
		$errors[] = __( 'Your session expired. Please submit the form again.', 'fableboard' );
	}
	if ( '' === $values['name'] ) {
		$errors[] = __( 'Please tell us your name.', 'fableboard' );
	}
	if ( ! is_email( $values['email'] ) ) {
		$errors[] = __( 'Please enter a valid email address.', 'fableboard' );
	}
	if ( ! array_key_exists( $values['topic'], fableboard_message_topics() ) ) {
		$values['topic'] = 'general';
	}
	if ( mb_strlen( $values['message'] ) < 10 ) {
		$errors[] = __( 'Please write a little more in your message.', 'fableboard' );
	} elseif ( mb_strlen( $values['message'] ) > 3000 ) {
		$errors[] = __( 'Your message is too long (3000 characters max).', 'fableboard' );
	}
	if ( ! $errors && ! fableboard_throttle( 'contact', 5, 600 ) ) {
		$errors[] = __( 'Too many messages from your connection. Please try again in a few minutes.', 'fableboard' );
	}
	if ( $errors ) {
		fableboard_form_set( 'contact', $errors, $values );
		return;
	}

	$id = fableboard_insert_message( $values );
	if ( ! $id ) {
		fableboard_form_set( 'contact', array( __( 'We could not send your message. Please email us instead.', 'fableboard' ) ), $values );
		return;
	}
	$topics = fableboard_message_topics();
	fableboard_mail(
		fableboard_settings()['notify_email'],
		sprintf( '[%s] %s — %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $topics[ $values['topic'] ], $values['name'] ),
		__( 'New message from the website', 'fableboard' ),
		fableboard_mail_rows(
			array(
				__( 'Name', 'fableboard' )    => $values['name'],
				__( 'Email', 'fableboard' )   => $values['email'],
				__( 'Topic', 'fableboard' )   => $topics[ $values['topic'] ],
				__( 'Order', 'fableboard' )   => $values['order_number'] ? $values['order_number'] : '—',
				__( 'Message', 'fableboard' ) => $values['message'],
			)
		) . '<p><a href="' . esc_url( admin_url( 'admin.php?page=fableboard-messages' ) ) . '">' . esc_html__( 'View all messages', 'fableboard' ) . '</a></p>',
		array( 'Reply-To: ' . $values['name'] . ' <' . $values['email'] . '>' )
	);

	wp_safe_redirect( add_query_arg( 'contact', 'sent', fableboard_form_return_url() ) . '#contact-form' );
	exit;
}
add_action( 'template_redirect', 'fableboard_submit_contact' );
