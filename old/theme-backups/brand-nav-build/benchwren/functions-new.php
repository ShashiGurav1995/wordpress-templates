function benchwren_logo_mark( $size = 40 ) {
	$hex = '24,1.6 43.4,12.8 43.4,35.2 24,46.4 4.6,35.2 4.6,12.8';
	return '<svg class="brand-mark" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 48 48" aria-hidden="true" focusable="false">'
		. '<polygon points="' . $hex . '" fill="#2f5d50" stroke="#c9a24a" stroke-width="1.4" stroke-linejoin="round"/>'
		. '<polygon points="24,1.6 43.4,12.8 24,24 4.6,12.8" fill="#ffffff" opacity=".07"/>'
		. '<polygon points="24,5.7 39.8,14.85 39.8,33.15 24,42.3 8.2,33.15 8.2,14.85" fill="none" stroke="#fbf7ef" stroke-width="1" stroke-dasharray="2.2 2" opacity=".45"/>'
		. '<g class="bm-bird"><g transform="translate(9.6 7.6) scale(.6)">'
		. '<polygon points="7,9 15.5,25 19.5,21" fill="#c9a24a"/>'
		. '<polygon points="15.5,25 19.5,21 28,17 31,26" fill="#e0562b"/>'
		. '<polygon points="28,17 35.5,15.5 38.5,21 31,26" fill="#f07a50"/>'
		. '<polygon points="38,18.6 44,20.4 38.5,21.6" fill="#fbf7ef"/>'
		. '<polygon points="15.5,25 31,26 26.5,34.5 19,33" fill="#f1a27f"/>'
		. '<circle cx="34.4" cy="19" r="1.4" fill="#1d2a24"/>'
		. '<path d="M21.5 33.6l-.8 4.4M26.2 34.2l.9 3.8" stroke="#fbf7ef" stroke-width="1.6" stroke-linecap="round"/>'
		. '<rect x="5" y="38" width="38" height="3.4" rx="1.7" fill="#fbf7ef"/>'
		. '<rect x="9" y="40" width="3" height="6" rx="1" fill="#fbf7ef"/><rect x="36" y="40" width="3" height="6" rx="1" fill="#fbf7ef"/>'
		. '</g></g>'
		. '</svg>';
}

/**
 * Site brand (custom logo or hex badge + two-tone wordmark + tagline).
 */
function benchwren_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$site = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Benchwren';
	printf(
		'<a class="brand" href="%1$s" rel="home" aria-label="%2$s">%3$s<span class="brand-text" aria-hidden="true"><span class="brand-word"><span class="brand-word__a">Bench</span><span class="brand-word__b">wren</span></span><span class="brand-tag">%4$s</span></span></a>',
		esc_url( home_url( '/' ) ),
		/* translators: %s: site name */
		esc_attr( sprintf( __( '%s home', 'benchwren' ), $site ) ),
		benchwren_logo_mark( 44 ), // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		esc_html__( 'Hobby kits · Build-alongs', 'benchwren' )
	);
}
