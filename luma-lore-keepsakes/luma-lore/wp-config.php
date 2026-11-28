<?php
/**
 * WordPress configuration for Luma & Lore Keepsakes (local WAMP).
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_luma_lore_keepsakes' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** Authentication unique keys and salts ** //
define( 'AUTH_KEY',         '<?ohukc:|_WOi7>zaROtztIz,N5u#ZuIlx:U6qP<eL|^h>Y=tcYXc9j/gA#g+}]Z' );
define( 'SECURE_AUTH_KEY',  '|R&hQ0)Pgdb=6G]*J]Kq<%-#DB}LenXP|I|jO01wH)3nxz<ses2!4>|vnYKesWa0' );
define( 'LOGGED_IN_KEY',    'adj}|Q8ffxQA1j=xjj}WFB~94W^IK3AdNQoq5@nYRhjm4dlhI!]h.wInwXeZvw|<' );
define( 'NONCE_KEY',        'Np9vF.Fmr9{%ok@.puf(6ipiD8rbnoYy4b0Ih&%?ovI{q[2D&ApJ:6B(&,{wCNyo' );
define( 'AUTH_SALT',        '_OMTk+nDB!]T&bx:L{[QyrMx2D?pyRMI_D3GR%Q2phE8?{;=:OutrA=EWOw77G-A' );
define( 'SECURE_AUTH_SALT', 'imSw%<xm)bUw<5UWLI9k0,]Et^6UyRGi%OCmKdWLOQ{kk)@wq=.;S*=!i[L<9T}6' );
define( 'LOGGED_IN_SALT',   ';gx>42%8]BLBug{~vTj9=HgJtb[0c^nne{zT)(;FSg:L(0bcRd7(Dm0C]EQ;bBuM' );
define( 'NONCE_SALT',       'jHL|ENe4=-1cC|cqkm6z5~EWMaKRL~,)XbZZ)og>]2t_suWF]1ch7KlJK.l7~Jy=' );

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
