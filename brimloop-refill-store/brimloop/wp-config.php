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
define( 'DB_NAME', 'wp_brimloop_refill_store' );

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
define( 'AUTH_KEY',         'x-6u!-NWJx|c7oTzVG.aWh%[#w*2<tu6j@r>q97mWE$|i[m_4|iCnd?~Yn;wCP>M' );
define( 'SECURE_AUTH_KEY',  'HwxxqAV.he3Okk3b#e@@Q)zahL7T9OTEXE<DoI]|R:QOkFhW~wTQs5:uZ]z*.HE/' );
define( 'LOGGED_IN_KEY',    'C/44zW~W7B(9pc.z|h5%#rx7NF!qQ;~::pErFUX*yF8DWKi_9o-Wbz^*qK<x<Nt6' );
define( 'NONCE_KEY',        '>5UAjiU^+(33/8Br?H8ZP?Ocw(EG-9)[D%V6-C<W~~ViOL=Wr2JNXH=9gDu}5(Hv' );
define( 'AUTH_SALT',        'IL@yh@Cy+F17/oRCpF%(!ptK-D0|~Prxi05ED(=zYFC+Pu0N9_^c-QEfxK)>CqwV' );
define( 'SECURE_AUTH_SALT', '{@bmoAz?O@G*jQh.fnT/+Ex+,Bw>..IjJedrp,{wYdvGe1n8U&zl9_v23FoLftL$' );
define( 'LOGGED_IN_SALT',   'JA^n$zBi@1_^8_J%5)~It4=4-XlY;gekEH-B:9.u1#ie?g~W:&%%B;$FK*zTwuA<' );
define( 'NONCE_SALT',       'd~Y|SpV/Wn322n]p-#}@>(mvrx/M,D(/%+fF,jAFgfs0!.Lw/6GI&>e:<74{*d%s' );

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
