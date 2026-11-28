<?php
/**
 * Search form (product search when WooCommerce is active).
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$crumbwright_sid = wp_unique_id( 'cw-s-' );
?>
<form role="search" method="get" class="cw-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $crumbwright_sid ); ?>"><?php esc_html_e( 'Search for:', 'crumbwright' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $crumbwright_sid ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search ingredients…', 'crumbwright' ); ?>">
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="cw-btn cw-btn--small"><?php esc_html_e( 'Search', 'crumbwright' ); ?></button>
</form>
