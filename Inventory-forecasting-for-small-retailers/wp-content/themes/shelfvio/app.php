<?php
/* The workspace app: a sidebar shell around one view at a time (?v=…).
 * On /demo/ the sample workspace renders read-only: svp_can() allows only "view". */
defined('ABSPATH') || exit;
require_once __DIR__.'/app-views.php';
$ctx=svp_ctx();
$ws=$ctx['ws'];
$demo=$ctx['demo'];
$flash=svp_take_flash();
$notice=$GLOBALS['svp_notice']??null;

if(!$ws): ?>
<main id="main" class="app-empty">
<div class="auth-card reveal">
<?php svt_brand()?>
<?php if($demo):?>
    <h1>The demo workspace is not loaded</h1>
    <p>An administrator can load it under <b>Shelfvio → Sample data</b> in WordPress admin.</p>
    <a class="btn" href="<?=esc_url(svp_url('signup'))?>">Start your own free trial</a>
<?php else:?>
    <h1>Create your workspace</h1>
    <p>Your account is not part of a store workspace yet.</p>
    <?php if($notice):?><p class="notice error" role="alert"><?=esc_html($notice[1])?></p><?php endif?>
    <form method="post" class="stack"><?php svt_nonce('create-ws')?>
        <label>Store name<input name="store_name" required minlength="2" value="<?=svt_val('store_name')?>"></label>
        <button class="btn">Create workspace</button>
    </form>
<?php endif?>
</div>
</main>
<?php return; endif;

$view=svp_query('v','dashboard');
$views=[
    'dashboard'=>['layout-dashboard','Dashboard'],
    'products'=>['package','Products'],
    'sales'=>['history','Log sales'],
    'reorder'=>['package-plus','Reorder'],
    'orders'=>['clipboard-check','Purchase orders'],
    'alerts'=>['bell','Alerts'],
    'team'=>['users','Team'],
    'billing'=>['credit-card','Billing'],
    'settings'=>['sliders-horizontal','Settings'],
];
$hidden=['product','new','edit','import','order'];
if(!isset($views[$view]) && !in_array($view,$hidden,true))$view='dashboard';
if($demo && in_array($view,['sales','team','billing','settings','new','edit','import'],true))$view='dashboard';
$alerts=svp_alerts($ws);
$plan=svp_plan($ws);
$trial=svp_trial_days($ws);
$user=wp_get_current_user();
$parent=match($view){'product','new','edit','import'=>'products','order'=>'orders',default=>$view};
$reorder_n=count(array_filter(svp_board($ws),fn($r)=>$r['f']['suggest']>0));
?>
<div class="app">
<aside class="side" id="side">
    <div class="side-top"><?php svt_brand(true)?></div>
    <div class="ws-chip"><?=svt_avatar(get_the_title($ws),34)?><span><b><?=esc_html(get_the_title($ws))?></b><small><?=esc_html($plan['name'])?><?=$trial?' trial · '.$trial.' days left':''?></small></span></div>
    <nav class="side-nav" aria-label="Workspace">
    <?php foreach($views as $k=>[$icon,$label]):
        if($demo && in_array($k,['sales','team','billing','settings'],true))continue;
        $badge=$k==='alerts'?count($alerts):($k==='reorder'?$reorder_n:0);?>
        <a href="<?=esc_url(svp_app_url($k==='dashboard'?'':$k))?>"<?=$parent===$k?' aria-current="page"':''?>><?=svt_icon($icon,19)?><span><?=esc_html($label)?></span><?php if($badge):?><em class="badge<?=$k==='alerts'?' hot':''?>"><?=(int)$badge?></em><?php endif?></a>
    <?php endforeach?>
    </nav>
    <div class="side-foot">
    <?php if($demo):?>
        <a class="btn light block" href="<?=esc_url(svp_url('signup'))?>">Start your free trial</a>
        <a class="side-link" href="<?=esc_url(home_url('/'))?>"><?=svt_icon('arrow-right',16)?>Back to the website</a>
    <?php else:?>
        <div class="me"><?=svt_avatar($user->display_name,32)?><span><b><?=esc_html($user->display_name)?></b><small><?=esc_html(SVP_ROLES[$ctx['role']])?></small></span></div>
        <a class="side-link" href="<?=esc_url(wp_logout_url(home_url('/')))?>"><?=svt_icon('log-out',16)?>Log out</a>
    <?php endif?>
    </div>
</aside>
<div class="app-main">
    <header class="app-top">
        <button class="icon-btn side-toggle" aria-controls="side" aria-expanded="false" aria-label="Open navigation"><?=svt_icon('menu',22)?></button>
        <form class="app-search" role="search" action="<?=esc_url(svp_app_url('products'))?>">
            <?php if($demo):?><?php endif?><input type="hidden" name="v" value="products">
            <?=svt_icon('search',17)?><label class="sr" for="app-q">Search products</label><input id="app-q" name="q" type="search" placeholder="Search products or SKUs" value="<?=esc_attr(svp_query('q'))?>">
        </form>
        <div class="top-actions">
            <?php if(svp_can('count')):?><a class="btn ghost small only-wide" href="<?=esc_url(svp_app_url('sales'))?>"><?=svt_icon('history',16)?>Log sales</a><?php endif?>
            <a class="icon-btn bell" href="<?=esc_url(svp_app_url('alerts'))?>" aria-label="<?=count($alerts)?> alerts"><?=svt_icon('bell',21)?><?php if($alerts):?><span class="ping"></span><?php endif?></a>
        </div>
    </header>
    <?php if($demo):?><div class="demo-bar"><?=svt_icon('eye',17)?><span>You are looking around a fictional store, <b>read-only</b>. Sign up to plan your own stock.</span><a href="<?=esc_url(svp_url('signup'))?>">Start free<?=svt_icon('arrow-right',15)?></a></div><?php endif?>
    <main id="main" class="app-body">
        <?php if($flash):?><p class="notice good flash" role="status"><?=svt_icon('check-circle',18)?><?=esc_html($flash)?></p><?php endif?>
        <?php if($notice):?><p class="notice error" role="alert"><?=svt_icon('alert',18)?><?=esc_html($notice[1])?></p><?php endif?>
        <?php if($trial && $trial<=5 && svp_can('billing') && $view!=='billing'):?><p class="notice info"><?=svt_icon('clock',18)?>Your Growth trial ends in <?=$trial?> day<?=$trial>1?'s':''?>. <a href="<?=esc_url(svp_app_url('billing'))?>">Choose a plan</a> or stay on Starter for free.</p><?php endif?>
        <?php ('svt_view_'.$view)($ws); ?>
    </main>
</div>
</div>
<div class="scrim" hidden></div>
