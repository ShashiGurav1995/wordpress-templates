<?php $GLOBALS['FB_ADMIN']=true; require __DIR__.'/fb-boot.php'; wp_set_current_user(1); global $wpdb;
foreach ( wc_get_orders( array( 'billing_email' => 'test-guest@example.com', 'limit' => -1 ) ) as $o ) {
	$o->update_status( 'cancelled', 'E2E test order' ); // restores stock + coupon usage
	$o->delete( true ); echo "deleted order ", $o->get_id(), "\n";
}
$c = new WC_Coupon( 'WELCOME10' ); echo "WELCOME10 usage now ", $c->get_usage_count(), "\n";
foreach ( array( 'bookings', 'messages', 'subscribers' ) as $t ) {
	echo $t, ' removed ', $wpdb->query( $wpdb->prepare( 'DELETE FROM ' . fableboard_table( $t ) . ' WHERE email = %s', 'test-guest@example.com' ) ), "\n";
	$wpdb->query( 'ALTER TABLE ' . fableboard_table( $t ) . ' AUTO_INCREMENT = 1' );
}
foreach ( array( 13, 15 ) as $id ) { $p = wc_get_product( $id ); echo $p->get_name(), ' stock ', var_export( $p->get_stock_quantity(), true ), ' sales ', $p->get_total_sales(), "\n"; }
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_fb\_rl\_%' OR option_name LIKE '\_transient\_timeout\_fb\_rl\_%'" );
WP_Session_Tokens::get_instance(1)->destroy_all(); echo "admin test sessions cleared\n";
