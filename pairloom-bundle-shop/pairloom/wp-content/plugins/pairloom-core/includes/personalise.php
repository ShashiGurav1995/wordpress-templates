<?php
/**
 * Personaliser on product pages: fields, validation, cart item data, price extras (gift wrap,
 * rush), order line item meta, catalogue "Personalise" buttons and team volume discounts.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Value posted for a field (used to refill the form after a validation error).
 *
 * @param string $key     Field.
 * @param string $default Default.
 * @return string
 */
function pairloom_posted( $key, $default = '' ) {
	// phpcs:ignore WordPress.Security.NonceVerification
	return isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : $default;
}

/**
 * Render the personaliser inside the add-to-cart form.
 */
function pairloom_render_personaliser() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$b = pairloom_bundle( $product );
	if ( ! $b ) {
		return;
	}
	$has_fields = pairloom_needs_personalising( $product );
	$can_sched  = $b['schedule'] && $product->is_downloadable();
	if ( ! $has_fields && ! $can_sched && $b['wrap_price'] <= 0 && $b['rush_price'] <= 0 ) {
		return;
	}
	$delivery = pairloom_posted( 'pl_delivery', 'now' );
	$style    = pairloom_posted( 'pl_style', $b['styles'] ? $b['styles'][0] : '' );
	?>
	<div class="pl-personaliser" data-pl-personaliser data-lead="<?php echo esc_attr( $b['lead_days'] ); ?>">
		<?php if ( $has_fields ) : ?>
			<div class="pl-preview" aria-hidden="true" data-style="<?php echo esc_attr( sanitize_title( $style ) ); ?>">
				<span class="pl-preview__tag"><?php esc_html_e( 'Live preview', 'pairloom-core' ); ?></span>
				<?php if ( $b['ask_name'] ) : ?>
					<strong class="pl-preview__name" data-pl-out="pl_name" data-empty="<?php esc_attr_e( 'Your name here', 'pairloom-core' ); ?>"><?php echo esc_html( pairloom_posted( 'pl_name', __( 'Your name here', 'pairloom-core' ) ) ); ?></strong>
				<?php endif; ?>
				<?php if ( $b['ask_date'] ) : ?>
					<span class="pl-preview__date" data-pl-out="pl_date" data-format="date" data-empty="<?php esc_attr_e( 'The big day', 'pairloom-core' ); ?>"><?php echo esc_html( pairloom_posted( 'pl_date', __( 'The big day', 'pairloom-core' ) ) ); ?></span>
				<?php endif; ?>
				<?php if ( $b['ask_message'] ) : ?>
					<em class="pl-preview__msg" data-pl-out="pl_message" data-empty="<?php esc_attr_e( 'A few words that only they will understand.', 'pairloom-core' ); ?>"><?php echo esc_html( pairloom_posted( 'pl_message', __( 'A few words that only they will understand.', 'pairloom-core' ) ) ); ?></em>
				<?php endif; ?>
				<?php if ( $b['proof'] ) : ?>
					<span class="pl-preview__note"><?php esc_html_e( 'A designer checks spacing and sends you a free proof before anything is made.', 'pairloom-core' ); ?></span>
				<?php endif; ?>
			</div>

			<fieldset class="pl-fieldset">
				<legend><?php esc_html_e( 'Personalise it', 'pairloom-core' ); ?></legend>
				<?php if ( $b['ask_name'] ) : ?>
					<p class="pl-field">
						<label for="pl_name"><?php echo esc_html( $b['name_label'] ); ?> <abbr class="required" title="<?php esc_attr_e( 'required', 'pairloom-core' ); ?>">*</abbr></label>
						<input type="text" id="pl_name" name="pl_name" maxlength="<?php echo esc_attr( $b['name_max'] ); ?>" value="<?php echo esc_attr( pairloom_posted( 'pl_name' ) ); ?>" required autocomplete="off" data-pl-count>
						<small class="pl-count" aria-live="polite"><span data-pl-count-for="pl_name">0</span>/<?php echo esc_html( $b['name_max'] ); ?></small>
					</p>
				<?php endif; ?>
				<?php if ( $b['ask_date'] ) : ?>
					<p class="pl-field">
						<label for="pl_date"><?php echo esc_html( $b['date_label'] ); ?></label>
						<input type="date" id="pl_date" name="pl_date" value="<?php echo esc_attr( pairloom_posted( 'pl_date' ) ); ?>">
					</p>
				<?php endif; ?>
				<?php if ( $b['ask_message'] ) : ?>
					<p class="pl-field">
						<label for="pl_message"><?php echo esc_html( $b['message_label'] ); ?></label>
						<textarea id="pl_message" name="pl_message" rows="3" maxlength="<?php echo esc_attr( $b['message_max'] ); ?>" data-pl-count><?php echo esc_textarea( pairloom_posted( 'pl_message' ) ); ?></textarea>
						<small class="pl-count" aria-live="polite"><span data-pl-count-for="pl_message">0</span>/<?php echo esc_html( $b['message_max'] ); ?></small>
					</p>
				<?php endif; ?>
				<?php if ( $b['styles'] ) : ?>
					<div class="pl-field pl-styles" role="radiogroup" aria-label="<?php esc_attr_e( 'Style', 'pairloom-core' ); ?>">
						<span class="pl-label"><?php esc_html_e( 'Style', 'pairloom-core' ); ?></span>
						<?php foreach ( $b['styles'] as $s ) : ?>
							<label class="pl-chip pl-chip--<?php echo esc_attr( sanitize_title( $s ) ); ?>">
								<input type="radio" name="pl_style" value="<?php echo esc_attr( $s ); ?>" <?php checked( $style, $s ); ?>>
								<span><?php echo esc_html( $s ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</fieldset>
		<?php endif; ?>

		<?php if ( $can_sched ) : ?>
			<fieldset class="pl-fieldset pl-fieldset--digital">
				<legend><?php esc_html_e( 'The digital half', 'pairloom-core' ); ?></legend>
				<label class="pl-option">
					<input type="radio" name="pl_delivery" value="now" <?php checked( 'scheduled' !== $delivery ); ?>>
					<span><strong><?php esc_html_e( 'Send it to me', 'pairloom-core' ); ?></strong> <?php esc_html_e( 'Download links arrive with your order confirmation.', 'pairloom-core' ); ?></span>
				</label>
				<label class="pl-option">
					<input type="radio" name="pl_delivery" value="scheduled" <?php checked( $delivery, 'scheduled' ); ?>>
					<span><strong><?php esc_html_e( 'Schedule it for them', 'pairloom-core' ); ?></strong> <?php esc_html_e( 'We email the recipient at 9am on the day you choose.', 'pairloom-core' ); ?></span>
				</label>
				<div class="pl-schedule" data-pl-schedule <?php echo 'scheduled' === $delivery ? '' : 'hidden'; ?>>
					<p class="pl-field">
						<label for="pl_send_date"><?php esc_html_e( 'Send on', 'pairloom-core' ); ?></label>
						<input type="date" id="pl_send_date" name="pl_send_date" min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" max="<?php echo esc_attr( wp_date( 'Y-m-d', time() + YEAR_IN_SECONDS ) ); ?>" value="<?php echo esc_attr( pairloom_posted( 'pl_send_date' ) ); ?>">
					</p>
					<p class="pl-field">
						<label for="pl_recipient_name"><?php esc_html_e( 'Their first name', 'pairloom-core' ); ?></label>
						<input type="text" id="pl_recipient_name" name="pl_recipient_name" maxlength="40" value="<?php echo esc_attr( pairloom_posted( 'pl_recipient_name' ) ); ?>">
					</p>
					<p class="pl-field">
						<label for="pl_recipient_email"><?php esc_html_e( 'Their email', 'pairloom-core' ); ?></label>
						<input type="email" id="pl_recipient_email" name="pl_recipient_email" maxlength="120" value="<?php echo esc_attr( pairloom_posted( 'pl_recipient_email' ) ); ?>">
					</p>
				</div>
			</fieldset>
		<?php endif; ?>

		<?php if ( $b['wrap_price'] > 0 || $b['rush_price'] > 0 ) : ?>
			<fieldset class="pl-fieldset pl-fieldset--extras">
				<legend><?php esc_html_e( 'Extras', 'pairloom-core' ); ?></legend>
				<?php if ( $b['wrap_price'] > 0 ) : ?>
					<label class="pl-option pl-option--check">
						<input type="checkbox" name="pl_wrap" value="1" <?php checked( pairloom_posted( 'pl_wrap' ), '1' ); ?>>
						<span><strong><?php esc_html_e( 'Gift wrap and handwritten card', 'pairloom-core' ); ?></strong> <span class="pl-plus">+<?php echo wp_kses_post( wc_price( $b['wrap_price'] ) ); ?></span></span>
					</label>
				<?php endif; ?>
				<?php if ( $b['rush_price'] > 0 ) : ?>
					<label class="pl-option pl-option--check">
						<input type="checkbox" name="pl_rush" value="1" data-pl-rush <?php checked( pairloom_posted( 'pl_rush' ), '1' ); ?>>
						<span><strong><?php esc_html_e( 'Rush studio slot', 'pairloom-core' ); ?></strong> <?php esc_html_e( 'Made within 1 business day.', 'pairloom-core' ); ?> <span class="pl-plus">+<?php echo wp_kses_post( wc_price( $b['rush_price'] ) ); ?></span></span>
					</label>
				<?php endif; ?>
			</fieldset>
		<?php endif; ?>

		<p class="pl-shipby" data-pl-shipby data-normal="<?php echo esc_attr( pairloom_ship_by_label( $b['lead_days'] ) ); ?>" data-rush="<?php echo esc_attr( pairloom_ship_by_label( 1 ) ); ?>">
			<?php
			/* translators: %s: date */
			printf( esc_html__( 'Order today, ships by %s', 'pairloom-core' ), '<strong>' . esc_html( pairloom_ship_by_label( $b['lead_days'] ) ) . '</strong>' );
			?>
		</p>
	</div>
	<?php
}
add_action( 'woocommerce_before_add_to_cart_button', 'pairloom_render_personaliser', 5 );

/**
 * Validate on add to cart.
 */
add_filter(
	'woocommerce_add_to_cart_validation',
	function ( $passed, $product_id ) {
		$b = pairloom_bundle( $product_id );
		if ( ! $b ) {
			return $passed;
		}
		// phpcs:disable WordPress.Security.NonceVerification -- WooCommerce add-to-cart does not use nonces.
		$name = pairloom_posted( 'pl_name' );
		if ( $b['ask_name'] ) {
			if ( '' === trim( $name ) ) {
				/* translators: %s: field label */
				wc_add_notice( sprintf( __( 'Please add the %s so we can personalise your Pair.', 'pairloom-core' ), strtolower( $b['name_label'] ) ), 'error' );
				$passed = false;
			} elseif ( mb_strlen( $name ) > $b['name_max'] ) {
				/* translators: %d: characters */
				wc_add_notice( sprintf( __( 'The name can be up to %d characters.', 'pairloom-core' ), $b['name_max'] ), 'error' );
				$passed = false;
			}
		}
		$date = pairloom_posted( 'pl_date' );
		if ( $b['ask_date'] && '' !== $date && ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
			wc_add_notice( __( 'Please pick the date from the calendar.', 'pairloom-core' ), 'error' );
			$passed = false;
		}
		if ( $b['ask_message'] && mb_strlen( pairloom_posted( 'pl_message' ) ) > $b['message_max'] ) {
			/* translators: %d: characters */
			wc_add_notice( sprintf( __( 'The message can be up to %d characters.', 'pairloom-core' ), $b['message_max'] ), 'error' );
			$passed = false;
		}
		$style = pairloom_posted( 'pl_style' );
		if ( $b['styles'] && '' !== $style && ! in_array( $style, $b['styles'], true ) ) {
			wc_add_notice( __( 'Please choose one of the styles shown.', 'pairloom-core' ), 'error' );
			$passed = false;
		}
		if ( 'scheduled' === pairloom_posted( 'pl_delivery' ) && $b['schedule'] ) {
			$send  = pairloom_posted( 'pl_send_date' );
			$email = pairloom_posted( 'pl_recipient_email' );
			$today = wp_date( 'Y-m-d' );
			if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $send ) || $send < $today || $send > wp_date( 'Y-m-d', time() + YEAR_IN_SECONDS ) ) {
				wc_add_notice( __( 'Choose a send date between today and a year from now.', 'pairloom-core' ), 'error' );
				$passed = false;
			}
			if ( ! is_email( $email ) ) {
				wc_add_notice( __( 'Add a valid email address for the recipient of the digital half.', 'pairloom-core' ), 'error' );
				$passed = false;
			}
		}
		// phpcs:enable
		return $passed;
	},
	10,
	2
);

/**
 * Store personalisation on the cart item.
 */
add_filter(
	'woocommerce_add_cart_item_data',
	function ( $data, $product_id ) {
		$b = pairloom_bundle( $product_id );
		if ( ! $b ) {
			return $data;
		}
		$pl = array();
		if ( $b['ask_name'] ) {
			$pl['name'] = mb_substr( pairloom_posted( 'pl_name' ), 0, $b['name_max'] );
		}
		if ( $b['ask_date'] && '' !== pairloom_posted( 'pl_date' ) ) {
			$pl['date'] = pairloom_posted( 'pl_date' );
		}
		if ( $b['ask_message'] && '' !== trim( pairloom_posted( 'pl_message' ) ) ) {
			$pl['message'] = mb_substr( pairloom_posted( 'pl_message' ), 0, $b['message_max'] );
		}
		if ( $b['styles'] ) {
			$style       = pairloom_posted( 'pl_style' );
			$pl['style'] = in_array( $style, $b['styles'], true ) ? $style : $b['styles'][0];
		}
		if ( $b['wrap_price'] > 0 && '1' === pairloom_posted( 'pl_wrap' ) ) {
			$pl['wrap'] = 1;
		}
		if ( $b['rush_price'] > 0 && '1' === pairloom_posted( 'pl_rush' ) ) {
			$pl['rush'] = 1;
		}
		if ( $b['schedule'] && 'scheduled' === pairloom_posted( 'pl_delivery' ) ) {
			$pl['delivery']        = 'scheduled';
			$pl['send_date']       = pairloom_posted( 'pl_send_date' );
			$pl['recipient_name']  = mb_substr( pairloom_posted( 'pl_recipient_name' ), 0, 40 );
			$pl['recipient_email'] = sanitize_email( pairloom_posted( 'pl_recipient_email' ) );
		}
		if ( $pl ) {
			$data['pairloom']    = $pl;
			$data['pl_line_key'] = md5( wp_json_encode( $pl ) ); // Different personalisations stay on separate lines.
		}
		return $data;
	},
	10,
	2
);

/**
 * Human labels for stored personalisation.
 *
 * @param array $pl Data.
 * @return array[] Each [label, value].
 */
function pairloom_describe( $pl ) {
	$rows = array();
	if ( ! empty( $pl['name'] ) ) {
		$rows[] = array( __( 'Name', 'pairloom-core' ), $pl['name'] );
	}
	if ( ! empty( $pl['date'] ) ) {
		$ts     = strtotime( $pl['date'] );
		$rows[] = array( __( 'Date', 'pairloom-core' ), $ts ? date_i18n( get_option( 'date_format' ), $ts ) : $pl['date'] );
	}
	if ( ! empty( $pl['message'] ) ) {
		$rows[] = array( __( 'Message', 'pairloom-core' ), $pl['message'] );
	}
	if ( ! empty( $pl['style'] ) ) {
		$rows[] = array( __( 'Style', 'pairloom-core' ), $pl['style'] );
	}
	if ( ! empty( $pl['wrap'] ) ) {
		$rows[] = array( __( 'Gift wrap', 'pairloom-core' ), __( 'Yes, with a handwritten card', 'pairloom-core' ) );
	}
	if ( ! empty( $pl['rush'] ) ) {
		$rows[] = array( __( 'Rush', 'pairloom-core' ), __( 'Made within 1 business day', 'pairloom-core' ) );
	}
	if ( ! empty( $pl['delivery'] ) && 'scheduled' === $pl['delivery'] ) {
		$ts     = strtotime( $pl['send_date'] );
		$rows[] = array(
			__( 'Digital half', 'pairloom-core' ),
			sprintf(
				/* translators: 1: recipient, 2: date */
				__( 'Emailed to %1$s on %2$s', 'pairloom-core' ),
				( $pl['recipient_name'] ? $pl['recipient_name'] . ' (' . $pl['recipient_email'] . ')' : $pl['recipient_email'] ),
				$ts ? date_i18n( get_option( 'date_format' ), $ts ) : $pl['send_date']
			),
		);
	}
	return $rows;
}

/**
 * Show personalisation in cart, mini cart and checkout.
 */
add_filter(
	'woocommerce_get_item_data',
	function ( $item_data, $cart_item ) {
		if ( empty( $cart_item['pairloom'] ) ) {
			return $item_data;
		}
		foreach ( pairloom_describe( $cart_item['pairloom'] ) as $row ) {
			$item_data[] = array(
				'key'   => $row[0],
				'value' => esc_html( $row[1] ),
			);
		}
		return $item_data;
	},
	10,
	2
);

/**
 * Keep personalisation when the cart is restored from the session.
 */
add_filter(
	'woocommerce_get_cart_item_from_session',
	function ( $item, $values ) {
		if ( isset( $values['pairloom'] ) ) {
			$item['pairloom'] = $values['pairloom'];
		}
		return $item;
	},
	10,
	2
);

/**
 * Price extras: gift wrap and rush, recalculated from the product's current price every time.
 */
add_action(
	'woocommerce_before_calculate_totals',
	function ( $cart ) {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return;
		}
		foreach ( $cart->get_cart() as $item ) {
			if ( empty( $item['pairloom'] ) || ( empty( $item['pairloom']['wrap'] ) && empty( $item['pairloom']['rush'] ) ) ) {
				continue;
			}
			$fresh = wc_get_product( $item['variation_id'] ? $item['variation_id'] : $item['product_id'] );
			if ( ! $fresh ) {
				continue;
			}
			$b     = pairloom_bundle( $fresh );
			$price = (float) $fresh->get_price();
			if ( ! empty( $item['pairloom']['wrap'] ) ) {
				$price += $b['wrap_price'];
			}
			if ( ! empty( $item['pairloom']['rush'] ) ) {
				$price += $b['rush_price'];
			}
			$item['data']->set_price( $price );
		}
	},
	20
);

/**
 * Team volume discount: 10+ Pairs in one order.
 *
 * @return array[] min quantity => percent
 */
function pairloom_volume_tiers() {
	return apply_filters(
		'pairloom_volume_tiers',
		array(
			50 => 20,
			25 => 15,
			10 => 10,
		)
	);
}

add_action(
	'woocommerce_cart_calculate_fees',
	function ( $cart ) {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return;
		}
		$qty = 0;
		foreach ( $cart->get_cart() as $item ) {
			$qty += (int) $item['quantity'];
		}
		foreach ( pairloom_volume_tiers() as $min => $pct ) {
			if ( $qty >= $min ) {
				$subtotal = (float) $cart->get_subtotal();
				/* translators: %d: percent */
				$cart->add_fee( sprintf( __( 'Team discount (%d%%)', 'pairloom-core' ), $pct ), -1 * round( $subtotal * $pct / 100, 2 ), false );
				break;
			}
		}
	}
);

/**
 * Save on the order line item: readable meta for people, `_pl_data` for code.
 */
add_action(
	'woocommerce_checkout_create_order_line_item',
	function ( $item, $cart_item_key, $values ) {
		if ( empty( $values['pairloom'] ) ) {
			return;
		}
		foreach ( pairloom_describe( $values['pairloom'] ) as $row ) {
			$item->add_meta_data( $row[0], $row[1] );
		}
		$item->add_meta_data( '_pl_data', $values['pairloom'] );
		if ( ! empty( $values['pairloom']['delivery'] ) && 'scheduled' === $values['pairloom']['delivery'] ) {
			$item->add_meta_data( '_pl_delivery', 'scheduled' );
		}
	},
	10,
	3
);

/**
 * "Order again" keeps the personalisation.
 */
add_filter(
	'woocommerce_order_again_cart_item_data',
	function ( $data, $item ) {
		$pl = pairloom_item_data( $item );
		if ( $pl ) {
			unset( $pl['delivery'], $pl['send_date'], $pl['recipient_name'], $pl['recipient_email'] );
			$data['pairloom']    = $pl;
			$data['pl_line_key'] = md5( wp_json_encode( $pl ) );
		}
		return $data;
	},
	10,
	2
);

/**
 * Catalogue buttons: products that need personalising link to the product page.
 */
add_filter(
	'woocommerce_loop_add_to_cart_link',
	function ( $html, $product ) {
		if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() && pairloom_needs_personalising( $product ) ) {
			return sprintf(
				'<a href="%1$s" class="button pl-personalise-btn" aria-label="%2$s">%3$s</a>',
				esc_url( $product->get_permalink() ),
				/* translators: %s: product name */
				esc_attr( sprintf( __( 'Personalise %s', 'pairloom-core' ), $product->get_name() ) ),
				esc_html__( 'Personalise', 'pairloom-core' )
			);
		}
		return $html;
	},
	10,
	2
);
