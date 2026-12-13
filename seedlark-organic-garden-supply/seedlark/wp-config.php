<?php
require __DIR__ . '/wp-local.php';
define( 'DB_NAME', 'wp_seedlark_organic_garden_supply' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
define( 'AUTH_KEY', '16e8a8cc403aeda191c6979689213e66621f82dd7b93a118efd6e0b4f6b6f7f356cb130a' );
define( 'SECURE_AUTH_KEY', '13a169e0aedd58acc93684ae769a74e450f101007710590f001e6c3fc18540f87a51324c' );
define( 'LOGGED_IN_KEY', 'c067c5b82de9053b7c6a7494c4f852a53284c2253817abaac37badd31ec6d0c742916e27' );
define( 'NONCE_KEY', '411dd8ab22fd0c6d1e776ea0159fbe4394d448ed0e0efb4d9b67cd6007cab832e5cd7215' );
define( 'AUTH_SALT', '688dbdd7cf62ca01d2900bfd50c013bc2d4751d25a6596124e2af120c0a910e3876a9250' );
define( 'SECURE_AUTH_SALT', 'fdc0edcb6b1f17107f5a5041b73c63d44d6f2543747688caae409c3e86f7902398ad2964' );
define( 'LOGGED_IN_SALT', 'c5c86c4e5e737ba0c54bf4f4df028880b0a3d29f3e56c90812c3fec8df937c104d6aacac' );
define( 'NONCE_SALT', 'a4831c473208ed3c5f970d423b37ed5677de1e26bfe4f06dd04b587473daddfcff044491' );

$table_prefix = 'wp_';
if ( ! defined( 'ABSPATH' ) ) define( 'ABSPATH', __DIR__ . '/' );
require_once ABSPATH . 'wp-settings.php';
