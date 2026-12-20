<?php defined('ABSPATH') || exit;
$rows=[
    ['Active vendors',['Up to 15','Up to 200','Unlimited']],
    ['Teammates',['2','10','40']],
    ['Onboarding checklists',['1','Unlimited','Unlimited']],
    ['Private vendor portal, no vendor accounts',[true,true,true]],
    ['Uploads: PDF, photos, Word and Excel',[true,true,true]],
    ['NDAs and codes of conduct signed in the portal',[true,true,true]],
    ['Routing number check, last four digits only stored',[true,true,true]],
    ['Document review with expiry dates',[true,true,true]],
    ['Four roles and two-person approval',[true,true,true]],
    ['In-app alerts',[true,true,true]],
    ['Expiry and follow-up emails to vendors',[false,true,true]],
    ['Kickoff calls booked in the portal',[false,true,true]],
    ['CSV export for accounting software',[false,true,true]],
    ['Your brand color and welcome note in the portal',[false,false,true]],
    ['Support',['Email','Email, next business day','Priority email and phone']],
];
$calc=[];
foreach(VF_PLANS as $k=>$p)$calc[$k]=['name'=>$p['name'],'month'=>$p['price'],'year'=>$p['price_year'],'vendors'=>$p['vendors'],'seats'=>$p['seats'],'packets'=>$p['packets'],'reminders'=>$p['reminders']];
?>
<section class="page-hero center">
    <div class="wrap narrow">
        <p class="eyebrow" data-reveal>Pricing</p>
        <h1 class="h-page" data-words><?=vft_words('One flat price for the workspace. *Vendors are always free.*')?></h1>
        <p class="lead" data-reveal style="--d:.3s">Start free with up to 15 vendors. Upgrade for reminders, kickoff calls and exports. Every workspace gets 14 days of Growth without a card.</p>
        <div data-reveal style="--d:.4s"><?php vft_cycle_toggle()?></div>
    </div>
</section>
<section class="wrap">
    <?php vft_plan_cards()?>
</section>

<section class="wrap calc-sec" data-reveal>
    <div class="calc" data-price-calc="<?=esc_attr(wp_json_encode($calc))?>">
        <div class="calc-in">
            <h2 class="h-sub">Which plan fits?</h2>
            <label class="range-label" for="calc-vendors">Active vendors <output data-calc-vendors>40</output></label>
            <input type="range" id="calc-vendors" min="1" max="400" value="40" data-calc-range="vendors">
            <label class="range-label" for="calc-seats">Teammates who invite or review <output data-calc-seats>4</output></label>
            <input type="range" id="calc-seats" min="1" max="50" value="4" data-calc-range="seats">
            <label class="check"><input type="checkbox" checked data-calc-remind> I want vendors reminded before documents expire</label>
        </div>
        <div class="calc-out" aria-live="polite">
            <p class="calc-pick">Best fit <b data-calc-plan>Growth</b></p>
            <p class="calc-total"><b data-calc-total>$49</b><span data-calc-note>a month, billed monthly</span></p>
            <p class="calc-per" data-calc-per>About $1.23 a vendor each month</p>
            <p class="calc-why" data-calc-why></p>
        </div>
    </div>
</section>

<section class="wrap table-sec">
    <h2 class="h-sec center" data-reveal>Compare every plan</h2>
    <div class="table-wrap" data-reveal>
        <table class="ftable">
            <thead><tr><th scope="col"><span class="sr">Feature</span></th><?php foreach(VF_PLANS as $k=>$p):?><th scope="col"<?=$k==='growth'?' class="hl"':''?>><?=esc_html($p['name'])?><small><?=$p['price']?'$'.esc_html(vft_price($p['price'])).' a month':'Free'?></small></th><?php endforeach?></tr></thead>
            <tbody>
            <?php foreach($rows as [$label,$vals]):?>
                <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $i=>$v):?><td<?=$i===1?' class="hl"':''?>><?=is_bool($v)?vft_check($v):esc_html($v)?></td><?php endforeach?></tr>
            <?php endforeach?>
            </tbody>
        </table>
    </div>
</section>

<section class="wrap narrow faq-sec">
    <h2 class="h-sec center" data-reveal>Questions people ask</h2>
    <div class="faq">
        <?php foreach(VFT_FAQ as $i=>[$q,$a]):?>
        <details data-reveal style="--d:<?=$i*0.05?>s"<?=$i===0?' open':''?>>
            <summary><?=esc_html($q)?><?=vft_icon('plus',20)?></summary>
            <div class="faq-a"><p><?=esc_html($a)?></p></div>
        </details>
        <?php endforeach?>
    </div>
</section>

<section class="cta-band slim">
    <div class="wrap cta-inner" data-reveal>
        <h2 class="h-sec">Not sure which plan you need?</h2>
        <p>Book 25 minutes. We'll build your first checklist with you and tell you plainly whether Starter is enough.</p>
        <p class="actions"><a class="btn wax lg" href="<?=esc_url(vf_url('book-a-demo'))?>">Book a demo</a> <a class="btn on-dark lg" href="<?=esc_url(vf_url('signup'))?>">Start free</a></p>
    </div>
</section>
