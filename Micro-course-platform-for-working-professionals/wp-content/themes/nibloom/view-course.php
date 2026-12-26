<?php defined('ABSPATH') || exit;
/* The course page. Also included by the app's preview screen, which sets $course and $in_app. */
$course??=get_queried_object();
$in_app??=false;
$uid=get_current_user_id();
$topic=nb_topic($course);
$col=nbt_topic_color($topic);
$lessons=nb_lessons($course);
$mins=nb_course_minutes($course);
$iid=(int)$course->post_author;
$enr=$uid?nb_enrollment($uid,$course):null;
$can=$uid && nb_can_learn($uid,$course);
$owns=$uid?nb_owns($uid,$course):null;
$pass=$uid?nb_pass($uid):'';
$editor=$uid && nb_can_edit_course($course,$uid);
$sections=[];
foreach($lessons as $l)$sections[(string)nb_meta($l,'section')?:'Lessons'][]=$l;
$types=array_count_values(array_map('nb_lesson_type',$lessons));
$reviews=nb_course_reviews($course);
usort($reviews,fn($a,$b)=>strcmp($b->post_date,$a->post_date));
$stars=nb_star_breakdown($course);
$hours=nb_hours_setup($iid);
$other=array_values(array_filter(nb_public_courses(),fn($c)=>$c->ID!==$course->ID && ((int)$c->post_author===$iid || nb_topic($c)===$topic)));
$other=array_slice($other,0,3);
$next=$enr?nb_next_lesson($enr,$course):($lessons[0]??null);
$progress=$enr?nb_progress($enr,$course):0;
$here=nb_course_url($course);
// The call to action depends on who is looking.
ob_start();
if($editor && !$enr):?>
    <a class="btn ink wide" href="<?=esc_url(nb_app_url('course',$course->ID))?>"><?=nbt_icon('square-pen',18)?>Edit this course</a>
    <a class="btn ghost wide" href="<?=esc_url(nb_learn_url($course))?>">Open the lesson viewer</a>
<?php elseif($enr && $can):?>
    <a class="btn bloom wide" href="<?=esc_url(nb_learn_url($course,$next))?>"><?=nbt_icon('play',18)?><?=$progress?($progress>=100?'Review the course':'Continue learning'):'Start the first lesson'?></a>
    <p class="cta-note"><?=nbt_bloom(count(nb_done($enr)),count($lessons),30,$col,false)?><?=$progress?>% done<?php if(nb_meta($enr,'cert')):?> · <a href="<?=esc_url(nb_cert_url(nb_meta($enr,'cert')))?>">your certificate</a><?php endif?></p>
<?php elseif($can):?>
    <form method="post" action="<?=esc_url($here)?>"><?php nbt_nonce('enroll')?><input type="hidden" name="course" value="<?=$course->ID?>">
        <button class="btn bloom wide" type="submit"><?=nbt_icon('play',18)?><?=nb_is_free($course)?'Start free':($pass==='team'?'Start on your team seat':'Start, included with Plus')?></button></form>
    <?php nbt_error('enroll')?>
<?php elseif(!$uid):?>
    <?php if(nb_is_free($course)):?>
        <a class="btn bloom wide" href="<?=esc_url(nb_url('signup',['next'=>$here]))?>"><?=nbt_icon('play',18)?>Join free and start</a>
        <p class="cta-note">Free course: every lesson, quiz and the certificate.</p>
    <?php else:?>
        <a class="btn bloom wide" href="<?=esc_url(nb_url('signup',['next'=>$here]))?>">Buy for <?=esc_html(nb_money(nb_price($course)))?></a>
        <a class="btn ghost wide" href="<?=esc_url(nb_url('signup',['plan'=>'plus']))?>">Or try Plus free for <?=NB_PLUS['trial']?> days</a>
        <p class="cta-note">Already a member? <a href="<?=esc_url(nb_url('login',['next'=>$here]))?>">Log in</a></p>
    <?php endif?>
<?php else:?>
    <form method="post" action="<?=esc_url($here)?>"><?php nbt_nonce('buy_course')?><input type="hidden" name="course" value="<?=$course->ID?>">
        <button class="btn bloom wide" type="submit"><?=nbt_icon('credit-card',18)?>Buy for <?=esc_html(nb_money(nb_price($course)))?></button></form>
    <?php nbt_error('buy_course')?>
    <a class="btn ghost wide" href="<?=esc_url(nb_app_url('account',0,['plan'=>'plus']).'#plan')?>"><?=get_user_meta($uid,'nb_trial_used',true)?'Or get every course with Plus':'Or try Plus free for '.NB_PLUS['trial'].' days'?></a>
    <p class="cta-note">Test mode: no card is charged.</p>
<?php endif;
$cta=ob_get_clean();
?>
<article class="course" style="--c:<?=esc_attr($col)?>">
<header class="c-hero">
    <div class="wrap c-hero-grid">
        <div class="c-head">
            <?php if(!$in_app):?><nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(nb_url('courses'))?>">Courses</a><?=nbt_icon('chevron-right',14)?><a href="<?=esc_url(nb_topic_url($topic))?>"><?=esc_html(NB_TOPICS[$topic][0])?></a></nav><?php endif?>
            <?php if($course->post_status!=='publish'):?><p class="draft-note"><?=nbt_icon('eye',16)?>Preview: this course is <?=$course->post_status==='pending'?'waiting for review':'a draft'?> and isn't in the catalogue yet.</p><?php endif?>
            <h1 class="h-course"><?=esc_html(nb_name($course->ID))?></h1>
            <p class="c-sub"><?=esc_html(nb_meta($course,'subtitle'))?></p>
            <div class="c-facts">
                <?php if(nb_review_count($course)):?><a class="rate" href="#reviews"><b><?=esc_html(number_format(nb_rating($course),1))?></b><?=nbt_stars(nb_rating($course),16)?><small><?=nb_review_count($course)?> review<?=nb_review_count($course)===1?'':'s'?></small></a><?php else:?><span class="rate new">New course</span><?php endif?>
                <span><?=nbt_icon('users',16)?><?=number_format(nb_learner_count($course))?> learner<?=nb_learner_count($course)===1?'':'s'?></span>
                <span><?=nbt_icon('clock',16)?><?=esc_html(nb_minutes_label($mins))?></span>
                <span><?=nbt_icon('layers',16)?><?=count($lessons)?> lessons</span>
                <span><?=nbt_icon('gauge',16)?><?=esc_html(NB_LEVELS[nb_level($course)])?></span>
            </div>
            <p class="c-by"><?=nbt_avatar(nb_user_name($iid),34)?><span>Taught by <a href="#instructor"><b><?=esc_html(nb_user_name($iid))?></b></a><small><?=esc_html(nb_headline($iid))?></small></span></p>
        </div>
        <div class="c-cover"><?=nbt_cover($course,'cover big')?></div>
    </div>
</header>
<div class="wrap c-body">
    <div class="c-main">
        <?php if($outcomes=nb_outcomes($course)):?>
        <section class="c-sec outcomes" data-reveal>
            <h2 class="h-sub">You'll be able to</h2>
            <ul><?php foreach($outcomes as $o):?><li><?=nbt_icon('circle-check',19)?><span><?=esc_html($o)?></span></li><?php endforeach?></ul>
        </section>
        <?php endif?>
        <section class="c-sec" id="lessons">
            <div class="sec-row"><h2 class="h-sub">Lessons</h2><p class="muted"><?=count($lessons)?> lessons · <?=esc_html(nb_minutes_label($mins))?><?php foreach($types as $t=>$n):?> · <?=esc_html(nbt_type_count($t,$n))?><?php endforeach?></p></div>
            <div class="syllabus">
                <?php $n=0;foreach($sections as $sec=>$ls):?>
                <details class="syl-sec" open>
                    <summary><span><?=esc_html($sec)?></span><small><?=count($ls)?> lessons · <?=esc_html(nb_minutes_label(array_sum(array_map(fn($l)=>(int)nb_meta($l,'minutes'),$ls))))?></small><?=nbt_icon('chevron-down',18)?></summary>
                    <ol start="<?=$n+1?>">
                    <?php foreach($ls as $l):$n++;$st=$enr?nb_lesson_state($enr,$l):'todo';?>
                        <li class="syl-l st-<?=esc_attr($st)?>">
                            <span class="syl-n"><?=$st==='done'?nbt_icon('check',15):$n?></span>
                            <span class="syl-t"><?=esc_html(nb_name($l->ID))?><?=nbt_type_chip($l)?></span>
                            <?php if(nb_meta($l,'preview') && in_array(nb_lesson_type($l),['slides','reading','video'],true)):?><button class="syl-prev" type="button" data-preview="pv-<?=$l->ID?>"><?=nbt_icon('eye',15)?>Preview</button>
                            <?php elseif($can):?><a class="syl-go" href="<?=esc_url(nb_learn_url($course,$l))?>"><?=nbt_icon('play',14)?><span class="sr">Open <?=esc_html(nb_name($l->ID))?></span></a>
                            <?php else:?><span class="syl-lock"><?=nbt_icon('lock',14)?><span class="sr">Locked</span></span><?php endif?>
                            <span class="syl-min"><?=(int)nb_meta($l,'minutes')?> min</span>
                        </li>
                    <?php endforeach?>
                    </ol>
                </details>
                <?php endforeach?>
            </div>
        </section>
        <?php if(nb_meta($course,'about')):?>
        <section class="c-sec prose" data-reveal>
            <h2 class="h-sub">About this course</h2>
            <?=nb_format(nb_meta($course,'about'))?>
            <?php if(nb_meta($course,'audience')):?><p class="who"><?=nbt_icon('users',18)?><span><b>Who it's for:</b> <?=esc_html(nb_meta($course,'audience'))?></span></p><?php endif?>
        </section>
        <?php endif?>
        <section class="c-sec instructor" id="instructor" data-reveal>
            <h2 class="h-sub">Your instructor</h2>
            <div class="inst">
                <?=nbt_avatar(nb_user_name($iid),72)?>
                <div>
                    <h3><?=esc_html(nb_user_name($iid))?></h3>
                    <p class="muted"><?=esc_html(nb_headline($iid))?></p>
                    <?php $mine=nb_instructor_courses($iid,['publish']);$rated=array_filter($mine,fn($c)=>nb_review_count($c));?>
                    <p class="inst-facts"><span><?=nbt_icon('layers',15)?><?=count($mine)?> course<?=count($mine)===1?'':'s'?></span><span><?=nbt_icon('users',15)?><?=array_sum(array_map('nb_learner_count',$mine))?> learners</span><?php if($rated):?><span><?=nbt_icon('star',15)?><?=esc_html(number_format(array_sum(array_map('nb_rating',$rated))/count($rated),1))?> average rating</span><?php endif?></p>
                    <?php if($bio=get_user_meta($iid,'nb_bio',true)):?><p><?=esc_html($bio)?></p><?php endif?>
                </div>
            </div>
            <?php if($hours['times']):?>
            <div class="hours-box">
                <span class="hb-ico"><?=nbt_icon('calendar-clock',22)?></span>
                <div><b>Office hours with <?=esc_html(nb_first_name($iid))?></b>
                <p><?=NB_HOUR_MINUTES?>-minute video calls on <?=esc_html(implode(' and ',array_map(fn($d)=>date('l',strtotime($d)).'s',$hours['days'])))?> at <?=esc_html(implode(', ',array_map('nb_time_label',$hours['times'])))?>. Book from the course once you're learning on Plus or a Teams seat.</p></div>
            </div>
            <?php endif?>
        </section>
        <section class="c-sec" id="reviews">
            <h2 class="h-sub">Reviews</h2>
            <?php if($reviews):?>
            <div class="rev-sum" data-reveal>
                <div class="rs-big"><b><?=esc_html(number_format(nb_rating($course),1))?></b><?=nbt_stars(nb_rating($course),20)?><small><?=count($reviews)?> review<?=count($reviews)===1?'':'s'?> · <?=nb_completion_rate($course)?>% of learners finished</small></div>
                <div class="rs-bars"><?php foreach($stars as $s=>$k):?><span><em><?=$s?> star</em><i class="bar"><i style="--p:<?=count($reviews)?round($k/count($reviews)*100):0?>%"></i></i><small><?=$k?></small></span><?php endforeach?></div>
            </div>
            <div class="revs">
                <?php foreach($reviews as $i=>$r):?>
                <figure class="rev<?=$i>=4?' more':''?>">
                    <div class="rev-top"><?=nbt_avatar(nb_user_name((int)nb_meta($r,'user')),36)?><span><b><?=esc_html(nb_user_name((int)nb_meta($r,'user')))?></b><small><?=esc_html(nb_meta($r,'role'))?></small></span><span class="rev-date"><?=nbt_stars((int)nb_meta($r,'rating'),14)?><small><?=esc_html(nb_ago($r->post_date))?></small></span></div>
                    <blockquote><?=esc_html(nb_meta($r,'text'))?></blockquote>
                    <?php if(nb_meta($r,'reply')):?><div class="reply"><b><?=esc_html(nb_user_name($iid))?> replied</b><p><?=esc_html(nb_meta($r,'reply'))?></p></div><?php endif?>
                    <?php if(nb_is_sample($r)):?><span class="sample-tag">Sample review</span><?php endif?>
                </figure>
                <?php endforeach?>
            </div>
            <?php if(count($reviews)>4):?><button class="btn ghost" type="button" data-more-reviews>Show all <?=count($reviews)?> reviews</button><?php endif?>
            <?php else:?><p class="muted">No reviews yet. Learners can review after finishing <?=NB_REVIEW_AFTER?> lessons.</p><?php endif?>
            <?php if($uid && nb_can_review($uid,$course) && !$in_app):$mine=nb_review_of($uid,$course);?>
            <p><a class="btn ghost" href="<?=esc_url(nb_learn_url($course).'#review')?>"><?=nbt_icon('star',17)?><?=$mine?'Edit your review':'Write a review'?></a></p>
            <?php endif?>
        </section>
    </div>
    <aside class="c-side">
        <div class="buy" data-reveal>
            <p class="buy-price"><?php if(nb_is_free($course)):?><b>Free</b><?php else:?><b><?=esc_html(nb_money(nb_price($course)))?></b><small>or with Plus from $<?=NB_PLUS['year']?>/mo</small><?php endif?></p>
            <?php if($owns):?><p class="owned"><?=nbt_icon('badge-check',17)?>You own this course</p><?php elseif($pass && !nb_is_free($course)):?><p class="owned"><?=nbt_icon('badge-check',17)?><?=$pass==='team'?'Included with your team seat':'Included with your Plus'?></p><?php endif?>
            <?=$cta?>
            <ul class="incl">
                <li><?=nbt_icon('layers',17)?><?=count($lessons)?> lessons, <?=esc_html(nb_minutes_label($mins))?> in total</li>
                <?php if(!empty($types['quiz'])):?><li><?=nbt_icon('list-checks',17)?><?=$types['quiz']?> quiz<?=$types['quiz']>1?'zes':''?> with explanations</li><?php endif?>
                <?php if(!empty($types['assignment'])):?><li><?=nbt_icon('notebook-pen',17)?>An assignment marked by <?=esc_html(nb_first_name($iid))?></li><?php endif?>
                <li><?=nbt_icon('award',17)?>Certificate with a public check link</li>
                <?php if($hours['times']):?><li><?=nbt_icon('calendar-clock',17)?>Office hours with Plus or Teams</li><?php endif?>
                <?php if(!nb_is_free($course)):?><li><?=nbt_icon('undo-2',17)?><?=NB_REFUND_DAYS?>-day refund before <?=NB_REFUND_PROGRESS?>% progress</li><?php endif?>
            </ul>
        </div>
    </aside>
</div>
<?php if($other && !$in_app):?>
<section class="sec wrap">
    <h2 class="h-sub">You might also like</h2>
    <div class="cgrid three"><?php foreach($other as $c)echo nbt_course_card($c)?></div>
</section>
<?php endif?>
<div class="mobile-buy"><span><?=nb_is_free($course)?'Free':esc_html(nb_money(nb_price($course)))?><small><?=esc_html(nb_minutes_label($mins))?> · <?=count($lessons)?> lessons</small></span><a class="btn bloom" href="#" data-scroll-buy>Get started</a></div>
<?php foreach($lessons as $l):if(!nb_meta($l,'preview') || !in_array(nb_lesson_type($l),['slides','reading','video'],true))continue;?>
<dialog class="preview" id="pv-<?=$l->ID?>" aria-labelledby="pv-<?=$l->ID?>-t">
    <div class="pv-head"><div><small>Free preview · <?=(int)nb_meta($l,'minutes')?> min</small><h2 id="pv-<?=$l->ID?>-t"><?=esc_html(nb_name($l->ID))?></h2></div><button class="pv-close" type="button" data-close aria-label="Close preview"><?=nbt_icon('x',20)?></button></div>
    <div class="pv-body"><?=nbt_lesson_body($l)?></div>
    <div class="pv-foot"><p>Enjoying it? The rest of the course is <?=count($lessons)-1?> more lessons.</p><?=$cta?></div>
</dialog>
<?php endforeach?>
</article>
