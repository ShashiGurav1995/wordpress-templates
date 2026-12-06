<?php
/**
 * Default page template (also cart, checkout and account).
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$weftmark_store_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<main id="main" class="wm-main<?php echo $weftmark_store_page ? ' wm-store-page' : ''; ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="wm-page-head">
				<div class="wm-wrap<?php echo $weftmark_store_page ? '' : ' wm-narrow'; ?>">
					<h1><?php the_title(); ?></h1>
					<?php if ( ! $weftmark_store_page && has_excerpt() ) : ?>
						<p class="wm-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
			</header>
			<div class="wm-wrap<?php echo $weftmark_store_page ? '' : ' wm-narrow wm-prose'; ?> wm-page-body">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</article>
		<?php
		if ( ! $weftmark_store_page && ( comments_open() || get_comments_number() ) ) {
			comments_template();
		}
	endwhile;
	?>
</main>
<?php
get_footer();
