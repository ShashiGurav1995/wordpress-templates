<?php defined('ABSPATH') || exit;
$uid=get_current_user_id();
nb_sweep();
$screen=(string)get_query_var('nb_app');
$id=(int)get_query_var('nb_id');
$teacher=nb_is_instructor();
$mod=nb_is_moderator();
$team=nb_team_of($uid);
$manager=nb_is_team_manager();
// Screen => [title, who may open it: '' everyone, 'teacher', 'moderator', 'teacher|moderator']
$screens=[
    'home'=>['My learning',''],'learn'=>['Lesson',''],'certificates'=>['Certificates',''],'hours'=>['Office hours',''],'alerts'=>['Notifications',''],'account'=>['Account and plan',''],
    'teach'=>['Teaching','teacher'],'course'=>['Course','teacher|moderator'],'lesson'=>['Lesson','teacher|moderator'],'students'=>['Students','teacher'],'grading'=>['Marking','teacher'],'earnings'=>['Earnings','teacher'],'preview'=>['Preview','teacher|moderator'],
    'team'=>['Team',''],'moderate'=>['Moderation','moderator'],
];
if(!isset($screens[$screen]))$screen='404';
else{
    $need=$screens[$screen][1];
    $ok=$need===''||($need==='teacher' && $teacher)||($need==='moderator' && $mod)||($need==='teacher|moderator' && ($teacher||$mod));
    if(!$ok)$screen=$need==='teacher'?'notteacher':'denied';
}
$course=null;$lesson=null;
if(in_array($screen,['learn','preview'],true) || ($screen==='course' && $id)){
    $course=nb_get_course($id);
    if(!$course)$screen='404';
    elseif($screen==='course' && !nb_can_edit_course($course))$screen='denied';
    elseif($screen==='preview' && !nb_can_edit_course($course))$screen='denied';
    elseif($screen==='learn' && !nb_course_live($course) && !nb_can_edit_course($course))$screen='404';
}
if($screen==='lesson'){
    $lesson=$id?nb_get_lesson($id):null;
    $course=$lesson?nb_course_of($lesson):nb_get_course((int)nb_query('course'));
    if(!$course || ($id && !$lesson))$screen='404';
    elseif(!nb_can_edit_course($course))$screen='denied';
}
if(in_array($screen,['404','denied'],true))status_header($screen==='404'?404:403);
$title=$screens[$screen][0]??match($screen){'denied'=>'Not allowed','notteacher'=>'Teaching',default=>'Not found'};
if($course && in_array($screen,['learn','course','preview'],true))$title=nb_name($course->ID);
if($screen==='course' && !$id)$title='New course';
if($screen==='lesson')$title=$lesson?nb_name($lesson->ID):'New lesson';
add_filter('pre_get_document_title',fn()=>$title.' | Nibloom',99);
$unread=nb_unread($uid);
$to_mark=$teacher?count(nb_grading_queue($uid)):0;
$to_review=$mod?count(get_posts(['post_type'=>'nb_course','post_status'=>'pending','numberposts'=>-1,'fields'=>'ids'])):0;
$user=wp_get_current_user();
$toasts=[
    'welcome'=>'Welcome to Nibloom. Pick a course to start your first lesson.','joined'=>'You joined the team. Every course is open to you now.','teacher'=>'Teaching is on. Start your first course below.','welcome_team'=>'Your account is ready. Set up your team below.',
    'enrolled'=>'You\'re in. Here\'s the first lesson.','bought'=>'Purchased in test mode. The course is yours.','lesson'=>'Lesson done. On to the next one.','finished'=>'Course finished. Your certificate is ready.',
    'quiz_pass'=>'Passed. Nicely done.','quiz_fail'=>'Not quite yet. Read the explanations and try again.','submitted'=>'Submitted. Your instructor will mark it.','note'=>'Note saved.','reviewed'=>'Thanks for your review.','reply'=>'Reply saved.',
    'booked'=>'Office hours booked. It\'s in your list below.','hour_cancelled'=>'Booking cancelled. The other person was told.','hours_saved'=>'Office hours saved.',
    'profile'=>'Profile saved.','password'=>'Password changed.','read'=>'All caught up.','trial'=>'Your 7-day Plus trial has started. Every course is open.','plus'=>'Plus is on, in test mode. Every course is open.',
    'plus_cancelled'=>'Plus will end at the end of this period.','plus_resumed'=>'Plus will keep renewing.','plus_ended'=>'Your Plus trial was cancelled.','refunded'=>'Refunded in test mode.','left_team'=>'You left the team.',
    'course_added'=>'Course created. Add your first lesson below.','course_saved'=>'Course saved.','submitted_review'=>'Sent for review. A moderator will look at it soon.','withdrawn'=>'Back to draft.','course_deleted'=>'Course deleted.',
    'lesson_added'=>'Lesson added.','lesson_saved'=>'Lesson saved.','lesson_moved'=>'Order saved.','lesson_deleted'=>'Lesson deleted.','graded'=>'Marked. The learner has your feedback.',
    'approved'=>'Published. The instructor was told.','returned'=>'Sent back to the instructor with your note.','featured'=>'Featured courses updated.','review_moderated'=>'Review updated.',
    'team_created'=>'Your team is ready, in test mode. Invite people below.','invited'=>'Invites sent.','nothing_new'=>'Everyone on that list is already invited or on the team.','invite_cancelled'=>'Invite cancelled.','member_removed'=>'Removed from the team.','role'=>'Manager role changed.',
    'assigned'=>'Course assigned. Everyone it\'s for was told.','unassigned'=>'Assignment removed.','seats'=>'Seats updated.','team_cancelled'=>'The team plan will end at the end of this period.','team_resumed'=>'The team plan will keep renewing.',
];
// Ignore ?done= on a POST: a failed form posts back to a URL that may still hold the last success key.
$done=$_SERVER['REQUEST_METHOD']==='POST'?'':nb_query('done');
$groups=[
    ['Learning',[
        ['home','My learning','layout-dashboard',true],
        ['courses','Browse courses','library',true,nb_url('courses')],
        ['certificates','Certificates','award',true],
        ['hours','Office hours','calendar-clock',true],
        ['alerts','Notifications','bell',true],
    ]],
    ['Teaching',[
        ['teach','Your courses','presentation',$teacher],
        ['grading','Marking','clipboard-check',$teacher],
        ['students','Students','users',$teacher],
        ['earnings','Earnings','wallet',$teacher],
    ]],
    ['Team',[['team',$manager?'Your team':'Team','building-2',(bool)$team]]],
    ['Moderation',[['moderate','Moderation','shield-check',$mod]]],
];
$active=match($screen){'learn'=>'home','course','lesson','preview'=>$mod && !$teacher?'moderate':'teach',default=>$screen};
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
            <?php nbt_brand('brand light')?>
            <button class="side-close" type="button" data-side-close><?=nbt_icon('x',20)?><span class="sr">Close menu</span></button>
        </div>
        <div class="me-card">
            <?=nbt_avatar($user->display_name,38)?>
            <span><b><?=esc_html($user->display_name)?></b><small><?=esc_html(nb_plan_label($uid))?></small></span>
            <span class="me-streak" title="Learning streak"><?=nbt_icon('flame',15)?><?=nb_streak($uid)?></span>
        </div>
        <nav class="side-nav" aria-label="App">
            <?php foreach($groups as [$gname,$items]):$items=array_filter($items,fn($x)=>$x[3]);if(!$items)continue;?>
            <p class="side-group"><?=esc_html($gname)?></p>
            <?php foreach($items as $it):[$k,$label,$ic]=$it;$href=$it[4]??nb_app_url($k);?>
            <a href="<?=esc_url($href)?>" <?=$active===$k?'aria-current="page"':''?>><?=nbt_icon($ic,19)?><span><?=esc_html($label)?></span><?php if($k==='alerts' && $unread):?><em class="count"><?=$unread>99?'99+':$unread?></em><?php endif?><?php if($k==='grading' && $to_mark):?><em class="count hot"><?=$to_mark?></em><?php endif?><?php if($k==='moderate' && $to_review):?><em class="count hot"><?=$to_review?></em><?php endif?></a>
            <?php endforeach;endforeach?>
            <p class="side-group">You</p>
            <a href="<?=esc_url(nb_app_url('account'))?>" <?=$active==='account'?'aria-current="page"':''?>><?=nbt_icon('user-cog',19)?><span>Account and plan</span></a>
        </nav>
        <?php if(!nb_pass($uid)):?>
        <a class="side-plus" href="<?=esc_url(nb_app_url('account',0,['plan'=>'plus']).'#plan')?>"><?=nbt_icon('sparkles',18)?><span><b>Every course with Plus</b><small><?=get_user_meta($uid,'nb_trial_used',true)?'From $'.NB_PLUS['year'].' a month':'Try it free for '.NB_PLUS['trial'].' days'?></small></span></a>
        <?php endif?>
    </aside>
    <div class="side-scrim" data-side-close></div>
    <div class="app-body">
        <header class="top">
            <button class="menu-btn app-menu" type="button" aria-expanded="false" aria-controls="side" data-side-open><?=nbt_icon('menu',22)?><span class="sr">Menu</span></button>
            <form class="top-search" role="search" action="<?=esc_url(nb_url('courses'))?>">
                <?=nbt_icon('search',18)?><label class="sr" for="q">Search courses</label>
                <input id="q" name="q" type="search" placeholder="Search courses">
                <kbd aria-hidden="true">/</kbd>
            </form>
            <a class="bell-btn<?=$unread?' has':''?>" href="<?=esc_url(nb_app_url('alerts'))?>" aria-label="Notifications<?=$unread?', '.$unread.' unread':''?>"><?=nbt_icon('bell',21)?><?php if($unread):?><em><?=$unread>9?'9+':$unread?></em><?php endif?></a>
            <details class="me">
                <summary><?=nbt_avatar($user->display_name,34)?><span class="sr">Account menu</span></summary>
                <div class="me-menu">
                    <p><b><?=esc_html($user->display_name)?></b><small><?=esc_html($user->user_email)?></small></p>
                    <a href="<?=esc_url(nb_app_url('account'))?>"><?=nbt_icon('user-cog',17)?>Account and plan</a>
                    <a href="<?=esc_url(home_url('/'))?>"><?=nbt_icon('house',17)?>Nibloom website</a>
                    <?php if(current_user_can('manage_options')):?><a href="<?=esc_url(admin_url('admin.php?page=nibloom'))?>"><?=nbt_icon('settings',17)?>WordPress admin</a><?php endif?>
                    <a href="<?=esc_url(wp_logout_url(nb_url('login')))?>"><?=nbt_icon('log-out',17)?>Log out</a>
                </div>
            </details>
        </header>
        <?php if($done && isset($toasts[$done])):?>
        <div class="toast" role="status" data-toast><?=nbt_icon('circle-check',18)?><span><?=esc_html($toasts[$done])?></span><button type="button" data-toast-close aria-label="Dismiss"><?=nbt_icon('x',16)?></button></div>
        <?php endif?>
        <?php ob_start()?>
        <main id="app-main" class="app-main">
            <?php if(in_array($screen,['404','denied','notteacher'],true)):?>
                <div class="empty big">
                    <?=nbt_bloom(0,6,96,'#E8457A',false)?>
                    <h1 class="h-app"><?=match($screen){'404'=>'This page isn\'t here','denied'=>'You can\'t open this page','notteacher'=>'Teaching isn\'t on for your account'}?></h1>
                    <p><?=match($screen){'404'=>'It may have been deleted, or the link is old.','denied'=>'It belongs to someone else, or needs a role you don\'t have.','notteacher'=>'Turn on teaching in your account to create courses, mark assignments and hold office hours.'}?></p>
                    <a class="btn ink" href="<?=esc_url($screen==='notteacher'?nb_app_url('account').'#teach':nb_app_url())?>"><?=$screen==='notteacher'?'Turn on teaching':'Go to my learning'?></a>
                </div>
            <?php else:
                require __DIR__.'/'.$screen.'.php';
            endif?>
        </main>
        <?php $nb_main=ob_get_clean();
        // A refusal whose form isn't on this screen (an expired form, a stale tab) still gets said.
        if(!empty($GLOBALS['nb_form']['error']) && empty($GLOBALS['nbt_error_shown'])):?>
        <p class="toast bad" role="alert"><?=nbt_icon('triangle-alert',18)?><span><?=esc_html($GLOBALS['nb_form']['error'])?></span></p>
        <?php endif; echo $nb_main?>
    </div>
</div>
<div class="petals-fx" aria-hidden="true" data-fx></div>
<?php wp_footer()?>
</body>
</html>
