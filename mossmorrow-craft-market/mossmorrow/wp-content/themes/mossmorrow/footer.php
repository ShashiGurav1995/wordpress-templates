<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
</main>
<?php if ( function_exists( 'mossmorrow_newsletter_form' ) ) : ?>
<section class="newsletter" id="newsletter">
	<div class="wrap newsletter-in">
		<div><span class="tag">The Making Letter</span><h2>New work, studio visits and workshop dates — once a month.</h2></div>
		<div><?php echo mossmorrow_newsletter_form(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the plugin. ?><p class="newsletter-note">10% off your first order when you join. No spam, unsubscribe anytime.</p></div>
	</div>
</section>
<?php endif; ?>
<footer class="footer">
	<div class="wrap">
		<div class="foot">
			<div>
				<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="house" aria-hidden="true"></i>mossmorrow</a>
				<p>Local hands, lovely homes, objects with a little more soul.</p>
				<p class="foot-address">88 Kiln Lane, Petaluma, CA<br>Studio open Wed–Sun, 10am–5pm</p>
			</div>
			<div>
				<h4>Shop</h4>
				<?php
				mossmorrow_footer_menu(
					'footer_shop',
					array(
						'Table & kitchen' => mossmorrow_cat_url( 'table-kitchen' ),
						'Wall & room'     => mossmorrow_cat_url( 'wall-room' ),
						'Textile & soft'  => mossmorrow_cat_url( 'textile-soft' ),
						'Little gifts'    => mossmorrow_cat_url( 'little-gifts' ),
					)
				);
				?>
			</div>
			<div>
				<h4>Discover</h4>
				<?php
				mossmorrow_footer_menu(
					'footer_discover',
					array(
						'Our makers'   => mossmorrow_url( 'makers' ),
						'Workshops'    => mossmorrow_url( 'workshops' ),
						'Gift cards'   => mossmorrow_url( 'gift-cards' ),
						'Reviews'      => mossmorrow_url( 'reviews' ),
						'Sell with us' => mossmorrow_url( 'sell-with-us' ),
					)
				);
				?>
			</div>
			<div>
				<h4>Help</h4>
				<?php
				mossmorrow_footer_menu(
					'footer_help',
					array(
						'Track order'        => mossmorrow_url( 'track-order' ),
						'Shipping & returns' => mossmorrow_url( 'shipping-returns' ),
						'Contact'            => mossmorrow_url( 'contact' ),
					)
				);
				?>
			</div>
		</div>
		<div class="copy">
			<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Mossmorrow Market. Made with care.</span>
			<?php $gateways = mossmorrow_enabled_gateways(); ?>
			<?php if ( $gateways ) : ?><span>We accept: <?php echo esc_html( implode( ' · ', $gateways ) ); ?></span><?php endif; ?>
			<span class="copy-legal"><a href="<?php echo esc_url( mossmorrow_url( 'privacy-policy' ) ); ?>">Privacy</a> <a href="<?php echo esc_url( mossmorrow_url( 'terms' ) ); ?>">Terms</a></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
