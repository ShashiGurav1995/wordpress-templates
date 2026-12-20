<!DOCTYPE html>
<html <?php language_attributes() ?>>
<head><meta charset="<?php bloginfo('charset')?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head() ?></head>
<?php
if(!defined('SVP_PAGES')){ ?>
<body <?php body_class() ?>><main class="wrap section"><?php svt_brand()?><h1>Shelfvio</h1><p>Activate the Shelfvio Planner plugin to open the site.</p></main><?php wp_footer()?></body></html>
<?php return; }
$app=is_page(['app','demo']);
?>
<body <?php body_class($app?'is-app':'is-site') ?>><?php wp_body_open()?>
<a class="skip" href="#main">Skip to content</a>
<?php
if($app){ require __DIR__.'/app.php'; wp_footer(); echo '</body></html>'; return; }
$member=is_user_logged_in() && svp_user_ws();
$current=fn($slug)=>is_page($slug)?' aria-current="page"':'';
$nav=['inventory-forecasting'=>'Product','pricing'=>'Pricing','compare'=>'Compare','reviews'=>'Reviews','reorder-point-calculator'=>'Calculator'];
$auth=is_page(['signup','login']);
?>
<div class="progress" aria-hidden="true"><i></i></div>
<header class="header<?=$auth?' slim':''?>"><div class="wrap bar">
<?php svt_brand()?>
<?php if(!$auth):?>
<nav id="nav" class="nav" aria-label="Main">
<?php foreach($nav as $slug=>$label):?><a href="<?=esc_url(svp_url($slug))?>"<?=$current($slug)?>><?=esc_html($label)?></a><?php endforeach?>
<a class="only-mobile" href="<?=esc_url(svp_url('book-a-demo'))?>">Book a setup call</a>
<?php if(!$member):?><a class="only-mobile" href="<?=esc_url(svp_url('login'))?>">Log in</a><?php endif?>
</nav>
<?php endif?>
<div class="tools">
<?php if($member):?>
<a class="btn" href="<?=esc_url(svp_url('app'))?>"><?=svt_icon('layout-dashboard',18)?>Open workspace</a>
<?php else:?>
<?php if(!is_page('login')):?><a class="text-link only-wide" href="<?=esc_url(svp_url('login'))?>">Log in</a><?php endif?>
<?php if(!is_page('signup')):?><a class="btn magnetic" href="<?=esc_url(svp_url('signup'))?>"><span>Start free</span><span class="only-wide">trial</span></a><?php endif?>
<?php endif?>
<?php if(!$auth):?><button class="icon-btn only-mobile" aria-expanded="false" aria-controls="nav" id="toggle" aria-label="Menu"><?=svt_icon('menu',24)?></button><?php endif?>
</div></div></header>
<main id="main">
<?php
if(!empty($GLOBALS['svp_notice']))echo '<div class="wrap"><p class="notice error" role="alert">'.svt_icon('alert',18).esc_html($GLOBALS['svp_notice'][1]).'</p></div>';
if(is_front_page())require __DIR__.'/landing.php';
elseif(is_page('inventory-forecasting'))require __DIR__.'/features.php';
elseif(is_page('pricing'))require __DIR__.'/pricing.php';
elseif(is_page(['compare','shelfvio-vs-spreadsheets','shelfvio-vs-pos-reports','shelfvio-vs-erp']))require __DIR__.'/compare.php';
elseif(is_page('reviews'))require __DIR__.'/reviews.php';
elseif(is_page('book-a-demo'))require __DIR__.'/book.php';
elseif(is_page('reorder-point-calculator'))require __DIR__.'/calculator.php';
elseif(is_page(['signup','login']))require __DIR__.'/auth.php';
else require __DIR__.'/generic.php';
?>
</main>
<?php if(!$auth):?>
<footer class="footer"><div class="wrap">
<div class="foot-cta reveal">
    <div><h2>Know what to reorder before you run out.</h2><p>Free for 40 products. Growth free for 14 days. No card needed.</p></div>
    <div class="cta-row"><a class="btn big light magnetic" href="<?=esc_url(svp_url('signup'))?>">Start free trial<?=svt_icon('arrow-right',18)?></a><a class="btn big ghost-light" href="<?=esc_url(svp_url('demo'))?>">Explore the demo</a></div>
</div>
<div class="foot">
<div class="foot-brand"><?php svt_brand(true)?><p>Inventory forecasting for independent shops. Weekly forecasts, reorder points and purchase orders, without an ERP.</p></div>
<div><h2>Product</h2><a href="<?=esc_url(svp_url('inventory-forecasting'))?>">Forecasting</a><a href="<?=esc_url(svp_url('pricing'))?>">Pricing</a><a href="<?=esc_url(svp_url('demo'))?>">Demo workspace</a><a href="<?=esc_url(svp_url('book-a-demo'))?>">Book a setup call</a></div>
<div><h2>Compare</h2><a href="<?=esc_url(svp_url('shelfvio-vs-spreadsheets'))?>">vs spreadsheets</a><a href="<?=esc_url(svp_url('shelfvio-vs-pos-reports'))?>">vs POS reports</a><a href="<?=esc_url(svp_url('shelfvio-vs-erp'))?>">vs an ERP</a><a href="<?=esc_url(svp_url('reviews'))?>">Reviews</a></div>
<div><h2>Free tools</h2><a href="<?=esc_url(svp_url('reorder-point-calculator'))?>">Reorder point calculator</a><a href="<?=esc_url(svp_url('reorder-point-calculator'))?>#safety-stock">Safety stock formula</a></div>
</div>
<div class="foot-legal">
<small>© <?=esc_html(wp_date('Y'))?> Shelfvio. Prices in US dollars.</small>
<?php if(svp_sample_ws()):?><small>Demo site: the Wrenfield Goods workspace, its people and the reviews marked illustrative are fictional sample data.</small><?php endif?>
</div>
</div></footer>
<?php endif?>
<?php wp_footer()?></body></html>
