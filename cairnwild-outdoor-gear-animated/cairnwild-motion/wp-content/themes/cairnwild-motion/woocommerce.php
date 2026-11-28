<?php
/**
 * WooCommerce wrapper: shop/category archives with filters, product pages full width.
 *
 * @package Cairnwild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

if ( is_singular( 'product' ) ) :
	?>
	<div class="wrap shop-layout shop-layout--single">
		<?php woocommerce_breadcrumb(); ?>
		<?php woocommerce_content(); ?>
	</div>
	<?php
else :
	$cw_term = ( is_product_category() || is_product_tag() ) ? get_queried_object() : null;
	?>
	<header class="shop-hero">
		<div class="wrap shop-hero__grid">
			<div>
				<?php woocommerce_breadcrumb(); ?>
				<h1><?php woocommerce_page_title(); ?></h1>
				<div class="shop-hero__desc">
					<?php
					if ( $cw_term && term_description( $cw_term ) ) {
						// Show the first paragraph up top; the full copy is rendered below the grid for SEO.
						$cw_desc  = term_description( $cw_term );
						$cw_parts = preg_split( '#</p>#i', $cw_desc, 2 );
						echo wp_kses_post( $cw_parts[0] . '</p>' );
					} elseif ( is_search() ) {
						/* translators: %s search query */
						echo '<p>' . esc_html( sprintf( __( 'Gear matching “%s”', 'cairnwild' ), get_search_query() ) ) . '</p>';
					} else {
						echo '<p>' . esc_html__( 'Every product here has been carried, pitched, slept in or cooked on by our guides. Filter by what matters and compare side by side.', 'cairnwild' ) . '</p>';
					}
					?>
				</div>
				<?php
				// Sub-category chips (marketplace-style quick navigation).
				$cw_parent = $cw_term && 'product_cat' === $cw_term->taxonomy ? $cw_term->term_id : 0;
				$cw_chips  = get_terms(
					array(
						'taxonomy'   => 'product_cat',
						'parent'     => $cw_parent,
						'hide_empty' => true,
						'exclude'    => array( absint( get_option( 'default_product_cat' ) ) ),
					)
				);
				if ( ! is_wp_error( $cw_chips ) && $cw_chips ) :
					?>
					<nav class="subcat-chips" aria-label="<?php esc_attr_e( 'Sub-categories', 'cairnwild' ); ?>">
						<?php foreach ( $cw_chips as $cw_chip ) : ?>
							<a class="chip" href="<?php echo esc_url( get_term_link( $cw_chip ) ); ?>"><?php echo esc_html( $cw_chip->name ); ?> <small><?php echo absint( $cw_chip->count ); ?></small></a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
			</div>
			<?php if ( $cw_term && 'product_cat' === $cw_term->taxonomy ) : ?>
				<img class="shop-hero__img" src="<?php echo esc_url( cairnwild_term_image( $cw_term, 360 ) ); ?>" alt="" width="180" height="180">
			<?php endif; ?>
		</div>
	</header>

	<div class="wrap shop-layout" data-shop-layout>
		<aside class="shop-filters" id="cw-filters" aria-label="<?php esc_attr_e( 'Product filters', 'cairnwild' ); ?>">
			<button class="icon-btn shop-filters__close" type="button" data-filter-toggle style="display:none"><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'cairnwild' ); ?></span><?php cairnwild_icon( 'close' ); ?></button>
			<?php
			if ( is_active_sidebar( 'shop-filters' ) ) {
				dynamic_sidebar( 'shop-filters' );
			} else {
				cairnwild_shop_filters();
			}
			?>
		</aside>
		<div class="shop-main">
			<button class="btn btn--ghost filter-toggle" type="button" data-filter-toggle aria-controls="cw-filters" aria-expanded="false"><?php cairnwild_icon( 'filter' ); ?> <?php esc_html_e( 'Filter & sort', 'cairnwild' ); ?></button>
			<?php woocommerce_content(); ?>

			<?php
			if ( $cw_term && ! empty( $cw_parts[1] ) && trim( wp_strip_all_tags( $cw_parts[1] ) ) ) :
				?>
				<section class="term-seo">
					<?php /* translators: %s category name */ ?>
					<h2><?php echo esc_html( sprintf( __( 'Buying guide: %s', 'cairnwild' ), $cw_term->name ) ); ?></h2>
					<?php echo wp_kses_post( $cw_parts[1] ); ?>
				</section>
			<?php endif; ?>
		</div>
	</div>
	<?php
endif;

get_footer();
