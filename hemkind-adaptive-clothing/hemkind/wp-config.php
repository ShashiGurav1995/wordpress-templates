<?php
/**
 * WordPress configuration for Hemkind Adaptive Clothing (local WAMP).
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_hemkind_adaptive_clothing' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** Authentication unique keys and salts ** //
define( 'AUTH_KEY', '9Aka}<G3VDnuIZ1ImLdXBCxEm^B-*1dJhL^^w43^zuz=zSyE3.&eo;)0|Bh]*sXA' );
define( 'SECURE_AUTH_KEY', '|]&^O:QsUH?*n_p,msy8W_3{>dpV+]Xk+9PV:%U@PI{UE>ygXF,NL&}OB:+SBb6:' );
define( 'LOGGED_IN_KEY', ')q>/s,t%^8!r&)g~)zmY|t?LnMLKb]Fo&;y!4O=JShI6EKzU7t-:IT=%#%@dH;T]' );
define( 'NONCE_KEY', '3qR{!Ru5j}%|-BL8;-,giR(Cx|grS9GCPPEpZV<O6}niA2_Xym<C@{IDz8W:w#LN' );
define( 'AUTH_SALT', '72NFR5]:[N]^GEZ(KfvP[)zR=K)]Zg!e@QIaiQSP+%Jq^PANoaDDq/K7*#Tcv;>O' );
define( 'SECURE_AUTH_SALT', 'EDmc:mR6^@TJ=ey^~v#%k[WgTC_[E~8*-rFD}]>ymvhW.>r1uq)=3UST>A&|Rn6J' );
define( 'LOGGED_IN_SALT', 'G_g*,5+CiXbWJhH#7-M&J5X_i/&tD4ngnc_v6I0f+#dOuWn)nz*9gWZ?oDYWdM/:' );
define( 'NONCE_SALT', '4/U#O!eTCPN-G+TYD[lSNsuJo,[k!2U9=Q_MllMcftW0S!=5XmlF7*-8<npxG7:C' );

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
