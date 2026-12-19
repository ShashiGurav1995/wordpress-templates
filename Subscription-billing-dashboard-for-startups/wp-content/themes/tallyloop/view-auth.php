<?php defined('ABSPATH') || exit;
$signup=tlt_view()==='signup';
$token=tl_query('invite');
$invite=$token?tl_find_invite($token):null;
$logged=is_user_logged_in();
$plan=tl_query('plan');
?>
<div class="auth">
    <div class="auth-side">
        <?php tlt_brand('brand light')?>
        <div class="auth-pitch">
            <h2><?=$signup?'Your first renewal runs tonight.':'Welcome back.'?></h2>
            <ul class="ticks light">
                <li><?=tlt_icon('check',18)?>Starter plans for what you sell, ready to edit</li>
                <li><?=tlt_icon('check',18)?>14 days of Growth, no card needed</li>
                <li><?=tlt_icon('check',18)?>Test mode until you connect payments</li>
            </ul>
        </div>
        <svg class="auth-ring" viewBox="0 0 200 200" aria-hidden="true"><circle cx="100" cy="100" r="80"/><circle cx="100" cy="100" r="80" class="spin" pathLength="100"/></svg>
    </div>
    <div class="auth-main">
        <a class="auth-back" href="<?=esc_url(home_url('/'))?>"><?=tlt_icon('chevron-left',18)?>Back to the site</a>
        <?php if(!$signup):?>
            <h1>Log in to Tallyloop</h1>
            <form method="post" class="stack">
                <?php tlt_nonce('login'); tlt_error('login')?>
                <input type="hidden" name="next" value="<?=esc_attr(tl_query('next'))?>">
                <label class="field"><span>Email or username</span><input name="login_email" required autocomplete="username" value="<?=esc_attr(tl_old('login_email'))?>"></label>
                <label class="field"><span>Password</span><span class="pass"><input type="password" name="pass" required autocomplete="current-password"><button type="button" class="icon-btn" data-pass-toggle aria-pressed="false"><?=tlt_icon('eye',18)?><span class="sr">Show password</span></button></span></label>
                <label class="check"><input type="checkbox" name="remember" value="1"> Keep me logged in</label>
                <button class="btn primary big block" type="submit">Log in</button>
            </form>
            <p class="auth-alt">New to Tallyloop? <a href="<?=esc_url(tl_url('signup'))?>">Create a workspace</a></p>
            <p class="auth-alt"><a href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a></p>
        <?php elseif($logged && !tl_org()):?>
            <h1><?=$invite?'Join '.esc_html(tl_name($invite['org'])):'Create your workspace'?></h1>
            <?php if($invite):?>
                <form method="post" class="stack">
                    <?php tlt_nonce('invite_accept'); tlt_error('invite_accept')?>
                    <input type="hidden" name="invite" value="<?=esc_attr($token)?>">
                    <p>You were invited as <b><?=esc_html(TL_ROLES[$invite['role']][0])?></b>.</p>
                    <button class="btn primary big block" type="submit">Join the workspace</button>
                </form>
            <?php else:?>
                <form method="post" class="stack">
                    <?php tlt_nonce('org_create'); tlt_error('org_create')?>
                    <label class="field"><span>Startup name</span><input name="company" required value="<?=esc_attr(tl_old('company'))?>"></label>
                    <fieldset class="model-pick"><legend>What do you sell?</legend>
                        <?php foreach(TL_MODELS as $k=>[$label,$icon]):?><label><input type="radio" name="model" value="<?=esc_attr($k)?>" <?=checked(tl_old('model','saas'),$k,false)?>><span><?=tlt_icon($icon,20)?><?=esc_html($label)?></span></label><?php endforeach?>
                    </fieldset>
                    <button class="btn primary big block" type="submit">Create workspace</button>
                </form>
            <?php endif?>
        <?php else:?>
            <h1><?=$invite?'Join '.esc_html(tl_name($invite['org'])).' on Tallyloop':'Start free'?></h1>
            <p class="auth-sub"><?=$invite?'You were invited as '.esc_html(TL_ROLES[$invite['role']][0]).'. Sign up with '.esc_html($invite['email']).'.':($plan && isset(TL_PLANS[$plan]) && $plan!=='seed'?'You\'ll start with 14 days of '.esc_html(TL_PLANS[$plan]['name']).'. Choose a plan any time.':'Free up to 50 subscriptions. Upgrade when you need retries and exports.')?></p>
            <form method="post" class="stack">
                <?php tlt_nonce('signup'); tlt_error('signup')?>
                <?php if($token):?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><?php endif?>
                <div class="field-row">
                    <label class="field"><span>Your name</span><input name="your_name" required autocomplete="name" value="<?=esc_attr(tl_old('your_name'))?>"></label>
                    <label class="field"><span>Work email</span><input type="email" name="work_email" required autocomplete="email" value="<?=esc_attr(tl_old('work_email',$invite['email']??''))?>"></label>
                </div>
                <label class="field"><span>Password <em>At least 10 characters</em></span><span class="pass"><input type="password" name="pass" required minlength="10" autocomplete="new-password"><button type="button" class="icon-btn" data-pass-toggle aria-pressed="false"><?=tlt_icon('eye',18)?><span class="sr">Show password</span></button></span></label>
                <?php if(!$invite):?>
                <div class="field-row">
                    <label class="field"><span>Startup name</span><input name="company" required autocomplete="organization" value="<?=esc_attr(tl_old('company'))?>"></label>
                    <label class="field"><span>Where you are today</span><select name="stage"><?php foreach(TL_STAGES as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected(tl_old('stage','early'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                </div>
                <fieldset class="model-pick"><legend>What do you sell? <em>We'll add starter plans you can edit</em></legend>
                    <?php foreach(TL_MODELS as $k=>[$label,$icon]):?><label><input type="radio" name="model" value="<?=esc_attr($k)?>" <?=checked(tl_old('model','saas'),$k,false)?>><span><?=tlt_icon($icon,20)?><?=esc_html($label)?></span></label><?php endforeach?>
                </fieldset>
                <?php endif?>
                <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                <button class="btn primary big block" type="submit"><?=$invite?'Join the workspace':'Create my workspace'?></button>
            </form>
            <p class="auth-alt">Already have an account? <a href="<?=esc_url(tl_url('login'))?>">Log in</a></p>
        <?php endif?>
    </div>
</div>
