<?php
if ( ! defined( 'ABSPATH' ) ) exit;
function hearth_hollow_setup() { add_theme_support( 'title-tag' ); add_theme_support( 'post-thumbnails' ); add_theme_support( 'automatic-feed-links' ); add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) ); add_theme_support( 'woocommerce' ); add_theme_support( 'wc-product-gallery-zoom' ); add_theme_support( 'wc-product-gallery-lightbox' ); add_theme_support( 'wc-product-gallery-slider' ); register_nav_menus( array( 'primary' => __( 'Primary Menu', 'hearth-hollow' ), 'footer' => __( 'Footer Menu', 'hearth-hollow' ) ) ); }
add_action( 'after_setup_theme', 'hearth_hollow_setup' );
/* Always load the parent stylesheet by its own URL (get_stylesheet_uri() would point at a child theme's CSS). */
function hearth_hollow_assets() { $theme = wp_get_theme( get_template() ); wp_enqueue_style( 'hearth-hollow-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=DM+Sans:wght@400;500;600;700&display=swap', array(), null ); wp_enqueue_style( 'hearth-hollow', get_template_directory_uri() . '/style.css', array( 'hearth-hollow-fonts' ), $theme->get( 'Version' ) ); wp_enqueue_script( 'hearth-hollow', get_template_directory_uri() . '/assets/js/theme.js', array(), $theme->get( 'Version' ), true ); }
add_action( 'wp_enqueue_scripts', 'hearth_hollow_assets' );
function hearth_hollow_cart_count() { return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0; }
function hearth_hollow_cart_fragments( $fragments ) { $fragments['.cart-count'] = '<span class="cart-count">' . esc_html( hearth_hollow_cart_count() ) . '</span>'; return $fragments; }
add_filter( 'woocommerce_add_to_cart_fragments', 'hearth_hollow_cart_fragments' );
function hearth_hollow_menu_fallback() { echo '<ul><li><a href="' . esc_url( home_url( '/shop/' ) ) . '">Shop</a></li><li><a href="' . esc_url( home_url( '/product-category/coffee/' ) ) . '">Coffee</a></li><li><a href="' . esc_url( home_url( '/product-category/tea/' ) ) . '">Tea</a></li><li><a href="' . esc_url( home_url( '/tasting-table/' ) ) . '">Tasting Table</a></li></ul>'; }
function hearth_hollow_legal_fallback() { echo '<ul><li><a href="' . esc_url( home_url( '/privacy-policy/' ) ) . '">Privacy</a></li><li><a href="' . esc_url( home_url( '/terms/' ) ) . '">Terms</a></li><li><a href="' . esc_url( home_url( '/accessibility/' ) ) . '">Accessibility</a></li></ul>'; }

/** Product card used on the front page. Quick-add uses WooCommerce's AJAX add-to-cart for simple products. */
function hearth_hollow_card( $product ) {
	if ( ! $product ) return;
	$badge = get_post_meta( $product->get_id(), '_hearth_badge', true );
	$ajax  = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
	?><article class="product-card"><a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><div class="product-image"><?php if ( $badge ) : ?><span class="badge"><?php echo esc_html( $badge ); ?></span><?php endif; ?><?php echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore ?></div><div class="product-info"><h3><?php echo esc_html( $product->get_name() ); ?></h3><div class="product-meta"><?php echo esc_html( get_post_meta( $product->get_id(), '_hearth_notes', true ) ?: __( 'Small batch, freshly packed', 'hearth-hollow' ) ); ?></div><div class="product-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div></div></a><a class="quick-add<?php echo $ajax ? ' add_to_cart_button ajax_add_to_cart' : ''; ?>" href="<?php echo esc_url( $ajax ? $product->add_to_cart_url() : get_permalink( $product->get_id() ) ); ?>" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" data-quantity="1" rel="nofollow" aria-label="<?php echo esc_attr( sprintf( __( 'Add %s to cart', 'hearth-hollow' ), $product->get_name() ) ); ?>">+</a></article><?php
}

/** Latest approved product reviews (rating ≥ 4) for the front page. */
function hearth_hollow_reviews( $limit = 3 ) {
	$out = array();
	foreach ( get_comments( array( 'post_type' => 'product', 'status' => 'approve', 'number' => 12, 'type' => 'review' ) ) as $c ) {
		$rating = (int) get_comment_meta( $c->comment_ID, 'rating', true );
		if ( $rating < 4 ) continue;
		$out[] = array( 'rating' => $rating, 'text' => $c->comment_content, 'author' => $c->comment_author, 'verified' => (bool) get_comment_meta( $c->comment_ID, 'verified', true ), 'product' => (int) $c->comment_post_ID );
		if ( count( $out ) >= $limit ) break;
	}
	return $out;
}

/** Journal cards (front page and blog index). */
function hearth_hollow_journal_card( $post = null, $class = '' ) {
	$post = get_post( $post );
	$cat  = get_the_category( $post->ID );
	?><article class="journal-card <?php echo esc_attr( $class ); ?>"><a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><div class="journal-image"><?php if ( has_post_thumbnail( $post ) ) { echo get_the_post_thumbnail( $post, 'large' ); } else { echo '<span class="journal-image__blank"></span>'; } // phpcs:ignore ?></div><div class="journal-copy"><span class="eyebrow"><?php echo esc_html( $cat ? $cat[0]->name : get_the_date( '', $post ) ); ?></span><h3><?php echo esc_html( get_the_title( $post ) ); ?></h3><?php if ( 'journal-card--list' === $class ) : ?><p><?php echo esc_html( wp_trim_words( get_the_excerpt( $post ), 22 ) ); ?></p><span class="text-link"><?php esc_html_e( 'Read the note →', 'hearth-hollow' ); ?></span><?php endif; ?></div></a></article><?php
}

/** Product search from the header searches products only. */
function hearth_hollow_search_form() {
	?><form role="search" method="get" class="header-search__form" action="<?php echo esc_url( home_url( '/' ) ); ?>"><label class="screen-reader-text" for="header-search-input"><?php esc_html_e( 'Search coffee and tea', 'hearth-hollow' ); ?></label><input id="header-search-input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search coffee, tea, gifts…', 'hearth-hollow' ); ?>"><input type="hidden" name="post_type" value="product"><button type="submit"><?php esc_html_e( 'Search', 'hearth-hollow' ); ?></button></form><?php
}

/** Short excerpts for journal cards. */
function hearth_hollow_excerpt_more() { return '…'; }
add_filter( 'excerpt_more', 'hearth_hollow_excerpt_more' );
