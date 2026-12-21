<?php defined('ABSPATH') || exit;
$view=ridge_page();
$logged=is_user_logged_in();
$start=ridge_url($logged?'dashboard':'signup');
$action_label=$logged?'Dashboard':'Get started free';
$public=in_array($view,['home','pricing','compare','other'],true);
function ridge_logo(){ ?>
<a class="brand" href="<?=esc_url(home_url('/'))?>"><img src="<?=esc_url(ridge_asset('mark.svg'))?>" alt="" width="39" height="36">Briefridge</a>
<?php } ?>
<!doctype html>
<html <?php language_attributes();?>>
<head><meta charset="<?php bloginfo('charset');?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preload" href="<?=esc_url(ridge_asset('inter.woff2'))?>" as="font" type="font/woff2" crossorigin>
<?php if($view==='home'): ?><link rel="preload" href="<?=esc_url(ridge_asset('alpine.webp'))?>" as="image"><?php endif;?>
<?php wp_head();?></head>
<body <?php body_class('page-'.$view);?>><?php wp_body_open();?>
<a class="skip" href="#main">Skip to content</a>
<?php if($view==='home'): ?><div class="vista" aria-hidden="true"></div><?php endif;?>
<header class="site-header"><div class="wrap row">
<?php ridge_logo(); if($public): ?>
<button id="nav-toggle" class="icon-btn" aria-expanded="false" aria-controls="main-nav" aria-label="Toggle navigation"><?php ridge_icon('menu'); ridge_icon('x');?></button>
<nav id="main-nav">
<div class="nav-links">
<details><summary>Product <?php ridge_icon('chevron-down');?></summary><div class="dropdown">
<a href="<?=esc_url(home_url('/#builder'))?>"><?php ridge_icon('panels-top-left');?>Report builder</a>
<a href="<?=esc_url(home_url('/#portal'))?>"><?php ridge_icon('share-2');?>Client portal</a>
<a href="<?=esc_url(home_url('/#permissions'))?>"><?php ridge_icon('users');?>Team permissions</a>
</div></details>
<details><summary>Solutions <?php ridge_icon('chevron-down');?></summary><div class="dropdown">
<a href="<?=esc_url(add_query_arg('sample','marketing',ridge_url('demo')))?>">Marketing agencies</a>
<a href="<?=esc_url(add_query_arg('sample','sales',ridge_url('demo')))?>">Sales teams</a>
<a href="<?=esc_url(add_query_arg('sample','commerce',ridge_url('demo')))?>">Ecommerce brands</a>
</div></details>
<a href="<?=esc_url(ridge_url('pricing'))?>">Pricing</a>
<details><summary>Resources <?php ridge_icon('chevron-down');?></summary><div class="dropdown">
<a href="<?=esc_url(ridge_url('demo'))?>">Interactive demo</a>
<a href="<?=esc_url(ridge_url('compare'))?>">Portal vs spreadsheets</a>
<a href="<?=esc_url(home_url('/#faq'))?>">FAQs</a>
</div></details>
</div>
<div class="nav-actions"><a href="<?=esc_url($logged?wp_logout_url(home_url('/')):ridge_url('login'))?>"><?=$logged?'Log out':'Log in'?></a>
<a class="button small" href="<?=esc_url($start)?>"><?=$action_label?></a></div>
</nav>
<?php elseif($view==='dashboard'): ?><a href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a>
<?php elseif($view==='demo'): ?><a class="button small" href="<?=esc_url($start)?>"><?=$action_label?> <?php ridge_icon('arrow-right');?></a>
<?php elseif($view!=='report'): ?><a href="<?=esc_url(home_url('/'))?>">Back to home</a><?php endif;?>
</div></header>
<main id="main">
<?php
if ($view==='home'): require __DIR__.'/landing.php';
elseif (in_array($view,['pricing','compare'],true)): require __DIR__.'/plans.php';
elseif (in_array($view,['signup','login'],true) || ($view==='dashboard'&&!get_user_meta(get_current_user_id(),'ridge_workspace',true))): require __DIR__.'/account.php';
elseif (in_array($view,['demo','dashboard','report'],true)): ?>
<section class="workspace wrap">
<?php if ($view==='demo'): ?><div class="demo-note row"><span>Interactive demo · Sample data</span><button class="text-link" id="reset">Reset demo</button></div><?php endif;?>
<div id="app" class="app"><p class="loading" role="status">Loading portal…</p></div></section>
<?php else: ?><article class="wrap section">
<?php if(have_posts()): while(have_posts()): the_post(); the_title('<h1>','</h1>'); the_content(); endwhile; else: ?>
<h1>Page not found</h1><a class="button" href="<?=esc_url(home_url('/'))?>">Back to home</a><?php endif; ?></article>
<?php endif;?>
</main>
<?php if($public): ?><footer><div class="wrap row"><?php ridge_logo();?>
<a href="<?=esc_url(ridge_url('demo'))?>">Try demo</a><a href="<?=esc_url(ridge_url('pricing'))?>">Pricing</a>
<a href="<?=esc_url(ridge_url('compare'))?>">Compare</a><a href="<?=esc_url(home_url('/#faq'))?>">FAQs</a><span>© <?=wp_date('Y')?> Briefridge</span></div></footer><?php endif;?>
<dialog id="dialog" aria-labelledby="dialog-title"></dialog><div id="toast" role="status"></div>
<?php wp_footer();?></body></html>
