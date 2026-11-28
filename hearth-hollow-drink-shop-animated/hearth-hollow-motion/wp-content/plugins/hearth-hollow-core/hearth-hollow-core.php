<?php
/**
 * Plugin Name: Hearth & Hollow Core
 * Description: Origin, tasting, and brew fields for Hearth & Hollow products, plus tasting-table bookings, drink subscriptions, newsletter and contact forms with their own database tables and admin screens.
 * Version: 1.1.0
 * Text Domain: hearth-hollow-core
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'HEARTH_HOLLOW_CORE_VERSION', '1.1.0' );
define( 'HEARTH_HOLLOW_CORE_FILE', __FILE__ );

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/forms.php';
require_once __DIR__ . '/includes/account.php';
require_once __DIR__ . '/includes/store-setup.php';
if ( is_admin() ) require_once __DIR__ . '/includes/admin.php';

function hearth_hollow_core_activate() {
	hearth_hollow_core_install_tables();
	if ( class_exists( 'WooCommerce' ) && ! get_option( 'hearth_hollow_setup_version' ) ) hearth_hollow_core_setup_store();
}
register_activation_hook( __FILE__, 'hearth_hollow_core_activate' );
function hearth_hollow_core_fields() { woocommerce_wp_text_input( array( 'id' => '_hearth_badge', 'label' => __( 'Product badge', 'hearth-hollow-core' ), 'description' => __( 'Examples: New roast, Limited lot, Fan favorite.', 'hearth-hollow-core' ), 'desc_tip' => true ) ); woocommerce_wp_text_input( array( 'id' => '_hearth_origin', 'label' => __( 'Origin / grower', 'hearth-hollow-core' ), 'description' => __( 'Examples: Nariño, Colombia or Uji, Japan.', 'hearth-hollow-core' ), 'desc_tip' => true ) ); woocommerce_wp_text_input( array( 'id' => '_hearth_notes', 'label' => __( 'Tasting notes', 'hearth-hollow-core' ), 'description' => __( 'Examples: Apricot · honey · black tea.', 'hearth-hollow-core' ), 'desc_tip' => true ) ); woocommerce_wp_text_input( array( 'id' => '_hearth_brew', 'label' => __( 'Brew guide', 'hearth-hollow-core' ), 'description' => __( 'Examples: Best as pour-over, 94°C water, 1:16 ratio.', 'hearth-hollow-core' ), 'desc_tip' => true ) ); }
add_action( 'woocommerce_product_options_general_product_data', 'hearth_hollow_core_fields' );
function hearth_hollow_core_save( $post_id ) { foreach ( array( '_hearth_badge', '_hearth_origin', '_hearth_notes', '_hearth_brew' ) as $key ) { if ( isset( $_POST[ $key ] ) ) update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ); } }
add_action( 'woocommerce_process_product_meta', 'hearth_hollow_core_save' );
function hearth_hollow_core_tabs( $tabs ) { global $product; if ( ! $product ) return $tabs; if ( get_post_meta( $product->get_id(), '_hearth_origin', true ) || get_post_meta( $product->get_id(), '_hearth_brew', true ) ) $tabs['hearth_hollow'] = array( 'title' => __( 'Origin & brew', 'hearth-hollow-core' ), 'priority' => 24, 'callback' => 'hearth_hollow_core_tab' ); return $tabs; }
add_filter( 'woocommerce_product_tabs', 'hearth_hollow_core_tabs' );
function hearth_hollow_core_tab() { global $product; $origin = get_post_meta( $product->get_id(), '_hearth_origin', true ); $notes = get_post_meta( $product->get_id(), '_hearth_notes', true ); $brew = get_post_meta( $product->get_id(), '_hearth_brew', true ); echo '<h2>' . esc_html__( 'The details in your cup', 'hearth-hollow-core' ) . '</h2>'; if ( $origin ) echo '<p><strong>' . esc_html__( 'Origin: ', 'hearth-hollow-core' ) . '</strong>' . esc_html( $origin ) . '</p>'; if ( $notes ) echo '<p><strong>' . esc_html__( 'Tasting notes: ', 'hearth-hollow-core' ) . '</strong>' . esc_html( $notes ) . '</p>'; if ( $brew ) echo '<p class="hearth-note"><strong>' . esc_html__( 'Brew guide', 'hearth-hollow-core' ) . '</strong>' . esc_html( $brew ) . '</p>'; }
