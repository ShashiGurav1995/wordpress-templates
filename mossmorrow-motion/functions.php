<?php
if(!defined('ABSPATH'))exit;
function mossmorrow_motion_assets(){wp_enqueue_style('mossmorrow-parent',get_template_directory_uri().'/style.css',array(),'1.0.0');wp_enqueue_style('mossmorrow-motion',get_stylesheet_uri(),array('mossmorrow-parent'),'1.0.0');wp_enqueue_script('mossmorrow-motion',get_stylesheet_directory_uri().'/assets/motion.js',array(),'1.0.0',true);}add_action('wp_enqueue_scripts','mossmorrow_motion_assets',20);
