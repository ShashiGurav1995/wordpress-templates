<?php
/**
 * Plugin Name: Luma & Lore Personalization
 * Description: A lightweight made-to-order text personalization workflow for WooCommerce products.
 * Version: 1.0.0
 * Text Domain: luma-lore-personalization
 */
if ( ! defined( 'ABSPATH' ) ) exit;
function luma_lore_product_fields() { woocommerce_wp_checkbox( array( 'id' => '_luma_personalized', 'label' => __( 'Accept personalization', 'luma-lore-personalization' ), 'description' => __( 'Require a personalization message before this product can be added to cart.', 'luma-lore-personalization' ) ) ); woocommerce_wp_text_input( array( 'id' => '_luma_personal_label', 'label' => __( 'Personalization input label', 'luma-lore-personalization' ), 'description' => __( 'Example: Engraving text or Name and date.', 'luma-lore-personalization' ), 'desc_tip' => true ) ); woocommerce_wp_text_input( array( 'id' => '_luma_personal_limit', 'label' => __( 'Character limit', 'luma-lore-personalization' ), 'type' => 'number', 'custom_attributes' => array( 'min' => 1, 'step' => 1 ), 'description' => __( 'Example: 22', 'luma-lore-personalization' ), 'desc_tip' => true ) ); woocommerce_wp_text_input( array( 'id' => '_luma_badge', 'label' => __( 'Product badge', 'luma-lore-personalization' ), 'description' => __( 'Example: Best seller or Made to order.', 'luma-lore-personalization' ), 'desc_tip' => true ) ); woocommerce_wp_text_input( array( 'id' => '_luma_detail', 'label' => __( 'Product detail', 'luma-lore-personalization' ), 'description' => __( 'Example: Gold vermeil · custom engraving.', 'luma-lore-personalization' ), 'desc_tip' => true ) ); }
add_action( 'woocommerce_product_options_general_product_data', 'luma_lore_product_fields' );
function luma_lore_save_fields( $post_id ) { $personalized = isset( $_POST['_luma_personalized'] ) ? 'yes' : 'no'; update_post_meta( $post_id, '_luma_personalized', $personalized ); foreach ( array( '_luma_personal_label', '_luma_personal_limit', '_luma_badge', '_luma_detail' ) as $key ) { if ( isset( $_POST[ $key ] ) ) update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ); } }
add_action( 'woocommerce_process_product_meta', 'luma_lore_save_fields' );
function luma_lore_personalization_field() { global $product; if ( ! $product || 'yes' !== get_post_meta( $product->get_id(), '_luma_personalized', true ) ) return; $label = get_post_meta( $product->get_id(), '_luma_personal_label', true ) ?: __( 'Your personalization', 'luma-lore-personalization' ); $limit = absint( get_post_meta( $product->get_id(), '_luma_personal_limit', true ) ); ?><div class="luma-personalization"><label for="luma_personalization"><?php echo esc_html( $label ); ?></label><input id="luma_personalization" name="luma_personalization" type="text" required <?php if ( $limit ) echo 'maxlength="' . esc_attr( $limit ) . '"'; ?>><small><?php echo $limit ? esc_html( sprintf( __( 'Up to %d characters. Please check spelling; personalized pieces are made to order.', 'luma-lore-personalization' ), $limit ) ) : esc_html__( 'Please check spelling; personalized pieces are made to order.', 'luma-lore-personalization' ); ?></small></div><?php }
add_action( 'woocommerce_before_add_to_cart_button', 'luma_lore_personalization_field' );
function luma_lore_validate_personalization( $passed, $product_id ) { if ( 'yes' !== get_post_meta( $product_id, '_luma_personalized', true ) ) return $passed; $value = isset( $_POST['luma_personalization'] ) ? sanitize_text_field( wp_unslash( $_POST['luma_personalization'] ) ) : ''; $limit = absint( get_post_meta( $product_id, '_luma_personal_limit', true ) ); $length = function_exists( 'mb_strlen' ) ? mb_strlen( $value ) : strlen( $value ); if ( '' === $value ) { wc_add_notice( __( 'Please enter the personalization for this made-to-order item.', 'luma-lore-personalization' ), 'error' ); return false; } if ( $limit && $length > $limit ) { wc_add_notice( sprintf( __( 'Please keep personalization to %d characters or fewer.', 'luma-lore-personalization' ), $limit ), 'error' ); return false; } return $passed; }
add_filter( 'woocommerce_add_to_cart_validation', 'luma_lore_validate_personalization', 10, 2 );
function luma_lore_cart_item_data( $data, $product_id ) { if ( isset( $_POST['luma_personalization'] ) && '' !== $_POST['luma_personalization'] ) { $data['luma_personalization'] = sanitize_text_field( wp_unslash( $_POST['luma_personalization'] ) ); $data['luma_unique'] = wp_generate_uuid4(); } return $data; }
add_filter( 'woocommerce_add_cart_item_data', 'luma_lore_cart_item_data', 10, 2 );
function luma_lore_cart_item_display( $item_data, $cart_item ) { if ( ! empty( $cart_item['luma_personalization'] ) ) $item_data[] = array( 'name' => __( 'Personalization', 'luma-lore-personalization' ), 'value' => $cart_item['luma_personalization'] ); return $item_data; }
add_filter( 'woocommerce_get_item_data', 'luma_lore_cart_item_display', 10, 2 );
function luma_lore_order_item_meta( $item, $cart_item_key, $values, $order ) { if ( ! empty( $values['luma_personalization'] ) ) $item->add_meta_data( __( 'Personalization', 'luma-lore-personalization' ), $values['luma_personalization'], true ); }
add_action( 'woocommerce_checkout_create_order_line_item', 'luma_lore_order_item_meta', 10, 4 );

/**
 * Personalized items need text before they can go in the cart, so loop / quick-add buttons
 * link to the product page ("Personalize") instead of a bare ?add-to-cart= that always fails validation.
 */
function luma_lore_is_personalized( $product ) { return $product && 'yes' === get_post_meta( $product->get_id(), '_luma_personalized', true ); }
function luma_lore_loop_add_to_cart_url( $url, $product ) { return luma_lore_is_personalized( $product ) ? get_permalink( $product->get_id() ) : $url; }
add_filter( 'woocommerce_product_add_to_cart_url', 'luma_lore_loop_add_to_cart_url', 10, 2 );
function luma_lore_loop_add_to_cart_text( $text, $product ) { return luma_lore_is_personalized( $product ) ? __( 'Personalize', 'luma-lore-personalization' ) : $text; }
add_filter( 'woocommerce_product_add_to_cart_text', 'luma_lore_loop_add_to_cart_text', 10, 2 );
function luma_lore_loop_ajax_support( $supports, $feature, $product ) { return ( 'ajax_add_to_cart' === $feature && luma_lore_is_personalized( $product ) ) ? false : $supports; }
add_filter( 'woocommerce_product_supports', 'luma_lore_loop_ajax_support', 10, 3 );
