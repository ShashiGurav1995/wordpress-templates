<?php defined('ABSPATH') || exit;
$ind=vf_meta($org,'industry');
$brand=(bool)vf_limit($org,'branding');
$kick_days=(array)vf_oset($org,'kick_days',[]);
$kick_times=(array)vf_oset($org,'kick_times',[]);
$old_list=fn($k,$cur)=>isset($GLOBALS['vf_form'])?vf_post_list($k):$cur;
?>
<form method="post" class="set-grid" data-settings>
    <?php vft_nonce('settings_save')?>
    <section class="card" data-reveal>
        <h2 class="card-h">Workspace</h2>
        <?php vft_error('settings_save')?>
        <div class="stack-form">
            <div class="two">
                <label>Business name<input name="company" maxlength="80" required value="<?=esc_attr(vf_old('company',vf_name($org)))?>"></label>
                <label>City <span class="opt">Optional</span><input name="city" maxlength="60" value="<?=esc_attr(vf_old('city',(string)vf_meta($org,'city')))?>" placeholder="Denver, CO"></label>
            </div>
            <fieldset class="ind-pick"><legend>Industry</legend>
                <?php foreach(VF_INDUSTRIES as $k=>[$l,$i]):?><label><input type="radio" name="industry" value="<?=esc_attr($k)?>" <?=checked(vf_old('industry',$ind),$k,false)?>><span><?=vft_icon($i,18)?><?=esc_html($l)?></span></label><?php endforeach?>
            </fieldset>
            <label>Vendor categories <span class="opt">One per line</span><textarea name="categories" rows="5"><?=esc_textarea(vf_old_text('categories',implode("\n",(array)vf_oset($org,'categories',[]))))?></textarea></label>
            <label>Default payment terms<select name="pay_terms"><?php foreach(VF_TERMS as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected(vf_old('pay_terms',vf_oset($org,'terms','net30')),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
        </div>
    </section>

    <section class="card" data-reveal style="--d:.05s">
        <h2 class="card-h"><?=vft_icon('hourglass',19)?>Reminders</h2>
        <div class="stack-form">
            <label>Warn about expiring documents this many days ahead<input type="number" name="remind_days" min="7" max="90" value="<?=esc_attr(vf_old('remind_days',(string)vf_oset($org,'remind_days',30)))?>"></label>
            <label class="check"><input type="checkbox" name="nudge" value="1" <?=checked(isset($GLOBALS['vf_form'])?vf_post('nudge')==='1':(bool)vf_oset($org,'nudge',1))?>> Email vendors who haven't finished, every four days, up to three times</label>
            <?php if(!vf_limit($org,'reminders')):?><p class="small muted"><?=vft_icon('lock',13)?>Emails to vendors come with Growth and Scale. On Starter, your team still gets in-app alerts.</p><?php endif?>
        </div>
    </section>

    <section class="card" data-reveal style="--d:.1s">
        <h2 class="card-h"><?=vft_icon('calendar-check',19)?>Kickoff calls</h2>
        <div class="stack-form">
            <label class="check"><input type="checkbox" name="kick_on" value="1" <?=checked(isset($GLOBALS['vf_form'])?vf_post('kick_on')==='1':(bool)vf_oset($org,'kick_on',1))?>> Let vendors book a kickoff call in their portal</label>
            <label>Length<select name="kick_len"><?php foreach([15,30,45] as $m):?><option value="<?=$m?>" <?=selected((int)vf_old('kick_len',(string)vf_oset($org,'kick_len',30)),$m,false)?>><?=$m?> minutes</option><?php endforeach?></select></label>
            <fieldset class="chip-pick"><legend>Days</legend>
                <?php foreach(VF_DAYS as $d):?><label><input type="checkbox" name="kick_days[]" value="<?=esc_attr($d)?>" <?=checked(in_array($d,$old_list('kick_days',$kick_days),true))?>><span><?=esc_html($d)?></span></label><?php endforeach?>
            </fieldset>
            <fieldset class="chip-pick"><legend>Start times (<?=esc_html(wp_timezone_string())?>)</legend>
                <?php foreach(VF_KICK_TIMES as $t):?><label><input type="checkbox" name="kick_times[]" value="<?=esc_attr($t)?>" <?=checked(in_array($t,$old_list('kick_times',$kick_times),true))?>><span><?=esc_html(vf_time_label($t))?></span></label><?php endforeach?>
            </fieldset>
            <p class="small muted">Vendors see open times for the next <?=(int)VF_KICK_DAYS?> days, starting at least three hours from now. Each time can be booked once.<?=vf_limit($org,'kickoff')?'':' Kickoff calls come with Growth and Scale.'?></p>
        </div>
    </section>

    <section class="card portal-brand<?=$brand?'':' locked'?>" data-reveal style="--d:.15s">
        <h2 class="card-h"><?=vft_icon('palette',19)?>Portal look</h2>
        <div class="stack-form">
            <fieldset class="color-pick"><legend>Brand color</legend>
                <?php foreach(VF_COLORS as $c):?><label style="--c:<?=esc_attr($c)?>"><input type="radio" name="color" value="<?=esc_attr($c)?>" <?=checked(vf_old('color',vf_oset($org,'color',VF_COLORS[0])),$c,false)?> <?=disabled(!$brand,true,false)?>><span><span class="sr"><?=esc_html($c)?></span></span></label><?php endforeach?>
            </fieldset>
            <label>Welcome note on the portal<textarea name="welcome" rows="3" maxlength="400" <?=disabled(!$brand,true,false)?> placeholder="Thanks for working with us. Questions? Call Hannah on 303 555 0142."><?=esc_textarea(vf_old_text('welcome',(string)vf_meta($org,'welcome')))?></textarea></label>
            <?php if(!$brand):?><p class="small muted"><?=vft_icon('lock',13)?>Your brand color and welcome note come with Scale.</p><?php endif?>
        </div>
    </section>
    <div class="set-save" data-reveal><button class="btn primary lg" type="submit"><?=vft_icon('save',18)?>Save settings</button></div>
</form>
