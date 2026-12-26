<?php
defined('ABSPATH')||exit;
$dest=($_GET['next']??'')==='pricing'?'pricing':'';
if($page==='pricing'||$page==='compare'):?>
<h1><?=$page==='pricing'?'Family pricing':'Compare plans'?></h1>
<p class="sub">The Fabletwig kids reading challenge platform includes weekly quests, quizzes and a reader profile with either plan.</p>
<?php if($page==='compare'):?>
<section class="box">
<table><thead><tr><th>Family plans</th><th>Free</th><th>Plus</th></tr></thead><tbody>
<?php foreach(['Cost'=>['$0','$12 once'],'Reading courses'=>['Free stories','All stories'],'Quizzes & badges'=>['Included','Included'],'Progress log'=>['Included','Included'],'Weekly quests'=>['Included','Included']] as $label=>$row):?>
<tr><th><?=$label?></th><td><?=$row[0]?></td><td><?=$row[1]?></td></tr>
<?php endforeach;?></tbody></table><a class="btn" href="<?=twig_link('pricing')?>">Explore plans</a></section>
<?php else:?>
<div class="plans">
<section class="box"><?=twig_icon('sprout',40)?><h2>Free · $0</h2><p>Enjoy the free stories, complete challenges and collect badges. An adult can create an account to save one reader’s progress.</p><a class="btn light" href="<?=twig_link($uid?'library':'register')?>"><?=$uid?'Story Library':'Create family account'?></a></section>
<section class="box"><?=twig_icon('crown',40)?><h2>Plus · $12 USD once</h2><p>Get the full library, including The Color Lab and The Fox Who Read the Wind. One payment with no subscription.</p>
<?php if(ftw_pro()):?><a class="btn" href="<?=twig_link('library')?>">Browse all stories</a>
<?php elseif(!defined('FABLETWIG_STRIPE_KEY')||!FABLETWIG_STRIPE_KEY):?><p>Online checkout is currently unavailable. Free stories are ready to read.</p><a class="link" href="<?=twig_link('library')?>">Explore the library</a>
<?php elseif(!$uid):?><a class="btn" href="<?=twig_link('login',['next'=>'pricing'])?>">Grown-up sign in</a>
<?php else:?><form method="post" class="fields"><?php twig_form('pay');?><label>Grown-up password<input type="password" name="password" autocomplete="current-password" required></label><button class="btn">Pay $12 with Stripe</button></form>
<?php foreach(array_slice(get_user_meta($uid,'_ftw_session'),-1) as $sid):?><p><a class="link" href="<?=twig_link('pricing',['ftw_session'=>$sid])?>">Check last payment</a></p><?php endforeach;endif;?>
</section></div>
<a class="link" href="<?=twig_link('compare')?>">Compare plans <?=twig_icon('arrow-right')?></a>
<?php endif;?>
<?php elseif($page==='missing'):?><h1>That page is missing</h1><a class="link" href="<?=twig_link()?>">Back home</a>
<?php else:?>
<section class="box auth"><img src="<?=twig_asset('fox.svg')?>" width="68" alt="">
<h1><?=FTW_PAGES[$page]?></h1>
<?php if($uid):?><p>Use a nickname instead of a child’s real name.</p>
<form class="fields" method="post"><?php twig_form('profile');?>
<label>Reader nickname<input name="ftw_name" value="<?=esc_attr($name)?>" required maxlength="22"></label>
<button class="btn">Save nickname</button></form>
<a class="link" href="<?=esc_url(wp_logout_url(home_url('/')))?>">Sign out</a>
<?php else:$reg=$page==='register';?>
<p><?=$reg?'A grown-up can save one reader’s progress. Use a nickname and a grown-up’s email address.':'A grown-up can sign in to keep reading on another device.'?></p>
<p>Guest mode starts with Mia’s sample progress. Guest activity stays in this browser and doesn’t transfer to an account.</p>
<form method="post" class="fields"><?php twig_form($reg?'register':'login');?>
<input type="hidden" name="next" value="<?=esc_attr($dest)?>">
<?php if($reg):?><label>Reader nickname<input name="ftw_name" required maxlength="22" autocomplete="off"></label><?php endif;?>
<label>Grown-up email<input type="email" name="email" autocomplete="email" required></label>
<label>Password<?=$reg?' (at least 10 characters)':''?><input type="password" name="password" autocomplete="<?=$reg?'new-password':'current-password'?>" <?=$reg?'minlength="10"':''?> required></label>
<?php if($reg):?><label><input type="checkbox" name="adult" required> I am an adult managing this reader account.</label><?php endif;?>
<button class="btn"><?=$reg?'Create account':'Sign in'?></button></form>
<a class="link" href="<?=twig_link($reg?'login':'register',['next'=>$dest])?>"><?=$reg?'Already registered? Sign in':'Create a family account'?></a>
<?php if(!$reg):?><p><a class="link" href="<?=esc_url(wp_lostpassword_url())?>">Forgot password?</a></p><?php endif;endif;?></section>
<?php endif;?>
