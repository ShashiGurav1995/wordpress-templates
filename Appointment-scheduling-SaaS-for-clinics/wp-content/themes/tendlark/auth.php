<?php
$notice=$GLOBALS['tl_notice']??'';
$mode=is_page('signup')?'signup':(is_page('invite')?'invite':'login');
$plan=tl_query('plan');
$tzs=['America/New_York','America/Chicago','America/Denver','America/Phoenix','America/Los_Angeles','America/Anchorage','Pacific/Honolulu','America/Toronto','America/Vancouver','Europe/London','Europe/Dublin','Europe/Paris','Europe/Berlin','Africa/Johannesburg','Asia/Dubai','Asia/Kolkata','Asia/Singapore','Australia/Sydney','Australia/Perth','Pacific/Auckland'];
$tz_default=tt_old('tz',wp_timezone_string());
if($mode==='invite'){
    [$inv_ws,$inv]=tl_invite_find(tl_query('ws',tl_post('ws')),tl_query('invite',tl_post('invite')));
}
?>
<div class="auth">
    <div class="auth-form">
        <?php if($mode==='signup'):?>
        <h1>Start your free trial</h1>
        <p class="muted">14 days of the Clinic plan for your whole team. No card needed.<?php if(isset(TL_PLANS[$plan])&&$plan!=='clinic'):?> You picked <?=esc_html(TL_PLANS[$plan]['label'])?>: switch to it in Billing whenever you like.<?php endif?></p>
        <?php if($notice):?><p class="notice err" role="alert"><?=tt_icon('triangle-alert',18)?><?=esc_html($notice)?></p><?php endif?>
        <form method="post" class="form" novalidate>
            <?php tt_nonce('signup')?>
            <input type="hidden" name="tl_t" value="<?=esc_attr(tl_form_time())?>">
            <div class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
            <div class="grid2">
                <label class="field"><span>Your full name</span><input name="full_name" required autocomplete="name" value="<?=tt_old('full_name')?>"></label>
                <label class="field"><span>Work email</span><input type="email" name="email" required autocomplete="email" value="<?=tt_old('email')?>"></label>
            </div>
            <label class="field"><span>Password <small>at least 10 characters</small></span>
                <span class="pw"><input type="password" name="pass" required minlength="10" autocomplete="new-password" data-strength><button type="button" class="pw-toggle" aria-label="Show password"><?=tt_icon('eye',18)?></button></span>
                <span class="meter" aria-hidden="true"><i></i></span>
            </label>
            <label class="field"><span>Clinic name</span><input name="clinic" required value="<?=tt_old('clinic')?>" placeholder="e.g. Harbourside Physio"></label>
            <div class="grid2">
                <label class="field"><span>Kind of clinic</span><select name="specialty" required><option value="">Choose…</option><?php foreach(TL_SPECIALTIES as $k=>$l):?><option value="<?=esc_attr($k)?>" <?php selected(tt_old('specialty'),$k)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                <label class="field"><span>Timezone</span><select name="tz" data-tz><?php foreach(array_unique(array_merge([$tz_default],$tzs)) as $z):?><option value="<?=esc_attr($z)?>" <?php selected($tz_default,$z)?>><?=esc_html(str_replace('_',' ',$z))?></option><?php endforeach?></select></label>
            </div>
            <label class="check"><input type="checkbox" name="agree" value="1" <?php checked(!empty($_POST['agree']))?>><span>I agree to the terms and to Tendlark storing my clinic's scheduling data.</span></label>
            <button class="btn btn-primary btn-block"><span>Create my clinic</span><?=tt_icon('arrow-right',18)?></button>
        </form>
        <p class="auth-switch">Already using Tendlark? <a href="<?=esc_url(tl_url('login'))?>">Log in</a></p>

        <?php elseif($mode==='invite'):?>
        <?php if(empty($inv)):?>
        <h1>This invitation can't be used</h1>
        <p class="muted">It has expired, been withdrawn or already been used. Ask your clinic's owner or admin to send a new one.</p>
        <a class="btn btn-primary" href="<?=esc_url(tl_url('login'))?>"><span>Go to log in</span></a>
        <?php else:?>
        <h1>Join <?=esc_html($inv_ws->post_title)?></h1>
        <p class="muted">You've been invited as <b><?=esc_html(TL_ROLES[$inv['role']])?></b>. <?=esc_html(TL_ROLE_NOTES[$inv['role']])?></p>
        <?php if($notice):?><p class="notice err" role="alert"><?=tt_icon('triangle-alert',18)?><?=esc_html($notice)?></p><?php endif?>
        <form method="post" class="form">
            <?php tt_nonce('invite_accept')?>
            <input type="hidden" name="ws" value="<?=(int)$inv_ws->ID?>"><input type="hidden" name="invite" value="<?=esc_attr(tl_query('invite',tl_post('invite')))?>">
            <label class="field"><span>Email</span><input type="email" value="<?=esc_attr($inv['email'])?>" readonly></label>
            <label class="field"><span>Your full name</span><input name="full_name" required autocomplete="name" value="<?=tt_old('full_name')?>"></label>
            <label class="field"><span>Choose a password <small>at least 10 characters</small></span><span class="pw"><input type="password" name="pass" required minlength="10" autocomplete="new-password" data-strength><button type="button" class="pw-toggle" aria-label="Show password"><?=tt_icon('eye',18)?></button></span><span class="meter" aria-hidden="true"><i></i></span></label>
            <button class="btn btn-primary btn-block"><span>Join the team</span><?=tt_icon('arrow-right',18)?></button>
        </form>
        <?php endif?>

        <?php else:?>
        <h1>Welcome back</h1>
        <p class="muted">Log in to your clinic's workspace.</p>
        <?php if($notice):?><p class="notice err" role="alert"><?=tt_icon('triangle-alert',18)?><?=esc_html($notice)?></p><?php endif?>
        <form method="post" class="form">
            <?php tt_nonce('login')?>
            <label class="field"><span>Email</span><input name="email" required autocomplete="username" value="<?=tt_old('email')?>"></label>
            <label class="field"><span>Password <a class="field-link" href="<?=esc_url(wp_lostpassword_url(tl_url('login')))?>">Forgot it?</a></span><span class="pw"><input type="password" name="pass" required autocomplete="current-password"><button type="button" class="pw-toggle" aria-label="Show password"><?=tt_icon('eye',18)?></button></span></label>
            <label class="check"><input type="checkbox" name="remember" value="1"><span>Keep me logged in on this device</span></label>
            <button class="btn btn-primary btn-block"><span>Log in</span><?=tt_icon('log-in',18)?></button>
        </form>
        <p class="auth-switch">New to Tendlark? <a href="<?=esc_url(tl_url('signup'))?>">Start a free trial</a></p>
        <?php endif?>
    </div>

    <aside class="auth-art" aria-hidden="true">
        <div class="hero-sky dark"><i class="blob b1"></i><i class="blob b2"></i></div>
        <div class="auth-art-inner">
            <p class="aa-kicker"><?=tt_mark(26)?>Your first afternoon</p>
            <ol class="aa-steps">
                <?php foreach([['building-2','Create your clinic','Services are pre-filled for your specialty.'],['user-plus','Invite the team','Each person gets the right role.'],['clock','Check working hours','Inside your opening hours.'],['link','Share your booking link','On your site, emails and voicemail.']] as $i=>[$ic,$t,$d]):?>
                <li style="--i:<?=$i?>"><span><?=tt_icon($ic,18)?></span><div><b><?=esc_html($t)?></b><small><?=esc_html($d)?></small></div></li>
                <?php endforeach?>
            </ol>
            <div class="aa-week">
                <?php for($d=0;$d<5;$d++):?><div class="aa-day"><small><?=esc_html(['Mon','Tue','Wed','Thu','Fri'][$d])?></small><?php for($s=0;$s<6;$s++): $on=(($d*7+$s*3)%5)<3;?><i class="<?=$on?'on':''?>" style="--k:<?=$d*6+$s?>"></i><?php endfor?></div><?php endfor?>
            </div>
        </div>
    </aside>
</div>
