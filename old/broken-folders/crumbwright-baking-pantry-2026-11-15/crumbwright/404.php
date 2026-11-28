<?php
/**
 * 404.
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="cw-main">
	<div class="cw-wrap cw-404">
		<div class="cw-404__art" aria-hidden="true"><?php echo crumbwright_illustration( 'jar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<h1><?php esc_html_e( 'This page didn’t rise.', 'crumbwright' ); ?></h1>
		<p class="cw-lede"><?php esc_html_e( 'The link may be old or mistyped. Search the pantry instead:', 'crumbwright' ); ?></p>
		<?php get_search_form(); ?>
		<p><a class="cw-btn" href="<?php echo esc_url( crumbwright_shop_url() ); ?>"><?php esc_html_e( 'Browse all ingredients', 'crumbwright' ); ?></a></p>
	</div>
</main>
<?php
get_footer();
