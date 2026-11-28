<?php
// CLI bootstrap for fableboard-motion. No cron, no outbound HTTP.
define('DISABLE_WP_CRON', true);
define('WP_HTTP_BLOCK_EXTERNAL', true);
if (!empty($GLOBALS['FB_ADMIN'])) define('WP_ADMIN', true);
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/sites/fableboard-motion/fableboard/';
$_SERVER['SERVER_NAME'] = 'localhost';
require 'C:/wamp64/www/sites/fableboard-motion/fableboard/wp-load.php';
add_filter('pre_http_request', function(){ return new WP_Error('blocked','no http in cli'); }, 1);
