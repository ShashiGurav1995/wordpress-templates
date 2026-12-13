<?php
/**
 * The personaliser on product pages (The hold → The say → Extras), live preview markup,
 * validation, cart and order item data, add-on pricing, team and wedding volume pricing,
 * the free-shipping progress bar and the gift option at checkout.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Posted value, sanitised as text.
 *
 * @param string $key     Key without prefix.
 * @param string $default Default.
 * @return string
 */
function sayhold_posted( $key, $default = '' ) {
	// Nonce: WooCommerce's add-to-cart form handler; values are only sanitised and validated here.
	if ( ! isset( $_POST[ 'sh_' . $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return $default;
	}
	return trim( sanitize_text_field( wp_unslash( $_POST[ 'sh_' . $key ] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
}

/**
 * Does this product use the personaliser?
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function sayhold_is_personalised( $product ) {
	if ( ! $product ) {
		return false;
	}
	$b = sayhold_bundle( $product );
	return $b['enabled'];
}

/**
 * Default formats when a product has none assigned.
 *
 * @return array slug => label
 */
function sayhold_default_formats() {
	return array(
		'video-message' => __( 'Video message', 'sayhold-core' ),
		'voice-note'    => __( 'Voice note', 'sayhold-core' ),
	);
}

/**
 * Live preview markup: the piece with its engraving, and the phone showing the Say page.
 * The theme prints it beside the gallery. If it has not been printed, the personaliser prints it.
 *
 * @param WC_Product|null $product Product.
 * @param array           $args    Optional: shape, line1, line2, for, from, format, message, compact.
 * @return string
 */
function sayhold_preview_markup( $product = null, $args = array() ) {
	$b    = $product ? sayhold_bundle( $product ) : array();
	$args = wp_parse_args(
		$args,
		array(
			'shape'   => isset( $b['shape'] ) ? $b['shape'] : 'board',
			'line1'   => __( 'For Ama', 'sayhold-core' ),
			'line2'   => __( 'Tap & listen', 'sayhold-core' ),
			'for'     => __( 'Ama', 'sayhold-core' ),
			'from'    => __( 'Dad', 'sayhold-core' ),
			'format'  => '',
			'message' => __( 'Happy birthday, kiddo. Press play when you miss home.', 'sayhold-core' ),
			'code'    => 'K7F2-QM9D',
			'compact' => false,
		)
	);
	if ( ! $args['format'] && ! empty( $b['formats'] ) ) {
		$args['format'] = (string) key( $b['formats'] );
	}
	if ( ! $args['format'] ) {
		$args['format'] = 'voice-note';
	}
	$finish = '';
	if ( ! empty( $b['finishes'][0]['name'] ) ) {
		$finish = sanitize_title( $b['finishes'][0]['name'] );
	}
	ob_start();
	?>
	<div class="sh-preview<?php echo $args['compact'] ? ' sh-preview--compact' : ''; ?>" data-sh-preview data-shape="<?php echo esc_attr( $args['shape'] ); ?>" data-finish="<?php echo esc_attr( $finish ); ?>" aria-label="<?php esc_attr_e( 'Live preview', 'sayhold-core' ); ?>">
		<div class="sh-preview__hold">
			<span class="sh-preview__label"><?php esc_html_e( 'The hold', 'sayhold-core' ); ?></span>
			<div class="sh-object sh-object--<?php echo esc_attr( $args['shape'] ); ?>">
				<div class="sh-object__face">
					<span class="sh-object__line" data-sh-out="line1"><?php echo esc_html( $args['line1'] ); ?></span>
					<span class="sh-object__line sh-object__line--2" data-sh-out="line2"><?php echo esc_html( $args['line2'] ); ?></span>
					<span class="sh-object__tag" aria-hidden="true"><?php echo sayhold_icon( 'tap' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				</div>
			</div>
		</div>
		<div class="sh-preview__say">
			<span class="sh-preview__label"><?php esc_html_e( 'The say', 'sayhold-core' ); ?></span>
			<div class="sh-phone">
				<div class="sh-phone__screen">
					<span class="sh-phone__code">sayhold.page/<span><?php echo esc_html( $args['code'] ); ?></span></span>
					<span class="sh-phone__for"><?php esc_html_e( 'For', 'sayhold-core' ); ?> <strong data-sh-out="for"><?php echo esc_html( $args['for'] ); ?></strong></span>
					<span class="sh-phone__media" data-sh-out="format-icon"><?php echo sayhold_icon( $args['format'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><em data-sh-out="format"><?php echo esc_html( sayhold_format_label( $args['format'] ) ); ?></em></span>
					<span class="sh-phone__wave" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
					<span class="sh-phone__msg" data-sh-out="message"><?php echo esc_html( $args['message'] ); ?></span>
					<span class="sh-phone__from">— <span data-sh-out="from"><?php echo esc_html( $args['from'] ); ?></span></span>
				</div>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Print the personaliser before the add-to-cart button.
 */
function sayhold_render_personaliser() {
	global $product;
	if ( ! $product || ! sayhold_is_personalised( $product ) || ! $product->is_purchasable() ) {
		return;
	}
	$b        = sayhold_bundle( $product );
	$formats  = $b['formats'] ? $b['formats'] : sayhold_default_formats();
	$base     = (float) wc_get_price_to_display( $product );
	$wrap     = (float) sayhold_setting( 'wrap_price' );
	$rush     = (float) sayhold_setting( 'rush_price' );
	$rush_d   = (int) sayhold_setting( 'rush_days' );
	$session  = (float) sayhold_setting( 'session_price' );
	$free_ov  = (float) sayhold_setting( 'session_free_over' );
	$sess_now = ( $free_ov > 0 && $base >= $free_ov ) ? 0 : $session;
	$lead     = $b['lead_days'];
	$lead_r   = max( 1, $lead - $rush_d );
	$min_date = wp_date( 'Y-m-d', current_time( 'timestamp' ) + DAY_IN_SECONDS );

	if ( empty( $GLOBALS['sayhold_preview_printed'] ) ) {
		echo sayhold_preview_markup( $product ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	?>
	<div class="sh-personaliser" data-sh-personaliser
		data-base="<?php echo esc_attr( $base ); ?>"
		data-shipby="<?php echo esc_attr( sayhold_ship_by_label( $lead ) ); ?>"
		data-shipby-rush="<?php echo esc_attr( sayhold_ship_by_label( $lead_r ) ); ?>">

		<?php if ( $b['finishes'] || $b['engrave_lines'] ) : ?>
		<fieldset class="sh-step">
			<legend class="sh-step__title"><span class="sh-step__num">1</span><?php esc_html_e( 'The hold', 'sayhold-core' ); ?> <small><?php esc_html_e( 'what we make', 'sayhold-core' ); ?></small></legend>
			<?php if ( $b['finishes'] ) : ?>
				<div class="sh-field">
					<span class="sh-field__label"><?php esc_html_e( 'Finish', 'sayhold-core' ); ?></span>
					<div class="sh-swatches" role="radiogroup">
						<?php foreach ( $b['finishes'] as $i => $f ) : ?>
							<label class="sh-swatch">
								<input type="radio" name="sh_finish" value="<?php echo esc_attr( $i ); ?>" data-price="<?php echo esc_attr( $f['price'] ); ?>" data-finish="<?php echo esc_attr( sanitize_title( $f['name'] ) ); ?>" <?php checked( 0 === $i ); ?>>
								<span class="sh-swatch__chip sh-finish--<?php echo esc_attr( sanitize_title( $f['name'] ) ); ?>" aria-hidden="true"></span>
								<span class="sh-swatch__name"><?php echo esc_html( $f['name'] ); ?><?php echo $f['price'] > 0 ? ' <em>+' . esc_html( sayhold_money( $f['price'] ) ) . '</em>' : ''; ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
			<?php for ( $l = 1; $l <= $b['engrave_lines']; $l++ ) : ?>
				<div class="sh-field">
					<label class="sh-field__label" for="sh_line<?php echo esc_attr( $l ); ?>">
						<?php
						/* translators: %d: line number. */
						echo esc_html( 1 === $b['engrave_lines'] ? __( 'Engraving', 'sayhold-core' ) : sprintf( __( 'Engraving, line %d', 'sayhold-core' ), $l ) );
						?>
						<span class="sh-count" data-sh-count="sh_line<?php echo esc_attr( $l ); ?>">0/<?php echo esc_html( $b['engrave_chars'] ); ?></span>
					</label>
					<input type="text" id="sh_line<?php echo esc_attr( $l ); ?>" name="sh_line<?php echo esc_attr( $l ); ?>" maxlength="<?php echo esc_attr( $b['engrave_chars'] ); ?>" value="<?php echo esc_attr( sayhold_posted( 'line' . $l ) ); ?>" data-sh-in="line<?php echo esc_attr( $l ); ?>" autocomplete="off" placeholder="<?php echo esc_attr( 1 === $l ? __( 'For Ama', 'sayhold-core' ) : __( 'Tap & listen', 'sayhold-core' ) ); ?>">
				</div>
			<?php endfor; ?>
			<p class="sh-hint"><?php esc_html_e( 'Leave engraving empty for a plain piece. You approve a proof before anything is made.', 'sayhold-core' ); ?></p>
		</fieldset>
		<?php endif; ?>

		<fieldset class="sh-step">
			<legend class="sh-step__title"><span class="sh-step__num"><?php echo ( $b['finishes'] || $b['engrave_lines'] ) ? '2' : '1'; ?></span><?php esc_html_e( 'The say', 'sayhold-core' ); ?> <small><?php esc_html_e( 'what the tap plays', 'sayhold-core' ); ?></small></legend>
			<div class="sh-field">
				<span class="sh-field__label"><?php esc_html_e( 'Say format', 'sayhold-core' ); ?></span>
				<div class="sh-formats" role="radiogroup">
					<?php
					$first = true;
					foreach ( $formats as $slug => $label ) :
						?>
						<label class="sh-format">
							<input type="radio" name="sh_format" value="<?php echo esc_attr( $slug ); ?>" data-sh-in="format" data-label="<?php echo esc_attr( $label ); ?>" <?php checked( sayhold_posted( 'format' ) ? sayhold_posted( 'format' ) === $slug : $first ); ?>>
							<span><?php echo sayhold_icon( $slug ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $label ); ?></span>
						</label>
						<?php
						$first = false;
					endforeach;
					?>
				</div>
				<p class="sh-hint">
					<?php
					/* translators: %d: minutes. */
					echo esc_html( sprintf( __( 'Up to %d minutes of video or audio, hosted for life. You can re-record it any time.', 'sayhold-core' ), $b['say_minutes'] ) );
					?>
				</p>
			</div>
			<div class="sh-field-row">
				<div class="sh-field">
					<label class="sh-field__label" for="sh_for"><?php esc_html_e( 'For', 'sayhold-core' ); ?> <abbr title="<?php esc_attr_e( 'required', 'sayhold-core' ); ?>">*</abbr></label>
					<input type="text" id="sh_for" name="sh_for" maxlength="40" required value="<?php echo esc_attr( sayhold_posted( 'for' ) ); ?>" data-sh-in="for" placeholder="<?php esc_attr_e( 'Their name', 'sayhold-core' ); ?>">
				</div>
				<div class="sh-field">
					<label class="sh-field__label" for="sh_from"><?php esc_html_e( 'From', 'sayhold-core' ); ?></label>
					<input type="text" id="sh_from" name="sh_from" maxlength="40" value="<?php echo esc_attr( sayhold_posted( 'from' ) ); ?>" data-sh-in="from" placeholder="<?php esc_attr_e( 'Your name', 'sayhold-core' ); ?>">
				</div>
			</div>
			<div class="sh-field">
				<label class="sh-field__label" for="sh_message"><?php esc_html_e( 'Note on the Say page', 'sayhold-core' ); ?> <span class="sh-count" data-sh-count="sh_message">0/400</span></label>
				<textarea id="sh_message" name="sh_message" rows="3" maxlength="400" data-sh-in="message" placeholder="<?php esc_attr_e( 'A few words shown under the recording.', 'sayhold-core' ); ?>"><?php echo esc_textarea( sayhold_posted( 'message' ) ); ?></textarea>
			</div>
			<details class="sh-more">
				<summary><?php esc_html_e( 'Recording link, timed reveal and recipient email (optional)', 'sayhold-core' ); ?></summary>
				<div class="sh-field">
					<label class="sh-field__label" for="sh_link"><?php esc_html_e( 'Link to your recording', 'sayhold-core' ); ?></label>
					<input type="url" id="sh_link" name="sh_link" maxlength="300" value="<?php echo esc_attr( sayhold_posted( 'link' ) ); ?>" placeholder="https://">
					<p class="sh-hint"><?php esc_html_e( 'A YouTube, Vimeo, Spotify or SoundCloud link, or a direct MP3 or MP4 file. Not ready yet? Add it after checkout from your Say page, or book a free recording session.', 'sayhold-core' ); ?></p>
				</div>
				<div class="sh-field-row">
					<div class="sh-field">
						<label class="sh-field__label" for="sh_reveal"><?php esc_html_e( 'Keep it locked until', 'sayhold-core' ); ?></label>
						<input type="date" id="sh_reveal" name="sh_reveal" min="<?php echo esc_attr( $min_date ); ?>" value="<?php echo esc_attr( sayhold_posted( 'reveal' ) ); ?>">
					</div>
					<div class="sh-field">
						<label class="sh-field__label" for="sh_notify"><?php esc_html_e( 'Email them when it opens', 'sayhold-core' ); ?></label>
						<input type="email" id="sh_notify" name="sh_notify" maxlength="120" value="<?php echo esc_attr( sayhold_posted( 'notify' ) ); ?>" placeholder="name@example.com">
					</div>
				</div>
			</details>
		</fieldset>

		<fieldset class="sh-step">
			<legend class="sh-step__title"><span class="sh-step__num"><?php echo ( $b['finishes'] || $b['engrave_lines'] ) ? '3' : '2'; ?></span><?php esc_html_e( 'Extras', 'sayhold-core' ); ?></legend>
			<label class="sh-extra">
				<input type="checkbox" name="sh_wrap" value="1" data-price="<?php echo esc_attr( $wrap ); ?>" <?php checked( '1', sayhold_posted( 'wrap' ) ); ?>>
				<span><?php echo sayhold_icon( 'gift' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><strong><?php esc_html_e( 'Gift wrap and handwritten card', 'sayhold-core' ); ?></strong> <em>+<?php echo esc_html( sayhold_money( $wrap ) ); ?></em></span>
			</label>
			<label class="sh-extra">
				<input type="checkbox" name="sh_rush" value="1" data-price="<?php echo esc_attr( $rush ); ?>" data-sh-rush <?php checked( '1', sayhold_posted( 'rush' ) ); ?>>
				<span><?php echo sayhold_icon( 'bolt' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><strong><?php esc_html_e( 'Rush making', 'sayhold-core' ); ?></strong>
				<?php
				/* translators: %d: days. */
				echo esc_html( sprintf( _n( '(%d day sooner)', '(%d days sooner)', $lead - $lead_r, 'sayhold-core' ), $lead - $lead_r ) );
				?>
				<em>+<?php echo esc_html( sayhold_money( $rush ) ); ?></em></span>
			</label>
			<label class="sh-extra">
				<input type="checkbox" name="sh_session" value="1" data-price="<?php echo esc_attr( $sess_now ); ?>" <?php checked( '1', sayhold_posted( 'session' ) ); ?>>
				<span><?php echo sayhold_icon( 'mic' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><strong><?php esc_html_e( 'Studio recording session', 'sayhold-core' ); ?></strong> <em><?php echo $sess_now > 0 ? '+' . esc_html( sayhold_money( $sess_now ) ) : esc_html__( 'Free with this piece', 'sayhold-core' ); ?></em></span>
			</label>
		</fieldset>

		<div class="sh-total" aria-live="polite">
			<span><?php esc_html_e( 'Your bundle', 'sayhold-core' ); ?> <strong data-sh-total><?php echo esc_html( sayhold_money( $base ) ); ?></strong></span>
			<span class="sh-total__ship"><?php echo sayhold_icon( 'truck' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Ships by', 'sayhold-core' ); ?> <strong data-sh-shipby><?php echo esc_html( sayhold_ship_by_label( $lead ) ); ?></strong> <?php esc_html_e( 'after proof approval', 'sayhold-core' ); ?></span>
		</div>
	</div>
	<?php
}
add_action( 'woocommerce_before_add_to_cart_button', 'sayhold_render_personaliser', 5 );

/**
 * Validate the personaliser.
 */
add_filter(
	'woocommerce_add_to_cart_validation',
	function ( $passed, $product_id ) {
		$product = wc_get_product( $product_id );
		if ( ! $product || ! sayhold_is_personalised( $product ) ) {
			return $passed;
		}
		// Adds from the catalogue (no personaliser on the page) go to the product page instead.
		if ( ! isset( $_POST['sh_for'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			wc_add_notice( __( 'Tell us who it is for first: personalise it on the product page.', 'sayhold-core' ), 'notice' );
			return false;
		}
		$b = sayhold_bundle( $product );
		if ( '' === sayhold_posted( 'for' ) ) {
			wc_add_notice( __( 'Please add who the gift is for.', 'sayhold-core' ), 'error' );
			$passed = false;
		}
		for ( $l = 1; $l <= $b['engrave_lines']; $l++ ) {
			if ( mb_strlen( sayhold_posted( 'line' . $l ) ) > $b['engrave_chars'] ) {
				/* translators: 1: line number, 2: character limit. */
				wc_add_notice( sprintf( __( 'Engraving line %1$d is longer than %2$d characters.', 'sayhold-core' ), $l, $b['engrave_chars'] ), 'error' );
				$passed = false;
			}
		}
		$link = sayhold_posted( 'link' );
		if ( '' !== $link && ! wp_http_validate_url( $link ) ) {
			wc_add_notice( __( 'The recording link does not look like a web address. You can also leave it empty and add it later.', 'sayhold-core' ), 'error' );
			$passed = false;
		}
		$notify = sayhold_posted( 'notify' );
		if ( '' !== $notify && ! is_email( $notify ) ) {
			wc_add_notice( __( 'Please check the recipient email address.', 'sayhold-core' ), 'error' );
			$passed = false;
		}
		$reveal = sayhold_posted( 'reveal' );
		if ( '' !== $reveal ) {
			$ts = strtotime( $reveal . ' 00:00:00' );
			if ( ! $ts || $reveal <= wp_date( 'Y-m-d' ) ) {
				wc_add_notice( __( 'The reveal date needs to be in the future.', 'sayhold-core' ), 'error' );
				$passed = false;
			}
		}
		$formats = $b['formats'] ? $b['formats'] : sayhold_default_formats();
		$format  = sayhold_posted( 'format' );
		if ( '' !== $format && ! isset( $formats[ $format ] ) ) {
			wc_add_notice( __( 'Please pick one of the Say formats shown.', 'sayhold-core' ), 'error' );
			$passed = false;
		}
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
		$product = wc_get_product( $product_id );
		if ( ! $product || ! sayhold_is_personalised( $product ) || ! isset( $_POST['sh_for'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return $data;
		}
		$b       = sayhold_bundle( $product );
		$formats = $b['formats'] ? $b['formats'] : sayhold_default_formats();
		$format  = sayhold_posted( 'format' );
		if ( ! isset( $formats[ $format ] ) ) {
			$format = (string) key( $formats );
		}
		$finish_i = (int) sayhold_posted( 'finish', '0' );
		$finish   = isset( $b['finishes'][ $finish_i ] ) ? $b['finishes'][ $finish_i ] : null;
		$lines    = array();
		for ( $l = 1; $l <= $b['engrave_lines']; $l++ ) {
			$v = mb_substr( sayhold_posted( 'line' . $l ), 0, $b['engrave_chars'] );
			if ( '' !== $v ) {
				$lines[] = $v;
			}
		}
		$message = isset( $_POST['sh_message'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['sh_message'] ) ), 0, 400 ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$link    = sayhold_posted( 'link' );

		$data['sayhold'] = array(
			'finish'        => $finish ? $finish['name'] : '',
			'finish_price'  => $finish ? (float) $finish['price'] : 0,
			'lines'         => $lines,
			'for'           => mb_substr( sayhold_posted( 'for' ), 0, 40 ),
			'from'          => mb_substr( sayhold_posted( 'from' ), 0, 40 ),
			'format'        => $format,
			'message'       => $message,
			'link'          => $link ? esc_url_raw( $link ) : '',
			'reveal'        => preg_match( '/^\d{4}-\d{2}-\d{2}$/', sayhold_posted( 'reveal' ) ) ? sayhold_posted( 'reveal' ) : '',
			'notify'        => sanitize_email( sayhold_posted( 'notify' ) ),
			'wrap'          => '1' === sayhold_posted( 'wrap' ),
			'rush'          => '1' === sayhold_posted( 'rush' ),
			'session'       => '1' === sayhold_posted( 'session' ),
			'shape'         => $b['shape'],
		);
		$data['sayhold_key'] = md5( wp_json_encode( $data['sayhold'] ) . microtime() );
		return $data;
	},
	10,
	2
);

/**
 * Extras total for a personalisation array at a given base price.
 *
 * @param array $sh   Personalisation.
 * @param float $base Base unit price.
 * @return float
 */
function sayhold_extras_total( $sh, $base ) {
	$extra = (float) $sh['finish_price'];
	if ( ! empty( $sh['wrap'] ) ) {
		$extra += (float) sayhold_setting( 'wrap_price' );
	}
	if ( ! empty( $sh['rush'] ) ) {
		$extra += (float) sayhold_setting( 'rush_price' );
	}
	if ( ! empty( $sh['session'] ) ) {
		$free_over = (float) sayhold_setting( 'session_free_over' );
		if ( ! ( $free_over > 0 && $base >= $free_over ) ) {
			$extra += (float) sayhold_setting( 'session_price' );
		}
	}
	return $extra;
}

/**
 * Apply add-on prices to cart items.
 */
add_action(
	'woocommerce_before_calculate_totals',
	function ( $cart ) {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return;
		}
		foreach ( $cart->get_cart() as $item ) {
			if ( empty( $item['sayhold'] ) ) {
				continue;
			}
			$fresh = wc_get_product( $item['data']->get_id() );
			if ( ! $fresh ) {
				continue;
			}
			$base = (float) $fresh->get_price();
			$item['data']->set_price( $base + sayhold_extras_total( $item['sayhold'], $base ) );
		}
	},
	20
);

/**
 * Human-readable personalisation lines.
 *
 * @param array $sh Personalisation.
 * @return array[] Each: key, value.
 */
function sayhold_describe( $sh ) {
	$rows = array();
	if ( ! empty( $sh['finish'] ) ) {
		$rows[] = array( __( 'Finish', 'sayhold-core' ), $sh['finish'] );
	}
	if ( ! empty( $sh['lines'] ) ) {
		$rows[] = array( __( 'Engraving', 'sayhold-core' ), implode( ' / ', $sh['lines'] ) );
	}
	$who = $sh['for'];
	if ( ! empty( $sh['from'] ) ) {
		/* translators: 1: recipient, 2: sender. */
		$who = sprintf( __( '%1$s, from %2$s', 'sayhold-core' ), $sh['for'], $sh['from'] );
	}
	$rows[] = array( __( 'For', 'sayhold-core' ), $who );
	$rows[] = array( __( 'Say page', 'sayhold-core' ), sayhold_format_label( $sh['format'] ) . ( ! empty( $sh['link'] ) ? ' · ' . __( 'link added', 'sayhold-core' ) : ' · ' . __( 'record after checkout', 'sayhold-core' ) ) );
	if ( ! empty( $sh['reveal'] ) ) {
		$rows[] = array( __( 'Opens on', 'sayhold-core' ), wp_date( get_option( 'date_format' ), strtotime( $sh['reveal'] ) ) );
	}
	$extras = array();
	if ( ! empty( $sh['wrap'] ) ) {
		$extras[] = __( 'Gift wrap', 'sayhold-core' );
	}
	if ( ! empty( $sh['rush'] ) ) {
		$extras[] = __( 'Rush making', 'sayhold-core' );
	}
	if ( ! empty( $sh['session'] ) ) {
		$extras[] = __( 'Recording session', 'sayhold-core' );
	}
	if ( $extras ) {
		$rows[] = array( __( 'Extras', 'sayhold-core' ), implode( ', ', $extras ) );
	}
	return $rows;
}

add_filter(
	'woocommerce_get_item_data',
	function ( $item_data, $cart_item ) {
		if ( empty( $cart_item['sayhold'] ) ) {
			return $item_data;
		}
		foreach ( sayhold_describe( $cart_item['sayhold'] ) as $row ) {
			$item_data[] = array(
				'key'     => $row[0],
				'value'   => $row[1],
				'display' => esc_html( $row[1] ),
			);
		}
		return $item_data;
	},
	10,
	2
);

/**
 * Copy personalisation onto the order line item.
 */
add_action(
	'woocommerce_checkout_create_order_line_item',
	function ( $item, $cart_item_key, $values ) {
		if ( empty( $values['sayhold'] ) ) {
			return;
		}
		foreach ( sayhold_describe( $values['sayhold'] ) as $row ) {
			$item->add_meta_data( $row[0], $row[1] );
		}
		$item->add_meta_data( '_sh_data', $values['sayhold'] );
	},
	10,
	3
);

/**
 * Personalisation stored on an order item.
 *
 * @param WC_Order_Item_Product $item Item.
 * @return array|null
 */
function sayhold_item_data( $item ) {
	$d = $item->get_meta( '_sh_data' );
	return is_array( $d ) ? $d : null;
}

/**
 * Team and wedding volume pricing: a percentage off personalised pieces once the quantity reaches a tier.
 */
add_action(
	'woocommerce_cart_calculate_fees',
	function ( $cart ) {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return;
		}
		$qty      = 0;
		$subtotal = 0;
		foreach ( $cart->get_cart() as $item ) {
			if ( ! empty( $item['sayhold'] ) ) {
				$qty      += (int) $item['quantity'];
				$subtotal += (float) $item['line_subtotal'];
			}
		}
		$pct = 0;
		foreach ( sayhold_volume_tiers() as $tier ) {
			if ( $qty >= $tier[0] ) {
				$pct = $tier[1];
			}
		}
		if ( $pct > 0 && $subtotal > 0 ) {
			/* translators: %s: percent. */
			$cart->add_fee( sprintf( __( 'Team & wedding pricing (%s%% off)', 'sayhold-core' ), wc_format_localized_decimal( $pct ) ), -round( $subtotal * $pct / 100, 2 ), false );
		}
	}
);

/**
 * Free-shipping progress bar.
 *
 * @return string
 */
function sayhold_free_ship_html() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return '';
	}
	$threshold = (float) sayhold_setting( 'free_ship_over' );
	if ( $threshold <= 0 ) {
		return '';
	}
	$total = (float) WC()->cart->get_displayed_subtotal();
	$left  = max( 0, $threshold - $total );
	$pct   = min( 100, round( $total / $threshold * 100 ) );
	if ( $left > 0 ) {
		/* translators: %s: amount left. */
		$msg = sprintf( __( 'Add %s more for free standard shipping.', 'sayhold-core' ), '<strong>' . wc_price( $left ) . '</strong>' );
	} else {
		$msg = __( 'Your order ships free.', 'sayhold-core' );
	}
	return '<div class="sh-shipbar"><p>' . wp_kses_post( $msg ) . '</p><span class="sh-shipbar__track"><span style="width:' . esc_attr( $pct ) . '%"></span></span></div>';
}
add_action(
	'woocommerce_before_cart_table',
	function () {
		echo sayhold_free_ship_html(); // phpcs:ignore WordPress.Security.EscapeOutput
	}
);
add_action(
	'woocommerce_widget_shopping_cart_before_buttons',
	function () {
		echo sayhold_free_ship_html(); // phpcs:ignore WordPress.Security.EscapeOutput
	}
);

/**
 * Catalogue buttons for personalised pieces link to the product page.
 */
add_filter(
	'woocommerce_loop_add_to_cart_link',
	function ( $html, $product ) {
		if ( sayhold_is_personalised( $product ) ) {
			return sprintf( '<a href="%s" class="button sh-btn-personalise">%s</a>', esc_url( $product->get_permalink() ), esc_html__( 'Personalise', 'sayhold-core' ) );
		}
		return $html;
	},
	10,
	2
);
add_filter(
	'woocommerce_product_single_add_to_cart_text',
	function ( $text, $product ) {
		return sayhold_is_personalised( $product ) ? __( 'Add to bag', 'sayhold-core' ) : $text;
	},
	10,
	2
);

/**
 * Checkout: gift option and clearer notes label.
 */
add_filter(
	'woocommerce_checkout_fields',
	function ( $fields ) {
		if ( isset( $fields['order']['order_comments'] ) ) {
			$fields['order']['order_comments']['label']       = __( 'Card message or delivery notes', 'sayhold-core' );
			$fields['order']['order_comments']['placeholder'] = __( 'Handwritten card text if you added gift wrap, or notes for the courier.', 'sayhold-core' );
		}
		$fields['order']['sh_gift'] = array(
			'type'     => 'checkbox',
			'label'    => __( 'This is a gift: leave prices off the packing slip', 'sayhold-core' ),
			'required' => false,
			'class'    => array( 'form-row-wide', 'sh-gift-check' ),
			'priority' => 5,
		);
		return $fields;
	}
);
add_action(
	'woocommerce_checkout_create_order',
	function ( $order, $data ) {
		if ( ! empty( $data['sh_gift'] ) ) {
			$order->update_meta_data( '_sh_gift', 'yes' );
		}
	},
	10,
	2
);
add_action(
	'woocommerce_admin_order_data_after_shipping_address',
	function ( $order ) {
		if ( 'yes' === $order->get_meta( '_sh_gift' ) ) {
			echo '<p><strong>' . esc_html__( 'Gift order:', 'sayhold-core' ) . '</strong> ' . esc_html__( 'leave prices off the packing slip.', 'sayhold-core' ) . '</p>';
		}
	}
);
