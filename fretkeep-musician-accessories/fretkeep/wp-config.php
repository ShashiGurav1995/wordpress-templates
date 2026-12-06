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
define( 'DB_NAME', 'wp_fretkeep_musician_accessories' );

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
define( 'AUTH_KEY',          '={&ZY@N}Vcu8lz?o?RKE/Dl4>&]!<=PFp-Qk>!7G@u3o4NW0p?&&U.zde8u34IRW' );
define( 'SECURE_AUTH_KEY',   'wTX/r#F=Byz0jK+e!Rx>_cJf%Dc?dbOV{Xx+VM=i&&{Q9;?S+BlVt^Ha_Eycs4Fb' );
define( 'LOGGED_IN_KEY',     'ed+logRM3#rvSO)6h3JQHjCnz}Q}6s<q;#zka@(1iYAYy.y*zoQ0S8^li]]WR8[-' );
define( 'NONCE_KEY',         ';VY#?jGsg*0um}PtLpUTPM2c/%o7_~OvnWfWL92P+!v}hgWM;zm9ssEVq0I-_k#t' );
define( 'AUTH_SALT',         'c2K(MZ)Gm<hldOPsWu,;P<C|Hg|~qtorux.#xaQ3)!{<=Oz(=U&ku_eP[Q7KeeFo' );
define( 'SECURE_AUTH_SALT',  '5&8ngP2Fegr-_0I+Rt-}h+q&AIj^uCnm=^&|/~N&HZk7-_r|N,uxaU82{/If#>>]' );
define( 'LOGGED_IN_SALT',    'f^1N|}9fr,E/-x^:j5vdXu}3%)a6<B5dQJThm)l5(aj1luZh&kLD)ShC2Nu+tMiV' );
define( 'NONCE_SALT',        'gLx-6E8nrvs^L>Jn-7!LAOAI(&.*6WIHgrz7x|wL4q!_|agn,XPk4S#VxFk[v;4X' );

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
