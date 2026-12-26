<?php
defined( 'ABSPATH' ) || exit;
$id           = (int) $args['id'];
list( $a, $n ) = lce_rating( $id );
$ch           = count( lce_lessons( $id ) );
$live         = lce_live( $id );
?>
<article class="lce-card show"><div class="lce-card__visual"><?php lce_tpl( 'visual', array( 'id' => $id ) ); ?></div>
	<h3 class="lce-card__title"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></h3>
	<p><?php echo esc_html( sprintf( /* translators: %d: chapters */ _n( '%d chapter', '%d chapters', $ch, 'houselights' ), $ch ) . ( $live ? ', ' . sprintf( /* translators: %s: date */ __( 'live on %s', 'houselights' ), lce_date( $live[0]['ts'], 'j M' ) ) : '' ) ); ?></p>
	<div class="lce-card__foot"><strong class="lce-price"><?php echo esc_html( lce_money( lce_meta( $id, 'price', 0 ) ) ); ?></strong><?php echo lce_stars( $a, $n ); // phpcs:ignore ?><button type="button" class="lce-cmp" data-compare="<?php echo (int) $id; ?>" data-title="<?php echo esc_attr( get_the_title( $id ) ); ?>" aria-pressed="false"><?php esc_html_e( 'Compare', 'houselights' ); ?></button></div>
</article>
