<?php defined('ABSPATH') || exit;
$status=(string)dw_meta($org,'status');
$cycle=(string)dw_meta($org,'cycle')?:'month';
$p=DW_PLANS[$plan];
$inv=(array)dw_meta($org,'invoices');
$owner=dw_can('billing.manage');
$meters=[
    ['People tracked',count(dw_people($org)),$p['people'],'users'],
    ['Staff logins',dw_seats_used($org),$p['seats'],'user-cog'],
    ['Required courses',count(dw_courses($org)),$p['courses'],'award'],
    ['Sites',count(dw_sites($org)),$p['sites'],'map-pin'],
];
$test=!has_filter('drillwren_checkout_url');
?>
<header class="app-head">
    <div>
        <h1 class="h-app">Plan and billing</h1>
        <p class="muted"><?=esc_html($p['name'])?><?=$p['price']?', '.esc_html(dw_money(dw_price($plan,$cycle))).' a month billed '.($cycle==='year'?'yearly':'monthly'):''?> · <?=esc_html(dw_status_label($org))?></p>
    </div>
</header>
<?php dwt_error('plan_change')?>
<?php if($test):?><p class="banner info"><?=dwt_icon('flask-conical',18)?><span>Test mode: plan changes apply straight away and no card is charged. Connect a payment provider with the <code>drillwren_checkout_url</code> filter (see the README).</span></p><?php endif?>
<?php if($status==='trialing'):?><p class="banner"><?=dwt_icon('hourglass',18)?><span>Your Team trial ends <?=esc_html(dw_date_label(dw_meta($org,'trial_ends')))?>. Then the workspace moves to Starter unless you choose a plan. Nothing is deleted.</span></p><?php endif?>
<?php if(dw_meta($org,'cancel_at')):?>
<p class="banner warn"><?=dwt_icon('calendar-x',18)?><span><?=esc_html($p['name'])?> ends <?=esc_html(dw_date_label(dw_meta($org,'cancel_at')))?>, then moves to Starter.</span>
<?php if($owner):?><form method="post" class="inline"><?php dwt_nonce('plan_resume')?><button class="btn sm ghost" type="submit">Keep my plan</button></form><?php endif?></p>
<?php endif?>

<section class="meters">
<?php foreach($meters as [$l,$n,$cap,$ic]):$pct=$cap?min(100,round($n/$cap*100)):0;?>
    <div class="meter card <?=$cap && $n>=$cap?'full':''?>">
        <p><?=dwt_icon($ic,16)?><?=esc_html($l)?></p>
        <b><?=$n?><small><?=$cap?' / '.$cap:' · unlimited'?></small></b>
        <span class="bar <?=$pct>=100?'bad':($pct>=80?'warn':'good')?>"><i style="--w:<?=$cap?$pct:8?>%"></i></span>
    </div>
<?php endforeach?>
</section>

<section class="billing-plans">
    <header class="card-head"><h2 class="h-sec">Plans</h2><?php dwt_cycle_toggle()?></header>
    <?php dwt_plan_cards($status==='trialing'?'':$plan,true)?>
    <?php if(!$owner):?><p class="muted">Only an owner can change the plan.</p><?php endif?>
</section>

<div class="cols-2-1">
<section class="card">
    <header class="card-head"><h2 class="h-card">Invoices</h2></header>
    <?php if(!$inv):?><p class="empty-line"><?=dwt_icon('receipt',18)?>No invoices yet.</p><?php else:?>
    <div class="table-wrap"><table class="list-table compact">
        <thead><tr><th scope="col">Date</th><th scope="col">Invoice</th><th scope="col">Plan</th><th scope="col">Amount</th><th scope="col">Status</th></tr></thead>
        <tbody><?php foreach($inv as $i):?><tr><td><?=esc_html(dw_date_label($i['date']))?></td><td><code><?=esc_html($i['number'])?></code></td><td><?=esc_html((DW_PLANS[$i['plan']]['name']??$i['plan']).', '.($i['cycle']==='year'?'yearly':'monthly'))?></td><td><?=esc_html(dw_money($i['amount']))?></td><td><span class="chip st-valid sm"><?=esc_html($i['status'])?></span></td></tr><?php endforeach?></tbody>
    </table></div>
    <?php endif?>
</section>
<aside class="stack">
    <?php if($owner && $status==='active' && !dw_meta($org,'cancel_at')):?>
    <section class="card">
        <h2 class="h-card">Cancel</h2>
        <p class="muted">Your plan runs to <?=esc_html(dw_date_label(dw_meta($org,'period_end')))?>, then moves to Starter. Records and certificates are kept.</p>
        <form method="post" data-confirm="Cancel at the end of this period?"><?php dwt_nonce('plan_cancel')?><button class="btn ghost danger" type="submit">Cancel plan</button></form>
    </section>
    <?php endif?>
    <section class="card">
        <h2 class="h-card"><?=dwt_icon('circle-help',20)?>How billing works</h2>
        <ul class="ticks small">
            <li>One price for the workspace, not per employee.</li>
            <li>Employee logins never use a staff seat.</li>
            <li>Moving down a plan needs your data to fit it. We tell you what to change.</li>
            <li>Yearly billing saves 20%.</li>
        </ul>
    </section>
</aside>
</div>
