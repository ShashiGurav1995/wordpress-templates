<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class('view-'.grove_page()); ?>>
<?php wp_body_open();
$page=grove_page();
$start=grove_link(is_user_logged_in()?'dashboard':'signup');
$label=is_user_logged_in()?'Dashboard':'Get started free';
?>
<header class="top wrap">
<?=grove_logo()?>
<?php if (in_array($page,['dashboard','demo'])): ?>
<div class="actions"><?php if ($page==='demo'): ?>Sample workspace <a class="button" href="<?=$start?>"><?=$label?></a><?php else: ?><a href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a><?php endif; ?></div>
<?php else: ?>
<nav id="navigation" aria-label="Main">
<details><summary>Product</summary><div>
<a href="<?=grove_link('demo')?>">Live dashboard</a>
<a href="<?=grove_link('demo')?>#transactions">Transaction tracker</a>
<a href="<?=grove_link('demo')?>#forecast">Cash flow forecast</a>
<a href="<?=grove_link('demo')?>#alerts">Payment alerts</a>
</div></details>
<details><summary>Solutions</summary><div>
<a href="<?=grove_link()?>#owners">Business owners</a>
<a href="<?=grove_link()?>#bookkeepers">Bookkeepers</a>
<a href="<?=grove_link()?>#teams">Finance teams</a>
</div></details>
<a href="<?=grove_link('pricing')?>">Pricing</a>
<details><summary>Resources</summary><div>
<a href="<?=grove_link('compare')?>">Compare spreadsheets</a>
<a href="<?=grove_link()?>#questions">Common questions</a>
</div></details>
<?php if (!is_user_logged_in()): ?><a class="mobile-login" href="<?=grove_link('login')?>">Log in</a><?php endif; ?>
</nav>
<div class="actions">
<?php if (!is_user_logged_in()): ?><a class="login" href="<?=grove_link('login')?>">Log in</a><?php endif; ?>
<a class="button" href="<?=$start?>"><?=$label?></a>
<button aria-expanded="false" aria-label="Toggle menu" aria-controls="navigation" id="menu"><span></span><span></span></button></div>
<?php endif; ?>
</header>
