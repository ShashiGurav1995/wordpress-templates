<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wp_sopwren' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '1{QTAe1zA0^l}BVQ0@akMVHFuBO}15x]^IlWpa9JB!F&*UWr8|8xC-w#p-,n9Ceq' );
define( 'SECURE_AUTH_KEY',  'j]h()Hk|?3fyP;,mn1CT||L6M>^Z+N}&g%<<@b,qVbMD}:j*(T8%d@IJ7fEt?R::' );
define( 'LOGGED_IN_KEY',    '.D=5Gg_^S%o+mWO7~>nN[:sVlfSnyge(pwRxyS}qZqb%Jm1OLBjhlxd0+eX9?C(^' );
define( 'NONCE_KEY',        '(QwCyiO_5p2HTM_8]Ej}O_WXSoBwKzx@?3WBfJNM*K)f)VXSZ_Q7Whi?~T*q3po8' );
define( 'AUTH_SALT',        'N3b1!J?ym3)<~!By%hfruw!D}f&U~YX~FT!ny)#gTEY|-8Z}5R<nNt>hP.T_RcG)' );
define( 'SECURE_AUTH_SALT', 'Ay3d!Ne)Qt^RHs24VBLJ1-Z}Z.U!G]RlL<Rb375ny6KrWprKzVU;~|Y8dfjCV9PG' );
define( 'LOGGED_IN_SALT',   'cuUMG_CV4qTO;S=&H&jW&~.V+|NeCWW-nYo%Ex%v<d%g@Wba8_)H2FA]!2[T<lRA' );
define( 'NONCE_SALT',       '8hykasSVkskhsZZ.g%<%Mft)Bhgsl&<T]nymZ-TfEQ;jzHh;Y1gXHZn!C17f=c,Q' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'sw_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
