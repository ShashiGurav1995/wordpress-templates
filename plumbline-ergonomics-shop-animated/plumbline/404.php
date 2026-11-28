<?php
/**
 * 404.
 *
 * @package Plumbline
 */

get_header();
?>
<section class="container not-found">
	<div class="illustration-frame illustration-frame--brass"><?php echo plumbline_illustration( 'chair' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	<span class="eyebrow"><?php esc_html_e( 'Error 404', 'plumbline' ); ?></span>
	<h1><?php esc_html_e( 'This page is out of alignment.', 'plumbline' ); ?></h1>
	<p class="lede" style="margin-inline:auto"><?php esc_html_e( 'The link may be old or mistyped. Search the shop, or start from one of these.', 'plumbline' ); ?></p>
	<div class="container--narrow" style="margin-top:28px"><?php get_search_form(); ?></div>
	<p style="margin-top:28px;display:flex;flex-wrap:wrap;gap:10px;justify-content:center">
		<a class="button" href="<?php echo esc_url( plumbline_shop_url() ); ?>"><?php esc_html_e( 'Shop all', 'plumbline' ); ?></a>
		<a class="button button--ghost" href="<?php echo esc_url( plumbline_page_url( 'compare' ) ); ?>"><?php esc_html_e( 'Compare products', 'plumbline' ); ?></a>
		<a class="button button--ghost" href="<?php echo esc_url( plumbline_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a fit session', 'plumbline' ); ?></a>
	</p>
</section>
<?php
get_footer();
