<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<div class="bar">Small-batch objects, made close to home · <a href="<?php echo esc_url( mossmorrow_shop_url() ); ?>">Explore new work</a> · Free US shipping over $75</div>
<header class="header">
	<div class="wrap header-in">
		<div>
			<button class="toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-nav">☰</button>
			<nav class="nav" aria-label="Main"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav-menu', 'depth' => 1, 'fallback_cb' => 'mossmorrow_menu' ) ); ?></nav>
		</div>
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Mossmorrow Market home"><i class="house" aria-hidden="true"></i>mossmorrow</a>
		<div class="tools">
			<button class="search-toggle" type="button" aria-expanded="false" aria-controls="site-search">Search</button>
			<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() ); ?>"><?php echo is_user_logged_in() ? 'Account' : 'Sign in'; ?></a>
			<a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#' ); ?>">Bag <span class="count cart-count"><?php echo esc_html( mossmorrow_count() ); ?></span></a>
		</div>
	</div>
	<div class="search-panel" id="site-search" hidden>
		<form class="wrap search-form-mm" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="mm-search">Search the market</label>
			<input id="mm-search" type="search" name="s" placeholder="Search jugs, rugs, candles, makers…" value="<?php echo esc_attr( get_search_query() ); ?>">
			<?php if ( class_exists( 'WooCommerce' ) ) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
			<button type="submit">Search</button>
		</form>
	</div>
	<nav class="mobile-nav" id="mobile-nav" aria-label="Mobile"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav-menu', 'depth' => 1, 'fallback_cb' => 'mossmorrow_menu' ) ); ?></nav>
</header>
<main id="main">
