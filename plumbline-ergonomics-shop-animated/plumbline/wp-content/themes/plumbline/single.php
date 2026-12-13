<?php
/**
 * Single post (setup guide).
 *
 * @package Plumbline
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class(); ?>>
		<header class="container--narrow post-header">
			<?php plumbline_breadcrumbs(); ?>
			<span class="eyebrow"><?php echo esc_html( wp_strip_all_tags( get_the_category_list( ', ' ) ) ); ?></span>
			<h1><?php the_title(); ?></h1>
			<p class="post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_author(); ?></p>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="container"><div class="post-thumb"><?php the_post_thumbnail( 'large' ); ?></div></div>
		<?php endif; ?>
		<div class="container--narrow">
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<aside class="pdp-book" style="margin-top:40px">
				<?php plumbline_the_icon( 'video' ); ?>
				<span><?php esc_html_e( 'Want a second pair of eyes on your setup?', 'plumbline' ); ?> <a href="<?php echo esc_url( plumbline_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a free 20-min fit session', 'plumbline' ); ?></a></span>
			</aside>
			<?php
			the_post_navigation(
				array(
					'prev_text' => '← %title',
					'next_text' => '%title →',
				)
			);
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
