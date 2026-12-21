<?php defined('ABSPATH') || exit; $signup=$view==='signup';$create=$view==='dashboard';$joined=!empty($_GET['invite']);?>
<div class="form-area">
<section class="card auth">
<?php if ($logged&&!$create): ?><h1>Join a workspace</h1><p>Sign out before using an invitation for a new account.</p>
<a class="button" href="<?=esc_url(wp_logout_url(add_query_arg('invite',sanitize_text_field($_GET['invite'] ?? ''),ridge_url('signup'))))?>">Log out</a>
<?php else: ?>
<h1><?=$create?'Set up a workspace':($signup?($joined?'Join your team':'Create your workspace'):'Welcome back')?></h1>
<form id="account" data-op="<?=$create?'create':$view?>">
<?php if($signup): ?><label>Your name<input name="name" autocomplete="name" required maxlength="80"></label><?php endif;?>
<?php if($create||($signup&&!$joined)): ?><label>Workspace name<input name="workspace" autocomplete="organization" required maxlength="80" placeholder="Your company or team"></label><?php endif;?>
<?php if(!$create): ?>
<label><?=$joined?'Invited email':'Email address'?><input type="email" name="email" autocomplete="email" required maxlength="160"></label>
<label>Password<input name="password" required type="password" <?=$signup?'minlength="10" placeholder="At least 10 characters"':''?> autocomplete="<?=$signup?'new':'current'?>-password"></label>
<?php if(!$signup): ?><a class="text-link" href="<?=esc_url(wp_lostpassword_url(ridge_url('login')))?>">Forgot password?</a><?php endif;endif;?>
<p class="error" role="alert"></p><button class="button"><?=$create?'Create workspace':($signup?($joined?'Join workspace':'Create free account'):'Log in')?> <?php ridge_icon('arrow-right');?></button>
</form>
<?php if(!$create): ?><p><?=$signup?'Already registered?':'New to Briefridge?'?> <a class="text-link" href="<?=esc_url(ridge_url($signup?'login':'signup'))?>"><?=$signup?'Log in':'Sign up free'?></a></p><?php endif;endif;?>
</section></div>
