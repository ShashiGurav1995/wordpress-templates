<?php defined('ABSPATH') || exit;
$org=lw_org();
$uid=get_current_user_id();
lw_sweep_org($org);
$screen=(string)get_query_var('lw_app');
$id=(int)get_query_var('lw_id');
$screens=[
    'dashboard'=>['Dashboard','layout-dashboard',''],
    'documents'=>['Documents','files',''],
    'doc'=>['Document','file-text',''],
    'new'=>['Add a document','file-plus','doc.create'],
    'edit'=>['Edit document','pencil',''],
    'rules'=>['Reminder rules','workflow',''],
    'alerts'=>['Alerts','bell',''],
    'team'=>['Team','users',''],
    'billing'=>['Plan and billing','credit-card','team.manage'],
    'settings'=>['Settings','settings',''],
    'import'=>['Import and export','file-spreadsheet','data.export'],
];
if(!isset($screens[$screen]))$screen='404';
elseif($screens[$screen][2] && !lw_can($screens[$screen][2]))$screen='denied';
$doc=null;
if(in_array($screen,['doc','edit'],true)){
    $doc=lw_get('doc',$id);
    if(!$doc || !lw_can_doc($doc,$screen==='edit'?'doc.edit':'doc.view'))$screen=$doc?'denied':'404';
}
if($screen==='404' || $screen==='denied')status_header($screen==='404'?404:403);
$title=$screens[$screen][0]??($screen==='denied'?'Not allowed':'Not found');
if($doc && $screen==='doc')$title=lw_name($doc->ID);
add_filter('pre_get_document_title',fn()=>$title.' | '.lw_name($org).' | Lapsewren',99);
$unread=lw_unread($org,$uid);
$plan=lw_plan($org);
$user=wp_get_current_user();
$toasts=[
    'welcome'=>'Your workspace is ready. Add your first document, or import a spreadsheet.','joined'=>'Welcome to the team.',
    'added'=>'Document added. Its reminders are scheduled.','saved'=>'Changes saved.','file_failed'=>'The details were saved, but the file wasn\'t: '.(string)get_transient('lw_upload_error_'.$uid),
    'renewing'=>'Renewal started.','stopped'=>'Renewal stopped.','renewed'=>'Renewed. The reminders start again from the new date.',
    'link'=>'Holder link ready. Copy it and send it.','link_sent'=>'Link emailed to the holder.','link_off'=>'Link turned off.','sent_back'=>'Upload sent back to the holder.',
    'snoozed'=>'Reminders paused.','unsnoozed'=>'Reminders back on.','noted'=>'Note added.','archived'=>'Document archived.','restored'=>'Document restored.','deleted'=>'Document deleted.',
    'rule_saved'=>'Rule saved.','rule_on'=>'Rule turned on.','rule_off'=>'Rule turned off.','rule_deleted'=>'Rule deleted.',
    'invited'=>'Invite sent.','invite_cancelled'=>'Invite cancelled.','role'=>'Role changed.','removed'=>'Teammate removed.',
    'settings'=>'Settings saved.','profile'=>'Profile saved.','read'=>'All caught up.','plan'=>'Plan changed.','cancelled'=>'Your plan will end at the end of this period.','resumed'=>'Your plan will keep renewing.','imported'=>'Import finished.',
];
$done=lw_query('done');
$nav=[
    ['dashboard','Dashboard','layout-dashboard',true],
    ['documents','Documents','files',true],
    ['rules','Reminder rules','workflow',true],
    ['alerts','Alerts','bell',true],
    ['team','Team','users',true],
    ['import','Import and export','file-spreadsheet',lw_can('data.export')],
    ['billing','Plan and billing','credit-card',lw_can('team.manage')],
    ['settings','Settings','settings',true],
];
$active=in_array($screen,['doc','edit','new'],true)?'documents':$screen;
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
            <?php lwt_brand()?>
            <button class="side-close" type="button" data-side-close><?=lwt_icon('x',20)?><span class="sr">Close menu</span></button>
        </div>
        <div class="ws">
            <span class="org-dot"><?=esc_html(lwt_initials(lw_name($org)))?></span>
            <span><b><?=esc_html(lw_name($org))?></b><small><?=esc_html(LW_PLANS[$plan]['name'])?> · <?=esc_html(lw_status_label($org))?></small></span>
        </div>
        <?php if(lw_can('doc.create')):?><a class="btn primary wide side-add" href="<?=esc_url(lw_app_url('new'))?>"><?=lwt_icon('plus',18)?>Add document</a><?php endif?>
        <nav class="side-nav" aria-label="App">
            <?php foreach($nav as [$k,$label,$ic,$show]): if(!$show)continue;?>
            <a href="<?=esc_url(lw_app_url($k))?>" <?=$active===$k?'aria-current="page"':''?>><?=lwt_icon($ic,19)?><span><?=esc_html($label)?></span><?php if($k==='alerts' && $unread):?><em class="count"><?=$unread>99?'99+':$unread?></em><?php endif?></a>
            <?php endforeach?>
        </nav>
        <?php $limit=lw_limit($org,'docs');if($limit):$used=lw_doc_count($org);?>
        <div class="usage">
            <span><b><?=$used?></b> of <?=$limit?> documents</span>
            <span class="meter"><i style="width:<?=min(100,(int)round($used/$limit*100))?>%"></i></span>
            <?php if(lw_can('team.manage') && $plan!=='business'):?><a href="<?=esc_url(lw_app_url('billing'))?>">Upgrade</a><?php endif?>
        </div>
        <?php endif?>
    </aside>
    <div class="side-scrim" data-side-close></div>
    <div class="app-body">
        <header class="top">
            <button class="menu-btn app-menu" type="button" aria-expanded="false" aria-controls="side" data-side-open><?=lwt_icon('menu',22)?><span class="sr">Menu</span></button>
            <form class="top-search" role="search" action="<?=esc_url(lw_app_url('documents'))?>">
                <?=lwt_icon('search',18)?><label class="sr" for="q">Search documents</label>
                <input id="q" name="q" type="search" placeholder="Search documents, holders, numbers" value="<?=esc_attr(lw_query('q'))?>">
                <kbd aria-hidden="true">/</kbd>
            </form>
            <a class="bell-btn<?=$unread?' has':''?>" href="<?=esc_url(lw_app_url('alerts'))?>" aria-label="Alerts<?=$unread?', '.$unread.' unread':''?>"><?=lwt_icon('bell',21)?><?php if($unread):?><em><?=$unread>9?'9+':$unread?></em><?php endif?></a>
            <details class="me">
                <summary><?=lwt_avatar($user->display_name,32)?><span class="sr">Account menu</span></summary>
                <div class="me-menu">
                    <p><b><?=esc_html($user->display_name)?></b><small><?=esc_html($user->user_email)?> · <?=esc_html(LW_ROLES[lw_role()][0])?></small></p>
                    <a href="<?=esc_url(lw_app_url('settings'))?>#profile"><?=lwt_icon('user-cog',17)?>Your profile</a>
                    <a href="<?=esc_url(home_url('/'))?>"><?=lwt_icon('house',17)?>Lapsewren website</a>
                    <a href="<?=esc_url(wp_logout_url(lw_url('login')))?>"><?=lwt_icon('log-out',17)?>Log out</a>
                </div>
            </details>
        </header>
        <?php if($done && isset($toasts[$done])):?>
        <div class="toast<?=$done==='file_failed'?' warn':''?>" role="status" data-toast><?=lwt_icon($done==='file_failed'?'triangle-alert':'circle-check',18)?><span><?=esc_html($toasts[$done])?></span><button type="button" data-toast-close aria-label="Dismiss"><?=lwt_icon('x',16)?></button></div>
        <?php endif?>
        <main id="app-main" class="app-main">
            <?php
            if($screen==='404' || $screen==='denied'):?>
                <div class="empty big">
                    <?=lwt_mark(80,'hop')?>
                    <h1 class="h-app"><?=$screen==='404'?'This page isn\'t here':'Your role can\'t open this page'?></h1>
                    <p><?=$screen==='404'?'It may have been deleted, or the link is old.':'Ask an owner or admin if you need access.'?></p>
                    <a class="btn primary" href="<?=esc_url(lw_app_url())?>">Go to the dashboard</a>
                </div>
            <?php else:
                $file=in_array($screen,['new','edit'],true)?'edit':$screen;
                require __DIR__.'/'.$file.'.php';
            endif?>
        </main>
    </div>
</div>
<?php wp_footer()?>
</body>
</html>
