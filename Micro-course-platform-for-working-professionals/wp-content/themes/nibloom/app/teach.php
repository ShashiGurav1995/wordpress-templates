<?php defined('ABSPATH') || exit;
$mine=nb_instructor_courses($uid);
$month=nb_now()->format('Y-m');
$earn=nb_earnings($uid,$month);
$learners=array_sum(array_map('nb_learner_count',$mine));
$queue=nb_grading_queue($uid);
$hours=nb_hours_for($uid,'instructor');
$status_label=['publish'=>['Live','ok'],'pending'=>['In review','warn'],'draft'=>['Draft','muted']];
?>
<div class="page-head"><div><h1 class="h-app">Your courses</h1><p class="muted">Build short courses, mark assignments and see how learners do.</p></div>
<a class="btn bloom" href="<?=esc_url(nb_app_url('course'))?>"><?=nbt_icon('plus',18)?>New course</a></div>
<div class="kpis">
    <div class="kpi"><small>Learners</small><b data-count="<?=$learners?>"><?=$learners?></b></div>
    <div class="kpi"><small>Earned in <?=esc_html(nb_now()->format('F'))?></small><b><?=esc_html(nb_money($earn['total']))?></b><a href="<?=esc_url(nb_app_url('earnings'))?>">Details</a></div>
    <div class="kpi<?=$queue?' hot':''?>"><small>Waiting to be marked</small><b><?=count($queue)?></b><a href="<?=esc_url(nb_app_url('grading'))?>">Mark</a></div>
    <div class="kpi"><small>Office hours booked</small><b><?=count($hours)?></b><a href="<?=esc_url(nb_app_url('hours',0,['tab'=>'teach']))?>">Times</a></div>
</div>
<?php if(!$mine):?>
<div class="empty big"><?=nbt_bloom(1,5,96,'#2F8F62',false)?><h2 class="h-sub">Your first course starts with one lesson</h2><p>Three short lessons, two outcomes and a free preview is all it takes to go to review.</p><a class="btn bloom" href="<?=esc_url(nb_app_url('course'))?>">Create a course</a></div>
<?php else:?>
<div class="teach-list">
    <?php foreach($mine as $c):[$sl,$st]=$status_label[$c->post_status]??['Draft','muted'];$note=nb_meta($c,'review_note');?>
    <article class="teach-row" data-reveal>
        <a class="tr-cover" href="<?=esc_url(nb_app_url('course',$c->ID))?>"><?=nbt_cover($c,'cover mini')?></a>
        <div class="tr-main">
            <p class="chips"><span class="chip <?=$st?>"><?=$sl?></span><span class="chip"><?=esc_html(NB_TOPICS[nb_topic($c)][0]??'')?></span><?php if(nb_meta($c,'featured')):?><span class="chip warm"><?=nbt_icon('star',13)?>Featured</span><?php endif?></p>
            <h2><a href="<?=esc_url(nb_app_url('course',$c->ID))?>"><?=esc_html(nb_name($c->ID))?></a></h2>
            <p class="muted small"><?=count(nb_lessons($c))?> lessons · <?=esc_html(nb_minutes_label(nb_course_minutes($c)))?> · <?=nb_is_free($c)?'Free':esc_html(nb_money(nb_price($c)))?></p>
            <?php if($note && $c->post_status==='draft'):?><p class="note warn small"><?=nbt_icon('message-square',15)?><span><b>Moderator note:</b> <?=esc_html($note)?></span></p><?php endif?>
        </div>
        <dl class="tr-stats">
            <div><dt>Learners</dt><dd><?=nb_learner_count($c)?></dd></div>
            <div><dt>Rating</dt><dd><?=nb_review_count($c)?esc_html(number_format(nb_rating($c),1)).nbt_star_svg(13):'–'?></dd></div>
            <div><dt>Finish rate</dt><dd><?=nb_learner_count($c)?nb_completion_rate($c).'%':'–'?></dd></div>
        </dl>
        <div class="tr-actions">
            <a class="btn ghost sm" href="<?=esc_url(nb_app_url('course',$c->ID))?>"><?=nbt_icon('pencil',15)?>Edit</a>
            <?php if($c->post_status==='publish'):?><a class="btn ghost sm" href="<?=esc_url(nb_app_url('students',0,['course'=>$c->ID]))?>"><?=nbt_icon('users',15)?>Students</a><?php endif?>
        </div>
    </article>
    <?php endforeach?>
</div>
<?php endif?>
<section class="panel tips">
    <h2 class="h-sub small"><?=nbt_icon('lightbulb',18)?>What makes a micro-course work</h2>
    <ul class="ticks"><li><?=nbt_icon('check',16)?>One job-sized outcome per lesson, five to ten minutes each.</li><li><?=nbt_icon('check',16)?>A worked example from a real workplace, then a quick check.</li><li><?=nbt_icon('check',16)?>An assignment learners can use at work the same week.</li></ul>
</section>
