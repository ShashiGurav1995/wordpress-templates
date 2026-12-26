<?php defined('ABSPATH') || exit;
$all=nb_public_courses();
$featured=array_values(array_filter($all,fn($c)=>nb_meta($c,'featured')));
$popular=$all;
usort($popular,fn($a,$b)=>nb_learner_count($b)<=>nb_learner_count($a));
$show=[];
foreach(array_merge($featured,$popular) as $c)$show[$c->ID]=$c;
$show=array_slice(array_values($show),0,6);
$by_topic=[];
foreach($all as $c)$by_topic[nb_topic($c)][]=$c;
$mins=array_map('nb_course_minutes',$all);
$lessons=array_sum(array_map(fn($c)=>count(nb_lessons($c)),$all));
$avg_course=$mins?(int)round(array_sum($mins)/count($mins)):45;
$avg_lesson=$lessons?(int)round(array_sum($mins)/$lessons):7;
$instructors=array_values(array_unique(array_map(fn($c)=>(int)$c->post_author,$all)));
$reviews=array_slice(array_values(array_filter(get_posts(['post_type'=>'nb_review','post_status'=>'any','numberposts'=>40]),fn($r)=>!nb_meta($r,'hidden') && (int)nb_meta($r,'rating')>=5 && nb_get_course((int)nb_meta($r,'course')) && nb_course_live(nb_get_course((int)nb_meta($r,'course'))))),0,3);
?>
<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="kicker" data-reveal><?=nbt_icon('sprout',16)?>Micro-courses for working professionals</p>
            <h1 class="h-hero" data-reveal>Learn a work skill in the <em>gaps</em> of your week.</h1>
            <p class="lead" data-reveal>Short courses in 5 to 10 minute lessons, taught by people who do the job. Finish one in a week of lunch breaks, check yourself with quizzes, and share a certificate at the end.</p>
            <form class="big-search" role="search" action="<?=esc_url(nb_url('courses'))?>" data-reveal>
                <label class="sr" for="home-q">Search courses</label><?=nbt_icon('search',20)?>
                <input id="home-q" name="q" type="search" placeholder="Search skills or topics" autocomplete="off">
                <button class="btn ink" type="submit">Find a course</button>
            </form>
            <ul class="hero-chips" data-reveal aria-label="Popular topics">
                <?php foreach(['ai-at-work','data','leadership','communication','finance'] as $t):?><li><a href="<?=esc_url(nb_topic_url($t))?>" style="--c:<?=esc_attr(nbt_topic_color($t))?>"><?=nbt_icon(NB_TOPICS[$t][1],15)?><?=esc_html(NB_TOPICS[$t][0])?></a></li><?php endforeach?>
            </ul>
        </div>
        <div class="hero-stage" data-hero data-step="0" aria-label="A lesson being completed: the last quiz is answered correctly, the course bloom fills, the streak grows and a certificate is earned.">
            <div class="phone" aria-hidden="true">
                <div class="ph-top">
                    <span class="ph-course">Pivot tables in five lunch breaks</span>
                    <span class="ph-step">Lesson 6 of 6</span>
                    <span class="ph-bar"><i></i></span>
                </div>
                <div class="ph-cards">
                    <div class="ph-card c1"><b>Read it out loud</b><p>If you can't say what the pivot shows in one sentence, it's trying to do too much.</p><span class="ph-dots"><i class="on"></i><i></i><i></i></span></div>
                    <div class="ph-card c2"><b>Sort by what matters</b><p>Put the answer at the top. The reader's eye goes there first.</p><span class="ph-dots"><i></i><i class="on"></i><i></i></span></div>
                    <div class="ph-card c3"><b>Why does the pivot count sales instead of adding them?</b>
                        <span class="opt o1"><i>A</i>The pivot is broken</span>
                        <span class="opt o2"><i>B</i>Numbers stored as text<em><?=nbt_icon('circle-check',16)?></em></span>
                        <span class="opt o3"><i>C</i>Too many rows</span>
                        <span class="why">Pivots count text and add numbers. A mixed column falls back to Count.</span>
                        <span class="cursor"><?=nbt_icon('mouse-pointer-click',22)?></span>
                        <span class="burst"><?php for($i=0;$i<10;$i++):?><i style="--i:<?=$i?>"></i><?php endfor?></span>
                    </div>
                </div>
                <div class="ph-foot"><span class="ph-time"><?=nbt_icon('clock',14)?>5 min</span><span class="ph-btn">Check answer</span></div>
            </div>
            <div class="float f-bloom" aria-hidden="true"><?=nbt_bloom(5,6,52,'#1C7C6B')?><span><b>Course bloom</b><small data-hero-bloom>5 of 6 lessons</small></span></div>
            <div class="float f-streak" aria-hidden="true"><span class="flame"><?=nbt_icon('flame',22)?></span><span><b><span data-hero-streak>5</span>-day streak</b><small>Goal: 90 min a week</small></span></div>
            <div class="float f-cert" aria-hidden="true">
                <span class="cert-seal"><?=nbt_mark(30)?></span>
                <span><small>Certificate earned</small><b>Pivot tables in five lunch breaks</b><em>Riya Kapoor · 49 min</em></span>
                <span class="stamp">Verified</span>
            </div>
            <button class="replay" type="button" data-hero-replay><?=nbt_icon('rotate-ccw',16)?>Play again</button>
        </div>
    </div>
    <div class="wrap stats" data-reveal>
        <div><b data-count="<?=$avg_lesson?>"><?=$avg_lesson?></b><span>minute average lesson</span></div>
        <div><b data-count="<?=$avg_course?>"><?=$avg_course?></b><span>minute average course</span></div>
        <div><b data-count="<?=count($all)?>"><?=count($all)?></b><span>courses across <?=count($by_topic)?> topics</span></div>
        <div><b data-count="100">100</b><span>percent with a shareable certificate</span></div>
    </div>
</section>

<div class="ticker" aria-hidden="true"><div class="ticker-row">
    <?php for($k=0;$k<2;$k++)foreach($all as $c):?><span><?=nbt_icon(NB_TOPICS[nb_topic($c)][1],16)?><?=esc_html(nb_name($c->ID))?><em><?=esc_html(nb_minutes_label(nb_course_minutes($c)))?></em></span><?php endforeach?>
</div></div>

<section class="sec wrap" id="topics">
    <?php nbt_section_head('Topics','Pick the skill your week needs','Eight topics for the work most professionals do: numbers, people, writing, projects and the tools that are changing all of them.')?>
    <div class="topics">
        <?php foreach(NB_TOPICS as $slug=>[$tn,$ic,$blurb,$col]):$n=count($by_topic[$slug]??[]);?>
        <a class="topic" href="<?=esc_url(nb_topic_url($slug))?>" style="--c:<?=esc_attr($col)?>" data-reveal>
            <span class="t-ico"><?=nbt_icon($ic,24)?></span>
            <b><?=esc_html($tn)?></b>
            <small><?=esc_html($blurb)?></small>
            <span class="t-n"><?=$n?> course<?=$n===1?'':'s'?><?=nbt_icon('arrow-right',15)?></span>
        </a>
        <?php endforeach?>
    </div>
</section>

<section class="sec wrap">
    <div class="sec-row" data-reveal>
        <?php nbt_section_head('Popular this month','Courses people <em>finish</em>')?>
        <a class="btn ghost" href="<?=esc_url(nb_url('courses'))?>">See all <?=count($all)?> courses<?=nbt_icon('arrow-right',17)?></a>
    </div>
    <div class="cgrid" data-stagger>
        <?php foreach($show as $c)echo nbt_course_card($c)?>
    </div>
</section>

<section class="sec band">
    <div class="wrap how" id="how">
        <div class="how-steps">
            <?php nbt_section_head('How it works','Small lessons. <em>Real</em> skills.','Nibloom is built for people with a job: lessons fit between meetings, and your place is always saved.')?>
            <?php foreach(NBT_STEPS as $i=>[$t,$ic,$d]):?>
            <article class="how-step" data-how="<?=$i?>">
                <span class="hs-n"><?=$i+1?></span>
                <div><h3><?=nbt_icon($ic,20)?><?=esc_html($t)?></h3><p><?=esc_html($d)?></p></div>
            </article>
            <?php endforeach?>
        </div>
        <div class="how-visual" aria-hidden="true">
            <div class="hv" data-hv="0">
                <div class="hv-search"><?=nbt_icon('search',18)?><span>pivot tables</span></div>
                <?php foreach(array_slice($show,0,3) as $c):?><div class="hv-row"><span class="hv-dot" style="--c:<?=esc_attr(nbt_topic_color(nb_topic($c)))?>"></span><b><?=esc_html(nb_name($c->ID))?></b><em><?=esc_html(nb_minutes_label(nb_course_minutes($c)))?></em></div><?php endforeach?>
            </div>
            <div class="hv" data-hv="1">
                <div class="hv-slide"><small>Card 2 of 4</small><b>Group dates by month</b><p>Right-click a date, choose Group, then Months.</p><span class="ph-dots"><i></i><i class="on"></i><i></i><i></i></span></div>
                <div class="hv-time"><?=nbt_icon('clock',16)?>9 minutes · saved where you stopped</div>
            </div>
            <div class="hv" data-hv="2">
                <div class="hv-quiz"><b>Which would stop a pivot picking up all your data?</b><span class="ok"><?=nbt_icon('circle-check',16)?>A blank row in the middle</span><span>A column of dates</span><span>Sorting the data first</span><em>A blank row looks like the end of the table.</em></div>
            </div>
            <div class="hv" data-hv="3">
                <div class="hv-cert"><?=nbt_mark(36)?><small>Certificate of completion</small><b>Writing emails people actually answer</b><span>Riya Kapoor</span><em>Check at nibloom/certificate/…</em></div>
                <div class="hv-streak"><?=nbt_icon('flame',18)?>6-day streak</div>
            </div>
        </div>
    </div>
</section>

<section class="sec wrap planner-sec">
    <div class="planner" data-planner data-avg="<?=esc_attr((string)$avg_course)?>">
        <div class="planner-copy" data-reveal>
            <p class="kicker">A week of lunch breaks</p>
            <h2 class="h-sec">How much could you learn this month?</h2>
            <p class="lead">Move the sliders. The average Nibloom course is <?=$avg_course?> minutes, so even ten minutes a day adds up.</p>
            <label class="range"><span>Minutes a day <output data-out="min">10</output></span><input type="range" min="5" max="30" step="5" value="10" data-in="min"></label>
            <label class="range"><span>Days a week <output data-out="days">4</output></span><input type="range" min="1" max="7" step="1" value="4" data-in="days"></label>
        </div>
        <div class="planner-out" data-reveal>
            <div class="po-big"><b data-out="courses">3.6</b><span>courses a month</span></div>
            <div class="po-cal" aria-hidden="true"><?php for($w=0;$w<4;$w++):?><div class="po-week"><?php foreach(['M','T','W','T','F','S','S'] as $d=>$l):?><i data-d="<?=$d?>"><?=$l?></i><?php endforeach?></div><?php endfor?></div>
            <p class="po-note" data-out="note">That's 160 minutes a month: a certificate every 8 days.</p>
        </div>
    </div>
</section>

<section class="sec wrap teams-band" data-reveal>
    <div class="tb-copy">
        <p class="kicker">For teams</p>
        <h2 class="h-sec">Assign a course on Monday. See who finished on Friday.</h2>
        <p class="lead">Teams gives everyone every course and office hours. Managers assign courses with a due date, and the progress report shows who's done, who's on track and who needs a nudge.</p>
        <ul class="ticks"><li><?=nbt_icon('check',18)?>$<?=NB_TEAM['year']?> per person a month billed yearly, from <?=NB_TEAM['min']?> seats</li><li><?=nbt_icon('check',18)?>Due-date reminders sent for you</li><li><?=nbt_icon('check',18)?>Progress export for HR and audits</li></ul>
        <a class="btn ink" href="<?=esc_url(nb_url('teams'))?>">See Nibloom for teams<?=nbt_icon('arrow-right',17)?></a>
    </div>
    <div class="tb-table" aria-hidden="true">
        <div class="tbt-head"><b>Prompting for everyday work</b><span>Due in 5 days</span></div>
        <?php foreach([['Riya Kapoor',33,'On track'],['Daniel Okafor',100,'Finished'],['Maya Patel',83,'On track'],['Pablo Reyes',17,'Behind'],['Sven Larsen',0,'Not started']] as [$n,$p,$s]):?>
        <div class="tbt-row"><?=nbt_avatar($n,28)?><span><?=esc_html($n)?></span><span class="tbt-bar"><i style="--p:<?=$p?>%"></i></span><em class="st-<?=esc_attr(sanitize_title($s))?>"><?=esc_html($s)?></em></div>
        <?php endforeach?>
    </div>
</section>

<section class="sec wrap">
    <?php nbt_section_head('Instructors','Taught by people who do the job','Analysts, managers, editors and accountants who teach the way a good colleague would: short, specific and honest about what goes wrong.')?>
    <div class="teachers">
        <?php foreach(array_slice($instructors,0,6) as $iid):$mine=array_filter($all,fn($c)=>(int)$c->post_author===$iid);?>
        <article class="teacher" data-reveal>
            <?=nbt_avatar(nb_user_name($iid),56)?>
            <div><h3><?=esc_html(nb_user_name($iid))?></h3><p><?=esc_html(nb_headline($iid))?></p>
            <small><?=count($mine)?> course<?=count($mine)===1?'':'s'?><?php if(nb_hours_setup($iid)['times']):?> · holds office hours<?php endif?></small></div>
        </article>
        <?php endforeach?>
    </div>
</section>

<?php if($reviews):?>
<section class="sec wrap">
    <?php nbt_section_head('Reviews','What learners used the next day')?>
    <div class="quotes">
        <?php foreach($reviews as $r):$c=nb_get_course((int)nb_meta($r,'course'));?>
        <figure class="quote" data-reveal>
            <?=nbt_stars((int)nb_meta($r,'rating'),16)?>
            <blockquote><?=esc_html(nb_meta($r,'text'))?></blockquote>
            <figcaption><?=nbt_avatar(nb_user_name((int)nb_meta($r,'user')),36)?><span><b><?=esc_html(nb_user_name((int)nb_meta($r,'user')))?></b><small><?=esc_html(nb_meta($r,'role'))?></small><a href="<?=esc_url(nb_course_url($c))?>"><?=esc_html(nb_name($c->ID))?></a></span></figcaption>
            <?php if(nb_is_sample($r)):?><span class="sample-tag">Sample review</span><?php endif?>
        </figure>
        <?php endforeach?>
    </div>
    <p class="center"><a class="btn ghost" href="<?=esc_url(nb_url('reviews'))?>">Read all reviews<?=nbt_icon('arrow-right',17)?></a></p>
</section>
<?php endif?>

<section class="sec wrap" id="pricing">
    <?php nbt_section_head('Pricing','Free, one course, or everything','Free courses are free for good. Buy a single course and keep it, or get every course with Plus.')?>
    <div class="center" data-reveal><?php nbt_cycle_toggle()?></div>
    <?php nbt_plans()?>
</section>

<section class="sec wrap narrow">
    <?php nbt_section_head('Questions','Before you start')?>
    <?php nbt_faq(array_slice(NBT_FAQ,0,5))?>
</section>

<section class="cta-end">
    <div class="wrap">
        <div class="cta-bloom" aria-hidden="true"><?=nbt_bloom(6,6,120,'#E8457A',false)?></div>
        <h2 class="h-sec">Your next ten minutes could be lesson one.</h2>
        <p class="lead">Join free and start any free course now. No card, no trial clock.</p>
        <p class="actions"><a class="btn bloom" href="<?=esc_url(nb_url('signup'))?>">Join Nibloom free</a> <a class="btn ghost light" href="<?=esc_url(nb_url('courses',['price'=>'free']))?>">Browse free courses</a></p>
    </div>
</section>
