<?php
/**
 * Default page (also used by WooCommerce cart, checkout and My Account).
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$panforge_wc_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<main id="main" class="pf-main">
	<div class="pf-wrap<?php echo $panforge_wc_page ? ' pf-wrap--wc' : ''; ?>">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<header class="pf-page-head">
					<h1><?php the_title(); ?></h1>
				</header>
				<div class="<?php echo $panforge_wc_page ? 'pf-wc-content' : 'pf-prose'; ?>">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
			</article>
			<?php
			if ( ! $panforge_wc_page && ( comments_open() || get_comments_number() ) ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
