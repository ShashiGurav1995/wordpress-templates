<?php
/**
 * Default page.
 *
 * @package Sayhold
 */

get_header();
$sh_wide = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<main id="main" class="sh-main">
	<?php
	while ( have_posts() ) :
		the_post();
		sayhold_page_head( get_the_title() );
		?>
		<div class="sh-wrap <?php echo $sh_wide ? 'sh-wrap--shop' : 'sh-wrap--prose'; ?> sh-section--tight">
			<article <?php post_class( $sh_wide ? 'sh-woopage' : 'sh-prose' ); ?>>
				<?php the_content(); ?>
			</article>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
