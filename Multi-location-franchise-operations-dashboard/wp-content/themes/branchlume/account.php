<?php defined('ABSPATH') || exit;
require __DIR__.'/forms.php';
$login=is_page('login');
$inviteKey=bl_value('invite',$_GET);
$invite=bl_invite($inviteKey);
?>
<main class="auth">
    <?php lume_logo()?>
    <section class="panel">
    <?php if ($inviteKey && !$invite):?>
        <h1>Invitation unavailable</h1><p>This link expired or has already been used. Ask the workspace owner for a new one.</p>
    <?php else:?>
        <h1><?=$login?'Welcome back':($invite?'Join your team':'Create your workspace')?></h1>
        <p><?=$login?'Log in to manage your locations.':($invite?'Join '.esc_html(bl_org($invite['workspace'])['name']).' as a '.esc_html(strtolower($invite['role'])).'.':'Start free with three seats. No credit card needed.')?></p>
        <?php lume_feedback()?>
        <form method="post">
            <?php bl_form($login?'login':'signup');
            if(!$login){
                lume_field('fullname','Full name','','text','autocomplete="name" maxlength="100"');
                if(!$invite) {
                    lume_field('business','Franchise name','','text','autocomplete="organization" maxlength="120"');
                    lume_field('first_location','First location','','text','placeholder="e.g. Downtown" maxlength="100"');
                }
            }
            lume_field('email','Email',$invite['email']??'','email','autocomplete="email" '.($invite?'readonly':''));
            lume_field('password',$login?'Password':'Password (10+ characters)','','password',$login?'autocomplete="current-password"':'minlength="10" autocomplete="new-password"');
            if ($login):?>
                <div class="bar"><label class="row"><input type="checkbox" name="remember">Remember me</label><a href="<?=esc_url(wp_lostpassword_url(bl_url('login')))?>">Forgot password?</a></div>
            <?php else:?>
                <input type="hidden" name="invite" value="<?=esc_attr($inviteKey)?>"><input type="hidden" name="plan" value="<?=esc_attr(bl_value('plan',$_GET))?>">
            <?php endif;?>
            <button class="btn"><?=$login?'Log in':($invite?'Join workspace':'Create workspace')?><?php lume_icon('arrow-right',18)?></button>
        </form>
        <p class="center"><?=$login?'New to Branchlume?':'Have an account?'?> <a href="<?=lume_link($login?'signup':'login')?>"><?=$login?'Sign up free':'Log in'?></a></p>
    <?php endif?>
    </section>
    <a href="<?=lume_link()?>">← Back to home</a>
</main>
