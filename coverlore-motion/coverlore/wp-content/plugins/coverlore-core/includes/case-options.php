<?php
/**
 * Case options on the product page: a required "Your phone" choice for products cut for
 * specific models, and optional personalisation (initials or a name) for products that allow it.
 * The choices travel with the cart item onto the order, the emails and the admin order screen.
 *
 * @package CoverloreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Personalisation surcharge (store currency). Filterable; 0 makes it free.
 *
 * @param WC_Product $product Product.
 * @return float
 */
function coverlore_core_personal_fee( $product ) {
	$fee = (float) get_theme_mod( 'coverlore_personal_fee', 6 );
	// The Monogram Case already includes its personalisation in the price.
	if ( $product && 'CL-CU-001' === $product->get_sku() ) {
		$fee = 0;
	}
	return (float) apply_filters( 'coverlore_personal_fee', $fee, $product );
}

/**
 * Max characters for personalisation text.
 *
 * @return int
 */
function coverlore_core_personal_max() {
	return (int) apply_filters( 'coverlore_personal_max', 12 );
}

/**
 * Phone models a product is cut for (slug => name). Empty for universal accessories.
 *
 * @param int $product_id Product ID.
 * @return array
 */
function coverlore_core_product_devices( $product_id ) {
	$terms = taxonomy_exists( 'cl_device' ) ? get_the_terms( $product_id, 'cl_device' ) : false;
	if ( ! $terms || is_wp_error( $terms ) ) {
		return array();
	}
	return wp_list_pluck( $terms, 'name', 'slug' );
}

/**
 * Does a product need options chosen before it can go in the cart?
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function coverlore_core_needs_options( $product ) {
	return $product && $product->is_type( 'simple' ) && count( coverlore_core_product_devices( $product->get_id() ) ) > 0;
}

/**
 * Can a product be personalised?
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function coverlore_core_is_personalisable( $product ) {
	return $product && 'yes' === $product->get_meta( '_cl_custom' );
}

/**
 * Render the fields above the add-to-cart button.
 */
function coverlore_core_render_case_options() {
	global $product;
	if ( ! $product instanceof WC_Product || ! $product->is_purchasable() ) {
		return;
	}
	$devices  = coverlore_core_product_devices( $product->get_id() );
	$personal = coverlore_core_is_personalisable( $product );
	if ( ! $devices && ! $personal ) {
		return;
	}
	// Preselect the phone the visitor came from (device archive or ?device=) or chose last time.
	$chosen = '';
	if ( isset( $_GET['device'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$chosen = sanitize_title( wp_unslash( $_GET['device'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	} elseif ( isset( $_COOKIE['coverlore_device'] ) ) {
		$chosen = sanitize_title( wp_unslash( $_COOKIE['coverlore_device'] ) );
	}
	$fee = coverlore_core_personal_fee( $product );
	$max = coverlore_core_personal_max();
	echo '<div class="case-options">';
	if ( $devices ) {
		echo '<p class="case-options__field"><label for="cl_device_choice">' . esc_html__( 'Your phone', 'coverlore-core' ) . ' <abbr class="required" title="' . esc_attr__( 'required', 'coverlore-core' ) . '">*</abbr></label>';
		echo '<select id="cl_device_choice" name="cl_device_choice" required data-device-choice>';
		echo '<option value="">' . esc_html__( 'Choose your model', 'coverlore-core' ) . '</option>';
		foreach ( $devices as $slug => $name ) {
			echo '<option value="' . esc_attr( $slug ) . '"' . selected( $chosen, $slug, false ) . '>' . esc_html( $name ) . '</option>';
		}
		echo '</select>';
		echo '<small>' . esc_html__( 'Not sure? Settings, then About, shows your exact model.', 'coverlore-core' ) . '</small></p>';
	}
	if ( $personal ) {
		$label = $fee > 0
			/* translators: %s: price */
			? sprintf( __( 'Personalise it (optional, +%s)', 'coverlore-core' ), wp_strip_all_tags( wc_price( $fee ) ) )
			: __( 'Personalise it (included)', 'coverlore-core' );
		echo '<p class="case-options__field"><label for="cl_personal_text">' . esc_html( $label ) . '</label>';
		echo '<input type="text" id="cl_personal_text" name="cl_personal_text" maxlength="' . (int) $max . '" autocomplete="off" placeholder="' . esc_attr__( 'Initials or a name', 'coverlore-core' ) . '" data-personal-text>';
		/* translators: %d: number of characters */
		echo '<small>' . esc_html( sprintf( __( 'Up to %d letters, numbers, spaces, & or full stops. We print exactly what you type.', 'coverlore-core' ), $max ) ) . '</small></p>';
	}
	echo '</div>';
}
add_action( 'woocommerce_before_add_to_cart_button', 'coverlore_core_render_case_options', 5 );

/**
 * Clean personalisation text: letters (any language), numbers, spaces, ampersand, full stop, apostrophe and hyphen.
 *
 * @param string $text Raw text.
 * @return string
 */
function coverlore_core_clean_personal( $text ) {
	$text = trim( preg_replace( '/\s+/u', ' ', (string) $text ) );
	$text = preg_replace( "/[^\p{L}\p{N} &.'\-]/u", '', $text );
	return function_exists( 'mb_substr' ) ? mb_substr( $text, 0, coverlore_core_personal_max() ) : substr( $text, 0, coverlore_core_personal_max() );
}

/**
 * Require a phone model for products cut for specific models.
 *
 * @param bool $passed     Validation so far.
 * @param int  $product_id Product ID.
 * @return bool
 */
function coverlore_core_validate_case_options( $passed, $product_id ) {
	$product = wc_get_product( $product_id );
	if ( ! coverlore_core_needs_options( $product ) ) {
		return $passed;
	}
	// Nonce is checked by WooCommerce's add-to-cart handler.
	// phpcs:disable WordPress.Security.NonceVerification
	$choice  = isset( $_REQUEST['cl_device_choice'] ) ? sanitize_title( wp_unslash( $_REQUEST['cl_device_choice'] ) ) : '';
	// phpcs:enable
	$devices = coverlore_core_product_devices( $product_id );
	if ( ! $choice || ! isset( $devices[ $choice ] ) ) {
		wc_add_notice( sprintf( /* translators: %s: product name */ __( 'Please choose your phone model for %s.', 'coverlore-core' ), $product->get_name() ), 'error' );
		return false;
	}
	return $passed;
}
add_filter( 'woocommerce_add_to_cart_validation', 'coverlore_core_validate_case_options', 10, 2 );

/**
 * Store the choices on the cart item.
 *
 * @param array $data       Cart item data.
 * @param int   $product_id Product ID.
 * @return array
 */
function coverlore_core_case_cart_data( $data, $product_id ) {
	$product = wc_get_product( $product_id );
	// phpcs:disable WordPress.Security.NonceVerification
	if ( coverlore_core_needs_options( $product ) && isset( $_REQUEST['cl_device_choice'] ) ) {
		$slug    = sanitize_title( wp_unslash( $_REQUEST['cl_device_choice'] ) );
		$devices = coverlore_core_product_devices( $product_id );
		if ( isset( $devices[ $slug ] ) ) {
			$data['cl_device'] = array(
				'slug' => $slug,
				'name' => $devices[ $slug ],
			);
			if ( ! headers_sent() ) {
				wc_setcookie( 'coverlore_device', $slug, time() + YEAR_IN_SECONDS );
			}
		}
	}
	if ( coverlore_core_is_personalisable( $product ) && ! empty( $_REQUEST['cl_personal_text'] ) ) {
		$text = coverlore_core_clean_personal( wp_unslash( $_REQUEST['cl_personal_text'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- cleaned by allow-list.
		if ( '' !== $text ) {
			$data['cl_personal'] = $text;
		}
	}
	// phpcs:enable
	return $data;
}
add_filter( 'woocommerce_add_cart_item_data', 'coverlore_core_case_cart_data', 10, 2 );

/**
 * Show the choices in the cart, checkout and mini cart.
 *
 * @param array $item_data Display data.
 * @param array $item      Cart item.
 * @return array
 */
function coverlore_core_case_item_data( $item_data, $item ) {
	if ( ! empty( $item['cl_device']['name'] ) ) {
		$item_data[] = array(
			'key'   => __( 'Phone', 'coverlore-core' ),
			'value' => $item['cl_device']['name'],
		);
	}
	if ( ! empty( $item['cl_personal'] ) ) {
		$item_data[] = array(
			'key'   => __( 'Personalised', 'coverlore-core' ),
			'value' => $item['cl_personal'],
		);
	}
	return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'coverlore_core_case_item_data', 10, 2 );

/**
 * Add the personalisation fee to the line price.
 *
 * @param WC_Cart $cart Cart.
 */
function coverlore_core_case_prices( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}
	foreach ( $cart->get_cart() as $item ) {
		if ( empty( $item['cl_personal'] ) || empty( $item['data'] ) ) {
			continue;
		}
		// Totals can be calculated more than once per request: add the fee to each product object only once.
		if ( $item['data']->get_meta( '_cl_fee_added', true, 'edit' ) ) {
			continue;
		}
		$fee = coverlore_core_personal_fee( $item['data'] );
		if ( $fee > 0 ) {
			$item['data']->set_price( (float) $item['data']->get_price( 'edit' ) + $fee );
		}
		$item['data']->add_meta_data( '_cl_fee_added', 1, true );
	}
}
add_action( 'woocommerce_before_calculate_totals', 'coverlore_core_case_prices', 20 );

/**
 * Copy the choices onto the order line.
 *
 * @param WC_Order_Item_Product $order_item Order item.
 * @param string                $key        Cart item key.
 * @param array                 $item       Cart item.
 */
function coverlore_core_case_order_meta( $order_item, $key, $item ) {
	if ( ! empty( $item['cl_device']['name'] ) ) {
		$order_item->add_meta_data( __( 'Phone', 'coverlore-core' ), $item['cl_device']['name'], true );
	}
	if ( ! empty( $item['cl_personal'] ) ) {
		$order_item->add_meta_data( __( 'Personalised', 'coverlore-core' ), $item['cl_personal'], true );
	}
}
add_action( 'woocommerce_checkout_create_order_line_item', 'coverlore_core_case_order_meta', 10, 3 );

/**
 * Shop cards: products cut for specific models link to the product page to choose a model,
 * instead of an AJAX add to cart that would fail validation.
 *
 * @param string     $html    Button HTML.
 * @param WC_Product $product Product.
 * @return string
 */
function coverlore_core_loop_button( $html, $product ) {
	if ( ! coverlore_core_needs_options( $product ) ) {
		return $html;
	}
	$url = $product->get_permalink();
	// Carry a device filter from the shop (or a device archive) through to the product page.
	$device = '';
	if ( isset( $_GET['device'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$device = sanitize_title( wp_unslash( strtok( (string) $_GET['device'], ',' ) ) ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
	} elseif ( is_tax( 'cl_device' ) ) {
		$device = get_queried_object()->slug;
	}
	if ( $device ) {
		$url = add_query_arg( 'device', $device, $url );
	}
	return sprintf(
		'<a href="%1$s" class="button product_type_simple cl-choose-model" aria-label="%2$s">%3$s</a>',
		esc_url( $url ),
		/* translators: %s: product name */
		esc_attr( sprintf( __( 'Choose your phone model for %s', 'coverlore-core' ), $product->get_name() ) ),
		esc_html__( 'Choose model', 'coverlore-core' )
	);
}
add_filter( 'woocommerce_loop_add_to_cart_link', 'coverlore_core_loop_button', 20, 2 );
