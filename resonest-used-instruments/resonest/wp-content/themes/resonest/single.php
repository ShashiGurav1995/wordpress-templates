<?php
/**
 * Journal post.
 *
 * @package Resonest
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="rn-wrap rn-page">
		<?php resonest_breadcrumbs(); ?>
		<article <?php post_class( 'rn-article' ); ?>>
			<header class="rn-article__head">
				<h1><?php the_title(); ?></h1>
				<p class="rn-article__meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="rn-article__img"><?php the_post_thumbnail( 'rn-wide', array( 'alt' => '' ) ); ?></figure>
			<?php endif; ?>
			<div class="rn-prose"><?php the_content(); ?></div>
			<?php wp_link_pages(); ?>
			<?php if ( function_exists( 'resonest_listing' ) ) : ?>
				<aside class="rn-article__cta">
					<p><?php esc_html_e( 'Looking for an instrument you can try first?', 'resonest' ); ?></p>
					<a class="rn-btn rn-btn--primary" href="<?php echo esc_url( add_query_arg( 'playtest', 1, get_post_type_archive_link( 'rn_listing' ) ) ); ?>"><?php esc_html_e( 'Browse play-test instruments', 'resonest' ); ?></a>
				</aside>
			<?php endif; ?>
		</article>
		<?php
		the_post_navigation(
			array(
				'prev_text' => '<span class="rn-muted">' . esc_html__( 'Previous', 'resonest' ) . '</span> %title',
				'next_text' => '<span class="rn-muted">' . esc_html__( 'Next', 'resonest' ) . '</span> %title',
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
