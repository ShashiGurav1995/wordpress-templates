function coverlore_logo_mark( $size = 40 ) {
	return '<svg class="brand-mark" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 48 48" aria-hidden="true" focusable="false">'
		. '<rect x="5" y="5" width="41" height="41" rx="9" fill="#201e20"/>'
		. '<rect x="2" y="2" width="41" height="41" rx="9" fill="#cfcae8" stroke="#201e20" stroke-width="2.2"/>'
		. '<g class="bm-phone" transform="rotate(-12 22.5 23.5)">'
		. '<rect x="13.5" y="8.5" width="18" height="30" rx="5" fill="#f8f7f3" stroke="#201e20" stroke-width="2.2"/>'
		. '<rect x="16.4" y="11.4" width="8.6" height="8.6" rx="2.6" fill="#201e20"/>'
		. '<circle cx="18.85" cy="13.85" r="1.35" fill="#cfcae8"/><circle cx="22.55" cy="17.55" r="1.35" fill="#efb896"/>'
		. '<path d="M19.5 34.2h6" stroke="#201e20" stroke-width="1.8" stroke-linecap="round"/>'
		. '</g>'
		. '<g class="bm-orbit"><path d="M7.5 31.5c4.8 5.4 20.4 4.6 30-3.8" fill="none" stroke="#201e20" stroke-width="2" stroke-linecap="round" stroke-dasharray="5 3.4"/>'
		. '<path d="M36.6 6.2l1.5 3.9 3.9 1.5-3.9 1.5-1.5 3.9-1.5-3.9-3.9-1.5 3.9-1.5z" fill="#d9734e" stroke="#201e20" stroke-width="1.4" stroke-linejoin="round"/></g>'
		. '</svg>';
}

/**
 * Site brand (custom logo or sticker badge + two-tone wordmark + tagline).
 */
function coverlore_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$site = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Coverlore';
	printf(
		'<a class="brand" href="%1$s" rel="home" aria-label="%2$s">%3$s<span class="brand-text" aria-hidden="true"><span class="brand-word"><span class="brand-word__a">Cover</span><span class="brand-word__b">lore</span></span><span class="brand-tag">%4$s</span></span></a>',
		esc_url( home_url( '/' ) ),
		/* translators: %s: site name */
		esc_attr( sprintf( __( '%s home', 'coverlore' ), $site ) ),
		coverlore_logo_mark( 44 ), // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		esc_html__( 'Phone cases · Accessories', 'coverlore' )
	);
}
