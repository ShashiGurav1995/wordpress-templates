<?php
/**
 * WordPress configuration for Panforge Kitchen Tools (local WAMP).
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_weftmark_regional_fashion' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** Authentication unique keys and salts ** //
define( 'AUTH_KEY',          'L4R=Tweh;Tt[}/4%b~:L:{*:08cw|t]Z*H2RRm&p)VN9:;>~cc@:ngKZml1F6p>=' );
define( 'SECURE_AUTH_KEY',   'D+1<.e#4ONG3IXaChHh)jb:c7(wTS;]CauT|p.eHSEVX8?,3yKO6P</e>*ADT#jd' );
define( 'LOGGED_IN_KEY',     '/_%+Elw0CdS{7>_mFFxOHCvbl?wSKC#@/peP.;>1(Ff-NAm~n(QQR7kX662Xv/D6' );
define( 'NONCE_KEY',         '@>[u4AC]Qc81J^c@D8A|f(%vG-w63TOJBGs{P}}YZ)p.HvzImkzk]nuJeS2+3(+,' );
define( 'AUTH_SALT',         '..^uIS_tP3QiE0orrkg@ED#)AX)3{l6=yq_DABMcG-9uraE1rO^H*F.j}Smr#>k|' );
define( 'SECURE_AUTH_SALT',  '@&v8Ybfb^6i4L%Sw=.k%)O#%Y1UU&vit%?to?so^4(Br|1c/%#h+tT,vi2&]w[wz' );
define( 'LOGGED_IN_SALT',    'UpGTGL3ooh:0*)1<~%d&z-&sXqil(jAC2Fpf7/d9<uCUY/jMp|C8b/F+SJ?AkIs.' );
define( 'NONCE_SALT',        'D5Socvt<CWPR3)}iaxo6E!jRG{rECoUUrV]Zx:qmS2qUn;y)hukVI%dsK>:YNv{|' );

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
