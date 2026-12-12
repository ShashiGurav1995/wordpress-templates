<?php
/**
 * Search form. Searches products when WooCommerce is active.
 *
 * @package Sayhold
 */

$sh_id = wp_unique_id( 'sh-s-' );
?>
<form role="search" method="get" class="sh-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $sh_id ); ?>"><?php esc_html_e( 'Search for', 'sayhold' ); ?></label>
	<?php sayhold_the_icon( 'search', 20 ); ?>
	<input type="search" id="<?php echo esc_attr( $sh_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search gifts: walnut, wedding, voice note…', 'sayhold' ); ?>">
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="sh-btn sh-btn--sm"><?php esc_html_e( 'Search', 'sayhold' ); ?></button>
</form>
