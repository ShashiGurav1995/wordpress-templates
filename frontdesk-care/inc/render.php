<?php
/** Blocks and the small helpers their templates use. Any template can be overridden by a theme in /frontdesk/{name}.php. */
defined( 'ABSPATH' ) || exit;

function fdc_template( $name, $args = array() ) {
	$file = locate_template( 'frontdesk/' . $name . '.php' );
	$file = $file ? $file : FDC_DIR . 'templates/' . $name . '.php';
	if ( ! file_exists( $file ) ) {
		return '';
	}
	ob_start();
	( static function ( $file, $a ) { include $file; } )( $file, $args );
	return ob_get_clean();
}

function fdc_icon( $name ) {
	$p = array(
		'pin'    => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.500C19 14.800 12 21 12 21Z"/><circle cx="12" cy="9.500" r="2.400"/>',
		'talk'   => '<path d="M4 5h16v11H9l-5 4V5Z"/>',
		'clock'  => '<circle cx="12" cy="12" r="8.500"/><path d="M12 7v5l3.500 2"/>',
		'check'  => '<path d="m5 12.500 4.500 4.500L19 7.500"/>',
		'cross'  => '<path d="m6.500 6.500 11 11m0-11-11 11"/>',
		'lock'   => '<rect x="5" y="10.500" width="14" height="9.500" rx="2"/><path d="M8 10.500V8a4 4 0 0 1 8 0v2.500"/>',
		'bell'   => '<path d="M6 16.500V11a6 6 0 0 1 12 0v5.500l1.500 2h-15l1.500-2ZM10 21h4"/>',
		'video'  => '<rect x="3" y="6.500" width="12" height="11" rx="2"/><path d="m15 11 6-3.500v9L15 13"/>',
		'search' => '<circle cx="10.500" cy="10.500" r="6"/><path d="m15 15 5 5"/>',
		'people' => '<circle cx="9" cy="8" r="3.300"/><path d="M3 19c.4-3.500 2.800-5.300 6-5.300s5.600 1.800 6 5.300M16 5.300a3 3 0 0 1 0 5.600M17.500 14.200c2 .6 3.200 2.200 3.500 4.800"/>',
		'badge'  => '<path d="M12 3 5 6v5.500c0 4.300 2.900 7.700 7 9.500 4.100-1.800 7-5.200 7-9.500V6l-7-3Z"/><path d="m9 11.800 2.200 2.200L15.200 10"/>',
	);
	return isset( $p[ $name ] ) ? '<svg class="fd-i" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.700" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p[ $name ] . '</svg>' : '';
}

function fdc_stars( $avg, $count = null ) {
	/* translators: %s: rating out of five */
	$o = '<span class="fd-rating"><span class="fd-stars" style="--v:' . esc_attr( $avg ) . '" role="img" aria-label="' . esc_attr( sprintf( __( '%s out of 5', 'frontdesk-care' ), number_format_i18n( $avg, 1 ) ) ) . '"></span>';
	if ( null !== $count ) {
		$o .= $count ? '<b>' . esc_html( number_format_i18n( $avg, 1 ) ) . '</b> <span class="fd-rating__n">' . esc_html( sprintf( /* translators: %s: number of reviews */ _n( '%s review', '%s reviews', $count, 'frontdesk-care' ), number_format_i18n( $count ) ) ) . '</span>' : '<span class="fd-rating__n">' . esc_html__( 'No reviews yet', 'frontdesk-care' ) . '</span>';
	}
	return $o . '</span>';
}

function fdc_photo( $id, $size = 'fdc-portrait', $attr = array() ) {
	if ( has_post_thumbnail( $id ) ) {
		return get_the_post_thumbnail( $id, $size, $attr + array( 'alt' => get_the_title( $id ), 'loading' => 'lazy' ) );
	}
	$parts = preg_split( '/\s+/', preg_replace( '/^(Dr\.?|Prof\.?)\s+/i', '', get_the_title( $id ) ) );
	$ini   = mb_substr( $parts[0], 0, 1 ) . ( count( $parts ) > 1 ? mb_substr( end( $parts ), 0, 1 ) : '' );
	return '<span class="fd-initials" aria-hidden="true">' . esc_html( mb_strtoupper( $ini ) ) . '</span>';
}

/** "From $95 a check-up". A listing can use its own unit, such as an hour or a month. */
function fdc_from( $id ) {
	$unit = fdc_meta( $id, 'unit', fdc_profile( 'price_unit' ) );
	/* translators: 1: price 2: unit */
	return wp_kses( sprintf( __( 'From <b>%1$s</b> %2$s', 'frontdesk-care' ), esc_html( fdc_price( fdc_meta( $id, 'price', '' ) ) ), esc_html( fdc_per( $unit ) ) ), array( 'b' => array() ) );
}
function fdc_per( $unit ) {
	return $unit ? ( preg_match( '/^(hour|[aeio])/i', $unit ) ? 'an ' : 'a ' ) . $unit : '';
}
function fdc_range( $term_id ) {
	$lo = get_term_meta( $term_id, 'fdc_low', true );
	$hi = get_term_meta( $term_id, 'fdc_high', true );
	return trim( fdc_price( $lo ) . ( (float) $hi > (float) $lo ? ' – ' . fdc_price( $hi ) : '' ) . ' ' . fdc_per( get_term_meta( $term_id, 'fdc_unit', true ) ) );
}

function fdc_first_term( $id, $tax ) {
	$t = get_the_terms( $id, $tax );
	return $t && ! is_wp_error( $t ) ? $t[0] : null;
}
function fdc_place( $id ) {
	$c = fdc_first_term( $id, 'fdc_city' );
	return implode( ', ', array_filter( array( fdc_meta( $id, 'area' ), $c ? $c->name : '' ) ) );
}
function fdc_sample_tag( $id ) {
	return fdc_meta( $id, 'sample', 0 ) ? '<span class="fd-sample">' . esc_html__( 'Sample', 'frontdesk-care' ) . '</span>' : '';
}
function fdc_book_url( $provider_id, $extra = array() ) {
	return fdc_page( 'book', array( 'with' => $provider_id ) + $extra );
}
function fdc_options( $tax, $selected = '', $empty = '' ) {
	$o = '<option value="">' . esc_html( $empty ) . '</option>';
	foreach ( get_terms( array( 'taxonomy' => $tax, 'hide_empty' => true ) ) as $t ) {
		$o .= '<option value="' . esc_attr( $t->slug ) . '"' . selected( $selected, $t->slug, false ) . '>' . esc_html( $t->name ) . '</option>';
	}
	return $o;
}
/** Reads directory filters from the address bar. */
function fdc_filters() {
	$f = array();
	foreach ( array( 'service', 'city', 'mode', 'max', 'q', 'sort', 'pg' ) as $k ) {
		if ( isset( $_GET[ $k ] ) && is_string( $_GET[ $k ] ) && '' !== $_GET[ $k ] ) { // phpcs:ignore WordPress.Security.NonceVerification
			$f[ $k ] = sanitize_text_field( wp_unslash( $_GET[ $k ] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
	}
	return $f;
}
function fdc_heading_level( $a ) {
	return isset( $a['level'] ) ? max( 2, min( 4, (int) $a['level'] ) ) : 3;
}

function fdc_blocks() {
	$s = array( 'type' => 'string', 'default' => '' );
	$n = function ( $d ) { return array( 'type' => 'number', 'default' => $d ); };
	return array(
		'search'    => array( 'Directory search', array( 'button' => $s ) ),
		'directory' => array( 'Provider directory', array( 'limit' => $n( 12 ), 'filters' => array( 'type' => 'boolean', 'default' => true ), 'service' => $s, 'city' => $s ) ),
		'profile'   => array( 'Provider profile', array() ),
		'classes'   => array( 'Class timetable', array( 'limit' => $n( 20 ), 'provider' => $n( 0 ), 'filters' => array( 'type' => 'boolean', 'default' => true ) ) ),
		'class'     => array( 'Class details', array() ),
		'booking'   => array( 'Booking form', array() ),
		'manage'    => array( 'My booking', array() ),
		'workspace' => array( 'Staff workspace', array() ),
		'prices'    => array( 'Price guide', array( 'limit' => $n( 0 ) ) ),
		'compare'   => array( 'Side-by-side comparison', array() ),
		'reviews'   => array( 'Reviews', array( 'limit' => $n( 6 ), 'summary' => array( 'type' => 'boolean', 'default' => true ) ) ),
		'term'      => array( 'Service or city header', array() ),
		'join'      => array( 'List your practice form', array() ),
		'crumbs'    => array( 'Breadcrumbs', array() ),
	);
}

add_action( 'init', function () {
	wp_register_style( 'frontdesk', FDC_URL . 'assets/fdc.css', array(), FDC_VERSION );
	wp_register_script( 'frontdesk', FDC_URL . 'assets/fdc.js', array(), FDC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_register_script( 'frontdesk-workspace', FDC_URL . 'assets/workspace.js', array(), FDC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_register_script( 'frontdesk-editor', FDC_URL . 'assets/editor.js', array( 'wp-blocks', 'wp-element', 'wp-server-side-render', 'wp-block-editor', 'wp-components' ), FDC_VERSION, true );
	wp_add_inline_script( 'frontdesk', 'window.frontdesk=' . wp_json_encode( array( 'api' => esc_url_raw( rest_url( 'frontdesk/v1' ) ), 'emergency' => fdc_setting( 'emergency' ) ) ) . ';', 'before' );
	$list = array();
	foreach ( fdc_blocks() as $name => $b ) {
		$list[] = array( 'name' => 'frontdesk/' . $name, 'title' => $b[0], 'attributes' => $b[1] );
		register_block_type( 'frontdesk/' . $name, array(
			'api_version'           => 3,
			'title'                 => $b[0],
			'category'              => 'widgets',
			'attributes'            => $b[1],
			'supports'              => array( 'align' => array( 'wide', 'full' ), 'html' => false ),
			'editor_script_handles' => array( 'frontdesk-editor' ),
			'style_handles'         => array( 'frontdesk' ),
			'view_script_handles'   => 'workspace' === $name ? array( 'frontdesk-workspace' ) : array( 'frontdesk' ),
			'render_callback'       => function ( $a ) use ( $name ) {
				$html = fdc_template( $name, $a );
				if ( '' === trim( $html ) ) {
					return '';
				}
				$align = empty( $a['align'] ) ? '' : ' align' . $a['align'];
				return '<div class="fd fd-' . esc_attr( $name . $align ) . '">' . $html . '</div>';
			},
		) );
	}
	wp_add_inline_script( 'frontdesk-editor', 'window.frontdeskBlocks=' . wp_json_encode( $list ) . ';', 'before' );
}, 15 );

/** Working pages hold private information or have no search value, so they stay out of search engines and page caches. */
add_action( 'template_redirect', function () {
	$pages = (array) get_option( 'fdc_pages', array() );
	foreach ( array( 'my-booking', 'workspace' ) as $k ) {
		if ( ! empty( $pages[ $k ] ) && is_page( $pages[ $k ] ) ) {
			nocache_headers();
			header( 'Referrer-Policy: no-referrer' );
			defined( 'DONOTCACHEPAGE' ) || define( 'DONOTCACHEPAGE', true );
		}
	}
} );
