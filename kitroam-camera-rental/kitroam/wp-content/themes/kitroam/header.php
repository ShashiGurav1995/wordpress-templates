<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
    <div class="wrap navbar">
        <?php kr_brand(); ?>
        <nav id="menu" aria-label="Main">
            <details class="browse"><summary>Browse gear <?=kr_icon('chevron-down',16)?></summary>
                <div class="drop"><a href="<?=esc_url(kr_url('explore'))?>">All gear</a>
                <?php foreach(KR_TYPES as $cat): ?><a href="<?=esc_url(kr_url('explore',['gear_type'=>$cat]))?>"><?=$cat?></a><?php endforeach;?>
                </div>
            </details>
            <a href="<?=esc_url(kr_url('how'))?>">How it works</a>
            <a class="list-link" href="<?=esc_url(kr_url('list-gear'))?>">List your gear <?=kr_icon('arrow-up-right',17)?></a>
            <?php if(is_user_logged_in()):?>
                <a class="mobile-only" href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a>
            <?php else: ?><a href="<?=esc_url(kr_url('login'))?>" class="mobile-only">Log in</a><?php endif;?>
        </nav>
        <a class="saved-link" aria-label="Saved gear" href="<?=esc_url(kr_url('saved'))?>"><?=kr_icon('heart',23)?></a>
        <?php if(is_user_logged_in()): ?>
            <a class="btn black" href="<?=esc_url(kr_url('account'))?>">My account</a>
        <?php else: ?>
            <a class="login-link" href="<?=esc_url(kr_url('login'))?>">Log in</a>
            <a class="btn black" href="<?=esc_url(kr_url('join'))?>">Sign up</a>
        <?php endif;?>
        <button class="mobile-only bare" type="button" aria-label="Toggle navigation" aria-controls="menu" aria-expanded="false" id="hamburger"><?=kr_icon('menu',24)?></button>
    </div>
</header>
<main id="main">
<?php if(kr_get('notice')): ?><div class="wrap notice" role="status"><?=esc_html(kr_get('notice'))?></div><?php endif; ?>
