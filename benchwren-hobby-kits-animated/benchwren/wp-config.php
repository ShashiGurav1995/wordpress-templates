<?php
/**
 * WordPress configuration (local WAMP).
 *
 * @package WordPress
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_benchwren_hobby_kits_animated' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** Authentication unique keys and salts ** //
define( 'AUTH_KEY',         'LpN46.4Am@lPbE_m:YHvDp.eM0v>yDn25zQ_7,8e<KR((uP;C?]87gMmvc+3+2ch' );
define( 'SECURE_AUTH_KEY',  'TfR[y4no1vXm9Yq2Hd5hp(SijT$UAmo@wNAE&70M;0O>OD(Uq:VMcV{x08?bM9X^' );
define( 'LOGGED_IN_KEY',    'R:OPEJ~xX%41>b7fp0tzXhu9,)FSIioGLLMgEhnpr$a=zaI{ZFps$$w8=t03uvR(' );
define( 'NONCE_KEY',        '>+n?]*SL6,}BDlTgJ4r~*&rH>/E5SimEqzI>2M![en7!V2)8j4%Ym3M_<zJzh[Er' );
define( 'AUTH_SALT',        '*@g0QXOy|uLX^y!.G<su3dY]w!N4GNuNUBdEC~f-I9VJF:*dW{yEZF(O&P8F9H~&' );
define( 'SECURE_AUTH_SALT', '#_zzpXkeh:asrbzC:n^Y[|tbEPqsnj,sgI[)iIKdfpr!i_7V*1?[%vw;=/MVKEQ1' );
define( 'LOGGED_IN_SALT',   'qxyrr[2<|@x:hHX0VM_&byJ{H:(JkPL6=oKgZF;hrFv~+vtpJI#Xe=O<iw/rxmtT' );
define( 'NONCE_SALT',       '_P9@o2;*AC^9z^<ev8c;RDd*D;,cx(^;8L!QF%Kcjx,o|A7vP&,[+GCISanu^k!k' );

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
