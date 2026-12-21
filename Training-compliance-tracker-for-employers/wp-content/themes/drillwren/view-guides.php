<?php defined('ABSPATH') || exit;
$key=dwt_view()==='guide'?dwt_guide_key():'';
$cta=function($text){ ?>
<aside class="guide-cta">
    <?=dwt_mark(40)?>
    <div><b><?=esc_html($text)?></b><p>Drillwren tracks it for every person, warns their manager before it lapses and books the renewal. Free for 15 people.</p></div>
    <a class="btn primary" href="<?=esc_url(dw_url('signup'))?>">Start free</a>
</aside>
<?php };
if(!$key):?>
<section class="page-hero">
    <div class="wrap narrow center">
        <p class="eyebrow"><?=dwt_icon('book-open',16)?>Guides</p>
        <h1 class="h-page">Training compliance guides for employers</h1>
        <p class="lead">Plain-English guides for the person who keeps the training records, each with a free tool you can use straight away.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap guide-cards">
        <?php foreach(DW_GUIDES as $slug=>$g):?>
        <a class="guide-card reveal" href="<?=esc_url(dw_url('guides/'.$slug))?>">
            <span class="gc-ico"><?=dwt_icon($g['icon'],26)?></span>
            <h2 class="h-card"><?=esc_html($g['title'])?></h2>
            <p><?=esc_html($g['desc'])?></p>
            <span class="gc-tool"><?=dwt_icon('wrench',15)?>Free tool: <?=esc_html($g['tool'])?></span>
        </a>
        <?php endforeach?>
    </div>
</section>
<?php return; endif;
$g=DW_GUIDES[$key];
?>
<article class="guide">
<header class="page-hero guide-hero">
    <div class="wrap narrow">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(dw_url('guides'))?>">Guides</a><?=dwt_icon('chevron-right',14)?><span><?=esc_html($g['short'])?></span></nav>
        <h1 class="h-page"><?=esc_html($g['title'])?></h1>
        <p class="lead"><?=esc_html($g['desc'])?></p>
        <p class="g-meta"><?=dwt_icon('clock',15)?>Updated <?=esc_html(get_the_modified_date('F Y'))?> &middot; <a href="#tool">Jump to the <?=esc_html(strtolower($g['tool']))?></a></p>
    </div>
</header>
<div class="wrap narrow prose">
<?php if($key==='training-matrix'):?>
    <p>A training matrix is a grid with your people (or positions) down one side and your required courses across the top. Each cell says whether that person needs that course and, once you track it, whether they have it and when it runs out. It's the first thing a safety auditor, an insurer or a large client asks for, because it answers one question at a glance: is anyone doing work they aren't trained for?</p>
    <h2>Build it from positions, not people</h2>
    <p>Start with job positions, because people change and positions don't. A forklift operator needs the forklift evaluation whoever holds the job. When you hire someone, their position tells you their training list on day one.</p>
    <ol>
        <li><b>List your positions.</b> Use the titles on your schedule: warehouse lead, forklift operator, picker packer, driver, office. Five to fifteen is normal for a small business.</li>
        <li><b>List what can hurt someone in each.</b> Equipment they run, chemicals they handle, heights, vehicles, customers, food. Each hazard usually points to a course.</li>
        <li><b>Add what's required by law, your insurer and your clients.</b> Some training is a legal requirement in your state or industry, some is in your insurance policy, and some is in a client contract. Note where each requirement comes from, so you can check it when the rule changes.</li>
        <li><b>Add what everyone needs.</b> Fire safety, emergency procedures and conduct training usually apply to every position.</li>
        <li><b>Set a renewal interval for each course.</b> Once, every year, every two or three years. Use the shortest interval that applies to you. Our <a href="<?=esc_url(dw_url('guides/renewal-intervals'))?>">renewal intervals guide</a> lists common ones.</li>
        <li><b>Set a deadline for new starters.</b> Some training has to happen before the first shift (forklift, food handling), some within 30 or 90 days.</li>
    </ol>
    <h2>Keep it live</h2>
    <p>A matrix printed once a year is out of date by February. The useful version is the one that shows today's state: green for in date, amber for expiring in the next 30 days, red for lapsed or never done. Review it weekly with each manager for their own people, and change the requirements the day a position changes.</p>
    <?php $cta('Turn your matrix into one that updates itself')?>
    <h2 id="tool">Training matrix builder</h2>
    <p>Add your positions and courses, tick who needs what, and download it as CSV for a spreadsheet or print it for the wall. Nothing you type leaves your browser.</p>
    </div>
    <div class="wrap tool-wrap">
    <div class="tool matrix-tool" data-mbuild>
        <div class="tool-bar">
            <div class="mb-add"><label class="sr" for="mb-pos">New position</label><input id="mb-pos" placeholder="Add a position, such as Driver" data-mb-pos-in><button type="button" class="btn ghost sm" data-mb-pos-add><?=dwt_icon('plus',16)?>Position</button></div>
            <div class="mb-add"><label class="sr" for="mb-course">New course</label><input id="mb-course" placeholder="Add a course" data-mb-course-in><select aria-label="Renewal interval" data-mb-renew><?php foreach(DW_RENEWALS as $m=>$l):?><option value="<?=$m?>" <?=$m===12?'selected':''?>><?=esc_html($l)?></option><?php endforeach?></select><button type="button" class="btn ghost sm" data-mb-course-add><?=dwt_icon('plus',16)?>Course</button></div>
        </div>
        <div class="table-wrap"><table class="mb-table" data-mb-table></table></div>
        <p class="tool-sum" data-mb-sum></p>
        <p class="tool-actions"><button type="button" class="btn primary" data-mb-csv><?=dwt_icon('download',17)?>Download CSV</button> <button type="button" class="btn ghost" data-mb-print><?=dwt_icon('printer',17)?>Print the matrix</button></p>
    </div>
    </div>
    <div class="wrap narrow prose">
<?php elseif($key==='renewal-intervals'):?>
    <p>Most workplace training doesn't last forever. Some has a fixed interval in a regulation, some comes with a certificate that expires, and some is up to your own policy. Here are common intervals for US employers, and where to check the rule that applies to you.</p>
    <p class="note"><?=dwt_icon('info',18)?>This is a starting point, not legal advice. Requirements change and vary by state, industry, insurer and client. Confirm each one with the regulator, your insurer or a safety professional.</p>
    <div class="table-wrap">
    <table class="data">
        <thead><tr><th scope="col">Training</th><th scope="col">Common interval</th><th scope="col">Where to check</th></tr></thead>
        <tbody>
            <tr><th scope="row">Forklift (powered industrial truck) operator</th><td>Evaluation at least every 3 years, plus refresher training after an incident, a near miss or unsafe operation</td><td>US OSHA 29 CFR 1910.178(l)</td></tr>
            <tr><th scope="row">Bloodborne pathogens</th><td>At assignment, then at least once a year</td><td>US OSHA 29 CFR 1910.1030(g)(2)</td></tr>
            <tr><th scope="row">Portable fire extinguisher use</th><td>On hire, then at least once a year, where employees are expected to use extinguishers</td><td>US OSHA 29 CFR 1910.157(g)</td></tr>
            <tr><th scope="row">Respirator use and fit testing</th><td>Before first use, then at least once a year</td><td>US OSHA 29 CFR 1910.134(f) and (k)</td></tr>
            <tr><th scope="row">Hearing conservation</th><td>Once a year for workers in the program</td><td>US OSHA 29 CFR 1910.95(k)</td></tr>
            <tr><th scope="row">HAZWOPER</th><td>8 hours of refresher training every year after the initial course</td><td>US OSHA 29 CFR 1910.120(e)(8)</td></tr>
            <tr><th scope="row">Hazard communication (GHS)</th><td>At initial assignment and whenever a new chemical hazard is introduced. No fixed refresher</td><td>US OSHA 29 CFR 1910.1200(h)</td></tr>
            <tr><th scope="row">First aid, CPR and AED</th><td>Certificates from the major providers usually last 2 years</td><td>Your provider, and your state for workplace first aid rules</td></tr>
            <tr><th scope="row">Food handler card</th><td>Usually 2 to 5 years, depending on the state or county</td><td>Your state or local health department</td></tr>
            <tr><th scope="row">Food protection manager</th><td>Commonly 5 years</td><td>Your certificate and your health department</td></tr>
            <tr><th scope="row">Sexual harassment prevention</th><td>California: every 2 years (employers with 5 or more employees). New York and Illinois: every year</td><td>Your state's labor or civil rights department</td></tr>
        </tbody>
    </table>
    </div>
    <h2>When the interval is up to you</h2>
    <p>Where no rule sets a number, pick one and write it down: every year for high-risk tasks, every two or three years for the rest. Auditors care less about the exact interval than about having one and sticking to it. Retrain early whenever the equipment, the process or the person's job changes, and after any incident.</p>
    <h2>Count from the completion date, and warn early</h2>
    <p>Expiry runs from the day the training was completed, not the day you filed the certificate. A 30-day warning window is usually enough to book an in-house session; leave 60 to 90 days for courses run by outside providers, which fill up. If a certificate shows its own expiry date, use that one.</p>
    <?php $cta('Never work out an expiry date by hand again')?>
    <h2 id="tool">Expiry date calculator</h2>
    <p>Pick a course or enter your own interval, then the completion date. You'll get the expiry date, the day to start booking the renewal, and a calendar reminder to download.</p>
    </div>
    <div class="wrap narrow tool-wrap">
    <div class="tool exp-tool" data-expcalc>
        <div class="exp-in">
            <label>Course<select data-x="course">
                <option value="36">Forklift operator, every 3 years</option>
                <option value="24">First aid, CPR and AED, every 2 years</option>
                <option value="12">Bloodborne pathogens, every year</option>
                <option value="12">Fire extinguisher use, every year</option>
                <option value="36">Food handler card, 3 years</option>
                <option value="60">Food protection manager, 5 years</option>
                <option value="24">Harassment prevention (CA), every 2 years</option>
                <option value="0">Custom interval</option>
            </select></label>
            <label data-x-custom hidden>Months<input type="number" min="1" max="120" value="18" data-x="months"></label>
            <label>Completed on<input type="date" data-x="done"></label>
            <label>Warn me<select data-x="warn"><option value="30">30 days before</option><option value="60" selected>60 days before</option><option value="90">90 days before</option></select></label>
        </div>
        <div class="exp-out" aria-live="polite">
            <div class="exp-big"><small>Expires</small><b data-x-exp>-</b><span data-x-chip class="chip st-valid">Valid</span></div>
            <div class="exp-line"><span class="el-track"><i data-x-bar></i><em data-x-today></em><u data-x-warnmark></u></span><span class="el-labels"><span data-x-from></span><span data-x-to></span></span></div>
            <p data-x-note></p>
            <p><a class="btn ghost sm" href="#" data-x-ics download="training-renewal.ics"><?=dwt_icon('calendar-plus',16)?>Add the reminder to my calendar</a></p>
        </div>
    </div>
    </div>
    <div class="wrap narrow prose">
<?php else:?>
    <p>When an OSHA inspector, an insurer's risk engineer or a client's safety auditor asks about training, they're checking two things: that you know what each job needs, and that you can prove each person had it before they did the work. Here is what they usually ask to see.</p>
    <h2>What a good training record shows</h2>
    <ul>
        <li><b>Who</b> was trained, and their position at the time.</li>
        <li><b>What</b> the training covered: the course name, and for in-house training the outline or procedure it used.</li>
        <li><b>When</b> it was completed and, if it renews, when it expires.</li>
        <li><b>Who delivered or evaluated it:</b> the provider, trainer or evaluator.</li>
        <li><b>Proof:</b> a certificate, a card, or a sign-in sheet signed by the attendee and the trainer.</li>
    </ul>
    <p>Some rules spell this out. US OSHA's forklift standard, for example, asks the employer to certify each operator's training and evaluation with the operator's name, the dates of training and evaluation, and who did the evaluation (29 CFR 1910.178(l)(6)).</p>
    <h2>How long to keep records</h2>
    <p>Retention depends on the rule. OSHA's bloodborne pathogens standard asks for training records to be kept for three years from the date of training (29 CFR 1910.1030(h)(2)(iii)). Many employers simply keep every training record for the length of employment plus several years, because claims and audits can look back that far. Check the rules for your state and industry, and your insurer's requirements.</p>
    <h2>The questions to be ready for</h2>
    <ol>
        <li>Which positions need which training, and why? (Your training matrix.)</li>
        <li>Is anyone working today with lapsed or missing training?</li>
        <li>Show me the certificate for this person and this course.</li>
        <li>How do you know a certificate is genuine and for the right course? (Who checked it.)</li>
        <li>How do new starters get trained before they do the work?</li>
        <li>What happens when a certificate is about to expire?</li>
    </ol>
    <?php $cta('Be ready for the audit any day of the year')?>
    <h2 id="tool">Audit readiness checklist</h2>
    <p>Tick what's true for your business today. You'll get a score and the gaps to fix first, most important at the top.</p>
    </div>
    <div class="wrap narrow tool-wrap">
    <div class="tool audit-tool" data-audit>
        <div class="audit-list">
            <?php $items=[
                [3,'You have a written list of the training each position needs','Write the training matrix: positions down the side, courses across the top.'],
                [3,'Nobody is doing work with lapsed or missing training today','Find everyone who is overdue or expired and stop them doing that task until they\'re trained.'],
                [3,'Every record shows the person, course, date and trainer or provider','Fill in the missing details from sign-in sheets and provider portals while people still remember.'],
                [2,'You can find any person\'s certificate in under two minutes','Keep each certificate on the person\'s record, not in a binder or someone\'s phone.'],
                [2,'Every course that renews has an expiry date on each record','Set a renewal interval for each course and work out each expiry from the completion date.'],
                [2,'Someone is warned at least 30 days before training expires','Give each person a manager who gets told before anything lapses.'],
                [2,'New starters have a deadline for each course from their start date','Set a new-starter window per course: before the first shift, 30 days or 90 days.'],
                [2,'Someone checks each certificate before it counts','Have a manager accept each upload, or send it back with a note.'],
                [1,'Sign-in sheets or attendance lists exist for in-house sessions','Take attendance at every session and keep it with the records.'],
                [1,'You know which records you keep, and for how long','Write down your retention rules and the regulation or insurer they come from.'],
                [1,'You can give an auditor or client a report without retyping it','Keep records somewhere that exports them as a CSV or printable report.'],
                [1,'Requirements are reviewed when a job, machine or process changes','Add a step to your change process: does this change anyone\'s training?'],
            ];
            foreach($items as $i=>[$w,$t,$fix]):?>
            <label class="audit-item"><input type="checkbox" data-w="<?=$w?>" data-fix="<?=esc_attr($fix)?>"><span class="ai-box"><?=dwt_icon('check',16)?></span><span><?=esc_html($t)?><?php if($w===3):?><small>Critical</small><?php endif?></span></label>
            <?php endforeach?>
        </div>
        <div class="audit-out" aria-live="polite">
            <?=dwt_ring(0,140,'ready')?>
            <p class="audit-verdict" data-audit-verdict></p>
            <ol class="audit-fix" data-audit-fix></ol>
            <p><button type="button" class="btn ghost sm" data-print><?=dwt_icon('printer',16)?>Print this checklist</button></p>
        </div>
    </div>
    </div>
    <div class="wrap narrow prose">
<?php endif?>
    <h2>More guides</h2>
    <ul class="more-guides">
        <?php foreach(DW_GUIDES as $slug=>$x): if($slug===$key)continue;?>
        <li><a href="<?=esc_url(dw_url('guides/'.$slug))?>"><?=dwt_icon($x['icon'],18)?><?=esc_html($x['title'])?></a></li>
        <?php endforeach?>
    </ul>
</div>
</article>
