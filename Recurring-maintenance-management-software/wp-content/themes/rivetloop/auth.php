<?php
$signup=is_page('signup');
$plan=sanitize_key($_GET['plan']??'');
$code=sanitize_text_field($_GET['invite']??'');
$invite=rl_invite($code);
?>
<section class="auth">
<form class="panel stack" method="post">
<div class="eyebrow"><?=rv_icon('repeat-2')?> Rivetloop</div>
<h1><?=$signup?($invite?'Join '.esc_html(get_user_meta($invite['org'],'rl_name',true)):'Create your workspace'):'Welcome back'?></h1>
<p><?=$signup?($invite?'Create a '.esc_html($invite['role']).' account.':'Start free. No credit card required.'):'Log in to your maintenance workspace.'?></p>
<?php rv_notice(); rl_form($signup?'signup':'login'); ?>
<input type="hidden" name="plan" value="<?=esc_attr($plan)?>">
<?php if ($signup): ?>
<input type="hidden" name="invite" value="<?=esc_attr($code)?>">
<label>Full name<input name="person" required autocomplete="name" maxlength="80"></label>
<?php if (!$invite): ?><label>Workspace name<input name="workspace_name" placeholder="Your business name" required autocomplete="organization" maxlength="100"></label><?php endif; endif; ?>
<label>Email address<input type="email" name="email" required autocomplete="email"></label>
<label>Password<input type="password" name="password" required <?=$signup?'minlength="10" maxlength="256" placeholder="At least 10 characters" autocomplete="new-password"':'autocomplete="current-password"'?>></label>
<?php if (!$signup): ?><div class="row"><label><input type="checkbox" name="remember"> Remember me</label><a class="textlink" href="<?=esc_url(wp_lostpassword_url(rl_url('login')))?>">Forgot password?</a></div><?php endif; ?>
<button class="btn"><?=$signup?($invite?'Join workspace':'Create workspace'):'Log in'?><?=rv_icon('arrow-right')?></button>
<div class="center"><?=$signup?'Already have an account?':'New to Rivetloop?'?> <a class="textlink" href="<?=esc_url(rl_url($signup?'login':'signup',array_filter(['plan'=>$plan])))?>"><?=$signup?'Log in':'Sign up free'?></a></div>
</form>
</section>
