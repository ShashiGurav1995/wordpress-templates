<?php defined('ABSPATH') || exit;?>
<section class="page-hero wrap center">
    <p class="kicker"><?=nbt_icon('scale',16)?>Compare</p>
    <h1 class="h-page">Which kind of online learning fits a working week?</h1>
    <p class="lead narrow">University platforms, video marketplaces, free libraries and learning apps are all good at something. Here's how they compare for people learning alongside a job, and where Nibloom fits.</p>
</section>
<section class="wrap">
    <div class="table-wrap" data-reveal>
    <table class="compare-table wide">
        <thead><tr><th scope="col"><span class="sr">What you need</span></th><?php foreach(NBT_COMPARE_COLS as $i=>$c):?><th scope="col"<?=$i===4?' class="hl"':''?>><?=esc_html($c)?></th><?php endforeach?></tr></thead>
        <tbody><?php foreach(NBT_COMPARE as [$label,$vals]):?><tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $i=>$v):?><td<?=$i===4?' class="hl"':''?>><?=nbt_check($v)?></td><?php endforeach?></tr><?php endforeach?></tbody>
    </table>
    </div>
    <p class="muted small center">Each column describes a type of platform in general, not any one product. Features vary, so check the ones you're considering.</p>
</section>
<section class="sec wrap">
    <div class="kinds">
        <?php foreach([
            ['University course platforms','graduation-cap','Best for a long programme, a degree or a recognised professional certificate. Expect weeks of study and a fixed schedule.','Choose them when you want a credential that takes months.'],
            ['Video course marketplaces','monitor-play','Huge catalogues of long video courses, often 10 hours or more, bought one at a time and frequently on sale.','Choose them when you want deep coverage of one tool.'],
            ['Free learning libraries','library','Excellent free lessons and practice, mostly for school subjects and fundamentals, built for students and teachers.','Choose them for foundations, at your own pace.'],
            ['Gamified learning apps','trophy','Streaks, points and daily goals that make a habit stick, mostly for languages and a few other subjects.','Choose them for daily practice of one skill.'],
        ] as [$t,$ic,$d,$when]):?>
        <article class="kind" data-reveal><span class="k-ico"><?=nbt_icon($ic,22)?></span><h2><?=esc_html($t)?></h2><p><?=esc_html($d)?></p><p class="k-when"><?=esc_html($when)?></p></article>
        <?php endforeach?>
        <article class="kind ours" data-reveal><span class="k-ico"><?=nbt_mark(30)?></span><h2>Nibloom micro-courses</h2><p>One work skill in under an hour, in lessons of 5 to 10 minutes, taught by someone who does the job, with quizzes, marked assignments, office hours and a certificate.</p><p class="k-when">Choose it when you need a skill this week, not this year.</p><a class="btn bloom" href="<?=esc_url(nb_url('courses'))?>">Browse courses</a></article>
    </div>
</section>
<section class="sec wrap narrow prose" data-reveal>
    <h2 class="h-sub">Why short courses work for professionals</h2>
    <p>Most people learning at work don't have a free evening every week for three months. They have twenty minutes before a meeting, a lunch break, a quiet Friday afternoon. A course that fits those gaps gets finished; a course that needs a clear calendar often doesn't.</p>
    <p>Short lessons also make you use what you learn sooner. Finish a lesson on cleaning data on Tuesday and you'll use it on Tuesday afternoon, while it's fresh. That's the idea behind Nibloom: <strong>one skill, under an hour, used the same week.</strong></p>
    <h3>When a micro-course isn't enough</h3>
    <p>If you're changing careers, need a formal qualification, or want to master a field in depth, a longer programme is the better choice. Many Nibloom learners use micro-courses to try a subject before committing to one.</p>
</section>
<section class="cta-end">
    <div class="wrap">
        <h2 class="h-sec">Try one free course and see.</h2>
        <p class="lead">Every free course has all its lessons, quizzes and the certificate.</p>
        <p class="actions"><a class="btn bloom" href="<?=esc_url(nb_url('courses',['price'=>'free']))?>">See free courses</a> <a class="btn ghost light" href="<?=esc_url(nb_url('pricing'))?>">See pricing</a></p>
    </div>
</section>
