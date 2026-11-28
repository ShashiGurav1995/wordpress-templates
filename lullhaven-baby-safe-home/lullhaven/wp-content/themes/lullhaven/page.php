<?php
/**
 * Default page (also used for Cart, Checkout and My account).
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

get_header();

$lh_is_store_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<div class="lh-container <?php echo $lh_is_store_page ? 'lh-store-page' : 'lh-page'; ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="lh-page__header">
				<?php
				if ( ! $lh_is_store_page ) {
					lullhaven_breadcrumbs();
				}
				?>
				<h1 class="lh-page__title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() && ! $lh_is_store_page ) : ?>
					<p class="lh-page__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</header>
			<div class="lh-content entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</div>
<?php
get_footer();
