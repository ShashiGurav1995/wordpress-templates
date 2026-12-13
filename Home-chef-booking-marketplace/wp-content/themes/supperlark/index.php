<!DOCTYPE html>
<html <?php language_attributes() ?>>
<head><meta charset="<?php bloginfo('charset')?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head() ?></head>
<body <?php body_class() ?>><?php wp_body_open();
if(!defined('SLK_PAGES')){ ?>
<main class="wrap section"><?php slt_brand()?><h1>Supperlark</h1><p>Activate the Supperlark Market plugin to open the marketplace.</p></main>
<?php wp_footer(); echo '</body></html>';return;}
$member=is_user_logged_in();
$uid=get_current_user_id();
$unread=$member?slk_unread_total($uid):0;
$chef_view=$member && slk_is_chef();
$nav=['chefs'=>'Find a chef','how-it-works'=>'How it works','pricing'=>'Prices','compare'=>'Chef vs catering'];
?>
<a class="skip" href="#main">Skip to content</a>
<header class="header" id="top"><div class="wrap bar">
<?php slt_brand()?>
<nav id="nav" aria-label="Main">
<?php foreach($nav as $slug=>$label):?><a href="<?=esc_url(slk_url($slug))?>" <?=is_page($slug)?'aria-current="page"':''?>><?=esc_html($label)?></a><?php endforeach?>
<?php if(!$member):?>
<a class="only-mobile" href="<?=esc_url(slk_url('cook-with-us'))?>">Cook with us</a>
<a class="only-mobile" href="<?=esc_url(slk_url('login'))?>">Log in</a>
<?php endif?>
</nav>
<div class="tools">
<a class="icon-link saved-link" href="<?=esc_url(slk_url('saved'))?>" aria-label="Saved menus"><?=slt_icon('heart',21)?></a>
<?php if($member):?>
<?php if($chef_view):?><a class="text-link only-wide" href="<?=esc_url(slk_url('account',['tab'=>'menus']))?>">My menus</a><?php endif?>
<a class="btn" href="<?=esc_url(slk_url('account'))?>"><?=slt_icon('message-circle',18)?>Inbox<?php if($unread):?><span class="count" aria-label="<?=(int)$unread?> unread"><?=(int)$unread?></span><?php endif?></a>
<?php else:?>
<a class="text-link only-wide" href="<?=esc_url(slk_url('cook-with-us'))?>">Cook with us</a>
<a class="text-link only-wide" href="<?=esc_url(slk_url('login'))?>">Log in</a>
<a class="btn" href="<?=esc_url(slk_url('join'))?>">Sign up</a>
<?php endif?>
<button class="icon-link only-mobile" aria-expanded="false" aria-controls="nav" id="toggle" aria-label="Menu"><?=slt_icon('menu',24)?></button>
</div></div></header>
<main id="main">
<?php
if(isset($GLOBALS['slk_notice']))echo '<div class="wrap"><p class="notice" role="alert">'.slt_icon('info',18).esc_html($GLOBALS['slk_notice']).'</p></div>';
if(is_front_page() || is_page(['chefs','saved']))require __DIR__.'/browse.php';
elseif(is_singular('slk_menu'))require __DIR__.'/menu.php';
elseif(is_author() && !is_404())require __DIR__.'/chef-profile.php';
elseif(is_page(['join','login','account']))require __DIR__.'/workspace.php';
else require __DIR__.'/guides.php';
?>
</main>
<footer class="footer"><div class="wrap">
<div class="foot">
<div class="foot-brand"><?php slt_brand()?><p>Independent home chefs cooking in Chicago kitchens. Prices in US dollars per guest.</p></div>
<div><h2>Guests</h2><a href="<?=esc_url(slk_url('chefs'))?>">Find a home chef</a><a href="<?=esc_url(slk_url('pricing'))?>">Private chef prices</a><a href="<?=esc_url(slk_url('reviews'))?>">Guest reviews</a><a href="<?=esc_url(slk_url('saved'))?>">Saved menus</a></div>
<div><h2>Chefs</h2><a href="<?=esc_url(slk_url('cook-with-us'))?>">Cook with Supperlark</a><a href="<?=esc_url(slk_url($member?'account':'join',$member?['tab'=>'menus']:['role'=>'chef']))?>"><?=$member?'Manage menus':'Create a chef account'?></a></div>
<div><h2>Learn</h2><a href="<?=esc_url(slk_url('how-it-works'))?>">How booking works</a><a href="<?=esc_url(slk_url('compare'))?>">Private chef vs catering</a><a href="<?=esc_url(slk_url('pricing').'#cuisines')?>">Prices by cuisine</a></div>
</div>
<div class="foot-legal">
<small>© <?=esc_html(wp_date('Y'))?> Supperlark. Chefs are independent and set their own menus and prices.</small>
<?php if(slk_posts('menu',['meta_key'=>'_slk_sample','meta_value'=>1,'numberposts'=>1,'fields'=>'ids'])):?><small>Demo site: sample chefs, menus, ratings and reviews are fictional.</small><?php endif?>
</div>
</div></footer>
<?php wp_footer()?></body></html>
