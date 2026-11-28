<?php
define( 'DB_NAME', 'wp_crumbwright_baking_pantry_animated' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY', 'D!=xbiCzYwYEaOg.pVzVD:t,K)CRK-0j)0XCv(Ns4lhuP9JMtFDjxe+hPV!WVrEB' );
define( 'SECURE_AUTH_KEY', 'MYL.4iPrlhv,!mlI_~LSr.N3JFf3G1EVDdi^L8BXqE~5juj,fEZde-Vu6Lw~41kN' );
define( 'LOGGED_IN_KEY', 'g,irIpLyd)fl~AvGpXi+UuSgU+C-%a.Q3:6a0peJwNA0HFpAIH1:c8u,2cPkjOYf' );
define( 'NONCE_KEY', 'nKxosrP-4:Z;acL3%n3mb9e-kEnBx6fPaMBknFm0AGiz%E;3VBZ1GCOKCxMlo~K2' );
define( 'AUTH_SALT', '7dIC=i,PlgXQk~5+ZHQM5VjEcFLA75Vt5x4y3IB1lBdE,nunm9-7Y!_;(H.V0%+6' );
define( 'SECURE_AUTH_SALT', '%IHkG-T3T;g(*I23;oFQo=wDft=z~9ZxotIujkph(5hj%Vi:DBB5*6=V^%CzZ0(s' );
define( 'LOGGED_IN_SALT', '8LTSS)zszqELyoY)!RrERZf,9%)N::M*q.Gj=d,k0o)ttJHY6u%sP=(PmGv,t;vY' );
define( 'NONCE_SALT', 'Gh0gLXBz4H:5BCO-=_+XgC4tIVh,7b2i2NXETSfsCxytEv)r=r~LVpQ!c+kNO%)u' );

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
