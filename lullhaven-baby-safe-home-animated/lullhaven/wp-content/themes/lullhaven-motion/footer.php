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
		<?php
		// Only advertise payment methods the store really accepts.
		$lh_pay = array();
		if ( function_exists( 'WC' ) && WC()->payment_gateways() ) {
			foreach ( WC()->payment_gateways()->payment_gateways() as $lh_gateway ) {
				if ( 'yes' === $lh_gateway->enabled ) {
					$lh_pay[] = wp_strip_all_tags( $lh_gateway->get_title() );
				}
			}
		}
		?>
		<?php if ( $lh_pay ) : ?>
			<ul class="lh-pay" aria-label="<?php esc_attr_e( 'Accepted payments', 'lullhaven-motion' ); ?>">
				<?php foreach ( array_unique( $lh_pay ) as $lh_label ) : ?>
					<li><?php echo esc_html( $lh_label ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php
		$lh_legal = array_filter(
			array(
				(int) get_option( 'wp_page_for_privacy_policy' ),
				function_exists( 'wc_terms_and_conditions_page_id' ) ? (int) wc_terms_and_conditions_page_id() : 0,
			)
		);
		?>
		<?php if ( $lh_legal ) : ?>
			<ul class="lh-legal" aria-label="<?php esc_attr_e( 'Legal', 'lullhaven-motion' ); ?>">
				<?php foreach ( $lh_legal as $lh_pid ) : ?>
					<?php if ( 'publish' === get_post_status( $lh_pid ) ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $lh_pid ) ); ?>"><?php echo esc_html( get_the_title( $lh_pid ) ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
