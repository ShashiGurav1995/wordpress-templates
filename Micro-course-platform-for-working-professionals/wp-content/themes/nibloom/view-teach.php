<?php defined('ABSPATH') || exit;
$start=is_user_logged_in()?(nb_is_instructor()?nb_app_url('teach'):nb_app_url('account').'#teach'):nb_url('signup',['role'=>'teach']);
?>
<section class="page-hero wrap teach-hero">
    <div>
        <p class="kicker"><?=nbt_icon('presentation',16)?>Teach on Nibloom</p>
        <h1 class="h-page">Turn what you know from work into a <em>one-hour</em> course</h1>
        <p class="lead">You don't need a studio or a ten-hour curriculum. Write a handful of short lessons, add a quiz, and teach the thing colleagues keep asking you about.</p>
        <p class="actions"><a class="btn bloom" href="<?=esc_url($start)?>">Start teaching</a> <a class="btn ghost" href="#earn">What you could earn</a></p>
    </div>
    <ol class="teach-steps" data-reveal>
        <li><b>Outline</b><span>3 to 8 lessons, 5 to 10 minutes each</span></li>
        <li><b>Write</b><span>Slides, readings, a video or two, a quiz</span></li>
        <li><b>Review</b><span>A moderator checks it within a few days</span></li>
        <li><b>Teach</b><span>Mark assignments, reply to reviews, hold office hours</span></li>
    </ol>
</section>
<section class="sec wrap">
    <div class="feature-grid">
        <?php foreach([
            ['Keep '.(int)(NB_SHARE*100).'% of every sale','hand-coins','Set a price from $9 to $49, or make it free. You keep '.(int)(NB_SHARE*100).'% of each direct sale.'],
            ['Earn from Plus and Teams','wallet','Learners on Plus and Teams seats earn you '.nb_money(NB_MINUTE_RATE).' for every lesson minute they complete in your paid courses.'],
            ['Lessons built for short attention','presentation','Write slide cards in plain text, separated by three dashes. Add readings, YouTube or Vimeo videos, quizzes and assignments.'],
            ['Quizzes that teach','list-checks','Every answer can carry an explanation. Learners see it straight away, and you see where people get stuck.'],
            ['Office hours, your way','calendar-clock','Choose days and times for 20-minute calls. Plus and Teams learners book a slot; you get the topic in advance.'],
            ['Feedback you can use','message-square','Reply to reviews, see completion for every lesson, and mark assignments from one queue.'],
        ] as [$t,$ic,$d]):?>
        <article class="feature" data-reveal><span class="f-ico"><?=nbt_icon($ic,22)?></span><h2><?=esc_html($t)?></h2><p><?=esc_html($d)?></p></article>
        <?php endforeach?>
    </div>
</section>
<section class="sec wrap" id="earn">
    <div class="calc" data-calc-teach data-share="<?=NB_SHARE?>" data-rate="<?=NB_MINUTE_RATE?>">
        <div data-reveal>
            <p class="kicker">Earnings</p>
            <h2 class="h-sec">What a one-hour course could earn</h2>
            <label class="range"><span>Course price <output data-out="price">$24</output></span><input type="range" min="9" max="49" step="5" value="24" data-in="price"></label>
            <label class="range"><span>Sales a month <output data-out="sales">20</output></span><input type="range" min="0" max="200" step="5" value="20" data-in="sales"></label>
            <label class="range"><span>Plus and Teams learners finishing it a month <output data-out="pass">15</output></span><input type="range" min="0" max="200" step="5" value="15" data-in="pass"></label>
        </div>
        <div class="calc-out" data-reveal>
            <div class="co-total"><b data-out="total">$372</b><span>a month, estimated</span></div>
            <div class="co-row"><span>From sales</span><b data-out="direct">$336</b></div>
            <div class="co-row"><span>From Plus and Teams minutes</span><b data-out="minutes">$36</b></div>
            <p class="muted small">Assumes a 60-minute course. An illustration, not a promise: earnings depend on your course and your audience.</p>
        </div>
    </div>
</section>
<section class="sec wrap narrow">
    <?php nbt_section_head('Before you publish','What a moderator checks')?>
    <ul class="checklist" data-reveal>
        <li><?=nbt_icon('circle-check',20)?><span><b>At least three lessons</b> of 1 to 30 minutes, ideally 5 to 10.</span></li>
        <li><?=nbt_icon('circle-check',20)?><span><b>Two or more outcomes</b> that say what learners will be able to do.</span></li>
        <li><?=nbt_icon('circle-check',20)?><span><b>One free preview lesson</b>, so people can try before they buy.</span></li>
        <li><?=nbt_icon('circle-check',20)?><span><b>Accurate and current</b>: no invented statistics, sources named where it matters.</span></li>
        <li><?=nbt_icon('circle-check',20)?><span><b>Your own material</b>: nothing copied from other courses, books or employers.</span></li>
    </ul>
    <p class="center"><a class="btn bloom" href="<?=esc_url($start)?>">Start your first course</a></p>
</section>
