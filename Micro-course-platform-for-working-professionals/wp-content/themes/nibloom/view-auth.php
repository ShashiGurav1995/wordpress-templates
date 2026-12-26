<?php defined('ABSPATH') || exit;
$signup=nbt_view()==='signup';
$invite=nb_find_invite(nb_query('invite'));
$next=nb_query('next');
$role=nb_old('role',in_array(nb_query('role'),['learn','teach','team'],true)?nb_query('role'):'learn');
$plan=nb_query('plan')==='plus'?'plus':'';
$logged=is_user_logged_in();
?>
<div class="auth">
    <div class="auth-side" aria-hidden="true">
        <?php nbt_brand('brand light')?>
        <div class="auth-art">
            <?=nbt_bloom(4,6,170,'#E8457A',false)?>
            <p class="auth-quote">“Ten minutes before my 9:30 every day. Three certificates since spring.”</p>
            <small>Maya Patel, operations analyst (sample)</small>
        </div>
        <ul class="auth-points"><li><?=nbt_icon('clock',17)?>Lessons of 5 to 10 minutes</li><li><?=nbt_icon('list-checks',17)?>Quizzes that explain every answer</li><li><?=nbt_icon('award',17)?>A certificate for every course</li></ul>
    </div>
    <div class="auth-main">
        <a class="auth-brand" href="<?=esc_url(home_url('/'))?>"><?=nbt_mark(34)?><span>Nibloom</span></a>
        <?php if($invite):?>
            <p class="invite-note"><?=nbt_icon('users',18)?><span>You're invited to join <b><?=esc_html(nb_name($invite['team']))?></b> on Nibloom Teams, with every course included.</span></p>
        <?php endif?>
        <?php if($invite && $logged):?>
            <h1 class="h-page">Join <?=esc_html(nb_name($invite['team']))?></h1>
            <form method="post" class="form"><?php nbt_nonce('invite_accept')?><input type="hidden" name="invite" value="<?=esc_attr(nb_query('invite'))?>"><?php nbt_error('invite_accept')?><button class="btn bloom wide" type="submit">Accept the invite</button></form>
        <?php elseif($signup):?>
            <h1 class="h-page"><?=$role==='teach'?'Start teaching on Nibloom':($role==='team'?'Start a team on Nibloom':'Join Nibloom free')?></h1>
            <p class="muted">Already have an account? <a href="<?=esc_url(nb_url('login',array_filter(['next'=>$next,'invite'=>nb_query('invite')])))?>">Log in</a></p>
            <form method="post" class="form" novalidate>
                <?php nbt_nonce('signup')?>
                <input type="hidden" name="next" value="<?=esc_attr($next)?>">
                <input type="hidden" name="plan" value="<?=esc_attr($plan)?>">
                <?php if($invite):?><input type="hidden" name="invite" value="<?=esc_attr(nb_query('invite'))?>"><input type="hidden" name="role" value="learn"><?php else:?>
                <fieldset class="role-pick">
                    <legend>I want to</legend>
                    <?php foreach(['learn'=>['Learn','book-open','Take courses, free or paid'],'teach'=>['Teach','presentation','Create and sell courses'],'team'=>['Train a team','users','Buy seats and assign courses']] as $k=>[$l,$ic,$d]):?>
                    <label><input type="radio" name="role" value="<?=$k?>" <?=checked($role,$k,false)?> data-role><span><?=nbt_icon($ic,20)?><b><?=$l?></b><small><?=$d?></small></span></label>
                    <?php endforeach?>
                </fieldset>
                <?php endif?>
                <?php nbt_error('signup')?>
                <label class="field"><span>Your name</span><input name="your_name" required autocomplete="name" value="<?=esc_attr(nb_old('your_name'))?>"></label>
                <label class="field"><span>Email</span><input name="your_email" type="email" required autocomplete="email" value="<?=esc_attr(nb_old('your_email',$invite['email']??''))?>"></label>
                <label class="field"><span>Password</span><input name="pass" type="password" required minlength="10" autocomplete="new-password"><small>At least 10 characters.</small></label>
                <label class="field" data-role-show="teach" <?=$role==='teach'?'':'hidden'?>><span>Your headline</span><input name="headline" maxlength="90" placeholder="Data analyst, 9 years in retail" value="<?=esc_attr(nb_old('headline'))?>"><small>Shown on your courses.</small></label>
                <label class="field" data-role-show="learn"><span>Weekly goal</span><select name="goal"><?php foreach(NB_GOALS as $g=>$l):?><option value="<?=$g?>" <?=selected((int)nb_old('goal','60'),$g,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                <label class="hp" aria-hidden="true">Website <input name="website" tabindex="-1" autocomplete="off"></label>
                <button class="btn bloom wide" type="submit">Create my account</button>
                <p class="muted small">By joining you agree to the terms and privacy policy. We email about your courses, never your address book.</p>
            </form>
        <?php else:?>
            <h1 class="h-page">Welcome back</h1>
            <p class="muted">New here? <a href="<?=esc_url(nb_url('signup',array_filter(['next'=>$next,'invite'=>nb_query('invite')])))?>">Join free</a></p>
            <form method="post" class="form">
                <?php nbt_nonce('login')?>
                <input type="hidden" name="next" value="<?=esc_attr($invite?nb_url('login',['invite'=>nb_query('invite')]):$next)?>">
                <?php nbt_error('login')?>
                <label class="field"><span>Email or username</span><input name="login_email" required autocomplete="username" value="<?=esc_attr(nb_old('login_email'))?>"></label>
                <label class="field"><span>Password</span><input name="pass" type="password" required autocomplete="current-password"></label>
                <label class="check"><input type="checkbox" name="remember" value="1" checked> Keep me logged in</label>
                <button class="btn ink wide" type="submit">Log in</button>
                <p class="muted small"><a href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a></p>
            </form>
        <?php endif?>
    </div>
</div>
