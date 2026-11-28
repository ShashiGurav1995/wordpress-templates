<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/*
 * The original parent theme enqueued get_stylesheet_uri() as "fableboard",
 * which in a child theme points at this child's style.css. Re-point that
 * handle at the parent stylesheet (harmless now that the parent does it
 * itself) and load the motion layer after it.
 */
function fableboard_motion_assets() {
	$parent = wp_get_theme( get_template() )->get( 'Version' );
	$child  = wp_get_theme()->get( 'Version' );
	wp_deregister_style( 'fableboard' );
	wp_enqueue_style( 'fableboard', get_template_directory_uri() . '/style.css', array( 'fableboard-fonts' ), $parent );
	wp_enqueue_style( 'fableboard-motion', get_stylesheet_uri(), array( 'fableboard' ), $child );
	wp_enqueue_script( 'fableboard-motion', get_stylesheet_directory_uri() . '/assets/motion.js', array(), $child, true );
}
add_action( 'wp_enqueue_scripts', 'fableboard_motion_assets', 20 );

/* Mark the document before first paint so scroll reveals never flash. */
function fableboard_motion_flag() {
	echo "<script>if(!matchMedia('(prefers-reduced-motion: reduce)').matches)document.documentElement.classList.add('fb-motion');</script>\n";
}
add_action( 'wp_head', 'fableboard_motion_flag', 1 );
