<?php defined('ABSPATH') || exit;
$view=swt_view();
$token=sw_query('invite');
$invite=$token?sw_find_invite($token):null;
$plan=sw_query('plan');
$logged=is_user_logged_in();
?>
<div class="auth">
    <div class="auth-side">
        <?php swt_brand('brand light')?>
        <div class="auth-card" aria-hidden="true">
            <span class="tab" style="--tab:#E06A0B">Plant floor</span>
            <p class="ac-title">Tunnel washer start-up</p>
            <ol><li>Check the floor is dry and clear.</li><li class="w">Never top up a drum while the pump runs.</li><li>Log the temperature.</li></ol>
            <p class="ac-foot"><span class="chip st-published">Current</span><span>6 of 8 signed</span></p>
        </div>
        <p class="auth-quote">“Now Aisha changes it, I approve it, and the whole floor signs the new version before Monday.”<small>Dana Whitfield, Larkspur Linen Service (sample review)</small></p>
    </div>
    <div class="auth-main">
        <?php if($view==='login'):?>
            <h1 class="h-page">Log in</h1>
            <p>New here? <a href="<?=esc_url(sw_url('signup'))?>">Create a workspace</a>.</p>
            <form method="post" class="form">
                <?php swt_nonce('login')?>
                <?php swt_error('login')?>
                <input type="hidden" name="next" value="<?=esc_attr(isset($_GET['next']) && is_string($_GET['next'])?esc_url_raw(wp_unslash($_GET['next'])):'')?>">
                <label>Email or username<input name="login_email" autocomplete="username" required value="<?=esc_attr(sw_old('login_email'))?>"></label>
                <label>Password<input type="password" name="pass" autocomplete="current-password" required></label>
                <label class="check"><input type="checkbox" name="remember" value="1" checked><span>Keep me logged in</span></label>
                <button class="btn primary big wide" type="submit">Log in</button>
                <p class="small-print"><a href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a></p>
            </form>
        <?php elseif($logged && !sw_org()):?>
            <?php if($invite):?>
                <h1 class="h-page">Join <?=esc_html(sw_name($invite['org']))?></h1>
                <p>You were invited as <?=esc_html(SW_ROLES[$invite['role']][0])?>.</p>
                <form method="post" class="form"><?php swt_nonce('invite_accept')?><?php swt_error('invite_accept')?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><button class="btn primary big wide" type="submit">Join the workspace</button></form>
            <?php else:?>
                <h1 class="h-page">Create your workspace</h1>
                <form method="post" class="form">
                    <?php swt_nonce('org_create')?><?php swt_error('org_create')?>
                    <label>Business name<input name="company" required value="<?=esc_attr(sw_old('company'))?>"></label>
                    <label>Team size<select name="team_size"><?php foreach(SW_SIZES as $k=>$v):?><option value="<?=esc_attr($k)?>"><?=esc_html($v)?></option><?php endforeach?></select></label>
                    <button class="btn primary big wide" type="submit">Create workspace</button>
                </form>
            <?php endif?>
        <?php else:?>
            <?php if($token && !$invite):?>
                <h1 class="h-page">This invite has expired</h1>
                <p>Ask whoever invited you to send a new one, or <a href="<?=esc_url(sw_url('signup'))?>">create your own workspace</a>.</p>
            <?php else:?>
            <h1 class="h-page"><?=$invite?'Join '.esc_html(sw_name($invite['org'])):'Start free'?></h1>
            <p><?=$invite?'You were invited as '.esc_html(SW_ROLES[$invite['role']][0]).'. Create your account to join.':'14 days of Team, then free on Starter unless you choose a plan. No card needed.'?> Already have an account? <a href="<?=esc_url(sw_url('login'))?>">Log in</a>.</p>
            <form method="post" class="form">
                <?php swt_nonce('signup')?>
                <?php swt_error('signup')?>
                <?php if($invite):?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><?php endif?>
                <input type="hidden" name="plan" value="<?=esc_attr($plan)?>">
                <label>Your name<input name="your_name" autocomplete="name" required value="<?=esc_attr(sw_old('your_name'))?>"></label>
                <label>Work email<input type="email" name="work_email" autocomplete="email" required value="<?=esc_attr(sw_old('work_email',$invite['email']??''))?>" <?=$invite?'readonly':''?>></label>
                <label><span>Password <small>At least 10 characters</small></span><input type="password" name="pass" autocomplete="new-password" minlength="10" required></label>
                <?php if(!$invite):?>
                <label>Business name<input name="company" autocomplete="organization" required value="<?=esc_attr(sw_old('company'))?>"></label>
                <label>Team size<select name="team_size" required><option value="">Choose one</option><?php foreach(SW_SIZES as $k=>$v):?><option value="<?=esc_attr($k)?>" <?=selected(sw_old('team_size'),$k,false)?>><?=esc_html($v)?></option><?php endforeach?></select></label>
                <?php endif?>
                <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                <button class="btn primary big wide" type="submit"><?=$invite?'Join the workspace':'Create my workspace'?></button>
                <p class="small-print">By signing up you agree to the terms of service and privacy policy.</p>
            </form>
            <?php endif?>
        <?php endif?>
    </div>
</div>
