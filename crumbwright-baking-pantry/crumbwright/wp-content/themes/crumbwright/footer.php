<?php
/**
 * Site footer.
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="cw-footer">
	<div class="cw-wrap cw-footer__promises">
		<p><?php echo crumbwright_icon( 'scale' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><strong><?php esc_html_e( 'Price per 100 g', 'crumbwright' ); ?></strong> <?php esc_html_e( 'on every ingredient', 'crumbwright' ); ?></span></p>
		<p><?php echo crumbwright_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><strong><?php esc_html_e( 'Traceable origins', 'crumbwright' ); ?></strong> <?php esc_html_e( 'listed on each product', 'crumbwright' ); ?></span></p>
		<p><?php echo crumbwright_icon( 'snow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><strong><?php esc_html_e( 'Heat-safe shipping', 'crumbwright' ); ?></strong> <?php esc_html_e( 'for chocolate all summer', 'crumbwright' ); ?></span></p>
		<p><?php echo crumbwright_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><strong><?php esc_html_e( 'Bake-Happy Promise', 'crumbwright' ); ?></strong> <?php esc_html_e( '30 days, no fuss', 'crumbwright' ); ?></span></p>
	</div>

	<div class="cw-wrap cw-footer__grid">
		<div class="cw-footer__brand">
			<?php crumbwright_brand( false ); ?>
			<p><?php esc_html_e( 'A small pantry of serious baking ingredients, chosen and tested by pastry chefs and sold in sizes that fit a home kitchen.', 'crumbwright' ); ?></p>
		</div>

		<div>
			<h2 class="cw-footer__title"><?php esc_html_e( 'Shop', 'crumbwright' ); ?></h2>
			<ul>
				<?php
				if ( taxonomy_exists( 'product_cat' ) ) {
					$crumbwright_footer_cats = get_terms(
						array(
							'taxonomy'   => 'product_cat',
							'parent'     => 0,
							'hide_empty' => true,
							'number'     => 6,
							'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
						)
					);
					if ( $crumbwright_footer_cats && ! is_wp_error( $crumbwright_footer_cats ) ) {
						foreach ( $crumbwright_footer_cats as $crumbwright_cat ) {
							echo '<li><a href="' . esc_url( get_term_link( $crumbwright_cat ) ) . '">' . esc_html( $crumbwright_cat->name ) . '</a></li>';
						}
					}
				}
				?>
				<li><a href="<?php echo esc_url( crumbwright_shop_url() ); ?>"><?php esc_html_e( 'Shop all', 'crumbwright' ); ?></a></li>
			</ul>
		</div>

		<div>
			<h2 class="cw-footer__title"><?php esc_html_e( 'Help', 'crumbwright' ); ?></h2>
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
				echo '<li><a href="' . esc_url( crumbwright_page_url_by_template( 'page-templates/template-order-status.php' ) ) . '">' . esc_html__( 'Track your order', 'crumbwright' ) . '</a></li>';
				echo '<li><a href="' . esc_url( crumbwright_page_url_by_template( 'page-templates/template-pricing.php' ) ) . '">' . esc_html__( 'Pricing & Pantry Box', 'crumbwright' ) . '</a></li>';
				echo '<li><a href="' . esc_url( crumbwright_page_url_by_template( 'page-templates/template-reviews.php' ) ) . '">' . esc_html__( 'Baker reviews', 'crumbwright' ) . '</a></li>';
				echo '<li><a href="' . esc_url( crumbwright_page_url_by_template( 'page-templates/template-compare.php' ) ) . '">' . esc_html__( 'Compare ingredients', 'crumbwright' ) . '</a></li>';
				echo '</ul>';
			}
			?>
		</div>

		<div>
			<h2 class="cw-footer__title"><?php esc_html_e( 'The baker’s letter', 'crumbwright' ); ?></h2>
			<p><?php esc_html_e( 'One recipe, one ingredient story and first dibs on class seats. Twice a month.', 'crumbwright' ); ?></p>
			<?php get_template_part( 'template-parts/newsletter-form', null, array( 'compact' => true ) ); ?>
		</div>
	</div>

	<div class="cw-wrap cw-footer__bottom">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Weighed and packed by bakers.', 'crumbwright' ); ?></p>
		<?php
		// List only the payment methods that are actually enabled.
		$crumbwright_pay = array();
		if ( function_exists( 'WC' ) && WC()->payment_gateways() ) {
			$crumbwright_short = array(
				'cod'         => __( 'Cash on delivery', 'crumbwright' ),
				'bacs'        => __( 'Bank transfer', 'crumbwright' ),
				'cheque'      => __( 'Check', 'crumbwright' ),
				'ppcp-gateway' => 'PayPal',
				'paypal'      => 'PayPal',
				'stripe'      => __( 'Cards', 'crumbwright' ),
				'woocommerce_payments' => __( 'Cards', 'crumbwright' ),
			);
			foreach ( WC()->payment_gateways()->payment_gateways() as $crumbwright_gw ) {
				if ( 'yes' === $crumbwright_gw->enabled ) {
					$crumbwright_pay[] = isset( $crumbwright_short[ $crumbwright_gw->id ] ) ? $crumbwright_short[ $crumbwright_gw->id ] : wp_strip_all_tags( $crumbwright_gw->get_title() );
				}
			}
			$crumbwright_pay = array_unique( $crumbwright_pay );
		}
		if ( $crumbwright_pay ) :
			?>
			<p class="cw-pay" aria-label="<?php esc_attr_e( 'Payment methods', 'crumbwright' ); ?>"><?php foreach ( $crumbwright_pay as $crumbwright_label ) : ?><span><?php echo esc_html( $crumbwright_label ); ?></span><?php endforeach; ?></p>
		<?php endif; ?>
	</div>
</footer>

<div class="cw-compare-tray" id="cw-compare-tray" hidden>
	<div class="cw-wrap">
		<p class="cw-compare-tray__label"><strong data-cw-tray-count>0</strong> <?php esc_html_e( 'selected to compare', 'crumbwright' ); ?></p>
		<ul class="cw-compare-tray__list" aria-label="<?php esc_attr_e( 'Products selected for comparison', 'crumbwright' ); ?>"></ul>
		<a class="cw-btn cw-btn--small" data-cw-tray-go href="<?php echo esc_url( crumbwright_page_url_by_template( 'page-templates/template-compare.php' ) ); ?>"><?php esc_html_e( 'Compare now', 'crumbwright' ); ?></a>
		<button type="button" class="cw-btn cw-btn--ghost cw-btn--small" data-cw-tray-clear><?php esc_html_e( 'Clear', 'crumbwright' ); ?></button>
	</div>
</div>
<?php wp_footer(); ?>
</body>
</html>
