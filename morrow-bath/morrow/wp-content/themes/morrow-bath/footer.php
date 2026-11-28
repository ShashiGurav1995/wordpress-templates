</main>
<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">
			<div>
				<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="brand-mark"><i></i></span>
					<span>morrow</span>
				</a>
				<p>Bathroom essentials for the refill, the rinse, and the little rituals in between.</p>
				<?php if ( get_option( 'woocommerce_store_city' ) ) : ?>
					<p class="footer-address"><?php echo esc_html( trim( get_option( 'woocommerce_store_address' ) . ', ' . get_option( 'woocommerce_store_city' ) ) ); ?></p>
				<?php endif; ?>
			</div>
			<div>
				<b>Shop</b>
				<ul>
					<li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">All products</a></li>
					<li><a href="<?php echo esc_url( home_url( '/product-category/hair/' ) ); ?>">Hair care</a></li>
					<li><a href="<?php echo esc_url( home_url( '/product-category/body/' ) ); ?>">Body care</a></li>
					<li><a href="<?php echo esc_url( home_url( '/product-category/face/' ) ); ?>">Face care</a></li>
					<li><a href="<?php echo esc_url( home_url( '/product-category/refills/' ) ); ?>">Refill sets</a></li>
				</ul>
			</div>
			<div>
				<b>Your account</b>
				<ul>
					<li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' ) ); ?>">Orders and account</a></li>
					<?php if ( function_exists( 'wc_get_account_endpoint_url' ) ) : ?>
						<li><a href="<?php echo esc_url( wc_get_account_endpoint_url( 'refills' ) ); ?>">Refill reminders</a></li>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>">Your bag</a></li>
					<li><a href="<?php echo esc_url( home_url( '/refill-consultation/' ) ); ?>">Book a consultation</a></li>
				</ul>
			</div>
			<div>
				<b>Help</b>
				<?php morrow_bath_footer_links(); ?>
			</div>
		</div>
		<div class="footer-bottom">
			<span>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> Morrow Bath · Less plastic. More ritual.</span>
			<?php $pay = morrow_bath_payment_labels(); ?>
			<?php if ( $pay ) : ?>
				<span>We accept: <?php echo esc_html( implode( ', ', $pay ) ); ?></span>
			<?php endif; ?>
			<span class="footer-legal">
				<?php if ( get_privacy_policy_url() ) : ?>
					<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">Privacy</a>
				<?php endif; ?>
				<?php $terms_page_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'terms' ) : 0; ?>
				<?php if ( $terms_page_id > 0 ) : ?>
					<a href="<?php echo esc_url( get_permalink( $terms_page_id ) ); ?>">Terms</a>
				<?php endif; ?>
				<?php $sr = get_page_by_path( 'shipping-returns' ); ?>
				<?php if ( $sr ) : ?>
					<a href="<?php echo esc_url( get_permalink( $sr ) ); ?>">Shipping &amp; returns</a>
				<?php endif; ?>
			</span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
