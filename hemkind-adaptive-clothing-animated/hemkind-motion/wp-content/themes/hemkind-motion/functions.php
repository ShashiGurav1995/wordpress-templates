<?php
/**
 * Hemkind theme bootstrap.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HEMKIND_VERSION', '1.1.1' );
define( 'HEMKIND_DIR', get_template_directory() );
define( 'HEMKIND_URI', get_template_directory_uri() );

require HEMKIND_DIR . '/inc/setup.php';
require HEMKIND_DIR . '/inc/data.php';
require HEMKIND_DIR . '/inc/template-tags.php';
require HEMKIND_DIR . '/inc/illustrations.php';
require HEMKIND_DIR . '/inc/customizer.php';
require HEMKIND_DIR . '/inc/seo.php';
require HEMKIND_DIR . '/inc/motion.php';

if ( class_exists( 'WooCommerce' ) ) {
	require HEMKIND_DIR . '/inc/woocommerce.php';
}
