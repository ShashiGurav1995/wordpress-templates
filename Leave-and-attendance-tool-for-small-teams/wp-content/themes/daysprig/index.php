<?php
defined('ABSPATH') || exit;
if(!dst_ready()){
    wp_die('Activate the Dayglint Leave plugin to use this theme.');
}
$view=dst_view();
if($view==='app'){ require __DIR__.'/app/shell.php'; return; }
if($view==='kiosk'){ require __DIR__.'/view-kiosk.php'; return; }
if($view==='404')status_header(404);
$is_auth=in_array($view,['login','signup'],true);
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head()?>
</head>
<body <?php body_class('view-'.$view)?>>
<?php wp_body_open()?>
<a class="skip" href="#main">Skip to content</a>
<?php if(!$is_auth):?>
<header class="site-head" data-head>
    <div class="wrap head-row">
        <?php dst_brand()?>
        <nav class="nav" id="nav" aria-label="Main">
            <details class="nav-drop" name="main-nav">
                <summary>Product <?=dst_icon('chevron-down',15)?></summary>
                <div>
                    <a href="<?=esc_url(home_url('/#how'))?>"><?=dst_icon('calendar-check')?>Leave requests</a>
                    <a href="<?=esc_url(home_url('/#attendance'))?>"><?=dst_icon('clock')?>Attendance tracking</a>
                    <a href="<?=esc_url(home_url('/#features'))?>"><?=dst_icon('layout-dashboard')?>All features</a>
                    <a href="<?=esc_url(ds_url('book-a-demo'))?>"><?=dst_icon('calendar-plus')?>Book a demo</a>
                </div>
            </details>
            <a href="<?=esc_url(ds_url('pricing'))?>" <?=$view==='pricing'?'aria-current="page"':''?>>Pricing</a>
            <a href="<?=esc_url(ds_url('compare'))?>" <?=$view==='compare'?'aria-current="page"':''?>>Compare</a>
            <a href="<?=esc_url(ds_url('reviews'))?>" <?=$view==='reviews'?'aria-current="page"':''?>>Reviews</a>
            <details class="nav-drop" name="main-nav">
                <summary>Resources <?=dst_icon('chevron-down',15)?></summary>
                <div>
                    <a href="<?=esc_url(ds_url('guides'))?>"><?=dst_icon('book-open')?>All guides</a>
                    <?php foreach(DS_GUIDES as $slug=>$guide):?>
                    <a href="<?=esc_url(ds_url('guides/'.$slug))?>"><?=dst_icon($guide['icon'])?><?=esc_html($guide['short'])?></a>
                    <?php endforeach?>
                </div>
            </details>
            <span class="nav-end">
                <?php if(is_user_logged_in()):?>
                    <a class="btn ghost" href="<?=esc_url(ds_app_url())?>">Open Dayglint</a>
                <?php else:?>
                    <a href="<?=esc_url(ds_url('login'))?>">Log in</a>
                    <a class="btn primary" href="<?=esc_url(ds_url('signup'))?>">Get started free <?=dst_icon('arrow-right',17)?></a>
                <?php endif?>
            </span>
        </nav>
        <button class="menu-btn" type="button" aria-expanded="false" aria-controls="nav" data-menu><?=dst_icon('menu',22)?><span class="sr">Menu</span></button>
    </div>
</header>
<?php endif?>
<main id="main">
<?php
switch($view){
    case 'home': require __DIR__.'/view-home.php'; break;
    case 'pricing': require __DIR__.'/view-pricing.php'; break;
    case 'compare': require __DIR__.'/view-compare.php'; break;
    case 'reviews': require __DIR__.'/view-reviews.php'; break;
    case 'demo': require __DIR__.'/view-demo.php'; break;
    case 'guides': case 'guide': require __DIR__.'/view-guides.php'; break;
    case 'login': case 'signup': require __DIR__.'/view-auth.php'; break;
    case '404': ?>
        <section class="wrap page-pad narrow">
            <p class="eyebrow">Error 404</p>
            <h1 class="h-page">This page took the day off</h1>
            <p class="lead">The link may be old. Try the guides or pricing, or go back to the homepage.</p>
            <p class="actions"><a class="btn primary" href="<?=esc_url(home_url('/'))?>">Go to the homepage</a> <a class="btn ghost" href="<?=esc_url(ds_url('guides'))?>">Browse the guides</a></p>
        </section>
    <?php break;
    default: ?>
        <section class="wrap page-pad narrow prose">
            <?php while(have_posts()):the_post()?><h1 class="h-page"><?php the_title()?></h1><?php the_content(); endwhile?>
        </section>
<?php }
?>
</main>
<?php if(!$is_auth):?>
<footer class="site-foot">
    <div class="foot-leaves" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
    <div class="wrap foot-grid">
        <div class="foot-brand">
            <?php dst_brand()?>
            <p>Leave requests, balances, holidays and time clocks for teams of 3 to 50. Free for up to five people.</p>
            <a class="btn sun" href="<?=esc_url(ds_url('signup'))?>">Start free</a>
        </div>
        <nav aria-label="Product">
            <h2>Product</h2>
            <a href="<?=esc_url(home_url('/#how'))?>">How it works</a>
            <a href="<?=esc_url(ds_url('pricing'))?>">Pricing</a>
            <a href="<?=esc_url(ds_url('compare'))?>">Compare</a>
            <a href="<?=esc_url(ds_url('reviews'))?>">Reviews</a>
            <a href="<?=esc_url(ds_url('book-a-demo'))?>">Book a demo</a>
        </nav>
        <nav aria-label="Guides">
            <h2>Guides</h2>
            <?php foreach(DS_GUIDES as $slug=>$g):?><a href="<?=esc_url(ds_url('guides/'.$slug))?>"><?=esc_html($g['short'])?></a><?php endforeach?>
        </nav>
        <nav aria-label="Account">
            <h2>Account</h2>
            <a href="<?=esc_url(ds_url('login'))?>">Log in</a>
            <a href="<?=esc_url(ds_url('signup'))?>">Create a workspace</a>
        </nav>
    </div>
    <div class="wrap foot-base">
        <p>&copy; <?=esc_html(date('Y'))?> Dayglint. Sample workspaces and reviews use fictional businesses and names.</p>
    </div>
</footer>
<?php endif?>
<?php wp_footer()?>
</body>
</html>
