<?php
/**
 * Template helpers: icons, logo, images, links, menus.
 *
 * @package Cairnwild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build an Unsplash CDN URL (free-to-use photography) for placeholder imagery.
 * Replace with your own product photography in production.
 *
 * @param string $id Unsplash photo id (e.g. 1504280390367-361c6d9f38f4).
 * @param int    $w  Width.
 * @param int    $h  Optional height (crops when set).
 * @return string
 */
function cairnwild_img( $id, $w = 800, $h = 0 ) {
	$args = 'auto=format&fit=crop&w=' . absint( $w ) . '&q=78';
	if ( $h ) {
		$args .= '&h=' . absint( $h );
	}
	return 'https://images.unsplash.com/photo-' . rawurlencode( $id ) . '?' . $args;
}

/**
 * Shared photo library (Unsplash ids).
 *
 * @param string $key Key.
 * @return string
 */
function cairnwild_photo( $key ) {
	$photos = array(
		'hero'          => '1551632811-561732d1e306',
		'hiker'         => '1501555088652-021faa106b9b',
		'tent-lake'     => '1508873696983-2dfd5898f08b',
		'tent-hammock'  => '1537225228614-56cc3556d7ed',
		'tent-snow'     => '1455496231601-e6195da1f841',
		'tent-view'     => '1504280390367-361c6d9f38f4',
		'tent-door'     => '1532339142463-fd0a8979791a',
		'tent-sunset'   => '1510312305653-8ed496efae75',
		'tent-sunrise'  => '1496545672447-f699b503d270',
		'tents-night'   => '1487730116645-74489c95b41b',
		'tents-meadow'  => '1533873984035-25970ab07461',
		'tent-ridge'    => '1476041800959-2f6bb412c8ce',
		'tent-milkyway' => '1517824806704-9040b037703b',
		'pack-green'    => '1622260614153-03223fb72052',
		'pack-canvas'   => '1547949003-9792a18a2601',
		'camp-kitchen'  => '1525811902-f2342640856e',
		'campfire'      => '1497906539264-eb74442e37a9',
		'camp-group'    => '1478131143081-80f7f84ca84d',
		'hammock'       => '1445307806294-bff7f67ff225',
		'climb'         => '1522163182402-834f871fd851',
		'rope'          => '1516592673884-4a382d1124c2',
		'raft'          => '1530866495561-507c9faab2ed',
		'lake-view'     => '1465311440653-ba9b1d9b0f5b',
		'alpine-lake'   => '1471115853179-bb1d604434e0',
		'clouds'        => '1506905925346-21bda4d32df4',
		'stars'         => '1499363536502-87642509e31b',
		'peaks-night'   => '1519681393784-d120267933ba',
		'camper-tent'   => '1414016642750-7fdd78dc33d9',
		'mountains'     => '1464822759023-fed622ff2c3b',
		'canyon-tent'   => '1559521783-1d1599583485',
	);
	return isset( $photos[ $key ] ) ? $photos[ $key ] : $photos['hero'];
}

/**
 * Output an inline stroke icon.
 *
 * @param string $name  Icon name.
 * @param string $class Extra class.
 */
function cairnwild_icon( $name, $class = '' ) {
	echo cairnwild_get_icon( $name, $class ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG markup.
}

/**
 * Return an inline stroke icon.
 *
 * @param string $name  Icon name.
 * @param string $class Extra class.
 * @return string
 */
function cairnwild_get_icon( $name, $class = '' ) {
	$paths = array(
		'menu'     => '<path d="M3 6h18M3 12h18M3 18h18"/>',
		'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
		'search'   => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
		'user'     => '<circle cx="12" cy="8" r="3.6"/><path d="M4.8 20.5c.7-3.9 3.2-6 7.2-6s6.5 2.1 7.2 6"/>',
		'cart'     => '<path d="M5 8h14l-1.2 11.1a1.6 1.6 0 0 1-1.6 1.4H7.8a1.6 1.6 0 0 1-1.6-1.4L5 8Z"/><path d="M9 10V7a3 3 0 0 1 6 0v3"/>',
		'truck'    => '<path d="M2.5 6.5h11v9.5h-11zM13.5 10h4l3 3.2V16h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'check'    => '<path d="m5 12.5 4.2 4.2L19 7"/>',
		'shield'   => '<path d="M12 3 4.5 6v5.5c0 4.6 3.1 8.2 7.5 9.5 4.4-1.3 7.5-4.9 7.5-9.5V6L12 3Z"/><path d="m8.8 12 2.2 2.2 4.3-4.4"/>',
		'return'   => '<path d="M9 14 4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 0 1 0 11H11"/>',
		'repair'   => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.2L3.8 17a1.9 1.9 0 0 0 2.7 2.7l5.5-5.5a4 4 0 0 0 5.2-5.4l-2.4 2.4-2.3-.4-.4-2.3 2.6-2.2Z"/>',
		'leaf'     => '<path d="M5 19c0-8 5-13.5 15-14-.4 9.8-6 15-14 15"/><path d="M5 19c3-4 6-6.5 9.5-8"/>',
		'tent'     => '<path d="M12 4 2.5 20h19L12 4Z"/><path d="M12 4v16M9 20l3-6 3 6"/>',
		'compass'  => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5 5-2Z"/>',
		'flame'    => '<path d="M12 21c-3.9 0-6.5-2.6-6.5-6.2 0-3.4 2.4-5.3 3.6-8.3.3 2 1.3 3.2 2.5 3.8.2-2.9 1.5-5.4 3.8-7.3-.3 3.2 3.1 5.6 3.1 10.3 0 4.2-2.6 7.7-6.5 7.7Z"/>',
		'mountain' => '<path d="m2.5 19.5 7-12 4.2 7.2 2.3-3.4 5.5 8.2h-19Z"/><path d="m7.4 11.2 2.1 1.6 2-1.6"/>',
		'star'     => '<path d="m12 3.5 2.6 5.4 5.9.8-4.3 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8-4.3-4.1 5.9-.8L12 3.5Z"/>',
		'filter'   => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'calendar' => '<rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'scale'    => '<path d="M12 4v16M5 20h14M6 8h12"/><path d="m6 8-3 6a3 3 0 0 0 6 0L6 8ZM18 8l-3 6a3 3 0 0 0 6 0l-3-6Z"/>',
		'refresh'  => '<path d="M20 11a8 8 0 0 0-14.6-4.5L4 8"/><path d="M4 4v4h4M4 13a8 8 0 0 0 14.6 4.5L20 16"/><path d="M20 20v-4h-4"/>',
		'lock'     => '<rect x="5" y="10.5" width="14" height="10" rx="2.5"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/>',
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".6"/>',
		'youtube'  => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10 9.2 5 2.8-5 2.8V9.2Z"/>',
		'pin'      => '<path d="M12 21s7-6.2 7-11.5a7 7 0 0 0-14 0C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon ' . esc_attr( $class ) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * The Cairnwild mark: three trail-cairn stones in front of a ridge, with an ember sun.
 *
 * @return string
 */
function cairnwild_logo_mark() {
	return '<svg class="logo-mark" viewBox="0 0 48 48" aria-hidden="true" focusable="false">'
		. '<path d="M24 2.2 43.2 9.6V27c0 10.2-8.6 16.8-19.2 19.4C13.4 43.8 4.8 37.2 4.8 27V9.6Z" fill="#1e3a2f" stroke="#142a21" stroke-width="1.2" stroke-linejoin="round"/>'
		. '<path d="M24 5.9 39.6 12v15c0 8.2-7 13.6-15.6 15.7C15.4 40.6 8.4 35.2 8.4 27V12Z" fill="none" stroke="#c9d3b4" stroke-width="1" stroke-dasharray="2.1 1.9" opacity=".8"/>'
		. '<circle cx="31.6" cy="15.6" r="3.6" fill="#e2622b"/>'
		. '<path d="M8.6 31.4 17 19.6l4.6 5.6 6.4-8 11.4 14.2Z" fill="#4d7a5e"/>'
		. '<path d="m28 17.2-2.7 3.4 1.7-.6 1.4 1 1.7-.9Z" fill="#e3ebe2"/>'
		. '<path d="m17 19.6-2.3 3.2 1.5-.6 1.2.9 1.3-.7Z" fill="#c9d3b4"/>'
		. '<ellipse cx="24" cy="36.4" rx="7.6" ry="2.9" fill="#f3ede1"/>'
		. '<ellipse cx="23.3" cy="31.5" rx="5.4" ry="2.4" fill="#f3ede1"/>'
		. '<ellipse cx="24.3" cy="27.3" rx="3.4" ry="2" fill="#f3ede1"/>'
		. '<path d="M15.5 40.2h17" stroke="#c9d3b4" stroke-width="1.4" stroke-linecap="round"/>'
		. '</svg>';
}

/**
 * Output brand (custom logo or built-in mark + wordmark).
 *
 * @param string $class Wrapper class.
 */
function cairnwild_logo( $class = 'brand' ) {
	if ( has_custom_logo() ) {
		echo '<div class="' . esc_attr( $class ) . '">' . get_custom_logo() . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	$name = get_bloginfo( 'name' );
	$name = $name ? $name : 'Cairnwild';
	printf(
		'<a class="%1$s" href="%2$s" rel="home" aria-label="%3$s">%4$s<span class="logo-text" aria-hidden="true"><span class="logo-name"><span class="logo-name__a">Cairn</span><span class="logo-name__b">wild</span></span><span class="logo-tag">%5$s</span></span></a>',
		esc_attr( $class ),
		esc_url( home_url( '/' ) ),
		/* translators: %s: site name */
		esc_attr( sprintf( __( '%s home', 'cairnwild' ), $name ) ),
		cairnwild_logo_mark(), // phpcs:ignore WordPress.Security.EscapeOutput
		esc_html__( 'Outdoor outfitters', 'cairnwild' )
	);
}

/**
 * Read a theme option with default.
 *
 * @param string $key Key.
 * @return mixed
 */
function cairnwild_opt( $key ) {
	$defaults = cairnwild_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'cairnwild_' . $key, $default );
}

/**
 * Default customizer values.
 *
 * @return array
 */
function cairnwild_defaults() {
	return array(
		'announcement'   => __( 'Free shipping on orders over $75 · 60-day trail-tested returns', 'cairnwild' ),
		'hero_eyebrow'   => __( 'Trail-tested outdoor gear', 'cairnwild' ),
		'hero_title'     => __( 'Gear that earns its place <em>in your pack.</em>', 'cairnwild' ),
		'hero_text'      => __( 'A tight, field-proven range of tents, packs, sleep systems and camp kit. Every piece is tested by our guides on real trails before it ever reaches the shelf.', 'cairnwild' ),
		'hero_image'     => '',
		'free_ship'      => 75,
		'meta_desc'      => __( 'Cairnwild Outfitters: trail-tested outdoor adventure gear. Shop tents, backpacks, sleeping bags and camp kitchens, compare specs side-by-side, rent before you buy and read honest reviews.', 'cairnwild' ),
		'support_email'  => 'hello@example.com',
		'support_phone'  => '+1 (555) 014-2290',
		'instagram'      => '#',
		'youtube'        => '#',
		'rating_value'   => '',
		'rating_count'   => '',
	);
}

/**
 * Find a helper page created by Cairnwild Core (or by slug), with fallback URL.
 *
 * @param string $key Key: compare, rentals, order-status, shipping-returns, fit-guide, tent-comparison.
 * @return string
 */
function cairnwild_page_link( $key ) {
	$pages = get_option( 'cairnwild_pages', array() );
	if ( is_array( $pages ) && ! empty( $pages[ $key ] ) && 'publish' === get_post_status( $pages[ $key ] ) ) {
		return get_permalink( $pages[ $key ] );
	}
	$slugs = array(
		'compare'          => 'compare-gear',
		'rentals'          => 'rentals',
		'order-status'     => 'order-status',
		'shipping-returns' => 'shipping-returns',
		'fit-guide'        => 'fit-guide',
		'tent-comparison'  => 'best-backpacking-tents-compared',
		'field-notes'      => 'field-notes',
	);
	$slug = isset( $slugs[ $key ] ) ? $slugs[ $key ] : $key;
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Shop URL.
 *
 * @return string
 */
function cairnwild_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
}

/**
 * Category link by slug (falls back to a product search).
 *
 * @param string $slug  Category slug.
 * @param string $label Label used for search fallback.
 * @return string
 */
function cairnwild_cat_link( $slug, $label = '' ) {
	if ( taxonomy_exists( 'product_cat' ) ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
	}
	return add_query_arg(
		array(
			's'         => $label ? $label : $slug,
			'post_type' => 'product',
		),
		home_url( '/' )
	);
}

/**
 * The niche catalogue. Also used by Cairnwild Core's starter-content importer.
 *
 * @return array slug => [name, photo key, blurb]
 */
function cairnwild_categories() {
	return apply_filters(
		'cairnwild_categories',
		array(
			'tents-shelter'       => array( __( 'Tents & Shelter', 'cairnwild' ), 'tent-lake', __( 'Ultralight, family & 4-season', 'cairnwild' ) ),
			'backpacks'           => array( __( 'Backpacks', 'cairnwild' ), 'pack-green', __( 'Day packs to 70 L', 'cairnwild' ) ),
			'sleep-systems'       => array( __( 'Sleep Systems', 'cairnwild' ), 'tent-view', __( 'Bags, quilts & pads', 'cairnwild' ) ),
			'camp-kitchen'        => array( __( 'Camp Kitchen', 'cairnwild' ), 'camp-kitchen', __( 'Stoves, fuel & cookware', 'cairnwild' ) ),
			'lighting-navigation' => array( __( 'Light & Navigation', 'cairnwild' ), 'tents-night', __( 'Headlamps, lanterns, GPS', 'cairnwild' ) ),
			'hammocks'            => array( __( 'Hammocks', 'cairnwild' ), 'hammock', __( 'Hang, rest, repeat', 'cairnwild' ) ),
			'climbing'            => array( __( 'Climbing', 'cairnwild' ), 'climb', __( 'Ropes, harnesses, hardware', 'cairnwild' ) ),
			'paddle'              => array( __( 'Paddle & Water', 'cairnwild' ), 'raft', __( 'Dry bags, PFDs, paddles', 'cairnwild' ) ),
		)
	);
}

/**
 * Image for a product category: term thumbnail, then the curated photo.
 *
 * @param WP_Term $term Term.
 * @param int     $size Pixel size.
 * @return string
 */
function cairnwild_term_image( $term, $size = 400 ) {
	$thumb = absint( get_term_meta( $term->term_id, 'thumbnail_id', true ) );
	if ( $thumb ) {
		$src = wp_get_attachment_image_url( $thumb, 'medium_large' );
		if ( $src ) {
			return $src;
		}
	}
	$cats = cairnwild_categories();
	$key  = isset( $cats[ $term->slug ] ) ? $cats[ $term->slug ][1] : 'mountains';
	return cairnwild_img( cairnwild_photo( $key ), $size, $size );
}

/**
 * Header category bar fallback (used until a "Category bar" menu is assigned).
 */
function cairnwild_category_menu_fallback() {
	$ico = function ( $key ) {
		return function_exists( 'cairnwild_nav_icon' ) ? '<span class="nav-ico" aria-hidden="true">' . cairnwild_nav_icon( $key ) . '</span>' : '';
	};
	echo '<ul class="menu">';
	$current = is_tax( 'product_cat' ) ? get_queried_object_id() : 0;
	$used    = false;
	if ( taxonomy_exists( 'product_cat' ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => true,
				'number'     => 8,
				'exclude'    => array( absint( get_option( 'default_product_cat' ) ) ),
			)
		);
		if ( ! is_wp_error( $terms ) && $terms ) {
			$used = true;
			foreach ( $terms as $term ) {
				printf( '<li class="%s"><a href="%s">%s<span class="nav-label">%s</span></a></li>', $current === $term->term_id ? 'is-current' : '', esc_url( get_term_link( $term ) ), $ico( $term->slug ), esc_html( $term->name ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
		}
	}
	if ( ! $used ) {
		foreach ( array_slice( cairnwild_categories(), 0, 7, true ) as $slug => $cat ) {
			printf( '<li><a href="%s">%s<span class="nav-label">%s</span></a></li>', esc_url( cairnwild_cat_link( $slug, $cat[0] ) ), $ico( $slug ), esc_html( $cat[0] ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
	printf( '<li class="is-highlight"><a href="%s">%s<span class="nav-label">%s</span></a></li>', esc_url( add_query_arg( 'availability', 'on-sale', cairnwild_shop_url() ) ), $ico( 'deals' ), esc_html__( 'Deals', 'cairnwild' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	printf( '<li class="is-service"><a href="%s">%s<span class="nav-label">%s</span></a></li>', esc_url( cairnwild_page_link( 'rentals' ) ), $ico( 'rentals' ), esc_html__( 'Rentals & Clinics', 'cairnwild' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	printf( '<li class="is-service"><a href="%s">%s<span class="nav-label">%s</span></a></li>', esc_url( cairnwild_page_link( 'compare' ) ), $ico( 'compare' ), esc_html__( 'Compare Gear', 'cairnwild' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</ul>';
}

/**
 * Footer menu fallbacks.
 *
 * @param string $location Location.
 */
function cairnwild_footer_menu( $location ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'depth'          => 1,
			)
		);
		return;
	}
	$links = array();
	if ( 'footer_shop' === $location ) {
		foreach ( array_slice( cairnwild_categories(), 0, 6, true ) as $slug => $cat ) {
			$links[ $cat[0] ] = cairnwild_cat_link( $slug, $cat[0] );
		}
	} elseif ( 'footer_help' === $location ) {
		$links = array(
			__( 'Track your order', 'cairnwild' )        => cairnwild_page_link( 'order-status' ),
			__( 'Shipping & returns', 'cairnwild' )      => cairnwild_page_link( 'shipping-returns' ),
			__( 'Pack & bag fit guide', 'cairnwild' )    => cairnwild_page_link( 'fit-guide' ),
			__( 'Rentals & clinics', 'cairnwild' )       => cairnwild_page_link( 'rentals' ),
			__( 'Contact us', 'cairnwild' )              => cairnwild_page_link( 'contact' ),
			__( 'My account', 'cairnwild' )            => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url(),
		);
	} else {
		$links = array(
			__( 'Compare gear', 'cairnwild' )            => cairnwild_page_link( 'compare' ),
			__( 'Best tents compared', 'cairnwild' )     => cairnwild_page_link( 'tent-comparison' ),
			__( 'Field notes', 'cairnwild' )             => get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/blog/' ),
			__( 'Repair program', 'cairnwild' )          => cairnwild_page_link( 'shipping-returns' ) . '#repairs',
		);
	}
	echo '<ul>';
	foreach ( $links as $label => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Product search form with category scope (marketplace-style).
 *
 * @param string $id Unique id suffix.
 */
function cairnwild_search_form( $id = 'header' ) {
	$is_wc   = post_type_exists( 'product' );
	$current = isset( $_GET['product_cat'] ) ? sanitize_title( wp_unslash( $_GET['product_cat'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<form class="cw-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php if ( $is_wc ) : ?>
			<label class="screen-reader-text" for="cw-search-cat-<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Department', 'cairnwild' ); ?></label>
			<select id="cw-search-cat-<?php echo esc_attr( $id ); ?>" name="product_cat">
				<option value=""><?php esc_html_e( 'All gear', 'cairnwild' ); ?></option>
				<?php
				$terms = get_terms(
					array(
						'taxonomy'   => 'product_cat',
						'parent'     => 0,
						'hide_empty' => true,
					)
				);
				if ( ! is_wp_error( $terms ) ) {
					foreach ( $terms as $term ) {
						printf( '<option value="%s" %s>%s</option>', esc_attr( $term->slug ), selected( $current, $term->slug, false ), esc_html( $term->name ) );
					}
				}
				?>
			</select>
			<input type="hidden" name="post_type" value="product">
		<?php endif; ?>
		<label class="screen-reader-text" for="cw-search-q-<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Search gear', 'cairnwild' ); ?></label>
		<input id="cw-search-q-<?php echo esc_attr( $id ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search tents, packs, stoves…', 'cairnwild' ); ?>" autocomplete="off">
		<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'cairnwild' ); ?>"><?php cairnwild_icon( 'search' ); ?></button>
	</form>
	<?php
}

/**
 * Cart count.
 *
 * @return int
 */
function cairnwild_cart_count() {
	return function_exists( 'WC' ) && WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Text stars for static content.
 *
 * @param float $rating Rating out of 5.
 * @return string
 */
function cairnwild_stars( $rating ) {
	$full = (int) round( $rating );
	return '<span class="stars" aria-label="' . esc_attr( sprintf( /* translators: %s rating */ __( 'Rated %s out of 5', 'cairnwild' ), $rating ) ) . '">' . str_repeat( '★', $full ) . str_repeat( '☆', 5 - $full ) . '</span>';
}

/**
 * Store-wide rating for the homepage.
 *
 * - Real WooCommerce review data once reviews exist (cached, refreshed when reviews change).
 * - Owner override from the Customizer, if filled in.
 * - Sample numbers only in demo mode (no products published yet).
 * - null otherwise, so a live store never shows invented social proof.
 *
 * @return array|null [value, count, bars (star => percent), real]
 */
function cairnwild_store_rating() {
	$override = trim( (string) cairnwild_opt( 'rating_value' ) );
	if ( '' !== $override ) {
		return array(
			'value' => $override,
			'count' => cairnwild_opt( 'rating_count' ),
			'bars'  => array(),
			'real'  => true,
		);
	}

	$has_products = class_exists( 'WooCommerce' ) && (int) wp_count_posts( 'product' )->publish > 0;
	if ( ! $has_products ) {
		return array(
			'value' => '4.8',
			'count' => '2,340',
			'bars'  => array( 5 => 84, 4 => 11, 3 => 3, 2 => 1, 1 => 1 ),
			'real'  => false,
		);
	}

	$data = get_transient( 'cairnwild_store_rating' );
	if ( false === $data ) {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$rows  = $wpdb->get_results( "SELECT cm.meta_value AS r, COUNT(*) AS n FROM {$wpdb->comments} c INNER JOIN {$wpdb->commentmeta} cm ON cm.comment_id = c.comment_ID AND cm.meta_key = 'rating' WHERE c.comment_approved = '1' AND c.comment_type = 'review' GROUP BY cm.meta_value" );
		$total = 0;
		$sum   = 0;
		$bars  = array( 5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0 );
		foreach ( (array) $rows as $row ) {
			$r = (int) $row->r;
			if ( $r >= 1 && $r <= 5 ) {
				$bars[ $r ] += (int) $row->n;
				$total      += (int) $row->n;
				$sum        += $r * (int) $row->n;
			}
		}
		$data = array( 'total' => $total, 'sum' => $sum, 'bars' => $bars );
		set_transient( 'cairnwild_store_rating', $data, 6 * HOUR_IN_SECONDS );
	}
	if ( empty( $data['total'] ) ) {
		return null;
	}
	$pct = array();
	foreach ( $data['bars'] as $star => $n ) {
		$pct[ $star ] = (int) round( $n / $data['total'] * 100 );
	}
	return array(
		'value' => number_format_i18n( $data['sum'] / $data['total'], 1 ),
		'count' => number_format_i18n( $data['total'] ),
		'bars'  => $pct,
		'real'  => true,
	);
}

/**
 * Refresh the cached store rating whenever review counts change.
 */
function cairnwild_flush_store_rating() {
	delete_transient( 'cairnwild_store_rating' );
}
add_action( 'wp_update_comment_count', 'cairnwild_flush_store_rating' );

/**
 * Demo cards shown on the homepage until real products exist.
 *
 * @return array
 */
function cairnwild_demo_products() {
	return array(
		array( 'Ridgeline 2P Ultralight Tent', 'tents-shelter', 'tent-lake', 389, 0, 4.9, 412, '1.28 kg · 2 person' ),
		array( 'Switchback 45L Trail Pack', 'backpacks', 'pack-green', 219, 0, 4.8, 268, '1.10 kg · 45 L' ),
		array( 'Ember 20° Down Sleeping Bag', 'sleep-systems', 'tent-view', 329, 279, 4.9, 187, '1.05 kg · −7 °C comfort' ),
		array( 'Kindle Ti Stove & Pot Kit', 'camp-kitchen', 'camp-kitchen', 89, 0, 4.7, 349, '210 g · 750 ml' ),
		array( 'Basecamp 4P Family Dome', 'tents-shelter', 'tent-hammock', 279, 0, 4.7, 156, '3.90 kg · 4 person' ),
		array( 'Lumen 400 Rechargeable Lantern', 'lighting-navigation', 'tents-night', 49, 39, 4.6, 503, '180 g · 400 lm' ),
		array( 'Drift Hammock & Tree Straps', 'hammocks', 'hammock', 79, 0, 4.8, 221, '540 g · 180 kg rated' ),
		array( 'Snowline 2P Mountain Tent', 'tents-shelter', 'tent-snow', 549, 0, 4.9, 98, '2.60 kg · 4-season' ),
	);
}

/**
 * Render a static demo card (mirrors WooCommerce loop markup styles).
 *
 * @param array $p Demo product.
 */
function cairnwild_demo_card( $p ) {
	list( $name, $cat, $photo, $price, $sale, $rating, $count, $meta ) = $p;
	$url    = cairnwild_cat_link( $cat, $name );
	$symbol = function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '$';
	?>
	<li class="cw-card">
		<?php if ( $sale ) : ?><span class="onsale"><?php esc_html_e( 'Deal', 'cairnwild' ); ?></span><?php endif; ?>
		<a href="<?php echo esc_url( $url ); ?>"><img src="<?php echo esc_url( cairnwild_img( cairnwild_photo( $photo ), 600, 600 ) ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy" width="600" height="600"></a>
		<div class="rating"><?php echo cairnwild_stars( $rating ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $rating . ' (' . $count . ')' ); ?></div>
		<h3><a href="<?php echo esc_url( $url ); ?>" style="color:inherit;text-decoration:none"><?php echo esc_html( $name ); ?></a></h3>
		<p class="cw-card__meta"><?php echo esc_html( $meta ); ?></p>
		<span class="price">
			<?php if ( $sale ) : ?>
				<del><?php echo esc_html( $symbol . $price ); ?></del><ins><?php echo esc_html( $symbol . $sale ); ?></ins>
			<?php else : ?>
				<?php echo esc_html( $symbol . $price ); ?>
			<?php endif; ?>
		</span>
		<a class="button" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'View gear', 'cairnwild' ); ?></a>
	</li>
	<?php
}
