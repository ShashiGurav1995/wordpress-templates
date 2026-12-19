<?php defined('ABSPATH') || exit;
$rows=[
    'Collect'=>[
        ['Responses each month','150','2,500','15,000'],
        ['NPS and CSAT survey links','1','Unlimited','Unlimited'],
        ['Pre-filled score buttons for emails','✓','✓','✓'],
        ['Add feedback by hand','✓','✓','✓'],
        ['CSV import of reviews and comment cards','','✓','✓'],
        ['Your color on survey pages, no Chimewell footer','','','✓'],
    ],
    'Understand'=>[
        ['Automatic sentiment and topic tags','✓','✓','✓'],
        ['Editable topics and keywords','✓','✓','✓'],
        ['Dashboard: NPS, CSAT, sentiment, topics, locations','✓','✓','✓'],
        ['Filters and saved views','✓','✓','✓'],
        ['CSV export','','✓','✓'],
    ],
    'Act'=>[
        ['Assign, note, reply and close','✓','✓','✓'],
        ['Triage board with drag and drop','✓','✓','✓'],
        ['Alert rules','2','20','Unlimited'],
        ['Alerts by email as well as in the app','','✓','✓'],
    ],
    'Team'=>[
        ['Teammates','3','10','30'],
        ['Five roles with fixed permissions','✓','✓','✓'],
        ['Support','Email','Email','Priority'],
    ],
];
?>
<section class="wrap page-pad">
    <header class="sec-head center page-head">
        <p class="eyebrow" data-reveal>Pricing</p>
        <h1 class="h-page"><?=cwt_words('Simple pricing for *every comment* you get')?></h1>
        <p class="lead" data-reveal>Pay per workspace, not per person. Every plan includes the dashboard, automatic tagging and replies. Prices in US dollars.</p>
        <?php cwt_cycle_toggle()?>
    </header>
    <?php cwt_plan_cards()?>
</section>

<section class="wrap section narrow-wide">
    <div class="calc" data-plan-calc data-reveal>
        <div>
            <p class="eyebrow">Which plan fits?</p>
            <h2 class="h-sub">Work out your monthly responses</h2>
            <p>Most businesses hear back from 2% to 8% of customers they ask. Move the sliders to match yours.</p>
        </div>
        <div class="calc-form">
            <label>Customers you serve a day, per location <output data-out="cust">120</output><input type="range" min="5" max="1000" step="5" value="120" data-in="cust"></label>
            <label>Locations or channels <output data-out="loc">2</output><input type="range" min="1" max="20" value="2" data-in="loc"></label>
            <label>Share you ask for feedback <output data-out="ask">50%</output><input type="range" min="5" max="100" step="5" value="50" data-in="ask"></label>
            <label>Share who answer <output data-out="rate">4%</output><input type="range" min="1" max="25" value="4" data-in="rate"></label>
            <label>Teammates who'll log in <output data-out="seats">4</output><input type="range" min="1" max="30" value="4" data-in="seats"></label>
        </div>
        <div class="calc-out" aria-live="polite">
            <p><b data-calc-n>2,880</b> responses a month</p>
            <p class="calc-plan">Pick <b data-calc-plan>Scale</b> <span data-calc-price></span></p>
            <p class="small" data-calc-why></p>
        </div>
    </div>
</section>

<section class="wrap section">
    <h2 class="h-sec center" data-reveal>Compare plans</h2>
    <div class="table-wrap" data-reveal>
        <table class="compare-table plans-table">
            <thead><tr><th scope="col">Feature</th><?php foreach(CW_PLANS as $k=>$p):?><th scope="col" class="<?=$k==='growth'?'hl':''?>"><?=esc_html($p['name'])?><small><?=$p['price']?'$'.(int)$p['price'].'/mo':'Free'?></small></th><?php endforeach?></tr></thead>
            <?php foreach($rows as $group=>$list):?>
            <tbody>
                <tr class="grp"><th colspan="4" scope="rowgroup"><?=esc_html($group)?></th></tr>
                <?php foreach($list as $r):?>
                <tr><th scope="row"><?=esc_html($r[0])?></th><?php for($i=1;$i<=3;$i++):?><td class="<?=$i===2?'hl':''?>"><?=$r[$i]==='✓'?cwt_check(true):($r[$i]===''?cwt_check(false):esc_html($r[$i]))?></td><?php endfor?></tr>
                <?php endforeach?>
            </tbody>
            <?php endforeach?>
        </table>
    </div>
</section>

<section class="wrap section narrow">
    <header class="sec-head center" data-reveal><p class="eyebrow">Billing questions</p><h2 class="h-sec">Frequently asked</h2></header>
    <div class="faq">
        <?php foreach(CWT_FAQ as $f):?>
            <details data-reveal><summary><?=esc_html($f[0])?><?=cwt_icon('chevron-down',18)?></summary><p><?=esc_html($f[1])?></p></details>
        <?php endforeach?>
    </div>
    <p class="center" data-reveal>Still deciding? <a href="<?=esc_url(cw_url('book-a-demo'))?>">Book a 25-minute demo</a> or <a href="<?=esc_url(cw_url('compare'))?>">see how Chimewell compares</a>.</p>
</section>
