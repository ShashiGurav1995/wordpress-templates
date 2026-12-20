<?php
$rows=[
    ['Practitioner calendars',fn($p)=>(string)$p['seats']],
    ['Front-desk and admin logins',fn($p)=>(string)$p['staff']],
    ['Appointments a month',fn($p)=>$p['bookings']?number_format($p['bookings']):'Unlimited'],
    ['Online booking page',fn($p)=>true],
    ['Email confirmations and reminders',fn($p)=>true],
    ['Dashboard and alerts',fn($p)=>true],
    ['Role permissions',fn($p)=>true],
    ['Drag-and-drop calendar',fn($p)=>true],
    ['Approve online requests first',fn($p)=>$p['approval']],
    ['CSV export',fn($p)=>$p['export']],
    ['Priority onboarding help',fn($p)=>$p['seats']>=15],
];
?>
<section class="page-hero">
    <div class="hero-sky soft" aria-hidden="true"><i class="blob b1"></i><i class="blob b3"></i></div>
    <div class="wrap narrow center">
        <p class="eyebrow reveal">Pricing</p>
        <h1 class="split">Simple pricing <em>for clinic scheduling.</em></h1>
        <p class="lede reveal" style="--i:2">One price per clinic, by the number of practitioners who take appointments. Start with a 14-day free trial of the Clinic plan, no card needed.</p>
        <?php require __DIR__.'/part-cycle.php'?>
    </div>
</section>
<section class="section pt0">
    <div class="wrap"><?php require __DIR__.'/part-plans.php'?></div>
</section>

<section class="section">
    <div class="wrap">
        <div class="section-head center"><h2 class="split">Compare <em>the plans.</em></h2></div>
        <div class="table-scroll reveal">
        <table class="compare-table">
            <thead><tr><th scope="col"><span class="sr">Feature</span></th><?php foreach(TL_PLANS as $k=>$p):?><th scope="col" class="<?=$k==='clinic'?'hot':''?>"><?=esc_html($p['label'])?><small>$<?=(int)$p['month']?>/mo</small></th><?php endforeach?></tr></thead>
            <tbody>
            <?php foreach($rows as [$label,$fn]):?>
            <tr><th scope="row"><?=esc_html($label)?></th><?php foreach(TL_PLANS as $k=>$p): $v=$fn($p);?><td class="<?=$k==='clinic'?'hot':''?>"><?php if($v===true):?><span class="yes"><?=tt_icon('check',17)?><span class="sr">Included</span></span><?php elseif($v===false):?><span class="no">—<span class="sr">Not included</span></span><?php else:?><?=esc_html($v)?><?php endif?></td><?php endforeach?></tr>
            <?php endforeach?>
            </tbody>
        </table>
        </div>
    </div>
</section>

<section class="section calc-sec">
    <div class="wrap calc-grid">
        <div>
            <p class="eyebrow reveal">Your numbers</p>
            <h2 class="split">What do missed appointments <em>cost you?</em></h2>
            <p class="reveal" style="--i:2">Move the sliders to match your clinic. This is your own estimate, not a promise: it shows what you'd keep if reminders and online cancellation won back part of today's no-shows.</p>
        </div>
        <form class="calc reveal" data-calc onsubmit="return false">
            <label><span>Appointments a week <output data-out="appts">120</output></span><input type="range" name="appts" min="10" max="600" step="10" value="120"></label>
            <label><span>Average fee <output data-out="fee" data-prefix="$">$70</output></span><input type="range" name="fee" min="20" max="300" step="5" value="70"></label>
            <label><span>No-show rate today <output data-out="rate" data-suffix="%">8%</output></span><input type="range" name="rate" min="1" max="25" step="1" value="8"></label>
            <label><span>Share you'd win back <output data-out="win" data-suffix="%">30%</output></span><input type="range" name="win" min="5" max="80" step="5" value="30"></label>
            <div class="calc-out">
                <p><small>Lost to no-shows a month</small><b data-result="lost">$0</b></p>
                <p class="good"><small>Kept each month</small><b data-result="kept">$0</b></p>
                <p><small>Clinic plan</small><b>$79</b></p>
            </div>
        </form>
    </div>
</section>

<section class="section faq-sec">
    <div class="wrap narrow">
        <div class="section-head center"><p class="eyebrow reveal">Billing questions</p><h2 class="split">Plans, seats <em>and trials.</em></h2></div>
        <?php tt_faq(tt_pricing_faq())?>
    </div>
</section>
