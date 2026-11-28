<?php
/**
 * 404.
 *
 * @package Brimloop
 */

get_header();
?>
<div class="container page-wrap error-404">
	<div class="error-404__art"><?php echo brimloop_art( 'spray' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	<div>
		<p class="eyebrow"><?php esc_html_e( 'Nothing here', 'brimloop' ); ?></p>
		<h1><?php esc_html_e( 'This page went down the drain.', 'brimloop' ); ?></h1>
		<p class="lede"><?php esc_html_e( 'We could not find it. Try a search, or head back to the shop.', 'brimloop' ); ?></p>
		<?php get_search_form(); ?>
		<p class="button-row"><a class="button button--accent" href="<?php echo esc_url( brimloop_shop_url() ); ?>"><?php esc_html_e( 'Shop all essentials', 'brimloop' ); ?></a></p>
	</div>
</div>
<?php
get_footer();
