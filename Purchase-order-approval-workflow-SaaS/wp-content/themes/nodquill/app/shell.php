<?php defined('ABSPATH') || exit;
$org=nq_org();
$uid=get_current_user_id();
nq_sweep_org($org);
$screen=(string)get_query_var('nq_app');
$id=(int)get_query_var('nq_id');
$screens=[
    'dashboard'=>['Dashboard',''],
    'orders'=>['Purchase orders',''],
    'order'=>['Purchase order',''],
    'new'=>['New purchase order','po.create'],
    'edit'=>['Edit purchase order',''],
    'approvals'=>['Waiting for you',''],
    'vendors'=>['Vendors',''],
    'vendor'=>['Vendor',''],
    'rules'=>['Approval rules',''],
    'budgets'=>['Departments and budgets',''],
    'alerts'=>['Alerts',''],
    'team'=>['Team',''],
    'billing'=>['Plan and billing','team.manage'],
    'settings'=>['Settings',''],
];
if(!isset($screens[$screen]))$screen='404';
elseif($screens[$screen][1] && !nq_can($screens[$screen][1]))$screen='denied';
$po=null;$vendor=null;
if(in_array($screen,['order','edit'],true)){
    $po=nq_get('po',$id);
    if(!$po || !nq_can_po($po,$screen==='edit'?'po.edit':'po.view'))$screen=$po?'denied':'404';
    elseif($screen==='edit' && !in_array(nq_status($po),['draft','changes'],true)){wp_safe_redirect(nq_app_url('order',$po->ID));exit;}
}
if($screen==='vendor' && $id){
    $vendor=nq_get('vendor',$id);
    if(!$vendor)$screen='404';
}elseif($screen==='vendor' && !nq_can('vendors.edit'))$screen='denied';
if($screen==='404' || $screen==='denied')status_header($screen==='404'?404:403);
$title=$screens[$screen][0]??($screen==='denied'?'Not allowed':'Not found');
if($po && $screen==='order')$title=nq_number($po).' '.nq_name($po->ID);
if($vendor)$title=nq_name($vendor->ID);
add_filter('pre_get_document_title',fn()=>$title.' | '.nq_name($org).' | Nodquill',99);
$unread=nq_unread($org,$uid);
$queue=count(nq_approval_queue($org,$uid));
$plan=nq_plan($org);
$user=wp_get_current_user();
$toasts=[
    'welcome'=>'Your workspace is ready. Add a vendor, check your approval rules, then raise your first order.','joined'=>'Welcome to the team.',
    'saved'=>'Draft saved.','submitted'=>'Sent for approval. The first approver has been told.','auto'=>'Under every approval threshold, so it was approved straight away.',
    'file_failed'=>'The order was saved, but the quote wasn\'t: '.(string)get_transient('nq_upload_error_'.$uid),'copied'=>'Copied into a new draft.',
    'withdrawn'=>'Pulled back to draft.','approved'=>'Approved. The order is ready to send to the vendor.','step_approved'=>'Signed. The next approver has been told.',
    'returned'=>'Sent back to the requester with your note.','rejected'=>'Order rejected.','issued'=>'Order sent. Copy the vendor link and share it.','issued_mail'=>'Order emailed to the vendor.',
    'relinked'=>'New vendor link ready. The old one no longer works.','received'=>'Delivery received in full.','partial'=>'Partial delivery recorded.',
    'matched'=>'Invoice matches what was received.','held'=>'Invoice held: it doesn\'t match what was received.','closed'=>'Order closed.','cancelled'=>'Order cancelled.',
    'deleted'=>'Order deleted.','commented'=>'Comment added.',
    'vendor_added'=>'Vendor added.','vendor_saved'=>'Vendor saved.','vendor_archived'=>'Vendor archived.','vendor_restored'=>'Vendor restored.',
    'rule_saved'=>'Step saved.','rule_saved_off'=>'Step saved, but turned off: Starter runs one step.','rule_on'=>'Step turned on.','rule_off'=>'Step turned off.','rule_moved'=>'Order of steps changed.','rule_deleted'=>'Step deleted.',
    'depts'=>'Departments saved.','invited'=>'Invite sent.','invite_cancelled'=>'Invite cancelled.','role'=>'Role changed.','removed'=>'Teammate removed.',
    'settings'=>'Settings saved.','profile'=>'Profile saved.','read'=>'All caught up.','plan'=>'Plan changed.','cancelled_plan'=>'Your plan will end at the end of this period.','resumed'=>'Your plan will keep renewing.',
];
$done=nq_query('done');
$nav=[
    ['dashboard','Dashboard','layout-dashboard',true],
    ['approvals','Waiting for you','stamp',nq_can('po.approve') || $queue],
    ['orders','Purchase orders','receipt',true],
    ['vendors','Vendors','store',true],
    ['rules','Approval rules','git-branch',true],
    ['budgets','Departments and budgets','piggy-bank',true],
    ['alerts','Alerts','bell',true],
    ['team','Team','users',true],
    ['billing','Plan and billing','credit-card',nq_can('team.manage')],
    ['settings','Settings','settings',true],
];
$active=match($screen){'order','edit','new'=>'orders','vendor'=>'vendors',default=>$screen};
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head()?>
</head>
<body <?php body_class('view-app app-'.$screen)?>>
<a class="skip" href="#app-main">Skip to content</a>
<div class="app">
    <aside class="side" id="side" data-side>
        <div class="side-top">
            <?php nqt_brand('brand light')?>
            <button class="side-close" type="button" data-side-close><?=nqt_icon('x',20)?><span class="sr">Close menu</span></button>
        </div>
        <div class="ws">
            <span class="org-dot"><?=esc_html(nqt_initials(nq_name($org)))?></span>
            <span><b><?=esc_html(nq_name($org))?></b><small><?=esc_html(NQ_PLANS[$plan]['name'])?>, <?=esc_html(nq_status_label($org))?></small></span>
        </div>
        <?php if(nq_can('po.create')):?><a class="btn canary wide side-add" href="<?=esc_url(nq_app_url('new'))?>"><?=nqt_icon('plus',18)?>New purchase order</a><?php endif?>
        <nav class="side-nav" aria-label="App">
            <?php foreach($nav as [$k,$label,$ic,$show]): if(!$show)continue;?>
            <a href="<?=esc_url(nq_app_url($k))?>" <?=$active===$k?'aria-current="page"':''?>><?=nqt_icon($ic,19)?><span><?=esc_html($label)?></span><?php if($k==='alerts' && $unread):?><em class="count"><?=$unread>99?'99+':$unread?></em><?php endif?><?php if($k==='approvals' && $queue):?><em class="count hot"><?=$queue?></em><?php endif?></a>
            <?php endforeach?>
        </nav>
        <?php $cap=nq_limit($org,'pos');if($cap):$used=nq_month_po_count($org);?>
        <div class="usage">
            <span><b><?=$used?></b> of <?=$cap?> orders this month</span>
            <span class="meter"><i style="width:<?=min(100,(int)round($used/$cap*100))?>%"></i></span>
            <?php if(nq_can('team.manage')):?><a href="<?=esc_url(nq_app_url('billing'))?>">Upgrade</a><?php endif?>
        </div>
        <?php endif?>
    </aside>
    <div class="side-scrim" data-side-close></div>
    <div class="app-body">
        <header class="top">
            <button class="menu-btn app-menu" type="button" aria-expanded="false" aria-controls="side" data-side-open><?=nqt_icon('menu',22)?><span class="sr">Menu</span></button>
            <form class="top-search" role="search" action="<?=esc_url(nq_app_url('orders'))?>">
                <?=nqt_icon('search',18)?><label class="sr" for="q">Search orders</label>
                <input id="q" name="q" type="search" placeholder="Search orders, vendors, PO numbers" value="<?=esc_attr(nq_query('q'))?>">
                <kbd aria-hidden="true">/</kbd>
            </form>
            <a class="bell-btn<?=$unread?' has':''?>" href="<?=esc_url(nq_app_url('alerts'))?>" aria-label="Alerts<?=$unread?', '.$unread.' unread':''?>"><?=nqt_icon('bell',21)?><?php if($unread):?><em><?=$unread>9?'9+':$unread?></em><?php endif?></a>
            <details class="me">
                <summary><?=nqt_avatar($user->display_name,32)?><span class="sr">Account menu</span></summary>
                <div class="me-menu">
                    <p><b><?=esc_html($user->display_name)?></b><small><?=esc_html($user->user_email)?></small><small><?=esc_html(NQ_ROLES[nq_role()][0])?></small></p>
                    <a href="<?=esc_url(nq_app_url('settings'))?>#profile"><?=nqt_icon('user-cog',17)?>Your profile</a>
                    <a href="<?=esc_url(home_url('/'))?>"><?=nqt_icon('house',17)?>Nodquill website</a>
                    <a href="<?=esc_url(wp_logout_url(nq_url('login')))?>"><?=nqt_icon('log-out',17)?>Log out</a>
                </div>
            </details>
        </header>
        <?php if($done && isset($toasts[$done])):?>
        <div class="toast<?=in_array($done,['file_failed','held','rule_saved_off'],true)?' warn':''?>" role="status" data-toast><?=nqt_icon(in_array($done,['file_failed','held','rule_saved_off'],true)?'triangle-alert':'circle-check',18)?><span><?=esc_html($toasts[$done])?></span><button type="button" data-toast-close aria-label="Dismiss"><?=nqt_icon('x',16)?></button></div>
        <?php endif?>
        <main id="app-main" class="app-main">
            <?php if($screen==='404' || $screen==='denied'):?>
                <div class="empty big">
                    <?=nqt_mark(72)?>
                    <h1 class="h-app"><?=$screen==='404'?'This page isn\'t here':'Your role can\'t open this page'?></h1>
                    <p><?=$screen==='404'?'It may have been deleted, or the link is old.':'Ask an owner or finance admin if you need access.'?></p>
                    <a class="btn primary" href="<?=esc_url(nq_app_url())?>">Go to the dashboard</a>
                </div>
            <?php else:
                $file=match($screen){'new','edit'=>'edit','vendor'=>'vendor',default=>$screen};
                require __DIR__.'/'.$file.'.php';
            endif?>
        </main>
    </div>
</div>
<?php wp_footer()?>
</body>
</html>
