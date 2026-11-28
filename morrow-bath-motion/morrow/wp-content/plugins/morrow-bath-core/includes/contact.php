<?php
/**
 * Contact form: [morrow_contact]. Messages are stored in {prefix}morrow_messages
 * and emailed to the shop.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function morrow_contact_topics() {
	return array(
		'order'     => __( 'An order or delivery', 'morrow-bath-core' ),
		'product'   => __( 'Products and ingredients', 'morrow-bath-core' ),
		'refill'    => __( 'Refills and empties returns', 'morrow-bath-core' ),
		'wholesale' => __( 'Wholesale and stockists', 'morrow-bath-core' ),
		'general'   => __( 'Something else', 'morrow-bath-core' ),
	);
}

function morrow_message_statuses() {
	return array(
		'new'      => __( 'New', 'morrow-bath-core' ),
		'read'     => __( 'Read', 'morrow-bath-core' ),
		'replied'  => __( 'Replied', 'morrow-bath-core' ),
		'archived' => __( 'Archived', 'morrow-bath-core' ),
	);
}

add_shortcode( 'morrow_contact', 'morrow_contact_shortcode' );
function morrow_contact_shortcode() {
	$user = wp_get_current_user();
	ob_start();
	echo morrow_form_notice( 'contact' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
	<form class="mb-form mb-contact-form" id="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php echo morrow_form_fields( 'morrow_contact' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="mb-row">
			<label><?php esc_html_e( 'Name', 'morrow-bath-core' ); ?>
				<input type="text" name="name" maxlength="120" autocomplete="name" required value="<?php echo esc_attr( $user->exists() ? $user->display_name : '' ); ?>">
			</label>
			<label><?php esc_html_e( 'Email', 'morrow-bath-core' ); ?>
				<input type="email" name="email" maxlength="190" autocomplete="email" required value="<?php echo esc_attr( $user->exists() ? $user->user_email : '' ); ?>">
			</label>
		</div>
		<div class="mb-row">
			<label><?php esc_html_e( 'What’s it about?', 'morrow-bath-core' ); ?>
				<select name="topic">
					<?php foreach ( morrow_contact_topics() as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label><?php esc_html_e( 'Order number (if any)', 'morrow-bath-core' ); ?>
				<input type="text" name="order_number" maxlength="40" inputmode="numeric">
			</label>
		</div>
		<label><?php esc_html_e( 'Message', 'morrow-bath-core' ); ?>
			<textarea name="message" rows="6" maxlength="5000" required></textarea>
		</label>
		<button class="button" type="submit"><?php esc_html_e( 'Send message', 'morrow-bath-core' ); ?></button>
	</form>
	<?php
	return ob_get_clean();
}

add_filter(
	'morrow_form_messages',
	function ( $messages, $form ) {
		if ( 'contact' !== $form ) {
			return $messages;
		}
		return array(
			'ok'      => __( '<strong>Thanks — message received.</strong> We reply within one working day (Tue–Sat).', 'morrow-bath-core' ),
			'missing' => __( 'Please add your name, a valid email and a message.', 'morrow-bath-core' ),
			'busy'    => __( 'You’ve sent a few messages in a short time. Please wait a few minutes and try again.', 'morrow-bath-core' ),
			'invalid' => __( 'Your session expired. Please send the form again.', 'morrow-bath-core' ),
		);
	},
	10,
	2
);

add_action( 'admin_post_morrow_contact', 'morrow_contact_handle' );
add_action( 'admin_post_nopriv_morrow_contact', 'morrow_contact_handle' );
function morrow_contact_handle() {
	$fail = function ( $code ) {
		morrow_redirect_back(
			array(
				'mb_form'   => 'contact',
				'mb_status' => 'error',
				'mb_err'    => $code,
			),
			'contact-form'
		);
	};
	if ( ! morrow_form_valid( 'morrow_contact' ) ) {
		$fail( 'invalid' );
	}
	$name    = morrow_post( 'name' );
	$email   = morrow_post( 'email', 'email' );
	$message = morrow_post( 'message', 'textarea' );
	$topic   = morrow_post( 'topic', 'key' );
	$topic   = isset( morrow_contact_topics()[ $topic ] ) ? $topic : 'general';
	if ( ! $name || ! is_email( $email ) || strlen( trim( $message ) ) < 2 ) {
		$fail( 'missing' );
	}
	if ( morrow_rate_limited( 'contact', 3, 600 ) ) {
		$fail( 'busy' );
	}
	global $wpdb;
	$order = preg_replace( '/[^0-9A-Za-z\-]/', '', morrow_post( 'order_number' ) );
	$wpdb->insert(
		morrow_table( 'messages' ),
		array(
			'name'         => $name,
			'email'        => $email,
			'topic'        => $topic,
			'order_number' => $order,
			'message'      => $message,
			'status'       => 'new',
			'ip_hash'      => morrow_ip_hash(),
			'created_at'   => current_time( 'mysql' ),
		)
	);
	morrow_mail(
		morrow_notify_email(),
		sprintf( '[Morrow] %s — %s', morrow_contact_topics()[ $topic ], $name ),
		'New contact message',
		morrow_mail_table(
			array(
				'Name'    => $name,
				'Email'   => $email,
				'Topic'   => morrow_contact_topics()[ $topic ],
				'Order'   => $order,
				'Message' => $message,
			)
		) . '<p><a href="' . esc_url( admin_url( 'admin.php?page=morrow-messages' ) ) . '">Open in Morrow → Messages</a></p>',
		$email
	);
	morrow_redirect_back(
		array(
			'mb_form'   => 'contact',
			'mb_status' => 'ok',
		),
		'contact-form'
	);
}
