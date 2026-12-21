<?php
defined('ABSPATH')||exit;
require_once __DIR__.'/components.php';
$all=pk_courses();
$exams=[];
foreach($all as $c)$exams[$c['exam']]=($exams[$c['exam']]??0)+count($c['items']);
$uid=get_current_user_id();
$assets=esc_url(get_theme_file_uri('assets/'));
function pk_logo(){ ?><a class="brand" href="<?=pk_url()?>"><img width="46" height="46" src="<?=esc_url(get_theme_file_uri('assets/mark.svg'))?>" alt="">PrepKip</a><?php }
?><!doctype html>
<html <?php language_attributes();?>><head>
<meta charset="<?php bloginfo('charset');?>"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head();?></head>
<body <?php body_class();?>><?php wp_body_open();?>
<a class="skip" href="#main">Skip to content</a>
<header class="top"><div class="wrap row">
<?php pk_logo();?>
<nav id="nav" aria-label="Main"><details><summary>Exams <?=pk_icon('chevron-down',16)?></summary><div class="drop">
<?php foreach($exams as $exam=>$num):?><a href="<?=pk_url('courses')?>?exam=<?=rawurlencode($exam)?>"><?=esc_html($exam)?> <?=pk_icon('chevron-right',16)?></a><?php endforeach;?>
</div></details>
<?php foreach(['courses'=>'Courses','question-bank'=>'Question bank','progress'=>'My progress','pricing'=>'Pricing'] as $path=>$label):?><a href="<?=pk_url($path)?>" <?=is_page($path)?'aria-current="page"':''?>><?=$label?></a><?php endforeach;?>
<a class="onlymobile" href="<?=pk_url('instructors')?>">For instructors</a>
<a class="onlymobile" href="<?=$uid?esc_url(wp_logout_url(home_url('/'))):pk_url('account')?>"><?=$uid?'Log out':'Log in'?></a>
</nav>
<div class="row auth">
<?php if($uid):?>
<a href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a><a class="btn small" href="<?=pk_url('progress')?>"><?=pk_icon('user-round',17)?> Profile</a>
<?php else:?>
<a href="<?=pk_url('account')?>">Log in</a><a class="btn small" href="<?=pk_url('account')?>?join=1">Get started</a>
<?php endif;?>
<button class="onlymobile bare" id="menu" aria-label="Toggle navigation" aria-controls="nav" aria-expanded="false"><?=pk_icon('menu',26)?></button>
</div></div></header>
<main id="main">
<?php if(!empty($GLOBALS['pk_error'])):?><div class="notice wrap" role="alert"><?=esc_html($GLOBALS['pk_error'])?></div><?php endif;
if(is_front_page())require __DIR__.'/home-view.php';
else { ?><div class="wrap inner"><?php
if(is_page(['courses','question-bank','progress'])||is_singular('pk_course')) require __DIR__.'/learn.php';
elseif(is_page(['pricing','compare','account','instructors']))require __DIR__.'/pages.php';
elseif(is_404()){?><h1>Page not found</h1><a class="btn" href="<?=pk_url()?>">Back home</a><?php }
else while(have_posts()){ the_post(); ?><article><h1><?php the_title();?></h1><?php the_content();?></article><?php }
?></div><?php } ?>
</main>
<footer><div class="wrap row"><?php pk_logo();?><a href="<?=pk_url('courses')?>">Courses</a><a href="<?=pk_url('question-bank')?>">Question bank</a><a href="<?=pk_url('instructors')?>">For instructors</a><a href="<?=pk_url('pricing')?>">Pricing</a><a href="<?=pk_url('compare')?>">Compare plans</a></div>
<div class="wrap fine">© <?=date('Y')?> PrepKip. Independent practice materials. Exam names belong to their respective owners.</div></footer>
<?php wp_footer();?></body></html>
