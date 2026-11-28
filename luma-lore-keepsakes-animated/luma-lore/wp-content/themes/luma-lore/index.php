<?php get_header(); ?>
<section class="section"><div class="wrap">
	<header class="page-intro"><span class="eyebrow"><?php esc_html_e( 'Notes from the keepsake table', 'luma-lore' ); ?></span><h1 class="section-title"><?php echo is_home() ? esc_html( get_the_title( get_option( 'page_for_posts' ) ) ?: __( 'Journal', 'luma-lore' ) ) : wp_kses_post( get_the_archive_title() ); ?></h1></header>
	<?php if ( have_posts() ) : ?>
		<div class="post-grid"><?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/post-card' ); endwhile; ?></div>
		<?php the_posts_pagination( array( 'prev_text' => '&larr;', 'next_text' => '&rarr;' ) ); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'New notes are on their way.', 'luma-lore' ); ?></p>
	<?php endif; ?>
</div></section>
<?php get_footer(); ?>
