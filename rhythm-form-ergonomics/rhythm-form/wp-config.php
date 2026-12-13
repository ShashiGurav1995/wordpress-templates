<?php
require __DIR__ . '/wp-local.php';
define( 'DB_NAME', 'wp_rhythm_form_ergonomics' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
define( 'AUTH_KEY', '11a7741f1730c77392f3e040f613fd39435a7fb456e523377ce3b9c946a95c8130dfa64c' );
define( 'SECURE_AUTH_KEY', 'd8ad55aaff51bf6d6cd570e1fae1cf848d22e0b7c8b3722170b7762587eac5b9e64c424f' );
define( 'LOGGED_IN_KEY', 'cf1baf6c32d4b9ac0d98fcf11f76b5485379fe342b96c7d33c85776e8e9c8d00c3a7f554' );
define( 'NONCE_KEY', '8777605bb67ec4c29292b9b7bc05a5d29b67ea76924c33b6a80cb7ac22aed46ddc607dd7' );
define( 'AUTH_SALT', 'be2b97f92f3ae02edf356730f4e33222d871515011341281b103c455aa2b02e84cd00d76' );
define( 'SECURE_AUTH_SALT', 'dd06bf30953c4395a231c9cf59318bf8837207e3a4c72dc3ef186550dc7ce762c47aee4f' );
define( 'LOGGED_IN_SALT', '07b0ca5114bb169929cec14f3855526220e5da4d3669bcc09c4dd2bd60a7762484e55ace' );
define( 'NONCE_SALT', '554f7732e253100a53298751342858a421c9af9c6d8c0d55674ae1b83e0cd891874f1df1' );

$table_prefix = 'wp_';
if ( ! defined( 'ABSPATH' ) ) define( 'ABSPATH', __DIR__ . '/' );
require_once ABSPATH . 'wp-settings.php';
