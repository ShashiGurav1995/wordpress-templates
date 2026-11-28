<?php
/**
 * Lightweight newsletter capture: stores subscribers as a private post type with CSV export,
 * so the footer form works out of the box. Swap for Mailchimp/Klaviyo etc. later via the
 * "lhc_newsletter_subscribed" action.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register subscriber post type.
 */
function lhc_register_subscriber_post_type() {
	register_post_type(
		'lh_subscriber',
		array(
			'labels'          => array(
				'name'          => __( 'Subscribers', 'lullhaven-core' ),
				'singular_name' => __( 'Subscriber', 'lullhaven-core' ),
				'all_items'     => __( 'Subscribers', 'lullhaven-core' ),
				'not_found'     => __( 'No subscribers yet.', 'lullhaven-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'lullhaven',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'lhc_register_subscriber_post_type' );

/**
 * Newsletter form markup.
 *
 * @param string $context Optional context class.
 * @return string
 */
function lhc_newsletter_form( $context = 'footer' ) {
	$state = isset( $_GET['lh_news'] ) ? sanitize_key( wp_unslash( $_GET['lh_news'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	ob_start();
	?>
	<form class="lh-newsletter lh-newsletter--<?php echo esc_attr( $context ); ?>" id="lh-newsletter" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="lh_subscribe">
		<?php wp_nonce_field( 'lh_subscribe', 'lh_news_nonce' ); ?>
		<p class="lh-hp" aria-hidden="true"><label>Leave empty<input type="text" name="lh_company" tabindex="-1" autocomplete="off"></label></p>
		<label for="lh-news-email-<?php echo esc_attr( $context ); ?>" class="screen-reader-text"><?php esc_html_e( 'Email address', 'lullhaven-core' ); ?></label>
		<div class="lh-newsletter__row">
			<input id="lh-news-email-<?php echo esc_attr( $context ); ?>" type="email" name="lh_email" required placeholder="<?php esc_attr_e( 'you@example.com', 'lullhaven-core' ); ?>" autocomplete="email">
			<button type="submit" class="button lh-btn lh-btn--primary"><?php esc_html_e( 'Subscribe', 'lullhaven-core' ); ?></button>
		</div>
		<?php if ( 'ok' === $state ) : ?>
			<p class="lh-newsletter__msg" role="status"><?php esc_html_e( 'You’re in! Look out for our safe-swap guide in your inbox.', 'lullhaven-core' ); ?></p>
		<?php elseif ( 'bad' === $state ) : ?>
			<p class="lh-newsletter__msg lh-newsletter__msg--error" role="alert"><?php esc_html_e( 'Please enter a valid email address.', 'lullhaven-core' ); ?></p>
		<?php endif; ?>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode(
	'lullhaven_newsletter',
	function () {
		return lhc_newsletter_form( 'inline' );
	}
);

/**
 * Handle subscription.
 */
function lhc_handle_subscribe() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'lh_news', $back );
	if ( ! isset( $_POST['lh_news_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['lh_news_nonce'] ) ), 'lh_subscribe' ) || ! empty( $_POST['lh_company'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}
	$email = isset( $_POST['lh_email'] ) ? sanitize_email( wp_unslash( $_POST['lh_email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'lh_news', 'bad', $back ) . '#lh-newsletter' );
		exit;
	}
	$existing = get_posts(
		array(
			'post_type'      => 'lh_subscriber',
			'title'          => $email,
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'post_status'    => 'any',
		)
	);
	if ( ! $existing ) {
		wp_insert_post(
			array(
				'post_type'   => 'lh_subscriber',
				'post_status' => 'publish',
				'post_title'  => $email,
			)
		);
		/**
		 * Fires after a new subscriber is stored — hook your email-marketing integration here.
		 *
		 * @param string $email Email address.
		 */
		do_action( 'lhc_newsletter_subscribed', $email );
	}
	wp_safe_redirect( add_query_arg( 'lh_news', 'ok', $back ) . '#lh-newsletter' );
	exit;
}
add_action( 'admin_post_lh_subscribe', 'lhc_handle_subscribe' );
add_action( 'admin_post_nopriv_lh_subscribe', 'lhc_handle_subscribe' );

/**
 * CSV export button on the subscribers list.
 */
add_action(
	'manage_posts_extra_tablenav',
	function ( $which ) {
		global $typenow;
		if ( 'lh_subscriber' === $typenow && 'top' === $which ) {
			$url = wp_nonce_url( admin_url( 'admin-post.php?action=lh_export_subscribers' ), 'lh_export_subscribers' );
			echo '<div class="alignleft actions"><a class="button" href="' . esc_url( $url ) . '">' . esc_html__( 'Export CSV', 'lullhaven-core' ) . '</a></div>';
		}
	}
);

add_action(
	'admin_post_lh_export_subscribers',
	function () {
		if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'lh_export_subscribers' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'lullhaven-core' ) );
		}
		$posts = get_posts(
			array(
				'post_type'      => 'lh_subscriber',
				'posts_per_page' => -1,
				'post_status'    => 'publish',
			)
		);
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=lullhaven-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, array( 'email', 'subscribed_at' ) );
		foreach ( $posts as $p ) {
			fputcsv( $out, array( $p->post_title, $p->post_date ) );
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		exit;
	}
);
