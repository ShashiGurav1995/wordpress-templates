<?php
get_header();
$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
?>
<section class="hero"><div class="wrap hero-grid"><div class="hero-copy"><span class="eyebrow">Everyday care, made circular</span><h1>Good clean.<br>Nothing extra.</h1><p>Beautiful zero-waste bathroom essentials that do their job well, look at home on your shelf, and leave less behind.</p><div class="hero-actions"><a class="button" href="<?php echo esc_url( $shop_url ); ?>">Shop the bathroom</a><a class="text-link" href="#how">How refills work <span>↓</span></a></div><div class="hero-review"><span>A calmer shelf starts with one good swap.</span><a class="text-link" href="#reviews">Real customer reviews <span>↓</span></a></div></div><div class="hero-art" aria-hidden="true"><div class="halo"></div><div class="tile-wall"></div><div class="hero-bottle hero-bottle-a"><span>BODY<br>WASH</span></div><div class="hero-bottle hero-bottle-b"><span>SHAMPOO<br>BAR</span></div><div class="hero-plant"><i></i><i></i><i></i></div><div class="hero-tag">made to refill<br>not to replace</div></div></div></section>

<section class="promise"><div class="wrap"><div><span>♧</span><b>Refill-first formulas</b><small>Made to use again and again.</small></div><div><span>◌</span><b>Free US shipping over $<?php echo esc_html( function_exists( 'morrow_free_shipping_min' ) ? wc_format_decimal( morrow_free_shipping_min(), 0 ) : '50' ); ?></b><small>Plastic-free, recycled paper packing.</small></div><div><span>↻</span><b>Send back your empties</b><small>We refill the glass and recycle pouches.</small></div><div><span>✦</span><b>Clear ingredients</b><small>Product pages explain what’s inside.</small></div></div></section>

<section class="section categories"><div class="wrap"><header class="section-head"><div><span class="eyebrow">A smaller shelf starts here</span><h2>Shop by ritual.</h2></div><a class="text-link" href="<?php echo esc_url( $shop_url ); ?>">Shop all <span>→</span></a></header><div class="category-grid">
<?php
$morrow_cats = array(
	'hair'    => array( 'cat-hair', 'Hair care', 'Bars, refills, and scalp care' ),
	'body'    => array( 'cat-body', 'Body care', 'Daily wash, scrub, and soothe' ),
	'face'    => array( 'cat-face', 'Face care', 'Simple, skin-kind essentials' ),
	'refills' => array( 'cat-refill', 'Refill sets', 'The easy way to begin' ),
);
foreach ( $morrow_cats as $slug => $c ) :
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	$link = $term ? get_term_link( $term ) : home_url( '/product-category/' . $slug . '/' );
	?>
	<a href="<?php echo esc_url( $link ); ?>" class="cat <?php echo esc_attr( $c[0] ); ?>"><div class="cat-object"><i></i></div><h3><?php echo esc_html( $c[1] ); ?></h3><span><?php echo esc_html( $c[2] ); ?><?php echo $term && $term->count ? ' · ' . (int) $term->count . ' products' : ''; ?></span></a>
<?php endforeach; ?>
</div></div></section>

<section class="section products home-products"><div class="wrap"><header class="section-head"><div><span class="eyebrow">A fresh start for your shelf</span><h2>A few good places to start.</h2></div><a class="text-link" href="<?php echo esc_url( $shop_url ); ?>">See everything <span>→</span></a></header><div class="product-grid">
<?php
$products = array();
if ( function_exists( 'wc_get_products' ) ) {
	// Featured first, topped up with best sellers (wc_get_products ignores orderby=popularity).
	$products = wc_get_products( array( 'limit' => 4, 'status' => 'publish', 'featured' => true, 'orderby' => 'rand' ) );
	if ( count( $products ) < 4 ) {
		$products = array_merge(
			$products,
			wc_get_products(
				array(
					'limit'    => 4 - count( $products ),
					'status'   => 'publish',
					'exclude'  => array_map( fn( $p ) => $p->get_id(), $products ),
					'orderby'  => 'meta_value_num',
					'meta_key' => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery
					'order'    => 'DESC',
				)
			)
		);
	}
}
if ( $products ) :
	foreach ( $products as $product ) :
		$sub     = function_exists( 'morrow_product_subtitle' ) ? morrow_product_subtitle( $product->get_id() ) : '';
		$classes = array( 'add', 'button-plain', 'product_type_' . $product->get_type() );
		if ( $product->is_purchasable() && $product->is_in_stock() ) {
			$classes[] = 'add_to_cart_button';
			if ( $product->supports( 'ajax_add_to_cart' ) ) {
				$classes[] = 'ajax_add_to_cart';
			}
		}
		?>
		<article class="product-card"><a class="product-image" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><?php if ( $product->is_on_sale() ) { echo '<span class="badge">Best value</span>'; } ?><?php echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a><div class="product-info"><span><?php echo esc_html( $sub ? $sub : 'Refillable bathroom care' ); ?></span><h3><a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3><b><?php echo wp_kses_post( $product->get_price_html() ); ?></b></div><a class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>" rel="nofollow" aria-label="<?php echo esc_attr( 'Add ' . $product->get_name() . ' to bag' ); ?>"><span aria-hidden="true">+</span></a></article>
		<?php
	endforeach;
else :
	?>
	<article class="product-card"><div class="product-image product-art art-yellow"><span class="badge">Sample</span><i>BODY<br>WASH</i></div><div class="product-info"><span>Warm citrus · 16 oz</span><h3>Everyday Body Wash</h3><b>$18</b></div><a class="add" href="<?php echo esc_url( home_url( '/product-category/body/' ) ); ?>" aria-label="Browse body care">+</a></article><article class="product-card"><div class="product-image product-art art-green"><span class="badge">Sample</span><i>SHAMPOO<br>BAR</i></div><div class="product-info"><span>Oat + cedar · 3.8 oz</span><h3>Quiet Morning Shampoo Bar</h3><b>$14</b></div><a class="add" href="<?php echo esc_url( home_url( '/product-category/hair/' ) ); ?>" aria-label="Browse hair care">+</a></article><article class="product-card"><div class="product-image product-art art-blue"><span class="badge">Sample</span><i>FACE<br>OIL</i></div><div class="product-info"><span>Jojoba + blue tansy · 1 oz</span><h3>Soft Light Face Oil</h3><b>$28</b></div><a class="add" href="<?php echo esc_url( home_url( '/product-category/face/' ) ); ?>" aria-label="Browse face care">+</a></article><article class="product-card"><div class="product-image product-art art-peach"><span class="badge">Sample</span><i>HAND<br>SOAP</i></div><div class="product-info"><span>Fig leaf + salt · 16 oz</span><h3>Countertop Hand Soap</h3><b>$16</b></div><a class="add" href="<?php echo esc_url( home_url( '/product-category/body/' ) ); ?>" aria-label="Browse body care">+</a></article>
<?php endif; ?>
</div></div></section>

<section class="how" id="how"><div class="wrap how-grid"><div class="how-image"><img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc751f?auto=format&fit=crop&w=1000&q=85" alt="Bathroom essentials arranged in a bright bathroom" loading="lazy"><div class="how-sticker">keep the bottle<br>change the refill</div></div><div class="how-copy"><span class="eyebrow">The refill ritual</span><h2>Less packaging.<br>More of what works.</h2><p>Start with a beautiful forever vessel. When it’s empty, top it up with a low-waste refill. We’ll even email you when it’s time.</p><ol><li><b>01</b><div><strong>Choose your forever bottle</strong><span>Durable, designed for your counter—not a cupboard.</span></div></li><li><b>02</b><div><strong>Pick a concentrated refill</strong><span>Less water to ship, less plastic to keep.</span></div></li><li><b>03</b><div><strong>Repeat the good bit</strong><span>Get a refill reminder, send the empty pouch back, carry on.</span></div></li></ol><a class="button" href="<?php echo esc_url( home_url( '/product-category/refills/' ) ); ?>">Explore refills</a></div></div></section>

<section class="section quote" id="reviews"><div class="wrap"><span class="eyebrow">Notes from the bathroom</span><h2 class="review-heading">Reviews from real routines.</h2>
<?php
$reviews = get_comments(
	array(
		'status'    => 'approve',
		'type'      => 'review',
		'number'    => 3,
		'post_type' => 'product',
		'orderby'   => 'comment_date_gmt',
		'order'     => 'DESC',
	)
);
if ( $reviews ) :
	?>
	<div class="review-grid">
	<?php
	foreach ( $reviews as $review ) :
		$rating = max( 0, min( 5, (int) get_comment_meta( $review->comment_ID, 'rating', true ) ) );
		?>
		<article><div class="stars" aria-label="<?php echo esc_attr( $rating ); ?> out of 5 stars"><?php echo esc_html( str_repeat( '★', $rating ) . str_repeat( '☆', 5 - $rating ) ); ?></div><blockquote>“<?php echo esc_html( wp_trim_words( wp_strip_all_tags( $review->comment_content ), 32 ) ); ?>”</blockquote><p><b><?php echo esc_html( $review->comment_author ); ?></b><span>Verified product review · <a href="<?php echo esc_url( get_permalink( $review->comment_post_ID ) ); ?>"><?php echo esc_html( get_the_title( $review->comment_post_ID ) ); ?></a></span></p></article>
	<?php endforeach; ?>
	</div>
<?php else : ?>
	<div class="review-empty"><p>Customer reviews will appear here as soon as shoppers share their experience.</p><a class="text-link" href="<?php echo esc_url( $shop_url ); ?>">Explore the shop <span>→</span></a></div>
<?php endif; ?>
</div></section>

<section class="consult"><div class="wrap consult-inner"><div><span class="eyebrow">Not sure where to begin?</span><h2>We’ll help you make the switch.</h2><p>Book a friendly, no-pressure refill consultation by video or phone. Tell us what you use now; we’ll help you make a lower-waste plan that fits. The 20-minute routine reset is free.</p><a class="button button-orange" href="<?php echo esc_url( home_url( '/refill-consultation/' ) ); ?>">Book a refill consult</a></div><div class="consult-art" aria-hidden="true"><span>your<br>bathroom<br>reset</span></div></div></section>

<?php
$journal_page = (int) get_option( 'page_for_posts' );
$journal_url  = $journal_page ? get_permalink( $journal_page ) : home_url( '/' );
$journal      = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
	)
);
if ( $journal->have_posts() ) :
	?>
	<section class="section journal"><div class="wrap"><header class="section-head"><div><span class="eyebrow">Morrow notes</span><h2>A little lighter living.</h2></div><a class="text-link" href="<?php echo esc_url( $journal_url ); ?>">Read the journal <span>→</span></a></header><div class="journal-grid">
	<?php
	while ( $journal->have_posts() ) :
		$journal->the_post();
		?>
		<article><a href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); else : ?><div class="journal-placeholder" aria-hidden="true"></div><?php endif; ?><div><span class="eyebrow"><?php echo esc_html( get_the_date() ); ?></span><h3><?php the_title(); ?></h3></div></a></article>
	<?php endwhile; ?>
	</div></div></section>
	<?php
endif;
wp_reset_postdata();
?>

<section class="newsletter" id="newsletter"><div class="wrap newsletter-inner"><div><span class="eyebrow">Morrow notes · once a month</span><h2>Choose one good swap.</h2><p class="newsletter-sub">Refill tips, new formulas and 10% off your first order.</p></div>
<?php if ( function_exists( 'morrow_newsletter_form' ) ) : ?>
	<?php echo morrow_newsletter_form( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<?php else : ?>
	<div class="newsletter-links"><a class="button" href="<?php echo esc_url( $shop_url ); ?>">Shop bathroom essentials</a><a class="text-link" href="<?php echo esc_url( $journal_url ); ?>">Read the journal <span>→</span></a></div>
<?php endif; ?>
</div></section>
<?php get_footer(); ?>
