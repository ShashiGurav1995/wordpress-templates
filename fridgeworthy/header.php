<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.add('js')</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'fridgeworthy' ); ?></a>
<header class="site-head"><div class="wrap">
	<?php frw_brand(); ?>
	<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav"><span></span><span class="screen-reader-text"><?php esc_html_e( 'Menu', 'fridgeworthy' ); ?></span></button>
	<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Main', 'fridgeworthy' ); ?>"><?php frw_nav(); ?><div class="head-side"><?php frw_account_link(); frw_head_cta(); ?></div></nav>
</div></header>
