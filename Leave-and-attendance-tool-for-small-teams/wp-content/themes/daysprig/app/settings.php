<?php defined('ABSPATH') || exit;
if(!ds_can('settings.edit')){ echo '<p class="empty-state">Only owners and admins can change workspace settings.</p>'; return; }
$kiosk=home_url('/kiosk/'.ds_meta($org,'kiosk').'/');
$ind=ds_meta($org,'industry');
?>
<div class="set-grid">
<section class="card" data-reveal>
    <h2 class="card-h">Workspace</h2>
    <form method="post" class="stack-form">
        <?php dst_nonce('settings_save'); dst_error('settings_save')?>
        <div class="two">
            <label>Business name<input name="company" maxlength="80" required value="<?=esc_attr(ds_old('company',ds_name($org)))?>"></label>
            <label>City <span class="opt">Optional</span><input name="city" maxlength="60" value="<?=esc_attr(ds_old('city',ds_meta($org,'city')))?>" placeholder="e.g. Portland, OR"></label>
        </div>
        <fieldset class="ind-pick"><legend>What kind of business</legend>
            <?php foreach(DS_INDUSTRIES as $k=>[$l,$i]):?><label><input type="radio" name="industry" value="<?=esc_attr($k)?>" <?=checked(ds_old('industry',$ind),$k,false)?>><span><?=dst_icon($i,18)?><?=esc_html($l)?></span></label><?php endforeach?>
        </fieldset>
        <label>Teams <span class="opt">One per line. Managers approve for their own team.</span><textarea name="teams" rows="5"><?=esc_textarea(ds_old('teams',implode("\n",ds_teams($org))))?></textarea></label>
        <p class="small muted">If you remove a team, the people on it move to the first team on the list.</p>
        <div class="row-btns"><button class="btn primary" type="submit">Save settings</button></div>
    </form>
</section>

<section class="card kiosk-card" data-reveal style="--d:.08s">
    <h2 class="card-h"><?=dst_icon('tablet-smartphone',19)?>Shared kiosk</h2>
    <?php if(ds_limit($org,'kiosk')):?>
        <p class="muted">Open this link on a tablet by the door. People clock in and out with their four-digit PIN, which each person sets on their profile.</p>
        <div class="copy-row"><input readonly value="<?=esc_attr($kiosk)?>" aria-label="Kiosk link" data-select><button class="btn ghost" type="button" data-copy="<?=esc_attr($kiosk)?>"><?=dst_icon('copy',16)?>Copy</button></div>
        <div class="row-btns">
            <a class="btn sm ghost" href="<?=esc_url($kiosk)?>" target="_blank" rel="noopener"><?=dst_icon('external-link',15)?>Open kiosk</a>
            <form method="post" data-confirm="Make a new kiosk link? Any tablet using the old one will stop working."><?php dst_nonce('kiosk_reset'); dst_error('kiosk_reset')?><button class="btn sm ghost danger" type="submit"><?=dst_icon('refresh-cw',15)?>New link</button></form>
        </div>
        <?php $nopin=array_filter(ds_members($org),fn($m)=>!get_user_meta($m->ID,'ds_pin',true));
        if($nopin):?><p class="small warn"><?=dst_icon('key-round',14)?><?=count($nopin)?> <?=count($nopin)===1?'person hasn\'t':'people haven\'t'?> set a PIN yet: <?=esc_html(implode(', ',array_map(fn($m)=>$m->display_name,array_slice($nopin,0,4))).(count($nopin)>4?'…':''))?></p><?php endif?>
    <?php else:?>
        <div class="kiosk-teaser" aria-hidden="true">
            <div class="pinpad mini"><span>1</span><span>2</span><span>3</span><span>4</span><span>5</span><span>6</span><span>7</span><span>8</span><span>9</span></div>
        </div>
        <p class="muted">A shared tablet where your crew clocks in with a PIN is part of Grove. Good for kitchens, salons and workshops where phones stay in lockers.</p>
        <?php if(ds_can('billing.manage')):?><a class="btn sun" href="<?=esc_url(ds_app_url('billing'))?>">See Grove</a><?php endif?>
    <?php endif?>
</section>
</div>
