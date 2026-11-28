<?php
/**
 * Home page: hero, values, collections, latest kits, story, reviews, workshop callout, journal, newsletter.
 *
 * Product cards use the four latest WooCommerce products. When the store has no products yet,
 * polished placeholder cards are shown instead.
 *
 * @package Lucent_Workshop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$lucent_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$lucent_art      = array( 'product-art--clay', 'product-art--green', 'product-art--blue', '' );

/**
 * Link to a product category by slug, falling back to the shop.
 */
$lucent_cat_link = static function ( $slug ) use ( $lucent_shop_url ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	if ( $term && ! is_wp_error( $term ) ) {
		$link = get_term_link( $term );
		return is_wp_error( $link ) ? $lucent_shop_url : $link;
	}
	return $lucent_shop_url;
};
?>

<section class="home-hero"><div class="wrap"><div class="hero-grid">
	<div class="hero-copy">
		<span class="eyebrow"><?php esc_html_e( 'Creative kits for slow afternoons', 'lucent-workshop' ); ?></span>
		<h1><?php esc_html_e( 'Make something with your hands again.', 'lucent-workshop' ); ?></h1>
		<p><?php esc_html_e( 'Thoughtfully assembled hobby kits, honest materials and small-group workshops for curious beginners and returning makers.', 'lucent-workshop' ); ?></p>
		<div class="hero-actions">
			<a class="button" href="<?php echo esc_url( $lucent_shop_url ); ?>"><?php esc_html_e( 'Shop all kits', 'lucent-workshop' ); ?></a>
			<a class="button button--light" href="<?php echo esc_url( home_url( '/workshops/' ) ); ?>"><?php esc_html_e( 'Book a workshop', 'lucent-workshop' ); ?></a>
		</div>
		<div class="hero-meta"><span class="mini-star" aria-hidden="true">★★★★★</span><span><?php esc_html_e( 'Loved by makers in every kind of kitchen-table studio', 'lucent-workshop' ); ?></span></div>
	</div>
	<div class="hero-art" aria-hidden="true">
		<span class="sun-disc"></span>
		<span class="kit-box"></span>
		<span class="ceramic-vessel"></span>
		<span class="brushes"></span>
		<span class="studio-shelf"></span>
		<span class="hero-stamp">MADE<br>SLOWLY<br>· 100% ·</span>
	</div>
</div></div></section>

<section class="value-strip"><div class="wrap"><ul class="value-list" style="list-style:none;margin:0;padding:0">
	<li class="value-item"><span class="value-icon" aria-hidden="true">✦</span><?php esc_html_e( 'Everything you need in one box', 'lucent-workshop' ); ?></li>
	<li class="value-item"><span class="value-icon" aria-hidden="true">↺</span><?php esc_html_e( '30-day happy-maker returns', 'lucent-workshop' ); ?></li>
	<li class="value-item"><span class="value-icon" aria-hidden="true">✿</span><?php esc_html_e( 'Plastic-free, recyclable packing', 'lucent-workshop' ); ?></li>
	<li class="value-item"><span class="value-icon" aria-hidden="true">☺</span><?php esc_html_e( 'Real makers on hand to help', 'lucent-workshop' ); ?></li>
</ul></div></section>

<section class="section"><div class="wrap">
	<div class="section-head">
		<div><span class="eyebrow"><?php esc_html_e( 'Find your next craft', 'lucent-workshop' ); ?></span><h2 class="section-title"><?php esc_html_e( 'Shop by collection', 'lucent-workshop' ); ?></h2></div>
		<a class="text-link" href="<?php echo esc_url( $lucent_shop_url ); ?>"><?php esc_html_e( 'Browse every kit', 'lucent-workshop' ); ?></a>
	</div>
	<div class="collection-grid">
		<?php
		$lucent_collections = array(
			'ceramics' => array( __( 'Ceramics', 'lucent-workshop' ), __( 'Air-dry clay and glazes', 'lucent-workshop' ) ),
			'painting' => array( __( 'Art + paint', 'lucent-workshop' ), __( 'Watercolour and gouache', 'lucent-workshop' ) ),
			'botanical' => array( __( 'Botanical', 'lucent-workshop' ), __( 'Pressed flowers and terrariums', 'lucent-workshop' ) ),
			'textiles' => array( __( 'Textiles', 'lucent-workshop' ), __( 'Embroidery and weaving', 'lucent-workshop' ) ),
		);
		foreach ( $lucent_collections as $slug => $c ) :
			?>
			<a class="collection-card" href="<?php echo esc_url( $lucent_cat_link( $slug ) ); ?>">
				<span class="collection-object" aria-hidden="true"></span>
				<span class="collection-name"><h3><?php echo esc_html( $c[0] ); ?></h3><span><?php echo esc_html( $c[1] ); ?></span></span>
			</a>
		<?php endforeach; ?>
	</div>
</div></section>

<section class="section section--warm"><div class="wrap">
	<div class="section-head">
		<div><span class="eyebrow"><?php esc_html_e( 'Fresh from the studio', 'lucent-workshop' ); ?></span><h2 class="section-title"><?php esc_html_e( 'New kits on the table', 'lucent-workshop' ); ?></h2></div>
		<a class="text-link" href="<?php echo esc_url( $lucent_shop_url ); ?>"><?php esc_html_e( 'See what is new', 'lucent-workshop' ); ?></a>
	</div>
	<div class="product-grid">
		<?php
		$lucent_products = function_exists( 'wc_get_products' )
			? wc_get_products( array( 'status' => 'publish', 'limit' => 4, 'orderby' => 'date', 'order' => 'DESC', 'visibility' => 'catalog' ) )
			: array();

		if ( $lucent_products ) :
			foreach ( $lucent_products as $i => $product ) :
				$link  = $product->get_permalink();
				$terms = wc_get_product_category_list( $product->get_id(), ', ' );
				?>
				<article class="product-card">
					<?php if ( $product->get_image_id() ) : ?>
						<a class="product-image" href="<?php echo esc_url( $link ); ?>">
							<?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail' ) ); ?>
							<?php if ( $product->is_on_sale() ) : ?><span class="product-badge"><?php esc_html_e( 'Sale', 'lucent-workshop' ); ?></span><?php endif; ?>
						</a>
					<?php else : ?>
						<a class="product-image product-art <?php echo esc_attr( $lucent_art[ $i % 4 ] ); ?>" href="<?php echo esc_url( $link ); ?>" data-label="<?php echo esc_attr( str_replace( " ", "
", strtoupper( wp_trim_words( $product->get_name(), 2, "" ) ) ) ); ?>" aria-label="<?php echo esc_attr( $product->get_name() ); ?>">
							<?php if ( $product->is_on_sale() ) : ?><span class="product-badge"><?php esc_html_e( 'Sale', 'lucent-workshop' ); ?></span><?php endif; ?>
						</a>
					<?php endif; ?>
					<div class="product-info">
						<h3><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
						<div class="product-subtitle"><?php echo esc_html( wp_strip_all_tags( $terms ) ); ?></div>
						<div class="product-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
					</div>
					<?php if ( $product->is_purchasable() && $product->is_in_stock() && $product->is_type( 'simple' ) ) : ?>
						<a class="card-add add_to_cart_button ajax_add_to_cart" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name */ __( 'Add %s to your bag', 'lucent-workshop' ), $product->get_name() ) ); ?>" rel="nofollow">+</a>
					<?php else : ?>
						<a class="card-add" href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( $product->get_name() ); ?>">→</a>
					<?php endif; ?>
				</article>
				<?php
			endforeach;
		else :
			$lucent_placeholders = array(
				array( 'Hand-built clay planter kit', 'Ceramics · Beginner', '$48', "CLAY\nKIT", 'product-art--clay', 'New' ),
				array( 'Pressed garden frame set', 'Botanical · All levels', '$36', "PRESS\nSET", 'product-art--green', '' ),
				array( 'Coastal watercolour box', 'Art + paint · Beginner', '$42', "PAINT\nBOX", 'product-art--blue', '' ),
				array( 'Linen embroidery sampler', 'Textiles · Intermediate', '$32', "STITCH\nKIT", '', 'Bestseller' ),
			);
			foreach ( $lucent_placeholders as $p ) :
				?>
				<article class="product-card">
					<a class="product-image product-art <?php echo esc_attr( $p[4] ); ?>" href="<?php echo esc_url( $lucent_shop_url ); ?>" data-label="<?php echo esc_attr( $p[3] ); ?>" aria-label="<?php echo esc_attr( $p[0] ); ?>">
						<?php if ( $p[5] ) : ?><span class="product-badge"><?php echo esc_html( $p[5] ); ?></span><?php endif; ?>
					</a>
					<div class="product-info">
						<h3><a href="<?php echo esc_url( $lucent_shop_url ); ?>"><?php echo esc_html( $p[0] ); ?></a></h3>
						<div class="product-subtitle"><?php echo esc_html( $p[1] ); ?></div>
						<div class="product-price"><?php echo esc_html( $p[2] ); ?></div>
					</div>
					<a class="card-add" href="<?php echo esc_url( $lucent_shop_url ); ?>" aria-label="<?php echo esc_attr( $p[0] ); ?>">+</a>
				</article>
				<?php
			endforeach;
		endif;
		?>
	</div>
</div></section>

<section class="split-story">
	<div class="story-image" aria-hidden="true"><div class="hero-art" style="position:absolute;inset:0"><span class="sun-disc"></span><span class="ceramic-vessel"></span><span class="studio-shelf"></span></div></div>
	<div class="story-copy">
		<span class="eyebrow"><?php esc_html_e( 'How we build a kit', 'lucent-workshop' ); ?></span>
		<h2><?php esc_html_e( 'Tested at our own table first.', 'lucent-workshop' ); ?></h2>
		<p><?php esc_html_e( 'Every Lucent kit is made start to finish by our studio team before it reaches you, so the instructions are clear, the quantities are right and the result is something you will want to keep.', 'lucent-workshop' ); ?></p>
		<ul class="story-list">
			<li><?php esc_html_e( 'Materials sourced from small suppliers', 'lucent-workshop' ); ?><span>01</span></li>
			<li><?php esc_html_e( 'Illustrated, step-by-step guides', 'lucent-workshop' ); ?><span>02</span></li>
			<li><?php esc_html_e( 'Video help from the maker who designed it', 'lucent-workshop' ); ?><span>03</span></li>
		</ul>
		<a class="text-link" href="<?php echo esc_url( $lucent_shop_url ); ?>"><?php esc_html_e( 'Meet the kits', 'lucent-workshop' ); ?></a>
	</div>
</section>

<section class="section section--ink"><div class="wrap"><div class="review-layout">
	<div class="review-intro">
		<div><span class="eyebrow"><?php esc_html_e( 'From the maker community', 'lucent-workshop' ); ?></span><div class="review-score">4.9</div><div class="review-stars" aria-label="<?php esc_attr_e( 'Rated 4.9 out of 5', 'lucent-workshop' ); ?>">★★★★★</div></div>
		<p><?php esc_html_e( 'An average from verified reviews of our kits and studio workshops.', 'lucent-workshop' ); ?></p>
	</div>
	<div class="review-grid">
		<blockquote class="review-card" style="margin:0"><span class="review-stars" aria-hidden="true">★★★★★</span><p><?php esc_html_e( '“The clay kit was the calmest Sunday I have had in months. Everything was there.”', 'lucent-workshop' ); ?></p><footer>Maya R. · <span><?php esc_html_e( 'Clay planter kit', 'lucent-workshop' ); ?></span></footer></blockquote>
		<blockquote class="review-card" style="margin:0"><span class="review-stars" aria-hidden="true">★★★★★</span><p><?php esc_html_e( '“Beautiful materials and instructions that actually make sense for a beginner.”', 'lucent-workshop' ); ?></p><footer>Jon T. · <span><?php esc_html_e( 'Watercolour box', 'lucent-workshop' ); ?></span></footer></blockquote>
	</div>
</div></div></section>

<section class="booking"><div class="wrap" style="padding-top:94px"><div class="booking-inner">
	<div class="booking-copy">
		<span class="eyebrow"><?php esc_html_e( 'Studio sessions', 'lucent-workshop' ); ?></span>
		<h2><?php esc_html_e( 'Learn it by making it, together.', 'lucent-workshop' ); ?></h2>
		<p><?php esc_html_e( 'Small-group workshops with all materials included. Come alone or bring a friend, and leave with something you made yourself.', 'lucent-workshop' ); ?></p>
		<a class="button" href="<?php echo esc_url( home_url( '/workshops/' ) ); ?>"><?php esc_html_e( 'See workshop dates', 'lucent-workshop' ); ?></a>
	</div>
	<div class="booking-art" aria-hidden="true"><span class="booking-note">MAX 8 SEATS</span></div>
</div></div></section>

<section class="section" style="padding-top:0"><div class="wrap">
	<div class="section-head">
		<div><span class="eyebrow"><?php esc_html_e( 'The journal', 'lucent-workshop' ); ?></span><h2 class="section-title"><?php esc_html_e( 'Notes from the studio', 'lucent-workshop' ); ?></h2></div>
		<a class="text-link" href="<?php echo esc_url( home_url( '/journal/' ) ); ?>"><?php esc_html_e( 'Read the journal', 'lucent-workshop' ); ?></a>
	</div>
	<div class="journal-grid">
		<?php
		$lucent_posts = get_posts( array( 'numberposts' => 3, 'post_status' => 'publish' ) );
		if ( $lucent_posts ) :
			foreach ( $lucent_posts as $post_item ) :
				?>
				<article class="journal-card">
					<a class="journal-image" href="<?php echo esc_url( get_permalink( $post_item ) ); ?>" style="display:block" aria-hidden="true" tabindex="-1"><?php echo get_the_post_thumbnail( $post_item, 'large' ); ?></a>
					<div class="journal-copy"><span class="eyebrow"><?php echo esc_html( get_the_date( '', $post_item ) ); ?></span><h3><a href="<?php echo esc_url( get_permalink( $post_item ) ); ?>"><?php echo esc_html( get_the_title( $post_item ) ); ?></a></h3></div>
				</article>
				<?php
			endforeach;
		else :
			foreach ( array( __( 'Five clay mistakes worth making on purpose', 'lucent-workshop' ), __( 'A gentle guide to mixing greens', 'lucent-workshop' ), __( 'Why we pack with paper', 'lucent-workshop' ) ) as $title ) :
				?>
				<article class="journal-card"><div class="journal-image"></div><div class="journal-copy"><span class="eyebrow"><?php esc_html_e( 'Coming soon', 'lucent-workshop' ); ?></span><h3><?php echo esc_html( $title ); ?></h3></div></article>
				<?php
			endforeach;
		endif;
		?>
	</div>
</div></section>

<section class="newsletter"><div class="wrap"><div class="newsletter-inner">
	<div><span class="eyebrow"><?php esc_html_e( 'The Lucent letter', 'lucent-workshop' ); ?></span><h2><?php esc_html_e( 'Ideas for your next free afternoon.', 'lucent-workshop' ); ?></h2></div>
	<div>
		<p><?php esc_html_e( 'One short email a month: new kits, workshop dates and a project you can try with what you already have.', 'lucent-workshop' ); ?></p>
		<form class="newsletter-form" action="#" method="post" onsubmit="this.querySelector('button').textContent='Thank you';return false;">
			<label class="screen-reader-text" for="lucent-newsletter-email"><?php esc_html_e( 'Email address', 'lucent-workshop' ); ?></label>
			<input id="lucent-newsletter-email" type="email" required placeholder="<?php esc_attr_e( 'Your email address', 'lucent-workshop' ); ?>">
			<button type="submit"><?php esc_html_e( 'Sign up', 'lucent-workshop' ); ?></button>
		</form>
	</div>
</div></div></section>

<?php
get_footer();
