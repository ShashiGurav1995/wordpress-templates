<?php defined('ABSPATH') || exit;
$can=bw_can('settings.edit');
$o=fn($k,$d='')=>bw_old($k,bw_oset($org,$k,$d));
$days=isset($GLOBALS['bw_form'])?bw_post_list('work_days'):(array)bw_oset($org,'work_days',[]);
$colors=['#2354D3'=>'Chalk blue','#1F8A5B'=>'Sign green','#C2412D'=>'Brick red','#B7791F'=>'Ochre','#2F6F7E'=>'Slate teal','#1C2430'=>'Graphite'];
$branding=bw_limit($org,'branding');
?>
<form method="post" class="settings" data-dirty>
    <?php bwt_nonce('settings_save'); bwt_error('settings_save')?>
    <fieldset class="panel" <?=$can?'':'disabled'?>>
        <legend>Company</legend>
        <div class="field-row">
            <label class="field"><span>Company name</span><input name="company" required value="<?=esc_attr(bw_old('company',bw_name($org)))?>"></label>
            <label class="field"><span>Trade</span><select name="trade"><?php foreach(BW_TRADES as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=selected($o('trade'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
        </div>
        <div class="field-row">
            <label class="field"><span>Phone on quotes</span><input name="phone" value="<?=esc_attr($o('phone'))?>"></label>
            <label class="field"><span>City</span><input name="city" value="<?=esc_attr($o('city'))?>"></label>
            <label class="field"><span>License number <em>Optional</em></span><input name="license_no" value="<?=esc_attr(bw_old('license_no',bw_oset($org,'license')))?>"></label>
        </div>
        <fieldset class="swatches">
            <legend>Color on client quotes <?php if(!$branding):?><em>Company plan</em><?php endif?></legend>
            <?php foreach($colors as $hex=>$label):?>
                <label class="swatch" style="--c:<?=esc_attr($hex)?>"><input type="radio" name="color" value="<?=esc_attr($hex)?>" <?=checked(strtoupper($o('color','#2354D3')),$hex,false)?> <?=$branding?'':'disabled'?>><span><?=esc_html($label)?></span></label>
            <?php endforeach?>
            <?php if(!$branding):?><input type="hidden" name="color" value="<?=esc_attr($o('color','#2354D3'))?>"><?php endif?>
        </fieldset>
    </fieldset>
    <fieldset class="panel" <?=$can?'':'disabled'?>>
        <legend>Quote defaults</legend>
        <div class="field-row">
            <label class="field"><span>Quote number prefix</span><input name="prefix" maxlength="6" value="<?=esc_attr($o('prefix','Q-'))?>"></label>
            <label class="field"><span>Sales tax (%)</span><input type="number" name="tax" min="0" max="30" step="0.01" value="<?=esc_attr($o('tax',0))?>"></label>
            <label class="field"><span>Deposit to book (%)</span><input type="number" name="deposit" min="0" max="100" value="<?=esc_attr($o('deposit',0))?>"></label>
            <label class="field"><span>Quotes valid for (days)</span><input type="number" name="valid_days" min="3" max="120" value="<?=esc_attr($o('valid_days',30))?>"></label>
        </div>
        <label class="field"><span>Terms shown on every quote</span><textarea name="terms" rows="3"><?=esc_textarea(isset($GLOBALS['bw_form'])?bw_post_text('terms'):bw_oset($org,'terms'))?></textarea></label>
    </fieldset>
    <fieldset class="panel" <?=$can?'':'disabled'?>>
        <legend>Start dates clients can pick <?php if(!bw_limit($org,'booking')):?><em>Crew and Company plans</em><?php endif?></legend>
        <div class="day-toggles">
            <?php foreach(BW_DAYS as $d):?><label class="day-toggle"><input type="checkbox" name="work_days[]" value="<?=esc_attr($d)?>" <?=in_array($d,$days,true)?'checked':''?>><span><?=esc_html($d)?></span></label><?php endforeach?>
        </div>
        <div class="field-row">
            <label class="field"><span>New jobs you can start per day</span><input type="number" name="jobs_per_day" min="1" max="20" value="<?=esc_attr($o('jobs_per_day',1))?>"></label>
            <label class="field"><span>Earliest start, days after signing</span><input type="number" name="lead_days" min="1" max="30" value="<?=esc_attr($o('lead_days',5))?>"></label>
        </div>
    </fieldset>
    <?php if($can):?><div class="save-bar"><button class="btn primary" type="submit">Save settings</button><span class="fine" data-dirty-note hidden>You have unsaved changes</span></div>
    <?php else:?><p class="usage-line"><?=bwt_icon('lock',17)?>Only owners and admins can change settings.</p><?php endif?>
</form>
