<?php
/**
 * Search results (stories, pages, makers). Product searches use the WooCommerce shop template.
 */
get_header();
?>
<header class="page-hero"><div class="wrap"><span class="tag">Search</span><h1><?php echo esc_html( sprintf( 'Results for “%s”', get_search_query() ) ); ?></h1>
	<form class="search-inline" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"><label class="screen-reader-text" for="s2">Search</label><input id="s2" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>"><input type="hidden" name="post_type" value="product"><button type="submit">Search products</button></form>
</div></header>
<div class="wrap section-sm">
	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'parts/card', 'post' );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="mm-empty">Nothing matched that search. Try a simpler word like “vase”, “candle” or “rug”, or <a class="link" href="<?php echo esc_url( mossmorrow_shop_url() ); ?>">browse everything</a>.</p>
	<?php endif; ?>
</div>
<?php
get_footer();
