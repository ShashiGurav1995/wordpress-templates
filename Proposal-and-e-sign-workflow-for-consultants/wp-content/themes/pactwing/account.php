<?php defined('ABSPATH') || exit; ?>
<div class="account"><header><?=wing_brand()?></header>
<main class="panel <?=is_page('sign')?'doc':''?>">
<?php wing_notice();
if(is_page('sign')){
    $doc=pw_public_doc();
    if(!$doc) echo '<h1>Link unavailable</h1><p>Ask the sender for a new proposal link.</p>';
    else { $public=true; require __DIR__.'/document.php'; }
}elseif(is_page('join')){
    $space=absint(pw_query('space'));
    $key=pw_query('invite');
    $invite=get_user_meta($space,'pw_invites',true)[$key]??null;
    $next=['invite'=>$key,'space'=>$space];
    if(!$invite || $invite['expires']<time()) echo '<h1>Invitation unavailable</h1><p>Ask the owner for a new link.</p>';
    else{ ?>
    <h1>Join <?=esc_html(pw_name($space))?></h1><p>Your role will be <?=esc_html($invite['role'])?>. Use the email address that received this invitation.</p>
    <?php if(!is_user_logged_in()): ?><div class="actions"><a class="btn" href="<?=wing_href('signup',$next)?>">Sign up</a><a class="text-link" href="<?=wing_href('login',$next)?>">Log in</a></div>
    <?php elseif(strcasecmp(wp_get_current_user()->user_email,$invite['email'])): ?><a href="<?=esc_url(wp_logout_url(pw_url('join',$next)))?>">Log out and switch accounts</a>
    <?php else: wing_form('accept'); ?><button class="btn">Join workspace</button></form><?php endif;
    }
}else{
    $new=is_page('signup');
    $next=pw_query('invite')?['space'=>absint(pw_query('space')),'invite'=>pw_query('invite')]:[];
    ?><h1><?=$new?'Create your account':'Welcome back'?></h1>
    <p><?=$new?'Start with a free personal workspace.':'Log in to your Pactwing workspace.'?></p>
    <?php wing_form($new?'signup':'login'); if($new): ?>
    <label>Full name<input name="pw_name" autocomplete="name" required maxlength="100"></label>
    <label>Workspace name<input name="company" placeholder="Your consulting business" maxlength="120" required></label>
    <?php endif; ?>
    <label>Email address<input type="email" autocomplete="email" name="email" required maxlength="100"></label>
    <label>Password<input type="password" name="password" autocomplete="<?=$new?'new':'current'?>-password" required <?=$new?'minlength="10" placeholder="At least 10 characters"':''?>></label>
    <?php if(!$new): ?><div class="row"><label class="tick"><input type="checkbox" name="remember"> Remember me</label><a href="<?=esc_url(wp_lostpassword_url(pw_url('login')))?>">Forgot password?</a></div><?php endif; ?>
    <button class="btn"><?=$new?'Create free account':'Log in'?> <?=wing_icon('arrow-right')?></button></form>
    <div class="center"><?=$new?'Already have an account?':'New to Pactwing?'?> <a href="<?=wing_href($new?'login':'signup',$next)?>"><?=$new?'Log in':'Sign up free'?></a></div>
<?php } ?></main></div>