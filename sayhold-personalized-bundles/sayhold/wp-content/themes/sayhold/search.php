<?php
/**
 * Site search (product searches use the shop template).
 *
 * @package Sayhold
 */

get_header();
/* translators: %s: search terms. */
$sh_title = sprintf( __( 'Results for “%s”', 'sayhold' ), get_search_query() );
?>
<main id="main" class="sh-main">
	<?php sayhold_page_head( $sh_title ); ?>
	<div class="sh-wrap sh-section--tight">
		<?php if ( have_posts() ) : ?>
			<ul class="sh-results">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li>
						<p class="sh-eyebrow"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></p>
						<h2 class="sh-h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php the_posts_pagination( array( 'class' => 'sh-pagination' ) ); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing matched. Try a simpler word, such as “wedding” or “walnut”.', 'sayhold' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
