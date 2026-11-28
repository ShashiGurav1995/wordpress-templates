<?php
define( 'DB_NAME', 'wp_lucent_workshop' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY', 'BqgOdUMo(Da*!uHUfJ;Kf-FDiOEIqnns5t##hNhe(*qrAGOVm1#F;eg;w,f+l2JY' );
define( 'SECURE_AUTH_KEY', 'F^w0cCkrOXQJ;SHcWirTdZiS.wU%fURXJjV~crb3y9VMfPcs(8^eyXX,d7+dG8Gc' );
define( 'LOGGED_IN_KEY', 'ulHyQPiH7melX~Yu2T(;jYVDQYuLwbK7z;VvHnVDau:n^f#:NVIAVp;-;#9Oj#wI' );
define( 'NONCE_KEY', '^kaHzxH:f^Mb-B9_GzpFt3Wx3)t;0EBKACA8W+zT;SvB7WsH%QBXDS5A8Xt.t#Y8' );
define( 'AUTH_SALT', 'F#N!9XSb9~zFL_Q3b5^u6Ju4t(lHdDYVU!UG+m4b=QeO9*QO)+D1IHvBm_%yE-Lm' );
define( 'SECURE_AUTH_SALT', 'mHn=t8y;VCewYLZgG-XzQCY_Ep3H6Bj,z)s~E4#sOjOWvy)DW0Pq-Wh6nOp*OE77' );
define( 'LOGGED_IN_SALT', 'obZO;HWLZE7g,fVLv(Vn:L^tBA19:XmC3J!6Yz5JDnuX:6+9yDgwNG,%J5ZknLnI' );
define( 'NONCE_SALT', '6BZWblVbC=wi5nW3:7:(tyfw3blf!QmCZRoEHH(7znfOFj:eBnocJ,+t+2MfX9nO' );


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
