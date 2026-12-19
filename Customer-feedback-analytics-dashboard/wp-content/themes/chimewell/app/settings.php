<?php defined('ABSPATH') || exit;
$err=(bool)cw_error('settings_save');
$branding=cw_limit($org,'branding');
$color=$err?cw_old('color'):(string)cw_oset($org,'color','#0F6E6A');
?>
<form method="post" class="settings-form" data-reveal>
    <?php cwt_nonce('settings_save')?>
    <?php cwt_error('settings_save')?>
    <section class="card set-sec">
        <div class="set-intro"><h2>Business</h2><p class="muted">Shown at the top of every survey and in emails to customers.</p></div>
        <div class="set-fields">
            <label class="field"><span>Business name</span><input type="text" name="company" required maxlength="80" value="<?=esc_attr($err?cw_old('company'):cw_name($org))?>"></label>
            <label class="field"><span>Industry</span><select name="industry"><?php foreach(CW_INDUSTRIES as $k=>[$l]):?><option value="<?=$k?>" <?=selected($err?cw_old('industry'):(string)cw_meta($org,'industry'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select><small>Changing it doesn't touch your topics.</small></label>
        </div>
    </section>
    <section class="card set-sec">
        <div class="set-intro"><h2>Locations</h2><p class="muted">Shops, clinics, branches or service areas. Each survey link can belong to one, and the dashboard compares them.</p></div>
        <div class="set-fields">
            <label class="field"><span>One per line</span><textarea name="locations" rows="5" placeholder="Main Street&#10;Riverside"><?=esc_textarea($err?cw_old_text('locations'):implode("\n",cw_locations($org)))?></textarea><small>Up to 30. Renaming one doesn't change feedback already received.</small></label>
        </div>
    </section>
    <section class="card set-sec">
        <div class="set-intro"><h2>Replies</h2><p class="muted">How replies to customers are signed.</p></div>
        <div class="set-fields">
            <label class="field"><span>Signature</span><input type="text" name="reply_sign" maxlength="120" value="<?=esc_attr($err?cw_old('reply_sign'):(string)cw_oset($org,'reply_sign',''))?>" placeholder="<?=esc_attr($me->display_name.', '.cw_name($org))?>"><small>Leave empty to sign with the name of whoever replies.</small></label>
        </div>
    </section>
    <section class="card set-sec<?=$branding?'':' locked'?>">
        <div class="set-intro"><h2>Survey branding <?php if(!$branding):?><span class="tag">Scale</span><?php endif?></h2><p class="muted">Use your own color on survey pages and remove the “Feedback by Chimewell” line.</p></div>
        <div class="set-fields">
            <?php if($branding):?>
            <label class="field color-field"><span>Brand color</span><span class="color-row"><input type="color" name="color" value="<?=esc_attr(sanitize_hex_color($color)?:'#0F6E6A')?>" data-color-preview><code data-color-code><?=esc_html(sanitize_hex_color($color)?:'#0F6E6A')?></code></span><small>Pick a dark enough color for white text to read on it.</small></label>
            <?php else:?>
            <p class="lock-note"><?=cwt_icon('lock',15)?>Available on Scale. <?php if(cw_can('billing.manage')):?><a href="<?=esc_url(cw_app_url('billing'))?>">See plans</a><?php endif?></p>
            <?php endif?>
        </div>
    </section>
    <div class="form-foot sticky-foot"><button class="btn primary" type="submit">Save settings</button></div>
</form>

<section class="card set-sec" data-reveal>
    <div class="set-intro"><h2>Your data</h2><p class="muted">Feedback is stored in this site's own database. Tagging runs here too, so comments never go to an outside AI service.</p></div>
    <div class="set-fields">
        <?php if(cw_can('reports.export') && cw_limit($org,'csv')):?>
            <a class="btn ghost" href="<?=esc_url(add_query_arg(['_wpnonce'=>wp_create_nonce('cw_export')],cw_app_url('export')))?>"><?=cwt_icon('download',16)?>Export all feedback as CSV</a>
        <?php else:?><p class="muted small">CSV export is on Growth and Scale, for owners, admins and analysts.</p><?php endif?>
    </div>
</section>
