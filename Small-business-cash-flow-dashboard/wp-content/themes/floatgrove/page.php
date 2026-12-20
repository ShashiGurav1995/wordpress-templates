<?php
get_header();
$page=grove_page();
$start=grove_link(is_user_logged_in()?'dashboard':'signup');
?>
<main class="wrap inner">
<?php if (in_array($page,['dashboard','demo'])): ?>
<div id="ledger"></div>
<?php elseif ($page==='login' || $page==='signup'):
$signup=$page==='signup';
$invite=$signup?sanitize_text_field(wp_unslash($_GET['invite'] ?? '')):'';
$issues=['login'=>'Check your email address and password.','account'=>'Could not create an account. Try logging in if you already have one.','fields'=>'Check your details and try again.','retry'=>'Could not save this account. Try again.','invite'=>'This invitation has expired or is no longer available.'];
$issue=$issues[sanitize_key($_GET['issue']??'')]??'';
if ($invite && (!function_exists('fg_invitation') || !fg_invitation($invite))) $issue=$issues['invite']; ?>
<div class="scenery"></div>
<form class="auth panel" action="<?=esc_url(admin_url('admin-post.php'))?>" method="post">
<h1><?=$signup?($invite?'Join a workspace':'Start for free'):'Welcome back'?></h1>
<p><?=$signup?'Create your Floatgrove account.':'Log in to your workspace.'?></p>
<?php if ($issue): ?><p class="error" role="alert"><?=esc_html($issue)?></p><?php endif; ?>
<input type="hidden" name="action" value="fg_auth">
<?php wp_nonce_field('fg_auth'); if ($signup): ?>
<input type="hidden" name="signup" value="1">
<input type="hidden" name="invite" value="<?=esc_attr($invite)?>">
<label>Full name<input name="name" autocomplete="name" maxlength="70" required></label>
<?php if (!$invite): ?><label>Business name<input name="company" autocomplete="organization" maxlength="60" required></label><?php endif; endif; ?>
<label>Email address<input name="email" type="email" autocomplete="email" required></label>
<label>Password<input name="password" type="password" <?=$signup?'minlength="10" maxlength="256" autocomplete="new-password" placeholder="At least 10 characters"':'autocomplete="current-password"'?> required></label>
<?php if (!$signup): ?><a href="<?=esc_url(wp_lostpassword_url())?>">Forgot password?</a><?php endif; ?>
<button class="button"><?=$signup?'Create account':'Log in'?></button>
<p><?=$signup?'Already have an account?':'New to Floatgrove?'?> <a href="<?=grove_link($signup?'login':'signup')?>"><?=$signup?'Log in':'Sign up free'?></a></p>
</form>
<?php elseif ($page==='pricing'): ?>
<section class="sub"><h1>Simple <em>pricing.</em></h1><p>One subscription per workspace. All prices in USD.</p></section>
<div class="plans">
<?php foreach ([['Free',0,3],['Growth',29,15]] as [$name,$price,$seats]): ?>
<section class="panel"><strong><?=$name?></strong><h2>$<?=$price?> <small>/ month</small></h2>
<p>Up to <?=$seats?> members</p><p>Income and expense tracking</p><p>30-day forecast and in-app alerts</p><p>Owner, editor and viewer roles</p>
<a class="button" href="<?=$start?><?=$price && is_user_logged_in()?'#billing':''?>"><?=is_user_logged_in()?($price?'View billing':'Open dashboard'):($price?'Start free, upgrade later':'Get started free')?></a>
</section><?php endforeach; ?></div>
<?php if (!function_exists('fg_configured') || !fg_configured()): ?><p class="note">Paid upgrades are unavailable on this installation. You can use Free today.</p><?php endif; ?>
<?php elseif ($page==='compare'): ?>
<section class="sub"><h1>Floatgrove or <em>spreadsheets?</em></h1><p>Compare two ways to manage small business cash flow.</p></section>
<div class="panel comparison"><table><thead><tr><th>Task</th><th>Spreadsheets</th><th>Floatgrove</th></tr></thead><tbody>
<?php foreach ([
['Record a payment','Enter a row and check the formulas.','Enter the amount and mark it paid.'],
['Forecast cash','Build a model for your preferred dates.','See the next 30 days from pending dates.'],
['Catch late payments','Set up date filters or conditional formatting.','Find overdue items in Alerts.'],
['Share access','Manage file or range permissions.','Assign an owner, editor or viewer role.'],
['Customize reporting','Build your own formulas and charts.','Use a preset dashboard in USD.']
] as $row): ?><tr><?php foreach ($row as $cell): ?><td><?=$cell?></td><?php endforeach; ?></tr><?php endforeach; ?>
</tbody></table><a class="button" href="<?=grove_link('demo')?>">Try the live demo →</a></div>
<?php else: while(have_posts()){the_post();the_title('<h1>','</h1>');the_content();} endif; ?>
</main>
<?php get_footer(); ?>
