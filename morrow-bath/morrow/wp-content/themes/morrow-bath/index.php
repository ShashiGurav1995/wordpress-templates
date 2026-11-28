<?php
/**
 * Journal index, category/tag/date archives and the fallback template.
 */
get_header();
if ( is_home() ) {
	$title = get_option( 'page_for_posts' ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : 'Journal';
	$intro = 'Refill notes, routines and the small habits behind a lighter bathroom.';
} elseif ( is_archive() ) {
	$title = wp_strip_all_tags( get_the_archive_title() );
	$intro = wp_strip_all_tags( get_the_archive_description() );
} else {
	$title = 'Journal';
	$intro = '';
}
?>
<section class="woo-page journal-page">
	<div class="wrap">
		<header class="archive-head">
			<span class="eyebrow">Morrow notes</span>
			<h1 class="page-title"><?php echo esc_html( $title ); ?></h1>
			<?php if ( $intro ) : ?>
				<p><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'post-card' ); ?>>
						<a class="post-card-image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
							<?php else : ?>
								<span class="journal-placeholder"></span>
							<?php endif; ?>
						</a>
						<div class="post-card-body">
							<span class="eyebrow"><?php echo esc_html( get_the_date() ); ?></span>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
							<a class="text-link" href="<?php the_permalink(); ?>">Read <span>→</span></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'prev_text' => '← Newer',
					'next_text' => 'Older →',
				)
			);
			?>
		<?php else : ?>
			<p class="empty-note">No journal posts yet. Check back soon.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
