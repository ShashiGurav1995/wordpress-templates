<?php
/**
 * Admin product management: a "Gear specs" tab in Product data, a "Gear" list column
 * and an instrument filter on the products list.
 *
 * @package FretkeepCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Gear types (shared with the theme's type filter).
 *
 * @return array slug => label
 */
function fretkeep_core_kinds() {
	return apply_filters(
		'fretkeep_core_kinds',
		array(
			'strings' => __( 'Strings', 'fretkeep-core' ),
			'picks'   => __( 'Picks', 'fretkeep-core' ),
			'capo'    => __( 'Capo', 'fretkeep-core' ),
			'slide'   => __( 'Slide', 'fretkeep-core' ),
			'strap'   => __( 'Strap or strap lock', 'fretkeep-core' ),
			'tuner'   => __( 'Tuner or metronome', 'fretkeep-core' ),
			'cable'   => __( 'Cable', 'fretkeep-core' ),
			'power'   => __( 'Pedal power', 'fretkeep-core' ),
			'care'    => __( 'Care or setup tool', 'fretkeep-core' ),
			'stand'   => __( 'Stand or hanger', 'fretkeep-core' ),
			'bag'     => __( 'Gig bag or case', 'fretkeep-core' ),
			'bundle'  => __( 'Bundle', 'fretkeep-core' ),
		)
	);
}

/**
 * Field definitions.
 *
 * @return array key => [label, type, description]
 */
function fretkeep_core_gear_fields() {
	return array(
		'_fk_badge'        => array( __( 'Card badge', 'fretkeep-core' ), 'text', __( 'Short label on product cards, for example Best seller, New or Staff pick.', 'fretkeep-core' ) ),
		'_fk_kind'         => array( __( 'Gear type', 'fretkeep-core' ), 'select', __( 'Powers the type filter in the shop.', 'fretkeep-core' ) ),
		'_fk_spec'         => array( __( 'Headline spec', 'fretkeep-core' ), 'text', __( 'One line players scan for: for example Nickel-plated steel, round wound, or 0.71 mm celluloid.', 'fretkeep-core' ) ),
		'_fk_choice_label' => array( __( 'Choice name', 'fretkeep-core' ), 'text', __( 'What the shopper picks before adding to cart, for example Gauge, Thickness, Length or Size. Leave empty for no choice.', 'fretkeep-core' ) ),
		'_fk_choices'      => array( __( 'Choices (one per line)', 'fretkeep-core' ), 'textarea', __( 'For example 10–46 Regular light. When filled, a required select appears on the product page.', 'fretkeep-core' ) ),
		'_fk_maker'        => array( __( 'Independent maker', 'fretkeep-core' ), 'text', __( 'Name of the small workshop that makes it by hand. Leave empty for stock items.', 'fretkeep-core' ) ),
		'_fk_features'     => array( __( 'Features (one per line)', 'fretkeep-core' ), 'textarea', '' ),
		'_fk_materials'    => array( __( 'Materials and specs (one per line)', 'fretkeep-core' ), 'textarea', '' ),
		'_fk_custom'       => array( __( 'Can be engraved or stamped (initials or a short name)', 'fretkeep-core' ), 'checkbox', '' ),
		'_fk_club'         => array( __( 'Offer in the Restring Club (reorder reminders at the club price)', 'fretkeep-core' ), 'checkbox', '' ),
	);
}

/**
 * Add the tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function fretkeep_core_product_tab( $tabs ) {
	$tabs['fk_gear'] = array(
		'label'    => __( 'Gear specs', 'fretkeep-core' ),
		'target'   => 'fk_gear_data',
		'class'    => array(),
		'priority' => 21,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'fretkeep_core_product_tab' );

/**
 * Render the panel.
 */
function fretkeep_core_product_panel() {
	global $post;
	echo '<div id="fk_gear_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
	foreach ( fretkeep_core_gear_fields() as $key => $f ) {
		$value = get_post_meta( $post->ID, $key, true );
		$args  = array(
			'id'          => $key,
			'label'       => $f[0],
			'value'       => $value,
			'description' => $f[2],
			'desc_tip'    => (bool) $f[2],
		);
		switch ( $f[1] ) {
			case 'textarea':
				$args['rows']  = 5;
				$args['style'] = 'height:7em';
				woocommerce_wp_textarea_input( $args );
				break;
			case 'checkbox':
				$args['cbvalue'] = 'yes';
				woocommerce_wp_checkbox( $args );
				break;
			case 'select':
				$args['options'] = array( '' => __( '— Choose —', 'fretkeep-core' ) ) + fretkeep_core_kinds();
				woocommerce_wp_select( $args );
				break;
			default:
				woocommerce_wp_text_input( $args );
		}
	}
	echo '</div><p class="form-field" style="color:#646970">' . esc_html__( 'Tick the instruments it suits in the “Instruments” box in the sidebar.', 'fretkeep-core' ) . '</p></div>';
}
add_action( 'woocommerce_product_data_panels', 'fretkeep_core_product_panel' );

/**
 * Save the fields.
 *
 * @param WC_Product $product Product.
 */
function fretkeep_core_save_product_fields( $product ) {
	// Nonce is verified by WooCommerce before this hook fires.
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	foreach ( fretkeep_core_gear_fields() as $key => $f ) {
		switch ( $f[1] ) {
			case 'checkbox':
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? 'yes' : 'no' );
				break;
			case 'textarea':
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '' );
				break;
			case 'select':
				$val = isset( $_POST[ $key ] ) ? sanitize_key( wp_unslash( $_POST[ $key ] ) ) : '';
				$product->update_meta_data( $key, isset( fretkeep_core_kinds()[ $val ] ) ? $val : '' );
				break;
			default:
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '' );
		}
	}
	// phpcs:enable
}
add_action( 'woocommerce_admin_process_product_object', 'fretkeep_core_save_product_fields' );

/**
 * "Gear" column in the products list.
 *
 * @param array $cols Columns.
 * @return array
 */
function fretkeep_core_product_columns( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'price' === $k ) {
			$new['fk_gear'] = __( 'Gear', 'fretkeep-core' );
		}
	}
	if ( ! isset( $new['fk_gear'] ) ) {
		$new['fk_gear'] = __( 'Gear', 'fretkeep-core' );
	}
	return $new;
}
add_filter( 'manage_edit-product_columns', 'fretkeep_core_product_columns', 20 );

/**
 * Render the column.
 *
 * @param string $col     Column.
 * @param int    $post_id Post ID.
 */
function fretkeep_core_product_column( $col, $post_id ) {
	if ( 'fk_gear' !== $col ) {
		return;
	}
	$bits  = array();
	$kinds = fretkeep_core_kinds();
	$kind  = get_post_meta( $post_id, '_fk_kind', true );
	if ( $kind && isset( $kinds[ $kind ] ) ) {
		$bits[] = $kinds[ $kind ];
	}
	$label = get_post_meta( $post_id, '_fk_choice_label', true );
	$count = count( fretkeep_core_split_lines( get_post_meta( $post_id, '_fk_choices', true ) ) );
	if ( $label && $count ) {
		/* translators: 1: number of choices, 2: choice name such as Gauge */
		$bits[] = sprintf( __( '%1$d × %2$s', 'fretkeep-core' ), $count, strtolower( $label ) );
	}
	if ( 'yes' === get_post_meta( $post_id, '_fk_custom', true ) ) {
		$bits[] = __( 'engravable', 'fretkeep-core' );
	}
	if ( 'yes' === get_post_meta( $post_id, '_fk_club', true ) ) {
		$bits[] = __( 'Restring Club', 'fretkeep-core' );
	}
	if ( get_post_meta( $post_id, '_fk_maker', true ) ) {
		$bits[] = __( 'handmade', 'fretkeep-core' );
	}
	echo $bits ? esc_html( implode( ', ', $bits ) ) : '<span aria-hidden="true">–</span>';
}
add_action( 'manage_product_posts_custom_column', 'fretkeep_core_product_column', 10, 2 );

/**
 * Filter the products list by instrument.
 */
function fretkeep_core_instrument_admin_filter() {
	global $typenow;
	if ( 'product' !== $typenow || ! taxonomy_exists( 'fk_instrument' ) ) {
		return;
	}
	wp_dropdown_categories(
		array(
			'show_option_all' => __( 'All instruments', 'fretkeep-core' ),
			'taxonomy'        => 'fk_instrument',
			'name'            => 'fk_instrument',
			'value_field'     => 'slug',
			'selected'        => isset( $_GET['fk_instrument'] ) ? sanitize_title( wp_unslash( $_GET['fk_instrument'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification
			'hide_empty'      => false,
		)
	);
}
add_action( 'restrict_manage_posts', 'fretkeep_core_instrument_admin_filter', 20 );
