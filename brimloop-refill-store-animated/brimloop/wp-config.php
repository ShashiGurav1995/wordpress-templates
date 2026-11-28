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
define( 'DB_NAME', 'wp_brimloop_refill_store_animated' );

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
define( 'AUTH_KEY',         'pd=cI|F=w(Fo}<(iKjh/n{]n(afVK}mc2r!5@=4<)G50}+<y{6:_|dfQ]5wd4,~(' );
define( 'SECURE_AUTH_KEY',  '1n{2v^>jty&^pbdVVi/w$<+0qWBeErkgxS%6q~BA29~7dW0(+{f[#PgQNBxS_^QB' );
define( 'LOGGED_IN_KEY',    'yz_$khGf8M!nEgW[hp%}C?P?5[1D3MnvM,nS/CM?4Wz1mK-$#|I%zR&-b7nKXwl7' );
define( 'NONCE_KEY',        'zrEGE6W,dx;TI:[B]?a?3P(N-yO,QmH@VFQT[dr)CO~M$t]YU<N0,0J0FVq;scNx' );
define( 'AUTH_SALT',        '6D?&1Rjf$d((V1ZUVO7<9/Hm}g6_9[@zY$|.7OA_=xu^~us,Kp4w<mTl|4Sd<E8o' );
define( 'SECURE_AUTH_SALT', 'd>H]de]8RC,D5)_*S%tG8Ng<_.G@O69Ce=GnY?}WclHP.{s]%mgeJAbhNS&]Yxj9' );
define( 'LOGGED_IN_SALT',   'P2XuXDWVPZhmIy^rm9,x^y4Hj+n)?h3D|dR]~8!i]37v{w5f]@Fo0uw,w@pr&Q6G' );
define( 'NONCE_SALT',       'uB?dp:ND}iJ3h-nA_/1^LL#Zt/s0>@O~nW(0RL/}Zbk04road~6=Kvb8n#IpQG$<' );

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
