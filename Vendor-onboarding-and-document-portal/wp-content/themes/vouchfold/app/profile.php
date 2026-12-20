<?php defined('ABSPATH') || exit;
$mute=(bool)get_user_meta($uid,'vf_mute',true);
$mine=vf_posts('vendor',$org,['author'=>$uid,'meta_query'=>[['key'=>'_vf_state','value'=>'archived','compare'=>'!=']]]);
?>
<div class="set-grid">
<section class="card profile-card" data-reveal>
    <div class="pc-head"><?=vft_avatar($me->display_name,$uid,64)?><div><h2><?=esc_html($me->display_name)?></h2><p class="muted"><?=esc_html($me->user_email)?></p><p><span class="role-chip r-<?=esc_attr(vf_role())?>"><?=esc_html(VF_ROLES[vf_role()][0])?></span></p></div></div>
    <form method="post" class="stack-form">
        <?php vft_nonce('profile_save'); vft_error('profile_save')?>
        <label>Your name<input name="display" maxlength="60" required value="<?=esc_attr(vf_old('display',$me->display_name))?>" autocomplete="name"></label>
        <label class="check"><input type="checkbox" name="emails" value="1" <?=checked(!$mute)?>> Email me when a vendor I work with sends documents or books a call</label>
        <p class="small muted">In-app alerts keep coming either way.</p>
        <div class="row-btns"><button class="btn primary" type="submit">Save profile</button> <a class="btn ghost" href="<?=esc_url(wp_lostpassword_url())?>">Change password</a></div>
    </form>
</section>
<aside>
    <section class="card" data-reveal style="--d:.06s">
        <h2 class="card-h">What you can do</h2>
        <p class="muted small"><?=esc_html(VF_ROLES[vf_role()][1])?></p>
        <ul class="ticks small">
            <?php foreach(VF_PERMISSIONS as $perm=>$label): if(!vf_can($perm))continue;?><li><?=vft_icon('check',15)?><?=esc_html($label)?></li><?php endforeach?>
        </ul>
    </section>
    <section class="card" data-reveal style="--d:.1s">
        <h2 class="card-h">Vendors you invited</h2>
        <?php if($mine):?>
        <ul class="mini-list">
            <?php foreach(array_slice($mine,0,8) as $v):?><li><a href="<?=esc_url(vf_app_url('vendor',$v->ID))?>"><?=esc_html(vf_name($v->ID))?></a><?=vft_state(vf_meta($v,'state'))?></li><?php endforeach?>
        </ul>
        <?php else:?><p class="empty">None yet.</p><?php endif?>
    </section>
</aside>
</div>
