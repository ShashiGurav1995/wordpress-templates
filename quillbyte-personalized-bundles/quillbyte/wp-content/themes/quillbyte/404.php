<?php
/**
 * 404.
 *
 * @package Quillbyte
 */

get_header();
?>
<div class="container page-wrap error-404">
	<div class="error-404__art"><?php echo quillbyte_art( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	<div>
		<h1><?php esc_html_e( 'This page was never printed.', 'quillbyte' ); ?></h1>
		<p class="lede"><?php esc_html_e( 'The link may be old or mistyped. Search for a bundle, or start from the shop.', 'quillbyte' ); ?></p>
		<?php get_search_form(); ?>
		<p class="button-row"><a class="button button--foil" href="<?php echo esc_url( quillbyte_shop_url() ); ?>"><?php esc_html_e( 'Go to the shop', 'quillbyte' ); ?></a></p>
	</div>
</div>
<?php
get_footer();
