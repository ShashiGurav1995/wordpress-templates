<?php
if ( ! defined( 'ABSPATH' ) ) exit;
function morrow_bath_motion_assets() {
  wp_dequeue_style( 'morrow-bath' );
  wp_enqueue_style( 'morrow-bath-base', get_template_directory_uri() . '/style.css', array( 'morrow-fonts' ), '1.0.0' );
  wp_enqueue_style( 'morrow-bath-motion', get_stylesheet_uri(), array( 'morrow-bath-base' ), '1.0.0' );
  wp_enqueue_script( 'morrow-bath-motion', get_stylesheet_directory_uri() . '/assets/js/motion.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'morrow_bath_motion_assets', 20 );
