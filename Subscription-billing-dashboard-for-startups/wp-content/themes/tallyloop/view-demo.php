<?php defined('ABSPATH') || exit;
$cal=tl_demo_calendar();
$booked=tl_query('done')==='booked'?tl_query('when'):'';
$first=array_key_first(array_filter($cal));
$pick=tl_old('demo_date',$first);
?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">Book a 30-minute walkthrough</h1>
        <p class="lead">Pick a time that suits you. We'll set up your plans, run a renewal in test mode and answer questions about connecting payments. Times are shown in <?=esc_html(wp_timezone_string())?>.</p>
    </div>
</section>
<section class="sec tight">
    <div class="wrap narrow">
        <?php if($booked && ($when=DateTimeImmutable::createFromFormat('Y-m-d H:i',$booked,wp_timezone()))):?>
            <div class="booked" role="status">
                <span class="booked-ico"><?=tlt_icon('calendar-check',30)?></span>
                <h2>You're booked for <?=esc_html($when->format('l, F j \a\t g:i a'))?></h2>
                <p>A confirmation is on its way to your inbox. Bring your plan list and a rough count of your subscriptions.</p>
                <a class="btn ghost" href="<?=esc_url(home_url('/'))?>">Back to the homepage</a>
            </div>
        <?php else:?>
        <form method="post" class="book" data-book>
            <?php tlt_nonce('demo_book'); tlt_error('demo_book')?>
            <fieldset class="days">
                <legend>1. Choose a day</legend>
                <div class="day-chips">
                <?php foreach($cal as $day=>$times): $d=tl_date($day);?>
                    <label class="day<?=$times?'':' full'?>">
                        <input type="radio" name="demo_date" value="<?=esc_attr($day)?>" <?=checked($pick,$day,false)?> <?=$times?'':'disabled'?>>
                        <span><small><?=esc_html($d->format('D'))?></small><b><?=esc_html($d->format('j'))?></b><small><?=esc_html($d->format('M'))?></small></span>
                    </label>
                <?php endforeach?>
                </div>
            </fieldset>
            <fieldset class="times">
                <legend>2. Choose a time</legend>
                <?php foreach($cal as $day=>$times):?>
                <div class="time-group" data-day="<?=esc_attr($day)?>">
                    <?php foreach($times as $t): $tt=DateTimeImmutable::createFromFormat('H:i',$t);?>
                    <label class="time"><input type="radio" name="demo_time" value="<?=esc_attr($t)?>" data-for="<?=esc_attr($day)?>" <?=checked(tl_old('demo_time').tl_old('demo_date'),$t.$day,false)?>><span><?=esc_html($tt->format('g:i a'))?></span></label>
                    <?php endforeach?>
                </div>
                <?php endforeach?>
                <p class="time-empty">Pick a day to see open times.</p>
            </fieldset>
            <fieldset class="who">
                <legend>3. Tell us who's coming</legend>
                <div class="field-row">
                    <label class="field"><span>Your name</span><input name="your_name" required autocomplete="name" value="<?=esc_attr(tl_old('your_name'))?>"></label>
                    <label class="field"><span>Work email</span><input type="email" name="work_email" required autocomplete="email" value="<?=esc_attr(tl_old('work_email'))?>"></label>
                </div>
                <div class="field-row">
                    <label class="field"><span>Company</span><input name="company" autocomplete="organization" value="<?=esc_attr(tl_old('company'))?>"></label>
                    <label class="field"><span>Where you are today</span><select name="stage"><option value="">Choose one</option><?php foreach(TL_STAGES as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected(tl_old('stage'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                </div>
                <label class="field"><span>Anything we should know? <em>Optional</em></span><textarea name="demo_note" rows="3"><?=esc_textarea(tl_old('demo_note'))?></textarea></label>
                <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
            </fieldset>
            <button class="btn primary big" type="submit"><?=tlt_icon('calendar-check',19)?>Book this time</button>
        </form>
        <?php endif?>
    </div>
</section>
