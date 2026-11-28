<?php
/**
 * Fallback template: blog ("Field notes"), single posts, archives and search.
 *
 * @package Cairnwild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

if ( is_singular() ) :
	while ( have_posts() ) :
		the_post();
		?>
		<header class="page-hero">
			<div class="wrap">
				<p class="post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_category( ', ' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>
		<div class="wrap page-body">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-content' ); ?>>
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'large' );
				}
				the_content();
				wp_link_pages();
				?>
			</article>
			<?php
			the_post_navigation(
				array(
					'prev_text' => '← %title',
					'next_text' => '%title →',
				)
			);
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
		<?php
	endwhile;
else :
	?>
	<header class="page-hero">
		<div class="wrap">
			<span class="eyebrow"><?php esc_html_e( 'Field notes', 'cairnwild' ); ?></span>
			<h1>
				<?php
				if ( is_search() ) {
					/* translators: %s: search query */
					printf( esc_html__( 'Results for “%s”', 'cairnwild' ), esc_html( get_search_query() ) );
				} elseif ( is_archive() ) {
					echo wp_kses_post( get_the_archive_title() );
				} else {
					esc_html_e( 'Gear guides, kit lists & trail reports', 'cairnwild' );
				}
				?>
			</h1>
			<?php if ( is_search() ) : ?>
				<p><?php esc_html_e( 'Looking for gear? Search the store from the bar above to see products only.', 'cairnwild' ); ?></p>
			<?php endif; ?>
		</div>
	</header>
	<div class="wrap page-body">
		<?php if ( have_posts() ) : ?>
			<div class="posts-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'post-card' ); ?>>
						<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php
							if ( has_post_thumbnail() ) {
								the_post_thumbnail( 'medium_large' );
							} else {
								printf( '<img src="%s" alt="" loading="lazy">', esc_url( cairnwild_img( cairnwild_photo( 'alpine-lake' ), 640, 400 ) ) );
							}
							?>
						</a>
						<div class="post-card__body">
							<p class="post-meta"><?php echo esc_html( get_the_date() ); ?></p>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php
			$cairnwild_pagination = paginate_links(); // Null when there is only one page.
			if ( $cairnwild_pagination ) :
				?>
				<div class="pagination-wrap"><?php echo wp_kses_post( $cairnwild_pagination ); ?></div>
			<?php endif; ?>
		<?php else : ?>
			<div class="empty-state">
				<?php cairnwild_icon( 'compass' ); ?>
				<h2><?php esc_html_e( 'Nothing on this trail yet.', 'cairnwild' ); ?></h2>
				<p class="muted"><?php esc_html_e( 'Try a different search, or head back to the gear.', 'cairnwild' ); ?></p>
				<a class="btn" href="<?php echo esc_url( cairnwild_shop_url() ); ?>"><?php esc_html_e( 'Shop all gear', 'cairnwild' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
	<?php
endif;

get_footer();
