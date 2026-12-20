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
define( 'DB_NAME', 'wp_routefinch' );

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
define( 'AUTH_KEY',         '104478db4ac5186de59276a0270379e0d9e28544b112aa16bb96e24061205358' );
define( 'SECURE_AUTH_KEY',  '030e14387cfee2548a7f881ef765ec3db19d074ada96d833325f1e1027cdc582' );
define( 'LOGGED_IN_KEY',    'ba0fd89653569fb9a17070e187341f1a0449a5d45282e63587c8f71946663a9a' );
define( 'NONCE_KEY',        '9a01fbe2e0e566f007e6ebbe5e243778ec90d47108d28fe9ffb04098332da540' );
define( 'AUTH_SALT',        '88d1857a501bc4efffb2fef6ebb59e16db51dfc0e68c82aa7183062fc9e71b5f' );
define( 'SECURE_AUTH_SALT', '4b0ebe5718e860accc5ee4afa69dcc16aee6645a1beba1eb79986f84438215b2' );
define( 'LOGGED_IN_SALT',   '90960c7d84a1314e6b256f969b8e2fa601aec59b6a820c690762116570fe81de' );
define( 'NONCE_SALT',       '2dc57cdcf9bf4d62d7d3b719722877c2dae6a3e22487d4ed5de846b838fe03f7' );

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



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
