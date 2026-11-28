<?php
/**
 * Free nursery safety consult booking.
 *
 * [lullhaven_booking] renders a request form. Requests are stored as a private
 * "Safety consult" post type, the team gets an email, the parent gets a receipt,
 * and switching a request to "Confirmed" in admin emails the parent a confirmation.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the consult post type.
 */
function lhc_register_booking_post_type() {
	register_post_type(
		'lh_consult',
		array(
			'labels'          => array(
				'name'               => __( 'Safety consults', 'lullhaven-core' ),
				'singular_name'      => __( 'Safety consult', 'lullhaven-core' ),
				'menu_name'          => __( 'Safety consults', 'lullhaven-core' ),
				'all_items'          => __( 'Safety consults', 'lullhaven-core' ),
				'edit_item'          => __( 'Consult request', 'lullhaven-core' ),
				'search_items'       => __( 'Search consults', 'lullhaven-core' ),
				'not_found'          => __( 'No consult requests yet.', 'lullhaven-core' ),
				'not_found_in_trash' => __( 'No consult requests in trash.', 'lullhaven-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'lullhaven',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'lhc_register_booking_post_type' );

/**
 * Option lists.
 *
 * @return array
 */
function lhc_booking_options() {
	return array(
		'slot'   => array(
			'morning'   => __( 'Morning (9am–12pm)', 'lullhaven-core' ),
			'afternoon' => __( 'Afternoon (12–4pm)', 'lullhaven-core' ),
			'evening'   => __( 'Evening (4–7pm)', 'lullhaven-core' ),
		),
		'format' => array(
			'video' => __( '20-min video call (free)', 'lullhaven-core' ),
			'phone' => __( '20-min phone call (free)', 'lullhaven-core' ),
		),
		'stage'  => array(
			'expecting' => __( 'Expecting', 'lullhaven-core' ),
			'newborn'   => __( 'Newborn (0–3 months)', 'lullhaven-core' ),
			'infant'    => __( 'Rolling & crawling (3–12 months)', 'lullhaven-core' ),
			'toddler'   => __( 'Walking & climbing (1–3 years)', 'lullhaven-core' ),
		),
		'focus'  => array(
			'sleep'    => __( 'Safe sleep & nursery', 'lullhaven-core' ),
			'proofing' => __( 'Babyproofing the home', 'lullhaven-core' ),
			'feeding'  => __( 'Feeding & bath', 'lullhaven-core' ),
			'registry' => __( 'Registry / what to buy', 'lullhaven-core' ),
		),
		'status' => array(
			'new'       => __( 'New request', 'lullhaven-core' ),
			'confirmed' => __( 'Confirmed', 'lullhaven-core' ),
			'completed' => __( 'Completed', 'lullhaven-core' ),
			'cancelled' => __( 'Cancelled', 'lullhaven-core' ),
		),
	);
}

/**
 * Shortcode: [lullhaven_booking]
 *
 * @return string
 */
function lhc_booking_shortcode() {
	$opts   = lhc_booking_options();
	$status = isset( $_GET['lh_booking'] ) ? sanitize_key( wp_unslash( $_GET['lh_booking'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$min    = wp_date( 'Y-m-d', strtotime( '+1 day' ) );
	$max    = wp_date( 'Y-m-d', strtotime( '+60 days' ) );
	$user   = wp_get_current_user();
	ob_start();
	?>
	<div class="lh-booking" id="book">
		<?php if ( 'sent' === $status ) : ?>
			<div class="lh-alert lh-alert--success" role="status">
				<?php echo lhc_icon( 'check' ); // phpcs:ignore ?>
				<div>
					<strong><?php esc_html_e( 'Request received — thank you!', 'lullhaven-core' ); ?></strong>
					<p><?php esc_html_e( 'We’ve emailed you a copy. A Lullhaven safety specialist will confirm your time within one business day.', 'lullhaven-core' ); ?></p>
				</div>
			</div>
		<?php elseif ( 'error' === $status ) : ?>
			<div class="lh-alert lh-alert--error" role="alert">
				<p><?php esc_html_e( 'Please check the highlighted fields — we need your name, a valid email, a date and a time window.', 'lullhaven-core' ); ?></p>
			</div>
		<?php endif; ?>

		<form class="lh-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="lh_book_consult">
			<input type="hidden" name="redirect" value="<?php echo esc_url( get_permalink() ); ?>">
			<?php wp_nonce_field( 'lh_book_consult', 'lh_booking_nonce' ); ?>
			<p class="lh-hp" aria-hidden="true"><label>Leave empty<input type="text" name="lh_website" tabindex="-1" autocomplete="off"></label></p>

			<div class="lh-form__grid">
				<p class="lh-field">
					<label for="lh_name"><?php esc_html_e( 'Your name', 'lullhaven-core' ); ?> <span aria-hidden="true">*</span></label>
					<input id="lh_name" name="lh_name" type="text" required autocomplete="name" value="<?php echo esc_attr( $user->exists() ? $user->display_name : '' ); ?>">
				</p>
				<p class="lh-field">
					<label for="lh_email"><?php esc_html_e( 'Email', 'lullhaven-core' ); ?> <span aria-hidden="true">*</span></label>
					<input id="lh_email" name="lh_email" type="email" required autocomplete="email" value="<?php echo esc_attr( $user->exists() ? $user->user_email : '' ); ?>">
				</p>
				<p class="lh-field">
					<label for="lh_phone"><?php esc_html_e( 'Phone (optional)', 'lullhaven-core' ); ?></label>
					<input id="lh_phone" name="lh_phone" type="tel" autocomplete="tel">
				</p>
				<p class="lh-field">
					<label for="lh_stage"><?php esc_html_e( 'Where are you on the journey?', 'lullhaven-core' ); ?></label>
					<select id="lh_stage" name="lh_stage">
						<?php foreach ( $opts['stage'] as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<p class="lh-field">
					<label for="lh_date"><?php esc_html_e( 'Preferred date', 'lullhaven-core' ); ?> <span aria-hidden="true">*</span></label>
					<input id="lh_date" name="lh_date" type="date" required min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>">
				</p>
				<p class="lh-field">
					<label for="lh_slot"><?php esc_html_e( 'Time window', 'lullhaven-core' ); ?> <span aria-hidden="true">*</span></label>
					<select id="lh_slot" name="lh_slot" required>
						<?php foreach ( $opts['slot'] as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
			</div>

			<fieldset class="lh-field lh-field--options">
				<legend><?php esc_html_e( 'How should we meet?', 'lullhaven-core' ); ?></legend>
				<?php foreach ( $opts['format'] as $value => $label ) : ?>
					<label class="lh-option-card"><input type="radio" name="lh_format" value="<?php echo esc_attr( $value ); ?>" <?php checked( 'video', $value ); ?>><span><?php echo esc_html( $label ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset class="lh-field lh-field--options">
				<legend><?php esc_html_e( 'What would you like help with?', 'lullhaven-core' ); ?></legend>
				<?php foreach ( $opts['focus'] as $value => $label ) : ?>
					<label class="lh-option-card"><input type="checkbox" name="lh_focus[]" value="<?php echo esc_attr( $value ); ?>"><span><?php echo esc_html( $label ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>

			<p class="lh-field">
				<label for="lh_notes"><?php esc_html_e( 'Anything we should know? (rooms, stairs, pets, products you’re considering)', 'lullhaven-core' ); ?></label>
				<textarea id="lh_notes" name="lh_notes" rows="4"></textarea>
			</p>

			<p class="lh-field lh-field--consent">
				<label class="lh-check"><input type="checkbox" name="lh_consent" value="1" required><span><?php esc_html_e( 'I agree to be contacted about this consult. We never share your details.', 'lullhaven-core' ); ?></span></label>
			</p>

			<button type="submit" class="button lh-btn lh-btn--primary lh-btn--lg"><?php echo lhc_icon( 'cal' ); // phpcs:ignore ?><?php esc_html_e( 'Request my free consult', 'lullhaven-core' ); ?></button>
			<p class="lh-form__note"><?php esc_html_e( 'Consults offer general product-safety guidance and are not a substitute for advice from your pediatrician.', 'lullhaven-core' ); ?></p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'lullhaven_booking', 'lhc_booking_shortcode' );

/**
 * Handle the booking form.
 */
function lhc_handle_booking() {
	$redirect = isset( $_POST['redirect'] ) ? esc_url_raw( wp_unslash( $_POST['redirect'] ) ) : home_url( '/' );
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );

	if ( ! isset( $_POST['lh_booking_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['lh_booking_nonce'] ) ), 'lh_book_consult' ) ) {
		wp_safe_redirect( add_query_arg( 'lh_booking', 'error', $redirect ) . '#book' );
		exit;
	}
	// Honeypot: silently accept bots.
	if ( ! empty( $_POST['lh_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'lh_booking', 'sent', $redirect ) . '#book' );
		exit;
	}

	$opts  = lhc_booking_options();
	$pick  = function ( $key, $list, $fallback ) {
		$v = isset( $_POST[ $key ] ) ? sanitize_key( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return isset( $list[ $v ] ) ? $v : $fallback;
	};
	$name  = isset( $_POST['lh_name'] ) ? sanitize_text_field( wp_unslash( $_POST['lh_name'] ) ) : '';
	$email = isset( $_POST['lh_email'] ) ? sanitize_email( wp_unslash( $_POST['lh_email'] ) ) : '';
	$phone = isset( $_POST['lh_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['lh_phone'] ) ) : '';
	$date  = isset( $_POST['lh_date'] ) ? sanitize_text_field( wp_unslash( $_POST['lh_date'] ) ) : '';
	$notes = isset( $_POST['lh_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['lh_notes'] ) ) : '';
	$focus = isset( $_POST['lh_focus'] ) ? array_values( array_intersect( array_map( 'sanitize_key', (array) wp_unslash( $_POST['lh_focus'] ) ), array_keys( $opts['focus'] ) ) ) : array();
	$slot  = $pick( 'lh_slot', $opts['slot'], '' );
	$fmt   = $pick( 'lh_format', $opts['format'], 'video' );
	$stage = $pick( 'lh_stage', $opts['stage'], 'expecting' );

	$valid_date = (bool) preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) && strtotime( $date ) >= strtotime( 'today' );
	if ( '' === $name || ! is_email( $email ) || ! $valid_date || '' === $slot || empty( $_POST['lh_consent'] ) ) {
		wp_safe_redirect( add_query_arg( 'lh_booking', 'error', $redirect ) . '#book' );
		exit;
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'lh_consult',
			'post_status' => 'publish',
			/* translators: 1: name, 2: date */
			'post_title'  => sprintf( __( '%1$s — %2$s', 'lullhaven-core' ), $name, $date ),
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		wp_safe_redirect( add_query_arg( 'lh_booking', 'error', $redirect ) . '#book' );
		exit;
	}
	$meta = array(
		'_lh_name'   => $name,
		'_lh_email'  => $email,
		'_lh_phone'  => $phone,
		'_lh_date'   => $date,
		'_lh_slot'   => $slot,
		'_lh_format' => $fmt,
		'_lh_stage'  => $stage,
		'_lh_focus'  => $focus,
		'_lh_notes'  => $notes,
		'_lh_status' => 'new',
	);
	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}

	$summary = lhc_booking_summary_html( $post_id );

	// Team notification.
	lhc_send_mail(
		get_option( 'admin_email' ),
		/* translators: %s: customer name */
		sprintf( __( 'New safety consult request from %s', 'lullhaven-core' ), $name ),
		__( 'New consult request', 'lullhaven-core' ),
		$summary . '<p><a href="' . esc_url( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) ) . '">' . esc_html__( 'Open in dashboard to confirm', 'lullhaven-core' ) . '</a></p>'
	);

	// Parent receipt.
	lhc_send_mail(
		$email,
		/* translators: %s: site name */
		sprintf( __( 'We got your safety consult request — %s', 'lullhaven-core' ), get_bloginfo( 'name' ) ),
		__( 'Your consult request', 'lullhaven-core' ),
		/* translators: %s: customer first name */
		'<p>' . esc_html( sprintf( __( 'Hi %s, thanks for reaching out! Here’s what you requested. We’ll confirm the exact time within one business day.', 'lullhaven-core' ), strtok( $name, ' ' ) ) ) . '</p>' . $summary
	);

	wp_safe_redirect( add_query_arg( 'lh_booking', 'sent', $redirect ) . '#book' );
	exit;
}
add_action( 'admin_post_lh_book_consult', 'lhc_handle_booking' );
add_action( 'admin_post_nopriv_lh_book_consult', 'lhc_handle_booking' );

/**
 * Booking details table (email + admin).
 *
 * @param int $post_id Consult ID.
 * @return string
 */
function lhc_booking_summary_html( $post_id ) {
	$opts  = lhc_booking_options();
	$label = function ( $group, $key ) use ( $opts ) {
		return isset( $opts[ $group ][ $key ] ) ? $opts[ $group ][ $key ] : $key;
	};
	$focus = array_map(
		function ( $f ) use ( $label ) {
			return $label( 'focus', $f );
		},
		(array) get_post_meta( $post_id, '_lh_focus', true )
	);
	$date  = get_post_meta( $post_id, '_lh_date', true );
	$rows  = array(
		__( 'Name', 'lullhaven-core' )        => get_post_meta( $post_id, '_lh_name', true ),
		__( 'Email', 'lullhaven-core' )       => get_post_meta( $post_id, '_lh_email', true ),
		__( 'Phone', 'lullhaven-core' )       => get_post_meta( $post_id, '_lh_phone', true ),
		__( 'Date', 'lullhaven-core' )        => $date ? date_i18n( get_option( 'date_format' ), strtotime( $date ) ) : '',
		__( 'Time window', 'lullhaven-core' ) => $label( 'slot', get_post_meta( $post_id, '_lh_slot', true ) ),
		__( 'Format', 'lullhaven-core' )      => $label( 'format', get_post_meta( $post_id, '_lh_format', true ) ),
		__( 'Stage', 'lullhaven-core' )       => $label( 'stage', get_post_meta( $post_id, '_lh_stage', true ) ),
		__( 'Help with', 'lullhaven-core' )   => implode( ', ', $focus ),
		__( 'Notes', 'lullhaven-core' )       => get_post_meta( $post_id, '_lh_notes', true ),
	);
	$html = '<table cellspacing="0" cellpadding="6" style="width:100%;border-collapse:collapse;border:1px solid #e7e0d4">';
	foreach ( $rows as $k => $v ) {
		if ( '' === (string) $v ) {
			continue;
		}
		$html .= '<tr><th style="text-align:left;border:1px solid #e7e0d4;width:35%">' . esc_html( $k ) . '</th><td style="border:1px solid #e7e0d4">' . nl2br( esc_html( $v ) ) . '</td></tr>';
	}
	return $html . '</table>';
}

/* --------------------------------------------------------------------------
 * Admin: list columns + status meta box
 * ------------------------------------------------------------------------ */

add_filter(
	'manage_lh_consult_posts_columns',
	function () {
		return array(
			'cb'        => '<input type="checkbox" />',
			'title'     => __( 'Request', 'lullhaven-core' ),
			'lh_when'   => __( 'Requested time', 'lullhaven-core' ),
			'lh_format' => __( 'Format', 'lullhaven-core' ),
			'lh_email'  => __( 'Contact', 'lullhaven-core' ),
			'lh_status' => __( 'Status', 'lullhaven-core' ),
			'date'      => __( 'Submitted', 'lullhaven-core' ),
		);
	}
);

add_action(
	'manage_lh_consult_posts_custom_column',
	function ( $column, $post_id ) {
		$opts = lhc_booking_options();
		switch ( $column ) {
			case 'lh_when':
				$slot = get_post_meta( $post_id, '_lh_slot', true );
				echo esc_html( get_post_meta( $post_id, '_lh_date', true ) . ' · ' . ( isset( $opts['slot'][ $slot ] ) ? $opts['slot'][ $slot ] : '' ) );
				break;
			case 'lh_format':
				$f = get_post_meta( $post_id, '_lh_format', true );
				echo esc_html( isset( $opts['format'][ $f ] ) ? $opts['format'][ $f ] : $f );
				break;
			case 'lh_email':
				$email = get_post_meta( $post_id, '_lh_email', true );
				echo '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a><br>' . esc_html( get_post_meta( $post_id, '_lh_phone', true ) );
				break;
			case 'lh_status':
				$s      = get_post_meta( $post_id, '_lh_status', true );
				$colors = array(
					'new'       => '#d9694a',
					'confirmed' => '#24564f',
					'completed' => '#5e6b69',
					'cancelled' => '#999',
				);
				printf( '<span style="display:inline-block;padding:2px 8px;border-radius:99px;color:#fff;background:%s">%s</span>', esc_attr( isset( $colors[ $s ] ) ? $colors[ $s ] : '#999' ), esc_html( isset( $opts['status'][ $s ] ) ? $opts['status'][ $s ] : $s ) );
				break;
		}
	},
	10,
	2
);

add_action(
	'add_meta_boxes_lh_consult',
	function () {
		add_meta_box(
			'lh_consult_details',
			__( 'Request details', 'lullhaven-core' ),
			function ( $post ) {
				echo lhc_booking_summary_html( $post->ID ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			},
			'lh_consult',
			'normal',
			'high'
		);
		add_meta_box(
			'lh_consult_status',
			__( 'Status', 'lullhaven-core' ),
			function ( $post ) {
				$opts    = lhc_booking_options();
				$current = get_post_meta( $post->ID, '_lh_status', true );
				wp_nonce_field( 'lh_consult_status', 'lh_consult_status_nonce' );
				echo '<select name="lh_status" style="width:100%">';
				foreach ( $opts['status'] as $value => $label ) {
					echo '<option value="' . esc_attr( $value ) . '" ' . selected( $current, $value, false ) . '>' . esc_html( $label ) . '</option>';
				}
				echo '</select>';
				echo '<p><label for="lh_confirmed_time">' . esc_html__( 'Confirmed time (sent to parent)', 'lullhaven-core' ) . '</label><input type="text" id="lh_confirmed_time" name="lh_confirmed_time" style="width:100%" placeholder="Tue 14 Jan, 10:30am" value="' . esc_attr( get_post_meta( $post->ID, '_lh_confirmed_time', true ) ) . '"></p>';
				echo '<p><label for="lh_meeting_link">' . esc_html__( 'Video link / phone note', 'lullhaven-core' ) . '</label><input type="text" id="lh_meeting_link" name="lh_meeting_link" style="width:100%" value="' . esc_attr( get_post_meta( $post->ID, '_lh_meeting_link', true ) ) . '"></p>';
				echo '<p class="description">' . esc_html__( 'Changing the status to Confirmed emails the parent the time and link.', 'lullhaven-core' ) . '</p>';
			},
			'lh_consult',
			'side',
			'high'
		);
	}
);

add_action(
	'save_post_lh_consult',
	function ( $post_id ) {
		if ( ! isset( $_POST['lh_consult_status_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['lh_consult_status_nonce'] ) ), 'lh_consult_status' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$opts   = lhc_booking_options();
		$old    = get_post_meta( $post_id, '_lh_status', true );
		$new    = isset( $_POST['lh_status'] ) ? sanitize_key( wp_unslash( $_POST['lh_status'] ) ) : $old;
		$new    = isset( $opts['status'][ $new ] ) ? $new : $old;
		$time   = isset( $_POST['lh_confirmed_time'] ) ? sanitize_text_field( wp_unslash( $_POST['lh_confirmed_time'] ) ) : '';
		$link   = isset( $_POST['lh_meeting_link'] ) ? sanitize_text_field( wp_unslash( $_POST['lh_meeting_link'] ) ) : '';
		update_post_meta( $post_id, '_lh_status', $new );
		update_post_meta( $post_id, '_lh_confirmed_time', $time );
		update_post_meta( $post_id, '_lh_meeting_link', $link );

		if ( 'confirmed' === $new && 'confirmed' !== $old ) {
			$email = get_post_meta( $post_id, '_lh_email', true );
			$name  = get_post_meta( $post_id, '_lh_name', true );
			$body  = '<p>' . esc_html( sprintf( /* translators: %s: first name */ __( 'Hi %s, your free nursery safety consult is confirmed.', 'lullhaven-core' ), strtok( $name, ' ' ) ) ) . '</p>';
			if ( $time ) {
				$body .= '<p style="font-size:18px"><strong>' . esc_html( $time ) . '</strong></p>';
			}
			if ( $link ) {
				$body .= '<p>' . ( wp_http_validate_url( $link ) ? '<a href="' . esc_url( $link ) . '">' . esc_html__( 'Join the call', 'lullhaven-core' ) . '</a>' : esc_html( $link ) ) . '</p>';
			}
			$body .= '<p>' . esc_html__( 'Tip: have your phone camera ready to show us the nursery, stairs and any furniture you’d like checked.', 'lullhaven-core' ) . '</p>';
			$body .= lhc_booking_summary_html( $post_id );
			lhc_send_mail( $email, __( 'Your safety consult is confirmed', 'lullhaven-core' ), __( 'You’re booked in!', 'lullhaven-core' ), $body );
		}
	}
);
