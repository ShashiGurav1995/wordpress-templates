<?php
defined('ABSPATH') || exit;
// The hero pad prices four jobs from the same starter price book every new workspace gets.
$demo_jobs=['interior-painting'=>[300,3000,10],'deck-building'=>[120,600,10],'roof-replacement'=>[1000,4000,50],'fence-installation'=>[40,400,5]];
$demo=[];
foreach($demo_jobs as $key=>[$min,$max,$step]){
    [$name,$label,$unit,$typical]=BW_TEMPLATES[$key];
    $demo[$key]=['name'=>$name,'measure'=>$label,'unit'=>$unit,'min'=>$min,'max'=>$max,'step'=>$step,'typical'=>$typical,'lines'=>bw_catalog_lines($key,1)];
}
$first=array_key_first($demo);
$size=$demo[$first]['typical'];
$lines=bw_catalog_lines($first,$size);
$total=bw_catalog_total($first,$size);
$trade_photos=[
    ['roofer','Roofing','roof-replacement','Roof area in, tear-off, shingles, labor and flashing out.'],
    ['framing','Decks and framing','deck-building','Deck area in, framing, boards and railing out.'],
    ['electrician','Electrical','','Count the lights and the circuit and permit lines add themselves.'],
];
?>
<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <h1 class="h-hero">Measure the job. Bidwren writes the quote.</h1>
            <p class="lead">Enter one measurement and every line is priced from your own rates. Your client signs on their phone and picks a start date, and you see the moment they open it.</p>
            <p class="actions">
                <a class="btn primary big" href="<?=esc_url(bw_url('signup'))?>">Start free</a>
                <a class="btn ghost big" href="<?=esc_url(bw_url('book-a-demo'))?>"><?=bwt_icon('calendar',19)?>Book a 30 minute demo</a>
            </p>
            <p class="fine">Free for one user. 14-day Crew trial, no card.</p>
        </div>

        <div class="pad" data-demo='<?=esc_attr(wp_json_encode($demo))?>' aria-label="Try a quote">
            <div class="pad-top">
                <div>
                    <p class="pad-num">Quote Q-1042</p>
                    <p class="pad-client">For Mei-Ling Choi, 1408 Elm Creek Ln</p>
                </div>
                <span class="status s-draft" data-demo-status>Draft</span>
            </div>
            <div class="pad-controls">
                <label class="field">
                    <span>Job</span>
                    <select data-demo-job>
                        <?php foreach($demo as $key=>$d):?><option value="<?=esc_attr($key)?>"><?=esc_html($d['name'])?></option><?php endforeach?>
                    </select>
                </label>
                <label class="field measure">
                    <span><span data-demo-measure><?=esc_html($demo[$first]['measure'])?></span> <output data-demo-out><?=number_format($size)?> <?=esc_html($demo[$first]['unit'])?></output></span>
                    <input type="range" min="<?=$demo[$first]['min']?>" max="<?=$demo[$first]['max']?>" step="<?=$demo[$first]['step']?>" value="<?=$size?>" data-demo-size aria-label="<?=esc_attr($demo[$first]['measure'])?>">
                    <span class="ruler" aria-hidden="true"></span>
                </label>
            </div>
            <table class="pad-lines">
                <caption class="sr">Quote lines</caption>
                <thead><tr><th scope="col">Line</th><th scope="col">Qty</th><th scope="col">Amount</th></tr></thead>
                <tbody data-demo-lines>
                <?php foreach($lines as $l):?>
                    <tr><td><?=esc_html($l['label'])?></td><td><?=esc_html(number_format($l['qty'],$l['qty']==floor($l['qty'])?0:2).' '.$l['unit'].' at '.bw_money($l['rate']))?></td><td><?=esc_html(bw_money($l['qty']*$l['rate']))?></td></tr>
                <?php endforeach?>
                </tbody>
            </table>
            <div class="pad-foot">
                <p class="pad-total"><span>Before tax</span><b data-demo-total><?=esc_html(bw_money($total,false))?></b></p>
                <button class="btn primary" type="button" data-demo-send><?=bwt_icon('send',18)?>Send to client</button>
            </div>
            <ol class="track" data-demo-track aria-live="polite">
                <li data-t="sent"><?=bwt_icon('send',15)?>Sent</li>
                <li data-t="viewed"><?=bwt_icon('eye',15)?>Opened twice</li>
                <li data-t="accepted"><?=bwt_icon('pen-line',15)?>Signed, starts Tue</li>
            </ol>
            <svg class="signature" viewBox="0 0 220 60" aria-hidden="true"><path d="M8 40c10-22 22-32 26-24 4 9-10 30-4 30s14-24 22-24c6 0-4 22 2 22 7 0 10-16 17-16 5 0 1 14 6 14 8 0 12-20 20-20 6 0 0 18 7 18 9 0 13-12 21-12 6 0 4 9 10 9 10 0 18-8 30-10 12-2 26-2 40 0"/></svg>
        </div>
    </div>
</section>

<section class="trades-band" aria-label="Trades Bidwren is built for">
    <div class="wrap trades-row">
        <?php foreach(BW_TRADES as $key=>[$label,$icon]):?>
            <span><?=bwt_icon($icon,20)?><?=esc_html($label)?></span>
        <?php endforeach?>
    </div>
</section>

<section class="how" id="how">
    <div class="wrap">
        <h2 class="h-sec">From tape measure to signed quote</h2>
        <p class="sec-lead">Most contractors lose jobs in the gap between the site visit and the quote. Bidwren closes it in four steps.</p>
        <div class="how-grid">
            <ol class="steps">
                <li data-step="1">
                    <h3>Measure</h3>
                    <p>Pick a job template and enter the measurement you took on site: wall area, deck area, roof area or fence length.</p>
                </li>
                <li data-step="2">
                    <h3>Price</h3>
                    <p>Every line fills in from your price book, at your rates. Change a quantity, add a custom line or a discount if the job needs it.</p>
                </li>
                <li data-step="3">
                    <h3>Send and track</h3>
                    <p>Your client gets a private link. You get an alert when they open it, and another before it expires so you know when to call.</p>
                </li>
                <li data-step="4">
                    <h3>Sign and book</h3>
                    <p>They type their name to sign and pick a start date from the days you work. The job lands on your dashboard with the deposit due.</p>
                </li>
            </ol>
            <div class="how-stage" aria-hidden="true">
                <div class="mini-quote" data-stage="1">
                    <div class="mq-head"><b>Q-1043</b><span class="status s-draft">Draft</span></div>
                    <div class="mq-measure"><span>Deck area</span><b>320 sq ft</b></div>
                    <ul class="mq-lines">
                        <li><span>Deck framing, footings and ledger</span><b>$3,520</b></li>
                        <li><span>Pressure-treated framing lumber</span><b>$1,440</b></li>
                        <li><span>Composite decking boards</span><b>$4,400</b></li>
                        <li><span>Railing system</span><b>$2,189</b></li>
                        <li><span>Permit and inspection fees</span><b>$250</b></li>
                    </ul>
                    <div class="mq-total"><span>Total with tax</span><b>$12,772</b></div>
                    <div class="mq-sent"><?=bwt_icon('eye',16)?>Elena opened this quote twice today</div>
                    <div class="mq-signed">
                        <span class="mq-sig">Elena Ruiz</span>
                        <span class="mq-date"><?=bwt_icon('calendar-check',18)?>Starts Tue, Apr 14</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="features">
    <div class="wrap">
        <h2 class="h-sec">The parts of quoting you do every week, set up once</h2>
        <div class="tabs" data-tabs>
            <div class="tab-list" role="tablist" aria-label="Features">
                <button role="tab" id="t-book" aria-controls="p-book" aria-selected="true"><?=bwt_icon('book-open',18)?>Price book</button>
                <button role="tab" id="t-tpl" aria-controls="p-tpl" aria-selected="false" tabindex="-1"><?=bwt_icon('ruler',18)?>Job templates</button>
                <button role="tab" id="t-team" aria-controls="p-team" aria-selected="false" tabindex="-1"><?=bwt_icon('users',18)?>Team roles</button>
                <button role="tab" id="t-alerts" aria-controls="p-alerts" aria-selected="false" tabindex="-1"><?=bwt_icon('bell',18)?>Alerts</button>
                <span class="tab-ink" aria-hidden="true"></span>
            </div>
            <div class="tab-panel" role="tabpanel" id="p-book" aria-labelledby="t-book">
                <div class="tp-copy">
                    <h3>Your rates, in one place</h3>
                    <p>Keep labor, materials and fees with a sell rate and your cost. When a supplier raises prices, change one number and every new quote is right.</p>
                    <ul class="ticks"><li><?=bwt_icon('check',17)?>Per square foot, linear foot, hour, day or item</li><li><?=bwt_icon('check',17)?>Margin shown on every quote, never to the client</li><li><?=bwt_icon('check',17)?>Only owners and admins can change rates</li></ul>
                </div>
                <div class="tp-shot">
                    <table class="ui-table">
                        <thead><tr><th>Item</th><th>Unit</th><th>Rate</th><th>Cost</th></tr></thead>
                        <tbody>
                            <?php foreach(['paint_labor','paint','deck_board','shingles','posts'] as $k): [$n,$u,$r,$c]=BW_ITEMS[$k];?>
                            <tr><td><?=esc_html($n)?></td><td><?=esc_html($u)?></td><td><?=esc_html(bw_money($r))?></td><td class="muted"><?=esc_html(bw_money($c))?></td></tr>
                            <?php endforeach?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="tab-panel" role="tabpanel" id="p-tpl" aria-labelledby="t-tpl" hidden>
                <div class="tp-copy">
                    <h3>Templates that know how a job is built</h3>
                    <p>A template lists the items a job uses and how much of each per unit measured: 1.1 square feet of boards per square foot of deck, one permit per job. Bidwren does the multiplication.</p>
                    <ul class="ticks"><li><?=bwt_icon('check',17)?>Starter templates for your trade on day one</li><li><?=bwt_icon('check',17)?>Fixed lines like permits and haul-away</li><li><?=bwt_icon('check',17)?>Waste factors built into the quantity</li></ul>
                </div>
                <div class="tp-shot">
                    <div class="ui-card">
                        <p class="ui-title">Composite deck <span>measured in deck area, sq ft</span></p>
                        <?php foreach(BW_TEMPLATES['deck-building'][4] as $r):?>
                            <p class="ui-row"><span><?=esc_html(BW_ITEMS[$r[0]][0])?></span><b><?=!empty($r[2])?esc_html($r[1].' per job'):esc_html($r[1].' '.BW_ITEMS[$r[0]][1].' per sq ft')?></b></p>
                        <?php endforeach?>
                    </div>
                </div>
            </div>
            <div class="tab-panel" role="tabpanel" id="p-team" aria-labelledby="t-team" hidden>
                <div class="tp-copy">
                    <h3>Everyone quotes, nobody changes your margins</h3>
                    <p>Give each person the role that fits. Estimators build and send their own quotes from the field. Your office sees everything without editing anything.</p>
                    <ul class="ticks"><li><?=bwt_icon('check',17)?>Owner, Admin, Estimator and Viewer roles</li><li><?=bwt_icon('check',17)?>Invite by email, change roles any time</li><li><?=bwt_icon('check',17)?>Only owners see billing</li></ul>
                </div>
                <div class="tp-shot">
                    <table class="ui-table perm">
                        <thead><tr><th>Permission</th><?php foreach(BW_ROLES as $r):?><th><?=esc_html($r[0])?></th><?php endforeach?></tr></thead>
                        <tbody>
                        <?php foreach(BW_PERMISSIONS as $perm=>$label):?>
                            <tr><td><?=esc_html($label)?></td><?php foreach(BW_ROLES as $r):?><td><?=in_array($perm,$r[2],true)?bwt_icon('check',17,'Yes'):'<span class="nil" aria-label="No">&ndash;</span>'?></td><?php endforeach?></tr>
                        <?php endforeach?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="tab-panel" role="tabpanel" id="p-alerts" aria-labelledby="t-alerts" hidden>
                <div class="tp-copy">
                    <h3>Know which quote needs a call today</h3>
                    <p>Bidwren tells you when a client opens a quote, accepts, declines or asks for a change, and warns you three days before a quote expires.</p>
                    <ul class="ticks"><li><?=bwt_icon('check',17)?>Alerts in the app and by email</li><li><?=bwt_icon('check',17)?>Expired quotes close themselves</li><li><?=bwt_icon('check',17)?>One click to send it again</li></ul>
                </div>
                <div class="tp-shot">
                    <ul class="ui-feed">
                        <li class="k-accepted"><?=bwt_icon('circle-check',18)?><span><b>Ruiz Family accepted Q-1002</b> and picked Tue, Apr 14 to start</span><time>9m</time></li>
                        <li class="k-viewed"><?=bwt_icon('eye',18)?><span><b>Lakeview Dental opened Q-1009</b> ($8,806)</span><time>1h</time></li>
                        <li class="k-expiring"><?=bwt_icon('clock',18)?><span><b>Q-1008 for Corinne Webb expires Thu.</b> Time to follow up.</span><time>3h</time></li>
                        <li class="k-changes"><?=bwt_icon('message-square',18)?><span><b>Ashwin Patel asked for changes</b> to Q-1007</span><time>1d</time></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="trades">
    <div class="wrap">
        <h2 class="h-sec">Starter templates for the way your trade measures</h2>
        <div class="trade-cards">
            <?php foreach($trade_photos as [$img,$label,$guide,$text]):?>
            <figure class="trade-card">
                <img src="<?=esc_url(bwt_asset('photos/'.$img.'.webp'))?>" alt="" width="600" height="400" loading="lazy">
                <figcaption>
                    <b><?=esc_html($label)?></b>
                    <span><?=esc_html($text)?></span>
                    <?php if($guide):?><a href="<?=esc_url(bw_url('cost-guides/'.$guide))?>">See the <?=esc_html(strtolower(BW_GUIDES[$guide]['short']))?> cost guide</a><?php endif?>
                </figcaption>
            </figure>
            <?php endforeach?>
        </div>
        <p class="photo-credit">Photos: <a href="https://commons.wikimedia.org/w/index.php?curid=174821468">Roofing 003</a> by Jeuwre, CC0. <a href="https://www.rawpixel.com/image/11515783/photo-image-person-public-domain-man">Worker safety gear uses hammer</a>, rawpixel, CC0. <a href="https://commons.wikimedia.org/w/index.php?curid=74352023">Electrician at work, Goa, India</a> by Fredericknoronha, <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a>, cropped.</p>
    </div>
</section>

<section class="dash-preview">
    <div class="wrap dp-grid">
        <div class="dp-copy">
            <h2 class="h-sec">A dashboard that reads like your week</h2>
            <p>Open pipeline, jobs won this month and your win rate, with every quote on a board by where it stands. Accepted jobs show their start date and deposit.</p>
            <a class="btn ghost" href="<?=esc_url(bw_url('signup'))?>">Try it with your own jobs</a>
        </div>
        <div class="dp-shot" data-count-scope>
            <div class="kpis">
                <div><span>Open pipeline</span><b data-count="38460" data-prefix="$">$38,460</b></div>
                <div><span>Won this month</span><b data-count="24910" data-prefix="$">$24,910</b></div>
                <div><span>Win rate, 90 days</span><b data-count="62" data-suffix="%">62%</b></div>
            </div>
            <div class="bars" aria-hidden="true">
                <?php foreach([34,52,41,66,58,80,72,94] as $i=>$h):?><i style="--h:<?=$h?>%;--i:<?=$i?>"></i><?php endforeach?>
            </div>
            <p class="bars-label">Quote value sent per week, last 8 weeks</p>
        </div>
    </div>
</section>

<section class="quotes-band">
    <div class="wrap">
        <h2 class="h-sec">What contractors say</h2>
        <div class="review-grid">
            <?php foreach(array_slice(BWT_REVIEWS,0,3) as $i=>[$name,$biz,$trade,$city,$text,$headline]):?>
            <figure class="review">
                <p class="review-head"><?=esc_html($headline)?></p>
                <blockquote><?=esc_html($text)?></blockquote>
                <figcaption><?=bwt_avatar($name,$i,40)?><span><b><?=esc_html($name)?></b><?=esc_html($biz.', '.$city)?></span></figcaption>
            </figure>
            <?php endforeach?>
        </div>
        <p class="note">Sample reviews written for this template. <a href="<?=esc_url(bw_url('reviews'))?>">Read more reviews</a></p>
    </div>
</section>

<section class="pricing-band" id="pricing">
    <div class="wrap">
        <div class="sec-head-row">
            <h2 class="h-sec">Flat monthly pricing. Never a cut of the job.</h2>
            <?php bwt_cycle_toggle()?>
        </div>
        <?php bwt_plan_cards()?>
        <p class="note"><a href="<?=esc_url(bw_url('pricing'))?>">Compare every plan and read the billing FAQ</a></p>
    </div>
</section>

<section class="guides-band">
    <div class="wrap">
        <h2 class="h-sec">2026 cost guides, built on a real price book</h2>
        <div class="guide-list">
            <?php foreach(BW_GUIDES as $slug=>$g):?>
            <a class="guide-row" href="<?=esc_url(bw_url('cost-guides/'.$slug))?>">
                <span><?=esc_html($g['short'])?></span>
                <b><?=esc_html(bwt_guide_range($g))?></b>
                <small><?=esc_html(bwt_guide_unit($g))?></small>
                <?=bwt_icon('chevron-right',18)?>
            </a>
            <?php endforeach?>
        </div>
    </div>
</section>

<section class="end-cta">
    <div class="wrap end-grid">
        <h2 class="h-sec">Send your next quote before you leave the driveway</h2>
        <p class="actions">
            <a class="btn yellow big" href="<?=esc_url(bw_url('signup'))?>">Start free</a>
            <a class="btn line big" href="<?=esc_url(bw_url('book-a-demo'))?>">Book a demo</a>
        </p>
    </div>
</section>
