<?php defined('ABSPATH') || exit;
$err=(bool)cw_error('profile_save');
$mine=cw_feedback_count($org,['assignee'=>(string)$uid]);
$closed=cw_feedback_count($org,['assignee'=>(string)$uid,'status'=>'closed']);
?>
<div class="profile-grid">
<form method="post" class="card profile-form" data-reveal>
    <?php cwt_nonce('profile_save')?>
    <div class="profile-head"><?=cwt_avatar($me->display_name,$uid,64)?><div><h2><?=esc_html($me->display_name)?></h2><p class="muted"><?=esc_html(CW_ROLES[cw_role()][0])?> at <?=esc_html(cw_name($org))?></p></div></div>
    <?php cwt_error('profile_save')?>
    <div class="field-row">
        <label class="field"><span>Name</span><input type="text" name="your_name" required maxlength="80" autocomplete="name" value="<?=esc_attr($err?cw_old('your_name'):$me->display_name)?>"></label>
        <label class="field"><span>Email</span><input type="email" name="email" required autocomplete="email" value="<?=esc_attr($err?cw_old('email'):$me->user_email)?>"></label>
    </div>
    <label class="check"><input type="checkbox" name="mute" value="1" <?=checked($err?cw_old('mute'):(string)get_user_meta($uid,'cw_mute',true),'1',false)?>><span>Don't email me alerts or assignments <em class="muted">(they still show on the bell)</em></span></label>
    <fieldset class="pass-change">
        <legend>Change password <em class="muted">optional</em></legend>
        <div class="field-row">
            <label class="field"><span>Current password</span><input type="password" name="current_pass" autocomplete="current-password"></label>
            <label class="field"><span>New password</span><span class="pass-wrap"><input type="password" name="new_pass" minlength="10" autocomplete="new-password" data-meter><button type="button" class="icon-btn" data-show-pass title="Show password"><?=cwt_icon('eye',17)?><span class="sr">Show password</span></button></span><span class="meter" aria-hidden="true"><i></i></span><small data-meter-text>At least 10 characters.</small></label>
        </div>
    </fieldset>
    <div class="form-foot"><button class="btn primary" type="submit">Save profile</button></div>
</form>
<aside>
    <section class="card mini-stats-card" data-reveal style="--d:.06s">
        <h2>Your work</h2>
        <dl class="mini-stats">
            <div><dt>Assigned to you</dt><dd data-count="<?=$mine?>"><?=$mine?></dd></div>
            <div><dt>Closed</dt><dd data-count="<?=$closed?>"><?=$closed?></dd></div>
        </dl>
        <?php if($mine-$closed>0):?><a href="<?=esc_url(cw_app_url('feedback',0,['assignee'=>'me','status'=>'open']))?>"><?=($mine-$closed)?> still open<?=cwt_icon('arrow-right',15)?></a><?php endif?>
    </section>
</aside>
</div>
