<?php
/**
 * WordPress configuration for Moss & Mutt Sustainable Pets (local WAMP).
 *
 * @package WordPress
 */
define( 'DB_NAME', 'wp_moss_mutt_sustainable_pets' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY',         '9118ae79b8c9da7a36c13582e84c655fa4ddcb0b83e3ddc544e833f249ebda7b' );
define( 'SECURE_AUTH_KEY',  'aec6b2798cee4660f2686222d9a6db20e57e4d9ec9450fa79eada7c190ced21a' );
define( 'LOGGED_IN_KEY',    '64bc41491fe18774b5c3d15a46155ac3271793a2036463f07e3d3ee259a7141d' );
define( 'NONCE_KEY',        '58cc200f52934afbf1f061cede1491efdb031742b10793ef2fff0b091a150903' );
define( 'AUTH_SALT',        'f67ae5a526a013976ace14e4a3e0564cfff6fdcf58600d73d51b0c71919f0632' );
define( 'SECURE_AUTH_SALT', '7c625408790286f545edd89fcce585310eebcca13eeea5710d29424957378801' );
define( 'LOGGED_IN_SALT',   '2011d39dd7f7742aa6aa3223eea10053fe42d6ffe22e3cb154df76567d0824fe' );
define( 'NONCE_SALT',       '072915f5e30c412124530c67444917b4fdb6eed60fe036c22dff08bc86dba0fa' );

$table_prefix = 'wp_';

define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
define( 'FS_METHOD', 'direct' );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
require_once ABSPATH . 'wp-settings.php';
