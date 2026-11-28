<?php
/**
 * 404.
 *
 * @package Coverlore
 */

get_header();
?>
<div class="container page-wrap error-404">
	<div class="error-404__art"><?php echo coverlore_art( 'clear' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	<div>
		<p class="eyebrow"><?php esc_html_e( 'Nothing here', 'coverlore' ); ?></p>
		<h1><?php esc_html_e( 'This page went down the drain.', 'coverlore' ); ?></h1>
		<p class="lede"><?php esc_html_e( 'We could not find it. Try a search, or head back to the shop.', 'coverlore' ); ?></p>
		<?php get_search_form(); ?>
		<p class="button-row"><a class="button button--accent" href="<?php echo esc_url( coverlore_shop_url() ); ?>"><?php esc_html_e( 'Shop all essentials', 'coverlore' ); ?></a></p>
	</div>
</div>
<?php
get_footer();
