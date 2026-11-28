<?php
/**
 * Search form (searches products when WooCommerce is active).
 *
 * @package Benchwren
 */

$benchwren_sid = wp_unique_id( 'search-' );
?>
<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $benchwren_sid ); ?>"><?php esc_html_e( 'Search kits', 'benchwren' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $benchwren_sid ); ?>" name="s" placeholder="<?php esc_attr_e( 'Search ship models, orreries, embroidery…', 'benchwren' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button class="button" type="submit"><?php benchwren_the_icon( 'search' ); ?><span><?php esc_html_e( 'Search', 'benchwren' ); ?></span></button>
</form>
