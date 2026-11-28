<?php if(!defined('ABSPATH'))exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e('Skip to content','fableboard'); ?></a>
<div class="notice"><?php echo fableboard_notice_message(); // phpcs:ignore -- escaped in function. ?></div>
<header class="header">
	<div class="wrap header-in">
		<div>
			<button class="menu" aria-label="<?php esc_attr_e('Open menu','fableboard'); ?>" aria-expanded="false" aria-controls="mobile-nav">☰</button>
			<nav class="nav" aria-label="<?php esc_attr_e('Primary','fableboard'); ?>"><?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'menu_class'=>'nav-menu','fallback_cb'=>'fableboard_menu')); ?></nav>
		</div>
		<a href="<?php echo esc_url(home_url('/')); ?>" class="brand" rel="home"><i class="logo-tile" aria-hidden="true"></i>fableboard</a>
		<div class="tools">
			<button class="tool search-toggle" type="button" aria-expanded="false" aria-controls="site-search"><?php esc_html_e('Search','fableboard'); ?></button>
			<a class="tool" href="<?php echo esc_url(function_exists('wc_get_page_permalink')?wc_get_page_permalink('myaccount'):wp_login_url()); ?>"><?php echo is_user_logged_in()?esc_html__('Account','fableboard'):esc_html__('Sign in','fableboard'); ?></a>
			<a class="cart" href="<?php echo esc_url(function_exists('wc_get_cart_url')?wc_get_cart_url():home_url('/')); ?>"><?php esc_html_e('Cart','fableboard'); ?> <span class="cart-count"><?php echo esc_html(fableboard_cart_count()); ?></span></a>
		</div>
	</div>
	<div class="search-panel" id="site-search" hidden><div class="wrap"><?php fableboard_search_form(); ?></div></div>
	<nav class="mobile-nav" id="mobile-nav" aria-label="<?php esc_attr_e('Mobile','fableboard'); ?>"><?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'menu_class'=>'nav-menu','fallback_cb'=>'fableboard_menu')); ?>
		<ul class="nav-menu mobile-extra"><li><a href="<?php echo esc_url(function_exists('wc_get_page_permalink')?wc_get_page_permalink('myaccount'):wp_login_url()); ?>"><?php esc_html_e('My account','fableboard'); ?></a></li></ul>
	</nav>
</header>
<main id="content">
