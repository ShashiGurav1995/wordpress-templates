<!DOCTYPE html>
<html <?php language_attributes() ?>>
<head><meta charset="<?php bloginfo('charset')?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head() ?></head>
<body <?php body_class() ?>><?php wp_body_open();
if(!defined('LWK_PAGES')){ ?>
<main class="wrap section"><?php lwt_brand()?><h1>Larderwick</h1><p>Activate the Larderwick Market plugin to open the marketplace.</p></main>
<?php wp_footer(); echo '</body></html>';return;}
$member=is_user_logged_in();
$uid=get_current_user_id();
$unread=$member?lwk_unread_total($uid):0;
$current=fn($slug)=>is_page($slug)?'aria-current="page"':'';
$nav=['shop'=>'Shop','tastings'=>'Tastings','makers'=>'Makers','prices'=>'Price guide','wholesale'=>'For shops'];
?>
<a class="skip" href="#main">Skip to content</a>
<header class="header"><div class="wrap bar">
<?php lwt_brand()?>
<?php if(!is_front_page()):?>
<form class="mini-search" role="search" action="<?=esc_url(lwk_url('shop'))?>">
    <label class="sr" for="top-q">Search food, makers or towns</label>
    <?=lwt_icon('search',18)?><input id="top-q" name="q" type="search" value="<?=esc_attr(lwk_query('q'))?>" placeholder="Search jam, kimchi, a maker or a town">
</form>
<?php endif?>
<nav id="nav" aria-label="Main">
<?php foreach($nav as $slug=>$label):?><a href="<?=esc_url(lwk_url($slug))?>" <?=$current($slug)?>><?=esc_html($label)?></a><?php endforeach?>
<?php if(!$member):?>
<a class="only-mobile" href="<?=esc_url(lwk_url('sell'))?>">Sell on Larderwick</a>
<a class="only-mobile" href="<?=esc_url(lwk_url('login'))?>">Log in</a>
<?php endif?>
</nav>
<div class="tools">
<a class="icon-link saved-link" href="<?=esc_url(lwk_url('saved'))?>" aria-label="Saved food"><?=lwt_icon('heart',21)?></a>
<?php if($member):?>
<a class="btn" href="<?=esc_url(lwk_url('account'))?>"><?=lwt_icon('message-circle',18)?><span class="only-wide">Orders</span><?php if($unread):?><span class="count" aria-label="<?=(int)$unread?> unread"><?=(int)$unread?></span><?php endif?></a>
<?php else:?>
<a class="text-link only-wide" href="<?=esc_url(lwk_url('login'))?>">Log in</a>
<a class="btn" href="<?=esc_url(lwk_url('join'))?>">Sign up</a>
<?php endif?>
<button class="icon-link only-mobile" aria-expanded="false" aria-controls="nav" id="toggle" aria-label="Menu"><?=lwt_icon('menu',24)?></button>
</div></div></header>
<main id="main">
<?php
if(isset($GLOBALS['lwk_notice']))echo '<div class="wrap"><p class="notice" role="alert">'.lwt_icon('info',18).esc_html($GLOBALS['lwk_notice']).'</p></div>';
if(is_front_page())require __DIR__.'/storefront.php';
elseif(is_page(['shop','tastings','saved']))require __DIR__.'/browse.php';
elseif(is_singular('lwk_item'))require __DIR__.'/item.php';
elseif(is_author() && !is_404())require __DIR__.'/maker.php';
elseif(is_page(['join','login','account']))require __DIR__.'/workspace.php';
else require __DIR__.'/guides.php';
?>
</main>
<div class="compare-tray" id="compare-tray" hidden>
    <div class="wrap tray-inner">
        <div class="tray-items" id="tray-items"></div>
        <p class="tray-text" id="tray-text" aria-live="polite"></p>
        <button type="button" class="text-link" id="tray-clear">Clear</button>
        <a class="btn" id="tray-go" href="<?=esc_url(lwk_url('compare'))?>"><?=lwt_icon('scale',17)?>Compare</a>
    </div>
</div>
<footer class="footer"><div class="wrap">
<div class="foot">
<div class="foot-brand"><?php lwt_brand()?><p>Small-batch food from licensed makers across the Hudson Valley, New York. Prices in US dollars. Pay the maker at pickup or delivery.</p></div>
<div><h2>Buy</h2><a href="<?=esc_url(lwk_url('shop'))?>">Shop all food</a><a href="<?=esc_url(lwk_url('tastings'))?>">Book a tasting</a><a href="<?=esc_url(lwk_url('makers'))?>">Meet the makers</a><a href="<?=esc_url(lwk_url('saved'))?>">Saved food</a></div>
<div><h2>Compare</h2><a href="<?=esc_url(lwk_url('prices'))?>">Price guide</a><a href="<?=esc_url(lwk_url('compare'))?>">Compare makers</a><a href="<?=esc_url(lwk_url('reviews'))?>">Buyer reviews</a></div>
<div><h2>Work with us</h2><a href="<?=esc_url(lwk_url('sell'))?>">Sell on Larderwick</a><a href="<?=esc_url(lwk_url('wholesale'))?>">Wholesale for shops</a><a href="<?=esc_url(lwk_url('how-it-works'))?>">How ordering works</a></div>
</div>
<div class="foot-legal">
<small>© <?=esc_html(wp_date('Y'))?> Larderwick. Makers are independent businesses, set their own prices and are responsible for their food.</small>
<?php if(lwk_posts('item',['meta_key'=>'_lwk_sample','meta_value'=>1,'numberposts'=>1,'fields'=>'ids'])):?><small>Demo site: sample makers, foods, ratings and reviews are fictional. Photos are credited in the plugin’s samples folder.</small><?php endif?>
</div>
</div></footer>
<?php wp_footer()?></body></html>
