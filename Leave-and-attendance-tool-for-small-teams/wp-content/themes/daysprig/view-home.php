<?php defined('ABSPATH') || exit;
// The hero board shows the current week, so the product looks alive on the day it's opened.
$mon=ds_now()->modify('monday this week');
if((int)ds_now()->format('N')>5)$mon=ds_now()->modify('monday next week');
$week=[];
for($i=0;$i<5;$i++)$week[]=$mon->modify("+$i days");
$today=ds_now()->format('Y-m-d');
// Fictional team for the animation: [name, role note, bars as [first col, span, color, label]]
$crew=[
    ['Maya Brooks','Front of house',[[1,2,'amber','Vacation']]],
    ['Jonah Bell','Kitchen',[]],
    ['Ines Duarte','Kitchen',[[3,1,'sky','Sick']]],
    ['Sam Okoro','Bakery',[[5,1,'plum','Personal']]],
    ['Priti Nair','Front of house',[]],
];
$ind=DS_INDUSTRIES;
?>
<section class="hero" data-hero-scope>
    <div class="hero-bg" aria-hidden="true">
        <span class="orb o1"></span><span class="orb o2"></span><span class="orb o3"></span>
        <svg class="drift d1" viewBox="0 0 40 40"><path d="M6 30C6 16 16 6 34 6c0 18-10 28-28 24z"/></svg>
        <svg class="drift d2" viewBox="0 0 40 40"><path d="M6 30C6 16 16 6 34 6c0 18-10 28-28 24z"/></svg>
        <svg class="drift d3" viewBox="0 0 40 40"><path d="M6 30C6 16 16 6 34 6c0 18-10 28-28 24z"/></svg>
    </div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="eyebrow" data-reveal><span class="pulse-dot"></span>Leave and attendance for teams of 3 to 50</p>
            <h1 class="h-hero" data-words><?=dst_words('The leave and attendance tool small teams actually use.')?></h1>
            <p class="lead" data-reveal style="--d:.35s">Your team asks for time off from their phones and you approve it in one tap. Balances, holidays and the who's-off calendar update themselves, and clocking in takes four digits on the tablet by the door.</p>
            <div class="hero-cta" data-reveal style="--d:.5s">
                <a class="btn primary lg magnet" href="<?=esc_url(ds_url('signup'))?>">Start free<?=dst_icon('arrow-right',18)?></a>
                <a class="btn ghost lg" href="<?=esc_url(ds_url('book-a-demo'))?>"><?=dst_icon('calendar-plus',18)?>Book a 20-minute demo</a>
            </div>
            <ul class="hero-proof" data-reveal style="--d:.65s">
                <li><?=dst_icon('check',16)?>Free for up to 5 people</li>
                <li><?=dst_icon('check',16)?>14-day Team trial, no card</li>
                <li><?=dst_icon('check',16)?>US holidays pre-loaded</li>
            </ul>
        </div>

        <div class="hero-stage" data-hero aria-label="Animated preview: a leave request is approved and lands on the team calendar" role="img">
            <div class="board tilt" data-tilt>
                <div class="board-top">
                    <span class="dots"><i></i><i></i><i></i></span>
                    <b>Who's off this week</b>
                    <span class="cover" data-cover>1 of 5 off today</span>
                </div>
                <div class="board-grid">
                    <span class="corner"></span>
                    <?php foreach($week as $d):?>
                        <span class="day<?=$d->format('Y-m-d')===$today?' today':''?>"><small><?=esc_html($d->format('D'))?></small><?=esc_html($d->format('j'))?></span>
                    <?php endforeach?>
                    <?php foreach($crew as $r=>[$name,$team,$bars]):?>
                        <span class="who"><?=dst_avatar($name,1,28)?><span><b><?=esc_html(strtok($name,' '))?></b><small><?=esc_html($team)?></small></span></span>
                        <span class="lane" style="--r:<?=$r?>">
                            <?php foreach($bars as $j=>[$from,$span,$c,$label]):?>
                                <i class="bar" style="--from:<?=$from?>;--span:<?=$span?>;--c:<?=esc_attr(ds_color($c))?>;--k:<?=$r+$j?>"><b><?=esc_html($label)?></b></i>
                            <?php endforeach?>
                            <?php if($r===1):?><i class="bar new" data-newbar style="--from:4;--span:2;--c:<?=esc_attr(ds_color('amber'))?>"><b>Vacation</b></i><?php endif?>
                        </span>
                    <?php endforeach?>
                </div>
            </div>

            <div class="req-card" data-req>
                <div class="req-head"><?=dst_avatar('Jonah Bell',1,34)?><span><b>Jonah Bell</b><small>asked for time off · just now</small></span></div>
                <p class="req-what"><span class="chip" style="--c:<?=esc_attr(ds_color('amber'))?>"><?=dst_icon('tree-palm',14)?>Vacation</span><b><?=esc_html($week[3]->format('D M j'))?> to <?=esc_html($week[4]->format('D j'))?></b><em>2 days</em></p>
                <p class="req-note">"Brother's wedding in Tacoma. Ines covers prep."</p>
                <div class="req-act"><span class="fake-btn decline">Decline</span><span class="fake-btn approve" data-approve>Approve</span></div>
                <span class="stamp" aria-hidden="true"><?=dst_icon('check',18)?>Approved</span>
            </div>

            <div class="ring-card" data-ring>
                <svg viewBox="0 0 44 44" aria-hidden="true"><circle class="track" cx="22" cy="22" r="18"/><circle class="fill" cx="22" cy="22" r="18" pathLength="100" style="--v:80"/></svg>
                <span><b data-ring-num>12</b><small>vacation days left</small></span>
            </div>

            <div class="toast-bubble" data-bubble>
                <span class="tb-ico"><?=dst_icon('bell',16)?></span>
                <span><b>Approved by Rosa</b>Jonah's vacation is on the calendar</span>
            </div>

            <div class="clock-chip" data-clockchip>
                <span class="live"></span><?=dst_avatar('Ines Duarte',1,24)?>
                <span>Ines clocked in <b>8:52 am</b> · <b data-elapsed>2h 14m</b></span>
            </div>
            <span class="cursor" data-cursor aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26"><path d="M4 2l16 9-7 2-3 7z" fill="#14261F" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/></svg></span>
            <button class="replay" type="button" data-replay hidden><?=dst_icon('rotate-ccw',15)?>Play again</button>
        </div>
    </div>
</section>

<section class="marquee-band" aria-label="Who uses Daysprig">
    <p class="wrap marquee-label">Built for teams that don't sit at desks all day</p>
    <div class="marquee" data-marquee>
        <div class="marquee-track">
            <?php for($k=0;$k<2;$k++): foreach($ind as $key=>[$label,$icon]):?>
                <span class="m-item" <?=$k?'aria-hidden="true"':''?>><?=dst_icon($icon,20)?><?=esc_html($label)?></span>
            <?php endforeach; endfor?>
        </div>
    </div>
</section>

<section class="how" id="how">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="eyebrow">How a request moves</p>
            <h2 class="h-sec">From "can I take Friday?" to clocked back in, without a single text thread</h2>
        </header>
        <div class="how-grid">
            <ol class="how-steps" data-steps>
                <?php $steps=[
                    ['Ask','calendar-plus','Maya picks Vacation and taps Thursday and Friday. Daysprig counts two working days, skips weekends and holidays, and shows what her balance will be after.'],
                    ['Route','send','Her manager gets an alert and an email. If your coverage rule says two people is the most you can spare, the warning shows before anyone says yes.'],
                    ['Approve','circle-check','One tap. Maya hears back straight away, the team calendar fills in and her balance drops from 15 to 13 days. Nobody updates a spreadsheet.'],
                    ['Show up','clock','The day she\'s back, Maya clocks in from her phone or the tablet by the door. Late starts and forgotten clock-outs flag themselves.'],
                ];
                foreach($steps as $i=>[$h,$icon,$p]):?>
                <li data-step="<?=$i+1?>">
                    <span class="step-n"><?=dst_icon($icon,20)?></span>
                    <div><p class="step-k">Step <?=$i+1?></p><h3><?=esc_html($h)?></h3><p><?=esc_html($p)?></p></div>
                </li>
                <?php endforeach?>
            </ol>
            <div class="how-phone-wrap">
                <div class="phone" data-phone data-stage="1">
                    <div class="phone-notch"></div>
                    <div class="screens">
                        <div class="scr s1">
                            <p class="scr-title">Request time off</p>
                            <div class="seg"><span class="on" style="--c:<?=esc_attr(ds_color('amber'))?>">Vacation</span><span>Sick</span><span>Personal</span></div>
                            <div class="mini-cal">
                                <?php for($i=1;$i<=21;$i++):$cls=in_array($i,[11,12],true)?' pick':(in_array($i,[6,7,13,14,20,21],true)?' wk':'');?><i class="<?=trim($cls)?>"><?=$i?></i><?php endfor?>
                            </div>
                            <p class="scr-count"><b>2 days</b> · 13 left after this</p>
                            <span class="scr-btn">Send request</span>
                        </div>
                        <div class="scr s2">
                            <p class="scr-title">Alerts</p>
                            <div class="notif in"><?=dst_icon('inbox',16)?><span><b>Maya Brooks</b> asked for 2 days of Vacation</span></div>
                            <div class="notif warn"><?=dst_icon('triangle-alert',16)?><span>Friday: 1 of 2 allowed already off</span></div>
                            <div class="notif dim"><?=dst_icon('mail',16)?><span>Emailed to Amara (manager)</span></div>
                        </div>
                        <div class="scr s3">
                            <p class="scr-title">Maya's balance</p>
                            <div class="big-ring"><svg viewBox="0 0 44 44"><circle class="track" cx="22" cy="22" r="18"/><circle class="fill" cx="22" cy="22" r="18" pathLength="100"/></svg><b data-phone-num>15</b></div>
                            <p class="scr-count">Vacation days left this year</p>
                            <span class="scr-ok"><?=dst_icon('circle-check',16)?>Approved by Amara</span>
                        </div>
                        <div class="scr s4">
                            <p class="scr-title">Monday</p>
                            <div class="clock-face"><i class="h"></i><i class="m"></i><i class="sec"></i></div>
                            <span class="scr-btn green">Clocked in 6:58 am</span>
                            <p class="scr-count">On time · 0h 00m</p>
                        </div>
                    </div>
                </div>
                <div class="how-progress" aria-hidden="true"><i data-progress></i></div>
            </div>
        </div>
    </div>
</section>

<section class="bento-sec">
    <div class="wrap">
        <header class="sec-head center" data-reveal>
            <p class="eyebrow">Everything a small team needs, nothing it doesn't</p>
            <h2 class="h-sec">Leave, balances and time clocks in one calm place</h2>
        </header>
        <div class="bento">
            <article class="tile t-wide spot" data-reveal>
                <div class="tile-copy"><h3>Balances that keep themselves</h3><p>Allowances per leave type, half days, holidays skipped, carry-over on Grove. Every balance is recalculated from the requests, so it can't drift.</p></div>
                <div class="rings" data-rings>
                    <?php foreach([['Vacation','amber',11,15],['Sick','sky',5,6],['Personal','plum',2,3]] as [$l,$c,$v,$of]):?>
                    <figure style="--c:<?=esc_attr(ds_color($c))?>;--v:<?=round($v/$of*100)?>"><svg viewBox="0 0 44 44"><circle class="track" cx="22" cy="22" r="18"/><circle class="fill" cx="22" cy="22" r="18" pathLength="100"/></svg><figcaption><b data-count="<?=$v?>">0</b><small>of <?=$of?> · <?=esc_html($l)?></small></figcaption></figure>
                    <?php endforeach?>
                </div>
            </article>
            <article class="tile spot" data-reveal style="--d:.08s">
                <div class="tile-copy"><h3>A calendar of who's off</h3><p>Everyone sees the same month, with holidays marked and each leave type in its own color.</p></div>
                <div class="dotcal" aria-hidden="true">
                    <?php $dots=[3=>'amber',4=>'amber',9=>'sky',12=>'plum',17=>'amber',18=>'amber',19=>'amber',23=>'rose',26=>'sky'];
                    for($i=1;$i<=28;$i++):?><i style="--i:<?=$i?>"<?=isset($dots[$i])?' class="has" data-c="'.$dots[$i].'"':''?>><?=$i?><?php if(isset($dots[$i])):?><em style="background:<?=esc_attr(ds_color($dots[$i]))?>"></em><?php endif?></i><?php endfor?>
                </div>
            </article>
            <article class="tile spot" data-reveal style="--d:.16s">
                <div class="tile-copy"><h3>Coverage rules</h3><p>Set how many people can be off at once. Approvers see the clash before they say yes.</p></div>
                <div class="cover-row" aria-hidden="true">
                    <?php foreach(['Maya Brooks','Jonah Bell','Ines Duarte','Sam Okoro','Priti Nair','Leo Park'] as $i=>$n):?><span class="<?=$i<2?'off':($i===2?'try':'')?>"><?=dst_avatar($n,2,34)?></span><?php endforeach?>
                    <p class="cover-warn"><?=dst_icon('triangle-alert',15)?>2 of 2 already off Friday</p>
                </div>
            </article>
            <article class="tile spot" data-reveal>
                <div class="tile-copy"><h3>Clock in from any phone</h3><p>One button. Breaks count themselves when someone clocks out and back in.</p></div>
                <div class="live-clock" data-liveclock aria-hidden="true"><div class="clock-face"><i class="h"></i><i class="m"></i><i class="sec"></i></div><span class="pulse-btn"><?=dst_icon('log-in',16)?>Clock in</span></div>
            </article>
            <article class="tile spot" data-reveal style="--d:.08s">
                <div class="tile-copy"><h3>A kiosk for the shop floor</h3><p>On Grove, any tablet becomes a shared time clock. Four digits in, four digits out.</p></div>
                <div class="pinpad" data-pinpad aria-hidden="true"><div class="pin-dots"><i></i><i></i><i></i><i></i></div><div class="keys"><?php foreach([1,2,3,4,5,6,7,8,9,'',0,''] as $k):?><span<?=$k===''?' class="blank"':' data-k="'.$k.'"'?>><?=$k?></span><?php endforeach?></div><p class="pin-msg">Good morning, Sam · 6:58 am</p></div>
            </article>
            <article class="tile spot" data-reveal style="--d:.16s">
                <div class="tile-copy"><h3>Alerts that come to you</h3><p>New requests, decisions, late starts and missed clock-outs, each to the people who need them.</p></div>
                <div class="stack" data-stack aria-hidden="true">
                    <p><?=dst_icon('inbox',15)?>Hana asked for Friday off</p>
                    <p><?=dst_icon('circle-check',15)?>Kenji approved your request</p>
                    <p><?=dst_icon('clock',15)?>Theo clocked in 14 min late</p>
                    <p><?=dst_icon('triangle-alert',15)?>Diego didn't clock out Tuesday</p>
                </div>
            </article>
            <article class="tile t-wide spot" data-reveal>
                <div class="tile-copy"><h3>Roles that fit a small team</h3><p>Owners, admins, managers and members. A manager approves their own team and nobody else's. Checked on the server for every action, not just hidden buttons.</p></div>
                <div class="roles" aria-hidden="true">
                    <?php foreach(DS_ROLES as $k=>[$label,$desc,$perms]):?>
                        <div class="role-col"><b><?=esc_html($label)?></b><?php foreach(['leave.request'=>'Request','leave.approve_team'=>'Approve team','leave.approve_any'=>'Approve all','attendance.edit'=>'Fix timesheets','billing.manage'=>'Billing'] as $p=>$pl):?><span class="<?=in_array($p,$perms,true) || ($p==='leave.approve_team' && in_array('leave.approve_any',$perms,true))?'on':''?>"><?=esc_html($pl)?></span><?php endforeach?></div>
                    <?php endforeach?>
                </div>
            </article>
            <article class="tile spot" data-reveal style="--d:.08s">
                <div class="tile-copy"><h3>Payroll-ready exports</h3><p>Hours by person and day, or leave by type, as a CSV your bookkeeper can open.</p></div>
                <pre class="csv" aria-hidden="true" data-type>Date,Person,In,Out,Hours
<?=esc_html(ds_now()->format("M j"))?>,Maya Brooks,6:58,15:31,8.05
<?=esc_html(ds_now()->format("M j"))?>,Sam Okoro,5:59,14:40,8.18
<?=esc_html(ds_now()->format("M j"))?>,Ines Duarte,7:02,15:30,7.97</pre>
            </article>
        </div>
    </div>
</section>

<section class="clock-sec">
    <div class="wrap clock-grid">
        <div class="photo-stack" data-reveal>
            <figure class="ph p1" data-parallax="-0.06"><img src="<?=esc_url(dst_asset('photos/cafe.webp'))?>" width="880" height="660" alt="Three baristas working behind a café counter" loading="lazy"></figure>
            <figure class="ph p2" data-parallax="0.05"><img src="<?=esc_url(dst_asset('photos/workshop.webp'))?>" width="880" height="660" alt="A woodworker guiding a board through a bandsaw" loading="lazy"></figure>
            <div class="kiosk-mini" data-parallax="0.12"><span class="km-time" data-nowtime>7:02</span><span class="km-msg"><?=dst_icon('circle-check',16)?>Clocked in · Lena</span></div>
        </div>
        <div class="clock-copy" data-reveal style="--d:.1s">
            <p class="eyebrow">Attendance without the punch cards</p>
            <h2 class="h-sec">A time clock that lives on their phone, or the tablet by the door</h2>
            <p>Daysprig keeps the four things the US Department of Labor expects for hourly staff: the day, the time in, the time out and the total. Late starts are measured against your start time and grace period. If someone forgets to clock out, the shift closes at your end time and both of you get an alert to check it.</p>
            <ul class="ticks">
                <li><?=dst_icon('check',18)?>Weekly timesheets per person, with totals</li>
                <li><?=dst_icon('check',18)?>Admins fix entries; every change is logged and the person is told</li>
                <li><?=dst_icon('check',18)?>Export hours for payroll as a CSV on Team and Grove</li>
            </ul>
            <a class="link-arrow" href="<?=esc_url(ds_url('guides/attendance-tracking'))?>">Read: what attendance records you need to keep<?=dst_icon('arrow-right',16)?></a>
        </div>
    </div>
</section>

<section class="stats" data-count-scope>
    <div class="wrap stats-grid">
        <div data-reveal><b><span data-count="10">0</span> days</b><p>Average paid vacation after one year of service in US private industry.</p><small>Source: <a href="https://www.bls.gov/opub/ted/2018/private-industry-workers-received-average-of-15-paid-vacation-days-after-5-years-of-service-in-2017.htm" rel="noopener">BLS</a></small></div>
        <div data-reveal style="--d:.1s"><b><span data-count="2">0</span> years</b><p>How long employers should keep time cards and work schedules under the FLSA.</p><small>Source: <a href="https://www.dol.gov/agencies/whd/fact-sheets/21-flsa-recordkeeping" rel="noopener">DOL Fact Sheet #21</a></small></div>
        <div data-reveal style="--d:.2s"><b><span data-count="11">0</span> holidays</b><p>US federal holidays loaded into every new workspace, with their observed dates.</p><small>Source: <a href="https://www.law.cornell.edu/uscode/text/5/6103" rel="noopener">5 U.S.C. 6103</a></small></div>
        <div data-reveal style="--d:.3s"><b><span data-count="5">0</span> people</b><p>Free on Sprout, for good. No card, no trial clock ticking.</p><small><a href="<?=esc_url(ds_url('pricing'))?>">See plans</a></small></div>
    </div>
</section>

<section class="teams-sec">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="eyebrow">Made for shift teams</p>
            <h2 class="h-sec">For the café, the clinic, the salon and the shop</h2>
        </header>
        <div class="team-cards">
            <?php foreach([['cafe','Cafés & bakeries','Bakers start at five and baristas at seven. One workspace, three teams, one start time each person can see.'],
                ['kitchen','Restaurants','Sick calls logged before service, and a coverage rule so the line is never three cooks short.'],
                ['salon','Salons & studios','Stylists book time off months ahead and see their own balance without asking.'],
                ['workshop','Workshops & trades','A tablet by the door is the time clock. The CSV goes to the bookkeeper at month end.']] as $i=>[$img,$h,$p]):?>
            <figure class="team-card" data-reveal style="--d:<?=$i*0.08?>s">
                <img src="<?=esc_url(dst_asset('photos/'.$img.'.webp'))?>" width="880" height="660" alt="" loading="lazy">
                <figcaption><h3><?=esc_html($h)?></h3><p><?=esc_html($p)?></p></figcaption>
            </figure>
            <?php endforeach?>
        </div>
        <p class="photo-credit">Photos: <a href="https://commons.wikimedia.org/w/index.php?curid=188972155" rel="noopener">Shixart1985</a> (CC BY 2.0), <a href="https://commons.wikimedia.org/w/index.php?curid=104742765" rel="noopener">Fredericknoronha</a> (CC BY-SA 4.0), <a href="https://commons.wikimedia.org/w/index.php?curid=63764800" rel="noopener">Adaku Nwakanma</a> (CC BY-SA 4.0), <a href="https://commons.wikimedia.org/w/index.php?curid=196497984" rel="noopener">Shixart1985</a> (CC BY 2.0), via Wikimedia Commons.</p>
    </div>
</section>

<section class="price-teaser">
    <div class="wrap">
        <header class="sec-head center" data-reveal>
            <p class="eyebrow">Pricing</p>
            <h2 class="h-sec">Pay per person, and only once they've joined</h2>
            <?php dst_cycle_toggle()?>
        </header>
        <?php dst_plan_cards()?>
        <p class="center small-note"><a class="link-arrow" href="<?=esc_url(ds_url('pricing'))?>">Compare every feature and work out your price<?=dst_icon('arrow-right',16)?></a></p>
    </div>
</section>

<section class="quotes">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="eyebrow">Sample reviews</p>
            <h2 class="h-sec">What small teams say after the first month</h2>
        </header>
    </div>
    <div class="quote-rail" data-rail>
        <div class="quote-track">
            <?php foreach(array_merge(DST_REVIEWS,DST_REVIEWS) as $i=>[$n,$biz,$k,$city,$text,$head]):?>
            <blockquote class="q-card"<?=$i>=count(DST_REVIEWS)?' aria-hidden="true"':''?>>
                <p class="stars" aria-label="5 out of 5"><?=str_repeat(dst_icon('star',15),5)?></p>
                <h3><?=esc_html($head)?></h3>
                <p><?=esc_html($text)?></p>
                <footer><?=dst_avatar($n,3,36)?><span><b><?=esc_html($n)?></b><?=esc_html($biz)?>, <?=esc_html($city)?></span></footer>
            </blockquote>
            <?php endforeach?>
        </div>
    </div>
    <p class="wrap small-note">These reviews are written for this template; the businesses and people are fictional. <a href="<?=esc_url(ds_url('reviews'))?>">Read all reviews</a></p>
</section>

<section class="guides-teaser">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="eyebrow">Free guides</p>
            <h2 class="h-sec">Answers for the owner who is also the HR department</h2>
        </header>
        <div class="guide-cards">
            <?php $i=0; foreach(DS_GUIDES as $slug=>$g):?>
            <a class="guide-card" href="<?=esc_url(ds_url('guides/'.$slug))?>" data-reveal style="--d:<?=($i++)*0.07?>s">
                <span class="g-ico"><?=dst_icon($g['icon'],22)?></span>
                <h3><?=esc_html(dst_guide_title($slug))?></h3>
                <p><?=esc_html($g['lead'])?></p>
                <span class="link-arrow">Read the guide<?=dst_icon('arrow-right',16)?></span>
            </a>
            <?php endforeach?>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="cta-leaves" aria-hidden="true"><?php for($i=0;$i<9;$i++):?><svg style="--i:<?=$i?>" viewBox="0 0 40 40"><path d="M6 30C6 16 16 6 34 6c0 18-10 28-28 24z"/></svg><?php endfor?></div>
    <div class="wrap cta-inner" data-reveal>
        <h2 class="h-sec">Take the calendar off the fridge door</h2>
        <p>Set up your leave types, holidays and team in under an hour. Free for up to five people.</p>
        <div class="hero-cta center">
            <a class="btn sun lg magnet" href="<?=esc_url(ds_url('signup'))?>">Start free<?=dst_icon('arrow-right',18)?></a>
            <a class="btn on-dark lg" href="<?=esc_url(ds_url('book-a-demo'))?>">Book a demo</a>
        </div>
    </div>
</section>
