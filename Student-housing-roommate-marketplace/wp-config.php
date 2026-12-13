<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wp_bunkfern' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          ')?CQmH3N<O-T>Ftl]x ^3_yq;=f5?H%Lt%@+S*t h]Bu6S?sW!ha{oq:ufdm)A3s' );
define( 'SECURE_AUTH_KEY',   '7/gjGK~?O@sEhc0?fd 9Hzl^bGgx*8Lw:Yo7(Y]9k8$oTkHEad^>G|BHT]]g!cn+' );
define( 'LOGGED_IN_KEY',     'O:N<Jz:n$pK<8mxxB[Y?8uW(ChSucNng;_)r#K2U?>*O4W;h{7FA&~Q6CWGIR?F:' );
define( 'NONCE_KEY',         '|:2H{`p<^c$nfWy6t^5D$KoqdkSVXJ*^t#p}<4tY;B%,%K#BPQ&&5A0G`_Jo;spP' );
define( 'AUTH_SALT',         '@=Yu?:vG!1jp9 v`>i#xMJ,eNPUL< (y=DFpyMDwqO5NF/k<r4FSg:2(qn)4;:lR' );
define( 'SECURE_AUTH_SALT',  'L%6(<M^:*3VM]R#8DvgAq3Ny lxS]>!WbOl5AJAw:$JPe>nrvX^8ZsYUfI4-<xIW' );
define( 'LOGGED_IN_SALT',    'n:QEqBIgB-dj@ZlsyQp K9k/-[:1{D!Wbz06@Z@Ivw:=xV$>-NO50qP 5rxm@Hik' );
define( 'NONCE_SALT',        'HKhF_S<6U+1sM[p~UpvFa^z<]o9KA$v4K_/VJ86Oh_#F@jO(emQt6q@aer|xU,1a' );
define( 'WP_CACHE_KEY_SALT', 'Lb08uqpV;6~H~4 l([?)iH5N%w,,1>_Fan8C5 h~D1>fCU*v<n%j9l{bmjJp(6 +' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';

/* Add any custom values between this line and the "stop editing" line. */

define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );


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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
