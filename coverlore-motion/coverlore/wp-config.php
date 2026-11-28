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
define( 'DB_NAME', 'wp_coverlore_motion' );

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
define( 'AUTH_KEY',         'zprU}E3-_g5Se$hAI?jmx8PrI(14oQ{dDD^We;-RH%$z7%^!A9tP~A%fFkzr$iYp' );
define( 'SECURE_AUTH_KEY',  'Lb<n[fUNm/O1_lOz20Iw0zT>k:]NqQhi]]G@9XF:]C~j^:yL}h[Uedk{-1EfPdpS' );
define( 'LOGGED_IN_KEY',    'bn>Ir:=.!C5[h}97+UloiXhX0(Ugn,7{i*F-zIg>ie:nxsHXLv:D0apuJ*{Zfz%g' );
define( 'NONCE_KEY',        '.5tIGOM.npjo-5*;R:zMCy3$I6l&M!eY1K>20#pJ)(lKyM=7a*hhg/[/hR]2rb>I' );
define( 'AUTH_SALT',        's8#]y{0/xq#5eao[W(g:@?D>tSVJF9RQC([s9272P3ol7DxVEm2r!2c}9)P4j!xm' );
define( 'SECURE_AUTH_SALT', 'lwgSmY@!,%,([U6F]b#52T|j$KfvbT(5FUVWMu8#V)aTQQbr(ERO1@4-c[!M&h5+' );
define( 'LOGGED_IN_SALT',   'k:;-sHOUZy>;e/VL%FigMV+^-j|Vh!hfnEJK3sBs0br~+|9dS]3V[(5q:^7b@&$W' );
define( 'NONCE_SALT',       'A0T.L*b7%aT>j<m#x=*.zu]ylH5qb:/^WYN22Jk[@!#RU4N&r.54h)30O9UhnAVM' );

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
