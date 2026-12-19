<?php defined('ABSPATH') || exit;
$signup=vft_view()==='signup';
$token=vf_query('invite')?:vf_old('invite');
$invite=$token?vf_find_invite($token):null;
$logged=is_user_logged_in();
$plan=vf_query('plan');
$volumes=['1-10'=>'1 to 10','11-50'=>'11 to 50','51-200'=>'51 to 200','200+'=>'More than 200'];
$industry_select=function() { ?>
    <label>Industry<select name="industry" required><option value="">Choose</option><?php foreach(VF_INDUSTRIES as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=selected(vf_old('industry'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
<?php };
?>
<div class="auth">
    <div class="auth-side">
        <?php vft_brand('brand light')?>
        <div class="auth-art" aria-hidden="true">
            <div class="aa-card c1 fold"><span class="aa-ico"><?=vft_icon('file-text',16)?></span><b>Form W-9</b><span class="dstate ds-approved"><?=vft_icon('circle-check',14)?>Approved</span></div>
            <div class="aa-card c2 fold"><span class="aa-ico"><?=vft_icon('shield-check',16)?></span><b>Certificate of insurance</b><span class="dstate ds-expiring"><?=vft_icon('hourglass',14)?>Renewal asked</span></div>
            <div class="aa-card c3"><?=vft_ring(80,54)?><b>Coldline Refrigeration</b><small>4 of 5 sent</small></div>
            <div class="aa-seal"><?=vft_icon('stamp',28)?></div>
        </div>
        <p class="auth-quote">Every vendor, one checklist, one sign-off.</p>
    </div>
    <div class="auth-main">
        <a class="back" href="<?=esc_url(home_url('/'))?>"><?=vft_icon('chevron-left',16)?>Back to the site</a>
        <div class="auth-box" data-reveal>
<?php if($signup && $logged && !vf_org()):?>
            <h1 class="h-sub"><?=$invite?'Join '.esc_html(vf_name($invite['org'])):'Create your workspace'?></h1>
            <?php if($invite):?>
                <p class="muted">You're signed in as <?=esc_html(wp_get_current_user()->user_email)?>.</p>
                <form method="post" class="stack-form"><?php vft_nonce('invite_accept'); vft_error('invite_accept')?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><button class="btn primary wide lg">Join the workspace</button></form>
            <?php else:?>
                <form method="post" class="stack-form">
                    <?php vft_nonce('org_create'); vft_error('org_create')?>
                    <label>Business name<input name="company" value="<?=esc_attr(vf_old('company'))?>" required></label>
                    <?php $industry_select()?>
                    <button class="btn primary wide lg">Create workspace</button>
                </form>
            <?php endif?>
<?php elseif($signup):?>
            <h1 class="h-sub"><?=$invite?'Join '.esc_html(vf_name($invite['org'])).' on Vouchfold':'Start free'?></h1>
            <p class="muted"><?=$invite?'You were invited as '.esc_html(VF_ROLES[$invite['role']][0]).'. '.esc_html(VF_ROLES[$invite['role']][1]):($plan && isset(VF_PLANS[$plan]) && $plan!=='starter'?'Your workspace starts on a 14-day '.esc_html(VF_PLANS[VF_TRIAL_PLAN]['name']).' trial. No card needed.':'Free for up to 15 vendors. Every new workspace gets a 14-day Growth trial.')?></p>
            <form method="post" class="stack-form">
                <?php vft_nonce('signup'); vft_error('signup')?>
                <?php if($invite):?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><?php endif?>
                <label>Your name<input name="your_name" value="<?=esc_attr(vf_old('your_name'))?>" autocomplete="name" required></label>
                <label>Work email<input type="email" name="work_email" value="<?=esc_attr(vf_old('work_email',$invite['email']??''))?>" autocomplete="email" required></label>
                <label>Password <span class="opt">10+ characters</span><span class="pass"><input type="password" name="pass" minlength="10" autocomplete="new-password" required><button type="button" class="icon-btn" data-pass-toggle aria-pressed="false"><?=vft_icon('eye',18)?><span class="sr">Show password</span></button></span></label>
                <?php if(!$invite):?>
                <label>Business name<input name="company" value="<?=esc_attr(vf_old('company'))?>" autocomplete="organization" required></label>
                <div class="two">
                    <?php $industry_select()?>
                    <label>New vendors a year<select name="volume"><?php foreach($volumes as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected(vf_old('volume'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                </div>
                <?php endif?>
                <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                <button class="btn primary wide lg" type="submit"><?=$invite?'Join the team':'Create my workspace'?></button>
                <p class="fine">Already have an account? <a href="<?=esc_url(vf_url('login'))?>">Log in</a></p>
            </form>
<?php else:?>
            <h1 class="h-sub">Welcome back</h1>
            <p class="muted">Log in to invite vendors, review documents and approve new suppliers.</p>
            <form method="post" class="stack-form">
                <?php vft_nonce('login'); vft_error('login')?>
                <input type="hidden" name="next" value="<?=esc_attr(vf_query('next'))?>">
                <label>Email or username<input name="login_email" value="<?=esc_attr(vf_old('login_email'))?>" autocomplete="username" required></label>
                <label>Password<span class="pass"><input type="password" name="pass" autocomplete="current-password" required><button type="button" class="icon-btn" data-pass-toggle aria-pressed="false"><?=vft_icon('eye',18)?><span class="sr">Show password</span></button></span></label>
                <label class="check"><input type="checkbox" name="remember" value="1" checked> Keep me logged in</label>
                <button class="btn primary wide lg" type="submit">Log in</button>
                <p class="fine"><a href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a> · New here? <a href="<?=esc_url(vf_url('signup'))?>">Start free</a></p>
            </form>
            <p class="vendor-note"><?=vft_icon('info',16)?><span>Are you a vendor? You don't need an account. Use the private link in the email you were sent.</span></p>
<?php endif?>
        </div>
    </div>
</div>
