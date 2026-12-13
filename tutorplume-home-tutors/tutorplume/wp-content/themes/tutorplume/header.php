<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preload" href="<?=pl_asset('sans.woff2')?>" as="font" type="font/woff2" crossorigin>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a href="#main" class="skip">Skip to content</a>
<header class="wrap top">
<a href="<?=esc_url(home_url('/'))?>" class="brand"><img src="<?=pl_asset('mark.svg')?>" width="47" height="45" alt="">Tutorplume</a>
<?php if(function_exists('tp_types')): ?>
<nav id="menu" aria-label="Main menu">
<a class="<?=is_front_page()?'current':''?>" href="<?=pl_link()?>">Find tutors</a>
<a class="<?=is_page('booking')?'current':''?>" href="<?=pl_link('booking')?>">How it works</a>
<?php if(!is_user_logged_in()): ?><a href="<?=pl_link('join')?>?role=teacher">Become a tutor</a><?php else: ?><a href="<?=pl_link('tutor-prices')?>">Compare prices</a><?php endif;?>
</nav>
<div class="actions">
<a class="saved" href="<?=pl_link('saved')?>" aria-label="Saved tutors"><?=pl_icon('heart',21)?><span>Saved</span></a>
<?php if(is_user_logged_in()): ?>
<a class="btn" href="<?=pl_link('account')?>">My account</a>
<?php else: ?>
<a href="<?=pl_link('login')?>">Log in</a><a class="btn" href="<?=pl_link('join')?>">Sign up</a>
<?php endif; ?>
<button class="hamburger" aria-label="Toggle navigation" aria-controls="menu" aria-expanded="false"><?=pl_icon('menu')?></button>
</div>
<?php endif; ?>
</header><main id="main" class="wrap">
<?php pl_notices(); ?>
