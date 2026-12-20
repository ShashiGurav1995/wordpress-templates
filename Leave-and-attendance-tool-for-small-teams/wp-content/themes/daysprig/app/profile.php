<?php defined('ABSPATH') || exit;
$haspin=(bool)get_user_meta($uid,'ds_pin',true);
$y=(int)ds_now()->format('Y');
$approvers=ds_approvers_for($uid);
?>
<div class="set-grid">
<section class="card profile-card" data-reveal>
    <div class="pc-head"><?=dst_avatar($me->display_name,$uid,64)?><div><h2><?=esc_html($me->display_name)?></h2><p class="muted"><?=esc_html($me->user_email)?></p><p><span class="role-chip r-<?=esc_attr(ds_role())?>"><?=esc_html(DS_ROLES[ds_role()][0])?></span> <span class="team-name"><?=esc_html(ds_team_of($uid))?></span></p></div></div>
    <form method="post" class="stack-form">
        <?php dst_nonce('profile_save'); dst_error('profile_save')?>
        <label>Your name<input name="display" maxlength="60" required value="<?=esc_attr(ds_old('display',$me->display_name))?>" autocomplete="name"></label>
        <label>Kiosk PIN <span class="opt"><?=$haspin?'Set. Enter a new one to change it.':'Four digits, for clocking in on a shared tablet'?></span>
            <input name="pin" inputmode="numeric" pattern="\d{4}" maxlength="4" autocomplete="off" placeholder="<?=$haspin?'••••':'e.g. 4826'?>"></label>
        <p class="small muted">PINs are stored scrambled, like passwords. Nobody, not even an owner, can read yours.</p>
        <div class="row-btns"><button class="btn primary" type="submit">Save profile</button></div>
    </form>
</section>
<aside>
    <section class="card" data-reveal style="--d:.06s">
        <h2 class="card-h">What you can do</h2>
        <p class="muted small"><?=esc_html(DS_ROLES[ds_role()][1])?></p>
        <ul class="ticks small">
            <?php foreach(DS_PERMISSIONS as $p=>$label): if(!ds_can($p))continue;?><li><?=dst_icon('check',15)?><?=esc_html($label)?></li><?php endforeach?>
        </ul>
        <?php if($approvers):?><p class="small muted">Your leave is approved by <?=esc_html(implode(', ',array_map(fn($m)=>$m->display_name,array_slice(array_values($approvers),0,3))))?>.</p><?php endif?>
    </section>
    <section class="card" data-reveal style="--d:.1s">
        <h2 class="card-h"><?=(int)$y?> at a glance</h2>
        <ul class="mini-bal">
        <?php foreach(ds_types($org) as $k=>$t): $b=ds_balance($org,$uid,$k,$y);?>
            <li style="--c:<?=esc_attr(ds_color($t['color']))?>"><span><?=dst_type_chip($org,$k)?></span><b><?=$b['limited']?esc_html(ds_days_label($b['left']).' left'):esc_html(ds_days_label($b['taken']).' taken')?></b>
            <?php if($b['limited'] && $b['allowance']>0):?><i class="mb-bar"><i style="--p:<?=round(min(100,max(0,$b['taken']/$b['allowance']*100)))?>%"></i></i><?php endif?></li>
        <?php endforeach?>
        </ul>
    </section>
</aside>
</div>
