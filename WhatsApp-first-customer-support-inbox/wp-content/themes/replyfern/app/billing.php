<?php defined('ABSPATH') || exit;
$status=rf_meta($org,'status');
$cycle=rf_meta($org,'cycle')?:'month';
$invoices=(array)rf_meta($org,'invoices');
?>
<header class="app-head">
    <div><h1 class="h-app">Plan and billing</h1><p class="sub"><?=esc_html(RF_PLANS[$plan]['name'])?><?=$status==='active'?', billed '.($cycle==='year'?'yearly':'monthly'):''?>. <?=esc_html(rf_status_label($org))?>.</p></div>
</header>
<p class="notice"><?=rft_icon('info',18)?><span>Billing is in test mode. Plan changes apply at once and no card is charged until a payment provider is connected.</span></p>
<?php rft_error('plan_change')?>
<?php if(!rf_can('billing.manage')):?><p class="sub">Only an owner can change the plan.</p><?php endif?>
<section class="usage-cards">
    <div class="card"><span>Teammates and invites</span><b><?=rf_seats_used($org)?><?=rf_limit($org,'seats')?' of '.rf_limit($org,'seats'):''?></b></div>
    <div class="card"><span>WhatsApp numbers</span><b><?=count(rf_numbers($org))?> of <?=rf_limit($org,'numbers')?></b></div>
    <div class="card"><span>Inboxes</span><b><?=count(rf_inboxes($org))?><?=rf_limit($org,'inboxes')?' of '.rf_limit($org,'inboxes'):''?></b></div>
    <div class="card"><span>Quick replies and templates</span><b><?=count(rf_replies($org))?> and <?=count(rf_templates($org))?></b></div>
</section>
<div class="center"><?php rft_cycle_toggle()?></div>
<?php rft_plan_cards($status==='trialing'?'':$plan,true)?>
<?php if(rf_can('billing.manage') && $status==='active'):?>
<section class="card">
    <?php if(rf_meta($org,'cancel_at')):?>
        <p>Your plan ends on <?=esc_html(rf_date_label(rf_meta($org,'cancel_at'),'F j, Y'))?>, then the workspace moves to Starter.</p>
        <form method="post"><?php rft_nonce('plan_resume')?><button class="btn primary" type="submit">Keep my plan</button></form>
    <?php else:?>
        <details><summary>Cancel the paid plan</summary><p>It stays active until <?=esc_html(rf_date_label(rf_meta($org,'period_end'),'F j, Y'))?>. Then the workspace moves to Starter: 3 teammates, 1 number and 2 inboxes, and response targets, ratings, away replies and reports pause. Your conversations and contacts stay.</p>
        <form method="post"><?php rft_nonce('plan_cancel')?><button class="btn danger-ghost" type="submit">Cancel at the end of the period</button></form></details>
    <?php endif?>
</section>
<?php endif?>
<section class="card">
    <h2 class="h-card">Invoices</h2>
    <?php if(!$invoices):?><p class="empty-line">No invoices yet.</p><?php else:?>
    <div class="table-scroll"><table class="list"><thead><tr><th>Date</th><th>Number</th><th>Plan</th><th class="num">Amount</th><th>Status</th></tr></thead><tbody>
    <?php foreach($invoices as $i):?><tr><td><?=esc_html(rf_date_label($i['date'],'M j, Y'))?></td><td><?=esc_html($i['number'])?></td><td><?=esc_html(RF_PLANS[$i['plan']]['name']??$i['plan'])?>, <?=$i['cycle']==='year'?'yearly':'monthly'?></td><td class="num"><?=esc_html(rf_money($i['amount']))?></td><td><?=esc_html($i['status'])?></td></tr><?php endforeach?>
    </tbody></table></div>
    <?php endif?>
</section>
