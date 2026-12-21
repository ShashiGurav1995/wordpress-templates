<?php defined('ABSPATH') || exit;
$join = !empty($_GET['invite']);
if ($dl_view==='login' || $dl_view==='signup'):
    $signup = $dl_view==='signup'; ?>
<section class="form-box panel">
<h1><?=$signup ? ($join?'Join your team':'Create your workspace') : 'Welcome back'?></h1>
<?php if($logged): ?><p>Log out before accepting an invitation to a new account.</p><a class="btn" href="<?=esc_url(wp_logout_url(get_permalink()))?>">Log out</a>
<?php else: ?>
<form id="auth">
<?php if($signup): ?><label>Your name<input name="name" autocomplete="name" required maxlength="100"></label>
<?php if(!$join): ?><label>Restaurant name<input name="restaurant" autocomplete="organization" required maxlength="100"></label><?php endif; endif; ?>
<label><?=$join?'Invited email':'Email address'?><input name="email" type="email" required autocomplete="email"></label>
<label>Password<input type="password" name="password" required <?=$signup?'minlength="10" placeholder="At least 10 characters"':''?> autocomplete="<?=$signup?'new':'current'?>-password"></label>
<?php if(!$signup): ?><a href="<?=esc_url(wp_lostpassword_url(dl_url('login')))?>">Forgot password?</a><?php endif; ?>
<p role="alert" class="error"></p>
<button class="btn"><?=$signup?($join?'Join team':'Create free account'):'Log in'?> <?php dl_icon('arrow'); ?></button></form>
<p><?=$signup?'Already a member?':'New to Dishlark?'?> <a class="link" href="<?=esc_url(dl_url($signup?'login':'signup'))?>"><?=$signup?'Log in':'Sign up free'?></a></p>
<?php endif; ?></section>
<?php elseif ($dl_view==='dashboard' && !get_user_meta(get_current_user_id(),'dl_workspace',true)): ?>
<section class="form-box panel"><h1>Set up a workspace</h1><form id="workspace"><label>Restaurant name<input name="restaurant" required maxlength="100"></label><p role="alert" class="error"></p><button class="btn">Create workspace</button></form></section>
<?php else: ?>
<section id="app" class="wrap"><p role="status">Loading…</p></section>
<dialog id="modal"></dialog>
<?php endif; ?>
