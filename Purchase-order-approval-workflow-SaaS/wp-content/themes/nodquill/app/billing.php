<?php defined('ABSPATH') || exit;
$status=nq_meta($org,'status');
$cycle=nq_meta($org,'cycle')?:'month';
$invoices=(array)nq_meta($org,'invoices');
?>
<header class="app-head">
    <div><h1 class="h-app">Plan and billing</h1><p class="sub"><?=esc_html(NQ_PLANS[$plan]['name'])?><?=$status==='active'?', billed '.($cycle==='year'?'yearly':'monthly'):''?>. <?=esc_html(nq_status_label($org))?>.</p></div>
</header>
<p class="notice"><?=nqt_icon('info',18)?><span>Billing is in test mode. Plan changes apply at once and no card is charged until a payment provider is connected.</span></p>
<?php nqt_error('plan_change')?>
<?php if(!nq_can('billing.manage')):?><p class="sub">Only an owner can change the plan.</p><?php endif?>
<section class="usage-cards">
    <div class="card"><span>Teammates and invites</span><b><?=nq_seats_used($org)?><?=nq_limit($org,'seats')?' of '.nq_limit($org,'seats'):''?></b></div>
    <div class="card"><span>Orders this month</span><b><?=nq_month_po_count($org)?><?=nq_limit($org,'pos')?' of '.nq_limit($org,'pos'):''?></b></div>
    <div class="card"><span>Approval steps on</span><b><?=count(nq_active_rules($org))?><?=nq_limit($org,'steps')?' of '.nq_limit($org,'steps'):''?></b></div>
</section>
<div class="center"><?php nqt_cycle_toggle()?></div>
<?php nqt_plan_cards($status==='trialing'?'':$plan,true)?>
<?php if(nq_can('billing.manage') && $status==='active'):?>
<section class="card">
    <?php if(nq_meta($org,'cancel_at')):?>
        <p>Your plan ends on <?=esc_html(nq_date_label(nq_meta($org,'cancel_at'),'F j, Y'))?>, then the workspace moves to Starter.</p>
        <form method="post"><?php nqt_nonce('plan_resume')?><button class="btn primary" type="submit">Keep my plan</button></form>
    <?php else:?>
        <details><summary>Cancel the paid plan</summary><p>It stays active until <?=esc_html(nq_date_label(nq_meta($org,'period_end'),'F j, Y'))?>. Then the workspace moves to Starter: one approval step, 3 teammates and 20 orders a month. Your orders and history stay.</p>
        <form method="post"><?php nqt_nonce('plan_cancel')?><button class="btn danger-ghost" type="submit">Cancel at the end of the period</button></form></details>
    <?php endif?>
</section>
<?php endif?>
<section class="card">
    <h2 class="h-card">Invoices</h2>
    <?php if(!$invoices):?><p class="empty-line">No invoices yet.</p><?php else:?>
    <div class="table-scroll"><table class="list"><thead><tr><th>Date</th><th>Number</th><th>Plan</th><th class="num">Amount</th><th>Status</th></tr></thead><tbody>
    <?php foreach($invoices as $i):?><tr><td><?=esc_html(nq_date_label($i['date'],'M j, Y'))?></td><td><?=esc_html($i['number'])?></td><td><?=esc_html(NQ_PLANS[$i['plan']]['name']??$i['plan'])?>, <?=$i['cycle']==='year'?'yearly':'monthly'?></td><td class="num"><?=esc_html(nq_money($i['amount'],true))?></td><td><?=esc_html($i['status'])?></td></tr><?php endforeach?>
    </tbody></table></div>
    <?php endif?>
</section>
