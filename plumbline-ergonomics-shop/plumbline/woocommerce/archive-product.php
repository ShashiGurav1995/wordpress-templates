<?php
/**
 * Product archive: shop, categories, body-focus pages, product search.
 *
 * Override of woocommerce/templates/archive-product.php.
 *
 * @package Plumbline
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

do_action( 'woocommerce_before_main_content' );

$plumbline_term = ( is_product_taxonomy() ) ? get_queried_object() : null;
?>
<header class="shop-hero">
	<div class="container">
		<?php woocommerce_breadcrumb(); ?>
		<?php if ( is_search() ) : ?>
			<span class="eyebrow"><?php esc_html_e( 'Search', 'plumbline' ); ?></span>
		<?php elseif ( $plumbline_term && 'body_focus' === $plumbline_term->taxonomy ) : ?>
			<span class="eyebrow"><?php esc_html_e( 'Shop by body focus', 'plumbline' ); ?></span>
		<?php else : ?>
			<span class="eyebrow"><?php esc_html_e( 'Home office ergonomics', 'plumbline' ); ?></span>
		<?php endif; ?>

		<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
			<h1 class="woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
		<?php endif; ?>

		<?php
		/**
		 * Outputs taxonomy / shop page description.
		 */
		do_action( 'woocommerce_archive_description' );
		?>

		<?php if ( is_shop() && ! is_search() ) : ?>
			<div class="focus-chips">
				<?php foreach ( plumbline_default_focus() as $plumbline_slug => $plumbline_focus ) : ?>
					<a class="chip" href="<?php echo esc_url( plumbline_focus_url( $plumbline_slug ) ); ?>"><?php plumbline_the_icon( $plumbline_focus[2], 'icon--sm' ); ?><?php echo esc_html( $plumbline_focus[0] ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</header>

<div class="container shop-layout">
	<aside class="shop-filters" id="shop-filters" aria-label="<?php esc_attr_e( 'Product filters', 'plumbline' ); ?>">
		<div class="filters-head">
			<strong><?php esc_html_e( 'Filters', 'plumbline' ); ?></strong>
			<button type="button" class="icon-btn" data-filters-close><?php plumbline_the_icon( 'close' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'plumbline' ); ?></span></button>
		</div>
		<?php plumbline_shop_filters(); ?>
	</aside>
	<div class="filters-scrim" hidden data-filters-close></div>

	<div class="shop-main">
		<?php if ( woocommerce_product_loop() ) : ?>
			<div class="shop-toolbar">
				<button type="button" class="button button--ghost button--sm filter-open" aria-controls="shop-filters" aria-expanded="false" data-filters-open><?php plumbline_the_icon( 'filter', 'icon--sm' ); ?> <?php esc_html_e( 'Filters', 'plumbline' ); ?></button>
				<?php woocommerce_result_count(); ?>
				<?php woocommerce_catalog_ordering(); ?>
			</div>
			<?php plumbline_active_filters(); ?>
			<?php
			/**
			 * Notices etc.
			 */
			do_action( 'woocommerce_before_shop_loop' );

			woocommerce_product_loop_start();

			if ( wc_get_loop_prop( 'total' ) ) {
				while ( have_posts() ) {
					the_post();
					do_action( 'woocommerce_shop_loop' );
					wc_get_template_part( 'content', 'product' );
				}
			}

			woocommerce_product_loop_end();

			do_action( 'woocommerce_after_shop_loop' );
			?>
		<?php else : ?>
			<div class="shop-toolbar">
				<button type="button" class="button button--ghost button--sm filter-open" aria-controls="shop-filters" aria-expanded="false" data-filters-open><?php plumbline_the_icon( 'filter', 'icon--sm' ); ?> <?php esc_html_e( 'Filters', 'plumbline' ); ?></button>
			</div>
			<?php plumbline_active_filters(); ?>
			<?php do_action( 'woocommerce_no_products_found' ); ?>
		<?php endif; ?>
	</div>
</div>
<?php

do_action( 'woocommerce_after_main_content' );

get_footer( 'shop' );
