<?php
/**
 * Shared CLI bootstrap: fake a localhost request for the site and load WordPress.
 * Usage: require with $hh_installing = true|false set beforehand.
 */
define( 'HH_ROOT', 'C:/wamp64/www/sites/hearth-hollow-drink-shop/hearth-hollow' );
define( 'HH_URL', 'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow' );
$_SERVER['HTTP_HOST']       = 'localhost';
$_SERVER['SERVER_NAME']     = 'localhost';
$_SERVER['SERVER_PORT']     = '80';
$_SERVER['REQUEST_URI']     = '/sites/hearth-hollow-drink-shop/hearth-hollow/';
$_SERVER['SCRIPT_NAME']     = '/sites/hearth-hollow-drink-shop/hearth-hollow/index.php';
$_SERVER['PHP_SELF']        = $_SERVER['SCRIPT_NAME'];
$_SERVER['REQUEST_METHOD']  = 'GET';
$_SERVER['REMOTE_ADDR']     = '127.0.0.1';
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
if ( ! empty( $hh_installing ) ) {
	define( 'WP_INSTALLING', true );
}
require HH_ROOT . '/wp-load.php';
