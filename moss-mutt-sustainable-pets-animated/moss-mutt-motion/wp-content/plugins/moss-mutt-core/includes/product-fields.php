<?php
/**
 * Product sustainability fields (impact badge, material highlight, eco claim),
 * the "Materials & impact" tab, and where they show on the storefront.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function moss_mutt_core_product_fields() {
	woocommerce_wp_text_input( array( 'id' => '_moss_badge', 'label' => __( 'Impact badge', 'moss-mutt-core' ), 'description' => __( 'Examples: Low-waste pick, Best seller, Rescue favorite.', 'moss-mutt-core' ), 'desc_tip' => true ) );
	woocommerce_wp_text_input( array( 'id' => '_moss_material', 'label' => __( 'Material highlight', 'moss-mutt-core' ), 'description' => __( 'Examples: Recycled webbing · Brass hardware.', 'moss-mutt-core' ), 'desc_tip' => true ) );
	woocommerce_wp_text_input( array( 'id' => '_moss_score', 'label' => __( 'Eco score / claim', 'moss-mutt-core' ), 'description' => __( 'Example: Made with 78% recycled materials.', 'moss-mutt-core' ), 'desc_tip' => true ) );
	woocommerce_wp_textarea_input( array( 'id' => '_moss_care', 'label' => __( 'Care & end of life', 'moss-mutt-core' ), 'description' => __( 'How to clean, repair and finally recycle or compost it.', 'moss-mutt-core' ), 'desc_tip' => true ) );
}
add_action( 'woocommerce_product_options_general_product_data', 'moss_mutt_core_product_fields' );

function moss_mutt_core_save_product_fields( $post_id ) {
	foreach ( array( '_moss_badge', '_moss_material', '_moss_score' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce verifies the product nonce.
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
	}
	if ( isset( $_POST['_moss_care'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		update_post_meta( $post_id, '_moss_care', sanitize_textarea_field( wp_unslash( $_POST['_moss_care'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
	}
}
add_action( 'woocommerce_process_product_meta', 'moss_mutt_core_save_product_fields' );

function moss_mutt_core_product_tabs( $tabs ) {
	global $product;
	if ( ! $product ) {
		return $tabs;
	}
	$id = $product->get_id();
	if ( get_post_meta( $id, '_moss_score', true ) || get_post_meta( $id, '_moss_material', true ) || get_post_meta( $id, '_moss_care', true ) ) {
		$tabs['moss_materials'] = array(
			'title'    => __( 'Materials & impact', 'moss-mutt-core' ),
			'priority' => 24,
			'callback' => 'moss_mutt_core_product_tab',
		);
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'moss_mutt_core_product_tabs' );

function moss_mutt_core_product_tab() {
	global $product;
	$id       = $product->get_id();
	$score    = get_post_meta( $id, '_moss_score', true );
	$material = get_post_meta( $id, '_moss_material', true );
	$care     = get_post_meta( $id, '_moss_care', true );
	echo '<h2>' . esc_html__( 'A closer look', 'moss-mutt-core' ) . '</h2>';
	if ( $material ) {
		echo '<p><strong>' . esc_html__( 'Made with: ', 'moss-mutt-core' ) . '</strong>' . esc_html( $material ) . '</p>';
	}
	if ( $score ) {
		echo '<p class="moss-impact"><strong>' . esc_html__( 'Better choice', 'moss-mutt-core' ) . '</strong>' . esc_html( $score ) . '</p>';
	}
	if ( $care ) {
		echo '<h3>' . esc_html__( 'Care & end of life', 'moss-mutt-core' ) . '</h3><p>' . nl2br( esc_html( $care ) ) . '</p>';
	} else {
		echo '<p>' . esc_html__( 'Designed for the everyday adventures that make pet life so good. Care for it well and keep it in the pack for longer.', 'moss-mutt-core' ) . '</p>';
	}
}

/** Badge, material and claim under the price on the product page. */
function mmc_single_product_impact() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$id       = $product->get_id();
	$badge    = get_post_meta( $id, '_moss_badge', true );
	$material = get_post_meta( $id, '_moss_material', true );
	$score    = get_post_meta( $id, '_moss_score', true );
	if ( ! $badge && ! $material && ! $score ) {
		return;
	}
	echo '<div class="mm-product-impact">';
	if ( $badge ) {
		echo '<span class="mm-pill">' . esc_html( $badge ) . '</span>';
	}
	if ( $material ) {
		echo '<p class="mm-material">' . esc_html( $material ) . '</p>';
	}
	if ( $score ) {
		echo '<p class="moss-impact"><strong>' . esc_html__( 'Better choice', 'moss-mutt-core' ) . '</strong>' . esc_html( $score ) . '</p>';
	}
	$pct = mmc_impact_percent();
	echo '<p class="mm-giveback">' . esc_html( sprintf( '%s%% of your order goes to a local rescue you choose at checkout.', wc_format_localized_decimal( $pct ) ) ) . ' <a href="' . esc_url( mmc_page_url( 'our-impact' ) ) . '">' . esc_html__( 'How it works', 'moss-mutt-core' ) . '</a></p>';
	echo '</div>';
}
add_action( 'woocommerce_single_product_summary', 'mmc_single_product_impact', 12 );

/** Material line on shop and category grids. */
function mmc_loop_material() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$material = get_post_meta( $product->get_id(), '_moss_material', true );
	if ( $material ) {
		echo '<p class="mm-loop-meta">' . esc_html( $material ) . '</p>';
	}
}
add_action( 'woocommerce_after_shop_loop_item_title', 'mmc_loop_material', 6 );

/** Impact badge on shop and category grids (top-left of the image). */
function mmc_loop_badge() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$badge = get_post_meta( $product->get_id(), '_moss_badge', true );
	if ( $badge && ! $product->is_on_sale() ) {
		echo '<span class="product-badge">' . esc_html( $badge ) . '</span>';
	}
}
add_action( 'woocommerce_before_shop_loop_item_title', 'mmc_loop_badge', 9 );
