<?php
/**
 * Site footer.
 *
 * @package Coverlore
 */

?>
</main>

<section class="promise-band" aria-label="<?php esc_attr_e( 'Our promises', 'coverlore' ); ?>">
	<div class="container promise-band__grid">
		<div><?php coverlore_the_icon( 'phone' ); ?><p><strong><?php esc_html_e( 'Built for your device', 'coverlore' ); ?></strong><?php esc_html_e( 'Cut to the millimetre.', 'coverlore' ); ?></p></div>
		<div><?php coverlore_the_icon( 'refresh' ); ?><p><strong><?php esc_html_e( 'Free model swaps', 'coverlore' ); ?></strong><?php esc_html_e( 'Wrong size? We fix it free.', 'coverlore' ); ?></p></div>
		<div><?php coverlore_the_icon( 'shield' ); ?><p><strong><?php esc_html_e( 'One-year warranty', 'coverlore' ); ?></strong><?php esc_html_e( 'Seams, prints and magnets.', 'coverlore' ); ?></p></div>
		<div><?php coverlore_the_icon( 'recycle' ); ?><p><strong><?php esc_html_e( 'Old cases back', 'coverlore' ); ?></strong><?php esc_html_e( 'We recycle them for you.', 'coverlore' ); ?></p></div>
	</div>
</section>

<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<?php coverlore_brand(); ?>
			<p><?php esc_html_e( 'Custom cases and small tech essentials for the things you carry every day.', 'coverlore' ); ?></p>
			<ul class="footer-contact">
				<?php if ( coverlore_opt( 'contact_email' ) ) : ?>
					<li><?php coverlore_the_icon( 'mail' ); ?><a href="mailto:<?php echo esc_attr( antispambot( coverlore_opt( 'contact_email' ) ) ); ?>"><?php echo esc_html( antispambot( coverlore_opt( 'contact_email' ) ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( coverlore_opt( 'studio_address' ) ) : ?>
					<li><?php coverlore_the_icon( 'pin' ); ?><span><?php echo esc_html( coverlore_opt( 'studio_address' ) ); ?></span></li>
				<?php endif; ?>
			</ul>
		</div>

		<nav class="footer-col" aria-label="<?php esc_attr_e( 'Shop', 'coverlore' ); ?>">
			<h2 class="footer-title"><?php esc_html_e( 'Shop', 'coverlore' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-shop',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'coverlore_footer_shop_fallback',
				)
			);
			?>
		</nav>

		<nav class="footer-col" aria-label="<?php esc_attr_e( 'Help', 'coverlore' ); ?>">
			<h2 class="footer-title"><?php esc_html_e( 'Help', 'coverlore' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-help',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'coverlore_footer_help_fallback',
				)
			);
			?>
		</nav>

		<div class="footer-news">
			<h2 class="footer-title"><?php esc_html_e( 'The Drop List', 'coverlore' ); ?></h2>
			<p><?php esc_html_e( 'New prints first, helpful phone things and 10% off your first order.', 'coverlore' ); ?></p>
			<?php coverlore_newsletter_form( 'footer' ); ?>
			<ul class="social">
				<?php
				foreach ( array(
					'instagram' => 'Instagram',
					'youtube'   => 'YouTube',
					'pinterest' => 'Pinterest',
				) as $coverlore_key => $coverlore_label ) :
					if ( coverlore_opt( $coverlore_key ) ) :
						?>
						<li><a href="<?php echo esc_url( coverlore_opt( $coverlore_key ) ); ?>" rel="noopener" target="_blank"><?php echo esc_html( $coverlore_label ); ?></a></li>
						<?php
					endif;
				endforeach;
				?>
			</ul>
		</div>
	</div>

	<div class="container footer-base">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'coverlore' ); ?></p>
		<p class="pay-note"><?php coverlore_the_icon( 'lock' ); ?><?php esc_html_e( 'Secure checkout · Cards, Apple Pay, Google Pay & PayPal', 'coverlore' ); ?></p>
		<?php if ( function_exists( 'the_privacy_policy_link' ) ) : ?>
			<p><?php the_privacy_policy_link(); ?></p>
		<?php endif; ?>
	</div>
</footer>

<div class="compare-tray" data-compare-tray hidden>
	<div class="container compare-tray__row">
		<p><?php coverlore_the_icon( 'columns' ); ?><span data-compare-count>0</span> <?php esc_html_e( 'products selected', 'coverlore' ); ?></p>
		<div class="button-row">
			<button class="button button--ghost button--sm" type="button" data-compare-clear><?php esc_html_e( 'Clear', 'coverlore' ); ?></button>
			<a class="button button--accent button--sm" href="<?php echo esc_url( coverlore_page_url( 'compare' ) ); ?>" data-compare-go><?php esc_html_e( 'Compare products', 'coverlore' ); ?></a>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
