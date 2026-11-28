<?php get_header(); ?>
<section class="section"><div class="wrap">
	<header class="page-intro"><span class="eyebrow"><?php esc_html_e( 'Search', 'luma-lore' ); ?></span><h1 class="section-title"><?php printf( esc_html__( 'Results for “%s”', 'luma-lore' ), esc_html( get_search_query() ) ); ?></h1>
		<div class="search-inline"><?php get_search_form(); ?></div></header>
	<?php if ( have_posts() ) : ?>
		<div class="post-grid"><?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/post-card' ); endwhile; ?></div>
		<?php the_posts_pagination( array( 'prev_text' => '&larr;', 'next_text' => '&rarr;' ) ); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing matched that search. Try a name like “locket” or “print”, or browse every keepsake.', 'luma-lore' ); ?></p>
		<p><a class="button button--dark" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Shop all gifts →', 'luma-lore' ); ?></a></p>
	<?php endif; ?>
</div></section>
<?php get_footer(); ?>
