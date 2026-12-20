<?php defined('ABSPATH') || exit;
$cal=lw_demo_calendar();
$booked=lw_query('done')==='booked';
$when=lw_query('when');
[$bd,$bt]=array_pad(explode(' ',$when,2),2,'');
$booking=$booked && lw_date($bd) && in_array($bt,LW_DEMO_TIMES,true)?(int)get_option(lw_demo_key($bd,$bt)):0;
$picked=lw_old('slot');
$first=array_key_first(array_filter($cal));
?>
<section class="page-hero short">
    <div class="wrap narrow center">
        <p class="eyebrow" data-reveal>Book a demo</p>
        <h1 class="h-page"><?=lwt_words('Bring your list. We\'ll set up *the first reminders* with you.')?></h1>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <?php if($booking && get_post_type($booking)==='lw_demo'):
            $start_utc=(new DateTimeImmutable($bd.' '.$bt,wp_timezone()))->setTimezone(new DateTimeZone('UTC'));?>
        <div class="booked" data-reveal data-ics="<?=esc_attr($start_utc->format('Ymd\THis\Z'))?>">
            <span class="booked-ico"><?=lwt_icon('calendar-check',30)?></span>
            <h2 class="h-sec small">You're booked</h2>
            <p class="lead"><?=esc_html(lw_date_label($bd,'l, F j').' at '.lw_time_label($bt))?> (<?=esc_html(wp_timezone_string())?>), 25 minutes.</p>
            <p><?=lw_meta($booking,'confirmation_mail')==='failed'?'Your booking is saved, but we couldn’t send the confirmation email. Add it to your calendar below.':'Bring a list of the documents you track today, even a rough one.'?></p>
            <p class="actions"><a class="btn primary" href="#" data-ics-link><?=lwt_icon('download',17)?>Add to calendar</a> <a class="btn ghost" href="<?=esc_url(home_url('/'))?>">Back to the homepage</a></p>
        </div>
        <?php else:?>
        <form class="sched" method="post" data-sched>
            <?php lwt_nonce('demo_book')?>
            <aside class="sched-info">
                <?=lwt_mark(44)?>
                <p class="eyebrow">Lapsewren</p>
                <h2 class="h-card">Product walkthrough</h2>
                <ul class="meta-list">
                    <li><?=lwt_icon('clock',17)?>25 minutes</li>
                    <li><?=lwt_icon('video',17)?>Video call, link sent by email</li>
                    <li><?=lwt_icon('globe',17)?>Times in <?=esc_html(wp_timezone_string())?></li>
                </ul>
                <p>We'll import your spreadsheet, write two or three reminder rules for your documents and show you the holder upload link.</p>
                <p class="small-print">Weekdays, up to <?=LW_DEMO_DAYS?> days ahead.</p>
            </aside>
            <div class="sched-cal">
                <h3 class="sched-step"><span>1</span>Pick a day</h3>
                <div class="cal-head"><b data-cal-month><?=esc_html(lw_now()->format('F Y'))?></b></div>
                <div class="cal-grid" role="grid" aria-label="Available days">
                    <?php foreach(['Mon','Tue','Wed','Thu','Fri'] as $d):?><span class="cal-dow" aria-hidden="true"><?=$d?></span><?php endforeach?>
                    <?php
                    $start=lw_now()->setTime(0,0);
                    $start=$start->modify('-'.((int)$start->format('N')-1).' days');
                    $end=lw_now()->modify('+'.LW_DEMO_DAYS.' days');
                    for($d=$start;$d<=$end;$d=$d->modify('+1 day')):
                        if((int)$d->format('N')>5)continue;
                        $ymd=$d->format('Y-m-d');
                        $open=!empty($cal[$ymd]);?>
                        <button type="button" class="cal-day<?=$open?' open':''?>" data-day="<?=$ymd?>" <?=$open?'':'disabled'?> aria-label="<?=esc_attr($d->format('l, F j').($open?', '.count($cal[$ymd]).' times open':', no times'))?>"><span><?=$d->format('j')?></span><?=$d->format('j')==='1'?'<small>'.$d->format('M').'</small>':''?></button>
                    <?php endfor?>
                </div>
            </div>
            <div class="sched-times">
                <h3 class="sched-step"><span>2</span>Pick a time</h3>
                <?php foreach($cal as $ymd=>$times): if(!$times)continue;?>
                <fieldset class="day-times" data-times="<?=$ymd?>">
                    <legend><?=esc_html(lw_date_label($ymd,'l, F j'))?></legend>
                    <?php foreach($times as $t):$v=$ymd.'|'.$t;?>
                    <label class="slot"><input type="radio" name="slot" value="<?=esc_attr($v)?>" <?=$picked===$v?'checked':''?> required><span><?=esc_html(lw_time_label($t))?></span></label>
                    <?php endforeach?>
                </fieldset>
                <?php endforeach?>
                <?php if(!$first):?><p>No times are open right now. Email us and we'll find one.</p><?php endif?>
            </div>
            <div class="sched-form">
                <h3 class="sched-step"><span>3</span>Your details</h3>
                <?php lwt_error('demo_book')?>
                <label>Your name<input name="your_name" autocomplete="name" required value="<?=esc_attr(lw_old('your_name'))?>"></label>
                <label>Work email<input type="email" name="work_email" autocomplete="email" required value="<?=esc_attr(lw_old('work_email'))?>"></label>
                <label>Business name<input name="company" autocomplete="organization" required value="<?=esc_attr(lw_old('company'))?>"></label>
                <label>Documents you track<select name="docs_count"><?php foreach([''=>'Choose one','1-25'=>'Up to 25','26-100'=>'26 to 100','101-500'=>'101 to 500','500+'=>'More than 500'] as $k=>$v):?><option value="<?=esc_attr($k)?>" <?=selected(lw_old('docs_count'),$k,false)?>><?=esc_html($v)?></option><?php endforeach?></select></label>
                <label>Anything we should know? <small>Optional</small><textarea name="note" rows="3"><?=esc_textarea(lw_old_text('note'))?></textarea></label>
                <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                <button class="btn primary big wide" type="submit" data-sched-submit <?=$first?'':'disabled'?>><?=lwt_icon('calendar-check',18)?><span data-sched-label>Book the demo</span></button>
            </div>
        </form>
        <?php endif?>
    </div>
</section>
