<?php defined('ABSPATH') || exit;
$tabs=['queue'=>'Review queue','live'=>'Live courses','reviews'=>'Learner reviews'];
$tab=nb_query('tab');
if(!isset($tabs[$tab]))$tab='queue';
$pending=get_posts(['post_type'=>'nb_course','post_status'=>'pending','numberposts'=>-1,'orderby'=>'modified','order'=>'ASC']);
?>
<div class="page-head"><div><h1 class="h-app">Moderation</h1><p class="muted">Every course is checked before it goes live, and reviews stay honest and on-topic.</p></div></div>
<nav class="tabs" aria-label="Moderation"><?php foreach($tabs as $k=>$label):?><a href="<?=esc_url(nb_app_url('moderate',0,$k==='queue'?[]:['tab'=>$k]))?>" <?=$tab===$k?'aria-current="page"':''?>><?=$label?><?php if($k==='queue' && $pending):?><em class="count hot"><?=count($pending)?></em><?php endif?></a><?php endforeach?></nav>
<?php nbt_error('course_approve');nbt_error('course_return');nbt_error('course_feature');nbt_error('review_hide')?>

<?php if($tab==='queue'):?>
    <?php if(!$pending):?><div class="empty"><?=nbt_icon('shield-check',40)?><h2 class="h-sub">Queue is clear</h2><p>Courses sent for review show up here.</p></div><?php endif?>
    <?php foreach($pending as $c):$gaps=nb_course_gaps($c);$ls=nb_lessons($c);?>
    <article class="panel mod-card" data-reveal>
        <div class="mod-top">
            <?=nbt_cover($c,'cover mini')?>
            <div><h2 class="h-sub small"><?=esc_html(nb_name($c->ID))?></h2>
                <p class="muted small"><?=esc_html(nb_user_name($c->post_author))?> · <?=esc_html(NB_TOPICS[nb_topic($c)][0])?> · <?=count($ls)?> lessons · <?=esc_html(nb_minutes_label(nb_course_minutes($c)))?> · <?=nb_is_free($c)?'Free':esc_html(nb_money(nb_price($c)))?> · sent <?=esc_html(nb_ago($c->post_modified))?></p>
                <p><?=esc_html(nb_meta($c,'subtitle'))?></p></div>
        </div>
        <div class="mod-check">
            <ul class="checks">
                <li class="<?=count($ls)>=3?'ok':'no'?>"><?=nbt_icon(count($ls)>=3?'circle-check':'circle-x',16)?><?=count($ls)?> lessons</li>
                <li class="<?=count(nb_outcomes($c))>=2?'ok':'no'?>"><?=nbt_icon(count(nb_outcomes($c))>=2?'circle-check':'circle-x',16)?><?=count(nb_outcomes($c))?> outcomes</li>
                <li class="<?=array_filter($ls,fn($l)=>nb_meta($l,'preview'))?'ok':'no'?>"><?=nbt_icon(array_filter($ls,fn($l)=>nb_meta($l,'preview'))?'circle-check':'circle-x',16)?>Free preview</li>
                <li class="ok"><?=nbt_icon('list-checks',16)?><?=esc_html(nbt_type_count('quiz',count(array_filter($ls,fn($l)=>nb_lesson_type($l)==='quiz'))).', '.nbt_type_count('assignment',count(array_filter($ls,fn($l)=>nb_lesson_type($l)==='assignment'))))?></li>
            </ul>
            <?php if($o=nb_outcomes($c)):?><p class="small"><b>Learners will:</b> <?=esc_html(implode(' · ',$o))?></p><?php endif?>
        </div>
        <div class="mod-actions">
            <a class="btn ghost sm" href="<?=esc_url(nb_app_url('preview',$c->ID))?>"><?=nbt_icon('eye',15)?>Preview</a>
            <a class="btn ghost sm" href="<?=esc_url(nb_learn_url($c))?>"><?=nbt_icon('book-open',15)?>Open lessons</a>
            <form method="post"><?php nbt_nonce('course_approve')?><input type="hidden" name="course" value="<?=$c->ID?>"><button class="btn bloom sm" type="submit" <?=$gaps?'disabled':''?>><?=nbt_icon('circle-check',15)?>Approve and publish</button></form>
        </div>
        <details class="cancel"><summary>Send back with a note</summary>
            <form method="post" class="form"><?php nbt_nonce('course_return')?><input type="hidden" name="course" value="<?=$c->ID?>">
                <label class="field"><span>What should <?=esc_html(nb_first_name($c->post_author))?> change?</span><textarea name="review_note" rows="3" required minlength="15"></textarea></label>
                <button class="btn ink sm" type="submit">Send back</button></form>
        </details>
    </article>
    <?php endforeach?>

<?php elseif($tab==='live'):$live=nb_public_courses();?>
<section class="panel">
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Course</th><th>Instructor</th><th class="num">Learners</th><th class="num">Rating</th><th>Featured</th></tr></thead>
        <tbody><?php foreach($live as $c):?>
        <tr><td><a href="<?=esc_url(nb_course_url($c))?>"><?=esc_html(nb_name($c->ID))?></a><?php if(nb_is_sample($c)):?> <span class="chip muted">Sample</span><?php endif?></td><td><?=esc_html(nb_user_name($c->post_author))?></td><td class="num"><?=nb_learner_count($c)?></td><td class="num"><?=nb_review_count($c)?esc_html(number_format(nb_rating($c),1)):'–'?></td>
            <td><form method="post"><?php nbt_nonce('course_feature')?><input type="hidden" name="course" value="<?=$c->ID?>"><button class="toggle<?=nb_meta($c,'featured')?' on':''?>" type="submit" aria-pressed="<?=nb_meta($c,'featured')?'true':'false'?>"><span class="sr"><?=nb_meta($c,'featured')?'Unfeature':'Feature'?> <?=esc_html(nb_name($c->ID))?></span></button></form></td></tr>
        <?php endforeach?></tbody>
    </table></div>
    <p class="small muted">Featured courses lead the homepage and catalogue.</p>
</section>

<?php else:
    $revs=nb_find('review',[],['numberposts'=>40]);?>
<div class="rev-list">
    <?php foreach($revs as $r):$ru=(int)nb_meta($r,'user');$hid=nb_meta($r,'hidden');?>
    <article class="rev<?=$hid?' hidden-rev':''?>">
        <header><?=nbt_avatar(nb_user_name($ru),36)?><div><b><?=esc_html(nb_user_name($ru))?></b><small><?=esc_html(nb_name((int)nb_meta($r,'course')))?> · <?=esc_html(nb_ago($r->post_date))?></small></div><?=nbt_stars((int)nb_meta($r,'rating'))?></header>
        <p><?=esc_html(nb_meta($r,'text'))?></p>
        <?php if($hid):?>
            <p class="note warn small"><?=nbt_icon('eye-off',15)?><span>Hidden: <?=esc_html($hid)?></span></p>
            <form method="post"><?php nbt_nonce('review_hide')?><input type="hidden" name="review" value="<?=$r->ID?>"><button class="link-btn" type="submit">Show again</button></form>
        <?php else:?>
            <details class="cancel"><summary>Hide this review</summary>
                <form method="post" class="form inline"><?php nbt_nonce('review_hide')?><input type="hidden" name="review" value="<?=$r->ID?>">
                    <label class="field"><span>Reason</span><input name="hide_reason" required minlength="4" list="hide-reasons" placeholder="Off-topic"></label>
                    <button class="btn danger sm" type="submit">Hide</button></form>
            </details>
        <?php endif?>
    </article>
    <?php endforeach?>
    <datalist id="hide-reasons"><option value="Off-topic"><option value="Spam or advertising"><option value="Personal details"><option value="Abusive language"></datalist>
</div>
<?php endif?>
