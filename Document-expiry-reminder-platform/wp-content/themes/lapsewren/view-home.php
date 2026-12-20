<?php defined('ABSPATH') || exit;
$hero_rows=[
    ['stethoscope','DOT medical card','Carl Jensen','Fleet',14,'due','r-main'],
    ['shield-check','General liability policy','Whole company','Insurance',61,'valid',''],
    ['heart-pulse','CPR and first aid','Dana Ruiz','People',5,'critical',''],
    ['scroll-text','Health permit','Riverside cafe','Permits',190,'valid',''],
    ['flame','Fire extinguisher check','Warehouse B','Safety',-3,'expired',''],
];
?>
<section class="hero">
    <div class="hero-sky" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="eyebrow" data-reveal><?=lwt_icon('bell-ring',16)?>Document expiry reminders for small and mid-sized teams</p>
            <h1 class="h-hero"><?=lwt_words('Every license, policy and certificate, renewed *before it lapses.*')?></h1>
            <p class="lead" data-reveal>Lapsewren keeps every expiry date in one list, reminds the right people on the days you choose, and lets the employee, driver or subcontractor upload the renewal themselves.</p>
            <p class="actions" data-reveal>
                <a class="btn primary big" href="<?=esc_url(lw_url('signup'))?>">Start free<?=lwt_icon('arrow-right',18)?></a>
                <a class="btn ghost big" href="<?=esc_url(lw_url('book-a-demo'))?>"><?=lwt_icon('calendar-check',18)?>Book a demo</a>
            </p>
            <ul class="hero-proof" data-reveal>
                <li><?=lwt_icon('check',16)?>Free for 25 documents</li>
                <li><?=lwt_icon('check',16)?>No card to start</li>
                <li><?=lwt_icon('check',16)?>Import your spreadsheet</li>
            </ul>
        </div>
        <div class="hero-stage" data-hero aria-label="Animation: a DOT medical card is about to expire, the driver gets a reminder, uploads the renewed card, and it turns green." role="img">
            <div class="board">
                <div class="board-head">
                    <span class="dots" aria-hidden="true"><i></i><i></i><i></i></span>
                    <b>Expiring soon</b>
                    <span class="score"><?=lwt_ring(94,40,'94% valid')?><span><b data-score>94%</b> valid</span></span>
                </div>
                <div class="board-cols" aria-hidden="true"><span>Document</span><span>Holder</span><span>Status</span></div>
                <?php foreach($hero_rows as $i=>[$ic,$t,$h,$cat,$d,$st,$cls]):?>
                <div class="board-row <?=$cls?>" style="--i:<?=$i?>">
                    <span class="br-doc"><span class="br-ico"><?=lwt_icon($ic,16)?></span><span><b><?=esc_html($t)?></b><small><?=esc_html($cat)?></small></span></span>
                    <span class="br-holder"><?=lwt_avatar($h,24)?><?=esc_html($h)?></span>
                    <span class="br-status"><span class="pill st-<?=$st?>" <?=$cls?'data-count="'.$d.'"':''?>><?=$d<0?'Expired '.abs($d).' days ago':($cls?'<span data-days>'.$d.'</span> days left':$d.' days left')?></span></span>
                </div>
                <?php endforeach?>
            </div>
            <div class="chat">
                <div class="msg in m1"><span class="msg-from"><?=lwt_mark(22)?>Lapsewren</span><p>Hi Carl, your <b>DOT medical card</b> expires in 12 days. When you have the new one, upload it here. No login needed.</p><span class="msg-btn"><?=lwt_icon('cloud-upload',15)?>Upload renewal</span></div>
                <div class="msg out m2"><span class="file"><?=lwt_icon('file-check',18)?><span><b>medical-card-2028.pdf</b><small>Expires Dec 2028</small></span></span><span class="bar"><i></i></span></div>
            </div>
            <span class="burst" aria-hidden="true"><?php for($i=0;$i<8;$i++):?><i style="--a:<?=$i*45?>deg"></i><?php endfor?></span>
            <button class="replay" type="button" data-replay><?=lwt_icon('rotate-ccw',15)?>Replay</button>
        </div>
    </div>
</section>

<section class="chips-band" aria-label="Documents people track with Lapsewren">
    <?php foreach([0,1] as $row):?>
    <div class="rail<?=$row?' rev':''?>" aria-hidden="<?=$row?'true':'false'?>">
        <div class="rail-track">
            <?php foreach([0,1] as $copy)foreach(array_slice(LWT_DOC_CHIPS,$row*9,9) as [$label,$ic]):?>
                <span class="chip"<?=$copy?' aria-hidden="true"':''?>><?=lwt_icon($ic,16)?><?=esc_html($label)?></span>
            <?php endforeach?>
        </div>
    </div>
    <?php endforeach?>
</section>

<section class="section sheet-sec" data-reveal-group>
    <div class="wrap two">
        <div class="copy">
            <p class="eyebrow">From spreadsheet to schedule</p>
            <h2 class="h-sec">The spreadsheet knows the dates. It just never tells anyone.</h2>
            <p class="lead">Most teams keep expiry dates in a sheet that someone is supposed to check. Lapsewren reads that sheet, puts every date on one timeline and does the checking every hour, so the reminder reaches the person who can actually renew.</p>
            <ul class="ticks">
                <li><?=lwt_icon('file-spreadsheet',18)?>Import a CSV with a title and an expiry column. Types, holders and owners come along if you have them.</li>
                <li><?=lwt_icon('alarm-clock',18)?>Reminders go out on the days you choose, to the people you choose.</li>
                <li><?=lwt_icon('history',18)?>Each renewal keeps the old dates and file, so you can show an inspector the history.</li>
            </ul>
        </div>
        <div class="morph" aria-hidden="true">
            <div class="sheet">
                <div class="sheet-bar"><i></i>expiry-dates-FINAL-v3.xlsx</div>
                <div class="sheet-grid">
                    <span class="sh">A</span><span class="sh">B</span><span class="sh">C</span>
                    <?php foreach([['Liability policy','6/30','ok'],['CPR: Dana','1/04','bad'],['Van 07 reg.','12/22','bad'],['Forklift: Theo','1/12','warn'],['Office lease','4/27','ok'],['Boiler cert.','12/18','bad']] as $i=>[$a,$b,$c]):?>
                    <span class="sc" style="--i:<?=$i?>"><?=esc_html($a)?></span><span class="sc" style="--i:<?=$i?>"><?=esc_html($b)?></span><span class="sc c-<?=$c?>" style="--i:<?=$i?>"><?=$c==='bad'?'??':($c==='warn'?'soon?':'')?></span>
                    <?php endforeach?>
                </div>
                <span class="sticky-note s1">Who checks this?</span>
                <span class="sticky-note s2">Expired last week</span>
            </div>
            <span class="morph-arrow"><?=lwt_icon('arrow-right',22)?></span>
            <div class="timeline-mini">
                <div class="tl-months"><span>Dec</span><span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span></div>
                <?php foreach([['People',[6,22]],['Fleet',[3,48]],['Safety',[2,14,70]],['Insurance',[92]],['Contracts',[78]]] as $i=>[$lane,$dots]):?>
                <div class="tl-lane" style="--i:<?=$i?>"><span><?=esc_html($lane)?></span><div><?php foreach($dots as $j=>$x):?><i class="<?=$x<10?'st-critical':($x<25?'st-due':'st-valid')?>" style="--x:<?=$x?>%;--j:<?=$i+$j?>"></i><?php endforeach?></div></div>
                <?php endforeach?>
                <span class="tl-today">Today</span>
            </div>
        </div>
    </div>
</section>

<section class="section how" id="how">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="eyebrow">How it works</p>
            <h2 class="h-sec">Three steps, then it runs by itself</h2>
        </header>
        <div class="how-grid" data-how>
            <div class="how-steps">
                <?php foreach([
                    ['file-plus','Add or import your documents','Type them in or import your spreadsheet. Pick a type and Lapsewren suggests the reminder days: 60, 30 and 7 days for a business license, 270 days ahead for a passport, 120 for a work visa. Attach the current copy and pick an owner.'],
                    ['workflow','Write your reminder rules','Rules read like sentences: when an insurance policy is 90 days from expiry, remind the admins and our broker. One rule can cover every document, one type or one category, and send on up to six days.'],
                    ['refresh-cw','Renew, and keep the history','Assign the renewal with a due date, or send the holder a private link to upload the new copy. Record the new expiry date and the reminders start over. The old version stays on file.'],
                ] as $i=>[$ic,$t,$p]):?>
                <article class="how-step" data-step="<?=$i?>">
                    <span class="num"><?=$i+1?></span>
                    <h3><?=lwt_icon($ic,20)?><?=esc_html($t)?></h3>
                    <p><?=esc_html($p)?></p>
                </article>
                <?php endforeach?>
            </div>
            <div class="how-device" aria-hidden="true">
                <div class="device">
                    <div class="screen sc0 on">
                        <div class="drop"><?=lwt_icon('file-spreadsheet',26)?><b>documents.csv</b><small>31 rows</small></div>
                        <?php foreach(['General liability policy','CPR: Dana Ruiz','Van 07 registration','Forklift: Theo L.','Boiler certificate'] as $i=>$r):?><div class="imp-row" style="--i:<?=$i?>"><?=lwt_icon('check',14)?><?=esc_html($r)?></div><?php endforeach?>
                    </div>
                    <div class="screen sc1">
                        <p class="rule-s">When <span class="tok">an insurance policy</span> is <span class="tok">90 days</span> before it expires, remind <span class="tok">the admins</span> and <span class="tok">our broker</span>.</p>
                        <div class="rule-line"><i style="--x:10%"></i><i style="--x:55%"></i><i class="end" style="--x:96%"></i></div>
                        <div class="rule-legend"><span>90 days</span><span>45 days</span><span>Expires</span></div>
                    </div>
                    <div class="screen sc2">
                        <div class="phone-up"><b>Upload your renewed card</b><span class="up-box"><?=lwt_icon('cloud-upload',22)?>card-front.jpg<i></i></span><span class="up-date">New expiry: Dec 2028</span></div>
                        <span class="stamp-ok"><?=lwt_icon('badge-check',18)?>Renewed</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section builder-sec">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="eyebrow">Reminder rules</p>
            <h2 class="h-sec">Try a rule</h2>
            <p class="lead">Pick the blanks. This is the same sentence you write in the app.</p>
        </header>
        <div class="builder" data-builder data-reveal>
            <p class="b-sentence">When
                <label><span class="sr">Which documents</span><select data-b="scope">
                    <option value="a CPR card" data-hold="Dana Ruiz" data-doc="CPR and first aid certificate">a CPR card</option>
                    <option value="an insurance policy" data-hold="Riverbend Brokers" data-doc="General liability policy">an insurance policy</option>
                    <option value="a vehicle registration" data-hold="Carl Jensen" data-doc="Vehicle registration: Van 07">a vehicle registration</option>
                    <option value="any document" data-hold="Theo Lindqvist" data-doc="Forklift operator evaluation">any document</option>
                </select></label>
                is
                <label><span class="sr">How many days before</span><select data-b="days"><option>90</option><option>60</option><option selected>30</option><option>14</option><option>7</option></select></label>
                days before it expires, remind
                <label><span class="sr">Who</span><select data-b="who"><option value="holder">the holder</option><option value="owner">the owner</option><option value="both">the owner and the holder</option></select></label>.
            </p>
            <div class="b-out">
                <div class="b-mail">
                    <span class="b-to"><?=lwt_icon('mail',15)?>To: <b data-b-to>Dana Ruiz (holder)</b></span>
                    <b class="b-subj" data-b-subj>Your CPR and first aid certificate expires in 30 days</b>
                    <p data-b-body>Hi Dana, this is a reminder that your CPR and first aid certificate expires in 30 days. When you have the renewed copy, upload it with this link. No account needed.</p>
                    <span class="msg-btn"><?=lwt_icon('cloud-upload',15)?>Upload renewal</span>
                </div>
                <div class="b-line">
                    <div class="b-track"><i class="b-pin" data-b-pin style="--x:75%"><span data-b-date>Sends in 90 days</span></i><i class="b-exp"><span>Expires</span></i></div>
                    <p class="b-note">Example: a document that expires 120 days from today.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section feats" data-reveal-group>
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="eyebrow">Features</p>
            <h2 class="h-sec">Built for the person who gets blamed when something lapses</h2>
        </header>
        <div class="feat-grid">
            <?php foreach([
                ['board','Countdown board','Every document with a color-coded countdown. Group by status, filter by category or owner, or switch to a twelve-month timeline.'],
                ['holder','Holder upload links','The employee or subcontractor gets a private link, uploads the new copy and its expiry date. You check it and record it.'],
                ['assign','Renewals with an owner','Start a renewal, assign it to a teammate with a due date and see what is overdue.'],
                ['bell','Alerts inbox','Reminders, uploads, renewals and expiries land in one inbox, with an unread count for each person.'],
                ['roles','Roles and permissions','Owners, admins, managers and members. Members see only their own documents, checked on the server.'],
                ['csv','CSV in and out','Bring your spreadsheet in and take a clean list out for an auditor, an insurer or an inspector.'],
                ['digest','Monday digest','On Business, everyone gets a Monday email listing what expires in the next 30 days among the documents they can see.'],
                ['versions','Version history','Each renewal keeps the old issue and expiry dates and the old file, with who replaced it and when.'],
            ] as $i=>[$k,$t,$p]):?>
            <article class="feat f-<?=$k?>" data-reveal style="--i:<?=$i%4?>">
                <div class="f-art" aria-hidden="true">
                    <?php if($k==='board'):?><i class="st-valid"></i><i class="st-due"></i><i class="st-critical"></i><i class="st-expired"></i>
                    <?php elseif($k==='holder'):?><span class="ph"><b></b><em></em></span>
                    <?php elseif($k==='assign'):?><?=lwt_avatar('Luis Ferreira',30)?><span class="due-chip"><?=lwt_icon('calendar-clock',13)?>Due Jan 9</span>
                    <?php elseif($k==='bell'):?><span class="bell"><?=lwt_icon('bell',26)?><em>3</em></span><span class="stack"><i></i><i></i><i></i></span>
                    <?php elseif($k==='roles'):?><span class="grid-r"><?php for($j=0;$j<12;$j++):?><i style="--j:<?=$j?>" class="<?=in_array($j,[3,7,10,11],true)?'off':''?>"></i><?php endfor?></span>
                    <?php elseif($k==='csv'):?><span class="csv"><i></i><i></i><i></i><i></i></span>
                    <?php elseif($k==='digest'):?><span class="env"><?=lwt_icon('mail',28)?></span><span class="lines"><i></i><i></i></span>
                    <?php else:?><span class="cards"><i></i><i></i><i></i></span><?php endif?>
                </div>
                <h3><?=esc_html($t)?></h3>
                <p><?=esc_html($p)?></p>
            </article>
            <?php endforeach?>
        </div>
    </div>
</section>

<section class="section inds">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="eyebrow">Who uses it</p>
            <h2 class="h-sec">Whatever expires in your line of work</h2>
        </header>
        <div class="tabs" data-tabs data-reveal>
            <div class="tab-list" role="tablist" aria-label="Industries">
                <?php $first=true;foreach(LWT_INDUSTRIES as $k=>[$label,$ic]):?>
                <button type="button" role="tab" id="tab-<?=$k?>" aria-controls="panel-<?=$k?>" aria-selected="<?=$first?'true':'false'?>" tabindex="<?=$first?'0':'-1'?>"><?=lwt_icon($ic,17)?><?=esc_html($label)?></button>
                <?php $first=false;endforeach?>
            </div>
            <?php $first=true;foreach(LWT_INDUSTRIES as $k=>[$label,$ic,$desc,$chips]):?>
            <div class="tab-panel<?=$first?' on':''?>" role="tabpanel" id="panel-<?=$k?>" aria-labelledby="tab-<?=$k?>">
                <div>
                    <h3><?=esc_html($label)?></h3>
                    <p><?=esc_html($desc)?></p>
                    <a class="link" href="<?=esc_url(lw_url('reviews',['industry'=>$k]))?>">Read what <?=esc_html(mb_strtolower($label))?> teams say<?=lwt_icon('arrow-right',16)?></a>
                </div>
                <ul class="ind-chips"><?php foreach($chips as $j=>$c):?><li style="--j:<?=$j?>"><span class="pill st-<?=['valid','due','valid','critical','valid','due'][$j]?>"></span><?=esc_html($c)?></li><?php endforeach?></ul>
            </div>
            <?php $first=false;endforeach?>
        </div>
    </div>
</section>

<section class="section reviews-band">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="eyebrow">Reviews</p>
            <h2 class="h-sec">The quiet that comes after</h2>
            <p class="note-label"><?=lwt_icon('info',15)?>Sample reviews written for this template.</p>
        </header>
    </div>
    <div class="rail slow">
        <div class="rail-track">
            <?php foreach([0,1] as $copy)foreach(array_slice(LWT_REVIEWS,0,8) as [$n,$role,$ind,$city,$q,$h]):?>
            <figure class="rev"<?=$copy?' aria-hidden="true"':''?>>
                <span class="stars" aria-label="5 out of 5"><?php for($s=0;$s<5;$s++)echo lwt_icon('star',15)?></span>
                <blockquote><b><?=esc_html($h)?></b> <?=esc_html($q)?></blockquote>
                <figcaption><?=lwt_avatar($n,34)?><span><b><?=esc_html($n)?></b><small><?=esc_html($role.' · '.$city)?></small></span></figcaption>
            </figure>
            <?php endforeach?>
        </div>
    </div>
    <p class="center"><a class="btn ghost" href="<?=esc_url(lw_url('reviews'))?>">Read all reviews</a></p>
</section>

<section class="section price-sec">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="eyebrow">Pricing</p>
            <h2 class="h-sec">One price for the whole workspace</h2>
            <p class="lead">No per-person fees. Start free, try Team for 14 days, and pay only when you outgrow 25 documents.</p>
            <?php lwt_cycle_toggle()?>
        </header>
        <?php lwt_plan_cards()?>
        <p class="center"><a class="link" href="<?=esc_url(lw_url('pricing'))?>">Compare plans in detail<?=lwt_icon('arrow-right',16)?></a></p>
    </div>
</section>

<section class="section faq-sec">
    <div class="wrap narrow">
        <header class="sec-head" data-reveal><p class="eyebrow">Questions</p><h2 class="h-sec">Before you start</h2></header>
        <?php lwt_faq(array_slice(LWT_FAQ,0,6))?>
    </div>
</section>

<section class="cta-band">
    <div class="wrap cta-inner" data-reveal>
        <div class="cta-wren" aria-hidden="true"><?=lwt_mark(120,'hop')?></div>
        <div>
            <h2 class="h-sec">Stop finding out from the inspector.</h2>
            <p>Bring your spreadsheet. Your first reminders can go out this afternoon.</p>
        </div>
        <p class="actions"><a class="btn coral big" href="<?=esc_url(lw_url('signup'))?>">Start free</a><a class="btn on-dark big" href="<?=esc_url(lw_url('book-a-demo'))?>">Book a demo</a></p>
    </div>
</section>
