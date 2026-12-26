<?php defined('ABSPATH') || exit;
$s=$session;
$c=get_post((int)dw_meta($s,'course'));
$state=dw_session_state($s);
$seats=(int)dw_meta($s,'seats');
$book=dw_bookings($s);
$booked=array_values($book);
$can=dw_can('sessions.edit');
$open=$state==='open' && dw_limit($org,'sessions');
$in=$me && in_array($me->ID,$booked,true);
$visible=fn($pid)=>($x=get_post($pid)) && dw_can_person($x,'view');
// People who could still take a seat: the course applies, they aren't booked, and you may book them.
$cands=$open?array_values(array_filter(dw_visible_people($org,$uid),fn($p)=>$c && dw_course_applies($c,$p) && !in_array($p->ID,$booked,true) && dw_can_person($p,'book'))):[];
$order=['expired'=>0,'overdue'=>1,'due'=>2,'expiring'=>3,'pending'=>4,'valid'=>5];
usort($cands,fn($a,$b)=>$order[dw_requirement($a,$c)['state']]<=>$order[dw_requirement($b,$c)['state']]);
$end=dw_session_start($s)->modify('+'.(int)dw_meta($s,'minutes').' minutes');
$attended=(array)dw_meta($s,'attended');
?>
<a class="back" href="<?=esc_url(dw_app_url('sessions'))?>"><?=dwt_icon('arrow-left',16)?>Sessions</a>
<header class="app-head">
    <div>
        <p class="eyebrow"><?=esc_html(match($state){'open'=>'Upcoming session','past'=>'Needs attendance','done'=>'Attendance taken','cancelled'=>'Cancelled'})?></p>
        <h1 class="h-app"><?=esc_html(dw_name($c->ID))?></h1>
        <p class="muted"><?=dwt_icon('calendar',15)?><?=esc_html(dw_date_label(dw_meta($s,'date'),'l, F j, Y'))?> · <?=esc_html(dw_time_label(dw_meta($s,'time')).' to '.$end->format('g:i a'))?> · <?=dwt_icon('map-pin',15)?><?=esc_html(dw_meta($s,'location'))?></p>
        <?php if(dw_meta($s,'trainer') || dw_meta($s,'details')):?><p class="muted"><?=dw_meta($s,'trainer')?'Trainer: '.esc_html(dw_meta($s,'trainer')):''?><?=dw_meta($s,'trainer') && dw_meta($s,'details')?' · ':''?><?=dw_meta($s,'details')?'Bring: '.esc_html(dw_meta($s,'details')):''?></p><?php endif?>
    </div>
    <div class="head-actions">
        <?php if($open):?><a class="btn ghost" href="#" data-ics data-ics-title="<?=esc_attr(dw_name($c->ID))?>" data-ics-start="<?=esc_attr(dw_session_start($s)->format('Y-m-d\TH:i'))?>" data-ics-mins="<?=(int)dw_meta($s,'minutes')?>" data-ics-where="<?=esc_attr(dw_meta($s,'location'))?>"><?=dwt_icon('calendar-plus',17)?>Add to calendar</a><?php endif?>
        <?php if($can && $open):?><button class="btn ghost" type="button" data-open="session-edit"><?=dwt_icon('pencil',17)?>Edit</button><?php endif?>
    </div>
</header>
<?php dwt_error('session_book')?>

<?php if($state==='cancelled'):?><p class="banner warn"><?=dwt_icon('calendar-x',18)?><span>Cancelled<?=dw_meta($s,'cancel_note')?': "'.esc_html(dw_meta($s,'cancel_note')).'"':''?></span></p><?php endif?>

<?php if($me && $open && $c && dw_course_applies($c,$me) && dw_can_person($me,'book')):?>
<section class="card self-book <?=$in?'is-in':''?>">
    <?php if($in):?>
        <p><?=dwt_icon('calendar-check',22)?><b>You're booked.</b> We'll remind you the day before.</p>
        <form method="post"><?php dwt_nonce('session_unbook')?><input type="hidden" name="session_id" value="<?=$s->ID?>"><input type="hidden" name="person_id" value="<?=$me->ID?>"><button class="btn ghost" type="submit">Cancel my seat</button></form>
    <?php elseif(dw_seats_left($s)):?>
        <p><?=dwt_icon('armchair',22)?><b><?=dw_seats_left($s)?> seat<?=dw_seats_left($s)===1?'':'s'?> left.</b> <?=esc_html(dwt_req_note(dw_requirement($me,$c)))?>.</p>
        <form method="post"><?php dwt_nonce('session_book')?><input type="hidden" name="session_id" value="<?=$s->ID?>"><input type="hidden" name="person_id" value="<?=$me->ID?>"><button class="btn primary" type="submit"><?=dwt_icon('check',17)?>Book my seat</button></form>
    <?php else:?><p><?=dwt_icon('armchair',22)?><b>This session is full.</b> Ask your manager about the next one.</p><?php endif?>
</section>
<?php endif?>

<?php if($can && $open):?>
<section class="card panel" id="session-edit" <?=dw_error('session_save')||dw_error('session_cancel')?'':'hidden'?>>
    <h2 class="h-card"><?=dwt_icon('pencil',20)?>Edit session</h2>
    <form method="post" class="form grid-form">
        <?php dwt_nonce('session_save')?><?php dwt_error('session_save')?>
        <input type="hidden" name="session_id" value="<?=$s->ID?>"><input type="hidden" name="course_id" value="<?=$c->ID?>">
        <label>Date<input type="date" name="session_date" required min="<?=esc_attr(dw_today())?>" value="<?=esc_attr(dw_old('session_date',dw_meta($s,'date')))?>"></label>
        <label>Start time<input type="time" name="session_time" required step="900" value="<?=esc_attr(dw_old('session_time',dw_meta($s,'time')))?>"></label>
        <label>Length in minutes<input type="number" name="minutes" min="15" max="720" step="15" value="<?=esc_attr(dw_old('minutes',dw_meta($s,'minutes')))?>"></label>
        <label><span>Seats <small><?=count($book)?> booked</small></span><input type="number" name="seats" min="<?=max(1,count($book))?>" max="100" value="<?=esc_attr(dw_old('seats',(string)$seats))?>"></label>
        <label class="span2">Where<input name="location" required maxlength="120" value="<?=esc_attr(dw_old('location',dw_meta($s,'location')))?>"></label>
        <label>Trainer<input name="trainer" maxlength="80" value="<?=esc_attr(dw_old('trainer',dw_meta($s,'trainer')))?>"></label>
        <label>What to bring<input name="details" maxlength="600" value="<?=esc_attr(dw_old('details',dw_meta($s,'details')))?>"></label>
        <p class="span2"><button class="btn primary" type="submit">Save session</button> <button class="linkish" type="button" data-close="session-edit">Close</button></p>
    </form>
    <details class="delete-details" <?=dw_error('session_cancel')?'open':''?>>
        <summary class="linkish danger">Cancel this session</summary>
        <form method="post" class="form">
            <?php dwt_nonce('session_cancel')?><?php dwt_error('session_cancel')?><input type="hidden" name="session_id" value="<?=$s->ID?>">
            <label>Note for the <?=count($book)?> people booked<textarea name="cancel_note" rows="2" <?=$book?'required':''?> placeholder="The trainer is ill. We'll reschedule next week."></textarea></label>
            <button class="btn danger" type="submit">Cancel session</button>
        </form>
    </details>
</section>
<?php endif?>

<div class="cols-2-1">
<section class="card">
    <header class="card-head"><h2 class="h-card">Seats</h2><span class="muted"><?=count($book)?> of <?=$seats?> booked</span></header>
    <div class="seat-map" style="--n:<?=min(10,max(4,$seats))?>">
        <?php for($n=1;$n<=$seats;$n++):$pid=$book[$n]??0;$show=$pid && ($staff?$visible($pid):$pid===($me->ID??0));?>
            <span class="seat <?=$pid?'on':''?> <?=$pid && in_array($pid,$attended,true)?'came':''?>" style="--i:<?=$n?>" title="<?=$pid?($show?esc_attr(dw_name($pid)):'Booked'):'Free'?>"><?=$pid?($show?esc_html(dwt_initials(dw_name($pid))):'•'):''?></span>
        <?php endfor?>
    </div>
    <?php if($staff && $book):?>
    <ul class="who-list">
    <?php foreach($booked as $pid): if(!$visible($pid))continue;$bp=get_post($pid);$r=dw_requirement($bp,$c);?>
        <li>
            <a href="<?=esc_url(dw_app_url('person',$pid))?>"><?=dwt_avatar(dw_name($pid),30)?><span><b><?=esc_html(dw_name($pid))?></b><small><?=esc_html(dwt_req_note($r))?></small></span></a>
            <?php if($state==='done'):?><?=in_array($pid,$attended,true)?'<span class="chip st-valid sm">Attended</span>':'<span class="chip st-expired sm">Didn\'t come</span>'?>
            <?php elseif($open && dw_can_person($bp,'book')):?>
            <form method="post"><?php dwt_nonce('session_unbook')?><input type="hidden" name="session_id" value="<?=$s->ID?>"><input type="hidden" name="person_id" value="<?=$pid?>"><button class="icon-btn" type="submit" title="Release seat"><?=dwt_icon('x',16,'Release '.dw_name($pid).'\'s seat')?></button></form>
            <?php endif?>
        </li>
    <?php endforeach?>
    </ul>
    <?php endif?>
</section>

<aside class="stack">
    <?php if($staff && $open && $cands && dw_seats_left($s)):?>
    <section class="card">
        <h2 class="h-card"><?=dwt_icon('user-plus',20)?>Book someone</h2>
        <p class="muted">People who need this course, most urgent first.</p>
        <form method="post" class="form">
            <?php dwt_nonce('session_book')?><input type="hidden" name="session_id" value="<?=$s->ID?>">
            <label class="sr" for="book-who">Person</label>
            <select id="book-who" name="person_id" required><?php foreach($cands as $p):$r=dw_requirement($p,$c);?><option value="<?=$p->ID?>"><?=esc_html(dw_name($p->ID).' ('.DW_STATES[$r['state']][0].')')?></option><?php endforeach?></select>
            <button class="btn primary" type="submit"><?=dwt_icon('armchair',16)?>Book a seat</button>
        </form>
    </section>
    <?php endif?>

    <?php if($can && $state==='past'):?>
    <section class="card attendance" id="attendance">
        <h2 class="h-card"><?=dwt_icon('clipboard-check',20)?>Take attendance</h2>
        <?php if(!$book):?><p class="muted">Nobody was booked.</p><?php endif?>
        <form method="post" class="form">
            <?php dwt_nonce('session_complete')?><?php dwt_error('session_complete')?><input type="hidden" name="session_id" value="<?=$s->ID?>">
            <?php foreach($booked as $pid): if(!$visible($pid))continue;?>
                <label class="check att"><input type="checkbox" name="attended[]" value="<?=$pid?>" checked><?=dwt_avatar(dw_name($pid),26)?><?=esc_html(dw_name($pid))?></label>
            <?php endforeach?>
            <p class="muted">Each person ticked gets an accepted <?=esc_html(dw_name($c->ID))?> record dated <?=esc_html(dw_date_label(dw_meta($s,'date')))?><?=($e=dw_expiry_for($c,(string)dw_meta($s,'date')))?', valid to '.esc_html(dw_date_label($e)):''?>.</p>
            <button class="btn primary" type="submit" data-stamp><?=dwt_icon('check',17)?>Save attendance</button>
        </form>
    </section>
    <?php endif?>

    <?php if($staff):?>
    <section class="card">
        <h2 class="h-card"><?=dwt_icon('history',20)?>History</h2>
        <ol class="events"><?php foreach(array_slice(dw_events($s),0,12) as $e):?><li class="ev-<?=esc_attr($e['kind']??'event')?>"><p><?=esc_html($e['text'])?></p><small><?=esc_html(dw_ago($e['t']))?></small></li><?php endforeach?></ol>
    </section>
    <?php endif?>
</aside>
</div>
