<?php defined('ABSPATH') || exit;
$mine=nb_instructor_courses($uid,['publish']);
$cid=(int)nb_query('course');
$c=null;
foreach($mine as $x)if($x->ID===$cid)$c=$x;
$c??=$mine[0]??null;
$tab=nb_query('tab')==='reviews'?'reviews':'learners';
$here=$c?nb_app_url('students',0,['course'=>$c->ID,'tab'=>$tab]):nb_app_url('students');
?>
<div class="page-head"><div><h1 class="h-app">Students</h1><p class="muted">Who is taking your live courses, how far they are, and what they say.</p></div>
<?php if(count($mine)>1):?>
<form class="inline-pick" method="get" action="<?=esc_url(nb_app_url('students'))?>"><label class="sr" for="pick-course">Course</label>
    <select id="pick-course" name="course" data-autosubmit><?php foreach($mine as $x):?><option value="<?=$x->ID?>" <?=selected($c?->ID,$x->ID,false)?>><?=esc_html(nb_name($x->ID))?></option><?php endforeach?></select>
    <input type="hidden" name="tab" value="<?=$tab?>"><noscript><button class="btn ghost sm">Show</button></noscript>
</form>
<?php endif?></div>
<?php if(!$c):?>
<div class="empty big"><?=nbt_icon('users',40)?><h2 class="h-sub">No live courses yet</h2><p>Students show up here once a course is published.</p><a class="btn ink" href="<?=esc_url(nb_app_url('teach'))?>">Your courses</a></div>
<?php else:
$enr=nb_find('enroll',['course'=>$c->ID]);
usort($enr,fn($a,$b)=>strcmp((string)(nb_meta($b,'touched')?:$b->post_date),(string)(nb_meta($a,'touched')?:$a->post_date)));
$reviews=nb_course_reviews($c,false);
$n=count($enr);
$fin=count(array_filter($enr,fn($e)=>nb_meta($e,'finished')));
$avg=$n?(int)round(array_sum(array_map(fn($e)=>nb_progress($e,$c),$enr))/$n):0;
$ls=nb_lessons($c);
?>
<div class="kpis">
    <div class="kpi"><small>Learners</small><b><?=$n?></b></div>
    <div class="kpi"><small>Finished</small><b><?=$fin?></b></div>
    <div class="kpi"><small>Average progress</small><b><?=$avg?>%</b></div>
    <div class="kpi"><small>Rating</small><b><?=nb_review_count($c)?esc_html(number_format(nb_rating($c),1)):'–'?></b><span class="muted small"><?=nb_review_count($c)?> reviews</span></div>
</div>
<nav class="tabs" aria-label="Students"><a href="<?=esc_url(nb_app_url('students',0,['course'=>$c->ID]))?>" <?=$tab==='learners'?'aria-current="page"':''?>>Learners</a><a href="<?=esc_url(nb_app_url('students',0,['course'=>$c->ID,'tab'=>'reviews']))?>" <?=$tab==='reviews'?'aria-current="page"':''?>>Reviews<em class="count"><?=count($reviews)?></em></a></nav>
<?php if($tab==='learners'):?>
    <?php if($ls):?>
    <section class="panel">
        <h2 class="h-sub small">Where learners stop</h2>
        <div class="funnel">
            <?php foreach($ls as $i=>$l):$k=count(array_filter($enr,fn($e)=>in_array($l->ID,nb_done($e),true)));$p=$n?round($k/$n*100):0;?>
            <div class="fn-row"><span class="fn-n"><?=$i+1?></span><span class="fn-t"><?=esc_html(nb_name($l->ID))?></span><span class="fn-bar"><i style="--p:<?=$p?>%"></i></span><span class="fn-v"><?=$p?>%</span></div>
            <?php endforeach?>
        </div>
    </section>
    <?php endif?>
    <section class="panel">
    <?php if(!$enr):?><p class="muted">No learners yet.</p><?php else:?>
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Learner</th><th>Access</th><th>Progress</th><th>Last active</th></tr></thead>
        <tbody><?php foreach($enr as $e):$lu=(int)nb_meta($e,'user');$p=nb_progress($e,$c);?>
        <tr><td><span class="who"><?=nbt_avatar(nb_user_name($lu),30)?><span><b><?=esc_html(nb_user_name($lu))?></b><small><?=esc_html(nb_headline($lu))?></small></span></span></td>
            <td><span class="chip"><?=esc_html(['purchase'=>'Bought','free'=>'Free','plus'=>'Plus','team'=>'Team','refunded'=>'Refunded'][nb_meta($e,'source')]??'Plus or team')?></span></td>
            <td><span class="mini-bar"><i style="--p:<?=$p?>%"></i></span> <?=nb_meta($e,'finished')?'<b class="ok">Finished</b>':$p.'%'?></td>
            <td><?=esc_html(nb_ago((string)(nb_meta($e,'touched')?:$e->post_date)))?></td></tr>
        <?php endforeach?></tbody>
    </table></div>
    <?php endif?>
    </section>
<?php else:?>
    <?php nbt_error('review_reply')?>
    <?php if(!$reviews):?><p class="muted">No reviews yet. Learners can review after <?=NB_REVIEW_AFTER?> lessons.</p><?php endif?>
    <div class="rev-list">
    <?php foreach($reviews as $r):$ru=(int)nb_meta($r,'user');?>
        <article class="rev<?=nb_meta($r,'hidden')?' hidden-rev':''?>">
            <header><?=nbt_avatar(nb_user_name($ru),36)?><div><b><?=esc_html(nb_user_name($ru))?></b><small><?=esc_html(nb_meta($r,'role'))?> · <?=esc_html(nb_ago($r->post_date))?></small></div><?=nbt_stars((int)nb_meta($r,'rating'))?></header>
            <?php if(nb_meta($r,'hidden')):?><p class="note warn small"><?=nbt_icon('eye-off',15)?><span>Hidden by a moderator: <?=esc_html(nb_meta($r,'hidden'))?></span></p><?php endif?>
            <p><?=esc_html(nb_meta($r,'text'))?></p>
            <?php if(!nb_meta($r,'hidden')):?>
            <details class="reply-box" <?=nb_meta($r,'reply')?'open':''?>><summary><?=nb_meta($r,'reply')?'Your reply':'Reply'?></summary>
                <form method="post" class="form"><?php nbt_nonce('review_reply')?><input type="hidden" name="review" value="<?=$r->ID?>"><input type="hidden" name="back" value="<?=esc_attr($here)?>">
                    <label class="field"><span class="sr">Reply</span><textarea name="reply" rows="3" maxlength="800" placeholder="Thank them, or answer their question. Leave empty to remove your reply."><?=esc_textarea((string)nb_meta($r,'reply'))?></textarea></label>
                    <button class="btn ink sm" type="submit">Save reply</button>
                </form>
            </details>
            <?php endif?>
        </article>
    <?php endforeach?>
    </div>
<?php endif;endif?>
