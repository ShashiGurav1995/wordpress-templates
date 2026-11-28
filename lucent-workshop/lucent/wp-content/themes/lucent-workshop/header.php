<!doctype html>
<html <?php language_attributes(); ?>><head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="utility-bar"><div class="wrap utility-inner"><span>Free shipping on creative orders over $85</span><div class="utility-links"><a href="<?php echo esc_url( home_url( '/order-tracking/' ) ); ?>">Track an order</a><a href="<?php echo esc_url( home_url( '/workshops/' ) ); ?>">Join a workshop</a></div></div></div>
<header class="site-header"><div class="wrap header-inner">
  <nav aria-label="Primary navigation"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'lucent_workshop_primary_fallback' ) ); ?></nav>
  <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Lucent Workshop home"><span class="brand-mark" aria-hidden="true"></span><span>Lucent</span></a>
  <div class="header-actions"><button class="header-button js-search-toggle" aria-label="Search"><svg viewBox="0 0 24 24"><circle cx="10.7" cy="10.7" r="6.7"/><path d="m16 16 4.3 4.3"/></svg></button><a class="header-button" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' ) ); ?>" aria-label="Account"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M4.5 21c.8-4.1 3.2-6.1 7.5-6.1s6.7 2 7.5 6.1"/></svg></a><a class="header-button" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>" aria-label="Shopping bag"><svg viewBox="0 0 24 24"><path d="M5.5 8.5h13l-1 12h-11l-1-12Z"/><path d="M8.5 9V6.5a3.5 3.5 0 0 1 7 0V9"/></svg><span class="cart-count"><?php echo esc_html( lucent_workshop_cart_count() ); ?></span></a><button class="header-button menu-toggle js-menu-toggle" aria-label="Open menu" aria-expanded="false"><svg viewBox="0 0 24 24"><path d="M3 7h18M3 12h18M3 17h18"/></svg></button></div>
</div><div class="mobile-nav js-mobile-nav"><div class="wrap"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'lucent_workshop_primary_fallback' ) ); ?></div></div></header>
<form class="site-search js-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" hidden><div class="wrap"><input type="search" name="s" placeholder="Search kits, tools, and creative ideas" aria-label="Search"><input type="hidden" name="post_type" value="product"><button type="submit">Search</button></div></form>
<main class="site-main">
