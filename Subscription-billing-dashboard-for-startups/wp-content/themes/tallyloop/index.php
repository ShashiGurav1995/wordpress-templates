<?php
defined('ABSPATH') || exit;
if(!tlt_ready()){
    wp_die('Activate the Recurveil Billing plugin to use this theme.');
}
$view=tlt_view();
if($view==='app'){ require __DIR__.'/app/shell.php'; return; }
if($view==='pay'){ require __DIR__.'/view-pay.php'; return; }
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
        <?php tlt_brand()?>
        <nav class="nav" id="nav" aria-label="Main">
            <details class="nav-group">
                <summary>Product <?=tlt_icon('chevron-down',14)?></summary>
                <div>
                <?php foreach(['preview'=>['layout-dashboard','Dashboard demo'],'loop'=>['repeat','How it works'],'subscriptions'=>['layers','Subscriptions'],'automations'=>['zap','Automations'],'roles'=>['users','Team permissions']] as $key=>[$icon,$name]):?>
                    <a href="<?=esc_url(home_url('/#'.$key))?>"><?=tlt_icon($icon,17)?><?=esc_html($name)?></a>
                <?php endforeach?>
                </div>
            </details>
            <a href="<?=esc_url(tl_url('pricing'))?>" <?=$view==='pricing'?'aria-current="page"':''?>>Pricing</a>
            <details class="nav-group">
                <summary>Resources <?=tlt_icon('chevron-down',14)?></summary>
                <div>
                    <a href="<?=esc_url(tl_url('metrics'))?>"><?=tlt_icon('calculator',17)?>SaaS calculators</a>
                    <a href="<?=esc_url(tl_url('compare'))?>"><?=tlt_icon('git-compare-arrows',17)?>Compare tools</a>
                    <a href="<?=esc_url(tl_url('reviews'))?>"><?=tlt_icon('star',17)?>Reviews</a>
                </div>
            </details>
            <a href="<?=esc_url(tl_url('book-a-demo'))?>" <?=$view==='demo'?'aria-current="page"':''?>>Book a demo</a>
            <span class="nav-end">
                <?php if(is_user_logged_in()):?>
                    <a class="btn primary" href="<?=esc_url(tl_app_url())?>">Open dashboard <?=tlt_icon('arrow-right',17)?></a>
                <?php else:?>
                    <a href="<?=esc_url(tl_url('login'))?>">Log in</a>
                    <a class="btn primary" href="<?=esc_url(tl_url('signup'))?>">Get started <?=tlt_icon('arrow-right',16)?></a>
                <?php endif?>
            </span>
        </nav>
        <button class="menu-btn" type="button" aria-expanded="false" aria-controls="nav" data-menu><?=tlt_icon('menu',22)?><span class="sr">Menu</span></button>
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
    case 'metrics': case 'metric': require __DIR__.'/view-metrics.php'; break;
    case 'login': case 'signup': require __DIR__.'/view-auth.php'; break;
    case '404': ?>
        <section class="wrap page-pad narrow">
            <h1 class="h-page">That page isn't here</h1>
            <p class="lead">The link may be old. Try the metric calculators or pricing, or go back to the homepage.</p>
            <p class="actions"><a class="btn primary" href="<?=esc_url(home_url('/'))?>">Go to the homepage</a> <a class="btn ghost" href="<?=esc_url(tl_url('metrics'))?>">Open the calculators</a></p>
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
            <?php tlt_brand()?>
            <p>Subscription billing for startups: plans, renewals, failed-payment recovery and the MRR numbers your investors ask about.</p>
            <a class="btn primary" href="<?=esc_url(tl_url('signup'))?>">Start free</a>
        </div>
        <nav aria-label="Product">
            <h2>Product</h2>
            <a href="<?=esc_url(home_url('/#loop'))?>">How it works</a>
            <a href="<?=esc_url(tl_url('pricing'))?>">Pricing</a>
            <a href="<?=esc_url(tl_url('compare'))?>">Compare</a>
            <a href="<?=esc_url(tl_url('reviews'))?>">Reviews</a>
            <a href="<?=esc_url(tl_url('book-a-demo'))?>">Book a demo</a>
        </nav>
        <nav aria-label="Calculators">
            <h2>Calculators</h2>
            <?php foreach(TL_GUIDES as $slug=>$g):?><a href="<?=esc_url(tl_url('metrics/'.$slug))?>"><?=esc_html($g['short'])?></a><?php endforeach?>
        </nav>
        <nav aria-label="Account">
            <h2>Account</h2>
            <a href="<?=esc_url(tl_url('login'))?>">Log in</a>
            <a href="<?=esc_url(tl_url('signup'))?>">Create a workspace</a>
        </nav>
    </div>
    <div class="wrap foot-base">
        <p>&copy; <?=esc_html(date('Y'))?> Recurveil. A WordPress template; people and companies in reviews and sample data are fictional.</p>
    </div>
</footer>
<div class="helper" data-helper>
    <button class="helper-btn" type="button" aria-expanded="false" aria-controls="helper-panel" data-helper-toggle>
        <span class="helper-ico"><?=tlt_icon('message-circle',24)?></span><span class="helper-x"><?=tlt_icon('x',22)?></span><span class="sr">Questions about Recurveil</span>
    </button>
    <section class="helper-panel" id="helper-panel" aria-label="Quick answers" hidden>
        <header>
            <img src="<?=esc_url(tlt_asset('mark.svg'))?>" width="30" height="30" alt="">
            <div><b>Quick answers</b><span>Usually all you need before signing up</span></div>
        </header>
        <div class="helper-body">
            <p class="bubble">Hi. Pick a question and the answer appears here.</p>
            <div class="helper-q">
                <?php foreach(array_slice(TLT_FAQ,0,4) as $i=>[$q,$a]):?>
                <button type="button" data-helper-q="<?=$i?>"><?=esc_html($q)?></button>
                <template data-helper-a="<?=$i?>"><?=esc_html($a)?></template>
                <?php endforeach?>
            </div>
            <div class="helper-log" aria-live="polite" data-helper-log></div>
        </div>
        <footer><a class="btn primary" href="<?=esc_url(tl_url('book-a-demo'))?>"><?=tlt_icon('calendar',17)?>Book a 30-minute walkthrough</a></footer>
    </section>
</div>
<?php endif?>
<?php wp_footer()?>
</body>
</html>
