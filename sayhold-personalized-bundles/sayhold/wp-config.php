<?php
/**
 * WordPress configuration for the Sayhold template (local WAMP).
 *
 * @package WordPress
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_sayhold_personalized_bundles' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY', '@-.&%ckRRB;UAJFx25v?M}r^KQT(!AYMSwy_msh{wNw)sWdIx^ZrDQfQO^CC%N=n' );
define( 'SECURE_AUTH_KEY', '>u6ai},duR!&dw9c5n&G9IyK10OPx)Qh5=0va/kFh{mFyu-]7tL7MS8Uik@#%4,b' );
define( 'LOGGED_IN_KEY', 'Tr<aZ5(T;k6I/jsrZfu-z9O^%9cz,I)H|WGiFu%)eSeeT|5A#J;A&?m|i3:,{Lp8' );
define( 'NONCE_KEY', ')Qwf||t_vGWzLSxg=OMdw:eWDR#VPWIg(cMl0x:r~FBRd;;v(VH4.vN3%y~xeZ}k' );
define( 'AUTH_SALT', '2p=:#d{G|4S?vrUOIik9:ai(/6eU(n)/26sqQKwh+&x~&lW@}T!|bN7=F1+oGij_' );
define( 'SECURE_AUTH_SALT', 'MIGcB3UbP3P&YU^1_dLD9Ss*]]1Q?{uez==E8bHv<7e0M<;Q])OwEuxSA;vqEa-6' );
define( 'LOGGED_IN_SALT', 'T,bnve>.@eECmT?Gb*C#>>5HwSm&:Y?elpV%=o;-:ElmUw]_x<0|[b_<1?,{<ZR1' );
define( 'NONCE_SALT', 'fGY{lZd{&P}S%]C_+nnHgYV*3=7rUM/@MoMZqc1+J6GdOZiWI%W{11f~@D7%(,pi' );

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
