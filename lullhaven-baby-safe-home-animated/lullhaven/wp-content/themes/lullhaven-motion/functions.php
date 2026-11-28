<?php
/**
 * Lullhaven theme bootstrap.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

define( 'LULLHAVEN_VERSION', '1.1.0' );
define( 'LULLHAVEN_DIR', get_template_directory() );
define( 'LULLHAVEN_URI', get_template_directory_uri() );

require LULLHAVEN_DIR . '/inc/setup.php';
require LULLHAVEN_DIR . '/inc/template-tags.php';
require LULLHAVEN_DIR . '/inc/customizer.php';
require LULLHAVEN_DIR . '/inc/enqueue.php';
require LULLHAVEN_DIR . '/inc/motion.php';

if ( class_exists( 'WooCommerce' ) ) {
	require LULLHAVEN_DIR . '/inc/woocommerce.php';
}
