<?php
/**
 * Not found.
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="wm-main">
	<section class="wm-landing-hero wm-landing-hero--center">
		<div class="wm-wrap wm-narrow">
			<div class="wm-404-art" aria-hidden="true"><?php echo weftmark_illustration( 'drape', '#b8452f', 'bandhani', '', '#e0a63a' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<p class="wm-eyebrow"><?php esc_html_e( 'Error 404', 'weftmark' ); ?></p>
			<h1><?php esc_html_e( 'A dropped thread', 'weftmark' ); ?></h1>
			<p class="wm-lede"><?php esc_html_e( 'This page has slipped off the loom. Search the edit, or start again from a region you love.', 'weftmark' ); ?></p>
			<?php get_search_form(); ?>
			<p><a class="wm-btn" href="<?php echo esc_url( weftmark_shop_url() ); ?>"><?php esc_html_e( 'Shop the edit', 'weftmark' ); ?></a></p>
		</div>
	</section>
</main>
<?php
get_footer();
