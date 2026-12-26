<?php defined('ABSPATH') || exit;
$scores=array_filter(array_map(fn($p)=>rl_data($p->ID)['score'],$courses));
?>
<section class="hero">
    <div class="wrap">
        <div class="intro">
            <h1>Live music lessons,<br><em>your way.<svg viewBox="0 0 76 70" aria-hidden="true"><path d="M9 37 Q12 25 22 6M25 45 Q38 32 59 25M31 59 Q45 55 68 58"/></svg></em></h1>
            <p>Book live, one-on-one online lessons with expert music teachers. Learn at your pace, on your schedule.</p>
            <form class="finder" action="<?=rf_link('teachers')?>" method="get">
                <?=rf_icon('search',23)?>
                <input type="search" name="find" aria-label="Instrument or teacher" placeholder="What do you want to learn?" autocomplete="off" aria-controls="suggestions" aria-expanded="false">
                <button class="btn">Find a teacher <?=rf_icon('arrow-right',19)?></button>
                <div id="suggestions" hidden>
                    <?php foreach(rl_instruments() as $name):?>
                        <a href="<?=rf_link('teachers',['instrument'=>$name])?>"><?=rf_icon('music-2',17)?> <?=esc_html($name)?></a>
                    <?php endforeach;?>
                </div>
            </form>
            <?php if($scores):?>
            <a class="proof" href="<?=rf_link('reviews')?>">
                <span class="faces"><?php foreach(array_slice($courses,1,4) as $c) echo rf_photo($c->ID);?></span>
                <?php rf_stars(5);?><span><b><?=esc_html(number_format(array_sum($scores)/count($scores),1))?>/5</b> from students</span>
            </a>
            <?php endif;?>
        </div>
        <button class="sample" type="button" aria-pressed="false" aria-label="Play acoustic guitar sample">
            <span class="round"><?=rf_icon('play',18)?><?=rf_icon('pause',18)?></span>
            <span><b>Acoustic guitar</b><small>Lesson preview</small></span>
            <span class="bars" aria-hidden="true"><?php foreach([7,14,20,10,24,32,17,9,19,26,14,8,12,22,28,18,10,6] as $i=>$h) echo '<i style="--h:'.$h.'px;--delay:-'.($i*137).'ms"></i>';?></span>
        </button>
    </div>
</section>
<section class="wrap explore">
    <div class="split heading">
        <h2>Explore by instrument</h2>
        <a class="more" href="<?=rf_link('courses')?>">View all courses <?=rf_icon('arrow-right',18)?></a>
    </div>
    <div class="tiles">
        <?php foreach(rl_instruments() as $i=>$name):?>
            <a class="tile" href="<?=rf_link('teachers',['instrument'=>$name])?>" style="--x:<?=($i%3)*50?>%;--y:<?=$i>=3?100:0?>%">
                <span><?=esc_html($name)?></span>
            </a>
        <?php endforeach;?>
    </div>
</section>
<section class="wrap section reveal">
    <div class="split heading"><h2>Meet your teachers</h2><a class="more" href="<?=rf_link('teachers')?>">All teachers <?=rf_icon('arrow-right',18)?></a></div>
    <div class="grid"><?php foreach(array_slice($courses,0,4) as $c) rf_card($c);?></div>
</section>
<section class="soft section reveal" id="how">
    <div class="wrap">
        <h2>How it works</h2>
        <div class="three">
            <?php foreach([
                ['search','Find your teacher','Explore instruments, compare prices and pick a teacher who plays the music you love.'],
                ['calendar-days','Choose a time','Reserve a 45-minute online lesson from your teacher’s available slots.'],
                ['headphones','Play and practice','Meet live, then revisit exercises and quizzes in your studio. Track your progress as you go.']
            ] as [$icon,$title,$text]):?>
                <article><span class="round"><?=rf_icon($icon,24)?></span><h3><?=$title?></h3><p><?=$text?></p></article>
            <?php endforeach;?>
        </div>
        <?php rf_button('Book a lesson',rl_url('book'));?>
    </div>
</section>
<section class="wrap section reveal">
    <div class="split heading"><h2>Student reviews</h2><a class="more" href="<?=rf_link('reviews')?>">All reviews <?=rf_icon('arrow-right',18)?></a></div>
    <div class="three"><?php foreach(array_slice($courses,0,3) as $c) rf_review($c);?></div>
</section>
