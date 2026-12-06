<?php
/**
 * Journal post.
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="wm-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="wm-page-head">
				<div class="wm-wrap wm-narrow">
					<p class="wm-eyebrow"><?php echo wp_kses_post( get_the_category_list( ' · ' ) ); ?></p>
					<h1><?php the_title(); ?></h1>
					<?php weftmark_posted_on(); ?>
				</div>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="wm-wrap wm-narrow wm-post-hero"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="wm-wrap wm-narrow wm-prose wm-page-body">
				<?php
				the_content();
				wp_link_pages();
				?>
				<aside class="wm-post-cta">
					<p><strong><?php esc_html_e( 'See it in person?', 'weftmark' ); ?></strong> <?php esc_html_e( 'Try up to four pieces at home for five days, free.', 'weftmark' ); ?></p>
					<a class="wm-btn wm-btn--small" href="<?php echo esc_url( weftmark_booking_url( 'home-tryon' ) ); ?>"><?php esc_html_e( 'Book a Home Try-On', 'weftmark' ); ?></a>
				</aside>
				<?php
				the_post_navigation(
					array(
						'prev_text' => '<span>' . esc_html__( 'Previous', 'weftmark' ) . '</span> %title',
						'next_text' => '<span>' . esc_html__( 'Next', 'weftmark' ) . '</span> %title',
					)
				);
				?>
			</div>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</main>
<?php
get_footer();
