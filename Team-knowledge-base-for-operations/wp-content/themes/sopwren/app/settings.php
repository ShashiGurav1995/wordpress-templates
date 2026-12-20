<?php defined('ABSPATH') || exit;
$brand=sw_limit($org,'brand');
if(sw_can('settings.edit'))sw_set($org,'settings_seen',1);
?>
<header class="app-head"><div><h1 class="h-app">Settings</h1></div></header>
<div class="split">
    <section class="card">
        <h2 class="h-card">Workspace</h2>
        <?php if(sw_can('settings.edit')):?>
        <form method="post" class="form">
            <?php swt_nonce('settings_save')?><?php swt_error('settings_save')?>
            <label>Business name<input name="org_name" required value="<?=esc_attr(sw_old('org_name',sw_name($org)))?>"></label>
            <label class="switch"><input type="checkbox" name="review_required" value="1" <?=checked((bool)sw_oset($org,'review_required',1),true,false)?>><span class="sw-ui" aria-hidden="true"></span><span><b>Review every change before it's published</b><small>Turn off to let owners and knowledge managers publish directly. Editors and members always need a review.</small></span></label>
            <label><span>Default review interval <small>For new documents</small></span><select name="interval"><?php foreach(SW_INTERVALS as $d=>$l):?><option value="<?=$d?>" <?=selected((int)sw_old('interval',(string)sw_oset($org,'interval',180)),$d,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            <fieldset class="<?=$brand?'':'locked'?>">
                <legend>Business plan<?=$brand?'':': upgrade to change this'?></legend>
                <p class="label">Brand color on shared pages</p>
                <div class="swatches"><?php foreach(SW_COLORS as $c):?><label class="swatch" style="--c:<?=$c?>"><input type="radio" name="color" value="<?=$c?>" <?=checked(sw_oset($org,'color',SW_COLORS[0]),$c,false)?> <?=$brand?'':'disabled'?>><span class="sr"><?=$c?></span></label><?php endforeach?></div>
            </fieldset>
            <button class="btn primary" type="submit">Save settings</button>
        </form>
        <?php else:?>
        <p><b><?=esc_html(sw_name($org))?></b></p><p class="sub">Only owners and knowledge managers change workspace settings.</p>
        <?php endif?>
    </section>
    <section class="card" id="profile">
        <h2 class="h-card">Your profile</h2>
        <form method="post" class="form">
            <?php swt_nonce('profile_save')?><?php swt_error('profile_save')?>
            <label>Your name<input name="display_name" required value="<?=esc_attr(sw_old('display_name',$user->display_name))?>"></label>
            <label class="check"><input type="checkbox" name="mute" value="1" <?=checked((bool)get_user_meta($uid,'sw_mute',true),true,false)?>><span>Don't email me. I'll check alerts in the app.</span></label>
            <p class="sub">Your role: <?=esc_html(SW_ROLES[sw_role()][0])?>. <?=esc_html(SW_ROLES[sw_role()][1])?></p>
            <button class="btn primary" type="submit">Save profile</button>
        </form>
    </section>
</div>
