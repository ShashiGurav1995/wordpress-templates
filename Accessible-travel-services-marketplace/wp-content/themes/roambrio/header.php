<!doctype html>
<html <?php language_attributes(); ?>><head>
<meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a href="#content" class="skip">Skip to main content</a>
<header><div class="wrap top">
<?php rb_logo(); if(function_exists('rb_url')){ $screen=rb_screen(); ?>
<nav class="nav" id="nav" aria-label="Main">
<a class="<?=in_array($screen,['home','activity','activities','host'])?'active':''?>" href="<?=esc_url(rb_url())?>">Explore</a>
<a class="<?=$screen==='booking'?'active':''?>" href="<?=esc_url(rb_url('booking'))?>">How it works</a>
<?php if(!is_user_logged_in()){ ?><button data-auth="host">Become a provider</button>
<?php }elseif(rb_is_host()){ ?><a href="<?=esc_url(rb_url('account',['tab'=>'profile']))?>">My listings</a>
<?php }else{ ?><a href="<?=esc_url(rb_url('pricing'))?>">Compare prices</a><?php } ?>
<a class="menu-saved" href="<?=esc_url(rb_url('saved'))?>">Saved services</a>
</nav>
<div class="userbar">
<a class="saved" aria-label="Saved services" href="<?=esc_url(rb_url('saved'))?>"><?=rb_icon('heart')?><span>Saved</span></a>
<?php if(is_user_logged_in()){ ?><a class="btn" href="<?=esc_url(rb_url('account'))?>">My account</a>
<?php }else{ ?><button data-auth="login">Log in</button><button data-auth="signup" class="btn">Sign up</button><?php } ?>
<button id="toggle" aria-expanded="false" aria-label="Menu" aria-controls="nav"><?=rb_icon('menu')?></button>
</div>
<?php } ?></div></header>
<div id="content" tabindex="-1"></div>
<?php if(function_exists('rb_url') && rb_get('notice')){ ?>
<div class="notice wrap between" role="status"><?=esc_html(rb_get('notice'))?><button data-dismiss aria-label="Dismiss"><?=rb_icon('x')?></button></div>
<?php } ?>
