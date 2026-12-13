<?php
/**
 * Default page template (also wraps WooCommerce cart, checkout and account pages).
 *
 * @package Plumbline
 */

get_header();

$plumbline_is_wc_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-hero">
		<div class="container">
			<?php plumbline_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</header>
	<div class="<?php echo esc_attr( $plumbline_is_wc_page ? 'container' : 'container--narrow' ); ?> section section--tight">
		<div class="entry-content">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
		<?php
		if ( ! $plumbline_is_wc_page && ( comments_open() || get_comments_number() ) ) {
			comments_template();
		}
		?>
	</div>
	<?php
endwhile;

get_footer();
