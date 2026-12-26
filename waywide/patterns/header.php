<?php
/**
 * Title: Header
 * Slug: waywide/header
 * Categories: waywide
 * Inserter: no
 */
?>
<!-- wp:group {"align":"full","className":"site-head","layout":{"type":"constrained"}} --><div class="wp-block-group alignfull site-head">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} --><div class="wp-block-group alignwide">
<!-- wp:html -->
<p class="site-logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/logo.svg' ) ); ?>" alt="Waywide home" width="240" height="64"></a></p>
<!-- /wp:html -->
<!-- wp:navigation {"overlayMenu":"mobile","className":"site-nav"} --><!-- wp:navigation-link {"label":"Find a provider","url":"<?php echo esc_url( home_url( '/providers/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"My access card","url":"<?php echo esc_url( home_url( '/access-card/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"How we check","url":"<?php echo esc_url( home_url( '/how-we-check/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"Pricing","url":"<?php echo esc_url( home_url( '/pricing/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"For providers","url":"<?php echo esc_url( home_url( '/for-providers/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"My requests","url":"<?php echo esc_url( home_url( '/my-care/' ) ); ?>","kind":"custom","isTopLevelLink":true,"className":"menu-only"} /--><!-- /wp:navigation -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/my-care/' ) ); ?>">My requests</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div><!-- /wp:group -->
</div><!-- /wp:group -->
