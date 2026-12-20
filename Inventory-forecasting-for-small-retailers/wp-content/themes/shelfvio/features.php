<?php
defined('ABSPATH') || exit;
$sections=[
    ['trending-up','Demand forecasting','Weekly forecasts that follow trends without overreacting',
     'Shelfvio smooths up to 26 weeks of sales per product, weighting recent weeks more. A damped trend lets a growing product earn bigger orders while assuming growth slows. Every forecast comes with a likely range, so you can see how sure it is.',
     ['Forecasts 4, 12 or 26 weeks ahead, depending on plan','Accuracy score from the last 8 weeks, one week ahead','"Needs history" instead of guesses for new products']],
    ['calculator','Reorder points and safety stock','Know the number at which to reorder',
     'The reorder point is the demand expected during the supplier\'s lead time plus safety stock. Safety stock grows with how much sales vary and with the service level you pick: 90%, 95% or 98%. Suggested orders cover lead time plus your order cycle and round up to the case pack.',
     ['Per-product lead time and case pack','Open orders count toward stock, so you never order twice','Workspace-wide service level and order cycle']],
    ['bell-ring','Alerts','Hear about problems while there is time to act',
     'Alerts compare stock to each product\'s lead time, not a fixed minimum. You hear about stockout risk while an order can still arrive, overstock that ties up cash, late deliveries and shelves that have not been counted in a while.',
     ['Out of stock, stockout risk, reorder now, overstock','Late deliveries and stale stock counts','Snooze for a day, a week or a month; daily email digest on Growth and Pro']],
    ['clipboard-check','Purchase orders','From suggestion to delivery in one flow',
     'Tick suggested products and Shelfvio drafts one order per supplier. A manager approves it, marks it sent, and expected delivery is set from the lead time. When the boxes arrive, receive them, including short deliveries, and stock updates.',
     ['Draft → approved → sent → received, with history','Edit quantities and notes while in draft','Received quantities add to stock automatically']],
    ['users','Workspace and roles','Let the whole team help without losing control',
     'Each store gets its own workspace. Owners invite managers and clerks by email. Clerks log weekly sales, count shelves and receive deliveries. Managers plan and approve. Only owners see billing.',
     ['Owner, Manager and Clerk roles','Invitations by email, valid 14 days','Activity feed of who changed what']],
    ['upload','Imports and sales logging','Works with whatever POS you have',
     'Paste a CSV from your POS or spreadsheet to add or update products in bulk. Each week, staff log units sold in one table, and can take them off stock in the same step.',
     ['SKU, name, stock, lead time, cost, supplier, weekly sales','Updates existing SKUs instead of duplicating','Log any of the last four weeks']],
];
?>
<section class="page-hero">
<div class="hero-glow" aria-hidden="true"></div>
<div class="wrap narrow center">
    <p class="pill reveal"><span class="pill-dot"></span>Product</p>
    <h1 class="split"><?=svt_split('Inventory forecasting software for small retailers')?></h1>
    <p class="lede reveal" style="--d:3">Shelfvio turns weekly sales into a forecast, a reorder point and a purchase order for every product you sell. It is built for independent shops with a few dozen to a few thousand products, not warehouses.</p>
    <div class="cta-row center reveal" style="--d:4"><a class="btn big magnetic" href="<?=esc_url(svp_url('signup'))?>">Start free trial<?=svt_icon('arrow-right',18)?></a><a class="btn big ghost" href="<?=esc_url(svp_url('book-a-demo'))?>"><?=svt_icon('calendar',17)?>Book a setup call</a></div>
</div>
<nav class="jump reveal" style="--d:5" aria-label="On this page"><div class="wrap">
<?php foreach($sections as $i=>[$ic,$label]):?><a href="#f<?=$i?>"><?=svt_icon($ic,17)?><?=esc_html($label)?></a><?php endforeach?>
</div></nav>
</section>
<?php foreach($sections as $i=>[$ic,$label,$h,$p,$list]):?>
<section class="section feature-row<?=$i%2?' flip':''?>" id="f<?=$i?>">
<div class="wrap split-2">
    <div class="reveal">
        <span class="ic <?=['violet','mint','orange','blue','violet','mint'][$i]?> big"><?=svt_icon($ic,26)?></span>
        <p class="eyebrow"><?=esc_html($label)?></p>
        <h2><?=esc_html($h)?></h2>
        <p class="lede"><?=esc_html($p)?></p>
        <ul class="ticks col"><?php foreach($list as $l):?><li><?=svt_icon('check',16)?><?=esc_html($l)?></li><?php endforeach?></ul>
    </div>
    <div class="feature-ui reveal tilt" style="--d:2" aria-hidden="true">
    <?php switch($i):
    case 0: echo svt_chart([18,21,19,24,22,27,26,29,31,30],[32,33,34,35,35,36],[3,4,5,6,6,7],['w'=>460,'h'=>230]); break;
    case 1: ?><div class="gauge"><div class="g-row"><span>On hand</span><i style="--w:38%" class="g-on"></i><b>23</b></div><div class="g-row"><span>Reorder point</span><i style="--w:68%" class="g-rop"></i><b>41</b></div><div class="g-row"><span>Safety stock</span><i style="--w:20%" class="g-ss"></i><b>12</b></div><div class="g-row"><span>Suggested order</span><i style="--w:80%" class="g-sug"></i><b>48</b></div></div><?php break;
    case 2: ?><div class="alerts-ui"><?php foreach([['danger','Insulated bottle','Runs out in 6 days'],['warn','Gift box, medium','At reorder point'],['info','Linen tote','168 days of cover'],['muted','PO-1043','Expected Dec 2']] as $j=>[$t,$a,$b]):?><div class="alert-row <?=$t?>" style="--d:<?=$j?>"><i></i><span><b><?=$a?></b><small><?=$b?></small></span></div><?php endforeach?></div><?php break;
    case 3: ?><div class="pipeline big"><?php foreach(['Draft','Approved','Sent','Received'] as $j=>$s):?><span style="--d:<?=$j?>"><i><?=svt_icon('check',14)?></i><?=$s?></span><?php endforeach?></div><div class="po"><b>PO-1046 · Copperleaf Wholesale</b><span>4 lines · $412.80</span><span class="tag good">Received</span></div><?php break;
    case 4: ?><div class="roles-ui"><?php foreach(SVP_ROLES as $k=>$l):?><div class="role-card" style="--d:<?=array_search($k,array_keys(SVP_ROLES))?>"><?=svt_avatar($l,40)?><b><?=$l?></b><small><?=esc_html(SVP_ROLE_NOTES[$k])?></small></div><?php endforeach?></div><?php break;
    default: ?><div class="csv"><div class="csv-row head"><span>sku</span><span>name</span><span>stock</span><span>sales</span></div><?php foreach([['TS-ORG-M','Organic tee M','34','12|14|11|16'],['MG-STN-W','Stoneware mug','48','20|18|22|21'],['NB-A5-DG','Notebook A5','64','30|28|33|35']] as $j=>$r):?><div class="csv-row" style="--d:<?=$j?>"><?php foreach($r as $c):?><span><?=$c?></span><?php endforeach?></div><?php endforeach?></div><?php
    endswitch?>
    </div>
</div>
</section>
<?php endforeach?>
<section class="section tint">
<div class="wrap narrow">
<div class="section-head reveal"><p class="eyebrow">Under the hood</p><h2>The maths, in plain words</h2></div>
<div class="formula reveal">
    <div><b>Forecast</b><p>Damped Holt smoothing: level α = 0.35, trend β = 0.15, damping φ = 0.9, on weekly units sold.</p></div>
    <div><b>Safety stock</b><p>z × σ × √(lead time in weeks), where σ is the spread of past forecast errors and z comes from your service level.</p></div>
    <div><b>Reorder point</b><p>Forecast weekly demand × lead time in weeks + safety stock.</p></div>
    <div><b>Suggested order</b><p>Demand over lead time and order cycle + safety stock − on hand − on order, rounded up to the case pack.</p></div>
</div>
<p class="center reveal"><a class="text-link" href="<?=esc_url(svp_url('reorder-point-calculator'))?>">Try the formulas in the free calculator<?=svt_icon('arrow-right',16)?></a></p>
</div>
</section>
<?php svt_faq('Forecasting questions')?>
