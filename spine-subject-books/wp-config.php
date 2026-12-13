<?php
require __DIR__ . '/wp-local.php';
define( 'DB_NAME', 'wp_spine_subject_books' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
define( 'AUTH_KEY', '9e4ff2d04f15ddb8ca556be4fe0818d246abffde6226c65421c8c2ce6f0863e6219d4329' );
define( 'SECURE_AUTH_KEY', '8f9295730dcd63021f9887a660149ea6194c4850fe560b68fee11e464c9aecb72f3da0d4' );
define( 'LOGGED_IN_KEY', 'ec593223ce6d29b2d142bc3c523456eb02684b99b18d4437d0936595ccc41c7e9a007fa1' );
define( 'NONCE_KEY', 'd7e34fc50dcfd05752656261f37bb2d62427f6d5af893958e6424130dcdaa21f284ca68f' );
define( 'AUTH_SALT', '4177b857bae657d0e6f258f9539536781f971764aeba2fd138f2db2a7e2e1102a01dd7cc' );
define( 'SECURE_AUTH_SALT', '512e02b5bf18ab843b3bd70c56f3b3f4710c061d21c338f548cabc054a6d46b16932ef4e' );
define( 'LOGGED_IN_SALT', '0ca5c0ae7016f63eff94adfa34d42b585613f4e455743ebe9db1917e68ff87e88e47c5ef' );
define( 'NONCE_SALT', 'f4855a8f9d88788ad58246a1b34694a188a4ae12bcb9f850b38cc413f469f3538f1a622a' );

$table_prefix = 'wp_';
if ( ! defined( 'ABSPATH' ) ) define( 'ABSPATH', __DIR__ . '/' );
require_once ABSPATH . 'wp-settings.php';
