<?php
/**
 * WordPress configuration for the Resonest demo site (local WAMP).
 */

define( 'DB_NAME', 'wp_resonest_used_instruments' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY', 'A[+sFBPFN[mTi[MJ+K3(v6JmV1:Rq[kRa:)/2jp^L_x(CWV|P&r(n_Lo7>bJ[lc@' );
define( 'SECURE_AUTH_KEY', 'E88yR0!e_?R*@3~#9jo!|k6#^iRI?)@@ep{<<tiKXrbajM+[@}DUlKC3[R3A%#}z' );
define( 'LOGGED_IN_KEY', 'DX/fVObE}2_65;GNpLmSkav!fE.2c6z&#(L?e={1s!z[PJ0EO/~fkFX&_]3KOJnu' );
define( 'NONCE_KEY', '^yORMyyj(us2;L~,.r/K^Kdp,Tsg=d|x]Jp(Mj,8YIDhg{k]kR,/,qr(3L4XY.ns' );
define( 'AUTH_SALT', '!wCXPk@07OpV4&Bm:C{J5FL>:&EAE&;)13;bm_oN_2+DxSe8Np,oJ1[Yjj/6|GFK' );
define( 'SECURE_AUTH_SALT', 'p0P_]cYD{;6OHi9#?j)p!+4O4fKPCY!v8QgUGcm99l?>]<bT!7*b&oB{H}_aa+cv' );
define( 'LOGGED_IN_SALT', 'b4d7C(-0E9VAii4g?ShU!z:;RXtf-eM3JRA+o#K2/}Z;e%SRitXeb%(MfF7@)<<)' );
define( 'NONCE_SALT', '^I)zn9~>ZX@7HA][E*fPvz!3Ft]SD)Mbq<8v9J(l5@^3]09cVMgWH!TbkT;zA4F1' );

$table_prefix = 'wp_';

define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
