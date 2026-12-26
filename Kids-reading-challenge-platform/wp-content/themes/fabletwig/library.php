<?php
defined('ABSPATH')||exit;
$topics=[''=>'layout-grid','Adventure'=>'mountain','Animals'=>'paw-print','Fantasy'=>'wand-sparkles','Science'=>'flask-conical'];
foreach($courses as $item)$topics[$item['category']]??='book-open';
$topic=sanitize_text_field(wp_unslash($_GET['topic']??''));
$find=sanitize_text_field(wp_unslash($_GET['find']??''));
$found=array_filter($courses,fn($item)=>!$find||stripos($item['title'].' '.$item['summary'].' '.$item['category'],$find)!==false);
$list=array_filter($found,fn($item)=>!$topic||$topic===$item['category']);
$shown=$page==='home'?array_slice($list,0,4,true):$list;
if($page==='home'):?>
<section class="hero">
<div class="sky" aria-hidden="true"></div>
<div class="glints" aria-hidden="true"><i>✦</i><i>✦</i><i>✦</i></div>
<div class="intro">
<a class="tag" href="<?=twig_link('challenges')?>"><?=twig_icon('trophy',19)?>Weekly Challenge</a>
<h1>Forest Reading Quest</h1>
<p><?=$count>=5?'You earned the Forest Explorer badge!':'Read 5 stories to earn the Forest Explorer badge!'?></p>
<div class="track"><?php twig_meter($count,5);?><b><?=min(5,$count)?> / 5 stories</b></div>
<a class="btn" href="<?=$count>=5?twig_link('badges'):twig_read_link($next,$s)?>"><?=twig_icon($count>=5?'award':'book-open',22)?><?=$count>=5?'See my badges':($count?'Continue reading':'Start reading')?><?=twig_icon('arrow-right',20)?></a>
</div></section>
<?php endif;
if(in_array($page,['home','library'])):?>
<section id="stories">
<div class="sectionhead">
<?php if($page==='home'):?><h2>Explore stories</h2><a class="link" href="<?=twig_link('library')?>">View all stories <?=twig_icon('arrow-right',19)?></a>
<?php else:?><h1>Story Library</h1><form class="search" action="<?=twig_link('library')?>"><?=twig_icon('search')?><input type="search" name="find" placeholder="Find a story" aria-label="Search stories" value="<?=esc_attr($find)?>"><button aria-label="Search"><?=twig_icon('arrow-right')?></button></form><?php endif;?>
</div>
<div class="filters" role="group" aria-label="Story topics">
<?php foreach($topics as $key=>$icon):?><a data-topic="<?=esc_attr($key)?>" href="<?=twig_link($page==='home'?'':'library',array_filter(['topic'=>$key,'find'=>$find]))?>#stories" <?=$key===$topic?'aria-current="true"':''?>><?=twig_icon($icon,18)?><?=esc_html($key?:'All stories')?></a><?php endforeach;?>
<a class="favs" href="<?=twig_link('favorites')?>"><?=twig_icon('heart',18)?>Favorites</a></div>
<div class="results" aria-live="polite"><?php twig_grid($shown,$s);?></div>
<template id="more"><?php foreach(array_diff_key($found,$shown) as $item)twig_card($item,$s);?></template>
</section>
<?php if($page==='home'):?>
<section class="strip"><?=twig_icon('award',48)?><div><h2>Your reading journey</h2><p><?=count($finished)?> stories read · <?=count($passed)?> story badges · <?=ftw_stars($s)?> stars</p></div><a class="btn light" href="<?=twig_link('progress')?>">My progress <?=twig_icon('arrow-right')?></a></section>
<?php endif;
elseif($page==='favorites'):?>
<h1>My favorites</h1><p class="sub">Tap the heart on any story to keep it here.</p>
<?php twig_grid(array_filter($courses,fn($item)=>!empty($s['saved'][$item['id']])),$s);
elseif($page==='progress'):?>
<h1>Reading progress</h1><p class="sub"><?=esc_html($name)?>’s reading log<?=$uid?'':' · Guest preview with sample progress'?></p>
<div class="scores"><?php foreach([['book-open',count($finished),'Stories read'],['award',count($passed),'Story badges'],['star',ftw_stars($s),'Stars earned'],['fire',ftw_streak($s),'Day streak']] as [$icon,$n,$label]):?><div class="box"><?=twig_icon($icon,32)?><h2><?=$n?></h2><?=$label?></div><?php endforeach;?></div>
<p>Each new story earns 30 stars. A perfect quiz earns 10 more. Your best score counts.</p>
<div class="box log">
<?php foreach($courses as $key=>$item):$score=isset($s['best'][$key]);?>
<a href="<?=$score?twig_link('results',['course'=>$key]):twig_link($key)?>"><img src="<?=twig_cover($item)?>" alt=""><span><b><?=esc_html($item['title'])?></b><small><?=ftw_progress($item,$s)?>% read · <?=$score?'Best quiz '.$s['best'][$key].'%':'Quiz pending'?></small></span><?=twig_icon('chevron-right')?></a>
<?php endforeach;?></div>
<?php elseif($page==='challenges'):?>
<h1>Reading challenges</h1><p class="sub">A new week starts on Monday. Read all chapters during the week to count a story once. Old favorites count too!</p>
<div class="quests">
<?php foreach([['trees','Forest Reading Quest','Read 5 stories this week.',$count,5],['fire','Reading streak','Finish a chapter or quiz on 3 days in a row.',ftw_streak($s),3],['star','Star collector','Collect 160 stars across your stories.',ftw_stars($s),160]] as [$icon,$title,$desc,$n,$total]):?>
<section class="box"><?=twig_icon($icon,40)?><h2><?=$title?></h2><p><?=$desc?></p><?php twig_meter($n,$total);?><b><?=$n?> / <?=$total?> <?=$n>=$total?'· Complete':''?></b></section>
<?php endforeach;?></div>
<div class="sectionhead"><h2>Next on your quest</h2></div><?php twig_grid(array_slice($available?:$courses,0,4,true),$s);
elseif($page==='badges'):?>
<h1>My Badges</h1><p class="sub">Finish a story and score 66% or more on its quiz to earn a story badge.</p>
<div class="badges">
<div class="box <?=empty($s['forest'])?'locked':''?>"><div class="coin"><?=twig_icon('trees',52)?></div><h3>Forest Explorer</h3><p><?=empty($s['forest'])?'Read five stories in a week':'Earned!'?></p><a class="link" href="<?=twig_link('challenges')?>">Weekly challenge</a></div>
<?php foreach($courses as $key=>$item):?>
<a class="box <?=isset($passed[$key])?'':'locked'?>" href="<?=twig_link($key)?>"><div class="coin"><img src="<?=twig_cover($item)?>" alt=""></div><h3><?=esc_html($item['title'])?></h3><p><?=isset($passed[$key])?'Earned!':'Read & take quiz'?></p></a>
<?php endforeach;?></div>
<?php endif;?>
