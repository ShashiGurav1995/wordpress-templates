<!doctype html>
<html <?php language_attributes(); ?>><head>
<meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<header class="wrap top">
<?php bow_logo(); ?>
<nav id="links">
<details class="browse"><summary>Explore gifts <?=bow_icon('down',15)?></summary>
<div class="menu"><?php foreach([''=>'All gifts']+BF_CATS as $key=>$name): ?>
<a href="<?=bow_link('gifts',$key?['kind'=>$key]:[])?>"><?=bow_icon($key?:'all',19)?> <?=esc_html($name)?></a>
<?php endforeach; ?></div></details>
<a href="<?=bow_link('suppliers')?>">Suppliers</a>
<a href="<?=bow_link('how-it-works')?>">How it works</a>
<a class="mobile" href="<?=bow_sell_url()?>"><?=bf_seller()?'List a gift':'Sell on Bowfolk'?></a>
<?php if(!is_user_logged_in()): ?><a class="mobile" href="<?=bow_link('login')?>">Log in</a><?php endif; ?>
</nav>
<div class="tools">
<?php if(!is_user_logged_in() || bf_seller()): ?><a class="sell" href="<?=is_user_logged_in()?bow_link('list-a-gift'):bow_link('join',['role'=>'seller'])?>"><?=is_user_logged_in()?'List a gift':'Sell on Bowfolk'?></a><?php endif; ?>
<a class="saved" href="<?=bow_link('saved')?>" aria-label="Saved gifts"><?=bow_icon('heart',23)?></a>
<?php if(is_user_logged_in()): ?><a class="btn" href="<?=bow_link('account')?>">My account</a>
<?php else: ?><a class="login" href="<?=bow_link('login')?>">Log in</a><a class="btn" href="<?=bow_link('join')?>">Sign up</a><?php endif; ?>
<button type="button" class="mobile" aria-controls="links" aria-expanded="false" aria-label="Menu"><?=bow_icon('menu',24)?></button>
</div></header>
<main class="wrap">
<?php if(bf_read('error')): ?><div role="alert" class="notice"><?=esc_html(bf_read('error'))?></div><?php endif; ?>
<?php if(bf_read('notice')==='submitted'): ?><div class="notice">Submitted for admin review.</div><?php endif; ?>
