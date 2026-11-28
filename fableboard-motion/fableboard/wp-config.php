<?php
/**
 * WordPress configuration (local WAMP).
 *
 * @package WordPress
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_fableboard_motion' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** Authentication unique keys and salts ** //
define( 'AUTH_KEY',         'x9=XoKHTRq**7Nvxtg2>vR{85v;FedHNz;y)kI.}9pFaA<K4!{Xn6[Doo7,qHUB4' );
define( 'SECURE_AUTH_KEY',  ')8fng9C4xl45[t{0_)F_E6Y-ip.[MsL;M[f|D7.WTH!]@is?keW!Vzo,GOpQc~oY' );
define( 'LOGGED_IN_KEY',    '0vXWzs;:C?fPGwRI|^MD(%|*yed%MY*-a#lZW,GP1FWf%OoxDJFb=]Ie@V|Nhu8?' );
define( 'NONCE_KEY',        'wFp1#T*=or]A+G@#VO@de]mpm[!yP>#g2@GfBb_XrscKVXyw,>zEmI>fxd*U]yvO' );
define( 'AUTH_SALT',        'LpD|G,FP7qIUpT63)<}^J2+f,kEq-TT?2yoxdh*i.VU_?kx#TNsAiH!xOft)3CJ{' );
define( 'SECURE_AUTH_SALT', 'z4PyAo*gn;ST>6pAbxnjVpyG*jExf!e%1@wZF#W-ES8,K#EfBYj;H]|zd%w546MO' );
define( 'LOGGED_IN_SALT',   'y2{Ja%xy=)x~3@toi.oMM#Wh4.T5yCqB?<[fSaw@be4j_mk:U@Di9B}F66n2(|@+' );
define( 'NONCE_SALT',       'EqNyTATo?v5mtw_ClSZOMJ68X+H2l8*,YL%<oo{1a,N{hr{B9vUH1u?sNy@O:09O' );

$table_prefix = 'wp_';

// ** Local development ** //
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );      // wp-content/debug.log
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
define( 'FS_METHOD', 'direct' );

/* That's all, stop editing! Happy publishing. */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
