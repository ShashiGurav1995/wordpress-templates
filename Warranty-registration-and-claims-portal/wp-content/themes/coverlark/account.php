<?php
defined('ABSPATH') || exit;
$login=is_page('login');
$join=is_page('join');
$portal=clk_get('portal');
$invite=clk_invite(clk_get('invite'));
$org=$join?($invite['wid']??0):clk_portal($portal);
$heading=$login?'Welcome back':($join?'Join your team':($portal?'Customer sign up':'Create your workspace'));
?>
<main class="auth">
<?php cl_brand()?>
<div class="panel">
<h1><?=$heading?></h1>
<?php if (($portal || $join) && (!$org || ($join && $invite['until']<time()))):?>
<p>This link is invalid or expired. Request a new one from the workspace owner.</p>
<?php else:?>
<p><?= $login?'Log in to your warranty portal.':($org?'Create your account for '.esc_html(get_option('clk_name_'.$org)).'.':'Start free with two staff seats. No credit card required.')?></p>
<?php cl_error();cl_form($login?'login':'signup',[],'stack');
if(!$login) {
    cl_field('full_name','Full name','text','','autocomplete="name" maxlength="160"');
    if(!$org) cl_field('organization','Business name','text','','autocomplete="organization" maxlength="160"');
}
cl_field('email','Email address','email',$invite['email']??'','autocomplete="email" '.($join?'readonly':''));
cl_field('password','Password','password','',$login?'autocomplete="current-password"':'autocomplete="new-password" minlength="10" maxlength="256" placeholder="At least 10 characters"');
if($login):?><div class="spread"><label><input type="checkbox" name="remember"> Remember me</label><a class="textlink" href="<?=esc_url(wp_lostpassword_url(clk_url('login')))?>">Forgot password?</a></div><?php endif;?>
<button class="btn"><?=$login?'Log in':($org?'Create account':'Create workspace')?> <?=cl_icon('arrow-right')?></button></form>
<?php endif;?>
<p class="center"><?=$login?'Starting a business workspace?':'Already have an account?'?> <a class="textlink" href="<?=cl_link($login?'signup':'login')?>"><?=$login?'Sign up':'Log in'?></a></p>
</div><a href="<?=cl_link()?>">← Back to home</a>
</main>
