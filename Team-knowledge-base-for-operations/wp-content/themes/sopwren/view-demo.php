<?php defined('ABSPATH') || exit;
$cal=sw_demo_calendar();
$booked=sw_query('done')==='booked';
[$bd,$bt]=array_pad(explode(' ',sw_query('when'),2),2,'');
$booking=$booked && sw_date($bd) && in_array($bt,SW_DEMO_TIMES,true)?(int)get_option(sw_demo_key($bd,$bt)):0;
$picked=sw_old('slot');
$first=array_key_first(array_filter($cal));
?>
<section class="page-hero short">
    <div class="wrap narrow center">
        <h1 class="h-page">Book a demo</h1>
        <p class="lead">25 minutes on a video call. Bring one procedure from a binder, a shared drive or someone's head, and we'll set it up with you, review and read-and-sign included.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <?php if($booking && get_post_type($booking)==='sw_demo'):
            $start_utc=(new DateTimeImmutable($bd.' '.$bt,wp_timezone()))->setTimezone(new DateTimeZone('UTC'));?>
        <div class="booked" data-ics="<?=esc_attr($start_utc->format('Ymd\THis\Z'))?>">
            <span class="booked-ico"><?=swt_icon('calendar-check',30)?></span>
            <h2 class="h-sec">You're booked</h2>
            <p class="lead"><?=esc_html(sw_date_label($bd,'l, F j').' at '.sw_time_label($bt))?> (<?=esc_html(wp_timezone_string())?>), 25 minutes.</p>
            <p><?=sw_meta($booking,'confirmation_mail')==='failed'?'Your booking is saved, but the confirmation email couldn\'t be sent. Add it to your calendar below.':'A confirmation is on its way. The video link follows the day before.'?></p>
            <p class="actions"><a class="btn primary" href="#" data-ics-link><?=swt_icon('download',17)?>Add to calendar</a> <a class="btn ghost" href="<?=esc_url(home_url('/'))?>">Back to the homepage</a></p>
        </div>
        <?php else:?>
        <form class="sched" method="post" data-sched>
            <?php swt_nonce('demo_book')?>
            <aside class="sched-info">
                <?=swt_mark(44)?>
                <h2 class="h-card">Sopwren walkthrough</h2>
                <ul class="meta-list">
                    <li><?=swt_icon('clock',17)?>25 minutes</li>
                    <li><?=swt_icon('video',17)?>Video call, link sent by email</li>
                    <li><?=swt_icon('globe',17)?>Times in <?=esc_html(wp_timezone_string())?></li>
                </ul>
                <p>We'll name your spaces, turn one of your procedures into steps, send it through review and make it required reading, so you see it from the writer's and the reader's side.</p>
                <p class="small-print">Weekdays, up to <?=SW_DEMO_DAYS?> days ahead.</p>
            </aside>
            <div class="sched-cal">
                <h3 class="sched-step"><span>1</span>Pick a day</h3>
                <p class="cal-head"><?=esc_html(sw_now()->format('F Y'))?></p>
                <div class="cal-grid">
                    <?php foreach(['Mon','Tue','Wed','Thu','Fri'] as $d):?><span class="cal-dow" aria-hidden="true"><?=$d?></span><?php endforeach?>
                    <?php
                    $start=sw_now()->setTime(0,0);
                    $start=$start->modify('-'.((int)$start->format('N')-1).' days');
                    $end=sw_now()->modify('+'.SW_DEMO_DAYS.' days');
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
                    <legend><?=esc_html(sw_date_label($ymd,'l, F j'))?></legend>
                    <?php foreach($times as $t):$v=$ymd.'|'.$t;?>
                    <label class="slot"><input type="radio" name="slot" value="<?=esc_attr($v)?>" <?=$picked===$v?'checked':''?> required><span><?=esc_html(sw_time_label($t))?></span></label>
                    <?php endforeach?>
                </fieldset>
                <?php endforeach?>
                <?php if(!$first):?><p>No times are open right now. Check back tomorrow.</p><?php endif?>
            </div>
            <div class="sched-form">
                <h3 class="sched-step"><span>3</span>Your details</h3>
                <?php swt_error('demo_book')?>
                <label>Your name<input name="your_name" autocomplete="name" required value="<?=esc_attr(sw_old('your_name'))?>"></label>
                <label>Work email<input type="email" name="work_email" autocomplete="email" required value="<?=esc_attr(sw_old('work_email'))?>"></label>
                <label>Business name<input name="company" autocomplete="organization" required value="<?=esc_attr(sw_old('company'))?>"></label>
                <label>Where do your procedures live today?<select name="docs_now"><?php foreach([''=>'Choose one','Paper binders'=>'Paper binders','Shared drive'=>'A shared drive or folders','Wiki'=>'A wiki or intranet','In people\'s heads'=>'Mostly in people\'s heads'] as $k=>$v):?><option value="<?=esc_attr($k)?>" <?=selected(sw_old('docs_now'),$k,false)?>><?=esc_html($v)?></option><?php endforeach?></select></label>
                <label><span>Anything we should know? <small>Optional</small></span><textarea name="note" rows="3"><?=esc_textarea(sw_old_text('note'))?></textarea></label>
                <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                <button class="btn primary big wide" type="submit" <?=$first?'':'disabled'?>><?=swt_icon('calendar-check',18)?><span data-sched-label>Book the demo</span></button>
            </div>
        </form>
        <?php endif?>
    </div>
</section>
