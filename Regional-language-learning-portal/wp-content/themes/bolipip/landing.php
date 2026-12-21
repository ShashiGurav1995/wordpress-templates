<?php defined('ABSPATH') || exit; ?>
<section class="wrap hero">
<div class="hero-copy">
<h1>Learn Indian<br>languages the<br><span>fun way.<svg viewBox="0 0 314 27" aria-hidden="true"><path d="M3 17Q128-14 307 14Q317 18 308 23Q168 4 9 27Q-2 27 3 17" fill="#ffb82b"/></svg></span></h1>
<p>Speak with confidence through bite-sized lessons, real-world phrases, and playful quizzes.</p>
<div class="actions">
<?php pip_link($logged?'my-learning':'courses',$logged?'My learning':'Start learning free','button',[],true);?>
<a class="button outline" href="<?=esc_url(pip_url('lesson',['language'=>array_key_first($catalog),'unit'=>1]))?>"><?php pip_icon('circle-play');?> Try a lesson</a>
</div>
</div>
<div class="hero-art">
<div class="sun"></div><div class="shade"></div>
<img src="<?=esc_url(pip_asset('pip.webp'))?>" height="1254" width="1254" alt="Pip the green parakeet waves from a stack of books" fetchpriority="high">
<a class="bubble hindi" lang="hi" href="<?=esc_url(pip_url('lesson',['language'=>'hindi']))?>" aria-label="Try Hindi">नमस्ते!</a>
<a class="bubble tamil" lang="ta" href="<?=esc_url(pip_url('lesson',['language'=>'tamil']))?>" aria-label="Try Tamil">வணக்கம்!</a>
<a class="bubble bengali" lang="bn" href="<?=esc_url(pip_url('lesson',['language'=>'bengali']))?>" aria-label="Try Bengali">নমস্কার!</a>
<svg class="doodles" aria-hidden="true" viewBox="0 0 600 540" fill="none" stroke="#202e24" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round">
<path fill="#ffb721" d="M75 186q3 25 22 26-20 5-23 28-4-23-23-26 20-4 24-28Z"/>
<path fill="#ffbf29" d="M520 278q4 26 23 28-19 5-23 27-5-23-24-27 20-4 24-28Z"/>
<path fill="#ffb721" d="M418 26q2 16 15 18-13 3-15 18-3-15-15-18 12-3 15-18Z"/>
<path stroke-width="4.5" d="m190 46-11-19m25 12 3-24m-29 46-20-9M88 438l-11 13m22-6-2 16"/>
<path stroke-dasharray="7 8" stroke-width="2.8" d="M542 479c11-30 44-53 50-34 7 24-62 21-57-36 1-13 7-26 16-39"/>
<circle cx="154" cy="145" r="6" fill="#fa967d" stroke="none"/><circle cx="563" cy="229" r="6" stroke="none" fill="#20af87"/>
</svg>
</div>
</section>
<section class="choose"><div class="wrap">
<div class="row section-top"><h2>Pick a language</h2>
<div class="controls"><?php pip_link('courses','View all','link');?><button data-dir="-1" aria-label="Previous languages"><?php pip_icon('arrow-left');?></button><button data-dir="1" aria-label="Next languages"><?php pip_icon('arrow-right');?></button></div></div>
<div class="track">
<?php foreach($catalog as $c):?>
<a class="language" href="<?=esc_url(pip_url('course',['language'=>$c['slug']]))?>"><?php pip_cover($c);?>
<span class="caption"><strong><?=esc_html($c['name'])?></strong><span lang="<?=esc_attr($c['lang'])?>"><?=esc_html($c['native'])?></span></span>
</a>
<?php endforeach;?></div></div></section>
<section class="wrap section center reveal" id="how"><div class="eyebrow">How it works</div><h2>Your first conversation starts here.</h2>
<div class="cards">
<?php foreach([['book-open','Pick your course','Start with a language you hear at home, at work or on your travels. Each course opens with a free lesson.'],
['volume-2','Listen and repeat','Tap the speaker to hear a word. Read along in the original script or use the pronunciation guide.'],
['trophy','Test your memory','Take a three-question quiz and get instant feedback. Sign in to save your best scores and continue later.']] as [$icon,$title,$desc]):?>
<article class="panel"><div class="tile"><?php pip_icon($icon);?></div><h3><?=$title?></h3><p><?=$desc?></p></article><?php endforeach;?>
</div><?php pip_link('compare','Compare languages','link',[],true);?></section>
<section id="faq" class="wrap section faq reveal"><h2>Curious about Bolipip?</h2><div>
<?php foreach(['Can I start as a complete beginner?'=>'Yes. Start with a greeting, read its meaning in English, then play the audio and try saying it yourself.',
'Do I need to know the script?'=>'Each word comes with an English-letter pronunciation guide. You can learn by ear and start recognising the original script as you go.',
'How do I save my progress?'=>'Create a free account and finish a quiz. Two correct answers out of three complete a lesson. You can retake it to improve your best score.',
'Can I teach my own language?'=>'An administrator can give you the Bolipip Instructor role. You can then publish courses, edit lesson cards and generate quizzes from your words.'] as $q=>$a): ?>
<details><summary><?=$q?><?php pip_icon('plus');?></summary><p><?=$a?></p></details>
<?php endforeach;?>
</div></section>
