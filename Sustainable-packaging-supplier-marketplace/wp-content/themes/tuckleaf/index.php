<!DOCTYPE html>
<html <?php language_attributes() ?>>
<head><meta charset="<?php bloginfo('charset')?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head() ?></head>
<body <?php body_class() ?>><?php wp_body_open();
if(!defined('TKL_PAGES')){ ?>
<main class="wrap section"><?php tlt_brand()?><h1>Tuckleaf</h1><p>Activate the Tuckleaf Market plugin to open the marketplace.</p></main>
<?php wp_footer(); echo '</body></html>';return;}
$member=is_user_logged_in();
$uid=get_current_user_id();
$unread=$member?tkl_unread_total($uid):0;
$current=fn($slug)=>is_page($slug)?'aria-current="page"':'';
$nav=['shop'=>'Packaging','services'=>'Book a pro','suppliers'=>'Suppliers','prices'=>'Price guide','certifications'=>'Claims we check'];
?>
<a class="skip" href="#main">Skip to content</a>
<header class="header"><div class="wrap bar">
<?php tlt_brand()?>
<?php if(!is_front_page()):?>
<form class="mini-search" role="search" action="<?=esc_url(tkl_url('shop'))?>">
    <label class="sr" for="top-q">Search packaging or suppliers</label>
    <?=tlt_icon('search',18)?><input id="top-q" name="q" type="search" value="<?=esc_attr(tkl_query('q'))?>" placeholder="Mailers, compostable pouch, a supplier…">
</form>
<?php endif?>
<nav id="nav" aria-label="Main">
<?php foreach($nav as $slug=>$label):?><a href="<?=esc_url(tkl_url($slug))?>" <?=$current($slug)?>><?=esc_html($label)?></a><?php endforeach?>
<?php if(!$member):?>
<a class="only-mobile" href="<?=esc_url(tkl_url('sell'))?>">Sell on Tuckleaf</a>
<a class="only-mobile" href="<?=esc_url(tkl_url('login'))?>">Log in</a>
<?php endif?>
</nav>
<div class="tools">
<a class="icon-link saved-link" href="<?=esc_url(tkl_url('saved'))?>" aria-label="Saved packaging"><?=tlt_icon('heart',21)?><span class="saved-count" data-saved-count hidden></span></a>
<?php if($member):?>
<a class="btn" aria-label="My account and orders" href="<?=esc_url(tkl_url('account'))?>"><?=tlt_icon('message-circle',18)?><span class="only-wide">Orders</span><?php if($unread):?><span class="count" aria-label="<?=(int)$unread?> unread"><?=(int)$unread?></span><?php endif?></a>
<?php else:?>
<a class="text-link only-wide" href="<?=esc_url(tkl_url('login'))?>">Log in</a>
<a class="btn" href="<?=esc_url(tkl_url('join'))?>">Sign up</a>
<?php endif?>
<button class="icon-link only-mobile" aria-expanded="false" aria-controls="nav" id="toggle" aria-label="Menu"><?=tlt_icon('menu',24)?></button>
</div></div></header>
<main id="main">
<?php
if(isset($GLOBALS['tkl_notice']))echo '<div class="wrap"><p class="notice" role="alert">'.tlt_icon('info',18).esc_html($GLOBALS['tkl_notice']).'</p></div>';
if(is_front_page())require __DIR__.'/storefront.php';
elseif(is_page(['shop','services','saved']))require __DIR__.'/browse.php';
elseif(is_singular('tkl_item'))require __DIR__.'/item.php';
elseif(is_author() && !is_404())require __DIR__.'/supplier.php';
elseif(is_page(['join','login','account']))require __DIR__.'/workspace.php';
else require __DIR__.'/guides.php';
?>
</main>
<div class="compare-tray" id="compare-tray" hidden>
    <div class="wrap tray-inner">
        <div class="tray-items" id="tray-items"></div>
        <p class="tray-text" id="tray-text" aria-live="polite"></p>
        <button type="button" class="text-link" id="tray-clear">Clear</button>
        <a class="btn" id="tray-go" href="<?=esc_url(tkl_url('compare'))?>"><?=tlt_icon('scale',17)?>Compare</a>
    </div>
</div>
<footer class="footer"><div class="wrap">
<div class="foot">
<div class="foot-brand"><?php tlt_brand()?><p>A marketplace for sustainable packaging from independent US suppliers, plus the designers and consultants who help small brands switch. Prices in US dollars. Suppliers invoice you directly.</p></div>
<div><h2>Buy</h2><a href="<?=esc_url(tkl_url('shop'))?>">Shop packaging</a><a href="<?=esc_url(tkl_url('services'))?>">Book a packaging pro</a><a href="<?=esc_url(tkl_url('suppliers'))?>">All suppliers</a><a href="<?=esc_url(tkl_url('saved'))?>">Saved</a></div>
<div><h2>Compare</h2><a href="<?=esc_url(tkl_url('prices'))?>">Price guide</a><a href="<?=esc_url(tkl_url('compare'))?>">Compare packaging</a><a href="<?=esc_url(tkl_url('reviews'))?>">Buyer reviews</a><a href="<?=esc_url(tkl_url('certifications'))?>">Certifications</a></div>
<div><h2>Work with us</h2><a href="<?=esc_url(tkl_url('sell'))?>">Sell on Tuckleaf</a><a href="<?=esc_url(tkl_url('how-it-works'))?>">How buying works</a></div>
</div>
<div class="foot-legal">
<small>© <?=esc_html(wp_date('Y'))?> Tuckleaf. Suppliers are independent businesses, set their own prices and are responsible for their products and claims.</small>
<?php if(tkl_posts('item',['meta_key'=>'_tkl_sample','meta_value'=>1,'numberposts'=>1,'fields'=>'ids'])):?><small>Demo site: sample suppliers, listings, certificate numbers, ratings and reviews are fictional. Photos are credited in the plugin’s samples folder.</small><?php endif?>
</div>
</div></footer>
<?php wp_footer()?></body></html>
