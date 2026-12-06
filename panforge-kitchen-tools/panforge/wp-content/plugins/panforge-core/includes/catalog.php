<?php
/**
 * Catalogue data: Material + Maker taxonomies, tool product fields, product tabs and admin list tools.
 *
 * @package PanforgeCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register product taxonomies. query_var is off so ?pf_material[] filter params never collide with core routing.
 */
function panforge_core_register_taxonomies() {
	register_taxonomy(
		'pf_material',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Materials', 'panforge-core' ),
				'singular_name' => __( 'Material', 'panforge-core' ),
				'menu_name'     => __( 'Materials', 'panforge-core' ),
				'add_new_item'  => __( 'Add material', 'panforge-core' ),
				'all_items'     => __( 'All materials', 'panforge-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => false,
			'rewrite'           => array( 'slug' => 'material' ),
		)
	);
	register_taxonomy(
		'pf_maker',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Makers', 'panforge-core' ),
				'singular_name' => __( 'Maker', 'panforge-core' ),
				'menu_name'     => __( 'Makers', 'panforge-core' ),
				'add_new_item'  => __( 'Add maker', 'panforge-core' ),
				'all_items'     => __( 'All makers', 'panforge-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => false,
			'rewrite'           => array( 'slug' => 'maker' ),
		)
	);
}
add_action( 'init', 'panforge_core_register_taxonomies', 6 );

/**
 * Text fields saved by the product panel.
 *
 * @return string[]
 */
function panforge_core_text_fields() {
	return array( '_pf_badge', '_pf_origin', '_pf_size', '_pf_keyspec', '_pf_warranty', '_pf_heatsrc' );
}

/**
 * Checkbox fields saved by the product panel.
 *
 * @return string[]
 */
function panforge_core_check_fields() {
	return array( '_pf_blade', '_pf_induction', '_pf_engrave', '_pf_sharpen' );
}

/**
 * "Tool details" product data tab in the product editor.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function panforge_core_product_data_tab( $tabs ) {
	$tabs['panforge'] = array(
		'label'    => __( 'Tool details', 'panforge-core' ),
		'target'   => 'panforge_product_data',
		'class'    => array(),
		'priority' => 65,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'panforge_core_product_data_tab' );

/**
 * Panel fields.
 */
function panforge_core_product_data_panel() {
	echo '<div id="panforge_product_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
	woocommerce_wp_text_input(
		array(
			'id'          => '_pf_badge',
			'label'       => __( 'Card badge', 'panforge-core' ),
			'desc_tip'    => true,
			'description' => __( 'Short label on product cards, e.g. Best seller, Small batch, Cook’s pick.', 'panforge-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_pf_keyspec',
			'label'       => __( 'Key spec', 'panforge-core' ),
			'placeholder' => __( 'VG-10 · 61 HRC · 210 mm', 'panforge-core' ),
			'desc_tip'    => true,
			'description' => __( 'The one line a cook checks first: steel & hardness, gauge, ply, capacity. Shown on cards and in comparisons.', 'panforge-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_pf_origin',
			'label'       => __( 'Made in', 'panforge-core' ),
			'placeholder' => __( 'Seki, Japan', 'panforge-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_pf_size',
			'label'       => __( 'Size (label)', 'panforge-core' ),
			'placeholder' => __( '21 cm blade · 26 cm pan', 'panforge-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'                => '_pf_weight',
			'label'             => __( 'Weight (g)', 'panforge-core' ),
			'type'              => 'number',
			'custom_attributes' => array(
				'min'  => '0',
				'step' => 'any',
			),
			'desc_tip'          => true,
			'description'       => __( 'Weight in hand. Shown on cards, product pages and comparisons.', 'panforge-core' ),
		)
	);
	echo '</div><div class="options_group">';
	woocommerce_wp_select(
		array(
			'id'      => '_pf_care',
			'label'   => __( 'Care', 'panforge-core' ),
			'options' => panforge_core_care_options(),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_pf_heatsrc',
			'label'       => __( 'Heat & oven', 'panforge-core' ),
			'placeholder' => __( 'Gas, electric, induction · oven-safe to 260 °C', 'panforge-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_pf_warranty',
			'label'       => __( 'Warranty', 'panforge-core' ),
			'placeholder' => __( 'Lifetime against defects', 'panforge-core' ),
		)
	);
	woocommerce_wp_checkbox(
		array(
			'id'          => '_pf_induction',
			'label'       => __( 'Induction-ready', 'panforge-core' ),
			'description' => __( 'Shows the induction marker and appears under the “Works on induction” filter.', 'panforge-core' ),
		)
	);
	woocommerce_wp_checkbox(
		array(
			'id'          => '_pf_blade',
			'label'       => __( 'Sharp edge', 'panforge-core' ),
			'description' => __( 'Knives, mandolines, graters. Ships in a blade guard, needs an adult (18+) to sign, and is flagged on the packer note.', 'panforge-core' ),
		)
	);
	woocommerce_wp_checkbox(
		array(
			'id'          => '_pf_sharpen',
			'label'       => __( 'Free sharpening for life', 'panforge-core' ),
			'description' => __( 'Shows the “Free sharpening for life” label and trust line.', 'panforge-core' ),
		)
	);
	woocommerce_wp_checkbox(
		array(
			'id'          => '_pf_engrave',
			'label'       => __( 'Engraving available', 'panforge-core' ),
			'description' => __( 'Adds an optional engraving field (up to 20 characters) on the product page. The engraving fee is added in the cart.', 'panforge-core' ),
		)
	);
	echo '</div><div class="options_group">';
	woocommerce_wp_textarea_input(
		array(
			'id'          => '_pf_notes',
			'label'       => __( 'Cook’s notes', 'panforge-core' ),
			'description' => __( 'How to use and look after it: techniques, first-use steps, what it replaces. Shown in a “Cook’s notes” tab. Basic HTML allowed.', 'panforge-core' ),
			'rows'        => 6,
			'style'       => 'height:140px',
		)
	);
	echo '</div></div>';
}
add_action( 'woocommerce_product_data_panels', 'panforge_core_product_data_panel' );

/**
 * Save panel fields.
 *
 * @param WC_Product $product Product.
 */
function panforge_core_save_product_fields( $product ) {
	// WooCommerce verifies its own nonce before this hook fires.
	// phpcs:disable WordPress.Security.NonceVerification
	foreach ( panforge_core_text_fields() as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			$product->update_meta_data( $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	if ( isset( $_POST['_pf_weight'] ) ) {
		$grams = (float) wc_format_decimal( sanitize_text_field( wp_unslash( $_POST['_pf_weight'] ) ) );
		$product->update_meta_data( '_pf_weight', $grams > 0 ? $grams : '' );
	}
	if ( isset( $_POST['_pf_care'] ) ) {
		$care = sanitize_key( wp_unslash( $_POST['_pf_care'] ) );
		$product->update_meta_data( '_pf_care', array_key_exists( $care, panforge_core_care_options() ) ? $care : '' );
	}
	foreach ( panforge_core_check_fields() as $key ) {
		$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? 'yes' : 'no' );
	}
	if ( isset( $_POST['_pf_notes'] ) ) {
		$product->update_meta_data( '_pf_notes', wp_kses_post( wp_unslash( $_POST['_pf_notes'] ) ) );
	}
	// phpcs:enable
}
add_action( 'woocommerce_admin_process_product_object', 'panforge_core_save_product_fields' );

/**
 * Front-end product tabs.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function panforge_core_product_tabs( $tabs ) {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $tabs;
	}
	if ( $product->get_meta( '_pf_notes' ) ) {
		$tabs['pf_notes'] = array(
			'title'    => __( 'Cook’s notes', 'panforge-core' ),
			'priority' => 15,
			'callback' => 'panforge_core_tab_notes',
		);
	}
	$tabs['pf_specs'] = array(
		'title'    => __( 'Specs & care', 'panforge-core' ),
		'priority' => 18,
		'callback' => 'panforge_core_tab_specs',
	);
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'panforge_core_product_tabs' );

/**
 * Cook's notes tab.
 */
function panforge_core_tab_notes() {
	global $product;
	echo '<h2>' . esc_html__( 'Cook’s notes', 'panforge-core' ) . '</h2>';
	echo wp_kses_post( wpautop( $product->get_meta( '_pf_notes' ) ) );
}

/**
 * Spec rows for a product.
 *
 * @param WC_Product $product Product.
 * @return array label => value
 */
function panforge_core_specs( $product ) {
	$care_opts = panforge_core_care_options();
	$care      = $product->get_meta( '_pf_care' );
	return array_filter(
		array(
			__( 'Key spec', 'panforge-core' )    => $product->get_meta( '_pf_keyspec' ),
			__( 'Maker', 'panforge-core' )       => panforge_core_term_list( $product->get_id(), 'pf_maker' ),
			__( 'Made in', 'panforge-core' )     => $product->get_meta( '_pf_origin' ),
			__( 'Material', 'panforge-core' )    => panforge_core_term_list( $product->get_id(), 'pf_material' ),
			__( 'Size', 'panforge-core' )        => $product->get_meta( '_pf_size' ),
			__( 'Weight', 'panforge-core' )      => wp_strip_all_tags( html_entity_decode( panforge_core_weight( $product ) ) ),
			__( 'Heat & oven', 'panforge-core' ) => $product->get_meta( '_pf_heatsrc' ),
			__( 'Induction', 'panforge-core' )   => 'yes' === $product->get_meta( '_pf_induction' ) ? __( 'Yes — works on induction hobs', 'panforge-core' ) : '',
			__( 'Care', 'panforge-core' )        => ( $care && isset( $care_opts[ $care ] ) ) ? $care_opts[ $care ] : '',
			__( 'Warranty', 'panforge-core' )    => $product->get_meta( '_pf_warranty' ),
			__( 'Sharpening', 'panforge-core' )  => 'yes' === $product->get_meta( '_pf_sharpen' ) ? __( 'Free sharpening for life — post it in or drop it off', 'panforge-core' ) : '',
			__( 'Shipping', 'panforge-core' )    => 'yes' === $product->get_meta( '_pf_blade' ) ? __( 'Sharp edge — ships in a blade guard; an adult (18+) signs on delivery', 'panforge-core' ) : '',
			__( 'SKU', 'panforge-core' )         => $product->get_sku(),
		)
	);
}

/**
 * Specs tab.
 */
function panforge_core_tab_specs() {
	global $product;
	$specs = panforge_core_specs( $product );
	echo '<h2>' . esc_html__( 'Specs & care', 'panforge-core' ) . '</h2>';
	if ( ! $specs ) {
		echo '<p>' . esc_html__( 'Full specifications coming soon.', 'panforge-core' ) . '</p>';
		return;
	}
	echo '<table class="woocommerce-product-attributes shop_attributes"><tbody>';
	foreach ( $specs as $label => $value ) {
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . esc_html( $value ) . '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<p class="pf-small">' . esc_html__( 'Handmade tools vary a little: weights and sizes can be a few grams or millimetres either side.', 'panforge-core' ) . '</p>';
}

/**
 * Engraving field on the product page.
 */
function panforge_core_engraving_field() {
	global $product;
	if ( ! $product instanceof WC_Product || 'yes' !== $product->get_meta( '_pf_engrave' ) ) {
		return;
	}
	$value = isset( $_POST['pf_engraving'] ) ? sanitize_text_field( wp_unslash( $_POST['pf_engraving'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<div class="pf-engrave">
		<label for="pf-engraving">
			<?php
			/* translators: %s: engraving fee */
			printf( esc_html__( 'Add engraving (+%s per item, optional)', 'panforge-core' ), wp_kses_post( wc_price( panforge_core_engraving_fee() ) ) );
			?>
		</label>
		<input type="text" id="pf-engraving" name="pf_engraving" maxlength="20" value="<?php echo esc_attr( $value ); ?>" placeholder="<?php esc_attr_e( 'e.g. For Ana · 2026', 'panforge-core' ); ?>" autocomplete="off">
		<small><?php esc_html_e( 'Up to 20 characters, laser-etched on the blade spine or handle. Engraved items can’t be returned unless faulty.', 'panforge-core' ); ?></small>
	</div>
	<?php
}
add_action( 'woocommerce_before_add_to_cart_button', 'panforge_core_engraving_field' );

/**
 * Engraving fee per item (filterable).
 *
 * @return float
 */
function panforge_core_engraving_fee() {
	return (float) apply_filters( 'panforge_engraving_fee', 12 );
}

/**
 * Clean an engraving string.
 *
 * @param string $text Raw text.
 * @return string
 */
function panforge_core_clean_engraving( $text ) {
	$text = trim( preg_replace( '/\s+/', ' ', sanitize_text_field( $text ) ) );
	return function_exists( 'mb_substr' ) ? mb_substr( $text, 0, 20 ) : substr( $text, 0, 20 );
}

/**
 * Keep engraving text with the cart line (a different text makes a separate line).
 *
 * @param array $data       Cart item data.
 * @param int   $product_id Product id.
 * @return array
 */
function panforge_core_engraving_cart_data( $data, $product_id ) {
	// phpcs:ignore WordPress.Security.NonceVerification
	if ( empty( $_POST['pf_engraving'] ) ) {
		return $data;
	}
	$product = wc_get_product( $product_id );
	if ( ! $product || 'yes' !== $product->get_meta( '_pf_engrave' ) ) {
		return $data;
	}
	$text = panforge_core_clean_engraving( wp_unslash( $_POST['pf_engraving'] ) ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( '' !== $text ) {
		$data['pf_engraving'] = $text;
	}
	return $data;
}
add_filter( 'woocommerce_add_cart_item_data', 'panforge_core_engraving_cart_data', 10, 2 );

/**
 * Show the engraving under the cart line.
 *
 * @param array $item_data Display rows.
 * @param array $cart_item Cart item.
 * @return array
 */
function panforge_core_engraving_item_data( $item_data, $cart_item ) {
	if ( ! empty( $cart_item['pf_engraving'] ) ) {
		$item_data[] = array(
			'key'   => __( 'Engraving', 'panforge-core' ),
			'value' => $cart_item['pf_engraving'],
		);
	}
	return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'panforge_core_engraving_item_data', 10, 2 );

/**
 * Save the engraving on the order line.
 *
 * @param WC_Order_Item_Product $item          Order item.
 * @param string                $cart_item_key Key.
 * @param array                 $values        Cart item.
 */
function panforge_core_engraving_order_meta( $item, $cart_item_key, $values ) {
	if ( ! empty( $values['pf_engraving'] ) ) {
		$item->add_meta_data( __( 'Engraving', 'panforge-core' ), $values['pf_engraving'], true );
	}
}
add_action( 'woocommerce_checkout_create_order_line_item', 'panforge_core_engraving_order_meta', 10, 3 );

/**
 * Admin product list: material dropdown filter + "sharp edge only".
 *
 * @param string $post_type Post type.
 */
function panforge_core_admin_product_filter( $post_type ) {
	if ( 'product' !== $post_type ) {
		return;
	}
	$current = isset( $_GET['pf_material_filter'] ) ? sanitize_title( wp_unslash( $_GET['pf_material_filter'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$terms   = get_terms(
		array(
			'taxonomy'   => 'pf_material',
			'hide_empty' => false,
		)
	);
	if ( ! $terms || is_wp_error( $terms ) ) {
		return;
	}
	echo '<select name="pf_material_filter"><option value="">' . esc_html__( 'Any material', 'panforge-core' ) . '</option>';
	foreach ( $terms as $term ) {
		echo '<option value="' . esc_attr( $term->slug ) . '"' . selected( $current, $term->slug, false ) . '>' . esc_html( $term->name ) . '</option>';
	}
	echo '</select>';
	$blade = ! empty( $_GET['pf_blade_filter'] ); // phpcs:ignore WordPress.Security.NonceVerification
	echo '<label style="margin:0 8px;line-height:30px"><input type="checkbox" name="pf_blade_filter" value="1"' . checked( $blade, true, false ) . '> ' . esc_html__( 'Sharp edge only', 'panforge-core' ) . '</label>';
}
add_action( 'restrict_manage_posts', 'panforge_core_admin_product_filter' );

/**
 * Apply the admin filters.
 *
 * @param WP_Query $query Query.
 */
function panforge_core_admin_product_filter_query( $query ) {
	global $pagenow;
	if ( ! is_admin() || 'edit.php' !== $pagenow || ! $query->is_main_query() || 'product' !== $query->get( 'post_type' ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification
	if ( ! empty( $_GET['pf_material_filter'] ) ) {
		$tax_query   = (array) $query->get( 'tax_query' );
		$tax_query[] = array(
			'taxonomy' => 'pf_material',
			'field'    => 'slug',
			'terms'    => sanitize_title( wp_unslash( $_GET['pf_material_filter'] ) ),
		);
		$query->set( 'tax_query', $tax_query );
	}
	if ( ! empty( $_GET['pf_blade_filter'] ) ) {
		$meta_query   = (array) $query->get( 'meta_query' );
		$meta_query[] = array(
			'key'   => '_pf_blade',
			'value' => 'yes',
		);
		$query->set( 'meta_query', $meta_query );
	}
	// phpcs:enable
}
add_action( 'pre_get_posts', 'panforge_core_admin_product_filter_query' );

/**
 * Admin product list: "Key spec" column.
 *
 * @param array $columns Columns.
 * @return array
 */
function panforge_core_product_columns( $columns ) {
	$out = array();
	foreach ( $columns as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'name' === $key ) {
			$out['pf_keyspec'] = __( 'Key spec / weight', 'panforge-core' );
		}
	}
	return $out;
}
add_filter( 'manage_edit-product_columns', 'panforge_core_product_columns', 20 );

/**
 * Render the column.
 *
 * @param string $column  Column.
 * @param int    $post_id Product id.
 */
function panforge_core_product_column_value( $column, $post_id ) {
	if ( 'pf_keyspec' !== $column ) {
		return;
	}
	$product = wc_get_product( $post_id );
	if ( ! $product ) {
		return;
	}
	$spec = $product->get_meta( '_pf_keyspec' );
	echo $spec ? esc_html( $spec ) : '—';
	$weight = panforge_core_weight( $product );
	if ( $weight ) {
		echo '<br><small>' . wp_kses_post( $weight ) . '</small>';
	}
	if ( 'yes' === $product->get_meta( '_pf_blade' ) ) {
		echo ' <span title="' . esc_attr__( 'Sharp edge', 'panforge-core' ) . '">🔪</span>';
	}
	if ( 'yes' === $product->get_meta( '_pf_induction' ) ) {
		echo ' <span title="' . esc_attr__( 'Induction-ready', 'panforge-core' ) . '">◎</span>';
	}
}
add_action( 'manage_product_posts_custom_column', 'panforge_core_product_column_value', 10, 2 );
