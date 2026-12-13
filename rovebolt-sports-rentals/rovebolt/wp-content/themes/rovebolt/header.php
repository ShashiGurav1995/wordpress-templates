<!doctype html><html <?php language_attributes();?>><head>
<meta charset="<?php bloginfo('charset');?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preload" href="<?=rv_asset('inter.woff2')?>" as="font" type="font/woff2" crossorigin>
<?php wp_head();?></head>
<body <?php body_class();?>>
<?php wp_body_open();?>
<a href="#main" class="skip">Skip to content</a>
<header class="wrap top">
<a class="brand" href="<?=esc_url(home_url('/'))?>"><img src="<?=rv_asset('bolt.svg')?>" alt="">Rovebolt</a>
<?php if(function_exists('rb_types')): ?>
<nav class="nav" id="menu">
<a href="<?=rv_link()?>#gear">Browse gear</a>
<a href="<?=rv_link('booking')?>">How it works</a>
<a href="<?=rv_link('rental-prices')?>">Pricing</a>
<?php if(!is_user_logged_in() || rb_owner()): ?><a class="list-link" href="<?=is_user_logged_in()?rv_link('account').'#inventory':rv_link('join').'?role=owner'?>"><?=rv_icon('plus',18)?>List your gear</a><?php endif;?>
</nav>
<div class="actions">
<a class="saved" title="Saved gear" aria-label="Saved gear" href="<?=rv_link('saved')?>"><?=rv_icon('heart',23)?></a>
<?php if(is_user_logged_in()):?><a class="btn" href="<?=rv_link('account')?>">My account</a>
<?php else:?><a href="<?=rv_link('login')?>">Log in</a><a class="btn" href="<?=rv_link('join')?>">Sign up</a><?php endif;?>
<button class="mobile" aria-label="Toggle menu" aria-expanded="false" aria-controls="menu"><?=rv_icon('menu',22)?></button>
</div>
<?php endif;?></header>
<main id="main"><?php rv_notices();?>
