<?php defined('ABSPATH') || exit;
$queue=nb_grading_queue($uid);
$mine=array_map(fn($c)=>$c->ID,nb_instructor_courses($uid));
$recent=$mine?array_slice(array_values(array_filter(nb_find('submit',[],['numberposts'=>60]),fn($s)=>in_array((int)nb_meta($s,'course'),$mine,true) && nb_meta($s,'state')!=='submitted')),0,8):[];
?>
<div class="page-head"><div><h1 class="h-app">Marking</h1><p class="muted">Assignments waiting for you, oldest first. Learners see your feedback straight away.</p></div></div>
<?php nbt_error('grade')?>
<?php if(!$queue):?>
<div class="empty"><?=nbt_icon('clipboard-check',40)?><h2 class="h-sub">All marked</h2><p>New submissions show up here, and you get a notification.</p></div>
<?php endif?>
<?php foreach($queue as $s):$su=(int)nb_meta($s,'user');$c=nb_get_course((int)nb_meta($s,'course'));$l=nb_get_lesson((int)nb_meta($s,'lesson'));if(!$c || !$l)continue;
$hist=get_post_meta($s->ID,'_nb_history');?>
<article class="panel mark-card" data-reveal>
    <header class="mc-head"><?=nbt_avatar(nb_user_name($su),40)?><div><h2 class="h-sub small"><?=esc_html(nb_user_name($su))?></h2><p class="muted small"><?=esc_html(nb_name($l->ID))?> · <?=esc_html(nb_name($c->ID))?> · <?=esc_html(nb_ago((string)nb_meta($s,'at')?:$s->post_date))?><?php if($hist):?> · <span class="chip warn">Resubmitted</span><?php endif?></p></div></header>
    <details class="brief"><summary>The task</summary><div class="prose small"><?=nb_format((string)get_post_field('post_content',$l->ID,'raw'))?></div></details>
    <blockquote class="work"><?=nl2br(esc_html((string)nb_meta($s,'text')))?></blockquote>
    <?php if($link=nb_meta($s,'link')):?><p><a href="<?=esc_url($link)?>" rel="noopener nofollow" target="_blank"><?=nbt_icon('link',15)?><?=esc_html(wp_parse_url($link,PHP_URL_HOST))?></a></p><?php endif?>
    <?php if($prev=nb_meta($s,'feedback')):?><p class="note small"><?=nbt_icon('history',15)?><span><b>Your last feedback:</b> <?=esc_html($prev)?></span></p><?php endif?>
    <form method="post" class="form">
        <?php nbt_nonce('grade')?><input type="hidden" name="submission" value="<?=$s->ID?>">
        <label class="field"><span>Feedback</span><textarea name="feedback" rows="4" required minlength="15" placeholder="What works, and the one thing to change."></textarea></label>
        <div class="verdict">
            <label class="v-pass"><input type="radio" name="verdict" value="passed" required><span><?=nbt_icon('circle-check',18)?>Pass</span></label>
            <label class="v-rev"><input type="radio" name="verdict" value="revise"><span><?=nbt_icon('undo-2',18)?>Needs another try</span></label>
            <button class="btn ink" type="submit">Send</button>
        </div>
    </form>
</article>
<?php endforeach?>
<?php if($recent):?>
<section class="panel">
    <h2 class="h-sub small">Recently marked</h2>
    <ul class="plain-list">
        <?php foreach($recent as $s):?><li><span class="chip <?=nb_meta($s,'state')==='passed'?'ok':'warn'?>"><?=nb_meta($s,'state')==='passed'?'Passed':'Revise'?></span> <?=esc_html(nb_user_name((int)nb_meta($s,'user')))?> · <?=esc_html(nb_name((int)nb_meta($s,'lesson')))?> <small class="muted"><?=esc_html(nb_ago((string)nb_meta($s,'graded_at')?:$s->post_modified))?></small></li><?php endforeach?>
    </ul>
</section>
<?php endif?>
