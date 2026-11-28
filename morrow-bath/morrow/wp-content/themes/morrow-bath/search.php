<?php
/**
 * Site search (product-only searches are handled by WooCommerce via woocommerce.php).
 */
get_header();
?>
<section class="woo-page search-page">
	<div class="wrap">
		<header class="archive-head">
			<span class="eyebrow">Search</span>
			<h1 class="page-title">“<?php echo esc_html( get_search_query() ); ?>”</h1>
			<form class="inline-search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="search-again">Search</label>
				<input id="search-again" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Search products and journal">
				<button class="button" type="submit">Search</button>
			</form>
		</header>
		<?php if ( have_posts() ) : ?>
			<ul class="search-results">
				<?php
				while ( have_posts() ) :
					the_post();
					$type = get_post_type();
					$label = 'product' === $type ? 'Product' : ( 'post' === $type ? 'Journal' : 'Page' );
					?>
					<li>
						<a href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'thumbnail' ); ?>
							<?php else : ?>
								<span class="search-thumb" aria-hidden="true"></span>
							<?php endif; ?>
							<span>
								<span class="eyebrow"><?php echo esc_html( $label ); ?></span>
								<b><?php the_title(); ?></b>
								<?php if ( 'product' === $type && function_exists( 'wc_get_product' ) && ( $p = wc_get_product( get_the_ID() ) ) ) : ?>
									<em><?php echo wp_kses_post( $p->get_price_html() ); ?></em>
								<?php else : ?>
									<small><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 20 ) ); ?></small>
								<?php endif; ?>
							</span>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<div class="empty-note">
				<p>Nothing matched that search. Try a product type like “shampoo”, “refill” or “face oil”.</p>
				<a class="button" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">Browse the shop</a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
