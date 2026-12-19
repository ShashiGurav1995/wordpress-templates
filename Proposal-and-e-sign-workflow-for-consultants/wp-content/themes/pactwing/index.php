<?php defined('ABSPATH') || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>><head>
<meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open();
if(!function_exists('pw_url')) {
    echo '<main class="section">'.wing_brand().'<p>Activate Pactwing Flow in WordPress Plugins to finish setup.</p></main>';
} elseif(is_page('workspace')) require __DIR__.'/workspace.php';
elseif(is_page(['signup','login','join','sign'])) require __DIR__.'/account.php';
else { ?>
<header class="top"><div class="wrap">
<?=wing_brand()?>
<nav id="primary" aria-label="Main">
<details><summary>Product <?=wing_icon('chevron-down')?></summary>
<div class="menu"><a href="<?=wing_href()?>#preview"><?=wing_icon('layout-dashboard')?>Dashboard preview</a><a href="<?=wing_href()?>#workflow"><?=wing_icon('file-signature')?>Proposals & e-sign</a><a href="<?=wing_href()?>#teams"><?=wing_icon('users')?>Team workspaces</a></div></details>
<a href="<?=wing_href()?>#workflow">How it works</a><a href="<?=wing_href('pricing')?>">Pricing</a>
<details><summary>Resources <?=wing_icon('chevron-down')?></summary><div class="menu"><a href="<?=wing_href('compare')?>"><?=wing_icon('table-2')?>Pactwing vs PDFs</a><a href="<?=wing_href()?>#faq"><?=wing_icon('circle-help')?>Common questions</a></div></details>
</nav>
<div class="actions"><?php if(!is_user_logged_in()): ?><a class="login" href="<?=wing_href('login')?>">Log in</a><?php endif; ?>
<?=wing_cta()?><button class="hamb" aria-controls="primary" aria-expanded="false" aria-label="Toggle menu"><?=wing_icon('menu')?></button></div>
</div></header>
<main><?php
if(is_front_page()) require __DIR__.'/home-view.php';
elseif(is_page(['pricing','compare'])) require __DIR__.'/plans.php';
else { echo '<article class="section">'; if(is_404())echo '<h1>Page unavailable</h1>'.wing_brand(); else while(have_posts()){the_post();the_title('<h1>','</h1>');the_content();} echo '</article>'; }
?></main>
<footer><div class="wrap"><?=wing_brand()?><a href="<?=wing_href('pricing')?>">Pricing</a><a href="<?=wing_href('compare')?>">Compare</a><a href="<?=wing_href()?>#faq">FAQ</a><small>© <?=wp_date('Y')?> Pactwing</small></div></footer>
<?php } wp_footer(); ?></body></html>