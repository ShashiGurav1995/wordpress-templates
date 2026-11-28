<?php
if(!defined('ABSPATH'))exit;
/*
 * The parent theme enqueues get_stylesheet_uri() as "fableboard", which in a
 * child theme points at this child's style.css (so the parent CSS never loaded
 * first and the child CSS loaded twice). Re-point that handle at the parent
 * stylesheet and load the motion layer after it.
 */
function fableboard_motion_assets(){
	wp_deregister_style('fableboard');
	wp_enqueue_style('fableboard',get_template_directory_uri().'/style.css',array('fableboard-fonts'),'1.0.1');
	wp_enqueue_style('fableboard-motion',get_stylesheet_uri(),array('fableboard'),'1.0.1');
	wp_enqueue_script('fableboard-motion',get_stylesheet_directory_uri().'/assets/motion.js',array(),'1.0.1',true);
}
add_action('wp_enqueue_scripts','fableboard_motion_assets',20);
