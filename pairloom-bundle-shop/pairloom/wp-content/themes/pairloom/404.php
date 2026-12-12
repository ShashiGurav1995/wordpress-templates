<?php
/**
 * 404.
 *
 * @package Pairloom
 */

get_header();
?>
<main id="main" class="pl-main">
	<section class="pl-section pl-404">
		<div class="pl-wrap pl-narrow pl-center">
			<?php echo pairloom_mark_svg( 'pl-404__mark' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<p class="pl-eyebrow"><?php esc_html_e( 'Error 404', 'pairloom' ); ?></p>
			<h1 class="pl-h1"><?php esc_html_e( 'This page lost its other half.', 'pairloom' ); ?></h1>
			<p class="pl-lede"><?php esc_html_e( 'The link may be old or mistyped. Try a search, or start from the shop.', 'pairloom' ); ?></p>
			<?php get_search_form(); ?>
			<p><a class="pl-btn pl-btn--primary" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the shop', 'pairloom' ); ?></a></p>
		</div>
	</section>
</main>
<?php
get_footer();
