<?php
// ** Database settings ** //
define( 'DB_NAME', 'wp_hearth_hollow_drink_shop_animated' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** Authentication unique keys and salts ** //
define( 'AUTH_KEY',          'jSo_DXFK9nbSwKq%|o7T+&,^Dt2vNazN4uWT;]9X*Nm7hS_v3dcei@>g[6v?bLd2' );
define( 'SECURE_AUTH_KEY',   'r.^X&,qZB*aCI;b?~@/*&H2g4o=X1(G}!*)rb;g8XSs%wJ3^a2p<D*PuCd&Cpg}o' );
define( 'LOGGED_IN_KEY',     ',&805-^:OtHVV0xDSNJ4=,[Qfe6e,7?N;NGW8=aAwODVkpNPY|B##U|k5^;|5!_&' );
define( 'NONCE_KEY',         'Kh}&;wj3y]RUI{0Ds^G34Q!5YDsjU>KPfcl0n|dNDD89~VaU-Y~t*fzF@=fLKgIH' );
define( 'AUTH_SALT',         'D>ohDufzO_pw^iF*R&)0M1?@2[STQX?N_O64{Dc#Pd,x57a}bp.47x)3TZP3Qks~' );
define( 'SECURE_AUTH_SALT',  'p[1C}k,+;#l>dJPS#Xv7RilA_c7TfEWl|Y{ebq3|J9].>#{%Uv}G=O@Yv%{D(w/<' );
define( 'LOGGED_IN_SALT',    'CA4Q1~B?|]:zQkYqg0wlhS0yL7VFPXKw(vqA@d.Q3IJ3eAh09*Uph{AmH2];ph_K' );
define( 'NONCE_SALT',        'QAwi]?:r:7VzC_J^|85?*K}=-C(~Ak#8B7}xFRIGk)//+7[d{}32X=}?3v0pDOzS' );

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
