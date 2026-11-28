<?php
// Phase 1: create the WordPress tables in the (empty) wp_hearth_hollow_drink_shop database.
$hh_installing = true;
require __DIR__ . '/boot.php';
require_once ABSPATH . 'wp-admin/includes/upgrade.php';

if ( is_blog_installed() ) {
	echo "Already installed\n";
} else {
	$pass = trim( file_get_contents( __DIR__ . '/admin-pass.txt' ) );
	$r    = wp_install( 'Hearth & Hollow', 'shashi', 'admin@example.com', false, '', $pass );
	echo 'Installed, admin user id ' . $r['user_id'] . "\n";
}
update_option( 'siteurl', HH_URL );
update_option( 'home', HH_URL );
echo 'siteurl=' . get_option( 'siteurl' ) . "\n";
