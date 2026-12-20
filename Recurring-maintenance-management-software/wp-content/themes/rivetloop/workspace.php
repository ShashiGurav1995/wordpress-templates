<?php
$org=rl_org();
$manager=rl_manager();
$owner=rl_owner();
$tabs=['dashboard'=>['Dashboard','layout-dashboard'],'jobs'=>['Jobs','wrench'],'alerts'=>['Alerts','bell']];
if($manager) $tabs['history']=['History','rotate-ccw'];
if($owner) {
    $tabs['team']=['Team','users'];
    $tabs['billing']=['Billing','credit-card'];
}
$tab=sanitize_key($_GET['tab']??'');
if (!isset($tabs[$tab])) $tab='dashboard';
$jobs=rl_jobs();
$today=current_time('Y-m-d');
$week=current_datetime()->modify('+7 days')->format('Y-m-d');
$late=array_filter($jobs,fn($j)=>$j->due<$today);
$today_jobs=array_filter($jobs,fn($j)=>$j->due===$today);
$soon=array_filter($jobs,fn($j)=>$j->due>$today && $j->due<=$week);
$alerts=$late+$today_jobs+$soon;
$members=$manager?rl_members():[wp_get_current_user()];
$names=wp_list_pluck($members,'display_name','ID');
?>
<div class="workspace">
<aside><?php rv_brand(); ?>
<?php if($org): ?>
<div class="org"><strong><?=esc_html(get_user_meta($org,'rl_name',true))?></strong><small><?=esc_html(ucfirst(rl_role()))?></small></div>
<div class="tabs">
<?php foreach($tabs as $slug=>$item): ?><a href="<?=esc_url(rl_app($slug))?>" <?=$slug===$tab?'aria-current="page"':''?>><?=rv_icon($item[1])?><?=esc_html($item[0])?><?php if($slug==='alerts' && $alerts): ?><b><?=count($alerts)?></b><?php endif; ?></a><?php endforeach; ?>
</div>
<?php endif; ?>
<a class="logout" href="<?=esc_url(wp_logout_url(home_url('/')))?>"><?=rv_icon('log-out')?> Log out</a>
</aside>
<section class="desk">
<?php if(!$org): ?>
<form class="panel stack" method="post"><?php rl_form('start'); ?><h1>Create a workspace</h1><label>Workspace name<input name="workspace_name" required maxlength="100"></label><button class="btn">Get started</button></form>
<?php else: ?>
<div class="row head">
<div><p><?=esc_html(wp_date('l, F j, Y'))?></p><h1><?=esc_html($tabs[$tab][0])?></h1></div>
<?php if ($manager && in_array($tab,['dashboard','jobs','alerts'])): ?><button class="btn compact" data-dialog="add"><?=rv_icon('plus')?> New job</button><?php endif; ?>
</div>
<?php rv_notice();
if($tab==='team'): require __DIR__.'/team.php';
elseif($tab==='billing'):
    $customer=get_user_meta($org,'rl_customer',true);
    if(isset($_GET['return']) && $customer && rl_stripe_ready()) rl_sync($org,$customer);
    $current=rl_plan($org);
    $billing=true; ?>
<div class="panel stack">
<h3><?=esc_html($current['label'])?> workspace</h3>
<p><?=count($members)?> of <?=(int)$current['seats']?> members · <?=count($jobs)?> of <?=(int)$current['jobs']?> recurring jobs</p>
<?php if(!rl_stripe_ready()): ?><p>Paid plans are available to preview. Connect Stripe to enable checkout.</p>
<?php elseif($customer): ?><form method="post"><?php rl_form('portal'); ?><button class="textlink">Manage subscription and invoices <?=rv_icon('arrow-up-right')?></button></form><?php endif; ?>
</div>
<?php require __DIR__.'/plans.php';
elseif($tab==='history'): $history=rl_history(); ?>
<div class="panel">
<h3>Recent completions</h3>
<?php if(!$history): ?><p class="empty">Completed visits will appear here.</p><?php endif; ?>
<?php foreach($history as $entry): ?>
<div class="row member"><div><strong><?=esc_html($entry->title)?></strong><p>Completed by <?=esc_html($entry->actor)?></p></div>
<div><?=esc_html(mysql2date('M j, Y · g:i a',$entry->finished))?><p>Due <?=esc_html(mysql2date('M j, Y',$entry->due))?></p></div></div>
<?php endforeach; ?></div>
<?php else:
if($tab==='dashboard'): ?>
<div class="stats">
<?php foreach([['All jobs',count($jobs),'jobs','clipboard-list'],['Overdue',count($late),'alerts','clock-3'],['Due today',count($today_jobs),'alerts','calendar-check'],['Next 7 days',count($soon),'alerts','calendar-days']] as $stat): ?>
<a href="<?=esc_url(rl_app($stat[2]))?>"><span><?=rv_icon($stat[3])?> <?=esc_html($stat[0])?></span><strong><?=$stat[1]?></strong></a>
<?php endforeach; ?></div>
<?php endif;
$list=match($tab){'dashboard'=>array_slice($jobs,0,6),'alerts'=>$alerts,default=>$jobs};
if($tab==='alerts'): ?><p class="alert-info">Overdue work and visits due today or in the next seven days. This list updates as jobs are completed or rescheduled.</p><?php endif; ?>
<div class="panel work-list">
<div class="row"><h3><?=$tab==='alerts'?'Needs attention':($tab==='dashboard'?'Next visits':'Recurring jobs')?></h3>
<?php if($tab==='dashboard'): ?><a class="textlink" href="<?=esc_url(rl_app('jobs'))?>">All jobs <?=rv_icon('arrow-right',17)?></a>
<?php elseif($list): ?><input id="search" type="search" placeholder="Search jobs" aria-label="Search jobs"><?php endif; ?></div>
<?php if(!$list): ?>
<div class="empty"><?=rv_icon($tab==='alerts'?'bell':'calendar-days',40)?><h3><?=$tab==='alerts'?'You’re caught up':'No jobs yet'?></h3>
<p><?=$tab==='alerts'?'There are no visits due in the next seven days.':($manager?'Create a recurring job to get your schedule started.':'Assigned jobs will appear here.')?></p>
<?php if($manager && $tab!=='alerts'): ?><button class="textlink" data-dialog="add">Create your first job <?=rv_icon('arrow-right')?></button><?php endif; ?></div>
<?php endif; ?>
<?php foreach($list as $job):
$due=$job->due;
$status=$due<$today?'Overdue':($due===$today?'Today':($due<=$week?'Upcoming':'Scheduled'));
?>
<div class="job">
<div><strong><?=esc_html($job->title)?></strong><small><?=esc_html($job->location)?></small>
<?php if($job->notes): ?><details><summary>Instructions <?=rv_icon('chevron-down',14)?></summary><p><?=nl2br(esc_html($job->notes))?></p></details><?php endif; ?></div>
<div><?=esc_html($names[$job->assignee]??'Unassigned')?><small><?=esc_html(rl_cadences()[$job->cadence])?></small></div>
<div><span class="status <?=esc_attr(strtolower($status))?>"><?=esc_html($status)?></span><small><?=esc_html(mysql2date('M j, Y',$due))?></small></div>
<div class="tools">
<form method="post"><?php rl_form('complete',$tab); ?><input type="hidden" name="id" value="<?=(int)$job->id?>"><input type="hidden" name="due" value="<?=esc_attr($due)?>"><button class="textlink"><?=rv_icon('circle-check',18)?> Complete</button></form>
<?php if($manager): ?>
<button aria-label="Edit <?=esc_attr($job->title)?>" data-dialog="edit-<?=(int)$job->id?>"><?=rv_icon('pencil',18)?></button>
<form method="post" data-confirm="Delete this recurring schedule? Completed visits stay in history."><?php rl_form('delete',$tab); ?><input type="hidden" name="id" value="<?=(int)$job->id?>"><button aria-label="Delete <?=esc_attr($job->title)?>"><?=rv_icon('trash',18)?></button></form>
<?php endif; ?></div></div>
<?php if($manager) require __DIR__.'/job-form.php';
endforeach; ?>
<p class="empty" id="no-results" hidden>No matching jobs.</p>
</div>
<?php if($manager){$job=null;require __DIR__.'/job-form.php';} ?>
<?php endif; endif; ?>
</section></div>
