<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/* The parent enqueues its own style.css as `hearth-hollow`; the child only adds its motion layer on top. */
function hearth_hollow_motion_assets() {
	$ver = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'hearth-hollow-motion', get_stylesheet_uri(), array( 'hearth-hollow' ), $ver );
	wp_enqueue_script( 'hearth-hollow-motion', get_stylesheet_directory_uri() . '/assets/js/motion.js', array(), $ver, true );
}
add_action( 'wp_enqueue_scripts', 'hearth_hollow_motion_assets', 20 );

/* Flag motion support before first paint so reveal states never flash (skipped for reduced motion and no-JS). */
function hearth_hollow_motion_flag() {
	echo "<script>if(!window.matchMedia||!matchMedia('(prefers-reduced-motion: reduce)').matches){document.documentElement.classList.add('hh-motion')}</script>\n";
}
add_action( 'wp_head', 'hearth_hollow_motion_flag', 1 );
