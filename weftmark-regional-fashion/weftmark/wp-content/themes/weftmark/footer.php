<?php
/**
 * Footer: newsletter, link columns, studio details, compare + Try-On trays.
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$weftmark_wc = class_exists( 'WooCommerce' );
?>
<footer class="wm-footer">
	<?php if ( ! is_front_page() ) : ?>
		<section class="wm-footer__letter">
			<div class="wm-wrap wm-twocol">
				<div>
					<p class="wm-eyebrow"><?php esc_html_e( 'The Loom Letter', 'weftmark' ); ?></p>
					<h2><?php esc_html_e( 'New from the looms, once a month', 'weftmark' ); ?></h2>
				</div>
				<?php get_template_part( 'template-parts/newsletter-form', null, array( 'source' => 'footer' ) ); ?>
			</div>
		</section>
	<?php endif; ?>

	<div class="wm-wrap wm-footer__grid">
		<div class="wm-footer__about">
			<?php weftmark_brand(); ?>
			<p><?php esc_html_e( 'A small, curated edit of regional Indian fashion — each piece traced to the region, the collective and the hands that made it.', 'weftmark' ); ?></p>
			<address>
				<?php esc_html_e( '14 Weavers Lane, HAL 2nd Stage, Indiranagar, Bengaluru 560038', 'weftmark' ); ?><br>
				<?php $weftmark_phone = weftmark_mod( 'weftmark_phone' ); ?>
				<?php if ( $weftmark_phone ) : ?>
					<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $weftmark_phone ) ); ?>"><?php echo esc_html( $weftmark_phone ); ?></a><br>
				<?php endif; ?>
				<?php echo esc_html( weftmark_mod( 'weftmark_hours' ) ); ?>
			</address>
		</div>

		<?php if ( $weftmark_wc ) : ?>
			<nav aria-labelledby="wm-foot-shop">
				<h2 id="wm-foot-shop"><?php esc_html_e( 'Shop', 'weftmark' ); ?></h2>
				<ul>
					<li><a href="<?php echo esc_url( weftmark_shop_url() ); ?>"><?php esc_html_e( 'All pieces', 'weftmark' ); ?></a></li>
					<?php
					$weftmark_cats = get_terms(
						array(
							'taxonomy'   => 'product_cat',
							'parent'     => 0,
							'hide_empty' => true,
							'number'     => 8,
							'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
						)
					);
					if ( $weftmark_cats && ! is_wp_error( $weftmark_cats ) ) {
						foreach ( $weftmark_cats as $weftmark_cat ) {
							echo '<li><a href="' . esc_url( get_term_link( $weftmark_cat ) ) . '">' . esc_html( $weftmark_cat->name ) . '</a></li>';
						}
					}
					?>
					<li><a href="<?php echo esc_url( add_query_arg( 'tryon', 1, weftmark_shop_url() ) ); ?>"><?php esc_html_e( 'Try-at-home pieces', 'weftmark' ); ?></a></li>
				</ul>
			</nav>
		<?php endif; ?>

		<?php
		$weftmark_regions = taxonomy_exists( 'wm_region' ) ? get_terms(
			array(
				'taxonomy'   => 'wm_region',
				'hide_empty' => true,
				'number'     => 10,
			)
		) : array();
		?>
		<?php if ( $weftmark_regions && ! is_wp_error( $weftmark_regions ) ) : ?>
			<nav aria-labelledby="wm-foot-regions">
				<h2 id="wm-foot-regions"><?php esc_html_e( 'Regions', 'weftmark' ); ?></h2>
				<ul>
					<?php foreach ( $weftmark_regions as $weftmark_region ) : ?>
						<li><a href="<?php echo esc_url( get_term_link( $weftmark_region ) ); ?>"><?php echo esc_html( $weftmark_region->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<nav aria-labelledby="wm-foot-help">
			<h2 id="wm-foot-help"><?php esc_html_e( 'Help', 'weftmark' ); ?></h2>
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
				echo '<li><a href="' . esc_url( weftmark_page_url_by_template( 'page-templates/template-order-status.php' ) ) . '">' . esc_html__( 'Track your order', 'weftmark' ) . '</a></li>';
				echo '<li><a href="' . esc_url( weftmark_booking_url() ) . '">' . esc_html__( 'Book a fitting', 'weftmark' ) . '</a></li>';
				echo '<li><a href="' . esc_url( weftmark_page_url_by_template( 'page-templates/template-pricing.php' ) ) . '">' . esc_html__( 'Pricing & membership', 'weftmark' ) . '</a></li>';
				echo '<li><a href="' . esc_url( weftmark_page_url_by_template( 'page-templates/template-reviews.php' ) ) . '">' . esc_html__( 'Reviews', 'weftmark' ) . '</a></li>';
				echo '</ul>';
			}
			?>
		</nav>
	</div>

	<div class="wm-footer__base">
		<div class="wm-wrap">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> · <?php esc_html_e( 'Prices in INR, inclusive of GST', 'weftmark' ); ?></p>
			<p class="wm-footer__pay"><?php esc_html_e( 'UPI · Cash on delivery · Bank transfer', 'weftmark' ); ?></p>
		</div>
	</div>
</footer>

<div class="wm-tray wm-tray--compare" id="wm-compare-tray" hidden>
	<div class="wm-wrap wm-tray__row">
		<p class="wm-tray__label"><?php echo weftmark_icon( 'compare' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><strong data-tray-title><?php esc_html_e( 'Comparing', 'weftmark' ); ?></strong></p>
		<ul class="wm-tray__items" data-tray-items aria-label="<?php esc_attr_e( 'Pieces selected for comparison', 'weftmark' ); ?>"></ul>
		<div class="wm-tray__actions">
			<a class="wm-btn wm-btn--small" data-tray-go href="#"><?php esc_html_e( 'Compare now', 'weftmark' ); ?></a>
			<button type="button" class="wm-linkbtn" data-tray-clear><?php esc_html_e( 'Clear', 'weftmark' ); ?></button>
		</div>
	</div>
</div>

<div class="wm-tray wm-tray--tryon" id="wm-tryon-tray" hidden>
	<div class="wm-wrap wm-tray__row">
		<p class="wm-tray__label"><?php echo weftmark_icon( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><strong><?php esc_html_e( 'Home Try-On box', 'weftmark' ); ?></strong> <span data-tray-count></span></p>
		<ul class="wm-tray__items" data-tray-items aria-label="<?php esc_attr_e( 'Pieces in your Try-On box', 'weftmark' ); ?>"></ul>
		<div class="wm-tray__actions">
			<a class="wm-btn wm-btn--small wm-btn--saffron" data-tray-go href="#"><?php esc_html_e( 'Book delivery', 'weftmark' ); ?></a>
			<button type="button" class="wm-linkbtn" data-tray-clear><?php esc_html_e( 'Clear', 'weftmark' ); ?></button>
		</div>
	</div>
</div>
<p class="screen-reader-text" aria-live="polite" id="wm-live"></p>

<?php wp_footer(); ?>
</body>
</html>
