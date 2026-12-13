<?php
/**
 * Default page template (also wraps WooCommerce cart, checkout and account pages).
 *
 * @package Seedlark
 */

get_header();
$seedlark_is_wc_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
while ( have_posts() ) :
	the_post();
	?>
	<section class="sl-page-hero">
		<div class="sl-container">
			<?php the_title( '<h1>', '</h1>' ); ?>
			<?php if ( has_excerpt() && ! $seedlark_is_wc_page ) : ?>
				<p class="sl-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<div class="sl-container sl-content-wide">
		<div class="entry-content<?php echo $seedlark_is_wc_page ? '' : ' sl-content'; ?>">
			<?php the_content(); ?>
			<?php wp_link_pages(); ?>
		</div>
	</div>
	<?php
endwhile;
get_footer();
