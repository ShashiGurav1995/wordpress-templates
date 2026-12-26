<?php
/**
 * A need or a drive, as one row.
 *
 * @package Nearvein
 */

$nearvein_id    = get_the_ID();
$nearvein_need  = 'Need' === cpk_meta( $nearvein_id, 'kind' );
$nearvein_date  = cpk_meta( $nearvein_id, 'date' );
$nearvein_units = max( 1, (int) cpk_meta( $nearvein_id, 'units', 1 ) );
$nearvein_done  = min( $nearvein_units, (int) cpk_meta( $nearvein_id, 'filled', 0 ) );
$nearvein_past  = $nearvein_date && $nearvein_date < current_time( 'Y-m-d' );
?>
<article class="row row--<?php echo $nearvein_need ? 'need' : 'drive'; ?><?php echo $nearvein_past ? ' is-past' : ''; ?>">
	<div class="row__lead">
		<?php if ( $nearvein_need ) : ?>
			<strong class="row__group"><?php echo esc_html( str_replace( '-', '−', cpk_meta( $nearvein_id, 'group' ) ) ); ?></strong>
		<?php else : ?>
			<time datetime="<?php echo esc_attr( $nearvein_date ); ?>"><strong><?php echo esc_html( mysql2date( 'j', $nearvein_date ) ); ?></strong><?php echo esc_html( mysql2date( 'M', $nearvein_date ) ); ?></time>
		<?php endif; ?>
	</div>
	<div class="row__what">
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( cpk_meta( $nearvein_id, 'venue' ) ); ?></p>
		<?php cpk_sample_tag( $nearvein_id ); ?>
	</div>
	<p class="row__when"><?php echo $nearvein_past ? esc_html__( 'Closed', 'nearvein' ) : esc_html( ( $nearvein_need ? mysql2date( 'D j M', $nearvein_date ) . ', ' : mysql2date( 'l', $nearvein_date ) . ', ' ) . strtolower( cpk_meta( $nearvein_id, 'time' ) ) ); ?></p>
	<div class="row__fill" role="img" aria-label="<?php /* translators: 1: done, 2: total */ echo esc_attr( sprintf( $nearvein_need ? __( '%1$d of %2$d units promised', 'nearvein' ) : __( '%1$d of %2$d places booked', 'nearvein' ), $nearvein_done, $nearvein_units ) ); ?>">
		<span class="tube"><i style="--f:<?php echo esc_attr( round( $nearvein_done / $nearvein_units, 3 ) ); ?>"></i></span>
		<span><?php /* translators: 1: done, 2: total */ echo esc_html( sprintf( $nearvein_need ? __( '%1$d of %2$d units', 'nearvein' ) : __( '%1$d of %2$d booked', 'nearvein' ), $nearvein_done, $nearvein_units ) ); ?></span>
	</div>
</article>
