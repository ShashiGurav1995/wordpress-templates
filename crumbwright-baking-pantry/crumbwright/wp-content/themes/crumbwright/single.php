<?php
/**
 * Single journal post.
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="cw-main">
	<div class="cw-wrap">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'cw-article' ); ?>>
				<header class="cw-page-head cw-page-head--center">
					<?php crumbwright_posted_on(); ?>
					<h1><?php the_title(); ?></h1>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="cw-article__hero"><?php the_post_thumbnail( 'large' ); ?></figure>
				<?php endif; ?>
				<div class="cw-prose">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
				<aside class="cw-article__cta">
					<p><strong><?php esc_html_e( 'Baking this?', 'crumbwright' ); ?></strong> <?php esc_html_e( 'Every ingredient we mention is in the pantry — or ask a pastry chef for free.', 'crumbwright' ); ?></p>
					<a class="cw-btn cw-btn--small" href="<?php echo esc_url( crumbwright_shop_url() ); ?>"><?php esc_html_e( 'Shop ingredients', 'crumbwright' ); ?></a>
				</aside>
			</article>
			<?php
			the_post_navigation();
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
