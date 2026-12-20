<?php
defined('ABSPATH') || exit;
if(!lwt_ready()){
    wp_die('Activate the Lapsewren Core plugin to use this theme.');
}
$view=lwt_view();
if($view==='app'){ require __DIR__.'/app/shell.php'; return; }
if($view==='renew'){ require __DIR__.'/view-renew.php'; return; }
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
        <?php lwt_brand()?>
        <nav class="nav" id="nav" aria-label="Main">
            <a href="<?=esc_url(home_url('/#how'))?>">How it works</a>
            <a href="<?=esc_url(lw_url('pricing'))?>" <?=$view==='pricing'?'aria-current="page"':''?>>Pricing</a>
            <a href="<?=esc_url(lw_url('guides'))?>" <?=in_array($view,['guides','guide'],true)?'aria-current="page"':''?>>Guides</a>
            <a href="<?=esc_url(lw_url('compare'))?>" <?=$view==='compare'?'aria-current="page"':''?>>Compare</a>
            <a href="<?=esc_url(lw_url('reviews'))?>" <?=$view==='reviews'?'aria-current="page"':''?>>Reviews</a>
            <span class="nav-end">
                <?php if(is_user_logged_in()):?>
                    <a class="btn ghost" href="<?=esc_url(lw_app_url())?>">Open Lapsewren</a>
                <?php else:?>
                    <a href="<?=esc_url(lw_url('login'))?>">Log in</a>
                    <a class="btn ghost" href="<?=esc_url(lw_url('book-a-demo'))?>" <?=$view==='demo'?'aria-current="page"':''?>>Book a demo</a>
                    <a class="btn primary" href="<?=esc_url(lw_url('signup'))?>">Start free</a>
                <?php endif?>
            </span>
        </nav>
        <button class="menu-btn" type="button" aria-expanded="false" aria-controls="nav" data-menu><?=lwt_icon('menu',22)?><span class="sr">Menu</span></button>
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
            <div class="lost" aria-hidden="true"><?=lwt_mark(110,'hop')?></div>
            <p class="eyebrow">Error 404</p>
            <h1 class="h-page">This page has lapsed</h1>
            <p class="lead">The link may be old, or the page moved. Try the guides or pricing, or go back to the homepage.</p>
            <p class="actions"><a class="btn primary" href="<?=esc_url(home_url('/'))?>">Go to the homepage</a> <a class="btn ghost" href="<?=esc_url(lw_url('guides'))?>">Browse the guides</a></p>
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
    <div class="foot-band" aria-hidden="true">
        <?php foreach(['valid','due','critical','expired','valid','renewing','due','valid'] as $s):?><i class="st-<?=$s?>"></i><?php endforeach?>
    </div>
    <div class="wrap foot-grid">
        <div class="foot-brand">
            <?php lwt_brand('brand light')?>
            <p>Document expiry reminders for small and mid-sized teams. Licenses, insurance, permits and certifications, renewed before they lapse.</p>
            <a class="btn coral" href="<?=esc_url(lw_url('signup'))?>">Start free</a>
        </div>
        <nav aria-label="Product">
            <h2>Product</h2>
            <a href="<?=esc_url(home_url('/#how'))?>">How it works</a>
            <a href="<?=esc_url(lw_url('pricing'))?>">Pricing</a>
            <a href="<?=esc_url(lw_url('compare'))?>">Compare</a>
            <a href="<?=esc_url(lw_url('reviews'))?>">Reviews</a>
            <a href="<?=esc_url(lw_url('book-a-demo'))?>">Book a demo</a>
        </nav>
        <nav aria-label="Guides">
            <h2>Guides</h2>
            <?php foreach(LW_GUIDES as $slug=>$g):?><a href="<?=esc_url(lw_url('guides/'.$slug))?>"><?=esc_html($g['short'])?></a><?php endforeach?>
        </nav>
        <nav aria-label="Account">
            <h2>Account</h2>
            <a href="<?=esc_url(lw_url('login'))?>">Log in</a>
            <a href="<?=esc_url(lw_url('signup'))?>">Create a workspace</a>
        </nav>
    </div>
    <div class="wrap foot-base">
        <p>&copy; <?=esc_html(date('Y'))?> Lapsewren. A WordPress template. The businesses and people in reviews and sample data are fictional. Nothing here is legal advice.</p>
    </div>
</footer>
<?php lwt_helper()?>
<?php endif?>
<?php wp_footer()?>
</body>
</html>
