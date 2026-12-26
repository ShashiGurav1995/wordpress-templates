<?php
defined( 'ABSPATH' ) || exit;
$id           = (int) $args['id'];
list( $a, $n ) = lce_rating( $id );
$q            = count( lce_lines( $id, 'questions' ) );
?>
<article class="lce-card set"><div class="lce-card__visual"><?php lce_tpl( 'visual', array( 'id' => $id ) ); ?></div>
	<div class="lce-card__body"><h3 class="lce-card__title"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></h3><p><?php echo esc_html( sprintf( /* translators: %d: questions */ _n( '%d question', '%d questions', $q, 'warmchair' ), $q ) . ( lce_term( $id, 'level' ) ? ', ' . strtolower( lce_term( $id, 'level' ) ) : '' ) ); ?></p></div>
	<div class="lce-card__foot"><strong class="lce-price"><?php echo esc_html( lce_money( lce_meta( $id, 'price', 0 ) ) ); ?></strong><?php echo lce_stars( $a, $n ); // phpcs:ignore ?><a class="set__try" href="<?php echo esc_url( add_query_arg( 'set', $id, wmc_link( 'simulator' ) ) ); ?>"><?php esc_html_e( 'Try it', 'warmchair' ); ?><span class="screen-reader-text"> <?php echo esc_html( get_the_title( $id ) ); ?></span></a><button type="button" class="lce-cmp" data-compare="<?php echo (int) $id; ?>" data-title="<?php echo esc_attr( get_the_title( $id ) ); ?>" aria-pressed="false"><?php esc_html_e( 'Compare', 'warmchair' ); ?></button></div>
</article>
