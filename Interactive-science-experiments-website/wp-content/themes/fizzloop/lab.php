<?php
defined('ABSPATH') || exit;
$p=get_queried_object();
$d=fz_data($p->ID);
$group=$paths[$d['path']];
$idx=array_search($p->ID,wp_list_pluck($group,'ID'));
$next=$group[$idx+1]??null;
?>
<div class="wrap lab inner">
    <a class="more back" href="<?=fl_url('courses',['path'=>$d['path']])?>"><?=fl_icon('arrow-left',17)?> <?=esc_html($d['path'])?> · Lesson <?=$idx+1?> of <?=count($group)?></a>
    <div class="split"><h1><?=esc_html($p->post_title)?></h1><?php fl_save($p);?></div>
    <p><?=esc_html(wp_strip_all_tags($p->post_content))?></p>
    <div class="labgrid">
        <section class="stage panel" data-model="<?=esc_attr($d['model'])?>">
            <canvas width="1200" height="640" role="img" aria-label="<?=esc_attr(fz_models()[$d['model']])?> simulation. Adjust the controls to update the model and read the result below."></canvas>
            <div class="controls">
                <div id="knobs"></div>
                <div class="split">
                    <div class="row"><button type="button" id="run" class="btn"><?=fl_icon('play',17)?> Run experiment</button>
                    <button type="button" id="reset" class="link"><?=fl_icon('rotate-ccw',16)?> Reset</button></div>
                    <strong id="result" aria-live="polite"></strong>
                </div>
            </div>
        </section>
        <aside class="panel notes">
            <h3><?=fl_icon('lightbulb',24)?> Make a prediction</h3>
            <p><?=esc_html($d['prompt'])?></p>
            <h3><?=fl_icon('list-checks',24)?> Your results</h3>
            <div id="trials" aria-live="polite"><p>Run the experiment to record a result. Your last three trials will appear here.</p></div>
            <a href="#quiz" class="more">Go to quiz <?=fl_icon('arrow-right',18)?></a>
        </aside>
    </div>
    <div class="learn-grid block">
        <section class="panel theory">
            <h2>What’s happening?</h2><p><?=esc_html($d['concept'])?></p>
            <?php if(!$logged):?><p><a class="link" href="<?=fl_url('login',['lab'=>$p->ID])?>">Log in</a> before answering to save your progress.</p><?php endif;?>
        </section>
        <section id="quiz">
        <?php foreach(['quiz'=>'','challenge'=>'plus_'] as $op=>$k):
            if(!$d[$k.'question']) continue;
            if($op==='challenge' && !fz_plus()):?>
                <div class="panel"><h3><?=fl_icon('lock-keyhole')?> Plus challenge</h3><p>Ready for another question? <a class="link" href="<?=fl_url('pricing')?>">Explore Plus</a></p></div>
                <?php continue;
            endif;?>
            <form class="panel quiz" data-id="<?=$p->ID?>" data-op="<?=$op?>">
                <div class="split"><h3><?=$op==='quiz'?'Quick quiz':'Plus challenge'?></h3><b class="done"><?=fz_has($p->ID,$op)?'Passed':''?></b></div>
                <fieldset><legend><?=esc_html($d[$k.'question'])?></legend>
                    <?php foreach(['a','b','c'] as $v):?>
                    <label><input required type="radio" name="answer" value="<?=$v?>"> <?=esc_html($d[$k.$v])?></label>
                    <?php endforeach;?>
                </fieldset>
                <button class="btn">Check answer <?=fl_icon('check',17)?></button>
                <p class="feedback" role="status"></p>
            </form>
        <?php endforeach;?>
        </section>
    </div>
    <div class="split block"><?php fl_button('All experiments',fz_url('experiments'),'secondary','');fl_button($next?'Next lesson':'View courses',$next?get_permalink($next):fz_url('courses'));?></div>
</div>
