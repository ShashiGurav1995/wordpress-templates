function brimloop_logo_mark( $size = 40 ) {
	return '<svg class="brand-mark" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 48 48" aria-hidden="true" focusable="false">'
		. '<rect x="1.5" y="1.5" width="45" height="45" rx="15" fill="#173b36"/>'
		. '<rect x="1.5" y="1.5" width="45" height="22" rx="15" fill="#ffffff" opacity=".06"/>'
		. '<g class="bm-loop"><circle cx="24" cy="26" r="14" fill="none" stroke="#f8f2dc" stroke-width="2.6" stroke-dasharray="72 16" stroke-linecap="round" transform="rotate(-62 24 26)"/>'
		. '<path d="M15.45 18.93l1.24-4.97-5.12-.11" fill="none" stroke="#f8f2dc" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></g>'
		. '<path d="M24 17.2s7.2 7.7 7.2 12.4a7.2 7.2 0 01-14.4 0c0-4.7 7.2-12.4 7.2-12.4z" fill="#d7ff7a"/>'
		. '<path d="M20.6 30a3.5 3.5 0 003.2 3.3" fill="none" stroke="#173b36" stroke-width="1.7" stroke-linecap="round"/>'
		. '<path class="bm-leaf" d="M24.6 12.6c-.4-3.8 1.9-6.6 5.9-7.3-.1 4-2.3 6.7-5.9 7.3z" fill="#9fd67f"/>'
		. '<path d="M24.6 12.6c1.2-1.8 2.6-3.2 4.3-4.4" fill="none" stroke="#173b36" stroke-width="1" stroke-linecap="round"/>'
		. '</svg>';
}

/**
 * Site brand (custom logo or refill badge + two-tone wordmark + tagline).
 */
function brimloop_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$site = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Brimloop';
	printf(
		'<a class="brand" href="%1$s" rel="home" aria-label="%2$s">%3$s<span class="brand-text" aria-hidden="true"><span class="brand-word"><span class="brand-word__a">Brim</span><span class="brand-word__b">loop</span></span><span class="brand-tag">%4$s</span></span></a>',
		esc_url( home_url( '/' ) ),
		/* translators: %s: site name */
		esc_attr( sprintf( __( '%s home', 'brimloop' ), $site ) ),
		brimloop_logo_mark( 44 ), // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		esc_html__( 'Refill store · Zero waste', 'brimloop' )
	);
}
