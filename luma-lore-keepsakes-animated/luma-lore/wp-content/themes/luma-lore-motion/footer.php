</main>
<?php
$luma_pay = array();
if ( function_exists( 'WC' ) && WC()->payment_gateways() ) {
	foreach ( WC()->payment_gateways()->get_available_payment_gateways() as $luma_gw ) $luma_pay[] = $luma_gw->get_title();
}
$luma_u = function ( $path ) { return esc_url( home_url( $path ) ); };
?>
<footer class="site-footer"><div class="wrap footer-grid">
	<div class="footer-brand"><a class="brand" href="<?php echo $luma_u( '/' ); ?>"><i class="brand-mark"></i>Luma &amp; Lore</a><p class="footer-copy">Little objects that say the part that&rsquo;s hard to put into words.</p><p class="footer-studio">18 Lantern Lane, Hudson, NY<br><a href="mailto:hello@lumaandlore.com">hello@lumaandlore.com</a></p></div>
	<div><div class="footer-title">Shop</div><ul class="footer-list">
		<li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">All gifts</a></li>
		<li><a href="<?php echo $luma_u( '/product-category/jewelry/' ); ?>">Jewelry</a></li>
		<li><a href="<?php echo $luma_u( '/product-category/home/' ); ?>">Home keepsakes</a></li>
		<li><a href="<?php echo $luma_u( '/product-category/baby/' ); ?>">New beginnings</a></li>
		<li><a href="<?php echo $luma_u( '/product-category/paper/' ); ?>">Paper goods</a></li>
	</ul></div>
	<div><div class="footer-title">Need a hand?</div><ul class="footer-list">
		<li><a href="<?php echo $luma_u( '/track-order/' ); ?>">Track an order</a></li>
		<li><a href="<?php echo $luma_u( '/gift-concierge/' ); ?>">Book gift help</a></li>
		<li><a href="<?php echo $luma_u( '/returns/' ); ?>">Returns</a></li>
		<li><a href="<?php echo $luma_u( '/contact/' ); ?>">Contact us</a></li>
	</ul></div>
	<div><div class="footer-title">For the sentimental</div><ul class="footer-list">
		<li><a href="<?php echo $luma_u( '/find-a-keepsake/' ); ?>">Find a keepsake</a></li>
		<li><a href="<?php echo $luma_u( '/remind-me/' ); ?>">Gift reminders</a></li>
		<li><a href="<?php echo $luma_u( '/how-it-is-made/' ); ?>">How it&rsquo;s made</a></li>
		<li><a href="<?php echo $luma_u( '/journal/' ); ?>">Journal</a></li>
		<li><a href="<?php echo $luma_u( '/reviews/' ); ?>">Reviews</a></li>
	</ul></div>
</div>
<div class="wrap footer-bottom"><span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Luma &amp; Lore.<?php if ( $luma_pay ) : ?> <span class="footer-pay"><?php echo esc_html( sprintf( __( 'We accept: %s', 'luma-lore-motion' ), implode( ' · ', $luma_pay ) ) ); ?></span><?php endif; ?></span>
	<ul><li><a href="<?php echo esc_url( get_privacy_policy_url() ?: home_url( '/privacy-policy/' ) ); ?>">Privacy</a></li><li><a href="<?php echo $luma_u( '/terms/' ); ?>">Terms</a></li><li><a href="<?php echo $luma_u( '/accessibility/' ); ?>">Accessibility</a></li></ul></div>
</footer><?php wp_footer(); ?></body></html>
