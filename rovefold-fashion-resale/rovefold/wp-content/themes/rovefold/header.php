<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="<?= rv_asset('mark.svg') ?>" type="image/svg+xml">
<link rel="preload" href="<?= rv_asset('dm.woff2') ?>" as="font" type="font/woff2" crossorigin>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
<div class="wrap top">
<?php rv_brand(); if(function_exists('rf_url')): ?>
<form role="search" class="search" action="<?= rv_link('shop') ?>">
<?php if (!get_option('permalink_structure')): ?><input type="hidden" name="page_id" value="<?= absint(get_option('rf_page_shop')) ?>"><?php endif; ?>
<button aria-label="Search"><?= rv_icon('search',22) ?></button>
<input name="q" type="search" value="<?= esc_attr(rv_get('q')) ?>" placeholder="Search for brands, items, or sellers" aria-label="Search for brands, items, or sellers">
</form>
<div class="utility">
<a href="<?= rv_link('saved') ?>" aria-label="Saved pieces" title="Saved pieces"><?= rv_icon('heart',23) ?></a>
<a href="<?= rv_link('inbox') ?>" aria-label="Messages" title="Messages"><?= rv_icon('chat',23) ?></a>
<a class="login" href="<?= rv_link(is_user_logged_in()?'account':'login') ?>"><?= is_user_logged_in()?'Account':'Log in' ?></a>
<a class="btn" href="<?= rv_link('sell') ?>"><?= rv_icon('plus',17) ?> Sell now</a>
</div>
<?php endif; ?>
</div>
<?php if (function_exists('rf_url')): ?>
<nav class="categories wrap" aria-label="Shop departments">
<a href="<?= rv_link('shop') ?>">New in</a>
<?php foreach(['Women','Men'] as $fit): ?>
<details><summary><?= $fit ?> <?= rv_icon('down',14) ?></summary>
<div><a href="<?= rv_link('shop',['fit'=>$fit]) ?>">All <?= strtolower($fit) ?>’s</a>
<?php foreach(['Outerwear','Tops','Denim','Bags','Shoes','Accessories'] as $cat): ?>
<a href="<?= rv_link('shop',['fit'=>$fit,'category'=>$cat]) ?>"><?= $cat ?></a>
<?php endforeach; ?></div></details>
<?php endforeach; ?>
<?php foreach(['Outerwear','Bags','Shoes','Accessories'] as $cat): ?>
<a href="<?= rv_link('shop',['category'=>$cat]) ?>"><?= $cat ?></a>
<?php endforeach; ?>
<a href="<?= rv_link('shop',['brand'=>'Vintage']) ?>">Vintage</a>
<a href="<?= rv_link('sellers') ?>">Sellers</a>
<a class="red" href="<?= rv_link('shop',['max'=>99]) ?>">Under $100</a>
</nav>
<?php endif; ?>
</header>
<main id="main" class="wrap">
