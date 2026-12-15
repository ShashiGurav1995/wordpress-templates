<?php defined('ABSPATH') || exit;
$plan=bw_plan($org);$p=BW_PLANS[$plan];
$owner=bw_can('billing.manage');
$cycle=bw_meta($org,'cycle')==='year'?'year':'month';
$invoices=(array)bw_meta($org,'invoices');
$quotes=bw_quotes_this_month($org);
$tpls=count(bw_posts('tpl',$org,['fields'=>'ids']));
$meters=[
    ['Seats',bw_seats_used($org),$p['seats']],
    ['Quotes this month',$quotes,$p['quotes']],
    ['Job templates',$tpls,$p['templates']],
];
?>
<div class="billing">
    <section class="panel plan-now">
        <div>
            <p class="muted">Current plan</p>
            <h2><?=esc_html($p['name'])?> <span class="plan-chip p-<?=esc_attr($plan)?>"><?=esc_html(bw_meta($org,'status')==='trialing'?'Trial':($plan==='starter'?'Free':'Active'))?></span></h2>
            <p><?=esc_html(bw_status_label($org))?><?php if($plan!=='starter' && bw_meta($org,'status')==='active'):?>. <?=esc_html(bw_money(bw_charge($plan,$cycle)))?> billed <?=$cycle==='year'?'yearly':'monthly'?><?php endif?>.</p>
        </div>
        <div class="usage">
            <?php foreach($meters as [$label,$n,$max]):?>
            <div class="use">
                <p><span><?=esc_html($label)?></span><b><?=(int)$n?><?=$max?' of '.(int)$max:''?></b></p>
                <div class="meter<?=$max && $n>=$max?' full':''?>" style="--fill:<?=$max?min(100,round($n/$max*100)):8?>%"><i></i></div>
                <?php if(!$max):?><small>Unlimited</small><?php endif?>
            </div>
            <?php endforeach?>
        </div>
    </section>
    <?php bwt_error('plan_change'); bwt_error('plan_cancel'); bwt_error('plan_resume')?>
    <?php if(!$owner):?><p class="usage-line"><?=bwt_icon('lock',17)?>Only an owner can change the plan.</p><?php endif?>
    <div class="sec-head-row">
        <h2 class="panel-title">Plans</h2>
        <?php bwt_cycle_toggle()?>
    </div>
    <?php bwt_plan_cards($plan,true)?>
    <?php if($owner && $plan!=='starter'):?>
    <section class="panel cancel-row">
        <?php if(bw_meta($org,'cancel_at')):?>
            <p>Your plan is set to end on <?=esc_html(bw_date_label(bw_meta($org,'cancel_at'),'F j, Y'))?>. After that the workspace moves to Starter and keeps every quote.</p>
            <form method="post"><?php bwt_nonce('plan_resume')?><button class="btn primary" type="submit">Keep my plan</button></form>
        <?php else:?>
            <p>Cancelling keeps <?=esc_html($p['name'])?> until the end of the period you've paid for, then moves the workspace to Starter. Quotes stay where they are.</p>
            <form method="post" data-confirm="Cancel <?=esc_attr($p['name'])?> at the end of the period?"><?php bwt_nonce('plan_cancel')?><button class="btn ghost danger" type="submit">Cancel plan</button></form>
        <?php endif?>
    </section>
    <?php endif?>
    <section class="panel flush">
        <h2 class="pad-h">Invoices</h2>
        <?php if($invoices):?>
        <div class="table-scroll">
        <table class="data">
            <thead><tr><th scope="col">Invoice</th><th scope="col">Date</th><th scope="col">Plan</th><th scope="col" class="num">Amount</th><th scope="col">Status</th></tr></thead>
            <tbody>
            <?php foreach($invoices as $inv):?>
                <tr><td><?=esc_html($inv['number'])?></td><td><?=esc_html(bw_date_label($inv['date'],'M j, Y'))?></td><td><?=esc_html(BW_PLANS[$inv['plan']]['name'].', '.($inv['cycle']==='year'?'yearly':'monthly'))?></td><td class="num"><?=esc_html(bw_money($inv['amount']))?></td><td><span class="status s-accepted"><?=esc_html($inv['status'])?></span></td></tr>
            <?php endforeach?>
            </tbody>
        </table>
        </div>
        <?php else:?><p class="empty pad-h">No invoices yet. Your first one appears when a paid plan starts.</p><?php endif?>
    </section>
    <?php if($owner):?><p class="fine">This site runs billing in test mode: plan changes apply straight away and invoices are marked as test payments. A payment provider can be connected by a developer through the <code>bidwren_checkout_url</code> filter.</p><?php endif?>
</div>
