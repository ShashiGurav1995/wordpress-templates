<?php
if ( ! defined( 'ABSPATH' ) ) exit;
function luma_lore_motion_assets() { $parent = wp_get_theme( get_template() ); wp_enqueue_style( 'luma-lore-parent', get_template_directory_uri() . '/style.css', array(), $parent->get( 'Version' ) ); wp_enqueue_style( 'luma-lore-motion', get_stylesheet_uri(), array( 'luma-lore-parent' ), '1.0.0' ); wp_enqueue_script( 'luma-lore-motion', get_stylesheet_directory_uri() . '/assets/js/motion.js', array(), '1.0.0', true ); }
add_action( 'wp_enqueue_scripts', 'luma_lore_motion_assets', 20 );
