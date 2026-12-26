<?php defined('ABSPATH') || exit;?>
<section class="hero">
    <div class="scene" aria-hidden="true">
        <div class="speech">Hello, World!</div>
        <i class="spark spark1"></i><i class="spark spark2"></i><i class="spark spark3"></i>
    </div>
    <div class="wrap">
        <div class="hero-text">
            <div class="badge"><img src="<?=lm_asset('star.svg')?>" alt="" width="19" height="19"> Beginner friendly</div>
            <h1>Learn to code.<br><em>Level up daily.</em></h1>
            <p>Build real coding skills with bite-sized lessons,<br class="desktop"> hands-on challenges, and instant feedback.</p>
            <div class="actions">
                <a class="btn" href="<?=$member?lm_url('progress'):lm_url('signup')?>"><?=$member?'My learning':'Start learning free'?> <?=lm_icon('arrow-right',20)?></a>
                <a class="btn light" href="<?=esc_url(lm_start_url())?>"><?=lm_icon('square-terminal',21)?> Try a challenge</a>
            </div>
        </div>
    </div>
</section>
<section class="wrap section featured">
    <div class="heading"><h2>Explore courses</h2><a class="link" href="<?=lm_url('courses')?>">View all courses <?=lm_icon('arrow-right',18)?></a></div>
    <div class="cards"><?php foreach(array_slice($all,0,4) as $c)lm_card($c);?></div>
</section>
<section class="soft"><div class="wrap section steps">
    <h2>How it works</h2>
    <div class="grid3">
    <?php foreach([
        ['book-open','Learn one idea','Start with a short example. See what each part of the code does before you change it.'],
        ['square-terminal','Try it yourself','Fill in the missing code and check your answer. Get a hint if you get stuck.'],
        ['trophy','See your progress','Pass a quick quiz at the end of each course. Your dashboard keeps track of every lesson.']
    ] as [$icon,$title,$desc]):?><article><span class="tile"><?=lm_icon($icon,30)?></span><h3><?=$title?></h3><p><?=$desc?></p></article><?php endforeach;?>
    </div>
    <a class="btn" href="<?=lm_url('practice')?>">Explore challenges <?=lm_icon('arrow-right')?></a>
</div></section>
<section class="wrap section narrow faq"><h2>Common questions</h2>
<?php foreach([
    'Can I start with no experience?'=>'Yes. Try Python Basics to write your first line of code, or HTML & CSS to make a profile page. All you need is a browser.',
    'How much does Loopmunk cost?'=>'The four starter courses and progress tracking are free. Plus adds extra courses for a one-time $19 payment.',
    'How do I save my progress?'=>'Create a free account or log in. If you started as a guest, sign in within 24 hours on the same browser to keep your completed lessons.',
    'Can I use Loopmunk with my students?'=>'Yes. Ask your site administrator for an Instructor account to publish courses, create quizzes and follow learner progress.'
] as $q=>$a):?><details><summary><?=$q?><?=lm_icon('chevron-down')?></summary><p><?=$a?></p></details><?php endforeach;?>
</section>
