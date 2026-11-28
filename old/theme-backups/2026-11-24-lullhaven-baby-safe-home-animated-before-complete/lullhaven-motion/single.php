<?php
/**
 * Single journal post.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="lh-container lh-article-wrap<?php echo is_active_sidebar( 'journal' ) ? ' has-sidebar' : ''; ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'lh-article' ); ?>>
			<header class="lh-article__header">
				<?php lullhaven_breadcrumbs(); ?>
				<h1 class="lh-article__title"><?php the_title(); ?></h1>
				<?php lullhaven_post_meta(); ?>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="lh-article__media"><?php the_post_thumbnail( 'lullhaven-hero' ); ?></figure>
			<?php endif; ?>
			<div class="lh-content entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<?php if ( function_exists( 'lhc_booking_page_url' ) ) : ?>
				<aside class="lh-article__cta">
					<?php echo lullhaven_icon( 'cal', 28 ); // phpcs:ignore ?>
					<div>
						<h2><?php esc_html_e( 'Want a second pair of eyes on your nursery?', 'lullhaven-motion' ); ?></h2>
						<p><?php esc_html_e( 'Book a free 20-minute video safety consult with our team.', 'lullhaven-motion' ); ?></p>
					</div>
					<a class="button lh-btn lh-btn--primary" href="<?php echo esc_url( lhc_booking_page_url() ); ?>"><?php esc_html_e( 'Book free consult', 'lullhaven-motion' ); ?></a>
				</aside>
			<?php endif; ?>
			<?php
			the_post_navigation(
				array(
					'prev_text' => '<span>' . esc_html__( 'Previous', 'lullhaven-motion' ) . '</span>%title',
					'next_text' => '<span>' . esc_html__( 'Next', 'lullhaven-motion' ) . '</span>%title',
				)
			);
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</article>
		<?php
	endwhile;
	if ( is_active_sidebar( 'journal' ) ) :
		?>
		<aside class="lh-article__sidebar"><?php dynamic_sidebar( 'journal' ); ?></aside>
	<?php endif; ?>
</div>
<?php
get_footer();
