<?php
defined('ABSPATH') || exit;
if (!function_exists('clk_url')) wp_die('Activate the Coverlark Portal plugin to finish setup.');
if (is_singular()) the_post();
?><!doctype html>
<html <?php language_attributes()?>>
<head><meta charset="<?php bloginfo('charset')?>"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="preload" href="<?=cl_asset('sans.woff2')?>" as="font" type="font/woff2" crossorigin><?php wp_head()?></head>
<body <?php body_class()?>>
<?php wp_body_open();
if (is_page('workspace')) require __DIR__.'/workspace.php';
elseif (is_page(['login','signup','join'])) require __DIR__.'/account.php';
else { ?>
<header class="mast"><div class="wrap">
<?php cl_brand()?>
<nav id="links" aria-label="Main">
<?php $menus=[
'Product'=>[['shield-check','Warranty registration','#registration'],['clipboard-list','Claims management','#claims'],['users','Team access','#access']],
'Solutions'=>[['package','For product brands','#brands'],['messages-square','For support teams','#support'],['circle-user','For customers','#customers']],
'Pricing'=>[],
'Resources'=>[['columns-3','Compare with spreadsheets','compare'],['circle-help','Frequently asked questions','#faq'],['circle-play','Product tour','tour']]];
foreach ($menus as $label=>$items):
if (!$items){echo '<a href="'.cl_link('pricing').'">Pricing</a>';continue;} ?>
<details><summary><?=$label?> <?=cl_icon('chevron-down',15)?></summary><div class="dropdown">
<?php foreach($items as [$icon,$title,$link]): ?>
<a <?=$link==='tour'?'href="#tour" data-tour':'href="'.($link[0]==='#'?cl_link().$link:cl_link($link)).'"'?>><?=cl_icon($icon)?><?=$title?></a>
<?php endforeach;?></div></details>
<?php endforeach;?>
</nav>
<div class="head-actions"><?php if(!is_user_logged_in()):?><a href="<?=cl_link('login')?>">Log in</a><?php endif; cl_start('Get started','small');?>
<button class="iconbtn hamburger" aria-label="Toggle navigation" aria-expanded="false" aria-controls="links"><?=cl_icon('menu',27)?></button></div>
</div></header>
<main>
<?php if(is_front_page()) require __DIR__.'/home-view.php';
elseif(is_page(['pricing','compare'])) require __DIR__.'/plans.php';
elseif(is_singular()){ ?><article class="section wrap"><h1><?php the_title()?></h1><?php the_content()?></article><?php }
else { ?><div class="section wrap"><h1>Page not found</h1><a class="btn" href="<?=cl_link()?>">Back home</a></div><?php } ?>
</main>
<footer><div class="wrap"><?php cl_brand()?><a href="<?=cl_link('pricing')?>">Pricing</a><a href="<?=cl_link('compare')?>">Comparison</a><a href="<?=cl_link()?>#faq">FAQs</a><span>© <?=date('Y')?> Coverlark</span></div></footer>
<dialog id="tour" aria-labelledby="tour-title"><button aria-label="Close" class="iconbtn close"><?=cl_icon('x',24)?></button>
<div class="eyebrow">Interactive demo · <span id="step">1 of 3</span></div>
<h2 id="tour-title">Register a product</h2>
<div id="demo-product"><img src="<?=cl_asset('headphones.png')?>" alt="" width="80"><div><b>Studio wireless headphones</b><br><small>Serial number · HX-8042</small></div></div>
<form id="demo"><div id="demo-content"></div><button class="btn" id="next">Register warranty</button></form>
<div id="finish" hidden><p>The customer can now see your decision in their portal. This demo hasn’t saved any records.</p><?php cl_start()?> <button class="textlink" id="again">Replay</button></div>
</dialog>
<?php } wp_footer()?>
</body></html>
