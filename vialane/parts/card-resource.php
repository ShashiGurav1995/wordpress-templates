<?php
/**
 * Test row with its tube.
 *
 * @package Vialane
 */

$vialane_id   = get_the_ID();
$vialane_from = vialane_from( $vialane_id );
$vialane_fast = (int) cpk_meta( $vialane_id, 'fasting', 0 );
?>
<article class="test cap-<?php echo esc_attr( sanitize_title( cpk_meta( $vialane_id, 'cap', 'Red' ) ) ); ?>">
	<div class="test__tube"><?php vialane_tube( cpk_meta( $vialane_id, 'cap', 'Red' ) ); ?></div>
	<div><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p class="test__alias"><?php echo esc_html( cpk_meta( $vialane_id, 'alias' ) ); ?></p><p><?php echo esc_html( get_the_excerpt() ); ?></p>
	<p class="test__need"><?php echo $vialane_fast ? /* translators: %d: hours */ esc_html( sprintf( __( 'Fast for about %d hours', 'vialane' ), $vialane_fast ) ) : esc_html__( 'No fasting', 'vialane' ); ?>, <?php /* translators: %d: hours */ echo esc_html( sprintf( __( 'report in %d hours', 'vialane' ), (int) cpk_meta( $vialane_id, 'report', 24 ) ) ); ?></p></div>
	<?php if ( '' !== $vialane_from ) : ?>
		<p class="test__price"><span><?php esc_html_e( 'from', 'vialane' ); ?></span> <?php echo esc_html( cpk_money( $vialane_from ) ); ?></p>
	<?php endif; ?>
</article>
