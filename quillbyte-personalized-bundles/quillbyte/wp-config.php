<?php
/**
 * The base configuration for WordPress
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wp_quillbyte_personalized_bundles' );

/** Database username */
define( 'DB_USER', 'shashi' );

/** Database password */
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'FE3/yux6)~.|IR7](Du:_t9JC[Bxa:~p#9>2AJ8;7<*Q&]>)DJBY_N^*s-GTQ/8f' );
define( 'SECURE_AUTH_KEY',  '[3C!Q:#nKimPW&__UA::EXv7,)}Pv7AHm:_SjKd:Be&%;K@F^|0m:o.Y,zl@L}%u' );
define( 'LOGGED_IN_KEY',    'Ilc_w=KqtEjpp090Y1:K.F/-4|_{jle^5+1;1JAa%nYtx.QJP5?<wq*wHRd}t5ai' );
define( 'NONCE_KEY',        'OF<,YGOY0i.LZgRmpj+~vJYR#K=/9<[/C:?Z;yUih(JyP8Zz%7_wK>8|(051-/6T' );
define( 'AUTH_SALT',        'DUc3=.^N_eR-c#Q~b-}E|*OL[D>pmUzlJclr~@<W1FP#euy}u>pebY/Pqruat--0' );
define( 'SECURE_AUTH_SALT', '#CcOpG4o<wD6hY_QQ.5-3plCDvwC?{5UT3o_e*x<;O6%kg;3W27WZ>|M,fq9?F%:' );
define( 'LOGGED_IN_SALT',   ')(:%g}Z{G?W!2yZ~(/Qn:q*Gqfa:Z5h-:trAH.*OxyuYXIk@+EUU<u@lU@(>bKD)' );
define( 'NONCE_SALT',       'Z2CkW:pgD,Qi&%>U!5/}>Ums:=MHq4;;&rO:6S/q_{sqpkQ0J-E,S_Xj7(0ascsw' );

/**#@-*/

/**
 * WordPress database table prefix.
 */
$table_prefix = 'wp_';

/**
 * Debugging (local development).
 */
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );      // wp-content/debug.log
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
define( 'FS_METHOD', 'direct' );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
