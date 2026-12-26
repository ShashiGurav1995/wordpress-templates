<?php defined('ABSPATH') || exit;
/* Lesson editor. $lesson is null for a new lesson; $course is set by the shell. */
$l=$lesson;
$type=nb_old('ltype',$l?nb_lesson_type($l):'slides');
$quiz=$l?nb_quiz($l):[];
// After a failed save, rebuild the questions from what was typed.
if(isset($GLOBALS['nb_form']) && isset($_POST['qq']) && is_array($_POST['qq'])){
    $quiz=[];
    foreach($_POST['qq'] as $i=>$q){
        $raw=isset($_POST['qo'][$i]) && is_string($_POST['qo'][$i])?sanitize_textarea_field(wp_unslash($_POST['qo'][$i])):'';
        $quiz[]=['q'=>is_string($q)?sanitize_text_field(wp_unslash($q)):'','raw'=>$raw,'why'=>isset($_POST['qw'][$i]) && is_string($_POST['qw'][$i])?sanitize_text_field(wp_unslash($_POST['qw'][$i])):''];
    }
}
if(!$quiz)$quiz=[['q'=>'','opts'=>[],'ok'=>[],'why'=>'']];
$opts_text=function($q){
    if(isset($q['raw']))return $q['raw'];
    $out=[];
    foreach((array)$q['opts'] as $k=>$o)$out[]=(in_array($k,array_map('intval',(array)$q['ok']),true)?'* ':'').$o;
    return implode("\n",$out);
};
$body=nb_old_text('body',$l?(string)get_post_field('post_content',$l->ID,'raw'):'');
$sections=array_values(array_unique(array_filter(array_map(fn($x)=>(string)nb_meta($x,'section'),nb_lessons($course)))));
?>
<div class="page-head"><div>
    <p class="crumbs"><a href="<?=esc_url(nb_app_url('course',$course->ID).'#lessons')?>"><?=nbt_icon('arrow-left',15)?><?=esc_html(nb_name($course->ID))?></a></p>
    <h1 class="h-app"><?=$l?'Edit lesson':'New lesson'?></h1>
</div>
<?php if($l):?><a class="btn ghost" href="<?=esc_url(nb_learn_url($course,$l))?>"><?=nbt_icon('eye',17)?>View as learner</a><?php endif?>
</div>
<form method="post" class="form lesson-editor" data-editor>
    <?php nbt_nonce('lesson_save');nbt_error('lesson_save')?>
    <input type="hidden" name="course" value="<?=$course->ID?>">
    <?php if($l):?><input type="hidden" name="lesson" value="<?=$l->ID?>"><?php endif?>
    <section class="panel">
        <fieldset><legend>Lesson type</legend>
            <div class="type-pick">
                <?php foreach(NB_TYPES as $k=>[$label,$ic,$desc]):?>
                <label><input type="radio" name="ltype" value="<?=$k?>" <?=checked($type,$k,false)?> data-type><span><?=nbt_icon($ic,22)?><b><?=$label?></b><small><?=esc_html($desc)?></small></span></label>
                <?php endforeach?>
            </div>
        </fieldset>
        <div class="grid-3">
            <label class="field span-2"><span>Title</span><input name="lesson_title" required minlength="3" maxlength="120" value="<?=esc_attr(nb_old('lesson_title',$l?nb_name($l->ID):''))?>"></label>
            <label class="field"><span>Minutes</span><input name="minutes" type="number" min="1" max="30" required value="<?=esc_attr(nb_old('minutes',$l?(string)nb_meta($l,'minutes'):'6'))?>"></label>
        </div>
        <div class="grid-2">
            <label class="field"><span>Section <em>optional</em></span><input name="section" maxlength="60" list="sections" value="<?=esc_attr(nb_old('section',$l?(string)nb_meta($l,'section'):''))?>" placeholder="Getting started"><datalist id="sections"><?php foreach($sections as $s):?><option value="<?=esc_attr($s)?>"><?php endforeach?></datalist></label>
            <label class="check pad"><input type="checkbox" name="preview" value="1" <?=checked((bool)nb_old('preview',$l?(string)nb_meta($l,'preview'):''),true,false)?>><span><b>Free preview</b><br><small class="muted">Anyone can open this lesson from the course page.</small></span></label>
        </div>
    </section>

    <section class="panel" data-for="video" <?=$type==='video'?'':'hidden'?>>
        <label class="field"><span>Video link</span><input name="video_url" type="url" placeholder="https://www.youtube.com/watch?v=…" value="<?=esc_attr(nb_old('video_url',$l?(string)nb_meta($l,'video'):''))?>"><small>YouTube or Vimeo. It loads only when the learner presses play.</small></label>
    </section>

    <section class="panel" data-for="slides reading video assignment" <?=$type==='quiz'?'hidden':''?>>
        <label class="field"><span data-label-slides <?=$type==='slides'?'':'hidden'?>>Cards</span><span data-label-reading <?=in_array($type,['reading','video'],true)?'':'hidden'?>>Text</span><span data-label-assignment <?=$type==='assignment'?'':'hidden'?>>The task</span>
            <textarea name="body" rows="14" class="mono"><?=esc_textarea($body)?></textarea>
            <small>## heading · - bullet · 1. step · **bold** · &gt; tip<span data-label-slides <?=$type==='slides'?'':'hidden'?>> · a line of <code>---</code> starts the next card</span></small>
        </label>
    </section>

    <section class="panel" data-for="quiz" <?=$type==='quiz'?'':'hidden'?>>
        <div class="panel-head"><h2 class="h-sub small">Questions</h2>
            <label class="field inline"><span>Pass mark</span><select name="pass_mark"><?php foreach([50,60,70,80,90,100] as $p):?><option value="<?=$p?>" <?=selected((int)nb_old('pass_mark',$l?(string)nb_pass_mark($l):(string)NB_PASS_MARK),$p,false)?>><?=$p?>%</option><?php endforeach?></select></label>
        </div>
        <p class="small muted">One answer per line. Start each right answer with <code>*</code>. More than one right answer turns the question into tick-all-that-apply.</p>
        <div class="q-builder" data-qb>
            <?php foreach($quiz as $i=>$q):?>
            <fieldset class="qb" data-qb-item>
                <legend>Question <span data-qb-n><?=$i+1?></span></legend>
                <label class="field"><span class="sr">Question</span><input name="qq[<?=$i?>]" value="<?=esc_attr($q['q'])?>" placeholder="What should you check first?"></label>
                <label class="field"><span>Answers</span><textarea name="qo[<?=$i?>]" rows="4" class="mono" placeholder="* The right answer&#10;A wrong answer&#10;Another wrong answer"><?=esc_textarea($opts_text($q))?></textarea></label>
                <label class="field"><span>Why <em>shown after they answer</em></span><input name="qw[<?=$i?>]" value="<?=esc_attr($q['why'])?>"></label>
                <button class="link-btn danger" type="button" data-qb-remove><?=nbt_icon('x',14)?>Remove question</button>
            </fieldset>
            <?php endforeach?>
        </div>
        <button class="btn ghost sm" type="button" data-qb-add><?=nbt_icon('plus',16)?>Add question</button>
    </section>
    <div class="sticky-save"><button class="btn bloom" type="submit"><?=$l?'Save lesson':'Add lesson'?></button><a class="btn ghost" href="<?=esc_url(nb_app_url('course',$course->ID).'#lessons')?>">Cancel</a></div>
</form>
<?php if($l):?>
<section class="panel danger-zone">
    <form method="post" class="form inline"><?php nbt_nonce('lesson_delete');nbt_error('lesson_delete')?><input type="hidden" name="course" value="<?=$course->ID?>"><input type="hidden" name="lesson" value="<?=$l->ID?>">
        <p class="muted small">Deleting a lesson also removes learners' submissions for it.</p>
        <button class="btn danger sm" type="submit" data-confirm="Delete this lesson?"><?=nbt_icon('trash-2',15)?>Delete lesson</button>
    </form>
</section>
<?php endif?>
