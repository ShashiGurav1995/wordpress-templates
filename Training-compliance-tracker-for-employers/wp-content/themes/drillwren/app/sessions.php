<?php defined('ABSPATH') || exit;
$up=dw_sessions($org,true);
$past=array_reverse(dw_sessions($org,false));
$can=dw_can('sessions.edit') && dw_limit($org,'sessions');
$courses=dw_courses($org);
$pre=(int)dw_query('course');
// Employees see sessions for the courses they need.
if(!$staff && $me){
    $mine=array_map(fn($c)=>$c->ID,array_filter($courses,fn($c)=>dw_course_applies($c,$me)));
    $up=array_values(array_filter($up,fn($s)=>in_array((int)dw_meta($s,'course'),$mine,true) || in_array($me->ID,dw_booked_people($s),true)));
    $past=array_values(array_filter($past,fn($s)=>in_array($me->ID,dw_booked_people($s),true) || in_array($me->ID,(array)dw_meta($s,'attended'),true)));
}
$need_att=array_values(array_filter($past,fn($s)=>dw_session_state($s)==='past'));
$by_day=[];
foreach($up as $s)$by_day[(string)dw_meta($s,'date')][]=$s;
?>
<header class="app-head">
    <div>
        <h1 class="h-app">Training sessions</h1>
        <p class="muted"><?=$staff?'Schedule a class, book people onto it, then take attendance. Attendance renews everyone who came.':'Sessions for the courses you need. Book a seat and you\'ll get a reminder the day before.'?></p>
    </div>
    <?php if($can):?><div class="head-actions"><button class="btn primary" type="button" data-open="schedule"><?=dwt_icon('calendar-plus',18)?>Schedule a session</button></div><?php endif?>
</header>

<?php if(!dw_limit($org,'sessions')):?><p class="banner warn"><?=dwt_icon('lock',18)?><span>Your plan no longer includes sessions. You can still see past sessions. <?php if(dw_can('billing.manage')):?><a href="<?=esc_url(dw_app_url('billing'))?>">See plans</a><?php endif?></span></p><?php endif?>

<?php if($can):?>
<section class="card panel" id="schedule" <?=(dw_error('session_save') || $pre)?'':'hidden'?>>
    <h2 class="h-card"><?=dwt_icon('calendar-plus',20)?>Schedule a session</h2>
    <?php if(!$courses):?><p class="muted">Add a required course first.</p><?php else:?>
    <form method="post" class="form grid-form">
        <?php dwt_nonce('session_save')?><?php dwt_error('session_save')?>
        <label class="span2">Course<select name="course_id" required><option value="">Choose a course</option><?php foreach($courses as $c):?><option value="<?=$c->ID?>" <?=selected((int)dw_old('course_id',(string)$pre),$c->ID,false)?>><?=esc_html(dw_name($c->ID))?></option><?php endforeach?></select></label>
        <label>Date<input type="date" name="session_date" required min="<?=esc_attr(dw_today())?>" value="<?=esc_attr(dw_old('session_date'))?>"></label>
        <label>Start time<input type="time" name="session_time" required step="900" value="<?=esc_attr(dw_old('session_time','09:00'))?>"></label>
        <label>Length<select name="minutes"><?php foreach([30=>'30 minutes',60=>'1 hour',90=>'1.5 hours',120=>'2 hours',180=>'3 hours',240=>'4 hours',480=>'A full day'] as $m=>$l):?><option value="<?=$m?>" <?=selected((int)dw_old('minutes','120'),$m,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
        <label>Seats<input type="number" name="seats" min="1" max="100" required value="<?=esc_attr(dw_old('seats','8'))?>"></label>
        <label class="span2">Where<input name="location" required maxlength="120" value="<?=esc_attr(dw_old('location'))?>" placeholder="Training room, <?=esc_attr(dw_sites($org)[0])?>"></label>
        <label><span>Trainer <small>Optional</small></span><input name="trainer" maxlength="80" value="<?=esc_attr(dw_old('trainer'))?>"></label>
        <label><span>What to bring <small>Optional</small></span><input name="details" maxlength="600" value="<?=esc_attr(dw_old('details'))?>" placeholder="Safety boots and photo ID"></label>
        <p class="span2"><button class="btn primary" type="submit">Schedule</button> <button class="linkish" type="button" data-close="schedule">Cancel</button></p>
    </form>
    <?php endif?>
</section>
<?php endif?>

<?php if($staff && $need_att):?>
<p class="banner info"><?=dwt_icon('clipboard-check',18)?><span><?=count($need_att)?> session<?=count($need_att)===1?' needs':'s need'?> attendance: <?php foreach($need_att as $i=>$s):?><?=$i?', ':''?><a href="<?=esc_url(dw_app_url('session',$s->ID))?>#attendance"><?=esc_html(dw_name($s->ID))?></a><?php endforeach?>. Records renew once you mark who came.</span></p>
<?php endif?>

<section>
    <h2 class="h-sec">Upcoming</h2>
    <?php if(!$by_day):?>
        <div class="card empty-line"><?=dwt_icon('calendar',18)?><?=$staff?'No sessions scheduled.':'No sessions scheduled for your courses yet. Your manager will book you when one is.'?></div>
    <?php else:?>
    <div class="agenda">
    <?php foreach($by_day as $day=>$list):?>
        <div class="ag-day reveal">
            <p class="ag-date"><b><?=esc_html(dw_date_label($day,'j'))?></b><span><?=esc_html(dw_date_label($day,'M'))?></span><small><?=esc_html(dw_date_label($day,'D'))?></small></p>
            <div class="ag-items">
            <?php foreach($list as $s):$seats=(int)dw_meta($s,'seats');$used=count(dw_bookings($s));$in=$me && in_array($me->ID,dw_booked_people($s),true);?>
                <a class="ag-item card" href="<?=esc_url(dw_app_url('session',$s->ID))?>">
                    <span class="ag-time"><?=esc_html(dw_time_label(dw_meta($s,'time')))?><small><?=(int)dw_meta($s,'minutes')?> min</small></span>
                    <span class="ag-main"><b><?=esc_html(dw_name((int)dw_meta($s,'course')))?></b><small><?=dwt_icon('map-pin',13)?><?=esc_html(dw_meta($s,'location'))?><?=dw_meta($s,'trainer')?' · '.esc_html(dw_meta($s,'trainer')):''?></small></span>
                    <span class="seats-mini" aria-label="<?=$used?> of <?=$seats?> seats booked"><?php for($n=0;$n<min($seats,12);$n++):?><i class="<?=$n<$used?'on':''?>"></i><?php endfor?><?=$seats>12?'<em>+'.($seats-12).'</em>':''?></span>
                    <?=$in?'<span class="chip st-valid sm">You\'re booked</span>':($used>=$seats?'<span class="chip plain sm">Full</span>':'<span class="chip plain sm">'.($seats-$used).' left</span>')?>
                </a>
            <?php endforeach?>
            </div>
        </div>
    <?php endforeach?>
    </div>
    <?php endif?>
</section>

<?php if($past):?>
<section>
    <h2 class="h-sec">Past</h2>
    <div class="card table-card"><div class="table-wrap">
    <table class="list-table compact">
        <thead><tr><th scope="col">Session</th><th scope="col">Date</th><th scope="col">Attendance</th></tr></thead>
        <tbody>
        <?php foreach(array_slice($past,0,20) as $s):$st=dw_session_state($s);?>
            <tr>
                <td><a href="<?=esc_url(dw_app_url('session',$s->ID))?>"><b><?=esc_html(dw_name((int)dw_meta($s,'course')))?></b></a><small class="block"><?=esc_html(dw_meta($s,'location'))?></small></td>
                <td><?=esc_html(dw_date_label(dw_meta($s,'date')))?></td>
                <td><?=match($st){'done'=>'<span class="chip st-valid sm">'.count((array)dw_meta($s,'attended')).' attended</span>','cancelled'=>'<span class="chip plain sm">Cancelled</span>',default=>'<span class="chip st-pending sm">Needs attendance</span>'}?></td>
            </tr>
        <?php endforeach?>
        </tbody>
    </table>
    </div></div>
</section>
<?php endif?>
