<?php
/**
 * Theme setup.
 *
 * @package Ladlewise
 */

defined( 'ABSPATH' ) || exit;

define( 'CBT_VERSION', '1.0.0' );
define( 'CBT_PLUGIN_VERSION', '1.0.0' );

require get_template_directory() . '/inc/config.php';
require get_template_directory() . '/inc/base.php';
require get_template_directory() . '/inc/customizer.php';
if ( is_admin() ) {
	require get_template_directory() . '/inc/setup.php';
}
