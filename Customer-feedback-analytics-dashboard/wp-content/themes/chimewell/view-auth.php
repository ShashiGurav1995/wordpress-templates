<?php defined('ABSPATH') || exit;
$is_signup=cwt_view()==='signup';
$token=cw_query('invite');
$invite=$token?cw_find_invite($token):null;
$logged=is_user_logged_in();
$plan=cw_query('plan');
?>
<div class="auth">
    <section class="auth-main">
        <?php cwt_brand()?>
        <div class="auth-box">
        <?php if($is_signup && $logged && !cw_org()):?>
            <?php if($invite):?>
                <h1 class="h-auth">Join <?=esc_html(cw_name($invite['org']))?></h1>
                <p class="muted">You were invited as <b><?=esc_html(CW_ROLES[$invite['role']][0])?></b>.</p>
                <form method="post" class="form"><?php cwt_nonce('invite_accept'); cwt_error('invite_accept')?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><button class="btn primary big wide">Join the workspace</button></form>
            <?php else:?>
                <h1 class="h-auth">Create your workspace</h1>
                <p class="muted">You're logged in as <?=esc_html(wp_get_current_user()->user_email)?>.</p>
                <form method="post" class="form">
                    <?php cwt_nonce('org_create'); cwt_error('org_create')?>
                    <label>Business name<input name="company" required value="<?=esc_attr(cw_old('company'))?>"></label>
                    <label>Industry<select name="industry" required><option value="">Choose…</option><?php foreach(CW_INDUSTRIES as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=cw_old('industry')===$k?'selected':''?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                    <button class="btn primary big wide">Create workspace</button>
                </form>
            <?php endif?>
        <?php elseif($is_signup):?>
            <?php if($token && !$invite):?><p class="form-error" role="alert"><?=cwt_icon('triangle-alert',18)?><span>This invite link is no longer valid. Ask your teammate for a new one, or create your own workspace below.</span></p><?php endif?>
            <h1 class="h-auth"><?=$invite?'Join '.esc_html(cw_name($invite['org'])).' on Chimewell':'Start hearing your customers'?></h1>
            <p class="muted"><?=$invite?'You were invited as '.esc_html(CW_ROLES[$invite['role']][0]).'. Create your login to join.':'Free for 150 responses a month. Your workspace starts with a 14-day Growth trial, no card needed.'?></p>
            <form method="post" class="form" data-signup>
                <?php cwt_nonce('signup'); cwt_error('signup')?>
                <?php if($invite):?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><?php endif?>
                <label>Your name<input name="your_name" required autocomplete="name" value="<?=esc_attr(cw_old('your_name'))?>"></label>
                <label>Work email<input type="email" name="work_email" required autocomplete="email" value="<?=esc_attr(cw_old('work_email',$invite['email']??''))?>" <?=$invite?'readonly':''?>></label>
                <label>Password <span class="opt">At least 10 characters</span><span class="pass"><input type="password" name="pass" required minlength="10" autocomplete="new-password" data-pass><button type="button" class="icon-btn" data-show-pass aria-label="Show password"><?=cwt_icon('eye',18)?></button></span><span class="meter" data-meter><i></i></span></label>
                <?php if(!$invite):?>
                <label>Business name<input name="company" required autocomplete="organization" value="<?=esc_attr(cw_old('company'))?>"></label>
                <label>Industry<select name="industry" required><option value="">Choose…</option><?php foreach(CW_INDUSTRIES as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=cw_old('industry')===$k?'selected':''?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                <label>Locations or channels <span class="opt">Optional, one per line or comma separated</span><textarea name="locations" rows="2" placeholder="Main Street, Online store"><?=esc_textarea(cw_old_text('locations'))?></textarea></label>
                <?php endif?>
                <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                <button class="btn primary big wide" type="submit"><?=$invite?'Join the workspace':'Create my workspace'?><?=cwt_icon('arrow-right',18)?></button>
                <p class="small muted">By signing up you agree to use Chimewell for feedback your customers chose to give you.<?=$plan && isset(CW_PLANS[$plan])?' You picked '.esc_html(CW_PLANS[$plan]['name']).'; you can choose it in Billing at any time.':''?></p>
            </form>
            <p class="switch-auth">Already have an account? <a href="<?=esc_url(cw_url('login'))?>">Log in</a></p>
        <?php else:?>
            <h1 class="h-auth">Welcome back</h1>
            <p class="muted">Log in to your Chimewell workspace.</p>
            <form method="post" class="form">
                <?php cwt_nonce('login'); cwt_error('login')?>
                <input type="hidden" name="next" value="<?=esc_attr(cw_query('next'))?>">
                <label>Email or username<input name="login_email" required autocomplete="username" value="<?=esc_attr(cw_old('login_email'))?>"></label>
                <label>Password<span class="pass"><input type="password" name="pass" required autocomplete="current-password"><button type="button" class="icon-btn" data-show-pass aria-label="Show password"><?=cwt_icon('eye',18)?></button></span></label>
                <label class="check"><input type="checkbox" name="remember" value="1" checked> Keep me logged in</label>
                <button class="btn primary big wide" type="submit">Log in<?=cwt_icon('log-in',18)?></button>
                <p class="small"><a href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a></p>
            </form>
            <p class="switch-auth">New to Chimewell? <a href="<?=esc_url(cw_url('signup'))?>">Start free</a></p>
        <?php endif?>
        </div>
        <p class="auth-foot"><a href="<?=esc_url(home_url('/'))?>"><?=cwt_icon('arrow-left-right',14)?>Back to the website</a></p>
    </section>
    <aside class="auth-side" aria-hidden="true">
        <div class="as-inner">
            <div class="as-card c1"><span class="score s-promoter"><b>10</b><small>/10</small></span><p>"Best oat latte in the neighborhood."</p><p class="tag-chips"><span class="chip" style="--c:#7FC8BE">Coffee &amp; drinks</span></p></div>
            <div class="as-card c2"><span class="score s-detractor"><b>3</b><small>/10</small></span><p>"Mobile order wasn't ready for 20 minutes."</p><p class="tag-chips"><span class="chip" style="--c:#F6A3B0">Mobile ordering</span><span class="chip" style="--c:#F7C77A">Wait time</span></p><span class="ring-badge"><?=cwt_icon('bell-ring',16)?></span></div>
            <div class="as-card c3"><span class="status st-closed">Closed</span><p>"Hi Dev, I'm sorry. Your next drink is on us."</p></div>
            <h2>Every comment tagged, every unhappy customer answered.</h2>
        </div>
    </aside>
</div>
