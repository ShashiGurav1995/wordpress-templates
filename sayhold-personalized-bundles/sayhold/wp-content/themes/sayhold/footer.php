<?php
/**
 * Footer.
 *
 * @package Sayhold
 */

$sh_menus = array(
	'footer_shop'  => __( 'Shop', 'sayhold' ),
	'footer_help'  => __( 'Help', 'sayhold' ),
	'footer_about' => __( 'Sayhold', 'sayhold' ),
);
?>
<footer class="sh-footer">
	<div class="sh-wrap">
		<div class="sh-footer__top">
			<div class="sh-footer__brand">
				<?php sayhold_logo(); ?>
				<p><?php echo esc_html( sayhold_mod( 'footer_text' ) ); ?></p>
				<p class="sh-footer__contact">
					<?php sayhold_the_icon( 'pin', 16 ); ?>
					<span>
						<?php
						echo esc_html(
							trim(
								implode(
									', ',
									array_filter(
										array(
											get_option( 'woocommerce_store_address', '' ),
											get_option( 'woocommerce_store_city', '' ),
										)
									)
								)
							)
						);
						?>
					</span>
				</p>
				<?php if ( sayhold_mod( 'contact_email' ) ) : ?>
					<p class="sh-footer__contact"><?php sayhold_the_icon( 'mail', 16 ); ?><a href="mailto:<?php echo esc_attr( sayhold_mod( 'contact_email' ) ); ?>"><?php echo esc_html( sayhold_mod( 'contact_email' ) ); ?></a></p>
				<?php endif; ?>
				<?php if ( sayhold_mod( 'instagram' ) || sayhold_mod( 'pinterest' ) ) : ?>
					<p class="sh-footer__social">
						<?php foreach ( array( 'instagram', 'pinterest' ) as $sh_net ) : ?>
							<?php if ( sayhold_mod( $sh_net ) ) : ?>
								<a class="sh-iconbtn" href="<?php echo esc_url( sayhold_mod( $sh_net ) ); ?>" rel="noopener"><?php sayhold_the_icon( $sh_net, 20 ); ?><span class="screen-reader-text"><?php echo esc_html( ucfirst( $sh_net ) ); ?></span></a>
							<?php endif; ?>
						<?php endforeach; ?>
					</p>
				<?php endif; ?>
			</div>
			<?php foreach ( $sh_menus as $sh_loc => $sh_label ) : ?>
				<?php if ( has_nav_menu( $sh_loc ) ) : ?>
					<nav class="sh-footer__col" aria-label="<?php echo esc_attr( $sh_label ); ?>">
						<h2 class="sh-footer__title"><?php echo esc_html( $sh_label ); ?></h2>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => $sh_loc,
								'container'      => false,
								'depth'          => 1,
								'menu_class'     => 'sh-footer__list',
							)
						);
						?>
					</nav>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
		<div class="sh-footer__bottom">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Made in small batches by independent studios.', 'sayhold' ); ?></p>
			<p class="sh-footer__legal">
				<?php
				$sh_priv = get_privacy_policy_url();
				if ( $sh_priv ) {
					echo '<a href="' . esc_url( $sh_priv ) . '">' . esc_html__( 'Privacy', 'sayhold' ) . '</a>';
				}
				?>
				<a href="<?php echo esc_url( sayhold_url( 'shipping' ) ); ?>"><?php esc_html_e( 'Shipping & returns', 'sayhold' ); ?></a>
			</p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
