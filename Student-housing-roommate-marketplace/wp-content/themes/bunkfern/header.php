<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preload" href="<?=bk_asset('dm-sans.woff2')?>" as="font" type="font/woff2" crossorigin>
<?php wp_head(); ?>
</head>
<?php $habits=is_user_logged_in() && bk_market() ? (array)bf_umeta(get_current_user_id(),'habits') : []; ?>
<body <?php body_class(); ?> data-habits="<?=esc_attr(implode(',',$habits))?>">
<?php wp_body_open(); ?>
<a href="#main" class="skip">Skip to content</a>
<header class="top">
<div class="wrap topbar">
<a href="<?=esc_url(home_url('/'))?>" class="brand"><?=bk_logo(40)?><span>Roomivy</span></a>
<?php if(bk_market()): ?>
<nav id="menu" aria-label="Main menu">
<a class="<?=is_front_page()?'current':''?>" href="<?=bk_link()?>#results">Find rooms</a>
<a class="<?=is_page('roommates')?'current':''?>" href="<?=bk_link('roommates')?>">Find roommates</a>
<a class="<?=is_page('how-it-works')?'current':''?>" href="<?=bk_link('how-it-works')?>">How it works</a>
<a class="<?=is_page('compare')?'current':''?>" href="<?=bk_link('compare')?>">Compare</a>
<?php if(!is_user_logged_in()): ?><a class="compact-link" href="<?=bk_link('login')?>">Log in</a><?php endif; ?>
<?php if(!is_user_logged_in() || bf_is('host')): ?><a class="compact-link" href="<?=is_user_logged_in()?bk_link('account').'#list-room':esc_url(add_query_arg('role','host',bf_url('join')))?>">List a room</a><?php endif; ?>
</nav>
<div class="actions">
<?php if(!is_user_logged_in() || bf_is('host')): ?><a class="host-link" href="<?=is_user_logged_in()?bk_link('account').'#list-room':esc_url(add_query_arg('role','host',bf_url('join')))?>"><?=bk_icon('plus',18)?>List a room</a><?php endif; ?>
<a class="saved-link" href="<?=bk_link('saved')?>" aria-label="Saved rooms"><?=bk_icon('heart',20)?><span class="count" hidden></span></a>
<?php if(is_user_logged_in()): ?>
<a class="btn small" href="<?=bk_link('account')?>"><?=bk_avatar(get_current_user_id(),26)?>My account</a>
<?php else: ?>
<a class="login-link" href="<?=bk_link('login')?>">Log in</a><a class="btn small" href="<?=bk_link('join')?>">Sign up</a>
<?php endif; ?>
<button class="hamburger" aria-label="Open menu" aria-controls="menu" aria-expanded="false"><?=bk_icon('menu')?></button>
</div>
<?php endif; ?>
</div>
</header>
<main id="main">
<div class="wrap"><?php bk_notices(); ?></div>
