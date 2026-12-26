<?php get_header(); ?>
<section class="hero hero--404"><div class="wrap narrow">
	<span class="eyebrow"><?php esc_html_e( 'Page not found', 'hearth-hollow' ); ?></span>
	<h1><?php esc_html_e( 'This cup is empty.', 'hearth-hollow' ); ?></h1>
	<p><?php esc_html_e( 'The page you were after has moved or never existed. Try a search, or start from the shelf.', 'hearth-hollow' ); ?></p>
	<?php hearth_hollow_search_form( 'hh-search-404' ); ?>
	<div class="hero-actions"><a class="button button--dark" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Browse the shop →', 'hearth-hollow' ); ?></a><a class="button button--line" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'hearth-hollow' ); ?></a></div>
</div></section>
<?php get_footer(); ?>
