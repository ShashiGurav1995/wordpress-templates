<?php
/**
 * Search form.
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$weftmark_sid = wp_unique_id( 'wm-s-' );
?>
<form role="search" method="get" class="wm-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $weftmark_sid ); ?>"><?php esc_html_e( 'Search for:', 'weftmark' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $weftmark_sid ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search pieces, regions, crafts…', 'weftmark' ); ?>">
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="wm-btn wm-btn--small"><?php esc_html_e( 'Search', 'weftmark' ); ?></button>
</form>
