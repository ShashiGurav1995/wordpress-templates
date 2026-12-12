<?php
/**
 * Newsletter capture: [pairloom_newsletter] form, subscribers under Pairloom → Subscribers,
 * CSV export. Swap for your email platform's form whenever you like.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the subscriber post type.
 */
function pairloom_register_subscriber_cpt() {
	register_post_type(
		'pl_subscriber',
		array(
			'labels'          => array(
				'name'          => __( 'Subscribers', 'pairloom-core' ),
				'singular_name' => __( 'Subscriber', 'pairloom-core' ),
				'all_items'     => __( 'Subscribers', 'pairloom-core' ),
				'not_found'     => __( 'No subscribers yet.', 'pairloom-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'pairloom',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'pairloom_register_subscriber_cpt' );

/**
 * Handle sign-ups.
 */
add_action(
	'template_redirect',
	function () {
		if ( empty( $_POST['pl_newsletter'] ) ) {
			return;
		}
		$back = remove_query_arg( 'pl_news', wp_get_referer() ? wp_get_referer() : home_url( '/' ) );
		$code = 'ok';
		if ( ! isset( $_POST['_plnews'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_plnews'] ) ), 'pairloom_newsletter' ) ) {
			$code = 'expired';
		} elseif ( ! empty( $_POST['pl_company'] ) ) {
			$code = 'ok'; // Honeypot: pretend it worked.
		} elseif ( ! pairloom_rate_ok( 'newsletter', 5, HOUR_IN_SECONDS ) ) {
			$code = 'rate';
		} else {
			$email = isset( $_POST['pl_email'] ) ? sanitize_email( wp_unslash( $_POST['pl_email'] ) ) : '';
			if ( ! is_email( $email ) ) {
				$code = 'email';
			} else {
				$exists = get_posts(
					array(
						'post_type'      => 'pl_subscriber',
						'post_status'    => 'any',
						'title'          => strtolower( $email ),
						'posts_per_page' => 1,
						'fields'         => 'ids',
					)
				);
				if ( ! $exists ) {
					$id = wp_insert_post(
						array(
							'post_type'   => 'pl_subscriber',
							'post_status' => 'publish',
							'post_title'  => strtolower( $email ),
						)
					);
					if ( $id && ! is_wp_error( $id ) ) {
						update_post_meta( $id, '_pl_source', isset( $_POST['pl_source'] ) ? sanitize_key( wp_unslash( $_POST['pl_source'] ) ) : 'footer' );
					}
				}
			}
		}
		wp_safe_redirect( add_query_arg( 'pl_news', $code, $back ) . '#newsletter' );
		exit;
	}
);

/**
 * [pairloom_newsletter] shortcode.
 *
 * @param array $atts source.
 * @return string
 */
function pairloom_newsletter_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'source' => 'footer' ), $atts );
	$msgs = array(
		'ok'      => __( 'You are on the list. Look out for gift ideas a few weeks before the big dates.', 'pairloom-core' ),
		'email'   => __( 'That email address does not look right.', 'pairloom-core' ),
		'expired' => __( 'The form expired. Please try again.', 'pairloom-core' ),
		'rate'    => __( 'Too many sign-ups from this connection. Try again later.', 'pairloom-core' ),
	);
	$code = isset( $_GET['pl_news'] ) ? sanitize_key( wp_unslash( $_GET['pl_news'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	ob_start();
	?>
	<form method="post" class="pl-newsletter" id="newsletter">
		<?php wp_nonce_field( 'pairloom_newsletter', '_plnews' ); ?>
		<input type="hidden" name="pl_source" value="<?php echo esc_attr( $atts['source'] ); ?>">
		<label class="screen-reader-text" for="pl_news_email"><?php esc_html_e( 'Email address', 'pairloom-core' ); ?></label>
		<input type="email" id="pl_news_email" name="pl_email" required placeholder="<?php esc_attr_e( 'you@example.com', 'pairloom-core' ); ?>" autocomplete="email">
		<span class="pl-hp" aria-hidden="true"><input type="text" name="pl_company" tabindex="-1" autocomplete="off"></span>
		<button type="submit" name="pl_newsletter" value="1" class="button"><?php esc_html_e( 'Sign up', 'pairloom-core' ); ?></button>
		<?php if ( $code && isset( $msgs[ $code ] ) ) : ?>
			<p class="pl-newsletter__msg <?php echo 'ok' === $code ? 'is-ok' : 'is-error'; ?>" role="status"><?php echo esc_html( $msgs[ $code ] ); ?></p>
		<?php endif; ?>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'pairloom_newsletter', 'pairloom_newsletter_shortcode' );

/**
 * CSV export.
 */
add_action(
	'admin_post_pairloom_export_subscribers',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'pairloom_export_subscribers' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'pairloom-core' ) );
		}
		$ids = get_posts(
			array(
				'post_type'      => 'pl_subscriber',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		);
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="pairloom-subscribers.csv"' );
		$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		fputcsv( $out, array( 'email', 'source', 'signed_up' ) );
		foreach ( $ids as $id ) {
			fputcsv( $out, array( get_the_title( $id ), get_post_meta( $id, '_pl_source', true ), get_the_date( 'c', $id ) ) );
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
);

add_action(
	'manage_posts_extra_tablenav',
	function ( $which ) {
		global $typenow;
		if ( 'pl_subscriber' !== $typenow || 'top' !== $which ) {
			return;
		}
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=pairloom_export_subscribers' ), 'pairloom_export_subscribers' );
		echo '<div class="alignleft actions"><a class="button" href="' . esc_url( $url ) . '">' . esc_html__( 'Export CSV', 'pairloom-core' ) . '</a></div>';
	}
);
