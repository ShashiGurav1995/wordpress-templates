<?php
defined('ABSPATH') || exit;
$rows=[
    ['Users',fn($p)=>$p['seats']===1?'1':'Up to '.$p['seats']],
    ['Quotes a month',fn($p)=>$p['quotes']?(string)$p['quotes']:'Unlimited'],
    ['Job templates',fn($p)=>$p['templates']?(string)$p['templates']:'Unlimited'],
    ['Price book with costs and margins',fn($p)=>true],
    ['Client e-signature on any phone',fn($p)=>true],
    ['Viewed, accepted and declined alerts',fn($p)=>true],
    ['Expiry reminders',fn($p)=>true],
    ['Clients pick a start date when they accept',fn($p)=>$p['booking']],
    ['Owner, Admin, Estimator and Viewer roles',fn($p)=>$p['seats']>1],
    ['Your brand color on client quotes',fn($p)=>$p['branding']],
    ['Margin reporting per estimator',fn($p)=>$p['branding']],
    ['Support',fn($p)=>$p['branding']?'Phone and email, same day':'Email, next business day'],
];
?>
<section class="page-hero">
    <div class="wrap">
        <h1 class="h-page">Pricing that doesn't grow with your jobs</h1>
        <p class="lead">One flat price per workspace. No per-quote fees and no percentage of the work you win.</p>
    </div>
</section>
<section class="wrap pricing-main">
    <div class="sec-head-row">
        <p class="fine">Prices in US dollars. Every paid plan starts with a 14-day trial.</p>
        <?php bwt_cycle_toggle()?>
    </div>
    <?php bwt_plan_cards()?>
</section>
<section class="wrap pricing-table">
    <h2 class="h-sec">Every plan side by side</h2>
    <div class="table-scroll">
        <table class="compare-table">
            <thead><tr><th scope="col">Feature</th><?php foreach(BW_PLANS as $p):?><th scope="col"><?=esc_html($p['name'])?></th><?php endforeach?></tr></thead>
            <tbody>
            <?php foreach($rows as [$label,$fn]):?>
                <tr><th scope="row"><?=esc_html($label)?></th>
                <?php foreach(BW_PLANS as $p): $v=$fn($p);?><td><?=is_bool($v)?bwt_check($v):esc_html($v)?></td><?php endforeach?>
                </tr>
            <?php endforeach?>
            </tbody>
        </table>
    </div>
</section>
<section class="wrap faq">
    <h2 class="h-sec">Billing questions</h2>
    <div class="faq-list">
        <?php foreach(BWT_FAQ as [$q,$a]):?>
        <details><summary><?=esc_html($q)?><?=bwt_icon('chevron-down',20)?></summary><p><?=esc_html($a)?></p></details>
        <?php endforeach?>
    </div>
</section>
<section class="end-cta">
    <div class="wrap end-grid">
        <h2 class="h-sec">Not sure which plan fits your crew?</h2>
        <p class="actions">
            <a class="btn yellow big" href="<?=esc_url(bw_url('signup'))?>">Start free</a>
            <a class="btn line big" href="<?=esc_url(bw_url('book-a-demo'))?>">Talk it through on a demo</a>
        </p>
    </div>
</section>
