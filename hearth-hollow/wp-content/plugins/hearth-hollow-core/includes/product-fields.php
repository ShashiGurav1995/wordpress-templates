<?php
/**
 * Product editor fields (badge, origin, tasting notes, brew guide) and the "Origin & brew" tab.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function hearth_hollow_core_fields() {
	woocommerce_wp_text_input( array( 'id' => '_hearth_badge', 'label' => __( 'Product badge', 'hearth-hollow-core' ), 'description' => __( 'Examples: New roast, Limited lot, Fan favorite.', 'hearth-hollow-core' ), 'desc_tip' => true ) );
	woocommerce_wp_text_input( array( 'id' => '_hearth_origin', 'label' => __( 'Origin / grower', 'hearth-hollow-core' ), 'description' => __( 'Examples: Nariño, Colombia or Uji, Japan.', 'hearth-hollow-core' ), 'desc_tip' => true ) );
	woocommerce_wp_text_input( array( 'id' => '_hearth_notes', 'label' => __( 'Tasting notes', 'hearth-hollow-core' ), 'description' => __( 'Examples: Apricot · honey · black tea.', 'hearth-hollow-core' ), 'desc_tip' => true ) );
	woocommerce_wp_text_input( array( 'id' => '_hearth_brew', 'label' => __( 'Brew guide', 'hearth-hollow-core' ), 'description' => __( 'Examples: Best as pour-over, 94°C water, 1:16 ratio.', 'hearth-hollow-core' ), 'desc_tip' => true ) );
	woocommerce_wp_checkbox( array( 'id' => '_hearth_subscribable', 'label' => __( 'Offer as subscription', 'hearth-hollow-core' ), 'description' => __( 'List this product in the subscription builder.', 'hearth-hollow-core' ) ) );
}
add_action( 'woocommerce_product_options_general_product_data', 'hearth_hollow_core_fields' );

function hearth_hollow_core_save( $post_id ) {
	foreach ( array( '_hearth_badge', '_hearth_origin', '_hearth_notes', '_hearth_brew' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
	}
	update_post_meta( $post_id, '_hearth_subscribable', isset( $_POST['_hearth_subscribable'] ) ? 'yes' : 'no' );
}
add_action( 'woocommerce_process_product_meta', 'hearth_hollow_core_save' );

function hearth_hollow_core_tabs( $tabs ) {
	global $product;
	if ( ! $product ) return $tabs;
	if ( get_post_meta( $product->get_id(), '_hearth_origin', true ) || get_post_meta( $product->get_id(), '_hearth_brew', true ) ) {
		$tabs['hearth_hollow'] = array( 'title' => __( 'Origin & brew', 'hearth-hollow-core' ), 'priority' => 24, 'callback' => 'hearth_hollow_core_tab' );
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'hearth_hollow_core_tabs' );

function hearth_hollow_core_tab() {
	global $product;
	$origin = get_post_meta( $product->get_id(), '_hearth_origin', true );
	$notes  = get_post_meta( $product->get_id(), '_hearth_notes', true );
	$brew   = get_post_meta( $product->get_id(), '_hearth_brew', true );
	echo '<h2>' . esc_html__( 'The details in your cup', 'hearth-hollow-core' ) . '</h2>';
	if ( $origin ) echo '<p><strong>' . esc_html__( 'Origin: ', 'hearth-hollow-core' ) . '</strong>' . esc_html( $origin ) . '</p>';
	if ( $notes ) echo '<p><strong>' . esc_html__( 'Tasting notes: ', 'hearth-hollow-core' ) . '</strong>' . esc_html( $notes ) . '</p>';
	if ( $brew ) echo '<p class="hearth-note"><strong>' . esc_html__( 'Brew guide', 'hearth-hollow-core' ) . '</strong>' . esc_html( $brew ) . '</p>';
}

/** Short summary under the price on single product pages: notes + origin + subscribe link. */
function hearth_hollow_core_single_summary() {
	global $product;
	if ( ! $product ) return;
	$notes  = get_post_meta( $product->get_id(), '_hearth_notes', true );
	$origin = get_post_meta( $product->get_id(), '_hearth_origin', true );
	if ( $notes || $origin ) {
		echo '<ul class="hh-product-facts">';
		if ( $notes ) echo '<li><span>' . esc_html__( 'Tastes like', 'hearth-hollow-core' ) . '</span>' . esc_html( $notes ) . '</li>';
		if ( $origin ) echo '<li><span>' . esc_html__( 'Grown in', 'hearth-hollow-core' ) . '</span>' . esc_html( $origin ) . '</li>';
		echo '</ul>';
	}
	if ( hearth_hollow_core_is_subscribable( $product ) ) {
		$page = get_page_by_path( 'subscriptions' );
		if ( $page ) {
			$url = add_query_arg( 'product', $product->get_id(), get_permalink( $page ) ) . '#build';
			printf(
				'<p class="hh-subscribe-link"><a href="%s">%s</a></p>',
				esc_url( $url ),
				esc_html( sprintf( __( 'Subscribe & save %d%% — delivered on your rhythm →', 'hearth-hollow-core' ), (int) hearth_hollow_core_setting( 'sub_discount' ) ) )
			);
		}
	}
}
add_action( 'woocommerce_single_product_summary', 'hearth_hollow_core_single_summary', 25 );

function hearth_hollow_core_is_subscribable( $product ) {
	if ( ! $product || ! $product->is_type( 'simple' ) || ! $product->is_purchasable() ) return false;
	return 'yes' === get_post_meta( $product->get_id(), '_hearth_subscribable', true );
}
