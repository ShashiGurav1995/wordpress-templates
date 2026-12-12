<?php
/**
 * Buyer / maker sign-up, sign-in, "become a maker", account settings.
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Key for per-visitor transients (flash input).
 *
 * @return string
 */
function wynd_visitor_key() {
	$uid = get_current_user_id();
	return $uid ? (string) $uid : md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
}

/**
 * Remember non-secret form input to refill a form after an error.
 *
 * @param array $data Values.
 */
function wynd_remember_input( $data ) {
	set_transient( 'wynd_old_' . wynd_visitor_key(), $data, 120 );
}

/**
 * Previously submitted value.
 *
 * @param string $key     Field.
 * @param string $default Default.
 * @return string
 */
function wynd_old( $key, $default = '' ) {
	static $old = null;
	if ( null === $old ) {
		$old = (array) get_transient( 'wynd_old_' . wynd_visitor_key() );
		delete_transient( 'wynd_old_' . wynd_visitor_key() );
	}
	return isset( $old[ $key ] ) ? (string) $old[ $key ] : $default;
}

/**
 * Term <option>s for a taxonomy.
 *
 * @param string $tax      Taxonomy.
 * @param string $selected Selected slug or ID.
 * @param string $by       slug|id.
 * @return string
 */
function wynd_term_options( $tax, $selected = '', $by = 'slug' ) {
	$terms = get_terms(
		array(
			'taxonomy'   => $tax,
			'hide_empty' => false,
			'parent'     => 0,
		)
	);
	$out = '';
	if ( is_wp_error( $terms ) ) {
		return $out;
	}
	foreach ( $terms as $t ) {
		$val  = 'id' === $by ? (string) $t->term_id : $t->slug;
		$out .= '<option value="' . esc_attr( $val ) . '"' . selected( (string) $selected, $val, false ) . '>' . esc_html( $t->name ) . '</option>';
	}
	return $out;
}

/**
 * Anti-bot fields: honeypot + signed render time.
 *
 * @return string
 */
function wynd_bot_fields() {
	$t = time();
	return '<div class="wynd-hp" aria-hidden="true"><label>' . esc_html__( 'Leave this empty', 'wyndwares-core' ) . '<input type="text" name="wynd_website" tabindex="-1" autocomplete="off"></label></div>'
		. '<input type="hidden" name="wynd_t" value="' . esc_attr( $t . '.' . wp_hash( 'wynd_t' . $t ) ) . '">';
}

/**
 * Did the bot checks pass?
 *
 * @return bool
 */
function wynd_bot_check() {
	if ( ! empty( $_POST['wynd_website'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return false;
	}
	$raw = isset( $_POST['wynd_t'] ) ? sanitize_text_field( wp_unslash( $_POST['wynd_t'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$p   = explode( '.', $raw );
	if ( 2 !== count( $p ) || ! hash_equals( wp_hash( 'wynd_t' . $p[0] ), $p[1] ) ) {
		return false;
	}
	$age = time() - (int) $p[0];
	return $age >= 3 && $age < DAY_IN_SECONDS;
}

/**
 * [wynd_signup] — create a buyer or maker account.
 *
 * @return string
 */
function wynd_signup_shortcode() {
	if ( is_user_logged_in() ) {
		return '<div class="wynd-card wynd-auth"><p>' . esc_html__( 'You’re already signed in.', 'wyndwares-core' ) . '</p><p><a class="wynd-btn" href="' . esc_url( wynd_dashboard_url() ) . '">' . esc_html__( 'Go to your dashboard', 'wyndwares-core' ) . '</a></p></div>';
	}
	if ( ! wynd_opt( 'signups_open' ) ) {
		return '<div class="wynd-card wynd-auth"><p>' . esc_html__( 'New sign-ups are paused for the moment. Please check back soon.', 'wyndwares-core' ) . '</p></div>';
	}
	$as = isset( $_GET['as'] ) && 'maker' === $_GET['as'] ? 'maker' : wynd_old( 'role', 'buyer' ); // phpcs:ignore WordPress.Security.NonceVerification
	ob_start();
	echo wynd_flash_render(); // phpcs:ignore WordPress.Security.EscapeOutput
	?>
	<form class="wynd-card wynd-auth wynd-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-wynd-signup>
		<input type="hidden" name="action" value="wynd_signup">
		<?php wp_nonce_field( 'wynd_signup' ); ?>
		<?php echo wynd_bot_fields(); // phpcs:ignore WordPress.Security.EscapeOutput ?>

		<fieldset class="wynd-role-pick">
			<legend><?php esc_html_e( 'I want to…', 'wyndwares-core' ); ?></legend>
			<label class="wynd-role"><input type="radio" name="role" value="buyer" <?php checked( 'buyer', $as ); ?>><span><strong><?php esc_html_e( 'Buy handmade', 'wyndwares-core' ); ?></strong><small><?php esc_html_e( 'Order, book workshops, message makers', 'wyndwares-core' ); ?></small></span></label>
			<label class="wynd-role"><input type="radio" name="role" value="maker" <?php checked( 'maker', $as ); ?>><span><strong><?php esc_html_e( 'Sell what I make', 'wyndwares-core' ); ?></strong><small><?php esc_html_e( 'Open a maker shop — reviewed within 2 days', 'wyndwares-core' ); ?></small></span></label>
		</fieldset>

		<p class="wynd-field"><label for="wynd-name"><?php esc_html_e( 'Your name', 'wyndwares-core' ); ?></label><input id="wynd-name" name="name" type="text" required autocomplete="name" value="<?php echo esc_attr( wynd_old( 'name' ) ); ?>"></p>
		<p class="wynd-field"><label for="wynd-email"><?php esc_html_e( 'Email', 'wyndwares-core' ); ?></label><input id="wynd-email" name="email" type="email" required autocomplete="email" value="<?php echo esc_attr( wynd_old( 'email' ) ); ?>"></p>
		<p class="wynd-field"><label for="wynd-pass"><?php esc_html_e( 'Password', 'wyndwares-core' ); ?></label><input id="wynd-pass" name="pass" type="password" required minlength="8" autocomplete="new-password" aria-describedby="wynd-pass-help"><small id="wynd-pass-help"><?php esc_html_e( 'At least 8 characters.', 'wyndwares-core' ); ?></small></p>

		<div class="wynd-maker-fields" data-wynd-maker-fields>
			<h3><?php esc_html_e( 'About your shop', 'wyndwares-core' ); ?></h3>
			<p class="wynd-field"><label for="wynd-shop"><?php esc_html_e( 'Shop name', 'wyndwares-core' ); ?></label><input id="wynd-shop" name="shop" type="text" value="<?php echo esc_attr( wynd_old( 'shop' ) ); ?>"></p>
			<div class="wynd-field-row">
				<p class="wynd-field"><label for="wynd-craft"><?php esc_html_e( 'Main craft', 'wyndwares-core' ); ?></label><select id="wynd-craft" name="craft"><?php echo wynd_term_options( 'wynd_craft', wynd_old( 'craft' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></select></p>
				<p class="wynd-field"><label for="wynd-area"><?php esc_html_e( 'Neighbourhood', 'wyndwares-core' ); ?></label><select id="wynd-area" name="area"><?php echo wynd_term_options( 'wynd_area', wynd_old( 'area' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></select></p>
			</div>
			<p class="wynd-field"><label for="wynd-pitch"><?php esc_html_e( 'What do you make, and how?', 'wyndwares-core' ); ?></label><textarea id="wynd-pitch" name="pitch" rows="4" placeholder="<?php esc_attr_e( 'e.g. I throw stoneware on the wheel in my garden studio and glaze with ash from our wood stove.', 'wyndwares-core' ); ?>"><?php echo esc_textarea( wynd_old( 'pitch' ) ); ?></textarea></p>
			<p class="wynd-check"><label><input type="checkbox" name="pledge" value="1"> <?php /* translators: %s: city */ echo esc_html( sprintf( __( 'I make (or co-make) everything I sell, and I’m based in or near %s.', 'wyndwares-core' ), wynd_city() ) ); ?></label></p>
		</div>

		<p class="wynd-check"><label><input type="checkbox" name="terms" value="1" required> <?php
			printf(
				/* translators: %s: link */
				esc_html__( 'I agree to the %s.', 'wyndwares-core' ),
				'<a href="' . esc_url( wynd_page_url( 'trust-safety' ) ) . '">' . esc_html__( 'marketplace rules', 'wyndwares-core' ) . '</a>'
			);
		?></label></p>
		<p><button class="wynd-btn wynd-btn--wide" type="submit"><?php esc_html_e( 'Create account', 'wyndwares-core' ); ?></button></p>
		<p class="wynd-auth__alt"><?php esc_html_e( 'Already have an account?', 'wyndwares-core' ); ?> <a href="<?php echo esc_url( wynd_login_url() ); ?>"><?php esc_html_e( 'Sign in', 'wyndwares-core' ); ?></a></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'wynd_signup', 'wynd_signup_shortcode' );

/**
 * Create a maker profile for a user.
 *
 * @param int    $user_id User ID.
 * @param string $shop    Shop name.
 * @param string $craft   Craft slug.
 * @param string $area    Area slug.
 * @param string $pitch   Pitch.
 * @return int Maker post ID.
 */
function wynd_create_maker_profile( $user_id, $shop, $craft, $area, $pitch ) {
	$id = wp_insert_post(
		array(
			'post_type'    => 'wynd_maker',
			'post_status'  => 'pending',
			'post_title'   => $shop,
			'post_content' => $pitch,
			'post_excerpt' => wp_trim_words( $pitch, 22 ),
			'post_author'  => $user_id,
		)
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	if ( $craft && term_exists( $craft, 'wynd_craft' ) ) {
		wp_set_object_terms( $id, $craft, 'wynd_craft' );
	}
	if ( $area && term_exists( $area, 'wynd_area' ) ) {
		wp_set_object_terms( $id, $area, 'wynd_area' );
	}
	update_post_meta( $id, '_wynd_verified', 0 );
	update_post_meta( $id, '_wynd_since', gmdate( 'Y' ) );
	update_post_meta( $id, '_wynd_rating_avg', 0 );
	update_post_meta( $id, '_wynd_rating_count', 0 );
	update_post_meta( $id, '_wynd_payment', __( 'Pay on collection (cash or card), or by bank transfer once your order is accepted.', 'wyndwares-core' ) );
	update_user_meta( $user_id, '_wynd_maker_id', $id );

	$u = get_userdata( $user_id );
	if ( $u ) {
		$u->add_role( 'wynd_maker' );
	}

	wynd_mail(
		wynd_moderation_email(),
		__( 'New maker to review', 'wyndwares-core' ),
		/* translators: %s: shop name */
		sprintf( __( '%s has applied to sell', 'wyndwares-core' ), $shop ),
		$pitch . "\n\n" . __( 'Check they make what they sell and are local, then approve or decline from the moderation queue.', 'wyndwares-core' ),
		wynd_mod_url(),
		__( 'Open moderation queue', 'wyndwares-core' )
	);
	return (int) $id;
}

/**
 * Handle sign-up.
 */
function wynd_handle_signup() {
	$back = wynd_page_url( 'join' );
	if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_wpnonce'] ), 'wynd_signup' ) ) {
		wynd_flash( __( 'Your session expired. Please try again.', 'wyndwares-core' ), 'error' );
		wynd_back( $back );
	}
	if ( ! wynd_opt( 'signups_open' ) ) {
		wynd_back( $back );
	}
	$role  = 'maker' === wynd_post_text( 'role' ) ? 'maker' : 'buyer';
	$name  = wynd_post_text( 'name' );
	$email = sanitize_email( wynd_post_text( 'email' ) );
	$pass  = isset( $_POST['pass'] ) ? (string) wp_unslash( $_POST['pass'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$shop  = wynd_post_text( 'shop' );
	$craft = sanitize_title( wynd_post_text( 'craft' ) );
	$area  = sanitize_title( wynd_post_text( 'area' ) );
	$pitch = wynd_post_textarea( 'pitch' );

	wynd_remember_input( compact( 'role', 'name', 'email', 'shop', 'craft', 'area', 'pitch' ) );

	$errors = array();
	if ( ! wynd_bot_check() ) {
		$errors[] = __( 'That was a little quick — please try again.', 'wyndwares-core' );
	}
	if ( '' === $name ) {
		$errors[] = __( 'Please tell us your name.', 'wyndwares-core' );
	}
	if ( ! is_email( $email ) ) {
		$errors[] = __( 'Please enter a valid email address.', 'wyndwares-core' );
	} elseif ( email_exists( $email ) ) {
		$errors[] = __( 'An account with that email already exists. Try signing in.', 'wyndwares-core' );
	}
	if ( strlen( $pass ) < 8 ) {
		$errors[] = __( 'Please use a password of at least 8 characters.', 'wyndwares-core' );
	}
	if ( empty( $_POST['terms'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$errors[] = __( 'Please agree to the marketplace rules.', 'wyndwares-core' );
	}
	if ( 'maker' === $role ) {
		if ( '' === $shop ) {
			$errors[] = __( 'Please give your shop a name.', 'wyndwares-core' );
		}
		if ( mb_strlen( $pitch ) < 30 ) {
			$errors[] = __( 'Tell us a little more about what you make (a couple of sentences).', 'wyndwares-core' );
		}
		if ( empty( $_POST['pledge'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$errors[] = __( 'Please confirm you make what you sell and are local.', 'wyndwares-core' );
		}
	}
	if ( $errors ) {
		foreach ( $errors as $e ) {
			wynd_flash( $e, 'error' );
		}
		wp_safe_redirect( add_query_arg( 'as', $role, $back ) );
		exit;
	}

	$login = sanitize_user( current( explode( '@', $email ) ), true );
	$login = $login ? $login : 'member';
	$base  = $login;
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
			'first_name'   => current( explode( ' ', $name ) ),
			'role'         => 'wynd_buyer',
		)
	);
	if ( is_wp_error( $user_id ) ) {
		wynd_flash( $user_id->get_error_message(), 'error' );
		wp_safe_redirect( $back );
		exit;
	}

	if ( 'maker' === $role ) {
		wynd_create_maker_profile( $user_id, $shop, $craft, $area, $pitch );
	}

	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, true );
	delete_transient( 'wynd_old_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' ) );

	wynd_mail(
		$email,
		__( 'Welcome', 'wyndwares-core' ),
		/* translators: %s: first name */
		sprintf( __( 'Welcome, %s', 'wyndwares-core' ), current( explode( ' ', $name ) ) ),
		'maker' === $role
			? __( "Thanks for applying to sell. A member of our team checks every new maker by hand — usually within two working days. Meanwhile you can fill in your shop profile and draft your first listings.\n\nYour listings go live as soon as your shop is approved.", 'wyndwares-core' )
			: __( 'You can now request orders, book workshops and message makers directly. Save things you love with the heart button and find them later in your dashboard.', 'wyndwares-core' ),
		wynd_dashboard_url(),
		__( 'Go to your dashboard', 'wyndwares-core' )
	);

	wynd_flash( 'maker' === $role ? __( 'Your maker application is in! Set up your shop profile while we review it.', 'wyndwares-core' ) : __( 'Welcome aboard — your account is ready.', 'wyndwares-core' ) );
	wp_safe_redirect( wynd_dashboard_url( 'maker' === $role ? 'profile' : '' ) );
	exit;
}
add_action( 'admin_post_nopriv_wynd_signup', 'wynd_handle_signup' );
add_action( 'admin_post_wynd_signup', 'wynd_handle_signup' );

/**
 * [wynd_login]
 *
 * @return string
 */
function wynd_login_shortcode() {
	if ( is_user_logged_in() ) {
		return '<div class="wynd-card wynd-auth"><p>' . esc_html__( 'You’re signed in.', 'wyndwares-core' ) . '</p><p><a class="wynd-btn" href="' . esc_url( wynd_dashboard_url() ) . '">' . esc_html__( 'Go to your dashboard', 'wyndwares-core' ) . '</a></p></div>';
	}
	$redirect = isset( $_GET['redirect_to'] ) ? esc_url_raw( wp_unslash( $_GET['redirect_to'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	ob_start();
	echo wynd_flash_render(); // phpcs:ignore WordPress.Security.EscapeOutput
	?>
	<form class="wynd-card wynd-auth wynd-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="wynd_login">
		<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect ); ?>">
		<?php wp_nonce_field( 'wynd_login' ); ?>
		<p class="wynd-field"><label for="wynd-l-email"><?php esc_html_e( 'Email or username', 'wyndwares-core' ); ?></label><input id="wynd-l-email" name="log" type="text" required autocomplete="username" value="<?php echo esc_attr( wynd_old( 'log' ) ); ?>"></p>
		<p class="wynd-field"><label for="wynd-l-pass"><?php esc_html_e( 'Password', 'wyndwares-core' ); ?></label><input id="wynd-l-pass" name="pwd" type="password" required autocomplete="current-password"></p>
		<p class="wynd-check wynd-check--split"><label><input type="checkbox" name="rememberme" value="1" checked> <?php esc_html_e( 'Keep me signed in', 'wyndwares-core' ); ?></label> <a href="<?php echo esc_url( wp_lostpassword_url( wynd_login_url() ) ); ?>"><?php esc_html_e( 'Forgot password?', 'wyndwares-core' ); ?></a></p>
		<p><button class="wynd-btn wynd-btn--wide" type="submit"><?php esc_html_e( 'Sign in', 'wyndwares-core' ); ?></button></p>
		<p class="wynd-auth__alt"><?php esc_html_e( 'New here?', 'wyndwares-core' ); ?> <a href="<?php echo esc_url( wynd_page_url( 'join' ) ); ?>"><?php esc_html_e( 'Create an account', 'wyndwares-core' ); ?></a></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'wynd_login', 'wynd_login_shortcode' );

/**
 * Handle sign-in.
 */
function wynd_handle_login() {
	if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_wpnonce'] ), 'wynd_login' ) ) {
		wynd_flash( __( 'Your session expired. Please try again.', 'wyndwares-core' ), 'error' );
		wynd_back( wynd_login_url() );
	}
	$log = wynd_post_text( 'log' );
	$user = wp_signon(
		array(
			'user_login'    => $log,
			'user_password' => isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : '', // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			'remember'      => ! empty( $_POST['rememberme'] ),
		),
		is_ssl()
	);
	if ( is_wp_error( $user ) ) {
		wynd_remember_input( array( 'log' => $log ) );
		wynd_flash( __( 'That email and password don’t match. Please try again.', 'wyndwares-core' ), 'error' );
		wynd_back( wynd_login_url() );
	}
	$to = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : '';
	$to = $to ? wp_validate_redirect( rawurldecode( $to ), '' ) : '';
	if ( ! $to ) {
		$to = wynd_user_uses_admin( $user->ID ) && user_can( $user, 'wynd_moderate' ) ? wynd_mod_url() : wynd_dashboard_url();
	}
	wp_safe_redirect( $to );
	exit;
}
add_action( 'admin_post_nopriv_wynd_login', 'wynd_handle_login' );
add_action( 'admin_post_wynd_login', 'wynd_handle_login' );

/**
 * Existing buyer applies to sell.
 */
add_action(
	'admin_post_wynd_become_maker',
	function () {
		check_admin_referer( 'wynd_become_maker' );
		$uid = get_current_user_id();
		if ( ! $uid || wynd_maker_id_for_user( $uid ) ) {
			wynd_back( wynd_dashboard_url() );
		}
		$shop  = wynd_post_text( 'shop' );
		$pitch = wynd_post_textarea( 'pitch' );
		if ( '' === $shop || mb_strlen( $pitch ) < 30 || empty( $_POST['pledge'] ) ) {
			wynd_flash( __( 'Please add a shop name, a couple of sentences about what you make, and confirm the maker pledge.', 'wyndwares-core' ), 'error' );
			wynd_back( wynd_dashboard_url( 'sell' ) );
		}
		wynd_create_maker_profile( $uid, $shop, sanitize_title( wynd_post_text( 'craft' ) ), sanitize_title( wynd_post_text( 'area' ) ), $pitch );
		wynd_flash( __( 'Application sent! Finish your shop profile while we review it.', 'wyndwares-core' ) );
		wp_safe_redirect( wynd_dashboard_url( 'profile' ) );
		exit;
	}
);

/**
 * Account settings: name, email, notification preferences.
 */
add_action(
	'admin_post_wynd_account',
	function () {
		check_admin_referer( 'wynd_account' );
		$uid = get_current_user_id();
		if ( ! $uid ) {
			wynd_back();
		}
		$name  = wynd_post_text( 'name' );
		$email = sanitize_email( wynd_post_text( 'email' ) );
		$data  = array( 'ID' => $uid );
		if ( $name ) {
			$data['display_name'] = $name;
		}
		if ( is_email( $email ) ) {
			$owner = email_exists( $email );
			if ( $owner && (int) $owner !== $uid ) {
				wynd_flash( __( 'That email is already used by another account.', 'wyndwares-core' ), 'error' );
				wynd_back( wynd_dashboard_url( 'account' ) );
			}
			$data['user_email'] = $email;
		}
		wp_update_user( $data );
		update_user_meta( $uid, '_wynd_mute_messages', empty( $_POST['notify_messages'] ) ? '1' : '0' ); // phpcs:ignore WordPress.Security.NonceVerification
		update_user_meta( $uid, '_wynd_mute_orders', empty( $_POST['notify_orders'] ) ? '1' : '0' ); // phpcs:ignore WordPress.Security.NonceVerification
		wynd_flash( __( 'Account updated.', 'wyndwares-core' ) );
		wynd_back( wynd_dashboard_url( 'account' ) );
	}
);
