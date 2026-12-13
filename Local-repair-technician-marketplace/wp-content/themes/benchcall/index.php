<!DOCTYPE html>
<html <?php language_attributes() ?>>
<head><meta charset="<?php bloginfo('charset')?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head() ?></head>
<body <?php body_class() ?>><?php wp_body_open();
if(!defined('BCL_PAGES')){ ?>
<main class="wrap section"><?php bct_brand()?><h1>Benchcall</h1><p>Activate the Benchcall Market plugin to open the marketplace.</p></main>
<?php wp_footer(); echo '</body></html>';return;}
$member=is_user_logged_in();
$uid=get_current_user_id();
$unread=$member?bcl_unread_total($uid):0;
$tech_view=$member && bcl_is_tech();
$nav=['repairs'=>'Find a tech','pricing'=>'Repair prices','how-it-works'=>'How it works','compare'=>'Compare options'];
?>
<a class="skip" href="#main">Skip to content</a>
<header class="header" id="top"><div class="wrap bar">
<?php bct_brand()?>
<nav id="nav" aria-label="Main">
<?php foreach($nav as $slug=>$label):?><a href="<?=esc_url(bcl_url($slug))?>" <?=is_page($slug)?'aria-current="page"':''?>><?=esc_html($label)?></a><?php endforeach?>
<?php if(!$member):?>
<a class="only-mobile" href="<?=esc_url(bcl_url('fix-with-us'))?>">Fix with us</a>
<a class="only-mobile" href="<?=esc_url(bcl_url('login'))?>">Log in</a>
<?php endif?>
</nav>
<div class="tools">
<a class="icon-link saved-link" href="<?=esc_url(bcl_url('saved'))?>" aria-label="Saved repairs"><?=bct_icon('heart',21)?></a>
<?php if($member):?>
<?php if($tech_view):?><a class="text-link only-wide" href="<?=esc_url(bcl_url('account',['tab'=>'listings']))?>">My listings</a><?php endif?>
<a class="btn" href="<?=esc_url(bcl_url('account'))?>"><?=bct_icon('message-circle',18)?>Jobs<?php if($unread):?><span class="count" aria-label="<?=(int)$unread?> unread"><?=(int)$unread?></span><?php endif?></a>
<?php else:?>
<a class="text-link only-wide" href="<?=esc_url(bcl_url('fix-with-us'))?>">Fix with us</a>
<a class="text-link only-wide" href="<?=esc_url(bcl_url('login'))?>">Log in</a>
<a class="btn" href="<?=esc_url(bcl_url('join'))?>">Sign up</a>
<?php endif?>
<button class="icon-link only-mobile" aria-expanded="false" aria-controls="nav" id="toggle" aria-label="Menu"><?=bct_icon('menu',24)?></button>
</div></div></header>
<main id="main">
<?php
if(isset($GLOBALS['bcl_notice']))echo '<div class="wrap"><p class="notice" role="alert">'.bct_icon('circle-alert',18).esc_html($GLOBALS['bcl_notice']).'</p></div>';
if(is_front_page() || is_page(['repairs','saved']))require __DIR__.'/browse.php';
elseif(is_singular('bcl_service'))require __DIR__.'/listing.php';
elseif(is_author() && !is_404())require __DIR__.'/tech-profile.php';
elseif(is_page(['join','login','account']))require __DIR__.'/workspace.php';
else require __DIR__.'/guides.php';
?>
</main>
<footer class="footer"><div class="wrap">
<div class="foot">
<div class="foot-brand"><?php bct_brand()?><p>Independent repair technicians working across Austin. Prices in US dollars per device. Fix it before you replace it.</p></div>
<div><h2>Customers</h2><a href="<?=esc_url(bcl_url('repairs'))?>">Find a repair technician</a><a href="<?=esc_url(bcl_url('pricing'))?>">Repair prices</a><a href="<?=esc_url(bcl_url('reviews'))?>">Customer reviews</a><a href="<?=esc_url(bcl_url('saved'))?>">Saved repairs</a></div>
<div><h2>Technicians</h2><a href="<?=esc_url(bcl_url('fix-with-us'))?>">Fix with Benchcall</a><?php if(bcl_is_tech()):?><a href="<?=esc_url(bcl_url('account',['tab'=>'listings']))?>">Manage listings</a><?php elseif(!$member):?><a href="<?=esc_url(bcl_url('join',['role'=>'tech']))?>">Create a technician account</a><?php endif?></div>
<div><h2>Learn</h2><a href="<?=esc_url(bcl_url('how-it-works'))?>">How Benchcall works</a><a href="<?=esc_url(bcl_url('compare'))?>">Local repair vs mail-in vs DIY</a><a href="<?=esc_url(bcl_url('pricing').'#index')?>">Repair price index</a></div>
</div>
<div class="foot-legal">
<small>© <?=esc_html(wp_date('Y'))?> Benchcall. Technicians are independent and set their own prices, hours and warranties.</small>
<?php if(bcl_posts('service',['meta_key'=>'_bcl_sample','meta_value'=>1,'numberposts'=>1,'fields'=>'ids'])):?><small>Demo site: sample technicians, listings, ratings, job counts and reviews are fictional.</small><?php endif?>
</div>
</div></footer>
<?php wp_footer()?></body></html>
