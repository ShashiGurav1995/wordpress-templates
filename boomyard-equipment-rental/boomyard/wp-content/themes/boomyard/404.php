<?php
/**
 * Not found.
 *
 * @package Boomyard
 */

get_header();
?>
<div class="by-wrap by-page by-404">
	<p class="by-404__tag" aria-hidden="true"><?php echo boomyard_mark( 72 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
	<h1><?php esc_html_e( 'This page has left the nest', 'boomyard' ); ?></h1>
	<p><?php esc_html_e( 'The listing may have sold or been taken down, or the link is wrong. Try a search instead.', 'boomyard' ); ?></p>
	<?php get_search_form(); ?>
	<?php if ( function_exists( 'boomyard_listing' ) ) : ?>
		<p><a class="by-btn" href="<?php echo esc_url( get_post_type_archive_link( 'by_listing' ) ); ?>"><?php esc_html_e( 'Browse all instruments', 'boomyard' ); ?></a></p>
	<?php endif; ?>
</div>
<?php
get_footer();
