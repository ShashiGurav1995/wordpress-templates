<?php
require __DIR__ . '/wp-local.php';
define( 'DB_NAME', 'wp_seedlark_organic_garden_supply_animated' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
define( 'AUTH_KEY', '0227e4520979b12ad48630aee30abfb0da3abc27c828c8d04e18b73ceaa429d490a2efd7' );
define( 'SECURE_AUTH_KEY', 'ec0c430ef7746f35282d5d9686284b1181591d1128ae9bf01369bbf54552c50d526ecce7' );
define( 'LOGGED_IN_KEY', '7e682dc093ba40aa4aefc3e0b2a9db71ac37ae6ff39722f2ceab5b859dbb905daf114201' );
define( 'NONCE_KEY', 'e42416f9666463860d773958a13ffb65f31e866c7000c7d49d38ef46bd3bca37e4eb3f64' );
define( 'AUTH_SALT', 'b5db49981e2c189f20ef7906e2d374ca73136992787de3cae8c7c0548e3e3d79b77fcf35' );
define( 'SECURE_AUTH_SALT', 'ed6ac4939223aa493216b2300ae5a6f9b0cc05b5220d5395e29def110ddf9a95032c3d22' );
define( 'LOGGED_IN_SALT', 'f127853ecfe92605eb7cbadda14ca4fbbb1913b45d52ffbe07d44a10da34d2a1a046afb3' );
define( 'NONCE_SALT', '04f33cbaed00909e39ee174cac04286988583b43b2f2bc63d4a3844e8b47629296ab5a54' );

$table_prefix = 'wp_';
if ( ! defined( 'ABSPATH' ) ) define( 'ABSPATH', __DIR__ . '/' );
require_once ABSPATH . 'wp-settings.php';
