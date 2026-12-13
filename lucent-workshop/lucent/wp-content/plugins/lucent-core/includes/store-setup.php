<?php
defined( 'ABSPATH' ) || exit;

/** Create the store pages without replacing any editor content. */
function lucent_core_setup_store() {
	lucent_core_install_tables();
	lucent_core_seed_workshops();
	$pages = array(
		'workshops'      => array( 'Workshops', '[lucent_workshop_list] [lucent_workshop_booking]' ),
		'contact'        => array( 'Contact us', '[lucent_contact]' ),
		'order-tracking' => array( 'Track an order', '[woocommerce_order_tracking]' ),
		'journal'        => array( 'Journal', '' ),
	);
	foreach ( $pages as $slug => list( $title, $content ) ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'    => 'page',
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_content' => $content,
			'post_status'  => 'publish',
		) );
		if ( 'journal' === $slug && $id && ! get_option( 'page_for_posts' ) ) {
			update_option( 'page_for_posts', $id );
		}
	}
	if ( class_exists( 'WC_Coupon' ) && ! wc_get_coupon_id_by_code( 'letter10' ) ) {
		$coupon = new WC_Coupon();
		$coupon->set_code( 'letter10' );
		$coupon->set_discount_type( 'percent' );
		$coupon->set_amount( 10 );
		$coupon->set_usage_limit_per_user( 1 );
		$coupon->save();
	}
}
