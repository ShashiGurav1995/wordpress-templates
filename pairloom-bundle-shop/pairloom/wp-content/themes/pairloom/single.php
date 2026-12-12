<?php
/**
 * Single post.
 *
 * @package Pairloom
 */

get_header();
?>
<main id="main" class="pl-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'pl-article' ); ?>>
			<header class="pl-pagehead pl-article__head">
				<div class="pl-wrap pl-narrow">
					<?php pairloom_breadcrumbs(); ?>
					<p class="pl-eyebrow"><?php echo wp_kses_post( get_the_category_list( ', ' ) ); ?></p>
					<h1 class="pl-h1"><?php the_title(); ?></h1>
					<p class="pl-meta"><?php pairloom_posted_on(); ?></p>
				</div>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="pl-wrap pl-article__media"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?></div>
			<?php endif; ?>
			<div class="pl-wrap pl-narrow">
				<div class="pl-content entry-content"><?php the_content(); ?></div>
				<aside class="pl-article__cta">
					<h2 class="pl-h3"><?php esc_html_e( 'Make one of your own', 'pairloom' ); ?></h2>
					<p><?php esc_html_e( 'Every Pair comes with a free proof, and you can schedule the digital half for the day itself.', 'pairloom' ); ?></p>
					<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
						<a class="pl-btn pl-btn--primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop Pairs', 'pairloom' ); ?></a>
					<?php endif; ?>
				</aside>
				<?php
				the_post_navigation(
					array(
						'prev_text' => '<span class="pl-eyebrow">' . esc_html__( 'Previous', 'pairloom' ) . '</span>%title',
						'next_text' => '<span class="pl-eyebrow">' . esc_html__( 'Next', 'pairloom' ) . '</span>%title',
					)
				);
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
