<?php
defined('ABSPATH')||exit;
$sample=current(array_filter($all,fn($c)=>!$c['plus']&&$c['items']));
?>
<section class="hero"><div class="wrap hero-grid">
<div class="intro">
<h1>Practice smarter.<br><span>Score higher.<svg aria-hidden="true" viewBox="0 0 300 28" preserveAspectRatio="none"><path d="M4 22Q124 -3 296 11Q148 7 73 26" stroke="#ffcd36" stroke-width="7" stroke-linecap="round" stroke-linejoin="round" fill="#ffcd36"/></svg></span></h1>
<p>Get exam-ready with targeted practice questions, step-by-step explanations, and progress you can track.</p>
<div class="actions"><a class="btn" href="<?=pk_url('question-bank')?>">Start practicing <?=pk_icon('arrow-right',21)?></a><a class="btn white" href="<?=pk_url('courses')?>"><?=pk_icon('book-open')?> Browse courses</a></div>
<div class="benefits"><span><?=pk_icon('check',16)?>Free to start</span><span><?=pk_icon('check',16)?>No credit card required</span></div>
</div>
<div class="stage">
<div class="note">Try a question!<svg viewBox="0 0 78 49"><path d="M3 7Q62 -3 61 43M49 32l13 12 11-16" stroke="currentColor" fill="none" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
<svg aria-hidden="true" class="burst" viewBox="0 0 70 70"><path d="M26 4Q34 32 65 23Q35 36 46 66Q30 38 4 49Q33 33 26 4Z" stroke="#14162a" stroke-linejoin="round" stroke-width="3.5" fill="#ffd03d"/></svg>
<svg aria-hidden="true" class="loop" viewBox="0 0 120 145"><path d="M3 140C64 133 85 50 45 58S42 132 110 8" stroke="#191c2b" stroke-width="3" stroke-dasharray="6 8" stroke-linecap="round" fill="none"/></svg>
<?php if($sample)pk_quiz($sample);?>
<img class="kip" src="<?=$assets?>kip.svg" alt="">
</div></div></section>
<section class="wrap shelf"><div class="heading row"><h2>Explore by exam</h2><a href="<?=pk_url('courses')?>">View all exams <?=pk_icon('arrow-right')?></a></div>
<div class="examgrid">
<?php foreach(array_slice($exams,0,4,true) as $exam=>$n):?>
<a class="exam tone<?=pk_art($exam)?>" href="<?=pk_url('courses')?>?exam=<?=rawurlencode($exam)?>"><?=pk_picture($exam)?><div><h3><?=esc_html($exam)?></h3><span><?=$n?> questions</span></div><?=pk_icon('arrow-up-right',22)?></a>
<?php endforeach;?></div></section>
<section class="wrap shelf"><div class="heading row"><h2>Quick practice sets</h2><a href="<?=pk_url('question-bank')?>">Question bank <?=pk_icon('arrow-right')?></a></div><div class="cards"><?php foreach(array_slice($all,0,3) as $c)pk_card($c,'bank');?></div></section>
<section class="wrap panel teaching"><div><h2>Teach with PrepKip</h2><p>Write lessons and build quizzes with feedback for every answer.</p></div><a class="btn white" href="<?=pk_url('instructors')?>">Instructor tools <?=pk_icon('arrow-right')?></a></section>
