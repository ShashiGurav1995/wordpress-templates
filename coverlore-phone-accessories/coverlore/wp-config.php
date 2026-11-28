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
define( 'DB_NAME', 'wp_coverlore_phone_accessories' );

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
define( 'AUTH_KEY',         '0|7qET#52j!SJ8I_413f?JC/nwfJ~7snLHU]4Kj{$oy2.j/P%fJzV?1GIqDPV.,#' );
define( 'SECURE_AUTH_KEY',  '~]#%rfjHbDW_7)849Iiw7-R}AiFclDU(J;}c=[I^vH@kFE1kvL0RLYtW%;QWj}.S' );
define( 'LOGGED_IN_KEY',    'Y:3_urZjB&6/4>Gt~,e!$gKN=e^*i~CLTdz#*8-DBAufEfJg~zrtRQ7dAB_SU}Rl' );
define( 'NONCE_KEY',        'X6MtDHBg5?,{%ses~uGa.DDsV]g>/[GGF#zW?ka-5WyLPQ]XX7scPtww.pd{i5vF' );
define( 'AUTH_SALT',        '{<B)S0fG1cvS#uF&~S|qhqCO6DZ$$EP9/kUjV}/Zmz{7#_-D*;4AG!0XfhG}z2)b' );
define( 'SECURE_AUTH_SALT', '1L$3|[])[,@tfG8:H1)rY~#f?ShH>,:RN%~!%HVVNa<2&isJTl7s[ziRRt^tHoQF' );
define( 'LOGGED_IN_SALT',   'WT/MHJzgRjJT$ulDBA|=]d~@?Y?Fz2Yu)m.$s+,7gI:K(t-Urx#|/PdI%A%R:sE(' );
define( 'NONCE_SALT',       'c]}o~KA,aiPIvB|aq8m*:%C-xK;!rg%x1;Ad]jArpfC1Y[3;&RyfFl:es8r?0OQ+' );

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
