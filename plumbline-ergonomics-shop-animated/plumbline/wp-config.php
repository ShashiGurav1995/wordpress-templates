<?php
require __DIR__ . '/wp-local.php';
define( 'DB_NAME', 'wp_plumbline_ergonomics_shop_animated' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
define( 'AUTH_KEY', '37ea9bb25acafb9aa2bbfa9ac1ab81e4e772c76b37a6d7ce03b79058a1f83fca4f64004e' );
define( 'SECURE_AUTH_KEY', 'b19f9cac43e3523eb629fe28964d241a189943315f33d1c66723f32ea2e1a5dceb872d6a' );
define( 'LOGGED_IN_KEY', '1fe832c86ee134f53782bbc9aef3a1f465e2e361e69d697291e03b4072217cdc9d700ce9' );
define( 'NONCE_KEY', 'bf75821b572b643eafebf9011b5c7930c15ed1fa9cf668c62f9769564c587873b07d19b1' );
define( 'AUTH_SALT', '9948009e48925d46e3dbabcae7642787ff10d452963e6c6321957fa6e872daff3052db56' );
define( 'SECURE_AUTH_SALT', 'bbb3e709c89c2bb00f023827bbc1b42c413cf646f6a6a75986ecef01538b2e8dfabb1f62' );
define( 'LOGGED_IN_SALT', '29ed778a37347b208007195229e5b9ec7347bb786307bc363505ff136cd3f5d2a6a976cd' );
define( 'NONCE_SALT', '8a15e758e7abd786cb2c4a430ed19d17e4268e08f46970ba272b9e27b024c04fef1ac023' );

$table_prefix = 'wp_';
if ( ! defined( 'ABSPATH' ) ) define( 'ABSPATH', __DIR__ . '/' );
require_once ABSPATH . 'wp-settings.php';
