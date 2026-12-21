<?php defined('ABSPATH') || exit;
$renew=dw_add_months(dw_add_days(dw_today(),6),36);
// The look-ahead matrix: days from today until each certificate expires. 0 means not done yet and already due, null means not required.
$ahead=[
    ['Jordan E.','Forklift operator',[12,140,null,300,520]],
    ['Luis R.','Forklift operator',[-9,95,null,210,410]],
    ['Keisha M.','Forklift operator',[610,27,null,250,180]],
    ['Ben C.','Picker packer',[null,0,null,0,0]],
    ['Aaliyah B.','Delivery driver',[null,330,19,120,440]],
    ['Marisol V.','Warehouse lead',[880,200,null,24,95]],
];
$cols=['Forklift','Dock safety','Driving','First aid','Fire'];
?>
<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="eyebrow reveal"><?=dwt_icon('shield-check',16)?>Training compliance tracker for employers</p>
            <h1 class="h-hero reveal">Every certificate in date, before anyone has to ask.</h1>
            <p class="lead reveal">Drillwren knows which training each position needs, who has done it and when it runs out. Managers get a warning 30 days ahead, book the renewal session in two clicks, and you hand an inspector one link instead of a binder.</p>
            <p class="actions reveal">
                <a class="btn primary big" href="<?=esc_url(dw_url('signup'))?>">Start free</a>
                <a class="btn ghost big" href="<?=esc_url(dw_url('book-a-demo'))?>"><?=dwt_icon('calendar-days',18)?>Book a 30-minute demo</a>
            </p>
            <ul class="hero-proof reveal">
                <li><?=dwt_icon('check',16)?>Free for 15 people</li>
                <li><?=dwt_icon('check',16)?>Employee logins never cost a seat</li>
                <li><?=dwt_icon('check',16)?>No card for the 14-day trial</li>
            </ul>
        </div>
        <div class="board" data-hero aria-label="Example: a forklift certificate about to expire is booked, renewed and accepted" role="img">
            <div class="board-head">
                <div>
                    <small>Tacoma warehouse</small>
                    <b>This week</b>
                </div>
                <div class="board-ring" data-hero-ring><svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="42" class="ring-bg"/><circle cx="50" cy="50" r="42" class="ring-fg"/></svg><span><b data-hero-rate>92</b><i>%</i></span></div>
            </div>
            <ol class="badges">
                <li class="badge" style="--i:0"><span class="b-slot"></span><?=dwt_avatar('Tomás Herrera',34)?><span class="b-name"><b>Tomás Herrera</b><small>Warehouse lead</small></span><span class="chip st-valid sm">Valid</span></li>
                <li class="badge hot" style="--i:1" data-hero-jordan><span class="b-slot"></span><?=dwt_avatar('Jordan Ellis',34)?><span class="b-name"><b>Jordan Ellis</b><small data-hero-note>Forklift operator, expires in 12 days</small></span><span class="chip st-expiring sm" data-hero-chip>Expiring soon</span><span class="stamp" aria-hidden="true">Renewed</span></li>
                <li class="badge" style="--i:2"><span class="b-slot"></span><?=dwt_avatar('Keisha Moore',34)?><span class="b-name"><b>Keisha Moore</b><small>Forklift operator</small></span><span class="chip st-valid sm">Valid</span></li>
                <li class="badge" style="--i:3"><span class="b-slot"></span><?=dwt_avatar('Ben Carter',34)?><span class="b-name"><b>Ben Carter</b><small>New starter, 3 courses due</small></span><span class="chip st-due sm">Due</span></li>
            </ol>
            <div class="h-alert" aria-hidden="true"><?=dwt_icon('bell-ring',18)?><span><b>Expiring in 12 days</b>Jordan Ellis, Forklift operator</span></div>
            <div class="h-session" aria-hidden="true">
                <p><b>Forklift refresher</b><small><?=esc_html(dw_date_label(dw_add_days(dw_today(),6),'D, M j'))?>, 8:00 am, Training bay</small></p>
                <div class="seats"><i class="on"></i><i class="on"></i><i data-hero-seat></i><i></i><i></i><i></i></div>
                <span class="h-booked"><?=dwt_icon('calendar-check',15)?>Jordan booked</span>
            </div>
            <div class="h-cert" aria-hidden="true"><span class="hc-top">Certificate</span><b>Forklift operator</b><small>Jordan Ellis</small><small>Valid to <?=esc_html(dw_date_label($renew,'M Y'))?></small></div>
            <button class="replay" type="button" data-replay><?=dwt_icon('rotate-ccw',15)?>Play again</button>
        </div>
    </div>
</section>

<div class="marquee" aria-hidden="true">
    <div class="marquee-track">
        <?php for($k=0;$k<2;$k++):?><span>Forklift operator</span><span>First aid, CPR and AED</span><span>Food handler</span><span>Harassment prevention</span><span>Bloodborne pathogens</span><span>Hazard communication</span><span>Fire extinguisher use</span><span>HAZWOPER refresher</span><span>Lockout tagout</span><span>Working at height</span><span>Defensive driving</span><span>Site induction</span><?php endfor?>
    </div>
</div>

<section class="section pains">
    <div class="wrap">
        <h2 class="h-sec reveal">A spreadsheet can list the training. It can't warn you.</h2>
        <div class="pain-grid">
            <article class="reveal"><?=dwt_icon('folder-x',26)?><h3>Certificates in five places</h3><p>A binder in the shift office, photos in someone's phone, a provider's portal, an email from last spring. Drillwren keeps each certificate on the person's record, checked by their manager.</p></article>
            <article class="reveal"><?=dwt_icon('calendar-x-2',26)?><h3>Expiry dates nobody watches</h3><p>Each course knows its renewal interval, so every record gets an expiry date. The person's manager hears 30 days before it lapses, and again if it does.</p></article>
            <article class="reveal"><?=dwt_icon('user-round-x',26)?><h3>New starters slip through</h3><p>Add someone to the roster and they owe every course their position needs, each with its own deadline from their start date.</p></article>
        </div>
    </div>
</section>

<section class="section how" id="how" data-how>
    <div class="wrap">
        <header class="sec-head reveal">
            <p class="eyebrow"><?=dwt_icon('route',16)?>How it works</p>
            <h2 class="h-sec">From the binder to a record you can show anyone</h2>
        </header>
        <div class="how-grid">
            <ol class="how-steps">
                <li data-step="0"><span class="n">1</span><h3>Say what each position needs</h3><p>Pick courses from the library or write your own. Set how often each renews and which positions need it: forklift for operators and leads, first aid for one person per shift, harassment prevention for everyone.</p></li>
                <li data-step="1"><span class="n">2</span><h3>Add your roster</h3><p>Type people in or paste them from your payroll export: name, email, position, site and start date. People don't need a login to be tracked.</p></li>
                <li data-step="2"><span class="n">3</span><h3>Record the training you've done</h3><p>Managers add a record with the certificate attached and it's accepted at once. Employees upload their own, and it waits for their manager to check it.</p></li>
                <li data-step="3"><span class="n">4</span><h3>Hear about it before it lapses</h3><p>Thirty days out, the person's manager gets an alert and an email with the next open session. Nothing goes red quietly.</p></li>
                <li data-step="4"><span class="n">5</span><h3>Book the session, take attendance</h3><p>Schedule a class with a number of seats. Managers book their people; employees book themselves. Tick who came, and their records renew.</p></li>
                <li data-step="5"><span class="n">6</span><h3>Show your proof</h3><p>Export the audit CSV for your insurer, or send a client a training passport link for one person, with every expiry date on it.</p></li>
            </ol>
            <div class="how-stage" aria-hidden="true">
                <div class="screen" data-screen="0">
                    <p class="sc-title">Required courses</p>
                    <ul class="sc-courses">
                        <li><b>Forklift operator</b><span>Every 3 years</span><em>Forklift operator</em><em>Warehouse lead</em></li>
                        <li><b>First aid, CPR and AED</b><span>Every 2 years</span><em>Warehouse lead</em><em>Office</em></li>
                        <li><b>Harassment prevention</b><span>Every 2 years</span><em>Everyone</em></li>
                        <li><b>Hazard communication</b><span>Once</span><em>Warehouse</em></li>
                    </ul>
                </div>
                <div class="screen" data-screen="1">
                    <p class="sc-title">Paste your roster</p>
                    <pre class="sc-paste">Ben Carter, ben@…, Picker packer, Tacoma
Hana Sato, hana@…, Picker packer, Tacoma
Isaac Webb, isaac@…, Delivery driver, Kent</pre>
                    <p class="sc-ok"><?=dwt_icon('circle-check',16)?>3 people added, 14 courses now due</p>
                </div>
                <div class="screen" data-screen="2">
                    <p class="sc-title">Waiting for your check</p>
                    <div class="sc-record"><?=dwt_icon('file-text',30)?><span><b>Food handler card.pdf</b><small>Uploaded by Mei Lin, valid to <?=esc_html(dw_date_label(dw_add_months(dw_today(),36),'M Y'))?></small></span></div>
                    <p class="sc-btns"><span class="btn primary sm">Accept</span><span class="btn ghost sm">Send back</span></p>
                </div>
                <div class="screen" data-screen="3">
                    <p class="sc-title">Next 60 days</p>
                    <div class="sc-time"><i style="--x:12%" class="exp">Forklift, Jordan</i><i style="--x:34%" class="exp">Driving, Aaliyah</i><i style="--x:44%">Dock, Keisha</i><i style="--x:78%">First aid, Marisol</i></div>
                    <p class="sc-ok warn"><?=dwt_icon('bell-ring',16)?>Tomás was told about Jordan's forklift card</p>
                </div>
                <div class="screen" data-screen="4">
                    <p class="sc-title">Forklift refresher, 6 seats</p>
                    <div class="sc-seats"><i class="on">JE</i><i class="on">LR</i><i class="on">NF</i><i></i><i></i><i></i></div>
                    <p class="sc-ok"><?=dwt_icon('clipboard-check',16)?>3 attended, 3 records renewed to <?=esc_html(dw_date_label(dw_add_months(dw_today(),36),'Y'))?></p>
                </div>
                <div class="screen" data-screen="5">
                    <div class="sc-pass"><span class="b-slot"></span><?=dwt_mark(28)?><b>Training passport</b><small>Jordan Ellis, Forklift operator</small><ul><li>Forklift operator<span>to <?=esc_html(dw_date_label($renew,'M Y'))?></span></li><li>Loading dock safety<span>to <?=esc_html(dw_date_label(dw_add_months(dw_today(),8),'M Y'))?></span></li><li>Fire extinguisher<span>to <?=esc_html(dw_date_label(dw_add_months(dw_today(),10),'M Y'))?></span></li></ul></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php dwt_tape()?>

<section class="section ahead" data-ahead>
    <div class="wrap ahead-grid">
        <div class="ahead-copy">
            <p class="eyebrow reveal"><?=dwt_icon('calendar-range',16)?>Look ahead</p>
            <h2 class="h-sec reveal">Drag the calendar forward and watch what lapses</h2>
            <p class="reveal">This is a sample crew at a warehouse. Move the slider to see the matrix on any day in the next 18 months. Drillwren's alerts start when a cell turns amber, so you renew before it ever turns red.</p>
            <div class="ahead-ctl reveal">
                <label for="ahead-range">Looking at <b data-ahead-label>today</b></label>
                <input id="ahead-range" type="range" min="0" max="540" step="15" value="0" data-ahead-range>
                <div class="ahead-stats"><span><b data-ahead-rate>0</b>% compliant</span><span><b data-ahead-exp>0</b> expiring</span><span><b data-ahead-bad>0</b> lapsed or overdue</span></div>
            </div>
        </div>
        <div class="matrix-demo reveal" data-ahead-grid data-warn="30">
            <table>
                <thead><tr><th scope="col"><span class="sr">Person</span></th><?php foreach($cols as $c):?><th scope="col"><span><?=esc_html($c)?></span></th><?php endforeach?></tr></thead>
                <tbody>
                <?php foreach($ahead as [$n,$pos,$cells]):?>
                    <tr><th scope="row"><b><?=esc_html($n)?></b><small><?=esc_html($pos)?></small></th>
                    <?php foreach($cells as $i=>$d):?><td><?php if($d===null):?><span class="cell na" aria-label="Not required"></span><?php else:?><span class="cell" data-days="<?=(int)$d?>"></span><?php endif?></td><?php endforeach?></tr>
                <?php endforeach?>
                </tbody>
            </table>
            <p class="legend"><span><i class="st-valid"></i>Valid</span><span><i class="st-expiring"></i>Expiring</span><span><i class="st-expired"></i>Expired or overdue</span><span><i class="na"></i>Not required</span></p>
        </div>
    </div>
</section>

<section class="section features">
    <div class="wrap">
        <header class="sec-head center reveal">
            <h2 class="h-sec">Everything a training record has to prove</h2>
            <p class="lead">Who needed it, who did it, when it expires and who checked the certificate.</p>
        </header>
        <div class="feat-grid">
            <article class="reveal"><?=dwt_icon('table-2',24)?><h3>The training matrix</h3><p>Everyone against every course, colored by status. Filter by site, position or manager and print it for the shift office wall.</p></article>
            <article class="reveal"><?=dwt_icon('bell-ring',24)?><h3>Alerts before expiry</h3><p>One alert when training enters the warning window, one if it lapses and one when a new starter goes overdue. Managers get them by email too.</p></article>
            <article class="reveal"><?=dwt_icon('badge-check',24)?><h3>Certificates checked by a person</h3><p>Uploads wait for a manager to accept or send back with a note. Certificates are stored privately and only open for people who can see the record.</p></article>
            <article class="reveal"><?=dwt_icon('calendar-check',24)?><h3>Sessions with seats</h3><p>Schedule classroom and on-the-job sessions. Seats can't be double-booked, the day-before reminder goes out by itself and attendance renews the records.</p></article>
            <article class="reveal"><?=dwt_icon('id-card',24)?><h3>Training passports</h3><p>A private link per person for clients, contractors and inspectors. It shows what's in date and nothing else, and you can turn it off any time.</p></article>
            <article class="reveal"><?=dwt_icon('file-spreadsheet',24)?><h3>Audit CSV</h3><p>One row per person and course: status, completed, expires, provider, certificate number and who accepted it, ready for your insurer or auditor.</p></article>
        </div>
    </div>
</section>

<section class="section roles">
    <div class="wrap">
        <header class="sec-head reveal">
            <p class="eyebrow"><?=dwt_icon('key-round',16)?>Four roles</p>
            <h2 class="h-sec">Everyone sees what they're responsible for</h2>
        </header>
        <div class="role-grid">
            <?php $ic=['owner'=>'crown','admin'=>'shield-check','manager'=>'users','employee'=>'hard-hat'];
            foreach(DW_ROLES as $k=>[$label,$what]):?>
            <article class="role-card reveal"><span class="b-slot"></span><span class="role-ico"><?=dwt_icon($ic[$k],22)?></span><h3><?=esc_html($label)?></h3><p><?=esc_html($what)?></p><?php if($k==='employee'):?><small>Free, never counts as a staff login</small><?php endif?></article>
            <?php endforeach?>
        </div>
    </div>
</section>

<section class="section industries">
    <div class="wrap">
        <header class="sec-head reveal">
            <p class="eyebrow"><?=dwt_icon('building-2',16)?>Built for crews, shifts and sites</p>
            <h2 class="h-sec">Training compliance for the work you do</h2>
        </header>
        <div class="tabs" data-tabs>
            <div class="tab-list" role="tablist" aria-label="Industries">
                <?php $i=0;foreach(DWT_INDUSTRIES as $k=>[$name,$icon]):?>
                <button type="button" role="tab" id="tab-<?=$k?>" aria-controls="panel-<?=$k?>" aria-selected="<?=$i?'false':'true'?>" tabindex="<?=$i?'-1':'0'?>"><?=dwt_icon($icon,18)?><?=esc_html($name)?></button>
                <?php $i++;endforeach?>
            </div>
            <?php $i=0;foreach(DWT_INDUSTRIES as $k=>[$name,$icon,$text,$courses]):?>
            <div class="tab-panel<?=$i?'':' on'?>" role="tabpanel" id="panel-<?=$k?>" aria-labelledby="tab-<?=$k?>">
                <div><h3><?=esc_html($name)?></h3><p><?=esc_html($text)?></p><a class="link-arrow" href="<?=esc_url(dw_url('reviews',['industry'=>$k]))?>">Read reviews from <?=esc_html(strtolower($name))?><?=dwt_icon('arrow-right',16)?></a></div>
                <ul class="course-chips"><?php foreach($courses as $j=>$c):?><li style="--i:<?=$j?>"><?=dwt_icon('award',16)?><?=esc_html($c)?></li><?php endforeach?></ul>
            </div>
            <?php $i++;endforeach?>
        </div>
    </div>
</section>

<section class="section quotes">
    <div class="wrap">
        <div class="quote-grid">
            <?php foreach([0,1,3] as $i):[$n,$role,$ind,$city,$text,$head]=DWT_REVIEWS[$i];?>
            <figure class="quote reveal"><blockquote><p class="q-head"><?=esc_html($head)?></p><p><?=esc_html($text)?></p></blockquote><figcaption><?=dwt_avatar($n,38)?><span><b><?=esc_html($n)?></b><small><?=esc_html($role)?></small></span></figcaption></figure>
            <?php endforeach?>
        </div>
        <p class="center small-print">Sample reviews written for this template. <a href="<?=esc_url(dw_url('reviews'))?>">Read all reviews</a></p>
    </div>
</section>

<section class="section pricing-teaser" id="pricing">
    <div class="wrap">
        <header class="sec-head center reveal">
            <h2 class="h-sec">One price for the workspace, not per employee</h2>
            <p class="lead">Start free. Every new workspace gets 14 days of Team.</p>
            <?php dwt_cycle_toggle()?>
        </header>
        <?php dwt_plan_cards()?>
        <p class="center"><a class="link-arrow" href="<?=esc_url(dw_url('pricing'))?>">Compare plans and find yours<?=dwt_icon('arrow-right',16)?></a></p>
    </div>
</section>

<section class="section faq-sec">
    <div class="wrap narrow">
        <h2 class="h-sec center reveal">Questions employers ask</h2>
        <?php dwt_faq(array_slice(DWT_FAQ,0,6))?>
    </div>
</section>

<section class="cta-band">
    <?php dwt_tape()?>
    <div class="wrap cta-row">
        <div><h2 class="h-sec">Know who's in date by Monday</h2><p>Load your courses from the library, paste your roster, and Drillwren shows what's missing straight away.</p></div>
        <p class="actions"><a class="btn signal big" href="<?=esc_url(dw_url('signup'))?>">Start free</a> <a class="btn ghost-light big" href="<?=esc_url(dw_url('book-a-demo'))?>">Book a demo</a></p>
    </div>
</section>
