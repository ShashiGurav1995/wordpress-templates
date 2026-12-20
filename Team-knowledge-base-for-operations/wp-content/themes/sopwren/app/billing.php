<?php defined('ABSPATH') || exit;
$status=sw_meta($org,'status');
$cycle=sw_meta($org,'cycle')?:'month';
$invoices=(array)sw_meta($org,'invoices');
?>
<header class="app-head">
    <div><h1 class="h-app">Plan and billing</h1><p class="sub"><?=esc_html(SW_PLANS[$plan]['name'])?><?=$status==='active'?', billed '.($cycle==='year'?'yearly':'monthly'):''?>. <?=esc_html(sw_status_label($org))?>.</p></div>
</header>
<p class="notice"><?=swt_icon('info',18)?><span>Billing is in test mode. Plan changes apply at once and no card is charged until a payment provider is connected.</span></p>
<?php swt_error('plan_change')?>
<?php if(!sw_can('billing.manage')):?><p class="sub">Only an owner can change the plan.</p><?php endif?>
<section class="usage-cards">
    <div class="card"><span>Teammates and invites</span><b><?=sw_seats_used($org)?><?=sw_limit($org,'seats')?' of '.sw_limit($org,'seats'):''?></b></div>
    <div class="card"><span>Documents</span><b><?=sw_doc_count($org)?><?=sw_limit($org,'docs')?' of '.sw_limit($org,'docs'):''?></b></div>
    <div class="card"><span>Spaces</span><b><?=count($spaces)?><?=sw_limit($org,'spaces')?' of '.sw_limit($org,'spaces'):''?></b></div>
</section>
<div class="center"><?php swt_cycle_toggle()?></div>
<?php swt_plan_cards($status==='trialing'?'':$plan,true)?>
<?php if(sw_can('billing.manage') && $status==='active'):?>
<section class="card">
    <?php if(sw_meta($org,'cancel_at')):?>
        <p>Your plan ends on <?=esc_html(sw_date_label(sw_meta($org,'cancel_at'),'F j, Y'))?>, then the workspace moves to Starter.</p>
        <form method="post"><?php swt_nonce('plan_resume')?><button class="btn primary" type="submit">Keep my plan</button></form>
    <?php else:?>
        <details><summary>Cancel the paid plan</summary><p>It stays active until <?=esc_html(sw_date_label(sw_meta($org,'period_end'),'F j, Y'))?>. Then the workspace moves to Starter: 5 teammates, 50 documents in 3 spaces, and read-and-sign and reminders pause. Your documents and history stay.</p>
        <form method="post"><?php swt_nonce('plan_cancel')?><button class="btn danger-ghost" type="submit">Cancel at the end of the period</button></form></details>
    <?php endif?>
</section>
<?php endif?>
<section class="card">
    <h2 class="h-card">Invoices</h2>
    <?php if(!$invoices):?><p class="empty-line">No invoices yet.</p><?php else:?>
    <div class="table-scroll"><table class="list"><thead><tr><th>Date</th><th>Number</th><th>Plan</th><th class="num">Amount</th><th>Status</th></tr></thead><tbody>
    <?php foreach($invoices as $i):?><tr><td><?=esc_html(sw_date_label($i['date'],'M j, Y'))?></td><td><?=esc_html($i['number'])?></td><td><?=esc_html(SW_PLANS[$i['plan']]['name']??$i['plan'])?>, <?=$i['cycle']==='year'?'yearly':'monthly'?></td><td class="num"><?=esc_html(sw_money($i['amount']))?></td><td><?=esc_html($i['status'])?></td></tr><?php endforeach?>
    </tbody></table></div>
    <?php endif?>
</section>
