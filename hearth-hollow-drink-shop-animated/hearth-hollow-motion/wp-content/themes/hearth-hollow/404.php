<?php get_header(); ?>
<section class="section not-found"><div class="wrap">
	<span class="eyebrow"><?php esc_html_e( 'Error 404', 'hearth-hollow' ); ?></span>
	<h1 class="section-title"><?php esc_html_e( 'This cup ran dry.', 'hearth-hollow' ); ?></h1>
	<p><?php esc_html_e( 'The page you were after has moved or never existed. Try a search, or start somewhere cozy.', 'hearth-hollow' ); ?></p>
	<?php hearth_hollow_search_form(); ?>
	<div class="hero-actions"><a class="button button--dark" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Shop the shelf →', 'hearth-hollow' ); ?></a><a class="button button--line" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back home', 'hearth-hollow' ); ?></a></div>
</div></section>
<?php get_footer(); ?>
