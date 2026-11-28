<?php
if(!defined('ABSPATH'))exit;
function orrisi_motion_assets(){wp_enqueue_style('orrisi-parent',get_template_directory_uri().'/style.css',array(),'1.0.0');wp_enqueue_style('orrisi-motion',get_stylesheet_uri(),array('orrisi-parent'),'1.0.0');wp_enqueue_script('orrisi-motion',get_stylesheet_directory_uri().'/assets/motion.js',array(),'1.0.0',true);}add_action('wp_enqueue_scripts','orrisi_motion_assets',20);
