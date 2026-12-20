<?php
defined('ABSPATH') || exit;
$booked=$GLOBALS['svp_booked']??null;
$slots=svp_slots();
$picked=(int)svt_val('slot');
$tz=wp_timezone_string();
?>
<section class="page-hero">
<div class="hero-glow" aria-hidden="true"></div>
<div class="wrap narrow center">
    <p class="pill reveal"><span class="pill-dot"></span>Free setup call</p>
    <h1 class="split"><?=svt_split('Book a 25-minute setup call')?></h1>
    <p class="lede reveal" style="--d:3">A Shelfvio planner imports your products with you, checks the first forecasts and sets lead times and reorder rules. Free on every plan.</p>
</div>
</section>
<section class="section pt0">
<div class="wrap book-layout">
<?php if($booked):?>
<div class="panel booked reveal">
    <span class="ic mint big pop"><?=svt_icon('calendar-clock',30)?></span>
    <h2>You're booked, <?=esc_html(strtok($booked['name'],' '))?></h2>
    <p class="lede"><?=esc_html($booked['when'])?></p>
    <p>A confirmation is on its way to <?=esc_html($booked['email'])?>, with a video link the day before. Have a sales export from your POS ready, ideally the last 3 to 6 months.</p>
    <div class="cta-row"><a class="btn" href="<?=esc_url(svp_url('signup'))?>">Create your workspace now</a><a class="btn ghost" href="<?=esc_url(svp_url('demo'))?>">Explore the demo</a></div>
</div>
<?php else:?>
<form method="post" class="panel book-form reveal" data-validate><?php svt_nonce('book','svp_book')?>
    <h2><?=svt_icon('calendar',20)?>Pick a time <small class="muted">(<?=esc_html(str_replace('_',' ',$tz))?> time)</small></h2>
    <div class="days" role="tablist" aria-label="Days">
    <?php $first=true; foreach($slots as $day=>$times):$open=count(array_filter($times));?>
        <button type="button" role="tab" class="day" aria-selected="<?=$first?'true':'false'?>" aria-controls="d<?=esc_attr($day)?>" <?=$open?'':'disabled'?>><small><?=esc_html(wp_date('D',strtotime($day.' 12:00')))?></small><b><?=esc_html(wp_date('j',strtotime($day.' 12:00')))?></b><small><?=esc_html(wp_date('M',strtotime($day.' 12:00')))?></small></button>
    <?php $first=false; endforeach?>
    </div>
    <?php $first=true; foreach($slots as $day=>$times):?>
    <fieldset class="times" id="d<?=esc_attr($day)?>" role="tabpanel"<?=$first?'':' hidden'?>><legend class="sr"><?=esc_html(wp_date('l, F j',strtotime($day.' 12:00')))?></legend>
    <?php foreach($times as $ts=>$free):?><label class="time<?=$free?'':' taken'?>"><input type="radio" name="slot" value="<?=$ts?>" required<?=$free?'':' disabled'?><?=checked($picked,$ts,false)?>><span><?=esc_html(wp_date('g:i a',$ts))?></span></label><?php endforeach?>
    </fieldset>
    <?php $first=false; endforeach?>
    <div class="form-grid">
        <label>Your name<input name="your_name" required autocomplete="name" value="<?=svt_val('your_name')?>"></label>
        <label>Work email<input type="email" name="user_email" required autocomplete="email" value="<?=svt_val('user_email')?>"></label>
        <label>Store name<input name="store_name" autocomplete="organization" value="<?=svt_val('store_name')?>"></label>
        <label>Products you sell<select name="catalogue"><?php foreach(['Under 100','100–500','500–2,000','2,000+'] as $o):?><option<?=selected(svt_val('catalogue'),$o,false)?>><?=esc_html($o)?></option><?php endforeach?></select></label>
        <label class="span2">Anything we should know? <span class="muted">(optional)</span><textarea name="note" rows="3" placeholder="Your POS, number of suppliers, what you want to fix first"><?=esc_textarea(wp_unslash($_POST['note']??''))?></textarea></label>
        <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
    </div>
    <button class="btn big magnetic">Book the call<?=svt_icon('arrow-right',18)?></button>
</form>
<?php endif?>
<aside class="book-aside reveal" style="--d:2">
    <h2>What we cover</h2>
    <ol class="num-steps">
        <li>Import your products and recent sales from a POS export.</li>
        <li>Set lead times and case packs for your main suppliers.</li>
        <li>Pick a service level and order cycle that fit your cash.</li>
        <li>Walk through your first reorder list and draft orders.</li>
    </ol>
    <div class="aside-note"><?=svt_icon('shield-check',20)?><p>Calls are on video. We only look at the files you choose to share and do not keep copies.</p></div>
</aside>
</div>
</section>
