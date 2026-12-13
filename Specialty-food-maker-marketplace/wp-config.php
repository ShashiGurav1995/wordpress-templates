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
define( 'DB_NAME', 'batchfolk_market' );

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
define( 'AUTH_KEY',          'fd@9Ga|,w8=,fgC.fph(tbsFR(;B2*+}Uun;3nnZbDC6ia(][_2@WoS:pg ,-DCl' );
define( 'SECURE_AUTH_KEY',   'C&K)w55Atawd2p&h z4&W9(wCri^`HA(&zh.%1M7pEfFm^H=Rc?=rviS&M/}OOlh' );
define( 'LOGGED_IN_KEY',     '&Yg8N G`t2jMww9~9&VK D1yJMG)FeZTcg2:gs=3kg{wpz-Pm{Nw$]lX04I;W+o&' );
define( 'NONCE_KEY',         'oIL{hKn;zX8<}K0.u>[I{z_zSD;*%CE:Q*{iPk1Ukc+jhdEL)9z.Zkbv5( }Nzgd' );
define( 'AUTH_SALT',         'WF[6052Q522[i|UY.lyn=KS]Yu14h^f 7!7+rMclcoE(.e.m+{~o6cOZe=8|XbRR' );
define( 'SECURE_AUTH_SALT',  'd>vHj{h{kyt(`_XH2p&_WVcP(6ym)2Hr~Jq5>.l?WYtTQ#/K3n{ST+-i[*<LOth1' );
define( 'LOGGED_IN_SALT',    'tkuXi(fr/o&uT<LJyn&z8N+|#;dZ)`g(l:Uev8!hO=VgBx}HHY|&A!@SA>e!<HI0' );
define( 'NONCE_SALT',        '_o9:1L|%N`m~,8(Mei1TjDZBydQ+uzsC!@gi.3WG$8LIx4$t~O-k^h?Fk)}x4aGx' );
define( 'WP_CACHE_KEY_SALT', 'T4F:SXwyKJCxu|_v`i7q9Vsh#(bx2N6n9ehsP0m!dNqbus|Ry-:*5u2p5wp`D,f:' );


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
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
