<?php get_header();$page=finch_page();?>
<main class="wrap inner">
<?php if(in_array($page,['demo','dashboard'])):?>
<?php if($page==='demo'):?><p class="notice">Explore sample requests. Changes reset on reload.</p><?php endif;?>
<div id="app"></div>
<?php elseif($page==='signup'||$page==='login'):
$signup=$page==='signup';
$invite=$signup?sanitize_text_field(wp_unslash($_GET['invite']??'')):'';
$messages=['login'=>'Check your email and password.','account'=>'Could not create an account. If you already have one, try logging in.','fields'=>'Check all fields and try again.','invite'=>'This invitation has expired or is no longer available.','retry'=>'Could not save this account. Try again.'];
$error=$messages[sanitize_key($_GET['issue']??'')]??'';
if($invite&&(!function_exists('swf_invitation')||!swf_invitation($invite)))$error=$messages['invite'];?>
<form class="auth panel" method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
<img src="<?=finch_asset('finch.svg')?>" alt="" width="44" height="44">
<h1><?=$signup?($invite?'Join your team':'Create your workspace'):'Welcome back'?></h1>
<p><?=$signup?'Get started with a free Swapfinch account.':'Log in to your returns dashboard.'?></p>
<?php if($error):?><p class="error" role="alert"><?=esc_html($error)?></p><?php endif;?>
<input type="hidden" name="action" value="swf_auth">
<?php wp_nonce_field('swf_auth');if($signup):?>
<input type="hidden" name="signup" value="1">
<input type="hidden" name="invite" value="<?=esc_attr($invite)?>">
<label>Full name<input name="name" autocomplete="name" maxlength="70" required></label>
<?php if(!$invite):?><label>Store or business name<input name="company" autocomplete="organization" maxlength="70" required></label><?php endif;endif;?>
<label>Work email<input type="email" name="email" autocomplete="email" required></label>
<label>Password<input type="password" name="password" required <?=$signup?'autocomplete="new-password" minlength="10" maxlength="256" placeholder="At least 10 characters"':'autocomplete="current-password"'?>></label>
<?php if(!$signup):?><a href="<?=esc_url(wp_lostpassword_url())?>">Forgot password?</a><?php endif;?>
<button class="btn"><?=$signup?'Create account':'Log in'?><?=finch_icon('arrow')?></button>
<p><?=$signup?'Already have an account?':'New to Swapfinch?'?> <a href="<?=finch_url($signup?'login':'signup')?>"><?=$signup?'Log in':'Sign up free'?></a></p>
</form>
<?php elseif($page==='pricing'):?>
<div class="center"><h1>Plans for <em>your team.</em></h1><p>One monthly price per workspace, in USD.</p></div>
<div class="plans"><?php foreach([['Free',0,3],['Growth',29,15]] as [$name,$cost,$seats]):?>
<section class="panel"><strong><?=$name?></strong><h2>$<?=$cost?> <small>/ month</small></h2><p>Up to <?=$seats?> team members</p>
<?php foreach(['Unlimited manual returns','Exchange tracking and status history','In-app alerts and CSV exports','Owner, agent and viewer permissions'] as $feature):?><div><?=finch_icon('check')?><?=$feature?></div><?php endforeach;?>
<a class="btn black" href="<?=finch_url(is_user_logged_in()?'dashboard':'signup')?><?=$cost&&is_user_logged_in()?'#billing':''?>"><?=is_user_logged_in()?($cost?'View billing':'Open dashboard'):($cost?'Start free, upgrade later':'Get started free')?><?=finch_icon('arrow')?></a>
</section><?php endforeach;?></div>
<?php if(!function_exists('swf_configured')||!swf_configured()):?><p class="notice">Paid upgrades are unavailable on this installation. Free workspaces are available now.</p><?php endif;?>
<?php elseif($page==='compare'):?>
<div class="center"><h1>Swapfinch or <em>spreadsheets?</em></h1><p>Compare two ways to manage returns and exchanges.</p></div>
<div class="panel compare"><table><thead><tr><th>Workflow</th><th>Spreadsheets</th><th>Swapfinch</th></tr></thead><tbody>
<?php foreach([
['Return intake','Set up a row and decide which fields to collect.','Use a form with required order and customer details.'],
['Exchanges','Keep replacement sizes and styles in custom columns.','A replacement item is required for each exchange.'],
['Progress','Maintain a status column and a separate activity log.','Record who changed the status and when.'],
['Late requests','Set up date formulas and conditional formatting.','Check the overdue list against your workspace time limit.'],
['Reporting','Build custom charts and calculations.','Use preset metrics or export the current list to CSV.']
] as $row):?><tr><?php foreach($row as $cell):?><td><?=$cell?></td><?php endforeach;?></tr><?php endforeach;?>
</tbody></table><a class="btn" href="<?=finch_url('demo')?>">Try the live demo <?=finch_icon('arrow')?></a></div>
<?php else:while(have_posts()){the_post();the_title('<h1>','</h1>');the_content();}endif;?>
</main>
<?php get_footer();?>
