<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); $home=esc_url(home_url('/')); ?>
<header>
<div class="wrap bar">
    <a class="brand" href="<?=$home?>"><img src="<?=esc_url(get_theme_file_uri('assets/mark.svg'))?>" width="44" height="40" alt="">Tavolune</a>
    <nav id="nav">
        <a href="<?=$home?>#explore" class="<?=is_front_page()?'active':''?>">Explore chefs</a>
        <button data-act="how">How it works</button>
        <button data-act="provider"><?=tv_is_chef()?'Chef dashboard':'Become a chef'?></button>
        <a class="mobile" href="<?=esc_url(tv_compare_link())?>">Compare prices</a>
        <?php if (!is_user_logged_in()): ?><button class="mobile" data-act="login">Log in</button><?php endif; ?>
    </nav>
    <div class="account">
        <a class="saved" href="<?=$home?>#saved" aria-label="Saved chefs"><?=tv_icon('heart')?><span>Saved</span></a>
        <?php if(is_user_logged_in()): ?>
            <button class="btn" data-act="inbox">My account</button>
        <?php else: ?>
            <button class="login" data-act="login">Log in</button>
            <button class="btn" data-act="signup">Sign up</button>
        <?php endif; ?>
        <button class="mobile" data-act="nav" aria-label="Navigation" aria-expanded="false"><?=tv_icon('menu')?></button>
    </div>
</div>
</header>
