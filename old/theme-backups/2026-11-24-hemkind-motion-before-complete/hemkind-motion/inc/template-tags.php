<?php
/**
 * Template helpers: URLs, brand, icons, menus, page heroes and FAQs.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL of a landing page by key (booking, pricing, reviews, compare, track).
 * Looks up the first published page using the matching template, then falls back to a slug.
 *
 * @param string $key Landing key.
 * @return string
 */
function hemkind_url( $key ) {
	static $cache = array();
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$pages = hemkind_landing_pages();
	if ( ! isset( $pages[ $key ] ) ) {
		return home_url( '/' );
	}
	$found = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => 'publish',
			'numberposts'      => 1,
			'fields'           => 'ids',
			'no_found_rows'    => true,
			'suppress_filters' => false,
			'meta_key'         => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'       => $pages[ $key ][0], // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	$cache[ $key ] = $found ? get_permalink( $found[0] ) : home_url( '/' . $pages[ $key ][1] . '/' );
	return $cache[ $key ];
}

/**
 * Shop URL.
 *
 * @return string
 */
function hemkind_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}
	return home_url( '/shop/' );
}

/**
 * WooCommerce endpoint/page helper with fallback.
 *
 * @param string $page cart|checkout|myaccount.
 * @return string
 */
function hemkind_wc_url( $page ) {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( $page );
	}
	return home_url( '/' . ( 'myaccount' === $page ? 'my-account' : $page ) . '/' );
}

/**
 * Link to a term archive if it exists, otherwise a filtered shop URL.
 *
 * @param string $taxonomy Taxonomy.
 * @param string $slug     Term slug.
 * @return string
 */
function hemkind_term_url( $taxonomy, $slug ) {
	if ( taxonomy_exists( $taxonomy ) ) {
		$term = get_term_by( 'slug', $slug, $taxonomy );
		if ( $term && ! is_wp_error( $term ) ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				return $link;
			}
		}
	}
	if ( 'product_cat' === $taxonomy ) {
		return hemkind_shop_url();
	}
	return add_query_arg( $taxonomy, $slug, hemkind_shop_url() );
}

/**
 * Cart item count.
 *
 * @return int
 */
function hemkind_cart_count() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Inline SVG brand mark. Colours come from CSS classes so it adapts to light/dark contexts.
 *
 * @return string
 */
function hemkind_logo_mark() {
	return '<svg class="hk-mark" viewBox="0 0 48 48" aria-hidden="true" focusable="false">'
		. '<rect class="hk-mark-bg" width="48" height="48" rx="15"/>'
		. '<path class="hk-mark-fg" d="M13 12.5 24 23.5 35 12.5" stroke-width="3.4"/>'
		. '<path class="hk-mark-fg" d="M24 23.5v9.5" stroke-width="2.2" stroke-dasharray="2.2 3.1"/>'
		. '<circle class="hk-mark-dot" cx="24" cy="28.4" r="3.4"/>'
		. '<path class="hk-mark-fg" d="M12 36.5c3.4 3 7.4 4.5 12 4.5s8.6-1.5 12-4.5" stroke-width="2.8"/>'
		. '</svg>';
}

/**
 * Brand link (custom logo if set, otherwise mark + wordmark).
 *
 * @param string $class Extra class.
 */
function hemkind_brand( $class = '' ) {
	if ( has_custom_logo() && 'brand--footer' !== $class ) {
		the_custom_logo();
		return;
	}
	printf(
		'<a class="brand %1$s" href="%2$s" rel="home" aria-label="%4$s">%3$s<span class="brand-word" aria-hidden="true">hemkind</span></a>',
		esc_attr( $class ),
		esc_url( home_url( '/' ) ),
		hemkind_logo_mark(), // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		esc_attr__( 'Hemkind home', 'hemkind' )
	);
}

/**
 * Inline line icon.
 *
 * @param string $name  Icon key.
 * @param string $class CSS class.
 * @return string
 */
function hemkind_icon( $name, $class = 'icon' ) {
	$paths = array(
		'search'     => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
		'user'       => '<circle cx="12" cy="8" r="3.6"/><path d="M4.8 20.5c.8-3.9 3.4-6 7.2-6s6.4 2.1 7.2 6"/>',
		'bag'        => '<path d="M5 8h14l-1.2 12H6.2L5 8Z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/>',
		'menu'       => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'      => '<path d="M6 6l12 12M18 6 6 18"/>',
		'access'     => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="7.6" r="1.3"/><path d="M7.5 10.2 12 11l4.5-.8M12 11v3.2l-2.4 4.3M12 14.2l2.4 4.3"/>',
		'check'      => '<path d="m5 12.5 4.2 4.2L19 7"/>',
		'star'       => '<path d="m12 3.6 2.6 5.3 5.8.8-4.2 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8-4.2-4.1 5.8-.8L12 3.6Z"/>',
		'arrow'      => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'hand'       => '<path d="M8 13V6.5a1.5 1.5 0 0 1 3 0V12M11 11.5V4.8a1.5 1.5 0 0 1 3 0v6.7M14 11.5V6.3a1.5 1.5 0 0 1 3 0v7.2c0 4-2.6 7-6.3 7-2.6 0-4.1-1.2-5.6-3.3L3.3 14a1.5 1.5 0 0 1 2.4-1.8L8 15"/>',
		'wheelchair' => '<circle cx="10" cy="4.5" r="1.6"/><path d="M10 7.5v6h5.5l2.5 5.5h2M10 10.5h5"/><path d="M7.3 11.2a5.5 5.5 0 1 0 7.6 6.6"/>',
		'wave'       => '<path d="M3 9c3-3 6 3 9 0s6 3 9 0M3 15c3-3 6 3 9 0s6 3 9 0"/>',
		'heart'      => '<path d="M12 20s-7.5-4.4-7.5-10.2A4.3 4.3 0 0 1 12 7.3a4.3 4.3 0 0 1 7.5 2.5C19.5 15.6 12 20 12 20Z"/>',
		'people'     => '<circle cx="8.5" cy="8" r="3"/><circle cx="16.5" cy="9" r="2.5"/><path d="M3 20c.5-3.6 2.6-5.6 5.5-5.6s5 2 5.5 5.6M14.5 14.6c3-.6 5.5 1.3 6 5"/>',
		'device'     => '<rect x="4" y="4" width="16" height="16" rx="5"/><path d="M12 8.5v7M8.5 12h7"/>',
		'magnet'     => '<path d="M6 4h4v8a2 2 0 0 0 4 0V4h4v8a6 6 0 0 1-12 0V4Z"/><path d="M6 8h4M14 8h4"/>',
		'truck'      => '<path d="M3 6h11v10H3zM14 9.5h3.8L21 13v3h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17.5" cy="17.5" r="1.8"/>',
		'return'     => '<path d="M9 7 4.5 11.5 9 16"/><path d="M5 11.5h9.5a5 5 0 0 1 0 10H11"/>',
		'calendar'   => '<rect x="4" y="5.5" width="16" height="15" rx="3"/><path d="M8 3.5v4M16 3.5v4M4 10.5h16"/>',
		'chat'       => '<path d="M5 5.5h14a1.5 1.5 0 0 1 1.5 1.5v8.5A1.5 1.5 0 0 1 19 17h-8l-4.5 3.5V17H5a1.5 1.5 0 0 1-1.5-1.5V7A1.5 1.5 0 0 1 5 5.5Z"/>',
		'shield'     => '<path d="M12 3.5 19 6v5.5c0 4.4-3 7.8-7 9-4-1.2-7-4.6-7-9V6l7-2.5Z"/><path d="m8.8 12 2.2 2.2 4.3-4.4"/>',
		'ruler'      => '<path d="m3.5 15.5 12-12 5 5-12 12-5-5Z"/><path d="m7.5 11.5 2 2M10.5 8.5l2 2M13.5 5.5l2 2"/>',
		'compare'    => '<rect x="3.5" y="4.5" width="7" height="15" rx="1.5"/><rect x="13.5" y="4.5" width="7" height="15" rx="1.5"/>',
		'phone'      => '<path d="M6.5 3.5h3l1.5 4-2 1.3a10 10 0 0 0 6.2 6.2l1.3-2 4 1.5v3a2 2 0 0 1-2.2 2C10.4 19 5 13.6 4.5 5.7a2 2 0 0 1 2-2.2Z"/>',
		'video'      => '<rect x="3" y="6.5" width="13" height="11" rx="2.5"/><path d="m16 10.5 5-3v9l-5-3"/>',
		'sparkle'    => '<path d="M12 3.5 13.8 10.2 20.5 12l-6.7 1.8L12 20.5l-1.8-6.7L3.5 12l6.7-1.8L12 3.5Z"/>',
		'filter'     => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'clock'      => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'mail'       => '<rect x="3.5" y="5.5" width="17" height="13" rx="2.5"/><path d="m4.5 7 7.5 6 7.5-6"/>',
		'box'        => '<path d="m12 3.5 8 4v9l-8 4-8-4v-9l8-4Z"/><path d="m4 7.5 8 4 8-4M12 11.5v9"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Accessible star rating.
 *
 * @param float $rating Rating 0-5.
 * @param int   $count  Optional review count.
 * @return string
 */
function hemkind_stars( $rating, $count = 0 ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	$out    = '<span class="hk-stars" style="--rating:' . esc_attr( $rating ) . '" role="img" aria-label="' . esc_attr( sprintf( /* translators: %s: rating */ __( 'Rated %s out of 5', 'hemkind' ), number_format_i18n( $rating, 1 ) ) ) . '"></span>';
	if ( $count ) {
		$out .= '<span class="hk-stars-count">' . esc_html( sprintf( /* translators: %s: count */ _n( '%s review', '%s reviews', $count, 'hemkind' ), number_format_i18n( $count ) ) ) . '</span>';
	}
	return $out;
}

/**
 * Primary menu fallback (used until a menu is assigned).
 */
function hemkind_menu_fallback() {
	$items = array(
		array( hemkind_shop_url(), __( 'Shop all', 'hemkind' ) ),
		array( home_url( '/#needs' ), __( 'Shop by need', 'hemkind' ) ),
		array( hemkind_url( 'booking' ), __( 'Free fit call', 'hemkind' ) ),
		array( hemkind_url( 'compare' ), __( 'Compare', 'hemkind' ) ),
		array( hemkind_url( 'reviews' ), __( 'Reviews', 'hemkind' ) ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $item ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $item[0] ), esc_html( $item[1] ) );
	}
	echo '</ul>';
}

/**
 * Footer help-menu fallback.
 */
function hemkind_footer_menu_fallback() {
	$items = array(
		array( hemkind_url( 'track' ), __( 'Track an order', 'hemkind' ) ),
		array( hemkind_url( 'booking' ), __( 'Book a fit consultation', 'hemkind' ) ),
		array( hemkind_url( 'pricing' ), __( 'Pricing, shipping & returns', 'hemkind' ) ),
		array( hemkind_url( 'compare' ), __( 'Compare closures', 'hemkind' ) ),
		array( hemkind_wc_url( 'myaccount' ), __( 'My account', 'hemkind' ) ),
	);
	echo '<ul class="footer-menu">';
	foreach ( $items as $item ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $item[0] ), esc_html( $item[1] ) );
	}
	echo '</ul>';
}

/**
 * Simple breadcrumb for non-WooCommerce pages.
 */
function hemkind_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	echo '<nav class="hk-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'hemkind' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'hemkind' ) . '</a>';
	if ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			echo ' <span aria-hidden="true">/</span> <a href="' . esc_url( get_permalink( $ancestor ) ) . '">' . esc_html( get_the_title( $ancestor ) ) . '</a>';
		}
	}
	echo ' <span aria-hidden="true">/</span> <span aria-current="page">' . esc_html( wp_strip_all_tags( is_singular() ? get_the_title() : get_the_archive_title() ) ) . '</span></nav>';
}

/**
 * Landing-page hero.
 *
 * @param array $args eyebrow, title, lead, tone, actions (array of [url,label,class]), art (html).
 */
function hemkind_page_hero( $args ) {
	$args = wp_parse_args(
		$args,
		array(
			'eyebrow' => '',
			'title'   => get_the_title(),
			'lead'    => '',
			'tone'    => 'sage',
			'actions' => array(),
			'art'     => '',
			'art_alt' => false, // True when the art slot holds real content rather than decoration.
		)
	);
	?>
	<section class="page-hero tone-<?php echo esc_attr( $args['tone'] ); ?>">
		<div class="wrap page-hero-grid">
			<div class="page-hero-copy">
				<?php hemkind_breadcrumbs(); ?>
				<?php if ( $args['eyebrow'] ) : ?><span class="eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></span><?php endif; ?>
				<h1><?php echo esc_html( $args['title'] ); ?></h1>
				<?php if ( $args['lead'] ) : ?><p class="lead"><?php echo esc_html( $args['lead'] ); ?></p><?php endif; ?>
				<?php if ( $args['actions'] ) : ?>
					<div class="hero-actions">
						<?php foreach ( $args['actions'] as $action ) : ?>
							<a class="button <?php echo esc_attr( isset( $action[2] ) ? $action[2] : '' ); ?>" href="<?php echo esc_url( $action[0] ); ?>"><?php echo esc_html( $action[1] ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $args['art'] ) : ?>
				<div class="page-hero-art<?php echo $args['art_alt'] ? ' page-hero-art--content' : ''; ?>"<?php echo $args['art_alt'] ? '' : ' aria-hidden="true"'; ?>><?php echo $args['art']; // phpcs:ignore WordPress.Security.EscapeOutput -- theme SVG. ?></div>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/**
 * Render an FAQ accordion and queue it for FAQPage structured data.
 *
 * @param array $items Array of [question, answer].
 */
function hemkind_faq( $items ) {
	if ( empty( $items ) ) {
		return;
	}
	$GLOBALS['hemkind_faq_items'] = array_merge( isset( $GLOBALS['hemkind_faq_items'] ) ? $GLOBALS['hemkind_faq_items'] : array(), $items );
	echo '<div class="hk-faq">';
	foreach ( $items as $i => $item ) {
		printf(
			'<details%s><summary>%s<span class="hk-faq-icon" aria-hidden="true"></span></summary><div class="hk-faq-body"><p>%s</p></div></details>',
			0 === $i ? ' open' : '',
			esc_html( $item[0] ),
			esc_html( $item[1] )
		);
	}
	echo '</div>';
}

/**
 * Collect page-content output (editor content) when present.
 */
function hemkind_editor_content() {
	while ( have_posts() ) {
		the_post();
		if ( '' !== trim( get_the_content() ) ) {
			echo '<div class="wrap entry-content hk-editor-content">';
			the_content();
			echo '</div>';
		}
	}
	rewind_posts();
}
