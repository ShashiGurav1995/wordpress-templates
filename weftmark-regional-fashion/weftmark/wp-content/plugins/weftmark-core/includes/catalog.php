<?php
/**
 * Catalogue data: Region, Maker, Craft and Colour taxonomies, garment product fields,
 * product tabs, hem tailoring and admin list tools.
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register product taxonomies. query_var is off so ?wm_region[] filter params never collide with core routing.
 */
function weftmark_core_register_taxonomies() {
	$taxonomies = array(
		'wm_region'  => array( __( 'Regions', 'weftmark-core' ), __( 'Region', 'weftmark-core' ), 'region', true ),
		'wm_maker'   => array( __( 'Makers', 'weftmark-core' ), __( 'Maker', 'weftmark-core' ), 'maker', true ),
		'wm_craft'   => array( __( 'Crafts', 'weftmark-core' ), __( 'Craft', 'weftmark-core' ), 'craft', true ),
		'wm_palette' => array( __( 'Colours', 'weftmark-core' ), __( 'Colour', 'weftmark-core' ), 'colour', false ),
	);
	foreach ( $taxonomies as $tax => $t ) {
		register_taxonomy(
			$tax,
			array( 'product' ),
			array(
				'labels'            => array(
					'name'          => $t[0],
					'singular_name' => $t[1],
					'menu_name'     => $t[0],
					/* translators: %s: taxonomy singular name */
					'add_new_item'  => sprintf( __( 'Add %s', 'weftmark-core' ), strtolower( $t[1] ) ),
					/* translators: %s: taxonomy plural name */
					'all_items'     => sprintf( __( 'All %s', 'weftmark-core' ), strtolower( $t[0] ) ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => $t[3],
				'show_in_rest'      => true,
				'query_var'         => false,
				'rewrite'           => array( 'slug' => $t[2] ),
			)
		);
	}
}
add_action( 'init', 'weftmark_core_register_taxonomies', 6 );

/**
 * Text fields saved by the product panel.
 *
 * @return string[]
 */
function weftmark_core_text_fields() {
	return array( '_wm_badge', '_wm_origin', '_wm_fabric', '_wm_craftnote', '_wm_fit', '_wm_length' );
}

/**
 * Checkbox fields saved by the product panel.
 *
 * @return string[]
 */
function weftmark_core_check_fields() {
	return array( '_wm_tryon', '_wm_tailor', '_wm_handmade' );
}

/**
 * "Region & craft" product data tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function weftmark_core_product_data_tab( $tabs ) {
	$tabs['weftmark'] = array(
		'label'    => __( 'Region & craft', 'weftmark-core' ),
		'target'   => 'weftmark_product_data',
		'class'    => array(),
		'priority' => 65,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'weftmark_core_product_data_tab' );

/**
 * Panel fields.
 */
function weftmark_core_product_data_panel() {
	echo '<div id="weftmark_product_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
	woocommerce_wp_text_input(
		array(
			'id'          => '_wm_badge',
			'label'       => __( 'Card badge', 'weftmark-core' ),
			'desc_tip'    => true,
			'description' => __( 'Short label on product cards, e.g. New in, Small batch, Curator’s pick.', 'weftmark-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_wm_origin',
			'label'       => __( 'Made in', 'weftmark-core' ),
			'placeholder' => __( 'Ajrakhpur, Kutch', 'weftmark-core' ),
			'desc_tip'    => true,
			'description' => __( 'Village or town. The Region taxonomy holds the wider region.', 'weftmark-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_wm_fabric',
			'label'       => __( 'Fabric', 'weftmark-core' ),
			'placeholder' => __( 'Handloom cotton, 60s count', 'weftmark-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_wm_craftnote',
			'label'       => __( 'Craft line', 'weftmark-core' ),
			'placeholder' => __( 'Hand-block printed with indigo & madder', 'weftmark-core' ),
			'desc_tip'    => true,
			'description' => __( 'The one line a shopper checks first. Shown on cards and in comparisons.', 'weftmark-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_wm_fit',
			'label'       => __( 'Fit & model', 'weftmark-core' ),
			'placeholder' => __( 'Relaxed A-line · model is 5′7″ wearing S', 'weftmark-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_wm_length',
			'label'       => __( 'Length / size label', 'weftmark-core' ),
			'placeholder' => __( '5.5 m with blouse piece · 112 cm long', 'weftmark-core' ),
		)
	);
	echo '</div><div class="options_group">';
	woocommerce_wp_text_input(
		array(
			'id'                => '_wm_days',
			'label'             => __( 'Days of hand work', 'weftmark-core' ),
			'type'              => 'number',
			'custom_attributes' => array(
				'min'  => '0',
				'step' => '1',
			),
			'desc_tip'          => true,
			'description'       => __( 'Loom, print or embroidery days for one piece. Shown on cards and product pages.', 'weftmark-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'                => '_wm_share',
			'label'             => __( 'Maker’s share (%)', 'weftmark-core' ),
			'type'              => 'number',
			'custom_attributes' => array(
				'min'  => '0',
				'max'  => '80',
				'step' => '1',
			),
			'desc_tip'          => true,
			'description'       => __( 'Percent of the price paid to the artisans and their co-op fund. Drives the “Where your money goes” breakdown.', 'weftmark-core' ),
		)
	);
	woocommerce_wp_select(
		array(
			'id'      => '_wm_care',
			'label'   => __( 'Care', 'weftmark-core' ),
			'options' => weftmark_core_care_options(),
		)
	);
	woocommerce_wp_select(
		array(
			'id'      => '_wm_sizechart',
			'label'   => __( 'Size guide', 'weftmark-core' ),
			'options' => weftmark_core_size_chart_options(),
		)
	);
	woocommerce_wp_checkbox(
		array(
			'id'          => '_wm_tryon',
			'label'       => __( 'Home Try-On', 'weftmark-core' ),
			'description' => __( 'Can go in the free Try-at-Home box (up to 4 pieces, 5 days).', 'weftmark-core' ),
		)
	);
	woocommerce_wp_checkbox(
		array(
			'id'          => '_wm_tailor',
			'label'       => __( 'Hem tailoring', 'weftmark-core' ),
			'description' => __( 'Offers a paid length adjustment on the product page. The fee is added in the cart.', 'weftmark-core' ),
		)
	);
	woocommerce_wp_checkbox(
		array(
			'id'          => '_wm_handmade',
			'label'       => __( 'Handmade variation', 'weftmark-core' ),
			'description' => __( 'Shows a note that natural dyes and hand work make every piece slightly different.', 'weftmark-core' ),
		)
	);
	echo '</div><div class="options_group">';
	woocommerce_wp_textarea_input(
		array(
			'id'          => '_wm_story',
			'label'       => __( 'Maker’s story', 'weftmark-core' ),
			'description' => __( 'Who made it and how: the village, the technique, the hours. Shown in a “Maker’s story” tab. Basic HTML allowed.', 'weftmark-core' ),
			'rows'        => 6,
			'style'       => 'height:140px',
		)
	);
	echo '</div></div>';
}
add_action( 'woocommerce_product_data_panels', 'weftmark_core_product_data_panel' );

/**
 * Save panel fields.
 *
 * @param WC_Product $product Product.
 */
function weftmark_core_save_product_fields( $product ) {
	// WooCommerce verifies its own nonce before this hook fires.
	// phpcs:disable WordPress.Security.NonceVerification
	foreach ( weftmark_core_text_fields() as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			$product->update_meta_data( $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	foreach ( array( '_wm_days' => 365, '_wm_share' => 80 ) as $key => $max ) {
		if ( isset( $_POST[ $key ] ) ) {
			$n = absint( $_POST[ $key ] );
			$product->update_meta_data( $key, $n ? min( $max, $n ) : '' );
		}
	}
	if ( isset( $_POST['_wm_care'] ) ) {
		$care = sanitize_key( wp_unslash( $_POST['_wm_care'] ) );
		$product->update_meta_data( '_wm_care', array_key_exists( $care, weftmark_core_care_options() ) ? $care : '' );
	}
	if ( isset( $_POST['_wm_sizechart'] ) ) {
		$chart = sanitize_key( wp_unslash( $_POST['_wm_sizechart'] ) );
		$product->update_meta_data( '_wm_sizechart', array_key_exists( $chart, weftmark_core_size_chart_options() ) ? $chart : '' );
	}
	foreach ( weftmark_core_check_fields() as $key ) {
		$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? 'yes' : 'no' );
	}
	if ( isset( $_POST['_wm_story'] ) ) {
		$product->update_meta_data( '_wm_story', wp_kses_post( wp_unslash( $_POST['_wm_story'] ) ) );
	}
	// phpcs:enable
}
add_action( 'woocommerce_admin_process_product_object', 'weftmark_core_save_product_fields' );

/**
 * Front-end product tabs.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function weftmark_core_product_tabs( $tabs ) {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $tabs;
	}
	if ( $product->get_meta( '_wm_story' ) ) {
		$tabs['wm_story'] = array(
			'title'    => __( 'Maker’s story', 'weftmark-core' ),
			'priority' => 15,
			'callback' => 'weftmark_core_tab_story',
		);
	}
	$tabs['wm_specs'] = array(
		'title'    => __( 'Fabric, fit & care', 'weftmark-core' ),
		'priority' => 18,
		'callback' => 'weftmark_core_tab_specs',
	);
	if ( isset( $tabs['additional_information'] ) ) {
		unset( $tabs['additional_information'] ); // Sizes are already in the specs tab.
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'weftmark_core_product_tabs' );

/**
 * Maker's story tab.
 */
function weftmark_core_tab_story() {
	global $product;
	echo '<h2>' . esc_html__( 'Maker’s story', 'weftmark-core' ) . '</h2>';
	echo wp_kses_post( wpautop( $product->get_meta( '_wm_story' ) ) );
}

/**
 * Spec rows for a product.
 *
 * @param WC_Product $product Product.
 * @return array label => value
 */
function weftmark_core_specs( $product ) {
	$care_opts = weftmark_core_care_options();
	$care      = $product->get_meta( '_wm_care' );
	$region    = weftmark_core_term_list( $product->get_id(), 'wm_region' );
	$origin    = $product->get_meta( '_wm_origin' );
	$share     = (int) $product->get_meta( '_wm_share' );
	return array_filter(
		array(
			__( 'Craft', 'weftmark-core' )          => trim( weftmark_core_term_list( $product->get_id(), 'wm_craft' ) . ( $product->get_meta( '_wm_craftnote' ) ? ' — ' . $product->get_meta( '_wm_craftnote' ) : '' ), ' —' ),
			__( 'Made in', 'weftmark-core' )        => trim( $origin . ( $region && false === stripos( $origin, $region ) ? ' · ' . $region : '' ), ' ·' ),
			__( 'Maker', 'weftmark-core' )          => weftmark_core_term_list( $product->get_id(), 'wm_maker' ),
			__( 'Fabric', 'weftmark-core' )         => $product->get_meta( '_wm_fabric' ),
			__( 'Colour', 'weftmark-core' )         => weftmark_core_term_list( $product->get_id(), 'wm_palette' ),
			__( 'Fit', 'weftmark-core' )            => $product->get_meta( '_wm_fit' ),
			__( 'Sizes', 'weftmark-core' )          => weftmark_core_size_range( $product ),
			__( 'Length', 'weftmark-core' )         => $product->is_type( 'variable' ) ? $product->get_meta( '_wm_length' ) : '',
			__( 'Hand work', 'weftmark-core' )      => weftmark_core_days_label( $product ),
			/* translators: %d: percent */
			__( 'Maker’s share', 'weftmark-core' )  => $share ? sprintf( __( '%d%% of the price goes to the artisans', 'weftmark-core' ), $share ) : '',
			__( 'Care', 'weftmark-core' )           => ( $care && isset( $care_opts[ $care ] ) ) ? $care_opts[ $care ] : '',
			__( 'Home Try-On', 'weftmark-core' )    => 'yes' === $product->get_meta( '_wm_tryon' ) ? __( 'Yes — try it free at home for 5 days', 'weftmark-core' ) : '',
			__( 'SKU', 'weftmark-core' )            => $product->get_sku(),
		)
	);
}

/**
 * Fabric, fit & care tab.
 */
function weftmark_core_tab_specs() {
	global $product;
	$specs = weftmark_core_specs( $product );
	echo '<h2>' . esc_html__( 'Fabric, fit & care', 'weftmark-core' ) . '</h2>';
	if ( ! $specs ) {
		echo '<p>' . esc_html__( 'Full details coming soon.', 'weftmark-core' ) . '</p>';
		return;
	}
	echo '<table class="woocommerce-product-attributes shop_attributes"><tbody>';
	foreach ( $specs as $label => $value ) {
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . esc_html( $value ) . '</td></tr>';
	}
	echo '</tbody></table>';
	if ( 'yes' === $product->get_meta( '_wm_handmade' ) ) {
		echo '<p class="wm-small">' . esc_html__( 'Made by hand with natural dyes: small shifts in colour, slubs in the yarn and slight misprints are the signature of the maker, not flaws.', 'weftmark-core' ) . '</p>';
	}
}

/**
 * Tailoring options (filterable).
 *
 * @return array key => label
 */
function weftmark_core_tailor_options() {
	return (array) apply_filters(
		'weftmark_tailor_options',
		array(
			'shorten-s' => __( 'Shorten 2–5 cm', 'weftmark-core' ),
			'shorten-m' => __( 'Shorten 5–10 cm', 'weftmark-core' ),
			'height'    => __( 'Tailor to my height', 'weftmark-core' ),
		)
	);
}

/**
 * Tailoring fee per item (filterable).
 *
 * @return float
 */
function weftmark_core_tailor_fee() {
	return (float) apply_filters( 'weftmark_tailor_fee', 249 );
}

/**
 * Hem tailoring field on the product page.
 */
function weftmark_core_tailor_field() {
	global $product;
	if ( ! $product instanceof WC_Product || 'yes' !== $product->get_meta( '_wm_tailor' ) ) {
		return;
	}
	?>
	<details class="wm-tailor">
		<summary>
			<?php
			/* translators: %s: tailoring fee */
			printf( esc_html__( 'Tailor the length (+%s, optional)', 'weftmark-core' ), wp_kses_post( wc_price( weftmark_core_tailor_fee(), array( 'decimals' => 0 ) ) ) );
			?>
		</summary>
		<p>
			<label for="wm-tailor"><?php esc_html_e( 'Adjustment', 'weftmark-core' ); ?></label>
			<select id="wm-tailor" name="wm_tailor">
				<option value=""><?php esc_html_e( 'No change — standard length', 'weftmark-core' ); ?></option>
				<?php foreach ( weftmark_core_tailor_options() as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<label for="wm-height"><?php esc_html_e( 'Your height in cm (for “tailor to my height”)', 'weftmark-core' ); ?></label>
			<input type="number" id="wm-height" name="wm_height" min="120" max="210" step="1" inputmode="numeric" placeholder="162">
		</p>
		<small><?php esc_html_e( 'Our studio tailor adjusts the hem before dispatch (+2 days). Tailored pieces can be exchanged for size but not returned for refund.', 'weftmark-core' ); ?></small>
	</details>
	<?php
}
add_action( 'woocommerce_before_add_to_cart_button', 'weftmark_core_tailor_field' );

/**
 * Keep tailoring with the cart line (a different choice makes a separate line).
 *
 * @param array $data       Cart item data.
 * @param int   $product_id Product id.
 * @return array
 */
function weftmark_core_tailor_cart_data( $data, $product_id ) {
	// phpcs:disable WordPress.Security.NonceVerification
	if ( empty( $_POST['wm_tailor'] ) ) {
		return $data;
	}
	$product = wc_get_product( $product_id );
	if ( ! $product || 'yes' !== $product->get_meta( '_wm_tailor' ) ) {
		return $data;
	}
	$choice  = sanitize_key( wp_unslash( $_POST['wm_tailor'] ) );
	$options = weftmark_core_tailor_options();
	if ( ! isset( $options[ $choice ] ) ) {
		return $data;
	}
	$label = $options[ $choice ];
	if ( 'height' === $choice ) {
		$height = isset( $_POST['wm_height'] ) ? absint( $_POST['wm_height'] ) : 0;
		if ( $height < 120 || $height > 210 ) {
			return $data; // No usable height: skip the paid option rather than guess.
		}
		/* translators: %d: height in cm */
		$label .= ' — ' . sprintf( __( '%d cm', 'weftmark-core' ), $height );
	}
	// phpcs:enable
	$data['wm_tailor'] = $label;
	return $data;
}
add_filter( 'woocommerce_add_cart_item_data', 'weftmark_core_tailor_cart_data', 10, 2 );

/**
 * Show tailoring under the cart line.
 *
 * @param array $item_data Display rows.
 * @param array $cart_item Cart item.
 * @return array
 */
function weftmark_core_tailor_item_data( $item_data, $cart_item ) {
	if ( ! empty( $cart_item['wm_tailor'] ) ) {
		$item_data[] = array(
			'key'   => __( 'Tailoring', 'weftmark-core' ),
			'value' => $cart_item['wm_tailor'],
		);
	}
	return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'weftmark_core_tailor_item_data', 10, 2 );

/**
 * Save tailoring on the order line.
 *
 * @param WC_Order_Item_Product $item          Order item.
 * @param string                $cart_item_key Key.
 * @param array                 $values        Cart item.
 */
function weftmark_core_tailor_order_meta( $item, $cart_item_key, $values ) {
	if ( ! empty( $values['wm_tailor'] ) ) {
		$item->add_meta_data( __( 'Tailoring', 'weftmark-core' ), $values['wm_tailor'], true );
	}
}
add_action( 'woocommerce_checkout_create_order_line_item', 'weftmark_core_tailor_order_meta', 10, 3 );

/**
 * Admin product list: region dropdown + "Try-On only".
 *
 * @param string $post_type Post type.
 */
function weftmark_core_admin_product_filter( $post_type ) {
	if ( 'product' !== $post_type ) {
		return;
	}
	$current = isset( $_GET['wm_region_filter'] ) ? sanitize_title( wp_unslash( $_GET['wm_region_filter'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$terms   = get_terms(
		array(
			'taxonomy'   => 'wm_region',
			'hide_empty' => false,
		)
	);
	if ( $terms && ! is_wp_error( $terms ) ) {
		echo '<select name="wm_region_filter"><option value="">' . esc_html__( 'Any region', 'weftmark-core' ) . '</option>';
		foreach ( $terms as $term ) {
			echo '<option value="' . esc_attr( $term->slug ) . '"' . selected( $current, $term->slug, false ) . '>' . esc_html( $term->name ) . '</option>';
		}
		echo '</select>';
	}
	$tryon = ! empty( $_GET['wm_tryon_filter'] ); // phpcs:ignore WordPress.Security.NonceVerification
	echo '<label style="margin:0 8px;line-height:30px"><input type="checkbox" name="wm_tryon_filter" value="1"' . checked( $tryon, true, false ) . '> ' . esc_html__( 'Home Try-On only', 'weftmark-core' ) . '</label>';
}
add_action( 'restrict_manage_posts', 'weftmark_core_admin_product_filter' );

/**
 * Apply the admin filters.
 *
 * @param WP_Query $query Query.
 */
function weftmark_core_admin_product_filter_query( $query ) {
	global $pagenow;
	if ( ! is_admin() || 'edit.php' !== $pagenow || ! $query->is_main_query() || 'product' !== $query->get( 'post_type' ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification
	if ( ! empty( $_GET['wm_region_filter'] ) ) {
		$tax_query   = (array) $query->get( 'tax_query' );
		$tax_query[] = array(
			'taxonomy' => 'wm_region',
			'field'    => 'slug',
			'terms'    => sanitize_title( wp_unslash( $_GET['wm_region_filter'] ) ),
		);
		$query->set( 'tax_query', $tax_query );
	}
	if ( ! empty( $_GET['wm_tryon_filter'] ) ) {
		$meta_query   = (array) $query->get( 'meta_query' );
		$meta_query[] = array(
			'key'   => '_wm_tryon',
			'value' => 'yes',
		);
		$query->set( 'meta_query', $meta_query );
	}
	// phpcs:enable
}
add_action( 'pre_get_posts', 'weftmark_core_admin_product_filter_query' );

/**
 * Admin product list: "Craft & share" column.
 *
 * @param array $columns Columns.
 * @return array
 */
function weftmark_core_product_columns( $columns ) {
	$out = array();
	foreach ( $columns as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'name' === $key ) {
			$out['wm_craft_col'] = __( 'Craft · maker’s share', 'weftmark-core' );
		}
	}
	return $out;
}
add_filter( 'manage_edit-product_columns', 'weftmark_core_product_columns', 20 );

/**
 * Render the column.
 *
 * @param string $column  Column.
 * @param int    $post_id Product id.
 */
function weftmark_core_product_column_value( $column, $post_id ) {
	if ( 'wm_craft_col' !== $column ) {
		return;
	}
	$product = wc_get_product( $post_id );
	if ( ! $product ) {
		return;
	}
	$craft = $product->get_meta( '_wm_craftnote' );
	echo $craft ? esc_html( $craft ) : '—';
	$share = (int) $product->get_meta( '_wm_share' );
	$days  = weftmark_core_days_label( $product );
	if ( $share || $days ) {
		/* translators: %d: percent */
		echo '<br><small>' . esc_html( trim( ( $share ? sprintf( __( '%d%% to makers', 'weftmark-core' ), $share ) : '' ) . ( $share && $days ? ' · ' : '' ) . $days ) ) . '</small>';
	}
	if ( 'yes' === $product->get_meta( '_wm_tryon' ) ) {
		echo ' <span title="' . esc_attr__( 'Home Try-On', 'weftmark-core' ) . '">🏠</span>';
	}
	if ( 'yes' === $product->get_meta( '_wm_tailor' ) ) {
		echo ' <span title="' . esc_attr__( 'Hem tailoring', 'weftmark-core' ) . '">✂</span>';
	}
}
add_action( 'manage_product_posts_custom_column', 'weftmark_core_product_column_value', 10, 2 );

/**
 * Size-guide table markup.
 *
 * @param string $key Chart key (tops, shirts, shoes, drapes).
 * @return string
 */
function weftmark_core_size_chart_html( $key ) {
	$charts = weftmark_core_size_charts();
	if ( ! isset( $charts[ $key ] ) ) {
		return '';
	}
	list( $label, $head, $rows ) = $charts[ $key ];
	$html = '<div class="wm-table-scroll" tabindex="0" role="region" aria-label="' . esc_attr( $label ) . '"><table class="wm-size-table"><caption>' . esc_html( $label ) . ' <small>' . esc_html__( '(body measurements, cm)', 'weftmark-core' ) . '</small></caption><thead><tr>';
	foreach ( $head as $h ) {
		$html .= '<th scope="col">' . esc_html( $h ) . '</th>';
	}
	$html .= '</tr></thead><tbody>';
	foreach ( $rows as $row ) {
		$html .= '<tr>';
		foreach ( $row as $i => $cell ) {
			$html .= 0 === $i ? '<th scope="row">' . esc_html( $cell ) . '</th>' : '<td>' . esc_html( $cell ) . '</td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

/**
 * [weftmark_size_guide chart="tops"] — one chart, or all of them when chart is empty.
 *
 * @param array $atts Attributes.
 * @return string
 */
function weftmark_core_size_guide_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'chart' => '' ), $atts, 'weftmark_size_guide' );
	$keys = $atts['chart'] ? array( sanitize_key( $atts['chart'] ) ) : array_keys( weftmark_core_size_charts() );
	$out  = '';
	foreach ( $keys as $key ) {
		$out .= weftmark_core_size_chart_html( $key );
	}
	return '<div class="wm-size-guide">' . $out . '</div>';
}
add_shortcode( 'weftmark_size_guide', 'weftmark_core_size_guide_shortcode' );
