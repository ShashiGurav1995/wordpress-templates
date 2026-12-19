<?php defined('ABSPATH') || exit;
function fin_feedback(){
    $messages=[
        'saved'=>'Job saved.', 'updated'=>'Workspace updated.', 'deleted'=>'Job deleted.',
        'invited'=>'Invitation link created. Copy it below and send it privately.',
        'checkout'=>'Checkout received. Refresh after Stripe confirms your subscription.',
        'preview'=>'Preview plan updated. No charge was made.'
    ];
    if (!empty($GLOBALS['rf_error'])) {
        echo '<p role="alert" class="notice error">'.esc_html($GLOBALS['rf_error']).'</p>';
    } elseif ($text=$messages[rf_value('notice',$_GET)]??'') {
        echo '<p role="status" class="notice">'.esc_html($text).'</p>';
    }
}
function fin_copy($url) { ?>
    <div class="row copy"><input aria-label="Share link" value="<?=esc_attr($url)?>" readonly><button type="button" data-copy class="btn outline"><?php fin_icon('copy',17)?>Copy link</button></div>
<?php }
function fin_field($name,$label,$value='',$type='text',$extra='') {
    if(!empty($GLOBALS['rf_error']) && $type!=='password') $value=rf_value($name);
    ?>
    <label><?=esc_html($label)?><input name="<?=$name?>" type="<?=$type?>" value="<?=esc_attr($value)?>" required <?=$extra?>></label>
<?php }
function fin_job_fields($job=null,$team=null) {
    fin_field('service','Service needed',$job->service??'','text','maxlength="160" placeholder="e.g. AC repair"');
    fin_field('customer','Customer name',$job->customer??'','text','maxlength="160"');
    fin_field('contact','Phone or email',$job->contact??'','text','maxlength="160"');
    fin_field('address','Service address',$job->address??'','text','maxlength="250"');
    $time=$job ? str_replace(' ','T',substr($job->scheduled,0,16)) : '';
    fin_field('scheduled',($team?'Visit time':'Preferred visit time').' ('.wp_timezone_string().')',$time,'datetime-local');
    if($team):
        $chosen=!empty($GLOBALS['rf_error']) ? absint(rf_value('technician')) : ($job->technician??0);
    ?>
    <label>Assigned to<select name="technician"><option value="0">Unassigned</option>
        <?php foreach($team as $person):?><option value="<?=(int)$person->ID?>" <?php selected($chosen,$person->ID)?>><?=esc_html($person->display_name)?></option><?php endforeach?>
    </select></label>
    <label>Status<select name="state"><?php foreach(RF_STATES as $state):?><option <?php selected($job->state??'Booked',$state)?>><?=$state?></option><?php endforeach?></select></label>
    <small>Assigning a booked job changes its status to Assigned. Unassigned jobs stay Booked.</small>
    <?php endif;?>
    <label class="wide">Notes (optional)<textarea name="notes" rows="3" maxlength="3000"><?=esc_textarea(!empty($GLOBALS['rf_error'])?rf_notes():($job->notes??''))?></textarea></label>
<?php }
function fin_job_key($job){
    if($job) echo '<input type="hidden" name="job" value="'.(int)$job->id.'"><input type="hidden" name="revision" value="'.(int)$job->revision.'">';
}
