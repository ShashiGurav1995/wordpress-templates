<?php
/**
 * Gear options on the product page:
 * - a required choice (gauge, thickness, length or size) for products that list choices;
 * - optional engraving (initials or a short name) for products that allow it;
 * - the Restring Club option (one-time or "remind me every N weeks" at the club price).
 * The choices travel with the cart item onto the order, the emails, the admin order screen
 * and "Order again".
 *
 * @package FretkeepCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Engraving surcharge (store currency). Filterable; 0 makes it free.
 *
 * @param WC_Product $product Product.
 * @return float
 */
function fretkeep_core_personal_fee( $product ) {
	$fee = (float) get_theme_mod( 'fretkeep_personal_fee', 5 );
	// The hand-stamped strap includes initials in its price.
	if ( $product && 'FK-ST-001' === $product->get_sku() ) {
		$fee = 0;
	}
	return (float) apply_filters( 'fretkeep_personal_fee', $fee, $product );
}

/**
 * Max characters for engraving text.
 *
 * @return int
 */
function fretkeep_core_personal_max() {
	return (int) apply_filters( 'fretkeep_personal_max', 10 );
}

/**
 * Restring Club discount in percent.
 *
 * @return float
 */
function fretkeep_core_club_discount() {
	return max( 0, min( 50, (float) apply_filters( 'fretkeep_club_discount', get_theme_mod( 'fretkeep_club_discount', 10 ) ) ) );
}

/**
 * Restring Club intervals in weeks.
 *
 * @return int[]
 */
function fretkeep_core_club_intervals() {
	return array_map( 'absint', (array) apply_filters( 'fretkeep_club_intervals', array( 6, 8, 12 ) ) );
}

/**
 * Human label for a club interval.
 *
 * @param int $weeks Weeks.
 * @return string
 */
function fretkeep_core_club_label( $weeks ) {
	/* translators: 1: number of weeks, 2: discount percent */
	return sprintf( __( 'Every %1$d weeks, %2$s%% off', 'fretkeep-core' ), (int) $weeks, number_format_i18n( fretkeep_core_club_discount() ) );
}

/**
 * Choice name and list for a product.
 *
 * @param WC_Product|int $product Product or ID.
 * @return array [label, string[] choices]
 */
function fretkeep_core_product_choices( $product ) {
	$id      = $product instanceof WC_Product ? $product->get_id() : (int) $product;
	$label   = (string) get_post_meta( $id, '_fk_choice_label', true );
	$choices = fretkeep_core_split_lines( get_post_meta( $id, '_fk_choices', true ) );
	if ( ! $choices ) {
		return array( '', array() );
	}
	return array( $label ? $label : __( 'Option', 'fretkeep-core' ), $choices );
}

/**
 * Does a product need a choice before it can go in the cart?
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function fretkeep_core_needs_options( $product ) {
	if ( ! $product || ! $product->is_type( 'simple' ) ) {
		return false;
	}
	list( , $choices ) = fretkeep_core_product_choices( $product );
	return count( $choices ) > 0;
}

/**
 * Can a product be engraved?
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function fretkeep_core_is_personalisable( $product ) {
	return $product && 'yes' === $product->get_meta( '_fk_custom' );
}

/**
 * Is a product offered in the Restring Club?
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function fretkeep_core_is_club( $product ) {
	return $product && $product->is_type( 'simple' ) && 'yes' === $product->get_meta( '_fk_club' ) && fretkeep_core_club_discount() > 0;
}

/**
 * Render the fields above the add-to-cart button.
 */
function fretkeep_core_render_gear_options() {
	global $product;
	if ( ! $product instanceof WC_Product || ! $product->is_purchasable() ) {
		return;
	}
	list( $label, $choices ) = fretkeep_core_product_choices( $product );
	$personal                = fretkeep_core_is_personalisable( $product );
	$club                    = fretkeep_core_is_club( $product );
	if ( ! $choices && ! $personal && ! $club ) {
		return;
	}
	$chosen = isset( $_GET['choice'] ) ? absint( $_GET['choice'] ) : -1; // phpcs:ignore WordPress.Security.NonceVerification
	$fee    = fretkeep_core_personal_fee( $product );
	$max    = fretkeep_core_personal_max();

	echo '<div class="gear-options">';
	if ( $choices && $product->is_type( 'simple' ) ) {
		echo '<p class="gear-options__field"><label for="fk_choice">' . esc_html( $label ) . ' <abbr class="required" title="' . esc_attr__( 'required', 'fretkeep-core' ) . '">*</abbr></label>';
		echo '<select id="fk_choice" name="fk_choice" required>';
		/* translators: %s: choice name such as gauge */
		echo '<option value="">' . esc_html( sprintf( __( 'Choose %s', 'fretkeep-core' ), strtolower( $label ) ) ) . '</option>';
		foreach ( $choices as $i => $text ) {
			echo '<option value="' . (int) $i . '"' . selected( $chosen, $i, false ) . '>' . esc_html( $text ) . '</option>';
		}
		echo '</select></p>';
	}
	if ( $personal ) {
		$text = $fee > 0
			/* translators: %s: price */
			? sprintf( __( 'Engrave it (optional, +%s)', 'fretkeep-core' ), wp_strip_all_tags( wc_price( $fee ) ) )
			: __( 'Stamp your initials (optional, included)', 'fretkeep-core' );
		echo '<p class="gear-options__field"><label for="fk_personal_text">' . esc_html( $text ) . '</label>';
		echo '<input type="text" id="fk_personal_text" name="fk_personal_text" maxlength="' . (int) $max . '" autocomplete="off" placeholder="' . esc_attr__( 'Initials or a band name', 'fretkeep-core' ) . '">';
		/* translators: %d: number of characters */
		echo '<small>' . esc_html( sprintf( __( 'Up to %d letters, numbers, spaces, & or full stops. We engrave exactly what you type.', 'fretkeep-core' ), $max ) ) . '</small></p>';
	}
	if ( $club ) {
		$base = (float) wc_get_price_to_display( $product );
		$off  = $base * ( 1 - fretkeep_core_club_discount() / 100 );
		echo '<fieldset class="club-choice" data-club-choice>';
		echo '<legend>' . esc_html__( 'How often do you restring?', 'fretkeep-core' ) . '</legend>';
		echo '<label class="club-choice__opt"><input type="radio" name="fk_club" value="0" checked><span><strong>' . esc_html__( 'Just this once', 'fretkeep-core' ) . '</strong><em>' . wp_kses_post( wc_price( $base ) ) . '</em></span></label>';
		echo '<label class="club-choice__opt"><input type="radio" name="fk_club" value="club"><span><strong>' . esc_html__( 'Join the Restring Club', 'fretkeep-core' ) . '</strong><em>' . wp_kses_post( wc_price( $off ) ) . '</em></span></label>';
		echo '<p class="club-choice__weeks"><label for="fk_club_weeks">' . esc_html__( 'Remind me to reorder', 'fretkeep-core' ) . '</label><select id="fk_club_weeks" name="fk_club_weeks">';
		foreach ( fretkeep_core_club_intervals() as $weeks ) {
			/* translators: %d: number of weeks */
			echo '<option value="' . (int) $weeks . '"' . selected( 8, $weeks, false ) . '>' . esc_html( sprintf( __( 'Every %d weeks', 'fretkeep-core' ), $weeks ) ) . '</option>';
		}
		echo '</select></p>';
		/* translators: %s: discount percent */
		echo '<small>' . esc_html( sprintf( __( 'Club orders are %s%% off, today and every time you reorder from your reminder email. No automatic charges: you choose when to buy, and you can stop reminders in one click.', 'fretkeep-core' ), number_format_i18n( fretkeep_core_club_discount() ) ) ) . '</small>';
		echo '</fieldset>';
	}
	echo '</div>';
}
add_action( 'woocommerce_before_add_to_cart_button', 'fretkeep_core_render_gear_options', 5 );

/**
 * Clean engraving text: letters (any language), numbers, spaces, ampersand, full stop, apostrophe and hyphen.
 *
 * @param string $text Raw text.
 * @return string
 */
function fretkeep_core_clean_personal( $text ) {
	$text = trim( preg_replace( '/\s+/u', ' ', (string) $text ) );
	$text = preg_replace( "/[^\p{L}\p{N} &.'\-]/u", '', $text );
	return function_exists( 'mb_substr' ) ? mb_substr( $text, 0, fretkeep_core_personal_max() ) : substr( $text, 0, fretkeep_core_personal_max() );
}

/**
 * Require a choice for products that list choices.
 *
 * @param bool  $passed         Validation so far.
 * @param int   $product_id     Product ID.
 * @param int   $quantity       Quantity.
 * @param int   $variation_id   Variation ID.
 * @param array $variations     Variation attributes.
 * @param array $cart_item_data Cart item data ("Order again" passes the saved choice here).
 * @return bool
 */
function fretkeep_core_validate_gear_options( $passed, $product_id, $quantity = 1, $variation_id = 0, $variations = array(), $cart_item_data = array() ) {
	$product = wc_get_product( $product_id );
	if ( ! fretkeep_core_needs_options( $product ) || ! empty( $cart_item_data['fk_choice']['value'] ) ) {
		return $passed;
	}
	list( $label, $choices ) = fretkeep_core_product_choices( $product );
	// Nonce is checked by WooCommerce's add-to-cart handler.
	$raw = isset( $_REQUEST['fk_choice'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['fk_choice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( '' === $raw || ! ctype_digit( $raw ) || ! isset( $choices[ (int) $raw ] ) ) {
		/* translators: 1: choice name such as gauge, 2: product name */
		wc_add_notice( sprintf( __( 'Please choose a %1$s for %2$s.', 'fretkeep-core' ), strtolower( $label ), $product->get_name() ), 'error' );
		return false;
	}
	return $passed;
}
add_filter( 'woocommerce_add_to_cart_validation', 'fretkeep_core_validate_gear_options', 10, 6 );

/**
 * Store the choices on the cart item.
 *
 * @param array $data       Cart item data.
 * @param int   $product_id Product ID.
 * @return array
 */
function fretkeep_core_gear_cart_data( $data, $product_id ) {
	$product = wc_get_product( $product_id );
	// phpcs:disable WordPress.Security.NonceVerification
	if ( fretkeep_core_needs_options( $product ) && isset( $_REQUEST['fk_choice'] ) ) {
		list( $label, $choices ) = fretkeep_core_product_choices( $product );
		$i                       = absint( $_REQUEST['fk_choice'] );
		if ( isset( $choices[ $i ] ) ) {
			$data['fk_choice'] = array(
				'label' => $label,
				'value' => $choices[ $i ],
			);
		}
	}
	if ( fretkeep_core_is_personalisable( $product ) && ! empty( $_REQUEST['fk_personal_text'] ) ) {
		$text = fretkeep_core_clean_personal( wp_unslash( $_REQUEST['fk_personal_text'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- cleaned by allow-list.
		if ( '' !== $text ) {
			$data['fk_personal'] = $text;
		}
	}
	if ( fretkeep_core_is_club( $product ) && isset( $_REQUEST['fk_club'] ) && 'club' === $_REQUEST['fk_club'] ) {
		$weeks = isset( $_REQUEST['fk_club_weeks'] ) ? absint( $_REQUEST['fk_club_weeks'] ) : 8;
		if ( in_array( $weeks, fretkeep_core_club_intervals(), true ) ) {
			$data['fk_club'] = $weeks;
		}
	}
	// phpcs:enable
	return $data;
}
add_filter( 'woocommerce_add_cart_item_data', 'fretkeep_core_gear_cart_data', 10, 2 );

/**
 * Show the choices in the cart, checkout and mini cart.
 *
 * @param array $item_data Display data.
 * @param array $item      Cart item.
 * @return array
 */
function fretkeep_core_gear_item_data( $item_data, $item ) {
	if ( ! empty( $item['fk_choice']['value'] ) ) {
		$item_data[] = array(
			'key'   => $item['fk_choice']['label'],
			'value' => $item['fk_choice']['value'],
		);
	}
	if ( ! empty( $item['fk_personal'] ) ) {
		$item_data[] = array(
			'key'   => __( 'Engraving', 'fretkeep-core' ),
			'value' => $item['fk_personal'],
		);
	}
	if ( ! empty( $item['fk_club'] ) ) {
		$item_data[] = array(
			'key'   => __( 'Restring Club', 'fretkeep-core' ),
			'value' => fretkeep_core_club_label( $item['fk_club'] ),
		);
	}
	return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'fretkeep_core_gear_item_data', 10, 2 );

/**
 * Add the engraving fee and the club discount to the line price.
 *
 * @param WC_Cart $cart Cart.
 */
function fretkeep_core_gear_prices( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}
	foreach ( $cart->get_cart() as $item ) {
		if ( ( empty( $item['fk_personal'] ) && empty( $item['fk_club'] ) ) || empty( $item['data'] ) ) {
			continue;
		}
		// Totals can be calculated more than once per request: adjust each product object only once.
		if ( $item['data']->get_meta( '_fk_price_set', true, 'edit' ) ) {
			continue;
		}
		$price = (float) $item['data']->get_price( 'edit' );
		if ( ! empty( $item['fk_personal'] ) ) {
			$price += fretkeep_core_personal_fee( $item['data'] );
		}
		if ( ! empty( $item['fk_club'] ) ) {
			$price = round( $price * ( 1 - fretkeep_core_club_discount() / 100 ), wc_get_price_decimals() );
		}
		$item['data']->set_price( $price );
		$item['data']->add_meta_data( '_fk_price_set', 1, true );
	}
}
add_action( 'woocommerce_before_calculate_totals', 'fretkeep_core_gear_prices', 20 );

/**
 * Copy the choices onto the order line (a readable copy plus hidden copies for "Order again" and reminders).
 *
 * @param WC_Order_Item_Product $order_item Order item.
 * @param string                $key        Cart item key.
 * @param array                 $item       Cart item.
 */
function fretkeep_core_gear_order_meta( $order_item, $key, $item ) {
	if ( ! empty( $item['fk_choice']['value'] ) ) {
		$order_item->add_meta_data( $item['fk_choice']['label'], $item['fk_choice']['value'], true );
		$order_item->add_meta_data( '_fk_choice', $item['fk_choice'], true );
	}
	if ( ! empty( $item['fk_personal'] ) ) {
		$order_item->add_meta_data( __( 'Engraving', 'fretkeep-core' ), $item['fk_personal'], true );
		$order_item->add_meta_data( '_fk_personal', $item['fk_personal'], true );
	}
	if ( ! empty( $item['fk_club'] ) ) {
		$order_item->add_meta_data( __( 'Restring Club', 'fretkeep-core' ), fretkeep_core_club_label( $item['fk_club'] ), true );
		$order_item->add_meta_data( '_fk_club_weeks', (int) $item['fk_club'], true );
	}
}
add_action( 'woocommerce_checkout_create_order_line_item', 'fretkeep_core_gear_order_meta', 10, 3 );

/**
 * Rebuild cart item data from an order line (used by "Order again" and Restring Club reorders).
 *
 * @param WC_Order_Item_Product $item Order item.
 * @return array
 */
function fretkeep_core_cart_data_from_item( $item ) {
	$data   = array();
	$choice = $item->get_meta( '_fk_choice' );
	if ( is_array( $choice ) && ! empty( $choice['value'] ) ) {
		$data['fk_choice'] = array(
			'label' => isset( $choice['label'] ) ? (string) $choice['label'] : __( 'Option', 'fretkeep-core' ),
			'value' => (string) $choice['value'],
		);
	}
	$personal = (string) $item->get_meta( '_fk_personal' );
	if ( '' !== $personal ) {
		$data['fk_personal'] = fretkeep_core_clean_personal( $personal );
	}
	$weeks = (int) $item->get_meta( '_fk_club_weeks' );
	if ( $weeks && in_array( $weeks, fretkeep_core_club_intervals(), true ) ) {
		$data['fk_club'] = $weeks;
	}
	return $data;
}

/**
 * "Order again" keeps gauge, engraving and club choices.
 *
 * @param array                 $data  Cart item data.
 * @param WC_Order_Item_Product $item  Order item.
 * @return array
 */
function fretkeep_core_order_again_data( $data, $item ) {
	return array_merge( $data, fretkeep_core_cart_data_from_item( $item ) );
}
add_filter( 'woocommerce_order_again_cart_item_data', 'fretkeep_core_order_again_data', 10, 2 );

/**
 * Shop cards: products with a choice link to the product page instead of an AJAX add to cart
 * that would fail validation.
 *
 * @param string     $html    Button HTML.
 * @param WC_Product $product Product.
 * @return string
 */
function fretkeep_core_loop_button( $html, $product ) {
	if ( ! fretkeep_core_needs_options( $product ) ) {
		return $html;
	}
	list( $label ) = fretkeep_core_product_choices( $product );
	return sprintf(
		'<a href="%1$s" class="button product_type_simple fk-choose" aria-label="%2$s">%3$s</a>',
		esc_url( $product->get_permalink() ),
		/* translators: 1: choice name, 2: product name */
		esc_attr( sprintf( __( 'Choose %1$s for %2$s', 'fretkeep-core' ), strtolower( $label ), $product->get_name() ) ),
		/* translators: %s: choice name such as gauge */
		esc_html( sprintf( __( 'Choose %s', 'fretkeep-core' ), strtolower( $label ) ) )
	);
}
add_filter( 'woocommerce_loop_add_to_cart_link', 'fretkeep_core_loop_button', 20, 2 );
