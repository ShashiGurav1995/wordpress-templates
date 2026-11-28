<?php
/**
 * WooCommerce wrapper: product archives (shop, categories, safety-standard/age/free-from landing pages,
 * product search) with a filter sidebar, and single product pages.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_singular( 'product' ) ) :
	?>
	<div class="lh-container lh-single-product">
		<?php lullhaven_breadcrumbs(); ?>
		<?php woocommerce_content(); ?>
	</div>
	<?php
else :
	$lh_term = get_queried_object();
	$lh_term = ( $lh_term instanceof WP_Term ) ? $lh_term : null;
	?>
	<section class="lh-archive-hero<?php echo ( $lh_term && 'product_cat' === $lh_term->taxonomy ) ? ' has-image' : ''; ?>">
		<div class="lh-container lh-archive-hero__inner">
			<div class="lh-archive-hero__text">
				<?php lullhaven_breadcrumbs(); ?>
				<?php if ( $lh_term && 'product_cat' !== $lh_term->taxonomy ) : ?>
					<p class="lh-eyebrow">
						<?php
						$lh_tax = get_taxonomy( $lh_term->taxonomy );
						echo esc_html( $lh_tax ? $lh_tax->labels->singular_name : '' );
						?>
					</p>
				<?php endif; ?>
				<h1 class="lh-archive-hero__title"><?php woocommerce_page_title(); ?></h1>
				<?php
				// Description (WooCommerce prints term / shop page descriptions here).
				do_action( 'woocommerce_archive_description' );
				?>
			</div>
			<?php if ( $lh_term && 'product_cat' === $lh_term->taxonomy ) : ?>
				<img class="lh-archive-hero__img" src="<?php echo esc_url( lullhaven_term_image_url( $lh_term, 'medium_large' ) ); ?>" alt="" width="480" height="480">
			<?php endif; ?>
		</div>
		<?php
		if ( is_shop() && ! is_search() ) :
			$lh_cats = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'parent'     => 0,
					'hide_empty' => true,
					'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
				)
			);
			if ( $lh_cats && ! is_wp_error( $lh_cats ) ) :
				?>
				<div class="lh-container">
					<ul class="lh-pill-row" aria-label="<?php esc_attr_e( 'Categories', 'lullhaven-motion' ); ?>">
						<?php foreach ( $lh_cats as $lh_cat ) : ?>
							<li><a class="lh-pill" href="<?php echo esc_url( get_term_link( $lh_cat ) ); ?>"><img src="<?php echo esc_url( lullhaven_term_image_url( $lh_cat, 'thumbnail' ) ); ?>" alt="" width="28" height="28" loading="lazy"><?php echo esc_html( $lh_cat->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<?php
			endif;
		endif;
		?>
	</section>

	<div class="lh-container lh-shop">
		<aside class="lh-shop__sidebar" id="lh-shop-filters" aria-label="<?php esc_attr_e( 'Product filters', 'lullhaven-motion' ); ?>">
			<div class="lh-shop__sidebar-head">
				<span class="lh-shop__sidebar-title"><?php esc_html_e( 'Filters', 'lullhaven-motion' ); ?></span>
				<button type="button" class="lh-icon-btn" data-lh-filter-close><?php echo lullhaven_icon( 'close' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'lullhaven-motion' ); ?></span></button>
			</div>
			<?php lullhaven_shop_filters(); ?>
		</aside>
		<div class="lh-shop__main">
			<?php
			// Title/description are shown in the hero above.
			add_filter( 'woocommerce_show_page_title', '__return_false' );
			remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
			remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );
			woocommerce_content();
			?>
		</div>
	</div>
	<?php
endif;

get_footer();
