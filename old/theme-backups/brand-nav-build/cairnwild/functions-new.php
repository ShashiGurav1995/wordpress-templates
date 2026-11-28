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
 * Output brand (custom logo or trail-patch mark + two-tone wordmark + tagline).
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
