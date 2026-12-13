<?php
require __DIR__ . '/wp-local.php';
define( 'DB_NAME', 'wp_mossmorrow_motion' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
define( 'AUTH_KEY', '2b5aff5fb5c76f4db3879f5e64024716d38bd4c08969f7a4c6052c0e13f5056da6dc5bda' );
define( 'SECURE_AUTH_KEY', '912fec9cd0312da79b87389311c006286d0a1ef596047da5b95a2ebd80ab041dff8dffe7' );
define( 'LOGGED_IN_KEY', 'c1169a70fc03990b5231b8a95f4339d7b0bb93e9844030adbbd5f617f6d04bb8f6120b88' );
define( 'NONCE_KEY', '580ea8d900320113ea3470f572375222e480b4dfeae99a6bbbecd7a1dfe2fb9b3b3b37f6' );
define( 'AUTH_SALT', '0780b1d7196d6b71ff4c0fdf6f308b48efaf3f196067f88dbfd4b3b1bc0c0b68eca0df33' );
define( 'SECURE_AUTH_SALT', 'ff78a2273a88a3cb1d68edf64679ea3314ce9685e0db7140370b836e1fedc8928dd684b9' );
define( 'LOGGED_IN_SALT', '24b5c84e3947c32769eaecd763d1d80b13831a34ed55323b9fd0a1b5445f0fe28c468fc6' );
define( 'NONCE_SALT', '6f219080881713c92a89c10700efb4ad1506026258b759d66309ceb175262f215e7e11ff' );

$table_prefix = 'wp_';
if ( ! defined( 'ABSPATH' ) ) define( 'ABSPATH', __DIR__ . '/' );
require_once ABSPATH . 'wp-settings.php';
