<?php
/**
 * Search form.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

$lh_id = wp_unique_id( 'lh-s-' );
?>
<form role="search" method="get" class="lh-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $lh_id ); ?>" class="screen-reader-text"><?php esc_html_e( 'Search for:', 'lullhaven-motion' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $lh_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search the store…', 'lullhaven-motion' ); ?>">
	<button type="submit" class="button lh-btn lh-btn--primary"><?php esc_html_e( 'Search', 'lullhaven-motion' ); ?></button>
</form>
