<?php defined('ABSPATH') || exit;
$can=lw_can('settings.edit');
$brand=lw_limit($org,'brand');
?>
<div class="page-head"><div><h1 class="h-app">Settings</h1><p class="sub">Your profile<?=$can?' and the workspace':''?>.</p></div></div>
<div class="settings-grid">
    <section class="panel" id="profile">
        <h2 class="h-panel"><?=lwt_icon('user-cog',18)?>Your profile</h2>
        <?php lwt_error('profile_save')?>
        <form method="post" class="stack">
            <?php lwt_nonce('profile_save')?>
            <label>Your name<input name="display_name" required value="<?=esc_attr(lw_old('display_name',$user->display_name))?>"></label>
            <label>Email<input value="<?=esc_attr($user->user_email)?>" disabled></label>
            <label class="tog"><input type="checkbox" name="mute" value="1" <?=checked((bool)get_user_meta($uid,'lw_mute',true),true,false)?>><span></span>Stop reminder emails to me. Alerts still appear in the app.</label>
            <button class="btn primary" type="submit">Save profile</button>
        </form>
    </section>
    <?php if($can):?>
    <section class="panel">
        <h2 class="h-panel"><?=lwt_icon('settings',18)?>Workspace</h2>
        <?php lwt_error('settings_save')?>
        <form method="post" class="stack">
            <?php lwt_nonce('settings_save')?>
            <label>Workspace name<input name="org_name" required value="<?=esc_attr(lw_old('org_name',lw_name($org)))?>"></label>
            <label>Categories <small>One per line, up to 20. Documents are grouped and filtered by these.</small><textarea name="categories" rows="7"><?=esc_textarea(lw_old_text('categories',implode("\n",lw_categories($org))))?></textarea></label>
            <label class="tog<?=lw_limit($org,'digest')?'':' locked'?>"><input type="checkbox" name="digest" value="1" <?=checked((int)lw_oset($org,'digest',1),1,false)?>><span></span>Monday digest email to each teammate<?=lw_limit($org,'digest')?'':' (Business plan)'?></label>
            <fieldset class="<?=$brand?'':'locked'?>"><legend>Holder upload page<?=$brand?'':' · Business plan'?></legend>
                <div class="swatches"><?php foreach(LW_COLORS as $c):?><label class="swatch" style="--c:<?=$c?>"><input type="radio" name="color" value="<?=$c?>" <?=checked(lw_oset($org,'color',LW_COLORS[0]),$c,false)?> <?=$brand?'':'disabled'?>><span class="sr"><?=$c?></span></label><?php endforeach?></div>
                <label>Note shown to holders <small>Optional, up to 300 characters</small><textarea name="note" rows="2" maxlength="300" <?=$brand?'':'disabled'?>><?=esc_textarea(lw_old_text('note',(string)lw_meta($org,'note')))?></textarea></label>
            </fieldset>
            <button class="btn primary" type="submit">Save workspace</button>
        </form>
    </section>
    <?php endif?>
</div>
