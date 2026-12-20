<?php defined('ABSPATH') || exit;
$plan=ds_plan($org);
$p=DS_PLANS[$plan];
$status=ds_meta($org,'status');
$cycle=ds_meta($org,'cycle')==='year'?'year':'month';
$people=count(ds_members($org));
$owner=ds_can('billing.manage');
$trial=$status==='trialing';
$days_left=$trial?max(0,(int)ds_now()->setTime(0,0)->diff(ds_date(ds_meta($org,'trial_ends'))??ds_now())->format('%r%a')):0;
$invoices=(array)ds_meta($org,'invoices');
$next=$plan!=='sprout'?ds_charge($plan,$cycle,$people):0;
?>
<?php if(!$owner):?><p class="note" data-reveal><?=dst_icon('info',16)?>Only an owner can change the plan. You can see what the workspace is on.</p><?php endif?>
<?php foreach(['plan_change','plan_cancel','plan_resume'] as $a)dst_error($a)?>

<section class="bill-hero card" data-reveal>
    <div class="bh-main">
        <p class="muted">Current plan</p>
        <h2><span class="plan-chip p-<?=esc_attr($plan)?>"><?=esc_html($p['name'])?></span><?=$trial?' trial':''?></h2>
        <p><?=esc_html(ds_status_label($org))?><?=$plan!=='sprout' && !$trial?' · billed '.($cycle==='year'?'yearly':'monthly'):''?></p>
        <?php if($trial):?>
            <div class="trial-meter" style="--p:<?=round((DS_TRIAL_DAYS-$days_left)/DS_TRIAL_DAYS*100)?>%"><i></i></div>
            <p class="small muted"><?=(int)$days_left?> <?=$days_left===1?'day':'days'?> left. When the trial ends you move to Sprout unless you pick a plan. Your data stays in the workspace.</p>
        <?php endif?>
        <?php if(ds_meta($org,'cancel_at')):?>
            <p class="warn"><?=dst_icon('calendar-x',16)?>Set to cancel on <?=esc_html(ds_date_label(ds_meta($org,'cancel_at'),'M j, Y'))?>. You'll drop to Sprout then.</p>
            <?php if($owner):?><form method="post"><?php dst_nonce('plan_resume')?><button class="btn sm primary" type="submit">Keep my plan</button></form><?php endif?>
        <?php endif?>
    </div>
    <dl class="bh-stats">
        <div><dt>People</dt><dd><b data-count="<?=(int)$people?>"><?=(int)$people?></b> of <?=(int)$p['people']?></dd></div>
        <div><dt>Price per person</dt><dd><b><?=$p['seat']?'$'.esc_html(dst_price(ds_seat_price($plan,$cycle))):'Free'?></b><?=$p['seat']?' a month':''?></dd></div>
        <div><dt><?=$trial?'Team estimate per month':($cycle==='year'?'Next yearly bill':'Next monthly bill')?></dt><dd><b><?=$next?esc_html(ds_money($next)):'$0'?></b><?=$next?' for '.(int)$people.' '.($people===1?'person':'people'):''?></dd></div>
    </dl>
</section>

<section class="bill-plans" data-reveal>
    <div class="sec-head">
        <h2>Plans</h2>
        <?php dst_cycle_toggle()?>
    </div>
    <?php dst_plan_cards($trial?'':$plan,true)?>
    <?php if($owner && $plan!=='sprout' && !$trial):?>
        <p class="small muted center">
            <?php if($cycle==='month'):?>Pay yearly and save 20%:
                <form method="post" class="inline"><?php dst_nonce('plan_change')?><input type="hidden" name="plan" value="<?=esc_attr($plan)?>"><input type="hidden" name="cycle" value="year"><button class="link-btn" type="submit">switch <?=esc_html($p['name'])?> to yearly</button></form>
            <?php else:?>Billed yearly.
                <form method="post" class="inline"><?php dst_nonce('plan_change')?><input type="hidden" name="plan" value="<?=esc_attr($plan)?>"><input type="hidden" name="cycle" value="month"><button class="link-btn" type="submit">Switch to monthly</button></form>
            <?php endif?>
        </p>
    <?php endif?>
</section>

<div class="bill-grid">
    <section class="card invoices" data-reveal>
        <div class="card-head"><h2>Invoices</h2><span class="muted"><?=count($invoices)?></span></div>
        <?php if($invoices):?>
        <table class="list">
            <thead><tr><th>Date</th><th>Number</th><th>Plan</th><th class="num">People</th><th class="num">Amount</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach($invoices as $inv): if(!is_array($inv))continue;?>
                <tr><td><?=esc_html(ds_date_label($inv['date'],'M j, Y'))?></td><td><code><?=esc_html($inv['number'])?></code></td><td><?=esc_html((DS_PLANS[$inv['plan']]['name']??$inv['plan']).', '.($inv['cycle']==='year'?'yearly':'monthly'))?></td><td class="num"><?=(int)$inv['people']?></td><td class="num"><b><?=esc_html(ds_money($inv['amount']))?></b></td><td><span class="tag ok"><?=esc_html($inv['status'])?></span></td></tr>
            <?php endforeach?>
            </tbody>
        </table>
        <?php else:?><p class="empty">No invoices yet. They appear here when you start a paid plan.</p><?php endif?>
    </section>
    <aside class="bill-side">
        <section class="card" data-reveal style="--d:.06s">
            <h2 class="card-h">How billing works</h2>
            <ul class="ticks small">
                <li><?=dst_icon('users',16)?>You pay for active people, counted when each bill is made. Pending invites don't cost anything.</li>
                <li><?=dst_icon('arrow-left-right',16)?>Change plan any time. Moving down keeps every request and timesheet.</li>
                <li><?=dst_icon('shield-check',16)?>This site runs in test mode until a payment provider is connected, so invoices say "test mode".</li>
            </ul>
        </section>
        <?php if($owner && $plan!=='sprout' && !ds_meta($org,'cancel_at')):?>
        <section class="card" data-reveal style="--d:.1s">
            <h2 class="card-h">Cancel</h2>
            <p class="small muted">Your plan stays on until <?=esc_html(ds_date_label($trial?ds_meta($org,'trial_ends'):ds_meta($org,'period_end'),'M j, Y'))?>, then you move to Sprout.<?=$people>5?' Sprout holds five people, so you\'ll need to remove some first.':''?></p>
            <form method="post" data-confirm="Cancel <?=esc_attr($p['name'])?> at the end of this period?"><?php dst_nonce('plan_cancel')?><button class="btn sm ghost danger" type="submit">Cancel <?=$trial?'trial':'plan'?></button></form>
        </section>
        <?php endif?>
    </aside>
</div>
