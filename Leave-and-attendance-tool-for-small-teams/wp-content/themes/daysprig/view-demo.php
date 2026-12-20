<?php defined('ABSPATH') || exit;
$cal=ds_demo_calendar();
$booked=ds_query('done')==='booked';
$when=$booked?DateTimeImmutable::createFromFormat('Y-m-d H:i',ds_query('when'),wp_timezone()):null;
$pick_day=ds_old('demo_date');
if(!$pick_day || empty($cal[$pick_day]))foreach($cal as $d=>$times)if($times){$pick_day=$d;break;}
?>
<section class="page-hero">
    <div class="wrap narrow">
        <p class="eyebrow" data-reveal>Book a demo</p>
        <h1 class="h-page" data-words><?=dst_words('See Dayglint with your own leave policy')?></h1>
        <p class="lead" data-reveal style="--d:.3s">Twenty minutes on a video call. Bring your current policy or a photo of the wall calendar, and we'll set up your leave types, holidays and first team with you.</p>
    </div>
</section>
<section class="wrap demo-sec">
<?php if($booked && $when):?>
    <div class="booked" data-reveal>
        <span class="booked-ico"><?=dst_icon('calendar-check',34)?></span>
        <h2 class="h-sub">You're booked</h2>
        <p><b><?=esc_html($when->format('l, F j'))?></b> at <b><?=esc_html($when->format('g:i a T'))?></b>. Your time is reserved. The demo host will send the video link separately.</p>
        <p class="actions"><a class="btn primary" href="<?=esc_url(ds_url('signup'))?>">Start your workspace now</a> <a class="btn ghost" href="<?=esc_url(ds_url('guides'))?>">Read the guides first</a></p>
    </div>
<?php else:?>
    <form method="post" class="booker" data-booker>
        <?php dst_nonce('demo_book')?>
        <aside class="book-info">
            <?=dst_avatar('Dayglint Team',0,48)?>
            <h2>Dayglint walkthrough</h2>
            <ul>
                <li><?=dst_icon('clock',17)?>20 minutes</li>
                <li><?=dst_icon('laptop',17)?>Video call, link by email</li>
                <li><?=dst_icon('map-pin',17)?>Times shown in <?=esc_html(wp_timezone_string())?></li>
            </ul>
            <p>What we’ll cover</p>
            <ol><li>Your leave types and allowances</li><li>Holidays and your work week</li><li>Who approves what</li><li>Clocking in: phones or a kiosk</li></ol>
        </aside>
        <div class="book-cal">
            <h2 class="book-h">1. Pick a day</h2>
            <?php dst_error('demo_book')?>
            <div class="day-chips" role="radiogroup" aria-label="Day">
                <?php $i=0; foreach($cal as $d=>$times): $dd=ds_date($d);?>
                <label class="day-chip<?=!$times?' full':''?>" style="--i:<?=$i++?>">
                    <input type="radio" name="demo_date" value="<?=esc_attr($d)?>" <?=checked($pick_day,$d,false)?> <?=disabled(!$times,true,false)?>>
                    <span><small><?=esc_html($dd->format('D'))?></small><b><?=esc_html($dd->format('j'))?></b><small><?=esc_html($dd->format('M'))?></small></span>
                    <em><?=$times?count($times).' open':'Full'?></em>
                </label>
                <?php endforeach?>
            </div>
            <h2 class="book-h">2. Pick a time</h2>
            <div class="times">
                <?php foreach($cal as $d=>$times):?>
                <div class="time-group" data-day="<?=esc_attr($d)?>">
                    <?php foreach($times as $j=>$t):?>
                        <label class="time-chip" style="--i:<?=$j?>"><input type="radio" name="demo_time" value="<?=esc_attr($t)?>" data-for="<?=esc_attr($d)?>" <?=checked(ds_old('demo_date')===$d && ds_old('demo_time')===$t,true,false)?>><span><?=esc_html(DateTimeImmutable::createFromFormat('H:i',$t)->format('g:i a'))?></span></label>
                    <?php endforeach?>
                </div>
                <?php endforeach?>
                <noscript><p class="small-note">Pick a day above, then a time from that day's list.</p></noscript>
            </div>
        </div>
        <div class="book-form">
            <h2 class="book-h">3. Your details</h2>
            <label>Your name<input name="your_name" value="<?=esc_attr(ds_old('your_name'))?>" autocomplete="name" required></label>
            <label>Work email<input type="email" name="work_email" value="<?=esc_attr(ds_old('work_email'))?>" autocomplete="email" required></label>
            <label>Business name<input name="company" value="<?=esc_attr(ds_old('company'))?>" autocomplete="organization"></label>
            <div class="two">
                <label>Kind of business<select name="industry"><option value="">Choose</option><?php foreach(DS_INDUSTRIES as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=selected(ds_old('industry'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                <label>Team size<select name="team_size"><?php foreach(['1-5','6-15','16-50','51+'] as $s):?><option <?=selected(ds_old('team_size'),$s,false)?>><?=esc_html($s)?></option><?php endforeach?></select></label>
            </div>
            <label>Anything we should know? <span class="opt">Optional</span><textarea name="demo_note" rows="3"><?=esc_textarea(ds_old('demo_note'))?></textarea></label>
            <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
            <button class="btn primary lg wide" type="submit"><?=dst_icon('calendar-check',18)?>Book the call</button>
        </div>
    </form>
<?php endif?>
</section>
