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
define( 'DB_NAME', 'wp_lullhaven_baby_safe_home' );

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
define( 'AUTH_KEY',         '{]Y;05m2PQA1.m<i!z(;0YO;YLiF!Jjlt&+tK~QsxiAx4nyOnN0!)X%~sboyke^a' );
define( 'SECURE_AUTH_KEY',  'magZY#Z=q_o{(c-<Md>dsDwaR:Q87+vh0hlLg)b,Zc~1AlhZ?>s+|Q[68M?^64&0' );
define( 'LOGGED_IN_KEY',    '[UMv:CWmte9>0g{Yxx8HU=,D?Q=J!hJqP8*b9@8ssQN7X*}1@LLqDA[y{h9OSovL' );
define( 'NONCE_KEY',        'JV&zz~DFHf.DWN_6yr*elJX5hI}-]vnsCxDFErcZ%=rZ=N)B/j4fw<VX]=#lkIRB' );
define( 'AUTH_SALT',        '=_{RV}iX?I&#qIB:5h&nnUg_:CrmoRb!y%M.lPh:jq{:uuCJ8e4|2o5Iy_h/:>wv' );
define( 'SECURE_AUTH_SALT', 'Tj5CepKH.}-A{Kg2Nf>yyb-yZe;.^}]EECkY/GUp3X4D&~Tf(VH+.Um([rW=Uj[+' );
define( 'LOGGED_IN_SALT',   'WL38f#!&v<bDEk>9>!#%pw=|p!IbgDlaqIC?_!^bfG@~m8!k*R4UTn(h8OCqy6^0' );
define( 'NONCE_SALT',       '=ilWLz4NbJgeVB[Cr&&fg~^1@qzeM|82Del4!y_anWlx4F>SOC-aqT{)PZEF^#}z' );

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
