<?php
/**
 * 404.
 *
 * @package Benchwren
 */

get_header();
?>
<div class="container page-wrap error-404">
	<div class="error-404__art"><?php echo benchwren_kit_art( 'tools' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	<div>
		<p class="eyebrow"><?php esc_html_e( 'Part missing', 'benchwren' ); ?></p>
		<h1><?php esc_html_e( 'This page fell under the workbench.', 'benchwren' ); ?></h1>
		<p class="lede"><?php esc_html_e( 'We could not find it. Try a search, or head back to the kits.', 'benchwren' ); ?></p>
		<?php get_search_form(); ?>
		<p class="button-row"><a class="button button--accent" href="<?php echo esc_url( benchwren_shop_url() ); ?>"><?php esc_html_e( 'Shop all kits', 'benchwren' ); ?></a></p>
	</div>
</div>
<?php
get_footer();
