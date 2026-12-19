<?php defined('ABSPATH') || exit;
// A self-contained example. The preview never reads workspace data.
$today=ds_now()->setTime(12,0);
$people=['Maya Chen','Alex Morgan','Zoe Davis','James Wilson','Sofia Patel'];
$status=[
    'in'=>['Clocked in','clock'],
    'vacation'=>['On leave','tree-palm'],
    'sick'=>['Sick leave','heart-pulse'],
    'out'=>['Clocked out','log-out'],
];
$roster=[
    ['in','9:02 AM'],['in','8:45 AM'],['vacation','2 days'],['in','8:58 AM'],['sick','1 day']
];
?>
<section class="hero" aria-labelledby="intro">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <h1 id="intro">Leave &amp; <br>attendance for<br><span>small teams.<svg viewBox="0 0 424 19" preserveAspectRatio="none" aria-hidden="true"><path d="M3 16Q161 -6 419 11Q209 4 3 16Z" fill="#ff931d" stroke="#ff931d" stroke-width="3" stroke-linejoin="round"/></svg></span></h1>
            <p>Track attendance, manage time off, and see who’s in or out. One shared calendar keeps everyone in sync.</p>
            <div class="hero-cta">
                <?php if(is_user_logged_in()):?>
                <a class="btn primary lg" href="<?=esc_url(ds_app_url())?>">Open dashboard <?=dst_icon('arrow-right',20)?></a>
                <?php else:?>
                <a class="btn primary lg" href="<?=esc_url(ds_url('signup'))?>">Get started free <?=dst_icon('arrow-right',20)?></a>
                <?php endif?>
                <a class="btn ghost lg" href="<?=esc_url(ds_url('book-a-demo'))?>"><?=dst_icon('calendar-days',19)?>Book a demo</a>
            </div>
            <ul class="hero-proof">
                <li><?=dst_icon('check',17)?>Free for up to 5 people</li>
                <li><?=dst_icon('check',17)?>No credit card required</li>
            </ul>
        </div>
        <section class="overview" aria-label="Interactive sample team overview" data-overview>
            <div class="overview-head">
                <h2>Team overview</h2>
                <div class="preview-date">
                    <button type="button" data-shift="-1" aria-label="Previous day"><?=dst_icon('chevron-left',17)?></button>
                    <button type="button" data-today="<?=esc_attr($today->format('Y-m-d'))?>" aria-label="Return to today"><?=esc_html($today->format('M j, Y'))?></button>
                    <button type="button" data-shift="1" aria-label="Next day"><?=dst_icon('chevron-right',17)?></button>
                </div>
            </div>
            <div class="preview-week" aria-label="Select a day">
                <?php for($i=-3;$i<=3;$i++): $date=$today->modify("$i days");?>
                <button type="button" aria-label="<?=esc_attr($date->format('l, F j'))?>" aria-pressed="<?=$i===0?'true':'false'?>">
                    <span><?=esc_html($date->format('D'))?></span><b><?=esc_html($date->format('j'))?></b>
                </button>
                <?php endfor?>
            </div>
            <div class="roster" aria-live="polite" aria-atomic="true">
                <span class="sr" data-day-label><?=esc_html($today->format('l, F j'))?></span>
                <?php foreach($people as $i=>$person):?>
                <div class="preview-person" style="--order:<?=$i?>">
                    <img src="<?=esc_url(dst_asset("photos/member-$i.jpg"))?>" width="35" height="35" alt="">
                    <b><?=esc_html($person)?></b>
                    <span class="roster-state"><?=esc_html($roster[$i][1])?></span>
                    <span class="roster-tags">
                        <?php foreach($status as $key=>[$label,$icon]):?>
                        <span class="rs-<?=esc_attr($key)?>" <?=$roster[$i][0]===$key?'':'hidden'?>><?=dst_icon($icon,14)?><?=esc_html($label)?></span>
                        <?php endforeach?>
                    </span>
                </div>
                <?php endforeach?>
            </div>
            <div class="approval-note">
                <span><?=dst_icon('check',22)?></span>
                <div><b>Leave approved</b><small data-notice>Zoe Davis · <?=esc_html($today->format('M j').' – '.$today->modify('+1 day')->format('M j'))?></small></div>
                <?=dst_icon('sparkles',20)?>
            </div>
        </section>
    </div>
</section>

<section class="highlights" aria-label="Product features">
    <div class="wrap highlights-grid">
        <?php foreach([
            ['tree-palm','Leave management','Request and approve time off.','how'],
            ['clock','Attendance tracking','Clock in from any device.','attendance'],
            ['calendar-days','Team calendar','See who’s away at a glance.','calendar'],
            ['chart-column','Reports & exports','Get hours ready for payroll.','reports'],
        ] as [$icon,$title,$line,$id]):?>
        <a href="#<?=$id?>"><span><?=dst_icon($icon,25)?></span><div><h2><?=esc_html($title)?></h2><p><?=esc_html($line)?></p></div></a>
        <?php endforeach?>
    </div>
</section>

<section class="how" id="how">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="eyebrow">How it works</p>
            <h2 class="h-sec">From leave request to first day back</h2>
        </header>
        <div class="how-grid">
            <ol class="how-steps" data-steps>
                <?php $steps=[
                    ['Ask','calendar-plus','Maya picks Vacation and taps Thursday and Friday. Dayglint counts two working days, skips weekends and holidays, and shows what her balance will be after.'],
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

<section class="bento-sec" id="features">
    <div class="wrap">
        <header class="sec-head center" data-reveal>
            <p class="eyebrow">Product features</p>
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
            <article class="tile spot" id="calendar" data-reveal style="--d:.08s">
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
                <div class="tile-copy"><h3>Roles that fit a small team</h3><p>Owners, admins, managers and members. A manager approves their own team and nobody else's. Only owners can change the subscription.</p></div>
                <div class="roles" aria-hidden="true">
                    <?php foreach(DS_ROLES as $k=>[$label,$desc,$perms]):?>
                        <div class="role-col"><b><?=esc_html($label)?></b><?php foreach(['leave.request'=>'Request','leave.approve_team'=>'Approve team','leave.approve_any'=>'Approve all','attendance.edit'=>'Fix timesheets','billing.manage'=>'Billing'] as $p=>$pl):?><span class="<?=in_array($p,$perms,true) || ($p==='leave.approve_team' && in_array('leave.approve_any',$perms,true))?'on':''?>"><?=esc_html($pl)?></span><?php endforeach?></div>
                    <?php endforeach?>
                </div>
            </article>
            <article class="tile spot" data-reveal style="--d:.08s">
                <div class="tile-copy"><h3>Payroll-ready exports</h3><p>Hours by person and day, or leave by type, as a CSV your bookkeeper can open.</p></div>
                <pre id="reports" class="csv" aria-hidden="true" data-type>Date,Person,In,Out,Hours
<?=esc_html(ds_now()->format("M j"))?>,Maya Brooks,6:58,15:31,8.05
<?=esc_html(ds_now()->format("M j"))?>,Sam Okoro,5:59,14:40,8.18
<?=esc_html(ds_now()->format("M j"))?>,Ines Duarte,7:02,15:30,7.97</pre>
            </article>
        </div>
    </div>
</section>

<section class="clock-sec" id="attendance">
    <div class="wrap clock-grid">
        <div class="photo-stack" data-reveal>
            <figure class="ph p1" data-parallax="-0.06"><img src="<?=esc_url(dst_asset('photos/cafe.webp'))?>" width="880" height="660" alt="Three baristas working behind a café counter" loading="lazy"></figure>
            <figure class="ph p2" data-parallax="0.05"><img src="<?=esc_url(dst_asset('photos/workshop.webp'))?>" width="880" height="660" alt="A woodworker guiding a board through a bandsaw" loading="lazy"></figure>
            <div class="kiosk-mini" data-parallax="0.12"><span class="km-time" data-nowtime>7:02</span><span class="km-msg"><?=dst_icon('circle-check',16)?>Clocked in · Lena</span></div>
        </div>
        <div class="clock-copy" data-reveal style="--d:.1s">
            <p class="eyebrow">Attendance without the punch cards</p>
            <h2 class="h-sec">A time clock that lives on their phone, or the tablet by the door</h2>
            <p>Dayglint records each shift’s date, start time, end time and total hours. Late starts are measured against your start time and grace period. If someone forgets to clock out, the shift closes at your end time and both of you get an alert to check it.</p>
            <ul class="ticks">
                <li><?=dst_icon('check',18)?>Weekly timesheets per person, with totals</li>
                <li><?=dst_icon('check',18)?>Admins can correct entries. Each change is logged and the person gets an alert.</li>
                <li><?=dst_icon('check',18)?>Export hours for payroll as a CSV on Team and Grove</li>
            </ul>
            <a class="link-arrow" href="<?=esc_url(ds_url('guides/attendance-tracking'))?>">Learn which attendance records to keep<?=dst_icon('arrow-right',16)?></a>
        </div>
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
            <h2 class="h-sec">A month with Dayglint</h2>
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
    <p class="wrap small-note">These examples use fictional businesses and people. <a href="<?=esc_url(ds_url('reviews'))?>">Read all reviews</a></p>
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
        <h2 class="h-sec">Bring your team onto one calendar</h2>
        <p>Set up your leave types, holidays and team in under an hour. Free for up to five people.</p>
        <div class="hero-cta center">
            <a class="btn sun lg magnet" href="<?=esc_url(ds_url('signup'))?>">Start free<?=dst_icon('arrow-right',18)?></a>
            <a class="btn on-dark lg" href="<?=esc_url(ds_url('book-a-demo'))?>">Book a demo</a>
        </div>
    </div>
</section>
