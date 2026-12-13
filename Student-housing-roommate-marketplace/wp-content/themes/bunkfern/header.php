<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preload" href="<?=bk_asset('sans.woff2')?>" as="font" type="font/woff2" crossorigin>
<?php wp_head(); ?>
</head>
<?php $habits=is_user_logged_in() && bk_market() ? (array)bf_umeta(get_current_user_id(),'habits') : []; ?>
<body <?php body_class(); ?> data-habits="<?=esc_attr(implode(',',$habits))?>">
<?php wp_body_open(); ?>
<a href="#main" class="skip">Skip to content</a>
<header class="top">
<div class="wrap topbar">
<a href="<?=esc_url(home_url('/'))?>" class="brand"><?=bk_logo(40)?><span>Bunkfern</span></a>
<?php if(bk_market()): ?>
<nav id="menu" aria-label="Main menu">
<a class="<?=is_front_page()?'current':''?>" href="<?=bk_link()?>#results">Find rooms</a>
<a class="<?=is_page('how-it-works')?'current':''?>" href="<?=bk_link('how-it-works')?>">How it works</a>
<a class="<?=is_page('room-prices')?'current':''?>" href="<?=bk_link('room-prices')?>">Prices</a>
<a class="<?=is_page('compare')?'current':''?>" href="<?=bk_link('compare')?>">Compare</a>
<?php if(!is_user_logged_in()): ?><a class="host-link" href="<?=esc_url(add_query_arg('role','host',bf_url('join')))?>">List your room</a><?php endif; ?>
</nav>
<div class="actions">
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
