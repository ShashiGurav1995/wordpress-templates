<?php
/**
 * Articles, archives and search results.
 *
 * @package Ladlewise
 */

defined( 'ABSPATH' ) || exit;
get_header();
if ( is_home() && ! is_front_page() ) {
	$cbt_title = single_post_title( '', false );
} elseif ( is_search() ) {
	/* translators: %s: search words. */
	$cbt_title = sprintf( __( 'Results for "%s"', 'ladlewise' ), get_search_query( false ) );
} else {
	$cbt_title = is_archive() ? get_the_archive_title() : get_bloginfo( 'name' );
}
?>
<main id="main" class="cbt-page crb-wrap">
	<header class="cbt-page-head"><h1><?php echo wp_kses_post( $cbt_title ); ?></h1></header>
	<?php if ( have_posts() ) : ?>
		<div class="cbt-posts">
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<article <?php post_class( 'cbt-post' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'medium_large' ); ?></a>
					<?php endif; ?>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p class="crb-small"><?php echo esc_html( get_the_date() ); ?></p>
					<?php the_excerpt(); ?>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing here yet.', 'ladlewise' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</main>
<?php
get_footer();
