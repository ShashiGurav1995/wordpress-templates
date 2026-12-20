<?php defined('ABSPATH') || exit;
$edit=tl_can('settings.edit');
$brand=tl_limit($org,'branding');
$dis=$edit?'':'disabled';
?>
<?php if(!$edit):?><p class="banner"><?=tlt_icon('lock',19)?><span>Only owners and admins can change settings.</span></p><?php endif?>
<form method="post" class="settings" data-dirty>
    <?php tlt_nonce('settings_save'); tlt_error('settings_save')?>
    <section class="panel">
        <h2>Company</h2>
        <div class="field-row">
            <label class="field"><span>Company name</span><input name="company" required <?=$dis?> value="<?=esc_attr(tl_old('company',tl_name($org)))?>"></label>
            <label class="field"><span>Website</span><input type="url" name="site_url" <?=$dis?> value="<?=esc_attr(tl_old('site_url',tl_meta($org,'website')))?>" placeholder="https://"></label>
        </div>
        <label class="field"><span>What you sell</span><select name="model" <?=$dis?>><?php foreach(TL_MODELS as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=selected(tl_old('model',tl_meta($org,'model')),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
        <label class="field"><span>Billing address <em>Shown on invoices</em></span><textarea name="address" rows="3" <?=$dis?>><?=esc_textarea(tl_old('address',tl_meta($org,'address')))?></textarea></label>
    </section>
    <section class="panel">
        <h2>Invoices</h2>
        <div class="field-row three">
            <label class="field"><span>Number prefix</span><input name="prefix" maxlength="8" <?=$dis?> value="<?=esc_attr(tl_old('prefix',tl_oset($org,'prefix','INV-')))?>"></label>
            <label class="field"><span>Tax rate</span><span class="affix"><input type="number" name="tax" min="0" max="30" step="0.01" <?=$dis?> value="<?=esc_attr(tl_old('tax',tl_oset($org,'tax',0)))?>"><i>%</i></span></label>
            <label class="field"><span>Pay-by-link terms</span><span class="affix"><input type="number" name="net_days" min="1" max="60" <?=$dis?> value="<?=esc_attr(tl_old('net_days',tl_oset($org,'net_days',7)))?>"><i>days</i></span></label>
        </div>
        <p class="hint">Customers without a card on file get this long to pay through the link before the invoice counts as a failed payment.</p>
    </section>
    <section class="panel<?=$brand?'':' locked-panel'?>">
        <h2>Invoice branding <?=$brand?'':'<span class="plan-chip p-scale">Scale</span>'?></h2>
        <?php if($brand):?>
        <div class="field-row">
            <label class="field"><span>Brand color</span><span class="color-pick"><input type="color" name="color" <?=$dis?> value="<?=esc_attr(tl_old('color',tl_oset($org,'color','#0E766B')))?>"></span></label>
            <label class="field"><span>Invoice footer</span><textarea name="footer" rows="2" <?=$dis?>><?=esc_textarea(tl_old('footer',tl_meta($org,'footer')))?></textarea></label>
        </div>
        <?php else:?><p>Put your brand color and a footer, like payment terms or a support address, on every hosted invoice page. <a href="<?=esc_url(tl_app_url('billing'))?>">Available on Scale</a>.</p><?php endif?>
    </section>
    <?php if($edit):?><div class="save-bar"><span data-dirty-note hidden>You have unsaved changes.</span><button class="btn primary" type="submit">Save settings</button></div><?php endif?>
</form>
