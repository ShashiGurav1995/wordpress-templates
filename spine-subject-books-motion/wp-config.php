<?php
require __DIR__ . '/wp-local.php';
define( 'DB_NAME', 'wp_spine_subject_books_motion' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
define( 'AUTH_KEY', '57473d034c5a0a7d1616ff4008cd2fa8c6757b406beab9a9011ff71514551682ba796971' );
define( 'SECURE_AUTH_KEY', '37b13acbbf3efc7bd087a611211f816a94b0986edf4997a5b99b961c6357618b1a664532' );
define( 'LOGGED_IN_KEY', 'cd111dc89990e22f749c3764de6ef0f2183c84b20e7afab0cec53698b176d363e5ef68c1' );
define( 'NONCE_KEY', '736ce1b7ff273ef145798b2cffc22d8278d76cc1c78f03f7f6f20032f8ec390aab24d9eb' );
define( 'AUTH_SALT', '93e9efc5b9384c251b6616c058e60b4dde3b2a8b51454bfc2df2cc20c9ea5c2e6fa46c77' );
define( 'SECURE_AUTH_SALT', '21392c795e5109bfe18f6434242202ecfbfbe70c01edbb393c2a9d3252c27441f90be4e0' );
define( 'LOGGED_IN_SALT', '8ba6c26d23bea62edec99c90671aa08b7c1886c15a943dfc006d874065920cf3671575c0' );
define( 'NONCE_SALT', '6771c05741799e3c60b2975cb4717f24dcac73da74afd486c4c3647f005d5ff092420b2c' );

$table_prefix = 'wp_';
if ( ! defined( 'ABSPATH' ) ) define( 'ABSPATH', __DIR__ . '/' );
require_once ABSPATH . 'wp-settings.php';
