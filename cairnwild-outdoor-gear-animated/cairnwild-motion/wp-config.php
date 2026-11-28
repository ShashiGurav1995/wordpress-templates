<?php
/**
 * WordPress configuration (local WAMP).
 *
 * @package WordPress
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_cairnwild_outdoor_gear_animated' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** Authentication unique keys and salts ** //
define( 'AUTH_KEY',         '_D)B2STe62Xn@zeD1;gtUd@yLpHE.z03)0^r3Qus4b$RV$xiK^Nh*[&H8.-HkZ^Y' );
define( 'SECURE_AUTH_KEY',  'twIUZB4gBty#N6%too4x_&J]RR}aRVwu%@u;Qx^M^/%VVFdYY1K,X}+ZVuS98Fty' );
define( 'LOGGED_IN_KEY',    '9?}]6gcd|Fi^9hHR7!7bA{~g[$zb40qfN!<oNb[i_IVFPaELl,h+{{dcW6W~Q9hz' );
define( 'NONCE_KEY',        '^_L%{$/apfB?4(^=1Eragx)3kN}>BLb4K=!-K&K]$<)PR,rmEvA~+3[>{D{*/oNU' );
define( 'AUTH_SALT',        'R@;P3Bj9L?D^,nD|MqKLFS.#$4#G#;R.Zn5<M#@Z!Dd0r8>!t2rlD%^.[LfvQ;CB' );
define( 'SECURE_AUTH_SALT', 'nG|f-0oUjBDEG*#f*[#L[gE<i;w:RqhK^-RqS*;t927=)S,=kaKu?Ba%Vr{Sc~I<' );
define( 'LOGGED_IN_SALT',   '+L|MN6fAjwo#dU06JwuPyWsTqN:&NRTGK@TaT|BzimgE#7?oXE:cM,{,zuH>tu&;' );
define( 'NONCE_SALT',       'Mtrimu|W4iWPVz9?Isl0;k2nI>hLdYkgL]q/m:&3-0$dSVx|FVr}yRuK{4>]^9G3' );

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
