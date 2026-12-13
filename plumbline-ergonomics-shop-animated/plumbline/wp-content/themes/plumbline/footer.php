<?php
/**
 * Site footer.
 *
 * @package Plumbline
 */

?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-brand">
				<?php plumbline_brand(); ?>
				<p><?php esc_html_e( 'A short, considered range of home-office ergonomics — sized honestly, backed for years, and set up with real humans.', 'plumbline' ); ?></p>
				<div class="footer-contact">
					<a href="mailto:<?php echo esc_attr( antispambot( plumbline_opt( 'support_email' ) ) ); ?>"><?php echo esc_html( antispambot( plumbline_opt( 'support_email' ) ) ); ?></a>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', plumbline_opt( 'support_phone' ) ) ); ?>"><?php echo esc_html( plumbline_opt( 'support_phone' ) ); ?></a>
					<span><?php echo esc_html( plumbline_opt( 'support_hours' ) ); ?></span>
				</div>
			</div>
			<div class="footer-col">
				<h2><?php esc_html_e( 'Shop', 'plumbline' ); ?></h2>
				<?php
				if ( has_nav_menu( 'footer-shop' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer-shop', 'container' => false, 'depth' => 1 ) );
				} else {
					plumbline_footer_fallback( 'shop' );
				}
				?>
			</div>
			<div class="footer-col">
				<h2><?php esc_html_e( 'Help', 'plumbline' ); ?></h2>
				<?php
				if ( has_nav_menu( 'footer-help' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer-help', 'container' => false, 'depth' => 1 ) );
				} else {
					plumbline_footer_fallback( 'help' );
				}
				?>
			</div>
			<div class="footer-col">
				<h2><?php esc_html_e( 'Our promise', 'plumbline' ); ?></h2>
				<ul>
					<li>
					<?php
					/* translators: %d: nights */
					printf( esc_html__( '%d-night home trial', 'plumbline' ), (int) plumbline_opt( 'trial_nights' ) );
					?>
					</li>
					<li><?php esc_html_e( 'Up to 12-year warranties', 'plumbline' ); ?></li>
					<li><?php esc_html_e( 'Spare parts for life', 'plumbline' ); ?></li>
					<li>
					<?php
					/* translators: %s: amount */
					printf( esc_html__( 'Free shipping over %s', 'plumbline' ), esc_html( plumbline_opt( 'free_shipping' ) ) );
					?>
					</li>
					<li><?php esc_html_e( 'Trade-in & recycling at end of life', 'plumbline' ); ?></li>
				</ul>
			</div>
		</div>
		<div class="footer-giant" aria-hidden="true"><span>plumb</span><em>line</em></div>
		<div class="footer-bottom">
			<button type="button" class="pl-motion-toggle" data-motion-toggle aria-pressed="true"><?php esc_html_e( 'Motion: on', 'plumbline' ); ?></button>
			<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Work aligned.', 'plumbline' ); ?></span>
			<?php if ( function_exists( 'get_privacy_policy_url' ) && get_privacy_policy_url() ) : ?>
				<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy policy', 'plumbline' ); ?></a>
			<?php endif; ?>
			<div class="payment-icons" aria-label="<?php esc_attr_e( 'Accepted payment methods', 'plumbline' ); ?>">
				<span>VISA</span><span>MASTERCARD</span><span>AMEX</span><span>APPLE PAY</span><span>G PAY</span>
			</div>
		</div>
	</div>
</footer>

<div class="compare-bar" id="compare-bar" hidden>
	<span><span data-compare-count>0</span> <?php esc_html_e( 'selected to compare', 'plumbline' ); ?></span>
	<button class="clear" type="button" data-compare-clear><?php esc_html_e( 'Clear', 'plumbline' ); ?></button>
	<a class="button button--light" href="<?php echo esc_url( plumbline_page_url( 'compare' ) ); ?>" data-compare-go><?php esc_html_e( 'Compare now', 'plumbline' ); ?></a>
</div>

<?php wp_footer(); ?>
</body>
</html>
