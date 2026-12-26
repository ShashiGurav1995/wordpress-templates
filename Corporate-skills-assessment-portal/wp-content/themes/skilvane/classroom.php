<?php
defined('ABSPATH')||exit;
$locked=$c['pro']&&!sv_pro();
$pct=sv_progress($c,$state);
$step=absint($_GET['step']??sv_next($c,$state));
if(!isset($c['lessons'][$step]))$step=0;
$lesson=$c['lessons'][$step];
$title=esc_html($c['title']);
$args=['course'=>$id];
?>
<a href="<?=$page==='course'?sv_link('catalog'):sv_link($id)?>" class="link back"><?=sv_icon('arrow-left',17)?> <?=$page==='course'?'Course catalog':$title?></a>
<?php if($page==='course'||$page==='lesson'):?>
<div class="classroom"><section class="panel pad">
<?php if($page==='course'):?>
<div class="cover <?=esc_attr($c['art'])?>"><img alt="" src="<?=sv_asset($c['art'].'.webp')?>"></div>
<p class="link"><?=esc_html($c['category'].' · '.$c['level'])?></p>
<h1><?=$title?></h1><p><?=esc_html($c['summary'])?></p>
<a class="btn" href="<?=$locked?sv_link('pricing'):sv_link('lesson',$args)?>"><?=$locked?'Unlock with Pro':($pct===100?'Review lessons':($pct?'Resume course':'Start course'))?> <?=sv_icon('arrow-right',18)?></a>
<?php else:?>
<p class="link">Lesson <?=$step+1?> of <?=count($c['lessons'])?></p>
<h1><?=esc_html($lesson[0])?></h1>
<div class="reading"><?=wpautop(esc_html($lesson[1]))?></div>
<div class="exercise"><h3><?=sv_icon('pencil-line')?> Try it yourself</h3><p><?=esc_html($lesson[2])?></p></div>
<form method="post"><?php sv_form('complete',$id);?><input type="hidden" name="lesson" value="<?=$step?>"><button class="btn"><?=in_array($step,$state['done'][$id]??[])?'Continue':'Complete lesson'?> <?=sv_icon('arrow-right',17)?></button></form>
<?php endif;?></section>
<div class="panel outline"><h3>Course outline</h3><p><?=$pct?>% complete</p><?php sv_bar($pct);
foreach($c['lessons'] as $i=>$l):?>
<a class="<?=$page==='lesson'&&$i===$step?'current':''?>" href="<?=$locked?sv_link('pricing'):sv_link('lesson',$args+['step'=>$i])?>"><?=$locked?sv_icon('lock',16):(in_array($i,$state['done'][$id]??[])?sv_icon('circle-check',17):($i+1).'.')?> <?=esc_html($l[0])?></a>
<?php endforeach;?>
<a class="link" href="<?=$locked?sv_link('pricing'):sv_link('quiz',$args)?>"><?=sv_icon('clipboard-check',18)?>Take assessment</a></div></div>
<?php else:
$result=$page==='results';
$answers=$state['answers'][$id]??[];
$score=count(array_filter(array_keys($c['quiz']),fn($i)=>($answers[$i]??0)===$c['quiz'][$i][4]));
?>
<div class="narrow"><h1><?=$result?'Assessment results':'Skill assessment'?></h1>
<p class="sub"><?=$title?> · <?=count($c['quiz'])?> questions · 66% to pass</p>
<?php if($result):?>
<section class="panel pad feedback"><h2><?=$score?> of <?=count($c['quiz'])?> correct · <?=round(100*$score/count($c['quiz']))>=66?'Passed':'Keep practicing'?></h2>
<p>Best score <?=$state['best'][$id]?>% · <?=$pct?>% of lessons completed</p>
<a class="btn" href="<?=sv_link($pct===100?'certificates':'lesson',$args)?>"><?=$pct===100?'Certificates':'Study lessons'?></a> <a class="btn light" href="<?=sv_link('quiz',$args)?>">Retake quiz</a></section>
<?php endif;?>
<form method="post"><?php sv_form('grade',$id);
foreach($c['quiz'] as $k=>$q):?>
<fieldset class="panel question"><legend><span><?=$k+1?>. <?=esc_html($q[0])?></span></legend>
<?php foreach([1,2,3] as $i):$picked=($answers[$k]??0)===$i;?>
<label class="<?=$result?($q[4]===$i?'correct':($picked?'incorrect':'')):''?>"><input type="radio" name="q[<?=$k?>]" value="<?=$i?>" <?=$result?('disabled '.($picked?'checked':'')):'required'?>><?=esc_html($q[$i])?><?=$result&&$q[4]===$i?sv_icon('check',16):''?></label>
<?php endforeach;if($result):?><p><?=esc_html($q[5])?></p><?php endif;?></fieldset>
<?php endforeach;if(!$result):?><button class="btn">Submit assessment <?=sv_icon('arrow-right',18)?></button><?php endif;?>
</form></div><?php endif;?>
