<?php defined('ABSPATH') || exit;
$org=sw_org();
$uid=get_current_user_id();
sw_sweep_org($org);
$screen=(string)get_query_var('sw_app');
$id=(int)get_query_var('sw_id');
$screens=[
    'dashboard'=>['Dashboard',''],
    'docs'=>['Library',''],
    'doc'=>['Document',''],
    'new'=>['New document','doc.create'],
    'edit'=>['Edit document',''],
    'reviews'=>['Reviews',''],
    'reading'=>['To read',''],
    'spaces'=>['Spaces',''],
    'alerts'=>['Alerts',''],
    'team'=>['Team',''],
    'billing'=>['Plan and billing','team.manage'],
    'settings'=>['Settings',''],
];
if(!isset($screens[$screen]))$screen='404';
elseif($screens[$screen][1] && !sw_can($screens[$screen][1]))$screen='denied';
$doc=null;
if(in_array($screen,['doc','edit'],true)){
    $doc=sw_get('doc',$id);
    if(!$doc || !sw_can_doc($doc,$screen==='edit'?'edit':'read')){
        if($doc && $screen==='edit' && sw_can_doc($doc,'read')){wp_safe_redirect(sw_app_url('doc',$doc->ID));exit;}
        $screen=$doc?'denied':'404';
    }
}
if($screen==='404' || $screen==='denied')status_header($screen==='404'?404:403);
$title=$screens[$screen][0]??($screen==='denied'?'Not allowed':'Not found');
if($doc && in_array($screen,['doc','edit'],true))$title=($screen==='edit'?'Edit: ':'').sw_shown($doc)['title'];
add_filter('pre_get_document_title',fn()=>$title.' | '.sw_name($org).' | Sopwren',99);
$unread=sw_unread($org,$uid);
$queue=count(sw_review_queue($org,$uid));
$to_read=count(sw_reading_list($org,$uid));
$plan=sw_plan($org);
$user=wp_get_current_user();
$toasts=[
    'welcome'=>'Your workspace is ready. Name your spaces, then write or copy in your first procedure.','joined'=>'Welcome to the team.',
    'saved'=>'Draft saved. Only you and the editors can see it.','submitted'=>'Sent for review. The reviewer has been told.','published'=>'Published. Everyone now reads this version.',
    'withdrawn'=>'Pulled back from review.','returned'=>'Sent back to the author with your note.','discarded'=>'Draft discarded. The published version is unchanged.',
    'confirmed'=>'Confirmed as still correct. The next review date moved on.','signed'=>'Signed. Thanks for reading it.','flagged'=>'Flagged. The owner has been told.',
    'flag_closed'=>'Flag closed.','archived'=>'Archived.','restored'=>'Restored from the archive.','deleted'=>'Deleted.',
    'shared'=>'Share link is on. Copy it and send it.','relinked'=>'New share link ready. The old one no longer works.','unshared'=>'Share link turned off.',
    'copied'=>'Copied into a new draft.','commented'=>'Comment added.','reminded'=>'Reminder sent to everyone who hasn\'t signed.',
    'space_added'=>'Space added.','space_saved'=>'Space saved.','space_deleted'=>'Space deleted.',
    'invited'=>'Invite sent.','invite_cancelled'=>'Invite cancelled.','role'=>'Role changed.','removed'=>'Teammate removed.',
    'settings'=>'Settings saved.','profile'=>'Profile saved.','read'=>'All caught up.','plan'=>'Plan changed.','cancelled_plan'=>'Your plan will end at the end of this period.','resumed'=>'Your plan will keep renewing.',
];
$done=sw_query('done');
$nav=[
    ['dashboard','Dashboard','layout-dashboard',true],
    ['docs','Library','library',true],
    ['reading','To read','book-check',true],
    ['reviews','Reviews','square-pen',sw_can('doc.review') || $queue || sw_can('doc.create')],
    ['spaces','Spaces','folder-tree',true],
    ['alerts','Alerts','bell',true],
    ['team','Team','users',true],
    ['billing','Plan and billing','credit-card',sw_can('team.manage')],
    ['settings','Settings','settings',true],
];
$active=match($screen){'doc','edit'=>'docs','new'=>'docs',default=>$screen};
$spaces=sw_spaces($org);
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
            <?php swt_brand('brand light')?>
            <button class="side-close" type="button" data-side-close><?=swt_icon('x',20)?><span class="sr">Close menu</span></button>
        </div>
        <div class="ws">
            <span class="org-dot"><?=esc_html(swt_initials(sw_name($org)))?></span>
            <span><b><?=esc_html(sw_name($org))?></b><small><?=esc_html(SW_PLANS[$plan]['name'])?>, <?=esc_html(sw_status_label($org))?></small></span>
        </div>
        <?php if(sw_can('doc.create')):?><a class="btn primary wide side-add" href="<?=esc_url(sw_app_url('new'))?>"><?=swt_icon('plus',18)?>New document</a><?php endif?>
        <nav class="side-nav" aria-label="App">
            <?php foreach($nav as [$k,$label,$ic,$show]): if(!$show)continue;?>
            <a href="<?=esc_url(sw_app_url($k))?>" <?=$active===$k?'aria-current="page"':''?>><?=swt_icon($ic,19)?><span><?=esc_html($label)?></span><?php if($k==='alerts' && $unread):?><em class="count"><?=$unread>99?'99+':$unread?></em><?php endif?><?php if($k==='reviews' && $queue):?><em class="count hot"><?=$queue?></em><?php endif?><?php if($k==='reading' && $to_read):?><em class="count hot"><?=$to_read?></em><?php endif?></a>
            <?php endforeach?>
        </nav>
        <nav class="side-spaces" aria-label="Spaces">
            <h2>Spaces</h2>
            <?php foreach($spaces as $name=>$s):?><a href="<?=esc_url(sw_app_url('docs',0,['space'=>$name]))?>" <?=$screen==='docs' && sw_query('space')===$name?'aria-current="page"':''?>><?=swt_tab($org,$name,false)?><span><?=esc_html($name)?></span></a><?php endforeach?>
        </nav>
        <?php $cap=sw_limit($org,'docs');if($cap):$used=sw_doc_count($org);?>
        <div class="usage">
            <span><b><?=$used?></b> of <?=$cap?> documents</span>
            <span class="meter"><i style="width:<?=min(100,(int)round($used/$cap*100))?>%"></i></span>
            <?php if(sw_can('team.manage')):?><a href="<?=esc_url(sw_app_url('billing'))?>">Upgrade</a><?php endif?>
        </div>
        <?php endif?>
    </aside>
    <div class="side-scrim" data-side-close></div>
    <div class="app-body">
        <header class="top">
            <button class="menu-btn app-menu" type="button" aria-expanded="false" aria-controls="side" data-side-open><?=swt_icon('menu',22)?><span class="sr">Menu</span></button>
            <form class="top-search" role="search" action="<?=esc_url(sw_app_url('docs'))?>">
                <?=swt_icon('search',18)?><label class="sr" for="q">Search documents</label>
                <input id="q" name="q" type="search" placeholder="Search procedures, checklists, policies" value="<?=esc_attr(sw_query('q'))?>">
                <kbd aria-hidden="true">/</kbd>
            </form>
            <a class="bell-btn<?=$unread?' has':''?>" href="<?=esc_url(sw_app_url('alerts'))?>" aria-label="Alerts<?=$unread?', '.$unread.' unread':''?>"><?=swt_icon('bell',21)?><?php if($unread):?><em><?=$unread>9?'9+':$unread?></em><?php endif?></a>
            <details class="me">
                <summary><?=swt_avatar($user->display_name,32)?><span class="sr">Account menu</span></summary>
                <div class="me-menu">
                    <p><b><?=esc_html($user->display_name)?></b><small><?=esc_html($user->user_email)?></small><small><?=esc_html(SW_ROLES[sw_role()][0])?></small></p>
                    <a href="<?=esc_url(sw_app_url('settings'))?>#profile"><?=swt_icon('user-cog',17)?>Your profile</a>
                    <a href="<?=esc_url(home_url('/'))?>"><?=swt_icon('house',17)?>Sopwren website</a>
                    <a href="<?=esc_url(wp_logout_url(sw_url('login')))?>"><?=swt_icon('log-out',17)?>Log out</a>
                </div>
            </details>
        </header>
        <?php if($done && isset($toasts[$done])):?>
        <div class="toast" role="status" data-toast><?=swt_icon('circle-check',18)?><span><?=esc_html($toasts[$done])?></span><button type="button" data-toast-close aria-label="Dismiss"><?=swt_icon('x',16)?></button></div>
        <?php endif?>
        <?php ob_start()?>
        <main id="app-main" class="app-main">
            <?php if($screen==='404' || $screen==='denied'):?>
                <div class="empty big">
                    <?=swt_mark(72)?>
                    <h1 class="h-app"><?=$screen==='404'?'This page isn\'t here':'Your role can\'t open this page'?></h1>
                    <p><?=$screen==='404'?'It may have been deleted, or the link is old.':'Ask an owner or knowledge manager if you need access.'?></p>
                    <a class="btn primary" href="<?=esc_url(sw_app_url())?>">Go to the dashboard</a>
                </div>
            <?php else:
                $file=match($screen){'new','edit'=>'edit',default=>$screen};
                require __DIR__.'/'.$file.'.php';
            endif?>
        </main>
        <?php $sw_main=ob_get_clean();
        // A refusal whose form isn't on this screen (an expired form, a stale tab) still gets said.
        if(!empty($GLOBALS['sw_form']['error']) && empty($GLOBALS['swt_error_shown'])):?>
        <p class="toast bad" role="alert"><?=swt_icon('triangle-alert',18)?><span><?=esc_html($GLOBALS['sw_form']['error'])?></span></p>
        <?php endif; echo $sw_main?>
    </div>
</div>
<?php wp_footer()?>
</body>
</html>
