<?php
/**
 * Footer.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<?php if ( class_exists( 'WooCommerce' ) && ! is_checkout() ) : ?>
	<section class="lh-trustbar" aria-label="<?php esc_attr_e( 'Why shop with us', 'lullhaven-motion' ); ?>">
		<div class="lh-container lh-trustbar__grid">
			<?php foreach ( lullhaven_trust_items() as $lh_item ) : ?>
				<div class="lh-trustbar__item">
					<span class="lh-trustbar__icon"><?php echo lullhaven_icon( $lh_item[0], 24 ); // phpcs:ignore ?></span>
					<p><strong><?php echo esc_html( $lh_item[1] ); ?></strong><span><?php echo esc_html( $lh_item[2] ); ?></span></p>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<footer class="lh-footer">
	<?php do_action( 'lullhaven_footer_top' ); ?>
	<div class="lh-container lh-footer__grid">
		<div class="lh-footer__brand">
			<?php lullhaven_logo( 'light' ); ?>
			<p class="lh-footer__about"><?php echo esc_html( lullhaven_mod( 'lh_footer_about' ) ); ?></p>
			<?php if ( function_exists( 'lhc_newsletter_form' ) ) : ?>
				<h2 class="lh-footer__heading"><?php esc_html_e( 'Safe-swap tips, once a month', 'lullhaven-motion' ); ?></h2>
				<?php echo lhc_newsletter_form( 'footer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		</div>
		<?php
		$lh_cols = array(
			'footer_shop'    => __( 'Shop', 'lullhaven-motion' ),
			'footer_help'    => __( 'Help', 'lullhaven-motion' ),
			'footer_company' => __( 'Lullhaven', 'lullhaven-motion' ),
		);
		foreach ( $lh_cols as $lh_loc => $lh_title ) :
			if ( ! has_nav_menu( $lh_loc ) ) {
				continue;
			}
			?>
			<nav class="lh-footer__col" aria-label="<?php echo esc_attr( $lh_title ); ?>">
				<h2 class="lh-footer__heading"><?php echo esc_html( $lh_title ); ?></h2>
				<?php lullhaven_menu( $lh_loc, 'lh-footer-menu', 1 ); ?>
			</nav>
		<?php endforeach; ?>
	</div>

	<div class="lh-container lh-footer__bottom">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Always follow product age guidance and supervise little ones.', 'lullhaven-motion' ); ?></p>
		<ul class="lh-pay" aria-label="<?php esc_attr_e( 'Accepted payments', 'lullhaven-motion' ); ?>">
			<li>Visa</li><li>Mastercard</li><li>Amex</li><li>Apple Pay</li><li>Google Pay</li>
		</ul>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
