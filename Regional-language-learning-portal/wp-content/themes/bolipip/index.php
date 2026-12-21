<?php defined('ABSPATH') || exit;
$view=pip_page();
$logged=is_user_logged_in();
$catalog=pip_courses();
$learn=$logged?'my-learning':'signup';
function pip_brand(){?>
<a class="brand" href="<?=esc_url(home_url('/'))?>"><img width="48" height="48" src="<?=esc_url(pip_asset('mark.svg'))?>" alt="">Bolipip</a>
<?php } ?>
<!doctype html>
<html <?php language_attributes();?>>
<head><meta charset="<?php bloginfo('charset');?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preload" href="<?=esc_url(pip_asset('nunito.woff2'))?>" as="font" type="font/woff2" crossorigin>
<?php wp_head();?></head>
<body <?php body_class('view-'.$view);?>><?php wp_body_open();?>
<a class="skip" href="#main">Skip to content</a>
<header class="top"><div class="wrap row">
<?php pip_brand();?>
<button class="nav-toggle" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation"><?php pip_icon('menu');pip_icon('x');?></button>
<nav id="nav">
<div class="nav-links">
<details class="dropdown"><summary>Languages <?php pip_icon('chevron-down');?></summary>
<div class="drop-panel"><?php foreach(array_slice($catalog,0,8) as $c): ?>
<a href="<?=esc_url(pip_url('course',['language'=>$c['slug']]))?>"><?php pip_cover($c);?><?=esc_html($c['name'])?></a>
<?php endforeach; pip_link('courses','All courses','link',[],true);?></div></details>
<a href="<?=esc_url(home_url('/#how'))?>">How it works</a>
<?php pip_link('pricing','Pricing');pip_link(pip_can_teach()?'studio':'teach',pip_can_teach()?'Instructor studio':'For educators');?>
</div>
<div class="nav-actions"><a href="<?=esc_url($logged?wp_logout_url(home_url('/')):pip_url('login'))?>"><?=$logged?'Log out':'Log in'?></a>
<?php pip_link($learn,$logged?'My learning':'Sign up free','button small');?></div></nav>
</div></header>
<main id="main">
<?php
if($view==='home')require __DIR__.'/landing.php';
elseif(in_array($view,['courses','course','lesson','my-learning','compare'],true))require __DIR__.'/classroom.php';
elseif(in_array($view,['login','signup','pricing','teach','studio'],true))require __DIR__.'/pages.php';
else { ?>
<article class="wrap section"><?php if(have_posts()):while(have_posts()):the_post();the_title('<h1>','</h1>');the_content();endwhile;else:?><h1>Page not found</h1><?php pip_link('','Go home','button');endif;?></article>
<?php } ?>
</main>
<footer><div class="wrap row"><?php pip_brand();pip_link('courses','Courses');pip_link('compare','Compare languages');pip_link('pricing','Pricing');pip_link('teach','For educators');?><span>© <?=wp_date('Y')?> Bolipip</span></div></footer>
<div id="notice" role="status"></div>
<?php wp_footer();?></body></html>
