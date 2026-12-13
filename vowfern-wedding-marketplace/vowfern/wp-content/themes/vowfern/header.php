<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="sitehead">
<div class="wrap topline">
<?php vf_logo(); if(function_exists('vf_url')){ ?>
<nav class="nav" id="nav">
<details class="drop"><summary>Find vendors <?=vf_icon('chevron-down')?></summary><div class="menu">
<a href="<?=esc_url(vf_url())?>"><?=vf_icon('layout-grid')?>All vendors</a>
<?php foreach(vf_categories() as $name=>$icon){ ?><a href="<?=esc_url(vf_url('vendors',['category'=>$name]))?>"><?=vf_icon($icon)?><?=esc_html($name)?></a><?php } ?>
</div></details>
<a href="<?=esc_url(vf_url('booking'))?>">How it works</a>
<details class="drop"><summary>Planning tools <?=vf_icon('chevron-down')?></summary><div class="menu">
<a href="<?=esc_url(vf_url('pricing'))?>"><?=vf_icon('list-checks')?>Compare pricing</a>
<a href="<?=esc_url(vf_url('reviews'))?>"><?=vf_icon('star')?>Vendor reviews</a>
<a href="<?=esc_url(vf_url('saved'))?>"><?=vf_icon('heart')?>Saved vendors</a>
</div></details>
<?php if(!is_user_logged_in()){ ?><button class="mobile" data-auth="provider">Become a vendor</button><button class="mobile" data-auth="login">Log in</button><?php } ?>
</nav>
<div class="actions">
<?php if(!is_user_logged_in()){ ?><button class="business desktop" data-auth="provider">Become a vendor</button><?php } ?>
<a class="saved" aria-label="Saved vendors" href="<?=esc_url(vf_url('saved'))?>"><?=vf_icon('heart')?></a>
<?php if(is_user_logged_in()){ ?><a class="btn" href="<?=esc_url(vf_url('account'))?>">My account</a><?php }else{ ?>
<button class="desktop" data-auth="login">Log in</button>
<button class="btn" data-auth="signup">Sign up</button>
<?php } ?>
<button id="toggle" aria-label="Menu" aria-expanded="false" aria-controls="nav" class="mobile"><?=vf_icon('menu')?></button>
</div>
<?php } ?>
</div>
</header>
<?php if(function_exists('vf_url') && vf_get('notice')){ ?><div class="notice" role="status"><?=esc_html(vf_get('notice'))?><button data-dismiss aria-label="Dismiss"><?=vf_icon('x')?></button></div><?php } ?>
