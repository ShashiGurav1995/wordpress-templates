<?php
/**
 * 404.
 *
 * @package Fretkeep
 */

get_header();
?>
<div class="container page-wrap error-404">
	<div class="error-404__art"><?php echo fretkeep_art( 'pick' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	<div>
		<h1><?php esc_html_e( 'This page fell behind the amp.', 'fretkeep' ); ?></h1>
		<p class="lede"><?php esc_html_e( 'We could not find it. Search for what you need, or head back to the shop.', 'fretkeep' ); ?></p>
		<?php get_search_form(); ?>
		<p class="button-row"><a class="button button--accent" href="<?php echo esc_url( fretkeep_shop_url() ); ?>"><?php esc_html_e( 'Go to the shop', 'fretkeep' ); ?></a></p>
	</div>
</div>
<?php
get_footer();
