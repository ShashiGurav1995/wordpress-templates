<?php
/**
 * Site footer.
 *
 * @package Fretkeep
 */

?>
</main>

<section class="promise-band" aria-labelledby="promise-band-title">
	<div class="container">
		<h2 class="screen-reader-text" id="promise-band-title"><?php esc_html_e( 'Our promises', 'fretkeep' ); ?></h2>
		<ul class="promise-band__grid">
			<li><?php fretkeep_the_icon( 'refresh' ); ?><p><strong><?php esc_html_e( '60-day returns', 'fretkeep' ); ?></strong><?php esc_html_e( 'Even on opened string sets.', 'fretkeep' ); ?></p></li>
			<li><?php fretkeep_the_icon( 'wrench' ); ?><p><strong><?php esc_html_e( 'Strap repairs for life', 'fretkeep' ); ?></strong><?php esc_html_e( 'On every handmade strap.', 'fretkeep' ); ?></p></li>
			<li><?php fretkeep_the_icon( 'shield' ); ?><p><strong><?php esc_html_e( 'Cables guaranteed', 'fretkeep' ); ?></strong><?php esc_html_e( 'If it crackles, we replace it.', 'fretkeep' ); ?></p></li>
			<li><?php fretkeep_the_icon( 'recycle' ); ?><p><strong><?php esc_html_e( 'Old strings back', 'fretkeep' ); ?></strong><?php esc_html_e( 'Post them in and we recycle the metal.', 'fretkeep' ); ?></p></li>
		</ul>
		<p class="promise-band__link"><a class="text-link" href="<?php echo esc_url( fretkeep_page_url( 'promise' ) ); ?>"><?php esc_html_e( 'Read the Fretkeep promise', 'fretkeep' ); ?></a></p>
	</div>
</section>

<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<?php fretkeep_brand( true ); ?>
			<p><?php esc_html_e( 'Strings, picks and the small parts that keep you playing, from a shop with a setup bench in the back room.', 'fretkeep' ); ?></p>
			<ul class="footer-contact">
				<?php if ( fretkeep_opt( 'contact_email' ) ) : ?>
					<li><?php fretkeep_the_icon( 'mail' ); ?><a href="mailto:<?php echo esc_attr( antispambot( fretkeep_opt( 'contact_email' ) ) ); ?>"><?php echo esc_html( antispambot( fretkeep_opt( 'contact_email' ) ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( fretkeep_opt( 'studio_address' ) ) : ?>
					<li><?php fretkeep_the_icon( 'pin' ); ?><span><?php echo esc_html( fretkeep_opt( 'studio_address' ) ); ?></span></li>
				<?php endif; ?>
			</ul>
		</div>

		<nav class="footer-col" aria-label="<?php esc_attr_e( 'Shop', 'fretkeep' ); ?>">
			<h2 class="footer-title"><?php esc_html_e( 'Shop', 'fretkeep' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-shop',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'fretkeep_footer_shop_fallback',
				)
			);
			?>
		</nav>

		<nav class="footer-col" aria-label="<?php esc_attr_e( 'Help', 'fretkeep' ); ?>">
			<h2 class="footer-title"><?php esc_html_e( 'Help', 'fretkeep' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-help',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'fretkeep_footer_help_fallback',
				)
			);
			?>
		</nav>

		<div class="footer-news">
			<h2 class="footer-title"><?php esc_html_e( 'The Setlist', 'fretkeep' ); ?></h2>
			<p><?php esc_html_e( 'Setup tips, new gear from independent makers and 10% off your first order. Twice a month.', 'fretkeep' ); ?></p>
			<?php fretkeep_newsletter_form( 'footer' ); ?>
			<ul class="social">
				<?php
				foreach ( array(
					'instagram' => 'Instagram',
					'youtube'   => 'YouTube',
					'tiktok'    => 'TikTok',
				) as $fretkeep_key => $fretkeep_label ) :
					if ( fretkeep_opt( $fretkeep_key ) ) :
						?>
						<li><a href="<?php echo esc_url( fretkeep_opt( $fretkeep_key ) ); ?>" rel="noopener" target="_blank"><?php echo esc_html( $fretkeep_label ); ?></a></li>
						<?php
					endif;
				endforeach;
				?>
			</ul>
		</div>
	</div>

	<div class="container footer-base">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
		<p class="pay-note"><?php fretkeep_the_icon( 'lock' ); ?><?php esc_html_e( 'Secure checkout with cards, Apple Pay, Google Pay and PayPal', 'fretkeep' ); ?></p>
		<?php if ( function_exists( 'the_privacy_policy_link' ) ) : ?>
			<p><?php the_privacy_policy_link(); ?></p>
		<?php endif; ?>
	</div>
</footer>

<div class="compare-tray" data-compare-tray hidden>
	<div class="container compare-tray__row">
		<p><?php fretkeep_the_icon( 'columns' ); ?><span><span data-compare-count>0</span> <?php esc_html_e( 'products selected', 'fretkeep' ); ?></span></p>
		<div class="button-row">
			<button class="button button--ghost button--sm" type="button" data-compare-clear><?php esc_html_e( 'Clear', 'fretkeep' ); ?></button>
			<a class="button button--accent button--sm" href="<?php echo esc_url( fretkeep_page_url( 'compare' ) ); ?>" data-compare-go><?php esc_html_e( 'Compare products', 'fretkeep' ); ?></a>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
