<?php
require __DIR__ . '/boot.php';
foreach ( get_posts( array( 'post_type' => 'attachment', 'meta_key' => '_hh_sku', 'fields' => 'ids', 'numberposts' => -1 ) ) as $id ) { wp_delete_attachment( $id, true ); }
echo "cleared
";
