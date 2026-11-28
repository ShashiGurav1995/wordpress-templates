<?php
/**
 * WordPress configuration for Hearth & Hollow (local WAMP).
 *
 * @package WordPress
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_hearth_hollow_drink_shop' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 */
define( 'AUTH_KEY',         'z_Zd/CqAF0a3zbzHWe(ss_dZqvMCB;X##w{./hEL-sNE=,pXNH{Wai(7GH;6y2Gt' );
define( 'SECURE_AUTH_KEY',  'srwszK;L|aLeULJ:_DdgMSr0z)9/tkeUE{<:>>9Gso*AcpcEY.Z5>Vxy]el?X+R9' );
define( 'LOGGED_IN_KEY',    'x~LL!2U4gJG(;y9Hte,a7{<:5Y686hY.uxH05BD>8^ob|z+P>.k#qA6WA,BP8]*3' );
define( 'NONCE_KEY',        '8-A{07u@MQ)aG=gk=4;>7Xs%[Nw;Va>6Tl<c?sNPuDPpec&dNAQ#ila1JBU7Zys(' );
define( 'AUTH_SALT',        ':0<Fga_p&X&Ec4TAg-!gU_B)J*XynhjJ.PRTGN:f0;k#(7D<ww*3H@LxZdbtSu9E' );
define( 'SECURE_AUTH_SALT', '*QpW=B)^/}A*dUG>~+*UW@w*]k&3oP~..?qfzZH.h:sU#*{>?:+4v/C]E%FPIZAV' );
define( 'LOGGED_IN_SALT',   '26eq7!5nf;{h:|;Wj6B^Ca]z0tcQYD(7I-Ya~x.{*dw-<UJ).5m*MrSSK;+_8L4J' );
define( 'NONCE_SALT',       'O0fZ80/V}|0VXZ&4aM[lMcn=7jTD[os9Q8[6-,NIfop!)A5#5WTSHUU1}x1yJu%E' );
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
