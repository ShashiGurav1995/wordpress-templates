<?php defined('ABSPATH') || exit;
$photos=[
    ['dock','Receiving docks','Goods suppliers and distributors','Warehouse loading dock exterior view, rawpixel, CC0','Loading dock doors at the side of a warehouse'],
    ['produce','Kitchens and their suppliers','Produce, seafood, bakery and linen','"Produce Delivery" by Visitor7, Wikimedia Commons, CC BY-SA 3.0','Crates of fresh produce being delivered'],
    ['electrician','Trades on site','Electricians, refrigeration and cleaning crews','"Electrician at work (2)" by Sid Mbog, Wikimedia Commons, CC BY-SA 4.0','An electrician working on a wall installation'],
    ['warehouse','Warehouses and wholesale','Carriers, packaging and pallets','"Forklift operator managing pallets", U.S. Department of Agriculture via rawpixel, CC0','A forklift moving pallets in a warehouse'],
];
?>
<section class="hero">
    <div class="hero-bg" aria-hidden="true"><span class="blob b1"></span><span class="blob b2"></span><span class="grid-lines"></span></div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="eyebrow" data-reveal><?=vft_icon('folder-check',16)?>Vendor onboarding and document portal</p>
            <h1 class="h-hero" data-words><?=vft_words('Every new vendor *signed, sealed* and ready to pay.')?></h1>
            <p class="lead" data-reveal style="--d:.35s">Send one private link. Vendors fill in their company and bank details, upload their W-9, insurance and licenses, sign your agreements and book a kickoff call. You review it all in one place, and Vouchfold chases renewals before anything expires.</p>
            <p class="actions" data-reveal style="--d:.5s">
                <a class="btn primary lg magnet" href="<?=esc_url(vf_url('signup'))?>">Start free<?=vft_icon('arrow-right',18)?></a>
                <a class="btn ghost lg" href="<?=esc_url(vf_url('book-a-demo'))?>"><?=vft_icon('calendar-days',18)?>Book a demo</a>
            </p>
            <ul class="trust" data-reveal style="--d:.65s">
                <li><?=vft_icon('check',16)?>Free for 15 vendors</li>
                <li><?=vft_icon('check',16)?>14-day Growth trial</li>
                <li><?=vft_icon('check',16)?>No card, no vendor accounts</li>
            </ul>
        </div>
        <div class="hero-stage" data-hero>
            <div class="packet" data-tilt>
                <header class="pk-head">
                    <?=vft_avatar('Front Range Produce',3,42)?>
                    <div><b>Front Range Produce Co.</b><small>Food supplier checklist · invited by Hannah</small></div>
                    <span class="ring hero-ring" style="--p:0;--rs:54px" data-hero-ring><svg viewBox="0 0 44 44" aria-hidden="true"><circle class="r-track" cx="22" cy="22" r="18"/><circle class="r-fill" cx="22" cy="22" r="18" pathLength="100"/></svg><b><span data-hero-pct>0</span><small>%</small></b></span>
                </header>
                <ol class="pk-items">
                    <li class="pk-item" data-pk><span class="pk-ico"><?=vft_icon('building-2',17)?></span><span class="pk-name">Company and bank details<small>Routing checked · account ••2210</small></span><span class="pk-st"><i class="s0">To do</i><i class="s1">Saved</i><i class="s2"><?=vft_icon('check',13)?>Done</i></span></li>
                    <li class="pk-item" data-pk><span class="pk-ico"><?=vft_icon('file-text',17)?></span><span class="pk-name">Form W-9<small class="pk-file"><?=vft_icon('paperclip',12)?>w9-front-range.pdf</small></span><span class="pk-st"><i class="s0">Not sent</i><i class="s1">To review</i><i class="s2"><?=vft_icon('check',13)?>Approved</i></span></li>
                    <li class="pk-item" data-pk><span class="pk-ico"><?=vft_icon('shield-check',17)?></span><span class="pk-name">Certificate of insurance<small class="pk-file"><?=vft_icon('calendar-clock',12)?>Valid until Mar 4, 2027</small></span><span class="pk-st"><i class="s0">Not sent</i><i class="s1">To review</i><i class="s2"><?=vft_icon('check',13)?>Approved</i></span></li>
                    <li class="pk-item" data-pk><span class="pk-ico"><?=vft_icon('utensils',17)?></span><span class="pk-name">Food safety certificate<small class="pk-file"><?=vft_icon('paperclip',12)?>audit-2026.pdf</small></span><span class="pk-st"><i class="s0">Not sent</i><i class="s1">To review</i><i class="s2"><?=vft_icon('check',13)?>Approved</i></span></li>
                    <li class="pk-item sign" data-pk><span class="pk-ico"><?=vft_icon('signature',17)?></span><span class="pk-name">Supplier code of conduct<svg class="sig" viewBox="0 0 160 34" aria-hidden="true"><path pathLength="1" d="M4 24c6-14 12-18 14-10s-4 14 2 8 8-16 12-10-2 12 4 8 6-10 10-6 0 8 6 5 8-9 12-5 2 7 8 4c5-3 9-8 13-4s1 6 6 4 10-6 14-3 6 4 12 1 12-4 18-2"/></svg></span><span class="pk-st"><i class="s0">Not signed</i><i class="s1">Signing</i><i class="s2"><?=vft_icon('check',13)?>Signed</i></span></li>
                </ol>
                <footer class="pk-foot">
                    <span class="pk-who"><?=vft_avatar('Priya Raman',1,26)?><small>Priya approves<br>(Hannah invited)</small></span>
                    <span class="btn primary sm pk-approve" data-approve><?=vft_icon('stamp',16)?>Approve vendor</span>
                </footer>
                <div class="seal-stamp" data-stamp aria-hidden="true">
                    <svg viewBox="0 0 120 120"><defs><path id="sealArc" d="M60 60m-41 0a41 41 0 1 1 82 0a41 41 0 1 1-82 0"/></defs>
                        <path class="seal-edge" d="M60 6l7 6 9-2 4 8 9 2 1 9 8 5-3 9 5 8-6 7 2 9-8 4-2 9-9 1-5 8-9-3-8 5-7-6-9 2-4-8-9-2-1-9-8-5 3-9-5-8 6-7-2-9 8-4 2-9 9-1 5-8 9 3z"/>
                        <circle cx="60" cy="60" r="34" class="seal-ring"/>
                        <text class="seal-text"><textPath href="#sealArc" startOffset="0">APPROVED · READY TO PAY · APPROVED · READY TO PAY ·</textPath></text>
                        <path class="seal-check" pathLength="1" d="M45 61l10 10 21-22"/>
                    </svg>
                </div>
            </div>
            <div class="hero-chip chip-kick" data-chip><span class="hc-ico"><?=vft_icon('calendar-check',18)?></span><span><b>Kickoff call booked</b><small>Tue 10:00 am · 30 min</small></span></div>
            <div class="hero-chip chip-rem" data-chip><span class="hc-ico"><?=vft_icon('hourglass',18)?></span><span><b>Renewal reminder sent</b><small>COI expires in 30 days</small></span></div>
            <div class="hero-toast" data-hero-toast><span class="ht-ico"><?=vft_icon('stamp',18)?></span><span><b>Front Range Produce Co. is approved</b><small>Ready for purchase orders and payments</small></span></div>
            <div class="fly-file" data-fly aria-hidden="true"><?=vft_icon('file-up',16)?><span>PDF</span></div>
            <span class="cursor" data-cursor aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26"><path d="M5 3l14 8-6 1.6L10 19z" fill="#0E1A33" stroke="#fff" stroke-width="1.4" stroke-linejoin="round"/></svg></span>
            <button class="replay" type="button" data-replay hidden><?=vft_icon('rotate-ccw',15)?>Play again</button>
        </div>
    </div>
</section>

<section class="marquee-sec" aria-label="Who uses Vouchfold">
    <p class="wrap marquee-label">For businesses that buy from dozens of vendors</p>
    <div class="marquee" data-marquee>
        <div class="marquee-track">
            <?php for($r=0;$r<2;$r++): foreach(VF_INDUSTRIES as [$label,$icon]):?>
                <span class="mq-item"<?=$r?' aria-hidden="true"':''?>><?=vft_icon($icon,20)?><?=esc_html($label)?></span>
            <?php endforeach; endfor?>
        </div>
    </div>
</section>

<section class="wrap pain" aria-labelledby="pain-h">
    <div class="pain-copy" data-reveal>
        <p class="eyebrow">The old way</p>
        <h2 class="h-sec" id="pain-h">Vendor paperwork lives in forty email threads</h2>
        <p>The W-9 is in someone's inbox. The insurance certificate expired in March and nobody noticed. The bank details came by email, so nobody can say for sure they're real. Vouchfold puts every vendor on one checklist, in one folder, with one person who signs off.</p>
    </div>
    <div class="pain-art" aria-hidden="true">
        <div class="mess" data-mess>
            <span class="m-mail mm1"><?=vft_icon('mail',15)?>Re: Fwd: W9??</span>
            <span class="m-mail mm2"><?=vft_icon('paperclip',15)?>COI_final_v3(2).pdf</span>
            <span class="m-mail mm3"><?=vft_icon('mail',15)?>new bank details pls update</span>
            <span class="m-mail mm4"><?=vft_icon('file-spreadsheet',15)?>vendors-2024-OLD.xlsx</span>
            <span class="m-mail mm5"><?=vft_icon('mail',15)?>Re: is the cert still valid</span>
        </div>
        <span class="pain-arrow"><?=vft_icon('arrow-right',26)?></span>
        <div class="tidy fold" data-reveal style="--d:.2s">
            <p class="tidy-h"><?=vft_icon('folder-check',18)?>Mile High Linen Supply</p>
            <ul data-stagger>
                <li><?=vft_icon('circle-check',16)?>Form W-9</li>
                <li><?=vft_icon('circle-check',16)?>Certificate of insurance <em>to Jul 2027</em></li>
                <li><?=vft_icon('circle-check',16)?>Bank letter <em>••7754</em></li>
                <li><?=vft_icon('circle-check',16)?>Code of conduct, signed</li>
            </ul>
            <span class="state st-approved">Approved</span>
        </div>
    </div>
</section>

<section class="stats" aria-label="Vouchfold in numbers">
    <div class="wrap stats-row" data-stagger>
        <p><b data-count="10">10</b><span>ready-made document types, plus your own</span></p>
        <p><b data-count="4">4</b><span>roles, with two-person approval built in</span></p>
        <p><b data-count="0">0</b><span>full bank or tax ID numbers kept in records</span></p>
        <p><b data-count="14">14</b><span>days of Growth free on every new workspace</span></p>
    </div>
</section>

<section class="how" id="how" aria-labelledby="how-h">
    <div class="wrap">
        <p class="eyebrow center" data-reveal>How it works</p>
        <h2 class="h-sec center" id="how-h" data-words><?=vft_words('From invite to *approved* in five steps')?></h2>
    </div>
    <div class="wrap how-grid">
        <ol class="steps" data-steps>
            <li data-step="1"><span class="st-n">1</span><h3>Invite the vendor</h3><p>Pick a checklist, such as <em>Food supplier</em> or <em>On-site contractor</em>, add the contact's email and a due date. They get one private link. No account, no password.</p></li>
            <li data-step="2"><span class="st-n">2</span><h3>They fill in their details</h3><p>Legal name, tax ID type, address, remittance email and bank details. Vouchfold checks the routing number's check digit as they type, and keeps only the last four digits of the account.</p></li>
            <li data-step="3"><span class="st-n">3</span><h3>Upload and sign</h3><p>Each document on the checklist gets its own drop zone. Agreements like an NDA or a supplier code of conduct are read and signed right in the portal.</p></li>
            <li data-step="4"><span class="st-n">4</span><h3>Book a kickoff call</h3><p>The vendor picks a slot from the times your team set. Each slot can only be taken once, and both sides get the confirmation.</p></li>
            <li data-step="5"><span class="st-n">5</span><h3>Review and approve</h3><p>Reviewers open each file, approve it or say what's wrong. A different person gives the final approval. Expiry dates are tracked from then on.</p></li>
            <span class="steps-progress" data-progress aria-hidden="true"></span>
        </ol>
        <div class="phone-wrap" aria-hidden="true">
            <div class="phone" data-phone data-stage="1">
                <div class="ph-notch"></div>
                <div class="ph-screen">
                    <div class="scr s1">
                        <div class="env"><span class="env-flap"></span><span class="env-letter"><b>Juniper &amp; Rye</b><small>invited you to set up as a vendor</small><em>Open your portal</em></span></div>
                        <p class="ph-cap">One link. Works on any phone.</p>
                    </div>
                    <div class="scr s2">
                        <p class="ph-h">Company details</p>
                        <span class="ph-field"><small>Legal name</small><b class="typed">Front Range Produce LLC</b></span>
                        <span class="ph-field"><small>Routing number</small><b>123456780 <i class="ok"><?=vft_icon('check',12)?></i></b></span>
                        <span class="ph-field"><small>Account number</small><b>•••••••2210</b></span>
                        <span class="ph-btn">Save details</span>
                    </div>
                    <div class="scr s3">
                        <p class="ph-h">Documents</p>
                        <span class="ph-up u1"><?=vft_icon('file-text',16)?><b>Form W-9</b><i class="bar"></i></span>
                        <span class="ph-up u2"><?=vft_icon('shield-check',16)?><b>Insurance</b><i class="bar"></i></span>
                        <span class="ph-up u3"><?=vft_icon('signature',16)?><b>Code of conduct</b><svg class="sig sm" viewBox="0 0 160 34"><path pathLength="1" d="M4 24c6-14 12-18 14-10s-4 14 2 8 8-16 12-10-2 12 4 8 6-10 10-6 0 8 6 5 8-9 12-5 2 7 8 4c5-3 9-8 13-4s1 6 6 4 10-6 14-3"/></svg></span>
                    </div>
                    <div class="scr s4">
                        <p class="ph-h">Kickoff call</p>
                        <div class="ph-days"><span>Tue<b>12</b></span><span class="on">Wed<b>13</b></span><span>Thu<b>14</b></span></div>
                        <div class="ph-times"><span>10:00</span><span class="pick">11:00</span><span>2:00</span><span>3:30</span></div>
                        <span class="ph-btn">Book 11:00 am</span>
                    </div>
                    <div class="scr s5">
                        <span class="ph-seal"><?=vft_icon('stamp',34)?></span>
                        <p class="ph-h center">You're all set</p>
                        <p class="ph-cap">Juniper &amp; Rye approved Front Range Produce Co. Keep this link for renewals.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="wrap features" aria-labelledby="feat-h">
    <p class="eyebrow center" data-reveal>What's inside</p>
    <h2 class="h-sec center" id="feat-h" data-words><?=vft_words('Everything a vendor file needs, and *nothing it doesn\'t*')?></h2>
    <div class="bento">
        <article class="tile t-wide spot" data-reveal>
            <h3><?=vft_icon('hourglass',20)?>Renewals chased for you</h3>
            <p>Reviewers confirm the expiry date when they approve. Vouchfold warns 30 days ahead, emails the vendor a link to upload the renewal, and marks it expired if the date passes.</p>
            <div class="timeline" aria-hidden="true">
                <span class="tl-line"><i class="tl-run"></i></span>
                <span class="tl-pt p1"><b>Approved</b><small>Mar 4</small></span>
                <span class="tl-pt p2"><b><?=vft_icon('mail',13)?>Reminder</b><small>30 days before</small></span>
                <span class="tl-pt p3"><b><?=vft_icon('refresh-cw',13)?>Renewal in</b><small>12 days before</small></span>
                <span class="tl-pt p4"><b>Expires</b><small>Mar 4, 2027</small></span>
            </div>
        </article>
        <article class="tile spot" data-reveal style="--d:.08s">
            <h3><?=vft_icon('upload',20)?>Drop zones, not attachments</h3>
            <p>Each item on the checklist has its own upload: PDF, photo, Word or Excel, up to 10 MB.</p>
            <div class="drop" aria-hidden="true"><span class="df f1">W-9.pdf</span><span class="df f2">COI.pdf</span><span class="df f3">license.jpg</span><span class="drop-box"><?=vft_icon('file-up',22)?>Drop files here</span></div>
        </article>
        <article class="tile spot" data-reveal style="--d:.16s">
            <h3><?=vft_icon('signature',20)?>Sign in the portal</h3>
            <p>NDAs and codes of conduct are read and signed with a typed name, title and timestamp.</p>
            <div class="sign-pad" aria-hidden="true"><svg class="sig loop" viewBox="0 0 160 34"><path pathLength="1" d="M4 24c6-14 12-18 14-10s-4 14 2 8 8-16 12-10-2 12 4 8 6-10 10-6 0 8 6 5 8-9 12-5 2 7 8 4c5-3 9-8 13-4s1 6 6 4 10-6 14-3 6 4 12 1 12-4 18-2"/></svg><small>Lena Ortiz · Owner · Dec 19, 10:42 am</small></div>
        </article>
        <article class="tile spot" data-reveal>
            <h3><?=vft_icon('calendar-check',20)?>Kickoff calls, booked</h3>
            <p>Vendors pick from the days and times your team offers. A slot can only be taken once.</p>
            <div class="slots" aria-hidden="true" data-slots><span>Tue 10:00</span><span>Tue 2:00</span><span>Wed 11:00</span><span>Thu 3:30</span></div>
        </article>
        <article class="tile spot" data-reveal style="--d:.08s">
            <h3><?=vft_icon('landmark',20)?>Bank details you can trust</h3>
            <p>Routing numbers are checked digit by digit. Only the last four account digits are kept, and details lock once sent.</p>
            <div class="routing" aria-hidden="true"><span class="rd" data-routing>123456780</span><span class="rd-ok"><?=vft_icon('circle-check',18)?>Check digit OK</span></div>
        </article>
        <article class="tile spot" data-reveal style="--d:.16s">
            <h3><?=vft_icon('users',20)?>Four roles, two signatures</h3>
            <p>Requesters invite, reviewers check, admins and owners run it. Whoever invited a vendor can't also approve it.</p>
            <div class="roles" aria-hidden="true">
                <span class="r-row"><b>Owner</b><i class="y"></i><i class="y"></i><i class="y"></i></span>
                <span class="r-row"><b>Reviewer</b><i class="y"></i><i class="y"></i><i class="n"></i></span>
                <span class="r-row"><b>Requester</b><i class="y"></i><i class="n"></i><i class="n"></i></span>
            </div>
        </article>
        <article class="tile t-wide spot" data-reveal>
            <h3><?=vft_icon('file-spreadsheet',20)?>Straight into your accounting software</h3>
            <p>Export approved vendors with the columns accounting tools ask for when importing vendors: name, address, tax ID type, 1099 tracking and payment terms. The documents export lists every expiry date.</p>
<pre class="csv" data-type aria-hidden="true">Vendor,City,State,Tax ID,Track 1099,Terms
Front Range Produce Co.,Denver,CO,xxx4418,No,Net 30
Ledgerlight Bookkeeping,Denver,CO,xxx2468,Yes,Net 15
Mile High Linen Supply,Denver,CO,xxx9031,No,Net 30</pre>
        </article>
        <article class="tile spot" data-reveal style="--d:.08s">
            <h3><?=vft_icon('bell',20)?>Alerts that come to you</h3>
            <p>Opened, submitted, renewal in, expiring, overdue: each alert goes to the people who need it.</p>
            <ul class="mini-feed" aria-hidden="true" data-feed>
                <li><?=vft_icon('inbox',14)?>Canyon Electric sent everything</li>
                <li><?=vft_icon('hourglass',14)?>COI expires in 18 days</li>
                <li><?=vft_icon('eye',14)?>Bluebird opened their portal</li>
            </ul>
        </article>
    </div>
</section>

<section class="photos" aria-labelledby="ph-h">
    <div class="wrap">
        <h2 class="h-sec" id="ph-h" data-reveal>For the businesses that keep the lights on</h2>
        <p class="lead" data-reveal>Restaurants, builders, clinics, makers, shops and nonprofits each have their own vendor paperwork. Start from a ready-made checklist and change it to fit.</p>
    </div>
    <div class="wrap photo-row">
        <?php foreach($photos as $i=>[$file,$h,$sub,,$alt]):?>
        <figure class="photo" data-reveal style="--d:<?=$i*0.08?>s">
            <div class="ph-img"><img src="<?=esc_url(vft_asset('photos/'.$file.'.webp'))?>" alt="<?=esc_attr($alt)?>" width="720" height="900" loading="lazy" decoding="async" data-parallax="<?=$i%2?'-0.05':'0.05'?>"></div>
            <figcaption><b><?=esc_html($h)?></b><?=esc_html($sub)?></figcaption>
        </figure>
        <?php endforeach?>
    </div>
    <p class="wrap credits">Photos: <?=esc_html(implode('; ',array_column($photos,3)))?>. Cropped.</p>
</section>

<section class="wrap pricing-peek" aria-labelledby="pp-h">
    <p class="eyebrow center" data-reveal>Pricing</p>
    <h2 class="h-sec center" id="pp-h" data-words><?=vft_words('One flat price for the *whole* workspace')?></h2>
    <p class="lead center" data-reveal>Vendors never pay and never need an account. Start free, and upgrade when you need reminders, kickoff calls and exports.</p>
    <div class="center" data-reveal><?php vft_cycle_toggle()?></div>
    <?php vft_plan_cards()?>
    <p class="center small-note"><a href="<?=esc_url(vf_url('pricing'))?>">Compare every feature<?=vft_icon('arrow-right',15)?></a></p>
</section>

<section class="voices" aria-labelledby="rv-h">
    <div class="wrap">
        <p class="eyebrow" data-reveal>Reviews</p>
        <h2 class="h-sec" id="rv-h" data-reveal>What people who chase paperwork say</h2>
    </div>
    <div class="rail" data-marquee>
        <div class="rail-track">
            <?php for($r=0;$r<2;$r++): foreach(VFT_REVIEWS as $i=>[$who,$biz,$ind,$city,$text,$headline]):?>
            <figure class="q-card"<?=$r?' aria-hidden="true"':''?>>
                <p class="q-stars" aria-label="5 out of 5"><?php for($s=0;$s<5;$s++)echo vft_icon('star',15)?></p>
                <blockquote><b><?=esc_html($headline)?>.</b> <?=esc_html($text)?></blockquote>
                <figcaption><?=vft_avatar($who,$i,36)?><span><b><?=esc_html($who)?></b><?=esc_html($biz.', '.$city)?></span></figcaption>
            </figure>
            <?php endforeach; endfor?>
        </div>
    </div>
    <p class="wrap small-note">Sample reviews written for this template. The people and businesses are fictional. <a href="<?=esc_url(vf_url('reviews'))?>">Read them all</a></p>
</section>

<section class="wrap guides-peek" aria-labelledby="gp-h">
    <div class="gp-head">
        <h2 class="h-sec" id="gp-h" data-reveal>Free guides and tools</h2>
        <a class="btn ghost" href="<?=esc_url(vf_url('guides'))?>">All guides<?=vft_icon('arrow-right',16)?></a>
    </div>
    <div class="guide-cards" data-stagger>
        <?php foreach(VF_GUIDES as $slug=>$g):?>
        <a class="g-card fold" href="<?=esc_url(vf_url('guides/'.$slug))?>"><span class="g-ico"><?=vft_icon($g['icon'],22)?></span><b><?=esc_html($g['title'])?></b><small><?=esc_html(wp_trim_words($g['desc'],18))?></small><span class="g-go"><?=vft_icon('arrow-up-right',18)?></span></a>
        <?php endforeach?>
    </div>
</section>

<section class="cta-band">
    <div class="cta-float" aria-hidden="true"><i class="cf1"></i><i class="cf2"></i><i class="cf3"></i><i class="cf4"></i><i class="cf5"></i></div>
    <div class="wrap cta-inner">
        <h2 class="h-sec" data-words><?=vft_words('Send your first vendor link *today*')?></h2>
        <p data-reveal>Set up your workspace in a few minutes. Your first 15 vendors are free, and you get two weeks of Growth to try reminders and kickoff calls.</p>
        <p class="actions" data-reveal><a class="btn wax lg magnet" href="<?=esc_url(vf_url('signup'))?>">Start free<?=vft_icon('arrow-right',18)?></a> <a class="btn on-dark lg" href="<?=esc_url(vf_url('book-a-demo'))?>">Book a 25-minute demo</a></p>
    </div>
</section>
