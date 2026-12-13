<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="sitehead wrap">
<?php ol_logo(); if(function_exists('ol_url')){ ?>
<nav class="nav" id="nav">
<a class="<?=in_array(ol_screen(),['home','activities','activity'])?'active':''?>" href="<?=esc_url(ol_url())?>">Explore</a>
<details class="drop"><summary>Destinations <?=ol_icon('chevron-down')?></summary><div class="menu">
<?php foreach(ol_locations() as $city){ ?><a href="<?=esc_url(ol_url('activities',['city'=>$city]))?>"><?=ol_icon('map-pin')?><?=esc_html($city)?></a><?php } ?>
</div></details>
<a href="<?=esc_url(ol_url('booking'))?>">How it works</a>
<?php if(!is_user_logged_in()){ ?><button class="mobile" data-auth="host">Become a host</button><button class="mobile" data-auth="login">Log in</button><?php } ?>
</nav>
<div class="actions">
<?php if(!is_user_logged_in()){ ?><button class="desktop" data-auth="host">Become a host</button><?php } ?>
<a class="saved" aria-label="Saved experiences" href="<?=esc_url(ol_url('saved'))?>"><?=ol_icon('heart')?></a>
<?php if(is_user_logged_in()){ ?><a class="btn" href="<?=esc_url(ol_url('account'))?>">My account</a><?php }else{ ?>
<button class="desktop" data-auth="login">Log in</button>
<button class="btn" data-auth="signup">Sign up</button>
<?php } ?>
<button id="toggle" aria-label="Menu" aria-expanded="false" aria-controls="nav" class="mobile"><?=ol_icon('menu')?></button>
</div>
<?php } ?>
</header>
<?php if(function_exists('ol_url') && ol_get('notice')){ ?><div class="notice" role="status"><?=esc_html(ol_get('notice'))?><button data-dismiss aria-label="Dismiss"><?=ol_icon('x')?></button></div><?php } ?>
