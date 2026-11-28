<?php
/**
 * Coverlore Motion – animated child theme for Coverlore.
 *
 * @package CoverloreMotion
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'COVERLORE_MOTION_VERSION', '1.0.0' );

/**
 * Assets.
 *
 * The parent enqueues its stylesheet with get_stylesheet_uri(), which in a child theme
 * points at this (empty) style.css. Re-point the "coverlore" handle at the parent file so
 * the parent CSS loads exactly once, then layer the motion CSS/JS on top. Runs at 20:
 * after the parent (10), before the brand/nav module (30), which lists "coverlore-motion"
 * as a dependency when it is registered.
 */
function coverlore_motion_assets() {
	$parent = wp_get_theme( get_template() );
	$styles = wp_styles();
	if ( isset( $styles->registered['coverlore'] ) ) {
		$styles->registered['coverlore']->src = get_template_directory_uri() . '/style.css';
		$styles->registered['coverlore']->ver = $parent->get( 'Version' );
	}

	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();

	wp_enqueue_style(
		'coverlore-motion',
		$uri . '/assets/css/motion.css',
		array( 'coverlore' ),
		COVERLORE_MOTION_VERSION . '.' . filemtime( $dir . '/assets/css/motion.css' )
	);
	wp_enqueue_script(
		'coverlore-motion',
		$uri . '/assets/js/motion.js',
		array(),
		COVERLORE_MOTION_VERSION . '.' . filemtime( $dir . '/assets/js/motion.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'coverlore_motion_assets', 20 );

/**
 * Flag JS early so reveal styles only hide content when the script will run
 * (no-JS visitors and crawlers see everything immediately).
 */
function coverlore_motion_js_flag() {
	echo "<script>document.documentElement.classList.add('cm-js');</script>\n";
}
add_action( 'wp_head', 'coverlore_motion_js_flag', 1 );

/**
 * Body class hook for the motion layer.
 *
 * @param array $classes Classes.
 * @return array
 */
function coverlore_motion_body_class( $classes ) {
	$classes[] = 'cl-motion';
	return $classes;
}
add_filter( 'body_class', 'coverlore_motion_body_class' );

/**
 * Scroll progress line (purely decorative).
 */
function coverlore_motion_progress() {
	echo '<div class="cm-progress" aria-hidden="true"><span></span></div>';
}
add_action( 'wp_body_open', 'coverlore_motion_progress', 1 );

/**
 * Carry the parent's Customizer settings and menu locations over the first time the
 * child theme is activated, so switching themes does not blank the header and footer.
 */
function coverlore_motion_inherit_mods() {
	if ( get_option( 'coverlore_motion_mods_copied' ) ) {
		return;
	}
	$parent_mods = get_option( 'theme_mods_' . get_template() );
	if ( is_array( $parent_mods ) ) {
		$mine = get_theme_mods();
		$mine = is_array( $mine ) ? $mine : array();
		update_option( 'theme_mods_' . get_stylesheet(), array_merge( $parent_mods, array_filter( $mine ) ) );
	}
	update_option( 'coverlore_motion_mods_copied', 1 );
}
add_action( 'after_switch_theme', 'coverlore_motion_inherit_mods' );
