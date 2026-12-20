<!doctype html>
<html <?php language_attributes();?>>
<head>
<meta charset="<?php bloginfo('charset');?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head();?>
</head>
<body <?php body_class('view-'.finch_page());?>>
<?php wp_body_open(); $page=finch_page();?>
<header class="mast"><div class="wrap bar">
<?=finch_brand()?>
<?php if($page==='dashboard'): ?>
<a class="login" href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a>
<?php elseif($page==='demo'): ?>
<span class="demo-label">Demo workspace</span><?=finch_cta('black')?>
<?php else: ?>
<nav id="nav" aria-label="Main">
<details><summary>Product</summary><div>
<a href="<?=finch_url('demo')?>">Returns dashboard</a>
<a href="<?=finch_url('demo')?>#requests">Request inbox</a>
<a href="<?=finch_url('demo')?>#exchanges">Exchange tracking</a>
<a href="<?=finch_url('demo')?>#alerts">Overdue alerts</a>
</div></details>
<details><summary>Solutions</summary><div>
<a href="<?=finch_url()?>#support">Customer support</a>
<a href="<?=finch_url()?>#operations">Store operations</a>
<a href="<?=finch_url()?>#owners">Business owners</a>
</div></details>
<a href="<?=finch_url('pricing')?>">Pricing</a>
<details><summary>Resources</summary><div>
<a href="<?=finch_url('compare')?>">Compare spreadsheets</a>
<a href="<?=finch_url()?>#faq">Common questions</a>
<a href="<?=finch_url('demo')?>">Interactive demo</a>
</div></details>
<?php if(!is_user_logged_in()):?><a class="mobile" href="<?=finch_url('login')?>">Log in</a><?php endif;?>
</nav>
<div class="actions">
<?php if(!is_user_logged_in()):?><a class="login" href="<?=finch_url('login')?>">Log in</a><?php endif;?>
<?=finch_cta('black')?>
<button aria-label="Toggle navigation" id="toggle" aria-expanded="false" aria-controls="nav"><span></span><span></span></button>
</div>
<?php endif;?>
</div></header>
