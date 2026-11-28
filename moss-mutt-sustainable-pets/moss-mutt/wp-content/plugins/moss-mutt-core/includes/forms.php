<?php
/**
 * Newsletter (with first-order coupon + signed unsubscribe link) and the contact inbox.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* ---------- Newsletter ---------- */

function mmc_newsletter_form( $args = array() ) {
	$args = wp_parse_args( $args, array( 'id' => 'moss-email', 'button' => __( 'Sign me up →', 'moss-mutt-core' ), 'source' => 'site' ) );
	ob_start();
	?>
	<form class="email-form mm-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-mm-ajax>
		<label class="screen-reader-text" for="<?php echo esc_attr( $args['id'] ); ?>"><?php esc_html_e( 'Email address', 'moss-mutt-core' ); ?></label>
		<input id="<?php echo esc_attr( $args['id'] ); ?>" type="email" name="email" placeholder="<?php esc_attr_e( 'Your email address', 'moss-mutt-core' ); ?>" autocomplete="email" required>
		<input type="hidden" name="action" value="mmc_subscribe">
		<input type="hidden" name="source" value="<?php echo esc_attr( $args['source'] ); ?>">
		<input type="hidden" name="_mmnonce" value="<?php echo esc_attr( wp_create_nonce( 'mmc_subscribe' ) ); ?>">
		<?php echo mmc_honeypot(); // phpcs:ignore ?>
		<button type="submit"><?php echo esc_html( $args['button'] ); ?></button>
	</form>
	<div class="mm-form-msg" aria-live="polite"><?php echo mmc_notice_html( 'newsletter' ); // phpcs:ignore ?></div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'moss_newsletter', function ( $atts ) {
	return '<div class="mm-newsletter-block">' . mmc_newsletter_form( shortcode_atts( array( 'id' => 'moss-email-sc', 'source' => 'page' ), $atts ) ) . '</div>';
} );

/** Insert or re-activate a subscriber. Returns 'subscribed' | 'exists' | 'invalid'. */
function mmc_subscribe( $email, $source = 'site', $name = '' ) {
	global $wpdb;
	$email = strtolower( sanitize_email( $email ) );
	if ( ! is_email( $email ) ) return 'invalid';
	$t   = mmc_table( 'subscribers' );
	$row = $wpdb->get_row( $wpdb->prepare( "SELECT id, status FROM $t WHERE email = %s", $email ) );
	$now = current_time( 'mysql', true );
	if ( $row && 'subscribed' === $row->status ) return 'exists';
	if ( $row ) {
		$wpdb->update( $t, array( 'status' => 'subscribed', 'updated_at' => $now, 'source' => $source ), array( 'id' => $row->id ) );
	} else {
		$wpdb->insert( $t, array( 'email' => $email, 'name' => $name, 'source' => $source, 'status' => 'subscribed', 'ip_hash' => mmc_ip_hash(), 'created_at' => $now, 'updated_at' => $now ) );
	}
	mmc_send_welcome( $email );
	return 'subscribed';
}

function mmc_unsubscribe_url( $email ) {
	return add_query_arg( array( 'mm_unsub' => rawurlencode( $email ), 't' => mmc_token( 'unsub|' . $email ) ), home_url( '/' ) );
}

function mmc_send_welcome( $email ) {
	$code = mmc_setting( 'welcome_coupon' );
	$body = '<p>' . esc_html__( 'Welcome to the pack! Expect new materials, practical pet-parent notes and the occasional good-news story from our rescue partners — only when we have something useful to say.', 'moss-mutt-core' ) . '</p>'
		. '<p style="font-size:20px"><strong>' . esc_html( sprintf( __( 'Your code: %s', 'moss-mutt-core' ), $code ) ) . '</strong><br>' . esc_html__( '10% off your first order.', 'moss-mutt-core' ) . '</p>'
		. '<p><a href="' . esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ) . '">' . esc_html__( 'Start shopping', 'moss-mutt-core' ) . '</a></p>'
		. '<p style="font-size:12px;color:#678078"><a href="' . esc_url( mmc_unsubscribe_url( $email ) ) . '">' . esc_html__( 'Unsubscribe', 'moss-mutt-core' ) . '</a></p>';
	mmc_mail( $email, __( 'Welcome to Moss & Mutt — here’s 10% off', 'moss-mutt-core' ), __( 'Fresh finds. No fluff.', 'moss-mutt-core' ), $body );
}

function mmc_handle_subscribe() {
	if ( ! mmc_form_ok( 'mmc_subscribe' ) ) mmc_respond( 'newsletter', 'invalid', '', 'newsletter' );
	if ( mmc_rate_limited( 'sub', 5, 600 ) ) mmc_respond( 'newsletter', 'limited', '', 'newsletter' );
	$source = mmc_post( 'source', 'key' ) ?: 'site';
	$result = mmc_subscribe( mmc_post( 'email', 'email' ), $source );
	mmc_respond( 'newsletter', $result, 'invalid' === $result ? '' : mmc_setting( 'welcome_coupon' ), 'newsletter' );
}
foreach ( array( 'admin_post_mmc_subscribe', 'admin_post_nopriv_mmc_subscribe', 'wp_ajax_mmc_subscribe', 'wp_ajax_nopriv_mmc_subscribe' ) as $mmc_hook ) {
	add_action( $mmc_hook, 'mmc_handle_subscribe' );
}

// Signed unsubscribe link.
add_action( 'template_redirect', function () {
	if ( empty( $_GET['mm_unsub'] ) || empty( $_GET['t'] ) ) return;
	global $wpdb;
	$email = strtolower( sanitize_email( wp_unslash( $_GET['mm_unsub'] ) ) );
	if ( ! mmc_token_ok( 'unsub|' . $email, sanitize_text_field( wp_unslash( $_GET['t'] ) ) ) ) return;
	$wpdb->update( mmc_table( 'subscribers' ), array( 'status' => 'unsubscribed', 'updated_at' => current_time( 'mysql', true ) ), array( 'email' => $email ) );
	wp_safe_redirect( add_query_arg( array( 'mm_form' => 'newsletter', 'mm_notice' => 'unsub' ), home_url( '/' ) ) . '#newsletter' );
	exit;
} );

/* ---------- Contact ---------- */

function mmc_contact_topics() {
	return array(
		'order'     => __( 'Help with an order', 'moss-mutt-core' ),
		'product'   => __( 'Product or materials question', 'moss-mutt-core' ),
		'returns'   => __( 'Returns & exchanges', 'moss-mutt-core' ),
		'rescue'    => __( 'Rescue partnerships', 'moss-mutt-core' ),
		'wholesale' => __( 'Wholesale & press', 'moss-mutt-core' ),
		'other'     => __( 'Something else', 'moss-mutt-core' ),
	);
}

add_shortcode( 'moss_contact', 'mmc_contact_shortcode' );
function mmc_contact_shortcode() {
	$u = wp_get_current_user();
	ob_start();
	?>
	<form class="mm-form mm-card" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="contact-form">
		<?php echo mmc_notice_html( 'contact' ); // phpcs:ignore ?>
		<div class="mm-grid-2">
			<p><label for="mm-c-name"><?php esc_html_e( 'Your name', 'moss-mutt-core' ); ?></label><input id="mm-c-name" name="name" type="text" required autocomplete="name" value="<?php echo esc_attr( $u->exists() ? $u->display_name : '' ); ?>"></p>
			<p><label for="mm-c-email"><?php esc_html_e( 'Email', 'moss-mutt-core' ); ?></label><input id="mm-c-email" name="email" type="email" required autocomplete="email" value="<?php echo esc_attr( $u->exists() ? $u->user_email : '' ); ?>"></p>
			<p><label for="mm-c-topic"><?php esc_html_e( 'What’s it about?', 'moss-mutt-core' ); ?></label><select id="mm-c-topic" name="topic"><?php foreach ( mmc_contact_topics() as $k => $label ) echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $label ) . '</option>'; ?></select></p>
			<p><label for="mm-c-order"><?php esc_html_e( 'Order number (optional)', 'moss-mutt-core' ); ?></label><input id="mm-c-order" name="order_number" type="text" inputmode="numeric"></p>
		</div>
		<p><label for="mm-c-msg"><?php esc_html_e( 'Message', 'moss-mutt-core' ); ?></label><textarea id="mm-c-msg" name="message" rows="6" required></textarea></p>
		<input type="hidden" name="action" value="mmc_contact">
		<input type="hidden" name="_mmnonce" value="<?php echo esc_attr( wp_create_nonce( 'mmc_contact' ) ); ?>">
		<?php echo mmc_honeypot(); // phpcs:ignore ?>
		<button class="btn btn--ink" type="submit"><?php esc_html_e( 'Send message →', 'moss-mutt-core' ); ?></button>
	</form>
	<?php
	return ob_get_clean();
}

function mmc_handle_contact() {
	global $wpdb;
	if ( ! mmc_form_ok( 'mmc_contact' ) ) mmc_respond( 'contact', 'invalid', '', 'contact-form' );
	$name    = mmc_post( 'name' );
	$email   = mmc_post( 'email', 'email' );
	$message = mmc_post( 'message', 'textarea' );
	$topic   = mmc_post( 'topic', 'key' );
	if ( ! $name || ! is_email( $email ) || strlen( $message ) < 2 ) mmc_respond( 'contact', 'invalid', '', 'contact-form' );
	if ( mmc_rate_limited( 'contact', 3, 600 ) ) mmc_respond( 'contact', 'limited', '', 'contact-form' );
	$topics = mmc_contact_topics();
	$topic  = isset( $topics[ $topic ] ) ? $topic : 'other';
	$wpdb->insert( mmc_table( 'messages' ), array(
		'name'         => $name,
		'email'        => $email,
		'topic'        => $topic,
		'order_number' => mmc_post( 'order_number' ),
		'message'      => $message,
		'status'       => 'new',
		'ip_hash'      => mmc_ip_hash(),
		'created_at'   => current_time( 'mysql', true ),
	) );
	$body = '<p><strong>' . esc_html( $name ) . '</strong> &lt;' . esc_html( $email ) . '&gt;<br>' . esc_html( $topics[ $topic ] ) . '</p><p>' . nl2br( esc_html( $message ) ) . '</p><p><a href="' . esc_url( admin_url( 'admin.php?page=mmc-messages' ) ) . '">' . esc_html__( 'Open the inbox', 'moss-mutt-core' ) . '</a></p>';
	mmc_mail( mmc_notify_email(), sprintf( __( 'New message: %s', 'moss-mutt-core' ), $topics[ $topic ] ), __( 'New contact message', 'moss-mutt-core' ), $body );
	mmc_respond( 'contact', 'sent', '', 'contact-form' );
}
add_action( 'admin_post_mmc_contact', 'mmc_handle_contact' );
add_action( 'admin_post_nopriv_mmc_contact', 'mmc_handle_contact' );
