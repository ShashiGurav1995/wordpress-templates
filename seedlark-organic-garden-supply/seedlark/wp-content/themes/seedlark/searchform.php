<?php
/**
 * Search form — searches the product catalogue when WooCommerce is active.
 *
 * @package Seedlark
 */

$seedlark_sid = 'sl-search-' . wp_unique_id();
?>
<form class="sl-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $seedlark_sid ); ?>"><?php esc_html_e( 'Search', 'seedlark' ); ?></label>
	<input id="<?php echo esc_attr( $seedlark_sid ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search organic supplies…', 'seedlark' ); ?>">
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit"><?php echo seedlark_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'seedlark' ); ?></span></button>
</form>
