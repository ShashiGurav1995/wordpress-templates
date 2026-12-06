<?php
/**
 * Footer.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">
			<div>
				<?php fettlebox_brand(); ?>
				<?php if ( fettlebox_opt( 'fund_note' ) ) : ?>
					<p class="footer-note"><?php echo esc_html( fettlebox_opt( 'fund_note' ) ); ?></p>
				<?php endif; ?>
				<?php
				$fb_socials = array_filter(
					array(
						'instagram' => fettlebox_opt( 'instagram' ),
						'youtube'   => fettlebox_opt( 'youtube' ),
						'facebook'  => fettlebox_opt( 'facebook' ),
					)
				);
				if ( $fb_socials ) :
					?>
					<div class="socials">
						<?php foreach ( $fb_socials as $fb_net => $fb_url ) : ?>
							<a href="<?php echo esc_url( $fb_url ); ?>" rel="noopener" target="_blank"><?php fettlebox_the_icon( $fb_net ); ?><span class="screen-reader-text"><?php echo esc_html( ucfirst( $fb_net ) ); ?></span></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<nav aria-labelledby="footer-shop-title">
				<h2 id="footer-shop-title"><?php esc_html_e( 'Shop parts', 'fettlebox' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-shop',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => 'fettlebox_footer_shop_fallback',
					)
				);
				?>
			</nav>

			<nav aria-labelledby="footer-help-title">
				<h2 id="footer-help-title"><?php esc_html_e( 'Help', 'fettlebox' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-help',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => 'fettlebox_footer_help_fallback',
					)
				);
				?>
			</nav>

			<div>
				<h2><?php esc_html_e( 'Stuck mid-repair?', 'fettlebox' ); ?></h2>
				<ul class="footer-contact">
					<?php if ( fettlebox_opt( 'phone' ) ) : ?>
						<li><?php fettlebox_the_icon( 'phone' ); ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', fettlebox_opt( 'phone' ) ) ); ?>"><?php echo esc_html( fettlebox_opt( 'phone' ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( fettlebox_opt( 'email' ) ) : ?>
						<li><?php fettlebox_the_icon( 'mail' ); ?><a href="mailto:<?php echo esc_attr( antispambot( fettlebox_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( fettlebox_opt( 'email' ) ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( fettlebox_opt( 'hours' ) ) : ?>
						<li><?php fettlebox_the_icon( 'clock' ); ?><?php echo esc_html( fettlebox_opt( 'hours' ) ); ?></li>
					<?php endif; ?>
					<?php if ( fettlebox_page_url( 'booking' ) ) : ?>
						<li><?php fettlebox_the_icon( 'video' ); ?><a href="<?php echo esc_url( fettlebox_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a free fit-check call', 'fettlebox' ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>

		<div class="footer-base">
			<?php /* translators: 1: year, 2: site name */ ?>
			<p><?php echo esc_html( sprintf( __( '© %1$s %2$s. Brand names and model numbers are used only to identify compatibility.', 'fettlebox' ), wp_date( 'Y' ), get_bloginfo( 'name' ) ) ); ?></p>
			<div class="pay-icons" aria-label="<?php esc_attr_e( 'Payment methods', 'fettlebox' ); ?>"><span>VISA</span><span>MC</span><span>AMEX</span><span>PayPal</span></div>
		</div>
	</div>
</footer>

<?php if ( class_exists( 'WooCommerce' ) && fettlebox_page_url( 'compare' ) ) : ?>
	<div class="compare-tray" data-compare-tray hidden>
		<span data-compare-count></span>
		<button type="button" data-compare-clear><?php esc_html_e( 'Clear', 'fettlebox' ); ?></button>
		<a class="btn btn--primary" href="<?php echo esc_url( fettlebox_page_url( 'compare' ) ); ?>" data-compare-go><?php esc_html_e( 'Compare parts', 'fettlebox' ); ?></a>
		<span class="compare-tray__msg" data-compare-msg hidden></span>
	</div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
