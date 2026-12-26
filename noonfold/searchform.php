<?php
/**
 * Search form.
 *
 * @package Noonfold
 */

$noonfold_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $noonfold_id ); ?>"><?php esc_html_e( 'Search the site', 'noonfold' ); ?></label>
	<div><input type="search" id="<?php echo esc_attr( $noonfold_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>"><button class="btn" type="submit"><?php esc_html_e( 'Search', 'noonfold' ); ?></button></div>
</form>
