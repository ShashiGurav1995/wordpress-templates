<?php defined('ABSPATH') || exit;
$start=is_user_logged_in()?nb_app_url('team'):nb_url('signup',['role'=>'team']);
$all=nb_public_courses();
?>
<section class="page-hero wrap teams-hero">
    <div>
        <p class="kicker"><?=nbt_icon('users',16)?>Nibloom for teams</p>
        <h1 class="h-page">Short courses your team will actually finish</h1>
        <p class="lead">Give everyone every course and office hours with instructors. Assign a course with a due date, and see who's done, who's on track and who needs a nudge, without chasing anyone.</p>
        <p class="actions"><a class="btn bloom" href="<?=esc_url($start)?>">Start a team</a> <a class="btn ghost" href="#seats">Work out the price</a></p>
        <ul class="ticks"><li><?=nbt_icon('check',18)?>From <?=NB_TEAM['min']?> seats, add more any time</li><li><?=nbt_icon('check',18)?>Reminders sent three days before a due date</li><li><?=nbt_icon('check',18)?>Progress export for HR and audits</li></ul>
    </div>
    <div class="team-mock" aria-hidden="true" data-reveal>
        <div class="tm-head"><b>Larkfield Logistics</b><span>6 of 8 seats</span></div>
        <div class="tm-assign"><span class="dot" style="--c:#6D4AFF"></span><b>Prompting for everyday work</b><em>Everyone · due in 5 days</em></div>
        <?php foreach([['Riya Kapoor',33],['Daniel Okafor',100],['Maya Patel',83],['Pablo Reyes',17]] as $i=>[$n,$p]):?>
        <div class="tm-row" style="--i:<?=$i?>"><?=nbt_avatar($n,30)?><span><?=esc_html($n)?></span><span class="tm-bloom"><?=nbt_bloom((int)round($p/100*6),6,30,'#6D4AFF',false)?></span><em><?=$p?>%</em></div>
        <?php endforeach?>
        <div class="tm-foot"><?=nbt_icon('download',15)?>Export progress CSV</div>
    </div>
</section>
<section class="sec wrap">
    <div class="feature-grid">
        <?php foreach([
            ['Assign with a due date','calendar-check','Pick a course, choose everyone or a few people, set a date. Each person gets a notification and an email with the course.'],
            ['See progress at a glance','chart-column','One table shows every person against every assigned course: not started, in progress, overdue or finished, with the certificate.'],
            ['Every course, every person','layers','A seat includes everything in Plus: every course in the catalogue, certificates and two office hours a month.'],
            ['Seats that move with people','user-plus','Invite by email. When someone leaves, remove them and give the seat to the next person. They keep their own certificates.'],
            ['Reminders that aren\'t you','bell','Three days before a due date, people who haven\'t finished get a reminder. You only follow up with the few who need it.'],
            ['Records for HR','file-check','Export a CSV of everyone, every course, progress, finish date and certificate link for reviews and audits.'],
        ] as [$t,$ic,$d]):?>
        <article class="feature" data-reveal><span class="f-ico"><?=nbt_icon($ic,22)?></span><h2><?=esc_html($t)?></h2><p><?=esc_html($d)?></p></article>
        <?php endforeach?>
    </div>
</section>
<section class="sec wrap" id="seats">
    <div class="calc" data-calc-team data-month="<?=NB_TEAM['month']?>" data-year="<?=NB_TEAM['year']?>" data-min="<?=NB_TEAM['min']?>">
        <div data-reveal>
            <p class="kicker">Price</p>
            <h2 class="h-sec">$<?=NB_TEAM['year']?> per person a month, billed yearly</h2>
            <p class="lead">Or $<?=NB_TEAM['month']?> per person billed monthly. From <?=NB_TEAM['min']?> seats. The team owner's seat is included in the count.</p>
            <label class="range"><span>People on the team <output data-out="seats">10</output></span><input type="range" min="<?=NB_TEAM['min']?>" max="100" value="10" data-in="seats"></label>
            <?php nbt_cycle_toggle()?>
        </div>
        <div class="calc-out" data-reveal>
            <div class="co-total"><b data-out="total">$1,320</b><span data-out="per">a year for 10 people</span></div>
            <p class="muted" data-out="compare">That's $110 a month, the cost of about four single courses.</p>
            <a class="btn bloom wide" href="<?=esc_url($start)?>">Start a team</a>
            <p class="muted small">Test mode until a payment provider is connected. No card is charged.</p>
        </div>
    </div>
</section>
<section class="sec wrap">
    <?php nbt_section_head('Popular with teams','Courses managers assign most')?>
    <div class="cgrid three"><?php $p=$all;usort($p,fn($a,$b)=>nb_learner_count($b)<=>nb_learner_count($a));foreach(array_slice($p,0,3) as $c)echo nbt_course_card($c)?></div>
</section>
<section class="sec wrap narrow">
    <?php nbt_section_head('Questions','About Teams')?>
    <?php nbt_faq([
        ['Who counts as a seat?','Everyone on the team, including the owner and other managers. Open invites hold a seat until they are accepted or cancelled.'],
        ['Can I change the number of seats?','Yes, any time from the Team page. Adding seats is charged straight away for the rest of the period. You can lower the number down to the people already on the team.'],
        ['What happens when someone leaves?','Remove them from the team and the seat is free for someone else. Their progress and certificates stay with their own account.'],
        ['Can people on the team still buy courses?','They don\'t need to. A seat opens every course. If someone already has Plus, they can cancel it after joining.'],
        ['Can I assign a course to just a few people?','Yes. Assign to everyone or choose people. Each assignment has its own due date.'],
    ])?>
</section>
<section class="cta-end"><div class="wrap"><h2 class="h-sec">Assign your first course this week.</h2><p class="actions"><a class="btn bloom" href="<?=esc_url($start)?>">Start a team</a></p></div></section>
