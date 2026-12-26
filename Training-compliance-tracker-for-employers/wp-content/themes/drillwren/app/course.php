<?php defined('ABSPATH') || exit;
$c=$course;
$archived=(bool)dw_meta($c,'archived');
$people=array_values(array_filter(dw_visible_people($org,$uid),fn($p)=>dw_course_applies($c,$p)));
$rows=array_map(fn($p)=>[$p,dw_requirement($p,$c)],$people);
$order=['expired'=>0,'overdue'=>1,'pending'=>2,'due'=>3,'expiring'=>4,'valid'=>5];
usort($rows,fn($a,$b)=>[$order[$a[1]['state']],$a[1]['expires']?:'9'] <=> [$order[$b[1]['state']],$b[1]['expires']?:'9']);
$sum=dw_summary($org,$people,[$c]);
$can=dw_can('courses.edit');
$sessions=dw_limit($org,'sessions')?dw_open_sessions_for($org,$c->ID):[];
$pos=dw_course_positions($c);
?>
<a class="back" href="<?=esc_url(dw_app_url('courses'))?>"><?=dwt_icon('arrow-left',16)?>Required courses</a>
<header class="app-head">
    <div>
        <p class="eyebrow"><span class="cc-code sm"><?=esc_html(dw_meta($c,'code'))?></span><?=esc_html(dw_meta($c,'category'))?></p>
        <h1 class="h-app"><?=esc_html(dw_name($c->ID))?><?=$archived?' <span class="chip plain sm">Archived</span>':''?></h1>
        <p class="muted"><?=esc_html(dw_renew_label(dw_meta($c,'renew')))?> · <?=esc_html(DW_DELIVERY[dw_meta($c,'delivery')]??'')?> · New starters have <?=(int)dw_meta($c,'grace')?> days · Needed by <?=esc_html($pos?implode(', ',$pos):'everyone')?></p>
    </div>
    <div class="head-actions">
        <?php if($can && dw_limit($org,'sessions') && !$archived && dw_can('sessions.edit')):?><a class="btn ghost" href="<?=esc_url(dw_app_url('sessions',0,['course'=>$c->ID]))?>#schedule"><?=dwt_icon('calendar-plus',18)?>Schedule a session</a><?php endif?>
        <?php if($can):?><button class="btn ghost" type="button" data-open="course-edit"><?=dwt_icon('pencil',18)?>Edit</button><?php endif?>
    </div>
</header>

<?php if(dw_meta($c,'rule')):?><p class="rule-note card"><?=dwt_icon('scale',18)?><span><?=esc_html(dw_meta($c,'rule'))?></span></p><?php endif?>

<?php if($can):?>
<section class="card panel" id="course-edit" <?=dw_error('course_save')?'':'hidden'?>>
    <h2 class="h-card"><?=dwt_icon('pencil',20)?>Edit course</h2>
    <p class="muted">Changing the renewal interval applies to new records. Existing expiry dates stay as they are on the certificate.</p>
    <?php $form_course=$c; include __DIR__.'/course-form.php';?>
    <form method="post" class="archive-form" data-confirm="<?=$archived?'Make this course required again?':'Archive this course? Nobody will need it, and its records are kept.'?>">
        <?php dwt_nonce('course_archive')?><input type="hidden" name="course_id" value="<?=$c->ID?>">
        <button class="linkish <?=$archived?'':'danger'?>" type="submit"><?=dwt_icon('archive',15)?><?=$archived?'Restore this course':'Archive this course'?></button>
    </form>
</section>
<?php endif?>

<?php if(!$archived):?>
<div class="stat-row compact">
    <div class="stat card"><?=dwt_ring($sum['rate'],84,'in date')?><div><b><?=$sum['ok']?> of <?=$sum['total']?></b><small>people in date</small></div></div>
    <div class="stat card st-expiring"><b data-count="<?=$sum['n']['expiring']?>"><?=$sum['n']['expiring']?></b><small>expiring in <?=dw_warn_days($org)?> days</small></div>
    <div class="stat card st-expired"><b data-count="<?=$sum['n']['expired']+$sum['n']['overdue']?>"><?=$sum['n']['expired']+$sum['n']['overdue']?></b><small>expired or missing</small></div>
    <div class="stat card st-pending"><b data-count="<?=$sum['n']['pending']+$sum['n']['due']?>"><?=$sum['n']['pending']+$sum['n']['due']?></b><small>waiting or due soon</small></div>
</div>
<?php endif?>

<div class="cols-2-1">
<section class="card">
    <header class="card-head"><h2 class="h-card">Who needs it</h2><span class="muted"><?=count($rows)?> <?=count($rows)===1?'person':'people'?></span></header>
    <?php if(!$rows):?><p class="empty-line"><?=dwt_icon('users',18)?><?=$archived?'Archived courses aren\'t required.':'Nobody on the roster has a position that needs this course.'?></p><?php else:?>
    <ul class="who-list">
    <?php foreach($rows as [$p,$r]):?>
        <li class="st-<?=esc_attr($r['state'])?>">
            <a href="<?=esc_url(dw_app_url('person',$p->ID))?>#c<?=$c->ID?>"><?=dwt_avatar(dw_name($p->ID),30)?><span><b><?=esc_html(dw_name($p->ID))?></b><small><?=esc_html(dw_meta($p,'position').', '.dw_meta($p,'site'))?></small></span></a>
            <span class="who-note"><?=esc_html(dwt_req_note($r))?></span>
            <?=dwt_state($r['state'],true)?>
        </li>
    <?php endforeach?>
    </ul>
    <?php endif?>
</section>
<aside class="stack">
    <?php if(dw_limit($org,'sessions')):?>
    <section class="card">
        <h2 class="h-card"><?=dwt_icon('calendar-days',20)?>Upcoming sessions</h2>
        <?php if(!$sessions):?><p class="muted">None scheduled.</p><?php else:?>
        <ul class="mini-list"><?php foreach($sessions as $s):?><li><a href="<?=esc_url(dw_app_url('session',$s->ID))?>"><b><?=esc_html(dw_date_label(dw_meta($s,'date'),'D, M j').' at '.dw_time_label(dw_meta($s,'time')))?></b><small><?=esc_html(dw_meta($s,'location'))?> · <?=dw_seats_left($s)?> of <?=(int)dw_meta($s,'seats')?> seats left</small></a></li><?php endforeach?></ul>
        <?php endif?>
    </section>
    <?php endif?>
    <section class="card">
        <h2 class="h-card"><?=dwt_icon('history',20)?>History</h2>
        <ol class="events"><?php foreach(array_slice(dw_events($c),0,10) as $e):?><li><p><?=esc_html($e['text'])?></p><small><?=esc_html(dw_ago($e['t']))?><?=!empty($e['uid'])?' · '.esc_html(dw_member_name($e['uid'])):''?></small></li><?php endforeach?></ol>
    </section>
</aside>
</div>
