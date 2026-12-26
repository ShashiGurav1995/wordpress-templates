<?php
/**
 * Lampdown theme functions.
 *
 * @package lampdown
 */

defined( 'ABSPATH' ) || exit;

define( 'LAMPDOWN_VERSION', '1.0.0' );

require get_theme_file_path( 'inc/setup.php' );
require get_theme_file_path( 'inc/blocks.php' );

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'lampdown', get_theme_file_path( 'languages' ) );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
	add_editor_style( array( 'assets/css/base.css', 'assets/css/theme.css' ) );
	remove_theme_support( 'core-block-patterns' );
} );

add_action( 'wp_enqueue_scripts', function () {
	// After the booking plugin's stylesheet, so the theme can restyle it.
	$deps = wp_style_is( 'frontdesk', 'registered' ) ? array( 'frontdesk' ) : array();
	wp_enqueue_style( 'lampdown-base', get_theme_file_uri( 'assets/css/base.css' ), $deps, LAMPDOWN_VERSION );
	wp_enqueue_style( 'lampdown', get_theme_file_uri( 'assets/css/theme.css' ), array( 'lampdown-base' ), LAMPDOWN_VERSION );
	wp_enqueue_script( 'lampdown', get_theme_file_uri( 'assets/js/theme.js' ), array(), LAMPDOWN_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
} );

add_action( 'init', function () {
	register_block_pattern_category( 'lampdown', array( 'label' => 'Lampdown' ) );
	wp_register_script( 'lampdown-editor', get_theme_file_uri( 'assets/js/editor.js' ), array( 'wp-blocks', 'wp-element', 'wp-server-side-render', 'wp-block-editor' ), LAMPDOWN_VERSION, true );
	$list = array();
	foreach ( lampdown_blocks() as $name => $b ) {
		$list[] = array( 'name' => 'lampdown/' . $name, 'title' => $b[0] );
		register_block_type( 'lampdown/' . $name, array(
			'api_version'           => 3,
			'title'                 => $b[0],
			'category'              => 'theme',
			'supports'              => array( 'html' => false, 'align' => array( 'wide', 'full' ) ),
			'editor_script_handles' => array( 'lampdown-editor' ),
			'render_callback'       => $b[1],
		) );
	}
	wp_add_inline_script( 'lampdown-editor', 'window.themeBlocks=' . wp_json_encode( $list ) . ';', 'before' );
} );

/** Fills Lampdown's region-aware words ({city1}, prices, emergency number) inside patterns. */
function lampdown_word( $token ) {
	if ( function_exists( 'fdc_fill' ) ) {
		$r = fdc_regions();
		return fdc_fill( '{' . $token . '}', $r[ fdc_setting( 'region' ) ] );
	}
	$d = array( 'city1' => 'Portland', 'city2' => 'Austin', 'city3' => 'Chicago', 'city4' => 'Denver', 'emergency' => '911' );
	return isset( $d[ $token ] ) ? $d[ $token ] : ( 0 === strpos( $token, 'p:' ) ? '$' . substr( $token, 2 ) : '' );
}

/** The logo: the site's own if one is uploaded, otherwise the theme's animated mark. */
function lampdown_brand() {
	$name = get_bloginfo( 'name' );
	$logo = has_custom_logo() ? wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'medium', false, array( 'alt' => $name ) ) : file_get_contents( get_theme_file_path( 'assets/img/logo.svg' ) ) . '<span>' . esc_html( $name ) . '</span>'; // phpcs:ignore WordPress.WP.AlternativeFunctions
	return '<a class="brand" href="' . esc_url( home_url( '/' ) ) . '" rel="home"' . ( is_front_page() ? ' aria-current="page"' : '' ) . '>' . $logo . '</a>';
}

/** Icons for the browser tab until the owner sets a site icon. */
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( get_theme_file_uri( 'assets/img/icon.svg' ) ) . '" type="image/svg+xml">' . "\n";
	}
	echo '<script>document.documentElement.classList.add("js");for(const n of["pageswap","pagereveal"])addEventListener(n,e=>{const t=e.viewTransition;t&&[t.ready,t.finished].forEach(p=>p.catch(()=>{}))});</script>' . "\n";
}, 2 );

/**
 * Wide tables scroll sideways on phones, so they must be reachable by keyboard.
 */
add_filter(
	'render_block_core/table',
	function ( $html ) {
		$t = new WP_HTML_Tag_Processor( $html );
		if ( $t->next_tag( 'figure' ) ) {
			$t->set_attribute( 'tabindex', '0' );
			$t->set_attribute( 'role', 'region' );
			$t->set_attribute( 'aria-label', __( 'Table', 'lampdown' ) );
		}
		return $t->get_updated_html();
	}
);
