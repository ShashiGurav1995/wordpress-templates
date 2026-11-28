<?php
/**
 * "Return your empties": customers send back used refill pouches and pumps.
 * Each request gets a reference; when staff mark it received and credited,
 * a single-use WooCommerce coupon worth (pouches × credit per pouch) is
 * created for the customer's email and sent to them.
 *
 * Shortcode: [morrow_pouch_return]
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function morrow_return_statuses() {
	return array(
		'requested'  => __( 'Requested', 'morrow-bath-core' ),
		'label_sent' => __( 'Label sent', 'morrow-bath-core' ),
		'received'   => __( 'Received', 'morrow-bath-core' ),
		'credited'   => __( 'Credited', 'morrow-bath-core' ),
		'declined'   => __( 'Declined', 'morrow-bath-core' ),
	);
}

function morrow_return_methods() {
	return array(
		'label'   => __( 'Email me a free mail-back label', 'morrow-bath-core' ),
		'dropoff' => __( 'I’ll drop them at the Berkeley studio', 'morrow-bath-core' ),
	);
}

function morrow_return_items() {
	return array(
		'pouches' => __( 'Refill pouches', 'morrow-bath-core' ),
		'pumps'   => __( 'Pumps and caps', 'morrow-bath-core' ),
		'tins'    => __( 'Bar tins', 'morrow-bath-core' ),
	);
}

add_shortcode( 'morrow_pouch_return', 'morrow_return_shortcode' );
function morrow_return_shortcode() {
	$user   = wp_get_current_user();
	$credit = (float) morrow_setting( 'pouch_credit' );
	ob_start();
	echo morrow_form_notice( 'return' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
	<form class="mb-form mb-return-form" id="return-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php echo morrow_form_fields( 'morrow_return' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="mb-row">
			<label><?php esc_html_e( 'Name', 'morrow-bath-core' ); ?>
				<input type="text" name="name" maxlength="120" autocomplete="name" required value="<?php echo esc_attr( $user->exists() ? $user->display_name : '' ); ?>">
			</label>
			<label><?php esc_html_e( 'Email', 'morrow-bath-core' ); ?>
				<input type="email" name="email" maxlength="190" autocomplete="email" required value="<?php echo esc_attr( $user->exists() ? $user->user_email : '' ); ?>">
			</label>
		</div>
		<div class="mb-row">
			<label><?php esc_html_e( 'How many empties?', 'morrow-bath-core' ); ?>
				<input type="number" name="pouches" min="1" max="40" value="3" required>
			</label>
			<label><?php esc_html_e( 'Order number (optional)', 'morrow-bath-core' ); ?>
				<input type="text" name="order_number" maxlength="40" inputmode="numeric">
			</label>
		</div>
		<fieldset class="mb-checks">
			<legend><?php esc_html_e( 'What are you sending?', 'morrow-bath-core' ); ?></legend>
			<?php foreach ( morrow_return_items() as $key => $label ) : ?>
				<label><input type="checkbox" name="items[]" value="<?php echo esc_attr( $key ); ?>" <?php checked( 'pouches', $key ); ?>> <?php echo esc_html( $label ); ?></label>
			<?php endforeach; ?>
		</fieldset>
		<fieldset class="mb-checks">
			<legend><?php esc_html_e( 'How will they get to us?', 'morrow-bath-core' ); ?></legend>
			<?php foreach ( morrow_return_methods() as $key => $label ) : ?>
				<label><input type="radio" name="method" value="<?php echo esc_attr( $key ); ?>" <?php checked( 'label', $key ); ?>> <?php echo esc_html( $label ); ?></label>
			<?php endforeach; ?>
		</fieldset>
		<label class="mb-address-field"><?php esc_html_e( 'Postal address for the label', 'morrow-bath-core' ); ?>
			<textarea name="address" rows="3" maxlength="500" autocomplete="street-address"></textarea>
		</label>
		<p class="mb-hint">
			<?php
			echo esc_html(
				$credit > 0
					? sprintf( /* translators: %s amount */ __( 'Rinse them out, pack them flat, and we’ll add %s of store credit per empty once they arrive.', 'morrow-bath-core' ), morrow_money( $credit ) )
					: __( 'Rinse them out and pack them flat. We clean and refill or recycle everything you send.', 'morrow-bath-core' )
			);
			?>
		</p>
		<button class="button" type="submit"><?php esc_html_e( 'Start my return', 'morrow-bath-core' ); ?></button>
	</form>
	<?php
	return ob_get_clean();
}

add_filter(
	'morrow_form_messages',
	function ( $messages, $form, $ref ) {
		if ( 'return' !== $form ) {
			return $messages;
		}
		return array(
			'ok'      => sprintf( /* translators: %s reference */ __( '<strong>Thank you for closing the loop.</strong> Your return reference is <b>%s</b> — write it on the parcel. We’ve emailed the next steps.', 'morrow-bath-core' ), esc_html( $ref ) ),
			'missing' => __( 'Please add your name, a valid email and how many empties you’re sending.', 'morrow-bath-core' ),
			'address' => __( 'Please add a postal address so we can send your mail-back label.', 'morrow-bath-core' ),
			'busy'    => __( 'You’ve sent a few requests in a short time. Please wait a few minutes and try again.', 'morrow-bath-core' ),
			'invalid' => __( 'Your session expired. Please submit the form again.', 'morrow-bath-core' ),
		);
	},
	10,
	3
);

add_action( 'admin_post_morrow_return', 'morrow_return_handle' );
add_action( 'admin_post_nopriv_morrow_return', 'morrow_return_handle' );
function morrow_return_handle() {
	$fail = function ( $code ) {
		morrow_redirect_back(
			array(
				'mb_form'   => 'return',
				'mb_status' => 'error',
				'mb_err'    => $code,
			),
			'return-form'
		);
	};
	if ( ! morrow_form_valid( 'morrow_return' ) ) {
		$fail( 'invalid' );
	}
	$name    = morrow_post( 'name' );
	$email   = morrow_post( 'email', 'email' );
	$pouches = max( 0, min( 40, morrow_post( 'pouches', 'int' ) ) );
	$method  = morrow_post( 'method', 'key' );
	$method  = isset( morrow_return_methods()[ $method ] ) ? $method : 'label';
	$address = morrow_post( 'address', 'textarea' );
	if ( ! $name || ! is_email( $email ) || $pouches < 1 ) {
		$fail( 'missing' );
	}
	if ( 'label' === $method && strlen( trim( $address ) ) < 8 ) {
		$fail( 'address' );
	}
	if ( morrow_rate_limited( 'return', 3, 900 ) ) {
		$fail( 'busy' );
	}
	$allowed = array_keys( morrow_return_items() );
	$items   = isset( $_POST['items'] ) ? array_intersect( array_map( 'sanitize_key', (array) wp_unslash( $_POST['items'] ) ), $allowed ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$items   = $items ? $items : array( 'pouches' );

	global $wpdb;
	$table = morrow_table( 'returns' );
	$now   = current_time( 'mysql' );
	$ref   = morrow_new_reference( 'ME', $table );
	$wpdb->insert(
		$table,
		array(
			'reference'    => $ref,
			'name'         => $name,
			'email'        => $email,
			'order_number' => preg_replace( '/[^0-9A-Za-z\-]/', '', morrow_post( 'order_number' ) ),
			'pouches'      => $pouches,
			'items'        => implode( ',', $items ),
			'method'       => $method,
			'address'      => 'label' === $method ? $address : '',
			'status'       => 'requested',
			'user_id'      => get_current_user_id(),
			'created_at'   => $now,
			'updated_at'   => $now,
		)
	);
	$id = (int) $wpdb->insert_id;
	if ( $id ) {
		morrow_return_emails( $id, 'new' );
	}
	morrow_redirect_back(
		array(
			'mb_form'   => 'return',
			'mb_status' => 'ok',
			'mb_ref'    => $ref,
		),
		'return-form'
	);
}

function morrow_return_get( $id ) {
	global $wpdb;
	$table = morrow_table( 'returns' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

function morrow_return_emails( $id, $event ) {
	$r = morrow_return_get( $id );
	if ( ! $r ) {
		return;
	}
	$methods = morrow_return_methods();
	$details = morrow_mail_table(
		array(
			__( 'Reference', 'morrow-bath-core' ) => $r->reference,
			__( 'Empties', 'morrow-bath-core' )   => $r->pouches,
			__( 'Method', 'morrow-bath-core' )    => isset( $methods[ $r->method ] ) ? $methods[ $r->method ] : $r->method,
		)
	);
	if ( 'new' === $event ) {
		$next = 'dropoff' === $r->method
			? sprintf( esc_html__( 'Bring them to %s (Tue–Sat, 10am–5pm) with your reference on the bag.', 'morrow-bath-core' ), esc_html( morrow_setting( 'studio_address' ) ) )
			: esc_html__( 'We’ll email a prepaid mail-back label within two working days.', 'morrow-bath-core' );
		morrow_mail(
			$r->email,
			sprintf( __( 'Your empties return %s', 'morrow-bath-core' ), $r->reference ),
			__( 'Thanks for sending them back', 'morrow-bath-core' ),
			'<p>' . sprintf( esc_html__( 'Hi %s,', 'morrow-bath-core' ), esc_html( $r->name ) ) . '</p><p>' . $next . '</p>' . $details
		);
		morrow_mail(
			morrow_notify_email(),
			sprintf( '[Morrow] New empties return %s', $r->reference ),
			'New empties return',
			$details . morrow_mail_table(
				array(
					'Name'    => $r->name,
					'Email'   => $r->email,
					'Order'   => $r->order_number,
					'Items'   => $r->items,
					'Address' => (string) $r->address,
				)
			),
			$r->email
		);
	} elseif ( 'credited' === $event && $r->coupon_code ) {
		morrow_mail(
			$r->email,
			__( 'Your empties arrived — here’s your store credit', 'morrow-bath-core' ),
			__( 'Store credit added', 'morrow-bath-core' ),
			'<p>' . sprintf( esc_html__( 'Hi %s, your empties arrived safely. Thank you!', 'morrow-bath-core' ), esc_html( $r->name ) ) . '</p>'
			. '<p>' . sprintf( esc_html__( 'Use code %1$s at checkout for %2$s off your next order.', 'morrow-bath-core' ), '<b style="font-size:18px">' . esc_html( $r->coupon_code ) . '</b>', esc_html( morrow_money( $r->credit_amount ) ) ) . '</p>' . $details
		);
	}
}

/**
 * Create the store-credit coupon for a return (idempotent) and return its code.
 */
function morrow_return_issue_credit( $id ) {
	$r = morrow_return_get( $id );
	if ( ! $r || ! class_exists( 'WC_Coupon' ) ) {
		return '';
	}
	if ( $r->coupon_code ) {
		return $r->coupon_code;
	}
	$amount = round( (float) $r->pouches * (float) morrow_setting( 'pouch_credit' ), 2 );
	if ( $amount <= 0 ) {
		return '';
	}
	$code   = strtolower( 'empties-' . preg_replace( '/^ME-/', '', $r->reference ) );
	$coupon = new WC_Coupon();
	$coupon->set_code( $code );
	$coupon->set_description( sprintf( 'Store credit for empties return %s (%d × %s).', $r->reference, $r->pouches, morrow_money( morrow_setting( 'pouch_credit' ) ) ) );
	$coupon->set_discount_type( 'fixed_cart' );
	$coupon->set_amount( $amount );
	$coupon->set_usage_limit( 1 );
	$coupon->set_email_restrictions( array( strtolower( $r->email ) ) );
	$coupon->set_date_expires( strtotime( '+12 months' ) );
	$coupon->save();

	global $wpdb;
	$wpdb->update(
		morrow_table( 'returns' ),
		array(
			'coupon_code'   => $code,
			'credit_amount' => $amount,
			'updated_at'    => current_time( 'mysql' ),
		),
		array( 'id' => $id )
	);
	return $code;
}

function morrow_return_set_status( $id, $status, $note = null ) {
	global $wpdb;
	if ( ! isset( morrow_return_statuses()[ $status ] ) ) {
		return false;
	}
	$before = morrow_return_get( $id );
	if ( ! $before ) {
		return false;
	}
	$data = array(
		'status'     => $status,
		'updated_at' => current_time( 'mysql' ),
	);
	if ( null !== $note ) {
		$data['admin_note'] = $note;
	}
	$wpdb->update( morrow_table( 'returns' ), $data, array( 'id' => $id ) );
	if ( 'credited' === $status && 'credited' !== $before->status ) {
		morrow_return_issue_credit( $id );
		morrow_return_emails( $id, 'credited' );
	}
	return true;
}
