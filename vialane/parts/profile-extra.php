<?php
/**
 * Price list on a lab page.
 *
 * @package Vialane
 */

$vialane_prices = array_filter( (array) cpk_meta( get_the_ID(), 'prices', array() ), 'is_numeric' );
if ( ! $vialane_prices ) {
	return;
}
?>
<h2><?php esc_html_e( 'Prices', 'vialane' ); ?></h2>
<table class="cpk-table pricelist"><thead><tr><th><?php esc_html_e( 'Test', 'vialane' ); ?></th><th><?php esc_html_e( 'Fasting', 'vialane' ); ?></th><th><?php esc_html_e( 'Price', 'vialane' ); ?></th></tr></thead><tbody>
	<?php foreach ( $vialane_prices as $vialane_id => $vialane_price ) : ?>
		<?php if ( 'publish' === get_post_status( $vialane_id ) ) : ?>
			<tr><td><span class="dot cap-<?php echo esc_attr( sanitize_title( cpk_meta( $vialane_id, 'cap', 'Red' ) ) ); ?>"></span><a href="<?php echo esc_url( get_permalink( $vialane_id ) ); ?>"><?php echo esc_html( get_the_title( $vialane_id ) ); ?></a></td><td><?php echo (int) cpk_meta( $vialane_id, 'fasting', 0 ) ? esc_html( (int) cpk_meta( $vialane_id, 'fasting' ) . ' h' ) : esc_html__( 'None', 'vialane' ); ?></td><td><?php echo esc_html( cpk_money( $vialane_price ) ); ?></td></tr>
		<?php endif; ?>
	<?php endforeach; ?>
</tbody></table>
