<?php defined('ABSPATH') || exit;
$rows=[
    ['People in the workspace',['Up to 5','Up to 50','Up to 250']],
    ['Leave types with their own allowance and color',['3','Unlimited','Unlimited']],
    ['Leave requests, approvals and balances',[true,true,true]],
    ['Half days, holidays and weekends skipped',[true,true,true]],
    ['Team calendar of who\'s off',[true,true,true]],
    ['Coverage rule: most people off at once',[true,true,true]],
    ['Clock in and out from a phone',[true,true,true]],
    ['Alerts for requests, late starts and missed clock-outs',[true,true,true]],
    ['Managers approve for their own team',[false,true,true]],
    ['Managers see their team\'s timesheets',[false,true,true]],
    ['CSV exports of hours and leave',[false,true,true]],
    ['Shared tablet kiosk with PIN clock-in',[false,false,true]],
    ['Carry unused vacation into next year',[false,false,true]],
    ['Support',['Email','Email, next business day','Priority email and phone']],
];
$calc=[];
foreach(DS_PLANS as $k=>$p)$calc[$k]=['name'=>$p['name'],'month'=>$p['seat'],'year'=>$p['seat_year'],'people'=>$p['people']];
?>
<section class="page-hero center">
    <div class="wrap narrow">
        <p class="eyebrow" data-reveal>Pricing</p>
        <h1 class="h-page" data-words><?=dst_words('Simple per-person pricing for small teams')?></h1>
        <p class="lead" data-reveal style="--d:.3s">Free for up to five people. When you grow, pay only for the people who have joined. Every paid plan starts with a 14-day trial and no card.</p>
        <div data-reveal style="--d:.4s"><?php dst_cycle_toggle()?></div>
    </div>
</section>
<section class="wrap">
    <?php dst_plan_cards()?>
</section>

<section class="wrap calc-sec" data-reveal>
    <div class="calc" data-price-calc="<?=esc_attr(wp_json_encode($calc))?>">
        <div class="calc-in">
            <h2 class="h-sub">What would my team pay?</h2>
            <label class="range-label" for="calc-people">People on your team <output data-calc-people>12</output></label>
            <input type="range" id="calc-people" min="1" max="80" value="12" data-calc-range>
            <div class="calc-cycle"><?php dst_cycle_toggle()?></div>
        </div>
        <div class="calc-out">
            <?php foreach($calc as $k=>$c):?>
            <div class="calc-plan" data-plan="<?=esc_attr($k)?>">
                <span><?=esc_html($c['name'])?></span>
                <b data-calc-total>$0</b>
                <small data-calc-note>a month</small>
            </div>
            <?php endforeach?>
        </div>
    </div>
</section>

<section class="wrap table-sec">
    <h2 class="h-sec center" data-reveal>Compare every plan</h2>
    <div class="table-wrap" data-reveal>
        <table class="ftable">
            <thead><tr><th scope="col"><span class="sr">Feature</span></th><?php foreach(DS_PLANS as $k=>$p):?><th scope="col"<?=$k==='team'?' class="hl"':''?>><?=esc_html($p['name'])?><small><?=$p['seat']?'$'.esc_html(dst_price($p['seat'])).' per person':'Free'?></small></th><?php endforeach?></tr></thead>
            <tbody>
            <?php foreach($rows as [$label,$vals]):?>
                <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $i=>$v):?><td<?=$i===1?' class="hl"':''?>><?=is_bool($v)?dst_check($v):esc_html($v)?></td><?php endforeach?></tr>
            <?php endforeach?>
            </tbody>
        </table>
    </div>
</section>

<section class="wrap narrow faq-sec">
    <h2 class="h-sec center" data-reveal>Billing questions</h2>
    <div class="faq">
        <?php foreach(DST_FAQ as $i=>[$q,$a]):?>
        <details data-reveal style="--d:<?=$i*0.05?>s"<?=$i===0?' open':''?>>
            <summary><?=esc_html($q)?><?=dst_icon('plus',20)?></summary>
            <div class="faq-a"><p><?=esc_html($a)?></p></div>
        </details>
        <?php endforeach?>
    </div>
</section>

<section class="cta-band slim">
    <div class="wrap cta-inner" data-reveal>
        <h2 class="h-sec">Not sure which plan fits?</h2>
        <p>Book 20 minutes and we'll set up your leave types and holidays with you, then tell you honestly which plan you need.</p>
        <div class="hero-cta center"><a class="btn sun lg" href="<?=esc_url(ds_url('book-a-demo'))?>">Book a demo</a><a class="btn on-dark lg" href="<?=esc_url(ds_url('signup'))?>">Start free</a></div>
    </div>
</section>
