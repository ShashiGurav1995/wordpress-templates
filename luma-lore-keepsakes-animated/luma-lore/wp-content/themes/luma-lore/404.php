<?php get_header(); ?>
<section class="hero not-found"><div class="wrap not-found__inner">
	<span class="eyebrow"><?php esc_html_e( 'Page not found', 'luma-lore' ); ?></span>
	<h1><?php esc_html_e( 'This page wandered off.', 'luma-lore' ); ?></h1>
	<p><?php esc_html_e( 'The link may be old, or the keepsake may have moved. Let’s find you something meaningful.', 'luma-lore' ); ?></p>
	<div class="search-inline"><?php get_product_search_form(); ?></div>
	<div class="hero-actions"><a class="button button--dark" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Shop all gifts →', 'luma-lore' ); ?></a><a class="button button--line" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back home', 'luma-lore' ); ?></a></div>
</div></section>
<?php get_footer(); ?>
