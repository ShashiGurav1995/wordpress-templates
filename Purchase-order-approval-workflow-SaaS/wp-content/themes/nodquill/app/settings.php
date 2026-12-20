<?php defined('ABSPATH') || exit;
$brand=nq_limit($org,'brand');
$approvers=array_filter(nq_members($org),fn($m)=>$m->ID!==$uid && nq_can('po.approve',$m->ID));
?>
<header class="app-head"><div><h1 class="h-app">Settings</h1></div></header>
<div class="split">
    <section class="card">
        <h2 class="h-card">Workspace</h2>
        <?php if(nq_can('settings.edit')):?>
        <form method="post" class="form">
            <?php nqt_nonce('settings_save')?><?php nqt_error('settings_save')?>
            <label>Business name<input name="org_name" required value="<?=esc_attr(nq_old('org_name',nq_name($org)))?>"></label>
            <label>Business and default ship-to address<textarea name="address" rows="3"><?=esc_textarea(nq_old_text('address',(string)nq_meta($org,'address')))?></textarea></label>
            <fieldset class="<?=$brand?'':'locked'?>">
                <legend>Business plan<?=$brand?'':': upgrade to change these'?></legend>
                <div class="grid2">
                    <label>PO number prefix<input name="prefix" maxlength="6" value="<?=esc_attr(nq_old('prefix',nq_oset($org,'prefix','PO')))?>" <?=$brand?'':'disabled'?>></label>
                    <label>Approval deadline, hours<input type="number" name="sla" min="1" max="168" value="<?=esc_attr(nq_old('sla',(string)nq_oset($org,'sla',NQ_SLA_HOURS)))?>" <?=$brand?'':'disabled'?>></label>
                </div>
                <p class="label">Color on vendor links</p>
                <div class="swatches"><?php foreach(NQ_COLORS as $c):?><label class="swatch" style="--c:<?=$c?>"><input type="radio" name="color" value="<?=$c?>" <?=checked(nq_oset($org,'color',NQ_COLORS[0]),$c,false)?> <?=$brand?'':'disabled'?>><span class="sr"><?=$c?></span></label><?php endforeach?></div>
                <label>Terms printed on every order<textarea name="terms_text" rows="3" <?=$brand?'':'disabled'?>><?=esc_textarea(nq_old_text('terms_text',(string)nq_meta($org,'terms_text')))?></textarea></label>
            </fieldset>
            <button class="btn primary" type="submit">Save settings</button>
        </form>
        <?php else:?>
        <p><b><?=esc_html(nq_name($org))?></b></p><p class="sub">Only owners and finance admins change workspace settings.</p>
        <?php endif?>
    </section>
    <section class="card" id="profile">
        <h2 class="h-card">Your profile</h2>
        <form method="post" class="form">
            <?php nqt_nonce('profile_save')?><?php nqt_error('profile_save')?>
            <label>Your name<input name="display_name" required value="<?=esc_attr(nq_old('display_name',$user->display_name))?>"></label>
            <label class="check"><input type="checkbox" name="mute" value="1" <?=checked((bool)get_user_meta($uid,'nq_mute',true),true,false)?>> Don't email me. I'll check alerts in the app.</label>
            <?php if(nq_can('po.approve')):?>
            <fieldset class="<?=nq_limit($org,'delegate')?'':'locked'?>">
                <legend>Out of office<?=nq_limit($org,'delegate')?'':': on the Business plan'?></legend>
                <div class="grid2">
                    <label><span>Away until <small>Leave empty when you're in</small></span><input type="date" name="away_until" min="<?=esc_attr(nq_today())?>" value="<?=esc_attr(nq_old('away_until',(string)get_user_meta($uid,'nq_away_until',true)))?>" <?=nq_limit($org,'delegate')?'':'disabled'?>></label>
                    <label>Send my approvals to<select name="delegate" <?=nq_limit($org,'delegate')?'':'disabled'?>><option value="0">Choose a teammate</option><?php foreach($approvers as $m):?><option value="<?=$m->ID?>" <?=selected((int)nq_old('delegate',(string)get_user_meta($uid,'nq_delegate',true)),$m->ID,false)?>><?=esc_html($m->display_name)?></option><?php endforeach?></select></label>
                </div>
            </fieldset>
            <?php endif?>
            <button class="btn primary" type="submit">Save profile</button>
        </form>
    </section>
</div>
