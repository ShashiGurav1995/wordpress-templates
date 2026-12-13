<?php
/**
 * Registration, sign-in and profile.
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * [spotwren_join] — buyer/seller signup with role choice.
 */
add_shortcode(
	'spotwren_join',
	function () {
		if ( is_user_logged_in() ) {
			return '<div class="spw-card spw-center"><p>' . esc_html__( 'You are already signed in.', 'spotwren' ) . '</p><a class="btn btn--primary" href="' . esc_url( spw_page_url( 'account' ) ) . '">' . esc_html__( 'Go to my account', 'spotwren' ) . '</a></div>';
		}
		$return_url = spw_account_return( $_GET );
		$role  = isset( $_GET['as'] ) && 'host' === $_GET['as'] ? 'host' : 'driver'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$error = isset( $_GET['spw_err'] ) ? sanitize_key( wp_unslash( $_GET['spw_err'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$errs  = array(
			'email'    => __( 'Enter a valid email address.', 'spotwren' ),
			'exists'   => __( 'That email already has an account. Sign in instead.', 'spotwren' ),
			'password' => __( 'Use a password of at least 10 characters.', 'spotwren' ),
			'name'     => __( 'Tell us your first name.', 'spotwren' ),
			'terms'    => __( 'Please accept the marketplace rules.', 'spotwren' ),
			'failed'   => __( 'We could not create the account. Try again.', 'spotwren' ),
		);
		ob_start();
		?>
		<form class="spw-join" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-reveal>
			<input type="hidden" name="action" value="spw_register">
			<?php wp_nonce_field( 'spw_register' ); ?>
			<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $return_url ); ?>">
			<?php if ( isset( $errs[ $error ] ) ) : ?>
				<div class="spw-notice spw-notice--error" role="alert"><?php echo esc_html( $errs[ $error ] ); ?></div>
			<?php endif; ?>
			<fieldset class="spw-role-pick">
				<legend><?php esc_html_e( 'How will you use Parkluma?', 'spotwren' ); ?></legend>
				<label class="spw-role">
					<input type="radio" name="role" value="driver" <?php checked( 'driver', $role ); ?>>
					<span class="spw-role__body">
						<span class="spw-role__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 17h14M6 17l1.5-5.5A2 2 0 0 1 9.4 10h5.2a2 2 0 0 1 1.9 1.5L18 17M7 17v2M17 17v2"/><circle cx="8.5" cy="14.5" r=".6"/><circle cx="15.5" cy="14.5" r=".6"/></svg></span>
						<strong><?php esc_html_e( 'I need parking', 'spotwren' ); ?></strong>
						<span><?php esc_html_e( 'Book driveways, garages and bays by the hour, day or month.', 'spotwren' ); ?></span>
					</span>
				</label>
				<label class="spw-role">
					<input type="radio" name="role" value="host" <?php checked( 'host', $role ); ?>>
					<span class="spw-role__body">
						<span class="spw-role__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 20V9l8-5 8 5v11"/><path d="M8 20v-6h8v6"/><path d="M8 17h8"/></svg></span>
						<strong><?php esc_html_e( 'I have a space', 'spotwren' ); ?></strong>
						<span><?php esc_html_e( 'Earn from an empty driveway, garage or bay. You can book parking too.', 'spotwren' ); ?></span>
					</span>
				</label>
			</fieldset>
			<div class="spw-grid-2">
				<p class="spw-field"><label for="spw-first"><?php esc_html_e( 'First name', 'spotwren' ); ?></label><input id="spw-first" name="first_name" autocomplete="given-name" required maxlength="40"></p>
				<p class="spw-field"><label for="spw-last"><?php esc_html_e( 'Last name', 'spotwren' ); ?> <span class="spw-opt"><?php esc_html_e( 'optional', 'spotwren' ); ?></span></label><input id="spw-last" name="last_name" autocomplete="family-name" maxlength="40"></p>
			</div>
			<p class="spw-field"><label for="spw-email"><?php esc_html_e( 'Email', 'spotwren' ); ?></label><input id="spw-email" type="email" name="email" autocomplete="email" required></p>
			<p class="spw-field"><label for="spw-pass"><?php esc_html_e( 'Password', 'spotwren' ); ?></label><input id="spw-pass" type="password" name="password" autocomplete="new-password" minlength="10" required aria-describedby="spw-pass-hint"><small id="spw-pass-hint"><?php esc_html_e( 'At least 10 characters.', 'spotwren' ); ?></small></p>
			<p class="spw-hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></p>
			<p class="spw-check"><label><input type="checkbox" name="terms" value="1" required> <?php printf( /* translators: %s: rules link */ esc_html__( 'I agree to the %s.', 'spotwren' ), '<a href="' . esc_url( spw_page_url( 'terms' ) ) . '">' . esc_html__( 'marketplace rules', 'spotwren' ) . '</a>' ); ?></label></p>
			<button class="btn btn--primary btn--block" type="submit"><?php esc_html_e( 'Create account', 'spotwren' ); ?></button>
			<p class="spw-muted spw-center"><?php esc_html_e( 'Already have an account?', 'spotwren' ); ?> <a href="<?php echo esc_url( spw_page_url( 'account' ) ); ?>"><?php esc_html_e( 'Sign in', 'spotwren' ); ?></a></p>
		</form>
		<?php
		return ob_get_clean();
	}
);

/**
 * Handle registration.
 */
function spw_handle_register() {
	check_admin_referer( 'spw_register' );
	$return_url = spw_account_return( $_POST );
	$back = spw_page_url( 'join', $return_url ? array( 'redirect_to' => rawurlencode( $return_url ) ) : array() );
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$pass  = isset( $_POST['password'] ) ? (string) wp_unslash( $_POST['password'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$first = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
	$last  = isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '';
	$role  = isset( $_POST['role'] ) && 'host' === $_POST['role'] ? 'spw_host' : 'spw_driver';
	$fail  = function ( $code ) use ( $back, $role ) {
		wp_safe_redirect( add_query_arg( array( 'spw_err' => $code, 'as' => 'spw_host' === $role ? 'host' : 'driver' ), $back ) );
		exit;
	};
	if ( '' === $first ) {
		$fail( 'name' );
	}
	if ( ! is_email( $email ) ) {
		$fail( 'email' );
	}
	if ( email_exists( $email ) ) {
		$fail( 'exists' );
	}
	if ( strlen( $pass ) < 10 ) {
		$fail( 'password' );
	}
	if ( empty( $_POST['terms'] ) ) {
		$fail( 'terms' );
	}
	$base  = sanitize_user( strtolower( remove_accents( $first . ( $last ? '-' . substr( $last, 0, 1 ) : '' ) ) ), true );
	$login = $base ? $base : 'member';
	$n     = 1;
	while ( username_exists( $login ) ) {
		$login = $base . '-' . ( ++$n );
	}
	$user_id = wp_insert_user(
		array(
			'user_login'   => $login,
			'user_email'   => $email,
			'user_pass'    => $pass,
			'first_name'   => $first,
			'last_name'    => $last,
			'display_name' => trim( $first . ' ' . ( $last ? substr( $last, 0, 1 ) . '.' : '' ) ),
			'role'         => $role,
		)
	);
	if ( is_wp_error( $user_id ) ) {
		$fail( 'failed' );
	}
	update_user_meta( $user_id, 'spw_joined_as', $role );
	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, true );
	$to = 'spw_host' === $role ? spw_page_url( 'account', array( 'tab' => 'space' ) ) : spw_page_url( 'account' );
	if ( $return_url && 'spw_driver' === $role ) {
		wp_safe_redirect( $return_url );
		exit;
	}
	spw_redirect( $to, 'welcome' );
}
add_action( 'admin_post_nopriv_spw_register', 'spw_handle_register' );
add_action( 'admin_post_spw_register', 'spw_handle_register' );

/** Accept only local return links, for example a pending booking. */
function spw_account_return( $source ) {
	$url = $source['redirect_to'] ?? '';
	return is_string( $url ) ? wp_validate_redirect( wp_unslash( $url ), '' ) : '';
}

/**
 * Sign-in form for the account page.
 *
 * @return string
 */
function spw_login_form() {
	$return_url = spw_account_return( $_GET );
	$join = spw_page_url( 'join', $return_url ? array( 'redirect_to' => rawurlencode( $return_url ) ) : array() );
	$failed = isset( $_GET['login'] ) && 'failed' === $_GET['login']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	ob_start();
	?>
	<div class="spw-login" data-reveal>
		<h2><?php esc_html_e( 'Sign in', 'spotwren' ); ?></h2>
		<?php if ( $failed ) : ?>
			<div class="spw-notice spw-notice--error" role="alert"><?php esc_html_e( 'That email or password did not match.', 'spotwren' ); ?></div>
		<?php endif; ?>
		<?php
		wp_login_form(
			array(
				'redirect'       => $return_url ?: spw_page_url( 'account' ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				'label_username' => __( 'Email or username', 'spotwren' ),
				'remember'       => true,
			)
		);
		?>
		<p class="spw-muted"><a href="<?php echo esc_url( wp_lostpassword_url( spw_page_url( 'account' ) ) ); ?>"><?php esc_html_e( 'Forgot your password?', 'spotwren' ); ?></a></p>
		<p class="spw-muted"><?php esc_html_e( 'New here?', 'spotwren' ); ?> <a href="<?php echo esc_url( $join ); ?>"><?php esc_html_e( 'Create a driver account', 'spotwren' ); ?></a> · <a href="<?php echo esc_url( spw_page_url( 'join', array( 'as' => 'host' ) ) ); ?>"><?php esc_html_e( 'List a space', 'spotwren' ); ?></a></p>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Failed front-end logins return to the account page instead of wp-login.php.
 */
add_action(
	'wp_login_failed',
	function () {
		$ref = wp_get_referer();
		if ( $ref && false !== strpos( $ref, wp_parse_url( spw_page_url( 'account' ), PHP_URL_PATH ) ) ) {
			wp_safe_redirect( add_query_arg( 'login', 'failed', remove_query_arg( 'login', $ref ) ) );
			exit;
		}
	}
);

/**
 * Save profile.
 */
add_action(
	'admin_post_spw_profile',
	function () {
		check_admin_referer( 'spw_profile' );
		$uid  = get_current_user_id();
		$back = spw_page_url( 'account', array( 'tab' => 'profile' ) );
		$name = isset( $_POST['display_name'] ) ? sanitize_text_field( wp_unslash( $_POST['display_name'] ) ) : '';
		if ( $name ) {
			wp_update_user( array( 'ID' => $uid, 'display_name' => $name ) );
		}
		update_user_meta( $uid, 'description', isset( $_POST['bio'] ) ? sanitize_textarea_field( wp_unslash( $_POST['bio'] ) ) : '' );
		update_user_meta( $uid, 'spw_phone', isset( $_POST['phone'] ) ? preg_replace( '/[^0-9+\-\s()]/', '', sanitize_text_field( wp_unslash( $_POST['phone'] ) ) ) : '' );
		update_user_meta( $uid, 'spw_response', isset( $_POST['response'] ) ? sanitize_key( wp_unslash( $_POST['response'] ) ) : '' );
		if ( ! empty( $_FILES['avatar']['name'] ) ) {
			$att = spw_handle_image_upload( 'avatar', 0 );
			if ( $att ) {
				update_user_meta( $uid, 'spw_avatar', $att );
			}
		}
		spw_redirect( $back, 'profile' );
	}
);

/**
 * Switch hosting on for a driver account.
 */
add_action(
	'admin_post_spw_become_host',
	function () {
		check_admin_referer( 'spw_become_host' );
		$user = wp_get_current_user();
		if ( ! in_array( 'spw_host', (array) $user->roles, true ) && ! user_can( $user, 'manage_options' ) ) {
			$user->add_role( 'spw_host' );
		}
		spw_redirect( spw_page_url( 'account', array( 'tab' => 'space' ) ), 'host_on' );
	}
);

/**
 * Hosts request a manual identity check.
 */
add_action(
	'admin_post_spw_request_verify',
	function () {
		check_admin_referer( 'spw_request_verify' );
		$uid = get_current_user_id();
		if ( spw_is_host( $uid ) && ! spw_is_verified( $uid ) ) {
			update_user_meta( $uid, 'spw_verify_requested', spw_now() );
		}
		spw_redirect( spw_page_url( 'account', array( 'tab' => 'profile' ) ), 'verify_sent' );
	}
);

/**
 * Use the uploaded profile photo as avatar.
 */
add_filter(
	'pre_get_avatar_data',
	function ( $args, $id_or_email ) {
		$uid = 0;
		if ( is_numeric( $id_or_email ) ) {
			$uid = (int) $id_or_email;
		} elseif ( $id_or_email instanceof WP_User ) {
			$uid = $id_or_email->ID;
		} elseif ( $id_or_email instanceof WP_Post ) {
			$uid = (int) $id_or_email->post_author;
		}
		$att  = $uid ? (int) get_user_meta( $uid, 'spw_avatar', true ) : 0;
		$file = $uid ? sanitize_file_name( (string) get_user_meta( $uid, 'spw_demo_avatar', true ) ) : '';
		if ( ! $att && $file && file_exists( SPW_DIR . 'assets/avatars/' . $file ) ) {
			$args['url']          = SPW_URL . 'assets/avatars/' . $file;
			$args['found_avatar'] = true;
		} elseif ( $att ) {
			$src = wp_get_attachment_image_url( $att, 'thumbnail' );
			if ( $src ) {
				$args['url']          = $src;
				$args['found_avatar'] = true;
			}
		}
		return $args;
	},
	10,
	2
);

/**
 * Upload one image from $_FILES[$field]. Returns attachment ID or 0.
 *
 * @param string $field   File field.
 * @param int    $post_id Parent post.
 * @return int
 */
function spw_handle_image_upload( $field, $post_id ) {
	if ( empty( $_FILES[ $field ]['name'] ) || ! is_user_logged_in() ) {
		return 0;
	}
	$type = wp_check_filetype( sanitize_file_name( wp_unslash( $_FILES[ $field ]['name'] ) ) );
	if ( ! in_array( $type['ext'], array( 'jpg', 'jpeg', 'png', 'webp' ), true ) || (int) $_FILES[ $field ]['size'] > 8 * MB_IN_BYTES ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$id = media_handle_upload( $field, $post_id, array(), array( 'test_form' => false, 'mimes' => array( 'jpg|jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp' ) ) );
	return is_wp_error( $id ) ? 0 : (int) $id;
}
