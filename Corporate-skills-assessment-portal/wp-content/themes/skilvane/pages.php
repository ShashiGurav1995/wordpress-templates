<?php
defined('ABSPATH')||exit;
if(in_array($page,['pricing','compare'])):?>
<h1><?=$page==='pricing'?'Plans & pricing':'Compare plans'?></h1><p class="sub">Choose your access to the Skilvane corporate skills assessment portal.</p>
<?php if($page==='compare'):?>
<div class="panel pad"><table><thead><tr><th>Feature</th><th>Free</th><th>Pro</th></tr></thead><tbody>
<?php foreach(['Price'=>['$0','$29 once'],'Courses & quizzes'=>['Free courses','Full catalog'],'Progress tracking'=>['Included','Included'],'Completion certificates'=>['Included','Included']] as $key=>$v):?><tr><th><?=$key?></th><td><?=$v[0]?></td><td><?=$v[1]?></td></tr><?php endforeach;?></tbody></table><p>Both plans include unlimited assessment attempts and answer feedback.</p><a class="btn" href="<?=sv_link('pricing')?>">View pricing</a></div>
<?php else:?>
<div class="plans"><section class="panel pad"><h2>Free</h2><h1>$0</h1><p>Build core workplace skills with free courses, quizzes and certificates. Sign in to sync your progress.</p>
<a class="btn light" href="<?=sv_link($uid?'catalog':'register')?>"><?=$uid?'Browse courses':'Create account'?></a></section>
<section class="panel pad"><h2><?=sv_icon('sparkles')?> Pro</h2><h1>$29 <small>one time · USD</small></h1><p>Unlock the entire course catalog, including coaching and AI. Get all assessments and certificates.</p>
<?php if(sv_pro()):?><a class="btn" href="<?=sv_link('catalog')?>">Explore Pro courses</a>
<?php elseif(!defined('SKILVANE_STRIPE_KEY')||!SKILVANE_STRIPE_KEY):?><p>Online checkout is currently unavailable.</p><a class="btn" href="<?=sv_link('booking')?>">Request a demo</a>
<?php elseif(!$uid):?><a class="btn" href="<?=sv_link('login',['next'=>'pricing'])?>">Sign in to upgrade</a>
<?php else:?><form method="post"><?php sv_form('pay');?><button class="btn">Pay $29 with Stripe</button></form>
<?php foreach(array_slice(get_user_meta($uid,'_sv_session'),-1) as $sid):?><p><a class="link" href="<?=sv_link('pricing',['sv_session'=>$sid])?>">Check last payment</a></p><?php endforeach;endif;?></section></div>
<a class="link" href="<?=sv_link('compare')?>">Compare plans <?=sv_icon('arrow-right',16)?></a>
<?php endif;?><p>Training a team? <a class="link" href="<?=sv_link('booking')?>">Book a demo</a></p>
<?php elseif($page==='help'):?>
<h1>Help center</h1><p class="sub">Getting started with Skilvane</p>
<?php foreach([
 'How does the guest preview work?'=>'Alex Morgan is a sample learner. Preview activity stays in this browser for up to 30 days. Sign in or register for your own record. Preview progress does not transfer.',
 'How do I complete a course?'=>'Open a course, work through the practice tasks and select Complete lesson. Take the assessment and score at least 66% to earn a certificate while signed in.',
 'Can I take an assessment first?'=>'Yes. Choose Assessments, answer the questions and review the explanations. You can repeat the quiz at any time.',
 'How do weekly goals work?'=>'Each newly completed lesson counts once. The counter resets every Monday. Change your weekly target in Settings.',
 'How do I teach a course?'=>'A site administrator assigns the Instructor role in WordPress. Instructors can open Instructor tools to build courses and see learner progress for their courses.'
 ] as $q=>$a):?><details class="panel faq"><summary><?=esc_html($q)?><?=sv_icon('chevron-down',17)?></summary><p><?=esc_html($a)?></p></details><?php endforeach;?>
<p><a class="link" href="<?=sv_link('booking')?>">Book a team demo →</a></p>
<?php elseif($page==='missing'):?><h1>Page not found</h1><p><a class="link" href="<?=sv_link()?>">Return to dashboard</a></p>
<?php else:?>
<section class="panel pad formbox">
<h1><?=SV_PAGES[$page]?></h1>
<?php if($page==='account'&&$uid):?>
<form method="post"><?php sv_form('profile');?>
<p><?=esc_html(wp_get_current_user()->user_email)?></p>
<label>Display name<input name="sv_name" value="<?=esc_attr($name)?>" required maxlength="50"></label>
<label>Weekly goal in lessons<input type="number" name="goal" min="1" max="30" required value="<?=$state['goal']??5?>"></label>
<button class="btn">Save settings</button></form><p><a href="<?=esc_url(wp_logout_url(home_url('/')))?>" class="link">Sign out</a></p>
<?php elseif($page==='booking'&&$uid):?>
<p>Request a guided tour of corporate skills assessments and instructor reports. We’ll use your account email to confirm availability.</p>
<?php if($date=get_user_meta($uid,'_sv_requested',true)):?><p class="notice">Latest requested date: <?=esc_html($date)?></p><?php endif;?>
<form method="post"><?php sv_form('book');?>
<label>Company<input name="company" required maxlength="90"></label><label>Team size<input type="number" name="size" required min="1" max="100000"></label>
<label>Preferred date<input type="date" name="date" required min="<?=current_datetime()->modify('+1 day')->format('Y-m-d')?>"></label>
<label>What would you like to see?<textarea name="note" maxlength="500"></textarea></label>
<button class="btn">Request demo</button></form>
<?php else:
$reg=$page==='register';
if($page==='booking')$next='booking';
if($page==='account'):?><p>You're using Alex’s guest preview. Sign in to set a personal weekly goal and track your progress.</p>
<?php elseif($page==='booking'):?><p>See how your trainers can build courses and measure skills. Sign in to request a demo date for your team.</p>
<?php elseif($reg):?><p>Start a new learner record. The sample progress stays in the guest preview.</p><?php endif;?>
<form method="post"><?php sv_form($reg?'register':'login');?>
<input type="hidden" name="next" value="<?=esc_attr($next)?>">
<?php if($reg):?><label>Full name<input name="sv_name" autocomplete="name" maxlength="50" required></label><?php endif;?>
<label>Email<input type="email" name="email" required autocomplete="email"></label>
<label>Password<?=$reg?' (10 or more characters)':''?><input type="password" name="password" autocomplete="<?=$reg?'new-password':'current-password'?>" <?=$reg?'minlength="10"':''?> required></label>
<button class="btn"><?=$reg?'Create account':'Sign in'?></button></form>
<p><a href="<?=sv_link($reg?'login':'register',['next'=>$next])?>" class="link"><?=$reg?'Already registered? Sign in':'Create a free account'?></a></p>
<?php if(!$reg):?><a class="link" href="<?=esc_url(wp_lostpassword_url())?>">Forgot password?</a><?php endif;endif;?></section>
<?php endif;?>
