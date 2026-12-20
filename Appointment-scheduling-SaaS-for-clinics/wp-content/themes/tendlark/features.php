<?php
$sample=get_option('tl_sample_ids');
$sample_ws=!empty($sample['ws'][0])?get_post($sample['ws'][0]):null;
?>
<section class="page-hero">
    <div class="hero-sky soft" aria-hidden="true"><i class="blob b1"></i><i class="blob b2"></i></div>
    <div class="wrap narrow center">
        <p class="eyebrow reveal">Online booking</p>
        <h1 class="split">Online booking software <em>for clinics.</em></h1>
        <p class="lede reveal" style="--i:2">Give every patient a booking page that only offers times your practitioners can really take, then let reminders, alerts and your dashboard do the follow-up.</p>
        <div class="hero-cta center reveal" style="--i:3">
            <?=tt_cta()?>
            <?php if($sample_ws):?><a class="btn btn-ghost" href="<?=esc_url(tl_url('book/'.$sample_ws->post_name))?>"><?=tt_icon('external-link',16)?><span>Try the sample booking page</span></a><?php endif?>
        </div>
    </div>
</section>

<section class="section anatomy">
    <div class="wrap anatomy-grid">
        <div class="anatomy-mock reveal" aria-hidden="true">
            <div class="bp">
                <div class="bp-head"><?=tt_mark(30)?><span><b>Harbourside Physio &amp; Rehab</b><small>18 Wharf Lane · (207) 555-0142</small></span></div>
                <div class="bp-row"><span class="bp-svc on"><b>Initial assessment</b><small>60 min · $95</small></span><span class="bp-svc"><b>Follow-up treatment</b><small>30 min · $65</small></span></div>
                <div class="bp-row bp-people"><span class="on">Anyone</span><span>Maya</span><span>Sam</span></div>
                <div class="bp-days"><?php foreach(['Mon 13','Tue 14','Wed 15','Thu 16','Fri 17'] as $i=>$d):?><span class="<?=$i===1?'on':''?>"><?=esc_html($d)?></span><?php endforeach?></div>
                <div class="bp-times"><?php foreach(['8:00','9:15','10:30','11:00','1:45','3:00','4:30','5:15'] as $i=>$t):?><span class="<?=$i===2?'on':''?>"><?=esc_html($t)?></span><?php endforeach?></div>
                <div class="bp-form"><span>Your full name</span><span>Email</span><span>Phone</span></div>
                <span class="bp-btn">Book Tue 14, 10:30 am</span>
            </div>
            <?php foreach([[1,'12%','8%'],[2,'34%','2%'],[3,'54%','90%'],[4,'76%','4%'],[5,'92%','86%']] as [$n,$top,$left]):?><span class="pin" style="--top:<?=$top?>;--left:<?=$left?>;--n:<?=$n?>"><?=$n?></span><?php endforeach?>
        </div>
        <ol class="anatomy-list">
            <?php foreach([
                ['Services, with length and price','Patients see what each appointment is, how long it takes and what it costs before they choose.'],
                ['A practitioner, or anyone','Patients can ask for a person, or choose "anyone" and get the first free practitioner. Tendlark gives the time to whoever has the lightest day.'],
                ['Only times that are really free','Times come from each person\'s working hours inside the clinic\'s opening hours, minus everything already booked, your minimum notice and any buffer.'],
                ['Three details, nothing clinical','Name, email and phone. The optional note asks patients not to share health details.'],
                ['A confirmation they can act on','Patients get an email with a link to view or cancel, up to your cancellation window.'],
            ] as $i=>[$t,$d]):?>
            <li class="reveal" style="--i:<?=$i?>"><span class="num"><?=$i+1?></span><div><h3><?=esc_html($t)?></h3><p><?=esc_html($d)?></p></div></li>
            <?php endforeach?>
        </ol>
    </div>
</section>

<section class="section rules-sec">
    <div class="wrap">
        <div class="section-head center"><p class="eyebrow reveal">Booking rules</p><h2 class="split">Your clinic's rules, <em>enforced every time.</em></h2></div>
        <div class="rules-grid">
            <?php foreach([
                ['timer','Minimum notice','From none to two days. Stops a booking landing ten minutes before an appointment.','2 hours'],
                ['calendar-days','How far ahead','Open your calendar 7 to 90 days ahead.','30 days'],
                ['coffee','Buffer time','0, 15 or 30 minutes after each appointment for notes or a room reset.','15 min'],
                ['calendar-x','Cancellation window','Patients can cancel online up to this point. After it, they\'re asked to call.','24 hours'],
                ['inbox','Approve requests','On Clinic and Group, online bookings can arrive as requests for the front desk to confirm.','On'],
                ['ban','Pause online booking','Close the booking page during a holiday without touching anyone\'s hours.','Off'],
            ] as $i=>[$ic,$t,$d,$v]):?>
            <article class="rule spot reveal" style="--i:<?=$i?>"><span class="rule-ic"><?=tt_icon($ic,20)?></span><h3><?=esc_html($t)?></h3><p><?=esc_html($d)?></p><span class="rule-val"><?=esc_html($v)?></span></article>
            <?php endforeach?>
        </div>
    </div>
</section>

<section class="section split-sec">
    <div class="wrap split-grid">
        <figure class="split-photo reveal"><img src="<?=esc_url(tt_asset('consult.webp'))?>" width="1024" height="683" alt="A clinician and a patient talking across a desk" loading="lazy"></figure>
        <div>
            <p class="eyebrow reveal">For the team</p>
            <h2 class="split">The calendar <em>everyone trusts.</em></h2>
            <ul class="ticks">
                <?php foreach([
                    'Day view with a column per practitioner, and a week view for one person or everyone.',
                    'Drag an appointment to a new time or another practitioner. The patient is emailed.',
                    'Book from an empty slot in two clicks, for an existing patient or a new one.',
                    'Confirm, check in, complete, mark a no-show or cancel, with the right people alerted.',
                    'Working hours for each person, inside the clinic\'s opening hours.',
                    'CSV export of any date range on the Clinic and Group plans.',
                ] as $i=>$t):?><li class="reveal" style="--i:<?=$i?>"><?=tt_icon('circle-check',18)?><?=esc_html($t)?></li><?php endforeach?>
            </ul>
        </div>
    </div>
</section>

<section class="section trust">
    <div class="wrap">
        <div class="section-head center"><p class="eyebrow reveal">Privacy and safety</p><h2 class="split">Scheduling data, <em>handled with care.</em></h2></div>
        <div class="trust-grid">
            <?php foreach([
                ['shield-check','Least access by default','Practitioners see their own day. Only owners touch billing. Every action is checked against the person\'s role on the server.'],
                ['lock','Protected forms','Every form carries a one-time token. Sign-up and booking forms have bot checks, and logins and bookings are rate-limited.'],
                ['notebook-pen','No clinical records','Tendlark stores names, contact details and appointment times. It is not a place for notes about health.'],
                ['file-spreadsheet','Safe exports','CSV exports neutralise spreadsheet formulas so a patient name can\'t run code in Excel.'],
            ] as $i=>[$ic,$t,$d]):?>
            <div class="trust-item reveal" style="--i:<?=$i?>"><span><?=tt_icon($ic,22)?></span><h3><?=esc_html($t)?></h3><p><?=esc_html($d)?></p></div>
            <?php endforeach?>
        </div>
    </div>
</section>

<section class="section faq-sec">
    <div class="wrap narrow">
        <div class="section-head center"><p class="eyebrow reveal">Questions</p><h2 class="split">About <em>online booking.</em></h2></div>
        <?php tt_faq(tt_features_faq())?>
    </div>
</section>
