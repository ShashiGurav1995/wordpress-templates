<?php
/**
 * Search form.
 *
 * @package Boomyard
 */

$by_sid = wp_unique_id( 'by-s-' );
?>
<form role="search" method="get" class="by-searchform" action="<?php echo esc_url( function_exists( 'boomyard_listing' ) ? get_post_type_archive_link( 'by_listing' ) : home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $by_sid ); ?>" class="screen-reader-text"><?php esc_html_e( 'Search', 'boomyard' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $by_sid ); ?>" name="s" value="<?php echo get_search_query(); ?>" placeholder="<?php esc_attr_e( 'Search instruments', 'boomyard' ); ?>">
	<button type="submit" class="by-btn by-btn--primary"><?php esc_html_e( 'Search', 'boomyard' ); ?></button>
</form>
