<?php defined('ABSPATH') || exit;
function pip_card($c,$progress=false){
    $s=pip_stats($c);
    $count=count($c['lessons']);
    $free=count(array_filter($c['lessons'],fn($lesson)=>!$lesson['plus']));
    $args=['language'=>$c['slug']];
    $dest='course';
    if($progress&&$s['next']!==null&&pip_access($c,$s['next'])){
        $dest='lesson'; $args['unit']=$s['next']+1;
    }
?>
<a class="course-card panel" data-match="<?=esc_attr($c['name'].' '.$c['native'].' '.$c['region'])?>" href="<?=esc_url(pip_url($dest,$args))?>">
<div class="picture"><?php pip_cover($c);?></div>
<div class="card-copy"><div class="row"><h3><?=esc_html($c['name'])?></h3><span lang="<?=esc_attr($c['lang'])?>"><?=esc_html($c['native'])?></span></div>
<?php if($progress): ?><progress value="<?=$s['done']?>" max="<?=$count?>"></progress>
<div class="row"><small><?=$s['done']?> of <?=$count?> complete</small><b><?=$dest==='lesson'?'Continue':'Review course'?> →</b></div>
<?php else: ?><p><?=esc_html($c['region'])?></p><div class="row"><small><?=$count?> lessons · <?=$free?> free</small><?php pip_icon('arrow-right');?></div><?php endif;?></div>
</a>
<?php }
if($view==='courses'): ?>
<section class="wrap section center">
<div class="eyebrow">Course catalogue</div><h1>Choose your language</h1><p>Start with a free lesson. No previous experience needed.</p>
<label class="search"><?php pip_icon('search');?><input id="search" type="search" aria-label="Find a language or region" placeholder="Search by language or region"></label>
<div class="grid"><?php foreach($catalog as $c)pip_card($c);?></div>
<p id="no-results" hidden>No courses match that search. Try another language or region.</p>
<?php pip_link('compare','Compare languages','link',[],true);?>
</section>
<?php elseif($view==='compare'): ?>
<section class="wrap section center"><div class="eyebrow">Course comparison</div><h1>How do you say hello?</h1><p>Compare scripts and listen to the first phrase in each course.</p>
<div class="compare panel"><?php foreach($catalog as $c):$word=$c['lessons'][0]['words'][0];?>
<div class="row"><div class="intro"><?php pip_cover($c);?><div><h3><?=esc_html($c['name'])?></h3><small><?=esc_html($c['region'])?></small></div></div>
<div><strong lang="<?=esc_attr($c['lang'])?>"><?=esc_html($word['term'])?></strong><small><?=esc_html($word['sound'])?></small></div>
<?php pip_speaker($c,$word); pip_link('course','View course','link',['language'=>$c['slug']],true);?></div>
<?php endforeach;?></div></section>
<?php elseif($view==='course'):
$c=pip_current();$s=pip_stats($c);$args=['language'=>$c['slug']];
$next=$s['next']??0;?>
<section class="wrap section study"><a class="back" href="<?=esc_url(pip_url('courses'))?>"><?php pip_icon('arrow-left');?> All courses</a>
<div class="course-top panel"><div class="picture"><?php pip_cover($c);?></div><div>
<div class="eyebrow"><?=esc_html($c['region'])?></div>
<h1><?=esc_html($c['name'])?> <span lang="<?=esc_attr($c['lang'])?>"><?=esc_html($c['native'])?></span></h1><p><?=esc_html($c['desc'])?></p>
<?php if(pip_access($c,$next))pip_link('lesson',$s['next']===null?'Review lessons':($s['started']?'Continue learning':'Start free lesson'),'button',$args+['unit'=>$next+1],true);
else pip_link('pricing','Explore Plus','button',[],true);?></div></div>
<div class="row section-top"><h2>Course lessons</h2><span><?=$s['done']?> / <?=count($c['lessons'])?> complete</span></div>
<?php foreach($c['lessons'] as $i=>$l):
$score=pip_score($c,$i);$open=pip_access($c,$i);?>
<a class="panel row unit" href="<?=esc_url($open?pip_url('lesson',$args+['unit'=>$i+1]):pip_url('pricing'))?>">
<span class="tile"><?=$score>=2?pip_icon('check'):$i+1?></span><div><h3><?=esc_html($l['title'])?></h3><small>3 phrases · Quiz<?=$score>=0?' · Best '.$score.'/3':''?></small></div>
<?php if($l['plus']):?><b class="badge">Plus</b><?php endif;pip_icon($open?'chevron-right':'lock-keyhole');?></a>
<?php endforeach;?></section>
<?php elseif($view==='lesson'):
$c=pip_current();$i=pip_unit();$lesson=$c['lessons'][$i];$args=['language'=>$c['slug']];
$next=$i+1;?>
<section class="wrap section study lesson"><a class="back" href="<?=esc_url(pip_url('course',$args))?>"><?php pip_icon('arrow-left');?> <?=esc_html($c['name'])?> course</a>
<?php if(!pip_access($c,$i)):?>
<div class="panel center"><h1>Plus lesson</h1><p>Unlock this lesson with Bolipip Plus.</p><?php pip_link('pricing','View pricing','button');?></div>
<?php else:?>
<div class="center"><div class="eyebrow"><?=esc_html($c['name'])?> · Lesson <?=$i+1?> of <?=count($c['lessons'])?></div><h1><?=esc_html($lesson['title'])?></h1></div>
<div id="study"><p><?=esc_html($lesson['tip'])?></p>
<div class="cards"><?php foreach($lesson['words'] as $w): ?>
<div class="panel word"><?php pip_speaker($c,$w);?><h3 lang="<?=esc_attr($c['lang'])?>"><?=esc_html($w['term'])?></h3>
<p><?=esc_html($w['sound'])?></p><strong><?=esc_html($w['meaning'])?></strong></div>
<?php endforeach;?></div><button class="button" id="take">Take the quiz <?php pip_icon('arrow-right');?></button>
<?php if(pip_score($c,$i)>=0):?><p>Your best score is <?=pip_score($c,$i)?>/3</p><?php endif;?></div>
<form id="quiz" hidden>
<input type="hidden" name="language" value="<?=esc_attr($c['slug'])?>"><input type="hidden" name="unit" value="<?=$i+1?>">
<?php $order=[0,1,2];shuffle($order);foreach($order as $j):
$w=$lesson['words'][$j];$choices=array_column($lesson['words'],'meaning');shuffle($choices);?>
<fieldset class="panel"><legend>What does <span lang="<?=esc_attr($c['lang'])?>"><?=esc_html($w['term'])?></span> mean?</legend>
<?php foreach($choices as $choice):?>
<label><input type="radio" name="answer_<?=$j?>" value="<?=esc_attr($choice)?>" required> <?=esc_html($choice)?></label>
<?php endforeach;?><p data-feedback="<?=$j?>"></p></fieldset>
<?php endforeach;?>
<p class="error" role="alert"></p><div class="actions"><button class="button" type="submit">Check answers</button><button type="button" class="link" id="review">Review phrases</button></div></form>
<div class="panel center" id="result" hidden><h2 tabindex="-1"></h2><p id="result-copy"></p>
<div class="actions"><button class="button outline" id="retry">Try again</button>
<?php if(isset($c['lessons'][$next]))pip_link('lesson','Next lesson','button next',$args+['unit'=>$next+1],true);
else pip_link('course','Course overview','button next',$args,true);?></div>
<?php if(!$logged): ?><p><?php pip_link('signup','Sign up to save this score','link',['next'=>'my-learning']);?></p>
<?php else:pip_link('my-learning','View my progress','link');endif;?></div>
<?php endif;?></section>
<?php else:
$user=wp_get_current_user();
if(isset($_GET['checkout']))pip_reconcile($user->ID);
$started=[];$completed=0;$points=0;
foreach($catalog as $c){
    $s=pip_stats($c);if($s['started'])$started[]=$c;
    $completed+=$s['done'];$points+=$s['points'];
}?>
<section class="wrap section learning">
<div class="eyebrow">My learning</div><h1>Welcome, <?=esc_html($user->display_name)?>!</h1>
<div class="cards metrics">
<?php foreach([['book-open',count($started),'Courses started'],['circle-check',$completed,'Lessons complete'],['star',$points,'Best-score points']] as [$icon,$value,$label]):?>
<div class="panel"><div class="tile"><?php pip_icon($icon);?></div><div><h2><?=$value?></h2><?=$label?></div></div>
<?php endforeach;?></div>
<div class="row section-top"><h2>My courses</h2><?php pip_link('courses','Browse courses','link',[],true);?></div>
<?php if(!$started):?><div class="panel center"><h3>Let’s get started</h3><p>Finish a quiz to see your progress here.</p><?php pip_link('courses','Find a course','button');?></div>
<?php else:?><div class="grid"><?php foreach($started as $c)pip_card($c,true);?></div><?php endif;?>
<div class="panel row membership"><h3><?=pip_plus()?(pip_paid($user->ID)?'Bolipip Plus':'Plus preview'):'Free learner'?></h3>
<?php if(pip_billing()&&get_user_meta($user->ID,'pip_checkout',true)):?><button class="link" data-payment="check">Check payment</button><?php endif;?>
<?php pip_link('pricing','View plan','link',[],true);?></div>
</section><?php endif;?>
