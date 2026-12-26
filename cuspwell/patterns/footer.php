<?php
/**
 * Title: Footer
 * Slug: cuspwell/footer
 * Categories: cuspwell
 * Inserter: no
 */
?>
<!-- wp:group {"className":"foot","layout":{"type":"default"}} -->
<div class="wp-block-group foot"><!-- wp:group {"className":"foot__cols","layout":{"type":"default"}} -->
<div class="wp-block-group foot__cols"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group "><!-- wp:cuspwell/brand /-->
<!-- wp:paragraph -->
<p>Find a dentist, see the price range and book online.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group "><!-- wp:heading -->
<h2 class="wp-block-heading">Patients</h2>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/dentists/' ) ); ?>">Find a dentist</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/prices/' ) ); ?>">Price guide</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/compare/' ) ); ?>">Compare dentists</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/my-booking/' ) ); ?>">Open my booking</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group "><!-- wp:heading -->
<h2 class="wp-block-heading">Clinics</h2>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/for-dentists/' ) ); ?>">List your clinic</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/workspace/' ) ); ?>">Staff workspace</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group "><!-- wp:heading -->
<h2 class="wp-block-heading">Read</h2>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/guides/' ) ); ?>">Guides</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>">How reviews work</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>">Privacy</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"foot__legal","layout":{"type":"default"}} -->
<div class="wp-block-group foot__legal"><!-- wp:paragraph -->
<p>Cuspwell helps you find and book dental care. It does not give medical advice. In an emergency, call <?php echo esc_html( cuspwell_word( 'emergency' ) ); ?>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
