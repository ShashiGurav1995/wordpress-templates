<?php
/**
 * Template Name: Track an order
 * Description: Order-status lookup (WooCommerce order tracking) with a status explainer.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

hemkind_page_hero(
	array(
		'eyebrow' => __( 'Order status', 'hemkind' ),
		'title'   => get_the_title(),
		'lead'    => __( 'Enter your order number and the email you used at checkout to see where your order is. Signed-in customers can see every order in their account.', 'hemkind' ),
		'tone'    => 'sky',
		'art'     => hemkind_illustration( 'bag', 0 ),
	)
);
?>

<section class="section">
	<div class="wrap booking-layout">
		<div class="form-card">
			<h2><?php esc_html_e( 'Find your order', 'hemkind' ); ?></h2>
			<?php
			if ( shortcode_exists( 'woocommerce_order_tracking' ) ) {
				echo do_shortcode( '[woocommerce_order_tracking]' );
			} else {
				echo '<p class="notice">' . esc_html__( 'Order tracking is available once WooCommerce is active.', 'hemkind' ) . '</p>';
			}
			?>
			<p class="form-card-foot">
				<?php if ( is_user_logged_in() ) : ?>
					<a class="button button--small" href="<?php echo esc_url( function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'orders' ) : hemkind_wc_url( 'myaccount' ) ); ?>"><?php esc_html_e( 'View all my orders', 'hemkind' ); ?></a>
				<?php else : ?>
					<a class="hk-text-link" href="<?php echo esc_url( hemkind_wc_url( 'myaccount' ) ); ?>"><?php esc_html_e( 'Have an account? Sign in to see all your orders', 'hemkind' ); ?></a>
				<?php endif; ?>
			</p>
		</div>

		<aside class="booking-aside">
			<div class="aside-card">
				<h3><?php esc_html_e( 'What each status means', 'hemkind' ); ?></h3>
				<ol class="status-list">
					<li><span class="status-dot s-pending"></span><div><strong><?php esc_html_e( 'Pending payment', 'hemkind' ); ?></strong><p><?php esc_html_e( 'We’re waiting for payment to complete.', 'hemkind' ); ?></p></div></li>
					<li><span class="status-dot s-processing"></span><div><strong><?php esc_html_e( 'Processing', 'hemkind' ); ?></strong><p><?php esc_html_e( 'Paid and being packed — usually within 1–2 business days.', 'hemkind' ); ?></p></div></li>
					<li><span class="status-dot s-shipped"></span><div><strong><?php esc_html_e( 'Shipped', 'hemkind' ); ?></strong><p><?php esc_html_e( 'On its way. You’ll get an email with your tracking link.', 'hemkind' ); ?></p></div></li>
					<li><span class="status-dot s-completed"></span><div><strong><?php esc_html_e( 'Completed', 'hemkind' ); ?></strong><p><?php esc_html_e( 'Delivered. Your try-at-home window has started.', 'hemkind' ); ?></p></div></li>
					<li><span class="status-dot s-refunded"></span><div><strong><?php esc_html_e( 'Refunded', 'hemkind' ); ?></strong><p><?php esc_html_e( 'Your return was received and the refund issued (3–5 days to appear).', 'hemkind' ); ?></p></div></li>
				</ol>
			</div>
			<div class="aside-card aside-card--tone">
				<h3><?php esc_html_e( 'Need a hand?', 'hemkind' ); ?></h3>
				<p><?php echo esc_html( hemkind_option( 'hemkind_support_phone' ) . ' · ' . hemkind_option( 'hemkind_support_hours' ) ); ?></p>
				<a class="button button--small" href="<?php echo esc_url( hemkind_url( 'pricing' ) ); ?>"><?php esc_html_e( 'Shipping & returns info', 'hemkind' ); ?></a>
			</div>
		</aside>
	</div>
</section>

<?php
hemkind_editor_content();
get_footer();
