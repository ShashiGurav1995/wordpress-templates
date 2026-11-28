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
			</div>
			<div>
				<b>Shop</b>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">All products</a></li>
					<li><a href="<?php echo esc_url( home_url( '/product-category/hair/' ) ); ?>">Hair care</a></li>
					<li><a href="<?php echo esc_url( home_url( '/product-category/body/' ) ); ?>">Body care</a></li>
					<li><a href="<?php echo esc_url( home_url( '/product-category/refills/' ) ); ?>">Refill sets</a></li>
				</ul>
			</div>
			<div>
				<b>Your account</b>
				<ul>
					<li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' ) ); ?>">Orders and account</a></li>
					<li><a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>">Your bag</a></li>
					<li><a href="<?php echo esc_url( home_url( '/refill-consultation/' ) ); ?>">Book a consultation</a></li>
				</ul>
			</div>
			<div>
				<b>Explore</b>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/product-category/face/' ) ); ?>">Face care</a></li>
					<li><a href="<?php echo esc_url( get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' ) ); ?>">Journal</a></li>
					<?php if ( get_privacy_policy_url() ) : ?>
						<li><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">Privacy</a></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>
		<div class="footer-bottom">
			<span>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> Morrow Bath</span>
			<span>Less plastic. More ritual.</span>
			<?php $terms_page_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'terms' ) : 0; ?>
			<?php if ( $terms_page_id > 0 ) : ?>
				<span><a href="<?php echo esc_url( get_permalink( $terms_page_id ) ); ?>">Terms</a></span>
			<?php endif; ?>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
