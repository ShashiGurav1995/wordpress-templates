<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content">Skip to content</a>
<div class="notice">Free shipping on orders over $60 · <a href="<?php echo esc_url( home_url( '/#shop' ) ); ?>">Find your next favourite</a></div>
<header class="header">
	<div class="wrap header-in">
		<div>
			<button class="menu" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-nav">☰</button>
			<nav class="nav" aria-label="Primary"><?php fableboard_nav(); ?></nav>
		</div>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand" aria-label="Fableboard home"><i class="logo-tile"></i>fableboard</a>
		<div class="tools">
			<a class="tool search-toggle" href="<?php echo esc_url( add_query_arg( array( 's' => '', 'post_type' => 'product' ), home_url( '/' ) ) ); ?>" aria-expanded="false" aria-controls="site-search">Search</a>
			<a class="tool" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() ); ?>"><?php echo is_user_logged_in() ? 'Account' : 'Sign in'; ?></a>
			<a class="cart" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>">Cart <span class="cart-count"><?php echo esc_html( fableboard_cart_count() ); ?></span></a>
		</div>
	</div>
	<div class="search-bar" id="site-search" hidden><div class="wrap"><?php echo fableboard_search_form(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div></div>
	<nav class="mobile-nav" id="mobile-nav" aria-label="Mobile">
		<?php fableboard_nav(); ?>
		<?php echo fableboard_search_form( 'mobile-search-input' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<p class="mobile-links"><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() ); ?>">My account</a></p>
	</nav>
</header>
<main id="content">
