<?php
/**
 * Front-end sign in, sign up with role choice, profile settings, role upgrades and ID verification requests.
 *
 * @package ResonestCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Role choices offered at sign-up.
 *
 * @return array
 */
function resonest_signup_roles() {
	return array(
		'rn_buyer'  => array(
			'label' => __( 'Buy', 'resonest-core' ),
			'desc'  => __( 'Save listings, message sellers, book play-tests and buy with the payment hold.', 'resonest-core' ),
		),
		'rn_seller' => array(
			'label' => __( 'Buy and sell', 'resonest-core' ),
			'desc'  => __( 'Everything buyers get, plus listing instruments for sale, offers and rent-to-try.', 'resonest-core' ),
		),
		'rn_pro'    => array(
			'label' => __( 'Offer pro services', 'resonest-core' ),
			'desc'  => __( 'For luthiers, techs, tuners and teachers: list services with three packages and take bookings.', 'resonest-core' ),
		),
	);
}

/**
 * [resonest_account] — sign in and join forms.
 *
 * @return string
 */
function resonest_account_shortcode() {
	ob_start();
	resonest_print_notices();
	if ( is_user_logged_in() ) {
		$u = wp_get_current_user();
		echo '<div class="rn-panel rn-account-in"><p>';
		/* translators: %s: name */
		printf( esc_html__( 'You are signed in as %s.', 'resonest-core' ), '<strong>' . esc_html( $u->display_name ) . '</strong>' );
		echo '</p><p class="rn-actions"><a class="rn-btn rn-btn--primary" href="' . esc_url( resonest_dashboard_url() ) . '">' . esc_html__( 'Go to your dashboard', 'resonest-core' ) . '</a> <a class="rn-btn" href="' . esc_url( wp_logout_url( home_url( '/' ) ) ) . '">' . esc_html__( 'Sign out', 'resonest-core' ) . '</a></p></div>';
		return ob_get_clean();
	}
	$mode     = isset( $_GET['mode'] ) && 'join' === $_GET['mode'] ? 'join' : 'signin'; // phpcs:ignore WordPress.Security.NonceVerification
	$role_pre = isset( $_GET['as'] ) ? sanitize_key( $_GET['as'] ) : 'rn_buyer'; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! isset( resonest_signup_roles()[ 'rn_' . str_replace( 'rn_', '', $role_pre ) ] ) ) {
		$role_pre = 'rn_buyer';
	} else {
		$role_pre = 'rn_' . str_replace( 'rn_', '', $role_pre );
	}
	$redirect = isset( $_GET['redirect_to'] ) ? esc_url_raw( wp_unslash( $_GET['redirect_to'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$old      = (array) get_transient( 'rn_old_' . resonest_notice_key() );
	delete_transient( 'rn_old_' . resonest_notice_key() );
	?>
	<div class="rn-auth" data-rn-tabs>
		<div class="rn-auth__tabs" role="tablist">
			<button type="button" role="tab" id="rn-tab-signin" aria-controls="rn-signin" aria-selected="<?php echo 'signin' === $mode ? 'true' : 'false'; ?>"><?php esc_html_e( 'Sign in', 'resonest-core' ); ?></button>
			<button type="button" role="tab" id="rn-tab-join" aria-controls="rn-join" aria-selected="<?php echo 'join' === $mode ? 'true' : 'false'; ?>"><?php esc_html_e( 'Join Resonest', 'resonest-core' ); ?></button>
		</div>

		<form id="rn-signin" role="tabpanel" aria-labelledby="rn-tab-signin" class="rn-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" <?php echo 'signin' === $mode ? '' : 'hidden'; ?>>
			<input type="hidden" name="action" value="resonest_login">
			<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect ); ?>">
			<?php wp_nonce_field( 'resonest_login', 'rn_nonce' ); ?>
			<p class="rn-field"><label for="rn-login-user"><?php esc_html_e( 'Email or username', 'resonest-core' ); ?></label>
				<input id="rn-login-user" name="log" type="text" autocomplete="username" required value="<?php echo esc_attr( $old['log'] ?? '' ); ?>"></p>
			<p class="rn-field"><label for="rn-login-pass"><?php esc_html_e( 'Password', 'resonest-core' ); ?></label>
				<input id="rn-login-pass" name="pwd" type="password" autocomplete="current-password" required></p>
			<p class="rn-field rn-field--inline"><label><input type="checkbox" name="rememberme" value="1"> <?php esc_html_e( 'Keep me signed in', 'resonest-core' ); ?></label>
				<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Forgot your password?', 'resonest-core' ); ?></a></p>
			<p><button class="rn-btn rn-btn--primary rn-btn--wide" type="submit"><?php esc_html_e( 'Sign in', 'resonest-core' ); ?></button></p>
		</form>

		<form id="rn-join" role="tabpanel" aria-labelledby="rn-tab-join" class="rn-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" <?php echo 'join' === $mode ? '' : 'hidden'; ?>>
			<input type="hidden" name="action" value="resonest_register">
			<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect ); ?>">
			<?php wp_nonce_field( 'resonest_register', 'rn_nonce' ); ?>
			<fieldset class="rn-choice">
				<legend><?php esc_html_e( 'What do you want to do on Resonest?', 'resonest-core' ); ?></legend>
				<?php foreach ( resonest_signup_roles() as $key => $r ) : ?>
					<label class="rn-choice__card">
						<input type="radio" name="rn_role" value="<?php echo esc_attr( $key ); ?>" <?php checked( ( $old['rn_role'] ?? $role_pre ), $key ); ?>>
						<span class="rn-choice__title"><?php echo esc_html( $r['label'] ); ?></span>
						<span class="rn-choice__desc"><?php echo esc_html( $r['desc'] ); ?></span>
					</label>
				<?php endforeach; ?>
				<p class="rn-help"><?php esc_html_e( 'You can start selling or add pro services later from your dashboard.', 'resonest-core' ); ?></p>
			</fieldset>
			<div class="rn-grid-2">
				<p class="rn-field"><label for="rn-join-name"><?php esc_html_e( 'Your name', 'resonest-core' ); ?></label>
					<input id="rn-join-name" name="rn_name" type="text" autocomplete="name" required maxlength="60" value="<?php echo esc_attr( $old['rn_name'] ?? '' ); ?>"></p>
				<p class="rn-field"><label for="rn-join-city"><?php esc_html_e( 'Town or city', 'resonest-core' ); ?></label>
					<input id="rn-join-city" name="rn_city" type="text" autocomplete="address-level2" maxlength="60" value="<?php echo esc_attr( $old['rn_city'] ?? '' ); ?>">
					<span class="rn-help"><?php esc_html_e( 'Used for local pickup and play-tests. Only the town is shown.', 'resonest-core' ); ?></span></p>
			</div>
			<p class="rn-field"><label for="rn-join-email"><?php esc_html_e( 'Email', 'resonest-core' ); ?></label>
				<input id="rn-join-email" name="rn_email" type="email" autocomplete="email" required value="<?php echo esc_attr( $old['rn_email'] ?? '' ); ?>"></p>
			<p class="rn-field"><label for="rn-join-pass"><?php esc_html_e( 'Password', 'resonest-core' ); ?></label>
				<input id="rn-join-pass" name="rn_pass" type="password" autocomplete="new-password" required minlength="10">
				<span class="rn-help"><?php esc_html_e( 'At least 10 characters.', 'resonest-core' ); ?></span></p>
			<p class="rn-hp" aria-hidden="true"><label>Website <input type="text" name="rn_website" tabindex="-1" autocomplete="off"></label></p>
			<p class="rn-field rn-field--check"><label><input type="checkbox" name="rn_terms" value="1" required> <?php esc_html_e( 'I agree to keep deals and payments on Resonest and to describe instruments honestly.', 'resonest-core' ); ?></label></p>
			<p><button class="rn-btn rn-btn--primary rn-btn--wide" type="submit"><?php esc_html_e( 'Create account', 'resonest-core' ); ?></button></p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'resonest_account', 'resonest_account_shortcode' );

/**
 * Remember submitted values (not passwords) so a failed form is not wiped.
 *
 * @param array $fields Values.
 */
function resonest_remember_old( $fields ) {
	$key = resonest_notice_key();
	if ( $key ) {
		set_transient( 'rn_old_' . $key, $fields, 300 );
	}
}

/**
 * Sign in.
 */
function resonest_handle_login() {
	if ( ! isset( $_POST['rn_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_nonce'] ) ), 'resonest_login' ) ) {
		resonest_notice( __( 'The form expired. Please try again.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	if ( ! resonest_rate_ok( 'login', 8, 10 * MINUTE_IN_SECONDS ) ) {
		resonest_notice( __( 'Too many sign-in attempts. Wait 10 minutes, or reset your password.', 'resonest-core' ), 'error' );
		resonest_back();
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
		resonest_remember_old( array( 'log' => $login ) );
		resonest_notice( __( 'That email or password is not right. Check them and try again.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	$to = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : '';
	wp_safe_redirect( $to ? $to : resonest_dashboard_url() );
	exit;
}
add_action( 'admin_post_nopriv_resonest_login', 'resonest_handle_login' );
add_action( 'admin_post_resonest_login', 'resonest_handle_login' );

/**
 * Register a member with the chosen role.
 */
function resonest_handle_register() {
	if ( ! isset( $_POST['rn_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_nonce'] ) ), 'resonest_register' ) ) {
		resonest_notice( __( 'The form expired. Please try again.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	$fail = static function ( $msg, $old ) {
		resonest_remember_old( $old );
		resonest_notice( $msg, 'error' );
		$to = add_query_arg( 'mode', 'join', resonest_page_url( 'account' ) );
		wp_safe_redirect( $to );
		exit;
	};
	$name  = isset( $_POST['rn_name'] ) ? sanitize_text_field( wp_unslash( $_POST['rn_name'] ) ) : '';
	$email = isset( $_POST['rn_email'] ) ? sanitize_email( wp_unslash( $_POST['rn_email'] ) ) : '';
	$city  = isset( $_POST['rn_city'] ) ? sanitize_text_field( wp_unslash( $_POST['rn_city'] ) ) : '';
	$pass  = isset( $_POST['rn_pass'] ) ? (string) wp_unslash( $_POST['rn_pass'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$role  = isset( $_POST['rn_role'] ) ? sanitize_key( $_POST['rn_role'] ) : 'rn_buyer';
	$old   = array(
		'rn_name'  => $name,
		'rn_email' => $email,
		'rn_city'  => $city,
		'rn_role'  => $role,
	);

	if ( ! empty( $_POST['rn_website'] ) ) {
		$fail( __( 'Your sign-up could not be completed.', 'resonest-core' ), $old );
	}
	if ( ! get_option( 'users_can_register' ) ) {
		$fail( __( 'New sign-ups are paused right now.', 'resonest-core' ), $old );
	}
	if ( ! resonest_rate_ok( 'register', 5, HOUR_IN_SECONDS ) ) {
		$fail( __( 'Too many sign-ups from this connection. Try again in an hour.', 'resonest-core' ), $old );
	}
	if ( ! isset( resonest_signup_roles()[ $role ] ) ) {
		$role = 'rn_buyer';
	}
	if ( '' === $name ) {
		$fail( __( 'Enter your name.', 'resonest-core' ), $old );
	}
	if ( ! is_email( $email ) ) {
		$fail( __( 'Enter a valid email address.', 'resonest-core' ), $old );
	}
	if ( email_exists( $email ) ) {
		$fail( __( 'An account already uses that email. Sign in, or reset your password.', 'resonest-core' ), $old );
	}
	if ( strlen( $pass ) < 10 ) {
		$fail( __( 'Use a password of at least 10 characters.', 'resonest-core' ), $old );
	}
	if ( empty( $_POST['rn_terms'] ) ) {
		$fail( __( 'Tick the box to agree to the marketplace rules.', 'resonest-core' ), $old );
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
	update_user_meta( $user_id, '_rn_city', $city );
	update_user_meta( $user_id, '_rn_notify', array( 'messages' => 1, 'deals' => 1 ) );

	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, true, is_ssl() );

	resonest_mail(
		$user_id,
		__( 'Welcome to Resonest', 'resonest-core' ),
		/* translators: %s: first name */
		sprintf( __( 'Welcome, %s', 'resonest-core' ), strtok( $name, ' ' ) ),
		array(
			__( 'Your account is ready. Save the instruments you like, message sellers with questions, and book a play-test before you buy.', 'resonest-core' ),
			'rn_buyer' === $role ? '' : __( 'When you list something, our team checks it before it goes live. That usually takes less than a day.', 'resonest-core' ),
		),
		array( __( 'Open your dashboard', 'resonest-core' ), resonest_dashboard_url() )
	);
	do_action( 'resonest_member_registered', $user_id, $role );

	resonest_notice( __( 'Welcome to Resonest. Add a photo and a short bio so people know who they are dealing with.', 'resonest-core' ) );
	$to = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : '';
	wp_safe_redirect( $to ? $to : resonest_dashboard_url( 'settings' ) );
	exit;
}
add_action( 'admin_post_nopriv_resonest_register', 'resonest_handle_register' );
add_action( 'admin_post_resonest_register', 'resonest_handle_register' );

/**
 * Save profile settings from the dashboard.
 */
function resonest_handle_profile() {
	$uid = get_current_user_id();
	if ( ! $uid || ! isset( $_POST['rn_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_nonce'] ) ), 'resonest_profile' ) ) {
		resonest_notice( __( 'The form expired. Please try again.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	$name = isset( $_POST['rn_name'] ) ? sanitize_text_field( wp_unslash( $_POST['rn_name'] ) ) : '';
	if ( $name ) {
		wp_update_user(
			array(
				'ID'           => $uid,
				'display_name' => $name,
			)
		);
	}
	$fields = array(
		'_rn_shop'    => 'rn_shop',
		'_rn_tagline' => 'rn_tagline',
		'_rn_city'    => 'rn_city',
	);
	foreach ( $fields as $meta => $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_user_meta( $uid, $meta, mb_substr( sanitize_text_field( wp_unslash( $_POST[ $field ] ) ), 0, 80 ) );
		}
	}
	if ( isset( $_POST['rn_bio'] ) ) {
		update_user_meta( $uid, '_rn_bio', mb_substr( sanitize_textarea_field( wp_unslash( $_POST['rn_bio'] ) ), 0, 1200 ) );
	}
	update_user_meta(
		$uid,
		'_rn_notify',
		array(
			'messages' => empty( $_POST['rn_notify_messages'] ) ? 0 : 1,
			'deals'    => empty( $_POST['rn_notify_deals'] ) ? 0 : 1,
		)
	);

	if ( ! empty( $_FILES['rn_avatar']['name'] ) ) {
		$id = resonest_handle_image_upload( 'rn_avatar', 0 );
		if ( is_wp_error( $id ) ) {
			resonest_notice( $id->get_error_message(), 'error' );
		} else {
			$old = (int) get_user_meta( $uid, '_rn_avatar', true );
			if ( $old && (int) get_post_field( 'post_author', $old ) === $uid ) {
				wp_delete_attachment( $old, true );
			}
			update_user_meta( $uid, '_rn_avatar', $id );
		}
	}
	resonest_notice( __( 'Profile saved.', 'resonest-core' ) );
	resonest_back( resonest_dashboard_url( 'settings' ) );
}
add_action( 'admin_post_resonest_profile', 'resonest_handle_profile' );

/**
 * Upgrade a member: buyer → seller, or seller → pro.
 */
function resonest_handle_upgrade() {
	$uid = get_current_user_id();
	if ( ! $uid || ! isset( $_POST['rn_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_nonce'] ) ), 'resonest_upgrade' ) ) {
		resonest_back();
	}
	$to   = isset( $_POST['rn_to'] ) ? sanitize_key( $_POST['rn_to'] ) : '';
	$user = get_userdata( $uid );
	if ( user_can( $uid, 'edit_posts' ) ) {
		resonest_notice( __( 'Staff accounts already have every marketplace feature.', 'resonest-core' ), 'info' );
		resonest_back();
	}
	if ( 'seller' === $to && ! user_can( $uid, 'rn_sell' ) ) {
		$user->set_role( 'rn_seller' );
		resonest_notice( __( 'You can now list instruments for sale.', 'resonest-core' ) );
		wp_safe_redirect( resonest_page_url( 'sell' ) );
		exit;
	}
	if ( 'pro' === $to && ! user_can( $uid, 'rn_provide' ) ) {
		$user->set_role( 'rn_pro' );
		resonest_notice( __( 'You can now list pro services. Start with one service and three clear packages.', 'resonest-core' ) );
		wp_safe_redirect( resonest_dashboard_url( 'services', array( 'edit' => 'new' ) ) );
		exit;
	}
	resonest_back();
}
add_action( 'admin_post_resonest_upgrade', 'resonest_handle_upgrade' );

/**
 * Ask for an ID check. A moderator reviews it in Resonest → Moderation.
 */
function resonest_handle_verify_request() {
	$uid = get_current_user_id();
	if ( ! $uid || ! isset( $_POST['rn_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_nonce'] ) ), 'resonest_verify' ) ) {
		resonest_back();
	}
	$phone = isset( $_POST['rn_phone'] ) ? preg_replace( '/[^0-9+ ]/', '', sanitize_text_field( wp_unslash( $_POST['rn_phone'] ) ) ) : '';
	if ( strlen( preg_replace( '/\D/', '', $phone ) ) < 7 ) {
		resonest_notice( __( 'Enter a phone number we can call to confirm your identity.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	update_user_meta( $uid, '_rn_phone_private', $phone );
	update_user_meta( $uid, '_rn_verified', 'pending' );
	update_user_meta( $uid, '_rn_verify_requested', current_time( 'mysql', true ) );
	foreach ( resonest_moderator_emails() as $email ) {
		resonest_mail(
			$email,
			__( 'ID check requested', 'resonest-core' ),
			__( 'A member asked for an ID check', 'resonest-core' ),
			/* translators: %s: member name */
			array( sprintf( __( '%s asked to be verified. Review the request in the moderation queue.', 'resonest-core' ), resonest_member_name( $uid ) ) ),
			array( __( 'Open moderation', 'resonest-core' ), admin_url( 'admin.php?page=resonest&tab=verify' ) )
		);
	}
	resonest_notice( __( 'Thanks. A moderator will call you to confirm your ID, usually within two working days.', 'resonest-core' ) );
	resonest_back();
}
add_action( 'admin_post_resonest_verify', 'resonest_handle_verify_request' );

/**
 * Upload one image from $_FILES with type and size checks.
 *
 * @param string $field  File field name.
 * @param int    $parent Parent post ID.
 * @param int    $index  Index in a multi-file field, or -1.
 * @return int|WP_Error Attachment ID.
 */
function resonest_handle_image_upload( $field, $parent = 0, $index = -1 ) {
	if ( ! current_user_can( 'upload_files' ) && ! current_user_can( 'rn_buy' ) ) {
		return new WP_Error( 'rn_cap', __( 'Your account cannot upload photos.', 'resonest-core' ) );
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
		return new WP_Error( 'rn_upload', __( 'A photo did not upload. Try a smaller file.', 'resonest-core' ) );
	}
	if ( $file['size'] > 8 * MB_IN_BYTES ) {
		return new WP_Error( 'rn_size', __( 'Photos must be 8 MB or smaller.', 'resonest-core' ) );
	}
	$check = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], array(
		'jpg|jpeg|jpe' => 'image/jpeg',
		'png'          => 'image/png',
		'webp'         => 'image/webp',
	) );
	if ( empty( $check['type'] ) ) {
		return new WP_Error( 'rn_type', __( 'Upload photos as JPG, PNG or WebP.', 'resonest-core' ) );
	}
	$key            = 'rn_single_upload';
	$_FILES[ $key ] = $file;
	$id             = media_handle_upload( $key, $parent, array(), array( 'test_form' => false ) );
	unset( $_FILES[ $key ] );
	return $id;
}
