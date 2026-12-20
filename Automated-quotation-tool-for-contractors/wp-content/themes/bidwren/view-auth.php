<?php defined('ABSPATH') || exit;
$signup=bwt_view()==='signup';
$token=bw_query('invite',bw_old('invite'));
$invite=$token?bw_find_invite($token):null;
$logged=is_user_logged_in();
$plan=bw_query('plan');
?>
<div class="auth">
    <section class="auth-main">
        <?php bwt_brand()?>
        <?php if($logged && $invite):?>
            <h1 class="h-auth">Join <?=esc_html(bw_name($invite['org']))?></h1>
            <p class="lead">You were invited as <?=esc_html(BW_ROLES[$invite['role']][0])?>. <?=esc_html(BW_ROLES[$invite['role']][1])?></p>
            <form method="post" class="form">
                <?php bwt_nonce('invite_accept'); bwt_error('invite_accept')?>
                <input type="hidden" name="invite" value="<?=esc_attr($token)?>">
                <button class="btn primary big wide" type="submit">Join the workspace</button>
            </form>
        <?php elseif($logged):?>
            <h1 class="h-auth">Create your workspace</h1>
            <p class="lead">You're signed in but not part of a workspace yet.</p>
            <form method="post" class="form">
                <?php bwt_nonce('org_create'); bwt_error('org_create')?>
                <label class="field"><span>Company name</span><input name="company" required value="<?=esc_attr(bw_old('company'))?>"></label>
                <label class="field"><span>Trade</span><select name="trade" required><option value="">Choose your trade</option><?php foreach(BW_TRADES as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=selected(bw_old('trade'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                <button class="btn primary big wide" type="submit">Create workspace</button>
            </form>
        <?php elseif($signup):?>
            <h1 class="h-auth"><?=$invite?'Join '.esc_html(bw_name($invite['org'])):'Start quoting free'?></h1>
            <p class="lead"><?=$invite?esc_html('You were invited as '.BW_ROLES[$invite['role']][0].'. Create your login to join.'):'Your workspace comes with a price book and job templates for your trade, and a 14-day Crew trial.'?></p>
            <?php if($token && !$invite):?><p class="form-error" role="alert"><?=bwt_icon('triangle-alert',18)?><span>This invite link has expired or was revoked. Ask for a new one, or create your own workspace below.</span></p><?php endif?>
            <form method="post" class="form" data-signup>
                <?php bwt_nonce('signup'); bwt_error('signup')?>
                <?php if($invite):?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><?php endif?>
                <label class="field"><span>Your name</span><input name="your_name" required autocomplete="name" value="<?=esc_attr(bw_old('your_name'))?>"></label>
                <label class="field"><span>Work email</span><input type="email" name="work_email" required autocomplete="email" value="<?=esc_attr(bw_old('work_email',$invite['email']??''))?>" <?=$invite?'readonly':''?>></label>
                <label class="field"><span>Password <em>At least 10 characters</em></span>
                    <span class="pass-wrap"><input type="password" name="pass" required minlength="10" autocomplete="new-password"><button type="button" class="pass-toggle" data-pass-toggle aria-pressed="false"><?=bwt_icon('eye',18)?><span class="sr">Show password</span></button></span>
                </label>
                <?php if(!$invite):?>
                <label class="field"><span>Company name</span><input name="company" required autocomplete="organization" value="<?=esc_attr(bw_old('company'))?>"></label>
                <div class="field-row">
                    <label class="field"><span>Trade</span><select name="trade" required><option value="">Choose your trade</option><?php foreach(BW_TRADES as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=selected(bw_old('trade'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                    <label class="field"><span>Team size</span><select name="team_size"><?php foreach(['Just me','2-5','6-15','16+'] as $s):?><option <?=selected(bw_old('team_size'),$s,false)?>><?=esc_html($s)?></option><?php endforeach?></select></label>
                </div>
                <?php endif?>
                <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                <button class="btn primary big wide" type="submit"><?=$invite?'Join the workspace':'Create my workspace'?></button>
                <p class="fine">Already have an account? <a href="<?=esc_url(bw_url('login'))?>">Log in</a></p>
            </form>
        <?php else:?>
            <h1 class="h-auth">Log in to Bidwren</h1>
            <p class="lead">Pick up where your quotes left off.</p>
            <form method="post" class="form">
                <?php bwt_nonce('login'); bwt_error('login')?>
                <input type="hidden" name="next" value="<?=esc_attr(bw_query('next'))?>">
                <label class="field"><span>Email</span><input name="login_email" required autocomplete="username" value="<?=esc_attr(bw_old('login_email'))?>"></label>
                <label class="field"><span>Password <a href="<?=esc_url(wp_lostpassword_url())?>">Forgot it?</a></span>
                    <span class="pass-wrap"><input type="password" name="pass" required autocomplete="current-password"><button type="button" class="pass-toggle" data-pass-toggle aria-pressed="false"><?=bwt_icon('eye',18)?><span class="sr">Show password</span></button></span>
                </label>
                <label class="check"><input type="checkbox" name="remember" value="1" checked> Keep me logged in on this device</label>
                <button class="btn primary big wide" type="submit">Log in</button>
                <p class="fine">New to Bidwren? <a href="<?=esc_url(bw_url('signup'))?>">Create a free workspace</a></p>
            </form>
        <?php endif?>
    </section>
    <aside class="auth-art" aria-hidden="true">
        <div class="auth-card">
            <div class="mq-head"><b>Q-1007</b><span class="status s-accepted">Accepted</span></div>
            <div class="mq-measure"><span>Wall area</span><b>1,450 sq ft</b></div>
            <p class="auth-sig">Hannah Okafor</p>
            <p class="auth-start"><?=bwt_icon('calendar-check',18)?>Starts Mon, the 9th</p>
        </div>
        <blockquote>“The client has it before I back out of the driveway.”<cite>Sample review, painting contractor</cite></blockquote>
        <?php if($plan && isset(BW_PLANS[$plan]) && $signup):?><p class="auth-plan">You picked <?=esc_html(BW_PLANS[$plan]['name'])?>. Every workspace starts on a free Crew trial; choose your plan any time from Billing.</p><?php endif?>
    </aside>
</div>
