<?php defined('ABSPATH') || exit;
$id=(int)get_query_var('ds_id');
$edit=$id?ds_get('leave',$id):null;
if($id && (!$edit || (int)$edit->post_author!==$uid || ds_meta($edit,'state')!=='pending')){
    echo '<p class="empty-state">Only your own pending requests can be changed. <a href="'.esc_url(ds_app_url('leave')).'">Back to leave</a></p>';
    return;
}
$types=ds_types($org);
$y=(int)ds_now()->format('Y');
// People this person can log leave for: themselves, plus anyone they approve.
$people=[$uid=>$me->display_name];
if(!$edit)foreach(ds_members($org) as $m)if($m->ID!==$uid && ds_can_approve_for($m->ID))$people[$m->ID]=$m->display_name;
$bal=[];
foreach(array_keys($people) as $p)foreach([$y,$y+1] as $yy)foreach($types as $k=>$t){
    $b=ds_balance($org,$p,$k,$yy);
    $bal[$p][$yy][$k]=$b['limited']?round($b['available']+($edit && $p===$uid && ds_meta($edit,'type')===$k && (int)ds_meta($edit,'year')===$yy?(float)ds_meta($edit,'days'):0),2):null;
}
$others=[];
foreach(ds_off_between($org,ds_now()->modify('-60 days')->format('Y-m-d'),ds_now()->modify('+400 days')->format('Y-m-d'),['approved','pending']) as $l){
    if($edit && $l->ID===$edit->ID)continue;
    $u=get_userdata($l->post_author);
    $others[]=['who'=>(int)$l->post_author,'name'=>$u?$u->display_name:'','type'=>ds_meta($l,'type'),'start'=>ds_meta($l,'start'),'end'=>ds_meta($l,'end'),'state'=>ds_meta($l,'state')];
}
$cfg=['workDays'=>array_values((array)ds_oset($org,'work_days',DS_DAYS)),'holidays'=>ds_holiday_map($org),'balances'=>$bal,'others'=>$others,'maxOff'=>(int)ds_oset($org,'max_off',0),
    'types'=>array_map(fn($t)=>['label'=>$t['label'],'approval'=>(bool)$t['approval'],'color'=>ds_color($t['color'])],$types),'me'=>$uid];
$cur_type=ds_old('leave_type',$edit?ds_meta($edit,'type'):array_key_first($types));
$from=ds_old('from_date',$edit?ds_meta($edit,'start'):ds_query('from'));
$to=ds_old('to_date',$edit?ds_meta($edit,'end'):ds_query('to',$from));
$half=ds_old('half_day',$edit?ds_meta($edit,'half'):'');
?>
<form method="post" class="req-form" data-reqform="<?=esc_attr(wp_json_encode($cfg))?>">
    <?php dst_nonce('leave_save')?>
    <?php if($edit):?><input type="hidden" name="leave_id" value="<?=(int)$edit->ID?>"><?php endif?>
    <div class="rf-main card" data-reveal>
        <?php dst_error('leave_save')?>
        <?php if(count($people)>1):?>
        <label class="for-pick">Who is off?<select name="for_member" data-rf-for><?php foreach($people as $p=>$n):?><option value="<?=(int)$p?>" <?=selected((int)ds_old('for_member',$uid),$p,false)?>><?=esc_html($p===$uid?$n.' (you)':$n)?></option><?php endforeach?></select>
            <small class="muted">Leave you log for someone else is approved straight away and they get an alert.</small></label>
        <?php endif?>
        <fieldset class="type-pick">
            <legend>Type of leave</legend>
            <?php foreach($types as $k=>$t):?>
            <label class="type-card" style="--c:<?=esc_attr(ds_color($t['color']))?>">
                <input type="radio" name="leave_type" value="<?=esc_attr($k)?>" <?=checked($cur_type,$k,false)?> required>
                <span class="tc-ico"><?=dst_icon($t['icon']??'sun',20)?></span>
                <span class="tc-txt"><b><?=esc_html($t['label'])?></b><small data-tc-bal="<?=esc_attr($k)?>"><?=$bal[$uid][$y][$k]===null?'No limit':esc_html(ds_days_label($bal[$uid][$y][$k])).' available'?></small></span>
                <?php if(!$t['approval']):?><span class="tc-flag">No approval</span><?php endif?>
            </label>
            <?php endforeach?>
        </fieldset>
        <div class="dates">
            <label>First day<input type="date" name="from_date" value="<?=esc_attr($from)?>" required data-rf-from></label>
            <span class="dates-arrow" aria-hidden="true"><?=dst_icon('arrow-right',18)?></span>
            <label>Last day<input type="date" name="to_date" value="<?=esc_attr($to)?>" data-rf-to></label>
        </div>
        <fieldset class="half" data-rf-halfwrap>
            <legend>Length</legend>
            <?php foreach([''=>'Full day','am'=>'Morning only','pm'=>'Afternoon only'] as $v=>$l):?>
                <label class="pill-radio"><input type="radio" name="half_day" value="<?=esc_attr($v)?>" <?=checked($half,$v,false)?>><span><?=esc_html($l)?></span></label>
            <?php endforeach?>
            <small class="muted" data-rf-halfnote>Half days are for single-day requests.</small>
        </fieldset>
        <label>Note for your approver <span class="opt">Optional</span><textarea name="leave_note" rows="3" maxlength="500" placeholder="e.g. Family wedding. Ines will cover my Thursday shift."><?=esc_textarea(ds_old('leave_note',$edit?ds_meta($edit,'note'):''))?></textarea></label>
        <div class="rf-submit">
            <a class="btn ghost" href="<?=esc_url($edit?ds_app_url('leave',$edit->ID):ds_app_url('leave'))?>">Cancel</a>
            <button class="btn primary lg" type="submit" data-rf-submit><?=dst_icon('send',17)?><span><?=$edit?'Save changes':'Send request'?></span></button>
        </div>
    </div>
    <aside class="rf-side card" data-reveal style="--d:.08s" aria-live="polite">
        <h2 class="card-h">Summary</h2>
        <div class="sum-days"><b data-rf-days>–</b><span data-rf-dayslabel>working days</span></div>
        <p class="sum-range muted" data-rf-range>Pick your dates</p>
        <div class="sum-bal" data-rf-balwrap>
            <p><span>Available now</span><b data-rf-avail>–</b></p>
            <p><span>After this request</span><b data-rf-after>–</b></p>
            <div class="sum-meter"><i data-rf-meter></i></div>
        </div>
        <ul class="sum-notes" data-rf-notes></ul>
        <h3 class="mini-h">Also off those days</h3>
        <ul class="sum-others" data-rf-others><li class="muted">Nobody yet.</li></ul>
    </aside>
</form>
