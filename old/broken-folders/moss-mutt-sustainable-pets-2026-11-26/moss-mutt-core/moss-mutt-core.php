<?php
/**
 * Plugin Name: Moss & Mutt Core
 * Description: Sustainability fields and a material story tab for Moss & Mutt WooCommerce products.
 * Version: 1.0.0
 * Text Domain: moss-mutt-core
 */
if ( ! defined( 'ABSPATH' ) ) exit;
function moss_mutt_core_product_fields() {
  woocommerce_wp_text_input( array( 'id' => '_moss_badge', 'label' => __( 'Impact badge', 'moss-mutt-core' ), 'description' => __( 'Examples: Low-waste pick, Best seller, Rescue favorite.', 'moss-mutt-core' ), 'desc_tip' => true ) );
  woocommerce_wp_text_input( array( 'id' => '_moss_material', 'label' => __( 'Material highlight', 'moss-mutt-core' ), 'description' => __( 'Examples: Recycled webbing · Brass hardware.', 'moss-mutt-core' ), 'desc_tip' => true ) );
  woocommerce_wp_text_input( array( 'id' => '_moss_score', 'label' => __( 'Eco score / claim', 'moss-mutt-core' ), 'description' => __( 'Example: Made with 78% recycled materials.', 'moss-mutt-core' ), 'desc_tip' => true ) );
}
add_action( 'woocommerce_product_options_general_product_data', 'moss_mutt_core_product_fields' );
function moss_mutt_core_save_product_fields( $post_id ) { foreach ( array( '_moss_badge', '_moss_material', '_moss_score' ) as $key ) { if ( isset( $_POST[ $key ] ) ) update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ); } }
add_action( 'woocommerce_process_product_meta', 'moss_mutt_core_save_product_fields' );
function moss_mutt_core_product_tabs( $tabs ) { global $product; if ( ! $product ) return $tabs; $score = get_post_meta( $product->get_id(), '_moss_score', true ); $material = get_post_meta( $product->get_id(), '_moss_material', true ); if ( $score || $material ) $tabs['moss_materials'] = array( 'title' => __( 'Materials & impact', 'moss-mutt-core' ), 'priority' => 24, 'callback' => 'moss_mutt_core_product_tab' ); return $tabs; }
add_filter( 'woocommerce_product_tabs', 'moss_mutt_core_product_tabs' );
function moss_mutt_core_product_tab() { global $product; $score = get_post_meta( $product->get_id(), '_moss_score', true ); $material = get_post_meta( $product->get_id(), '_moss_material', true ); echo '<h2>' . esc_html__( 'A closer look', 'moss-mutt-core' ) . '</h2>'; if ( $material ) echo '<p><strong>' . esc_html__( 'Made with: ', 'moss-mutt-core' ) . '</strong>' . esc_html( $material ) . '</p>'; if ( $score ) echo '<p class="moss-impact"><strong>' . esc_html__( 'Better choice', 'moss-mutt-core' ) . '</strong>' . esc_html( $score ) . '</p>'; echo '<p>' . esc_html__( 'Designed for the everyday adventures that make pet life so good. Care for it well and keep it in the pack for longer.', 'moss-mutt-core' ) . '</p>'; }
