<?php defined('ABSPATH') || exit;
$signup=is_page('signup');
$redirect=wp_validate_redirect(isset($_REQUEST['redirect_to'])&&is_string($_REQUEST['redirect_to'])?wp_unslash($_REQUEST['redirect_to']):'','');
?>
<div class="wrap account">
    <div class="account-sheet">
        <span class="holes"><i></i><i></i></span>
        <h1><?=$signup?'Create your account':'Log in'?></h1>
        <p class="muted"><?=$signup?'Free. Save your progress, keep the units you buy, and book sessions.':'Pick up where you left off.'?></p>
        <form method="post" class="stack-form">
            <?php cm_form($signup?'signup':'login','<input type="hidden" name="redirect_to" value="'.esc_attr($redirect).'">');cmt_error();?>
            <?php if($signup):?>
            <label>Your name<input name="cm_name" autocomplete="name" maxlength="60" required value="<?=esc_attr(cm_post('cm_name'))?>"></label>
            <fieldset class="role-pick"><legend>I'm here to</legend>
                <label class="pill"><input type="radio" name="cm_role" value="learner" <?php checked(cm_post('cm_role')!=='teacher')?>><span>Learn or teach with worksheets</span></label>
                <label class="pill"><input type="radio" name="cm_role" value="teacher" <?php checked(cm_post('cm_role'),'teacher')?>><span>Sell my own worksheets</span></label>
            </fieldset>
            <?php endif;?>
            <label>Email address<input type="email" name="cm_email" autocomplete="email" required value="<?=esc_attr(cm_post('cm_email'))?>"></label>
            <label>Password<?=$signup?' <span class="muted">(8 characters or more)</span>':''?><input type="password" name="cm_password" autocomplete="<?=$signup?'new-password':'current-password'?>" <?=$signup?'minlength="8"':''?> required></label>
            <button class="btn btn-pencil btn-block"><?=$signup?'Create account':'Log in'?></button>
        </form>
        <p class="small"><?php if($signup):?>Already have an account? <a href="<?=esc_url(add_query_arg('redirect_to',rawurlencode($redirect),cm_url('login')))?>">Log in</a><?php else:?>New here? <a href="<?=esc_url(add_query_arg('redirect_to',rawurlencode($redirect),cm_url('signup')))?>">Create an account</a></p><p class="small"><a href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a><?php endif;?></p>
    </div>
</div>
