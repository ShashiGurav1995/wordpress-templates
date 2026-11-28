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
define( 'DB_NAME', 'wp_fableboard_game_shop' );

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
define( 'AUTH_KEY',         'B^jf0jO&N/^U%sLcpSIu0_j-xZGyRwU;TEFZQ7BqV8U#.LlCM2::RU;x~6O[8Tf;' );
define( 'SECURE_AUTH_KEY',  'c~b?i!AnGr#O{BOC4^.t_}]M-J*a0:2-_QKfHu[*:CY?{2H|1H=f_<b*mLse9[P[' );
define( 'LOGGED_IN_KEY',    'r@&R#EJ]:u0o|~zg2,&|:I%jR}fm=(wB~Mi)SPzpK=oN9g&&O)}WfsO%rUlXuF9#' );
define( 'NONCE_KEY',        'PamlA)W/t.<-;<kJmo8Ou7m~S_o&EHB-EE0*&#(NcsG4l2*PukSNvgqJBtTMNmw6' );
define( 'AUTH_SALT',        'Bk23~4NB0RqX)LPU^Sgxwg=:B^yE=k!8evIcZAV;n,KRY(5MN,PpLD~N<LCTxE(*' );
define( 'SECURE_AUTH_SALT', 'Npx~yoW&,.|7hES]}=P#7-:MxV{D)KBB9e2{Aw!i-*ouw0S*7nOj,4H/!mYzc9rf' );
define( 'LOGGED_IN_SALT',   'We;1sG<}>N(+z{6w<:JWWt+8>r)-A5),E~=+uvIS~yWh);M=M/T)27&?V{.BY!Fo' );
define( 'NONCE_SALT',       'vXc^<?.t+nmfmGwzaQg4@#R!upU/>FM#%OCj;O]O;z&:t@j|#3e1Etd5YwB#=wOe' );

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
