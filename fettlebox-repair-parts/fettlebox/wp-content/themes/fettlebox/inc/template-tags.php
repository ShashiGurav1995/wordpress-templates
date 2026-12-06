<?php
/**
 * Template helpers: icons, logo, page map, small formatters.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Inline SVG icon (24px grid, stroke-based, inherits currentColor).
 *
 * @param string $name Icon name.
 * @return string
 */
function fettlebox_icon( $name ) {
	$p = array(
		'search'     => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'cart'       => '<path d="M3 4h2l2.4 10.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6.2"/><circle cx="10" cy="20" r="1.4"/><circle cx="17" cy="20" r="1.4"/>',
		'user'       => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
		'menu'       => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'      => '<path d="m6 6 12 12M18 6 6 18"/>',
		'chevron'    => '<path d="m9 6 6 6-6 6"/>',
		'down'       => '<path d="m6 9 6 6 6-6"/>',
		'check'      => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
		'x'          => '<path d="m7 7 10 10M17 7 7 17"/>',
		'truck'      => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="2"/><circle cx="17.5" cy="18" r="2"/>',
		'shield'     => '<path d="M12 3 4.5 6v5.5c0 4.6 3.2 8.4 7.5 9.5 4.3-1.1 7.5-4.9 7.5-9.5V6z"/><path d="m8.8 12 2.3 2.3 4.2-4.6"/>',
		'clock'      => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'wrench'     => '<path d="M14.7 6.3a4 4 0 0 0 5 5L21 13l-8 8a2.1 2.1 0 0 1-3-3l8-8-1.3-1.3a4 4 0 0 1-5-5L14 2.4l-1.7 1.7a2.5 2.5 0 0 0 0 3.5l1 1"/>',
		'video'      => '<rect x="3" y="6" width="13" height="12" rx="2"/><path d="m16 10.5 5-3v9l-5-3"/>',
		'star'       => '<path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8L3.5 9.7l5.9-.9z"/>',
		'filter'     => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'compare'    => '<rect x="3.5" y="4" width="7" height="16" rx="1.5"/><rect x="13.5" y="4" width="7" height="16" rx="1.5"/>',
		'leaf'       => '<path d="M5 19c0-8 5-13 15-14-1 10-6 15-14 15"/><path d="M5 19c3-4 6-6 10-8"/>',
		'phone'      => '<path d="M5 4h3.5l1.5 4-2 1.5a11 11 0 0 0 6.5 6.5l1.5-2 4 1.5V19a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
		'mail'       => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/>',
		'arrow'      => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'info'       => '<circle cx="12" cy="12" r="8.5"/><path d="M12 11v5M12 8h.01"/>',
		'alert'      => '<path d="M12 4 2.8 19.5h18.4z"/><path d="M12 10v4M12 17h.01"/>',
		'box'        => '<path d="m3.5 7.5 8.5-4 8.5 4v9l-8.5 4-8.5-4z"/><path d="m3.5 7.5 8.5 4 8.5-4M12 11.5v9"/>',
		'return'     => '<path d="M9 14 4 9l5-5"/><path d="M4 9h10a6 6 0 0 1 0 12h-3"/>',
		'tag'        => '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8.5" r="1.3"/>',
		'heart'      => '<path d="M12 20s-7.5-4.5-7.5-10A4.3 4.3 0 0 1 12 7.4 4.3 4.3 0 0 1 19.5 10c0 5.5-7.5 10-7.5 10"/>',
		'instagram'  => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.3 6.7h.01"/>',
		'youtube'    => '<rect x="2.5" y="5.5" width="19" height="13" rx="3.5"/><path d="m10.2 9.2 4.8 2.8-4.8 2.8z"/>',
		'facebook'   => '<path d="M14 21v-8h3l.5-3.5H14V7.8c0-1 .3-1.8 1.8-1.8h1.8V3a24 24 0 0 0-2.6-.1C12.4 2.9 10.6 4.5 10.6 7.4v2.1H7.6V13h3v8"/>',
		// Appliance families.
		'laundry'      => '<rect x="4" y="2.5" width="16" height="19" rx="2"/><path d="M4 7h16"/><circle cx="12" cy="14" r="4.5"/><path d="M7 4.8h.01M9.5 4.8h.01"/>',
		'dishwasher'   => '<rect x="4" y="2.5" width="16" height="19" rx="2"/><path d="M4 7h16M8 4.8h5M7 11h10M7 15h10M9 11v4M12 11v4M15 11v4"/>',
		'refrigerator' => '<rect x="5" y="2.5" width="14" height="19" rx="2"/><path d="M5 9.5h14M8 5v2.5M8 12v3"/>',
		'cooking'      => '<rect x="3.5" y="3" width="17" height="18" rx="2"/><path d="M3.5 8h17"/><rect x="7" y="11" width="10" height="7" rx="1"/><path d="M7 5.5h.01M10 5.5h.01M14 5.5h.01M17 5.5h.01"/>',
		'vacuum'       => '<path d="M14 3h2.5v12"/><path d="M16.5 15 10 19"/><rect x="3.5" y="17.5" width="9" height="3.5" rx="1.5"/><circle cx="16.5" cy="17" r="2"/>',
		'plumbing'     => '<path d="M4 9h7a3 3 0 0 1 3 3v1h4V9a5 5 0 0 0-5-5H9"/><path d="M9 2.5v3.5M6.5 6h5M16 16v1.5M16 20.5v.01"/>',
		'outdoor'      => '<path d="M3 15h13l2-6h3"/><circle cx="7" cy="18" r="2.5"/><circle cx="15" cy="18" r="2.5"/><path d="M18 9 15 3"/>',
		'tools'        => '<path d="M3 8h18v11H3zM9 8V5h6v3"/><path d="M3 12.5h18M10.5 12.5v2h3v-2"/>',
	);
	if ( ! isset( $p[ $name ] ) ) {
		$name = 'box';
	}
	return '<svg class="icon icon-' . esc_attr( $name ) . '" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p[ $name ] . '</svg>';
}

/**
 * Echo an icon.
 *
 * @param string $name Icon.
 */
function fettlebox_the_icon( $name ) {
	echo fettlebox_icon( $name ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
}

/**
 * Logo mark: a hex nut with a check through its bore (the right part, first time).
 *
 * @param int $size Pixel size.
 * @return string
 */
function fettlebox_logo_mark( $size = 40 ) {
	return '<svg class="logo-mark" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 40 40" aria-hidden="true" focusable="false">'
		. '<path d="M11.3 4.2h17.4a2.4 2.4 0 0 1 2.1 1.2l8.7 15a2.4 2.4 0 0 1 0 2.4l-8.7 15a2.4 2.4 0 0 1-2.1 1.2H11.3a2.4 2.4 0 0 1-2.1-1.2l-8.7-15a2.4 2.4 0 0 1 0-2.4l8.7-15a2.4 2.4 0 0 1 2.1-1.2z" transform="translate(0 -1.6)" fill="var(--orange,#ef5a24)"/>'
		. '<circle cx="20" cy="20" r="9.6" fill="var(--paper,#f6f4ef)"/>'
		. '<path d="m14.9 20.4 3.6 3.6 6.9-7.6" fill="none" stroke="var(--ink,#1b1f23)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>'
		. '</svg>';
}

/**
 * Brand lockup: custom logo if set, else mark + wordmark.
 */
function fettlebox_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$name = get_bloginfo( 'name' );
	$tag  = is_front_page() ? 'h1' : 'p';
	printf(
		'<%1$s class="brand"><a href="%2$s" rel="home" class="brand__link">%3$s<span class="brand__word">%4$s</span></a></%1$s>',
		tag_escape( $tag ),
		esc_url( home_url( '/' ) ),
		fettlebox_logo_mark( 36 ), // phpcs:ignore WordPress.Security.EscapeOutput
		'Fettlebox' === $name ? 'fettle<b>box</b>' : esc_html( $name )
	);
}

/**
 * Pages created by setup, keyed by role, with template fallbacks.
 *
 * @return array<string,string> key => template.
 */
function fettlebox_page_templates() {
	return array(
		'lookup'    => 'page-templates/template-model-lookup.php',
		'booking'   => 'page-templates/template-booking.php',
		'pricing'   => 'page-templates/template-pricing.php',
		'reviews'   => 'page-templates/template-reviews.php',
		'compare'   => 'page-templates/template-compare.php',
		'track'     => 'page-templates/template-track-order.php',
		'guarantee' => '',
	);
}

/**
 * URL of a store page by role ('booking', 'compare'…).
 *
 * @param string $key Role.
 * @return string
 */
function fettlebox_page_url( $key ) {
	static $cache = array();
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$url   = '';
	$pages = get_option( 'fettlebox_pages', array() );
	if ( ! empty( $pages[ $key ] ) && 'publish' === get_post_status( $pages[ $key ] ) ) {
		$url = get_permalink( $pages[ $key ] );
	}
	if ( ! $url ) {
		$map = fettlebox_page_templates();
		if ( ! empty( $map[ $key ] ) ) {
			$ids = get_posts(
				array(
					'post_type'      => 'page',
					'post_status'    => 'publish',
					'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
					'meta_value'     => $map[ $key ], // phpcs:ignore WordPress.DB.SlowDBQuery
					'posts_per_page' => 1,
					'fields'         => 'ids',
				)
			);
			$url = $ids ? get_permalink( $ids[0] ) : '';
		}
	}
	$cache[ $key ] = $url;
	return $url;
}

/**
 * Shop URL.
 *
 * @return string
 */
function fettlebox_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

/**
 * Is the companion plugin active?
 *
 * @return bool
 */
function fettlebox_has_core() {
	return function_exists( 'fettlebox_core_specs' );
}

/**
 * The visitor's saved model.
 *
 * @return string
 */
function fettlebox_my_model() {
	if ( function_exists( 'fettlebox_core_current_model' ) ) {
		return fettlebox_core_current_model();
	}
	return '';
}

/**
 * Icon key for an appliance category.
 *
 * @param WP_Term|string $term Term or slug.
 * @return string
 */
function fettlebox_appliance_icon( $term ) {
	$slug  = is_object( $term ) ? $term->slug : (string) $term;
	$known = array( 'laundry', 'dishwasher', 'refrigerator', 'cooking', 'vacuum', 'plumbing', 'outdoor', 'tools' );
	foreach ( $known as $k ) {
		if ( false !== strpos( $slug, $k ) ) {
			return $k;
		}
	}
	$aliases = array(
		'washer' => 'laundry',
		'dryer'  => 'laundry',
		'fridge' => 'refrigerator',
		'oven'   => 'cooking',
		'range'  => 'cooking',
		'faucet' => 'plumbing',
		'toilet' => 'plumbing',
		'lawn'   => 'outdoor',
		'garden' => 'outdoor',
		'tool'   => 'tools',
	);
	foreach ( $aliases as $needle => $icon ) {
		if ( false !== strpos( $slug, $needle ) ) {
			return $icon;
		}
	}
	return 'box';
}

/**
 * Appliance categories (top-level, non-empty), in menu order.
 *
 * @param bool $hide_empty Hide empty.
 * @return WP_Term[]
 */
function fettlebox_appliances( $hide_empty = true ) {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => $hide_empty,
			'exclude'    => (int) get_option( 'default_product_cat' ),
			'orderby'    => 'term_order',
		)
	);
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Difficulty meter markup.
 *
 * @param int    $level 1-3.
 * @param string $label Label.
 * @return string
 */
function fettlebox_difficulty( $level, $label = '' ) {
	$level = max( 0, min( 3, (int) $level ) );
	if ( ! $level ) {
		return '';
	}
	$out = '<span class="diff diff--' . $level . '" title="' . esc_attr( $label ) . '"><span class="diff__bars" aria-hidden="true">';
	for ( $i = 1; $i <= 3; $i++ ) {
		$out .= '<i class="' . ( $i <= $level ? 'on' : '' ) . '"></i>';
	}
	return $out . '</span><span class="diff__label">' . esc_html( $label ) . '</span></span>';
}

/**
 * Format minutes as "~30 min" / "~1 h 15".
 *
 * @param int $m Minutes.
 * @return string
 */
function fettlebox_minutes( $m ) {
	$m = (int) $m;
	if ( $m <= 0 ) {
		return '';
	}
	if ( $m < 60 ) {
		/* translators: %d: minutes */
		return sprintf( __( '~%d min', 'fettlebox' ), $m );
	}
	$h = floor( $m / 60 );
	$r = $m % 60;
	/* translators: 1: hours, 2: minutes */
	return $r ? sprintf( __( '~%1$d h %2$02d', 'fettlebox' ), $h, $r ) : sprintf( /* translators: %d: hours */ __( '~%d h', 'fettlebox' ), $h );
}

/**
 * Cart count.
 *
 * @return int
 */
function fettlebox_cart_count() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Primary menu fallback.
 */
function fettlebox_menu_fallback() {
	echo '<ul class="menu">';
	echo '<li><a href="' . esc_url( fettlebox_shop_url() ) . '">' . esc_html__( 'Shop parts', 'fettlebox' ) . '</a></li>';
	foreach ( array( 'lookup' => __( 'Model lookup', 'fettlebox' ), 'booking' => __( 'Repair help', 'fettlebox' ), 'compare' => __( 'Compare', 'fettlebox' ) ) as $k => $label ) {
		$u = fettlebox_page_url( $k );
		if ( $u ) {
			echo '<li><a href="' . esc_url( $u ) . '">' . esc_html( $label ) . '</a></li>';
		}
	}
	echo '</ul>';
}

/**
 * Footer "Shop" fallback.
 */
function fettlebox_footer_shop_fallback() {
	echo '<ul class="menu">';
	foreach ( array_slice( fettlebox_appliances(), 0, 6 ) as $t ) {
		echo '<li><a href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a></li>';
	}
	echo '<li><a href="' . esc_url( fettlebox_shop_url() ) . '">' . esc_html__( 'All parts', 'fettlebox' ) . '</a></li></ul>';
}

/**
 * Footer "Help" fallback.
 */
function fettlebox_footer_help_fallback() {
	echo '<ul class="menu">';
	foreach ( array( 'track' => __( 'Track your order', 'fettlebox' ), 'guarantee' => __( 'Fit guarantee', 'fettlebox' ), 'booking' => __( 'Book a repair call', 'fettlebox' ), 'pricing' => __( 'Pricing', 'fettlebox' ), 'reviews' => __( 'Reviews', 'fettlebox' ) ) as $k => $label ) {
		$u = fettlebox_page_url( $k );
		if ( $u ) {
			echo '<li><a href="' . esc_url( $u ) . '">' . esc_html( $label ) . '</a></li>';
		}
	}
	echo '</ul>';
}

/**
 * Newsletter form.
 *
 * @param string $source Where it is shown.
 */
function fettlebox_newsletter_form( $source = 'footer' ) {
	if ( ! fettlebox_has_core() ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification
	$ok  = isset( $_GET['subscribed'] );
	$err = isset( $_GET['sub_error'] ) ? sanitize_key( wp_unslash( $_GET['sub_error'] ) ) : '';
	// phpcs:enable
	$id = 'nl-' . sanitize_key( $source );
	?>
	<form class="newsletter" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="fettlebox_subscribe">
		<input type="hidden" name="source" value="<?php echo esc_attr( $source ); ?>">
		<?php wp_nonce_field( 'fettlebox_subscribe', '_fbsub' ); ?>
		<div class="fb-hp" aria-hidden="true"><input type="text" name="fb_website" tabindex="-1" autocomplete="off"></div>
		<label for="<?php echo esc_attr( $id ); ?>" class="screen-reader-text"><?php esc_html_e( 'Email address', 'fettlebox' ); ?></label>
		<input id="<?php echo esc_attr( $id ); ?>" type="email" name="email" required placeholder="<?php esc_attr_e( 'you@example.com', 'fettlebox' ); ?>" autocomplete="email">
		<button type="submit" class="btn btn--primary"><?php esc_html_e( 'Subscribe', 'fettlebox' ); ?></button>
		<?php if ( $ok ) : ?>
			<p class="newsletter__msg is-ok" role="status"><?php esc_html_e( 'You are on the list. First repair tip lands next month.', 'fettlebox' ); ?></p>
		<?php elseif ( $err ) : ?>
			<p class="newsletter__msg is-err" role="alert"><?php echo 'email' === $err ? esc_html__( 'That email address does not look right.', 'fettlebox' ) : esc_html__( 'Something went wrong. Please try again.', 'fettlebox' ); ?></p>
		<?php endif; ?>
	</form>
	<?php
}

/**
 * Posted-on line.
 */
function fettlebox_posted_on() {
	printf(
		'<time datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() )
	);
}

/**
 * Current request URL (for canonical / OG on archives).
 *
 * @return string
 */
function fettlebox_current_url() {
	global $wp;
	return home_url( add_query_arg( array(), trailingslashit( $wp->request ) ) );
}
