<?php
/**
 * Search form.
 *
 * @package Resonest
 */

$rn_sid = wp_unique_id( 'rn-s-' );
?>
<form role="search" method="get" class="rn-searchform" action="<?php echo esc_url( function_exists( 'resonest_listing' ) ? get_post_type_archive_link( 'rn_listing' ) : home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $rn_sid ); ?>" class="screen-reader-text"><?php esc_html_e( 'Search', 'resonest' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $rn_sid ); ?>" name="s" value="<?php echo get_search_query(); ?>" placeholder="<?php esc_attr_e( 'Search instruments', 'resonest' ); ?>">
	<button type="submit" class="rn-btn rn-btn--primary"><?php esc_html_e( 'Search', 'resonest' ); ?></button>
</form>
