<?php
/**
 * Footer.
 *
 * @package Pairloom
 */

$pl_menus = array(
	'footer-shop'    => __( 'Shop', 'pairloom' ),
	'footer-help'    => __( 'Help', 'pairloom' ),
	'footer-company' => __( 'Pairloom', 'pairloom' ),
);
?>

<?php if ( shortcode_exists( 'pairloom_newsletter' ) && ! ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() ) ) ) : ?>
	<section class="pl-news" aria-labelledby="pl-news-title">
		<div class="pl-wrap pl-news__inner">
			<div>
				<p class="pl-eyebrow"><?php esc_html_e( 'Never miss a date', 'pairloom' ); ?></p>
				<h2 id="pl-news-title" class="pl-h3"><?php esc_html_e( 'Gift ideas two weeks before the days that matter.', 'pairloom' ); ?></h2>
				<p><?php esc_html_e( 'One short email before the big gifting dates. No daily deals, unsubscribe in one click.', 'pairloom' ); ?></p>
			</div>
			<?php echo do_shortcode( '[pairloom_newsletter source="footer"]' ); ?>
		</div>
	</section>
<?php endif; ?>

<footer class="pl-footer">
	<div class="pl-wrap">
		<div class="pl-footer__grid">
			<div class="pl-footer__brand">
				<?php pairloom_logo(); ?>
				<p><?php echo esc_html( pairloom_mod( 'footer_blurb' ) ); ?></p>
				<ul class="pl-footer__contact">
					<?php if ( pairloom_mod( 'email' ) ) : ?>
						<li><?php pairloom_the_icon( 'mail', 16 ); ?> <a href="mailto:<?php echo esc_attr( pairloom_mod( 'email' ) ); ?>"><?php echo esc_html( pairloom_mod( 'email' ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( pairloom_mod( 'phone' ) ) : ?>
						<li><?php pairloom_the_icon( 'heart', 16 ); ?> <?php echo esc_html( pairloom_mod( 'phone' ) ); ?> <span><?php esc_html_e( 'Mon–Sat, 9–5', 'pairloom' ); ?></span></li>
					<?php endif; ?>
				</ul>
				<?php
				$pl_social = array_filter(
					array(
						'instagram' => pairloom_mod( 'instagram' ),
						'pinterest' => pairloom_mod( 'pinterest' ),
						'tiktok'    => pairloom_mod( 'tiktok' ),
					)
				);
				if ( $pl_social ) :
					?>
					<ul class="pl-social">
						<?php foreach ( $pl_social as $pl_net => $pl_url ) : ?>
							<li><a href="<?php echo esc_url( $pl_url ); ?>" rel="noopener" target="_blank"><?php pairloom_the_icon( $pl_net, 20 ); ?><span class="screen-reader-text"><?php echo esc_html( ucfirst( $pl_net ) ); ?></span></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<?php foreach ( $pl_menus as $pl_loc => $pl_title ) : ?>
				<?php if ( has_nav_menu( $pl_loc ) ) : ?>
					<nav class="pl-footer__col" aria-label="<?php echo esc_attr( $pl_title ); ?>">
						<h2 class="pl-footer__title"><?php echo esc_html( $pl_title ); ?></h2>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => $pl_loc,
								'container'      => false,
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
						?>
					</nav>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>

		<div class="pl-footer__base">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Personalised digital-physical gift bundles.', 'pairloom' ); ?></p>
			<?php
			if ( class_exists( 'WooCommerce' ) && WC()->payment_gateways() ) {
				$pl_titles = array();
				foreach ( WC()->payment_gateways()->payment_gateways() as $pl_gw ) {
					if ( 'yes' === $pl_gw->enabled ) {
						$pl_titles[] = $pl_gw->get_title();
					}
				}
				if ( $pl_titles ) {
					echo '<p class="pl-footer__pay">' . pairloom_icon( 'lock', 14 ) . esc_html( implode( ' · ', $pl_titles ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
				}
			}
			?>
			<a class="pl-top" href="#top" data-pl-top><?php esc_html_e( 'Back to top', 'pairloom' ); ?> &uarr;</a>
		</div>
	</div>
</footer>

<div class="pl-compare-tray" data-pl-compare-tray hidden aria-live="polite"></div>

<?php wp_footer(); ?>
</body>
</html>
