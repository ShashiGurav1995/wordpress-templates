<!doctype html>
<html <?php language_attributes(); ?>><head>
<meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<?php if (!function_exists('rl_url')) { rv_brand(); echo '<p>Activate the Rivetloop Core plugin to set up the maintenance workspace.</p>'; wp_footer(); exit; }
if(!is_page('workspace')): ?>
<header class="mast"><div class="wrap bar">
<?php rv_brand(); ?>
<button class="mobile" aria-expanded="false" aria-label="Toggle navigation" aria-controls="nav"><?=rv_icon('menu',26)?></button>
<nav id="nav" aria-label="Main navigation">
<details><summary>Product <?=rv_icon('chevron-down',16)?></summary><div>
<?php rv_link('#features','Features'); rv_link('product-tour','Interactive demo'); rv_link('compare','Compare with spreadsheets'); ?>
</div></details>
<details><summary>Industries <?=rv_icon('chevron-down',16)?></summary><div>
<?php foreach(rv_industries() as $key=>$row): ?><a href="<?=esc_url(rl_url('industries').'#'.$key)?>"><?=rv_icon($row[1])?> <?=esc_html($row[0])?></a><?php endforeach; ?>
</div></details>
<?php rv_link('pricing','Pricing'); ?>
<details><summary>Resources <?=rv_icon('chevron-down',16)?></summary><div>
<?php rv_link('industries','Maintenance examples'); rv_link('compare','Spreadsheet comparison'); rv_link('#faq','Frequently asked questions'); ?>
</div></details>
<?php if(is_user_logged_in()) rv_link('workspace','Open workspace','mobile-workspace'); ?>
</nav>
<div class="actions"><?php if (!is_user_logged_in()) rv_link('login','Log in'); rv_cta(); ?></div>
</div></header>
<?php endif; ?><main id="main">
