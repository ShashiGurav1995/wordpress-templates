<?php defined('ABSPATH') || exit;
$p=LW_PLANS[$plan];
$status=lw_meta($org,'status');
$cycle=lw_meta($org,'cycle')==='year'?'year':'month';
$invoices=(array)lw_meta($org,'invoices');
$owner=lw_can('billing.manage');
$used=lw_doc_count($org);
?>
<div class="page-head">
    <div><h1 class="h-app">Plan and billing</h1><p class="sub"><?=esc_html($p['name'])?> · <?=esc_html(lw_status_label($org))?></p></div>
</div>
<?php lwt_error('plan_change')?>
<div class="bill-top">
    <section class="panel plan-now" data-reveal>
        <p class="eyebrow">Current plan</p>
        <h2 class="h-sec small"><?=esc_html($p['name'])?><?=$status==='trialing'?' <span class="pill st-due">Trial</span>':''?></h2>
        <p class="sub"><?=$p['price']?esc_html(lw_money(lw_price($plan,$cycle)).' a month, billed '.($cycle==='year'?'yearly ('.lw_money(lw_charge($plan,$cycle)).')':'monthly')):'Free forever'?></p>
        <?php if($status==='trialing'):?><p>Your trial ends on <b><?=esc_html(lw_date_label(lw_meta($org,'trial_ends'),'F j'))?></b>. Choose a plan before then to keep <?=esc_html($p['name'])?> features, or the workspace moves to Free.</p><?php endif?>
        <?php if(lw_meta($org,'cancel_at')):?>
            <p>Ends on <b><?=esc_html(lw_date_label(lw_meta($org,'cancel_at'),'F j, Y'))?></b>, then moves to Free.</p>
            <?php if($owner):?><form method="post"><?php lwt_nonce('plan_resume')?><button class="btn primary" type="submit">Keep my plan</button></form><?php endif?>
        <?php elseif($status==='active' && $owner):?>
            <form method="post"><?php lwt_nonce('plan_cancel')?><button class="btn ghost small" type="submit" data-confirm="Cancel at the end of this period? You keep everything until then.">Cancel plan</button></form>
        <?php endif?>
    </section>
    <section class="panel usage-panel" data-reveal>
        <h2 class="h-panel">Usage</h2>
        <?php foreach([['Documents',$used,$p['docs']],['Teammates and invites',lw_seats_used($org),$p['seats']],['Active rules',count(array_filter(lw_rules($org),fn($r)=>!empty($r['on']))),$p['rules']]] as [$l,$n,$max]):?>
        <div class="use-row"><span><?=esc_html($l)?></span><b><?=$n?><?=$max?' / '.$max:''?></b><span class="meter"><i style="width:<?=$max?min(100,(int)round($n/$max*100)):8?>%"></i></span></div>
        <?php endforeach?>
    </section>
</div>
<section class="section-in">
    <div class="bill-head"><h2 class="h-panel">Change plan</h2><?php lwt_cycle_toggle()?></div>
    <?php if(!$owner):?><p class="sub"><?=lwt_icon('lock',14)?> Only an owner can change the plan.</p><?php endif?>
    <?php lwt_plan_cards($status==='trialing'?'':$plan,true)?>
    <p class="small-print">Test mode: plan changes apply at once and invoices are marked as test payments. No card is charged until a payment provider is connected.</p>
</section>
<section class="panel" data-reveal>
    <h2 class="h-panel">Invoices</h2>
    <?php if(!$invoices):?><p class="sub">No invoices yet.</p><?php else:?>
    <div class="table-wrap"><table class="plain">
        <thead><tr><th scope="col">Date</th><th scope="col">Number</th><th scope="col">Plan</th><th scope="col">Amount</th><th scope="col">Status</th></tr></thead>
        <tbody><?php foreach($invoices as $i):?><tr><td><?=esc_html(lw_date_label($i['date'],'M j, Y'))?></td><td><?=esc_html($i['number'])?></td><td><?=esc_html(LW_PLANS[$i['plan']]['name'].', '.($i['cycle']==='year'?'yearly':'monthly'))?></td><td><?=esc_html(lw_money($i['amount']))?></td><td><span class="pill st-valid"><?=esc_html($i['status'])?></span></td></tr><?php endforeach?></tbody>
    </table></div>
    <?php endif?>
</section>
