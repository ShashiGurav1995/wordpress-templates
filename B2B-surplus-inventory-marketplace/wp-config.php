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
define( 'DB_NAME', 'lotfold_marketplace' );

/** Database username */
define( 'DB_USER', 'lf_local_wp' );

/** Database password */
define( 'DB_PASSWORD', 'e77e44106ca57ad4ded37827c217b48b0276c657d56f9671' );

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
define( 'AUTH_KEY',         'cbac0966e75ef79103421d60643fd3f7583e5b2641f63c7c1360f36df7ee2e4b3d3bfac650f24a7b785b6b7baed74638' );
define( 'SECURE_AUTH_KEY',  'ac8e08697e6ba6ea6ee7253fed9ccebd50979f9b9cb2ebcb948780692439b8538e8626622e5bb6a475128f07db2480ca' );
define( 'LOGGED_IN_KEY',    'b14144c8c13802c989702f82b820c24fc2ab52b23e94bfe5c690e29920b3a0253ee2a67a17172718d9170b3ee064f2b1' );
define( 'NONCE_KEY',        '478318d6605c46d97f04b2890ec0589181bf7e36c70bc9775541be555130a2b0c039b0b37a6ef1dcbdf406ac44f7b0cf' );
define( 'AUTH_SALT',        '60bea03d37402d7d73198a120eda21c522f0177aeac3fac1cbc7b6b61b96647543c2d5ca223d477423cc5ccc85016099' );
define( 'SECURE_AUTH_SALT', '8a86321672a603e0c555b45e2d4c8bf9b4ae9d0a4a84df81d620e046f3518e32375c900e28dd4ace67142eec1a0c1049' );
define( 'LOGGED_IN_SALT',   '5ad132db586b59eaffc93632d847e13bbb99c9432684d46a314ed18e97b56c90ffc30d51c52b3fe91f176f8dc65b7b7e' );
define( 'NONCE_SALT',       '8dfefe01a3e6172db6e767c2ecab16b12bc3a01d98a02240bd410568ea68d6748e8862a646eabfc8962094160a092580' );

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
