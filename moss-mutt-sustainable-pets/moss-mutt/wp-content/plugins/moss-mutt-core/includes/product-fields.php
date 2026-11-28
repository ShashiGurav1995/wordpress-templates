<?php
/**
 * Product-level sustainability fields (Impact badge, Material highlight, Eco score, Care tip)
 * and where they show on the storefront.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function mmc_product_field_defs() {
	return array(
		'_moss_badge'    => array( __( 'Impact badge', 'moss-mutt-core' ), __( 'Examples: Low-waste pick, Best seller, Rescue favorite.', 'moss-mutt-core' ) ),
		'_moss_material' => array( __( 'Material highlight', 'moss-mutt-core' ), __( 'Examples: Recycled webbing · Brass hardware.', 'moss-mutt-core' ) ),
		'_moss_score'    => array( __( 'Eco score / claim', 'moss-mutt-core' ), __( 'Example: Made with 78% recycled materials.', 'moss-mutt-core' ) ),
		'_moss_care'     => array( __( 'Care tip', 'moss-mutt-core' ), __( 'Example: Hand-wash cool, air dry.', 'moss-mutt-core' ) ),
	);
}

add_action( 'woocommerce_product_options_general_product_data', 'moss_mutt_core_product_fields' );
function moss_mutt_core_product_fields() {
	echo '<div class="options_group">';
	foreach ( mmc_product_field_defs() as $id => $def ) {
		woocommerce_wp_text_input( array( 'id' => $id, 'label' => $def[0], 'description' => $def[1], 'desc_tip' => true ) );
	}
	echo '</div>';
}

add_action( 'woocommerce_admin_process_product_object', 'moss_mutt_core_save_product_fields' );
function moss_mutt_core_save_product_fields( $product ) {
	foreach ( array_keys( mmc_product_field_defs() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WC verifies the product save nonce.
			$product->update_meta_data( $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}

add_filter( 'woocommerce_product_tabs', 'moss_mutt_core_product_tabs' );
function moss_mutt_core_product_tabs( $tabs ) {
	global $product;
	if ( ! $product ) return $tabs;
	if ( $product->get_meta( '_moss_score' ) || $product->get_meta( '_moss_material' ) ) {
		$tabs['moss_materials'] = array( 'title' => __( 'Materials & impact', 'moss-mutt-core' ), 'priority' => 24, 'callback' => 'moss_mutt_core_product_tab' );
	}
	return $tabs;
}

function moss_mutt_core_product_tab() {
	global $product;
	$score    = $product->get_meta( '_moss_score' );
	$material = $product->get_meta( '_moss_material' );
	$care     = $product->get_meta( '_moss_care' );
	echo '<h2>' . esc_html__( 'A closer look', 'moss-mutt-core' ) . '</h2>';
	if ( $material ) echo '<p><strong>' . esc_html__( 'Made with: ', 'moss-mutt-core' ) . '</strong>' . esc_html( $material ) . '</p>';
	if ( $score ) echo '<p class="moss-impact"><strong>' . esc_html__( 'Better choice', 'moss-mutt-core' ) . '</strong>' . esc_html( $score ) . '</p>';
	if ( $care ) echo '<p><strong>' . esc_html__( 'Care: ', 'moss-mutt-core' ) . '</strong>' . esc_html( $care ) . '</p>';
	$pct = (float) mmc_setting( 'impact_percent' );
	echo '<p>' . esc_html( sprintf( __( 'Designed for the everyday adventures that make pet life so good. Care for it well and keep it in the pack for longer — and %s%% of your order goes to a rescue partner you choose at checkout.', 'moss-mutt-core' ), rtrim( rtrim( number_format( $pct, 2 ), '0' ), '.' ) ) ) . '</p>';
}

// Single product: badge + material line beside the price.
add_action( 'woocommerce_single_product_summary', 'mmc_single_product_highlights', 15 );
function mmc_single_product_highlights() {
	global $product;
	if ( ! $product ) return;
	$badge    = $product->get_meta( '_moss_badge' );
	$material = $product->get_meta( '_moss_material' );
	$score    = $product->get_meta( '_moss_score' );
	if ( ! $badge && ! $material && ! $score ) return;
	echo '<div class="mm-highlights">';
	if ( $badge ) echo '<span class="mm-pill">' . esc_html( $badge ) . '</span>';
	if ( $material ) echo '<span class="mm-material">' . esc_html( $material ) . '</span>';
	if ( $score ) echo '<p class="mm-score">' . esc_html( $score ) . '</p>';
	echo '</div>';
}

// Shop loop: material line under the title.
add_action( 'woocommerce_after_shop_loop_item_title', 'mmc_loop_material', 4 );
function mmc_loop_material() {
	global $product;
	if ( $product && ( $m = $product->get_meta( '_moss_material' ) ) ) {
		echo '<div class="mm-loop-material">' . esc_html( $m ) . '</div>';
	}
}
