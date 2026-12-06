<?php
/**
 * Blog index, archives and search results.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

if ( is_home() && get_option( 'page_for_posts' ) ) {
	$fb_title = get_the_title( (int) get_option( 'page_for_posts' ) );
	$fb_lede  = __( 'Step-by-step fixes for the faults we see most, written by the people who answer our repair calls.', 'fettlebox' );
} elseif ( is_search() ) {
	/* translators: %s: search query */
	$fb_title = sprintf( __( 'Results for "%s"', 'fettlebox' ), get_search_query() );
	$fb_lede  = '';
} elseif ( is_archive() ) {
	$fb_title = get_the_archive_title();
	$fb_lede  = wp_strip_all_tags( get_the_archive_description() );
} else {
	$fb_title = __( 'Repair guides', 'fettlebox' );
	$fb_lede  = '';
}
?>
<header class="page-head page-head--grid">
	<div class="wrap">
		<?php fettlebox_breadcrumbs(); ?>
		<h1><?php echo esc_html( $fb_title ); ?></h1>
		<?php if ( $fb_lede ) : ?>
			<p class="lede"><?php echo esc_html( $fb_lede ); ?></p>
		<?php endif; ?>
	</div>
</header>

<div class="wrap" style="padding-bottom:72px">
	<?php if ( have_posts() ) : ?>
		<div class="posts">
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
				'prev_text' => __( 'Newer', 'fettlebox' ),
				'next_text' => __( 'Older', 'fettlebox' ),
			)
		);
		?>
	<?php else : ?>
		<div class="fb-empty">
			<h2><?php esc_html_e( 'Nothing here yet', 'fettlebox' ); ?></h2>
			<p><?php esc_html_e( 'Try a different search, or look a part up by your appliance model number.', 'fettlebox' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
