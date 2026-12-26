<?php
defined('ABSPATH')||exit;
$goal=$state['goal']??5;$weekly=sv_count($state);
if($page==='dashboard'&&$courses):
 $focus=$courses[$state['last']??0]??reset($courses);
 $pct=sv_progress($focus,$state);
 $fid=$focus['id'];
 $recommended=array_filter($courses,fn($item)=>$item['id']!==$fid);
 uasort($recommended,fn($a,$b)=>isset($started[$a['id']])<=>isset($started[$b['id']]));
?>
<div class="heading"><h1>Welcome<?=$uid&&!$started?'':' back'?>, <?=esc_html($first)?>! <span class="wave">👋</span></h1>
<span class="date"><?=sv_icon('calendar-days',18)?><?=wp_date('l, F j, Y')?></span></div>
<div class="overview">
<section class="hero <?=$focus['art']==='analytics'?'':'alternate'?>">
<div class="orbits"></div>
<img src="<?=sv_asset($focus['art'].'.webp')?>" alt="">
<div class="lead">
<div class="kicker"><?=sv_icon('circle-play',18)?><?=$pct?'Continue learning':'Start learning'?></div>
<h2><?=esc_html($focus['title'])?></h2>
<div class="numbers"><span><?=count($state['done'][$fid]??[])?> of <?=count($focus['lessons'])?> lessons</span><b><?=$pct?>%</b></div>
<?php sv_bar($pct);?>
<a class="btn white" href="<?=sv_link($pct===100?'quiz':'lesson',['course'=>$fid,'step'=>sv_next($focus,$state)])?>"><?=$pct===100?'Take assessment':($pct?'Resume lesson':'Start lesson')?> <?=sv_icon('arrow-right',18)?></a>
</div></section>
<section class="panel weekly">
<div class="between"><h2>Weekly goal</h2><a href="<?=sv_link('account')?>" aria-label="Edit weekly goal"><?=sv_icon('pencil-line',17)?></a></div>
<div class="ring"><svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="53"/><circle cx="60" cy="60" r="53" pathLength="100" stroke-dasharray="<?=min(100,$weekly*100/$goal)?> 100"/></svg>
<div><strong><?=$weekly?></strong> / <?=$goal?><small>Lessons</small></div></div>
<span class="encourage"><?=sv_icon('flame',18)?><?=$weekly>=$goal?'Goal reached!':($goal-$weekly).' lesson'.($goal-$weekly===1?'':'s').' to go!'?></span>
</section></div>
<?php if($recommended):?>
<div class="sectionhead"><h2>Recommended for you</h2><a class="link" href="<?=sv_link('catalog')?>">View all <?=sv_icon('arrow-right',18)?></a></div>
<?php sv_cards(array_slice($recommended,0,3,true),$state);endif;?>
<div class="sectionhead"><h2>Skill assessments</h2><a class="link" href="<?=sv_link('assessments')?>">View all <?=sv_icon('arrow-right',18)?></a></div>
<?php sv_rows(array_slice($courses,0,3,true),$state,true);
elseif($page==='catalog'||$page==='dashboard'):
 $cat=sanitize_text_field($_GET['topic']??'');
 $filtered=array_filter($courses,fn($x)=>(!$cat||$x['category']===$cat)&&(!$query||stripos(implode(' ',[$x['title'],$x['category'],$x['summary'],'assessment quiz']),$query)!==false));?>
<h1>Course catalog</h1><p class="sub"><?=$query?'Search results for “'.esc_html($query).'”':'Build a workplace skill or jump straight to an assessment.'?></p>
<div class="filters"><?php foreach(array_merge([''],array_unique(array_column($courses,'category'))) as $topic):?><a class="<?=$topic===$cat?'selected':''?>" href="<?=sv_link('catalog',array_filter(['topic'=>$topic,'find'=>$query]))?>"><?=esc_html($topic?:'All courses')?></a><?php endforeach;?></div>
<?php sv_cards($filtered,$state);
elseif($page==='learning'||$page==='saved'):?>
<h1><?=SV_PAGES[$page]?></h1><p class="sub"><?=$page==='learning'?'Resume a lesson or review a course you’ve started.':'Your bookmarked courses in one place.'?></p>
<?php sv_cards($page==='learning'?$started:array_filter($courses,fn($c)=>!empty($state['saved'][$c['id']])),$state,$page==='learning');
elseif($page==='assessments'):?>
<h1>Assessments</h1><p class="sub">Test your skills before or after a course. Retake any quiz to improve your best score.</p>
<?php sv_rows($courses,$state,true);
elseif($page==='progress'):?>
<h1>My progress</h1><p class="sub">Track your lessons and best assessment scores.</p>
<div class="stats"><?php foreach(['Weekly lessons'=>$weekly.' / '.$goal,'Courses started'=>count($started),'Certificates'=>count($earned)] as $label=>$val):?><div class="panel pad"><h2><?=$val?></h2><?=$label?></div><?php endforeach;?></div>
<?php if($started)sv_rows($started,$state);else sv_cards([],$state);
elseif($page==='certificates'):?>
<h1>Certificates</h1><p class="sub">Finish all lessons and score at least 66% on a course assessment to earn a certificate.</p>
<?php if(!$uid):?><div class="panel pad"><h2>Create your learner account</h2><p>Certificates are issued for lessons and assessments completed while signed in.</p><a class="btn" href="<?=sv_link('register')?>">Create account</a></div>
<?php elseif(!$earned):?><a class="btn" href="<?=sv_link('learning')?>">My learning</a>
<?php else: foreach($earned as $item):?>
<section class="panel certificate"><img width="140" src="<?=sv_asset('award.webp')?>" alt=""><h2>Certificate of completion</h2><p>Skilvane recognizes</p><h1><?=esc_html($name)?></h1><p>for completing <?=esc_html($item['title'])?> with a best score of <?=$state['best'][$item['id']]?>%.</p><button class="btn print">Print certificate</button></section>
<?php endforeach;endif;endif;?>
