<?php
/**
 * Site footer.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$hemkind_phone = hemkind_option( 'hemkind_support_phone' );
$hemkind_email = hemkind_option( 'hemkind_support_email' );
?>
</main>

<section class="help-strip" aria-labelledby="help-strip-title">
	<div class="wrap help-strip-grid">
		<div>
			<span class="eyebrow"><?php esc_html_e( 'Real people, real help', 'hemkind' ); ?></span>
			<h2 id="help-strip-title"><?php esc_html_e( 'Questions about fit, fastenings or sizing?', 'hemkind' ); ?></h2>
		</div>
		<ul class="help-strip-list">
			<li><?php echo hemkind_icon( 'phone' ); // phpcs:ignore ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $hemkind_phone ) ); ?>"><?php echo esc_html( $hemkind_phone ); ?></a><span><?php echo esc_html( hemkind_option( 'hemkind_support_hours' ) ); ?></span></li>
			<li><?php echo hemkind_icon( 'mail' ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( antispambot( $hemkind_email ) ); ?>"><?php echo esc_html( antispambot( $hemkind_email ) ); ?></a><span><?php esc_html_e( 'Replies within one business day', 'hemkind' ); ?></span></li>
			<li><?php echo hemkind_icon( 'video' ); // phpcs:ignore ?><a href="<?php echo esc_url( hemkind_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a free fit call', 'hemkind' ); ?></a><span><?php esc_html_e( 'Video, phone or text chat', 'hemkind' ); ?></span></li>
		</ul>
	</div>
</section>

<footer class="site-footer">
	<div class="wrap footer-grid">
		<div class="footer-brand">
			<?php hemkind_brand( 'brand--footer' ); ?>
			<p><?php esc_html_e( 'Adaptive clothing and accessories that open the way you do — designed with wearers, carers and occupational therapists.', 'hemkind' ); ?></p>
		</div>

		<div>
			<h2 class="footer-title"><?php esc_html_e( 'Shop', 'hemkind' ); ?></h2>
			<ul class="footer-menu">
				<li><a href="<?php echo esc_url( hemkind_shop_url() ); ?>"><?php esc_html_e( 'Shop everything', 'hemkind' ); ?></a></li>
				<?php foreach ( hemkind_categories() as $hemkind_slug => $hemkind_cat ) : ?>
					<li><a href="<?php echo esc_url( hemkind_term_url( 'product_cat', $hemkind_slug ) ); ?>"><?php echo esc_html( $hemkind_cat['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div>
			<h2 class="footer-title"><?php esc_html_e( 'Shop by need', 'hemkind' ); ?></h2>
			<ul class="footer-menu">
				<?php foreach ( hemkind_needs() as $hemkind_slug => $hemkind_need ) : ?>
					<li><a href="<?php echo esc_url( hemkind_term_url( 'hk_need', $hemkind_slug ) ); ?>"><?php echo esc_html( $hemkind_need['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div>
			<h2 class="footer-title"><?php esc_html_e( 'Help', 'hemkind' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'depth'          => 1,
					'menu_class'     => 'footer-menu',
					'fallback_cb'    => 'hemkind_footer_menu_fallback',
				)
			);
			?>
		</div>
	</div>

	<div class="wrap footer-bottom">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'Dress with ease.', 'hemkind' ); ?></p>
		<?php
		// List only the payment methods that are actually enabled at checkout.
		$hemkind_gateways = ( function_exists( 'WC' ) && WC()->payment_gateways() ) ? WC()->payment_gateways()->get_available_payment_gateways() : array();
		if ( $hemkind_gateways ) :
			?>
			<ul class="pay-badges" aria-label="<?php esc_attr_e( 'Accepted payment methods', 'hemkind' ); ?>">
				<?php foreach ( $hemkind_gateways as $hemkind_gateway ) : ?>
					<li><?php echo esc_html( wp_strip_all_tags( $hemkind_gateway->get_title() ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<ul class="legal-links">
			<?php if ( get_privacy_policy_url() ) : ?>
				<li><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy', 'hemkind' ); ?></a></li>
			<?php endif; ?>
			<?php if ( function_exists( 'wc_terms_and_conditions_page_id' ) && wc_terms_and_conditions_page_id() ) : ?>
				<li><a href="<?php echo esc_url( get_permalink( wc_terms_and_conditions_page_id() ) ); ?>"><?php esc_html_e( 'Terms', 'hemkind' ); ?></a></li>
			<?php endif; ?>
			<li><a href="<?php echo esc_url( home_url( '/accessibility/' ) ); ?>"><?php esc_html_e( 'Accessibility', 'hemkind' ); ?></a></li>
		</ul>
	</div>
</footer>

<div class="compare-tray" hidden aria-live="polite"></div>

<?php wp_footer(); ?>
</body>
</html>
