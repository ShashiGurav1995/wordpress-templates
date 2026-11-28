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
define( 'DB_NAME', 'wp_benchwren_hobby_kits' );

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
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'q~4nk|?ZZUb<1K4t#t]mY)YihNY+HAw=mRgw7gRj+<;+Ax}Zak>v3gEki:aFzdV[' );
define( 'SECURE_AUTH_KEY',  'M/,f4,IR@1[5W!/L:~R_*E]:ZWx~ca(N|kr({Dx/s7mV@9%Y|na1.>Ue3IPBJP>j' );
define( 'LOGGED_IN_KEY',    'cHD)XdqH+i5>G?dFSM/D;qDxCuGEQ35aguMv@<?xNXLD$el,3vWSZ9dHss=(IxR+' );
define( 'NONCE_KEY',        'WKKD+0Kc<|@Ld6u@)4_C+&-rc@[YzobV%85ZOB5CxXxg[/&OLR6KU>Km6>x1d]de' );
define( 'AUTH_SALT',        'mwc$vRWifvRrk%IK%!JDX6RQk:)P!iT~+Pz9Nx4qE.O1v{pvxASS3H-f9[[yPcy:' );
define( 'SECURE_AUTH_SALT', '5:rmoX@zZ?fOLnhU[5yuq3:T#cp&b@R9PUSfXK1XCpu#fU6TYM45wpU4O,o6L;!v' );
define( 'LOGGED_IN_SALT',   'Z<pCesiuX=*AS9fi,|lJe.aC,=zkGglg6>2Sd>)U4%z^@l?90W/l|)?}#bp&4mCz' );
define( 'NONCE_SALT',       'Xu8G1h;A{8a:iX~b]>]ge=u9S^JbQEibzH(uQKL),6m|R;k6MrU2<gFFb?&_4p2V' );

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
$table_prefix = 'wp_';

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
