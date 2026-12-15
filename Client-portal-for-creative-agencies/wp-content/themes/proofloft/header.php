<?php defined('ABSPATH') || exit; $r=pft_route(); $in=function_exists('pfl_ws')&&pfl_ws(); ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<div class="progress" aria-hidden="true"><span></span></div>
<header class="site-head" data-head>
  <div class="wrap head-row">
    <?php echo pft_logo(); ?>
    <nav class="nav" id="site-nav" aria-label="Main">
      <a href="<?php echo esc_url(home_url('/#how')); ?>">How it works</a>
      <a href="<?php echo esc_url(pfl_url('for')); ?>"<?php if($r['view']==='for')echo ' aria-current="page"'; ?>>Who it's for</a>
      <a href="<?php echo esc_url(pfl_url('compare')); ?>"<?php if($r['view']==='compare')echo ' aria-current="page"'; ?>>Compare</a>
      <a href="<?php echo esc_url(pfl_url('pricing')); ?>"<?php if($r['view']==='pricing')echo ' aria-current="page"'; ?>>Pricing</a>
      <a href="<?php echo esc_url(pfl_url('reviews')); ?>"<?php if($r['view']==='reviews')echo ' aria-current="page"'; ?>>Reviews</a>
      <span class="nav-cta-m">
        <?php if($in): ?><a class="btn btn-red" href="<?php echo esc_url(pfl_app_url()); ?>">Open workspace</a>
        <?php else: ?><a class="btn btn-ghost" href="<?php echo esc_url(pfl_url('login')); ?>">Log in</a><a class="btn btn-red" href="<?php echo esc_url(pfl_url('signup')); ?>">Start free trial</a><?php endif; ?>
      </span>
    </nav>
    <div class="head-cta">
      <?php if($in): ?>
        <a class="btn btn-red" href="<?php echo esc_url(pfl_app_url()); ?>" data-magnetic>Open workspace <?php echo pft_icon('arrow-right'); ?></a>
      <?php else: ?>
        <a class="link-quiet" href="<?php echo esc_url(pfl_url('login')); ?>">Log in</a>
        <a class="btn btn-ghost btn-sm hide-s" href="<?php echo esc_url(pfl_url('demo')); ?>">Book a demo</a>
        <a class="btn btn-red btn-sm" href="<?php echo esc_url(pfl_url('signup')); ?>" data-magnetic>Start free</a>
      <?php endif; ?>
      <button class="menu-btn" type="button" aria-expanded="false" aria-controls="site-nav" data-menu><span class="sr">Menu</span><i></i><i></i></button>
    </div>
  </div>
</header>
<main id="main">
