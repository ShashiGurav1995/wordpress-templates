<!DOCTYPE html>
<html <?php language_attributes() ?>>
<head><meta charset="<?php bloginfo('charset')?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head() ?></head>
<body <?php body_class() ?>><?php wp_body_open();
if(!defined('GSW_PAGES')){ ?>
<main class="wrap section"><?php gst_brand()?><h1>Gessowren</h1><p>Activate the Gessowren Market plugin to open the marketplace.</p></main>
<?php wp_footer(); echo '</body></html>';return;}
$member=is_user_logged_in();
$uid=get_current_user_id();
$unread=$member?gsw_unread_total($uid):0;
$current=fn($slug)=>is_page($slug)?'aria-current="page"':'';
$nav=['commissions'=>'Commissions','artists'=>'Artists','prices'=>'Price guide','how-it-works'=>'How it works'];
?>
<svg class="sr" aria-hidden="true" focusable="false" width="0" height="0">
    <!-- Turns any image into a pencil sketch: grey, then the difference of a fine and a coarse blur keeps only the edges, drawn as graphite lines on paper. -->
    <filter id="gst-sketch" color-interpolation-filters="sRGB">
        <feColorMatrix type="saturate" values="0" result="grey"/>
        <feGaussianBlur in="grey" stdDeviation="0.7" result="fine"/>
        <feGaussianBlur in="grey" stdDeviation="2.5" result="coarse"/>
        <feComposite in="fine" in2="coarse" operator="arithmetic" k2="1" k3="-1" k4="0.5"/>
        <feComponentTransfer><feFuncA type="linear" slope="0" intercept="1"/></feComponentTransfer>
        <feComponentTransfer><feFuncR type="linear" slope="4" intercept="-3"/><feFuncG type="linear" slope="4" intercept="-3"/><feFuncB type="linear" slope="4" intercept="-3"/></feComponentTransfer>
        <feComponentTransfer><feFuncR type="linear" slope=".8" intercept=".19"/><feFuncG type="linear" slope=".79" intercept=".2"/><feFuncB type="linear" slope=".76" intercept=".23"/></feComponentTransfer>
    </filter>
    <!-- Flattens colour into a few bands, like a flat colour study. -->
    <filter id="gst-flat" color-interpolation-filters="sRGB">
        <feGaussianBlur stdDeviation="1"/>
        <feComponentTransfer><feFuncR type="discrete" tableValues="0.15 0.4 0.62 0.82 0.96"/><feFuncG type="discrete" tableValues="0.15 0.4 0.62 0.82 0.96"/><feFuncB type="discrete" tableValues="0.15 0.4 0.62 0.82 0.96"/></feComponentTransfer>
    </filter>
</svg>
<a class="skip" href="#main">Skip to content</a>
<header class="header"><div class="wrap bar">
<?php gst_brand()?>
<?php if(!is_front_page()):?>
<form class="mini-search" role="search" action="<?=esc_url(gsw_url('commissions'))?>">
    <label class="sr" for="top-q">Search commissions</label>
    <?=gst_icon('search',18)?><input id="top-q" name="q" type="search" value="<?=esc_attr(gsw_query('q'))?>" placeholder="Pet portrait, watercolour, a style or artist">
</form>
<?php endif?>
<nav id="nav" aria-label="Main">
<?php foreach($nav as $slug=>$label):?><a href="<?=esc_url(gsw_url($slug))?>" <?=$current($slug)?>><?=esc_html($label)?></a><?php endforeach?>
<?php if(!$member):?>
<a class="only-mobile" href="<?=esc_url(gsw_url('sell'))?>">Open commissions</a>
<a class="only-mobile" href="<?=esc_url(gsw_url('login'))?>">Log in</a>
<?php endif?>
</nav>
<div class="tools">
<a class="icon-link saved-link" href="<?=esc_url(gsw_url('saved'))?>" aria-label="Saved"><?=gst_icon('heart',21)?></a>
<?php if($member):?>
<a class="btn" aria-label="My account and commissions" href="<?=esc_url(gsw_url('account'))?>"><?=gst_icon('message-circle',18)?><span class="only-wide"><?=gsw_is_artist()?'My studio':'My commissions'?></span><?php if($unread):?><span class="count" aria-label="<?=(int)$unread?> unread"><?=(int)$unread?></span><?php endif?></a>
<?php else:?>
<a class="text-link only-wide" href="<?=esc_url(gsw_url('sell'))?>">For artists</a>
<a class="text-link only-wide" href="<?=esc_url(gsw_url('login'))?>">Log in</a>
<a class="btn" href="<?=esc_url(gsw_url('join'))?>">Sign up</a>
<?php endif?>
<button class="icon-link only-mobile" aria-expanded="false" aria-controls="nav" id="toggle" aria-label="Menu"><?=gst_icon('menu',24)?></button>
</div></div></header>
<main id="main">
<?php
if(isset($GLOBALS['gsw_notice']))echo '<div class="wrap"><p class="notice" role="alert">'.gst_icon('info',18).esc_html($GLOBALS['gsw_notice']).'</p></div>';
if(is_front_page())require __DIR__.'/landing.php';
elseif(is_page(['commissions','saved']))require __DIR__.'/browse.php';
elseif(is_singular('gsw_offer'))require __DIR__.'/offer.php';
elseif(is_author() && !is_404())require __DIR__.'/artist.php';
elseif(is_page(['join','login','account']))require __DIR__.'/workspace.php';
else require __DIR__.'/guides.php';
?>
</main>
<div class="compare-tray" id="compare-tray" hidden>
    <div class="wrap tray-inner">
        <div class="tray-items" id="tray-items"></div>
        <p class="tray-text" id="tray-text" aria-live="polite"></p>
        <button type="button" class="text-link" id="tray-clear">Clear</button>
        <a class="btn" id="tray-go" href="<?=esc_url(gsw_url('compare'))?>"><?=gst_icon('scale',17)?>Compare</a>
    </div>
</div>
<footer class="footer"><div class="wrap">
<div class="foot">
<div class="foot-brand"><?php gst_brand()?><p>Original art, commissioned from independent artists. Prices in US dollars. Artists invoice a 50% deposit when they accept, and the rest on delivery.</p></div>
<div><h2>Commission</h2><a href="<?=esc_url(gsw_url('commissions'))?>">Browse commissions</a><a href="<?=esc_url(gsw_url('commissions',['style'=>'pet']))?>">Pet portraits</a><a href="<?=esc_url(gsw_url('commissions',['style'=>'house']))?>">House portraits</a><a href="<?=esc_url(gsw_url('artists'))?>">Find an artist</a></div>
<div><h2>Before you book</h2><a href="<?=esc_url(gsw_url('prices'))?>">Price guide</a><a href="<?=esc_url(gsw_url('compare'))?>">Compare artists</a><a href="<?=esc_url(gsw_url('reviews'))?>">Client reviews</a><a href="<?=esc_url(gsw_url('how-it-works'))?>">How it works</a></div>
<div><h2>Artists</h2><a href="<?=esc_url(gsw_url('sell'))?>">Open commissions</a><a href="<?=esc_url(gsw_url('join',['role'=>'artist']))?>">Create an artist account</a><a href="<?=esc_url(gsw_url('saved'))?>">Saved</a></div>
</div>
<div class="foot-legal">
<small>© <?=esc_html(wp_date('Y'))?> Gessowren. Artists are independent, set their own prices and own the copyright in their work.</small>
<?php if(gst_has_samples()):?><small>Demo site: sample artists, prices, ratings and reviews are fictional. The example images are public-domain works by historical artists, credited on each listing.</small><?php endif?>
</div>
</div></footer>
<?php wp_footer()?></body></html>
