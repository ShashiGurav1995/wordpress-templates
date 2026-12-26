<?php
/**
 * Strip with the groups centres need now.
 *
 * @package Nearvein
 */

if ( ! nearvein_portal() ) {
	return;
}
$nearvein_needs = nearvein_needs();
if ( ! $nearvein_needs ) {
	return;
}
?>
<div class="now"><div class="wrap"><span><?php esc_html_e( 'Needed now', 'nearvein' ); ?></span>
	<ul><?php foreach ( array_unique( array_map( function ( $n ) { return cpk_meta( $n->ID, 'group' ); }, $nearvein_needs ) ) as $nearvein_g ) : ?><li><a href="<?php echo esc_url( nearvein_url( 'cpk_resource', array( 'f_group' => $nearvein_g ) ) ); ?>"><?php echo esc_html( str_replace( '-', '−', $nearvein_g ) ); ?></a></li><?php endforeach; ?></ul>
</div></div>
