<?php defined('ABSPATH') || exit;
$signup=dst_view()==='signup';
$token=ds_query('invite')?:ds_old('invite');
$invite=$token?ds_find_invite($token):null;
$logged=is_user_logged_in();
$plan=ds_query('plan');
?>
<div class="auth">
    <div class="auth-side" aria-hidden="true">
        <?php dst_brand('brand light')?>
        <div class="auth-art">
            <div class="aa-card c1"><span class="chip" style="--c:<?=esc_attr(ds_color('amber'))?>"><?=dst_icon('tree-palm',14)?>Vacation</span><b>Thu to Fri · 2 days</b><span class="state st-approved">Approved</span></div>
            <div class="aa-card c2"><span class="live"></span><b>Clocked in 6:58 am</b><small>On time</small></div>
            <div class="aa-card c3"><svg viewBox="0 0 44 44"><circle class="track" cx="22" cy="22" r="18"/><circle class="fill" cx="22" cy="22" r="18" pathLength="100"/></svg><b>13</b><small>days left</small></div>
        </div>
        <p class="auth-quote">"Nobody has double-booked Christmas week since."<small>Sample review, Ortega Family Bakery</small></p>
    </div>
    <div class="auth-main">
        <a class="back" href="<?=esc_url(home_url('/'))?>"><?=dst_icon('chevron-left',16)?>Back to the site</a>
        <div class="auth-box" data-reveal>
<?php if($signup && $logged && !ds_org()):?>
            <h1 class="h-sub"><?=$invite?'Join '.esc_html(ds_name($invite['org'])):'Create your workspace'?></h1>
            <?php if($invite):?>
                <p class="muted">You're signed in as <?=esc_html(wp_get_current_user()->user_email)?>.</p>
                <form method="post" class="stack-form"><?php dst_nonce('invite_accept'); dst_error('invite_accept')?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><button class="btn primary wide lg">Join the workspace</button></form>
            <?php else:?>
                <form method="post" class="stack-form">
                    <?php dst_nonce('org_create'); dst_error('org_create')?>
                    <label>Business name<input name="company" value="<?=esc_attr(ds_old('company'))?>" required></label>
                    <label>Kind of business<select name="industry" required><option value="">Choose</option><?php foreach(DS_INDUSTRIES as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=selected(ds_old('industry'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                    <button class="btn primary wide lg">Create workspace</button>
                </form>
            <?php endif?>
<?php elseif($signup):?>
            <h1 class="h-sub"><?=$invite?'Join '.esc_html(ds_name($invite['org'])).' on Daysprig':'Start free'?></h1>
            <p class="muted"><?=$invite?'You were invited as '.esc_html(DS_ROLES[$invite['role']][0]).'. Create your login to request time off and clock in.':($plan && isset(DS_PLANS[$plan]) && $plan!=='sprout'?'Your workspace starts on a 14-day '.esc_html(DS_PLANS[DS_TRIAL_PLAN]['name']).' trial. No card needed.':'Free for up to five people. Every new workspace gets a 14-day Team trial.')?></p>
            <form method="post" class="stack-form">
                <?php dst_nonce('signup'); dst_error('signup')?>
                <?php if($invite):?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><?php endif?>
                <label>Your name<input name="your_name" value="<?=esc_attr(ds_old('your_name'))?>" autocomplete="name" required></label>
                <label>Work email<input type="email" name="work_email" value="<?=esc_attr(ds_old('work_email',$invite['email']??''))?>" autocomplete="email" required></label>
                <label>Password <span class="opt">10+ characters</span><span class="pass"><input type="password" name="pass" minlength="10" autocomplete="new-password" required><button type="button" class="icon-btn" data-pass-toggle aria-pressed="false"><?=dst_icon('eye',18)?><span class="sr">Show password</span></button></span></label>
                <?php if(!$invite):?>
                <label>Business name<input name="company" value="<?=esc_attr(ds_old('company'))?>" autocomplete="organization" required></label>
                <div class="two">
                    <label>Kind of business<select name="industry" required><option value="">Choose</option><?php foreach(DS_INDUSTRIES as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=selected(ds_old('industry'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                    <label>Team size<select name="team_size"><?php foreach(['1-5','6-15','16-50','51+'] as $s):?><option <?=selected(ds_old('team_size'),$s,false)?>><?=esc_html($s)?></option><?php endforeach?></select></label>
                </div>
                <?php endif?>
                <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                <button class="btn primary wide lg" type="submit"><?=$invite?'Join the team':'Create my workspace'?></button>
                <p class="fine">Already have an account? <a href="<?=esc_url(ds_url('login'))?>">Log in</a></p>
            </form>
<?php else:?>
            <h1 class="h-sub">Welcome back</h1>
            <p class="muted">Log in to request time off, approve requests or clock in.</p>
            <form method="post" class="stack-form">
                <?php dst_nonce('login'); dst_error('login')?>
                <input type="hidden" name="next" value="<?=esc_attr(ds_query('next'))?>">
                <label>Email or username<input name="login_email" value="<?=esc_attr(ds_old('login_email'))?>" autocomplete="username" required></label>
                <label>Password<span class="pass"><input type="password" name="pass" autocomplete="current-password" required><button type="button" class="icon-btn" data-pass-toggle aria-pressed="false"><?=dst_icon('eye',18)?><span class="sr">Show password</span></button></span></label>
                <label class="check"><input type="checkbox" name="remember" value="1" checked> Keep me logged in</label>
                <button class="btn primary wide lg" type="submit">Log in</button>
                <p class="fine"><a href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a> · New here? <a href="<?=esc_url(ds_url('signup'))?>">Start free</a></p>
            </form>
<?php endif?>
        </div>
    </div>
</div>
