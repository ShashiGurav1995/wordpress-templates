<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
</main>
<footer class="footer">
	<div class="wrap">
		<div class="footer-grid">
			<div>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand"><i class="logo-tile"></i>fableboard</a>
				<p>Thoughtfully chosen board games for tables worth gathering around.</p>
				<h4>Table Talk newsletter</h4>
				<p class="footer-small">New arrivals, game night ideas and event dates, once a month. 10% off your first order.</p>
				<?php
				if ( function_exists( 'fableboard_newsletter_form' ) ) {
					echo fableboard_newsletter_form( 'footer' ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				?>
			</div>
			<div>
				<h4>Shop</h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">All games</a></li>
					<li><a href="<?php echo esc_url( home_url( '/shop/?orderby=date' ) ); ?>">New arrivals</a></li>
					<li><a href="<?php echo esc_url( fableboard_cat_url( 'family-games' ) ); ?>">Family games</a></li>
					<li><a href="<?php echo esc_url( fableboard_cat_url( 'party-games' ) ); ?>">Game night picks</a></li>
					<li><a href="<?php echo esc_url( fableboard_cat_url( 'gift-cards' ) ); ?>">Gift cards</a></li>
				</ul>
			</div>
			<div>
				<h4>Visit</h4>
				<ul>
					<li><a href="<?php echo esc_url( fableboard_url( 'game-table' ) ); ?>">Game Table</a></li>
					<li><a href="<?php echo esc_url( fableboard_url( 'game-table' ) . '#events' ); ?>">Events</a></li>
					<li><a href="<?php echo esc_url( fableboard_url( 'reviews' ) ); ?>">Reviews</a></li>
					<li><a href="<?php echo esc_url( fableboard_stories_url() ); ?>">Stories</a></li>
				</ul>
				<p class="footer-small"><?php echo esc_html( trim( get_option( 'woocommerce_store_address', '12 Meeple Lane' ) . ', ' . get_option( 'woocommerce_store_city', 'Oakland' ), ', ' ) ); ?><br>Wed–Fri 12–9 pm · Sat–Sun 10 am–9 pm</p>
			</div>
			<div>
				<h4>Help</h4>
				<ul>
					<li><a href="<?php echo esc_url( fableboard_url( 'shipping-returns' ) ); ?>">Shipping &amp; returns</a></li>
					<li><a href="<?php echo esc_url( function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'orders' ) : home_url( '/my-account/orders/' ) ); ?>">Track an order</a></li>
					<li><a href="<?php echo esc_url( fableboard_url( 'contact' ) ); ?>">Contact us</a></li>
					<li><a href="<?php echo esc_url( fableboard_url( 'terms' ) ); ?>">Terms</a></li>
					<li><a href="<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : fableboard_url( 'privacy-policy' ) ); ?>">Privacy</a></li>
				</ul>
			</div>
		</div>
		<div class="copyright">© <?php echo esc_html( wp_date( 'Y' ) ); ?> Fableboard. Roll kindly. · We accept cash or card in store and pay on delivery online.</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
