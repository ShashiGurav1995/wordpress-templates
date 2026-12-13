<?php
/**
 * Plugin Name: Studio Inbox
 * Description: Private local newsletter signups and customer requests for the demo storefronts.
 * Version: 1.0.0
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'studio_request', array(
		'label'           => 'Studio Inbox',
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email-alt',
		'supports'        => array( 'title', 'editor' ),
		'capabilities'    => array_fill_keys(
			array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_private_posts', 'edit_private_posts' ),
			'manage_options'
		),
	) );
} );

function studio_inbox_types() {
	return array(
		'newsletter' => 'Newsletter signup',
		'contact'    => 'Contact request',
		'book'       => 'Book sourcing request',
		'gift'       => 'Gift concierge request',
	);
}

function studio_inbox_fields( $type ) {
	wp_nonce_field( 'studio_inbox_' . $type, 'studio_nonce' );
	echo '<input type="hidden" name="action" value="studio_request">';
	echo '<input type="hidden" name="request_type" value="' . esc_attr( $type ) . '">';
	echo '<input hidden tabindex="-1" autocomplete="off" name="website" aria-hidden="true">';
}

function studio_inbox_notice( $type ) {
	if ( ( $_GET['received'] ?? '' ) === $type ) {
		echo '<p role="status">Thank you. ' . ( 'newsletter' === $type ? 'You are on the list.' : 'We received your request.' ) . '</p>';
	}
}

add_shortcode( 'studio_request', function ( $atts ) {
	$type = $atts['type'] ?? 'contact';
	if ( ! isset( studio_inbox_types()[ $type ] ) || 'newsletter' === $type ) {
		return '';
	}
	$labels = array(
		'book'    => 'Title, author, edition and budget',
		'gift'    => 'Occasion, budget and preferred time to talk',
		'contact' => 'How can we help?',
	);
	ob_start();
	?>
	<form method="post" id="studio-request" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php studio_inbox_notice( $type ); studio_inbox_fields( $type ); ?>
		<p><label>Your name<br><input name="customer" autocomplete="name" maxlength="100" required></label></p>
		<p><label>Email address<br><input name="email" type="email" autocomplete="email" maxlength="190" required></label></p>
		<p><label><?php echo esc_html( $labels[ $type ] ); ?><br><textarea name="message" rows="5" maxlength="1600" required></textarea></label></p>
		<button class="button btn" type="submit">Send request</button>
	</form>
	<?php
	return ob_get_clean();
} );

function studio_inbox_handle() {
	$type  = sanitize_key( wp_unslash( $_POST['request_type'] ?? '' ) );
	$types = studio_inbox_types();
	if ( ! isset( $types[ $type ] ) || ! empty( $_POST['website'] ) ) {
		wp_die( 'Invalid request.', '', array( 'response' => 400 ) );
	}
	check_admin_referer( 'studio_inbox_' . $type, 'studio_nonce' );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$name    = sanitize_text_field( wp_unslash( $_POST['customer'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	if ( ! is_email( $email ) || strlen( $email ) > 190 || strlen( $name ) > 400 || strlen( $message ) > 6400 ||
		( 'newsletter' !== $type && ( '' === $message || '' === $name ) ) ) {
		wp_die( 'Please check your email address and complete the required fields.', '', array( 'response' => 400, 'back_link' => true ) );
	}
	$slug = 'newsletter-' . hash_hmac( 'sha256', strtolower( $email ), wp_salt() );
	if ( 'newsletter' !== $type || ! get_page_by_path( $slug, OBJECT, 'studio_request' ) ) {
		$result = wp_insert_post( wp_slash( array(
			'post_type'    => 'studio_request',
			'post_status'  => 'private',
			'post_name'    => 'newsletter' === $type ? $slug : '',
			'post_title'   => $types[ $type ] . ' — ' . ( $name ?: $email ),
			'post_content' => $email . "\n\n" . $message,
		) ), true );
		if ( is_wp_error( $result ) || ! $result ) {
			wp_die( 'Your request could not be saved. Please try again.', '', array( 'response' => 500 ) );
		}
	}
	$anchor = 'newsletter' === $type ? '#newsletter' : '#studio-request';
	wp_safe_redirect( add_query_arg( 'received', $type, wp_get_referer() ?: home_url( '/' ) ) . $anchor, 303 );
	exit;
}
add_action( 'admin_post_studio_request', 'studio_inbox_handle' );
add_action( 'admin_post_nopriv_studio_request', 'studio_inbox_handle' );
