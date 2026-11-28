<?php get_header(); ?>
<section class="woo-page notfound-page">
	<div class="wrap">
		<span class="eyebrow">Error 404</span>
		<h1 class="page-title">This shelf is empty.</h1>
		<p>The page you were looking for has moved or never existed. Let’s get you somewhere useful.</p>
		<form class="inline-search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="nf-search">Search products</label>
			<input id="nf-search" type="search" name="s" placeholder="Search products">
			<input type="hidden" name="post_type" value="product">
			<button class="button" type="submit">Search</button>
		</form>
		<p class="notfound-links">
			<a class="text-link" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">Shop all <span>→</span></a>
			<a class="text-link" href="<?php echo esc_url( home_url( '/refill-consultation/' ) ); ?>">Refill help <span>→</span></a>
			<a class="text-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home <span>→</span></a>
		</p>
	</div>
</section>
<?php get_footer(); ?>
