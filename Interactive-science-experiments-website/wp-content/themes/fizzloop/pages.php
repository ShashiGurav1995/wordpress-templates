<?php
defined('ABSPATH') || exit;
$plans=[
    ['All six interactive simulations','Included','Included'],
    ['Core quizzes with hints','Included','Included'],
    ['Saved experiments and progress','Included','Included'],
    ['Advanced challenges','—','One per lab'],
    ['Cost in USD','$0','$12 once']
];
?>
<div class="wrap pad inner">
<?php if(is_page('experiments')):
    $text=fz_input('find');
    $topic=fz_input('topic');
    $level=fz_input('level');
    $filtered=array_filter($labs,function($p)use($text,$topic,$level){
        $d=fz_data($p->ID);
        return (!$topic || $d['subject']===$topic) && (!$level || $d['level']===$level) &&
            stripos(implode(' ',[$p->post_title,$p->post_content,$d['subject'],$d['path'],$d['concept']]),$text)!==false;
    });?>
    <h1>Explore experiments</h1>
    <p>Pick a question, adjust the controls, and see what changes.</p>
    <form class="filters" method="get">
        <input name="find" type="search" aria-label="Search experiments" placeholder="Search experiments" value="<?=esc_attr($text)?>">
        <select name="topic" aria-label="Subject"><option value="">All subjects</option>
            <?php foreach($subjects as $name=>$v):?><option <?=selected($topic,$name,false)?>><?=esc_html($name)?></option><?php endforeach;?>
        </select>
        <select name="level" aria-label="Difficulty"><option value="">All levels</option>
            <?php foreach(['Beginner','Intermediate','Advanced'] as $name):?><option <?=selected($level,$name,false)?>><?=$name?></option><?php endforeach;?>
        </select>
        <button class="btn">Search <?=fl_icon('search',17)?></button>
        <a class="link" href="<?=fl_url('experiments')?>">Reset</a>
    </form>
    <div class="grid"><?php foreach($filtered as $p) fl_card($p);?></div>
    <?php if(!$filtered):?><div class="panel"><h3>No matching experiments</h3><a class="link" href="<?=fl_url('experiments')?>">Browse all subjects</a></div><?php endif;?>
<?php elseif(is_page('courses')):
    $which=fz_input('path');?>
    <h1>Science courses</h1>
    <p>Follow each course in order or jump straight to the experiment that interests you.</p>
    <?php if($which):?><a class="link" href="<?=fl_url('courses')?>">Show all courses</a><?php endif;?>
    <?php foreach($paths as $path=>$group):
        if($which && isset($paths[$which]) && $which!==$path) continue;
        $n=fl_count($group);?>
        <section class="block">
            <div class="split heading"><h2><?=esc_html($path)?></h2><b><?=$n?> / <?=count($group)?> passed</b></div>
            <?php foreach($group as $i=>$p): $d=fz_data($p->ID);?>
                <a class="lessonrow" href="<?=esc_url(get_permalink($p))?>">
                    <img src="<?=fl_cover($p)?>" alt=""><div>
                        <small>Lesson <?=$i+1?> · <?=(int)$d['minutes']?> min</small>
                        <h3><?=esc_html($p->post_title)?></h3>
                        <p><?=esc_html(wp_strip_all_tags($p->post_content))?></p>
                    </div>
                    <?=fl_icon(fz_has($p->ID,'quiz')?'circle-check':'arrow-right',24)?>
                </a>
            <?php endforeach;?>
        </section>
    <?php endforeach;?>
<?php elseif(is_page('teachers')):?>
    <h1>Teach with Fizzloop</h1>
    <p>Open an experiment on a shared screen, invite predictions, then compare results as a class.</p>
    <div class="trio">
    <?php foreach([['lightbulb','Ask first','Try the circuit lab. Will doubling resistance make the lamp brighter or dimmer? Have learners explain their guess.'],['sliders-horizontal','Change one thing','Leave voltage at 6 V and compare 3 Ω with 6 Ω. Ask learners to record both current readings.'],['list-checks','Look for patterns','Have learners answer the quiz. Instructor accounts can review the number of attempts and passes by lab.']] as [$icon,$title,$desc]):?>
        <article class="path"><?=fl_icon($icon,34)?><h3><?=$title?></h3><p><?=$desc?></p></article>
    <?php endforeach;?>
    </div>
    <div class="panel block">
        <h2>Instructor tools</h2>
        <p>Site administrators can assign a Science instructor account to a course’s experiments. Instructors can edit prompts, explanations and quiz questions for their labs, then review class progress in WordPress.</p>
        <div class="row"><?php
        if(current_user_can('edit_fz_labs')){
            fl_button('Edit experiments',admin_url('edit.php?post_type=fz_lab'));
            fl_button('Class progress',admin_url('edit.php?post_type=fz_lab&page=fz-progress'),'secondary');
        }else{
            fl_button('Explore experiments',fz_url('experiments'));
            if(!$logged) fl_button('Instructor login',wp_login_url(admin_url('edit.php?post_type=fz_lab')),'secondary','user');
        }?></div>
    </div>
<?php elseif(is_page('compare')):?>
    <h1>Free or Plus?</h1><p>Compare lesson access, progress tracking and challenge questions.</p>
    <table class="compare"><thead><tr><th>Features</th><th>Free</th><th>Plus</th></tr></thead>
        <tbody><?php foreach($plans as $plan):?><tr><?php foreach($plan as $cell):?><td><?=$cell?></td><?php endforeach;?></tr><?php endforeach;?></tbody>
    </table>
    <?php fl_button('See pricing',fz_url('pricing'));?>
<?php else:?>
    <h1>Simple pricing</h1>
    <p>Start with every experiment for free. Add extra challenges with a one-time payment.</p>
    <?php if(fz_input('error')==='stripe'):?><p role="alert">Checkout is unavailable right now. Please try again later.</p><?php endif;?>
    <div class="plans">
        <article class="panel"><h3>Free</h3><h2>$0</h2><p>Try all the experiments, answer quizzes and track progress with a free account.</p>
            <?php fl_button($logged?'Go to my lab':'Get started',fz_url($logged?'dashboard':'join'));?></article>
        <article class="panel"><h3>Fizzloop Plus</h3><h2>$12 <small>USD once</small></h2><p>Get everything in Free and one additional challenge per lab with a second round of hints.</p>
        <?php if(fz_plus()): fl_button('Open my labs',fz_url('dashboard'));
        elseif(!fz_stripe()):?><b>Online checkout is currently unavailable.</b><p>Site administrators can grant class access.</p>
        <?php elseif(!$logged): fl_button('Log in to upgrade',fz_url('login',['from'=>'pricing']));
        else:?>
            <form method="post"><?php fl_hidden('upgrade');?><button class="btn">Pay $12 with Stripe <?=fl_icon('arrow-up-right')?></button></form>
        <?php endif;?></article>
    </div>
    <a class="more" href="<?=fl_url('compare')?>">Compare plans <?=fl_icon('arrow-right')?></a>
<?php endif;?>
</div>
