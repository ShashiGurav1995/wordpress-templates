<?php
/**
 * Home page: hero, collections, featured work, makers + next workshop, stories, a customer quote.
 */
get_header();

$corners = array(
	'table-kitchen' => 'Table &<br>kitchen',
	'wall-room'     => 'Wall &<br>room',
	'textile-soft'  => 'Textile &<br>soft',
	'little-gifts'  => 'Little<br>gifts',
);
$next     = function_exists( 'mossmorrow_next_workshop' ) ? mossmorrow_next_workshop() : null;
$review   = function_exists( 'mossmorrow_featured_review' ) ? mossmorrow_featured_review() : null;
$stories  = get_posts( array( 'numberposts' => 2, 'post_status' => 'publish' ) );
$makers   = get_posts( array( 'post_type' => 'mossmorrow_maker', 'numberposts' => 4, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
?>
<section class="hero">
	<div class="wrap hero-in">
		<div>
			<span class="tag">A marketplace for made things</span>
			<h1>Objects with a story, homes with a little more heart.</h1>
			<p>Handmade decor and useful beauty from independent makers working close to home.</p>
			<a class="btn" href="<?php echo esc_url( mossmorrow_shop_url() ); ?>">Shop handmade →</a><a class="btn light" href="#makers">Meet the makers</a>
		</div>
		<div class="art" aria-hidden="true"><i class="rug"></i><i class="vase"></i></div>
	</div>
</section>
<section class="proof"><div class="wrap proof-in"><span>Made by independent makers</span><span>Small runs, thoughtfully packed</span><span>Makers keep 75% of every sale</span><span>30-day friendly returns</span></div></section>

<section class="section">
	<div class="wrap">
		<div class="section-head">
			<div><span class="tag">Make room for lovely things</span><h2>Shop by corner.</h2></div>
			<a class="link" href="<?php echo esc_url( mossmorrow_shop_url() ); ?>">See every collection →</a>
		</div>
		<div class="cats">
			<?php
			foreach ( $corners as $slug => $label ) :
				$term  = get_term_by( 'slug', $slug, 'product_cat' );
				$count = $term ? (int) $term->count : 0;
				?>
				<a class="cat" href="<?php echo esc_url( mossmorrow_cat_url( $slug ) ); ?>"><i class="shape" aria-hidden="true"></i><?php if ( $count ) : ?><span class="cat-count"><?php echo esc_html( $count . ' piece' . ( 1 === $count ? '' : 's' ) ); ?></span><?php endif; ?><h3><?php echo wp_kses( $label, array( 'br' => array() ) ); ?></h3></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section products-bg" id="shop">
	<div class="wrap">
		<div class="section-head">
			<div><span class="tag">Fresh from the studio</span><h2>Made to be noticed.</h2></div>
			<a class="link" href="<?php echo esc_url( mossmorrow_shop_url() ); ?>">Browse all objects →</a>
		</div>
		<div class="home-products">
			<?php
			$items = mossmorrow_home_products( 4 );
			if ( $items ) :
				foreach ( $items as $item ) :
					?>
					<article class="product">
						<a href="<?php echo esc_url( get_permalink( $item->get_id() ) ); ?>">
							<div class="prod-image"><?php if ( $item->is_on_sale() ) { echo '<b class="badge">Makers’ pick</b>'; } echo $item->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
							<div class="info"><h3><?php echo esc_html( $item->get_name() ); ?></h3><p><?php echo esc_html( mossmorrow_product_byline( $item ) ); ?></p><b class="price"><?php echo wp_kses_post( $item->get_price_html() ); ?></b></div>
						</a>
						<?php if ( $item->is_type( 'simple' ) && $item->is_purchasable() && $item->is_in_stock() ) : ?>
							<a class="add add_to_cart_button ajax_add_to_cart" href="<?php echo esc_url( $item->add_to_cart_url() ); ?>" data-product_id="<?php echo (int) $item->get_id(); ?>" data-quantity="1" aria-label="<?php echo esc_attr( 'Add ' . $item->get_name() . ' to your bag' ); ?>" rel="nofollow">+</a>
						<?php else : ?>
							<a class="add" href="<?php echo esc_url( get_permalink( $item->get_id() ) ); ?>" aria-label="<?php echo esc_attr( 'View ' . $item->get_name() ); ?>">→</a>
						<?php endif; ?>
					</article>
					<?php
				endforeach;
			else :
				?>
				<article class="product"><div class="prod-image"><b class="badge">Small batch</b><i class="object"></i></div><div class="info"><h3>Burnt Clay Jug</h3><p>Hand-thrown · By Etta Clay</p><b class="price">$64</b></div></article>
				<article class="product"><div class="prod-image"><i class="object"></i></div><div class="info"><h3>Skyline Wall Hook</h3><p>Oak &amp; brass · By Form Found</p><b class="price">$42</b></div></article>
				<article class="product"><div class="prod-image"><i class="object"></i></div><div class="info"><h3>Sunbeam Taper Set</h3><p>Hand-dipped · By Light Field</p><b class="price">$28</b></div></article>
				<article class="product"><div class="prod-image"><i class="object"></i></div><div class="info"><h3>Meadow Vase</h3><p>Glazed stoneware · By Roan</p><b class="price">$58</b></div></article>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="makers" id="makers">
	<div class="wrap makers-in">
		<div>
			<span class="tag">The people behind the pieces</span>
			<h2>Every object starts with a pair of hands.</h2>
			<p>We get to know the makers we work with—their process, their materials, and the small details that make their work feel unlike anything else.</p>
			<?php if ( $makers ) : ?>
				<ul class="maker-chips">
					<?php foreach ( $makers as $m ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $m ) ); ?>"><?php echo get_the_post_thumbnail( $m, 'thumbnail', array( 'alt' => '' ) ); // phpcs:ignore ?><span><?php echo esc_html( $m->post_title ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<a class="btn" href="<?php echo esc_url( mossmorrow_url( 'workshops' ) ); ?>">Book a workshop →</a><a class="btn light-dark" href="<?php echo esc_url( mossmorrow_url( 'makers' ) ); ?>">All makers</a>
		</div>
		<aside class="book">
			<span class="tag">Make something, too</span>
			<?php if ( $next ) : ?>
				<h3><?php echo esc_html( $next->title ); ?></h3>
				<div><b><?php echo esc_html( mossmorrow_workshop_when( $next ) ); ?></b><span><?php echo esc_html( mossmorrow_money( $next->price ) ); ?></span></div>
				<div><b><?php echo esc_html( mossmorrow_workshop_length( $next ) ); ?> guided workshop</b><span>Materials included</span></div>
				<div><b><?php echo $next->maker_id ? 'With ' . esc_html( get_the_title( $next->maker_id ) ) : 'Meet the maker'; ?></b><span><?php echo esc_html( $next->seats_left . ' seat' . ( 1 === (int) $next->seats_left ? '' : 's' ) . ' left' ); ?></span></div>
				<a class="book-link" href="<?php echo esc_url( add_query_arg( 'session', (int) $next->id, mossmorrow_url( 'workshops' ) ) . '#book' ); ?>">Save a seat →</a>
			<?php else : ?>
				<h3>Saturday Clay Table</h3>
				<div><b>2-hour guided workshop</b><span>$48</span></div>
				<div><b>Materials included</b><span>All levels</span></div>
				<div><b>Meet the maker</b><span>Weekly</span></div>
			<?php endif; ?>
		</aside>
	</div>
</section>

<section class="section" id="stories">
	<div class="wrap">
		<div class="section-head">
			<div><span class="tag">The good stuff</span><h2>Made nearby, shared widely.</h2></div>
			<a class="link" href="<?php echo esc_url( mossmorrow_url( 'stories' ) ); ?>">Read maker stories →</a>
		</div>
		<div class="story-grid">
			<?php if ( $stories ) : ?>
				<?php
				foreach ( $stories as $story ) :
					$cats = get_the_category( $story->ID );
					?>
					<a class="story" href="<?php echo esc_url( get_permalink( $story ) ); ?>">
						<?php echo get_the_post_thumbnail( $story, 'mossmorrow-story', array( 'alt' => '' ) ); // phpcs:ignore ?>
						<div><span class="tag"><?php echo esc_html( $cats ? $cats[0]->name : 'Story' ); ?></span><h3><?php echo esc_html( get_the_title( $story ) ); ?></h3></div>
					</a>
				<?php endforeach; ?>
			<?php else : ?>
				<article class="story"><img src="https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&amp;fit=crop&amp;w=1200&amp;q=80" alt="Handmade ceramics on a table"><div><span class="tag">Studio visit</span><h3>Inside the tiny clay studio making big everyday joy.</h3></div></article>
				<article class="story"><img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&amp;fit=crop&amp;w=900&amp;q=80" alt="Warm handmade interior decor"><div><span class="tag">At home</span><h3>How to bring warmth to the rooms you already love.</h3></div></article>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="quote">
	<span class="tag">Kind words from good homes</span>
	<?php if ( $review ) : ?>
		<blockquote>“<?php echo esc_html( $review->comment_content ); ?>”</blockquote>
		<small>— <?php echo esc_html( strtoupper( $review->comment_author ) ); ?> · ★★★★★ VERIFIED CUSTOMER · <a href="<?php echo esc_url( get_permalink( $review->comment_post_ID ) ); ?>"><?php echo esc_html( strtoupper( get_the_title( $review->comment_post_ID ) ) ); ?></a></small>
		<p><a class="link" href="<?php echo esc_url( mossmorrow_url( 'reviews' ) ); ?>">Read all reviews →</a></p>
	<?php else : ?>
		<blockquote>“Everything feels like it was chosen by someone who really cares how a room feels.”</blockquote>
		<small>— ALEX J. · ★★★★★ VERIFIED CUSTOMER</small>
	<?php endif; ?>
</section>
<?php
get_footer();
