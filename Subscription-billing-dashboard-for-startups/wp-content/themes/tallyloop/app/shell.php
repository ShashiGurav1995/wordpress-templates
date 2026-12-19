<?php defined('ABSPATH') || exit;
$org=tl_org();
$uid=get_current_user_id();
$me=wp_get_current_user();
$screen=get_query_var('tl_app');
$screens=[
    'dashboard'=>['Dashboard','layout-dashboard'],
    'subscriptions'=>['Subscriptions','repeat'],
    'subscription'=>['Subscription','repeat'],
    'customers'=>['Customers','users'],
    'invoices'=>['Invoices','receipt-text'],
    'invoice'=>['Invoice','receipt-text'],
    'plans'=>['Plans','tag'],
    'automations'=>['Automations','workflow'],
    'team'=>['Team','user-plus'],
    'billing'=>['Billing','credit-card'],
    'settings'=>['Settings','settings'],
    'alerts'=>['Alerts','bell'],
];
$nav=['dashboard','subscriptions','customers','invoices','plans','automations','team','billing','settings'];
$parent=['subscription'=>'subscriptions','invoice'=>'invoices'];
tl_sweep_org($org);
$unread=tl_unread($org,$uid);
$past_due=count(tl_posts('sub',$org,['fields'=>'ids','meta_query'=>[['key'=>'_tl_status','value'=>'past_due']]]));
$done_msgs=[
    'welcome'=>'Your workspace is ready, with starter plans you can edit. Add your first customer to see the loop run.',
    'joined'=>'You joined the workspace.',
    'customer_saved'=>'Customer saved.','customer_deleted'=>'Customer deleted.',
    'plan_saved'=>'Plan saved.','plan_deleted'=>'Plan deleted.','plan_archived'=>'This plan has subscriptions, so it was archived instead of deleted.',
    'sub_started'=>'Subscription started.','sub_saved'=>'Subscription updated. The new price applies from the next renewal.','sub_paused'=>'Subscription paused. It no longer counts towards MRR.',
    'sub_resumed'=>'Subscription resumed.','sub_cancel_end'=>'The subscription will cancel at the end of its period.','sub_canceled'=>'Subscription canceled.',
    'sub_kept'=>'Scheduled cancellation removed.','sub_reactivated'=>'Subscription reactivated and invoiced.','sub_deleted'=>'Subscription deleted with its invoices.',
    'billing_run'=>'Billing run finished.',
    'inv_paid'=>'Invoice marked paid.','inv_retry_ok'=>'Retry succeeded. The invoice is paid.','inv_retry_failed'=>'The card was declined again.',
    'inv_reminded'=>'Reminder sent with the pay link.','inv_voided'=>'Invoice voided.',
    'automations'=>'Automations saved.',
    'invited'=>'Invite sent.','revoked'=>'Invite revoked.','role'=>'Role updated.','removed'=>'Removed from the workspace.',
    'settings'=>'Settings saved.','plan'=>'Recurveil plan updated.','cancelled'=>'Your Recurveil plan will cancel at the end of the period.','resumed'=>'Your Recurveil plan will renew as usual.',
    'read'=>'All alerts marked as read.',
];
$done=$done_msgs[tl_query('done')]??'';
if($done && tl_query('done')==='billing_run'){
    $n=(int)tl_query('n');
    $done=$n?'Billing run finished: '.$n.' renewal'.($n===1?'':'s').' invoiced.':'Billing run finished. Nothing was due today.';
}
$bad=in_array(tl_query('done'),['inv_retry_failed'],true);
if(!isset($screens[$screen])){
    status_header(404);
    $screens[$screen]=['Not found','info'];
}
$title=$screens[$screen][0];
if($screen==='subscription' && !get_query_var('tl_id'))$title='New subscription';
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=esc_html($title.' | '.tl_name($org).' | Recurveil')?></title>
<?php wp_head()?>
</head>
<body class="app-body">
<a class="skip" href="#app-main">Skip to content</a>
<div class="app">
    <aside class="side" id="side" data-side>
        <?php tlt_brand('brand side-brand')?>
        <div class="ws">
            <p class="ws-name"><?=esc_html(tl_name($org))?></p>
            <p class="ws-plan"><span class="plan-chip p-<?=esc_attr(tl_plan($org))?>"><?=esc_html(TL_PLANS[tl_plan($org)]['name'])?></span><?=esc_html(tl_status_label($org))?></p>
        </div>
        <nav class="side-nav" aria-label="App">
            <?php foreach($nav as $key):[$label,$icon]=$screens[$key];
                $cur=$screen===$key || ($parent[$screen]??'')===$key;?>
                <a href="<?=esc_url(tl_app_url($key))?>" <?=$cur?'aria-current="page"':''?>><?=tlt_icon($icon,19)?><span><?=esc_html($label)?></span><?php if($key==='subscriptions' && $past_due):?><em title="<?=(int)$past_due?> past due"><?=(int)$past_due?></em><?php endif?></a>
            <?php endforeach?>
        </nav>
        <div class="side-user">
            <?=tlt_avatar($me->display_name,$uid,34)?>
            <span><b><?=esc_html($me->display_name)?></b><?=esc_html(TL_ROLES[tl_role()][0])?></span>
            <a class="icon-btn" href="<?=esc_url(wp_logout_url(home_url('/')))?>" title="Log out"><?=tlt_icon('log-out',18)?><span class="sr">Log out</span></a>
        </div>
    </aside>
    <div class="app-main">
        <header class="topbar">
            <button class="icon-btn side-toggle" type="button" aria-controls="side" aria-expanded="false" data-side-toggle><?=tlt_icon('menu',21)?><span class="sr">Menu</span></button>
            <h1 class="app-title"><?=esc_html($title)?></h1>
            <div class="top-actions">
                <details class="bell" data-bell>
                    <summary aria-label="Alerts, <?=(int)$unread?> unread"><?=tlt_icon('bell',20)?><?php if($unread):?><em data-unread><?=(int)min(99,$unread)?></em><?php endif?></summary>
                    <div class="bell-panel">
                        <p class="bell-head"><b>Alerts</b><a href="<?=esc_url(tl_app_url('alerts'))?>">See all</a></p>
                        <?php tlt_feed(tl_alerts($org,6),(int)get_user_meta($uid,'tl_seen_alert',true),'No alerts yet. You\'ll see one when a payment fails or a trial is about to end.')?>
                    </div>
                </details>
                <?php if(tl_can('sub.manage')):?><a class="btn primary" aria-label="New subscription" href="<?=esc_url(tl_app_url('subscription'))?>"><?=tlt_icon('plus',18)?><span>New subscription</span></a><?php endif?>
            </div>
        </header>
        <?php if($done):?><div class="toast<?=$bad?' bad':''?>" role="status" data-toast><?=tlt_icon($bad?'triangle-alert':'circle-check',19)?><span><?=esc_html($done)?></span><button type="button" class="icon-btn" data-toast-close><?=tlt_icon('x',16)?><span class="sr">Dismiss</span></button></div><?php endif?>
        <main class="app-content" id="app-main">
            <?php
            $file=__DIR__.'/'.$screen.'.php';
            if(isset($done_msgs) && is_file($file) && $screens[$screen][0]!=='Not found')require $file;
            else echo '<p class="empty-state">That screen doesn\'t exist. <a href="'.esc_url(tl_app_url()).'">Go to the dashboard</a></p>';
            ?>
        </main>
    </div>
</div>
<?php wp_footer()?>
</body>
</html>
