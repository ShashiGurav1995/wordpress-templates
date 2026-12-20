<?php defined('ABSPATH') || exit;
// The hero's live feed: each card arrives, gets its topics and sentiment, and moves the NPS needle. Fictional comments.
$feed=[
    ['s'=>10,'k'=>'nps','c'=>'Best oat latte in the neighborhood. The barista remembered my order!','t'=>[['Coffee & drinks','#0F6E6A'],['Staff & service','#5B5BD6']],'m'=>1,'l'=>'Alder Street'],
    ['s'=>4,'k'=>'nps','c'=>'Mobile order said ready but it wasn\'t made for 20 minutes.','t'=>[['Mobile ordering','#E0546B'],['Wait time','#F2A93B']],'m'=>-1,'l'=>'Division','alert'=>'Low score at Division. Assigned to Jordan.'],
    ['s'=>5,'k'=>'csat','c'=>'Quick and friendly, and the croissant was still warm.','t'=>[['Food & menu','#2F9E6B'],['Staff & service','#5B5BD6']],'m'=>1,'l'=>'Mississippi Ave'],
    ['s'=>8,'k'=>'nps','c'=>'Good coffee, a bit pricey for a small latte.','t'=>[['Prices & value','#B45309']],'m'=>0,'l'=>'Alder Street'],
    ['s'=>2,'k'=>'csat','c'=>'Tables were sticky and the bathroom was out of soap.','t'=>[['Cleanliness','#0E7490']],'m'=>-1,'l'=>'Division','alert'=>'Cleanliness came up 4 times today.'],
    ['s'=>9,'k'=>'nps','c'=>'Cozy seating, fast wifi, my favorite place to work.','t'=>[['Atmosphere','#9D4EDD']],'m'=>1,'l'=>'Mississippi Ave'],
];
$pts=[];
foreach([44,46,41,47,45,38,24,18,22,31,36,41,43] as $i=>$v)$pts[]=['label'=>date('M j',strtotime('monday this week -'.(12-$i).' weeks')),'nps'=>$v,'nps_n'=>40+$i,'n'=>[38,41,36,44,40,47,61,66,58,49,45,43,46][$i]];
$industries=[['coffee','Cafés & bakeries'],['heart-pulse','Clinics & dental'],['scissors','Salons & spas'],['shopping-bag','Shops & e-commerce'],['house','Home services'],['code','Software & apps'],['graduation-cap','Tutors & schools'],['briefcase','Agencies'],['bed','Hotels & rentals'],['utensils','Restaurants']];
?>
<section class="hero">
    <div class="hero-glow" aria-hidden="true"></div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="eyebrow" data-reveal><span class="pulse-dot"></span>Customer feedback analytics for small teams</p>
            <h1 class="h-hero"><?=cwt_words('Hear every customer. *Fix what matters first.*')?></h1>
            <p class="lead" data-reveal>Chimewell collects NPS and CSAT feedback from a link on your receipts, texts and emails, tags every comment by topic and mood, rings when someone is unhappy and helps you reply before they leave.</p>
            <p class="actions" data-reveal>
                <a class="btn primary big" href="<?=esc_url(cw_url('signup'))?>">Start free<?=cwt_icon('arrow-right',18)?></a>
                <a class="btn ghost big" href="<?=esc_url(cw_url('book-a-demo'))?>"><?=cwt_icon('calendar-days',18)?>Book a demo</a>
            </p>
            <ul class="proof" data-reveal>
                <li><?=cwt_icon('check',16)?>Free for 150 responses a month</li>
                <li><?=cwt_icon('check',16)?>No card for the 14-day trial</li>
                <li><?=cwt_icon('check',16)?>Comments stay on your site</li>
            </ul>
        </div>
        <div class="live" data-live data-feed="<?=esc_attr(wp_json_encode($feed))?>" aria-label="An example dashboard filling up with customer feedback" role="img">
            <div class="live-bar"><i></i><i></i><i></i><span>Larkspur &amp; Lane · Last 30 days</span>
                <span class="live-bell" data-live-bell><?=cwt_icon('bell',17)?><em data-live-count>0</em></span>
            </div>
            <div class="live-body">
                <div class="live-kpis">
                    <div class="gauge-card">
                        <svg class="gauge" viewBox="0 0 120 70" aria-hidden="true">
                            <path class="g-track" d="M10 62a50 50 0 0 1 100 0" pathLength="100"/>
                            <path class="g-fill" d="M10 62a50 50 0 0 1 100 0" pathLength="100" data-gauge-fill/>
                            <g class="g-needle" data-gauge-needle><line x1="60" y1="62" x2="60" y2="22"/><circle cx="60" cy="62" r="5"/></g>
                        </svg>
                        <p><b data-nps>38</b><span>NPS</span></p>
                    </div>
                    <div class="mini-kpi"><span>Responses</span><b data-count-live>412</b><small class="delta d-up"><?=cwt_icon('trending-up',13)?>+12%</small></div>
                    <div class="mini-kpi"><span>Positive</span><b><span data-pos>61</span>%</b><div class="senti-bar"><i class="p" data-bar-pos style="width:61%"></i><i class="n" data-bar-neg style="width:18%"></i></div></div>
                </div>
                <div class="live-feed" data-live-list aria-hidden="true"></div>
                <div class="live-topics">
                    <p class="lt-head">Top topics</p>
                    <?php foreach([['Coffee & drinks','#0F6E6A',82],['Wait time','#F2A93B',64],['Mobile ordering','#E0546B',51],['Staff & service','#5B5BD6',47]] as $i=>[$n,$c,$v]):?>
                        <p class="lt-row"><span><?=esc_html($n)?></span><i style="--c:<?=$c?>;--v:<?=$v?>%;--i:<?=$i?>" data-topic-bar="<?=esc_attr($n)?>"></i></p>
                    <?php endforeach?>
                </div>
            </div>
            <div class="live-toast" data-live-toast><?=cwt_icon('bell-ring',18)?><span></span></div>
        </div>
    </div>
</section>

<section class="marquee" aria-label="Who Chimewell is for">
    <div class="marquee-track">
        <?php for($r=0;$r<2;$r++):foreach($industries as [$ico,$label]):?><span <?=$r?'aria-hidden="true"':''?>><?=cwt_icon($ico,18)?><?=esc_html($label)?></span><?php endforeach;endfor?>
    </div>
</section>

<section class="wrap section" id="how">
    <header class="sec-head" data-reveal>
        <p class="eyebrow">How it works</p>
        <h2 class="h-sec">From a tap on a receipt to a fixed problem</h2>
        <p class="lead">Three steps replace the comment box, the survey export and the spreadsheet of complaints you meant to read.</p>
    </header>
    <ol class="steps">
        <li class="step" data-reveal>
            <div class="step-art art-collect" aria-hidden="true">
                <div class="phone"><p>How likely are you to recommend us?</p><div class="nums"><?php for($i=0;$i<=10;$i++):?><i class="<?=$i===9?'hit':''?>"><?=$i?></i><?php endfor?></div><span class="tap"></span></div>
            </div>
            <span class="step-n">1</span>
            <h3>Collect</h3>
            <p>Create an NPS or CSAT link in a minute. Print it as a QR code on receipts, text it after a visit or paste 0 to 10 buttons into your emails. Import online reviews and comment cards too.</p>
        </li>
        <li class="step" data-reveal>
            <div class="step-art art-tag" aria-hidden="true">
                <p class="tag-text">"Waited <mark style="--c:#F2A93B">20 minutes</mark> and the <mark style="--c:#E0546B">mobile order</mark> was <mark style="--c:#0F6E6A">cold</mark>."</p>
                <p class="tag-chips"><span class="chip" style="--c:#F2A93B">Wait time</span><span class="chip" style="--c:#E0546B">Mobile ordering</span><span class="senti se-neg"><?=cwt_icon('frown',14)?><span>Negative</span></span></p>
            </div>
            <span class="step-n">2</span>
            <h3>Understand</h3>
            <p>Every comment is tagged with a mood and the topics your customers bring up. The dashboard shows your NPS trend, what's behind it and which location or channel needs help.</p>
        </li>
        <li class="step" data-reveal>
            <div class="step-art art-act" aria-hidden="true">
                <div class="flow"><span class="status st-new">New</span><span class="status st-triaged">Triaged</span><span class="status st-progress">In progress</span><span class="status st-closed">Closed</span><i class="flow-dot"></i></div>
                <p class="reply-line"><?=cwt_icon('reply',15)?>"Hi Dev, I'm sorry. Your next drink is on us."</p>
            </div>
            <span class="step-n">3</span>
            <h3>Act</h3>
            <p>Low scores and urgent words ring the team right away. Assign the comment, reply to the customer by email and close the loop. Rolling rules warn you when a topic spikes or NPS slips.</p>
        </li>
    </ol>
</section>

<section class="section tint" id="features">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="eyebrow">Features</p>
            <h2 class="h-sec">Everything a small team needs to act on feedback, and nothing it doesn't</h2>
        </header>
        <div class="features">
            <?php foreach([
                ['link','NPS and CSAT survey links','A branded page that works on any phone, with the follow-up question changing for fans, the undecided and unhappy customers. No account needed.'],
                ['tags','Tags you can read','Topics are keyword lists like "wait*, line, slow". You see why a comment was tagged, fix it by hand, and re-tag old feedback in one click.'],
                ['bell-ring','Alert rules','Ring the team for low scores and urgent words, or when NPS drops, a topic spikes or too many comments turn negative.'],
                ['reply','Close the loop','Assign feedback, write internal notes and email the customer from the same screen. Every step lands on a timeline.'],
                ['users','Roles and permissions','Owner, Admin, Analyst, Agent and Viewer. Agents work their own queue; viewers see trends without customer emails.'],
                ['file-spreadsheet','Import and export','Bring in review exports and comment cards from a CSV. Export any filtered view for spreadsheets or BI tools.'],
            ] as $i=>[$ico,$t,$d]):?>
            <article class="feature" data-reveal style="--d:<?=$i*70?>ms">
                <span class="f-ico"><?=cwt_icon($ico,22)?></span>
                <h3><?=esc_html($t)?></h3>
                <p><?=esc_html($d)?></p>
            </article>
            <?php endforeach?>
        </div>
        <div class="board-peek" data-reveal aria-label="A triage board with feedback in four columns" role="img">
            <?php foreach(['new'=>[['4','Mobile order not ready','Division'],['6','Too loud at lunch','Alder Street']],'triaged'=>[['3','Wrong drink twice','Division']],'progress'=>[['2','Out of soap in bathroom','Division'],['5','Card charged twice','App']],'closed'=>[['0','Allergy label wrong','Division'],['4','Waited 15 minutes','Alder Street']]] as $st=>$cards):?>
            <div class="bp-col"><p><?=cwt_status($st)?><em><?=count($cards)?></em></p>
                <?php foreach($cards as $j=>[$s,$t,$l]):?><div class="bp-card" style="--j:<?=$j?>"><span class="score s-<?=(int)$s<=6?'detractor':'passive'?>"><b><?=$s?></b></span><b><?=esc_html($t)?></b><small><?=esc_html($l)?></small></div><?php endforeach?>
            </div>
            <?php endforeach?>
        </div>
    </div>
</section>

<section class="section dark">
    <div class="wrap show-grid">
        <div class="show-copy" data-reveal>
            <p class="eyebrow">The dashboard</p>
            <h2 class="h-sec">See the dip, the cause and the recovery on one chart</h2>
            <p>When this café's ordering app update broke checkout, the NPS line fell from 46 to 18 in two weeks. The topic table showed why: "Mobile ordering" mentions tripled. The team fixed the app, replied to every unhappy customer, and watched the line climb back.</p>
            <ul class="ticks">
                <li><?=cwt_icon('check',17)?>NPS, CSAT, sentiment and volume by day, week or month</li>
                <li><?=cwt_icon('check',17)?>Topics ranked by mentions, with the change since last period</li>
                <li><?=cwt_icon('check',17)?>Split by location and channel</li>
                <li><?=cwt_icon('check',17)?>Median time to first reply, so nobody waits</li>
            </ul>
        </div>
        <figure class="show-chart" data-reveal data-draw>
            <figcaption><b>NPS by week</b><span><i class="lg-line"></i>NPS <i class="lg-bar"></i>Responses</span></figcaption>
            <?=cwt_trend_chart($pts,['label'=>'Example: NPS dips during an app outage and recovers','h'=>250])?>
            <p class="annot a1"><?=cwt_icon('arrow-down-right',15)?>App update breaks checkout</p>
            <p class="annot a2"><?=cwt_icon('trending-up',15)?>Fixed, every detractor answered</p>
        </figure>
    </div>
</section>

<section class="wrap section stats" aria-label="Chimewell in numbers">
    <?php foreach([['3','minutes to create a survey link'],['5','roles with their own permissions'],['0','outside AI services see your comments'],['150','free responses every month']] as $i=>[$n,$l]):?>
        <div class="stat" data-reveal style="--d:<?=$i*80?>ms"><b data-count="<?=esc_attr($n)?>">0</b><span><?=esc_html($l)?></span></div>
    <?php endforeach?>
</section>

<section class="wrap section">
    <header class="sec-head" data-reveal>
        <p class="eyebrow">Made for places with regulars</p>
        <h2 class="h-sec">Ready-made topics for your kind of business</h2>
        <p class="lead">Pick your industry at sign-up and Chimewell starts with the topics customers in that line of work actually talk about. Change them whenever you like.</p>
    </header>
    <div class="places">
        <?php foreach([['barista','Cafés and bakeries','Coffee & drinks · Wait time · Mobile ordering · Loyalty & rewards'],['kitchen','Restaurants and bars','Food & menu · Staff & service · Prices & value · Atmosphere'],['books','Shops and bookstores','Stock & selection · Shipping & delivery · Staff & service · Prices']] as $i=>[$img,$t,$tags]):?>
        <article class="place" data-reveal style="--d:<?=$i*90?>ms">
            <img src="<?=esc_url(cwt_asset('photos/'.$img.'.webp'))?>" alt="" loading="lazy" width="640" height="420">
            <div><h3><?=esc_html($t)?></h3><p><?=esc_html($tags)?></p></div>
        </article>
        <?php endforeach?>
    </div>
    <p class="more-ind" data-reveal>Also ready for clinics and dental practices, salons and spas, home and field services, software and apps, agencies, tutors and schools.</p>
    <p class="photo-credit">Photos: <a href="https://commons.wikimedia.org/wiki/File:Barista_prepares_espresso_at_coffee_shop.jpg" rel="noopener">barista</a> by Shixart1985, <a href="https://creativecommons.org/licenses/by/2.0/" rel="license noopener">CC BY 2.0</a>, cropped · <a href="https://stocksnap.io/photo/restaurant-kitchen-0HCMIT272C" rel="noopener">kitchen</a> by Michael Browning, CC0 · <a href="https://commons.wikimedia.org/wiki/File:Addyman_Books_21.jpg" rel="noopener">bookshop</a> by Immanuel Giel, CC0.</p>
</section>

<section class="section tint">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="eyebrow">Reviews</p>
            <h2 class="h-sec">Small businesses that read every comment</h2>
            <p class="sample-note"><?=cwt_icon('info',15)?>Sample reviews written for this template. The people and businesses are fictional.</p>
        </header>
        <div class="quotes">
            <?php foreach([0,1,8] as $i=>$k):[$n,$biz,,$city,$q,$t]=CWT_REVIEWS[$k];?>
            <figure class="quote" data-reveal style="--d:<?=$i*90?>ms">
                <p class="stars" aria-label="5 out of 5"><?=str_repeat(cwt_icon('star',16),5)?></p>
                <h3><?=esc_html($t)?></h3>
                <blockquote>"<?=esc_html($q)?>"</blockquote>
                <figcaption><?=cwt_avatar($n,0,38)?><span><b><?=esc_html($n)?></b><?=esc_html($biz.', '.$city)?></span></figcaption>
            </figure>
            <?php endforeach?>
        </div>
        <p class="center" data-reveal><a class="btn ghost" href="<?=esc_url(cw_url('reviews'))?>">Read more reviews<?=cwt_icon('arrow-right',17)?></a></p>
    </div>
</section>

<section class="wrap section" id="pricing">
    <header class="sec-head center" data-reveal>
        <p class="eyebrow">Pricing</p>
        <h2 class="h-sec">One flat price for the whole workspace</h2>
        <p class="lead">No per-seat fees. Start free, try Growth for 14 days, change any time.</p>
        <?php cwt_cycle_toggle()?>
    </header>
    <?php cwt_plan_cards()?>
    <p class="center small" data-reveal><a href="<?=esc_url(cw_url('pricing'))?>">Compare every feature and work out your plan</a></p>
</section>

<section class="wrap section narrow">
    <header class="sec-head center" data-reveal><p class="eyebrow">Questions</p><h2 class="h-sec">Frequently asked</h2></header>
    <div class="faq">
        <?php foreach(array_slice(CWT_FAQ,0,6) as $f):?>
            <details data-reveal><summary><?=esc_html($f[0])?><?=cwt_icon('chevron-down',18)?></summary><p><?=esc_html($f[1])?></p></details>
        <?php endforeach?>
    </div>
</section>

<section class="wrap cta-band" data-reveal>
    <div class="cta-mark" aria-hidden="true"><?=cwt_mark(88)?></div>
    <div>
        <h2>Your customers are already telling you what to fix.</h2>
        <p>Set up your first survey link in a few minutes. Free for 150 responses a month.</p>
    </div>
    <p class="actions"><a class="btn citrus big" href="<?=esc_url(cw_url('signup'))?>">Start free</a><a class="btn on-dark big" href="<?=esc_url(cw_url('book-a-demo'))?>">Book a demo</a></p>
</section>
