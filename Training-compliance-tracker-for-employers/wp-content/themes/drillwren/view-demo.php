<?php defined('ABSPATH') || exit;
$cal=dw_demo_calendar();
$booked=dw_query('done')==='booked';
[$bd,$bt]=array_pad(explode(' ',dw_query('when'),2),2,'');
$booking=$booked && dw_date($bd) && in_array($bt,DW_DEMO_TIMES,true)?(int)get_option(dw_demo_key($bd,$bt)):0;
$picked=dw_old('slot');
$first=array_key_first(array_filter($cal));
?>
<section class="page-hero short">
    <div class="wrap narrow center">
        <p class="eyebrow"><?=dwt_icon('calendar-days',16)?>Book a demo</p>
        <h1 class="h-page">Book a Drillwren demo</h1>
        <p class="lead"><?=DW_DEMO_MINUTES?> minutes on a video call. Bring your training spreadsheet, or just a list of your positions, and we'll set up your courses and first expiry alerts together.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <?php if($booking && get_post_type($booking)==='dw_demo'):
            $start_utc=(new DateTimeImmutable($bd.' '.$bt,wp_timezone()))->setTimezone(new DateTimeZone('UTC'));?>
        <div class="booked" data-ics="<?=esc_attr($start_utc->format('Ymd\THis\Z'))?>" data-ics-mins="<?=DW_DEMO_MINUTES?>">
            <span class="booked-ico"><?=dwt_icon('calendar-check',30)?></span>
            <h2 class="h-sec">You're booked</h2>
            <p class="lead"><?=esc_html(dw_date_label($bd,'l, F j').' at '.dw_time_label($bt))?> (<?=esc_html(wp_timezone_string())?>), <?=DW_DEMO_MINUTES?> minutes.</p>
            <p><?=dw_meta($booking,'confirmation_mail')==='failed'?'Your booking is saved, but the confirmation email couldn\'t be sent. Add it to your calendar below.':'A confirmation is on its way. The video link follows the day before.'?></p>
            <p class="actions"><a class="btn primary" href="#" data-ics-link><?=dwt_icon('download',17)?>Add to calendar</a> <a class="btn ghost" href="<?=esc_url(home_url('/'))?>">Back to the homepage</a></p>
        </div>
        <?php else:?>
        <form class="sched" method="post" data-sched>
            <?php dwt_nonce('demo_book')?>
            <aside class="sched-info">
                <?=dwt_mark(44)?>
                <h2 class="h-card">Drillwren walkthrough</h2>
                <ul class="meta-list">
                    <li><?=dwt_icon('clock',17)?><?=DW_DEMO_MINUTES?> minutes</li>
                    <li><?=dwt_icon('video',17)?>Video call, link sent by email</li>
                    <li><?=dwt_icon('globe',17)?>Times in <?=esc_html(wp_timezone_string())?></li>
                </ul>
                <p>We'll add your positions and courses, paste in part of your roster, and show you the matrix, the expiry alerts and a session booking from both sides.</p>
                <p class="small-print">Weekdays, up to <?=DW_DEMO_DAYS?> days ahead.</p>
            </aside>
            <div class="sched-cal">
                <h3 class="sched-step"><span>1</span>Pick a day</h3>
                <p class="cal-head"><?=esc_html(dw_now()->format('F Y'))?></p>
                <div class="cal-grid">
                    <?php foreach(['Mon','Tue','Wed','Thu','Fri'] as $d):?><span class="cal-dow" aria-hidden="true"><?=$d?></span><?php endforeach?>
                    <?php
                    $start=dw_now()->setTime(0,0);
                    $start=$start->modify('-'.((int)$start->format('N')-1).' days');
                    $end=dw_now()->modify('+'.DW_DEMO_DAYS.' days');
                    for($d=$start;$d<=$end;$d=$d->modify('+1 day')):
                        if((int)$d->format('N')>5)continue;
                        $ymd=$d->format('Y-m-d');
                        $open=!empty($cal[$ymd]);?>
                        <button type="button" class="cal-day<?=$open?' open':''?>" data-day="<?=$ymd?>" aria-pressed="false" <?=$open?'':'disabled'?> aria-label="<?=esc_attr($d->format('l, F j').($open?', '.count($cal[$ymd]).' times open':', no times'))?>"><span><?=$d->format('j')?></span><?=$d->format('j')==='1'?'<small>'.$d->format('M').'</small>':''?></button>
                    <?php endfor?>
                </div>
            </div>
            <div class="sched-times">
                <h3 class="sched-step"><span>2</span>Pick a time</h3>
                <?php foreach($cal as $ymd=>$times): if(!$times)continue;?>
                <fieldset class="day-times" data-times="<?=$ymd?>">
                    <legend><?=esc_html(dw_date_label($ymd,'l, F j'))?></legend>
                    <?php foreach($times as $t):$v=$ymd.'|'.$t;?>
                    <label class="slot"><input type="radio" name="slot" value="<?=esc_attr($v)?>" <?=$picked===$v?'checked':''?> required><span><?=esc_html(dw_time_label($t))?></span></label>
                    <?php endforeach?>
                </fieldset>
                <?php endforeach?>
                <?php if(!$first):?><p>No times are open right now. Check back tomorrow.</p><?php endif?>
            </div>
            <div class="sched-form">
                <h3 class="sched-step"><span>3</span>Your details</h3>
                <?php dwt_error('demo_book')?>
                <label>Your name<input name="your_name" autocomplete="name" required value="<?=esc_attr(dw_old('your_name'))?>"></label>
                <label>Work email<input type="email" name="work_email" autocomplete="email" required value="<?=esc_attr(dw_old('work_email'))?>"></label>
                <label>Business name<input name="company" autocomplete="organization" required value="<?=esc_attr(dw_old('company'))?>"></label>
                <label>People to track<select name="headcount"><?php foreach([''=>'Choose one','1-15'=>'Up to 15','16-75'=>'16 to 75','76-300'=>'76 to 300','300+'=>'More than 300'] as $k=>$v):?><option value="<?=esc_attr($k)?>" <?=selected(dw_old('headcount'),$k,false)?>><?=esc_html($v)?></option><?php endforeach?></select></label>
                <label>Industry<select name="industry"><option value="">Choose one</option><?php foreach(DWT_INDUSTRIES as $k=>[$name]):?><option value="<?=esc_attr($name)?>" <?=selected(dw_old('industry'),$name,false)?>><?=esc_html($name)?></option><?php endforeach?><option value="Other" <?=selected(dw_old('industry'),'Other',false)?>>Something else</option></select></label>
                <label><span>Anything we should know? <small>Optional</small></span><textarea name="note" rows="3"><?=esc_textarea(dw_old_text('note'))?></textarea></label>
                <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                <button class="btn primary big wide" type="submit" <?=$first?'':'disabled'?>><?=dwt_icon('calendar-check',18)?><span data-sched-label>Book the demo</span></button>
            </div>
        </form>
        <?php endif?>
    </div>
</section>
