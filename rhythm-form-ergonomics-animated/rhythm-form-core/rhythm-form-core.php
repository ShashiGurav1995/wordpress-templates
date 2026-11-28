<?php
/**
 * Plugin Name: Rhythm Form Motion Core
 * Description: Ergonomic product details and store refinements for the Rhythm Form Motion theme.
 * Version: 1.0.0
 * Text Domain: rhythm-form-motion-core
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function rhythm_form_motion_core_product_fields() {
    echo '<div class="options_group">';
    woocommerce_wp_text_input( array( 'id' => '_rhythm_form_fit', 'label' => __( 'Best for', 'rhythm-form-motion-core' ), 'desc_tip' => true, 'description' => __( 'Example: Focused desk work, 5–8 hours/day.', 'rhythm-form-motion-core' ) ) );
    woocommerce_wp_text_input( array( 'id' => '_rhythm_form_adjustment', 'label' => __( 'Adjustment range', 'rhythm-form-motion-core' ), 'desc_tip' => true, 'description' => __( 'Example: Seat height 17.5–22.5 in.', 'rhythm-form-motion-core' ) ) );
    woocommerce_wp_text_input( array( 'id' => '_rhythm_form_badge', 'label' => __( 'Product badge', 'rhythm-form-motion-core' ), 'desc_tip' => true, 'description' => __( 'Example: Best seller, New, or Small space.', 'rhythm-form-motion-core' ) ) );
    echo '</div>';
}
add_action( 'woocommerce_product_options_general_product_data', 'rhythm_form_motion_core_product_fields' );

function rhythm_form_motion_core_save_fields( $post_id ) {
    foreach ( array( '_rhythm_form_fit', '_rhythm_form_adjustment', '_rhythm_form_badge' ) as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
        }
    }
}
add_action( 'woocommerce_process_product_meta', 'rhythm_form_motion_core_save_fields' );

function rhythm_form_motion_core_product_tab( $tabs ) {
    global $product;
    if ( ! $product ) { return $tabs; }
    $fit = get_post_meta( $product->get_id(), '_rhythm_form_fit', true );
    $adjustment = get_post_meta( $product->get_id(), '_rhythm_form_adjustment', true );
    if ( $fit || $adjustment ) {
        $tabs['rhythm_form_fit'] = array( 'title' => __( 'Fit & adjustment', 'rhythm-form-motion-core' ), 'priority' => 25, 'callback' => 'rhythm_form_motion_core_fit_content' );
    }
    return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'rhythm_form_motion_core_product_tab' );

function rhythm_form_motion_core_fit_content() {
    global $product;
    $fit = get_post_meta( $product->get_id(), '_rhythm_form_fit', true );
    $adjustment = get_post_meta( $product->get_id(), '_rhythm_form_adjustment', true );
    echo '<h2>' . esc_html__( 'Designed to support your setup', 'rhythm-form-motion-core' ) . '</h2>';
    if ( $fit ) { echo '<p><strong>' . esc_html__( 'Best for:', 'rhythm-form-motion-core' ) . '</strong> ' . esc_html( $fit ) . '</p>'; }
    if ( $adjustment ) { echo '<p><strong>' . esc_html__( 'Adjustment range:', 'rhythm-form-motion-core' ) . '</strong> ' . esc_html( $adjustment ) . '</p>'; }
    echo '<p>' . esc_html__( 'Comfort is personal. Make small adjustments, take regular movement breaks and use what feels supportive for your body.', 'rhythm-form-motion-core' ) . '</p>';
}

function rhythm_form_motion_core_loop_badge() {
    global $product;
    if ( ! $product ) { return; }
    $badge = get_post_meta( $product->get_id(), '_rhythm_form_badge', true );
    if ( $badge ) {
        echo '<span class="rhythm-product-badge">' . esc_html( $badge ) . '</span>';
    }
}
add_action( 'woocommerce_before_shop_loop_item_title', 'rhythm_form_motion_core_loop_badge', 9 );
