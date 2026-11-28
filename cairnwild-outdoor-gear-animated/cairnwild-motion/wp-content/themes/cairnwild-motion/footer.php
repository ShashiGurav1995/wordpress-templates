<?php
/**
 * Site footer, newsletter band and slide-out cart.
 *
 * @package Cairnwild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<section class="newsletter" aria-labelledby="cw-newsletter-title">
	<img src="<?php echo esc_url( cairnwild_img( cairnwild_photo( 'stars' ), 1800, 700 ) ); ?>" alt="" loading="lazy">
	<div class="wrap">
		<div class="newsletter__inner">
			<span class="eyebrow" style="color:var(--lichen)"><?php esc_html_e( 'Trail mail', 'cairnwild' ); ?></span>
			<h2 id="cw-newsletter-title"><?php esc_html_e( 'Kit lists, trail reports and first dibs on restocks.', 'cairnwild' ); ?></h2>
			<p><?php esc_html_e( 'One useful email every other week. Get 10% off your first order when you join.', 'cairnwild' ); ?></p>
			<?php if ( isset( $_GET['subscribed'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<p class="notice-inline" role="status"><?php cairnwild_icon( 'check' ); ?> <?php esc_html_e( 'You are on the list. Check your inbox for your welcome code.', 'cairnwild' ); ?></p>
			<?php elseif ( isset( $_GET['cw_unsubscribed'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<p class="notice-inline" role="status"><?php cairnwild_icon( 'check' ); ?> <?php esc_html_e( 'You have been unsubscribed from Trail Mail. You can rejoin any time.', 'cairnwild' ); ?></p>
			<?php elseif ( cairnwild_newsletter_enabled() ) : ?>
				<form class="newsletter-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="cairnwild_subscribe">
					<?php wp_nonce_field( 'cairnwild_subscribe', 'cairnwild_nl_nonce' ); ?>
					<label class="screen-reader-text" for="cw-nl-email"><?php esc_html_e( 'Email address', 'cairnwild' ); ?></label>
					<input id="cw-nl-email" type="email" name="email" required placeholder="<?php esc_attr_e( 'you@trailhead.com', 'cairnwild' ); ?>" autocomplete="email">
					<input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
					<button class="btn btn--ember" type="submit"><?php esc_html_e( 'Join Trail Mail', 'cairnwild' ); ?></button>
				</form>
				<small><?php esc_html_e( 'No spam. Unsubscribe anytime.', 'cairnwild' ); ?></small>
			<?php else : ?>
				<a class="btn btn--ember" href="mailto:<?php echo esc_attr( antispambot( cairnwild_opt( 'support_email' ) ) ); ?>"><?php esc_html_e( 'Email us to join', 'cairnwild' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>

<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">
			<div class="footer-brand">
				<?php cairnwild_logo(); ?>
				<p><?php esc_html_e( 'A small outfitter with a short list of gear we trust. Field-tested by guides, backed by real humans and repairable for life.', 'cairnwild' ); ?></p>
				<p>
					<a href="mailto:<?php echo esc_attr( antispambot( cairnwild_opt( 'support_email' ) ) ); ?>"><?php echo esc_html( antispambot( cairnwild_opt( 'support_email' ) ) ); ?></a><br>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', cairnwild_opt( 'support_phone' ) ) ); ?>"><?php echo esc_html( cairnwild_opt( 'support_phone' ) ); ?></a>
				</p>
				<div class="socials">
					<a href="<?php echo esc_url( cairnwild_opt( 'instagram' ) ); ?>" aria-label="Instagram"><?php cairnwild_icon( 'instagram' ); ?></a>
					<a href="<?php echo esc_url( cairnwild_opt( 'youtube' ) ); ?>" aria-label="YouTube"><?php cairnwild_icon( 'youtube' ); ?></a>
				</div>
			</div>
			<div>
				<h3><?php esc_html_e( 'Shop', 'cairnwild' ); ?></h3>
				<?php cairnwild_footer_menu( 'footer_shop' ); ?>
			</div>
			<div>
				<h3><?php esc_html_e( 'Help', 'cairnwild' ); ?></h3>
				<?php cairnwild_footer_menu( 'footer_help' ); ?>
			</div>
			<div>
				<h3><?php esc_html_e( 'Explore', 'cairnwild' ); ?></h3>
				<?php cairnwild_footer_menu( 'footer_about' ); ?>
			</div>
		</div>
		<div class="footer-bottom">
			<p style="margin:0">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( '1% of every order funds volunteer trail crews.', 'cairnwild' ); ?></p>
			<div class="pay-icons" aria-label="<?php esc_attr_e( 'Accepted payments', 'cairnwild' ); ?>">
				<span>VISA</span><span>Mastercard</span><span>AMEX</span><span>PayPal</span><span>Apple Pay</span><span>Google Pay</span>
			</div>
		</div>
	</div>
</footer>

<?php if ( class_exists( 'WooCommerce' ) && ! is_cart() && ! is_checkout() ) : ?>
	<div class="cw-drawer" id="cw-cart-drawer" data-cart-drawer aria-hidden="true">
		<div class="cw-drawer__overlay" data-cart-close></div>
		<aside class="cw-drawer__panel" role="dialog" aria-modal="true" aria-labelledby="cw-cart-title" tabindex="-1">
			<div class="cw-drawer__head">
				<h2 id="cw-cart-title"><?php esc_html_e( 'Your pack', 'cairnwild' ); ?></h2>
				<button class="icon-btn" type="button" data-cart-close><span class="screen-reader-text"><?php esc_html_e( 'Close cart', 'cairnwild' ); ?></span><?php cairnwild_icon( 'close' ); ?></button>
			</div>
			<div class="cw-drawer__body">
				<?php echo cairnwild_ship_meter(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<div class="widget_shopping_cart_content"><?php woocommerce_mini_cart(); ?></div>
			</div>
		</aside>
	</div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
