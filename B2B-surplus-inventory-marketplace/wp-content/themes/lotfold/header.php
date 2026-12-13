<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" href="<?=esc_url(get_theme_file_uri('assets/mark.svg'))?>">
<link rel="preload" href="<?=esc_url(get_theme_file_uri('assets/dm-sans.woff2'))?>" as="font" type="font/woff2" crossorigin>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); if(!defined('LF_PAGES')){echo '<p>Activate the Lotfold Market plugin to open this marketplace.</p>'; wp_footer(); echo '</body></html>';exit;} ?>
<a class="skip" href="#main">Skip to content</a>
<header class="site"><div class="wrap bar">
<?php lf_logo(); ?>
<nav id="nav" aria-label="Main navigation">
<details class="browse"><summary>Browse lots <?=lf_icon('chevron-down',16)?></summary>
<div class="drop">
<a href="<?=lf_link('marketplace')?>"><?=lf_icon('layout-grid')?> All lots</a>
<?php foreach(LF_CATEGORIES as $i=>$cat): ?>
<a href="<?=lf_link('marketplace',['sector'=>$cat])?>"><?=lf_icon(LF_ICONS[$i])?> <?=esc_html($cat)?></a>
<?php endforeach ?>
</div></details>
<a href="<?=lf_link('sellers')?>">Sellers</a>
<a href="<?=lf_link('how-it-works')?>">How it works</a>
<a class="mobile" href="<?=lf_link('sell')?>">Sell inventory</a>
<a class="mobile" href="<?=lf_link('pricing')?>">Pricing</a>
</nav>
<div class="member">
<a href="<?=lf_link('sell')?>" class="sell"><?=lf_icon('package',19)?> Sell inventory</a>
<a href="<?=lf_link('saved')?>" aria-label="Saved lots" title="Saved lots" class="saved"><?=lf_icon('heart',22)?><i hidden></i></a>
<?php if(is_user_logged_in()): ?>
<a class="btn" href="<?=lf_link('account')?>"><?=lf_icon('circle-user-round',18)?> Account</a>
<?php else: ?>
<a href="<?=lf_link('log-in')?>">Log in</a>
<a class="btn" href="<?=lf_link('sign-up')?>">Sign up</a>
<?php endif; ?>
<button class="mobile icon" aria-label="Toggle navigation" aria-controls="nav" aria-expanded="false" id="toggle"><?=lf_icon('menu',24)?></button>
</div></div></header>
<main id="main">
<?php if($error=lf_get('lf_error')): ?><div class="wrap alert" role="alert"><?=esc_html($error)?></div><?php endif; ?>
