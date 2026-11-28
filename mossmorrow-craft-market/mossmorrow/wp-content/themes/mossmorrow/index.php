<?php
/**
 * Stories (blog) index, category/tag/date archives.
 */
get_header();
$title = is_home() ? get_the_title( (int) get_option( 'page_for_posts' ) ) : get_the_archive_title();
$intro = is_home() ? 'Studio visits, care guides and ideas for rooms with a story.' : wp_strip_all_tags( get_the_archive_description() );
?>
<header class="page-hero"><div class="wrap"><span class="tag">Stories</span><h1><?php echo esc_html( $title ? $title : 'Stories' ); ?></h1><?php if ( $intro ) : ?><p><?php echo esc_html( $intro ); ?></p><?php endif; ?></div></header>
<div class="wrap section-sm">
	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'parts/card', 'post' );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '← Newer', 'next_text' => 'Older →' ) ); ?>
	<?php else : ?>
		<p class="mm-empty">No stories here yet.</p>
	<?php endif; ?>
</div>
<?php
get_footer();
