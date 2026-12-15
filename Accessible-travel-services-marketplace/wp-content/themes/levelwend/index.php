<!DOCTYPE html>
<html <?php language_attributes() ?>>
<head><meta charset="<?php bloginfo('charset')?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head() ?></head>
<body <?php body_class() ?>><?php wp_body_open();
if(!defined('LVW_PAGES')){ ?>
<main class="wrap section"><?php lvt_brand()?><h1>Levelwend</h1><p>Activate the Levelwend Market plugin to open the marketplace.</p></main>
<?php wp_footer(); echo '</body></html>';return;}
$member=is_user_logged_in();
$uid=get_current_user_id();
$unread=$member?lvw_unread_total($uid):0;
$current=fn($slug)=>is_page($slug)?'aria-current="page"':'';
$nav=['services'=>'Find services','destinations'=>'Destinations','compare'=>'Compare','prices'=>'Prices','reviews'=>'Reviews'];
?>
<a class="skip" href="#main">Skip to content</a>
<header class="header"><div class="wrap bar">
<?php lvt_brand()?>
<nav id="nav" aria-label="Main">
<?php foreach($nav as $slug=>$label):?><a href="<?=esc_url(lvw_url($slug))?>" <?=$current($slug)?>><?=esc_html($label)?></a><?php endforeach?>
<a class="nav-cta" href="<?=esc_url(lvw_url('list-your-service'))?>" <?=$current('list-your-service')?>>List your service</a>
<?php if(!$member):?><a class="only-mobile" href="<?=esc_url(lvw_url('login'))?>">Log in</a><?php endif?>
</nav>
<div class="tools">
<a class="icon-link saved-link" href="<?=esc_url(lvw_url('saved'))?>" aria-label="Saved services"><?=lvt_icon('heart',22)?></a>
<?php if($member):?>
<a class="btn small" href="<?=esc_url(lvw_url('account'))?>"><?=lvt_icon('message-circle',18)?><span class="only-wide">Trips &amp; messages</span><span class="only-narrow">Account</span><?php if($unread):?><span class="count" aria-label="<?=(int)$unread?> unread"><?=(int)$unread?></span><?php endif?></a>
<?php else:?>
<a class="text-link only-wide" href="<?=esc_url(lvw_url('login'))?>">Log in</a>
<a class="btn small" href="<?=esc_url(lvw_url('join'))?>">Sign up</a>
<?php endif?>
<button class="icon-link only-mobile" aria-expanded="false" aria-controls="nav" id="toggle"><?=lvt_icon('menu',24)?><span class="sr">Menu</span></button>
</div></div></header>
<main id="main">
<?php
if(isset($GLOBALS['lvw_notice']))echo '<div class="wrap"><p class="notice" role="alert">'.lvt_icon('info',20).esc_html($GLOBALS['lvw_notice']).'</p></div>';
if(is_front_page())require __DIR__.'/parts/landing.php';
elseif(is_page(['services','saved']))require __DIR__.'/parts/browse.php';
elseif(is_singular('lvw_service'))require __DIR__.'/parts/service.php';
elseif(is_author() && !is_404())require __DIR__.'/parts/provider.php';
elseif(is_page(['join','login','account']))require __DIR__.'/parts/account.php';
else require __DIR__.'/parts/guides.php';
?>
</main>
<div class="compare-tray" id="compare-tray" hidden>
    <div class="wrap tray-inner">
        <div class="tray-items" id="tray-items"></div>
        <p class="tray-text" id="tray-text" aria-live="polite"></p>
        <button type="button" class="text-link" id="tray-clear">Clear</button>
        <a class="btn" id="tray-go" href="<?=esc_url(lvw_url('compare'))?>"><?=lvt_icon('scale',18)?>Compare</a>
    </div>
</div>
<footer class="footer"><div class="wrap">
<div class="foot">
<div class="foot-brand"><?php lvt_brand('brand light')?><p>Accessible travel services across the UK, with measured access details, checked providers and reviews that rate access accuracy. Prices in pounds sterling. Pay providers directly.</p></div>
<div><h2>Travel</h2><a href="<?=esc_url(lvw_url('services'))?>">Find services</a><a href="<?=esc_url(lvw_url('destinations'))?>">Destinations</a><a href="<?=esc_url(lvw_url('providers'))?>">Providers</a><a href="<?=esc_url(lvw_url('saved'))?>">Saved services</a></div>
<div><h2>Decide</h2><a href="<?=esc_url(lvw_url('prices'))?>">Price guide</a><a href="<?=esc_url(lvw_url('compare'))?>">Compare services</a><a href="<?=esc_url(lvw_url('reviews'))?>">Traveller reviews</a><a href="<?=esc_url(lvw_url('how-booking-works'))?>">How booking works</a></div>
<div><h2>Providers</h2><a href="<?=esc_url(lvw_url('list-your-service'))?>">List your service</a><a href="<?=esc_url(lvw_url('join',['role'=>'provider']))?>">Create a provider account</a><a href="<?=esc_url(lvw_url('account'))?>">My account</a></div>
</div>
<div class="foot-legal">
<small>© <?=esc_html(wp_date('Y'))?> Levelwend. Providers are independent businesses. They set their own prices and are responsible for their services and access information.</small>
<?php if(lvw_posts('service',['meta_key'=>'_lvw_sample','meta_value'=>1,'numberposts'=>1,'fields'=>'ids'])):?><small>Demo site: sample providers, services, ratings and reviews are fictional. Photos are credited in the plugin’s samples folder.</small><?php endif?>
</div>
</div></footer>
<?php wp_footer()?></body></html>
