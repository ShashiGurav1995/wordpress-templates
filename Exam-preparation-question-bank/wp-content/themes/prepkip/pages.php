<?php
defined('ABSPATH')||exit;
if(is_page('account')):
$join=isset($_GET['join']);
?>
<form method="post" class="panel login" action="">
<h1><?=$join?'Get started':'Welcome back'?></h1>
<?php wp_nonce_field('pk_submit');?>
<?php if($join):?><label>First name<input name="pk_first" autocomplete="given-name" maxlength="50" required></label><?php endif;?>
<label>Email<input type="email" name="email" autocomplete="email" required></label>
<label>Password<input type="password" name="password" autocomplete="<?=$join?'new-password':'current-password'?>" <?=$join?'minlength="10" placeholder="At least 10 characters"':''?> required></label>
<?php if(!$join):?><a class="link" href="<?=esc_url(wp_lostpassword_url(pk_url('account')))?>">Forgot password?</a><?php endif;?>
<button class="btn" name="pk_do" value="<?=$join?'join':'login'?>"><?=$join?'Create free account':'Log in'?> <?=pk_icon('arrow-right')?></button>
<p><?=$join?'Have an account?':'New to PrepKip?'?> <a class="link" href="<?=esc_url(add_query_arg('join',$join?false:1))?>"><?=$join?'Log in':'Sign up'?></a></p>
</form>
<?php elseif(is_page('instructors')):?>
<div class="reading"><h1>Teach with PrepKip</h1><p>Build a lesson, follow it with a practice set, and give learners a reason for every answer.</p>
<div class="panel lesson"><h2>Create a course</h2><p>In WordPress, open Exam courses and choose Add exam course. Write the lesson, enter the exam and subject, and choose free or Plus access for the quiz.</p>
<h2>Build your question bank</h2><p>Enter one question per line. Add two to four options, the correct letter, and an explanation. Save a draft to check the question count before publishing.</p>
<p>Instructors use WordPress Author accounts. Ask your site administrator for access.</p>
<a class="btn" href="<?=esc_url(current_user_can('edit_posts')?admin_url('edit.php?post_type=pk_course'):wp_login_url(admin_url('edit.php?post_type=pk_course')))?>"><?=current_user_can('edit_posts')?'Manage courses':'Instructor login'?> <?=pk_icon('arrow-right')?></a></div></div>
<?php elseif(is_page('compare')): ?>
<div class="reading"><h1>Compare plans</h1><p>See how many practice questions each plan includes by exam.</p>
<table><thead><tr><th>Exam</th><th>Free</th><th>Plus</th></tr></thead>
<tbody><?php foreach($exams as $exam=>$n): $free=0; foreach($all as $c)if(!$c['plus']&&$c['exam']===$exam)$free+=count($c['items']);?>
<tr><th><?=esc_html($exam)?></th><td><?=$free?></td><td><?=$n?></td></tr>
<?php endforeach;?><tr><th>Lessons</th><td>All</td><td>All</td></tr><tr><th>Price</th><td>$0</td><td>$19 once</td></tr></tbody></table>
<a class="btn" href="<?=pk_url('pricing')?>">See pricing <?=pk_icon('arrow-right')?></a></div>
<?php else: $free=0;foreach($all as $c)if(!$c['plus'])$free+=count($c['items']);?>
<div class="center"><h1>Exam prep pricing</h1><p>Start for free. Unlock extra practice with a single payment in US dollars.</p></div>
<div class="plans">
<?php foreach(['Free','Plus'] as $i=>$title):?>
<div class="panel plan"><h2><?=$title?></h2><strong>$<?=$i?19:0?></strong> <?=$i?'one time':'forever'?>
<?php foreach([($i?array_sum($exams):$free).' practice questions','All lessons and explanations','Bookmarks and progress tracking'] as $feature):?><p><?=pk_icon('circle-check')?> <?=$feature?></p><?php endforeach;?>
<?php if(!$i||pk_plus()):?><a class="btn white" href="<?=pk_url('question-bank')?>"><?=$i?'Plus active':'Start practicing'?> <?=pk_icon('arrow-right')?></a>
<?php elseif(!defined('PREPKIP_STRIPE_KEY')||!PREPKIP_STRIPE_KEY):?><p class="notice">Checkout is currently unavailable.</p>
<?php elseif(!$uid):?><a class="btn" href="<?=pk_url('account')?>?join=1&amp;upgrade=1">Get Plus <?=pk_icon('arrow-right')?></a>
<?php else:?><form method="post"><?php wp_nonce_field('pk_submit');?><button class="btn" name="pk_do" value="buy">Pay $19 with Stripe <?=pk_icon('lock')?></button></form><?php endif;?></div>
<?php endforeach;?></div><div class="center"><a class="link" href="<?=pk_url('compare')?>">Compare plans by exam <?=pk_icon('arrow-right')?></a></div>
<?php endif;?>
