<?php
/**
 * Search form.
 *
 * @package Pairloom
 */

$pl_id = 'pl-s-' . wp_unique_id();
?>
<form role="search" method="get" class="pl-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $pl_id ); ?>"><?php esc_html_e( 'Search for:', 'pairloom' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $pl_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search Pairs and stories', 'pairloom' ); ?>">
	<button type="submit" class="pl-btn pl-btn--dark"><?php esc_html_e( 'Search', 'pairloom' ); ?></button>
</form>
