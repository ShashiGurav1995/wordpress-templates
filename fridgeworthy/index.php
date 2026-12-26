<?php
get_header();
$heading = is_search() ? sprintf( /* translators: %s: search */ __( 'Results for “%s”', 'fridgeworthy' ), get_search_query() ) : ( is_archive() ? wp_strip_all_tags( get_the_archive_title() ) : ( is_home() && get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Guides', 'fridgeworthy' ) ) );
?>
<main id="main" class="lce-page page-body">
	<h1><?php echo esc_html( $heading ); ?></h1>
	<?php if ( have_posts() ) : ?><ul class="guides guides--full"><?php while ( have_posts() ) : the_post(); ?><li <?php post_class(); ?>><?php the_post_thumbnail( 'medium_large' ); ?><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a><p><?php echo esc_html( get_the_excerpt() ); ?></p><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></li><?php endwhile; ?></ul><?php the_posts_pagination(); ?>
	<?php else : ?><div class="lce-empty"><p><?php esc_html_e( 'Nothing here yet. Try another search.', 'fridgeworthy' ); ?></p><?php get_search_form(); ?></div><?php endif; ?>
</main>
<?php
get_footer();
