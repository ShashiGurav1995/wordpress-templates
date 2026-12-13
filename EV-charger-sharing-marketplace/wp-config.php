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
define( 'DB_NAME', 'wp_plugkin' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',         'F5VAqOW+yxj2_s%6hrevd[Hkv;xl-+kDDocK3De-JSOW]5c0z}Z4>>qd}*NIr(eP' );
define( 'SECURE_AUTH_KEY',  'y)wwNvnW!+m_+#6f3(F97kDu*z*Kx1CA)pJQnLY?4<Q,c94usLeM*>Tq>ecb|<ZC' );
define( 'LOGGED_IN_KEY',    '[DF)1D@__]^ZKzzq*y)XyY&Q(kT8_Wx!6ONcO}17}P!7,H?0708+o/!M9gN&Z#uI' );
define( 'NONCE_KEY',        '7ti:0)zg}fZ13O6+p_|]|6o<h4zZGp6MJO_t.8oAVD9P*6]ciLZ:HYnw~,1?_?#!' );
define( 'AUTH_SALT',        'U!Ge-iMjxvz&MAvQF41D}-?rCRr7=l%acz/6@XRr4V87{xr:ls}69+n%TdD9Cfne' );
define( 'SECURE_AUTH_SALT', 'N&-^}]ijq;-sE&[3{uFi]o?,RZfj7+J![QR;,7/}Z]/y7SXu^6^y8yItI@?BwrH1' );
define( 'LOGGED_IN_SALT',   '~t0CH^6BFw.f8~VJbj]yoe7Ys}WfP#i.nW6>X;3-R2S+jq%[&G[|Sul>r^<#So?J' );
define( 'NONCE_SALT',       'rnvR>7g,c&O^aB#O1&.ZBFC/rA2AzZ6&&]t}aMEF{=3lI#<I)G:v.[tnyB%/a5r&' );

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
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */
define( 'WP_ENVIRONMENT_TYPE', 'local' );



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
