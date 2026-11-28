<?php
/**
 * WordPress configuration for Crumbwright Baking Pantry (local WAMP).
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_crumbwright_baking_pantry' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** Authentication unique keys and salts ** //
define( 'AUTH_KEY',         'Jj+ObJ_?wW7?n*J7f47gqz_[Jeu3_-HTk2kFJIxZNY^}~j}d*T11:pQ<,n&}>^0O' );
define( 'SECURE_AUTH_KEY',  't!(cm*.C_]tq2]7PQz9}Q{Y?pj~>D7N.fNx1e/Jv&VrBpquYevr9fd8@039[8P6!' );
define( 'LOGGED_IN_KEY',    'ixLxX<,cqWPX6NPd~~DOL_tI,bN=Zc+7<FU67V2!2>zK?K~4=3=h2E5ibTiWCPQy' );
define( 'NONCE_KEY',        '2d[Bme8pNl@4!!!_FQ4-T(RxF/!G>q@Y^nPEYY(Ofp,9:lb/_G{^RV<4I0g@hd=)' );
define( 'AUTH_SALT',        '^p.M.b)ph=v&por_)IUJVoPAM5xLBnS!+EVip0N#Sr#}I@Icfx_37(le*FO4Pspl' );
define( 'SECURE_AUTH_SALT', 'YWf}yu67(K]5E|P<pOwWWs1(^;oh;eFZ!3I)5;3p!bh=nit#Eu!jR4-fag[:rN}f' );
define( 'LOGGED_IN_SALT',   'J}*[18ToIHI(Std_e~V9g@Na25:pOsQBLOlv9tR+HGn>.:q4r0@@h@FZR|_CB1Tb' );
define( 'NONCE_SALT',       'fm!~2cXm&O/e;g[u%r38*RcKD}_}Z@AO/ZJmw45Dfc{]0/c*/raOYLDAr}X0TIn+' );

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
