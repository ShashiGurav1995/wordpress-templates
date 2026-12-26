<?php defined('ABSPATH')||exit;
$page=is_front_page()?'home':(is_page()?get_post_field('post_name'):'other');
$app=in_array($page,['login','signup','workspace']);
?><!doctype html><html <?php language_attributes();?>><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head();?></head>
<body <?php body_class('kv-'.$page);?>><?php wp_body_open();if(!$app):?>
<header class="mast"><div class="wrap bar"><?=rv_logo()?>
<nav id="nav" aria-label="Main">
<?php foreach(['Product'=>['Booking calendar'=>'#calendar','Asset tracking'=>'booking/#tracking','Team permissions'=>'booking/#team'],'Solutions'=>['Production teams'=>'booking/#studio','Field services'=>'booking/#field','Office equipment'=>'booking/#office']] as $title=>$links):?>
<div class="dropdown"><button aria-expanded="false"><?=$title?> <?=rv_icon('chevron-down',15)?></button><div class="fly"><?php foreach($links as $label=>$href):?><a href="<?=rv_url().$href?>"><?=$label?></a><?php endforeach;?></div></div>
<?php endforeach;?><a href="<?=rv_url('pricing')?>">Pricing</a><div class="dropdown"><button aria-expanded="false">Resources <?=rv_icon('chevron-down',15)?></button><div class="fly"><a href="<?=rv_url('compare')?>">Compare with spreadsheets</a><a href="<?=rv_url()?>#faq">FAQs</a><a href="<?=rv_url('book-a-demo')?>">Book a demo</a></div></div><a class="mobile-link" href="<?=rv_url('login')?>">Log in</a></nav>
<div class="actions"><?php if(!is_user_logged_in()):?><a class="login-link" href="<?=rv_url('login')?>">Log in</a><?php endif;?><?=rv_cta()?><button class="menu" aria-controls="nav" aria-label="Toggle menu" aria-expanded="false"><?=rv_icon('menu',24)?></button></div></div></header>
<?php endif;?><main><?php
if($page==='home')require __DIR__.'/landing.php';
elseif(($app||$page==='book-a-demo')&&!function_exists('vale_member'))echo 'Activate Kitvane Core in WordPress.';
elseif($app)require __DIR__.'/app.php';
elseif(isset(rv_pages()[$page]))require __DIR__.'/pages.php';
else {echo '<div class="section wrap">';if(!have_posts())echo 'Page not found';while(have_posts()){the_post();the_title('<h1>','</h1>');the_content();}echo '</div>';}
?></main><?php if(!$app):?><footer><div class="wrap"><div class="bar"><?=rv_logo()?><div class="foot-links"><?php foreach(['booking'=>'Equipment booking','compare'=>'Compare','pricing'=>'Pricing','book-a-demo'=>'Book a demo','login'=>'Log in'] as $slug=>$name):?><a href="<?=rv_url($slug)?>"><?=$name?></a><?php endforeach;?></div></div><small>© <?=wp_date('Y')?> Kitvane</small></div></footer><?php endif;wp_footer();?></body></html>