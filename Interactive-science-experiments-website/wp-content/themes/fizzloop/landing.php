<?php defined('ABSPATH') || exit;?>
<section class="hero">
    <div class="wrap">
        <div class="intro">
            <h1>Science you<br>can <span>play with.<svg viewBox="0 0 408 27" preserveAspectRatio="none" aria-hidden="true"><path d="M6 21Q167 -2 401 14" fill="none" stroke="#ffc444" stroke-width="10" stroke-linecap="round"/></svg></span></h1>
            <p>Explore interactive experiments, test your ideas, and discover how the world works. All from your browser.</p>
            <div class="row">
                <?php fl_button('Explore experiments',fz_url('experiments'));?>
                <button class="how" type="button" data-guide><span><?=fl_icon('play',16)?></span> How it works</button>
            </div>
        </div>
        <div class="illustration" aria-hidden="true">
            <svg viewBox="0 0 640 490" class="orbitline"><ellipse cx="321" cy="253" rx="313" ry="141" transform="rotate(-26 321 253)" fill="none" stroke="#b9a5fa" stroke-width="2.25" stroke-dasharray="8 10" stroke-linecap="round"/></svg>
            <img fetchpriority="high" width="1458" height="1079" src="<?=fl_file('flask.webp')?>" alt="">
            <i></i><i></i><i></i>
        </div>
    </div>
</section>
<section class="wrap popular">
    <div class="heading split">
        <h2><svg class="bolt" viewBox="0 0 34 42" width="34" height="42" aria-hidden="true"><path fill="#ffb825" stroke="#ffb825" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 3 3 24l11-1-2 16 19-24-13 2Z"/></svg>Popular experiments</h2>
        <a class="more" href="<?=fl_url('experiments')?>">View all <?=fl_icon('arrow-right',19)?></a>
    </div>
    <div class="grid"><?php foreach(array_slice($labs,0,4) as $p) fl_card($p);?></div>
</section>
<section class="wrap pad reveal">
    <div class="heading split"><h2>Science courses</h2><a class="more" href="<?=fl_url('courses')?>">All courses <?=fl_icon('arrow-right',18)?></a></div>
    <div class="trio">
        <?php foreach($paths as $path=>$group):?>
        <a class="path" href="<?=fl_url('courses',['path'=>$path])?>">
            <div class="row"><?php foreach(array_slice($group,0,2) as $p):?><img width="69" height="69" loading="lazy" alt="" src="<?=fl_cover($p)?>"><?php endforeach;?></div>
            <h3><?=esc_html($path)?></h3>
            <div class="split"><span><?=count($group)?> lessons</span><?=fl_icon('arrow-right')?></div>
        </a>
        <?php endforeach;?>
    </div>
</section>
<section class="wrap teacher-call reveal">
    <div><h2>Bring a virtual lab to class</h2><p>Set a question, run a demonstration, and see what your learners understood.</p></div>
    <?php fl_button('For teachers',fz_url('teachers'),'light');?>
</section>
<dialog id="guide" aria-labelledby="guide-title">
    <button class="close" aria-label="Close"><?=fl_icon('x')?></button>
    <h2 id="guide-title">How it works</h2>
    <?php foreach([['lightbulb','Make a prediction','Read the question and guess what will change.'],['sliders-horizontal','Run an experiment','Change one control at a time and compare the results.'],['trophy','Check your idea','Answer a quiz and see a hint if you get stuck. Sign in to track your progress.']] as [$icon,$title,$desc]):?>
        <div class="instruction"><span><?=fl_icon($icon,24)?></span><div><h3><?=$title?></h3><p><?=$desc?></p></div></div>
    <?php endforeach;?>
    <?php if($labs) fl_button('Try the first lab',get_permalink($labs[0]));?>
</dialog>
