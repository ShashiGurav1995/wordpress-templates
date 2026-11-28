<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	$cats = get_the_category();
	?>
	<article <?php post_class( 'single-story' ); ?>>
		<header class="wrap story-head">
			<a class="eyebrow" href="<?php echo esc_url( $cats ? get_category_link( $cats[0] ) : fableboard_stories_url() ); ?>"><?php echo esc_html( $cats ? $cats[0]->name : 'Story' ); ?></a>
			<h1 class="title"><?php the_title(); ?></h1>
			<p class="story-meta"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( max( 1, (int) round( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 ) ) ); ?> min read</p>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="wrap"><?php the_post_thumbnail( 'large', array( 'class' => 'story-hero' ) ); ?></div>
		<?php endif; ?>
		<div class="wrap"><div class="entry"><?php the_content(); ?></div></div>
		<footer class="wrap story-foot">
			<a class="button" href="<?php echo esc_url( fableboard_stories_url() ); ?>">← All stories</a>
			<a class="button alt" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Shop games</a>
		</footer>
	</article>
	<?php
	$more = get_posts(
		array(
			'numberposts'  => 3,
			'post__not_in' => array( get_the_ID() ),
		)
	);
	if ( $more ) :
		?>
		<section class="section more-stories">
			<div class="wrap">
				<div class="section-head"><div><span class="eyebrow">Keep reading</span><h2>More from the game room.</h2></div></div>
				<div class="post-grid">
					<?php foreach ( $more as $p ) : ?>
						<article class="post-card"><a href="<?php echo esc_url( get_permalink( $p ) ); ?>">
							<?php echo get_the_post_thumbnail( $p, 'medium_large', array( 'class' => 'post-card-img' ) ); ?>
							<div class="post-card-copy"><h2><?php echo esc_html( get_the_title( $p ) ); ?></h2></div>
						</a></article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;
get_footer();
