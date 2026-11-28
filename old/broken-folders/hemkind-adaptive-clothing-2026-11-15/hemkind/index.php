<?php
/**
 * Fallback template: blog index, archives, search and single posts.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<header class="page-head">
	<div class="wrap">
		<?php hemkind_breadcrumbs(); ?>
		<h1 class="page-title">
			<?php
			if ( is_singular() ) {
				single_post_title();
			} elseif ( is_search() ) {
				/* translators: %s: query */
				printf( esc_html__( 'Results for “%s”', 'hemkind' ), esc_html( get_search_query() ) );
			} elseif ( is_home() ) {
				esc_html_e( 'The Hemkind journal', 'hemkind' );
			} else {
				echo wp_kses_post( get_the_archive_title() );
			}
			?>
		</h1>
	</div>
</header>

<div class="wrap">
	<?php if ( have_posts() ) : ?>
		<?php if ( is_singular() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'entry-content entry-single' ); ?>>
					<p class="entry-meta"><?php echo esc_html( get_the_date() ); ?></p>
					<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'large', array( 'class' => 'entry-hero-img' ) );
					}
					the_content();
					wp_link_pages();
					?>
				</article>
				<?php
				if ( comments_open() || get_comments_number() ) {
					echo '<div class="entry-content">';
					comments_template();
					echo '</div>';
				}
			endwhile;
			?>
		<?php else : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'post-card' ); ?>>
						<a class="post-card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php
							if ( has_post_thumbnail() ) {
								the_post_thumbnail( 'medium_large' );
							} else {
								echo hemkind_illustration( 'top', get_the_ID() ); // phpcs:ignore
							}
							?>
						</a>
						<div class="post-card-body">
							<p class="entry-meta"><?php echo esc_html( get_the_date() ); ?></p>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="pagination"><?php the_posts_pagination(); ?></div>
		<?php endif; ?>
	<?php else : ?>
		<div class="hk-empty">
			<h2><?php esc_html_e( 'Nothing found.', 'hemkind' ); ?></h2>
			<p><?php esc_html_e( 'Try a different search, or browse the shop by need.', 'hemkind' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
