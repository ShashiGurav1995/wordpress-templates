<?php defined('ABSPATH') || exit;
$is_signup=lwt_view()==='signup';
$token=lw_query('invite');
$invite=$token?lw_find_invite($token):null;
$logged=is_user_logged_in();
$plan=lw_query('plan');
?>
<div class="auth">
    <section class="auth-main">
        <?php lwt_brand()?>
        <div class="auth-box">
        <?php if($is_signup && $logged && !lw_org()):?>
            <?php if($invite):?>
                <h1 class="h-auth">Join <?=esc_html(lw_name($invite['org']))?></h1>
                <p class="sub">You were invited as <?=esc_html(LW_ROLES[$invite['role']][0])?>: <?=esc_html(mb_strtolower(LW_ROLES[$invite['role']][1]))?></p>
                <?php lwt_error('invite_accept')?>
                <form method="post"><?php lwt_nonce('invite_accept')?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><button class="btn primary big wide" type="submit">Join the workspace</button></form>
            <?php else:?>
                <h1 class="h-auth">Create your workspace</h1>
                <p class="sub">You're logged in as <?=esc_html(wp_get_current_user()->user_email)?>. Name the business whose documents you'll track.</p>
                <?php lwt_error('org_create')?>
                <form method="post" class="stack">
                    <?php lwt_nonce('org_create')?>
                    <label>Business name<input name="company" required autocomplete="organization" value="<?=esc_attr(lw_old('company'))?>"></label>
                    <label>Team size<select name="team_size"><?php foreach(LW_SIZES as $k=>$v):?><option value="<?=esc_attr($k)?>"><?=esc_html($v)?></option><?php endforeach?></select></label>
                    <button class="btn primary big wide" type="submit">Create workspace</button>
                </form>
            <?php endif?>
        <?php elseif($is_signup):?>
            <?php if($invite):?>
                <h1 class="h-auth">Join <?=esc_html(lw_name($invite['org']))?></h1>
                <p class="sub">Create your login to join as <?=esc_html(LW_ROLES[$invite['role']][0])?>. Already have one? <a href="<?=esc_url(lw_url('login',['next'=>lw_url('signup',['invite'=>$token])]))?>">Log in</a>.</p>
            <?php else:?>
                <h1 class="h-auth">Start tracking expiry dates</h1>
                <p class="sub">Free for 25 documents. <?=$plan==='business'?'Your first 14 days are on Business.':'Your first 14 days are on Team.'?> No card needed.</p>
            <?php endif?>
            <?php lwt_error('signup')?>
            <form method="post" class="stack" data-signup>
                <?php lwt_nonce('signup')?>
                <input type="hidden" name="invite" value="<?=esc_attr($invite?$token:'')?>">
                <input type="hidden" name="plan" value="<?=esc_attr($plan)?>">
                <label>Your name<input name="your_name" required autocomplete="name" value="<?=esc_attr(lw_old('your_name'))?>"></label>
                <label>Work email<input type="email" name="work_email" required autocomplete="email" value="<?=esc_attr(lw_old('work_email',$invite['email']??''))?>"></label>
                <label>Password <small>At least 10 characters</small>
                    <span class="pass"><input type="password" name="pass" required minlength="10" autocomplete="new-password" data-pass><button type="button" class="pass-eye" data-eye aria-label="Show password"><?=lwt_icon('eye',18)?></button></span>
                    <span class="meter" aria-hidden="true"><i data-meter></i></span>
                </label>
                <?php if(!$invite):?>
                <label>Business name<input name="company" required autocomplete="organization" value="<?=esc_attr(lw_old('company'))?>"></label>
                <label>Team size<select name="team_size" required><option value="">Choose one</option><?php foreach(LW_SIZES as $k=>$v):?><option value="<?=esc_attr($k)?>" <?=selected(lw_old('team_size'),$k,false)?>><?=esc_html($v)?></option><?php endforeach?></select></label>
                <?php endif?>
                <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                <button class="btn primary big wide" type="submit"><?=$invite?'Join the workspace':'Create my workspace'?></button>
                <p class="fine">By signing up you agree to the terms and privacy policy. Already have an account? <a href="<?=esc_url(lw_url('login'))?>">Log in</a>.</p>
            </form>
        <?php else:?>
            <h1 class="h-auth">Welcome back</h1>
            <p class="sub">Log in to see what's expiring.</p>
            <?php lwt_error('login')?>
            <form method="post" class="stack">
                <?php lwt_nonce('login')?>
                <input type="hidden" name="next" value="<?=esc_attr(lw_query('next'))?>">
                <label>Email or username<input name="login_email" required autocomplete="username" value="<?=esc_attr(lw_old('login_email'))?>"></label>
                <label>Password<span class="pass"><input type="password" name="pass" required autocomplete="current-password"><button type="button" class="pass-eye" data-eye aria-label="Show password"><?=lwt_icon('eye',18)?></button></span></label>
                <label class="check"><input type="checkbox" name="remember" value="1" checked>Keep me logged in</label>
                <button class="btn primary big wide" type="submit">Log in</button>
                <p class="fine"><a href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a> · New here? <a href="<?=esc_url(lw_url('signup'))?>">Start free</a></p>
            </form>
        <?php endif?>
        </div>
        <p class="auth-foot"><a href="<?=esc_url(home_url('/'))?>"><?=lwt_icon('chevron-left',15)?>Back to the site</a></p>
    </section>
    <aside class="auth-art" aria-hidden="true">
        <div class="auth-card">
            <div class="ac-head"><?=lwt_mark(28)?><b>This week</b><span class="pill st-due">3 due</span></div>
            <?php foreach([['Van 07 registration','critical','2 days left'],['Brightline Elevator COI','critical','6 days left'],['Fire extinguisher check','due','9 days left'],['CPR: Marcus Bell','valid','7 months left']] as $i=>[$t,$s,$d]):?>
            <div class="ac-row" style="--i:<?=$i?>"><span><?=esc_html($t)?></span><span class="pill st-<?=$s?>"><?=esc_html($d)?></span></div>
            <?php endforeach?>
            <div class="ac-msg"><?=lwt_icon('bell-ring',16)?>Reminder sent to Hannah and the driver</div>
        </div>
        <blockquote><b>"Nothing has lapsed since we moved off the spreadsheet."</b><span>The kind of sentence you'd like to say at your next audit.</span></blockquote>
    </aside>
</div>
