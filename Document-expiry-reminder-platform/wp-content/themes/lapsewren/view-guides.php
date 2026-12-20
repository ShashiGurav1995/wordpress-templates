<?php defined('ABSPATH') || exit;
$key=lwt_view()==='guide'?lwt_guide_key():'';
if(!$key):?>
<section class="page-hero">
    <div class="wrap narrow center">
        <p class="eyebrow" data-reveal>Guides</p>
        <h1 class="h-page"><?=lwt_words('Expiry dates, *explained and planned*')?></h1>
        <p class="lead" data-reveal>Plain guides for the person who keeps the licenses, policies and certificates current. Each one comes with a free tool that works in your browser, with no sign-up.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap cards-3">
        <?php $i=0;foreach(LW_GUIDES as $slug=>$g):?>
        <a class="card guide-card" href="<?=esc_url(lw_url('guides/'.$slug))?>" data-reveal style="--i:<?=$i++?>">
            <span class="card-ico"><?=lwt_icon($g['icon'],22)?></span>
            <h2 class="h-card"><?=esc_html($g['title'])?></h2>
            <p><?=esc_html($g['desc'])?></p>
            <span class="tool-tag"><?=lwt_icon('sparkles',14)?>Free tool: <?=esc_html($g['tool'])?></span>
        </a>
        <?php endforeach?>
    </div>
</section>
<?php return; endif;
$g=LW_GUIDES[$key];
?>
<article class="guide">
    <header class="page-hero guide-hero">
        <div class="wrap narrow">
            <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(lw_url('guides'))?>">Guides</a><?=lwt_icon('chevron-right',14)?><span aria-current="page"><?=esc_html($g['short'])?></span></nav>
            <h1 class="h-page"><?=esc_html($g['title'])?></h1>
            <p class="lead"><?=esc_html($g['desc'])?></p>
            <p class="byline">Updated <?=esc_html(get_the_modified_date('F Y'))?> · General information, not legal advice. Check the rules where you operate.</p>
        </div>
    </header>
    <div class="wrap narrow prose">
<?php if($key==='expiry-reminder-schedule'):?>
        <h2>Start from how long the renewal takes</h2>
        <p>The right reminder isn't a fixed number of days before expiry. It's the time the renewal takes, plus time for the person to notice and act, plus a buffer for things that go wrong: a class that's full, a broker who is on holiday, a form sent back for a missing signature.</p>
        <p>So work backwards. If a renewal takes three weeks and you want a week of slack, the first reminder goes out at least 30 days ahead, and a second one a week before the date catches anything that stalled.</p>
        <h2>Suggested reminder days by document</h2>
        <div class="table-wrap"><table class="plain">
            <thead><tr><th scope="col">Document</th><th scope="col">What sets the lead time</th><th scope="col">Remind, days before</th></tr></thead>
            <tbody>
                <tr><th scope="row">Business license or permit</th><td>Renewal windows and late fees set by your city, county or state</td><td>60, 30, 7</td></tr>
                <tr><th scope="row">Insurance policy</th><td>Your broker needs time to collect information and compare quotes</td><td>90, 45, 14</td></tr>
                <tr><th scope="row">Professional license</th><td>Continuing education usually has to be finished before you can renew</td><td>90, 60, 30</td></tr>
                <tr><th scope="row">Passport, for travel</th><td>Some countries refuse entry unless the passport is valid for months beyond the trip, often six</td><td>270, 180, 90</td></tr>
                <tr><th scope="row">Employee work authorization</th><td>An employer must reverify on Form I-9 no later than the day it expires</td><td>120, 90, 30</td></tr>
                <tr><th scope="row">DOT medical card</th><td>Valid for up to 24 months; the driver needs an exam appointment</td><td>60, 30, 14</td></tr>
                <tr><th scope="row">CPR and first aid</th><td>Classes fill up, and the certificate is typically valid for two years</td><td>60, 30, 7</td></tr>
                <tr><th scope="row">Contract or lease</th><td>The notice period to renew or cancel, often 30 to 90 days before the end</td><td>Notice period + 30</td></tr>
            </tbody>
        </table></div>
        <h2>Send each reminder to someone who can act</h2>
        <p>A reminder to the office manager about a driver's medical card only helps if the office manager then reminds the driver. Send the early reminder to the person who has to do the renewal (the holder), and the later ones to whoever is accountable if it slips (the owner). On the day itself, tell the owner and an admin.</p>
        <p>Two other habits help. Don't let a reminder land on a weekend when nobody reads email. And record the renewal as soon as it's done, so the next cycle's reminders start from the new date rather than nagging about the old one.</p>
    </div>
    <section class="tool-sec">
        <div class="wrap narrow">
            <div class="tool" data-tool="schedule">
                <header><span class="card-ico"><?=lwt_icon('alarm-clock',22)?></span><div><p class="eyebrow">Free tool</p><h2 class="h-card">Reminder date calculator</h2></div></header>
                <div class="tool-form">
                    <label>Document type<select data-t="type">
                        <option value="60,30,7">Business license or permit</option><option value="90,45,14">Insurance policy</option><option value="90,60,30">Professional license</option><option value="270,180,90">Passport</option><option value="120,90,30">Work authorization</option><option value="60,30,14">DOT medical card</option><option value="60,30,7">CPR and first aid</option><option value="120,90,30">Contract or lease</option>
                    </select></label>
                    <label>Expiry date<input type="date" data-t="date"></label>
                    <label>Reminder days <small>comma separated</small><input data-t="days" value="60,30,7" inputmode="numeric"></label>
                </div>
                <ol class="tool-out" data-t-out aria-live="polite"></ol>
                <p class="tool-note" data-t-note></p>
            </div>
        </div>
    </section>
    <div class="wrap narrow prose">
<?php elseif($key==='employee-certification-tracking'):?>
        <h2>What to record for each certificate</h2>
        <p>For every license or certificate someone on your team holds, keep the same handful of fields. Anything less and you'll be digging for the card when an inspector or insurer asks.</p>
        <ul>
            <li><b>Who holds it</b> and how to reach them.</li>
            <li><b>What it is</b>, and who issued it.</li>
            <li><b>The number</b> printed on the card or certificate.</li>
            <li><b>The issue date and the expiry date.</b></li>
            <li><b>A copy</b>, front and back, as a PDF or photo.</li>
            <li><b>Who on your side is responsible</b> for making sure it gets renewed.</li>
        </ul>
        <h2>How often common certifications renew</h2>
        <ul>
            <li><b>Forklift and other powered industrial truck operators.</b> OSHA requires an evaluation of each operator's performance at least once every three years, and refresher training sooner after an accident, a near miss or unsafe driving.</li>
            <li><b>CPR and first aid.</b> American Red Cross certificates are generally valid for two years from the class date.</li>
            <li><b>DOT medical cards</b> for commercial drivers. A medical examiner's certificate is valid for up to 24 months, and the examiner can issue it for less when a condition needs monitoring.</li>
            <li><b>Work authorization.</b> When an employee's employment authorization has an expiry date, the employer must reverify on Form I-9 no later than that date. US citizens, and lawful permanent residents who showed a Permanent Resident Card, aren't reverified.</li>
            <li><b>Food handler and trade licenses</b> vary by state, county and city. Check your local rules and record the date printed on each card.</li>
        </ul>
        <h2>Keep one matrix, not a folder per person</h2>
        <p>A matrix puts people in rows and certificates in columns, with each cell colored by how soon it expires. One glance shows who can't drive the forklift next month and which crew is short of first-aiders. Try it with your own team below. Nothing you type leaves your browser.</p>
    </div>
    <section class="tool-sec">
        <div class="wrap">
            <div class="tool wide" data-tool="matrix">
                <header><span class="card-ico"><?=lwt_icon('graduation-cap',22)?></span><div><p class="eyebrow">Free tool</p><h2 class="h-card">Certification matrix</h2></div></header>
                <form class="tool-form row" data-m-form>
                    <label>Person<input data-m="name" required placeholder="Dana Ruiz"></label>
                    <label>Certificate<input data-m="cert" required list="m-certs" placeholder="CPR and first aid"></label>
                    <datalist id="m-certs"><option value="CPR and first aid"><option value="Forklift evaluation"><option value="DOT medical card"><option value="Food handler card"><option value="Driver's license"><option value="Aerial lift card"></datalist>
                    <label>Expires<input type="date" data-m="date" required></label>
                    <button class="btn primary" type="submit"><?=lwt_icon('plus',17)?>Add</button>
                </form>
                <div class="matrix-wrap" data-m-out aria-live="polite"></div>
                <div class="m-legend"><span class="pill st-expired">Expired</span><span class="pill st-critical">This week</span><span class="pill st-due">Within 60 days</span><span class="pill st-valid">Valid</span></div>
                <p class="actions"><button class="btn ghost small" type="button" data-m-csv><?=lwt_icon('download',16)?>Download as CSV</button> <button class="btn ghost small" type="button" data-m-clear>Clear the examples</button></p>
            </div>
        </div>
    </section>
    <div class="wrap narrow prose">
<?php else:?>
        <h2>Set up five columns</h2>
        <p>A workable expiry tracker needs only a few columns. Put one document per row, and store the expiry as a real date, not text like "June 2027", or none of the formulas will work.</p>
        <div class="table-wrap"><table class="plain">
            <thead><tr><th scope="col">Column</th><th scope="col">What goes in it</th></tr></thead>
            <tbody>
                <tr><th scope="row">Document</th><td>A name you'd recognise: "General liability policy" or "Dana Ruiz: CPR card"</td></tr>
                <tr><th scope="row">Holder</th><td>The person, vehicle, site or company the document belongs to</td></tr>
                <tr><th scope="row">Owner</th><td>Who on your team makes sure it gets renewed</td></tr>
                <tr><th scope="row">Expires</th><td>The expiry date, formatted as a date</td></tr>
                <tr><th scope="row">Days left and status</th><td>Formulas, below</td></tr>
            </tbody>
        </table></div>
        <h2>The formulas</h2>
        <p>Both Excel and Google Sheets have a <code>TODAY()</code> function that returns the current date and updates every time the sheet recalculates. Subtracting it from the expiry date gives the days left. A nested <code>IF</code> turns that into a status, and conditional formatting colors the row. The builder below writes the formulas for your columns.</p>
    </div>
    <section class="tool-sec">
        <div class="wrap narrow">
            <div class="tool" data-tool="formula">
                <header><span class="card-ico"><?=lwt_icon('file-spreadsheet',22)?></span><div><p class="eyebrow">Free tool</p><h2 class="h-card">Formula builder</h2></div></header>
                <div class="tool-form">
                    <label>Spreadsheet<select data-x="app"><option value="excel">Microsoft Excel</option><option value="sheets">Google Sheets</option></select></label>
                    <label>Expiry date column<input data-x="col" value="D" maxlength="2"></label>
                    <label>First row of data<input type="number" data-x="row" value="2" min="2" max="999"></label>
                    <label>"Due soon" means within<input type="number" data-x="window" value="30" min="1" max="365"> <small>days</small></label>
                </div>
                <div class="formulas" data-x-out></div>
                <p class="actions"><button class="btn ghost small" type="button" data-x-csv><?=lwt_icon('download',16)?>Download a starter CSV</button></p>
            </div>
        </div>
    </section>
    <div class="wrap narrow prose">
        <h2>Where a spreadsheet stops being enough</h2>
        <p>A spreadsheet is fine when one person owns every document and opens the file every week. It starts to fail when:</p>
        <ul>
            <li><b>Nobody opens it.</b> The sheet knows the date is close, but it never tells anyone.</li>
            <li><b>The holder needs to act.</b> Employees and subcontractors can't see the sheet, and you end up copying dates into emails by hand.</li>
            <li><b>A renewal replaces the old date.</b> Overwriting the cell loses the history an inspector or insurer may ask for.</li>
            <li><b>People should see only their own rows.</b> Sharing a sheet is all or nothing.</li>
        </ul>
        <p>That's the point where a tool that sends the reminders, collects the renewed copy and keeps the history saves more time than it costs. Lapsewren imports the same CSV.</p>
<?php endif?>
        <aside class="guide-cta">
            <?=lwt_mark(48)?>
            <div><b>Let the reminders send themselves</b><span>Lapsewren is free for 25 documents. Import your sheet and pick your reminder days.</span></div>
            <a class="btn primary" href="<?=esc_url(lw_url('signup'))?>">Start free</a>
        </aside>
        <h2 class="sources-h">Sources</h2>
        <ul class="sources">
            <?php foreach(LW_GUIDE_SOURCES[$key] as [$label,$url]):?><li><a href="<?=esc_url($url)?>" rel="noopener" target="_blank"><?=esc_html($label)?><?=lwt_icon('external-link',14)?></a></li><?php endforeach?>
        </ul>
        <nav class="more-guides" aria-label="More guides">
            <?php foreach(LW_GUIDES as $slug=>$o): if($slug===$key)continue;?>
            <a class="card" href="<?=esc_url(lw_url('guides/'.$slug))?>"><span class="card-ico"><?=lwt_icon($o['icon'],20)?></span><b><?=esc_html($o['title'])?></b></a>
            <?php endforeach?>
        </nav>
    </div>
</article>
