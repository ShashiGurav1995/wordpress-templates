<?php
/**
 * Admin product management: a "Bundle details" tab in Product data (what you hold, what you
 * play, personalisation fields, styles, studio time), a "Bundle" list column, an occasion
 * filter on the products list and a format quick-filter.
 *
 * @package QuillbyteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bundle formats (shared with the theme's filters, compare table and pricing page).
 *
 * @return array slug => [label, short description]
 */
function quillbyte_core_formats() {
	return apply_filters(
		'quillbyte_core_formats',
		array(
			'digital'  => array( __( 'Digital only', 'quillbyte-core' ), __( 'Files and a playable keepsake page, delivered by email.', 'quillbyte-core' ) ),
			'keepsake' => array( __( 'Keepsake bundle', 'quillbyte-core' ), __( 'A printed or engraved piece plus its digital twin.', 'quillbyte-core' ) ),
			'heirloom' => array( __( 'Heirloom bundle', 'quillbyte-core' ), __( 'Premium materials, a gift box and the full digital set.', 'quillbyte-core' ) ),
		)
	);
}

/**
 * Field definitions.
 *
 * @return array key => [label, type, description]
 */
function quillbyte_core_bundle_fields() {
	return array(
		'_qb_badge'       => array( __( 'Card badge', 'quillbyte-core' ), 'text', __( 'Short label on product cards, for example Best seller, New or Gift favourite.', 'quillbyte-core' ) ),
		'_qb_format'      => array( __( 'Bundle format', 'quillbyte-core' ), 'select', __( 'Powers the format filter, the pricing page and the compare table.', 'quillbyte-core' ) ),
		'_qb_hold'        => array( __( 'What you hold', 'quillbyte-core' ), 'text', __( 'The physical half in one line, for example A3 giclée print in an oak frame. Leave empty for digital-only bundles.', 'quillbyte-core' ) ),
		'_qb_play'        => array( __( 'What you play', 'quillbyte-core' ), 'text', __( 'The digital half in one line, for example 60-second voice message linked by a QR code on the print.', 'quillbyte-core' ) ),
		'_qb_files'       => array( __( 'Digital files included (one per line)', 'quillbyte-core' ), 'textarea', __( 'For example MP3 audio, PDF printable, Phone wallpaper. Attach the actual files under General → Downloadable files.', 'quillbyte-core' ) ),
		'_qb_make_days'   => array( __( 'Studio days before dispatch', 'quillbyte-core' ), 'number', __( 'Working days to make the physical piece once the proof is approved. 0 for digital only.', 'quillbyte-core' ) ),
		'_qb_ask_name'    => array( __( 'Ask for a recipient name', 'quillbyte-core' ), 'checkbox', '' ),
		'_qb_ask_date'    => array( __( 'Ask for a date (birthday, wedding day, the night you met)', 'quillbyte-core' ), 'checkbox', '' ),
		'_qb_ask_message' => array( __( 'Ask for a written message', 'quillbyte-core' ), 'checkbox', '' ),
		'_qb_message_max' => array( __( 'Message length (characters)', 'quillbyte-core' ), 'number', __( 'How much text fits on the piece. Default 140.', 'quillbyte-core' ) ),
		'_qb_style_label' => array( __( 'Style choice name', 'quillbyte-core' ), 'text', __( 'What the shopper picks, for example Ink colour, Frame or Cover. Leave empty for no choice.', 'quillbyte-core' ) ),
		'_qb_styles'      => array( __( 'Style choices (one per line)', 'quillbyte-core' ), 'textarea', __( 'When filled, a required choice appears on the product page.', 'quillbyte-core' ) ),
		'_qb_proof'       => array( __( 'Offer a proof to approve before we make it', 'quillbyte-core' ), 'checkbox', '' ),
		'_qb_studio'      => array( __( 'Independent studio', 'quillbyte-core' ), 'text', __( 'The print studio, bindery or engraver that makes the physical half.', 'quillbyte-core' ) ),
		'_qb_features'    => array( __( 'Features (one per line)', 'quillbyte-core' ), 'textarea', '' ),
		'_qb_materials'   => array( __( 'Materials and sizes (one per line)', 'quillbyte-core' ), 'textarea', '' ),
	);
}

/**
 * Add the tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function quillbyte_core_product_tab( $tabs ) {
	$tabs['qb_bundle'] = array(
		'label'    => __( 'Bundle details', 'quillbyte-core' ),
		'target'   => 'qb_bundle_data',
		'class'    => array(),
		'priority' => 21,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'quillbyte_core_product_tab' );

/**
 * Render the panel.
 */
function quillbyte_core_product_panel() {
	global $post;
	$groups = array(
		__( 'The two halves', 'quillbyte-core' ) => array( '_qb_badge', '_qb_format', '_qb_hold', '_qb_play', '_qb_files', '_qb_make_days', '_qb_studio' ),
		__( 'Personalisation', 'quillbyte-core' ) => array( '_qb_ask_name', '_qb_ask_date', '_qb_ask_message', '_qb_message_max', '_qb_style_label', '_qb_styles', '_qb_proof' ),
		__( 'Product page copy', 'quillbyte-core' ) => array( '_qb_features', '_qb_materials' ),
	);
	$fields = quillbyte_core_bundle_fields();
	echo '<div id="qb_bundle_data" class="panel woocommerce_options_panel hidden">';
	foreach ( $groups as $title => $keys ) {
		echo '<div class="options_group"><h4 style="padding:0 12px;margin:12px 0 0">' . esc_html( $title ) . '</h4>';
		foreach ( $keys as $key ) {
			$f     = $fields[ $key ];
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
					$args['rows']  = 4;
					$args['style'] = 'height:6em';
					woocommerce_wp_textarea_input( $args );
					break;
				case 'checkbox':
					$args['cbvalue'] = 'yes';
					woocommerce_wp_checkbox( $args );
					break;
				case 'number':
					$args['type']              = 'number';
					$args['custom_attributes'] = array(
						'min'  => 0,
						'step' => 1,
					);
					woocommerce_wp_text_input( $args );
					break;
				case 'select':
					$opts = array( '' => __( '— Choose —', 'quillbyte-core' ) );
					foreach ( quillbyte_core_formats() as $slug => $fmt ) {
						$opts[ $slug ] = $fmt[0];
					}
					$args['options'] = $opts;
					woocommerce_wp_select( $args );
					break;
				default:
					woocommerce_wp_text_input( $args );
			}
		}
		echo '</div>';
	}
	echo '<p class="form-field" style="color:#646970">' . esc_html__( 'Tick the occasions it suits in the “Occasions” box in the sidebar. For the digital half, tick “Downloadable” at the top of Product data and add the files under General.', 'quillbyte-core' ) . '</p></div>';
}
add_action( 'woocommerce_product_data_panels', 'quillbyte_core_product_panel' );

/**
 * Save the fields.
 *
 * @param WC_Product $product Product.
 */
function quillbyte_core_save_product_fields( $product ) {
	// Nonce is verified by WooCommerce before this hook fires.
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	foreach ( quillbyte_core_bundle_fields() as $key => $f ) {
		switch ( $f[1] ) {
			case 'checkbox':
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? 'yes' : 'no' );
				break;
			case 'textarea':
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '' );
				break;
			case 'number':
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) && '' !== $_POST[ $key ] ? absint( $_POST[ $key ] ) : '' );
				break;
			case 'select':
				$val = isset( $_POST[ $key ] ) ? sanitize_key( wp_unslash( $_POST[ $key ] ) ) : '';
				$product->update_meta_data( $key, isset( quillbyte_core_formats()[ $val ] ) ? $val : '' );
				break;
			default:
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '' );
		}
	}
	// phpcs:enable
}
add_action( 'woocommerce_admin_process_product_object', 'quillbyte_core_save_product_fields' );

/**
 * "Bundle" column in the products list.
 *
 * @param array $cols Columns.
 * @return array
 */
function quillbyte_core_product_columns( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'price' === $k ) {
			$new['qb_bundle'] = __( 'Bundle', 'quillbyte-core' );
		}
	}
	if ( ! isset( $new['qb_bundle'] ) ) {
		$new['qb_bundle'] = __( 'Bundle', 'quillbyte-core' );
	}
	return $new;
}
add_filter( 'manage_edit-product_columns', 'quillbyte_core_product_columns', 20 );

/**
 * Render the column.
 *
 * @param string $col     Column.
 * @param int    $post_id Post ID.
 */
function quillbyte_core_product_column( $col, $post_id ) {
	if ( 'qb_bundle' !== $col ) {
		return;
	}
	$bits    = array();
	$formats = quillbyte_core_formats();
	$format  = get_post_meta( $post_id, '_qb_format', true );
	if ( $format && isset( $formats[ $format ] ) ) {
		$bits[] = '<strong>' . esc_html( $formats[ $format ][0] ) . '</strong>';
	}
	$asks = array();
	foreach ( array(
		'_qb_ask_name'    => __( 'name', 'quillbyte-core' ),
		'_qb_ask_date'    => __( 'date', 'quillbyte-core' ),
		'_qb_ask_message' => __( 'message', 'quillbyte-core' ),
	) as $key => $label ) {
		if ( 'yes' === get_post_meta( $post_id, $key, true ) ) {
			$asks[] = $label;
		}
	}
	if ( $asks ) {
		/* translators: %s: list of personalisation fields */
		$bits[] = esc_html( sprintf( __( 'asks for %s', 'quillbyte-core' ), implode( ', ', $asks ) ) );
	}
	$count = count( quillbyte_core_split_lines( get_post_meta( $post_id, '_qb_styles', true ) ) );
	if ( $count ) {
		/* translators: %d: number of styles */
		$bits[] = esc_html( sprintf( _n( '%d style', '%d styles', $count, 'quillbyte-core' ), $count ) );
	}
	$product = wc_get_product( $post_id );
	if ( $product && $product->is_downloadable() ) {
		/* translators: %d: number of files */
		$bits[] = esc_html( sprintf( _n( '%d file', '%d files', count( $product->get_downloads() ), 'quillbyte-core' ), count( $product->get_downloads() ) ) );
	} elseif ( $product && 'digital' !== $format ) {
		$bits[] = '<span style="color:#b32d2e">' . esc_html__( 'no digital files yet', 'quillbyte-core' ) . '</span>';
	}
	echo $bits ? implode( '<br>', $bits ) : '<span aria-hidden="true">–</span>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
}
add_action( 'manage_product_posts_custom_column', 'quillbyte_core_product_column', 10, 2 );

/**
 * Filter the products list by occasion and bundle format.
 */
function quillbyte_core_admin_filters() {
	global $typenow;
	if ( 'product' !== $typenow ) {
		return;
	}
	if ( taxonomy_exists( 'qb_occasion' ) ) {
		wp_dropdown_categories(
			array(
				'show_option_all' => __( 'All occasions', 'quillbyte-core' ),
				'taxonomy'        => 'qb_occasion',
				'name'            => 'qb_occasion',
				'value_field'     => 'slug',
				'selected'        => isset( $_GET['qb_occasion'] ) ? sanitize_title( wp_unslash( $_GET['qb_occasion'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification
				'hide_empty'      => false,
			)
		);
	}
	$current = isset( $_GET['qb_format'] ) ? sanitize_key( wp_unslash( $_GET['qb_format'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	echo '<select name="qb_format"><option value="">' . esc_html__( 'All formats', 'quillbyte-core' ) . '</option>';
	foreach ( quillbyte_core_formats() as $slug => $fmt ) {
		echo '<option value="' . esc_attr( $slug ) . '"' . selected( $current, $slug, false ) . '>' . esc_html( $fmt[0] ) . '</option>';
	}
	echo '</select>';
}
add_action( 'restrict_manage_posts', 'quillbyte_core_admin_filters', 20 );

/**
 * Apply the admin format filter.
 *
 * @param WP_Query $q Query.
 */
function quillbyte_core_admin_format_query( $q ) {
	if ( ! is_admin() || ! $q->is_main_query() || 'product' !== $q->get( 'post_type' ) || empty( $_GET['qb_format'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$format = sanitize_key( wp_unslash( $_GET['qb_format'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( isset( quillbyte_core_formats()[ $format ] ) ) {
		$meta   = (array) $q->get( 'meta_query' );
		$meta[] = array(
			'key'   => '_qb_format',
			'value' => $format,
		);
		$q->set( 'meta_query', $meta );
	}
}
add_action( 'pre_get_posts', 'quillbyte_core_admin_format_query' );
