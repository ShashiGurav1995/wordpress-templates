<?php
/**
 * Single journal post.
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="pf-main">
	<div class="pf-wrap">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'pf-article' ); ?>>
				<header class="pf-page-head pf-page-head--center">
					<?php panforge_posted_on(); ?>
					<h1><?php the_title(); ?></h1>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="pf-article__hero"><?php the_post_thumbnail( 'large' ); ?></figure>
				<?php endif; ?>
				<div class="pf-prose">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
				<aside class="pf-article__cta">
					<p><strong><?php esc_html_e( 'Cooking along?', 'panforge' ); ?></strong> <?php esc_html_e( 'Every tool we mention is in the shop — or book a free kit consult and we’ll help you choose.', 'panforge' ); ?></p>
					<a class="pf-btn pf-btn--small" href="<?php echo esc_url( panforge_shop_url() ); ?>"><?php esc_html_e( 'Shop tools', 'panforge' ); ?></a>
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
