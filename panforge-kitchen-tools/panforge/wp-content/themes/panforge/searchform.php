<?php
/**
 * Search form (product search when WooCommerce is active).
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$panforge_sid = wp_unique_id( 'pf-s-' );
?>
<form role="search" method="get" class="pf-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $panforge_sid ); ?>"><?php esc_html_e( 'Search for:', 'panforge' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $panforge_sid ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search tools…', 'panforge' ); ?>">
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="pf-btn pf-btn--small"><?php esc_html_e( 'Search', 'panforge' ); ?></button>
</form>
