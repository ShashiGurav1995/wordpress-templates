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
define( 'DB_NAME', 'wp_nodquill' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define('AUTH_KEY',         '%Y8|sq|X+Xvt-@G ^y,_Zc<ElG|S=6+Hd/l<;)KFB=Wh+ZWKGJ4>eIZMnGy+s3}}');
define('SECURE_AUTH_KEY',  '[=<:%|-8m!l+xC=NwH<5;5BK>JD+p4KD1zEjF$+|~m6>A}T+-N-h.**v2p%-uzxv');
define('LOGGED_IN_KEY',    '(!Z0glIH=9v-ETDs03MlZ.kTRVX(ME+qlSU,vjdW4$(J7m^!@2m:Zrl5&(~>3-^[');
define('NONCE_KEY',        's*EZ,dEZ,K.-7^eZ,S|VBlc&kFqCsk-6u+#I+z;=,sUQqh9d&6sEJ-lJ%6niM|Y:');
define('AUTH_SALT',        'Y9#FR+1F-_6RW$|xf+IyZS*oz:ju{cdO!F|4n5,V1.kqD}OB-! e2IsE3S0,Oub0');
define('SECURE_AUTH_SALT', 'To;]?~JPu;6ml_& zR%icA]W4Sdzk_95{`3jh70*<l9F~|usLOB-<x&qx.vM,#1E');
define('LOGGED_IN_SALT',   ':N>k1Fh0@9m]G+#`1q|}HAp}nU++E-!ok&HC~nII,6NDfAm424$OL$lS-k[/exAl');
define('NONCE_SALT',       'L)m5*HE7q[1WRHYhB+jG8k,HM!}RsZ{`.Qk?G,vy0-Oy.-XH7(KFA<4Va5D?vE-g');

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
$table_prefix = 'nq_';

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
