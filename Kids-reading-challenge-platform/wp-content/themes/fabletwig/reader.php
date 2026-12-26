<?php
defined('ABSPATH')||exit;
$locked=$c['pro']&&!ftw_pro();
$args=['course'=>$id];$title=esc_html($c['title']);$progress=ftw_progress($c,$s);
$back=$page==='story'?twig_link('library'):twig_link($id);
$step=absint($_GET['step']??ftw_next($c,$s));
if(!isset($c['lessons'][$step]))$step=0;
$n=count($c['lessons']);$lesson=$c['lessons'][$step];?>
<a class="link back" href="<?=$back?>"><?=twig_icon('arrow-left')?><?=$page==='story'?'Story Library':$title?></a>
<?php if($page==='story'):?>
<section class="book box">
<img src="<?=twig_cover($c)?>" alt="">
<div><span class="chip"><?=esc_html($c['category'])?> · <?=esc_html($c['level'])?> · <?=twig_minutes($c)?> min</span>
<h1><?=$title?></h1><p><?=esc_html($c['summary'])?></p>
<a class="btn" href="<?=twig_read_link($c,$s)?>"><?=twig_icon($locked?'lock':'book-open')?><?=$locked?'See family plans':($progress===100?'Read again':($progress?'Continue reading':'Start reading'))?></a></div>
</section>
<div class="sectionhead"><h2>Reading course</h2><b><?=$progress?>% read</b></div>
<section class="box log">
<?php foreach($c['lessons'] as $i=>$row):?>
<a href="<?=$locked?twig_link('pricing'):twig_link('read',$args+['step'=>$i])?>"><?=twig_icon($locked?'lock':(in_array($i,$s['done'][$id]??[])?'circle-check':'book-open'))?><span>Chapter <?=$i+1?> · <?=esc_html($row[0])?></span><?=twig_icon('chevron-right')?></a>
<?php endforeach;?>
<?php if($progress===100&&!$locked):?><a href="<?=twig_link('quiz',$args)?>"><?=twig_icon('lightbulb')?><span>Story quiz</span><?=twig_icon('arrow-right')?></a>
<?php if(isset($s['answers'][$id])):?><a href="<?=twig_link('results',$args)?>">Review answers · Best score <?=$s['best'][$id]?>% <?=twig_icon('arrow-right')?></a><?php endif;?>
<?php else:?><p><?=twig_icon('lock',16)?> Finish every chapter to unlock the story quiz.</p><?php endif;?></section>
<?php elseif($page==='read'):?>
<section class="reader box">
<div class="illustration"><img alt="" src="<?=twig_cover($c)?>"></div>
<div class="storytext">
<div class="line"><b>Chapter <?=$step+1?> of <?=$n?></b><button id="resize" aria-label="Change text size">Aa</button><button hidden id="listen"><?=twig_icon('volume-2')?> <span>Listen</span></button></div>
<h1><?=esc_html($lesson[0])?></h1>
<div class="copy"><?=wpautop(esc_html($lesson[1]))?></div>
<div class="prompt"><?=twig_icon('lightbulb',24)?><?=esc_html($lesson[2])?></div>
<form method="post"><?php twig_form('complete',$id);?><input type="hidden" name="lesson" value="<?=$step?>">
<?php if($step):?><a class="link" href="<?=twig_link('read',$args+['step'=>$step-1])?>"><?=twig_icon('arrow-left')?>Back</a><?php endif;?>
<button class="btn"><?=$step+1<$n?'Next chapter':(count(array_unique(array_merge($s['done'][$id]??[],[$step])))>=$n?'Take quiz':'Finish earlier chapters')?><?=twig_icon('arrow-right')?></button></form>
</div></section>
<?php else:
$result=$page==='results';$answers=$s['answers'][$id]??[];
$score=count(array_filter(array_keys($c['quiz']),fn($k)=>($answers[$k]??null)===$c['quiz'][$k][4]));$total=count($c['quiz']);?>
<div class="narrow"><h1><?=$result?'Quiz results':'Story quiz'?></h1>
<?php if($result):?>
<section class="box feedback <?=round($score*100/$total)>=66?'win':''?>"><?=twig_icon('star',53)?>
<h2><?=$score?> out of <?=$total?> correct!</h2>
<p><?=ftw_pass($c,$s)?'Story badge earned!':'Try again to earn your story badge.'?> Best score <?=$s['best'][$id]?>%.</p>
<a class="btn" href="<?=twig_link('badges')?>">My badges</a> <a class="btn light" href="<?=twig_link('quiz',$args)?>">Try again</a>
</section>
<?php else:?><p class="sub">Choose one answer for each question. You can try again anytime.</p><?php endif;?>
<form method="post"><?php twig_form('grade',$id);
foreach($c['quiz'] as $k=>$q):?>
<fieldset class="box question"><legend><span><?=$k+1?>. <?=esc_html($q[0])?></span></legend>
<?php foreach([1,2,3] as $i):$picked=($answers[$k]??0)===$i;?>
<label class="<?=$result?($q[4]===$i?'correct':($picked?'incorrect':'')):''?>"><input type="radio" name="q[<?=$k?>]" value="<?=$i?>" <?=$result?('disabled '.($picked?'checked':'')):'required'?>><?=esc_html($q[$i])?><?=$result&&$q[4]===$i?twig_icon('check',19):''?></label>
<?php endforeach;if($result):?><p><?=esc_html($q[5])?></p><?php endif;?></fieldset>
<?php endforeach;if(!$result):?><button class="btn">Check my answers <?=twig_icon('arrow-right')?></button><?php else:?><a class="btn" href="<?=twig_link('library')?>">Pick a new story <?=twig_icon('arrow-right')?></a><?php endif;?>
</form></div><?php endif;?>
