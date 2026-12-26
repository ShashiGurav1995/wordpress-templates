<?php
defined( 'ABSPATH' ) || exit;
$c = fdc_crumbs();
if ( count( $c ) < 2 ) {
	return;
}
$last = array_pop( $c );
?>
<nav aria-label="<?php esc_attr_e( 'Breadcrumbs', 'frontdesk-care' ); ?>"><ol><?php foreach ( $c as $i ) : ?><li><a href="<?php echo esc_url( $i[1] ); ?>"><?php echo esc_html( $i[0] ); ?></a></li><?php endforeach; ?><li aria-current="page"><?php echo esc_html( $last[0] ); ?></li></ol></nav>
