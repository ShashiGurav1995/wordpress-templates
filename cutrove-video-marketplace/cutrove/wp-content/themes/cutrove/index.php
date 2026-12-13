<!DOCTYPE html>
<html <?php language_attributes() ?>>
<head><meta charset="<?php bloginfo('charset')?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head() ?></head><body <?php body_class() ?>><?php wp_body_open();
if(!defined('CV_PAGES')){ ?>
<main class="wrap section"><?php cv_brand()?><h1>Cutrove</h1><p>Install and activate the Cutrove Market plugin to open the marketplace.</p></main>
<?php wp_footer(); echo '</body></html>';return;}
$member=is_user_logged_in();
?>
<header class="header"><div class="wrap bar">
<?php cv_brand()?>
<nav id="nav">
<details class="browse"><summary>Browse editors <?=cv_icon('chevron-down',15)?></summary><div>
<?php foreach(CV_CATEGORIES as $label=>$icon):?>
<a href="<?=esc_url(cv_url('editors',$label==='All editors'?[]:['style'=>$label]))?>"><?=cv_icon($icon,18)?><?=esc_html($label)?></a>
<?php endforeach?>
</div></details>
<a href="<?=esc_url(cv_url('how-it-works'))?>">How it works</a>
<a href="<?=esc_url(cv_url('pricing'))?>">Pricing</a>
<?php if(!$member):?><a class="mobile" href="<?=esc_url(cv_url('join',['role'=>'seller']))?>">Become an editor</a>
<a class="mobile" href="<?=esc_url(cv_url('login'))?>">Log in</a><?php endif?>
</nav>
<div class="tools">
<a class="favorites" href="<?=esc_url(cv_url('saved'))?>" aria-label="Saved editors"><?=cv_icon('heart',22)?></a>
<?php if($member):?>
<a class="btn" href="<?=esc_url(cv_url('account'))?>">My workspace</a>
<?php else:?>
<a class="wide" href="<?=esc_url(cv_url('join',['role'=>'seller']))?>">Become an editor</a><a class="wide" href="<?=esc_url(cv_url('login'))?>">Log in</a>
<a class="btn" href="<?=esc_url(cv_url('join'))?>">Sign up</a>
<?php endif?>
<button class="mobile" aria-expanded="false" aria-controls="nav" id="toggle" aria-label="Menu"><?=cv_icon('menu',25)?></button>
</div></div></header>
<main>
<?php
if(isset($GLOBALS['cv_notice']))echo '<p class="notice wrap" role="alert">'.esc_html($GLOBALS['cv_notice']).'</p>';
if(is_front_page() || is_page(['editors','saved']))require __DIR__.'/browse.php';
elseif(is_singular('cv_editor'))require __DIR__.'/profile.php';
elseif(is_page(['join','login','account']))require __DIR__.'/workspace.php';
else require __DIR__.'/guides.php';
?>
</main>
<footer><div class="wrap">
<div class="foot"><?php cv_brand()?>
<a href="<?=esc_url(cv_url('editors'))?>">Browse editors</a>
<a href="<?=esc_url(cv_url('how-it-works'))?>">How it works</a>
<a href="<?=esc_url(cv_url('pricing'))?>">Compare prices</a>
<a href="<?=esc_url(cv_url('reviews'))?>">Editor reviews</a>
<a href="<?=esc_url(cv_url($member?'account':'join',['role'=>'seller']))?>"><?=$member?'My workspace':'Become an editor'?></a>
</div><small>© <?=esc_html(wp_date('Y'))?> Cutrove · Freelance video editor marketplace · USD</small>
<?php if(cv_posts('editor',['meta_key'=>'_cv_sample','meta_value'=>1,'numberposts'=>1])):?><small>Demo site · Sample editors, portfolios and ratings are fictional.</small><?php endif?>
</div></footer>
<dialog id="player" aria-label="Showreel"><div class="row"><b></b><button data-close aria-label="Close"><?=cv_icon('x')?></button></div><video controls playsinline></video></dialog>
<?php wp_footer()?></body></html>
