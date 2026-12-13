<?php
/**
 * WordPress configuration for the Resonest demo site (local WAMP).
 */

define( 'DB_NAME', 'wp_boomyard_equipment_rental' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY', '<l}QNJrXVIP)_%xcv@BAr9#^{eE[XD+Q(JPY8C^bY|rO0hnT/;=82k<ql#FyQ&}J' );
define( 'SECURE_AUTH_KEY', 'p=fwfXVG6^uYCfxlCAv8O-X!pizn&0D*A35}.Bkqk+=|[sGv4RBhEI^u|_w}DMw.' );
define( 'LOGGED_IN_KEY', '(5,w2POWv6j)D!l=<c-6cUvhz*gQliZ>_FurR;vC3s-wM)e275K6KWi&S-4ex8*c' );
define( 'NONCE_KEY', 'Yw/;Axr@rp0Xx4F0v{gR|Uoe:ZX{~dZQS?M<BtMTUNf=Hm-4TR7_%.c]k|iZ}Ht9' );
define( 'AUTH_SALT', '9oag6jrM_yPXX=i_1JE[H:p>&)Ct/Z#(A30!<3c.+qhSeH{x@UZ]uaJ:^#@3GWDo' );
define( 'SECURE_AUTH_SALT', 'L9o20UZDt6w</>Nlfd2eOjTlI%p/[EqCn}lFx5po^SU]dE;&wMy;~Yq.e#*I%{v/' );
define( 'LOGGED_IN_SALT', 'cDMvS^fX^T9G!tpecZAAtBwu&y)hv8S#00vA~8iOJo>n@;a@Ky+Sc&b!Iwp=(kST' );
define( 'NONCE_SALT', 'k?v#mS#Rk0779VHU]1axNEeDc[aE@}ck;|OA&+#Orx_3N^tU_fL9q4]_tp4w|ICV' );

$table_prefix = 'wp_';

define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
