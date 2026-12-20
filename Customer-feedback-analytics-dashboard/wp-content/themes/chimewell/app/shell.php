<?php defined('ABSPATH') || exit;
$org=cw_org();
$uid=get_current_user_id();
$me=wp_get_current_user();
$screen=(string)get_query_var('cw_app');
$id=(int)get_query_var('cw_id');
// screen => [title, icon, shown in the sidebar, allowed]
$screens=[
    'dashboard'=>['Dashboard','layout-dashboard',true,true],
    'feedback'=>['Feedback','inbox',true,true],
    'item'=>['Feedback','message-square-text',false,true],
    'add'=>['Add feedback','plus',false,cw_can('feedback.add')],
    'surveys'=>['Survey links','link',true,true],
    'topics'=>['Topics','tags',true,true],
    'alerts'=>['Alerts','bell-ring',true,true],
    'team'=>['Team','users',true,true],
    'billing'=>['Billing','credit-card',cw_can('team.manage'),cw_can('team.manage')],
    'settings'=>['Settings','settings',cw_can('settings.edit'),cw_can('settings.edit')],
    'profile'=>['Your profile','user',false,true],
];
if(isset($screens[$screen]) && !$screens[$screen][3]){
    wp_safe_redirect(cw_app_url());
    exit;
}
cw_sweep_org($org);
$unread=cw_unread($org,$uid);
$seen=(int)get_user_meta($uid,'cw_seen_alert',true);
$recent=cw_alerts($org,$uid,6);
$mine=cw_feedback_count($org,['status'=>'open','assignee'=>(string)$uid]);
$fresh=cw_feedback_count($org,['status'=>'new']);
$n=(int)cw_query('n');$sk=(int)cw_query('skipped');
$done_msgs=[
    'welcome'=>'Your workspace is ready, with topics for your industry and two alert rules. Create your first survey link next.',
    'joined'=>'You joined the workspace. Welcome aboard.',
    'added'=>'Feedback added and tagged.','updated'=>'Saved.','noted'=>'Note added.','replied'=>'Reply saved and sent.','reply_saved'=>'Reply saved. No customer email is on file.','reply_failed'=>'Reply saved, but the email could not be sent.','deleted'=>'Feedback deleted.','moved'=>'Moved.',
    'bulk'=>$n.' '.($n===1?'item':'items').' updated'.($sk?', '.$sk.' skipped because they\'re assigned to someone else':'').'.',
    'imported'=>$n.' rows imported and tagged'.($sk?', '.$sk.' skipped':'').'.',
    'survey_created'=>'Survey link created. Copy it below and share it.','survey_saved'=>'Survey saved.','survey_deleted'=>'Survey deleted. Its link no longer works.',
    'topic_saved'=>'Topic saved. '.$n.' '.($n===1?'comment was':'comments were').' re-tagged.','topic_deleted'=>'Topic deleted.',
    'rule_saved'=>'Alert rule saved.','rule_toggled'=>'Alert rule updated.','rule_deleted'=>'Alert rule deleted.','read'=>'All alerts marked as read.',
    'invited'=>'Invite sent.','revoked'=>'Invite revoked.','member'=>'Role updated.','removed'=>'Removed from the workspace.',
    'profile'=>'Profile saved.','settings'=>'Settings saved.','plan'=>'Plan updated.','cancelled_plan'=>'Your plan will cancel at the end of the period.','resumed'=>'Your plan will renew as usual.',
];
$done=$done_msgs[cw_query('done')]??'';
if(!isset($screens[$screen])){
    status_header(404);
    $screens[$screen]=['Not found','info',false,true];
}
$title=$screens[$screen][0];
if($screen==='item' && ($rr=cw_row($id)))$title='Feedback #'.$rr->id;
elseif($screen==='item')status_header(404);
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=esc_html($title.' | '.cw_name($org).' | Chimewell')?></title>
<?php wp_head()?>
</head>
<body class="app-body-wrap screen-<?=esc_attr($screen)?>">
<?php wp_body_open()?>
<a class="skip" href="#app-main">Skip to content</a>
<div class="app">
    <aside class="side" id="side" data-side>
        <?php cwt_brand('brand light side-brand')?>
        <div class="ws">
            <p class="ws-name"><?=esc_html(cw_name($org))?></p>
            <p class="ws-plan"><span class="plan-chip p-<?=esc_attr(cw_plan($org))?>"><?=esc_html(CW_PLANS[cw_plan($org)]['name'])?></span><?=esc_html(cw_status_label($org))?></p>
        </div>
        <nav class="side-nav" aria-label="App">
            <?php foreach($screens as $key=>[$label,$icon,$show]): if(!$show)continue;
                $cur=$screen===$key || ($key==='feedback' && in_array($screen,['item','add'],true));?>
                <a href="<?=esc_url(cw_app_url($key))?>" <?=$cur?'aria-current="page"':''?>><?=cwt_icon($icon,19)?><span><?=esc_html($label)?></span><?php if($key==='feedback' && $fresh):?><em title="New feedback"><?=(int)min(99,$fresh)?></em><?php endif?></a>
            <?php endforeach?>
        </nav>
        <?php if($mine):?><a class="side-queue" href="<?=esc_url(cw_app_url('feedback',0,['assignee'=>'me','status'=>'open']))?>"><?=cwt_icon('user-round-check',17)?><span><b><?=(int)$mine?></b> assigned to you</span></a><?php endif?>
        <?php $max=(int)cw_limit($org,'responses'); if($max): $used=cw_month_responses($org); $pct=min(100,(int)round($used/$max*100));?>
        <div class="side-usage"><p><span>Responses this month</span><b><?=number_format($used)?> / <?=number_format($max)?></b></p><i style="--p:<?=$pct?>%" class="<?=$pct>=80?'warn':''?>"></i></div>
        <?php endif?>
        <div class="side-user">
            <a class="side-me" href="<?=esc_url(cw_app_url('profile'))?>"><?=cwt_avatar($me->display_name,$uid,34)?><span><b><?=esc_html($me->display_name)?></b><?=esc_html(CW_ROLES[cw_role()][0])?></span></a>
            <a class="icon-btn" href="<?=esc_url(wp_logout_url(home_url('/')))?>" title="Log out"><?=cwt_icon('log-out',18)?><span class="sr">Log out</span></a>
        </div>
    </aside>
    <div class="side-scrim" data-side-scrim></div>
    <div class="app-main">
        <header class="topbar">
            <button class="icon-btn side-toggle" type="button" aria-controls="side" aria-expanded="false" data-side-toggle><?=cwt_icon('menu',21)?><span class="sr">Menu</span></button>
            <h1 class="app-title"><?=esc_html($title)?></h1>
            <div class="top-actions">
                <form class="top-search" role="search" action="<?=esc_url(cw_app_url('feedback'))?>">
                    <label><span class="sr">Search feedback</span><?=cwt_icon('search',17)?><input type="search" name="q" placeholder="Search comments" value="<?=esc_attr($screen==='feedback'?cw_query('q'):'')?>"></label>
                </form>
                <details class="bell" data-bell>
                    <summary aria-label="Alerts, <?=(int)$unread?> unread"><span class="bell-ico<?=$unread?' ringing':''?>"><?=cwt_icon('bell',20)?></span><?php if($unread):?><em data-unread><?=(int)min(99,$unread)?></em><?php endif?></summary>
                    <div class="bell-panel">
                        <p class="bell-head"><b>Alerts</b><a href="<?=esc_url(cw_app_url('alerts'))?>">See all</a></p>
                        <ul class="feed compact">
                        <?php foreach($recent as $a):?>
                            <li class="k-<?=esc_attr(cw_meta($a,'kind'))?><?=$a->ID>$seen?' unread':''?>"><?=cwt_alert_icon(cw_meta($a,'kind'))?><a href="<?=esc_url(cwt_alert_link($a))?>"><?=esc_html(cw_name($a->ID))?></a><time><?=esc_html(cw_ago($a->post_date))?></time></li>
                        <?php endforeach; if(!$recent):?><li class="empty">No alerts yet. Low scores and urgent comments show up here.</li><?php endif?>
                        </ul>
                        <?php if($unread):?><form method="post"><?php cwt_nonce('alerts_read')?><button class="link-btn" type="submit" data-mark-read>Mark all as read</button></form><?php endif?>
                    </div>
                </details>
                <?php if(cw_can('feedback.add') && $screen!=='add'):?><a class="btn primary" href="<?=esc_url(cw_app_url('add'))?>"><?=cwt_icon('plus',18)?><span>Add feedback</span></a><?php endif?>
            </div>
        </header>
        <?php if(!empty($GLOBALS['cw_form']['denied'])):?><div class="toast bad" role="alert" data-toast><?=cwt_icon('lock',19)?><span><?=esc_html($GLOBALS['cw_form']['error'])?></span><button type="button" class="icon-btn" data-toast-close><?=cwt_icon('x',16)?><span class="sr">Dismiss</span></button></div><?php endif?>
        <?php if($done):?><div class="toast" role="status" data-toast><?=cwt_icon('circle-check',19)?><span><?=esc_html($done)?></span><button type="button" class="icon-btn" data-toast-close><?=cwt_icon('x',16)?><span class="sr">Dismiss</span></button></div><?php endif?>
        <div class="app-content" id="app-main">
            <?php
            $file=__DIR__.'/'.$screen.'.php';
            if($screens[$screen][0]!=='Not found' && is_file($file))require $file;
            else echo '<p class="empty-state">That screen doesn\'t exist. <a href="'.esc_url(cw_app_url()).'">Go to the dashboard</a></p>';
            ?>
        </div>
    </div>
</div>
<?php wp_footer()?>
</body>
</html>
