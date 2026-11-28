<?php
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'HEARTH_HOLLOW_VERSION', '1.1.0' );

function hearth_hollow_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menus( array( 'primary' => __( 'Primary Menu', 'hearth-hollow' ), 'footer' => __( 'Footer Menu', 'hearth-hollow' ) ) );
}
add_action( 'after_setup_theme', 'hearth_hollow_setup' );

function hearth_hollow_assets() {
	wp_enqueue_style( 'hearth-hollow-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=DM+Sans:wght@400;500;600;700&display=swap', array(), null );
	$ver = function ( $rel ) { $f = get_template_directory() . $rel; return file_exists( $f ) ? HEARTH_HOLLOW_VERSION . '.' . filemtime( $f ) : HEARTH_HOLLOW_VERSION; };
	wp_enqueue_style( 'hearth-hollow', get_template_directory_uri() . '/style.css', array( 'hearth-hollow-fonts' ), $ver( '/style.css' ) );
	wp_enqueue_style( 'hearth-hollow-components', get_template_directory_uri() . '/assets/css/components.css', array( 'hearth-hollow' ), $ver( '/assets/css/components.css' ) );
	wp_enqueue_script( 'hearth-hollow', get_template_directory_uri() . '/assets/js/theme.js', array(), $ver( '/assets/js/theme.js' ), true );
	// Keeps the header cart count in sync after AJAX add-to-cart (WooCommerce no longer loads this everywhere).
	if ( class_exists( 'WooCommerce' ) ) wp_enqueue_script( 'wc-cart-fragments' );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) wp_enqueue_script( 'comment-reply' );
}
add_action( 'wp_enqueue_scripts', 'hearth_hollow_assets' );

function hearth_hollow_cart_count() { return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0; }

function hearth_hollow_cart_fragments( $fragments ) {
	$fragments['.cart-count'] = '<span class="cart-count">' . esc_html( hearth_hollow_cart_count() ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'hearth_hollow_cart_fragments' );

function hearth_hollow_menu_fallback() {
	echo '<ul><li><a href="' . esc_url( home_url( '/shop/' ) ) . '">Shop</a></li><li><a href="' . esc_url( home_url( '/product-category/coffee/' ) ) . '">Coffee</a></li><li><a href="' . esc_url( home_url( '/product-category/tea/' ) ) . '">Tea</a></li><li><a href="' . esc_url( home_url( '/tasting-table/' ) ) . '">Tasting Table</a></li></ul>';
}

/** URL of a page by slug, falling back to home_url('/slug/'). */
function hearth_hollow_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . trim( $slug, '/' ) . '/' );
}

function hearth_hollow_card( $product ) {
	if ( ! $product ) return;
	$badge = get_post_meta( $product->get_id(), '_hearth_badge', true );
	?><article class="product-card"><a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><div class="product-image"><?php if ( $badge ) : ?><span class="badge"><?php echo esc_html( $badge ); ?></span><?php endif; ?><?php echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore ?></div><div class="product-info"><h3><?php echo esc_html( $product->get_name() ); ?></h3><div class="product-meta"><?php echo esc_html( get_post_meta( $product->get_id(), '_hearth_notes', true ) ?: __( 'Small batch, freshly packed', 'hearth-hollow' ) ); ?></div><div class="product-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div></div></a><?php
	if ( $product->is_purchasable() && $product->is_in_stock() ) {
		$ajax = $product->supports( 'ajax_add_to_cart' );
		printf(
			'<a class="quick-add%1$s" href="%2$s" data-product_id="%3$d" data-product_sku="%4$s" data-quantity="1" rel="nofollow" aria-label="%5$s">+</a>',
			$ajax ? ' add_to_cart_button ajax_add_to_cart' : '',
			esc_url( $product->add_to_cart_url() ),
			(int) $product->get_id(),
			esc_attr( $product->get_sku() ),
			esc_attr( sprintf( __( 'Add %s to cart', 'hearth-hollow' ), $product->get_name() ) )
		);
	}
	?></article><?php
}

/** Stock photos used when a journal post has no featured image. */
function hearth_hollow_fallback_image( $i ) {
	$ids = array( '1511081692775-05d0f180a065', '1556881286-fc6915169721', '1515823662972-da6a2e4d3002', '1514228742587-6b1558fcca3d', '1447933601403-0c6688de566e' );
	return 'https://images.unsplash.com/photo-' . $ids[ absint( $i ) % count( $ids ) ] . '?auto=format&fit=crop&w=900&q=80';
}

function hearth_hollow_post_image( $post_id, $i = 0, $size = 'large' ) {
	if ( has_post_thumbnail( $post_id ) ) return get_the_post_thumbnail( $post_id, $size );
	return '<img src="' . esc_url( hearth_hollow_fallback_image( $i ) ) . '" alt="" loading="lazy">';
}

function hearth_hollow_reading_time( $post_id ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

/** Journal card used on the blog index, archives, search and the home page. */
function hearth_hollow_post_card( $i = 0 ) {
	?>
	<article <?php post_class( 'journal-card' ); ?>>
		<a href="<?php the_permalink(); ?>">
			<div class="journal-image"><?php echo hearth_hollow_post_image( get_the_ID(), $i ); // phpcs:ignore ?></div>
			<div class="journal-copy">
				<span class="eyebrow"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?> · <?php echo esc_html( sprintf( __( '%d min read', 'hearth-hollow' ), hearth_hollow_reading_time( get_the_ID() ) ) ); ?></span>
				<h3><?php the_title(); ?></h3>
				<p class="journal-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
			</div>
		</a>
	</article>
	<?php
}

function hearth_hollow_pagination() {
	the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '&larr; ' . __( 'Newer', 'hearth-hollow' ), 'next_text' => __( 'Older', 'hearth-hollow' ) . ' &rarr;' ) );
}

/** Up to $limit approved product reviews with 4+ stars, newest first. */
function hearth_hollow_featured_reviews( $limit = 3 ) {
	if ( ! class_exists( 'WooCommerce' ) ) return array();
	return get_comments( array(
		'type'       => 'review',
		'status'     => 'approve',
		'post_type'  => 'product',
		'number'     => $limit,
		'meta_query' => array( array( 'key' => 'rating', 'value' => 4, 'compare' => '>=', 'type' => 'NUMERIC' ) ), // phpcs:ignore
	) );
}

/** Header product search: searches products, falls back to all content without WooCommerce. */
function hearth_hollow_search_form( $id = 'hh-search' ) {
	?>
	<form role="search" method="get" class="hh-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Search for', 'hearth-hollow' ); ?></label>
		<input id="<?php echo esc_attr( $id ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search coffee, tea, matcha…', 'hearth-hollow' ); ?>" required>
		<?php if ( class_exists( 'WooCommerce' ) ) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
		<button type="submit"><?php esc_html_e( 'Search', 'hearth-hollow' ); ?></button>
	</form>
	<?php
}

/** Product search with no results: suggest a journal search too. */
add_action( 'woocommerce_no_products_found', function () {
	if ( ! is_search() ) return;
	echo '<p class="hh-search-alt">' . wp_kses_post( sprintf( __( 'Nothing on the shelf for &ldquo;%1$s&rdquo;. <a href="%2$s">Search the journal instead</a> or <a href="%3$s">ask us</a>.', 'hearth-hollow' ), esc_html( get_search_query() ), esc_url( add_query_arg( 's', rawurlencode( get_search_query() ), home_url( '/' ) ) ), esc_url( hearth_hollow_page_url( 'contact' ) ) ) ) . '</p>';
}, 20 );

function hearth_hollow_excerpt_more() { return '…'; }
add_filter( 'excerpt_more', 'hearth_hollow_excerpt_more' );
