<?php
require __DIR__ . '/wp-local.php';
define( 'DB_NAME', 'wp_orrisi_ethical_skincare' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
define( 'AUTH_KEY', '15f8e79df8ba60119e2ec587812eab2966f0ab435e3e4f83595944d184000ce3e00df2af' );
define( 'SECURE_AUTH_KEY', 'ebcababf90f990651d0606d7c2379230d7a7b2c302a238fbf21d133253ad777aabecb291' );
define( 'LOGGED_IN_KEY', '5469db3a029f2eab2d5f5250a34985e3c3058bb84fddc7352a512904bdb0c93c96fb4222' );
define( 'NONCE_KEY', '64e5ce6874ee48892032d642358af39072a553038543c9d157891e7293d17a3570990c34' );
define( 'AUTH_SALT', '747a5bb690f481c885d027cd74138d8d06a8b030832c6cbaffd912ab4e7a68e80ca3371b' );
define( 'SECURE_AUTH_SALT', '071b8b95ab28931036c7d83b1585d31fd3e28840010b4917436f04d111e55808ade3932d' );
define( 'LOGGED_IN_SALT', '97a7e740e8b954b0d3fdbcb3a5e6dc50693165edbd47ef2aa453bb09a8cf68b8d6c5a55a' );
define( 'NONCE_SALT', '15a94839b57eb484c14f4f0e14e9de0b24255f0c25a21cd768c3d71604c6f34dbcee883f' );

$table_prefix = 'wp_';
if ( ! defined( 'ABSPATH' ) ) define( 'ABSPATH', __DIR__ . '/' );
require_once ABSPATH . 'wp-settings.php';
