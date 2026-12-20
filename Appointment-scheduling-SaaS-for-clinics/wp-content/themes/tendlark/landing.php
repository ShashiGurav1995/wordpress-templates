<?php
$specs=tt_specialties();
$reviews=tl_reviews();
$quote=$reviews[0]??null;
// Hero calendar: [column, start hour offset in quarter hours from 8:00, length in quarters, label, patient, colour index]
$blocks=[[0,0,4,'Initial assessment','Ava T.',0],[0,5,2,'Follow-up','Noah B.',1],[0,8,2,'Follow-up','Isla M.',1],[0,12,4,'Initial assessment','Ethan C.',0],
    [1,2,2,'Follow-up','Zara A.',1],[1,4,3,'Clinical Pilates','Lucas F.',3],[1,9,1,'Video check-in','Mia K.',4],[1,13,2,'Follow-up','Oliver G.',1],
    [2,1,3,'Sports massage','Chloe N.',2],[2,6,3,'Sports massage','Arjun M.',2],[2,14,3,'Sports massage','Ruby S.',2]];
$hues=['#13A08A','#3D7BE0','#E0723D','#9B5BD6','#D6457A'];
?>
<section class="hero">
    <div class="hero-sky" aria-hidden="true"><i class="blob b1"></i><i class="blob b2"></i><i class="blob b3"></i><span class="hero-grid"></span></div>
    <div class="wrap hero-inner">
        <div class="hero-copy">
            <p class="eyebrow reveal"><span class="pulse-dot"></span>Appointment scheduling SaaS for clinics</p>
            <h1 class="hero-title split">Appointment scheduling for clinics, <em>without the phone tag.</em></h1>
            <p class="lede reveal" style="--i:2">Patients book online at any hour. Your team shares one live calendar with the right permissions, and reminders go out on their own. Made for small and mid-sized clinics.</p>
            <p class="rotator reveal" style="--i:3" aria-label="Built for physiotherapy, dental, chiropractic, counselling and family practices">
                <span aria-hidden="true">Built for</span>
                <span class="rotator-words" aria-hidden="true"><b>physio clinics</b><b>dental practices</b><b>chiropractors</b><b>counselling rooms</b><b>family practices</b></span>
            </p>
            <div class="hero-cta reveal" style="--i:4">
                <?=tt_cta('Start 14-day free trial')?>
                <a class="btn btn-ghost" href="#workflow"><?=tt_icon('play',16)?><span>See the workflow</span></a>
            </div>
            <ul class="hero-proof reveal" style="--i:5">
                <li><?=tt_icon('check',16)?>No card needed</li>
                <li><?=tt_icon('check',16)?>Set up in an afternoon</li>
                <li><?=tt_icon('check',16)?>From $29 a month</li>
            </ul>
        </div>

        <div class="hero-stage" id="hero-stage" aria-label="Animated preview of the Tendlark calendar and booking page" role="img">
            <div class="app-frame depth" data-depth="10">
                <div class="frame-bar"><i></i><i></i><i></i><span>app.tendlark / today</span></div>
                <div class="frame-body">
                    <aside class="frame-side" aria-hidden="true"><?=tt_mark(26)?><span class="on"><?=tt_icon('calendar',16)?></span><span><?=tt_icon('layout-dashboard',16)?></span><span><?=tt_icon('users',16)?></span><span><?=tt_icon('bell',16)?><i class="ping"></i></span><span><?=tt_icon('credit-card',16)?></span></aside>
                    <div class="frame-main">
                        <div class="frame-top">
                            <div><small>Harbourside Physio</small><b>Today</b></div>
                            <div class="kpis">
                                <span class="kpi"><small>Booked today</small><b data-count="23" data-live>23</b></span>
                                <span class="kpi"><small>Booked online</small><b>46%</b></span>
                                <span class="kpi kpi-ok"><small>No-shows</small><b>3%</b></span>
                            </div>
                        </div>
                        <div class="cal" style="--rows:18">
                            <div class="cal-head"><span></span><span>Maya</span><span>Sam</span><span>Aiko</span></div>
                            <div class="cal-body">
                                <div class="cal-rail" aria-hidden="true"><?php for($h=8;$h<=12;$h++):?><small><?=$h>12?$h-12:$h?><?=$h<12?'am':'pm'?></small><?php endfor?></div>
                                <?php for($c=0;$c<3;$c++):?><div class="cal-col" data-col="<?=$c?>"></div><?php endfor?>
                                <?php foreach($blocks as $i=>[$col,$q,$len,$label,$who,$hue]):?>
                                <div class="blk" style="--col:<?=$col?>;--q:<?=$q?>;--len:<?=$len?>;--c:<?=$hues[$hue]?>;--d:<?=$i?>"><b><?=esc_html($label)?></b><small><?=esc_html($who)?></small></div>
                                <?php endforeach?>
                                <div class="blk blk-new" style="--col:0;--q:16;--len:2;--c:<?=$hues[1]?>"><b>Follow-up</b><small>Sofia C. · online</small></div>
                                <div class="blk blk-move" style="--col:0;--q:10;--len:2;--c:<?=$hues[1]?>"><b>Follow-up</b><small>Ben A.</small></div>
                                <span class="now-line" style="--q:7"><i></i></span>
                                <span class="cursor" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24"><path d="M5 3l14 8-6 2-2 6z" fill="#0E1B2A" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/></svg></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="phone depth" data-depth="22">
                <div class="phone-notch"></div>
                <div class="phone-screen">
                    <p class="ph-clinic"><?=tt_mark(18)?>Harbourside Physio</p>
                    <p class="ph-step">Follow-up treatment · 30 min</p>
                    <div class="ph-days"><span>Mon<b>13</b></span><span class="on">Tue<b>14</b></span><span>Wed<b>15</b></span><span>Thu<b>16</b></span></div>
                    <div class="ph-times"><span>9:15</span><span>10:00</span><span>11:30</span><span class="target">12:00</span><span>1:45</span><span>3:30</span></div>
                    <span class="ph-btn">Book 12:00 pm</span>
                    <div class="ph-done"><span class="ph-check"><?=tt_icon('check',26)?></span><b>You're booked</b><small>Tue 14 Dec, 12:00 pm<br>Confirmation sent</small></div>
                    <span class="tap" aria-hidden="true"></span>
                </div>
            </div>
            <div class="toasts" aria-hidden="true">
                <div class="toast t1"><span class="t-ic"><?=tt_icon('calendar-plus',16)?></span><span><b>New online booking</b><small>Sofia C. · Follow-up · 12:00 pm</small></span></div>
                <div class="toast t2"><span class="t-ic t-blue"><?=tt_icon('repeat',16)?></span><span><b>Moved to Sam</b><small>Ben A. notified by email</small></span></div>
                <div class="toast t3"><span class="t-ic t-amber"><?=tt_icon('bell-ring',16)?></span><span><b>Reminders sent</b><small>31 patients for tomorrow</small></span></div>
            </div>
        </div>
    </div>
</section>

<section class="marquee" aria-label="Clinic types Tendlark is built for">
    <div class="marquee-track">
        <?php for($r=0;$r<2;$r++):?><ul <?=$r?'aria-hidden="true"':''?>>
        <?php foreach([['bone','Physiotherapy'],['smile','Dental'],['activity','Chiropractic'],['brain','Counselling'],['stethoscope','Family practice'],['hand','Sports massage'],['heart-pulse','Osteopathy'],['leaf','Acupuncture'],['eye','Optometry'],['baby','Paediatrics'],['sparkles','Aesthetics']] as [$ic,$l]):?>
            <li><?=tt_icon($ic,18)?><?=esc_html($l)?></li>
        <?php endforeach?></ul><?php endfor?>
    </div>
</section>

<section class="section chaos" id="chaos">
    <div class="wrap chaos-inner">
        <div class="chaos-copy">
            <p class="eyebrow reveal">The phone-and-diary routine</p>
            <h2 class="split">Your front desk spends the morning <em>on hold with itself.</em></h2>
            <p class="reveal" style="--i:2">Voicemails to return, a paper diary only one person can hold, a spreadsheet nobody trusts, and the 3pm slot that somehow got booked twice. Scroll, and watch it settle.</p>
        </div>
        <div class="chaos-stage scrub" data-scrub>
            <figure class="chaos-photo"><img src="<?=esc_url(tt_asset('phone-call.webp'))?>" width="900" height="1350" alt="A clinician on the phone at her desk, taking notes" loading="lazy"></figure>
            <span class="sticky-note n1" style="--dx:-140px;--dy:-90px;--r:-14deg"><?=tt_icon('phone',15)?>Voicemail (7)</span>
            <span class="sticky-note n2" style="--dx:160px;--dy:-60px;--r:12deg"><?=tt_icon('circle-help',15)?>Who moved Tue 3pm?</span>
            <span class="sticky-note n3" style="--dx:-120px;--dy:120px;--r:9deg"><?=tt_icon('triangle-alert',15)?>Room 2 double-booked</span>
            <span class="sticky-note n4" style="--dx:170px;--dy:110px;--r:-10deg"><?=tt_icon('user-x',15)?>No-show, again</span>
            <span class="sticky-note n5" style="--dx:30px;--dy:-170px;--r:6deg"><?=tt_icon('file-spreadsheet',15)?>rota_FINAL_v3.xlsx</span>
            <div class="calm-card">
                <p class="calm-head"><?=tt_mark(22)?><b>Tomorrow, sorted</b></p>
                <ul>
                    <li><?=tt_icon('circle-check',16)?>31 appointments, all confirmed</li>
                    <li><?=tt_icon('circle-check',16)?>Reminders sent at 9:00 am</li>
                    <li><?=tt_icon('circle-check',16)?>2 cancellations, both rebooked online</li>
                    <li><?=tt_icon('circle-check',16)?>0 double bookings</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section story" id="workflow">
    <div class="wrap">
        <div class="section-head center">
            <p class="eyebrow reveal">One core workflow, end to end</p>
            <h2 class="split">From the patient's tap <em>to the end of the day.</em></h2>
        </div>
        <div class="story-grid">
            <div class="story-stage" aria-hidden="true">
                <div class="story-device" data-step="0">
                    <div class="sc sc0">
                        <p class="sc-title">Book with Harbourside Physio</p>
                        <div class="sc-svc"><span class="on"><?=tt_icon('bone',16)?>Initial assessment<small>60 min · $95</small></span><span><?=tt_icon('repeat',16)?>Follow-up<small>30 min · $65</small></span></div>
                        <div class="sc-slots"><span>9:00</span><span>9:15</span><span class="pick">10:30</span><span>11:45</span><span>2:00</span><span>4:15</span></div>
                        <span class="sc-btn">Confirm 10:30 am</span>
                    </div>
                    <div class="sc sc1">
                        <p class="sc-title"><?=tt_icon('inbox',16)?>Requests to approve</p>
                        <div class="req"><?=tt_face('IM','#13A08A',30)?><span><b>Isla Moreno</b><small>Initial assessment · Wed 10:30 am</small></span><span class="sc-approve"><?=tt_icon('check',15)?>Approve</span></div>
                        <div class="req dim"><?=tt_face('KR','#3D7BE0',30)?><span><b>Kai Robinson</b><small>Follow-up · Thu 9:15 am</small></span><span class="sc-approve ghost">Approve</span></div>
                    </div>
                    <div class="sc sc2">
                        <div class="mail"><p><?=tt_icon('mail',16)?><b>Harbourside Physio: reminder for tomorrow</b></p><p>Hi Isla, a reminder of your Initial assessment with Maya Okafor on Wednesday at 10:30 am.</p><p class="mail-link">Can't make it? Cancel here</p></div>
                        <p class="sc-note"><?=tt_icon('clock',15)?>Sent automatically, 24 hours before</p>
                    </div>
                    <div class="sc sc3">
                        <p class="sc-title"><?=tt_icon('list-checks',16)?>Today, Maya</p>
                        <div class="row"><b>9:00</b><span>Ava Thompson</span><em class="st st-done">Completed</em></div>
                        <div class="row hl"><b>10:30</b><span>Isla Moreno</span><em class="st st-flip"><i>Confirmed</i><i>Checked in</i></em></div>
                        <div class="row"><b>11:45</b><span>Theo Walsh</span><em class="st">Confirmed</em></div>
                    </div>
                    <div class="sc sc4">
                        <p class="sc-title"><?=tt_icon('gauge',16)?>Last 14 days</p>
                        <div class="bars"><?php foreach([42,55,61,38,70,66,30,48,58,73,64,80,52,68] as $i=>$v):?><i style="--v:<?=$v?>;--i:<?=$i?>"></i><?php endforeach?></div>
                        <div class="sc-kpis"><span><b>212</b><small>appointments</small></span><span><b>48%</b><small>booked online</small></span><span><b>3.1%</b><small>no-shows</small></span></div>
                    </div>
                </div>
                <div class="story-progress"><i></i></div>
            </div>
            <ol class="story-steps">
                <?php foreach([
                    ['calendar-check','A patient books online','They pick a service, a practitioner or "anyone", and a time that is really free. No account, no phone call. The time is locked to them the moment they confirm.'],
                    ['inbox','The clinic confirms','Bookings can be confirmed instantly, or arrive as requests your front desk approves with one click. Everyone involved gets an alert.'],
                    ['bell-ring','Reminders go out by themselves','About 24 hours before, the patient gets a reminder with a link to cancel, so a time they can\'t use goes back on the booking page.'],
                    ['user-check','Check-in and treatment','Practitioners see their own day and mark patients checked in, completed or no-show. The front desk sees every calendar.'],
                    ['trending-up','The dashboard closes the loop','Bookings, online share, no-shows and how full the day is, on one screen for the owner, without a spreadsheet.'],
                ] as $i=>[$ic,$t,$d]):?>
                <li class="story-step" data-step="<?=$i?>"><span class="step-ic"><?=tt_icon($ic,20)?></span><span class="step-n">0<?=$i+1?></span><h3><?=esc_html($t)?></h3><p><?=esc_html($d)?></p></li>
                <?php endforeach?>
            </ol>
        </div>
    </div>
</section>

<section class="section bento-sec" id="platform">
    <div class="wrap">
        <div class="section-head">
            <p class="eyebrow reveal">Everything a clinic SaaS needs, nothing it doesn't</p>
            <h2 class="split">A narrow MVP, <em>built properly.</em></h2>
            <p class="reveal" style="--i:2">Seven pieces, each one finished: accounts, a workspace per clinic, role permissions, a dashboard, the appointment workflow, alerts and plans that are ready for billing.</p>
        </div>
        <div class="bento">
            <article class="tile t-auth spot reveal" style="--i:0">
                <span class="tile-ic"><?=tt_icon('lock',20)?></span><h3>Sign-up and login</h3><p>Create a clinic in one form. Passwords are hashed by WordPress, forms are protected against bots, and login attempts are rate-limited.</p>
                <div class="mini-login" aria-hidden="true"><span class="ml-field"><i class="typing">maya@harbourside</i></span><span class="ml-field dots">••••••••••••</span><span class="ml-btn"><?=tt_icon('log-in',14)?>Log in</span></div>
            </article>
            <article class="tile t-ws spot reveal" style="--i:1">
                <span class="tile-ic"><?=tt_icon('building-2',20)?></span><h3>A workspace per clinic</h3><p>Your team, services, patients, hours and booking page live in one workspace, separate from every other clinic.</p>
                <div class="stack" aria-hidden="true"><?php foreach(['#13A08A','#3D7BE0','#E0723D','#9B5BD6'] as $i=>$c):?><span style="--c:<?=$c?>;--i:<?=$i?>"><?=esc_html(['MO','SW','AT','LM'][$i])?></span><?php endforeach?><em>+ invite</em></div>
            </article>
            <article class="tile t-roles spot reveal" style="--i:2">
                <span class="tile-ic"><?=tt_icon('shield-check',20)?></span><h3>Role-based access</h3><p>Owner, Admin, Front desk and Practitioner. Each sees exactly what their job needs.</p>
                <div class="mini-matrix" aria-hidden="true">
                    <?php $mm=['Calendar'=>[1,1,1,1],'Patients'=>[1,1,1,0],'Team'=>[1,1,0,0],'Billing'=>[1,0,0,0]]; $k=0; foreach($mm as $label=>$cells):?>
                    <span class="mm-label"><?=esc_html($label)?></span><?php foreach($cells as $c):?><i class="<?=$c?'y':'n'?>" style="--k:<?=$k++?>"></i><?php endforeach?>
                    <?php endforeach?>
                </div>
            </article>
            <article class="tile t-dash spot reveal" style="--i:3">
                <span class="tile-ic"><?=tt_icon('layout-dashboard',20)?></span><h3>A dashboard that answers "how's today?"</h3><p>Today's appointments, the week ahead, online share, no-show rate and how full each calendar is.</p>
                <svg class="spark" viewBox="0 0 300 90" aria-hidden="true"><defs><linearGradient id="sg" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#13A08A" stop-opacity=".35"/><stop offset="1" stop-color="#13A08A" stop-opacity="0"/></linearGradient></defs><path class="spark-fill" d="M0 70 L30 62 L60 66 L90 48 L120 52 L150 36 L180 42 L210 26 L240 30 L270 14 L300 18 L300 90 L0 90Z" fill="url(#sg)"/><path class="draw" d="M0 70 L30 62 L60 66 L90 48 L120 52 L150 36 L180 42 L210 26 L240 30 L270 14 L300 18" fill="none" stroke="#13A08A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </article>
            <article class="tile t-crud spot reveal" style="--i:4">
                <span class="tile-ic"><?=tt_icon('clipboard-list',20)?></span><h3>The appointment workflow</h3><p>Create, reschedule by drag and drop, confirm, check in, complete or cancel. Patients, services and the team are managed the same way.</p>
                <div class="crud-rows" aria-hidden="true"><span><b>10:30</b>Isla Moreno<em class="pill p-new">Created</em></span><span><b>11:45</b>Theo Walsh<em class="pill p-edit">Moved</em></span><span><b>2:00</b>Ruby Sinclair<em class="pill p-del">Cancelled</em></span></div>
            </article>
            <article class="tile t-alerts spot reveal" style="--i:5">
                <span class="tile-ic bell"><?=tt_icon('bell',20)?></span><h3>Alerts</h3><p>Online bookings, cancellations, moves, no-shows, new team members and billing, delivered to the people who need them.</p>
                <div class="alert-stack" aria-hidden="true"><span><?=tt_icon('calendar-plus',14)?>Online booking · 12:00</span><span><?=tt_icon('calendar-x',14)?>Cancelled · 2:00 pm</span><span><?=tt_icon('user-plus',14)?>Leo joined as Front desk</span></div>
            </article>
            <article class="tile t-bill spot reveal" style="--i:6">
                <span class="tile-ic"><?=tt_icon('credit-card',20)?></span><h3>Billing-ready plans</h3><p>Three plans with seat and booking limits enforced, a 14-day trial, monthly or yearly cycles, invoices and a hook for your payment provider.</p>
                <div class="mini-plan" aria-hidden="true"><span class="mp-toggle"><i>Monthly</i><i>Yearly</i></span><b class="mp-price"><span>$79</span><span>$790</span></b><small>Clinic plan</small></div>
            </article>
        </div>
    </div>
</section>

<section class="section roles" id="roles">
    <div class="wrap roles-inner">
        <div>
            <p class="eyebrow reveal">Role permissions</p>
            <h2 class="split">The right view <em>for every chair in the clinic.</em></h2>
            <div class="role-tabs" role="tablist" aria-label="Roles">
                <?php foreach(TL_ROLES as $key=>$label):?>
                <button type="button" role="tab" class="role-tab" data-role="<?=esc_attr($key)?>" aria-selected="<?=$key==='frontdesk'?'true':'false'?>"><?=esc_html($label)?></button>
                <?php endforeach?>
            </div>
            <?php foreach(TL_ROLE_NOTES as $key=>$note):?><p class="role-note" data-role-note="<?=esc_attr($key)?>" <?=$key==='frontdesk'?'':'hidden'?>><?=esc_html($note)?></p><?php endforeach?>
        </div>
        <div class="matrix-wrap reveal">
            <table class="matrix" data-active="frontdesk">
                <caption class="sr">What each role can do</caption>
                <thead><tr><th scope="col">Permission</th><?php foreach(TL_ROLES as $key=>$label):?><th scope="col" data-col="<?=esc_attr($key)?>"><?=esc_html($label)?></th><?php endforeach?></tr></thead>
                <tbody>
                <?php $r=0; foreach(TL_PERM_LABELS as $perm=>$label):?>
                <tr style="--r:<?=$r++?>"><th scope="row"><?=esc_html($label)?></th><?php foreach(TL_ROLES as $key=>$x): $y=in_array($key,TL_PERMS[$perm],true);?><td data-col="<?=esc_attr($key)?>"><?=$y?'<span class="yes">'.tt_icon('check',15).'<span class="sr">Yes</span></span>':'<span class="no"><span class="sr">No</span></span>'?></td><?php endforeach?></tr>
                <?php endforeach?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section facts">
    <div class="wrap facts-grid">
        <?php foreach([[15,'-minute slot grid','Every practitioner\'s time is locked in 15-minute blocks, so a time can only be booked once.'],[4,' roles','Owner, Admin, Front desk and Practitioner, each with its own permissions.'],[14,'-day free trial','The full Clinic plan, with no card needed.'],[24,' hours','Before each appointment, patients get a reminder with a cancel link.']] as $i=>[$n,$unit,$text]):?>
        <div class="fact reveal" style="--i:<?=$i?>"><p class="fact-n"><b data-count="<?=$n?>">0</b><span><?=esc_html($unit)?></span></p><p><?=esc_html($text)?></p></div>
        <?php endforeach?>
    </div>
</section>

<section class="section photo-band">
    <div class="wrap photo-grid">
        <figure class="ph ph-a parallax" data-speed="-0.06"><img src="<?=esc_url(tt_asset('frontdesk.webp'))?>" width="943" height="671" alt="Two members of a clinic's front desk team at the reception counter" loading="lazy"></figure>
        <figure class="ph ph-b parallax" data-speed="0.08"><img src="<?=esc_url(tt_asset('physio.webp'))?>" width="1024" height="683" alt="A physiotherapist guides a patient through a resistance-band exercise" loading="lazy"></figure>
        <?php if($quote):?>
        <blockquote class="big-quote reveal">
            <?=tt_icon('quote',34)?>
            <p><?=esc_html($quote->post_content)?></p>
            <footer><b><?=esc_html($quote->post_title)?></b>, <?=esc_html(tl_meta($quote,'role'))?>, <?=esc_html(tl_meta($quote,'clinic'))?><?php if(tl_is_sample($quote)):?> <span class="tag">Sample review</span><?php endif?></footer>
        </blockquote>
        <?php endif?>
    </div>
</section>

<section class="section pricing-teaser" id="pricing">
    <div class="wrap">
        <div class="section-head center">
            <p class="eyebrow reveal">Pricing</p>
            <h2 class="split">One price per clinic, <em>not per patient.</em></h2>
            <?php require __DIR__.'/part-cycle.php'?>
        </div>
        <?php require __DIR__.'/part-plans.php'?>
    </div>
</section>

<section class="section specialties">
    <div class="wrap">
        <div class="section-head">
            <p class="eyebrow reveal">Set up for your kind of clinic</p>
            <h2 class="split">Same calendar, <em>different days.</em></h2>
        </div>
        <div class="spec-grid">
            <?php $i=0; foreach($specs as $slug=>$s):?>
            <a class="spec spot reveal" style="--i:<?=$i++?>" href="<?=esc_url(tl_url('clinics/'.$slug))?>">
                <span class="spec-ic"><?=tt_icon($s['icon'],22)?></span>
                <h3><?=esc_html($s['label'])?></h3>
                <p><?=esc_html(wp_trim_words($s['intro'],18))?></p>
                <span class="more">Scheduling for <?=esc_html(strtolower($s['label']))?><?=tt_icon('arrow-right',16)?></span>
            </a>
            <?php endforeach?>
            <a class="spec spec-compare spot reveal" style="--i:<?=$i?>" href="<?=esc_url(tl_url('compare'))?>">
                <span class="spec-ic"><?=tt_icon('scale',22)?></span>
                <h3>Still deciding?</h3>
                <p>Fair comparisons with paper diaries, spreadsheets, phone-only booking and full practice suites.</p>
                <span class="more">Compare options<?=tt_icon('arrow-right',16)?></span>
            </a>
        </div>
    </div>
</section>

<section class="section faq-sec">
    <div class="wrap narrow">
        <div class="section-head center"><p class="eyebrow reveal">Questions</p><h2 class="split">Before you <em>start your trial.</em></h2></div>
        <?php tt_faq(tt_home_faq())?>
    </div>
</section>
