<?php
/**
 * Default page.
 *
 * @package Pairloom
 */

get_header();
$pl_is_wc_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<main id="main" class="pl-main<?php echo $pl_is_wc_page ? ' pl-main--wc' : ''; ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<header class="pl-pagehead<?php echo $pl_is_wc_page ? ' pl-pagehead--slim' : ''; ?>">
			<div class="pl-wrap">
				<?php pairloom_breadcrumbs(); ?>
				<h1 class="pl-h1"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() && ! $pl_is_wc_page ) : ?>
					<p class="pl-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>
		<div class="pl-wrap <?php echo $pl_is_wc_page ? 'pl-wc-page' : 'pl-narrow'; ?>">
			<div class="pl-content entry-content">
				<?php the_content(); ?>
				<?php
				wp_link_pages(
					array(
						'before' => '<nav class="pl-pagination">',
						'after'  => '</nav>',
					)
				);
				?>
			</div>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
