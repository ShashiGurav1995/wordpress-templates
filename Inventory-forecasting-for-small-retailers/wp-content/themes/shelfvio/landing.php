<?php
defined('ABSPATH') || exit;
// Decorative numbers for the hero mock-up: 12 weeks of history, 8 weeks of forecast.
$hist=[212,228,219,240,251,236,262,270,258,284,291,305];
$fc=[312,318,326,331,339,344,350,356];
$band=[18,25,31,36,40,44,47,50];
$reviews=array_slice(svp_reviews(),0,6);
$types=[['shirt','Apparel boutiques'],['gift','Gift & home shops'],['book-open','Bookshops'],['wrench','Hardware stores'],['coffee','Cafés with retail'],['leaf','Garden centres'],['shopping-bag','Concept stores'],['store','Outdoor shops'],['sparkles','Beauty counters']];
?>
<section class="hero">
<div class="hero-glow" aria-hidden="true"></div>
<div class="wrap hero-grid">
<div class="hero-copy">
    <p class="pill reveal"><span class="pill-dot"></span>Inventory forecasting for small retailers</p>
    <h1 class="split"><span class="w" style="--i:0">Never</span> <span class="w" style="--i:1">guess</span> <span class="w" style="--i:2">a</span> <span class="w hl" style="--i:3">reorder</span> <span class="w" style="--i:4">again.</span></h1>
    <p class="lede reveal" style="--d:3">Shelfvio reads your weekly sales, forecasts demand for every product and tells you what to order, how much and by when. Your team turns the list into purchase orders in a few clicks.</p>
    <div class="cta-row reveal" style="--d:4">
        <a class="btn big magnetic" href="<?=esc_url(svp_url('signup'))?>">Start free trial<?=svt_icon('arrow-right',18)?></a>
        <a class="btn big ghost" href="<?=esc_url(svp_url('demo'))?>"><?=svt_icon('play',17)?>Explore the demo</a>
    </div>
    <ul class="ticks reveal" style="--d:5">
        <li><?=svt_icon('check',16)?>Free for 40 products</li>
        <li><?=svt_icon('check',16)?>14-day Growth trial</li>
        <li><?=svt_icon('check',16)?>No card needed</li>
    </ul>
</div>

<div class="stage" data-parallax>
    <img class="float f1" data-depth="28" src="<?=esc_url(svt_asset('sneaker.webp'))?>" width="595" height="515" alt="">
    <img class="float f2" data-depth="-22" src="<?=esc_url(svt_asset('headphones.webp'))?>" width="536" height="581" alt="">
    <img class="float f3" data-depth="18" src="<?=esc_url(svt_asset('bottle.webp'))?>" width="439" height="606" alt="">
    <img class="float f4" data-depth="-14" src="<?=esc_url(svt_asset('box.webp'))?>" width="527" height="571" alt="">
    <div class="window tilt" aria-label="Example Shelfvio dashboard" role="img">
        <div class="win-bar"><i></i><i></i><i></i><span>Dashboard · Wrenfield Goods</span></div>
        <div class="win-body">
            <div class="kpis">
                <div class="kpi"><span>At risk</span><b data-count="4">0</b><em class="bad"><?=svt_icon('trending-up',13)?>2 this week</em></div>
                <div class="kpi"><span>Reorder value</span><b data-count="2840" data-prefix="$">$0</b><em>3 suppliers</em></div>
                <div class="kpi"><span>Accuracy</span><b data-count="87" data-suffix="%">0%</b><em class="good"><?=svt_icon('trending-up',13)?>4 pts</em></div>
            </div>
            <div class="chart-card">
                <div class="chart-head"><b>Units sold per week</b><span class="legend"><i class="lh"></i>Sold<i class="lf"></i>Forecast</span></div>
                <?=svt_chart($hist,$fc,$band,['w'=>560,'h'=>200,'label'=>'Example chart: weekly units sold, rising, with an 8-week forecast'])?>
            </div>
            <ul class="risk-list">
                <li style="--d:0"><img src="<?=esc_url(svt_asset('bottle.webp'))?>" alt="" width="30" height="40"><span><b>Insulated bottle</b><small>Runs out in 6 days</small></span><em class="tag danger">Order 48</em></li>
                <li style="--d:1"><img src="<?=esc_url(svt_asset('sneaker.webp'))?>" alt="" width="40" height="35"><span><b>Canvas sneaker</b><small>At reorder point</small></span><em class="tag warn">Order 24</em></li>
                <li style="--d:2"><img src="<?=esc_url(svt_asset('headphones.webp'))?>" alt="" width="34" height="37"><span><b>Over-ear headphones</b><small>Out of stock</small></span><em class="tag danger">PO sent</em></li>
            </ul>
        </div>
    </div>
    <div class="toast" aria-hidden="true"><?=svt_icon('bell-ring',18)?><span><b>PO-1045 approved</b><small>Copperleaf Wholesale · 96 units</small></span></div>
</div>
</div>
</section>

<section class="marquee" aria-label="Built for independent shops">
<div class="marquee-track">
<?php for($r=0;$r<2;$r++):foreach($types as [$icon,$label]):?><span<?=$r?' aria-hidden="true"':''?>><?=svt_icon($icon,20)?><?=esc_html($label)?></span><?php endforeach;endfor?>
</div>
</section>

<section class="section">
<div class="wrap">
<div class="section-head reveal">
    <p class="eyebrow">Why shops switch</p>
    <h2>Your POS tells you what sold.<br><span class="grad">Shelfvio tells you what to order.</span></h2>
</div>
<div class="cards3">
    <article class="card tilt reveal" style="--d:0"><span class="ic violet"><?=svt_icon('trending-up',24)?></span><h3>Forecasts that follow the trend</h3><p>Damped trend smoothing on up to 26 weeks of sales. Growing products get bigger orders without assuming growth lasts forever.</p></article>
    <article class="card tilt reveal" style="--d:1"><span class="ic orange"><?=svt_icon('bell-ring',24)?></span><h3>Alerts before the shelf is empty</h3><p>Stockout risk is measured against each supplier's lead time, so you hear about it while there is still time to order.</p></article>
    <article class="card tilt reveal" style="--d:2"><span class="ic mint"><?=svt_icon('clipboard-check',24)?></span><h3>Orders your team can approve</h3><p>Suggestions become draft purchase orders grouped by supplier. Managers approve, clerks receive, stock updates itself.</p></article>
</div>
</div>
</section>

<section class="section steps-section" id="how">
<div class="wrap steps-grid">
<div class="steps">
    <div class="section-head left reveal"><p class="eyebrow">How it works</p><h2>From sales export to purchase order in four steps</h2></div>
    <?php $steps=[
        ['upload','Bring in your products','Paste a CSV from your POS with SKU, stock, lead time, cost, supplier and weekly sales. Or start with example products.'],
        ['trending-up','Get a forecast for every SKU','Each product gets a weekly forecast, a reorder point and safety stock set by the service level you choose.'],
        ['package-plus','Pick what to reorder','The reorder list shows suggested quantities, rounded to case packs. Tick the ones you agree with.'],
        ['package-check','Approve, send and receive','Drafts become orders per supplier. Receiving a delivery adds it to stock and the forecast moves on.'],
    ];
    foreach($steps as $i=>[$icon,$t,$p]):?>
    <article class="step" data-step="<?=$i?>">
        <span class="step-n"><?=svt_icon($icon,20)?></span>
        <div><h3><?=esc_html($t)?></h3><p><?=esc_html($p)?></p></div>
    </article>
    <?php endforeach?>
</div>
<div class="step-visual" aria-hidden="true">
    <div class="sv-card">
        <div class="pane" data-pane="0">
            <div class="csv">
                <div class="csv-row head"><span>sku</span><span>name</span><span>stock</span><span>lead</span></div>
                <?php foreach([['FW-CLT','Canvas sneaker','9','28'],['HG-IB7','Insulated bottle','21','14'],['EL-OEH','Headphones','0','21'],['HG-KGB','Gift box, medium','80','10'],['ST-DGN','Notebook A5','64','10']] as $i=>$r):?>
                <div class="csv-row" style="--d:<?=$i?>"><?php foreach($r as $c):?><span><?=esc_html($c)?></span><?php endforeach?></div>
                <?php endforeach?>
            </div>
            <p class="pane-cap"><?=svt_icon('check-circle',16)?>5 products imported</p>
        </div>
        <div class="pane" data-pane="1">
            <?=svt_chart([22,25,21,27,30,26,31,33],[34,35,36,37],[3,4,5,6],['w'=>420,'h'=>190,'label'=>'Example product forecast'])?>
            <div class="mini-stats"><span>Reorder point <b>41</b></span><span>Safety stock <b>12</b></span><span>Cover <b>9 days</b></span></div>
        </div>
        <div class="pane" data-pane="2">
            <ul class="pick">
                <?php foreach([['Insulated bottle','48','danger'],['Canvas sneaker','24','warn'],['Hand cream','48','warn'],['Gift box, medium','150','warn']] as $i=>[$n,$q,$t]):?>
                <li style="--d:<?=$i?>"><span class="box"><?=svt_icon('check',14)?></span><b><?=esc_html($n)?></b><em class="tag <?=$t?>"><?=esc_html($q)?> units</em></li>
                <?php endforeach?>
            </ul>
        </div>
        <div class="pane" data-pane="3">
            <div class="pipeline">
                <?php foreach(['Draft','Approved','Sent','Received'] as $i=>$s):?><span style="--d:<?=$i?>"><i><?=svt_icon('check',14)?></i><?=$s?></span><?php endforeach?>
            </div>
            <div class="po"><b>PO-1046 · Copperleaf Wholesale</b><span>96 units · $412.80</span><span class="tag good">Stock updated</span></div>
        </div>
    </div>
</div>
</div>
</section>

<section class="section tint">
<div class="wrap">
<div class="section-head reveal"><p class="eyebrow">Inside the workspace</p><h2>Everything a small shop needs to plan stock. Nothing it doesn't.</h2></div>
<div class="tabs reveal" data-tabs>
    <div class="tab-list" role="tablist" aria-label="Product areas">
        <?php foreach([['layout-dashboard','Dashboard'],['bell','Alerts'],['clipboard-check','Purchase orders'],['users','Team & roles']] as $i=>[$ic,$l]):?>
        <button role="tab" id="tab-<?=$i?>" aria-controls="panel-<?=$i?>" aria-selected="<?=$i?'false':'true'?>" tabindex="<?=$i?'-1':'0'?>"><?=svt_icon($ic,18)?><?=esc_html($l)?></button>
        <?php endforeach?>
        <span class="tab-ink" aria-hidden="true"></span>
    </div>
    <div class="tab-panel" role="tabpanel" id="panel-0" aria-labelledby="tab-0">
        <div class="panel-copy"><h3>One screen for Monday morning</h3><p>Products at risk, the value of everything you should reorder, forecast accuracy and what your team did this week.</p><a class="text-link" href="<?=esc_url(svp_url('demo'))?>">Open the demo dashboard<?=svt_icon('arrow-right',16)?></a></div>
        <div class="panel-ui"><div class="bars"><?php foreach([40,62,48,75,58,90,70,96,84,100] as $i=>$b):?><i style="--h:<?=$b?>%;--d:<?=$i?>"></i><?php endforeach?></div><div class="kpi-row"><span><b>18</b>products</span><span><b>4</b>at risk</span><span><b>$2,840</b>to reorder</span></div></div>
    </div>
    <div class="tab-panel" role="tabpanel" id="panel-1" aria-labelledby="tab-1" hidden>
        <div class="panel-copy"><h3>Alerts that respect lead times</h3><p>Out of stock, stockout risk, reorder now, overstock, late deliveries and stale counts. Snooze what you have handled. Growth and Pro email a daily digest.</p></div>
        <div class="panel-ui alerts-ui">
            <?php foreach([['danger','Insulated bottle','Runs out in 6 days, lead time 14'],['warn','Gift box, medium','At reorder point of 120'],['info','Linen tote','168 days of cover'],['muted','PO-1043','Expected Dec 2, not received']] as $i=>[$t,$a,$b]):?>
            <div class="alert-row <?=$t?>" style="--d:<?=$i?>"><i></i><span><b><?=esc_html($a)?></b><small><?=esc_html($b)?></small></span></div>
            <?php endforeach?>
        </div>
    </div>
    <div class="tab-panel" role="tabpanel" id="panel-2" aria-labelledby="tab-2" hidden>
        <div class="panel-copy"><h3>Purchase orders with an approval step</h3><p>Draft, approve, send, receive. Each step is logged with who did it, and Starter keeps up to three orders open at once.</p></div>
        <div class="panel-ui"><div class="pipeline big"><?php foreach(['Draft','Approved','Sent','Received'] as $i=>$s):?><span style="--d:<?=$i?>"><i><?=svt_icon('check',14)?></i><?=$s?></span><?php endforeach?></div></div>
    </div>
    <div class="tab-panel" role="tabpanel" id="panel-3" aria-labelledby="tab-3" hidden>
        <div class="panel-copy"><h3>Three roles, clear limits</h3><p>Owners handle billing and the team. Managers plan and approve. Clerks log sales, count shelves and receive deliveries.</p><a class="text-link" href="<?=esc_url(svp_url('pricing'))?>#roles">See every permission<?=svt_icon('arrow-right',16)?></a></div>
        <div class="panel-ui roles-ui">
            <?php foreach(SVP_ROLES as $k=>$l):?><div class="role-card" style="--d:<?=array_search($k,array_keys(SVP_ROLES))?>"><?=svt_avatar($l,40)?><b><?=esc_html($l)?></b><small><?=esc_html(SVP_ROLE_NOTES[$k])?></small></div><?php endforeach?>
        </div>
    </div>
</div>
</div>
</section>

<section class="section">
<div class="wrap stats">
    <div class="stat reveal" style="--d:0"><b data-count="26">0</b><span>weeks of sales behind each forecast</span></div>
    <div class="stat reveal" style="--d:1"><b data-count="40">0</b><span>products free, for as long as you like</span></div>
    <div class="stat reveal" style="--d:2"><b data-count="14">0</b><span>days of Growth free on every new workspace</span></div>
    <div class="stat reveal" style="--d:3"><b data-count="25">0</b><span>minute setup call, free, with a planner</span></div>
</div>
</section>

<section class="section calc-teaser">
<div class="wrap split-2">
<div class="reveal">
    <p class="eyebrow">Free tool</p>
    <h2>How low should stock go before you reorder?</h2>
    <p class="lede">Enter weekly sales, lead time and the service level you want. The calculator shows your reorder point, safety stock and a stock curve, with the formulas explained.</p>
    <a class="btn big magnetic" href="<?=esc_url(svp_url('reorder-point-calculator'))?>"><?=svt_icon('calculator',18)?>Open the calculator</a>
</div>
<div class="saw reveal" style="--d:2" aria-hidden="true">
    <svg viewBox="0 0 520 240"><line class="grid" x1="20" x2="500" y1="170" y2="170"/><text class="axis" x="500" y="162" text-anchor="end">Reorder point</text>
    <path class="saw-line draw" pathLength="1" d="M20 40 L120 175 L125 40 L225 175 L230 40 L330 175 L335 40 L435 175 L440 40 L500 120"/>
    <line class="safety" x1="20" x2="500" y1="205" y2="205"/><text class="axis" x="500" y="225" text-anchor="end">Safety stock</text></svg>
</div>
</div>
</section>

<?php if($reviews):$sample=(bool)svp_meta($reviews[0],'sample');?>
<section class="section tint">
<div class="wrap">
<div class="section-head reveal"><p class="eyebrow">Reviews</p><h2>Shop owners on planning with Shelfvio</h2><?php if($sample):?><p class="muted small">Illustrative reviews from the demo data.</p><?php endif?></div>
<div class="review-rail" data-rail>
<?php foreach($reviews as $i=>$r):?>
<figure class="review reveal" style="--d:<?=$i%3?>">
    <?=svt_stars((int)svp_meta($r,'rating'))?>
    <blockquote><h3><?=esc_html($r->post_title)?></h3><p><?=esc_html($r->post_content)?></p></blockquote>
    <figcaption><?=svt_avatar(svp_meta($r,'store'))?><span><b><?=esc_html(svp_meta($r,'store'))?></b><small><?=esc_html(svp_meta($r,'role').' · '.svp_meta($r,'store_type'))?></small></span></figcaption>
</figure>
<?php endforeach?>
</div>
<p class="center"><a class="text-link" href="<?=esc_url(svp_url('reviews'))?>">Read all reviews<?=svt_icon('arrow-right',16)?></a></p>
</div>
</section>
<?php endif?>

<section class="section">
<div class="wrap">
<div class="section-head reveal"><p class="eyebrow">Pricing</p><h2>Start free. Upgrade when the catalogue grows.</h2></div>
<div class="plans mini">
<?php foreach(SVP_PLANS as $k=>$p):?>
<article class="plan reveal<?=$k==='growth'?' featured':''?>" style="--d:<?=array_search($k,array_keys(SVP_PLANS))?>">
    <?php if($k==='growth'):?><span class="ribbon">Most shops pick this</span><?php endif?>
    <h3><?=esc_html($p['name'])?></h3>
    <p class="price"><b><?=$p['month']?'$'.$p['month']:'Free'?></b><?php if($p['month']):?><span>/month</span><?php endif?></p>
    <p class="muted"><?=esc_html($p['blurb'])?></p>
    <ul><li><?=svt_icon('check',16)?><?=svp_num($p['skus'])?> products</li><li><?=svt_icon('check',16)?><?=$p['seats']?> teammates</li><li><?=svt_icon('check',16)?><?=$p['horizon']?>-week forecast</li></ul>
</article>
<?php endforeach?>
</div>
<p class="center"><a class="btn ghost" href="<?=esc_url(svp_url('pricing'))?>">Compare plans in detail<?=svt_icon('arrow-right',16)?></a></p>
</div>
</section>

<section class="section">
<div class="wrap">
<div class="section-head reveal"><p class="eyebrow">Compare</p><h2>Still on a spreadsheet? See what changes.</h2></div>
<div class="cards3">
<?php foreach([['shelfvio-vs-spreadsheets','file-spreadsheet','Shelfvio vs spreadsheets','Keep the flexibility, lose the Sunday-night formulas.'],['shelfvio-vs-pos-reports','store','Shelfvio vs POS reports','Low-stock reports look back. Forecasts look ahead.'],['shelfvio-vs-erp','boxes','Shelfvio vs an ERP','Forecasting without a six-month rollout.']] as $i=>[$slug,$ic,$t,$p]):?>
<a class="card link-card tilt reveal" style="--d:<?=$i?>" href="<?=esc_url(svp_url($slug))?>"><span class="ic violet"><?=svt_icon($ic,22)?></span><h3><?=esc_html($t)?></h3><p><?=esc_html($p)?></p><span class="go"><?=svt_icon('arrow-up-right',20)?></span></a>
<?php endforeach?>
</div>
</div>
</section>
