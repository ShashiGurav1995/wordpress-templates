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
define( 'DB_NAME', 'wp_supperlark' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';

/* Add any custom values between this line and the "stop editing" line. */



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
	define( 'WP_DEBUG', true ); define( 'WP_DEBUG_LOG', 'C:/Users/shash/AppData/Local/Temp/claude/s/424422679983/scratchpad/debug.log' ); define( 'WP_DEBUG_DISPLAY', false );
}

define( 'AUTH_KEY', '2E@&4|1b08RtYwNo,bjgaBm7$6Z7,.m@f{6>>`/I0~$Ika7h#@IvKzN*oRoI5K:w' );
define( 'SECURE_AUTH_KEY', 'h}Gy0m*4:XmO*yz*4x;ABNLV%;P~*GGE%s`p16oNpZ8zehd6>WD!,7vnf7aop!ae' );
define( 'LOGGED_IN_KEY', 'ATK`?_lo*pR[IX=2Se6E9._[u|#}nBW:{5!T#!EB@cyF?|]]?,<E6]l1L|7SuEr{' );
define( 'NONCE_KEY', 'k><mx$x/@vso}H^i_ur]ap:wOI5CuC5nkNec=sU}#*?I@#C9&opMAt<BDc|$b++4' );
define( 'AUTH_SALT', 'zjwUAV4Bo?qm2;/U)<a(92>to>t`]Y2/ES@Y^*LsvEn^;`CWj1nZ=`;IO?}zfx;H' );
define( 'SECURE_AUTH_SALT', 'o!Gi8V1M_V,Nw`<N<Vu^_)PxX*ZSkV.$>)%^CtBSa0*s[=ZJ)0}K6x-Jl&P9{K95' );
define( 'LOGGED_IN_SALT', 'v!^#FXxO~0f~f6$jlz<)&Ni2)|/w03T~DZg<YBY/7o%!Vx>(%?KPWz]1pEWTly4Y' );
define( 'NONCE_SALT', ')%q!AaTzJ*9}&wsl/^ee)m>N23K+)Pl]:%eo:~Srfl)^*)x#O6rtfDvU4);VuN?g' );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
