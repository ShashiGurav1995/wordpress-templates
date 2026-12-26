<?php
/**
 * Site-wide search (journal, pages). Product searches use the WooCommerce archive via woocommerce.php.
 */
get_header(); ?>
<section class="page-hero"><div class="wrap">
	<span class="eyebrow"><?php esc_html_e( 'Search', 'hearth-hollow' ); ?></span>
	<h1><?php echo esc_html( sprintf( __( 'Results for “%s”', 'hearth-hollow' ), get_search_query() ) ); ?></h1>
	<?php hearth_hollow_search_form( 'hh-search-page' ); ?>
</div></section>
<section class="section"><div class="wrap">
	<?php if ( have_posts() ) : ?>
		<ul class="search-results">
		<?php while ( have_posts() ) : the_post(); ?>
			<li><a href="<?php the_permalink(); ?>"><span class="eyebrow"><?php echo esc_html( 'product' === get_post_type() ? __( 'Shop', 'hearth-hollow' ) : ( 'page' === get_post_type() ? __( 'Page', 'hearth-hollow' ) : __( 'Journal', 'hearth-hollow' ) ) ); ?></span><h2><?php the_title(); ?></h2><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p></a></li>
		<?php endwhile; ?>
		</ul>
		<?php hearth_hollow_pagination(); ?>
	<?php else : ?>
		<p class="hh-empty"><?php esc_html_e( 'Nothing matched. Try a flavour (chocolate, floral), an origin (Colombia, Uji) or a brew method.', 'hearth-hollow' ); ?></p>
	<?php endif; ?>
</div></section>
<?php get_footer(); ?>
