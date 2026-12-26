<?php
/**
 * Title: Header
 * Slug: nestweeks/header
 * Categories: nestweeks
 * Inserter: no
 */
?>
<!-- wp:group {"className":"top","layout":{"type":"default"}} -->
<div class="wp-block-group top"><!-- wp:group {"className":"top__in","layout":{"type":"default"}} -->
<div class="wp-block-group top__in"><!-- wp:nestweeks/brand /-->
<!-- wp:navigation {"overlayMenu":"mobile","ariaLabel":"Main","layout":{"type":"flex"}} -->
<!-- wp:navigation-link {"label":"Classes","url":"<?php echo esc_url( home_url( '/timetable/' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Teachers","url":"<?php echo esc_url( home_url( '/teachers/' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Prices","url":"<?php echo esc_url( home_url( '/prices/' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Compare","url":"<?php echo esc_url( home_url( '/compare/' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Guides","url":"<?php echo esc_url( home_url( '/guides/' ) ); ?>","kind":"custom"} /-->
<!-- /wp:navigation -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/timetable/' ) ); ?>">Book a class</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
