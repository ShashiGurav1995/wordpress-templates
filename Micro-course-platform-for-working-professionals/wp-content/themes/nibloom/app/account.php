<?php defined('ABSPATH') || exit;
$pass=nb_pass($uid);
$status=(string)get_user_meta($uid,'nb_status',true);
$end=(string)get_user_meta($uid,'nb_period_end',true);
$cancel=(string)get_user_meta($uid,'nb_cancel_at',true);
$cycle=(string)get_user_meta($uid,'nb_cycle',true)?:'year';
$trial_used=(bool)get_user_meta($uid,'nb_trial_used',true);
$orders=nb_orders($uid);
$want_plus=nb_query('plan')==='plus';
?>
<div class="page-head"><div><h1 class="h-app">Account and plan</h1><p class="muted"><?=esc_html($user->user_email)?> · member since <?=esc_html(nb_date_label(substr($user->user_registered,0,10),'F Y'))?></p></div></div>
<div class="cols wide-first">
<div>
    <section class="panel<?=$want_plus?' glow':''?>" id="plan">
        <h2 class="h-sub small"><?=nbt_icon('sparkles',18)?>Your plan</h2>
        <?php nbt_error('plus_start');nbt_error('plus_cancel');nbt_error('plus_resume');nbt_error('team_leave')?>
        <?php if($pass==='team'):$t=nb_team_of($uid);?>
            <div class="plan-now"><b><?=esc_html(nb_plan_label($uid))?></b><p class="muted">Your company pays for your seat. Every course, certificate and office hour is included.</p></div>
            <p class="actions"><a class="btn ink sm" href="<?=esc_url(nb_app_url('team'))?>"><?=nbt_icon('building-2',16)?>Team page</a></p>
            <?php if((int)nb_meta($t,'owner')!==$uid):?>
            <details class="cancel"><summary>Leave <?=esc_html(nb_name($t))?></summary>
                <form method="post" class="form"><?php nbt_nonce('team_leave')?><p class="small muted">You keep your progress and certificates. Paid courses on your seat close until you buy them or start Plus.</p><button class="btn danger sm" type="submit">Leave the team</button></form>
            </details>
            <?php endif?>
        <?php elseif($pass==='plus'):?>
            <div class="plan-now"><b><?=esc_html(nb_plan_label($uid))?></b>
                <p class="muted"><?php if($status==='trialing'):?>Your trial turns into Plus <?=$cycle==='year'?'yearly':'monthly'?> at <?=esc_html(nb_money(nb_plus_charge($cycle)))?> on <?=esc_html(nb_date_label($end))?>, unless you cancel.<?php elseif($cancel):?>Plus stays on until <?=esc_html(nb_date_label($end))?>, then your account goes back to Free.<?php else:?><?=esc_html(nb_money(nb_plus_charge($cycle)))?> <?=$cycle==='year'?'a year':'a month'?>, next on <?=esc_html(nb_date_label($end))?>. Test mode: no card is charged.<?php endif?></p></div>
            <?php if($cancel):?>
                <form method="post"><?php nbt_nonce('plus_resume')?><button class="btn ink sm" type="submit">Keep Plus</button></form>
            <?php else:?>
                <details class="cancel"><summary><?=$status==='trialing'?'Cancel the trial':'Cancel Plus'?></summary>
                    <form method="post" class="form"><?php nbt_nonce('plus_cancel')?><p class="small muted"><?=$status==='trialing'?'Plus ends straight away and you won\'t be charged.':'You keep Plus until '.esc_html(nb_date_label($end)).'. Your progress and certificates stay.'?></p><button class="btn danger sm" type="submit"><?=$status==='trialing'?'End trial now':'Cancel at period end'?></button></form>
                </details>
            <?php endif?>
        <?php else:?>
            <div class="plan-now"><b>Free</b><p class="muted">Free courses, previews, and any course you buy.</p></div>
            <form method="post" class="plus-pick" data-plus-pick>
                <?php nbt_nonce('plus_start')?>
                <fieldset class="cycle-pick"><legend class="sr">Billing</legend>
                    <label><input type="radio" name="cycle" value="year" checked><span><b>Yearly</b><em>$<?=NB_PLUS['year']?> a month</em><small>$<?=NB_PLUS['year']*12?> a year · save 33%</small></span></label>
                    <label><input type="radio" name="cycle" value="month"><span><b>Monthly</b><em>$<?=NB_PLUS['month']?> a month</em><small>cancel any time</small></span></label>
                </fieldset>
                <ul class="ticks small"><li><?=nbt_icon('check',16)?>Every course, <?=count(nb_public_courses())?> and growing</li><li><?=nbt_icon('check',16)?><?=NB_HOUR_LIMIT?> office-hour calls a month</li><li><?=nbt_icon('check',16)?>Certificates on everything you finish</li></ul>
                <?php if(!$trial_used):?>
                <input type="hidden" name="trial" value="1">
                <button class="btn bloom" type="submit"><?=nbt_icon('sparkles',18)?>Start <?=NB_PLUS['trial']?>-day free trial</button>
                <p class="small muted">Test mode: no card is taken. We remind you before the trial ends.</p>
                <?php else:?>
                <button class="btn bloom" type="submit">Start Plus</button>
                <p class="small muted">You've used your free trial. Test mode: no card is charged.</p>
                <?php endif?>
            </form>
        <?php endif?>
    </section>

    <section class="panel" id="profile">
        <h2 class="h-sub small"><?=nbt_icon('user',18)?>Profile</h2>
        <form method="post" class="form">
            <?php nbt_nonce('profile_save');nbt_error('profile_save')?>
            <div class="grid-2">
                <label class="field"><span>Name</span><input name="your_name" required value="<?=esc_attr(nb_old('your_name',$user->display_name))?>" autocomplete="name"></label>
                <label class="field"><span>Headline</span><input name="headline" maxlength="90" placeholder="Operations lead at a logistics firm" value="<?=esc_attr(nb_old('headline',(string)get_user_meta($uid,'nb_headline',true)))?>"></label>
            </div>
            <?php if($teacher):?><label class="field"><span>Bio <em>shown on your courses</em></span><textarea name="bio" rows="4" maxlength="800"><?=esc_textarea(nb_old_text('bio',(string)get_user_meta($uid,'nb_bio',true)))?></textarea></label><?php endif?>
            <label class="field"><span>Weekly goal</span><select name="goal"><?php foreach(NB_GOALS as $m=>$label):?><option value="<?=$m?>" <?=selected(nb_goal($uid),$m,false)?>><?=esc_html($label)?></option><?php endforeach?></select></label>
            <label class="check"><input type="checkbox" name="mute" value="1" <?=checked((bool)get_user_meta($uid,'nb_mute',true),true,false)?>><span>Don't email me. Notifications stay in the app.</span></label>
            <button class="btn ink" type="submit">Save profile</button>
        </form>
    </section>

    <section class="panel">
        <h2 class="h-sub small"><?=nbt_icon('receipt',18)?>Orders</h2>
        <?php nbt_error('refund')?>
        <?php if(!$orders):?><p class="muted">No orders yet.</p><?php else:?>
        <div class="table-wrap"><table class="table">
            <thead><tr><th>Order</th><th>What</th><th>Date</th><th class="num">Amount</th><th><span class="sr">Actions</span></th></tr></thead>
            <tbody><?php foreach($orders as $o):?>
            <tr><td><code><?=esc_html(nb_meta($o,'number'))?></code></td><td><?=esc_html(nb_name($o->ID))?><?php if(nb_meta($o,'refunded')):?> <span class="chip muted">Refunded</span><?php endif?></td><td><?=esc_html(nb_date_label(substr($o->post_date,0,10)))?></td><td class="num"><?=esc_html(nb_money(nb_meta($o,'amount')))?></td>
                <td><?php if(nb_refundable($o)):?><form method="post"><?php nbt_nonce('refund')?><input type="hidden" name="order_id" value="<?=$o->ID?>"><button class="link-btn" type="submit">Refund</button></form><?php endif?></td></tr>
            <?php endforeach?></tbody>
        </table></div>
        <p class="small muted">Course purchases can be refunded for <?=NB_REFUND_DAYS?> days, before you pass <?=NB_REFUND_PROGRESS?>% of the course. All orders on this demo are in test mode.</p>
        <?php endif?>
    </section>
</div>
<div>
    <section class="panel" id="teach">
        <h2 class="h-sub small"><?=nbt_icon('presentation',18)?>Teaching</h2>
        <?php if($teacher):?>
            <p class="muted">Teaching is on. You keep <?=round(NB_SHARE*100)?>% of every sale, plus $<?=number_format(NB_MINUTE_RATE,2)?> per lesson minute Plus and Teams learners finish.</p>
            <a class="btn ink sm" href="<?=esc_url(nb_app_url('teach'))?>">Your courses</a>
        <?php else:?>
            <p class="muted">Share what you do at work in short lessons. Your course goes live after a quick review.</p>
            <form method="post" class="form"><?php nbt_nonce('become_instructor');nbt_error('become_instructor')?>
                <label class="field"><span>One-line headline</span><input name="headline" required minlength="4" maxlength="90" placeholder="Data analyst, 9 years in retail" value="<?=esc_attr(nb_old('headline',(string)get_user_meta($uid,'nb_headline',true)))?>"></label>
                <button class="btn ink sm" type="submit">Turn on teaching</button>
            </form>
        <?php endif?>
    </section>
    <?php if(!$team):?>
    <section class="panel">
        <h2 class="h-sub small"><?=nbt_icon('building-2',18)?>Teams</h2>
        <p class="muted">Seats for your team from $<?=NB_TEAM['year']?> a person a month, with assigned courses and progress reports.</p>
        <a class="btn ghost sm" href="<?=esc_url(nb_app_url('team'))?>">Set up a team</a>
    </section>
    <?php endif?>
    <section class="panel">
        <h2 class="h-sub small"><?=nbt_icon('key-round',18)?>Password</h2>
        <form method="post" class="form"><?php nbt_nonce('password_save');nbt_error('password_save')?>
            <label class="field"><span>Current password</span><input name="old_pass" type="password" required autocomplete="current-password"></label>
            <label class="field"><span>New password</span><input name="new_pass" type="password" required minlength="10" autocomplete="new-password"><small>At least 10 characters.</small></label>
            <button class="btn ghost sm" type="submit">Change password</button>
        </form>
    </section>
</div>
</div>
