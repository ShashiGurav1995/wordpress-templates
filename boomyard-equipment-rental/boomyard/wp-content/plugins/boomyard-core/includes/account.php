<?php
/**
 * Front-end sign in, sign up with role choice, profile settings, role upgrades and ID verification requests.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Role choices offered at sign-up.
 *
 * @return array
 */
function boomyard_signup_roles() {
	return array(
		'by_buyer'  => array(
			'label' => __( 'Rent equipment', 'boomyard-core' ),
			'desc'  => __( 'Save machines, message owners, book yard inspections and hire with the payment hold and damage protection.', 'boomyard-core' ),
		),
		'by_seller' => array(
			'label' => __( 'Rent and hire out', 'boomyard-core' ),
			'desc'  => __( 'Everything renters get, plus listing your machines with day, week and month rates, instant book and long-term quotes.', 'boomyard-core' ),
		),
		'by_pro'    => array(
			'label' => __( 'Offer operator or site services', 'boomyard-core' ),
			'desc'  => __( 'For ticketed operators, hauliers, groundworks crews and inspectors: list services with three packages and take bookings.', 'boomyard-core' ),
		),
	);
}

/**
 * [boomyard_account] — sign in and join forms.
 *
 * @return string
 */
function boomyard_account_shortcode() {
	ob_start();
	boomyard_print_notices();
	if ( is_user_logged_in() ) {
		$u = wp_get_current_user();
		echo '<div class="by-panel by-account-in"><p>';
		/* translators: %s: name */
		printf( esc_html__( 'You are signed in as %s.', 'boomyard-core' ), '<strong>' . esc_html( $u->display_name ) . '</strong>' );
		echo '</p><p class="by-actions"><a class="by-btn by-btn--primary" href="' . esc_url( boomyard_dashboard_url() ) . '">' . esc_html__( 'Go to your dashboard', 'boomyard-core' ) . '</a> <a class="by-btn" href="' . esc_url( wp_logout_url( home_url( '/' ) ) ) . '">' . esc_html__( 'Sign out', 'boomyard-core' ) . '</a></p></div>';
		return ob_get_clean();
	}
	$mode     = isset( $_GET['mode'] ) && 'join' === $_GET['mode'] ? 'join' : 'signin'; // phpcs:ignore WordPress.Security.NonceVerification
	$role_pre = isset( $_GET['as'] ) ? sanitize_key( $_GET['as'] ) : 'by_buyer'; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! isset( boomyard_signup_roles()[ 'by_' . str_replace( 'by_', '', $role_pre ) ] ) ) {
		$role_pre = 'by_buyer';
	} else {
		$role_pre = 'by_' . str_replace( 'by_', '', $role_pre );
	}
	$redirect = isset( $_GET['redirect_to'] ) ? esc_url_raw( wp_unslash( $_GET['redirect_to'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$old      = (array) get_transient( 'by_old_' . boomyard_notice_key() );
	delete_transient( 'by_old_' . boomyard_notice_key() );
	?>
	<div class="by-auth" data-by-tabs>
		<div class="by-auth__tabs" role="tablist">
			<button type="button" role="tab" id="by-tab-signin" aria-controls="by-signin" aria-selected="<?php echo 'signin' === $mode ? 'true' : 'false'; ?>"><?php esc_html_e( 'Sign in', 'boomyard-core' ); ?></button>
			<button type="button" role="tab" id="by-tab-join" aria-controls="by-join" aria-selected="<?php echo 'join' === $mode ? 'true' : 'false'; ?>"><?php esc_html_e( 'Join Boomyard', 'boomyard-core' ); ?></button>
		</div>

		<form id="by-signin" role="tabpanel" aria-labelledby="by-tab-signin" class="by-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" <?php echo 'signin' === $mode ? '' : 'hidden'; ?>>
			<input type="hidden" name="action" value="boomyard_login">
			<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect ); ?>">
			<?php wp_nonce_field( 'boomyard_login', 'by_nonce' ); ?>
			<p class="by-field"><label for="by-login-user"><?php esc_html_e( 'Email or username', 'boomyard-core' ); ?></label>
				<input id="by-login-user" name="log" type="text" autocomplete="username" required value="<?php echo esc_attr( $old['log'] ?? '' ); ?>"></p>
			<p class="by-field"><label for="by-login-pass"><?php esc_html_e( 'Password', 'boomyard-core' ); ?></label>
				<input id="by-login-pass" name="pwd" type="password" autocomplete="current-password" required></p>
			<p class="by-field by-field--inline"><label><input type="checkbox" name="rememberme" value="1"> <?php esc_html_e( 'Keep me signed in', 'boomyard-core' ); ?></label>
				<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Forgot your password?', 'boomyard-core' ); ?></a></p>
			<p><button class="by-btn by-btn--primary by-btn--wide" type="submit"><?php esc_html_e( 'Sign in', 'boomyard-core' ); ?></button></p>
		</form>

		<form id="by-join" role="tabpanel" aria-labelledby="by-tab-join" class="by-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" <?php echo 'join' === $mode ? '' : 'hidden'; ?>>
			<input type="hidden" name="action" value="boomyard_register">
			<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect ); ?>">
			<?php wp_nonce_field( 'boomyard_register', 'by_nonce' ); ?>
			<fieldset class="by-choice">
				<legend><?php esc_html_e( 'What do you want to do on Boomyard?', 'boomyard-core' ); ?></legend>
				<?php foreach ( boomyard_signup_roles() as $key => $r ) : ?>
					<label class="by-choice__card">
						<input type="radio" name="by_role" value="<?php echo esc_attr( $key ); ?>" <?php checked( ( $old['by_role'] ?? $role_pre ), $key ); ?>>
						<span class="by-choice__title"><?php echo esc_html( $r['label'] ); ?></span>
						<span class="by-choice__desc"><?php echo esc_html( $r['desc'] ); ?></span>
					</label>
				<?php endforeach; ?>
				<p class="by-help"><?php esc_html_e( 'You can start hiring out machines or add operator services later from your dashboard.', 'boomyard-core' ); ?></p>
			</fieldset>
			<div class="by-grid-2">
				<p class="by-field"><label for="by-join-name"><?php esc_html_e( 'Your name', 'boomyard-core' ); ?></label>
					<input id="by-join-name" name="by_name" type="text" autocomplete="name" required maxlength="60" value="<?php echo esc_attr( $old['by_name'] ?? '' ); ?>"></p>
				<p class="by-field"><label for="by-join-city"><?php esc_html_e( 'Town or city', 'boomyard-core' ); ?></label>
					<input id="by-join-city" name="by_city" type="text" autocomplete="address-level2" maxlength="60" value="<?php echo esc_attr( $old['by_city'] ?? '' ); ?>">
					<span class="by-help"><?php esc_html_e( 'Used for yard pickup, delivery radius and inspections. Only the town is shown.', 'boomyard-core' ); ?></span></p>
			</div>
			<p class="by-field"><label for="by-join-email"><?php esc_html_e( 'Email', 'boomyard-core' ); ?></label>
				<input id="by-join-email" name="by_email" type="email" autocomplete="email" required value="<?php echo esc_attr( $old['by_email'] ?? '' ); ?>"></p>
			<p class="by-field"><label for="by-join-pass"><?php esc_html_e( 'Password', 'boomyard-core' ); ?></label>
				<input id="by-join-pass" name="by_pass" type="password" autocomplete="new-password" required minlength="10">
				<span class="by-help"><?php esc_html_e( 'At least 10 characters.', 'boomyard-core' ); ?></span></p>
			<p class="by-hp" aria-hidden="true"><label>Website <input type="text" name="by_website" tabindex="-1" autocomplete="off"></label></p>
			<p class="by-field by-field--check"><label><input type="checkbox" name="by_terms" value="1" required> <?php esc_html_e( 'I agree to keep bookings and payments on Boomyard and to describe machines and their condition honestly.', 'boomyard-core' ); ?></label></p>
			<p><button class="by-btn by-btn--primary by-btn--wide" type="submit"><?php esc_html_e( 'Create account', 'boomyard-core' ); ?></button></p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'boomyard_account', 'boomyard_account_shortcode' );

/**
 * Remember submitted values (not passwords) so a failed form is not wiped.
 *
 * @param array $fields Values.
 */
function boomyard_remember_old( $fields ) {
	$key = boomyard_notice_key();
	if ( $key ) {
		set_transient( 'by_old_' . $key, $fields, 300 );
	}
}

/**
 * Sign in.
 */
function boomyard_handle_login() {
	if ( ! isset( $_POST['by_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_nonce'] ) ), 'boomyard_login' ) ) {
		boomyard_notice( __( 'The form expired. Please try again.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	if ( ! boomyard_rate_ok( 'login', 8, 10 * MINUTE_IN_SECONDS ) ) {
		boomyard_notice( __( 'Too many sign-in attempts. Wait 10 minutes, or reset your password.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	$login = isset( $_POST['log'] ) ? sanitize_text_field( wp_unslash( $_POST['log'] ) ) : '';
	if ( is_email( $login ) ) {
		$u = get_user_by( 'email', $login );
		if ( $u ) {
			$login = $u->user_login;
		}
	}
	$user = wp_signon(
		array(
			'user_login'    => $login,
			'user_password' => isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : '', // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			'remember'      => ! empty( $_POST['rememberme'] ),
		),
		is_ssl()
	);
	if ( is_wp_error( $user ) ) {
		boomyard_remember_old( array( 'log' => $login ) );
		boomyard_notice( __( 'That email or password is not right. Check them and try again.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	$to = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : '';
	wp_safe_redirect( $to ? $to : boomyard_dashboard_url() );
	exit;
}
add_action( 'admin_post_nopriv_boomyard_login', 'boomyard_handle_login' );
add_action( 'admin_post_boomyard_login', 'boomyard_handle_login' );

/**
 * Register a member with the chosen role.
 */
function boomyard_handle_register() {
	if ( ! isset( $_POST['by_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_nonce'] ) ), 'boomyard_register' ) ) {
		boomyard_notice( __( 'The form expired. Please try again.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	$fail = static function ( $msg, $old ) {
		boomyard_remember_old( $old );
		boomyard_notice( $msg, 'error' );
		$to = add_query_arg( 'mode', 'join', boomyard_page_url( 'account' ) );
		wp_safe_redirect( $to );
		exit;
	};
	$name  = isset( $_POST['by_name'] ) ? sanitize_text_field( wp_unslash( $_POST['by_name'] ) ) : '';
	$email = isset( $_POST['by_email'] ) ? sanitize_email( wp_unslash( $_POST['by_email'] ) ) : '';
	$city  = isset( $_POST['by_city'] ) ? sanitize_text_field( wp_unslash( $_POST['by_city'] ) ) : '';
	$pass  = isset( $_POST['by_pass'] ) ? (string) wp_unslash( $_POST['by_pass'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$role  = isset( $_POST['by_role'] ) ? sanitize_key( $_POST['by_role'] ) : 'by_buyer';
	$old   = array(
		'by_name'  => $name,
		'by_email' => $email,
		'by_city'  => $city,
		'by_role'  => $role,
	);

	if ( ! empty( $_POST['by_website'] ) ) {
		$fail( __( 'Your sign-up could not be completed.', 'boomyard-core' ), $old );
	}
	if ( ! get_option( 'users_can_register' ) ) {
		$fail( __( 'New sign-ups are paused right now.', 'boomyard-core' ), $old );
	}
	if ( ! boomyard_rate_ok( 'register', 5, HOUR_IN_SECONDS ) ) {
		$fail( __( 'Too many sign-ups from this connection. Try again in an hour.', 'boomyard-core' ), $old );
	}
	if ( ! isset( boomyard_signup_roles()[ $role ] ) ) {
		$role = 'by_buyer';
	}
	if ( '' === $name ) {
		$fail( __( 'Enter your name.', 'boomyard-core' ), $old );
	}
	if ( ! is_email( $email ) ) {
		$fail( __( 'Enter a valid email address.', 'boomyard-core' ), $old );
	}
	if ( email_exists( $email ) ) {
		$fail( __( 'An account already uses that email. Sign in, or reset your password.', 'boomyard-core' ), $old );
	}
	if ( strlen( $pass ) < 10 ) {
		$fail( __( 'Use a password of at least 10 characters.', 'boomyard-core' ), $old );
	}
	if ( empty( $_POST['by_terms'] ) ) {
		$fail( __( 'Tick the box to agree to the marketplace rules.', 'boomyard-core' ), $old );
	}

	$base  = sanitize_user( strtolower( preg_replace( '/[^a-z0-9]+/i', '', remove_accents( $name ) ) ), true );
	$base  = $base ? substr( $base, 0, 20 ) : 'member';
	$login = $base;
	$i     = 1;
	while ( username_exists( $login ) ) {
		$login = $base . ( ++$i );
	}

	$user_id = wp_insert_user(
		array(
			'user_login'   => $login,
			'user_email'   => $email,
			'user_pass'    => $pass,
			'display_name' => $name,
			'first_name'   => strtok( $name, ' ' ),
			'role'         => $role,
		)
	);
	if ( is_wp_error( $user_id ) ) {
		$fail( $user_id->get_error_message(), $old );
	}
	update_user_meta( $user_id, '_by_city', $city );
	update_user_meta( $user_id, '_by_notify', array( 'messages' => 1, 'deals' => 1 ) );

	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, true, is_ssl() );

	boomyard_mail(
		$user_id,
		__( 'Welcome to Boomyard', 'boomyard-core' ),
		/* translators: %s: first name */
		sprintf( __( 'Welcome, %s', 'boomyard-core' ), strtok( $name, ' ' ) ),
		array(
			__( 'Your account is ready. Save the machines you need, message owners with questions, and book a yard inspection before a long hire.', 'boomyard-core' ),
			'by_buyer' === $role ? '' : __( 'When you list something, our team checks it before it goes live. That usually takes less than a day.', 'boomyard-core' ),
		),
		array( __( 'Open your dashboard', 'boomyard-core' ), boomyard_dashboard_url() )
	);
	do_action( 'boomyard_member_registered', $user_id, $role );

	boomyard_notice( __( 'Welcome to Boomyard. Add a photo and a short bio so people know who they are dealing with.', 'boomyard-core' ) );
	$to = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : '';
	wp_safe_redirect( $to ? $to : boomyard_dashboard_url( 'settings' ) );
	exit;
}
add_action( 'admin_post_nopriv_boomyard_register', 'boomyard_handle_register' );
add_action( 'admin_post_boomyard_register', 'boomyard_handle_register' );

/**
 * Save profile settings from the dashboard.
 */
function boomyard_handle_profile() {
	$uid = get_current_user_id();
	if ( ! $uid || ! isset( $_POST['by_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_nonce'] ) ), 'boomyard_profile' ) ) {
		boomyard_notice( __( 'The form expired. Please try again.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	$name = isset( $_POST['by_name'] ) ? sanitize_text_field( wp_unslash( $_POST['by_name'] ) ) : '';
	if ( $name ) {
		wp_update_user(
			array(
				'ID'           => $uid,
				'display_name' => $name,
			)
		);
	}
	$fields = array(
		'_by_shop'    => 'by_shop',
		'_by_tagline' => 'by_tagline',
		'_by_city'    => 'by_city',
	);
	foreach ( $fields as $meta => $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_user_meta( $uid, $meta, mb_substr( sanitize_text_field( wp_unslash( $_POST[ $field ] ) ), 0, 80 ) );
		}
	}
	if ( isset( $_POST['by_bio'] ) ) {
		update_user_meta( $uid, '_by_bio', mb_substr( sanitize_textarea_field( wp_unslash( $_POST['by_bio'] ) ), 0, 1200 ) );
	}
	update_user_meta(
		$uid,
		'_by_notify',
		array(
			'messages' => empty( $_POST['by_notify_messages'] ) ? 0 : 1,
			'deals'    => empty( $_POST['by_notify_deals'] ) ? 0 : 1,
		)
	);

	if ( ! empty( $_FILES['by_avatar']['name'] ) ) {
		$id = boomyard_handle_image_upload( 'by_avatar', 0 );
		if ( is_wp_error( $id ) ) {
			boomyard_notice( $id->get_error_message(), 'error' );
		} else {
			$old = (int) get_user_meta( $uid, '_by_avatar', true );
			if ( $old && (int) get_post_field( 'post_author', $old ) === $uid ) {
				wp_delete_attachment( $old, true );
			}
			update_user_meta( $uid, '_by_avatar', $id );
		}
	}
	boomyard_notice( __( 'Profile saved.', 'boomyard-core' ) );
	boomyard_back( boomyard_dashboard_url( 'settings' ) );
}
add_action( 'admin_post_boomyard_profile', 'boomyard_handle_profile' );

/**
 * Upgrade a member: buyer → seller, or seller → pro.
 */
function boomyard_handle_upgrade() {
	$uid = get_current_user_id();
	if ( ! $uid || ! isset( $_POST['by_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_nonce'] ) ), 'boomyard_upgrade' ) ) {
		boomyard_back();
	}
	$to   = isset( $_POST['by_to'] ) ? sanitize_key( $_POST['by_to'] ) : '';
	$user = get_userdata( $uid );
	if ( user_can( $uid, 'edit_posts' ) ) {
		boomyard_notice( __( 'Staff accounts already have every marketplace feature.', 'boomyard-core' ), 'info' );
		boomyard_back();
	}
	if ( 'seller' === $to && ! user_can( $uid, 'by_sell' ) ) {
		$user->set_role( 'by_seller' );
		boomyard_notice( __( 'You can now list machines for hire.', 'boomyard-core' ) );
		wp_safe_redirect( boomyard_page_url( 'sell' ) );
		exit;
	}
	if ( 'pro' === $to && ! user_can( $uid, 'by_provide' ) ) {
		$user->set_role( 'by_pro' );
		boomyard_notice( __( 'You can now list operator and site services. Start with one service and three clear packages.', 'boomyard-core' ) );
		wp_safe_redirect( boomyard_dashboard_url( 'services', array( 'edit' => 'new' ) ) );
		exit;
	}
	boomyard_back();
}
add_action( 'admin_post_boomyard_upgrade', 'boomyard_handle_upgrade' );

/**
 * Ask for an ID check. A moderator reviews it in Boomyard → Moderation.
 */
function boomyard_handle_verify_request() {
	$uid = get_current_user_id();
	if ( ! $uid || ! isset( $_POST['by_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_nonce'] ) ), 'boomyard_verify' ) ) {
		boomyard_back();
	}
	$phone = isset( $_POST['by_phone'] ) ? preg_replace( '/[^0-9+ ]/', '', sanitize_text_field( wp_unslash( $_POST['by_phone'] ) ) ) : '';
	if ( strlen( preg_replace( '/\D/', '', $phone ) ) < 7 ) {
		boomyard_notice( __( 'Enter a phone number we can call to confirm your identity.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	update_user_meta( $uid, '_by_phone_private', $phone );
	update_user_meta( $uid, '_by_verified', 'pending' );
	update_user_meta( $uid, '_by_verify_requested', current_time( 'mysql', true ) );
	foreach ( boomyard_moderator_emails() as $email ) {
		boomyard_mail(
			$email,
			__( 'ID check requested', 'boomyard-core' ),
			__( 'A member asked for an ID check', 'boomyard-core' ),
			/* translators: %s: member name */
			array( sprintf( __( '%s asked to be verified. Review the request in the moderation queue.', 'boomyard-core' ), boomyard_member_name( $uid ) ) ),
			array( __( 'Open moderation', 'boomyard-core' ), admin_url( 'admin.php?page=boomyard&tab=verify' ) )
		);
	}
	boomyard_notice( __( 'Thanks. A moderator will call you to confirm your ID, usually within two working days.', 'boomyard-core' ) );
	boomyard_back();
}
add_action( 'admin_post_boomyard_verify', 'boomyard_handle_verify_request' );

/**
 * Upload one image from $_FILES with type and size checks.
 *
 * @param string $field  File field name.
 * @param int    $parent Parent post ID.
 * @param int    $index  Index in a multi-file field, or -1.
 * @return int|WP_Error Attachment ID.
 */
function boomyard_handle_image_upload( $field, $parent = 0, $index = -1 ) {
	if ( ! current_user_can( 'upload_files' ) && ! current_user_can( 'by_buy' ) ) {
		return new WP_Error( 'by_cap', __( 'Your account cannot upload photos.', 'boomyard-core' ) );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	// phpcs:disable WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
	if ( $index >= 0 ) {
		$file = array(
			'name'     => $_FILES[ $field ]['name'][ $index ],
			'type'     => $_FILES[ $field ]['type'][ $index ],
			'tmp_name' => $_FILES[ $field ]['tmp_name'][ $index ],
			'error'    => $_FILES[ $field ]['error'][ $index ],
			'size'     => $_FILES[ $field ]['size'][ $index ],
		);
	} else {
		$file = $_FILES[ $field ];
	}
	// phpcs:enable
	if ( ! empty( $file['error'] ) ) {
		return new WP_Error( 'by_upload', __( 'A photo did not upload. Try a smaller file.', 'boomyard-core' ) );
	}
	if ( $file['size'] > 8 * MB_IN_BYTES ) {
		return new WP_Error( 'by_size', __( 'Photos must be 8 MB or smaller.', 'boomyard-core' ) );
	}
	$check = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], array(
		'jpg|jpeg|jpe' => 'image/jpeg',
		'png'          => 'image/png',
		'webp'         => 'image/webp',
	) );
	if ( empty( $check['type'] ) ) {
		return new WP_Error( 'by_type', __( 'Upload photos as JPG, PNG or WebP.', 'boomyard-core' ) );
	}
	$key            = 'by_single_upload';
	$_FILES[ $key ] = $file;
	$id             = media_handle_upload( $key, $parent, array(), array( 'test_form' => false ) );
	unset( $_FILES[ $key ] );
	return $id;
}
