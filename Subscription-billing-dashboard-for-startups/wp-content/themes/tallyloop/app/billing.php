<?php defined('ABSPATH') || exit;
$plan=tl_plan($org);$p=TL_PLANS[$plan];
$owner=tl_can('billing.manage');
$cycle=tl_meta($org,'cycle')==='year'?'year':'month';
$invoices=(array)tl_meta($org,'invoices');
$meters=[
    ['Team members',tl_seats_used($org),$p['seats']],
    ['Live subscriptions',tl_live_subs($org),$p['subs']],
    ['Active plans',count(tl_posts('plan',$org,['fields'=>'ids','meta_query'=>[['key'=>'_tl_active','value'=>1]]])),$p['plans']],
];
?>
<div class="billing">
    <section class="panel plan-now">
        <div>
            <p class="muted">Your Tallyloop plan</p>
            <h2><?=esc_html($p['name'])?> <span class="plan-chip p-<?=esc_attr($plan)?>"><?=esc_html(tl_meta($org,'status')==='trialing'?'Trial':($plan==='seed'?'Free':'Active'))?></span></h2>
            <p><?=esc_html(tl_status_label($org))?><?php if($plan!=='seed' && tl_meta($org,'status')==='active'):?>. <?=esc_html(tl_money(tl_charge($plan,$cycle)))?> billed <?=$cycle==='year'?'yearly':'monthly'?><?php endif?>.</p>
        </div>
        <div class="usage">
            <?php foreach($meters as [$label,$n,$max]):?>
            <div class="use">
                <p><span><?=esc_html($label)?></span><b><?=number_format($n)?><?=$max?' of '.number_format($max):''?></b></p>
                <div class="meter<?=$max && $n>=$max?' full':''?>" style="--fill:<?=$max?min(100,round($n/$max*100)):6?>%"><i></i></div>
                <?php if(!$max):?><small>Unlimited</small><?php endif?>
            </div>
            <?php endforeach?>
        </div>
    </section>
    <?php tlt_error('plan_change'); tlt_error('plan_cancel'); tlt_error('plan_resume')?>
    <?php if(!$owner):?><p class="banner"><?=tlt_icon('lock',17)?><span>Only an owner can change the Tallyloop plan.</span></p><?php endif?>
    <div class="sec-head-row">
        <h2 class="panel-title">Plans</h2>
        <?php tlt_cycle_toggle()?>
    </div>
    <?php tlt_plan_cards($plan,true)?>
    <?php if($owner && $plan!=='seed'):?>
    <section class="panel cancel-row">
        <?php if(tl_meta($org,'cancel_at')):?>
            <p>Your plan is set to end on <?=esc_html(tl_date_label(tl_meta($org,'cancel_at'),'F j, Y'))?>. After that the workspace moves to Seed and keeps every record.</p>
            <form method="post"><?php tlt_nonce('plan_resume')?><button class="btn primary" type="submit">Keep my plan</button></form>
        <?php else:?>
            <p>Cancelling keeps <?=esc_html($p['name'])?> until the end of the period you've paid for, then moves the workspace to Seed. Your customers and invoices stay where they are.</p>
            <form method="post" data-confirm="Cancel <?=esc_attr($p['name'])?> at the end of the period?"><?php tlt_nonce('plan_cancel')?><button class="btn ghost danger" type="submit">Cancel plan</button></form>
        <?php endif?>
    </section>
    <?php endif?>
    <section class="panel flush">
        <h2 class="pad-h">Tallyloop invoices</h2>
        <?php if($invoices):?>
        <div class="table-scroll"><table class="data">
            <thead><tr><th scope="col">Invoice</th><th scope="col">Date</th><th scope="col">Plan</th><th scope="col" class="num">Amount</th><th scope="col">Status</th></tr></thead>
            <tbody><?php foreach($invoices as $inv):?><tr><td class="mono"><?=esc_html($inv['number'])?></td><td><?=esc_html(tl_date_label($inv['date'],'M j, Y'))?></td><td><?=esc_html(TL_PLANS[$inv['plan']]['name'].', '.($inv['cycle']==='year'?'yearly':'monthly'))?></td><td class="num mono"><?=esc_html(tl_money($inv['amount']))?></td><td><span class="pill i-paid"><?=esc_html($inv['status'])?></span></td></tr><?php endforeach?></tbody>
        </table></div>
        <?php else:?><p class="empty pad-h">No invoices yet. Your first one appears when a paid plan starts.</p><?php endif?>
    </section>
    <?php if($owner):?><p class="fine">This site runs Tallyloop's own billing in test mode: plan changes apply straight away and invoices are marked as test payments. A developer can connect a payment provider through the <code>tallyloop_checkout_url</code> filter.</p><?php endif?>
</div>
