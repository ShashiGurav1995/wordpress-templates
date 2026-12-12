<?php
/**
 * Pairloom: local WordPress configuration (WAMP).
 *
 * @package WordPress
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_pairloom_bundle_shop' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 */
define( 'AUTH_KEY',          'A+u*shEmVPKXok>pBg(rZi@9;ot8WH;49u9L#q;0ABY*N6yF=r~nanyYj|WSwqsq' );
define( 'SECURE_AUTH_KEY',   '!6R]?EX!WRXax__xVTcas&WfL*Vl{1EO|7(1kY1)pOwEVM@|%FF(=o%2%f190U|0' );
define( 'LOGGED_IN_KEY',     'L46IY7-S1Wz%S/Ke:!%4rfgv%Py%f+?^^RRBt}&LlkF[]I@L|&tv)fP5qC=}w~~@' );
define( 'NONCE_KEY',         'wRKRu-*3a0<wj#urEw7[cg{2*hB~y<Yg(,yr#l9Jz4-v}2uRc&W]o|eFjA<2hZv*' );
define( 'AUTH_SALT',         '<+(j0;c<)tcUE:thwHKpX-Iw{Ur|~LIAp/2DrYp,YVM.Ft]!!ALc82ec+m0vJz|s' );
define( 'SECURE_AUTH_SALT',  '0s.3TAS1{Jc_qdCqY}K^6eGQ0_XYBn3v_6OEM#u;OM&3-&!P7lhI+hd?4siS!L6N' );
define( 'LOGGED_IN_SALT',    'O]g.7_HJ<0bEXHxd%r?,bZw+sO;t4q0*JQV-IUgj^QI3(9xvt4RMqVUql{eiv7gd' );
define( 'NONCE_SALT',        'vh,4F+?0Dh(><ak].ak@X*?vERgWJ;:0MykXT@[k!:p%!v<K+DG6Bz]ICKE|6U%Q' );
/**#@-*/

$table_prefix = 'wp_';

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
