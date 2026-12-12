<?php
/**
 * Search results. Instrument searches use the instrument archive with its filters.
 *
 * @package Resonest
 */

if ( function_exists( 'resonest_listing' ) && ( is_post_type_archive( 'rn_listing' ) || is_tax( array( 'rn_family', 'rn_brand' ) ) ) ) {
	require get_template_directory() . '/archive-rn_listing.php';
	return;
}
if ( function_exists( 'resonest_listing' ) && ( is_post_type_archive( 'rn_service' ) || is_tax( 'rn_skill' ) ) ) {
	require get_template_directory() . '/archive-rn_service.php';
	return;
}
require get_template_directory() . '/index.php';
