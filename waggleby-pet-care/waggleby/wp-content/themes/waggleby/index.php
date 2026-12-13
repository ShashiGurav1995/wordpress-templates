<!DOCTYPE html>
<html <?php language_attributes() ?>>
<head><meta charset="<?php bloginfo('charset')?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head() ?></head><body <?php body_class() ?>><?php wp_body_open();
if(!defined('WGB_PAGES')){ ?>
<main class="wrap section"><?php wgb_brand()?><h1>Waggleby</h1><p>Install and activate the Waggleby Market plugin to open the marketplace.</p></main>
<?php wp_footer(); echo '</body></html>';return;}
$member=is_user_logged_in();
const WGB_TABS=['All services'=>'all','Dog walking'=>'walk','House sitting'=>'house','Drop-in visits'=>'visit','Boarding'=>'board','Day care'=>'day'];
?>
<header class="header"><div class="wrap bar">
<?php wgb_brand()?>
<nav id="nav">
<details class="browse"><summary>Find care <?=wgb_icon('chevron-down',15)?></summary><div>
<?php foreach(WGB_TABS as $label=>$icon):?>
<a href="<?=esc_url(wgb_url('sitters',$label==='All services'?[]:['care'=>$label]))?>"><?=wgb_illustration($icon)?><?=esc_html($label)?></a>
<?php endforeach?>
</div></details>
<a href="<?=esc_url(wgb_url('how-it-works'))?>">How it works</a>
<a href="<?=esc_url(wgb_url('pricing'))?>">Pricing</a>
<?php if(!$member):?><a class="mobile" href="<?=esc_url(wgb_url('join',['role'=>'seller']))?>">Become a sitter</a>
<a class="mobile" href="<?=esc_url(wgb_url('login'))?>">Log in</a><?php endif?>
</nav>
<div class="tools">
<a class="favorites" href="<?=esc_url(wgb_url('saved'))?>" aria-label="Saved sitters"><?=wgb_icon('heart',22)?></a>
<?php if($member):?>
<a class="btn" href="<?=esc_url(wgb_url('account'))?>">My account</a>
<?php else:?>
<a class="wide" href="<?=esc_url(wgb_url('join',['role'=>'seller']))?>">Become a sitter</a><a class="wide" href="<?=esc_url(wgb_url('login'))?>">Log in</a>
<a class="btn" href="<?=esc_url(wgb_url('join'))?>">Sign up</a>
<?php endif?>
<button class="mobile" aria-expanded="false" aria-controls="nav" id="toggle" aria-label="Menu"><?=wgb_icon('menu',25)?></button>
</div></div></header>
<main>
<?php
if(isset($GLOBALS['wgb_notice']))echo '<p class="notice wrap" role="alert">'.esc_html($GLOBALS['wgb_notice']).'</p>';
if(is_front_page() || is_page(['sitters','saved']))require __DIR__.'/browse.php';
elseif(is_singular('wgb_sitter'))require __DIR__.'/profile.php';
elseif(is_page(['join','login','account']))require __DIR__.'/workspace.php';
else require __DIR__.'/guides.php';
?>
</main>
<footer><div class="wrap">
<div class="foot"><?php wgb_brand()?>
<a href="<?=esc_url(wgb_url('sitters'))?>">Browse sitters</a>
<a href="<?=esc_url(wgb_url('how-it-works'))?>">How it works</a>
<a href="<?=esc_url(wgb_url('pricing'))?>">Compare prices</a>
<a href="<?=esc_url(wgb_url('reviews'))?>">Sitter reviews</a>
<a href="<?=esc_url(wgb_url($member?'account':'join',['role'=>'seller']))?>"><?=$member?'My account':'Become a sitter'?></a>
</div><small>© <?=esc_html(wp_date('Y'))?> Waggleby · Austin, TX · Pet sitting & dog walking · USD</small>
<?php if(wgb_posts('sitter',['meta_key'=>'_wgb_sample','meta_value'=>1,'numberposts'=>1])):?><small>Demo site · Sample sitters, reviews and ratings are fictional.</small><?php endif?>
</div></footer>
<?php wp_footer()?></body></html>
