<?php
/**
 * Default page.
 *
 * @package Quillbyte
 */

get_header();

$quillbyte_is_wc_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<div class="container page-wrap<?php echo $quillbyte_is_wc_page ? ' page-wrap--wide' : ''; ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		if ( ! $quillbyte_is_wc_page ) {
			quillbyte_breadcrumbs();
		}
		?>
		<article <?php post_class( 'entry' ); ?>>
			<header class="page-header<?php echo $quillbyte_is_wc_page ? ' page-header--compact' : ''; ?>">
				<h1><?php the_title(); ?></h1>
			</header>
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</article>
		<?php
	endwhile;
	?>
</div>
<?php
get_footer();
