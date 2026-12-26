<?php
/**
 * Search form.
 *
 * @package Papertuck
 */

$papertuck_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $papertuck_id ); ?>"><?php esc_html_e( 'Search the site', 'papertuck' ); ?></label>
	<div><input type="search" id="<?php echo esc_attr( $papertuck_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>"><button class="btn" type="submit"><?php esc_html_e( 'Search', 'papertuck' ); ?></button></div>
</form>
