<?php
$cycle=tl_meta($ws,'cycle','month');
$can_change=tl_can('manage_billing');
$invoices=(array)tl_meta($ws,'invoices',[]);
$status_label=['trialing'=>'Free trial','active'=>'Active','past_due'=>'Payment needed','cancelled'=>'Cancelled'][$state]??$state;
?>
<div class="bill-top">
    <section class="card bill-status">
        <p class="muted small">Current plan</p>
        <h2><?=esc_html($plan['label'])?> <span class="pill p-<?=esc_attr($state)?>"><?=esc_html($status_label)?></span></h2>
        <?php if($state==='trialing'):?><p>Your trial ends on <b><?=esc_html(tl_fmt(tl_meta($ws,'trial_end'),$ws,'l j F'))?></b>. Choose a plan before then to keep online booking open.</p>
        <?php elseif($state==='active'):?><p>$<?=esc_html(number_format(tl_plan_price(tl_plan($ws),$cycle)))?> billed <?=$cycle==='year'?'yearly':'monthly'?>. <?=tl_meta($ws,'cancel_at_end')?'Ends':'Renews'?> on <b><?=esc_html(tl_fmt(tl_meta($ws,'period_end'),$ws,'j F Y'))?></b>.</p>
        <?php else:?><p>Online booking is paused until a plan is active.</p><?php endif?>
        <?php if(get_option('tl_test_billing')):?><p class="notice info small"><?=tt_icon('info',16)?><span>Test billing is on: plan changes apply straight away and no card is charged.</span></p><?php endif?>
        <?php if(!$can_change):?><p class="muted small"><?=tt_icon('lock',14)?> Only an owner can change the plan.</p><?php endif?>
    </section>
    <section class="card meters">
        <?php tt_meter(tl_seats_used($ws),$plan['seats'],'Practitioner seats')?>
        <?php tt_meter(tl_staff_used($ws),$plan['staff'],'Front-desk and admin logins')?>
        <?php tt_meter(tl_bookings_this_month($ws),$plan['bookings'],$plan['bookings']?'Appointments this month':'Appointments this month (unlimited)')?>
    </section>
</div>

<div class="center"><?php require dirname(__DIR__).'/part-cycle.php'?></div>
<div class="plans in-app" data-plans data-showing="month">
<?php foreach(TL_PLANS as $key=>$p): $mine=$key===tl_plan($ws);?>
    <article class="plan<?=$mine?' plan-hot':''?>">
        <?php if($mine):?><span class="plan-flag"><?=$state==='active'?'Your plan':'Trial plan'?></span><?php endif?>
        <h3><?=esc_html($p['label'])?></h3>
        <p class="price"><span class="cur">$</span><span class="amt" data-month="<?=(int)$p['month']?>" data-year="<?=(int)round($p['month']*10/12)?>"><?=(int)$p['month']?></span><span class="per">/ month<small class="per-year"> billed yearly at $<?=number_format($p['month']*10)?></small></span></p>
        <ul><?php foreach($p['points'] as $pt):?><li><?=tt_icon('check',15)?><?=esc_html($pt)?></li><?php endforeach?></ul>
        <?php if($can_change):?>
        <form method="post"><?php tt_nonce('plan_change')?><input type="hidden" name="plan" value="<?=esc_attr($key)?>"><input type="hidden" name="cycle" value="month" data-cycle-input>
            <button class="btn <?=$mine&&$state==='active'?'btn-outline':'btn-primary'?> btn-block"><span><?=$mine&&$state==='active'?'Renew or change cycle':($state==='active'?'Switch to '.esc_html($p['label']):'Choose '.esc_html($p['label']))?></span></button>
        </form>
        <?php endif?>
    </article>
<?php endforeach?>
</div>

<section class="card">
    <div class="card-head"><h2>Invoices</h2></div>
    <?php if(!$invoices):?><p class="muted">No invoices yet. They appear here once a plan is active.</p><?php else:?>
    <div class="table-scroll"><table class="table"><thead><tr><th>Invoice</th><th>Date</th><th>Plan</th><th>Amount</th><th>Status</th></tr></thead><tbody>
    <?php foreach($invoices as $inv):?><tr><td><?=esc_html($inv['no'])?></td><td><?=esc_html(tl_fmt($inv['date'],$ws,'j M Y'))?></td><td><?=esc_html(TL_PLANS[$inv['plan']]['label'].', '.($inv['cycle']==='year'?'yearly':'monthly'))?></td><td>$<?=esc_html(number_format($inv['amount'],2))?></td><td><?=!empty($inv['test'])?'<span class="pill p-off">Test, not charged</span>':'<span class="pill p-new">Paid</span>'?></td></tr><?php endforeach?>
    </tbody></table></div>
    <?php endif?>
</section>
<?php if($can_change&&$state==='active'): $ending=(bool)tl_meta($ws,'cancel_at_end');?>
<form method="post" class="danger-zone" <?=$ending?'':'data-confirm="Cancel your plan? It stays active until the end of this period, then online booking closes."'?>>
    <?php tt_nonce('plan_cancel')?><input type="hidden" name="resume" value="<?=$ending?'1':'0'?>">
    <button class="btn btn-ghost btn-sm <?=$ending?'':'danger'?>"><span><?=$ending?'Keep my plan':'Cancel plan at the end of this period'?></span></button>
</form>
<?php endif;
