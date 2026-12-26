<?php
defined('ABSPATH')||exit;
if(!defined('SV_PAGES'))wp_die('Activate Skilvane Core to enable the learning portal.');
$page=sv_route();$courses=sv_courses();$state=sv_state();
$uid=get_current_user_id();
$name=$uid?wp_get_current_user()->display_name:'Alex Morgan';
$instructor=current_user_can('edit_posts');
$first=explode(' ',$name)[0];
$avatar=$uid?'<span class="initial">'.esc_html(wp_html_excerpt($name,1,'')).'</span>':'<img class="avatar" src="'.sv_asset('alex.jpg').'" alt="">';
$nav=['dashboard'=>['Dashboard','layout-dashboard'],'catalog'=>['Course catalog','compass'],'learning'=>['My learning','book-open'],'assessments'=>['Assessments','clipboard-check'],'progress'=>['My progress','chart-no-axes-column'],'saved'=>['Saved courses','bookmark'],'certificates'=>['Certificates','award']];
$query=sanitize_text_field(wp_unslash($_GET['find']??''));
$id=$page==='course'?get_queried_object_id():absint($_GET['course']??0);
$c=$courses[$id]??null;
$next=in_array($_GET['next']??'',['booking','pricing'],true)?$_GET['next']:'';
if(in_array($page,['lesson','quiz','results','course'])&&!$c)$page='missing';
if(in_array($page,['lesson','quiz','results'])&&$c['pro']&&!sv_pro())sv_go('pricing');
if($page==='results'&&!isset($state['answers'][$id]))sv_go('quiz',['course'=>$id]);
if($uid&&in_array($page,['login','register']))sv_go('account');
if($page==='missing')status_header(404);
$started=array_filter($courses,fn($item)=>isset($state['done'][$item['id']])||isset($state['answers'][$item['id']]));
$earned=array_filter($courses,fn($item)=>sv_pass($item,$state));
$active=['course'=>'catalog','lesson'=>'learning','quiz'=>'assessments','results'=>'assessments'][$page]??$page;
?>
<!doctype html><html <?php language_attributes();?>><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head();?></head>
<body <?php body_class();?>><?php wp_body_open();?>
<a href="#main" class="skip">Skip to content</a>
<div class="shade"></div>
<aside id="sidebar">
<a href="<?=sv_link()?>" class="brand"><img src="<?=sv_asset('mark.svg')?>" alt="">Skilvane</a>
<nav aria-label="Learning">
<?php foreach($nav as $slug=>[$text,$icon]):?>
<a <?=$active===$slug?'aria-current="page"':''?> href="<?=sv_link($slug==='dashboard'?'':$slug)?>"><?=sv_icon($icon,21)?><?=$text?></a>
<?php endforeach;if($instructor):?><a href="<?=esc_url(admin_url('edit.php?post_type=sv_course'))?>"><?=sv_icon('presentation')?>Instructor tools</a><?php endif;?>
</nav>
<div class="sidebase">
<?php if(!sv_pro()):?><a href="<?=sv_link('pricing')?>" class="upsell"><img src="<?=sv_asset('award.webp')?>" alt="">
<strong>Upgrade to Pro</strong><span>Unlock every course and assessment.</span><b>View plans <?=sv_icon('arrow-right',16)?></b></a><?php endif;?>
<nav aria-label="Support"><a href="<?=sv_link('account')?>"><?=sv_icon('settings')?>Settings</a><a href="<?=sv_link('help')?>"><?=sv_icon('circle-help')?>Help center</a></nav>
</div></aside>
<header><div class="wrap top">
<button class="hamb" aria-controls="sidebar" aria-label="Toggle navigation" aria-expanded="false"><?=sv_icon('menu',24)?></button>
<form class="search" role="search" action="<?=sv_link('catalog')?>">
<?=sv_icon('search',20)?><input type="search" name="find" aria-label="Search courses and assessments" placeholder="Search courses, assessments..." value="<?=esc_attr($query)?>"><kbd>Ctrl K</kbd>
</form>
<div class="menus">
<details class="bell"><summary aria-label="Notifications"><?=sv_icon('bell',22)?></summary>
<div class="dropdown"><strong>Notifications</strong><a href="<?=sv_link('progress')?>"><?=sv_count($state)?> lessons completed this week. View your progress.</a>
<?php if(!$uid):?><a href="<?=sv_link('register')?>">You’re exploring a sample account. Create your own to track your learning.</a><?php endif;?></div></details>
<details><summary><?=$avatar?><span><?=esc_html($name)?><small><?=$instructor?'Instructor':($uid?'Learner':'Demo learner')?></small></span><?=sv_icon('chevron-down',17)?></summary>
<div class="dropdown">
<?php if(!$uid):?><strong>Guest preview</strong><a href="<?=sv_link('login')?>">Sign in</a><a href="<?=sv_link('register')?>">Create account</a><?php endif;?>
<a href="<?=sv_link('account')?>">Account settings</a><a href="<?=sv_link('pricing')?>">Plans & pricing</a>
<?php if($uid):?><a href="<?=esc_url(wp_logout_url(home_url('/')))?>">Sign out</a><?php endif;?></div>
</details></div></div></header>
<main class="wrap" id="main">
<?php
$messages=['updated'=>'Your settings were saved.','invalid'=>'Check your name and email. Use at least 10 characters for a new password.','taken'=>'Unable to create this account. Try signing in.','wrong'=>'Check your email and password.','error'=>'We could not save your request. Please try again.','date'=>'Enter a company and a future date.','booked'=>'Demo requested. Your preferred date is awaiting confirmation.','missing'=>'Select an answer for each question.','checkout'=>'Checkout is unavailable. Please try again later.','cancel'=>'Checkout canceled. Your plan is unchanged.','pending'=>'Payment is unconfirmed. Use the payment check below to try again.','paid'=>'Your payment is verified. Pro is now active.'];
if(isset($messages[$_GET['msg']??'']))echo '<p role="status" class="notice">'.$messages[$_GET['msg']].'</p>';
if(in_array($page,['dashboard','catalog','learning','saved','progress','assessments','certificates']))require __DIR__.'/dashboard.php';
elseif(in_array($page,['course','lesson','quiz','results']))require __DIR__.'/classroom.php';
else require __DIR__.'/pages.php';
?></main>
<footer class="wrap"><span>© <?=wp_date('Y')?> Skilvane</span>
<a href="<?=sv_link('pricing')?>">Pricing</a><a href="<?=sv_link('compare')?>">Compare plans</a><a href="<?=sv_link('booking')?>">Book a demo</a>
<?php if(!$uid):?><a href="<?=sv_link('login')?>">Sign in</a><?php endif;?></footer>
<div id="toast" role="status"></div>
<?php wp_footer();?></body></html>
