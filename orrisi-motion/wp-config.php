<?php
require __DIR__ . '/wp-local.php';
define( 'DB_NAME', 'wp_orrisi_motion' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
define( 'AUTH_KEY', '798ddbb880bf6e8ee2b50c7b27e0370fc499a8925c823eedfa50fb49507c2e358f0ad8da' );
define( 'SECURE_AUTH_KEY', '495a4aa6beaf9760de40f6adedb6e26d4b32dee9a28032b4015d8ad80024383ce76595bc' );
define( 'LOGGED_IN_KEY', '4dcd666adcdeb6f8197f82f33dd974389bdad41aaa7785ed37789b250e04d3c71efcd745' );
define( 'NONCE_KEY', 'f60165f36114bfc302eb415a7b82d5040049a7ca74ca5ee3c988c544b4ca12ab597c3b74' );
define( 'AUTH_SALT', 'fbe975d352cef86b62cef8227724e51ae09898590dee323a46a5bbc14a658e62ded94bb5' );
define( 'SECURE_AUTH_SALT', '15bdd3965435f38a2c9bc6d8e9baf4c22069f402d3cfbe7d17abcd41eeb877588ccb9c22' );
define( 'LOGGED_IN_SALT', 'db121e18ade1a4ae52984394ccad16012084d900e43e88f1007b5bd271a29d175df7ea70' );
define( 'NONCE_SALT', 'affa21399c98896e68d1181ffca5c560747e49455186ce231b857643b07e721356054304' );

$table_prefix = 'wp_';
if ( ! defined( 'ABSPATH' ) ) define( 'ABSPATH', __DIR__ . '/' );
require_once ABSPATH . 'wp-settings.php';
