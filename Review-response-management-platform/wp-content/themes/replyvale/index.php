<?php defined('ABSPATH') || exit;
$page = is_front_page() ? 'home' : (is_page()?get_post_field('post_name'):'other');
$app = in_array($page,['workspace','login','signup'],true);
?><!doctype html>
<html <?php language_attributes(); ?>><head>
<meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?></head>
<body <?php body_class('rv-'.$page); ?>><?php wp_body_open(); ?>
<?php if(!$app): ?>
<header class="mast"><div class="wrap bar">
<?=rv_logo()?>
<nav id="nav" aria-label="Main navigation">
<div class="dropdown"><button aria-expanded="false">Product <?=rv_icon('chevron-down',15)?></button><div class="fly">
<a href="<?=rv_url()?>#inbox"><?=rv_icon('inbox')?>Review inbox</a>
<a href="<?=rv_url()?>#workflow"><?=rv_icon('list-checks')?>How it works</a>
<a href="<?=rv_url('reviews')?>"><?=rv_icon('messages-square')?>Response examples</a>
</div></div>
<div class="dropdown"><button aria-expanded="false">Solutions <?=rv_icon('chevron-down',15)?></button><div class="fly">
<?php foreach(['cafe'=>['coffee','Food & drink'],'store'=>['store','Retail shops'],'services'=>['scissors','Local services']] as $id=>[$icon,$label]): ?>
<a href="<?=rv_url('reviews').'#'.$id?>"><?=rv_icon($icon)?><?=$label?></a>
<?php endforeach;?></div></div>
<a href="<?=rv_url('pricing')?>">Pricing</a>
<div class="dropdown"><button aria-expanded="false">Resources <?=rv_icon('chevron-down',15)?></button><div class="fly">
<a href="<?=rv_url('compare')?>"><?=rv_icon('chart-no-axes-column')?>Compare workflows</a>
<a href="<?=rv_url()?>#faq"><?=rv_icon('circle-help')?>FAQs</a>
<a href="<?=rv_url('book-a-demo')?>"><?=rv_icon('calendar-days')?>Book a demo</a>
</div></div>
<a class="mobile-link" href="<?=rv_url('login')?>">Log in</a>
</nav><div class="actions"><?php if(!is_user_logged_in()): ?><a class="login-link" href="<?=rv_url('login')?>">Log in</a><?php endif; ?><?=rv_cta()?>
<button class="menu" aria-label="Toggle navigation" aria-expanded="false" aria-controls="nav"><?=rv_icon('menu',24)?></button></div>
</div></header>
<?php endif; ?>
<main>
<?php if($page==='home') require __DIR__.'/landing.php';
elseif(($app || $page==='book-a-demo') && !function_exists('vale_member')) echo '<p class="section wrap">Activate the Replyvale Core plugin in WordPress to enable accounts and demo requests.</p>';
elseif($app) require __DIR__.'/app.php';
elseif(isset(rv_pages()[$page])) require __DIR__.'/pages.php';
else { echo '<section class="wrap section">'; if(have_posts()){while(have_posts()){the_post();the_title('<h1>','</h1>');the_content();}} else echo '<h1>Page not found</h1><a href="'.rv_url().'">Return home</a>';echo '</section>'; }
?></main>
<?php if(!$app): ?>
<footer><div class="wrap"><div class="bar"><?=rv_logo()?><div class="foot-links">
<a href="<?=rv_url('reviews')?>">Review examples</a><a href="<?=rv_url('compare')?>">Compare</a><a href="<?=rv_url('pricing')?>">Pricing</a><a href="<?=rv_url('book-a-demo')?>">Book a demo</a><a href="<?=rv_url('login')?>">Log in</a>
</div></div><small>© <?=wp_date('Y')?> Replyvale</small></div></footer>
<?php endif; wp_footer(); ?></body></html>
