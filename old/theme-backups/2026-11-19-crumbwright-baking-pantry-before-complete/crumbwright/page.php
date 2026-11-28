<?php
/**
 * Default page (also used by WooCommerce cart, checkout and My Account).
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$crumbwright_wc_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<main id="main" class="cw-main">
	<div class="cw-wrap<?php echo $crumbwright_wc_page ? ' cw-wrap--wc' : ''; ?>">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<header class="cw-page-head">
					<h1><?php the_title(); ?></h1>
				</header>
				<div class="<?php echo $crumbwright_wc_page ? 'cw-wc-content' : 'cw-prose'; ?>">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
			</article>
			<?php
			if ( ! $crumbwright_wc_page && ( comments_open() || get_comments_number() ) ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
