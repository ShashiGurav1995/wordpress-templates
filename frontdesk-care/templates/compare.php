<?php
defined( 'ABSPATH' ) || exit;
$ids = isset( $_GET['ids'] ) ? array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['ids'] ) ) ) ) ) : array(); // phpcs:ignore WordPress.Security.NonceVerification
$ids = array_slice( array_values( array_filter( $ids, function ( $i ) { return 'fdc_provider' === get_post_type( $i ) && 'publish' === get_post_status( $i ); } ) ), 0, 4 );
$auto = ! $ids;
if ( $auto ) {
	$ids = get_posts( array( 'post_type' => 'fdc_provider', 'numberposts' => 3, 'fields' => 'ids', 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
}
if ( ! $ids ) {
	return;
}
$modes = fdc_profile( 'modes' );
$rows  = array(
	__( 'Rating', 'frontdesk-care' )    => function ( $i ) { $r = fdc_rating( $i ); return fdc_stars( $r['avg'], $r['count'] ); },
	__( 'Price from', 'frontdesk-care' ) => function ( $i ) { return '<b>' . esc_html( fdc_price( fdc_meta( $i, 'price', '' ) ) ) . '</b> ' . esc_html( fdc_per( fdc_meta( $i, 'unit', fdc_profile( 'price_unit' ) ) ) ); },
	__( 'Next free time', 'frontdesk-care' ) => function ( $i ) { $s = fdc_next_slots( $i, 1 ); return $s ? '<a class="fd-slot" href="' . esc_url( fdc_book_url( $i, array( 'at' => $s[0]['iso'] ) ) ) . '"><span>' . esc_html( $s[0]['day'] ) . '</span> <b>' . esc_html( $s[0]['label'] ) . '</b></a>' : esc_html__( 'None soon', 'frontdesk-care' ); },
	__( 'Where', 'frontdesk-care' )      => function ( $i ) { return esc_html( fdc_place( $i ) ); },
	__( 'How', 'frontdesk-care' )        => function ( $i ) use ( $modes ) { return esc_html( implode( ', ', array_intersect_key( $modes, array_flip( (array) fdc_meta( $i, 'modes', array() ) ) ) ) ); },
	__( 'Languages', 'frontdesk-care' )  => function ( $i ) { return esc_html( fdc_meta( $i, 'languages' ) ); },
	__( 'Practising since', 'frontdesk-care' ) => function ( $i ) { return esc_html( fdc_meta( $i, 'since' ) ); },
);
foreach ( (array) fdc_profile( 'features' ) as $k => $l ) {
	$rows[ $l ] = function ( $i ) use ( $k ) {
		$y = in_array( $k, (array) fdc_meta( $i, 'features', array() ), true );
		return '<span class="fd-yn ' . ( $y ? 'is-yes' : 'is-no' ) . '">' . fdc_icon( $y ? 'check' : 'cross' ) . ( $y ? esc_html__( 'Yes', 'frontdesk-care' ) : esc_html__( 'No', 'frontdesk-care' ) ) . '</span>';
	};
}
?>
<?php if ( $auto ) : ?><p class="fd-note"><?php echo wp_kses( sprintf( /* translators: 1: link open 2: link close */ __( 'Showing the first three. %1$sPick your own from the directory%2$s by ticking “Compare”.', 'frontdesk-care' ), '<a href="' . esc_url( get_post_type_archive_link( 'fdc_provider' ) ) . '">', '</a>' ), array( 'a' => array( 'href' => array() ) ) ); ?></p><?php endif; ?>
<div class="fd-scroll" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Comparison table', 'frontdesk-care' ); ?>">
<table class="fd-compare__table">
	<thead><tr><td></td><?php foreach ( $ids as $i ) : ?><th scope="col"><span class="fd-compare__photo"><?php echo fdc_photo( $i, 'thumbnail', array( 'alt' => '' ) ); // phpcs:ignore ?></span><a href="<?php echo esc_url( get_permalink( $i ) ); ?>"><?php echo esc_html( get_the_title( $i ) ); ?></a> <?php echo fdc_sample_tag( $i ); // phpcs:ignore ?></th><?php endforeach; ?></tr></thead>
	<tbody><?php foreach ( $rows as $l => $fn ) : ?><tr><th scope="row"><?php echo esc_html( $l ); ?></th><?php foreach ( $ids as $i ) : ?><td><?php echo $fn( $i ); // phpcs:ignore ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
	<tfoot><tr><td></td><?php foreach ( $ids as $i ) : ?><td><a class="fd-btn" href="<?php echo esc_url( fdc_book_url( $i ) ); ?>"><?php esc_html_e( 'See times', 'frontdesk-care' ); ?></a></td><?php endforeach; ?></tr></tfoot>
</table></div>
