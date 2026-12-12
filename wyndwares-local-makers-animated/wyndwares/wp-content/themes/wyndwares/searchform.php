<?php
/**
 * Search form.
 *
 * @package Wyndwares
 */

$wynd_sid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $wynd_sid ); ?>"><?php esc_html_e( 'Search', 'wyndwares' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $wynd_sid ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search makers, listings and guides', 'wyndwares' ); ?>">
	<button class="btn btn--primary" type="submit"><?php esc_html_e( 'Search', 'wyndwares' ); ?></button>
</form>
