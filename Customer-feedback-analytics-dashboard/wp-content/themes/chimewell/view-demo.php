<?php defined('ABSPATH') || exit;
$cal=cw_demo_calendar();
$booked=cw_query('booked');
$bk=null;
if(preg_match('/^(\d{4}-\d{2}-\d{2})_(\d{2})(\d{2})$/',$booked,$m))$bk=[$m[1],$m[2].':'.$m[3]];
$booking=$bk && cw_date($bk[0]) && in_array($bk[1],CW_DEMO_TIMES,true)?(int)get_option(cw_demo_key($bk[0],$bk[1])):0;
$sel_day=cw_old('demo_day');$sel_slot=cw_old('slot');
?>
<section class="wrap page-pad demo-grid">
    <div class="demo-copy">
        <p class="eyebrow" data-reveal>Book a demo</p>
        <h1 class="h-page"><?=cwt_words('25 minutes, *your real comments*, tagged live')?></h1>
        <p class="lead" data-reveal>Bring a handful of reviews or survey answers. We'll set up your first survey link, build your topic list and show you what your customers keep saying.</p>
        <ul class="ticks" data-reveal>
            <li><?=cwt_icon('check',17)?>Your NPS or CSAT link, ready to print</li>
            <li><?=cwt_icon('check',17)?>A topic list tuned to your business</li>
            <li><?=cwt_icon('check',17)?>Alert rules for low scores and urgent words</li>
            <li><?=cwt_icon('check',17)?>Which plan fits, with no pressure</li>
        </ul>
        <p class="small demo-tz" data-reveal>Times are shown in <?=esc_html(wp_date('T'))?> (<?=esc_html(str_replace('_',' ',wp_timezone_string()))?>). We send the video call link by email the day before.</p>
    </div>
    <div class="demo-card" data-reveal>
        <?php if($booking && get_post_type($booking)==='cw_demo'):?>
            <div class="booked" role="status">
                <span class="booked-ico"><?=cwt_icon('calendar-check',34)?></span>
                <h2>You're booked</h2>
                <p><b><?=esc_html(cw_date_label($bk[0],'l, F j'))?></b> at <b><?=esc_html(cw_time_label($bk[1]))?></b> (<?=esc_html(wp_timezone_string())?>)</p>
                <p role="status"><?=cw_meta($booking,'confirmation_mail')==='failed'?'Your booking is saved, but we couldn’t send the confirmation email. Please save the date and time.':'Your demo is reserved.'?></p>
                <p>Try the <a href="<?=esc_url(cw_url('guides/nps-calculator'))?>">NPS calculator</a> with your own scores.</p>
            </div>
        <?php else:?>
        <form method="post" class="form" data-demo>
            <?php cwt_nonce('demo_book'); cwt_error('demo_book')?>
            <fieldset>
                <legend>1. Pick a day</legend>
                <div class="days" role="radiogroup" aria-label="Day">
                    <?php foreach($cal as $ymd=>$times): $d=cw_date($ymd);?>
                        <label class="day<?=$times?'':' full'?>"><input type="radio" name="demo_day" value="<?=esc_attr($ymd)?>" <?=$times?'required':'disabled'?> <?=$sel_day===$ymd?'checked':''?> data-times="<?=esc_attr(wp_json_encode($times))?>"><span><small><?=esc_html($d->format('D'))?></small><b><?=esc_html($d->format('j'))?></b><small><?=esc_html($d->format('M'))?></small></span></label>
                    <?php endforeach?>
                </div>
            </fieldset>
            <fieldset>
                <legend>2. Pick a time</legend>
                <div class="slots" data-slots data-selected="<?=esc_attr($sel_slot)?>"><p class="small"><?=array_filter($cal)?'Choose a day first.':'No times are available. Please check back later.'?></p></div>
                <template data-slot-tpl><?php foreach(CW_DEMO_TIMES as $t):?><label class="slot" data-t="<?=esc_attr($t)?>"><input type="radio" name="slot" value="<?=esc_attr($t)?>"><span><?=esc_html(cw_time_label($t))?></span></label><?php endforeach?></template>
            </fieldset>
            <fieldset>
                <legend>3. About you</legend>
                <div class="two">
                    <label>Your name<input name="your_name" required autocomplete="name" value="<?=esc_attr(cw_old('your_name'))?>"></label>
                    <label>Work email<input type="email" name="work_email" required autocomplete="email" value="<?=esc_attr(cw_old('work_email'))?>"></label>
                    <label>Business name<input name="company" required autocomplete="organization" value="<?=esc_attr(cw_old('company'))?>"></label>
                    <label>Team size<select name="size"><?php foreach(['1-5','6-20','21-50','51-200','200+'] as $s):?><option <?=cw_old('size')===$s?'selected':''?>><?=$s?></option><?php endforeach?></select></label>
                </div>
                <label>Industry<select name="industry"><?php foreach(CW_INDUSTRIES as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=cw_old('industry')===$k?'selected':''?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                <label>What would you like to see? <span class="opt">Optional</span><textarea name="notes" rows="3"><?=esc_textarea(cw_old_text('notes'))?></textarea></label>
                <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
            </fieldset>
            <button class="btn primary big wide" type="submit" <?=array_filter($cal)?'':'disabled'?>><?=cwt_icon('calendar-check',18)?>Book my demo</button>
        </form>
        <?php endif?>
    </div>
</section>
