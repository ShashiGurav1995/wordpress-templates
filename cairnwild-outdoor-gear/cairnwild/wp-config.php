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
define( 'DB_NAME', 'wp_cairnwild_outdoor_gear' );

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
define( 'AUTH_KEY',         'M=wyYX(Rt|.}.&20A|1|{h68/O2ALMV^%Su6ITVzzjy11ON?<Yy&x.ie4Sn&8f7S' );
define( 'SECURE_AUTH_KEY',  '9:$8yW-C*{a4l?CfO3+:L/&/)*>+mZ+FvK9[KY8;Dl4+alA7[LZLj1#$FQwwM@Yk' );
define( 'LOGGED_IN_KEY',    '2HRnm9/LU2Rv+&Seiv;>N[%Ti0(DVqP^jmaK,;cg2UX70UA,VK0qsd,m}&Q@{M@=' );
define( 'NONCE_KEY',        'FOb<+/ayL^)k=19k?o$teuRFAWJyB<f^%S4jNGm].w0ES1EStX7SYo<^bhMdVbRi' );
define( 'AUTH_SALT',        'odZpR]+Vdj|B;zYjLf>FTQ(Hcr<~-zv~zwVk*b,d0<@7B/Wkdu37:4#ew-#I<N~(' );
define( 'SECURE_AUTH_SALT', 'tpEU?9F6>gH@a0w1#(*O:#m#RK!hfVOVUS:*oZ6uU<T__fqMv7}>fDFi(P)~Vnyp' );
define( 'LOGGED_IN_SALT',   'TmV-.+N%gBk/U5^AexMLP>q#6.r#VUE.$kXy=HX-#FrqT)TsKWi/y9pE4c()8,gK' );
define( 'NONCE_SALT',       'TeWnY[x/O:X+j#+F~.x%-*k2Id:L(KpE.X-eMB|Yw+/2l*uGrE{LBBwhtQ1&/H3e' );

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
