<?php if ( ! defined( 'ABSPATH' ) ) exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'hearth-hollow' ); ?></a>
<div class="announcement">Free shipping on orders $45+ &middot; Roasted and packed fresh each week &middot; <a href="<?php echo esc_url( hearth_hollow_page_url( 'subscriptions' ) ); ?>">Subscribe &amp; save 10%</a></div>
<header class="site-header">
	<div class="wrap header-main">
		<div>
			<button class="icon-btn menu-toggle" type="button" aria-label="<?php esc_attr_e( 'Open menu', 'hearth-hollow' ); ?>" aria-expanded="false" aria-controls="mobile-nav"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>
			<nav class="primary-menu" aria-label="<?php esc_attr_e( 'Primary navigation', 'hearth-hollow' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav-menu', 'fallback_cb' => 'hearth_hollow_menu_fallback' ) ); ?></nav>
		</div>
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Hearth and Hollow home', 'hearth-hollow' ); ?>"><i class="brand-mark" aria-hidden="true"></i>Hearth &amp; Hollow</a>
		<div class="header-tools">
			<button class="icon-btn search-toggle" type="button" aria-label="<?php esc_attr_e( 'Search', 'hearth-hollow' ); ?>" aria-expanded="false" aria-controls="header-search"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg></button>
			<a class="icon-btn account-link" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() ); ?>" aria-label="<?php esc_attr_e( 'Account', 'hearth-hollow' ); ?>"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 21c.6-3.9 2.9-6 7-6s6.4 2.1 7 6"/></svg></a>
			<a class="icon-btn" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Cart', 'hearth-hollow' ); ?>"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.2 11.1a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 1.9-1.4L21 8H7"/><circle cx="10" cy="21" r="1"/><circle cx="18" cy="21" r="1"/></svg></a>
			<span class="cart-count"><?php echo esc_html( hearth_hollow_cart_count() ); ?></span>
		</div>
	</div>
	<div class="header-search" id="header-search" hidden><div class="wrap"><?php hearth_hollow_search_form( 'hh-header-search' ); ?></div></div>
	<nav class="mobile-nav" id="mobile-nav" aria-label="<?php esc_attr_e( 'Mobile navigation', 'hearth-hollow' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav-menu', 'fallback_cb' => 'hearth_hollow_menu_fallback' ) ); ?><ul class="mobile-extra"><li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() ); ?>"><?php esc_html_e( 'My account', 'hearth-hollow' ); ?></a></li><li><a href="<?php echo esc_url( hearth_hollow_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'hearth-hollow' ); ?></a></li></ul></nav>
</header>
<main class="site-main" id="content">
