<?php defined('ABSPATH') || exit;
$org=ds_org();
$uid=get_current_user_id();
$me=wp_get_current_user();
$screen=get_query_var('ds_app');
$admin=ds_can('team.manage');
if($screen==='billing' && !$admin){
    wp_safe_redirect(ds_app_url());
    exit;
}
// screen => [title, icon, shown in the sidebar]
$screens=[
    'dashboard'=>['Home','layout-dashboard',true],
    'leave'=>['Leave','tree-palm',true],
    'request'=>['Request leave','calendar-plus',false],
    'calendar'=>['Calendar','calendar-days',true],
    'attendance'=>['Attendance','clock',true],
    'team'=>['Team','users',true],
    'policies'=>['Policies','book-open',true],
    'billing'=>['Billing','credit-card',$admin],
    'settings'=>['Settings','settings',ds_can('settings.edit')],
    'alerts'=>['Alerts','bell',false],
    'profile'=>['Your profile','user',false],
];
ds_sweep_org($org);
$unread=ds_unread($org,$uid);
$seen=(int)get_user_meta($uid,'ds_seen_alert',true);
$recent=ds_alerts($org,$uid,6);
$to_approve=0;
if(ds_is_approver()){
    foreach(ds_posts('leave',$org,['meta_query'=>[['key'=>'_ds_state','value'=>'pending']]]) as $l)if(ds_can_approve_for((int)$l->post_author))$to_approve++;
}
$done_msgs=[
    'welcome'=>'Your workspace is ready, with four leave types and this year\'s US holidays. Invite your team next.',
    'joined'=>'You joined the workspace. Welcome aboard.',
    'requested'=>'Request sent. You\'ll get an alert when it\'s decided.','booked'=>'Booked. It\'s on the calendar.','logged'=>'Leave logged and approved.',
    'updated'=>'Request updated.','cancelled'=>'Leave cancelled.','deleted'=>'Request deleted.',
    'approved'=>'Approved. They\'ve been told.','declined'=>'Declined. They\'ve been told why.',
    'clocked_in'=>'Clocked in. Have a good shift.','clocked_out'=>'Clocked out. See you next time.','resumed'=>'Welcome back. Your break has been counted.',
    'day_saved'=>'Timesheet saved.','day_deleted'=>'Timesheet entry deleted.',
    'type_saved'=>'Leave type saved.','type_deleted'=>'Leave type removed.','policy_saved'=>'Work week and rules saved.',
    'holiday_saved'=>'Holiday added.','holiday_deleted'=>'Holiday removed.','holidays_seeded'=>'Federal holidays added.',
    'invited'=>'Invite sent.','revoked'=>'Invite revoked.','member'=>'Role and team updated.','removed'=>'Removed from the workspace.','adjusted'=>'Balance adjusted.',
    'profile'=>'Profile saved.','settings'=>'Settings saved.','kiosk'=>'New kiosk link created. The old one no longer works.',
    'plan'=>'Plan updated.','cancelled_plan'=>'Your plan will cancel at the end of the period.','plan_resumed'=>'Your plan will renew as usual.',
    'read'=>'All alerts marked as read.',
];
$done=$done_msgs[ds_query('done')]??'';
if(!isset($screens[$screen])){
    status_header(404);
    $screens[$screen]=['Not found','info',false];
}
$title=$screens[$screen][0];
$today=ds_now()->format('Y-m-d');
$myday=ds_day_record($org,$uid,$today);
$clocked=$myday && ds_meta($myday,'out')==='';
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=esc_html($title.' | '.ds_name($org).' | Dayglint')?></title>
<?php wp_head()?>
</head>
<body class="app-body-wrap screen-<?=esc_attr($screen)?>">
<?php wp_body_open()?>
<a class="skip" href="#app-main">Skip to content</a>
<div class="app">
    <aside class="side" id="side" data-side>
        <?php dst_brand('brand side-brand')?>
        <div class="ws">
            <p class="ws-name"><?=esc_html(ds_name($org))?></p>
            <p class="ws-plan"><span class="plan-chip p-<?=esc_attr(ds_plan($org))?>"><?=esc_html(DS_PLANS[ds_plan($org)]['name'])?></span><?=esc_html(ds_status_label($org))?></p>
        </div>
        <nav class="side-nav" aria-label="App">
            <?php foreach($screens as $key=>[$label,$icon,$show]): if(!$show)continue;
                $cur=$screen===$key || ($key==='leave' && $screen==='request');?>
                <a href="<?=esc_url(ds_app_url($key))?>" <?=$cur?'aria-current="page"':''?>><?=dst_icon($icon,19)?><span><?=esc_html($label)?></span><?php if($key==='leave' && $to_approve):?><em title="Waiting for your approval"><?=(int)$to_approve?></em><?php endif?></a>
            <?php endforeach?>
        </nav>
        <div class="side-user">
            <a class="side-me" href="<?=esc_url(ds_app_url('profile'))?>"><?=dst_avatar($me->display_name,$uid,34)?><span><b><?=esc_html($me->display_name)?></b><?=esc_html(DS_ROLES[ds_role()][0].' · '.ds_team_of($uid))?></span></a>
            <a class="icon-btn" href="<?=esc_url(wp_logout_url(home_url('/')))?>" title="Log out"><?=dst_icon('log-out',18)?><span class="sr">Log out</span></a>
        </div>
    </aside>
    <div class="app-main">
        <header class="topbar">
            <button class="icon-btn side-toggle" type="button" aria-controls="side" aria-expanded="false" data-side-toggle><?=dst_icon('menu',21)?><span class="sr">Menu</span></button>
            <h1 class="app-title"><?=esc_html($screen==='request'?(get_query_var('ds_id')?'Change request':'Request leave'):$title)?></h1>
            <div class="top-actions">
                <?php if(ds_can('clock')):?>
                <form method="post" class="clock-form">
                    <?php dst_nonce('clock')?><input type="hidden" name="back" value="<?=$screen==='attendance'?'attendance':''?>">
                    <button class="clock-btn<?=$clocked?' on':''?>" type="submit" data-clockbtn <?php if($clocked):?>data-since="<?=esc_attr(ds_meta($myday,'date').'T'.ds_meta($myday,'in'))?>" data-break="<?=(int)ds_meta($myday,'break')?>"<?php endif?>>
                        <span class="cb-dot"></span><span class="cb-label"><?=$clocked?'Clock out':'Clock in'?></span><?php if($clocked):?><b data-clocktimer><?=esc_html(ds_hm(ds_worked($myday)))?></b><?php endif?>
                    </button>
                </form>
                <?php endif?>
                <details class="bell" data-bell>
                    <summary aria-label="Alerts, <?=(int)$unread?> unread"><?=dst_icon('bell',20)?><?php if($unread):?><em data-unread><?=(int)min(99,$unread)?></em><?php endif?></summary>
                    <div class="bell-panel">
                        <p class="bell-head"><b>Alerts</b><a href="<?=esc_url(ds_app_url('alerts'))?>">See all</a></p>

                        <ul class="feed compact">
                        <?php foreach($recent as $a):?>
                            <li class="k-<?=esc_attr(ds_meta($a,'kind'))?><?=$a->ID>$seen?' unread':''?>"><?=dst_alert_icon(ds_meta($a,'kind'))?><a href="<?=esc_url(dst_alert_link($a))?>"><?=esc_html(dst_alert_text($a))?></a><time><?=esc_html(ds_ago($a->post_date))?></time></li>
                        <?php endforeach; if(!$recent):?><li class="empty">No alerts yet. Requests and decisions show up here.</li><?php endif?>
                        </ul>
                    </div>
                </details>
                <?php if(ds_can('leave.request') && $screen!=='request'):?><a class="btn primary" href="<?=esc_url(ds_app_url('request'))?>"><?=dst_icon('plus',18)?><span>Request leave</span></a><?php endif?>
            </div>
        </header>
        <?php if($done):?><div class="toast" role="status" data-toast><?=dst_icon('circle-check',19)?><span><?=esc_html($done)?></span><button type="button" class="icon-btn" data-toast-close><?=dst_icon('x',16)?><span class="sr">Dismiss</span></button></div><?php endif?>
        <?php if(ds_error('clock')):?><div class="toast bad" role="alert" data-toast><?=dst_icon('triangle-alert',19)?><span><?=esc_html(ds_error('clock'))?></span><button type="button" class="icon-btn" data-toast-close><?=dst_icon('x',16)?><span class="sr">Dismiss</span></button></div><?php endif?>
        <div class="app-content" id="app-main">
            <?php
            $file=__DIR__.'/'.$screen.'.php';
            if(isset($screens[$screen]) && $screens[$screen][0]!=='Not found' && is_file($file))require $file;
            else echo '<p class="empty-state">That screen doesn\'t exist. <a href="'.esc_url(ds_app_url()).'">Go home</a></p>';
            ?>
        </div>
    </div>
</div>
<?php wp_footer()?>
</body>
</html>
