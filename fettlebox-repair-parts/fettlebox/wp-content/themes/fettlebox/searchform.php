<?php
/**
 * Search form.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$fb_sid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="head-search" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="margin:12px auto 0">
	<label for="<?php echo esc_attr( $fb_sid ); ?>" class="screen-reader-text"><?php esc_html_e( 'Search', 'fettlebox' ); ?></label>
	<input id="<?php echo esc_attr( $fb_sid ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search guides and parts', 'fettlebox' ); ?>">
	<button type="submit" class="btn"><?php fettlebox_the_icon( 'search' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'fettlebox' ); ?></span></button>
</form>
