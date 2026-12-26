<?php defined('ABSPATH') || exit;
$org=rf_org();
$uid=get_current_user_id();
rf_sweep_org($org);
$screen=(string)get_query_var('rf_app');
$id=(int)get_query_var('rf_id');
$screens=[
    'dashboard'=>['Dashboard',''],
    'inbox'=>['Inbox',''],
    'c'=>['Conversation',''],
    'new'=>['New conversation','conv.reply'],
    'contacts'=>['Contacts',''],
    'contact'=>['Contact',''],
    'replies'=>['Quick replies and templates',''],
    'inboxes'=>['Inboxes and numbers',''],
    'reports'=>['Reports','reports.view'],
    'simulate'=>['Simulator','inboxes.edit'],
    'alerts'=>['Alerts',''],
    'team'=>['Team',''],
    'billing'=>['Plan and billing','team.manage'],
    'settings'=>['Settings',''],
];
if(!isset($screens[$screen]))$screen='404';
elseif($screens[$screen][1] && !rf_can($screens[$screen][1]))$screen='denied';
$conv=null;$contact=null;
if($screen==='c'){
    $conv=rf_get('conv',$id);
    if(!$conv)$screen='404';
    elseif(!rf_can_conv($conv,'view'))$screen='denied';
}
if($screen==='contact'){
    $contact=rf_get('contact',$id);
    if(!$contact)$screen='404';
}
if($screen==='404' || $screen==='denied')status_header($screen==='404'?404:403);
$title=$screens[$screen][0]??($screen==='denied'?'Not allowed':'Not found');
if($conv)$title=rf_contact_name(rf_conv_contact($conv));
if($contact)$title=rf_name($contact->ID);
add_filter('pre_get_document_title',fn()=>$title.' | '.rf_name($org).' | Replyfern',99);
$unread=rf_unread_alerts($org,$uid);
$plan=rf_plan($org);
$user=wp_get_current_user();
// Counts for the side menu.
$all_open=array_filter(rf_visible_convs($org,$uid),fn($c)=>rf_status($c)==='open');
$n_mine=count(array_filter($all_open,fn($c)=>rf_assignee($c)===$uid));
$n_free=count(array_filter($all_open,fn($c)=>!rf_assignee($c)));
$toasts=[
    'welcome'=>'Your workspace is ready. Add your WhatsApp number, then send yourself a test message from the simulator.','joined'=>'Welcome to the team.',
    'sent'=>'Sent.','sent_pending'=>'Sent. Waiting on the customer.','sent_resolved'=>'Sent and resolved.','noted'=>'Note added. Only your team can see it.',
    'taken'=>'It\'s yours now.','assigned'=>'Assignment changed.','status_open'=>'Reopened.','status_pending'=>'Set to waiting on the customer.','status_resolved'=>'Resolved.',
    'details'=>'Details saved.','spam'=>'Marked as spam.','unspam'=>'Taken out of spam.','deleted'=>'Deleted.','started'=>'Template sent. The conversation is waiting on the customer.',
    'window_open'=>'The reply window is still open with this customer, so you can reply freely here.','simulated'=>'Message received from the simulator.',
    'contact_added'=>'Contact added.','contact_saved'=>'Contact saved.','blocked'=>'Contact blocked. Their new messages are dropped.','unblocked'=>'Contact unblocked.',
    'reply_saved'=>'Quick reply saved.','reply_deleted'=>'Quick reply deleted.','tpl_saved'=>'Template saved as a draft. Submit it for approval to use it.','tpl_submitted'=>'Submitted for approval.',
    'tpl_approved'=>'Template approved. It can be sent now.','tpl_rejected'=>'Template rejected.','tpl_deleted'=>'Template deleted.',
    'inbox_added'=>'Inbox added.','inbox_saved'=>'Inbox saved.','inbox_deleted'=>'Inbox deleted.','number_added'=>'Number added in test mode.','number_saved'=>'Number saved.','number_deleted'=>'Number removed.',
    'hours_saved'=>'Business hours saved.','hook_regen'=>'New webhook address and secret. The old ones stop working now.',
    'invited'=>'Invite sent.','invite_cancelled'=>'Invite cancelled.','role'=>'Role changed.','removed'=>'Teammate removed.',
    'settings'=>'Settings saved.','profile'=>'Profile saved.','away'=>'You\'re set as away.','available'=>'You\'re available again.','read'=>'All caught up.',
    'plan'=>'Plan changed.','cancelled_plan'=>'Your plan will end at the end of this period.','resumed'=>'Your plan will keep renewing.',
];
$done=($_SERVER['REQUEST_METHOD']??'GET')==='POST'?'':rf_query('done');
$nav=[
    ['dashboard','Dashboard','layout-dashboard',true,0],
    ['inbox','Inbox','inbox',true,$n_free+$n_mine],
    ['contacts','Contacts','contact',true,0],
    ['replies','Quick replies','message-circle-reply',true,0],
    ['reports','Reports','chart-line',rf_can('reports.view'),0],
    ['inboxes','Inboxes and numbers','route',true,0],
    ['simulate','Simulator','smartphone',rf_can('inboxes.edit'),0],
    ['alerts','Alerts','bell',true,$unread],
    ['team','Team','users',true,0],
    ['billing','Plan and billing','credit-card',rf_can('team.manage'),0],
    ['settings','Settings','settings',true,0],
];
$active=match($screen){'c','new'=>'inbox','contact'=>'contacts',default=>$screen};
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
            <?php rft_brand('brand light')?>
            <button class="side-close" type="button" data-side-close><?=rft_icon('x',20)?><span class="sr">Close menu</span></button>
        </div>
        <div class="ws">
            <span class="org-dot"><?=esc_html(rft_initials(rf_name($org)))?></span>
            <span><b><?=esc_html(rf_name($org))?></b><small><?=esc_html(RF_PLANS[$plan]['name'])?>, <?=esc_html(rf_status_label($org))?></small></span>
        </div>
        <?php if(rf_can('conv.reply')):?><a class="btn primary wide side-add" href="<?=esc_url(rf_app_url('new'))?>"><?=rft_icon('send',17)?>New conversation</a><?php endif?>
        <nav class="side-nav" aria-label="App">
            <?php foreach($nav as [$k,$label,$ic,$show,$count]): if(!$show)continue;?>
            <a href="<?=esc_url(rf_app_url($k))?>" <?=$active===$k?'aria-current="page"':''?>><?=rft_icon($ic,19)?><span><?=esc_html($label)?></span><?php if($count):?><em class="count<?=$k==='inbox' && $n_free?' hot':''?>"><?=$count>99?'99+':$count?></em><?php endif?></a>
            <?php endforeach?>
        </nav>
        <nav class="side-boxes" aria-label="Inboxes">
            <h2>Inboxes</h2>
            <?php foreach(rf_inboxes($org) as $name=>$b):?><a href="<?=esc_url(rf_app_url('inbox',0,['box'=>$name]))?>" <?=$screen==='inbox' && rf_query('box')===$name?'aria-current="page"':''?>><?=rft_inbox($org,$name,false)?><span><?=esc_html($name)?></span></a><?php endforeach?>
        </nav>
        <?php if(rf_can('conv.reply')):?>
        <form method="post" class="avail"><?php rft_nonce('away_toggle')?><input type="hidden" name="back" value="<?=esc_attr(add_query_arg([]))?>">
            <button type="submit" class="avail-btn<?=rf_away($uid)?' is-away':''?>" aria-pressed="<?=rf_away($uid)?'false':'true'?>"><span class="avail-dot" aria-hidden="true"></span><?=rf_away($uid)?'Away':'Available'?><small><?=rf_away($uid)?'Set available':'Set away'?></small></button>
        </form>
        <?php endif?>
    </aside>
    <div class="side-scrim" data-side-close></div>
    <div class="app-body">
        <header class="top">
            <button class="menu-btn app-menu" type="button" aria-expanded="false" aria-controls="side" data-side-open><?=rft_icon('menu',22)?><span class="sr">Menu</span></button>
            <form class="top-search" role="search" action="<?=esc_url(rf_app_url('inbox'))?>">
                <?=rft_icon('search',18)?><label class="sr" for="q">Search conversations</label>
                <input id="q" name="q" type="search" placeholder="Search names, numbers and messages" value="<?=esc_attr(rf_query('q'))?>">
                <input type="hidden" name="view" value="all">
                <kbd aria-hidden="true">/</kbd>
            </form>
            <?php if(!array_filter(rf_numbers($org),fn($n)=>$n['status']!=='test')):?><span class="test-pill" title="No WhatsApp provider is connected. Messages are recorded but not sent."><?=rft_icon('plug',15)?>Test mode</span><?php endif?>
            <a class="bell-btn<?=$unread?' has':''?>" href="<?=esc_url(rf_app_url('alerts'))?>" aria-label="Alerts<?=$unread?', '.$unread.' unread':''?>"><?=rft_icon('bell',21)?><?php if($unread):?><em><?=$unread>9?'9+':$unread?></em><?php endif?></a>
            <details class="me">
                <summary><?=rft_avatar($user->display_name,32)?><span class="sr">Account menu</span></summary>
                <div class="me-menu">
                    <p><b><?=esc_html($user->display_name)?></b><small><?=esc_html($user->user_email)?></small><small><?=esc_html(RF_ROLES[rf_role()][0])?></small></p>
                    <a href="<?=esc_url(rf_app_url('settings'))?>#profile"><?=rft_icon('user-cog',17)?>Your profile</a>
                    <a href="<?=esc_url(home_url('/'))?>"><?=rft_icon('house',17)?>Replyfern website</a>
                    <a href="<?=esc_url(wp_logout_url(rf_url('login')))?>"><?=rft_icon('log-out',17)?>Log out</a>
                </div>
            </details>
        </header>
        <?php if($done && isset($toasts[$done])):?>
        <div class="toast" role="status" data-toast><?=rft_icon('circle-check',18)?><span><?=esc_html($toasts[$done])?></span><button type="button" data-toast-close aria-label="Dismiss"><?=rft_icon('x',16)?></button></div>
        <?php endif?>
        <?php ob_start()?>
        <main id="app-main" class="app-main">
            <?php if($screen==='404' || $screen==='denied'):?>
                <div class="empty big">
                    <?=rft_mark(72)?>
                    <h1 class="h-app"><?=$screen==='404'?'This page isn\'t here':'Your role can\'t open this page'?></h1>
                    <p><?=$screen==='404'?'It may have been deleted, or the link is old.':'Ask an owner or supervisor if you need access.'?></p>
                    <a class="btn primary" href="<?=esc_url(rf_app_url())?>">Go to the dashboard</a>
                </div>
            <?php else:
                require __DIR__.'/'.($screen==='c'?'conv':$screen).'.php';
            endif?>
        </main>
        <?php $rf_main=ob_get_clean();
        // A refusal whose form isn't on this screen (an expired form, a stale tab) still gets said.
        if(!empty($GLOBALS['rf_form']['error']) && empty($GLOBALS['rft_error_shown'])):?>
        <p class="toast bad" role="alert"><?=rft_icon('triangle-alert',18)?><span><?=esc_html($GLOBALS['rf_form']['error'])?></span></p>
        <?php endif; echo $rf_main?>
    </div>
</div>
<?php wp_footer()?>
</body>
</html>
