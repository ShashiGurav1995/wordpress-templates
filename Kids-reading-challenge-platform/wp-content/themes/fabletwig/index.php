<?php
defined('ABSPATH')||exit;
if(!defined('FTW_PAGES'))wp_die('Activate Fabletwig Core to open the story library.');
$page=twig_route();$courses=ftw_courses();$s=ftw_state();$uid=get_current_user_id();
$name=$uid?wp_get_current_user()->display_name:'Mia';
$id=$page==='story'?get_queried_object_id():absint($_GET['course']??0);
$c=$courses[$id]??null;
if(in_array($page,['read','quiz','story','results'])&&!$c)$page='missing';
if(in_array($page,['read','quiz','results'])&&$c['pro']&&!ftw_pro())ftw_go('pricing');
if(in_array($page,['results','quiz'])&&ftw_progress($c,$s)!==100)ftw_go($id);
if($page==='results'&&!isset($s['answers'][$id]))ftw_go('quiz',['course'=>$id]);
if($uid&&in_array($page,['register','login']))ftw_go('account');
if($page==='missing')status_header(404);
$nav=['home'=>['Home','house'],'library'=>['Story Library','book-open'],'challenges'=>['Challenges','trophy'],'badges'=>['My Badges','award']];
$active=in_array($page,['story','read','quiz','results'])?'library':$page;
$week=ftw_week($s);$count=count($week);
$finished=array_filter($courses,fn($item)=>ftw_progress($item,$s)===100);
$passed=array_filter($courses,fn($item)=>ftw_pass($item,$s));
$available=array_filter($courses,fn($item)=>!isset($week[$item['id']])&&(!$item['pro']||ftw_pro()));
$next=$available[$s['last']??0]??(reset($available)?:null);
$messages=['invalid'=>'Enter a nickname, an adult email and a password of at least 10 characters.','wrong'=>'Please check your sign-in details.','updated'=>'Reader nickname saved.','taken'=>'We could not create this account. Try signing in.','checkout'=>'Checkout is unavailable. Try again later.','paid'=>'Your Plus stories are ready!','pending'=>'Payment is unconfirmed. Check again in a few minutes.','cancel'=>'Checkout canceled. Your plan is unchanged.','missing'=>'Choose an answer for each question.'];
?>
<!doctype html><html <?php language_attributes();?>><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head();?></head>
<body class="view-<?=esc_attr($page)?>"><?php wp_body_open();?>
<a href="#main" class="skip">Skip to main content</a>
<header><div class="wrap top">
<button id="menu" aria-label="Open menu" aria-expanded="false" aria-controls="nav"><?=twig_icon('menu',26)?></button>
<?php twig_logo();?>
<nav id="nav"><?php foreach($nav as $slug=>[$label,$icon]):?>
<a href="<?=twig_link($slug==='home'?'':$slug)?>" <?=$active===$slug?'aria-current="page"':''?>><?=twig_icon($icon,21)?><?=$label?></a>
<?php endforeach;?></nav>
<div class="profile">
<a href="<?=twig_link('progress')?>" class="counter" title="Reading stars"><?=twig_icon('star',24)?><?=ftw_stars($s)?><span class="sr"> stars</span></a>
<a href="<?=twig_link('challenges')?>" class="counter streak" title="Reading streak"><?=twig_icon('fire',23)?><?=ftw_streak($s)?><span class="sr"> day streak</span></a>
<details id="user"><summary aria-label="Reader menu"><img src="<?=twig_asset('avatar.svg')?>" alt=""><strong><?=esc_html($name)?></strong><?=twig_icon('chevron-down',17)?></summary>
<div class="dropdown"><strong><?=esc_html($name)?><?=$uid?'':' · Demo reader'?></strong>
<a href="<?=twig_link('progress')?>"><?=twig_icon('book-open')?>My progress</a>
<a href="<?=twig_link('favorites')?>"><?=twig_icon('heart')?>Favorites</a>
<a href="<?=twig_link('account')?>"><?=twig_icon('users')?>Family account</a>
<a href="<?=twig_link('pricing')?>"><?=twig_icon('crown')?>Plans & pricing</a>
<?php if(current_user_can('edit_posts')):?><a href="<?=esc_url(admin_url('edit.php?post_type=ftw_course'))?>"><?=twig_icon('graduation-cap')?>Instructor tools</a><?php endif;?>
<?php if($uid):?><a href="<?=esc_url(wp_logout_url(home_url('/')))?>">Sign out</a><?php else:?><a href="<?=twig_link('login')?>">Sign in</a><a href="<?=twig_link('register')?>">Create an account</a><?php endif;?></div>
</details></div></div></header>
<main class="wrap" id="main">
<?php
$msg=sanitize_key($_GET['msg']??'');
if(isset($messages[$msg]))echo '<p class="notice" role="status">'.esc_html($messages[$msg]).'</p>';
if(in_array($page,['home','library','favorites','badges','challenges','progress']))require __DIR__.'/library.php';
elseif(in_array($page,['story','read','quiz','results']))require __DIR__.'/reader.php';
else require __DIR__.'/family.php';?>
</main>
<footer class="wrap"><?php twig_logo();?><a href="<?=twig_link('account')?>">For grown-ups</a><a href="<?=twig_link('pricing')?>">Pricing</a><a href="<?=twig_link('compare')?>">Compare plans</a><a href="<?=twig_link($uid?'progress':'login')?>"><?=$uid?'My progress':'Sign in'?></a></footer>
<div id="toast" role="status"></div><?php wp_footer();?></body></html>
