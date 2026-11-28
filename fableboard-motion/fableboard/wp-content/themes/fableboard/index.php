<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
list( $fb_eyebrow, $fb_title ) = fableboard_archive_heading();
?>
<div class="wrap woo">
	<header class="page-head">
		<span class="eyebrow"><?php echo esc_html( $fb_eyebrow ); ?></span>
		<h1 class="title"><?php echo esc_html( wp_strip_all_tags( $fb_title ) ); ?></h1>
		<?php if ( is_search() ) : ?>
			<?php echo fableboard_search_form( 'results-search-input' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php elseif ( is_home() ) : ?>
			<p class="lede">Game night guides, maker spotlights and the occasional rules rant from the people behind the counter.</p>
		<?php endif; ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				$cats = get_the_category();
				?>
				<article <?php post_class( 'post-card' ); ?>>
					<a href="<?php the_permalink(); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'medium_large', array( 'class' => 'post-card-img' ) ); ?>
						<?php endif; ?>
						<div class="post-card-copy">
							<span class="eyebrow"><?php echo esc_html( 'post' === get_post_type() ? ( $cats ? $cats[0]->name : 'Story' ) : get_post_type_object( get_post_type() )->labels->singular_name ); ?></span>
							<h2><?php the_title(); ?></h2>
							<?php the_excerpt(); ?>
							<span class="text-link">Read more →</span>
						</div>
					</a>
				</article>
			<?php endwhile; ?>
		</div>
		<div class="pagination"><?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?></div>
	<?php else : ?>
		<div class="empty-state">
			<p><?php echo is_search() ? 'Nothing matched that search. Try a game name, a player count or a theme.' : 'No stories yet. Check back soon!'; ?></p>
			<a class="button" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Browse all games</a>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
