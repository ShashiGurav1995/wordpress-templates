<?php
/**
 * Single story.
 */
get_header();
while ( have_posts() ) :
	the_post();
	$cats = get_the_category();
	?>
	<article <?php post_class( 'single-story' ); ?>>
		<header class="page-hero page-hero--story"><div class="wrap narrow">
			<span class="tag"><?php echo esc_html( $cats ? $cats[0]->name : 'Story' ); ?> · <?php echo esc_html( get_the_date( 'j F Y' ) ); ?> · <?php echo esc_html( max( 1, (int) round( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 200 ) ) ); ?> min read</span>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		</div></header>
		<?php if ( has_post_thumbnail() ) : ?><div class="wrap story-cover"><?php the_post_thumbnail( 'full' ); ?></div><?php endif; ?>
		<div class="wrap narrow entry"><?php the_content(); ?></div>
		<footer class="wrap narrow story-foot">
			<a class="btn" href="<?php echo esc_url( mossmorrow_shop_url() ); ?>">Shop handmade →</a>
			<nav class="story-nav"><?php previous_post_link( '<span>%link</span>', '← %title' ); ?><?php next_post_link( '<span>%link</span>', '%title →' ); ?></nav>
		</footer>
		<?php if ( comments_open() || get_comments_number() ) : ?><div class="wrap narrow"><?php comments_template(); ?></div><?php endif; ?>
	</article>
	<?php
endwhile;
get_footer();
