<?php
/**
 * Not found.
 *
 * @package Seedlark
 */

get_header();
?>
<div class="sl-container sl-404">
	<?php echo seedlark_illustration( 'default' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<span class="sl-eyebrow"><?php esc_html_e( 'Error 404', 'seedlark' ); ?></span>
	<h1><?php esc_html_e( 'This bed is still fallow.', 'seedlark' ); ?></h1>
	<p class="sl-lead" style="margin:0 auto"><?php esc_html_e( 'The page you’re after didn’t sprout. Try a search, or head back to the shop.', 'seedlark' ); ?></p>
	<?php get_search_form(); ?>
	<a class="sl-btn" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the shop', 'seedlark' ); ?></a>
</div>
<?php
get_footer();
