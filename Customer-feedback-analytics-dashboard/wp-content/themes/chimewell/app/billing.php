<?php defined('ABSPATH') || exit;
$plan=cw_plan($org);
$p=CW_PLANS[$plan];
$cycle=(string)cw_meta($org,'cycle')?:'month';
$status=(string)cw_meta($org,'status');
$cancel=(string)cw_meta($org,'cancel_at');
$pay=cw_can('billing.manage');
$invoices=array_filter((array)cw_meta($org,'invoices'));
$test=!has_filter('chimewell_checkout_url');
$meters=[
    ['Responses this month',cw_month_responses($org),(int)$p['responses'],'message-square-text'],
    ['Teammates and invites',cw_seats_used($org),(int)$p['seats'],'users'],
    ['Survey links',cw_survey_count($org),(int)$p['surveys'],'link'],
    ['Alert rules',count(cw_rules($org)),(int)$p['rules'],'bell-ring'],
];
$days_left=$status==='trialing'?max(0,(int)ceil((strtotime((string)cw_meta($org,'trial_ends'))-strtotime(cw_today()))/DAY_IN_SECONDS)):null;
?>
<?php if($test && $pay):?><p class="hint-line test-mode"><?=cwt_icon('flask-conical',15)?><span><b>Test mode.</b> Plan changes apply at once and invoices are marked as test. Connect a payment provider with the <code>chimewell_checkout_url</code> filter to take real payments.</span></p><?php endif?>

<div class="bill-top">
    <section class="card plan-now" data-reveal>
        <p class="eyebrow">Current plan</p>
        <h2><?=esc_html($p['name'])?><?php if($status==='trialing'):?> <span class="tag trial">Trial</span><?php elseif($cancel):?> <span class="tag warn">Cancelling</span><?php endif?></h2>
        <p class="plan-price"><?php if($p['price'] && $status!=='trialing'):?><b><?=esc_html(cw_money(cw_price($plan,$cycle)))?></b> a month<?=$cycle==='year'?', billed '.esc_html(cw_money(cw_charge($plan,$cycle))).' yearly':''?><?php elseif($status==='trialing'):?><b><?=(int)$days_left?></b> <?=$days_left===1?'day':'days'?> left of your free trial<?php else:?><b>Free</b><?php endif?></p>
        <p class="muted"><?=esc_html(cw_status_label($org))?></p>
        <?php if($status==='trialing' && $pay):?><p class="small">When the trial ends the workspace moves to Starter unless you pick a plan. Nothing is deleted.</p><?php endif?>
        <?php if($pay && $status==='active'):?>
            <?php cwt_error('plan_cancel'); cwt_error('plan_resume');?>
            <?php if($cancel):?>
                <form method="post"><?php cwt_nonce('plan_resume')?><button class="btn ghost small" type="submit"><?=cwt_icon('rotate-ccw',15)?>Keep my plan</button></form>
            <?php else:?>
                <form method="post" data-confirm="Cancel <?=esc_attr($p['name'])?>? It stays active until <?=esc_attr(cw_date_label(cw_meta($org,'period_end'),'M j, Y'))?>, then moves to Starter. Your feedback stays."><?php cwt_nonce('plan_cancel')?><button class="link-btn danger" type="submit">Cancel plan</button></form>
            <?php endif?>
        <?php endif?>
    </section>
    <section class="card usage-card" data-reveal style="--d:.06s">
        <h2><?=cwt_icon('gauge',19)?>Usage</h2>
        <?php foreach($meters as $i=>[$l,$n,$cap,$ic]): $pct=$cap?min(100,round($n/$cap*100)):0;?>
        <div class="meter" style="--i:<?=$i?>">
            <p><span><?=cwt_icon($ic,15)?><?=esc_html($l)?></span><b><?=number_format($n)?><?=$cap?' / '.number_format($cap):' <small>no limit</small>'?></b></p>
            <i class="<?=$pct>=100?'full':($pct>=80?'warn':'')?>" style="--p:<?=$cap?$pct:4?>%"></i>
        </div>
        <?php endforeach?>
        <p class="small muted">Responses reset on the 1st of each month.</p>
    </section>
</div>

<section class="bill-plans" data-reveal>
    <div class="bill-plans-head">
        <h2>Plans</h2>
        <?php cwt_cycle_toggle()?>
    </div>
    <?php cwt_error('plan_change')?>
    <?php if(!$pay):?><p class="hint-line"><?=cwt_icon('lock',15)?><span>Only an owner can change the plan.</span></p><?php endif?>
    <?php cwt_plan_cards($status==='trialing'?'':$plan,true)?>
    <p class="small muted center">Prices are per workspace, not per person. Taxes may apply. Yearly plans are billed up front.</p>
</section>

<section class="card invoices" data-reveal>
    <h2><?=cwt_icon('receipt',19)?>Invoices</h2>
    <?php if($invoices):?>
    <div class="table-scroll">
    <table class="data-table">
        <thead><tr><th>Date</th><th>Number</th><th>Plan</th><th class="num">Amount</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach($invoices as $inv):?>
            <tr><td><?=esc_html(cw_date_label($inv['date'],'M j, Y'))?></td><td><code><?=esc_html($inv['number'])?></code></td><td><?=esc_html((CW_PLANS[$inv['plan']]['name']??$inv['plan']).', '.($inv['cycle']==='year'?'yearly':'monthly'))?></td><td class="num"><?=esc_html(cw_money($inv['amount']))?></td><td><span class="tag ok"><?=esc_html($inv['status'])?></span></td></tr>
        <?php endforeach?>
        </tbody>
    </table>
    </div>
    <?php else:?><p class="muted">No invoices yet. They appear here when you're on a paid plan.</p><?php endif?>
</section>
