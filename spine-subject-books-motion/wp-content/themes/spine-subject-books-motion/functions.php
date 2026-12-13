<?php
if ( ! defined( 'ABSPATH' ) ) exit;
function spine_subject_motion_assets() {
  wp_dequeue_style( 'spine-subject' );
  wp_enqueue_style( 'spine-subject-base', get_template_directory_uri() . '/style.css', array( 'spine-subject-fonts' ), '1.0.0' );
  wp_enqueue_style( 'spine-subject-motion', get_stylesheet_uri(), array( 'spine-subject-base' ), '1.0.0' );
  wp_enqueue_script( 'spine-subject-motion', get_stylesheet_directory_uri() . '/assets/js/motion.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'spine_subject_motion_assets', 20 );
