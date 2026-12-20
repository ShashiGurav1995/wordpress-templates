<?php defined('ABSPATH') || exit;
require __DIR__.'/forms.php';
$login=is_page('login');
$inviteKey=rf_value('invite',$_GET);
$invite=rf_invite($inviteKey);
$org=rf_org(absint(rf_value('org',$_GET)));
?>
<main class="auth">
    <?php fin_logo()?>
    <section class="panel">
    <?php if(is_page('request-service')):
        if (!$org || !hash_equals($org['key'],rf_value('key',$_GET))):?>
            <h1>Booking link unavailable</h1><p>Ask your service provider for their booking link.</p>
        <?php elseif(rf_value('notice',$_GET)==='requested' && empty($GLOBALS['rf_error'])):?>
            <h1>Request received</h1><p><?=esc_html($org['name'])?> will review your preferred time. Your appointment is pending confirmation.</p>
        <?php else:?>
            <h1>Request a visit</h1><p>Share your preferred time with <?=esc_html($org['name'])?>. The team will confirm availability.</p>
            <?php fin_feedback()?>
            <form method="post"><?php rf_form('request');fin_job_fields()?><button class="btn">Request service</button></form>
        <?php endif;
    elseif ($inviteKey && !$invite):?>
        <h1>Invitation unavailable</h1><p>This link expired or has already been used. Ask the workspace owner for a new one.</p>
    <?php else:?>
        <h1><?=$login?'Welcome back':($invite?'Join your crew':'Create your workspace')?></h1>
        <p><?=$login?'Log in to see your schedule.':($invite?'Join '.esc_html(rf_org($invite['workspace'])['name']).' as a '.esc_html(strtolower($invite['role'])).'.':'Start free with two seats. No credit card needed.')?></p>
        <?php fin_feedback()?>
        <form method="post">
            <?php rf_form($login?'login':'signup');
            if(!$login){
                fin_field('fullname','Full name','','text','autocomplete="name" maxlength="100"');
                if(!$invite) fin_field('business','Business name','','text','autocomplete="organization" maxlength="120"');
            }
            fin_field('email','Email',$invite['email']??'','email','autocomplete="email" '.($invite?'readonly':''));
            fin_field('password',$login?'Password':'Password (10+ characters)','','password',$login?'autocomplete="current-password"':'minlength="10" autocomplete="new-password"');
            if ($login):?>
                <div class="bar"><label class="row"><input type="checkbox" name="remember">Remember me</label><a href="<?=esc_url(wp_lostpassword_url(rf_url('login')))?>">Forgot password?</a></div>
            <?php else:?>
                <input type="hidden" name="invite" value="<?=esc_attr($inviteKey)?>"><input type="hidden" name="plan" value="<?=esc_attr(rf_value('plan',$_GET))?>">
            <?php endif;?>
            <button class="btn"><?=$login?'Log in':($invite?'Join workspace':'Create workspace')?><?php fin_icon('arrow-right',18)?></button>
        </form>
        <p class="center"><?=$login?'New to Routefinch?':'Have an account?'?> <a href="<?=fin_link($login?'signup':'login')?>"><?=$login?'Sign up free':'Log in'?></a></p>
    <?php endif?>
    </section>
    <a href="<?=fin_link()?>">← Back to home</a>
</main>
