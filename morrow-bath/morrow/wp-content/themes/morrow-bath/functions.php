<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function morrow_bath_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'morrow-bath' ),
			'footer'  => __( 'Footer menu', 'morrow-bath' ),
		)
	);
}
add_action( 'after_setup_theme', 'morrow_bath_setup' );

function morrow_bath_assets() {
	wp_enqueue_style( 'morrow-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display:ital@0;1&display=swap', array(), null );
	wp_enqueue_style( 'morrow-bath', get_stylesheet_uri(), array( 'morrow-fonts' ), '1.1.0' );
	wp_enqueue_style( 'morrow-bath-layout', get_template_directory_uri() . '/assets/css/layout.css', array( 'morrow-bath' ), '1.2.0' );
	wp_enqueue_style( 'morrow-bath-components', get_template_directory_uri() . '/assets/css/components.css', array( 'morrow-bath-layout' ), '1.2.0' );
	wp_enqueue_script( 'morrow-bath', get_template_directory_uri() . '/assets/js/theme.js', array(), '1.2.0', true );
	// WooCommerce no longer loads cart fragments everywhere; the header bag count needs it.
	if ( function_exists( 'WC' ) ) {
		wp_enqueue_script( 'wc-cart-fragments' );
	}
	if ( is_singular( 'post' ) && comments_open() ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'morrow_bath_assets' );

/** Adds a "js" class to <html> before paint so no-JS fallbacks can hide. */
function morrow_bath_js_class() {
	echo "<script>document.documentElement.className+=' js';</script>\n";
}
add_action( 'wp_head', 'morrow_bath_js_class', 1 );

function morrow_bath_extra_supports() {
	add_theme_support( 'html5', array( 'comment-form', 'comment-list' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 900,
		)
	);
}
add_action( 'after_setup_theme', 'morrow_bath_extra_supports', 11 );

/** Related products: one row of four. */
function morrow_bath_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'morrow_bath_related_args' );
add_filter( 'woocommerce_upsell_display_args', 'morrow_bath_related_args' );

/** Journal excerpts. */
add_filter(
	'excerpt_length',
	function () {
		return 26;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/** Footer "Help" links: the Footer menu when assigned, otherwise sensible pages. */
function morrow_bath_footer_links() {
	if ( has_nav_menu( 'footer' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'container'      => false,
				'depth'          => 1,
			)
		);
		return;
	}
	echo '<ul>';
	foreach ( array( 'our-story' => 'Our story', 'contact' => 'Contact us', 'shipping-returns' => 'Shipping & returns' ) as $slug => $label ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			echo '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( $label ) . '</a></li>';
		}
	}
	echo '</ul>';
}

/** Payment methods that are actually enabled, for the footer. */
function morrow_bath_payment_labels() {
	if ( ! function_exists( 'WC' ) || ! WC()->payment_gateways() ) {
		return array();
	}
	$labels = array();
	foreach ( WC()->payment_gateways()->get_available_payment_gateways() as $gateway ) {
		$labels[] = $gateway->get_title();
	}
	return $labels;
}

/** Comment markup for journal posts. */
function morrow_bath_comment( $comment, $args, $depth ) {
	?>
	<li <?php comment_class( 'comment-item' ); ?> id="comment-<?php comment_ID(); ?>">
		<article>
			<header><b><?php comment_author(); ?></b> <time datetime="<?php comment_time( 'c' ); ?>"><?php comment_date(); ?></time></header>
			<?php if ( '0' === $comment->comment_approved ) : ?>
				<p class="comment-awaiting"><em>Your comment is awaiting moderation.</em></p>
			<?php endif; ?>
			<div class="comment-body"><?php comment_text(); ?></div>
			<?php
			comment_reply_link(
				array_merge(
					$args,
					array(
						'depth'     => $depth,
						'max_depth' => $args['max_depth'],
					)
				)
			);
			?>
		</article>
	<?php
}

function morrow_bath_register_sidebars() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters', 'morrow-bath' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Add WooCommerce price, category, and attribute filter blocks or widgets here.', 'morrow-bath' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'morrow_bath_register_sidebars' );

function morrow_bath_cart_count() {
	return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
}

function morrow_bath_fragments( $fragments ) {
	$fragments['.cart-count'] = '<span class="cart-count">' . esc_html( morrow_bath_cart_count() ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'morrow_bath_fragments' );

function morrow_bath_menu_fallback() {
	echo '<ul class="primary-menu"><li><a href="' . esc_url( home_url( '/shop/' ) ) . '">Shop</a></li><li><a href="' . esc_url( home_url( '/product-category/hair/' ) ) . '">Hair</a></li><li><a href="' . esc_url( home_url( '/product-category/body/' ) ) . '">Body</a></li><li><a href="' . esc_url( home_url( '/refill-consultation/' ) ) . '">Refill help</a></li></ul>';
}
