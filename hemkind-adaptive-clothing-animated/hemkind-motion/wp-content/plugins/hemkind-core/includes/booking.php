<?php
/**
 * Free fit-consultation bookings: [hemkind_booking_form] shortcode, request handling,
 * admin management (Fit consultations menu) and customer/admin emails.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Option lists.
 *
 * @param string $list slots|formats|for|statuses.
 * @return array
 */
function hemkind_core_booking_options( $list ) {
	$lists = array(
		'slots'    => array(
			'morning'   => __( 'Morning (9am–12pm)', 'hemkind-core' ),
			'afternoon' => __( 'Afternoon (12–4pm)', 'hemkind-core' ),
			'evening'   => __( 'Early evening (4–7pm)', 'hemkind-core' ),
		),
		'formats'  => array(
			'video' => __( 'Video call', 'hemkind-core' ),
			'phone' => __( 'Phone call', 'hemkind-core' ),
			'chat'  => __( 'Text chat', 'hemkind-core' ),
		),
		'for'      => array(
			'self'      => __( 'Myself', 'hemkind-core' ),
			'someone'   => __( 'Someone I care for', 'hemkind-core' ),
			'clinician' => __( 'A client or patient (clinician)', 'hemkind-core' ),
		),
		'statuses' => array(
			'requested' => __( 'Requested', 'hemkind-core' ),
			'confirmed' => __( 'Confirmed', 'hemkind-core' ),
			'completed' => __( 'Completed', 'hemkind-core' ),
			'cancelled' => __( 'Cancelled', 'hemkind-core' ),
		),
	);
	return isset( $lists[ $list ] ) ? $lists[ $list ] : array();
}

/**
 * Needs list for the form (live terms when available).
 *
 * @return array slug => label
 */
function hemkind_core_booking_needs() {
	$terms = taxonomy_exists( 'hk_need' ) ? get_terms( array( 'taxonomy' => 'hk_need', 'hide_empty' => false ) ) : array();
	if ( $terms && ! is_wp_error( $terms ) ) {
		return wp_list_pluck( $terms, 'name', 'slug' );
	}
	$out = array();
	foreach ( hemkind_core_vocabulary()['hk_need'] as $slug => $data ) {
		$out[ $slug ] = $data[0];
	}
	return $out;
}

/**
 * Register the booking post type (admin-only).
 */
function hemkind_core_register_booking_type() {
	register_post_type(
		'hk_booking',
		array(
			'labels'          => array(
				'name'          => __( 'Fit consultations', 'hemkind-core' ),
				'singular_name' => __( 'Fit consultation', 'hemkind-core' ),
				'menu_name'     => __( 'Fit consultations', 'hemkind-core' ),
				'edit_item'     => __( 'Consultation request', 'hemkind-core' ),
				'add_new_item'  => __( 'Add consultation', 'hemkind-core' ),
				'search_items'  => __( 'Search consultations', 'hemkind-core' ),
				'not_found'     => __( 'No consultation requests yet.', 'hemkind-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => class_exists( 'WooCommerce' ) ? 'hemkind-messages' : true,
			'menu_position'   => 56,
			'menu_icon'       => 'dashicons-calendar-alt',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'hemkind_core_register_booking_type' );

/**
 * Send a branded HTML email (WooCommerce template when available).
 *
 * @param string $to      Recipient.
 * @param string $subject Subject.
 * @param string $heading Heading.
 * @param string $body    HTML body.
 * @param array  $headers Extra headers.
 * @return bool
 */
function hemkind_core_mail( $to, $subject, $heading, $body, $headers = array() ) {
	if ( function_exists( 'WC' ) && WC()->mailer() ) {
		$mailer  = WC()->mailer();
		$message = $mailer->wrap_message( $heading, $body );
		return $mailer->send( $to, $subject, $message, array_merge( array( 'Content-Type: text/html; charset=UTF-8' ), $headers ) );
	}
	return wp_mail( $to, $subject, '<h2>' . esc_html( $heading ) . '</h2>' . $body, array_merge( array( 'Content-Type: text/html; charset=UTF-8' ), $headers ) );
}

/**
 * Shortcode output.
 *
 * @return string
 */
function hemkind_core_booking_shortcode() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$state  = isset( $_GET['booking'] ) ? sanitize_key( $_GET['booking'] ) : '';
	$reason = isset( $_GET['reason'] ) ? sanitize_key( $_GET['reason'] ) : '';
	$token  = isset( $_GET['bk'] ) ? sanitize_key( $_GET['bk'] ) : '';
	// phpcs:enable
	$old = $token ? get_transient( 'hk_bk_' . $token ) : array();
	$old = is_array( $old ) ? $old : array();
	if ( ! $old && is_user_logged_in() ) {
		$me  = wp_get_current_user();
		$old = array(
			'name'  => $me->display_name,
			'email' => $me->user_email,
			'phone' => function_exists( 'WC' ) ? (string) get_user_meta( $me->ID, 'billing_phone', true ) : '',
		);
	}
	$val = function ( $key, $default = '' ) use ( $old ) {
		return isset( $old[ $key ] ) ? $old[ $key ] : $default;
	};

	$messages = array(
		'missing' => __( 'Please fill in your name, a valid email, a date and tick the consent box.', 'hemkind-core' ),
		'date'    => __( 'Please choose a date from tomorrow onwards.', 'hemkind-core' ),
		'nonce'   => __( 'Your session expired. Please try again.', 'hemkind-core' ),
		'slow'    => __( 'You’ve just sent a request — please wait a moment before sending another.', 'hemkind-core' ),
		'spam'    => __( 'Something went wrong. Please try again or call us.', 'hemkind-core' ),
	);

	ob_start();
	if ( 'sent' === $state ) {
		echo '<div class="hk-form-msg hk-form-msg--ok" role="status" tabindex="-1">' . esc_html__( 'Thank you — your request is in. We’ll email you within one business day to confirm the exact time.', 'hemkind-core' ) . '</div>';
		return ob_get_clean();
	}
	if ( 'error' === $state ) {
		echo '<div class="hk-form-msg hk-form-msg--err" role="alert">' . esc_html( isset( $messages[ $reason ] ) ? $messages[ $reason ] : $messages['spam'] ) . '</div>';
	}

	$min_date = wp_date( 'Y-m-d', strtotime( '+1 day', current_time( 'timestamp' ) ) ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp
	?>
	<form class="hk-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<input type="hidden" name="action" value="hemkind_booking">
		<?php wp_nonce_field( 'hemkind_booking', 'hk_booking_nonce' ); ?>
		<p class="hk-hp" aria-hidden="true"><label>Website <input type="text" name="hk_website" tabindex="-1" autocomplete="off"></label></p>

		<div class="hk-field-row">
			<p class="hk-field"><label for="hk_name"><?php esc_html_e( 'Your name', 'hemkind-core' ); ?> <span aria-hidden="true">*</span></label><input id="hk_name" type="text" name="hk_name" autocomplete="name" required aria-required="true" value="<?php echo esc_attr( $val( 'name' ) ); ?>"></p>
			<p class="hk-field"><label for="hk_email"><?php esc_html_e( 'Email', 'hemkind-core' ); ?> <span aria-hidden="true">*</span></label><input id="hk_email" type="email" name="hk_email" autocomplete="email" required aria-required="true" value="<?php echo esc_attr( $val( 'email' ) ); ?>"></p>
		</div>
		<div class="hk-field-row">
			<p class="hk-field"><label for="hk_phone"><?php esc_html_e( 'Phone', 'hemkind-core' ); ?> <span class="hint"><?php esc_html_e( '(for phone calls)', 'hemkind-core' ); ?></span></label><input id="hk_phone" type="tel" name="hk_phone" autocomplete="tel" value="<?php echo esc_attr( $val( 'phone' ) ); ?>"></p>
			<p class="hk-field"><label for="hk_date"><?php esc_html_e( 'Preferred date', 'hemkind-core' ); ?> <span aria-hidden="true">*</span></label><input id="hk_date" type="date" name="hk_date" min="<?php echo esc_attr( $min_date ); ?>" required aria-required="true" value="<?php echo esc_attr( $val( 'date' ) ); ?>"></p>
		</div>

		<div class="hk-field">
			<fieldset>
				<legend><?php esc_html_e( 'Time window', 'hemkind-core' ); ?></legend>
				<div class="hk-radio-cards">
					<?php foreach ( hemkind_core_booking_options( 'slots' ) as $key => $label ) : ?>
						<label><input type="radio" name="hk_slot" value="<?php echo esc_attr( $key ); ?>" <?php checked( $val( 'slot', 'morning' ), $key ); ?>><?php echo esc_html( $label ); ?></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
		</div>

		<div class="hk-field">
			<fieldset>
				<legend><?php esc_html_e( 'How should we talk?', 'hemkind-core' ); ?></legend>
				<div class="hk-radio-cards">
					<?php foreach ( hemkind_core_booking_options( 'formats' ) as $key => $label ) : ?>
						<label><input type="radio" name="hk_format" value="<?php echo esc_attr( $key ); ?>" <?php checked( $val( 'format', 'video' ), $key ); ?>><?php echo esc_html( $label ); ?></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
		</div>

		<p class="hk-field">
			<label for="hk_for"><?php esc_html_e( 'Who is the consultation for?', 'hemkind-core' ); ?></label>
			<select id="hk_for" name="hk_for">
				<?php foreach ( hemkind_core_booking_options( 'for' ) as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $val( 'for', 'self' ), $key ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>

		<div class="hk-field">
			<fieldset>
				<legend><?php esc_html_e( 'What would you like help with?', 'hemkind-core' ); ?> <span class="hint"><?php esc_html_e( '(optional)', 'hemkind-core' ); ?></span></legend>
				<div class="hk-checks">
					<?php foreach ( hemkind_core_booking_needs() as $slug => $label ) : ?>
						<label class="hk-check"><input type="checkbox" name="hk_needs[]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( in_array( $slug, (array) $val( 'needs', array() ), true ) ); ?>><span><?php echo esc_html( $label ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
		</div>

		<p class="hk-field"><label for="hk_notes"><?php esc_html_e( 'Anything we should know?', 'hemkind-core' ); ?> <span class="hint"><?php esc_html_e( 'Sizes you wear now, what’s tricky, items you’re considering', 'hemkind-core' ); ?></span></label><textarea id="hk_notes" name="hk_notes"><?php echo esc_textarea( $val( 'notes' ) ); ?></textarea></p>
		<p class="hk-field"><label for="hk_access"><?php esc_html_e( 'Access requirements for the call', 'hemkind-core' ); ?> <span class="hint"><?php esc_html_e( '(captions, extra time, interpreter…)', 'hemkind-core' ); ?></span></label><input id="hk_access" type="text" name="hk_access" value="<?php echo esc_attr( $val( 'access' ) ); ?>"></p>

		<label class="hk-consent"><input type="checkbox" name="hk_consent" value="1" required aria-required="true"><span><?php esc_html_e( 'I agree that Hemkind can use these details to arrange my consultation. We never share them.', 'hemkind-core' ); ?></span></label>

		<p><button type="submit" class="button button--dark button--lg"><?php esc_html_e( 'Request consultation', 'hemkind-core' ); ?></button></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'hemkind_booking_form', 'hemkind_core_booking_shortcode' );

/**
 * Handle booking submissions.
 */
function hemkind_core_handle_booking() {
	$back = remove_query_arg( array( 'booking', 'reason', 'bk' ), hemkind_core_back_url() );
	$fail = function ( $reason, $data = array() ) use ( $back ) {
		$args = array( 'booking' => 'error', 'reason' => $reason );
		if ( $data ) {
			$token = strtolower( wp_generate_password( 12, false ) );
			set_transient( 'hk_bk_' . $token, $data, 10 * MINUTE_IN_SECONDS );
			$args['bk'] = $token;
		}
		wp_safe_redirect( add_query_arg( $args, $back ) . '#book' );
		exit;
	};

	if ( ! isset( $_POST['hk_booking_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['hk_booking_nonce'] ) ), 'hemkind_booking' ) ) {
		$fail( 'nonce' );
	}
	if ( ! empty( $_POST['hk_website'] ) ) {
		$fail( 'spam' );
	}

	$ip_key = 'hk_bk_ip_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	if ( get_transient( $ip_key ) ) {
		$fail( 'slow' );
	}

	$pick = function ( $key, $list ) {
		$value = isset( $_POST[ $key ] ) ? sanitize_key( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$opts  = hemkind_core_booking_options( $list );
		return isset( $opts[ $value ] ) ? $value : (string) key( $opts );
	};
	$needs_raw = isset( $_POST['hk_needs'] ) ? (array) wp_unslash( $_POST['hk_needs'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$data      = array(
		'name'   => isset( $_POST['hk_name'] ) ? sanitize_text_field( wp_unslash( $_POST['hk_name'] ) ) : '',
		'email'  => isset( $_POST['hk_email'] ) ? sanitize_email( wp_unslash( $_POST['hk_email'] ) ) : '',
		'phone'  => isset( $_POST['hk_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['hk_phone'] ) ) : '',
		'date'   => isset( $_POST['hk_date'] ) ? sanitize_text_field( wp_unslash( $_POST['hk_date'] ) ) : '',
		'slot'   => $pick( 'hk_slot', 'slots' ),
		'format' => $pick( 'hk_format', 'formats' ),
		'for'    => $pick( 'hk_for', 'for' ),
		'needs'  => array_values( array_intersect( array_map( 'sanitize_title', $needs_raw ), array_keys( hemkind_core_booking_needs() ) ) ),
		'notes'  => isset( $_POST['hk_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['hk_notes'] ) ) : '',
		'access' => isset( $_POST['hk_access'] ) ? sanitize_text_field( wp_unslash( $_POST['hk_access'] ) ) : '',
	);

	if ( '' === $data['name'] || ! is_email( $data['email'] ) || '' === $data['date'] || empty( $_POST['hk_consent'] ) ) {
		$fail( 'missing', $data );
	}
	$date = DateTime::createFromFormat( 'Y-m-d', $data['date'], wp_timezone() );
	$tomorrow = new DateTime( 'tomorrow', wp_timezone() );
	if ( ! $date || $date->format( 'Y-m-d' ) < $tomorrow->format( 'Y-m-d' ) ) {
		$fail( 'date', $data );
	}

	$slots   = hemkind_core_booking_options( 'slots' );
	$formats = hemkind_core_booking_options( 'formats' );
	$post_id = wp_insert_post(
		array(
			'post_type'   => 'hk_booking',
			'post_status' => 'publish',
			'post_title'  => sprintf( '%s — %s, %s', $data['name'], wp_date( get_option( 'date_format' ), $date->getTimestamp() ), $slots[ $data['slot'] ] ),
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		$fail( 'spam', $data );
	}
	foreach ( $data as $key => $value ) {
		update_post_meta( $post_id, '_hk_' . $key, $value );
	}
	update_post_meta( $post_id, '_hk_status', 'requested' );
	update_post_meta( $post_id, '_hk_user', get_current_user_id() );
	set_transient( $ip_key, 1, 30 );

	// Emails.
	$date_label = wp_date( get_option( 'date_format' ), $date->getTimestamp() );
	$summary    = '<ul><li><strong>' . esc_html__( 'Date', 'hemkind-core' ) . ':</strong> ' . esc_html( $date_label ) . '</li><li><strong>' . esc_html__( 'Time window', 'hemkind-core' ) . ':</strong> ' . esc_html( $slots[ $data['slot'] ] ) . '</li><li><strong>' . esc_html__( 'Format', 'hemkind-core' ) . ':</strong> ' . esc_html( $formats[ $data['format'] ] ) . '</li></ul>';

	hemkind_core_mail(
		$data['email'],
		/* translators: %s: site name */
		sprintf( __( 'We’ve received your fit consultation request — %s', 'hemkind-core' ), get_bloginfo( 'name' ) ),
		__( 'Your request is in', 'hemkind-core' ),
		/* translators: %s: name */
		'<p>' . esc_html( sprintf( __( 'Hi %s,', 'hemkind-core' ), $data['name'] ) ) . '</p><p>' . esc_html__( 'Thanks for booking a free fit consultation. We’ll confirm the exact time within one business day.', 'hemkind-core' ) . '</p>' . $summary . '<p>' . esc_html__( 'Need to change something? Just reply to this email.', 'hemkind-core' ) . '</p>'
	);
	hemkind_core_mail(
		get_option( 'admin_email' ),
		/* translators: %s: name */
		sprintf( __( 'New fit consultation request from %s', 'hemkind-core' ), $data['name'] ),
		__( 'New consultation request', 'hemkind-core' ),
		$summary . '<p><a href="' . esc_url( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) ) . '">' . esc_html__( 'Review and confirm', 'hemkind-core' ) . '</a></p>',
		array( 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>' )
	);

	wp_safe_redirect( add_query_arg( 'booking', 'sent', $back ) . '#book' );
	exit;
}
add_action( 'admin_post_nopriv_hemkind_booking', 'hemkind_core_handle_booking' );
add_action( 'admin_post_hemkind_booking', 'hemkind_core_handle_booking' );

/* ------------------------------------------------------------------------
 * Admin
 * --------------------------------------------------------------------- */

/**
 * List columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function hemkind_core_booking_columns( $columns ) {
	return array(
		'cb'        => $columns['cb'],
		'title'     => __( 'Request', 'hemkind-core' ),
		'hk_format' => __( 'Format', 'hemkind-core' ),
		'hk_for'    => __( 'For', 'hemkind-core' ),
		'hk_status' => __( 'Status', 'hemkind-core' ),
		'date'      => __( 'Received', 'hemkind-core' ),
	);
}
add_filter( 'manage_hk_booking_posts_columns', 'hemkind_core_booking_columns' );

/**
 * Column content.
 *
 * @param string $column  Column.
 * @param int    $post_id Post.
 */
function hemkind_core_booking_column_content( $column, $post_id ) {
	$map = array(
		'hk_format' => 'formats',
		'hk_for'    => 'for',
		'hk_status' => 'statuses',
	);
	if ( ! isset( $map[ $column ] ) ) {
		return;
	}
	$opts  = hemkind_core_booking_options( $map[ $column ] );
	$value = get_post_meta( $post_id, '_' . $column, true );
	$label = isset( $opts[ $value ] ) ? $opts[ $value ] : '—';
	if ( 'hk_status' === $column ) {
		$colors = array( 'requested' => '#b45309', 'confirmed' => '#1d4ed8', 'completed' => '#15803d', 'cancelled' => '#6b7280' );
		printf( '<strong style="color:%s">%s</strong>', esc_attr( isset( $colors[ $value ] ) ? $colors[ $value ] : '#111' ), esc_html( $label ) );
		return;
	}
	echo esc_html( $label );
}
add_action( 'manage_hk_booking_posts_custom_column', 'hemkind_core_booking_column_content', 10, 2 );

/**
 * Details metabox.
 */
function hemkind_core_booking_metabox() {
	add_meta_box( 'hk_booking_details', __( 'Consultation details', 'hemkind-core' ), 'hemkind_core_booking_metabox_render', 'hk_booking', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'hemkind_core_booking_metabox' );

/**
 * Render metabox.
 *
 * @param WP_Post $post Post.
 */
function hemkind_core_booking_metabox_render( $post ) {
	wp_nonce_field( 'hk_booking_admin', 'hk_booking_admin_nonce' );
	$m      = function ( $key ) use ( $post ) {
		return get_post_meta( $post->ID, '_hk_' . $key, true );
	};
	$opt    = function ( $list, $key ) {
		$o = hemkind_core_booking_options( $list );
		return isset( $o[ $key ] ) ? $o[ $key ] : '—';
	};
	$needs  = hemkind_core_booking_needs();
	$chosen = array_map(
		function ( $s ) use ( $needs ) {
			return isset( $needs[ $s ] ) ? $needs[ $s ] : $s;
		},
		(array) $m( 'needs' )
	);
	$rows   = array(
		__( 'Name', 'hemkind-core' )            => esc_html( $m( 'name' ) ),
		__( 'Email', 'hemkind-core' )           => '<a href="mailto:' . esc_attr( $m( 'email' ) ) . '">' . esc_html( $m( 'email' ) ) . '</a>',
		__( 'Phone', 'hemkind-core' )           => esc_html( $m( 'phone' ) ? $m( 'phone' ) : '—' ),
		__( 'Preferred date', 'hemkind-core' )  => esc_html( $m( 'date' ) ),
		__( 'Time window', 'hemkind-core' )     => esc_html( $opt( 'slots', $m( 'slot' ) ) ),
		__( 'Format', 'hemkind-core' )          => esc_html( $opt( 'formats', $m( 'format' ) ) ),
		__( 'For', 'hemkind-core' )             => esc_html( $opt( 'for', $m( 'for' ) ) ),
		__( 'Needs', 'hemkind-core' )           => esc_html( $chosen ? implode( ', ', $chosen ) : '—' ),
		__( 'Notes', 'hemkind-core' )           => nl2br( esc_html( $m( 'notes' ) ? $m( 'notes' ) : '—' ) ),
		__( 'Access requirements', 'hemkind-core' ) => esc_html( $m( 'access' ) ? $m( 'access' ) : '—' ),
	);
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( $rows as $label => $html ) {
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . wp_kses_post( $html ) . '</td></tr>';
	}
	echo '<tr><th scope="row"><label for="hk_status">' . esc_html__( 'Status', 'hemkind-core' ) . '</label></th><td><select id="hk_status" name="hk_status">';
	foreach ( hemkind_core_booking_options( 'statuses' ) as $key => $label ) {
		echo '<option value="' . esc_attr( $key ) . '" ' . selected( $m( 'status' ), $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select></td></tr>';
	echo '<tr><th scope="row"><label for="hk_confirmed_time">' . esc_html__( 'Confirmed date & time', 'hemkind-core' ) . '</label></th><td><input type="text" class="regular-text" id="hk_confirmed_time" name="hk_confirmed_time" value="' . esc_attr( $m( 'confirmed_time' ) ) . '" placeholder="' . esc_attr__( 'e.g. Tue 14 Jan, 10:30am', 'hemkind-core' ) . '"><p class="description">' . esc_html__( 'Changing status to Confirmed or Cancelled emails the customer.', 'hemkind-core' ) . '</p></td></tr>';
	echo '<tr><th scope="row"><label for="hk_link">' . esc_html__( 'Call link / phone note', 'hemkind-core' ) . '</label></th><td><input type="text" class="regular-text" id="hk_link" name="hk_link" value="' . esc_attr( $m( 'link' ) ) . '"></td></tr>';
	echo '</tbody></table>';
}

/**
 * Save admin changes and notify the customer on confirm/cancel.
 *
 * @param int $post_id Post.
 */
function hemkind_core_booking_save( $post_id ) {
	if ( ! isset( $_POST['hk_booking_admin_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['hk_booking_admin_nonce'] ) ), 'hk_booking_admin' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$old_status = get_post_meta( $post_id, '_hk_status', true );
	$status     = isset( $_POST['hk_status'] ) ? sanitize_key( wp_unslash( $_POST['hk_status'] ) ) : $old_status;
	$status     = array_key_exists( $status, hemkind_core_booking_options( 'statuses' ) ) ? $status : 'requested';
	$time       = isset( $_POST['hk_confirmed_time'] ) ? sanitize_text_field( wp_unslash( $_POST['hk_confirmed_time'] ) ) : '';
	$link       = isset( $_POST['hk_link'] ) ? sanitize_text_field( wp_unslash( $_POST['hk_link'] ) ) : '';
	update_post_meta( $post_id, '_hk_status', $status );
	update_post_meta( $post_id, '_hk_confirmed_time', $time );
	update_post_meta( $post_id, '_hk_link', $link );

	$email = get_post_meta( $post_id, '_hk_email', true );
	$name  = get_post_meta( $post_id, '_hk_name', true );
	if ( $status === $old_status || ! is_email( $email ) ) {
		return;
	}
	/* translators: %s: name */
	$hello = '<p>' . esc_html( sprintf( __( 'Hi %s,', 'hemkind-core' ), $name ) ) . '</p>';
	if ( 'confirmed' === $status ) {
		$body = $hello . '<p>' . esc_html__( 'Your free fit consultation is confirmed.', 'hemkind-core' ) . '</p>';
		if ( $time ) {
			$body .= '<p><strong>' . esc_html__( 'When:', 'hemkind-core' ) . '</strong> ' . esc_html( $time ) . '</p>';
		}
		if ( $link ) {
			$body .= '<p><strong>' . esc_html__( 'How to join:', 'hemkind-core' ) . '</strong> ' . make_clickable( esc_html( $link ) ) . '</p>';
		}
		$body .= '<p>' . esc_html__( 'If it helps, have a tape measure nearby and any clothes you find tricky today. Reply to this email to reschedule.', 'hemkind-core' ) . '</p>';
		hemkind_core_mail( $email, __( 'Your fit consultation is confirmed', 'hemkind-core' ), __( 'See you soon', 'hemkind-core' ), $body );
	} elseif ( 'cancelled' === $status ) {
		$body = $hello . '<p>' . esc_html__( 'Your fit consultation has been cancelled. If this is unexpected or you’d like a new time, just reply to this email.', 'hemkind-core' ) . '</p>';
		hemkind_core_mail( $email, __( 'Your fit consultation was cancelled', 'hemkind-core' ), __( 'Consultation cancelled', 'hemkind-core' ), $body );
	}
}
add_action( 'save_post_hk_booking', 'hemkind_core_booking_save' );
