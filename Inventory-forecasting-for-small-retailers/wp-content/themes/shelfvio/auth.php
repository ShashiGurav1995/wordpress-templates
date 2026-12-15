<?php
defined('ABSPATH') || exit;
$signup=is_page('signup');
$token=svp_query('invite');
$invite=$signup && $token?svp_find_invite($token):null;
?>
<section class="auth">
<div class="auth-art" aria-hidden="true">
    <div class="orbit"><img src="<?=esc_url(svt_asset('bottle.webp'))?>" alt="" class="o1"><img src="<?=esc_url(svt_asset('sneaker.webp'))?>" alt="" class="o2"><img src="<?=esc_url(svt_asset('box.webp'))?>" alt="" class="o3"></div>
    <div class="auth-quote">
        <p>Your reorder list, ready every Monday.</p>
        <ul><li><?=svt_icon('trending-up',18)?>A forecast for every product</li><li><?=svt_icon('bell-ring',18)?>Alerts timed to supplier lead times</li><li><?=svt_icon('clipboard-check',18)?>Purchase orders your team approves</li></ul>
    </div>
</div>
<div class="auth-card reveal">
<?php if($signup):?>
    <h1><?=$invite?'Join '.esc_html(get_the_title($invite['ws'])):'Start your free trial'?></h1>
    <p class="muted"><?=$invite?'You were invited as '.esc_html(SVP_ROLES[$invite['role']]).'. Create your login to continue.':SVP_TRIAL_DAYS.' days of Growth, then free on Starter. No card needed.'?></p>
    <?php if($token && !$invite):?><p class="notice error"><?=svt_icon('alert',18)?>This invitation has expired or was cancelled. Ask the workspace owner for a new link.</p><?php endif?>
    <form method="post" class="stack" novalidate data-validate><?php svt_nonce('signup','svp_auth')?>
        <?php if($invite):?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><?php endif?>
        <label>Your name<input name="your_name" autocomplete="name" required minlength="2" value="<?=svt_val('your_name')?>"></label>
        <label>Work email<input type="email" name="user_email" autocomplete="email" required value="<?=svt_val('user_email',$invite['email']??'')?>"<?=$invite?' readonly':''?>></label>
        <?php if(!$invite):?><label>Store name<input name="store_name" autocomplete="organization" required minlength="2" value="<?=svt_val('store_name')?>" placeholder="e.g. Hollis Street Gifts"></label><?php endif?>
        <label>Password<span class="pw"><input type="password" name="user_pass" autocomplete="new-password" required minlength="10" aria-describedby="pw-hint"><button type="button" class="icon-btn" data-reveal-pw aria-label="Show password"><?=svt_icon('eye',18)?></button></span><small id="pw-hint">At least 10 characters.</small></label>
        <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
        <button class="btn big block magnetic"><?=$invite?'Join workspace':'Create workspace'?><?=svt_icon('arrow-right',18)?></button>
        <p class="muted small">By signing up you agree to the terms of service and privacy policy.</p>
    </form>
    <p class="switch">Already have an account? <a href="<?=esc_url(svp_url('login'))?>">Log in</a></p>
<?php else:?>
    <h1>Welcome back</h1>
    <p class="muted">Log in to your store workspace.</p>
    <form method="post" class="stack" data-validate><?php svt_nonce('login','svp_auth')?>
        <label>Email or username<input name="user_login" autocomplete="username" required value="<?=svt_val('user_login')?>"></label>
        <label>Password<span class="pw"><input type="password" name="user_pass" autocomplete="current-password" required><button type="button" class="icon-btn" data-reveal-pw aria-label="Show password"><?=svt_icon('eye',18)?></button></span></label>
        <div class="row-between"><label class="check"><input type="checkbox" name="remember" value="1"> Keep me logged in</label><a class="small" href="<?=esc_url(wp_lostpassword_url(svp_url('login')))?>">Forgot password?</a></div>
        <button class="btn big block">Log in</button>
    </form>
    <p class="switch">New to Shelfvio? <a href="<?=esc_url(svp_url('signup'))?>">Start a free trial</a> or <a href="<?=esc_url(svp_url('demo'))?>">explore the demo</a>.</p>
<?php endif?>
</div>
</section>
