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
define( 'DB_NAME', 'wp_replyfern' );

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
define('AUTH_KEY',         '_cPsHoDt=,sSR_S4QL^(_*:WX?K,dyN?YDLJvH|zr?A^j6?IlVt41IJ]x!z@S/?A');
define('SECURE_AUTH_KEY',  '&4T%%jBowq;hn}K%Cg]bxAUKf1wZYtfY=aFR4`+z(=E`Uw}N|ud2xazxy+Tl*r|5');
define('LOGGED_IN_KEY',    'm5/!oA{2,|#h9pd3Bsm==-Yhc(3/rH|37-BBbV+]$P&Vj#4uE8QN+x?R$|v018XD');
define('NONCE_KEY',        '8gwp2rxfUqt4}|JC7Z5CT[=)+0O:}zNQx^(V._JVj<E]:5y|]dTGd!(gx~gduqyt');
define('AUTH_SALT',        'Mth|(n{A5cGs-QdW6)|@3im^@WA{P(@vMlDSrmN-9RF~$&~I~u,m%Pn##d,b$');
define('SECURE_AUTH_SALT', 'o}-j;cU0z|QE=,A8eG|S~P+@vGxiSO,!<4n`#1>F,c0!|_h 73Uku.3.v7Dc,kV+');
define('LOGGED_IN_SALT',   '~Jx-Qa{:b[pf]T1HS-<Y=Yoi5mh[$-&{$kf-8+k)|p-(URDe5OoH1vM}:O(@,0t]');
define('NONCE_SALT',       'o)U;:o%O981 G<jlBkWl}dmbyMNTE> iq-c|>o0S%Q@1X(w<j??H+~wI,(_@ @f?');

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
$table_prefix = 'rf_';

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
