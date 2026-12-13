<?php
/**
 * Journal index and fallback.
 *
 * @package Spotwren
 */

get_header();
$title = is_home() ? get_the_title( (int) get_option( 'page_for_posts' ) ) : get_the_archive_title();
?>
<header class="page-head page-head--dark page-head--lines">
	<div class="wrap">
		<?php spotwren_breadcrumbs(); ?>
		<h1 data-reveal><?php echo is_home() ? esc_html__( 'Parking guides', 'spotwren' ) : wp_kses_post( $title ); ?></h1>
		<p class="lede" data-reveal><?php esc_html_e( 'Event-day tips, price explainers and how-tos for drivers and hosts.', 'spotwren' ); ?></p>
	</div>
</header>
<section class="section">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<div class="grid grid--3" data-stagger>
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/post-card' );
				endwhile;
				?>
			</div>
			<div class="pagination"><?php echo wp_kses_post( paginate_links() ); ?></div>
		<?php else : ?>
			<p class="muted"><?php esc_html_e( 'Nothing here yet.', 'spotwren' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
