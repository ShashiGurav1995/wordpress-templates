<?php
/**
 * Not found.
 *
 * @package Resonest
 */

get_header();
?>
<div class="rn-wrap rn-page rn-404">
	<p class="rn-404__tag" aria-hidden="true"><?php echo resonest_mark( 72 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
	<h1><?php esc_html_e( 'This page has left the nest', 'resonest' ); ?></h1>
	<p><?php esc_html_e( 'The listing may have sold or been taken down, or the link is wrong. Try a search instead.', 'resonest' ); ?></p>
	<?php get_search_form(); ?>
	<?php if ( function_exists( 'resonest_listing' ) ) : ?>
		<p><a class="rn-btn" href="<?php echo esc_url( get_post_type_archive_link( 'rn_listing' ) ); ?>"><?php esc_html_e( 'Browse all instruments', 'resonest' ); ?></a></p>
	<?php endif; ?>
</div>
<?php
get_footer();
