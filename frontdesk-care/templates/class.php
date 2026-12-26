<?php
defined( 'ABSPATH' ) || exit;
$id = get_the_ID();
if ( 'fdc_class' !== get_post_type( $id ) ) {
	return;
}
$dates = fdc_class_dates( $id, 4 );
$pid   = (int) fdc_meta( $id, 'provider', 0 );
$modes = fdc_profile( 'modes' );
$from  = (int) fdc_meta( $id, 'from', 0 );
$facts = array_filter( array(
	'clock'  => sprintf( /* translators: 1: minutes 2: sessions */ __( '%1$d minutes, %2$s', 'frontdesk-care' ), (int) fdc_meta( $id, 'minutes', 60 ), (int) fdc_meta( $id, 'weeks', 1 ) > 1 ? sprintf( /* translators: %d: weeks */ __( '%d weekly sessions', 'frontdesk-care' ), (int) fdc_meta( $id, 'weeks', 1 ) ) : __( 'one session', 'frontdesk-care' ) ),
	'pin'    => implode( ', ', array_filter( array( isset( $modes[ fdc_meta( $id, 'mode' ) ] ) ? $modes[ fdc_meta( $id, 'mode' ) ] : '', fdc_meta( $id, 'place' ) ) ) ),
	'people' => sprintf( /* translators: %d: places */ __( 'Up to %d people', 'frontdesk-care' ), (int) fdc_meta( $id, 'capacity', 10 ) ),
	'badge'  => $from ? sprintf( /* translators: 1: week 2: week */ __( 'Suits weeks %1$d to %2$d of pregnancy', 'frontdesk-care' ), $from, (int) fdc_meta( $id, 'to', 40 ) ) : fdc_meta( $id, 'level' ),
) );
?>
<div class="fd-profile__body">
	<div class="fd-profile__text">
		<h1><?php the_title(); ?> <?php echo fdc_sample_tag( $id ); // phpcs:ignore ?></h1>
		<ul class="fd-facts"><?php foreach ( $facts as $i => $t ) : ?><li><?php echo fdc_icon( $i ); // phpcs:ignore ?><?php echo esc_html( $t ); ?></li><?php endforeach; ?></ul>
		<?php echo has_post_thumbnail( $id ) ? '<div class="fd-class__photo">' . get_the_post_thumbnail( $id, 'large' ) . '</div>' : ''; // phpcs:ignore ?>
		<section><?php echo wp_kses_post( wpautop( get_post_field( 'post_content', $id ) ) ); ?></section>
		<?php if ( $pid ) : ?><section><h2><?php esc_html_e( 'Who leads it', 'frontdesk-care' ); ?></h2><?php echo fdc_template( 'card', array( 'id' => $pid, 'compare' => false ) ); // phpcs:ignore ?></section><?php endif; ?>
	</div>
	<aside class="fd-panel fd-profile__book"><h2><?php esc_html_e( 'Dates', 'frontdesk-care' ); ?></h2><p class="fd-card__price"><b><?php echo esc_html( fdc_price( fdc_meta( $id, 'price', '' ) ) ); ?></b></p>
		<ul class="fd-dates"><?php foreach ( $dates as $d ) : ?><li><span><b><?php echo esc_html( $d['label'] ); ?></b> <?php echo esc_html( $d['time'] ); ?></span><?php if ( $d['left'] ) : ?><a class="fd-btn" href="<?php echo esc_url( fdc_page( 'book', array( 'class' => $id, 'at' => $d['iso'] ) ) ); ?>"><?php echo esc_html( sprintf( /* translators: %d: places */ __( 'Book, %d left', 'frontdesk-care' ), $d['left'] ) ); ?></a><?php else : ?><span class="fd-left is-low"><?php esc_html_e( 'Full', 'frontdesk-care' ); ?></span><?php endif; ?></li><?php endforeach; ?></ul>
	</aside>
</div>
