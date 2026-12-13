<!DOCTYPE html>
<html <?php language_attributes() ?>>
<head><meta charset="<?php bloginfo('charset')?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head() ?></head>
<body <?php body_class() ?>><?php wp_body_open();
if(!defined('PKN_PAGES')){ ?>
<main class="wrap section"><?php pkt_brand()?><h1>Plugkin</h1><p>Activate the Plugkin Market plugin to open the marketplace.</p></main>
<?php wp_footer(); echo '</body></html>';return;}
$member=is_user_logged_in();
$uid=get_current_user_id();
$unread=$member?pkn_unread_total($uid):0;
$host_view=$member && pkn_is_host();
?>
<a class="skip" href="#main">Skip to content</a>
<header class="header"><div class="wrap bar">
<?php pkt_brand()?>
<nav id="nav" aria-label="Main">
<a href="<?=esc_url(pkn_url('chargers'))?>" <?=is_page('chargers')?'aria-current="page"':''?>>Find a charger</a>
<a href="<?=esc_url(pkn_url('how-it-works'))?>" <?=is_page('how-it-works')?'aria-current="page"':''?>>How it works</a>
<a href="<?=esc_url(pkn_url('pricing'))?>" <?=is_page('pricing')?'aria-current="page"':''?>>Prices</a>
<a href="<?=esc_url(pkn_url('compare'))?>" <?=is_page('compare')?'aria-current="page"':''?>>Charger types</a>
<?php if(!$member):?>
<a class="only-mobile" href="<?=esc_url(pkn_url('host'))?>">Share your charger</a>
<a class="only-mobile" href="<?=esc_url(pkn_url('login'))?>">Log in</a>
<?php endif?>
</nav>
<div class="tools">
<a class="icon-link saved-link" href="<?=esc_url(pkn_url('saved'))?>" aria-label="Saved chargers"><?=pkt_icon('heart',21)?></a>
<?php if($member):?>
<?php if($host_view):?><a class="text-link only-wide" href="<?=esc_url(pkn_url('account',['tab'=>'chargers']))?>">My chargers</a><?php endif?>
<a class="btn" href="<?=esc_url(pkn_url('account'))?>"><?=pkt_icon('message-circle',18)?>Messages<?php if($unread):?><span class="count" aria-label="<?=(int)$unread?> unread"><?=(int)$unread?></span><?php endif?></a>
<?php else:?>
<a class="text-link only-wide" href="<?=esc_url(pkn_url('host'))?>">Share your charger</a>
<a class="text-link only-wide" href="<?=esc_url(pkn_url('login'))?>">Log in</a>
<a class="btn" href="<?=esc_url(pkn_url('join'))?>">Sign up</a>
<?php endif?>
<button class="icon-link only-mobile" aria-expanded="false" aria-controls="nav" id="toggle" aria-label="Menu"><?=pkt_icon('menu',24)?></button>
</div></div></header>
<main id="main">
<?php
if(isset($GLOBALS['pkn_notice']))echo '<div class="wrap"><p class="notice" role="alert">'.pkt_icon('info',18).esc_html($GLOBALS['pkn_notice']).'</p></div>';
if(is_front_page() || is_page(['chargers','saved']))require __DIR__.'/browse.php';
elseif(is_singular('pkn_charger'))require __DIR__.'/listing.php';
elseif(is_author() && !is_404())require __DIR__.'/host-profile.php';
elseif(is_page(['join','login','account']))require __DIR__.'/workspace.php';
else require __DIR__.'/guides.php';
?>
</main>
<footer class="footer"><div class="wrap">
<div class="foot">
<div class="foot-brand"><?php pkt_brand()?><p>Neighbors sharing EV chargers across Portland, Oregon. Prices in US dollars per hour.</p></div>
<div><h2>Drivers</h2><a href="<?=esc_url(pkn_url('chargers'))?>">Find a charger</a><a href="<?=esc_url(pkn_url('pricing'))?>">Compare prices</a><a href="<?=esc_url(pkn_url('reviews'))?>">Driver reviews</a><a href="<?=esc_url(pkn_url('saved'))?>">Saved chargers</a></div>
<div><h2>Hosts</h2><a href="<?=esc_url(pkn_url('host'))?>">Share your charger</a><a href="<?=esc_url(pkn_url($member?'account':'join',$member?['tab'=>'chargers']:['role'=>'host']))?>"><?=$member?'Manage listings':'Create a host account'?></a></div>
<div><h2>Learn</h2><a href="<?=esc_url(pkn_url('how-it-works'))?>">How booking works</a><a href="<?=esc_url(pkn_url('compare'))?>">Level 2 vs DC fast</a><a href="<?=esc_url(pkn_url('compare').'#connectors')?>">Connector guide</a></div>
</div>
<div class="foot-legal">
<small>© <?=esc_html(wp_date('Y'))?> Plugkin. Hosts are independent and set their own prices.</small>
<?php if(pkn_posts('charger',['meta_key'=>'_pkn_sample','meta_value'=>1,'numberposts'=>1,'fields'=>'ids'])):?><small>Demo site: sample hosts, chargers, ratings and reviews are fictional.</small><?php endif?>
<small>Map data © <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors.</small>
</div>
</div></footer>
<?php wp_footer()?></body></html>
