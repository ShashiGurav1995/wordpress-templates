<?php defined('ABSPATH') || exit;
/* The lesson viewer: curriculum on the left, the lesson in the middle, notes and the next step underneath. */
$ls=nb_lessons($course);
$enr=nb_enrollment($uid,$course);
$lesson=nb_get_lesson((int)nb_query('lesson'),$course) ?: ($enr?nb_next_lesson($enr,$course):($ls[0]??null));
$can=nb_can_learn($uid,$course);
$col=nbt_topic_color(nb_topic($course));
$done=nb_done($enr);
$idx=$lesson?array_search($lesson->ID,array_map(fn($l)=>$l->ID,$ls),true):false;
$prev=$idx!==false && $idx>0?$ls[$idx-1]:null;
$nextl=$idx!==false && isset($ls[$idx+1])?$ls[$idx+1]:null;
$open=$lesson && nb_lesson_open($uid,$lesson,$course);
$type=$lesson?nb_lesson_type($lesson):'';
$state=$lesson?nb_lesson_state($enr,$lesson):'todo';
$here=$lesson?nb_learn_url($course,$lesson):nb_learn_url($course);
$progress=nb_progress($enr,$course);
$iid=(int)$course->post_author;
$editor=nb_can_edit_course($course);
?>
<div class="learn" style="--c:<?=esc_attr($col)?>">
    <aside class="curric" data-curric>
        <a class="back" href="<?=esc_url(nb_course_live($course)?nb_course_url($course):nb_app_url('course',$course->ID))?>"><?=nbt_icon('arrow-left',16)?>Course page</a>
        <div class="curric-head">
            <?=nbt_bloom(count(array_intersect($done,array_map(fn($l)=>$l->ID,$ls))),count($ls),64,$col)?>
            <div><b><?=esc_html(nb_name($course->ID))?></b><small><?=esc_html(nb_user_name($iid))?> · <?=esc_html(nb_minutes_label(nb_course_minutes($course)))?></small></div>
        </div>
        <ol class="curric-list">
            <?php $sec='';foreach($ls as $n=>$l):$s=(string)nb_meta($l,'section');$st=nb_lesson_state($enr,$l);$lock=!nb_lesson_open($uid,$l,$course);?>
            <?php if($s && $s!==$sec):$sec=$s;?><li class="cl-sec"><?=esc_html($s)?></li><?php endif?>
            <li><a class="cl st-<?=esc_attr($st)?><?=$lesson && $l->ID===$lesson->ID?' on':''?>" href="<?=esc_url(nb_learn_url($course,$l))?>" <?=$lesson && $l->ID===$lesson->ID?'aria-current="step"':''?>>
                <span class="cl-n"><?=$st==='done'?nbt_icon('check',14):($lock?nbt_icon('lock',13):$n+1)?></span>
                <span class="cl-t"><?=esc_html(nb_name($l->ID))?><small><?=nbt_icon(NB_TYPES[nb_lesson_type($l)][1],13)?><?=esc_html(NB_TYPES[nb_lesson_type($l)][0])?> · <?=(int)nb_meta($l,'minutes')?> min<?=match($st){'failed'=>' · try again','submitted'=>' · waiting for marking','revise'=>' · needs another try',default=>''}?></small></span>
            </a></li>
            <?php endforeach?>
        </ol>
        <?php if($enr && nb_meta($enr,'cert')):?><a class="btn ghost wide" href="<?=esc_url(nb_cert_url(nb_meta($enr,'cert')))?>"><?=nbt_icon('award',17)?>Your certificate</a><?php endif?>
    </aside>
    <section class="lesson">
        <div class="lesson-bar"><span class="bar"><i style="--p:<?=$progress?>%"></i></span><span class="muted small"><?=$progress?>% of the course</span>
            <button class="btn ghost sm curric-toggle" type="button" data-curric-toggle aria-expanded="false"><?=nbt_icon('list',16)?>Lessons</button></div>
        <?php if(!$lesson):?>
            <div class="empty"><h1 class="h-app">This course has no lessons yet</h1><?php if($editor):?><a class="btn ink" href="<?=esc_url(nb_app_url('lesson',0,['course'=>$course->ID]))?>">Add a lesson</a><?php endif?></div>
        <?php else:?>
        <?php if($enr && nb_meta($enr,'finished') && nb_query('done')==='finished'):?>
        <div class="celebrate" data-celebrate>
            <?=nbt_bloom(count($ls),count($ls),120,$col,false)?>
            <div><h2>You finished <?=esc_html(nb_name($course->ID))?></h2><p>Your certificate is ready to share.</p>
            <p class="actions"><?php if(nb_meta($enr,'cert')):?><a class="btn bloom" href="<?=esc_url(nb_cert_url(nb_meta($enr,'cert')))?>"><?=nbt_icon('award',18)?>See your certificate</a><?php endif?> <a class="btn ghost" href="#review">Review the course</a></p></div>
        </div>
        <?php endif?>
        <header class="lesson-head">
            <p class="muted small"><?=$idx!==false?'Lesson '.($idx+1).' of '.count($ls):''?><?=nb_meta($lesson,'section')?' · '.esc_html(nb_meta($lesson,'section')):''?></p>
            <h1 class="h-app"><?=esc_html(nb_name($lesson->ID))?></h1>
            <p class="lesson-meta"><?=nbt_type_chip($lesson)?><span><?=nbt_icon('clock',15)?><?=(int)nb_meta($lesson,'minutes')?> min</span><?php if($state==='done'):?><span class="ok"><?=nbt_icon('circle-check',15)?>Done</span><?php endif?><?php if(nb_meta($lesson,'preview') && !$can):?><span class="free"><?=nbt_icon('eye',15)?>Free preview</span><?php endif?></p>
        </header>
        <?php if(!$open):?>
            <div class="locked">
                <span class="lk-ico"><?=nbt_icon('lock',28)?></span>
                <h2>This lesson is part of the full course</h2>
                <p>Buy <?=esc_html(nb_name($course->ID))?> for <?=esc_html(nb_money(nb_price($course)))?> and keep it, or open every course with Plus.</p>
                <form method="post" action="<?=esc_url($here)?>"><?php nbt_nonce('buy_course')?><input type="hidden" name="course" value="<?=$course->ID?>"><button class="btn bloom" type="submit">Buy for <?=esc_html(nb_money(nb_price($course)))?></button> <a class="btn ghost" href="<?=esc_url(nb_app_url('account',0,['plan'=>'plus']).'#plan')?>">See Plus</a></form>
                <?php nbt_error('buy_course')?>
            </div>
        <?php elseif($type==='quiz'):
            $qs=nb_quiz($lesson);
            $att=$enr?((array)nb_meta($enr,'quiz'))[$lesson->ID]??null:null;
            $last=$att['last']??null;
            $show_result=$last && nb_query('retake')!=='1';
            $pm=nb_pass_mark($lesson);?>
            <div class="quiz" data-quiz>
                <?php if($show_result):$passed=(int)$att['best']>=$pm;?>
                <div class="q-result <?=$last['score']>=$pm?'pass':'fail'?>" data-q-result>
                    <div class="qr-score"><b data-count="<?=(int)$last['score']?>"><?=(int)$last['score']?></b><i>%</i></div>
                    <div><h2><?=$last['score']>=$pm?'You passed':'Not quite yet'?></h2><p><?=(int)$last['right']?> of <?=(int)$last['total']?> right. You need <?=$pm?>% to pass<?=$passed && $last['score']<$pm?', and you already passed with '.(int)$att['best'].'%':''?>. Attempt <?=(int)$att['tries']?>.</p></div>
                    <a class="btn <?=$last['score']>=$pm?'ghost':'bloom'?>" href="<?=esc_url(add_query_arg('retake',1,$here))?>"><?=nbt_icon('rotate-ccw',17)?>Try again</a>
                </div>
                <?php endif?>
                <?php if($show_result):?>
                <ol class="q-review">
                    <?php foreach($qs as $i=>$q):$per=$last['per'][$i]??['given'=>[],'right'=>false];?>
                    <li class="<?=$per['right']?'right':'wrong'?>">
                        <p class="q-q"><span class="q-n"><?=$i+1?></span><?=esc_html($q['q'])?><em><?=$per['right']?nbt_icon('circle-check',18).'Right':nbt_icon('circle-x',18).'Not right'?></em></p>
                        <ul><?php foreach($q['opts'] as $k=>$o):$was=in_array($k,$per['given'],true);$is=in_array($k,array_map('intval',$q['ok']),true);?>
                            <li class="<?=$is?'is':''?> <?=$was?'was':''?>"><?=$is?nbt_icon('check',15):($was?nbt_icon('x',15):'<i></i>')?><?=esc_html($o)?><?=$was?'<small>your answer</small>':''?></li>
                        <?php endforeach?></ul>
                        <?php if($q['why']):?><p class="q-why"><?=nbt_icon('lightbulb',16)?><?=esc_html($q['why'])?></p><?php endif?>
                    </li>
                    <?php endforeach?>
                </ol>
                <?php else:?>
                <form method="post" action="<?=esc_url($here)?>" class="q-form" data-q-form>
                    <?php nbt_nonce('quiz_submit')?><input type="hidden" name="course" value="<?=$course->ID?>"><input type="hidden" name="lesson" value="<?=$lesson->ID?>">
                    <p class="muted"><?=count($qs)?> question<?=count($qs)===1?'':'s'?> · pass mark <?=$pm?>% · marked straight away, with explanations</p>
                    <?php nbt_error('quiz_submit')?>
                    <?php foreach($qs as $i=>$q):$multi=count((array)$q['ok'])>1;?>
                    <fieldset class="q">
                        <legend><span class="q-n"><?=$i+1?></span><?=esc_html($q['q'])?><?php if($multi):?><small>Choose all that apply</small><?php endif?></legend>
                        <?php foreach($q['opts'] as $k=>$o):?>
                        <label class="q-opt"><input type="<?=$multi?'checkbox':'radio'?>" name="ans[<?=$i?>][]" value="<?=$k?>" <?=$multi?'':'required'?>><span class="q-key"><?=chr(65+$k)?></span><span><?=esc_html($o)?></span></label>
                        <?php endforeach?>
                    </fieldset>
                    <?php endforeach?>
                    <button class="btn bloom" type="submit" data-q-submit><?=nbt_icon('check',18)?>Check my answers</button>
                </form>
                <?php endif?>
            </div>
        <?php elseif($type==='assignment'):
            $sub=nb_submission($uid,$lesson);
            $sst=$sub?nb_meta($sub,'state'):'';?>
            <div class="brief"><h2 class="h-sub small"><?=nbt_icon('notebook-pen',18)?>The task</h2><?=nbt_lesson_body($lesson)?></div>
            <?php if($sub && $sst!=='submitted'):?>
            <div class="feedback <?=$sst==='passed'?'pass':'revise'?>">
                <p class="fb-head"><?=$sst==='passed'?nbt_icon('badge-check',20).'<b>Passed</b>':nbt_icon('undo-2',20).'<b>Needs another try</b>'?><span><?=esc_html(nb_user_name((int)nb_meta($sub,'graded_by')))?> · <?=esc_html(nb_ago((string)nb_meta($sub,'graded_at')))?></span></p>
                <p><?=nl2br(esc_html(nb_meta($sub,'feedback')))?></p>
            </div>
            <?php endif?>
            <?php if($sst==='submitted'):?>
            <div class="feedback wait"><p class="fb-head"><?=nbt_icon('hourglass',20)?><b>Waiting to be marked</b><span>Sent <?=esc_html(nb_ago((string)nb_meta($sub,'at')))?></span></p><p><?=esc_html(nb_first_name($iid))?> marks work within a few days. You'll get a notification and an email.</p></div>
            <div class="your-work"><h3 class="h-sub small">What you sent</h3><p><?=nl2br(esc_html(nb_meta($sub,'text')))?></p><?php if(nb_meta($sub,'link')):?><p><a href="<?=esc_url(nb_meta($sub,'link'))?>" rel="noopener nofollow" target="_blank"><?=nbt_icon('link',15)?><?=esc_html(nb_meta($sub,'link'))?></a></p><?php endif?></div>
            <?php elseif($sst!=='passed'):?>
            <form method="post" action="<?=esc_url($here)?>" class="form work-form">
                <?php nbt_nonce('assignment_submit')?><input type="hidden" name="course" value="<?=$course->ID?>"><input type="hidden" name="lesson" value="<?=$lesson->ID?>">
                <?php nbt_error('assignment_submit')?>
                <label class="field"><span>Your work</span><textarea name="work" rows="8" required minlength="40" placeholder="Write your answer here."><?=esc_textarea(nb_old_text('work',$sub?(string)nb_meta($sub,'text'):''))?></textarea></label>
                <label class="field"><span>Link to a file <em>optional</em></span><input name="work_link" type="url" placeholder="https://" value="<?=esc_attr(nb_old('work_link',$sub?(string)nb_meta($sub,'link'):''))?>"><small>A shared document or spreadsheet. Check the sharing settings first.</small></label>
                <button class="btn bloom" type="submit"><?=nbt_icon('send',17)?><?=$sub?'Send again':'Send for marking'?></button>
            </form>
            <?php endif?>
        <?php else:?>
            <div class="lesson-body"><?=nbt_lesson_body($lesson)?></div>
        <?php endif?>

        <?php if($open):?>
        <div class="lesson-next">
            <?php if($prev):?><a class="btn ghost" href="<?=esc_url(nb_learn_url($course,$prev))?>"><?=nbt_icon('arrow-left',17)?><span class="hide-sm">Previous</span></a><?php else:?><span></span><?php endif?>
            <?php if(in_array($type,['slides','reading','video'],true) && $can):?>
                <?php if($state!=='done'):?>
                <form method="post" action="<?=esc_url($here)?>" data-complete><?php nbt_nonce('lesson_done')?><input type="hidden" name="course" value="<?=$course->ID?>"><input type="hidden" name="lesson" value="<?=$lesson->ID?>">
                    <button class="btn bloom" type="submit"><?=nbt_icon('check',18)?><?=$nextl?'Done, next lesson':'Done, finish course'?></button></form>
                <?php elseif($nextl):?><a class="btn bloom" href="<?=esc_url(nb_learn_url($course,$nextl))?>">Next lesson<?=nbt_icon('arrow-right',17)?></a>
                <?php else:?><span class="ok"><?=nbt_icon('circle-check',18)?>Lesson done</span><?php endif?>
            <?php elseif(!$can):?>
                <a class="btn bloom" href="<?=esc_url(nb_course_url($course))?>">See the full course</a>
            <?php elseif($nextl && ($state==='done' || in_array($type,['quiz','assignment'],true))):?>
                <a class="btn <?=$state==='done'?'bloom':'ghost'?>" href="<?=esc_url(nb_learn_url($course,$nextl))?>"><?=$state==='done'?'Next lesson':'Skip for now'?><?=nbt_icon('arrow-right',17)?></a>
            <?php else:?><span></span><?php endif?>
        </div>
        <?php nbt_error('lesson_done')?>
        <?php endif?>

        <?php if($open && $can):$note=((array)nb_meta($enr,'notes'))[$lesson->ID]??'';?>
        <details class="notes" <?=$note?'open':''?>>
            <summary><?=nbt_icon('sticky-note',18)?>Your notes<small>Only you can see these</small></summary>
            <form method="post" action="<?=esc_url($here)?>" data-note>
                <?php nbt_nonce('note_save')?><input type="hidden" name="course" value="<?=$course->ID?>"><input type="hidden" name="lesson" value="<?=$lesson->ID?>">
                <label class="sr" for="note">Notes for this lesson</label>
                <textarea id="note" name="note" rows="4" placeholder="What will you try this week?"><?=esc_textarea($note)?></textarea>
                <p class="note-foot"><span class="muted small" data-note-state aria-live="polite"></span><button class="btn ghost sm" type="submit">Save note</button></p>
            </form>
        </details>
        <?php endif?>
        <?php endif?>

        <?php if($can && nb_pass($uid) && nb_hours_setup($iid)['times'] && $iid!==$uid):?>
        <aside class="hours-box">
            <span class="hb-ico"><?=nbt_icon('calendar-clock',22)?></span>
            <div><b>Stuck on something?</b><p>Book <?=NB_HOUR_MINUTES?> minutes with <?=esc_html(nb_user_name($iid))?>. You have <?=max(0,NB_HOUR_LIMIT-nb_hours_this_month($uid))?> office hours left this month.</p></div>
            <a class="btn ghost sm" href="<?=esc_url(nb_app_url('hours',0,['with'=>$iid,'course'=>$course->ID]))?>">See times</a>
        </aside>
        <?php endif?>

        <?php if(nb_can_review($uid,$course)):$rev=nb_review_of($uid,$course);?>
        <section class="review-box" id="review">
            <h2 class="h-sub small"><?=$rev?'Your review':'How is this course going?'?></h2>
            <form method="post" action="<?=esc_url($here)?>#review" class="form">
                <?php nbt_nonce('review_save')?><input type="hidden" name="course" value="<?=$course->ID?>"><input type="hidden" name="back" value="<?=esc_attr($here)?>">
                <?php nbt_error('review_save')?>
                <fieldset class="star-pick"><legend class="sr">Your rating</legend>
                    <?php $cur=(int)nb_old('rating',$rev?(string)nb_meta($rev,'rating'):'0');for($s=5;$s>=1;$s--):?><input type="radio" id="star<?=$s?>" name="rating" value="<?=$s?>" <?=checked($cur,$s,false)?>><label for="star<?=$s?>" title="<?=$s?> star<?=$s>1?'s':''?>"><?=nbt_star_svg(28)?><span class="sr"><?=$s?> star<?=$s>1?'s':''?></span></label><?php endfor?>
                </fieldset>
                <label class="field"><span>What did you use from it?</span><textarea name="review_text" rows="3" required minlength="20"><?=esc_textarea(nb_old_text('review_text',$rev?(string)nb_meta($rev,'text'):''))?></textarea></label>
                <label class="field"><span>Your role <em>shown with the review</em></span><input name="reviewer_role" maxlength="60" value="<?=esc_attr(nb_old('reviewer_role',$rev?(string)nb_meta($rev,'role'):nb_headline($uid)))?>"></label>
                <button class="btn ink" type="submit"><?=$rev?'Update review':'Post review'?></button>
                <?php if($rev && nb_meta($rev,'reply')):?><div class="reply"><b><?=esc_html(nb_user_name($iid))?> replied</b><p><?=esc_html(nb_meta($rev,'reply'))?></p></div><?php endif?>
            </form>
        </section>
        <?php endif?>
    </section>
</div>
