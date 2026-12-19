<?php defined('ABSPATH') || exit;
$org=vf_org();
$uid=get_current_user_id();
$me=wp_get_current_user();
$screen=(string)get_query_var('vf_app');
$id=(int)get_query_var('vf_id');
// screen => [title, icon, shown in the sidebar, allowed]
$screens=[
    'dashboard'=>['Home','layout-dashboard',true,true],
    'vendors'=>['Vendors','store',true,true],
    'vendor'=>['Vendor','store',false,true],
    'invite'=>['Invite a vendor','send',false,vf_can('vendor.invite')],
    'documents'=>['Documents','files',true,true],
    'checklists'=>['Checklists','list-checks',true,true],
    'team'=>['Team','users',true,true],
    'billing'=>['Billing','credit-card',vf_can('team.manage'),vf_can('team.manage')],
    'settings'=>['Settings','settings',vf_can('settings.edit'),vf_can('settings.edit')],
    'alerts'=>['Alerts','bell',false,true],
    'profile'=>['Your profile','user',false,true],
];
if(isset($screens[$screen]) && !$screens[$screen][3]){
    wp_safe_redirect(vf_app_url());
    exit;
}
vf_sweep_org($org);
$unread=vf_unread($org,$uid);
$seen=(int)get_user_meta($uid,'vf_seen_alert',true);
$recent=vf_alerts($org,$uid,6);
// What's waiting on this person: documents to review, vendors to approve.
$to_review=0;
if(vf_can('doc.review'))foreach(vf_visible_vendors($org,$uid,['meta_query'=>[['key'=>'_vf_state','value'=>['submitted','approved','changes','started'],'compare'=>'IN']]]) as $vv)$to_review+=vf_progress($vv)['review'];
$done_msgs=[
    'welcome'=>'Your workspace is ready with three checklists for your industry. Invite your first vendor next.',
    'joined'=>'You joined the workspace. Welcome aboard.',
    'invited'=>'Invite sent. The vendor has their private link.','vendor_saved'=>'Vendor details saved.','resent'=>'Portal link emailed again.',
    'relinked'=>'New portal link created. The old one stopped working.','noted'=>'Note added.','item_added'=>'Added to the checklist.','item_removed'=>'Removed from the checklist.',
    'doc_approved'=>'Document approved.','doc_rejected'=>'Document rejected. The vendor will see your note.',
    'vendor_approved'=>'Vendor approved. They\'ve been told, and they\'re ready to pay.','changes_sent'=>'Changes requested. The vendor got your message.',
    'vendor_rejected'=>'Vendor rejected.','reopened'=>'Vendor reopened. Their portal is editable again.','restored'=>'Vendor restored.','archived'=>'Vendor archived. Their portal link no longer works.',
    'deleted'=>'Vendor and their documents deleted.','packet_saved'=>'Checklist saved.','packet_deleted'=>'Checklist removed.',
    'invited_member'=>'Invite sent.','revoked'=>'Invite revoked.','member'=>'Role updated.','removed'=>'Removed from the workspace.',
    'profile'=>'Profile saved.','settings'=>'Settings saved.','plan'=>'Plan updated.','cancelled_plan'=>'Your plan will cancel at the end of the period.','resumed'=>'Your plan will renew as usual.',
    'read'=>'All alerts marked as read.',
];
$done=$done_msgs[vf_query('done')]??'';
$stamp=in_array(vf_query('done'),['vendor_approved'],true);
if(!isset($screens[$screen])){
    status_header(404);
    $screens[$screen]=['Not found','info',false,true];
}
$title=$screens[$screen][0];
if($screen==='vendor' && ($vv=vf_get('vendor',$id)) && vf_can_see($vv))$title=vf_name($vv->ID);
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=esc_html($title.' | '.vf_name($org).' | Vouchfold')?></title>
<?php wp_head()?>
</head>
<body class="app-body-wrap screen-<?=esc_attr($screen)?>">
<?php wp_body_open()?>
<a class="skip" href="#app-main">Skip to content</a>
<div class="app">
    <aside class="side" id="side" data-side>
        <?php vft_brand('brand light side-brand')?>
        <div class="ws">
            <p class="ws-name"><?=esc_html(vf_name($org))?></p>
            <p class="ws-plan"><span class="plan-chip p-<?=esc_attr(vf_plan($org))?>"><?=esc_html(VF_PLANS[vf_plan($org)]['name'])?></span><?=esc_html(vf_status_label($org))?></p>
        </div>
        <nav class="side-nav" aria-label="App">
            <?php foreach($screens as $key=>[$label,$icon,$show]): if(!$show)continue;
                $cur=$screen===$key || ($key==='vendors' && in_array($screen,['vendor','invite'],true));?>
                <a href="<?=esc_url(vf_app_url($key))?>" <?=$cur?'aria-current="page"':''?>><?=vft_icon($icon,19)?><span><?=esc_html($label)?></span><?php if($key==='documents' && $to_review):?><em title="Waiting for review"><?=(int)$to_review?></em><?php endif?></a>
            <?php endforeach?>
        </nav>
        <div class="side-user">
            <a class="side-me" href="<?=esc_url(vf_app_url('profile'))?>"><?=vft_avatar($me->display_name,$uid,34)?><span><b><?=esc_html($me->display_name)?></b><?=esc_html(VF_ROLES[vf_role()][0])?></span></a>
            <a class="icon-btn" href="<?=esc_url(wp_logout_url(home_url('/')))?>" title="Log out"><?=vft_icon('log-out',18)?><span class="sr">Log out</span></a>
        </div>
    </aside>
    <div class="app-main">
        <header class="topbar">
            <button class="icon-btn side-toggle" type="button" aria-controls="side" aria-expanded="false" data-side-toggle><?=vft_icon('menu',21)?><span class="sr">Menu</span></button>
            <h1 class="app-title"><?=esc_html($title)?></h1>
            <div class="top-actions">
                <form class="top-search" role="search" action="<?=esc_url(vf_app_url('vendors'))?>">
                    <label><span class="sr">Find a vendor</span><?=vft_icon('search',17)?><input type="search" name="q" placeholder="Find a vendor" value="<?=esc_attr($screen==='vendors'?vf_query('q'):'')?>"></label>
                </form>
                <details class="bell" data-bell>
                    <summary aria-label="Alerts, <?=(int)$unread?> unread"><?=vft_icon('bell',20)?><?php if($unread):?><em data-unread><?=(int)min(99,$unread)?></em><?php endif?></summary>
                    <div class="bell-panel">
                        <p class="bell-head"><b>Alerts</b><a href="<?=esc_url(vf_app_url('alerts'))?>">See all</a></p>
                        <ul class="feed compact">
                        <?php foreach($recent as $a):?>
                            <li class="k-<?=esc_attr(vf_meta($a,'kind'))?><?=$a->ID>$seen?' unread':''?>"><?=vft_alert_icon(vf_meta($a,'kind'))?><a href="<?=esc_url(vft_alert_link($a))?>"><?=esc_html(vf_name($a->ID))?></a><time><?=esc_html(vf_ago($a->post_date))?></time></li>
                        <?php endforeach; if(!$recent):?><li class="empty">No alerts yet. Vendor activity shows up here.</li><?php endif?>
                        </ul>
                    </div>
                </details>
                <?php if(vf_can('vendor.invite') && $screen!=='invite'):?><a class="btn primary" href="<?=esc_url(vf_app_url('invite'))?>"><?=vft_icon('plus',18)?><span>Invite vendor</span></a><?php endif?>
            </div>
        </header>
        <?php if($done):?><div class="toast" role="status" data-toast<?=$stamp?' data-stamp-toast':''?>><?=vft_icon($stamp?'stamp':'circle-check',19)?><span><?=esc_html($done)?></span><button type="button" class="icon-btn" data-toast-close><?=vft_icon('x',16)?><span class="sr">Dismiss</span></button></div><?php endif?>
        <div class="app-content" id="app-main">
            <?php
            $file=__DIR__.'/'.$screen.'.php';
            if($screens[$screen][0]!=='Not found' && is_file($file))require $file;
            else echo '<p class="empty-state">That screen doesn\'t exist. <a href="'.esc_url(vf_app_url()).'">Go home</a></p>';
            ?>
        </div>
    </div>
</div>
<?php if($stamp):?><div class="big-stamp" aria-hidden="true" data-big-stamp><svg viewBox="0 0 120 120"><path class="seal-edge" d="M60 6l7 6 9-2 4 8 9 2 1 9 8 5-3 9 5 8-6 7 2 9-8 4-2 9-9 1-5 8-9-3-8 5-7-6-9 2-4-8-9-2-1-9-8-5 3-9-5-8 6-7-2-9 8-4 2-9 9-1 5-8 9 3z"/><circle cx="60" cy="60" r="34" class="seal-ring"/><path class="seal-check" pathLength="1" d="M45 61l10 10 21-22"/></svg><b>Approved</b></div><?php endif?>
<?php wp_footer()?>
</body>
</html>
