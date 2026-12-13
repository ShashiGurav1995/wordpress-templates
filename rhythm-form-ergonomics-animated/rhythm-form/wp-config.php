<?php
require __DIR__ . '/wp-local.php';
define( 'DB_NAME', 'wp_rhythm_form_ergonomics_animated' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
define( 'AUTH_KEY', 'fa3e4a7e7c3c69be9e3eaf39286e4997b3544f123f94d3aea427c21b10189ebf5f52dbd8' );
define( 'SECURE_AUTH_KEY', '30dcc899642f4e0b2c268300e041378e241934046d70703736417dd86eebebb4f96c1249' );
define( 'LOGGED_IN_KEY', '877459aa6131d17b3f292df9200be1f9874549c96c021ccaef744af0314b78d3e82a5aa1' );
define( 'NONCE_KEY', '2a77aaab4f904497bef46cc91101837dd43307efacf153d58b3f9f6e7c17e058712d5dc6' );
define( 'AUTH_SALT', '668e4d9e189aafaf84585be6120fc011fce2d7491228e693bd0e3d9f8dd7b5513af31eef' );
define( 'SECURE_AUTH_SALT', 'ae7ff5f098df1474f63ed18035ea78c6fa4af335e3abffedd5a1f4a0b3da92ad388e0743' );
define( 'LOGGED_IN_SALT', 'c226ae0ff85c4cb31f34efd963affa5b58ec6aeb9574a13f007edf96a9164bdefee3c7e4' );
define( 'NONCE_SALT', 'a5dfbb94d300e9f23a22e416ca056ce3e5764912bbbfe957c20f4b15096f6167b0e49bf6' );

$table_prefix = 'wp_';
if ( ! defined( 'ABSPATH' ) ) define( 'ABSPATH', __DIR__ . '/' );
require_once ABSPATH . 'wp-settings.php';
