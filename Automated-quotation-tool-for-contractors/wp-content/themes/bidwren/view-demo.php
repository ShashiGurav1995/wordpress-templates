<?php defined('ABSPATH') || exit;
$cal=bw_demo_calendar();
$picked=bw_old('demo_date',array_key_first(array_filter($cal))?:'');
$picked_time=bw_old('demo_time');
$booked=bw_query('done')==='booked' ? DateTimeImmutable::createFromFormat('Y-m-d H:i',bw_query('when'),wp_timezone()) : null;
$tz=wp_timezone()->getName();
?>
<section class="page-hero">
    <div class="wrap">
        <h1 class="h-page">Book a 30 minute demo</h1>
        <p class="lead">Bring one job you quoted recently. We'll build it as a template in your own workspace, send the quote to your phone and sign it together.</p>
    </div>
</section>
<section class="wrap demo">
    <aside class="demo-side">
        <p class="demo-who"><?=bwt_icon('calendar',20)?>30 minutes, video call</p>
        <ul class="ticks">
            <li><?=bwt_icon('check',17)?>Your price book set up from your real rates</li>
            <li><?=bwt_icon('check',17)?>A job template for the work you quote most</li>
            <li><?=bwt_icon('check',17)?>Roles and plan advice for your team size</li>
        </ul>
        <p class="fine">Times are shown in <?=esc_html(str_replace('_',' ',$tz))?>.</p>
    </aside>
    <?php if($booked):?>
    <div class="demo-done" role="status">
        <span class="done-mark"><?=bwt_icon('calendar-check',32)?></span>
        <h2>You're booked for <?=esc_html($booked->format('l, F j \a\t g:i a'))?></h2>
        <p>A confirmation is on its way to your inbox with the call link. If you can't make it, reply to that email and we'll find another time.</p>
        <p class="actions"><a class="btn primary" href="<?=esc_url(bw_url('signup'))?>">Set up your workspace before the call</a></p>
    </div>
    <?php else:?>
    <form class="demo-form" method="post" data-demo-book>
        <?php bwt_nonce('demo_book'); bwt_error('demo_book')?>
        <fieldset class="days">
            <legend>Pick a day</legend>
            <div class="day-grid">
            <?php foreach($cal as $date=>$times): $d=bw_date($date);?>
                <label class="day<?=$times?'':' full'?>">
                    <input type="radio" name="demo_date" value="<?=esc_attr($date)?>" <?=checked($picked,$date,false)?> <?=$times?'':'disabled'?>>
                    <span><small><?=esc_html($d->format('D'))?></small><b><?=esc_html($d->format('j'))?></b><small><?=esc_html($d->format('M'))?></small></span>
                </label>
            <?php endforeach?>
            </div>
        </fieldset>
        <fieldset class="times">
            <legend>Pick a time</legend>
            <?php foreach($cal as $date=>$times): if(!$times)continue;?>
            <div class="time-group" data-day="<?=esc_attr($date)?>">
                <p class="time-day"><?=esc_html(bw_date_label($date,'l, F j'))?></p>
                <div class="time-grid">
                <?php foreach($times as $t): $label=DateTimeImmutable::createFromFormat('H:i',$t)->format('g:i a');?>
                    <label class="time"><input type="radio" name="demo_time" value="<?=esc_attr($t)?>" data-for="<?=esc_attr($date)?>" <?=$picked===$date && $picked_time===$t?'checked':''?>><span><?=esc_html($label)?></span></label>
                <?php endforeach?>
                </div>
            </div>
            <?php endforeach?>
        </fieldset>
        <fieldset class="who">
            <legend>Your details</legend>
            <div class="field-row">
                <label class="field"><span>Your name</span><input name="your_name" required autocomplete="name" value="<?=esc_attr(bw_old('your_name'))?>"></label>
                <label class="field"><span>Work email</span><input type="email" name="work_email" required autocomplete="email" value="<?=esc_attr(bw_old('work_email'))?>"></label>
            </div>
            <div class="field-row">
                <label class="field"><span>Company</span><input name="company" autocomplete="organization" value="<?=esc_attr(bw_old('company'))?>"></label>
                <label class="field"><span>Trade</span><select name="trade"><option value="">Choose one</option><?php foreach(BW_TRADES as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=selected(bw_old('trade'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                <label class="field"><span>Team size</span><select name="team_size"><?php foreach(['Just me','2-5','6-15','16+'] as $s):?><option <?=selected(bw_old('team_size'),$s,false)?>><?=esc_html($s)?></option><?php endforeach?></select></label>
            </div>
            <label class="field"><span>Anything we should know? <em>Optional</em></span><textarea name="demo_note" rows="3"><?=esc_textarea(bw_old('demo_note'))?></textarea></label>
            <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
            <button class="btn primary big" type="submit"><?=bwt_icon('calendar-check',19)?>Book the demo</button>
        </fieldset>
    </form>
    <?php endif?>
</section>
