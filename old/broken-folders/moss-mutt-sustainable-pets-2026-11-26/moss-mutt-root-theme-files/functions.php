<?php
if ( ! defined( 'ABSPATH' ) ) exit;
function moss_mutt_setup() {
  add_theme_support( 'title-tag' ); add_theme_support( 'post-thumbnails' ); add_theme_support( 'automatic-feed-links' );
  add_theme_support( 'woocommerce' ); add_theme_support( 'wc-product-gallery-zoom' ); add_theme_support( 'wc-product-gallery-lightbox' ); add_theme_support( 'wc-product-gallery-slider' );
  register_nav_menus( array( 'primary' => __( 'Primary Menu', 'moss-mutt' ), 'footer' => __( 'Footer Menu', 'moss-mutt' ) ) );
}
add_action( 'after_setup_theme', 'moss_mutt_setup' );
function moss_mutt_assets() {
  wp_enqueue_style( 'moss-mutt-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap', array(), null );
  wp_enqueue_style( 'moss-mutt', get_stylesheet_uri(), array( 'moss-mutt-fonts' ), '1.0.0' );
  wp_enqueue_script( 'moss-mutt', get_template_directory_uri() . '/assets/js/theme.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'moss_mutt_assets' );
function moss_mutt_cart_count() { return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0; }
function moss_mutt_cart_fragments( $fragments ) { $fragments['.cart-bubble'] = '<span class="cart-bubble">' . esc_html( moss_mutt_cart_count() ) . '</span>'; return $fragments; }
add_filter( 'woocommerce_add_to_cart_fragments', 'moss_mutt_cart_fragments' );
function moss_mutt_menu_fallback() { echo '<ul><li><a href="' . esc_url( home_url( '/shop' ) ) . '">Shop all</a></li><li><a href="' . esc_url( home_url( '/product-category/dogs' ) ) . '">Dogs</a></li><li><a href="' . esc_url( home_url( '/product-category/cats' ) ) . '">Cats</a></li><li><a href="' . esc_url( home_url( '/our-materials' ) ) . '">Our materials</a></li></ul>'; }
function moss_mutt_card( $product ) {
  if ( ! $product ) return; $badge = get_post_meta( $product->get_id(), '_moss_badge', true );
  ?><article class="product-card"><a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"><div class="product-image"><?php if ( $badge ) : ?><span class="product-badge"><?php echo esc_html( $badge ); ?></span><?php endif; ?><?php echo $product->get_image( 'woocommerce_thumbnail' ); ?></div><div class="product-info"><h3><?php echo esc_html( $product->get_name() ); ?></h3><div class="product-meta"><?php echo esc_html( get_post_meta( $product->get_id(), '_moss_material', true ) ?: __( 'Thoughtfully made for daily life', 'moss-mutt' ) ); ?></div><div class="product-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div></div></a><a class="quick-add" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Add %s to cart', 'moss-mutt' ), $product->get_name() ) ); ?>">+</a></article><?php
}
