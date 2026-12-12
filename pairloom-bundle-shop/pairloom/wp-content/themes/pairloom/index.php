<?php
/**
 * Blog, archives and search results.
 *
 * @package Pairloom
 */

get_header();
?>
<main id="main" class="pl-main">
	<header class="pl-pagehead">
		<div class="pl-wrap">
			<?php pairloom_breadcrumbs(); ?>
			<?php if ( is_home() && ! is_front_page() ) : ?>
				<p class="pl-eyebrow"><?php esc_html_e( 'Journal', 'pairloom' ); ?></p>
				<h1 class="pl-h1"><?php echo esc_html( get_the_title( get_option( 'page_for_posts' ) ) ); ?></h1>
				<?php
				$pl_intro = get_post_field( 'post_excerpt', get_option( 'page_for_posts' ) );
				if ( $pl_intro ) {
					echo '<p class="pl-lede">' . esc_html( $pl_intro ) . '</p>';
				}
				?>
			<?php elseif ( is_search() ) : ?>
				<h1 class="pl-h1">
					<?php
					/* translators: %s: search term */
					printf( esc_html__( 'Results for "%s"', 'pairloom' ), esc_html( get_search_query() ) );
					?>
				</h1>
			<?php else : ?>
				<?php the_archive_title( '<h1 class="pl-h1">', '</h1>' ); ?>
				<?php the_archive_description( '<div class="pl-lede">', '</div>' ); ?>
			<?php endif; ?>
		</div>
	</header>
	<div class="pl-wrap pl-section--tight">
		<?php if ( have_posts() ) : ?>
			<div class="pl-posts">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/post-card' );
				}
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'class'     => 'pl-pagination',
					'prev_text' => __( 'Newer', 'pairloom' ),
					'next_text' => __( 'Older', 'pairloom' ),
				)
			);
			?>
		<?php else : ?>
			<div class="pl-empty">
				<h2 class="pl-h3"><?php esc_html_e( 'Nothing here yet', 'pairloom' ); ?></h2>
				<p><?php esc_html_e( 'Try another search, or browse the shop.', 'pairloom' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
