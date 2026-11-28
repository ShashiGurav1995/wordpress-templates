<?php
/**
 * Site footer.
 *
 * @package Benchwren
 */

?>
</main>

<section class="promise-band" aria-label="<?php esc_attr_e( 'Our promises', 'benchwren' ); ?>">
	<div class="container promise-band__grid">
		<div><?php benchwren_the_icon( 'box' ); ?><p><strong><?php esc_html_e( 'Numbered parts', 'benchwren' ); ?></strong><?php esc_html_e( 'Sorted, bagged and counted twice.', 'benchwren' ); ?></p></div>
		<div><?php benchwren_the_icon( 'video' ); ?><p><strong><?php esc_html_e( 'Free build-along', 'benchwren' ); ?></strong><?php esc_html_e( 'A live session with every kit.', 'benchwren' ); ?></p></div>
		<div><?php benchwren_the_icon( 'shield' ); ?><p><strong><?php esc_html_e( 'Parts for life', 'benchwren' ); ?></strong><?php esc_html_e( 'Lost a piece? We send it free.', 'benchwren' ); ?></p></div>
		<div><?php benchwren_the_icon( 'leaf' ); ?><p><strong><?php esc_html_e( 'Plastic-free boxes', 'benchwren' ); ?></strong><?php esc_html_e( 'Paper trays, card bags, no foam.', 'benchwren' ); ?></p></div>
	</div>
</section>

<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<?php benchwren_brand(); ?>
			<p><?php esc_html_e( 'Premium hobby kits designed by independent studios, packed with care and backed by people who build them too.', 'benchwren' ); ?></p>
			<ul class="footer-contact">
				<?php if ( benchwren_opt( 'contact_email' ) ) : ?>
					<li><?php benchwren_the_icon( 'mail' ); ?><a href="mailto:<?php echo esc_attr( antispambot( benchwren_opt( 'contact_email' ) ) ); ?>"><?php echo esc_html( antispambot( benchwren_opt( 'contact_email' ) ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( benchwren_opt( 'studio_address' ) ) : ?>
					<li><?php benchwren_the_icon( 'pin' ); ?><span><?php echo esc_html( benchwren_opt( 'studio_address' ) ); ?></span></li>
				<?php endif; ?>
			</ul>
		</div>

		<nav class="footer-col" aria-label="<?php esc_attr_e( 'Shop', 'benchwren' ); ?>">
			<h2 class="footer-title"><?php esc_html_e( 'Shop', 'benchwren' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-shop',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'benchwren_footer_shop_fallback',
				)
			);
			?>
		</nav>

		<nav class="footer-col" aria-label="<?php esc_attr_e( 'Help', 'benchwren' ); ?>">
			<h2 class="footer-title"><?php esc_html_e( 'Help', 'benchwren' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-help',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'benchwren_footer_help_fallback',
				)
			);
			?>
		</nav>

		<div class="footer-news">
			<h2 class="footer-title"><?php esc_html_e( 'The Bench Letter', 'benchwren' ); ?></h2>
			<p><?php esc_html_e( 'New kits, build tips and session dates, twice a month. No noise.', 'benchwren' ); ?></p>
			<?php benchwren_newsletter_form( 'footer' ); ?>
			<ul class="social">
				<?php
				foreach ( array(
					'instagram' => 'Instagram',
					'youtube'   => 'YouTube',
					'pinterest' => 'Pinterest',
				) as $benchwren_key => $benchwren_label ) :
					if ( benchwren_opt( $benchwren_key ) ) :
						?>
						<li><a href="<?php echo esc_url( benchwren_opt( $benchwren_key ) ); ?>" rel="noopener" target="_blank"><?php echo esc_html( $benchwren_label ); ?></a></li>
						<?php
					endif;
				endforeach;
				?>
			</ul>
		</div>
	</div>

	<div class="container footer-base">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'benchwren' ); ?></p>
		<?php
		// List the payment methods that are actually switched on, not a hard-coded set.
		$bw_pay = array();
		if ( function_exists( 'WC' ) && WC()->payment_gateways() ) {
			foreach ( WC()->payment_gateways()->payment_gateways() as $bw_gateway ) {
				if ( 'yes' === $bw_gateway->enabled ) {
					$bw_pay[] = wp_strip_all_tags( $bw_gateway->get_title() );
				}
			}
		}
		?>
		<p class="pay-note"><?php benchwren_the_icon( 'lock' ); ?><?php echo esc_html( $bw_pay ? __( 'Secure checkout', 'benchwren' ) . ' · ' . wp_sprintf( '%l', $bw_pay ) : __( 'Secure checkout', 'benchwren' ) ); ?></p>
		<p><button class="motion-toggle" type="button" data-motion-toggle aria-pressed="false"><span class="motion-toggle__icon" aria-hidden="true">⏸</span> <span data-motion-label><?php esc_html_e( 'Pause animations', 'benchwren' ); ?></span></button></p>
		<?php if ( function_exists( 'the_privacy_policy_link' ) ) : ?>
			<p><?php the_privacy_policy_link(); ?></p>
		<?php endif; ?>
	</div>
</footer>

<div class="compare-tray" data-compare-tray hidden>
	<div class="container compare-tray__row">
		<p><?php benchwren_the_icon( 'columns' ); ?><span data-compare-count>0</span> <?php esc_html_e( 'kits selected', 'benchwren' ); ?></p>
		<div class="button-row">
			<button class="button button--ghost button--sm" type="button" data-compare-clear><?php esc_html_e( 'Clear', 'benchwren' ); ?></button>
			<a class="button button--accent button--sm" href="<?php echo esc_url( benchwren_page_url( 'compare' ) ); ?>" data-compare-go><?php esc_html_e( 'Compare kits', 'benchwren' ); ?></a>
		</div>
	</div>
</div>

<svg class="bw-defs" width="0" height="0" aria-hidden="true" focusable="false">
	<filter id="bw-watercolor" x="-20%" y="-20%" width="140%" height="140%">
		<feTurbulence type="fractalNoise" baseFrequency="0.012 0.02" numOctaves="3" seed="7" result="noise"/>
		<feDisplacementMap in="SourceGraphic" in2="noise" scale="70" xChannelSelector="R" yChannelSelector="G"/>
	</filter>
</svg>

<?php wp_footer(); ?>
</body>
</html>
