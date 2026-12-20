<?php defined('ABSPATH') || exit; ?>
<section class="page-hero">
<div class="hero-glow" aria-hidden="true"></div>
<div class="wrap narrow center">
    <p class="pill reveal"><span class="pill-dot"></span>Free tool</p>
    <h1 class="split"><?=svt_split('Reorder point and safety stock calculator')?></h1>
    <p class="lede reveal" style="--d:3">Find the stock level at which to reorder a product, how much safety stock to keep and how much to order. Works for any shop, no sign-up.</p>
</div>
</section>
<section class="section pt0">
<div class="wrap calc" data-calc>
<form class="panel calc-in reveal" onsubmit="return false">
    <h2>Your product</h2>
    <label>Average units sold per week<input type="number" name="weekly" min="0" step="0.1" value="30"></label>
    <label>Typical week-to-week swing (units)<input type="number" name="sigma" min="0" step="0.1" value="8"><small>Roughly how far a normal week strays from the average. Shelfvio measures this for you.</small></label>
    <label>Lead time (days)<input type="number" name="lead" min="1" max="180" value="14"></label>
    <label>Order every (days)<input type="number" name="cycle" min="1" max="90" value="7"></label>
    <label>Units on hand<input type="number" name="onhand" min="0" value="60"></label>
    <label>Case pack<input type="number" name="pack" min="1" value="6"></label>
    <fieldset class="radios row"><legend>Service level</legend>
    <?php foreach(SVP_SERVICE as $lvl=>$z):?><label class="radio-card small"><input type="radio" name="z" value="<?=$z?>"<?=$lvl===95?' checked':''?>><span><b><?=$lvl?>%</b></span></label><?php endforeach?>
    </fieldset>
</form>
<div class="calc-out reveal" style="--d:2" aria-live="polite">
    <div class="calc-tiles">
        <div class="kpi-card"><p>Reorder point</p><b data-out="rop">0</b><small>units</small></div>
        <div class="kpi-card"><p>Safety stock</p><b data-out="safety">0</b><small>units</small></div>
        <div class="kpi-card"><p>Order now?</p><b data-out="order">0</b><small data-out="ordertext">units</small></div>
        <div class="kpi-card"><p>Days of cover</p><b data-out="cover">0</b><small>at average sales</small></div>
    </div>
    <div class="panel">
        <div class="panel-head"><h2>Stock over the next 10 weeks</h2><span class="legend"><i class="lh"></i>Stock<i class="lr"></i>Reorder point<i class="ls"></i>Safety stock</span></div>
        <svg class="chart calc-chart" viewBox="0 0 640 260" role="img" aria-label="Projected stock level, reorder point and safety stock">
            <line class="grid" x1="40" x2="626" y1="230" y2="230"/>
            <path class="area calc-area" d=""/>
            <path class="line-hist calc-line" d=""/>
            <line class="rop-line" x1="40" x2="626" y1="0" y2="0"/>
            <line class="ss-line" x1="40" x2="626" y1="0" y2="0"/>
            <text class="axis" x="40" y="250">Today</text><text class="axis" x="626" y="250" text-anchor="end">10 weeks</text>
        </svg>
        <p class="explain" data-out="explain"></p>
    </div>
</div>
</div>
</section>
<section class="section tint" id="safety-stock">
<div class="wrap narrow prose">
    <h2 class="reveal">How the reorder point is calculated</h2>
    <p class="reveal">The <b>reorder point</b> is the stock level that should trigger a new order. When you order at that level, the delivery should arrive just as you reach your safety stock.</p>
    <div class="formula reveal">
        <div><b>Reorder point</b><p>= weekly demand × lead time in weeks + safety stock</p></div>
        <div><b>Safety stock</b><p>= z × σ × √(lead time in weeks)</p></div>
        <div><b>Order quantity</b><p>= weekly demand × (lead time + order cycle) in weeks + safety stock − on hand, rounded up to the case pack</p></div>
    </div>
    <h3 class="reveal">Picking a service level</h3>
    <p class="reveal">The z score sets how often you accept running out during a lead time. At 95% (z = 1.65) you will run out in about 1 order cycle in 20. Moving to 98% (z = 2.05) needs about 25% more safety stock. That cash is usually worth it for your best sellers and not for slow or seasonal lines.</p>
    <h3 class="reveal">Why the swing matters more than the average</h3>
    <p class="reveal">Two products that both sell 30 a week need very different safety stock if one sells 28 to 32 and the other 10 to 50. Measure the swing from your own weekly sales, or let Shelfvio measure it from forecast errors for every product.</p>
    <p class="reveal"><a class="btn magnetic" href="<?=esc_url(svp_url('signup'))?>">Calculate this for every product<?=svt_icon('arrow-right',17)?></a></p>
</div>
</section>
<?php svt_faq('Reorder point questions')?>
