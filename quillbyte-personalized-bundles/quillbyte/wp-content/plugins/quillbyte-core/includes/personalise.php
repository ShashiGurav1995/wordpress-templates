<?php
/**
 * Personalisation on the product page:
 * - recipient name, a date and a written message (per product, set in Bundle details);
 * - a required style choice (ink colour, frame, cover…) when the product lists styles;
 * - when the digital half goes out: to the buyer straight away, or to the recipient on a chosen date;
 * - optional gift wrap (paid) for products that ship;
 * - an optional proof to approve before the studio makes the piece.
 * Everything travels with the cart item onto the order, the emails, the admin order screen
 * and "Order again".
 *
 * @package QuillbyteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Gift wrap price (store currency). Filterable; 0 makes it free.
 *
 * @param WC_Product|null $product Product.
 * @return float
 */
function quillbyte_core_wrap_fee( $product = null ) {
	return (float) apply_filters( 'quillbyte_wrap_fee', (float) quillbyte_core_opt( 'wrap_fee', 6 ), $product );
}

/**
 * Personalisation settings for a product.
 *
 * @param WC_Product|int $product Product or ID.
 * @return array
 */
function quillbyte_core_personal_config( $product ) {
	$product = $product instanceof WC_Product ? $product : wc_get_product( $product );
	if ( ! $product ) {
		return array(
			'name'        => false,
			'date'        => false,
			'message'     => false,
			'max'         => 140,
			'style_label' => '',
			'styles'      => array(),
			'proof'       => false,
			'gift'        => false,
			'wrap'        => false,
		);
	}
	$id    = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	$max   = (int) get_post_meta( $id, '_qb_message_max', true );
	$label = (string) get_post_meta( $id, '_qb_style_label', true );
	$list  = quillbyte_core_split_lines( get_post_meta( $id, '_qb_styles', true ) );
	return array(
		'name'        => 'yes' === get_post_meta( $id, '_qb_ask_name', true ),
		'date'        => 'yes' === get_post_meta( $id, '_qb_ask_date', true ),
		'message'     => 'yes' === get_post_meta( $id, '_qb_ask_message', true ),
		'max'         => $max > 0 ? min( 600, $max ) : 140,
		'style_label' => $list ? ( $label ? $label : __( 'Style', 'quillbyte-core' ) ) : '',
		'styles'      => $list,
		'proof'       => 'yes' === get_post_meta( $id, '_qb_proof', true ),
		'gift'        => $product->is_downloadable(),
		'wrap'        => ! $product->is_virtual() && quillbyte_core_wrap_fee( $product ) >= 0,
	);
}

/**
 * Does a product need input before it can go in the cart (so shop cards link to the page)?
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function quillbyte_core_needs_input( $product ) {
	if ( ! $product || ! $product->is_type( 'simple' ) ) {
		return false;
	}
	$c = quillbyte_core_personal_config( $product );
	return $c['name'] || $c['date'] || (bool) $c['styles'];
}

/**
 * Is any personalisation offered?
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function quillbyte_core_is_personal( $product ) {
	$c = quillbyte_core_personal_config( $product );
	return $c['name'] || $c['date'] || $c['message'] || (bool) $c['styles'];
}

/**
 * Max characters for a recipient name.
 *
 * @return int
 */
function quillbyte_core_name_max() {
	return (int) apply_filters( 'quillbyte_name_max', 40 );
}

/**
 * Clean a name: letters in any language, numbers, spaces and & . , ' - ! ?
 *
 * @param string $text Raw.
 * @return string
 */
function quillbyte_core_clean_name( $text ) {
	$text = trim( preg_replace( '/\s+/u', ' ', (string) $text ) );
	$text = preg_replace( "/[^\p{L}\p{M}\p{N} &.,'’\-!?]/u", '', $text );
	return function_exists( 'mb_substr' ) ? mb_substr( $text, 0, quillbyte_core_name_max() ) : substr( $text, 0, quillbyte_core_name_max() );
}

/**
 * Clean a message: plain text, line breaks kept, length capped.
 *
 * @param string $text Raw.
 * @param int    $max  Max characters.
 * @return string
 */
function quillbyte_core_clean_message( $text, $max ) {
	$text = sanitize_textarea_field( (string) $text );
	$text = preg_replace( "/\n{3,}/", "\n\n", str_replace( "\r", '', $text ) );
	return trim( function_exists( 'mb_substr' ) ? mb_substr( $text, 0, $max ) : substr( $text, 0, $max ) );
}

/**
 * Validate a Y-m-d date string within a range.
 *
 * @param string $value Raw.
 * @param string $min   Y-m-d.
 * @param string $max   Y-m-d.
 * @return string Valid date or ''.
 */
function quillbyte_core_valid_date( $value, $min, $max ) {
	$value = (string) $value;
	$d     = DateTimeImmutable::createFromFormat( '!Y-m-d', $value, wp_timezone() );
	if ( ! $d || $d->format( 'Y-m-d' ) !== $value || $value < $min || $value > $max ) {
		return '';
	}
	return $value;
}

/**
 * Human date.
 *
 * @param string $ymd Y-m-d.
 * @return string
 */
function quillbyte_core_human_date( $ymd ) {
	return $ymd ? wp_date( get_option( 'date_format' ), strtotime( $ymd . ' 12:00:00' ) ) : '';
}

/**
 * Today and limits in the site timezone.
 *
 * @return array [today, one year ahead]
 */
function quillbyte_core_date_window() {
	$today = new DateTimeImmutable( 'today', wp_timezone() );
	return array( $today->format( 'Y-m-d' ), $today->modify( '+365 days' )->format( 'Y-m-d' ) );
}

/**
 * Render the fields above the add-to-cart button.
 */
function quillbyte_core_render_personalise() {
	global $product;
	if ( ! $product instanceof WC_Product || ! $product->is_purchasable() || ! $product->is_type( 'simple' ) ) {
		return;
	}
	$c = quillbyte_core_personal_config( $product );
	if ( ! quillbyte_core_is_personal( $product ) && ! $c['gift'] && ! $c['wrap'] && ! $c['proof'] ) {
		return;
	}
	list( $today, $year ) = quillbyte_core_date_window();
	$req                  = '<abbr class="required" title="' . esc_attr__( 'required', 'quillbyte-core' ) . '">*</abbr>';
	$fee                  = quillbyte_core_wrap_fee( $product );
	// phpcs:disable WordPress.Security.NonceVerification
	$pre_name  = isset( $_GET['for'] ) ? quillbyte_core_clean_name( wp_unslash( $_GET['for'] ) ) : '';
	$pre_style = isset( $_GET['style'] ) ? absint( $_GET['style'] ) : -1;
	// phpcs:enable

	echo '<div class="qb-personalise" data-qb-personalise>';
	echo '<input type="hidden" name="qb_form" value="1">';

	if ( quillbyte_core_is_personal( $product ) ) {
		echo '<fieldset class="qb-step"><legend>' . esc_html__( 'Make it theirs', 'quillbyte-core' ) . '</legend>';
		if ( $c['name'] ) {
			echo '<p class="qb-field"><label for="qb_name">' . esc_html__( 'Name to print', 'quillbyte-core' ) . ' ' . $req . '</label>'; // phpcs:ignore WordPress.Security.EscapeOutput
			echo '<input type="text" id="qb_name" name="qb_name" required maxlength="' . (int) quillbyte_core_name_max() . '" autocomplete="off" value="' . esc_attr( $pre_name ) . '" placeholder="' . esc_attr__( 'For example, Ada & Sam', 'quillbyte-core' ) . '" data-qb-preview-name></p>';
		}
		if ( $c['date'] ) {
			echo '<p class="qb-field"><label for="qb_date">' . esc_html__( 'Date to print', 'quillbyte-core' ) . ' ' . $req . '</label>'; // phpcs:ignore WordPress.Security.EscapeOutput
			echo '<input type="date" id="qb_date" name="qb_date" required min="1900-01-01" max="' . esc_attr( $year ) . '" data-qb-preview-date>';
			echo '<small>' . esc_html__( 'The birthday, wedding day or night it all began.', 'quillbyte-core' ) . '</small></p>';
		}
		if ( $c['styles'] ) {
			echo '<p class="qb-field"><label for="qb_style">' . esc_html( $c['style_label'] ) . ' ' . $req . '</label><select id="qb_style" name="qb_style" required>'; // phpcs:ignore WordPress.Security.EscapeOutput
			/* translators: %s: style choice name, e.g. frame */
			echo '<option value="">' . esc_html( sprintf( __( 'Choose %s', 'quillbyte-core' ), function_exists( 'mb_strtolower' ) ? mb_strtolower( $c['style_label'] ) : strtolower( $c['style_label'] ) ) ) . '</option>';
			foreach ( $c['styles'] as $i => $text ) {
				echo '<option value="' . (int) $i . '"' . selected( $pre_style, $i, false ) . '>' . esc_html( $text ) . '</option>';
			}
			echo '</select></p>';
		}
		if ( $c['message'] ) {
			echo '<p class="qb-field"><label for="qb_message">' . esc_html__( 'Your message (optional)', 'quillbyte-core' ) . '</label>';
			echo '<textarea id="qb_message" name="qb_message" rows="3" maxlength="' . (int) $c['max'] . '" data-qb-preview-message placeholder="' . esc_attr__( 'Printed exactly as you type it, line breaks included.', 'quillbyte-core' ) . '"></textarea>';
			/* translators: %d: characters */
			echo '<small><span data-qb-count>0</span> / ' . esc_html( sprintf( __( '%d characters', 'quillbyte-core' ), $c['max'] ) ) . '</small></p>';
		}
		echo '</fieldset>';
	}

	if ( $c['gift'] ) {
		echo '<fieldset class="qb-step qb-gift" data-qb-gift><legend>' . esc_html__( 'When should the digital half arrive?', 'quillbyte-core' ) . '</legend>';
		echo '<label class="qb-choice"><input type="radio" name="qb_gift_mode" value="me" checked><span><strong>' . esc_html__( 'Send it to me now', 'quillbyte-core' ) . '</strong><em>' . esc_html__( 'Files land in your inbox and account as soon as you pay.', 'quillbyte-core' ) . '</em></span></label>';
		echo '<label class="qb-choice"><input type="radio" name="qb_gift_mode" value="them"><span><strong>' . esc_html__( 'Email it to them on the day', 'quillbyte-core' ) . '</strong><em>' . esc_html__( 'We send a gift email at 9am on the date you choose. You get a copy too.', 'quillbyte-core' ) . '</em></span></label>';
		echo '<div class="qb-gift__fields" data-qb-gift-fields hidden>';
		echo '<p class="qb-field"><label for="qb_gift_email">' . esc_html__( 'Their email', 'quillbyte-core' ) . '</label><input type="email" id="qb_gift_email" name="qb_gift_email" autocomplete="off"></p>';
		echo '<p class="qb-field"><label for="qb_gift_date">' . esc_html__( 'Send on', 'quillbyte-core' ) . '</label><input type="date" id="qb_gift_date" name="qb_gift_date" min="' . esc_attr( $today ) . '" max="' . esc_attr( $year ) . '"></p>';
		echo '<p class="qb-field qb-field--full"><label for="qb_gift_from">' . esc_html__( 'From (how they know you)', 'quillbyte-core' ) . '</label><input type="text" id="qb_gift_from" name="qb_gift_from" maxlength="40" placeholder="' . esc_attr__( 'For example, Grandma Rose', 'quillbyte-core' ) . '"></p>';
		echo '</div></fieldset>';
	}

	if ( $c['wrap'] || $c['proof'] ) {
		echo '<div class="qb-extras">';
		if ( $c['proof'] ) {
			echo '<input type="hidden" name="qb_proof_offered" value="1">';
			echo '<label class="qb-check"><input type="checkbox" name="qb_proof" value="1" checked><span>' . esc_html__( 'Email me a proof to approve before you make it (adds about 1 working day)', 'quillbyte-core' ) . '</span></label>';
		}
		if ( $c['wrap'] ) {
			$label = $fee > 0
				/* translators: %s: price */
				? sprintf( __( 'Gift wrap in recycled paper with a handwritten tag (+%s)', 'quillbyte-core' ), quillbyte_core_money( $fee ) )
				: __( 'Gift wrap in recycled paper with a handwritten tag (free)', 'quillbyte-core' );
			echo '<label class="qb-check"><input type="checkbox" name="qb_wrap" value="1"><span>' . esc_html( $label ) . '</span></label>';
		}
		echo '</div>';
	}
	echo '</div>';
}
add_action( 'woocommerce_before_add_to_cart_button', 'quillbyte_core_render_personalise', 5 );

/**
 * Read and validate the submitted personalisation for a product.
 *
 * @param WC_Product $product Product.
 * @param array      $src     Source array (usually $_REQUEST, unslashed).
 * @return array [data, errors]
 */
function quillbyte_core_read_personalise( $product, $src ) {
	$c                    = quillbyte_core_personal_config( $product );
	$data                 = array();
	$errors               = array();
	list( $today, $year ) = quillbyte_core_date_window();
	$pname                = $product->get_name();

	if ( $c['name'] ) {
		$name = isset( $src['qb_name'] ) ? quillbyte_core_clean_name( $src['qb_name'] ) : '';
		if ( '' === $name ) {
			/* translators: %s: product name */
			$errors[] = sprintf( __( 'Please add the name to print on %s.', 'quillbyte-core' ), $pname );
		} else {
			$data['qb_name'] = $name;
		}
	}
	if ( $c['date'] ) {
		$date = isset( $src['qb_date'] ) ? quillbyte_core_valid_date( sanitize_text_field( $src['qb_date'] ), '1900-01-01', $year ) : '';
		if ( '' === $date ) {
			/* translators: %s: product name */
			$errors[] = sprintf( __( 'Please choose the date to print on %s.', 'quillbyte-core' ), $pname );
		} else {
			$data['qb_date'] = $date;
		}
	}
	if ( $c['styles'] ) {
		$raw = isset( $src['qb_style'] ) ? (string) $src['qb_style'] : '';
		if ( '' === $raw || ! ctype_digit( $raw ) || ! isset( $c['styles'][ (int) $raw ] ) ) {
			/* translators: 1: style choice name, 2: product name */
			$errors[] = sprintf( __( 'Please choose a %1$s for %2$s.', 'quillbyte-core' ), function_exists( 'mb_strtolower' ) ? mb_strtolower( $c['style_label'] ) : strtolower( $c['style_label'] ), $pname );
		} else {
			$data['qb_style'] = array(
				'label' => $c['style_label'],
				'value' => $c['styles'][ (int) $raw ],
			);
		}
	}
	if ( $c['message'] && ! empty( $src['qb_message'] ) ) {
		$msg = quillbyte_core_clean_message( $src['qb_message'], $c['max'] );
		if ( '' !== $msg ) {
			$data['qb_message'] = $msg;
		}
	}
	if ( $c['gift'] && isset( $src['qb_gift_mode'] ) && 'them' === $src['qb_gift_mode'] ) {
		$email = isset( $src['qb_gift_email'] ) ? sanitize_email( $src['qb_gift_email'] ) : '';
		$when  = isset( $src['qb_gift_date'] ) ? quillbyte_core_valid_date( sanitize_text_field( $src['qb_gift_date'] ), $today, $year ) : '';
		if ( ! is_email( $email ) ) {
			$errors[] = __( 'Please enter the email address the digital half should go to.', 'quillbyte-core' );
		}
		if ( '' === $when ) {
			$errors[] = __( 'Please choose a send date between today and a year from now.', 'quillbyte-core' );
		}
		if ( is_email( $email ) && $when ) {
			$data['qb_gift'] = array(
				'email' => $email,
				'date'  => $when,
				'from'  => isset( $src['qb_gift_from'] ) ? quillbyte_core_clean_name( $src['qb_gift_from'] ) : '',
			);
		}
	}
	if ( $c['wrap'] && ! empty( $src['qb_wrap'] ) ) {
		$data['qb_wrap'] = 1;
	}
	if ( $c['proof'] ) {
		// The form sends qb_proof_offered; an add to cart without the form (shop card, link) keeps the proof on.
		$data['qb_proof'] = empty( $src['qb_proof_offered'] ) || ! empty( $src['qb_proof'] ) ? 1 : 0;
	}
	return array( $data, $errors );
}

/**
 * Validate on add to cart.
 *
 * @param bool  $passed         Validation so far.
 * @param int   $product_id     Product ID.
 * @param int   $quantity       Quantity.
 * @param int   $variation_id   Variation ID.
 * @param array $variations     Variation attributes.
 * @param array $cart_item_data Cart item data ("Order again" passes the saved choices here).
 * @return bool
 */
function quillbyte_core_validate_personalise( $passed, $product_id, $quantity = 1, $variation_id = 0, $variations = array(), $cart_item_data = array() ) {
	$product = wc_get_product( $product_id );
	if ( ! $product || ! empty( $cart_item_data['qb_restored'] ) ) {
		return $passed;
	}
	// Nonce is checked by WooCommerce's add-to-cart handler.
	list( , $errors ) = quillbyte_core_read_personalise( $product, wp_unslash( $_REQUEST ) ); // phpcs:ignore WordPress.Security.NonceVerification
	foreach ( $errors as $e ) {
		wc_add_notice( $e, 'error' );
	}
	return $errors ? false : $passed;
}
add_filter( 'woocommerce_add_to_cart_validation', 'quillbyte_core_validate_personalise', 10, 6 );

/**
 * Store the personalisation on the cart item.
 *
 * @param array $data       Cart item data.
 * @param int   $product_id Product ID.
 * @return array
 */
function quillbyte_core_personal_cart_data( $data, $product_id ) {
	if ( ! empty( $data['qb_restored'] ) ) {
		return $data;
	}
	$product = wc_get_product( $product_id );
	if ( ! $product ) {
		return $data;
	}
	list( $extra ) = quillbyte_core_read_personalise( $product, wp_unslash( $_REQUEST ) ); // phpcs:ignore WordPress.Security.NonceVerification
	return array_merge( $data, $extra );
}
add_filter( 'woocommerce_add_cart_item_data', 'quillbyte_core_personal_cart_data', 10, 2 );

/**
 * Readable lines for a set of personalisation data (cart, order, emails).
 *
 * @param array $d Data with qb_* keys.
 * @return array[] [label, value]
 */
function quillbyte_core_personal_lines( $d ) {
	$lines = array();
	if ( ! empty( $d['qb_name'] ) ) {
		$lines[] = array( __( 'Name', 'quillbyte-core' ), $d['qb_name'] );
	}
	if ( ! empty( $d['qb_date'] ) ) {
		$lines[] = array( __( 'Date', 'quillbyte-core' ), quillbyte_core_human_date( $d['qb_date'] ) );
	}
	if ( ! empty( $d['qb_style']['value'] ) ) {
		$lines[] = array( $d['qb_style']['label'], $d['qb_style']['value'] );
	}
	if ( ! empty( $d['qb_message'] ) ) {
		$lines[] = array( __( 'Message', 'quillbyte-core' ), $d['qb_message'] );
	}
	if ( ! empty( $d['qb_gift']['email'] ) ) {
		/* translators: 1: email, 2: date */
		$lines[] = array( __( 'Digital half', 'quillbyte-core' ), sprintf( __( 'Emailed to %1$s on %2$s', 'quillbyte-core' ), $d['qb_gift']['email'], quillbyte_core_human_date( $d['qb_gift']['date'] ) ) );
	}
	if ( ! empty( $d['qb_wrap'] ) ) {
		$lines[] = array( __( 'Gift wrap', 'quillbyte-core' ), __( 'Yes', 'quillbyte-core' ) );
	}
	if ( isset( $d['qb_proof'] ) ) {
		$lines[] = array( __( 'Proof', 'quillbyte-core' ), $d['qb_proof'] ? __( 'Approve before making', 'quillbyte-core' ) : __( 'Skip the proof', 'quillbyte-core' ) );
	}
	return $lines;
}

/**
 * Show the personalisation in the cart, checkout and mini cart.
 *
 * @param array $item_data Display data.
 * @param array $item      Cart item.
 * @return array
 */
function quillbyte_core_personal_item_data( $item_data, $item ) {
	foreach ( quillbyte_core_personal_lines( $item ) as $line ) {
		$item_data[] = array(
			'key'     => $line[0],
			'value'   => $line[1],
			'display' => nl2br( esc_html( $line[1] ) ),
		);
	}
	return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'quillbyte_core_personal_item_data', 10, 2 );

/**
 * Add the gift-wrap fee to the line price.
 *
 * @param WC_Cart $cart Cart.
 */
function quillbyte_core_personal_prices( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}
	foreach ( $cart->get_cart() as $item ) {
		if ( empty( $item['qb_wrap'] ) || empty( $item['data'] ) ) {
			continue;
		}
		// Totals can be calculated more than once per request: adjust each product object only once.
		if ( $item['data']->get_meta( '_qb_price_set', true, 'edit' ) ) {
			continue;
		}
		$item['data']->set_price( (float) $item['data']->get_price( 'edit' ) + quillbyte_core_wrap_fee( $item['data'] ) );
		$item['data']->add_meta_data( '_qb_price_set', 1, true );
	}
}
add_action( 'woocommerce_before_calculate_totals', 'quillbyte_core_personal_prices', 20 );

/**
 * The personalisation keys carried by cart items.
 *
 * @return string[]
 */
function quillbyte_core_personal_keys() {
	return array( 'qb_name', 'qb_date', 'qb_style', 'qb_message', 'qb_gift', 'qb_wrap', 'qb_proof' );
}

/**
 * Copy the personalisation onto the order line (readable copy plus one hidden array).
 *
 * @param WC_Order_Item_Product $order_item Order item.
 * @param string                $key        Cart item key.
 * @param array                 $item       Cart item.
 */
function quillbyte_core_personal_order_meta( $order_item, $key, $item ) {
	$saved = array();
	foreach ( quillbyte_core_personal_keys() as $k ) {
		if ( isset( $item[ $k ] ) ) {
			$saved[ $k ] = $item[ $k ];
		}
	}
	if ( ! $saved ) {
		return;
	}
	foreach ( quillbyte_core_personal_lines( $saved ) as $line ) {
		$order_item->add_meta_data( $line[0], $line[1], true );
	}
	$order_item->add_meta_data( '_qb_personal', $saved, true );
	if ( ! empty( $saved['qb_gift'] ) ) {
		$order_item->add_meta_data( '_qb_gift_status', 'waiting', true );
	}
}
add_action( 'woocommerce_checkout_create_order_line_item', 'quillbyte_core_personal_order_meta', 10, 3 );

/**
 * Saved personalisation of an order line.
 *
 * @param WC_Order_Item_Product $item Order item.
 * @return array
 */
function quillbyte_core_item_personal( $item ) {
	$d = $item->get_meta( '_qb_personal' );
	return is_array( $d ) ? $d : array();
}

/**
 * "Order again" keeps the personalisation (a gift date in the past is dropped).
 *
 * @param array                 $data Cart item data.
 * @param WC_Order_Item_Product $item Order item.
 * @return array
 */
function quillbyte_core_order_again_data( $data, $item ) {
	$saved = quillbyte_core_item_personal( $item );
	if ( ! $saved ) {
		return $data;
	}
	list( $today ) = quillbyte_core_date_window();
	if ( ! empty( $saved['qb_gift']['date'] ) && $saved['qb_gift']['date'] < $today ) {
		unset( $saved['qb_gift'] );
	}
	$saved['qb_restored'] = 1;
	return array_merge( $data, $saved );
}
add_filter( 'woocommerce_order_again_cart_item_data', 'quillbyte_core_order_again_data', 10, 2 );

/**
 * Keep the internal copies out of the admin order screen.
 */
add_filter(
	'woocommerce_hidden_order_itemmeta',
	function ( $hidden ) {
		$hidden[] = '_qb_personal';
		$hidden[] = '_qb_gift_status';
		$hidden[] = '_qb_gift_sent';
		return $hidden;
	}
);

/**
 * Shop cards: products that need a name, a date or a style link to the product page instead of an
 * AJAX add to cart that would fail validation.
 *
 * @param string     $html    Button HTML.
 * @param WC_Product $product Product.
 * @return string
 */
function quillbyte_core_loop_button( $html, $product ) {
	if ( ! quillbyte_core_needs_input( $product ) ) {
		return $html;
	}
	return sprintf(
		'<a href="%1$s" class="button product_type_simple qb-personalise-link" aria-label="%2$s">%3$s</a>',
		esc_url( $product->get_permalink() ),
		/* translators: %s: product name */
		esc_attr( sprintf( __( 'Personalise %s', 'quillbyte-core' ), $product->get_name() ) ),
		esc_html__( 'Personalise', 'quillbyte-core' )
	);
}
add_filter( 'woocommerce_loop_add_to_cart_link', 'quillbyte_core_loop_button', 20, 2 );
