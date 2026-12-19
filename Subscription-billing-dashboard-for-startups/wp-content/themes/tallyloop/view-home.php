<?php defined('ABSPATH') || exit;
// The renewal ring: twelve monthly segments drawn as arcs around one centre.
$months=[];
$m=new DateTimeImmutable('first day of this month');
for($i=11;$i>=0;$i--)$months[]=$m->modify("-$i months")->format('M');
$arc=function($i,$r=124,$c=160){
    $a0=deg2rad(-90+$i*30+2.2);$a1=deg2rad(-90+$i*30+27.8);
    $p=fn($a)=>round($c+$r*cos($a),2).' '.round($c+$r*sin($a),2);
    return 'M'.$p($a0).' A'.$r.' '.$r.' 0 0 1 '.$p($a1);
};
$receipts=[
    ['INV-1182','Fernhill Studio','$180.00','paid'],
    ['INV-1183','Kestrel Robotics','$4,800.00','paid'],
    ['INV-1184','Orchard & Vale','$60.00','failed'],
    ['INV-1185','Juniper Dental Group','$359.10','paid'],
];
// MRR movement for the "why it moved" chart: [label, amount, kind].
$water=[['Start of month',44960,'base'],['New',2840,'new'],['Expansion',1630,'expansion'],['Contraction',-410,'contraction'],['Churn',-810,'churn'],['End of month',48210,'base']];
// The axis starts at $40,000 so the month's movements are visible next to the totals; the chart says so.
$wmin=40000;$wmax=50000;
$board=[
    'trialing'=>[['Tandem Bikes','Team x4','$48','Trial ends Fri','t1']],
    'active'=>[['Kestrel Robotics','Team yearly x40','$400','Renews Mar 3',''],['Larkspur Health','Business','$399','Renews tomorrow','r1']],
    'past_due'=>[['Orchard & Vale','Team x5','$60','Retry on day 5','p1'],['Northfield Vet','Team x5','$60','Last retry tomorrow','p2']],
    'paused'=>[['Saltmarsh Media','Team x6','$0','Paused 25 days','']],
    'canceled'=>[],
];
$roles_matrix=['view','sub.manage','export','invoice.void','catalog.edit','team.manage','billing.manage'];
?>
<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <h1 class="h-hero">Subscription billing that renews, collects and explains itself.</h1>
            <p class="lead">Tallyloop runs billing for startups: it renews every plan on time, sends the invoice, retries cards that fail, and shows you exactly why MRR moved this month. For teams past the spreadsheet and nowhere near an enterprise billing project.</p>
            <p class="actions">
                <a class="btn primary big magnet" href="<?=esc_url(tl_url('signup'))?>">Start free</a>
                <a class="btn ghost big" href="<?=esc_url(tl_url('book-a-demo'))?>"><?=tlt_icon('calendar',19)?>Book a demo</a>
            </p>
            <p class="fine-print"><?=tlt_icon('shield-check',17)?>Free up to 50 subscriptions. Flat pricing, never a cut of your revenue.</p>
        </div>
        <div class="ring-stage" data-ring>
            <svg class="ring" viewBox="0 0 320 320" role="img" aria-label="A year of monthly renewals filling in, with monthly recurring revenue of $48,210 in the centre">
                <circle class="ring-track" cx="160" cy="160" r="124"/>
                <?php foreach($months as $i=>$label):
                    $a=deg2rad(-90+$i*30+15);?>
                    <path class="seg" d="<?=esc_attr($arc($i))?>" data-seg="<?=$i?>" pathLength="1"/>
                    <text class="seg-label" x="<?=round(160+152*cos($a),1)?>" y="<?=round(160+152*sin($a)+4,1)?>"><?=esc_html($label)?></text>
                <?php endforeach?>
                <circle class="ring-dot" r="9" cx="160" cy="36" data-ring-dot/>
            </svg>
            <div class="ring-core">
                <span>MRR</span>
                <b data-ring-mrr>$48,210</b>
                <em data-ring-delta><?=tlt_icon('trending-up',16)?>+$3,250 this month</em>
            </div>
            <ol class="receipts" aria-label="Tonight's renewals">
                <?php foreach($receipts as $i=>[$num,$who,$amt,$state]):?>
                <li class="receipt r-<?=$state?>" data-receipt="<?=$state?>" style="--i:<?=$i?>">
                    <span class="r-num"><?=esc_html($num)?></span>
                    <b><?=esc_html($who)?></b>
                    <span class="r-amt"><?=esc_html($amt)?></span>
                    <span class="r-state" data-receipt-state><?=$state==='paid'?'Paid':'Recovered on retry'?></span>
                </li>
                <?php endforeach?>
            </ol>
        </div>
    </div>
</section>

<section class="strip">
    <div class="wrap strip-row">
        <p>Starter plans ready for</p>
        <ul><?php foreach(TL_MODELS as [$label,$icon]):?><li><?=tlt_icon($icon,18)?><?=esc_html($label)?></li><?php endforeach?></ul>
    </div>
</section>

<section class="sec loop-sec" id="loop">
    <div class="wrap loop-grid">
        <div class="loop-sticky">
            <div class="loop-dial" data-dial data-stage="1">
                <svg viewBox="0 0 240 240" aria-hidden="true">
                    <circle cx="120" cy="120" r="96" class="dial-track"/>
                    <circle cx="120" cy="120" r="96" class="dial-fill" pathLength="100"/>
                    <?php foreach([0,72,144,216,288] as $k=>$deg): $r=deg2rad($deg-90);?>
                    <g class="dial-node" data-node="<?=$k+1?>" transform="translate(<?=round(120+96*cos($r),1)?> <?=round(120+96*sin($r),1)?>)"><circle r="15"/><text y="5"><?=$k+1?></text></g>
                    <?php endforeach?>
                </svg>
                <div class="dial-card" aria-live="polite">
                    <b data-dial-title>Renew</b>
                    <span data-dial-text>Fernhill Studio, Team x15 renews today</span>
                </div>
            </div>
        </div>
        <div class="loop-steps">
            <h2 class="h-sec">One renewal, five steps, no one chasing it.</h2>
            <p class="lead">Every night Tallyloop walks each subscription that's due through the same loop. You only hear about the ones that need a person.</p>
            <ol class="steps">
                <li data-step="1" data-title="Renew" data-text="Fernhill Studio, Team x15 renews today"><h3>Renew on the right day</h3><p>Monthly and yearly plans renew on their own anniversary. Trials convert to paid on the day they end, with an alert three days before.</p></li>
                <li data-step="2" data-title="Invoice" data-text="INV-1182 for $180.00 issued"><h3>Send the invoice</h3><p>Each renewal gets a numbered invoice with your tax rate, discounts and a private page the customer can pay from.</p></li>
                <li data-step="3" data-title="Collect" data-text="Card charged, invoice paid"><h3>Collect the payment</h3><p>Cards on file are charged straight away. Customers without one get the invoice by email and pay through the link.</p></li>
                <li data-step="4" data-title="Retry" data-text="Declined. Retrying on day 3, 5 and 7"><h3>Retry when it fails</h3><p>A declined card moves the subscription to past due. Tallyloop retries on the days you choose and emails a pay link each time.</p></li>
                <li data-step="5" data-title="Recover or let go" data-text="Recovered $60.00 on the second retry"><h3>Recover it, or let it go cleanly</h3><p>Most failures recover. The ones that don't are canceled after the last try and counted as involuntary churn, so your churn number stays honest.</p></li>
            </ol>
        </div>
    </div>
</section>

<section class="sec why-sec">
    <div class="wrap">
        <div class="sec-head">
            <h2 class="h-sec">See why MRR moved, not just where it ended.</h2>
            <p class="lead">Every start, upgrade, downgrade, pause and cancellation is recorded as a movement on the day it happens. Your dashboard adds them up for any month, so board updates take minutes.</p>
        </div>
        <div class="water" data-water role="img" aria-label="MRR went from $44,960 to $48,210: $2,840 new, $1,630 expansion, minus $410 contraction, minus $810 churn">
            <?php $run=0; foreach($water as $i=>[$label,$amt,$kind]):
                if($kind==='base'){$bottom=$wmin;$height=$amt-$wmin;$run=$amt;}
                elseif($amt>=0){$bottom=$run;$height=$amt;$run+=$amt;}
                else{$run+=$amt;$bottom=$run;$height=-$amt;}
                $span=$wmax-$wmin;?>
            <div class="w-col w-<?=$kind?>" style="--b:<?=round(($bottom-$wmin)/$span*100,2)?>%;--h:<?=round($height/$span*100,2)?>%;--i:<?=$i?>">
                <i></i>
                <b><?=$kind==='base'?'$'.number_format($amt):($amt>0?'+':'−').'$'.number_format(abs($amt))?></b>
                <span><?=esc_html($label)?></span>
            </div>
            <?php endforeach?>
        </div>
        <p class="fine">The scale starts at $40,000 so the month's movements are visible next to the totals.</p>
        <ul class="metric-row">
            <li><b>2.1%</b><span>Customer churn, last 30 days</span></li>
            <li><b>$412</b><span>Average revenue per account</span></li>
            <li><b>101.8%</b><span>Net revenue retention</span></li>
            <li><b>$1,140</b><span>Recovered from failed cards</span></li>
        </ul>
    </div>
</section>

<section class="sec board-sec">
    <div class="wrap">
        <div class="sec-head row">
            <div>
                <h2 class="h-sec">Every subscription on one board.</h2>
                <p class="lead">Trials, active plans, past-due accounts, pauses and cancellations, each in its own column. Run tonight's billing and watch the cards move.</p>
            </div>
            <button class="btn primary" type="button" data-board-run><?=tlt_icon('play',18)?><span>Run tonight's billing</span></button>
        </div>
        <div class="demo-board" data-board>
            <?php foreach($board as $state=>$cards):?>
            <div class="bcol" data-col="<?=$state?>">
                <h3><?=tlt_status($state)?><span data-count><?=count($cards)?></span></h3>
                <div class="bcards">
                <?php foreach($cards as [$who,$plan,$mrr,$note,$key]):?>
                    <div class="bcard" data-card="<?=esc_attr($key)?>">
                        <b><?=esc_html($who)?></b>
                        <span><?=esc_html($plan)?></span>
                        <span class="bc-foot"><em><?=esc_html($mrr)?>/mo</em><small data-note><?=esc_html($note)?></small></span>
                    </div>
                <?php endforeach?>
                </div>
            </div>
            <?php endforeach?>
        </div>
        <p class="board-log" aria-live="polite" data-board-log></p>
    </div>
</section>

<section class="sec auto-sec">
    <div class="wrap auto-grid">
        <div>
            <h2 class="h-sec">Automations you can read out loud.</h2>
            <p class="lead">No flowchart builder. Each rule is one sentence with the parts you can change underlined, and each one runs every night.</p>
            <a class="btn ghost" href="<?=esc_url(tl_url('metrics/failed-payment-recovery-calculator'))?>"><?=tlt_icon('calculator',18)?>What do failed payments cost you?</a>
        </div>
        <ul class="recipes">
            <li class="recipe on"><span class="sw" aria-hidden="true"></span><p>When a payment fails, retry on day <u>3</u>, <u>5</u> and <u>7</u> and email the customer a link to pay.</p></li>
            <li class="recipe on"><span class="sw" aria-hidden="true"></span><p>After the last retry, <u>cancel the subscription</u> and count it as involuntary churn.</p></li>
            <li class="recipe on"><span class="sw" aria-hidden="true"></span><p>When a trial has <u>3 days</u> left, tell the team whether a card is on file.</p></li>
            <li class="recipe on"><span class="sw" aria-hidden="true"></span><p>A week before a yearly plan renews, remind the team who owns the account.</p></li>
        </ul>
    </div>
</section>

<section class="sec roles-sec">
    <div class="wrap roles-grid">
        <figure class="photo-card">
            <img src="<?=esc_url(tlt_asset('photos/cofounders.webp'))?>" width="600" height="400" alt="Two people working side by side on laptops at a wooden table" loading="lazy">
            <figcaption>Photo: Burst, StockSnap (CC0)</figcaption>
        </figure>
        <div>
            <h2 class="h-sec">Made for the four people who touch billing.</h2>
            <p class="lead">Give your support lead enough access to fix a customer's card without letting them change prices. Every permission is checked on the server, not just hidden in the menu.</p>
            <div class="table-scroll">
            <table class="matrix">
                <thead><tr><th scope="col"><span class="sr">Permission</span></th><?php foreach(TL_ROLES as $r):?><th scope="col"><?=esc_html($r[0])?></th><?php endforeach?></tr></thead>
                <tbody>
                <?php foreach($roles_matrix as $perm):?>
                    <tr><th scope="row"><?=esc_html(TL_PERMS[$perm])?></th><?php foreach(TL_ROLES as $r):?><td><?=in_array($perm,$r[2],true)?tlt_icon('check',18,'Yes'):'<span class="dash" aria-label="No">–</span>'?></td><?php endforeach?></tr>
                <?php endforeach?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</section>

<section class="sec pay-sec">
    <div class="wrap pay-grid">
        <div class="mock-invoice" data-stamp>
            <header><span class="mi-brand"><i></i>Quillstack Labs</span><span class="mi-num">INV-1184</span></header>
            <p class="mi-to">Billed to <b>Orchard &amp; Vale</b></p>
            <table><tbody>
                <tr><td>Team, 5 seats (Mar 4 to Apr 4)</td><td>$60.00</td></tr>
                <tr><td>Tax</td><td>$0.00</td></tr>
                <tr class="mi-total"><td>Total due</td><td>$60.00</td></tr>
            </tbody></table>
            <span class="btn primary block mi-pay">Pay $60.00</span>
            <span class="stamp" aria-hidden="true">Paid</span>
        </div>
        <div>
            <h2 class="h-sec">An invoice page customers actually pay from.</h2>
            <p class="lead">Every invoice has a private link with your name, your color and one clear button. Customers who don't want to store a card pay there, and the reminder emails for failed payments point there too.</p>
            <ul class="ticks">
                <li><?=tlt_icon('check',18)?>No login for your customer, no app to install</li>
                <li><?=tlt_icon('check',18)?>Pays the invoice and brings a past-due plan back to active</li>
                <li><?=tlt_icon('check',18)?>Your brand color and invoice footer on Scale</li>
            </ul>
        </div>
    </div>
</section>

<section class="sec price-sec" id="pricing">
    <div class="wrap">
        <div class="sec-head row">
            <div>
                <h2 class="h-sec">Flat pricing. Your revenue stays yours.</h2>
                <p class="lead">Every workspace starts with 14 days of Growth. No card until you choose a plan.</p>
            </div>
            <?php tlt_cycle_toggle()?>
        </div>
        <?php tlt_plan_cards()?>
        <p class="center-link"><a href="<?=esc_url(tl_url('pricing'))?>">Compare every feature and read the billing FAQ</a></p>
    </div>
</section>

<section class="sec calc-sec">
    <div class="wrap">
        <div class="sec-head">
            <h2 class="h-sec">Free calculators for the numbers investors ask about.</h2>
            <p class="lead">Each one shows the formula, a worked example and 2025 benchmarks with sources.</p>
        </div>
        <div class="calc-links">
            <?php foreach(TL_GUIDES as $slug=>$g):?>
            <a href="<?=esc_url(tl_url('metrics/'.$slug))?>"><span class="cl-ico"><?=tlt_icon($g['icon'],22)?></span><b><?=esc_html($g['title'])?></b><span><?=esc_html($g['card'])?></span></a>
            <?php endforeach?>
        </div>
    </div>
</section>

<section class="sec quotes-sec">
    <div class="wrap">
        <div class="sec-head row">
            <h2 class="h-sec">Founders who stopped dreading month end.</h2>
            <a class="btn ghost" href="<?=esc_url(tl_url('reviews'))?>">Read all reviews</a>
        </div>
        <div class="quotes">
            <?php foreach(array_slice(TLT_REVIEWS,0,3) as $i=>[$name,$role,$co,$kind,$city,$quote,$hl]):?>
            <figure class="quote">
                <p class="q-hl"><?=esc_html($hl)?></p>
                <blockquote><p><?=esc_html($quote)?></p></blockquote>
                <figcaption><?=tlt_avatar($name,$i,40)?><span><b><?=esc_html($name)?></b><?=esc_html($role.', '.$co)?></span></figcaption>
            </figure>
            <?php endforeach?>
        </div>
        <p class="fine">Sample reviews written for this template. The people and companies are fictional.</p>
    </div>
</section>

<section class="cta-band">
    <div class="wrap cta-row">
        <img class="cta-mark" src="<?=esc_url(tlt_asset('mark.svg'))?>" width="72" height="72" alt="">
        <div>
            <h2>Set up your first renewal this afternoon.</h2>
            <p>Add your plans, add a customer, and watch the loop run in test mode before you connect payments.</p>
        </div>
        <a class="btn light big" href="<?=esc_url(tl_url('signup'))?>">Start free</a>
    </div>
</section>
