<?php
defined('ABSPATH') || exit;
if(!cwt_ready()){
    wp_die('Activate the Chimewell Insights plugin to use this theme.');
}
$view=cwt_view();
if($view==='app'){ require __DIR__.'/app/shell.php'; return; }
if($view==='survey'){ require __DIR__.'/view-survey.php'; return; }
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
        <?php cwt_brand()?>
        <nav class="nav" id="nav" aria-label="Main">
            <a href="<?=esc_url(home_url('/#how'))?>">How it works</a>
            <a href="<?=esc_url(home_url('/#features'))?>">Features</a>
            <a href="<?=esc_url(cw_url('pricing'))?>" <?=$view==='pricing'?'aria-current="page"':''?>>Pricing</a>
            <a href="<?=esc_url(cw_url('guides'))?>" <?=in_array($view,['guides','guide'],true)?'aria-current="page"':''?>>Guides</a>
            <a href="<?=esc_url(cw_url('compare'))?>" <?=$view==='compare'?'aria-current="page"':''?>>Compare</a>
            <a href="<?=esc_url(cw_url('reviews'))?>" <?=$view==='reviews'?'aria-current="page"':''?>>Reviews</a>
            <span class="nav-end">
                <?php if(is_user_logged_in() && cw_org()):?>
                    <a class="btn primary" href="<?=esc_url(cw_app_url())?>">Open dashboard</a>
                <?php else:?>
                    <a href="<?=esc_url(cw_url('login'))?>">Log in</a>
                    <a class="btn ghost" href="<?=esc_url(cw_url('book-a-demo'))?>">Book a demo</a>
                    <a class="btn primary" href="<?=esc_url(cw_url('signup'))?>">Start free</a>
                <?php endif?>
            </span>
        </nav>
        <button class="menu-btn" type="button" aria-expanded="false" aria-controls="nav" data-menu><?=cwt_icon('menu',22)?><span class="sr">Menu</span></button>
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
        <section class="wrap page-pad narrow center-404">
            <div class="lost" aria-hidden="true"><?=cwt_mark(96)?><span>?</span></div>
            <p class="eyebrow">Error 404</p>
            <h1 class="h-page">We listened, but this page said nothing</h1>
            <p class="lead">The link may be old. Try the guides or pricing, or go back to the homepage.</p>
            <p class="actions"><a class="btn primary" href="<?=esc_url(home_url('/'))?>">Go to the homepage</a> <a class="btn ghost" href="<?=esc_url(cw_url('guides'))?>">Browse the guides</a></p>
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
    <div class="foot-wave" aria-hidden="true"><?php for($i=0;$i<48;$i++):?><i style="--i:<?=$i?>;--h:<?=round(18+abs(sin($i*0.7))*62+($i%5)*4)?>%"></i><?php endfor?></div>
    <div class="wrap foot-grid">
        <div class="foot-brand">
            <?php cwt_brand('brand light')?>
            <p>A customer feedback analytics dashboard for small and mid-sized businesses. Free for your first 150 responses a month.</p>
            <a class="btn citrus" href="<?=esc_url(cw_url('signup'))?>">Start free</a>
        </div>
        <nav aria-label="Product">
            <h2>Product</h2>
            <a href="<?=esc_url(home_url('/#how'))?>">How it works</a>
            <a href="<?=esc_url(cw_url('pricing'))?>">Pricing</a>
            <a href="<?=esc_url(cw_url('compare'))?>">Compare</a>
            <a href="<?=esc_url(cw_url('reviews'))?>">Reviews</a>
            <a href="<?=esc_url(cw_url('book-a-demo'))?>">Book a demo</a>
        </nav>
        <nav aria-label="Guides">
            <h2>Free tools</h2>
            <?php foreach(CW_GUIDES as $slug=>$g):?><a href="<?=esc_url(cw_url('guides/'.$slug))?>"><?=esc_html($g['short'])?></a><?php endforeach?>
        </nav>
        <nav aria-label="Account">
            <h2>Account</h2>
            <a href="<?=esc_url(cw_url('login'))?>">Log in</a>
            <a href="<?=esc_url(cw_url('signup'))?>">Create a workspace</a>
        </nav>
    </div>
    <div class="wrap foot-base">
        <p>&copy; <?=esc_html(date('Y'))?> Chimewell. A WordPress template; businesses and people in reviews and sample data are fictional. Net Promoter, NPS and Net Promoter Score are trademarks of Bain &amp; Company, Inc., NICE Systems, Inc. and Fred Reichheld.</p>
    </div>
</footer>
<?php endif?>
<?php wp_footer()?>
</body>
</html>
