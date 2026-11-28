<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
</main>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div class="footer-brand">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="brand-mark" aria-hidden="true"></i>Hearth &amp; Hollow</a>
			<p class="footer-copy">Small-batch tea and coffee for slower mornings and fuller conversations.</p>
			<p class="footer-copy footer-address">214 Hollow Lane, Sacramento, CA 95814<br>Tasting room Tue&ndash;Sat, 9am&ndash;5pm</p>
		</div>
		<div><div class="footer-title">Shop</div><ul class="footer-list">
			<li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">All drinks</a></li>
			<li><a href="<?php echo esc_url( home_url( '/product-category/coffee/' ) ); ?>">Coffee</a></li>
			<li><a href="<?php echo esc_url( home_url( '/product-category/tea/' ) ); ?>">Tea</a></li>
			<li><a href="<?php echo esc_url( home_url( '/product-category/matcha/' ) ); ?>">Matcha</a></li>
			<li><a href="<?php echo esc_url( home_url( '/product-category/gifts/' ) ); ?>">Gifts</a></li>
			<li><a href="<?php echo esc_url( hearth_hollow_page_url( 'subscriptions' ) ); ?>">Subscriptions</a></li>
		</ul></div>
		<div><div class="footer-title">Help</div><ul class="footer-list">
			<li><a href="<?php echo esc_url( hearth_hollow_page_url( 'track-order' ) ); ?>">Track an order</a></li>
			<li><a href="<?php echo esc_url( hearth_hollow_page_url( 'tasting-table' ) ); ?>">Book a tasting</a></li>
			<li><a href="<?php echo esc_url( hearth_hollow_page_url( 'returns' ) ); ?>">Returns</a></li>
			<li><a href="<?php echo esc_url( hearth_hollow_page_url( 'contact' ) ); ?>">Contact us</a></li>
			<li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() ); ?>">My account</a></li>
		</ul></div>
		<div><div class="footer-title">Learn</div><ul class="footer-list">
			<li><a href="<?php echo esc_url( hearth_hollow_page_url( 'find-your-cup' ) ); ?>">Find your cup</a></li>
			<li><a href="<?php echo esc_url( hearth_hollow_page_url( 'brewing-guides' ) ); ?>">Brew guides</a></li>
			<li><a href="<?php echo esc_url( hearth_hollow_page_url( 'our-sourcing' ) ); ?>">Our sourcing</a></li>
			<li><a href="<?php echo esc_url( hearth_hollow_page_url( 'journal' ) ); ?>">Journal</a></li>
			<li><a href="<?php echo esc_url( home_url( '/#newsletter' ) ); ?>">Newsletter</a></li>
		</ul></div>
	</div>
	<div class="wrap footer-bottom">
		<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Hearth &amp; Hollow. Pay by cash on delivery or bank transfer.</span>
		<ul>
			<li><a href="<?php echo esc_url( get_privacy_policy_url() ?: hearth_hollow_page_url( 'privacy-policy' ) ); ?>">Privacy</a></li>
			<li><a href="<?php echo esc_url( hearth_hollow_page_url( 'terms' ) ); ?>">Terms</a></li>
			<li><a href="<?php echo esc_url( hearth_hollow_page_url( 'accessibility' ) ); ?>">Accessibility</a></li>
		</ul>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
