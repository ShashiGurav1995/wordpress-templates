<?php
/**
 * Journal post.
 *
 * @package Boomyard
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="by-wrap by-page">
		<?php boomyard_breadcrumbs(); ?>
		<article <?php post_class( 'by-article' ); ?>>
			<header class="by-article__head">
				<h1><?php the_title(); ?></h1>
				<p class="by-article__meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="by-article__img"><?php the_post_thumbnail( 'by-wide', array( 'alt' => '' ) ); ?></figure>
			<?php endif; ?>
			<div class="by-prose"><?php the_content(); ?></div>
			<?php wp_link_pages(); ?>
			<?php if ( function_exists( 'boomyard_listing' ) ) : ?>
				<aside class="by-article__cta">
					<p><?php esc_html_e( 'Want to inspect equipment before booking?', 'boomyard' ); ?></p>
					<a class="by-btn by-btn--primary" href="<?php echo esc_url( add_query_arg( 'viewing', 1, get_post_type_archive_link( 'by_listing' ) ) ); ?>"><?php esc_html_e( 'Browse machines with yard visits', 'boomyard' ); ?></a>
				</aside>
			<?php endif; ?>
		</article>
		<?php
		the_post_navigation(
			array(
				'prev_text' => '<span class="by-muted">' . esc_html__( 'Previous', 'boomyard' ) . '</span> %title',
				'next_text' => '<span class="by-muted">' . esc_html__( 'Next', 'boomyard' ) . '</span> %title',
			)
		);
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</div>
	<?php
endwhile;
get_footer();
