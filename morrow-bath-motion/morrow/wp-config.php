<?php
// ** Database settings ** //
define( 'DB_NAME', 'wp_morrow_bath_motion' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** Authentication unique keys and salts ** //
define( 'AUTH_KEY', '<)@<taf|6%Ys?eQv#|^31kiRPWSgkfS{{wO/fb.8R?9w]pod?o.<=e=TBgWp}31&' );
define( 'SECURE_AUTH_KEY', 'dlsv|G,g8BN%e!2(_T!cDS##n<q4yvrm0[Mk7+dnOqrM.8z)tSG#B:S,?B8Je+W/' );
define( 'LOGGED_IN_KEY', ';taZC?;~SOnv2=2H+;XP[rmgqmvMnhsWjMQ]ePyne_:1iJ1+zg,wVj5!DnkxSk5|' );
define( 'NONCE_KEY', ';F}-i><<tth3{^%]XAR.LpE;+tZReeFD~5k!OdUZbWKlt#@I0H)Z]MAsX/@7k|cK' );
define( 'AUTH_SALT', 'qXYrDdf_|tz84Ku>s)|LT(=-Tw0tN6(_)HWV7yJ=3h#x}/@0z*S1)g9Gf21Dw^-R' );
define( 'SECURE_AUTH_SALT', 'gvHb?ytC50+l8#7Ey[H/eE^3,F:/%)KyQM8/qiXdsOEZf5[E**lTMtug~4MY2}({' );
define( 'LOGGED_IN_SALT', '2_v>/^Y{Y]dpj.Wi!n7~jl>;lN=-z|gQM@12z>H4FO:)?QZILh|7.^[gM6?MVQ*=' );
define( 'NONCE_SALT', '+_A^(({%oPn[{C(b0D=;-8019.D>-5x|M*>s&kX./I0zE}lK7{A23CZSb{Kanb7A' );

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
