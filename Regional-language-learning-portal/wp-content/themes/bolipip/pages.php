<?php defined('ABSPATH') || exit;
if(in_array($view,['signup','login'],true)):
$signup=$view==='signup';
$next=sanitize_key($_GET['next']??'my-learning');
?>
<section class="wrap section">
<div class="panel auth">
<img class="tiny" src="<?=esc_url(pip_asset('mark.svg'))?>" width="54" alt="">
<h1><?=$signup?'Join Bolipip':'Welcome back'?></h1>
<p><?=$signup?'Create your free learner account.':'Log in to continue learning.'?></p>
<form id="account">
<?php if($signup): ?><label>Your name<input required name="name" maxlength="80" autocomplete="name"></label><?php endif;?>
<label>Email address<input name="email" required type="email" autocomplete="email"></label>
<label>Password<input required name="password" type="password" <?=$signup?'minlength="10" placeholder="At least 10 characters"':''?> autocomplete="<?=$signup?'new':'current'?>-password"></label>
<?php if(!$signup):?><a class="link" href="<?=esc_url(wp_lostpassword_url(pip_url('login')))?>">Forgot password?</a><?php endif;?>
<p class="error" role="alert"></p><button class="button"><?=$signup?'Create account':'Log in'?> <?php pip_icon('arrow-right');?></button></form>
<p><?=$signup?'Already a member?':'New to Bolipip?'?> <?php pip_link($signup?'login':'signup',$signup?'Log in':'Sign up','link',['next'=>$next]);?></p>
</div></section>
<?php elseif($view==='pricing'):?>
<section class="wrap section center"><div class="eyebrow">Pricing</div><h1>Start learning for free</h1>
<p>Explore every language. Add Plus when you want more practice.</p>
<div class="plans">
<article class="panel"><h2>Free</h2><div class="price">₹0</div>
<ul><li>Beginner lessons in every language</li><li>Audio and pronunciation guides</li><li>Quizzes and progress tracking</li></ul>
<?php pip_link('courses','Browse free lessons','button outline');?></article>
<article class="panel plus"><h2>Bolipip Plus</h2><div class="price">₹<?=PIP_PRICE/100?> <small>one-time</small></div>
<ul><li>All free features</li><li>Every Plus lesson in the catalogue</li><li>Unlimited quiz retries</li></ul>
<?php if(!$logged):pip_link('signup','Create account for Plus','button',['next'=>'pricing']);
elseif(pip_paid(get_current_user_id())):pip_link('courses','Plus active · Browse courses','button');
elseif(pip_plus()):?><button class="button" data-payment="stop-preview">End Plus preview</button>
<?php elseif(pip_billing()):?><button class="button" data-payment="buy">Continue to Stripe</button>
<?php else:?><button class="button" data-payment="preview">Activate free Plus preview</button>
<?php endif;?></article></div>
<?php if(!pip_billing()):?><p class="note">Checkout is in preview mode. No card or payment is required.</p><?php endif;?>
<?php pip_link('compare','Compare courses','link',[],true);?></section>
<?php elseif($view==='teach'):?>
<section class="wrap section center"><div class="eyebrow">For educators</div><h1>Teach a language you love</h1><p>Turn everyday words into short lessons for your learners.</p>
<div class="cards">
<?php foreach([['book-open','Build a course','Choose a language, region and illustration, then add free or Plus lessons.'],
['volume-2','Make each word clear','Write the native script, a pronunciation guide and the English meaning. New words use supported device voices.'],
['trophy','Publish with a quiz','Every lesson comes with three questions generated from your words. Share the course link with your class.']] as [$icon,$title,$text]):?>
<article class="panel"><div class="tile"><?php pip_icon($icon);?></div><h3><?=$title?></h3><p><?=$text?></p></article>
<?php endforeach;?></div>
<?php if(pip_can_teach()):pip_link('studio','Instructor studio','button');
else: ?><p>Ask your site administrator to assign the Bolipip Instructor role to your account.</p>
<?php if(!$logged)pip_link('login','Instructor login','button',['next'=>'studio']);
else pip_link('courses','Explore courses','button');endif;?></section>
<?php else:
$own=array_values(array_filter($catalog,fn($c)=>current_user_can('manage_options')||$c['author']===get_current_user_id()));?>
<section class="wrap section study"><div class="row"><h1>Instructor studio</h1><button class="button small" id="new-course">New course <?php pip_icon('plus');?></button></div>
<div id="library"><?php if(!$own):?><p>Publish your first course to see it here.</p><?php endif;?>
<?php foreach($own as $i=>$c):?><div class="row panel unit"><div class="intro"><?php pip_cover($c);?><div>
<h3><?=esc_html($c['name'])?></h3><small><?=count($c['lessons'])?> lessons</small></div></div>
<?php pip_link('course','View','link',['language'=>$c['slug']]);?><button class="link" data-edit="<?=$i?>">Edit</button><button class="icon-btn" aria-label="Remove <?=esc_attr($c['name'])?>" data-remove="<?=$i?>"><?php pip_icon('trash-2');?></button></div><?php endforeach;?></div>
<div id="editor" hidden></div><script type="application/json" id="owned"><?=wp_json_encode($own,JSON_HEX_TAG)?></script></section>
<?php endif;?>
