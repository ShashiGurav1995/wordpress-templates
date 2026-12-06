<?php
/**
 * 404.
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="pf-main">
	<div class="pf-wrap pf-404">
		<div class="pf-404__art" aria-hidden="true"><?php echo panforge_illustration( 'jar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<h1><?php esc_html_e( 'This page didn’t rise.', 'panforge' ); ?></h1>
		<p class="pf-lede"><?php esc_html_e( 'The link may be old or mistyped. Search the shop instead:', 'panforge' ); ?></p>
		<?php get_search_form(); ?>
		<p><a class="pf-btn" href="<?php echo esc_url( panforge_shop_url() ); ?>"><?php esc_html_e( 'Browse all tools', 'panforge' ); ?></a></p>
	</div>
</main>
<?php
get_footer();
