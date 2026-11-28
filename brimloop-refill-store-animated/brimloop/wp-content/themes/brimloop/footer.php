<?php
/**
 * Site footer.
 *
 * @package Brimloop
 */

?>
</main>

<section class="promise-band" aria-label="<?php esc_attr_e( 'Our promises', 'brimloop' ); ?>">
	<div class="container promise-band__grid">
		<div><?php brimloop_the_icon( 'leaf' ); ?><p><strong><?php esc_html_e( 'Plant-powered formulas', 'brimloop' ); ?></strong><?php esc_html_e( 'Tough on grime, kind to homes.', 'brimloop' ); ?></p></div>
		<div><?php brimloop_the_icon( 'refresh' ); ?><p><strong><?php esc_html_e( 'Refill, not landfill', 'brimloop' ); ?></strong><?php esc_html_e( 'Forever bottles, light refills.', 'brimloop' ); ?></p></div>
		<div><?php brimloop_the_icon( 'recycle' ); ?><p><strong><?php esc_html_e( 'Pouches back free', 'brimloop' ); ?></strong><?php esc_html_e( 'Your box is the return mailer.', 'brimloop' ); ?></p></div>
		<div><?php brimloop_the_icon( 'heart' ); ?><p><strong><?php esc_html_e( '30-day happy home promise', 'brimloop' ); ?></strong><?php esc_html_e( 'Refund or swap, even if opened.', 'brimloop' ); ?></p></div>
	</div>
</section>

<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<?php brimloop_brand(); ?>
			<p><?php esc_html_e( 'Plant-powered cleaning essentials in forever bottles, with refills that ship plastic-free. Made for happier, lighter homes.', 'brimloop' ); ?></p>
			<ul class="footer-contact">
				<?php if ( brimloop_opt( 'contact_email' ) ) : ?>
					<li><?php brimloop_the_icon( 'mail' ); ?><a href="mailto:<?php echo esc_attr( antispambot( brimloop_opt( 'contact_email' ) ) ); ?>"><?php echo esc_html( antispambot( brimloop_opt( 'contact_email' ) ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( brimloop_opt( 'studio_address' ) ) : ?>
					<li><?php brimloop_the_icon( 'pin' ); ?><span><?php echo esc_html( brimloop_opt( 'studio_address' ) ); ?></span></li>
				<?php endif; ?>
			</ul>
		</div>

		<nav class="footer-col" aria-label="<?php esc_attr_e( 'Shop', 'brimloop' ); ?>">
			<h2 class="footer-title"><?php esc_html_e( 'Shop', 'brimloop' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-shop',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'brimloop_footer_shop_fallback',
				)
			);
			?>
		</nav>

		<nav class="footer-col" aria-label="<?php esc_attr_e( 'Help', 'brimloop' ); ?>">
			<h2 class="footer-title"><?php esc_html_e( 'Help', 'brimloop' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-help',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'brimloop_footer_help_fallback',
				)
			);
			?>
		</nav>

		<div class="footer-news">
			<h2 class="footer-title"><?php esc_html_e( 'The Refill Note', 'brimloop' ); ?></h2>
			<p><?php esc_html_e( 'Refill reminders, low-waste tips and new scents. 15% off your first order.', 'brimloop' ); ?></p>
			<?php brimloop_newsletter_form( 'footer' ); ?>
			<ul class="social">
				<?php
				foreach ( array(
					'instagram' => 'Instagram',
					'youtube'   => 'YouTube',
					'pinterest' => 'Pinterest',
				) as $brimloop_key => $brimloop_label ) :
					if ( brimloop_opt( $brimloop_key ) ) :
						?>
						<li><a href="<?php echo esc_url( brimloop_opt( $brimloop_key ) ); ?>" rel="noopener" target="_blank"><?php echo esc_html( $brimloop_label ); ?></a></li>
						<?php
					endif;
				endforeach;
				?>
			</ul>
		</div>
	</div>

	<div class="container footer-base">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'brimloop' ); ?></p>
		<p class="pay-note"><?php brimloop_the_icon( 'lock' ); ?><?php esc_html_e( 'Secure checkout · Cards, Apple Pay, Google Pay & PayPal', 'brimloop' ); ?></p>
		<?php brimloop_legal_links(); ?>
		<p><button class="motion-toggle" type="button" data-motion-toggle aria-pressed="false"><span class="motion-toggle__icon" aria-hidden="true">⏸</span> <span data-motion-label><?php esc_html_e( 'Pause animations', 'brimloop' ); ?></span></button></p>
	</div>
</footer>

<div class="compare-tray" data-compare-tray hidden>
	<div class="container compare-tray__row">
		<p><?php brimloop_the_icon( 'columns' ); ?><span data-compare-count>0</span> <?php esc_html_e( 'products selected', 'brimloop' ); ?></p>
		<div class="button-row">
			<button class="button button--ghost button--sm" type="button" data-compare-clear><?php esc_html_e( 'Clear', 'brimloop' ); ?></button>
			<a class="button button--accent button--sm" href="<?php echo esc_url( brimloop_page_url( 'compare' ) ); ?>" data-compare-go><?php esc_html_e( 'Compare products', 'brimloop' ); ?></a>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
