<?php
// ** Database settings ** //
define( 'DB_NAME', 'wp_mossmorrow_craft_market' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** Authentication unique keys and salts ** //
define( 'AUTH_KEY', '37.+I;osl9eYMjazB[5npv9Ws}o[sM>!3Zyd.#QIU|Rt7ybD#pSlR!%]t*zraq%#' );
define( 'SECURE_AUTH_KEY', '4G~=6*^2j9E[Y_#Mz^QLW6ejabk@99vFyEPniFb~eyvP7Az]c{eM.=nySyaFvnNl' );
define( 'LOGGED_IN_KEY', '7pNeF@eyin^jh9Crlh%FD^fXZ|E_]K4_o]W(Vg1wcOWCGqHD=ScA@o~Q.(3Ih:,0' );
define( 'NONCE_KEY', 'Z,vSCOvnppN~hrvL;VAG^Tf&%lZpQtU48XZ)|i,~R]):q69~wb_-%e&&ZGqjS#{Q' );
define( 'AUTH_SALT', '|Xr#:IST@Fb^DV#KgZJqD4m[;Ss07]jvf4pWt6L<lEFSdGbjY6!0n[7sNhh[R.&M' );
define( 'SECURE_AUTH_SALT', '{<F{ZFI]%i~sWD7!!4qRW}r[WXyXUybtiHfX{&IC^~l#|TQ{Qk.Py!w=];>6L]|R' );
define( 'LOGGED_IN_SALT', 'P5DE-2v<kap2HU#^,%+{m@WbaD>&(~[sxmB]ONz+;I(=(dnkpvWfyW}HWnk%YIJD' );
define( 'NONCE_SALT', 'EWnLW]j)!Y(p!-rejZdPb[@dNgLMNT51k>qOEw8+(]16:>VdH!TJ<VE;|<QhfBP%' );

$table_prefix = 'wp_';

// ** Local development ** //
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
define( 'FS_METHOD', 'direct' );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
require_once ABSPATH . 'wp-settings.php';
