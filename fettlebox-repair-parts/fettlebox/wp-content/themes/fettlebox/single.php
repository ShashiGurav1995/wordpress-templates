<?php
/**
 * Single post (repair guide).
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-head page-head--grid">
		<div class="wrap wrap--narrow">
			<?php fettlebox_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<p class="entry-meta">
				<?php fettlebox_posted_on(); ?>
				<?php $fb_min = max( 1, (int) round( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 ) ); ?>
				<?php /* translators: %d: minutes */ ?>
				<span><?php echo esc_html( sprintf( _n( '%d min read', '%d min read', $fb_min, 'fettlebox' ), $fb_min ) ); ?></span>
			</p>
		</div>
	</header>

	<div class="wrap layout-side" style="padding-bottom:72px">
		<article <?php post_class(); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="single-hero"><?php the_post_thumbnail( 'fettlebox-wide' ); ?></figure>
			<?php endif; ?>
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<?php
			the_post_navigation(
				array(
					'prev_text' => '<span class="muted">' . esc_html__( 'Previous guide', 'fettlebox' ) . '</span><br>%title',
					'next_text' => '<span class="muted">' . esc_html__( 'Next guide', 'fettlebox' ) . '</span><br>%title',
				)
			);
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</article>
		<aside class="stack">
			<?php get_template_part( 'template-parts/model-finder', null, array( 'id' => 'side', 'examples' => false, 'title' => __( 'Find the part', 'fettlebox' ) ) ); ?>
			<?php if ( fettlebox_page_url( 'booking' ) ) : ?>
				<div class="card card--ink">
					<h3><?php esc_html_e( 'Stuck on a step?', 'fettlebox' ); ?></h3>
					<p><?php esc_html_e( 'A technician can talk you through it on video.', 'fettlebox' ); ?></p>
					<a class="btn btn--primary" href="<?php echo esc_url( fettlebox_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a repair call', 'fettlebox' ); ?></a>
				</div>
			<?php endif; ?>
			<?php dynamic_sidebar( 'blog' ); ?>
		</aside>
	</div>
	<?php
endwhile;

get_footer();
