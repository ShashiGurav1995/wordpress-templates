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
define( 'DB_NAME', 'wp_hemkind_adaptive_clothing_animated' );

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
define( 'AUTH_KEY',         'xNBcL{p"pvj!_ZM-W]ZGOBkosj~&|eVasM}c(nY#I},X5NZ7(EKzI!-c)E7sH%C4' );
define( 'SECURE_AUTH_KEY',  'gR2EUel_`wi8Lx.bB/~`f7z31%OnB=zi}hL2mmm>4+9qILG_8cn])l@DA23:bNG;' );
define( 'LOGGED_IN_KEY',    'l1o|t(Jm`mecjs8EEI4^2RgeAy<]W(>rc{MW{M#r@p)p9p70r[H2unR}r~tHcD>s' );
define( 'NONCE_KEY',        '#)a_],I^t?1qH9@~,Oc9l_D3&9UWHp|7uHx1V[G/A!(OE,2MB2n7-pD8rcDhv^?m' );
define( 'AUTH_SALT',        'atC3OsHN_o-~=$-oW#Zsa83Ik$Iz5iM9Q`~v+k$?i(b!.RE"2!S@zA9Gp~V|~a9B' );
define( 'SECURE_AUTH_SALT', '4X[fKR>SA*!Qp).|;*d97I;,kfj]&rmz=!?ucb*DqtbfXKRK~:D@xF(Hk-[#GKc9' );
define( 'LOGGED_IN_SALT',   '*3.[JiK.tTf"e>C:Jq^<DO9rr.CgizU`-Ukp,SU#.a,s/xRiH^:{_`>sr#=7rNSL' );
define( 'NONCE_SALT',       '(^z9KSz6R)cMqQ.#]61yTb-~hqpA(,M]drEp+KgfW];/##>4_m-tbS=`=z-D@.Cl' );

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
