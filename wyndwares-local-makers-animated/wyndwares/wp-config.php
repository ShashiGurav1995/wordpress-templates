<?php
/**
 * WordPress configuration for the Wyndwares local handmade marketplace (local).
 *
 * @package WordPress
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_wyndwares_local_makers_animated' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts (generated locally for this install).
 */
define( 'AUTH_KEY',          '^TmURnxi;j^H]Ux([8cd^:Sj/}UJA*%uQp4%%Vly26kEhqPrj3M[.Uq}kW*&6<<O' );
define( 'SECURE_AUTH_KEY',   'LNyLdhhed>pkJ:IS*9kcB1U{LKU/_9M@I;DvGZL4:JOR7jO-Ab0vPrp?j.ZFQiJJ' );
define( 'LOGGED_IN_KEY',     'P|sM1:Ff8_ZLHu<D>wXW-u5s<JTxZ7_+e-y_3=izw6aR|rK^~=jrJGK=Q+i].XzK' );
define( 'NONCE_KEY',         'g-dq.2PsZ;{o,bGSZM!{-E4DyaHQ6n1<mH8E3Ux8>k&h>)7swI%J0;hH!w:F>B5o' );
define( 'AUTH_SALT',         '7]jtkA9d!?ApU=LJupN2BJg!-cH0iQO0NtBn#%L_U=-bEC),v-oJa@+mn6wpUqj4' );
define( 'SECURE_AUTH_SALT',  ')T!5nNCq3A#l^6Z-yK,aIiURQK!WS]wVA-6Sed)O>hyeuBDYi6sS5o3*jehLjSuc' );
define( 'LOGGED_IN_SALT',    'cs6^VO)o!nZUC3u|lRplO;*d0,.<!Z&jw_fBH<B,+&}&nSw*ShpM,mV1oe+e9|8x' );
define( 'NONCE_SALT',        '/cMR1s&/#9ta*Ubl8Lb08>vf4*E>fSj/W/1uo+(rsT~LKQEIsZ.ZF&-*Z@gid&I6' );
/**#@-*/

$table_prefix = 'wp_';

define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );      // wp-content/debug.log
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
define( 'FS_METHOD', 'direct' );

/* Add any custom values between this line and the "stop editing" line. */

/* That's all, stop editing! Happy publishing. */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
