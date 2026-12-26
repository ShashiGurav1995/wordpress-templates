<?php defined('ABSPATH') || exit;
// Shared by "Add a course" and the course page. $form_course is the course being edited, or null.
$fc=$form_course;
$v=fn($k,$d='')=>dw_old($k,$fc?(string)dw_meta($fc,$k):$d);
$applies=$fc?dw_course_positions($fc):[];
$posted=dw_error('course_save')!=='';
$all_on=$posted?dw_old('applies_all')==='1':!$applies;
$checked=$posted?array_map('sanitize_text_field',wp_unslash((array)($_POST['applies']??[]))):$applies;
?>
<form method="post" class="form grid-form" data-course-form>
    <?php dwt_nonce('course_save')?><?php dwt_error('course_save')?>
    <input type="hidden" name="course_id" value="<?=$fc?$fc->ID:0?>">
    <label class="span2">Course name<input name="course_title" required maxlength="80" value="<?=esc_attr(dw_old('course_title',$fc?dw_name($fc->ID):''))?>" placeholder="Forklift operator"></label>
    <label><span>Short code <small>Up to 5 letters, shown in the matrix</small></span><input name="code" maxlength="5" value="<?=esc_attr($v('code'))?>" placeholder="FORK"></label>
    <label>Category<select name="category"><?php foreach(DW_CATEGORIES as $k):?><option <?=selected($v('category','Health & safety'),$k,false)?>><?=esc_html($k)?></option><?php endforeach?></select></label>
    <label>Renew<select name="renew"><?php foreach(DW_RENEWALS as $m=>$l):?><option value="<?=$m?>" <?=selected((int)$v('renew','12'),$m,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
    <label><span>New starters have <small>Days from their start date</small></span><input type="number" name="grace" min="0" max="365" value="<?=esc_attr($v('grace','30'))?>"></label>
    <label>Delivered as<select name="delivery"><?php foreach(DW_DELIVERY as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected($v('delivery','classroom'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
    <label><span>Hours <small>Optional</small></span><input type="number" name="hours" min="0" max="80" step="0.5" value="<?=esc_attr($v('hours','0'))?>"></label>
    <fieldset class="span2 who">
        <legend>Who needs it</legend>
        <label class="check"><input type="checkbox" name="applies_all" value="1" <?=checked($all_on,true,false)?> data-applies-all>Everyone</label>
        <div class="pos-checks" data-applies-list>
            <?php foreach(dw_positions($org) as $pos):?><label class="check pill"><input type="checkbox" name="applies[]" value="<?=esc_attr($pos)?>" <?=checked(in_array($pos,$checked,true),true,false)?>><?=esc_html($pos)?></label><?php endforeach?>
        </div>
    </fieldset>
    <label class="check span2"><input type="checkbox" name="evidence" value="cert" <?=checked($v('evidence','cert'),'cert',false)?>>Employees must attach a certificate when they upload</label>
    <label><span>Usual provider <small>Optional</small></span><input name="provider" maxlength="80" value="<?=esc_attr($v('provider'))?>"></label>
    <label class="span2"><span>Why it's required <small>The rule or policy, shown to employees</small></span><textarea name="rule" rows="2" maxlength="500"><?=esc_textarea(dw_old_text('rule',$fc?(string)dw_meta($fc,'rule'):''))?></textarea></label>
    <p class="span2"><button class="btn primary" type="submit"><?=$fc?'Save course':'Add course'?></button><?php if(!$fc):?> <button class="linkish" type="button" data-close="course-panel">Cancel</button><?php endif?></p>
</form>
