<?php
/**
 * Site footer.
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="pf-footer">
	<div class="pf-wrap pf-footer__promises">
		<p><?php echo panforge_icon( 'knife' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><strong><?php esc_html_e( 'Free sharpening for life', 'panforge' ); ?></strong> <?php esc_html_e( 'on every knife we sell', 'panforge' ); ?></span></p>
		<p><?php echo panforge_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><strong><?php esc_html_e( 'Named makers', 'panforge' ); ?></strong> <?php esc_html_e( 'and where it was made', 'panforge' ); ?></span></p>
		<p><?php echo panforge_icon( 'scale' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><strong><?php esc_html_e( 'Real specs', 'panforge' ); ?></strong> <?php esc_html_e( 'steel, weight & care on every tool', 'panforge' ); ?></span></p>
		<p><?php echo panforge_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><strong><?php esc_html_e( 'Forged-for-Life Promise', 'panforge' ); ?></strong> <?php esc_html_e( '60-day returns, even used', 'panforge' ); ?></span></p>
	</div>

	<div class="pf-wrap pf-footer__grid">
		<div class="pf-footer__brand">
			<?php panforge_brand( false ); ?>
			<p><?php esc_html_e( 'A small shop of serious kitchen tools from named makers, tested in a working kitchen, and sharpened by us for as long as you own them.', 'panforge' ); ?></p>
		</div>

		<div>
			<h2 class="pf-footer__title"><?php esc_html_e( 'Shop', 'panforge' ); ?></h2>
			<ul>
				<?php
				if ( taxonomy_exists( 'product_cat' ) ) {
					$panforge_footer_cats = get_terms(
						array(
							'taxonomy'   => 'product_cat',
							'parent'     => 0,
							'hide_empty' => true,
							'number'     => 6,
							'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
						)
					);
					if ( $panforge_footer_cats && ! is_wp_error( $panforge_footer_cats ) ) {
						foreach ( $panforge_footer_cats as $panforge_cat ) {
							echo '<li><a href="' . esc_url( get_term_link( $panforge_cat ) ) . '">' . esc_html( $panforge_cat->name ) . '</a></li>';
						}
					}
				}
				?>
				<li><a href="<?php echo esc_url( panforge_shop_url() ); ?>"><?php esc_html_e( 'Shop all', 'panforge' ); ?></a></li>
			</ul>
		</div>

		<div>
			<h2 class="pf-footer__title"><?php esc_html_e( 'Help', 'panforge' ); ?></h2>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
					)
				);
			} else {
				echo '<ul>';
				echo '<li><a href="' . esc_url( panforge_page_url_by_template( 'page-templates/template-order-status.php' ) ) . '">' . esc_html__( 'Track your order', 'panforge' ) . '</a></li>';
				echo '<li><a href="' . esc_url( panforge_page_url_by_template( 'page-templates/template-pricing.php' ) ) . '">' . esc_html__( 'Pricing & Keep Sharp', 'panforge' ) . '</a></li>';
				echo '<li><a href="' . esc_url( panforge_page_url_by_template( 'page-templates/template-reviews.php' ) ) . '">' . esc_html__( 'Cook reviews', 'panforge' ) . '</a></li>';
				echo '<li><a href="' . esc_url( panforge_page_url_by_template( 'page-templates/template-compare.php' ) ) . '">' . esc_html__( 'Compare tools', 'panforge' ) . '</a></li>';
				echo '</ul>';
			}
			?>
		</div>

		<div>
			<h2 class="pf-footer__title"><?php esc_html_e( 'The Sharp Letter', 'panforge' ); ?></h2>
			<p><?php esc_html_e( 'One technique, one maker story and first dibs on class seats. Twice a month.', 'panforge' ); ?></p>
			<?php get_template_part( 'template-parts/newsletter-form', null, array( 'compact' => true ) ); ?>
		</div>
	</div>

	<div class="pf-wrap pf-footer__bottom">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Edge-checked and packed by cooks.', 'panforge' ); ?></p>
		<?php
		// List only the payment methods that are actually enabled.
		$panforge_pay = array();
		if ( function_exists( 'WC' ) && WC()->payment_gateways() ) {
			$panforge_short = array(
				'cod'         => __( 'Cash on delivery', 'panforge' ),
				'bacs'        => __( 'Bank transfer', 'panforge' ),
				'cheque'      => __( 'Check', 'panforge' ),
				'ppcp-gateway' => 'PayPal',
				'paypal'      => 'PayPal',
				'stripe'      => __( 'Cards', 'panforge' ),
				'woocommerce_payments' => __( 'Cards', 'panforge' ),
			);
			foreach ( WC()->payment_gateways()->payment_gateways() as $panforge_gw ) {
				if ( 'yes' === $panforge_gw->enabled ) {
					$panforge_pay[] = isset( $panforge_short[ $panforge_gw->id ] ) ? $panforge_short[ $panforge_gw->id ] : wp_strip_all_tags( $panforge_gw->get_title() );
				}
			}
			$panforge_pay = array_unique( $panforge_pay );
		}
		if ( $panforge_pay ) :
			?>
			<p class="pf-pay" aria-label="<?php esc_attr_e( 'Payment methods', 'panforge' ); ?>"><?php foreach ( $panforge_pay as $panforge_label ) : ?><span><?php echo esc_html( $panforge_label ); ?></span><?php endforeach; ?></p>
		<?php endif; ?>
	</div>
</footer>

<div class="pf-compare-tray" id="pf-compare-tray" hidden>
	<div class="pf-wrap">
		<p class="pf-compare-tray__label"><strong data-pf-tray-count>0</strong> <?php esc_html_e( 'selected to compare', 'panforge' ); ?></p>
		<ul class="pf-compare-tray__list" aria-label="<?php esc_attr_e( 'Products selected for comparison', 'panforge' ); ?>"></ul>
		<a class="pf-btn pf-btn--small" data-pf-tray-go href="<?php echo esc_url( panforge_page_url_by_template( 'page-templates/template-compare.php' ) ); ?>"><?php esc_html_e( 'Compare now', 'panforge' ); ?></a>
		<button type="button" class="pf-btn pf-btn--ghost pf-btn--small" data-pf-tray-clear><?php esc_html_e( 'Clear', 'panforge' ); ?></button>
	</div>
</div>
<?php wp_footer(); ?>
</body>
</html>
