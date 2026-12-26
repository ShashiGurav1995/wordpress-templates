<?php
defined( 'ABSPATH' ) || exit;
if ( ! post_type_exists( 'fdc_class' ) ) {
	return;
}
$f    = ! empty( $a['filters'] ) ? fdc_filters() : array();
$args = array( 'post_type' => 'fdc_class', 'numberposts' => (int) $a['limit'], 'meta_query' => array(), 'tax_query' => array() ); // phpcs:ignore WordPress.DB.SlowDBQuery
if ( ! empty( $a['provider'] ) ) {
	$args['meta_query'][] = array( 'key' => '_fdc_provider', 'value' => (int) $a['provider'] );
}
if ( ! empty( $f['mode'] ) ) {
	$args['meta_query'][] = array( 'key' => '_fdc_mode', 'value' => sanitize_key( $f['mode'] ) );
}
foreach ( array( 'service' => 'fdc_service', 'city' => 'fdc_city' ) as $k => $tax ) {
	if ( is_tax( $tax ) ) {
		$f[ $k ] = get_queried_object()->slug;
	}
	if ( ! empty( $f[ $k ] ) ) {
		$args['tax_query'][] = array( 'taxonomy' => $tax, 'field' => 'slug', 'terms' => sanitize_title( $f[ $k ] ) );
	}
}
$rows = array();
foreach ( get_posts( $args ) as $c ) {
	$d      = fdc_class_dates( $c->ID, 2 );
	$rows[] = array( $c, $d );
}
usort( $rows, function ( $x, $y ) { return strcmp( $x[1][0]['iso'], $y[1][0]['iso'] ); } );
$modes = fdc_profile( 'modes' );
?>
<div data-fd="classes">
<?php if ( ! empty( $a['filters'] ) ) : ?>
	<form class="fd-filters" aria-label="<?php esc_attr_e( 'Filters', 'frontdesk-care' ); ?>">
		<p class="fd-field"><label for="fd-c-s"><?php echo esc_html( ucfirst( fdc_profile( 'service' )['one'] ) ); ?></label><select id="fd-c-s" name="service"><?php echo fdc_options( 'fdc_service', isset( $f['service'] ) ? $f['service'] : '', __( 'All', 'frontdesk-care' ) ); // phpcs:ignore ?></select></p>
		<p class="fd-field"><label for="fd-c-c"><?php echo esc_html( ucfirst( fdc_profile( 'city' )['one'] ) ); ?></label><select id="fd-c-c" name="city"><?php echo fdc_options( 'fdc_city', isset( $f['city'] ) ? $f['city'] : '', __( 'All', 'frontdesk-care' ) ); // phpcs:ignore ?></select></p>
		<p class="fd-field"><label for="fd-c-m"><?php esc_html_e( 'How', 'frontdesk-care' ); ?></label><select id="fd-c-m" name="mode"><option value=""><?php esc_html_e( 'Any way', 'frontdesk-care' ); ?></option><?php foreach ( $modes as $k => $l ) : ?><option value="<?php echo esc_attr( $k ); ?>" <?php selected( isset( $f['mode'] ) ? $f['mode'] : '', $k ); ?>><?php echo esc_html( $l ); ?></option><?php endforeach; ?></select></p>
		<button class="fd-btn fd-btn--quiet"><?php esc_html_e( 'Show results', 'frontdesk-care' ); ?></button>
	</form>
<?php endif; ?>
<ol class="fd-timetable">
<?php
foreach ( $rows as $row ) :
	list( $c, $d ) = $row;
	$n    = $d[0];
	$pid  = (int) fdc_meta( $c->ID, 'provider', 0 );
	$from = (int) fdc_meta( $c->ID, 'from', 0 );
	$to   = (int) fdc_meta( $c->ID, 'to', 0 );
	$wk   = (int) fdc_meta( $c->ID, 'weeks', 1 );
	$bits = array_filter( array( isset( $modes[ fdc_meta( $c->ID, 'mode' ) ] ) ? $modes[ fdc_meta( $c->ID, 'mode' ) ] : '', fdc_meta( $c->ID, 'place' ), fdc_meta( $c->ID, 'level' ), $from ? sprintf( /* translators: 1: week 2: week */ __( 'Weeks %1$d to %2$d', 'frontdesk-care' ), $from, $to ) : '' ) );
	?>
	<li class="fd-class" data-from="<?php echo (int) $from; ?>" data-to="<?php echo (int) $to; ?>">
		<p class="fd-class__when"><b><?php echo esc_html( $n['label'] ); ?></b><span><?php echo esc_html( $n['time'] ); ?></span></p>
		<div class="fd-class__what"><h3><a href="<?php echo esc_url( get_permalink( $c ) ); ?>"><?php echo esc_html( $c->post_title ); ?></a> <?php echo fdc_sample_tag( $c->ID ); // phpcs:ignore ?></h3>
			<p><?php echo esc_html( sprintf( /* translators: 1: minutes 2: name */ __( '%1$d min with %2$s', 'frontdesk-care' ), (int) fdc_meta( $c->ID, 'minutes', 60 ), get_the_title( $pid ) ) . ( $wk > 1 ? ', ' . sprintf( /* translators: %d: weeks */ __( '%d weekly sessions', 'frontdesk-care' ), $wk ) : '' ) ); ?></p>
			<ul class="fd-tags"><?php foreach ( $bits as $b ) : ?><li><?php echo esc_html( $b ); ?></li><?php endforeach; ?></ul></div>
		<div class="fd-class__book"><p><b><?php echo esc_html( fdc_price( fdc_meta( $c->ID, 'price', '' ) ) ); ?></b> <span class="fd-left<?php echo $n['left'] <= 3 ? ' is-low' : ''; ?>"><?php echo esc_html( $n['left'] ? sprintf( /* translators: %d: places */ _n( '%d place left', '%d places left', $n['left'], 'frontdesk-care' ), $n['left'] ) : __( 'Full', 'frontdesk-care' ) ); ?></span></p>
			<a class="fd-btn" href="<?php echo esc_url( fdc_page( 'book', array( 'class' => $c->ID, 'at' => $n['left'] ? $n['iso'] : $d[1]['iso'] ) ) ); ?>"><?php echo esc_html( $n['left'] ? __( 'Book', 'frontdesk-care' ) : __( 'Book the next one', 'frontdesk-care' ) ); ?></a></div>
	</li>
<?php endforeach; ?>
</ol>
<?php if ( ! $rows ) : ?><div class="fd-empty"><p><?php echo esc_html( wp_count_posts( 'fdc_class' )->publish ? __( 'Nothing matches those filters. Try another format or city.', 'frontdesk-care' ) : __( 'No classes are listed yet. Check back soon.', 'frontdesk-care' ) ); ?></p></div><?php endif; ?>
</div>
