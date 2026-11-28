<?php
// Phase 2: theme + plugins.
require __DIR__ . '/boot.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';

switch_theme( 'hearth-hollow' );
echo 'theme=' . get_option( 'template' ) . "\n";
foreach ( array( 'woocommerce/woocommerce.php', 'hearth-hollow-core/hearth-hollow-core.php' ) as $p ) {
	$r = activate_plugin( $p );
	echo $p . ': ' . ( is_wp_error( $r ) ? 'ERROR ' . $r->get_error_message() : 'active' ) . "\n";
}
deactivate_plugins( array( 'hello.php' ) );
