<?php
require __DIR__ . '/wp-local.php';
define( 'DB_NAME', 'wp_plumbline_ergonomics_shop' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
define( 'AUTH_KEY', '55614ecfde708fd6598f43a7c5d8dbde4f70a19c49d309c044b346a9e9fa4eded8c28aad' );
define( 'SECURE_AUTH_KEY', '896b7c86000b0447bad9c8316ea729de09a759bc6660832fef90c7693886d7d6103a43e6' );
define( 'LOGGED_IN_KEY', '34d20855464f3bd317973cc9356972d5642e946a91c9db99cd2e275c255742725805b745' );
define( 'NONCE_KEY', 'fe56f768fec067db1f4fddbaec3ef405b2099db7c10bda0dea302c08af6c0745746f457a' );
define( 'AUTH_SALT', '45145caabb45d9bdeb8ecc3d578ef1a677812ac99e9a7b93982e1016d1f9b4475015f6d2' );
define( 'SECURE_AUTH_SALT', 'b0c6466d10b1a3ed6a05a6db17dbe91a71e7aa2444d4572f4feded757e377d343f53e05a' );
define( 'LOGGED_IN_SALT', '255362e989e9fcc89011bc5e1a86854a9a0b25a6a04d5b3c15b5e75fb48f4e5d106c4a71' );
define( 'NONCE_SALT', '7d07265aca34add8c0332ee739fe4a010e906a8c5383e8a42501bde2e40dd0d70913f144' );

$table_prefix = 'wp_';
if ( ! defined( 'ABSPATH' ) ) define( 'ABSPATH', __DIR__ . '/' );
require_once ABSPATH . 'wp-settings.php';
