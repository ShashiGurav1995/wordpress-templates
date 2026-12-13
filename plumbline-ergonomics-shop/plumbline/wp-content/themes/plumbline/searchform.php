<?php
/**
 * Search form (searches products when WooCommerce is active).
 *
 * @package Plumbline
 */

$plumbline_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $plumbline_id ); ?>"><?php esc_html_e( 'Search for:', 'plumbline' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $plumbline_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search the shop…', 'plumbline' ); ?>">
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="button"><?php esc_html_e( 'Search', 'plumbline' ); ?></button>
</form>
