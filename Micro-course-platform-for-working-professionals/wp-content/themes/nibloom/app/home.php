<?php defined('ABSPATH') || exit;
$enrs=nb_enrollments($uid);
$going=[];$fin=[];
foreach($enrs as $e){$c=nb_get_course((int)nb_meta($e,'course'));if(!$c)continue;nb_meta($e,'finished')?$fin[]=[$e,$c]:$going[]=[$e,$c];}
$resume=$going[0]??null;
$week=nb_week($uid);
$goal=nb_goal($uid);
$wk=array_sum($week);
$streak=nb_streak($uid);
$assigned=$team?nb_assigned_to($team,$uid):[];
uasort($assigned,fn($a,$b)=>strcmp($a['due'],$b['due']));
$hours=nb_hours_for($uid,'learner');
$taken=array_map(fn($e)=>(int)nb_meta($e,'course'),$enrs);
$suggest=array_values(array_filter(nb_public_courses(),fn($c)=>!in_array($c->ID,$taken,true) && (int)$c->post_author!==$uid));
$topics=array_map(fn($x)=>nb_topic($x[1]),array_merge($going,$fin));
usort($suggest,fn($a,$b)=>(in_array(nb_topic($b),$topics,true)<=>in_array(nb_topic($a),$topics,true)) ?: (nb_is_free($b)<=>nb_is_free($a)) ?: nb_learner_count($b)<=>nb_learner_count($a));
$hour=(int)nb_now()->format('G');
?>
<div class="page-head">
    <div><p class="muted"><?=esc_html(nb_now()->format('l, F j'))?></p><h1 class="h-app">Good <?=$hour<12?'morning':($hour<18?'afternoon':'evening')?>, <?=esc_html(nb_first_name($uid))?></h1></div>
    <a class="btn ghost" href="<?=esc_url(nb_url('courses'))?>"><?=nbt_icon('library',18)?>Browse courses</a>
</div>
<div class="dash">
    <div class="dash-main">
        <?php if($resume):[$e,$c]=$resume;$next=nb_next_lesson($e,$c);$ls=nb_lessons($c);?>
        <section class="resume" style="--c:<?=esc_attr(nbt_topic_color(nb_topic($c)))?>">
            <?=nbt_cover($c,'cover')?>
            <div class="resume-body">
                <p class="kicker">Pick up where you left off</p>
                <h2><?=esc_html(nb_name($c->ID))?></h2>
                <?php if($next):?><p class="resume-next"><?=nbt_type_chip($next)?><span>Next: <b><?=esc_html(nb_name($next->ID))?></b> · <?=(int)nb_meta($next,'minutes')?> min</span></p><?php endif?>
                <div class="resume-foot">
                    <a class="btn bloom" href="<?=esc_url(nb_learn_url($c,$next))?>"><?=nbt_icon('play',18)?>Resume</a>
                    <span class="muted"><?=count(array_intersect(nb_done($e),array_map(fn($l)=>$l->ID,$ls)))?> of <?=count($ls)?> lessons</span>
                </div>
            </div>
            <div class="resume-bloom"><?=nbt_bloom(count(nb_done($e)),count($ls),110,nbt_topic_color(nb_topic($c)))?></div>
        </section>
        <?php else:?>
        <section class="empty-start">
            <?=nbt_bloom(0,6,90,'#E8457A',false)?>
            <div><h2 class="h-sub"><?=$fin?'Ready for the next one?':'Start your first course'?></h2><p class="muted">Free courses below take under an hour, with a certificate at the end.</p></div>
        </section>
        <?php endif?>

        <?php if($assigned):?>
        <section class="panel">
            <div class="panel-head"><h2 class="h-sub"><?=nbt_icon('building-2',19)?>Assigned by <?=esc_html(nb_name($team))?></h2></div>
            <ul class="assigned">
                <?php foreach($assigned as $a):$c=nb_get_course((int)$a['course']);if(!$c)continue;$e=nb_enrollment($uid,$c);$p=nb_progress($e,$c);$days=nb_days_until($a['due']);
                $st=$e && nb_meta($e,'finished')?'done':($days<0?'late':($p?'going':'new'));?>
                <li class="as-<?=$st?>">
                    <span class="dot" style="--c:<?=esc_attr(nbt_topic_color(nb_topic($c)))?>"></span>
                    <a href="<?=esc_url(nb_learn_url($c,$e?nb_next_lesson($e,$c):0))?>"><b><?=esc_html(nb_name($c->ID))?></b><small><?=esc_html(nb_minutes_label(nb_course_minutes($c)))?></small></a>
                    <span class="bar"><i style="--p:<?=$p?>%"></i></span>
                    <em><?=match($st){'done'=>'Finished','late'=>'Overdue by '.abs($days).' day'.(abs($days)===1?'':'s'),default=>'Due '.nb_when($days)}?></em>
                </li>
                <?php endforeach?>
            </ul>
        </section>
        <?php endif?>

        <?php if(count($going)>($resume?1:0)):?>
        <section class="panel">
            <div class="panel-head"><h2 class="h-sub">In progress</h2></div>
            <div class="mini-list">
                <?php foreach(array_slice($going,$resume?1:0) as [$e,$c]):$ls=nb_lessons($c);$next=nb_next_lesson($e,$c);?>
                <a class="mini" href="<?=esc_url(nb_learn_url($c,$next))?>">
                    <?=nbt_bloom(count(nb_done($e)),count($ls),48,nbt_topic_color(nb_topic($c)),false)?>
                    <span><b><?=esc_html(nb_name($c->ID))?></b><small>Next: <?=esc_html($next?nb_name($next->ID):'')?> · <?=esc_html(nb_access_label($uid,$c))?></small></span>
                    <em><?=nb_progress($e,$c)?>%</em>
                </a>
                <?php endforeach?>
            </div>
        </section>
        <?php endif?>

        <?php if($fin):?>
        <section class="panel">
            <div class="panel-head"><h2 class="h-sub">Finished</h2><a href="<?=esc_url(nb_app_url('certificates'))?>">All certificates</a></div>
            <div class="mini-list">
                <?php foreach($fin as [$e,$c]):?>
                <div class="mini">
                    <?=nbt_bloom(1,1,48,nbt_topic_color(nb_topic($c)),false)?>
                    <span><b><?=esc_html(nb_name($c->ID))?></b><small>Finished <?=esc_html(nb_date_label(nb_meta($e,'finished')))?></small></span>
                    <?php if(nb_meta($e,'cert')):?><a class="btn ghost sm" href="<?=esc_url(nb_cert_url(nb_meta($e,'cert')))?>"><?=nbt_icon('award',16)?>Certificate</a><?php endif?>
                </div>
                <?php endforeach?>
            </div>
        </section>
        <?php endif?>

        <section class="panel">
            <div class="panel-head"><h2 class="h-sub"><?=$enrs?'Suggested for you':'Good first courses'?></h2><a href="<?=esc_url(nb_url('courses'))?>">See all</a></div>
            <div class="cgrid three"><?php foreach(array_slice($suggest,0,3) as $c)echo nbt_course_card($c)?></div>
        </section>
    </div>
    <aside class="dash-side">
        <section class="panel week" data-reveal>
            <div class="streak<?=$streak?' lit':''?>"><span class="flame"><?=nbt_icon('flame',26)?></span><span><b data-count="<?=$streak?>"><?=$streak?></b> day streak</span></div>
            <p class="muted small"><?=$streak?(empty(nb_days($uid)[nb_today()])?'Finish a lesson today to keep it going.':'You learned today. See you tomorrow.'):'Finish a lesson today to start a streak.'?></p>
            <div class="goal">
                <div class="goal-top"><b><?=$wk?> of <?=$goal?> min</b><span>this week</span></div>
                <span class="bar big"><i style="--p:<?=min(100,(int)round($wk/max(1,$goal)*100))?>%"></i></span>
            </div>
            <div class="days" role="img" aria-label="Minutes learned each day this week">
                <?php $max=max(10,max($week));foreach($week as $d=>$m):?>
                <span class="day<?=$d===nb_today()?' today':''?>"><i style="--h:<?=round($m/$max*100)?>%"><?php if($m):?><em><?=$m?></em><?php endif?></i><small><?=esc_html(nb_date_label($d,'D')[0])?></small></span>
                <?php endforeach?>
            </div>
            <a class="small" href="<?=esc_url(nb_app_url('account'))?>#profile">Change weekly goal</a>
        </section>
        <section class="panel">
            <div class="panel-head"><h2 class="h-sub small"><?=nbt_icon('calendar-clock',18)?>Office hours</h2><a href="<?=esc_url(nb_app_url('hours'))?>"><?=$hours?'All':'Book'?></a></div>
            <?php if($hours):foreach(array_slice($hours,0,2) as $h):?>
            <div class="hour-mini"><span class="cal-chip"><b><?=esc_html(nb_date_label(nb_meta($h,'date'),'j'))?></b><small><?=esc_html(nb_date_label(nb_meta($h,'date'),'M'))?></small></span><span><b><?=esc_html(nb_time_label(nb_meta($h,'time')))?> with <?=esc_html(nb_user_name((int)nb_meta($h,'instructor')))?></b><small><?=esc_html(nb_name((int)nb_meta($h,'course')))?></small></span></div>
            <?php endforeach;elseif(nb_pass($uid)):?><p class="muted small">Book a <?=NB_HOUR_MINUTES?>-minute call with the instructor of a course you're taking. <?=max(0,NB_HOUR_LIMIT-nb_hours_this_month($uid))?> left this month.</p>
            <?php else:?><p class="muted small">Office hours with instructors come with Plus and Teams.</p><?php endif?>
        </section>
        <?php if($fin):$last=$fin[0];?>
        <section class="panel cert-mini">
            <span class="cm-seal"><?=nbt_mark(30)?></span>
            <p class="small">Latest certificate</p><b><?=esc_html(nb_name($last[1]->ID))?></b>
            <?php if(nb_meta($last[0],'cert')):?><a href="<?=esc_url(nb_cert_url(nb_meta($last[0],'cert')))?>">View and share<?=nbt_icon('arrow-right',15)?></a><?php endif?>
        </section>
        <?php endif?>
    </aside>
</div>
