<?php
/**
 * WordPress configuration for the Fettlebox DIY repair-parts store (local).
 *
 * @package WordPress
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_fettlebox_repair_parts' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts (generated locally for this install).
 */
define( 'AUTH_KEY',          'M*ozi_F8Ee1YicCEg]t)dlRI2vSE;/B)*<),BDiX_oEue-Vhv}I<XK-tkZE(e8Ca' );
define( 'SECURE_AUTH_KEY',   'v:B&<{5Tbazsm+Ms|V]jRdUD.)}NN]%iF8%C._;-2,V/L%Jf!nvi?Uk/6ZtOnT4n' );
define( 'LOGGED_IN_KEY',     'pv;gPDufWh3#q/A1b5x-rm7jKQl6oj?=]7Efcz8T{=MF1v0o>[FPG9Dth&]&=Ix{' );
define( 'NONCE_KEY',         'Hp%J+H5FKlQG8sdV%&[&v@H!/w!kA:8IlYN}PtyQdF[6S,{%4]/wyS1*+{)9{6=6' );
define( 'AUTH_SALT',         'Pzpt40<UXC4vOX-F8xo**+?&7eOafzO,uEPu94EOCL4B67Et{vd}Z=f3Wnpr=z|;' );
define( 'SECURE_AUTH_SALT',  '1T1+wsVCPY%*FF=g)8%ZBx#9Br&5xCDB(lDH_4b8o!5*xCY>ZJh%Sgsj=kF,67^E' );
define( 'LOGGED_IN_SALT',    '7j#(RXqNbz::@<JAp}E|!98u+F(B9ZU_oKmHte?}RaoQKVff2pI4~inY3lA^jy?a' );
define( 'NONCE_SALT',        '4k8RFEGM9C#<PLT:7Ar0m7jwb]X5:%/p&5p!1ot(cyR%;j@<~Bqt#2~&e+Pwl^18' );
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
