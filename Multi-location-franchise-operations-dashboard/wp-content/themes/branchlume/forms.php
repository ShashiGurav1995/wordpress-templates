<?php defined('ABSPATH') || exit;
function lume_feedback(){
    $messages=[
        'saved'=>'Checklist saved.', 'updated'=>'Workspace updated.', 'deleted'=>'Checklist deleted.',
        'invited'=>'Invitation link created. Copy it below and send it privately.',
        'checkout'=>'Checkout received. Refresh after Stripe confirms your subscription.',
        'preview'=>'Preview plan updated. No charge was made.'
    ];
    if (!empty($GLOBALS['bl_error'])) {
        echo '<p role="alert" class="notice error">'.esc_html($GLOBALS['bl_error']).'</p>';
    } elseif ($text=$messages[bl_value('notice',$_GET)]??'') {
        echo '<p role="status" class="notice">'.esc_html($text).'</p>';
    }
}
function lume_copy($url) { ?>
    <div class="row copy"><input aria-label="Share link" value="<?=esc_attr($url)?>" readonly><button type="button" data-copy class="btn outline"><?php lume_icon('copy',17)?>Copy link</button></div>
<?php }
function lume_field($name,$label,$value='',$type='text',$extra='') {
    if(!empty($GLOBALS['bl_error']) && $type!=='password') $value=bl_value($name);
    ?>
    <label><?=esc_html($label)?><input name="<?=$name?>" type="<?=$type?>" value="<?=esc_attr($value)?>" required <?=$extra?>></label>
<?php }
function lume_locations($locations,$chosen=0) { ?>
    <label>Location<select name="location" required>
    <?php foreach($locations as $id=>$loc):?><option value="<?=(int)$id?>" <?php selected($chosen,$id)?>><?=esc_html($loc)?></option><?php endforeach?>
    </select></label>
<?php }
function lume_checkkey($row) {
    if ($row) echo '<input type="hidden" name="record" value="'.(int)$row->id.'"><input type="hidden" name="revision" value="'.(int)$row->revision.'">';
}
function lume_badge($state) {
    echo '<span class="status '.esc_attr(sanitize_title($state)).'">'.esc_html($state).'</span>';
}
