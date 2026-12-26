<?php defined('ABSPATH') || exit;
$org=dw_org();
$uid=get_current_user_id();
dw_sweep_org($org);
$screen=(string)get_query_var('dw_app');
$id=(int)get_query_var('dw_id');
$staff=dw_is_staff();
$me=dw_my_person();
// Screen => [title, who may open it: '' everyone, 'staff', or a permission]
$screens=[
    'dashboard'=>['Dashboard',''],
    'my'=>['My training',''],
    'matrix'=>['Training matrix','staff'],
    'people'=>['People','staff'],
    'person'=>['Person',''],
    'courses'=>['Required courses','staff'],
    'course'=>['Course','staff'],
    'review'=>['Waiting for check','staff'],
    'sessions'=>['Training sessions',''],
    'session'=>['Session',''],
    'alerts'=>['Alerts',''],
    'team'=>['Team','staff'],
    'billing'=>['Plan and billing','team.manage'],
    'settings'=>['Settings',''],
    'report'=>['Audit report','data.export'],
];
if($screen==='dashboard' && !$staff)$screen='my';
if(!isset($screens[$screen]))$screen='404';
else{
    $need=$screens[$screen][1];
    if($need==='staff' && !$staff)$screen='denied';
    elseif($need && $need!=='staff' && !dw_can($need))$screen='denied';
}
if($screen==='my' && !$me)$screen=$staff?'dashboard':'nolink';
$person=null;$course=null;$session=null;
if($screen==='person'){
    $person=dw_get('person',$id);
    if(!$person || !dw_can_person($person,'view'))$screen=$person?'denied':'404';
}
if($screen==='course'){
    $course=dw_get('course',$id);
    if(!$course)$screen='404';
}
if($screen==='session'){
    $session=dw_get('session',$id);
    if(!$session)$screen='404';
}
if(in_array($screen,['sessions','session'],true) && !dw_limit($org,'sessions') && !dw_sessions($org))$screen='upgrade';
if($screen==='report' && !dw_limit($org,'custom')){$screen_was='report';$screen='upgrade';}
if($screen==='404' || $screen==='denied')status_header($screen==='404'?404:403);
$title=$screens[$screen][0]??match($screen){'denied'=>'Not allowed','upgrade'=>'Upgrade','nolink'=>'My training',default=>'Not found'};
if($person)$title=dw_name($person->ID);
if($course)$title=dw_name($course->ID);
if($session)$title=dw_name($session->ID);
add_filter('pre_get_document_title',fn()=>$title.' | '.dw_name($org).' | Drillwren',99);
$unread=dw_unread($org,$uid);
$queue=$staff?count(dw_review_queue($org,$uid)):0;
$plan=dw_plan($org);
$user=wp_get_current_user();
$toasts=[
    'welcome'=>'Your workspace is ready. Add courses from the library, then add your people.','joined'=>'Welcome. Your training is on this page.',
    'person_added'=>'Added to the roster. Their courses are now due.','person_saved'=>'Details saved.','imported'=>'Roster imported.','person_left'=>'Marked as left. Their records are kept.','person_back'=>'Back on the active roster.','person_deleted'=>'Person and records deleted.',
    'pass_on'=>'Passport link ready. Copy it and send it.','pass_relink'=>'New passport link ready. The old one no longer works.','pass_off'=>'Passport link turned off.','invited'=>'Invite sent.',
    'recorded'=>'Training recorded and accepted.','uploaded'=>'Certificate uploaded. A manager will check it.','verified'=>'Certificate accepted.','rejected'=>'Sent back with your note.','record_deleted'=>'Record deleted.',
    'course_added'=>'Course added. Everyone it applies to now needs it.','course_saved'=>'Course saved.','library'=>'Courses added from the library.','course_archived'=>'Course archived.','course_restored'=>'Course restored.',
    'session_added'=>'Session scheduled. Book people onto it below.','session_saved'=>'Session saved.','booked'=>'Seat booked.','unbooked'=>'Seat released.','completed'=>'Attendance taken. Records renewed.','session_cancelled'=>'Session cancelled. Everyone booked was told.',
    'invite_cancelled'=>'Invite cancelled.','role'=>'Role changed.','removed'=>'Login removed.',
    'settings'=>'Settings saved.','profile'=>'Profile saved.','read'=>'All caught up.','plan'=>'Plan changed.','cancelled_plan'=>'Your plan will end at the end of this period.','resumed'=>'Your plan will keep renewing.',
];
$done=dw_query('done');
$nav=[
    ['dashboard',$staff?'Dashboard':'My training',$staff?'layout-dashboard':'id-card',true],
    ['my','My training','id-card',$staff && $me],
    ['matrix','Training matrix','table-2',$staff],
    ['people','People','users',$staff],
    ['courses','Required courses','award',$staff],
    ['review','Waiting for check','badge-check',$staff && (dw_can('records.verify') || dw_can('records.verify_team'))],
    ['sessions','Sessions','calendar-days',dw_limit($org,'sessions') || dw_sessions($org)],
    ['alerts','Alerts','bell',true],
    ['team','Team','user-cog',$staff],
    ['billing','Plan and billing','credit-card',dw_can('team.manage')],
    ['settings','Settings','settings',true],
];
$active=match($screen){'person'=>'people','course'=>'courses','session'=>'sessions','report'=>'matrix','nolink'=>'dashboard',default=>$screen};
if($screen==='my' && !$staff)$active='dashboard';
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head()?>
</head>
<body <?php body_class('view-app app-'.$screen)?> style="--brand:<?=esc_attr(dw_limit($org,'custom')?dw_oset($org,'color',DW_COLORS[0]):DW_COLORS[0])?>">
<a class="skip" href="#app-main">Skip to content</a>
<div class="app">
    <aside class="side" id="side" data-side>
        <div class="side-top">
            <?php dwt_brand('brand light')?>
            <button class="side-close" type="button" data-side-close><?=dwt_icon('x',20)?><span class="sr">Close menu</span></button>
        </div>
        <div class="ws">
            <span class="org-dot"><?=esc_html(dwt_initials(dw_name($org)))?></span>
            <span><b><?=esc_html(dw_name($org))?></b><small><?=esc_html(DW_PLANS[$plan]['name'])?>, <?=esc_html(dw_status_label($org))?></small></span>
        </div>
        <?php if($staff && (dw_can('records.add') || dw_can('records.add_team'))):?><a class="btn signal wide side-add" href="<?=esc_url(dw_app_url('people',0,['record'=>1]))?>"><?=dwt_icon('plus',18)?>Record training</a>
        <?php elseif($me):?><a class="btn signal wide side-add" href="<?=esc_url(dw_app_url('',0,['upload'=>1]))?>#upload"><?=dwt_icon('upload',18)?>Upload a certificate</a><?php endif?>
        <nav class="side-nav" aria-label="App">
            <?php foreach($nav as [$k,$label,$ic,$show]): if(!$show)continue;?>
            <a href="<?=esc_url(dw_app_url($k))?>" <?=$active===$k?'aria-current="page"':''?>><?=dwt_icon($ic,19)?><span><?=esc_html($label)?></span><?php if($k==='alerts' && $unread):?><em class="count"><?=$unread>99?'99+':$unread?></em><?php endif?><?php if($k==='review' && $queue):?><em class="count hot"><?=$queue?></em><?php endif?></a>
            <?php endforeach?>
        </nav>
        <?php $cap=dw_limit($org,'people');if($cap && $staff):$used=count(dw_people($org));?>
        <div class="usage">
            <span><b><?=$used?></b> of <?=$cap?> people tracked</span>
            <span class="meter"><i style="width:<?=min(100,(int)round($used/$cap*100))?>%"></i></span>
            <?php if(dw_can('team.manage')):?><a href="<?=esc_url(dw_app_url('billing'))?>">Upgrade</a><?php endif?>
        </div>
        <?php endif?>
    </aside>
    <div class="side-scrim" data-side-close></div>
    <div class="app-body">
        <header class="top">
            <button class="menu-btn app-menu" type="button" aria-expanded="false" aria-controls="side" data-side-open><?=dwt_icon('menu',22)?><span class="sr">Menu</span></button>
            <?php if($staff):?>
            <form class="top-search" role="search" action="<?=esc_url(dw_app_url('people'))?>">
                <?=dwt_icon('search',18)?><label class="sr" for="q">Search people</label>
                <input id="q" name="q" type="search" placeholder="Search people, positions, sites" value="<?=esc_attr(dw_query('q'))?>">
                <kbd aria-hidden="true">/</kbd>
            </form>
            <?php else:?><p class="top-hello">Hi <?=esc_html(strtok($user->display_name,' '))?></p><?php endif?>
            <a class="bell-btn<?=$unread?' has':''?>" href="<?=esc_url(dw_app_url('alerts'))?>" aria-label="Alerts<?=$unread?', '.$unread.' unread':''?>"><?=dwt_icon('bell',21)?><?php if($unread):?><em><?=$unread>9?'9+':$unread?></em><?php endif?></a>
            <details class="me">
                <summary><?=dwt_avatar($user->display_name,32)?><span class="sr">Account menu</span></summary>
                <div class="me-menu">
                    <p><b><?=esc_html($user->display_name)?></b><small><?=esc_html($user->user_email)?></small><small><?=esc_html(DW_ROLES[dw_role()][0])?></small></p>
                    <a href="<?=esc_url(dw_app_url('settings'))?>#profile"><?=dwt_icon('user-cog',17)?>Your profile</a>
                    <a href="<?=esc_url(home_url('/'))?>"><?=dwt_icon('house',17)?>Drillwren website</a>
                    <a href="<?=esc_url(wp_logout_url(dw_url('login')))?>"><?=dwt_icon('log-out',17)?>Log out</a>
                </div>
            </details>
        </header>
        <?php if($done && isset($toasts[$done])):?>
        <div class="toast" role="status" data-toast><?=dwt_icon('circle-check',18)?><span><?=esc_html($toasts[$done])?></span><button type="button" data-toast-close aria-label="Dismiss"><?=dwt_icon('x',16)?></button></div>
        <?php endif?>
        <?php ob_start()?>
        <main id="app-main" class="app-main">
            <?php if(in_array($screen,['404','denied','upgrade','nolink'],true)):?>
                <div class="empty big">
                    <?=dwt_mark(72,'nod')?>
                    <h1 class="h-app"><?=match($screen){'404'=>'This page isn\'t here','denied'=>'Your role can\'t open this page','upgrade'=>'This is on a paid plan','nolink'=>'Your login isn\'t linked to the roster yet'}?></h1>
                    <p><?=match($screen){'404'=>'It may have been deleted, or the link is old.','denied'=>'Ask an owner or compliance admin if you need access.','upgrade'=>($screen_was??'')==='report'?'The printable audit report comes with Business. On Team you can still export the audit CSV.':'Training sessions come with Team and Business.','nolink'=>'Ask your manager to invite you from your entry on the roster, so your training shows here.'}?></p>
                    <a class="btn primary" href="<?=esc_url($screen==='upgrade' && dw_can('billing.manage')?dw_app_url('billing'):dw_app_url())?>"><?=$screen==='upgrade' && dw_can('billing.manage')?'See plans':'Go to the dashboard'?></a>
                </div>
            <?php else:
                require __DIR__.'/'.$screen.'.php';
            endif?>
        </main>
        <?php $dw_main=ob_get_clean();
        // A refusal whose form isn't on this screen (an expired form, a stale tab) still gets said.
        if(!empty($GLOBALS['dw_form']['error']) && empty($GLOBALS['dwt_error_shown'])):?>
        <p class="toast bad" role="alert"><?=dwt_icon('triangle-alert',18)?><span><?=esc_html($GLOBALS['dw_form']['error'])?></span></p>
        <?php endif; echo $dw_main?>
    </div>
</div>
<?php wp_footer()?>
</body>
</html>
