<!DOCTYPE html>
<html <?php language_attributes() ?>>
<head><meta charset="<?php bloginfo('charset')?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head() ?></head>
<?php
$tl=defined('TL_VERSION');
$chrome=!$tl?'none':(is_page('app')?'app':(is_page(['login','signup','invite'])?'auth':(is_page('book')&&!is_404()?'book':'site')));
?>
<body <?php body_class('chrome-'.$chrome) ?>><?php wp_body_open();
if(!$tl){ ?>
<main class="wrap section"><?php tt_brand()?><h1>Tendlark</h1><p>Activate the Tendlark App plugin to open the site.</p></main>
<?php wp_footer(); echo '</body></html>';return;}
?>
<a class="skip" href="#main">Skip to content</a>
<?php
if($chrome==='app'){require __DIR__.'/app.php';wp_footer();echo '</body></html>';return;}
if($chrome==='auth'||$chrome==='book'):?>
<header class="mini-head"><div class="wrap bar"><?php tt_brand()?>
<?php if($chrome==='book'):?><span class="powered">Online booking by Tendlark</span><?php else:?><a class="text-link" href="<?=esc_url(home_url('/'))?>"><?=tt_icon('chevron-left',16)?>Back to site</a><?php endif?>
</div></header>
<main id="main"><?php require __DIR__.($chrome==='book'?'/book.php':'/auth.php')?></main>
<?php wp_footer(); echo '</body></html>';return;
endif;

$member=tl_ws()!==null;
$current=fn($slug)=>is_page($slug)?' aria-current="page"':'';
$nav=['features'=>'Online booking','clinics'=>'Clinics','pricing'=>'Pricing','compare'=>'Compare','reviews'=>'Reviews'];
?>
<header class="header" id="top"><div class="wrap bar">
<?php tt_brand()?>
<nav id="nav" class="nav" aria-label="Main">
<?php foreach($nav as $slug=>$label):?><a href="<?=esc_url(tl_url($slug))?>"<?=$current($slug)?>><?=esc_html($label)?></a><?php endforeach?>
<?php if(!$member):?><a class="only-mobile" href="<?=esc_url(tl_url('login'))?>">Log in</a><?php endif?>
</nav>
<div class="tools">
<?php if($member):?>
<a class="btn btn-primary btn-sm" href="<?=esc_url(tl_app_url())?>"><?=tt_icon('layout-dashboard',17)?><span>Open workspace</span></a>
<?php else:?>
<a class="text-link only-wide" href="<?=esc_url(tl_url('login'))?>">Log in</a>
<a class="btn btn-primary btn-sm" href="<?=esc_url(tl_url('signup'))?>"><span>Start free trial</span></a>
<?php endif?>
<button class="icon-btn only-mobile" aria-expanded="false" aria-controls="nav" id="nav-toggle" aria-label="Menu"><?=tt_icon('menu',22)?></button>
</div></div></header>
<main id="main">
<?php
if(is_front_page())require __DIR__.'/landing.php';
elseif(is_404())require __DIR__.'/missing.php';
elseif(is_page('features'))require __DIR__.'/features.php';
elseif(is_page('pricing'))require __DIR__.'/pricing.php';
elseif(is_page('compare'))require __DIR__.'/compare.php';
elseif(is_page('clinics'))require __DIR__.'/clinics.php';
elseif(is_page('reviews'))require __DIR__.'/reviews.php';
else require __DIR__.'/missing.php';
?>
</main>
<footer class="footer"><div class="wrap">
<div class="foot-cta reveal">
    <h2>Give your front desk <em>its mornings back.</em></h2>
    <p>Set up your clinic, share your booking link and take your first online booking today.</p>
    <?=tt_cta()?>
</div>
<div class="foot">
<div class="foot-brand"><?php tt_brand('brand brand-light')?><p>Appointment scheduling for small and mid-sized clinics. Online booking, shared calendars, reminders and role-based access.</p></div>
<div><h2>Product</h2><a href="<?=esc_url(tl_url('features'))?>">Online booking</a><a href="<?=esc_url(tl_url('pricing'))?>">Pricing</a><a href="<?=esc_url(tl_url('reviews'))?>">Reviews</a><a href="<?=esc_url(tl_url('signup'))?>">Start free trial</a><a href="<?=esc_url(tl_url('login'))?>">Log in</a></div>
<div><h2>Clinics</h2><?php foreach(tt_specialties() as $slug=>$s):?><a href="<?=esc_url(tl_url('clinics/'.$slug))?>"><?=esc_html($s['label'])?></a><?php endforeach?></div>
<div><h2>Compare</h2><?php foreach(tt_compare_topics() as $slug=>$t):?><a href="<?=esc_url(tl_url('compare/'.$slug))?>"><?=esc_html($t['short'])?></a><?php endforeach?></div>
</div>
<div class="foot-legal">
<small>© <?=esc_html(wp_date('Y'))?> Tendlark. Prices in US dollars. Tendlark is a scheduling tool and does not store clinical records.</small>
<?php if(tl_has_samples()):?><small>Demo site: the sample clinic, its team, patients and the reviews marked as samples are fictional.</small><?php endif?>
</div>
</div></footer>
<?php wp_footer()?></body></html>
