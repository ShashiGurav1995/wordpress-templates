<?php
defined('ABSPATH') || exit;
if(!bwt_ready()){
    wp_die('Activate the Bidwren Quotes plugin to use this theme.');
}
$view=bwt_view();
if($view==='app'){ require __DIR__.'/app/shell.php'; return; }
if($view==='quote'){ require __DIR__.'/view-quote.php'; return; }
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
<a class="skip" href="#main">Skip to content</a>
<?php if(!$is_auth):?>
<header class="site-head" data-head>
    <div class="wrap head-row">
        <?php bwt_brand()?>
        <nav class="nav" id="nav" aria-label="Main">
            <a href="<?=esc_url(home_url('/#how'))?>">How it works</a>
            <a href="<?=esc_url(bw_url('pricing'))?>" <?=$view==='pricing'?'aria-current="page"':''?>>Pricing</a>
            <a href="<?=esc_url(bw_url('cost-guides'))?>" <?=in_array($view,['guides','guide'],true)?'aria-current="page"':''?>>Cost guides</a>
            <a href="<?=esc_url(bw_url('compare'))?>" <?=$view==='compare'?'aria-current="page"':''?>>Compare</a>
            <a href="<?=esc_url(bw_url('reviews'))?>" <?=$view==='reviews'?'aria-current="page"':''?>>Reviews</a>
            <span class="nav-end">
                <?php if(is_user_logged_in()):?>
                    <a class="btn ghost" href="<?=esc_url(bw_app_url())?>">Open dashboard</a>
                <?php else:?>
                    <a href="<?=esc_url(bw_url('login'))?>">Log in</a>
                    <a class="btn ghost" href="<?=esc_url(bw_url('book-a-demo'))?>">Book a demo</a>
                    <a class="btn primary" href="<?=esc_url(bw_url('signup'))?>">Start free</a>
                <?php endif?>
            </span>
        </nav>
        <button class="menu-btn" type="button" aria-expanded="false" aria-controls="nav" data-menu><?=bwt_icon('menu',22)?><span class="sr">Menu</span></button>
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
            <h1 class="h-page">That page isn't here</h1>
            <p class="lead">The link may be old. Try the cost guides or pricing, or go back to the homepage.</p>
            <p class="actions"><a class="btn primary" href="<?=esc_url(home_url('/'))?>">Go to the homepage</a> <a class="btn ghost" href="<?=esc_url(bw_url('cost-guides'))?>">Browse cost guides</a></p>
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
    <div class="wrap foot-grid">
        <div class="foot-brand">
            <?php bwt_brand()?>
            <p>Quotes for contractors that price themselves from one measurement, get signed on a phone and book the start date.</p>
            <a class="btn primary" href="<?=esc_url(bw_url('signup'))?>">Start free</a>
        </div>
        <nav aria-label="Product">
            <h2>Product</h2>
            <a href="<?=esc_url(home_url('/#how'))?>">How it works</a>
            <a href="<?=esc_url(bw_url('pricing'))?>">Pricing</a>
            <a href="<?=esc_url(bw_url('compare'))?>">Compare</a>
            <a href="<?=esc_url(bw_url('reviews'))?>">Reviews</a>
            <a href="<?=esc_url(bw_url('book-a-demo'))?>">Book a demo</a>
        </nav>
        <nav aria-label="Cost guides">
            <h2>Cost guides</h2>
            <?php foreach(BW_GUIDES as $slug=>$g):?><a href="<?=esc_url(bw_url('cost-guides/'.$slug))?>"><?=esc_html($g['short'])?></a><?php endforeach?>
        </nav>
        <nav aria-label="Account">
            <h2>Account</h2>
            <a href="<?=esc_url(bw_url('login'))?>">Log in</a>
            <a href="<?=esc_url(bw_url('signup'))?>">Create a workspace</a>
        </nav>
    </div>
    <div class="wrap foot-base">
        <p>&copy; <?=esc_html(date('Y'))?> Bidwren. A WordPress template; company names in reviews and sample data are fictional.</p>
    </div>
</footer>
<?php endif?>
<?php wp_footer()?>
</body>
</html>
