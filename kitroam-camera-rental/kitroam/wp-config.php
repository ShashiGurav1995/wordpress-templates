<?php
// Local WampServer installation only.
define('DB_NAME','wp_kitroam_rentals');
define('DB_USER','root');
define('DB_PASSWORD','');
define('DB_HOST','127.0.0.1');
define('DB_CHARSET','utf8mb4');
define('DB_COLLATE','');
$table_prefix='wp_';
define('WP_ENVIRONMENT_TYPE','local');
define('DISALLOW_FILE_EDIT',true);
define('WP_DEBUG',false);
if (!defined('ABSPATH')) define('ABSPATH', __DIR__ . '/');
require_once ABSPATH . 'wp-settings.php';
