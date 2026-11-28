<?php
get_header();
?>
<section class="hero lost"><div class="wrap hero-in">
	<div>
		<span class="tag">Error 404</span>
		<h1>This shelf is empty.</h1>
		<p>The page you were looking for has moved, sold out or never existed. Try a search, or wander back to the market.</p>
		<form class="search-inline" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"><label class="screen-reader-text" for="s404">Search</label><input id="s404" type="search" name="s" placeholder="Search the market"><input type="hidden" name="post_type" value="product"><button type="submit">Search</button></form>
		<a class="btn" href="<?php echo esc_url( mossmorrow_shop_url() ); ?>">Shop handmade →</a><a class="btn light" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
	</div>
	<div class="art" aria-hidden="true"><i class="rug"></i><i class="vase"></i></div>
</div></section>
<?php
get_footer();
