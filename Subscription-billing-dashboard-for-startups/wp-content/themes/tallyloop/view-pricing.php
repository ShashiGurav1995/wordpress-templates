<?php defined('ABSPATH') || exit;
$num=fn($v)=>$v?number_format($v):'Unlimited';
$rows=[
    ['Live subscriptions',array_map(fn($p)=>$num($p['subs']),TL_PLANS)],
    ['Team members',array_map(fn($p)=>(string)$p['seats'],TL_PLANS)],
    ['Plans in your catalog',array_map(fn($p)=>$num($p['plans']),TL_PLANS)],
    ['MRR, churn, ARPA and movement reports',[true,true,true]],
    ['Board of subscriptions by status',[true,true,true]],
    ['Hosted invoice pages with pay links',[true,true,true]],
    ['Roles: owner, admin, finance, viewer',[true,true,true]],
    ['Automatic retries and reminder emails',[false,true,true]],
    ['CSV export of every invoice',[false,true,true]],
    ['Your brand color and footer on invoices',[false,false,true]],
    ['Support','Email|Email, same business day|Named contact'],
];
?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">Pricing that doesn't grow with your revenue</h1>
        <p class="lead">One flat price per workspace. Start with a 14-day Growth trial, no card, and stay on Seed for free if you're not ready to pay.</p>
        <?php tlt_cycle_toggle()?>
    </div>
</section>
<section class="sec tight">
    <div class="wrap">
        <?php tlt_plan_cards()?>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <h2 class="h-sec">Every feature, plan by plan</h2>
        <div class="table-scroll">
        <table class="compare-table">
            <thead><tr><th scope="col"><span class="sr">Feature</span></th><?php foreach(TL_PLANS as $p):?><th scope="col"><?=esc_html($p['name'])?></th><?php endforeach?></tr></thead>
            <tbody>
            <?php foreach($rows as [$label,$vals]):
                $vals=is_string($vals)?explode('|',$vals):array_values($vals);?>
                <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $v):?><td><?=is_bool($v)?tlt_check($v):esc_html($v)?></td><?php endforeach?></tr>
            <?php endforeach?>
            </tbody>
        </table>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap narrow">
        <h2 class="h-sec">Billing questions</h2>
        <div class="faq">
            <?php foreach(TLT_FAQ as $i=>[$q,$a]):?>
            <details <?=$i===0?'open':''?>><summary><?=esc_html($q)?><?=tlt_icon('chevron-down',20)?></summary><p><?=esc_html($a)?></p></details>
            <?php endforeach?>
        </div>
    </div>
</section>
<section class="cta-band">
    <div class="wrap cta-row">
        <img class="cta-mark" src="<?=esc_url(tlt_asset('mark.svg'))?>" width="72" height="72" alt="">
        <div><h2>Not sure which plan fits?</h2><p>Book 30 minutes and we'll look at your plans and subscription count together.</p></div>
        <a class="btn light big" href="<?=esc_url(tl_url('book-a-demo'))?>">Book a demo</a>
    </div>
</section>
