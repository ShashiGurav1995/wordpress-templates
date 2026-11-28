<?php
/**
 * Site footer.
 *
 * @package Seedlark
 */

$seedlark_shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
</main>

<footer class="sl-footer">
	<div class="sl-container">
		<div class="sl-footer__grid">
			<div>
				<?php seedlark_brand(); ?>
				<p><?php esc_html_e( 'A focused organic garden supply shop. Every soil, feed and seed we stock is certified organic, OMRI-listed or grown without synthetic inputs — and tested in our own beds first.', 'seedlark' ); ?></p>
			</div>
			<div>
				<h3><?php esc_html_e( 'Shop', 'seedlark' ); ?></h3>
				<ul>
					<li><a href="<?php echo esc_url( $seedlark_shop ); ?>"><?php esc_html_e( 'All supplies', 'seedlark' ); ?></a></li>
					<?php foreach ( seedlark_top_categories( 5 ) as $seedlark_cat ) : ?>
						<li><a href="<?php echo esc_url( get_term_link( $seedlark_cat ) ); ?>"><?php echo esc_html( $seedlark_cat->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div>
				<h3><?php esc_html_e( 'Grow with us', 'seedlark' ); ?></h3>
				<ul>
					<li><a href="<?php echo esc_url( seedlark_page_url_by_template( 'page-templates/template-pricing.php' ) ); ?>"><?php esc_html_e( 'Autoship plans & pricing', 'seedlark' ); ?></a></li>
					<li><a href="<?php echo esc_url( seedlark_page_url_by_template( 'page-templates/template-booking.php' ) ); ?>"><?php esc_html_e( 'Book a garden consult', 'seedlark' ); ?></a></li>
					<li><a href="<?php echo esc_url( seedlark_page_url_by_template( 'page-templates/template-compare.php' ) ); ?>"><?php esc_html_e( 'Compare supplies', 'seedlark' ); ?></a></li>
					<li><a href="<?php echo esc_url( seedlark_page_url_by_template( 'page-templates/template-reviews.php' ) ); ?>"><?php esc_html_e( 'Customer reviews', 'seedlark' ); ?></a></li>
					<?php if ( get_option( 'page_for_posts' ) ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'Grow journal', 'seedlark' ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>
			<div>
				<h3><?php esc_html_e( 'Help', 'seedlark' ); ?></h3>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => static function () {
							$account = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
							echo '<ul>';
							echo '<li><a href="' . esc_url( seedlark_page_url_by_template( 'page-templates/template-order-status.php', $account ) ) . '">' . esc_html__( 'Track your order', 'seedlark' ) . '</a></li>';
							echo '<li><a href="' . esc_url( $account ) . '">' . esc_html__( 'My account', 'seedlark' ) . '</a></li>';
							if ( get_privacy_policy_url() ) {
								echo '<li><a href="' . esc_url( get_privacy_policy_url() ) . '">' . esc_html__( 'Privacy policy', 'seedlark' ) . '</a></li>';
							}
							echo '</ul>';
						},
					)
				);
				?>
			</div>
		</div>
		<div class="sl-footer__bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> · <?php esc_html_e( 'Grown with care, shipped plastic-light.', 'seedlark' ); ?></span>
			<span class="sl-pay" aria-label="<?php esc_attr_e( 'Accepted payments', 'seedlark' ); ?>"><span>Visa</span><span>Mastercard</span><span>Amex</span><span>PayPal</span><span>Apple Pay</span></span>
		</div>
	</div>
</footer>

<div class="sl-compare-bar" id="sl-compare-bar" aria-live="polite">
	<span class="sl-compare-bar__label"></span>
	<button type="button" class="sl-compare-clear"><?php esc_html_e( 'Clear', 'seedlark' ); ?></button>
	<a class="sl-btn sl-btn--sun sl-compare-go" href="#"><?php esc_html_e( 'Compare now', 'seedlark' ); ?></a>
</div>

<?php wp_footer(); ?>
</body>
</html>
