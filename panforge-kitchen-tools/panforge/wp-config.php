<?php
/**
 * WordPress configuration for Panforge Kitchen Tools (local WAMP).
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_panforge_kitchen_tools' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** Authentication unique keys and salts ** //
define( 'AUTH_KEY',         'B!R3W_j{aeO4Arm<6g(s-Zvjg?Hjm>.xU3:r3=1#;6PhRd8yhw[r;zvCJ<iu):(A' );
define( 'SECURE_AUTH_KEY',  'takk^.E;}I%#@:tb}t[5]JAgVMi9q<^[T1N|Nuum){u[fpf1dRs):uL+s<t|TuxY' );
define( 'LOGGED_IN_KEY',    '7HVRO)3J!dk5G&+x647O>k-IF&0QkTfG|O;DqTR76,}<3_YhT2!d-Zo=O+P.+_gl' );
define( 'NONCE_KEY',        'w-IEgm2ePS#8S7p3R5un|,C>0<0NFhY3EGB~8)s:d^;%|X5V26MzeK0~]up9@t_:' );
define( 'AUTH_SALT',        '55~;MmIyB2&b:S%qRc)_,H0{oksS=e2&yAlBmFy3E&I.8!nASFHi_XpaKkD]q;*b' );
define( 'SECURE_AUTH_SALT', 's(V<|w+</-Z!yn3Cn]![I9;xf;v@YF=szfF:b:MjC#u6B-J54is%6T|*]St>*mFU' );
define( 'LOGGED_IN_SALT',   'd+Zpj#9*?:cgI+eYY!Ez35crXvGF.^lugdS+~t^=Wn[??rGw:?Jjwf%L]SZff|+b' );
define( 'NONCE_SALT',       '{_.}Q^q)nsK|43aVrzj<y3.3%6)mCS]nH4Q@J&3*Ep38+1x@1i,IM-+A5sppxwg?' );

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
