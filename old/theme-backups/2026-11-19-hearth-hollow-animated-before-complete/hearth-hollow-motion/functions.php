<?php
if ( ! defined( 'ABSPATH' ) ) exit;
function hearth_hollow_motion_assets() { $parent = wp_get_theme( get_template() ); wp_enqueue_style( 'hearth-hollow-parent', get_template_directory_uri() . '/style.css', array(), $parent->get( 'Version' ) ); wp_enqueue_style( 'hearth-hollow-motion', get_stylesheet_uri(), array( 'hearth-hollow-parent' ), '1.0.0' ); wp_enqueue_script( 'hearth-hollow-motion', get_stylesheet_directory_uri() . '/assets/js/motion.js', array(), '1.0.0', true ); }
add_action( 'wp_enqueue_scripts', 'hearth_hollow_motion_assets', 20 );
