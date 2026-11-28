<?php
/**
 * WordPress configuration (local WAMP).
 *
 * @package WordPress
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_lullhaven_baby_safe_home_animated' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** Authentication unique keys and salts ** //
define( 'AUTH_KEY',         '!^@@JmJ8!CoU+xFdoJho3Fg8U3G*cN}P<0(pl++NLLWOx(FZjsoU2yRgfuyOvPM4' );
define( 'SECURE_AUTH_KEY',  '9EmK*zbYmYyjD[JgfN7rTzO17tv7uM--KFvMHiR6v)6mw;fVw9,}?NUn>Ee<%->*' );
define( 'LOGGED_IN_KEY',    '9Rj5.r,6B8_0:8|m^UX3Qk!i(EH8neS4vgG<6n-12mLt.jV,t(Igxa]o:Av>2S5.' );
define( 'NONCE_KEY',        'A7e>{janvZkx{+@MYbu1zepdYJkK][F{Zgs_i3KDS>g2_IDvsRk5n~4S+wi>,87G' );
define( 'AUTH_SALT',        'CBTO+,Q6.!Iy#Kscp]49>Q}}H~g:o*6F(!(uVG+FV9.)ZoT)Z[_{Down5>J-a_.e' );
define( 'SECURE_AUTH_SALT', 'Go+c+KE,2ETIc=PqGwFDzHM#{o?LGYtpkww0{YtSpSWpuDz5qp}u]S<d^T~LTf^k' );
define( 'LOGGED_IN_SALT',   'PSe=)<1u_=em_S_V.C*a%[Q*(^w~Le#p|CznGX|Ro#83#GS)[b@!8Rae4Vq.!h5G' );
define( 'NONCE_SALT',       '34kCis+4+W)~f?6[}eF1!W6Olhc5YXQXpH;~xKBC1(7Isyd@YyTgc(P-ot)um}cb' );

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
