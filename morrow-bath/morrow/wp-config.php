<?php
/**
 * WordPress configuration for Morrow Bath (local WAMP).
 *
 * @package WordPress
 */

// ** Database settings ** //
define( 'DB_NAME', 'wp_morrow_bath' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 */
define( 'AUTH_KEY',          'Pj.xp?0{_oM7,SvyVdG]FhL>@eubtSP+a*%2}OY}q1]3Db~Hjb+}zMZ:-<(+9q2.' );
define( 'SECURE_AUTH_KEY',   'C=X*@i*g?)NmO_byd(*BiMiZVV@o)re1udYsQ6|809#m{ZZP0SsE[ldH-F:BwrJ]' );
define( 'LOGGED_IN_KEY',     ')03.6K>G[!IJJh*hVs).J,EL[(4M=cz3u,*|KDdJOuGU4lE4-)pfD_%[A07K9sWy' );
define( 'NONCE_KEY',         'LBDvoi?7CYMtTlytr/fyhXR1c/9,0yFVLnK?dMxscm/rY]aX>ZoIxQ:/<@LJ[W8S' );
define( 'AUTH_SALT',         ']V^Cc^hT+2aVkAAavWS5KhO>truM2x2;x^;/w*>siZ^{4>oLIz_7dW9W0g@fihN)' );
define( 'SECURE_AUTH_SALT',  'uMfzT@}B-/0hvnb)uEP3eE:yvCo]%vb(w>>1oaSQ:5)oUld+}cO_SRut{|gK<hLk' );
define( 'LOGGED_IN_SALT',    'u#CA]WS42G_oLz0p)Fu8<VUEjxo^6AOW2YIM0rUvM)W)_pg8%bf(4*XN%F#VoC;[' );
define( 'NONCE_SALT',        'A7:alBauV_QfZij0xp%d6Y;O!0w(3o<U~Yi3**0n5TS%9FB:MQwc?!Q.6jP+s3-J' );
/**#@-*/

$table_prefix = 'wp_';

define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );      // wp-content/debug.log
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
define( 'FS_METHOD', 'direct' );

/* Add any custom values between this line and the "stop editing" line. */

/* That's all, stop editing! Happy publishing. */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
