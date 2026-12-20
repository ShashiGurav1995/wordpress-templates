<?php defined('ABSPATH') || exit;
$plan=vf_plan($org);
$p=VF_PLANS[$plan];
$status=vf_meta($org,'status');
$cycle=vf_meta($org,'cycle')==='year'?'year':'month';
$owner=vf_can('billing.manage');
$trial=$status==='trialing';
$days_left=$trial?max(0,(int)vf_days_until(vf_meta($org,'trial_ends'))):0;
$invoices=(array)vf_meta($org,'invoices');
$next=$plan!=='starter'?vf_charge($plan,$cycle):0;
$vendors=vf_vendor_count($org);
$seats=vf_seats_used($org);
?>
<?php if(!$owner):?><p class="note" data-reveal><?=vft_icon('info',16)?>Only an owner can change the plan. You can see what the workspace is on.</p><?php endif?>
<?php foreach(['plan_change','plan_cancel','plan_resume'] as $a)vft_error($a)?>

<section class="bill-hero card" data-reveal>
    <div class="bh-main">
        <p class="muted">Current plan</p>
        <h2><span class="plan-chip p-<?=esc_attr($plan)?>"><?=esc_html($p['name'])?></span><?=$trial?' trial':''?></h2>
        <p><?=esc_html(vf_status_label($org))?><?=$plan!=='starter' && !$trial?' · billed '.($cycle==='year'?'yearly':'monthly'):''?></p>
        <?php if($trial):?>
            <div class="trial-meter" style="--p:<?=round((VF_TRIAL_DAYS-$days_left)/VF_TRIAL_DAYS*100)?>%"><i></i></div>
            <p class="small muted"><?=(int)$days_left?> <?=$days_left===1?'day':'days'?> left. When the trial ends you move to Starter unless you pick a plan. Vendors and documents stay.</p>
        <?php endif?>
        <?php if(vf_meta($org,'cancel_at')):?>
            <p class="warn"><?=vft_icon('calendar-x',16)?>Set to cancel on <?=esc_html(vf_date_label(vf_meta($org,'cancel_at'),'M j, Y'))?>. You'll move to Starter then.</p>
            <?php if($owner):?><form method="post"><?php vft_nonce('plan_resume')?><button class="btn sm primary" type="submit">Keep my plan</button></form><?php endif?>
        <?php endif?>
    </div>
    <dl class="bh-stats">
        <div><dt>Vendors</dt><dd><b data-count="<?=(int)$vendors?>"><?=(int)$vendors?></b> of <?=$p['vendors']?(int)$p['vendors']:'unlimited'?></dd></div>
        <div><dt>Teammates</dt><dd><b data-count="<?=(int)$seats?>"><?=(int)$seats?></b> of <?=(int)$p['seats']?></dd></div>
        <div><dt><?=$trial?'After the trial':($cycle==='year'?'Next yearly bill':'Next monthly bill')?></dt><dd><b><?=$next?esc_html(vf_money($next)):'$0'?></b><?=$next?($cycle==='year'?' a year':' a month'):''?></dd></div>
    </dl>
</section>

<section class="bill-plans" data-reveal>
    <div class="sec-head">
        <h2>Plans</h2>
        <?php vft_cycle_toggle()?>
    </div>
    <?php vft_plan_cards($trial?'':$plan,true)?>
    <?php if($owner && $plan!=='starter' && !$trial):?>
        <p class="small muted center">
            <?php if($cycle==='month'):?>Pay yearly and save 20%:
                <form method="post" class="inline"><?php vft_nonce('plan_change')?><input type="hidden" name="plan" value="<?=esc_attr($plan)?>"><input type="hidden" name="cycle" value="year"><button class="link-btn" type="submit">switch <?=esc_html($p['name'])?> to yearly</button></form>
            <?php else:?>Billed yearly.
                <form method="post" class="inline"><?php vft_nonce('plan_change')?><input type="hidden" name="plan" value="<?=esc_attr($plan)?>"><input type="hidden" name="cycle" value="month"><button class="link-btn" type="submit">Switch to monthly</button></form>
            <?php endif?>
        </p>
    <?php endif?>
</section>

<div class="bill-grid">
    <section class="card invoices" data-reveal>
        <div class="card-head"><h2>Invoices</h2><span class="muted"><?=count($invoices)?></span></div>
        <?php if($invoices):?>
        <div class="table-wrap">
        <table class="list">
            <thead><tr><th>Date</th><th>Number</th><th>Plan</th><th class="num">Amount</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach($invoices as $inv): if(!is_array($inv))continue;?>
                <tr><td><?=esc_html(vf_date_label($inv['date'],'M j, Y'))?></td><td><code><?=esc_html($inv['number'])?></code></td><td><?=esc_html((VF_PLANS[$inv['plan']]['name']??$inv['plan']).', '.($inv['cycle']==='year'?'yearly':'monthly'))?></td><td class="num"><b><?=esc_html(vf_money($inv['amount']))?></b></td><td><span class="tag ok"><?=esc_html($inv['status'])?></span></td></tr>
            <?php endforeach?>
            </tbody>
        </table>
        </div>
        <?php else:?><p class="empty">No invoices yet. They appear here when you start a paid plan.</p><?php endif?>
    </section>
    <aside class="bill-side">
        <section class="card" data-reveal style="--d:.06s">
            <h2 class="card-h">How billing works</h2>
            <ul class="ticks small">
                <li><?=vft_icon('building-2',16)?>One flat price for the workspace. Vendors are always free and never need an account.</li>
                <li><?=vft_icon('arrow-left-right',16)?>Change plan any time. Moving down keeps every vendor and document, as long as you fit the new plan's limits.</li>
                <li><?=vft_icon('shield-check',16)?>This site runs in test mode until a payment provider is connected, so invoices say "test mode".</li>
            </ul>
        </section>
        <?php if($owner && $plan!=='starter' && !vf_meta($org,'cancel_at')):?>
        <section class="card" data-reveal style="--d:.1s">
            <h2 class="card-h">Cancel</h2>
            <p class="small muted">Your plan stays on until <?=esc_html(vf_date_label($trial?vf_meta($org,'trial_ends'):vf_meta($org,'period_end'),'M j, Y'))?>, then you move to Starter: 15 vendors, 2 teammates and no reminder emails.</p>
            <form method="post" data-confirm="Cancel <?=esc_attr($p['name'])?> at the end of this period?"><?php vft_nonce('plan_cancel')?><button class="btn sm ghost danger" type="submit">Cancel <?=$trial?'trial':'plan'?></button></form>
        </section>
        <?php endif?>
    </aside>
</div>
