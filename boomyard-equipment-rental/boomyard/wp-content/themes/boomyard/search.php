<?php
/**
 * Search results. Instrument searches use the instrument archive with its filters.
 *
 * @package Boomyard
 */

if ( function_exists( 'boomyard_listing' ) && ( is_post_type_archive( 'by_listing' ) || is_tax( array( 'by_category', 'by_make' ) ) ) ) {
	require get_template_directory() . '/archive-by_listing.php';
	return;
}
if ( function_exists( 'boomyard_listing' ) && ( is_post_type_archive( 'by_service' ) || is_tax( 'by_skill' ) ) ) {
	require get_template_directory() . '/archive-by_service.php';
	return;
}
require get_template_directory() . '/index.php';
