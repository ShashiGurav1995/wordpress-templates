<?php
/**
 * WordPress configuration for Moss & Mutt Motion (local WAMP).
 *
 * @package WordPress
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_moss_mutt_sustainable_pets_animated' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 */
define( 'AUTH_KEY',         '_hojM8hs{^iB};JZ^=VanGqrOjXJWGF;I3TXd~=hmvDQsV@yBKX(7uC5|Au-rHsr' );
define( 'SECURE_AUTH_KEY',  '+=(hZ@R+Yjfbw/%>rK.t%r@[hh&.IyA@?Xj.O668o~QJ^(Jw.+LOtw+-=>-P.L|4' );
define( 'LOGGED_IN_KEY',    'i,mv]0^]_{(<q~&my<|a/%/8~5vXlBK2Tgg)x@MeELtd?NqAX><YoFrYYqwS,nT2' );
define( 'NONCE_KEY',        'b2Zup_9U-6u(Za^!ON>A&S3VQ6{bZ@I1uNs}H!0ENUvOKq=Oy2XX@)}Yo4sWCfJd' );
define( 'AUTH_SALT',        'bNh7-kx]^y+*29M/Kx+W9)XWX6g86j(zy)>e6cmrru+uT0[/Se{I7>!uLIV*63FT' );
define( 'SECURE_AUTH_SALT', '.(O4S2qcm3-DESd!>%D^YQ[jE>*My=bHY*H=(wkIS[){h5q.>3Th@ruJtjJ-[pWx' );
define( 'LOGGED_IN_SALT',   '-]RE5^4pq?R4ZG1Rxb!^*Z=Pb,q|N!uTvSp^eq/6QZ1oZ,LW^)FZ~Rl+&y#mJFx~' );
define( 'NONCE_SALT',       '>L~BZy_rP+KZX0nH&}0W6P:B+]*}TO{%_20LSru6H#m0CR@S1mh<?e)i!e^%5]%x' );
/**#@-*/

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
