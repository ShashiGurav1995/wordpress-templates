<?php
/**
 * Search form (searches products when WooCommerce is active).
 *
 * @package Brimloop
 */

$brimloop_sid = wp_unique_id( 'search-' );
?>
<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $brimloop_sid ); ?>"><?php esc_html_e( 'Search products', 'brimloop' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $brimloop_sid ); ?>" name="s" placeholder="<?php esc_attr_e( 'Search surface spray, dish soap, refills…', 'brimloop' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button class="button" type="submit"><?php brimloop_the_icon( 'search' ); ?><span><?php esc_html_e( 'Search', 'brimloop' ); ?></span></button>
</form>
