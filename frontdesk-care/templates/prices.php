<?php
defined( 'ABSPATH' ) || exit;
$terms = get_terms( array( 'taxonomy' => 'fdc_service', 'hide_empty' => false, 'number' => (int) $a['limit'], 'meta_key' => 'fdc_order', 'orderby' => 'meta_value_num' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
$top   = 1;
foreach ( $terms as $t ) {
	$top = max( $top, (float) get_term_meta( $t->term_id, 'fdc_high', true ) );
}
// A square-root scale keeps small prices readable next to large ones.
$at = function ( $v ) use ( $top ) { return round( 100 * sqrt( max( 0, $v ) / $top ), 1 ); };
?>
<div class="fd-pricelist" data-fd="prices">
<?php
foreach ( $terms as $t ) :
	$lo = (float) get_term_meta( $t->term_id, 'fdc_low', true );
	$hi = (float) get_term_meta( $t->term_id, 'fdc_high', true );
	$m  = get_term_meta( $t->term_id, 'fdc_minutes', true );
	?>
	<div class="fd-price">
		<h3><a href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a></h3>
		<p class="fd-price__v"><?php echo esc_html( fdc_range( $t->term_id ) ); ?></p>
		<div class="fd-price__bar" aria-hidden="true"><i style="--a:<?php echo esc_attr( $at( $lo ) ); ?>%;--b:<?php echo esc_attr( $at( $hi ) ); ?>%"></i></div>
		<p class="fd-price__why"><?php echo esc_html( implode( ' ', array_filter( array( $m ? sprintf( /* translators: %s: minutes */ __( 'About %s minutes.', 'frontdesk-care' ), $m ) : '', get_term_meta( $t->term_id, 'fdc_affects', true ) ) ) ) ); ?></p>
	</div>
<?php endforeach; ?>
</div>
