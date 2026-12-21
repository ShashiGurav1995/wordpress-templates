<?php defined('ABSPATH') || exit;
/* Course editor: details, lessons, status. $course is null for a new course. */
$c=$course;
$v=fn($k,$d='')=>nb_old($k,$c?(string)nb_meta($c,$k):$d);
$lessons=$c?nb_lessons($c):[];
$gaps=$c?nb_course_gaps($c):[];
$status=$c?$c->post_status:'draft';
$is_owner=$c && (int)$c->post_author===$uid;
$learners=$c?nb_learner_count($c):0;
$steps=['draft'=>'Draft','pending'=>'In review','publish'=>'Live'];
?>
<div class="page-head">
    <div>
        <p class="crumbs"><a href="<?=esc_url(nb_app_url($mod && !$is_owner?'moderate':'teach'))?>"><?=nbt_icon('arrow-left',15)?><?=$mod && !$is_owner?'Moderation':'Your courses'?></a></p>
        <h1 class="h-app"><?=$c?esc_html(nb_name($c->ID)):'New course'?></h1>
        <?php if($c):?><p class="muted"><?=esc_html(nb_user_name($c->post_author))?> · <?=count($lessons)?> lessons · <?=esc_html(nb_minutes_label(nb_course_minutes($c)))?></p><?php endif?>
    </div>
    <?php if($c):?><div class="actions">
        <a class="btn ghost" href="<?=esc_url(nb_app_url('preview',$c->ID))?>"><?=nbt_icon('eye',17)?>Preview page</a>
        <?php if($status==='publish'):?><a class="btn ghost" href="<?=esc_url(nb_course_url($c))?>"><?=nbt_icon('external-link',17)?>Live page</a><?php endif?>
    </div><?php endif?>
</div>

<?php if($c):?>
<section class="panel status-panel">
    <ol class="status-steps" aria-label="Course status">
        <?php $reached=true;foreach($steps as $k=>$label):$on=$k===$status;?>
        <li class="<?=$on?'on':($reached?'past':'')?>"><span><?=$reached && !$on?nbt_icon('check',14):''?></span><?=$label?></li>
        <?php if($on)$reached=false;endforeach?>
    </ol>
    <?php nbt_error('course_submit');nbt_error('course_withdraw')?>
    <?php if($status==='draft'):?>
        <?php if($note=nb_meta($c,'review_note')):?><p class="note warn"><?=nbt_icon('message-square',17)?><span><b>From the moderator:</b> <?=esc_html($note)?></span></p><?php endif?>
        <?php if($gaps):?>
        <div class="gaps"><p><b>Before you send it for review:</b></p><ul><?php foreach($gaps as $g):?><li><?=nbt_icon('circle',14)?><?=esc_html($g)?></li><?php endforeach?></ul></div>
        <?php else:?>
        <p class="note ok"><?=nbt_icon('circle-check',17)?><span>Everything a review needs is here.</span></p>
        <?php endif?>
        <form method="post"><?php nbt_nonce('course_submit')?><input type="hidden" name="course" value="<?=$c->ID?>"><button class="btn bloom" type="submit" <?=$gaps?'disabled':''?>><?=nbt_icon('send',17)?>Send for review</button></form>
    <?php elseif($status==='pending'):?>
        <p class="muted">A moderator checks the outcomes, a preview lesson and the quizzes. Most reviews take a day or two. You can keep editing meanwhile.</p>
        <form method="post"><?php nbt_nonce('course_withdraw')?><input type="hidden" name="course" value="<?=$c->ID?>"><button class="btn ghost sm" type="submit">Withdraw to draft</button></form>
    <?php else:?>
        <p class="muted">Live in the catalogue. <?=$learners?> learner<?=$learners===1?'':'s'?>, <?=nb_completion_rate($c)?>% finished. Edits show straight away.</p>
        <?php if(!$learners):?><form method="post"><?php nbt_nonce('course_withdraw')?><input type="hidden" name="course" value="<?=$c->ID?>"><button class="btn ghost sm" type="submit">Unpublish</button></form><?php endif?>
    <?php endif?>
</section>
<?php endif?>

<div class="cols wide-first">
<section class="panel" id="details">
    <h2 class="h-sub small"><?=nbt_icon('settings-2',18)?>Course details</h2>
    <form method="post" class="form">
        <?php nbt_nonce('course_save');nbt_error('course_save')?>
        <?php if($c):?><input type="hidden" name="course" value="<?=$c->ID?>"><?php endif?>
        <label class="field"><span>Title</span><input name="course_title" required minlength="6" maxlength="80" value="<?=esc_attr(nb_old('course_title',$c?nb_name($c->ID):''))?>" placeholder="Pivot tables in 40 minutes"></label>
        <label class="field"><span>Subtitle</span><input name="subtitle" maxlength="140" value="<?=esc_attr($v('subtitle'))?>" placeholder="One sentence on what changes for the learner"></label>
        <div class="grid-3">
            <label class="field"><span>Topic</span><select name="topic" required><option value="">Choose…</option><?php foreach(NB_TOPICS as $k=>$t):?><option value="<?=$k?>" <?=selected($v('topic'),$k,false)?>><?=esc_html($t[0])?></option><?php endforeach?></select></label>
            <label class="field"><span>Level</span><select name="level"><?php foreach(NB_LEVELS as $k=>$l):?><option value="<?=$k?>" <?=selected($v('level','beginner'),$k,false)?>><?=$l?></option><?php endforeach?></select></label>
            <label class="field"><span>Price</span><select name="price"><?php foreach(NB_PRICES as $p):?><option value="<?=$p?>" <?=selected((float)$v('price','0'),(float)$p,false)?>><?=$p?'$'.$p:'Free'?></option><?php endforeach?></select></label>
        </div>
        <label class="field"><span>Learners will be able to <em>one per line, up to 6</em></span><textarea name="outcomes" rows="4" placeholder="Build a pivot table from a messy export&#10;Group dates by month and quarter"><?=esc_textarea(nb_old_text('outcomes',$c?implode("\n",nb_outcomes($c)):''))?></textarea></label>
        <label class="field"><span>Who it's for</span><input name="audience" maxlength="160" value="<?=esc_attr($v('audience'))?>" placeholder="Anyone who gets spreadsheets from other teams"></label>
        <label class="field"><span>About the course</span><textarea name="about" rows="6" placeholder="Use ## for a heading, - for bullet points and **bold**."><?=esc_textarea(nb_old_text('about',$c?(string)nb_meta($c,'about'):''))?></textarea></label>
        <fieldset><legend>Cover pattern</legend><div class="pattern-pick">
            <?php foreach(NB_PATTERNS as $k=>$label):?><label><input type="radio" name="pattern" value="<?=$k?>" <?=checked($v('pattern','petals'),$k,false)?>><span class="pp pp-<?=$k?>"></span><small><?=$label?></small></label><?php endforeach?>
        </div><small class="muted">The colour comes from the topic.</small></fieldset>
        <button class="btn ink" type="submit"><?=$c?'Save details':'Create course'?></button>
    </form>
</section>

<?php if($c):?>
<section class="panel" id="lessons">
    <div class="panel-head"><h2 class="h-sub small"><?=nbt_icon('list-ordered',18)?>Lessons</h2><a class="btn bloom sm" href="<?=esc_url(nb_app_url('lesson',0,['course'=>$c->ID]))?>"><?=nbt_icon('plus',16)?>Add lesson</a></div>
    <?php nbt_error('lesson_move');nbt_error('lesson_delete')?>
    <?php if(!$lessons):?><p class="muted">No lessons yet. Most micro-courses have 4 to 8, each under 10 minutes.</p><?php endif?>
    <ol class="lesson-list">
        <?php $sec=null;foreach($lessons as $i=>$l):$s=(string)nb_meta($l,'section');?>
        <?php if($s!=='' && $s!==$sec):$sec=$s;?><li class="ll-section"><?=esc_html($s)?></li><?php endif?>
        <li class="ll" id="lesson-<?=$l->ID?>">
            <span class="ll-n"><?=$i+1?></span>
            <?=nbt_type_chip($l)?>
            <a class="ll-title" href="<?=esc_url(nb_app_url('lesson',$l->ID))?>"><?=esc_html(nb_name($l->ID))?></a>
            <span class="ll-meta"><?=(int)nb_meta($l,'minutes')?> min<?php if(nb_meta($l,'preview')):?> · <span class="chip ok">Preview</span><?php endif?><?php if(nb_lesson_type($l)==='quiz'):?> · <?=count(nb_quiz($l))?> questions<?php endif?></span>
            <span class="ll-actions">
                <form method="post"><?php nbt_nonce('lesson_move')?><input type="hidden" name="course" value="<?=$c->ID?>"><input type="hidden" name="lesson" value="<?=$l->ID?>"><input type="hidden" name="dir" value="up"><button class="icon-btn" type="submit" <?=$i===0?'disabled':''?> aria-label="Move up"><?=nbt_icon('arrow-up',16)?></button></form>
                <form method="post"><?php nbt_nonce('lesson_move')?><input type="hidden" name="course" value="<?=$c->ID?>"><input type="hidden" name="lesson" value="<?=$l->ID?>"><input type="hidden" name="dir" value="down"><button class="icon-btn" type="submit" <?=$i===count($lessons)-1?'disabled':''?> aria-label="Move down"><?=nbt_icon('arrow-down',16)?></button></form>
                <a class="icon-btn" href="<?=esc_url(nb_app_url('lesson',$l->ID))?>" aria-label="Edit"><?=nbt_icon('pencil',16)?></a>
            </span>
        </li>
        <?php endforeach?>
    </ol>
</section>
<?php endif?>
</div>

<?php if($c && !$learners && !nb_find('order',['course'=>$c->ID],['fields'=>'ids','numberposts'=>1])):?>
<section class="panel danger-zone">
    <h2 class="h-sub small"><?=nbt_icon('trash-2',18)?>Delete course</h2>
    <form method="post" class="form inline"><?php nbt_nonce('course_delete');nbt_error('course_delete')?><input type="hidden" name="course" value="<?=$c->ID?>">
        <label class="field"><span>Type <b>delete</b> to remove the course and all its lessons</span><input name="confirm" autocomplete="off" pattern="delete" required></label>
        <button class="btn danger sm" type="submit">Delete course</button>
    </form>
</section>
<?php endif?>
