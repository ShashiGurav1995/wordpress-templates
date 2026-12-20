<?php defined('ABSPATH') || exit;
$cal=vf_demo_calendar();
$booked=vf_query('done')==='booked';
$when=$booked?DateTimeImmutable::createFromFormat('Y-m-d H:i',vf_query('when'),wp_timezone()):null;
$pick_day=vf_old('demo_date');
if(!$pick_day || empty($cal[$pick_day]))foreach($cal as $d=>$times)if($times){$pick_day=$d;break;}
$volumes=['1-10'=>'1 to 10 a year','11-50'=>'11 to 50 a year','51-200'=>'51 to 200 a year','200+'=>'More than 200 a year'];
?>
<section class="page-hero">
    <div class="wrap narrow">
        <p class="eyebrow" data-reveal>Book a demo</p>
        <h1 class="h-page" data-words><?=vft_words('See Vouchfold with *your own* vendor paperwork')?></h1>
        <p class="lead" data-reveal style="--d:.3s">Twenty-five minutes on a video call. Bring the list of documents you collect from vendors today, and we'll build your first checklist and send a test invite together.</p>
    </div>
</section>
<section class="wrap demo-sec">
<?php if($booked && $when):?>
    <div class="booked" data-reveal>
        <span class="booked-seal"><?=vft_icon('calendar-check',34)?></span>
        <h2 class="h-sub">You're booked</h2>
        <p><b><?=esc_html($when->format('l, F j'))?></b> at <b><?=esc_html($when->format('g:i a T'))?></b>. The time is yours, and the host will email the video link.</p>
        <p class="actions"><a class="btn primary" href="<?=esc_url(vf_url('signup'))?>">Start your workspace now</a> <a class="btn ghost" href="<?=esc_url(vf_url('guides/vendor-onboarding-checklist'))?>">Draft your checklist first</a></p>
    </div>
<?php else:?>
    <form method="post" class="booker" data-booker>
        <?php vft_nonce('demo_book')?>
        <aside class="book-info">
            <?=vft_mark(48)?>
            <h2>Vouchfold walkthrough</h2>
            <ul>
                <li><?=vft_icon('clock',17)?>25 minutes</li>
                <li><?=vft_icon('video',17)?>Video call, link by email</li>
                <li><?=vft_icon('map-pin',17)?>Times shown in <?=esc_html(wp_timezone_string())?></li>
            </ul>
            <p>What we'll cover</p>
            <ol><li>Your vendor types and the documents each needs</li><li>The portal your vendors will see</li><li>Who reviews and who approves</li><li>Expiry reminders and exports</li></ol>
        </aside>
        <div class="book-cal">
            <h2 class="book-h">1. Pick a day</h2>
            <?php vft_error('demo_book')?>
            <div class="day-chips" role="radiogroup" aria-label="Day">
                <?php $i=0; foreach($cal as $d=>$times): $dd=vf_date($d);?>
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
                        <label class="time-chip" style="--i:<?=$j?>"><input type="radio" name="demo_time" value="<?=esc_attr($t)?>" data-for="<?=esc_attr($d)?>" <?=checked(vf_old('demo_date')===$d && vf_old('demo_time')===$t,true,false)?>><span><?=esc_html(vf_time_label($t))?></span></label>
                    <?php endforeach?>
                </div>
                <?php endforeach?>
                <noscript><p class="small-note">Pick a day above, then a time from that day's list.</p></noscript>
            </div>
        </div>
        <div class="book-form">
            <h2 class="book-h">3. Your details</h2>
            <label>Your name<input name="your_name" value="<?=esc_attr(vf_old('your_name'))?>" autocomplete="name" required></label>
            <label>Work email<input type="email" name="work_email" value="<?=esc_attr(vf_old('work_email'))?>" autocomplete="email" required></label>
            <label>Business name<input name="company" value="<?=esc_attr(vf_old('company'))?>" autocomplete="organization"></label>
            <div class="two">
                <label>Industry<select name="industry"><option value="">Choose</option><?php foreach(VF_INDUSTRIES as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=selected(vf_old('industry'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                <label>New vendors<select name="volume"><?php foreach($volumes as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected(vf_old('volume'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            </div>
            <label>Anything we should know? <span class="opt">Optional</span><textarea name="demo_note" rows="3"><?=esc_textarea(vf_old_text('demo_note'))?></textarea></label>
            <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
            <button class="btn primary lg wide" type="submit"><?=vft_icon('calendar-check',18)?>Book the call</button>
        </div>
    </form>
<?php endif?>
</section>
