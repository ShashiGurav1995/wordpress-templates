<?php defined('ABSPATH') || exit;
/* Office hours: learners book short calls with instructors of their courses; instructors set their times and see bookings. */
$pass=nb_pass($uid);
$mine=nb_hour_instructors($uid);
$with=(int)nb_query('with');
if(!isset($mine[$with]))$with=(int)array_key_first($mine);
$booked=nb_hours_for($uid,'learner');
$used=nb_hours_this_month($uid);
$tab=$teacher && (nb_query('tab')==='teach' || (!$mine && !$booked))?'teach':'learn';
$just=(int)nb_query('booked');
?>
<div class="page-head"><div><h1 class="h-app">Office hours</h1><p class="muted"><?=NB_HOUR_MINUTES?>-minute video calls with instructors. Plus and Teams learners get <?=NB_HOUR_LIMIT?> a month.</p></div></div>
<?php if($teacher):?>
<nav class="tabs" aria-label="Office hours"><a href="<?=esc_url(nb_app_url('hours'))?>" <?=$tab==='learn'?'aria-current="page"':''?>>As a learner</a><a href="<?=esc_url(nb_app_url('hours',0,['tab'=>'teach']))?>" <?=$tab==='teach'?'aria-current="page"':''?>>Your office hours<?php $n=count(nb_hours_for($uid,'instructor'));if($n):?><em class="count"><?=$n?></em><?php endif?></a></nav>
<?php endif?>
<?php if($tab==='learn'):?>
<div class="cols">
    <div>
        <?php if($booked):?>
        <section class="panel">
            <h2 class="h-sub small">Booked</h2>
            <?php foreach($booked as $h):$iid=(int)nb_meta($h,'instructor');$setup=nb_hours_setup($iid);?>
            <article class="booking<?=$h->ID===$just?' fresh':''?>">
                <span class="cal-chip big"><b><?=esc_html(nb_date_label(nb_meta($h,'date'),'j'))?></b><small><?=esc_html(nb_date_label(nb_meta($h,'date'),'M'))?></small></span>
                <div><h3><?=esc_html(nb_date_label(nb_meta($h,'date'),'l'))?> at <?=esc_html(nb_time_label(nb_meta($h,'time')))?></h3>
                    <p class="muted small">With <?=esc_html(nb_user_name($iid))?> · <?=esc_html(nb_name((int)nb_meta($h,'course')))?> · <?=esc_html(nb_when(nb_days_until(nb_meta($h,'date'))))?></p>
                    <p class="topic">“<?=esc_html(nb_meta($h,'topic'))?>”</p>
                    <p class="actions"><?php if($setup['link']):?><a class="btn ink sm" href="<?=esc_url($setup['link'])?>" rel="noopener" target="_blank"><?=nbt_icon('video',15)?>Call link</a><?php endif?><a class="btn ghost sm" href="<?=esc_url(nb_app_url('ics',$h->ID))?>"><?=nbt_icon('calendar',15)?>Add to calendar</a></p>
                    <details class="cancel"><summary>Cancel this booking</summary>
                        <form method="post" class="form"><?php nbt_nonce('hour_cancel')?><input type="hidden" name="hour_id" value="<?=$h->ID?>"><label class="field"><span>Note for <?=esc_html(nb_first_name($iid))?> <em>optional</em></span><input name="cancel_note" maxlength="300"></label><button class="btn danger sm" type="submit">Cancel booking</button></form>
                    </details>
                </div>
            </article>
            <?php endforeach?>
            <?php nbt_error('hour_cancel')?>
        </section>
        <?php endif?>
        <section class="panel">
            <h2 class="h-sub small">Book a time</h2>
            <?php if(!$pass):?>
                <div class="upsell"><?=nbt_icon('sparkles',22)?><div><b>Office hours come with Plus and Teams</b><p class="muted">Talk through a real problem with the person who wrote the course.</p></div><a class="btn bloom sm" href="<?=esc_url(nb_app_url('account',0,['plan'=>'plus']).'#plan')?>">See Plus</a></div>
            <?php elseif(!$mine):?>
                <p class="muted">Enroll in a course whose instructor holds office hours, and they'll show up here.</p>
            <?php else:
                $slots=nb_hour_slots($with);$setup=nb_hours_setup($with);?>
                <p class="muted small"><?=max(0,NB_HOUR_LIMIT-$used)?> of <?=NB_HOUR_LIMIT?> left this month.</p>
                <?php if(count($mine)>1):?><div class="pick-row" role="list"><?php foreach($mine as $iid=>$cids):?><a role="listitem" class="pick<?=$iid===$with?' on':''?>" href="<?=esc_url(nb_app_url('hours',0,['with'=>$iid]))?>"><?=nbt_avatar(nb_user_name($iid),28)?><?=esc_html(nb_user_name($iid))?></a><?php endforeach?></div><?php endif?>
                <div class="inst-row"><?=nbt_avatar(nb_user_name($with),44)?><div><b><?=esc_html(nb_user_name($with))?></b><small><?=esc_html(nb_headline($with))?></small><?php if($setup['note']):?><p class="small"><?=esc_html($setup['note'])?></p><?php endif?></div></div>
                <form method="post" class="form slot-form" data-slots>
                    <?php nbt_nonce('hour_book')?><input type="hidden" name="instructor" value="<?=$with?>"><input type="hidden" name="back" value="<?=esc_attr(nb_app_url('hours'))?>">
                    <?php nbt_error('hour_book')?>
                    <?php if(!$slots):?><p class="muted">No open times in the next <?=NB_HOUR_DAYS?> days. Check back soon.</p><?php else:?>
                    <fieldset><legend>Day</legend><div class="day-pills">
                        <?php $first=true;foreach($slots as $d=>$times):?><label class="day-pill"><input type="radio" name="slot_date" value="<?=esc_attr($d)?>" <?=checked(nb_old('slot_date',$first?$d:''),$d,false)?> data-day><span><small><?=esc_html(nb_date_label($d,'D'))?></small><b><?=esc_html(nb_date_label($d,'j'))?></b><small><?=esc_html(nb_date_label($d,'M'))?></small></span></label><?php $first=false;endforeach?>
                    </div></fieldset>
                    <fieldset><legend>Time <small>(<?=esc_html(wp_timezone_string())?>)</small></legend>
                        <?php $first=true;foreach($slots as $d=>$times):?><div class="time-row" data-times="<?=esc_attr($d)?>" <?=$first?'':'hidden'?>><?php foreach($times as $t):?><label class="time-pill"><input type="radio" name="slot_time" value="<?=esc_attr($t)?>" <?=$first && $t===$times[0]?'checked':''?>><span><?=esc_html(nb_time_label($t))?></span></label><?php endforeach?></div><?php $first=false;endforeach?>
                    </fieldset>
                    <label class="field"><span>Course</span><select name="course_id"><?php foreach($mine[$with] as $cid):?><option value="<?=$cid?>" <?=selected((int)nb_query('course'),$cid,false)?>><?=esc_html(nb_name($cid))?></option><?php endforeach?></select></label>
                    <label class="field"><span>What would you like to talk about?</span><textarea name="topic" rows="3" required minlength="10" placeholder="The more specific, the more useful the call."><?=esc_textarea(nb_old_text('topic'))?></textarea></label>
                    <button class="btn bloom" type="submit" <?=$used>=NB_HOUR_LIMIT?'disabled':''?>><?=nbt_icon('calendar-check',18)?>Book <?=NB_HOUR_MINUTES?> minutes</button>
                    <?php endif?>
                </form>
            <?php endif?>
        </section>
    </div>
    <aside class="panel tips">
        <h2 class="h-sub small"><?=nbt_icon('lightbulb',18)?>Getting the most from a call</h2>
        <ul class="ticks"><li><?=nbt_icon('check',16)?>Bring one real problem, not a list.</li><li><?=nbt_icon('check',16)?>Have the file or email open to share.</li><li><?=nbt_icon('check',16)?>Write the one thing you'll try next in your lesson notes.</li></ul>
    </aside>
</div>
<?php else:
$setup=nb_hours_setup($uid);
$theirs=nb_hours_for($uid,'instructor');?>
<div class="cols">
    <section class="panel">
        <h2 class="h-sub small">Bookings</h2>
        <?php if(!$theirs):?><p class="muted">No upcoming bookings.</p><?php endif?>
        <?php foreach($theirs as $h):$lid=(int)nb_meta($h,'learner');?>
        <article class="booking">
            <span class="cal-chip big"><b><?=esc_html(nb_date_label(nb_meta($h,'date'),'j'))?></b><small><?=esc_html(nb_date_label(nb_meta($h,'date'),'M'))?></small></span>
            <div><h3><?=esc_html(nb_time_label(nb_meta($h,'time')))?> · <?=esc_html(nb_user_name($lid))?></h3>
                <p class="muted small"><?=esc_html(nb_headline($lid))?> · <?=esc_html(nb_name((int)nb_meta($h,'course')))?></p>
                <p class="topic">“<?=esc_html(nb_meta($h,'topic'))?>”</p>
                <p class="actions"><a class="btn ghost sm" href="<?=esc_url(nb_app_url('ics',$h->ID))?>"><?=nbt_icon('calendar',15)?>Add to calendar</a></p>
                <details class="cancel"><summary>Cancel with a note</summary>
                    <form method="post" class="form"><?php nbt_nonce('hour_cancel')?><input type="hidden" name="hour_id" value="<?=$h->ID?>"><label class="field"><span>Note for <?=esc_html(nb_first_name($lid))?></span><input name="cancel_note" required minlength="5" maxlength="300"></label><button class="btn danger sm" type="submit">Cancel booking</button></form>
                </details>
            </div>
        </article>
        <?php endforeach?>
        <?php nbt_error('hour_cancel')?>
    </section>
    <section class="panel">
        <h2 class="h-sub small">Your weekly times</h2>
        <p class="muted small">Learners on Plus or Teams who take your courses can book these, up to <?=NB_HOUR_DAYS?> days ahead. Clear every day to pause.</p>
        <form method="post" class="form">
            <?php nbt_nonce('hours_save')?>
            <?php nbt_error('hours_save')?>
            <fieldset><legend>Days</legend><div class="chk-row"><?php foreach(NB_WEEKDAYS as $d):?><label class="chk-pill"><input type="checkbox" name="days[]" value="<?=$d?>" <?=checked(in_array($d,(array)$setup['days'],true),true,false)?>><span><?=$d?></span></label><?php endforeach?></div></fieldset>
            <fieldset><legend>Times</legend><div class="chk-row"><?php foreach(NB_HOUR_TIMES as $t):?><label class="chk-pill"><input type="checkbox" name="times[]" value="<?=$t?>" <?=checked(in_array($t,(array)$setup['times'],true),true,false)?>><span><?=esc_html(nb_time_label($t))?></span></label><?php endforeach?></div></fieldset>
            <label class="field"><span>Call link</span><input name="call_link" type="url" placeholder="https://" value="<?=esc_attr($setup['link'])?>"><small>Your video call room. Sent to learners when they book.</small></label>
            <label class="field"><span>Note for learners <em>optional</em></span><textarea name="hours_note" rows="2" maxlength="300"><?=esc_textarea($setup['note'])?></textarea></label>
            <button class="btn ink" type="submit">Save office hours</button>
        </form>
    </section>
</div>
<?php endif?>
