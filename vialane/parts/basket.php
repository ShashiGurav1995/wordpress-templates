<?php
/**
 * Pick tests, see labs ranked by total.
 *
 * @package Vialane
 */

$vialane_data = vialane_prices();
$vialane_pre  = array_filter( array_map( 'absint', explode( ',', cpk_filter_value( 'tests' ) ) ) );
$vialane_ids  = array_keys( $vialane_data['tests'] );
if ( ! $vialane_pre ) {
	$vialane_pre = array_filter( array( $vialane_ids[0] ?? 0, $vialane_ids[2] ?? 0, $vialane_ids[4] ?? 0 ) );
}
?>
<div class="basket" data-basket="<?php echo esc_attr( wp_json_encode( $vialane_data ) ); ?>" data-currency="<?php echo esc_attr( cpk_setting( 'currency' ) ); ?>" data-book="<?php echo esc_url( vialane_url( 'book' ) ); ?>">
	<fieldset class="basket__tests"><legend><?php esc_html_e( 'Tests', 'vialane' ); ?></legend>
		<?php foreach ( $vialane_data['tests'] as $vialane_id => $vialane_t ) : ?>
			<label class="tick cap-<?php echo esc_attr( $vialane_t['cap'] ); ?>"><input type="checkbox" value="<?php echo (int) $vialane_id; ?>"<?php checked( in_array( $vialane_id, $vialane_pre, true ) ); ?>><span><?php echo esc_html( $vialane_t['title'] ); ?></span></label>
		<?php endforeach; ?>
		<label class="homebox"><input type="checkbox" data-home> <?php esc_html_e( 'Collect the sample at home', 'vialane' ); ?></label>
	</fieldset>
	<div class="basket__out">
		<p class="basket__sum" aria-live="polite"></p>
		<ol class="ranks"></ol>
		<p class="basket__fast"></p>
	</div>
	<noscript><p><?php esc_html_e( 'The comparison needs JavaScript. Every test page lists its prices without it.', 'vialane' ); ?></p></noscript>
</div>
