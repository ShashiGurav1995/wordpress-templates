<?php defined('ABSPATH') || exit;
$id=absint(bl_value('record',$_GET));
$row=$id?bl_checks($wid,$id):null;
if (!$row && ($id || $tab!=='edit')) {echo '<p>Checklist unavailable.</p>';return;}
$items=$row?json_decode($row->items,true):[];
$error=!empty($GLOBALS['bl_error']);
if ($tab==='edit'):?>
    <form method="post" class="fields panel">
        <?php bl_form('save');lume_checkkey($row);
        lume_field('title','Checklist title',$row->title??'','text','maxlength="160" placeholder="e.g. Opening checks"');
        lume_locations($locations,$error?bl_value('location'):($row->location??absint(bl_value('branch',$_GET))));
        lume_field('due','Due date',$row->due??wp_date('Y-m-d'),'date');?>
        <label class="wide">Tasks · one per line<textarea required name="steps" rows="6" maxlength="4000" placeholder="Inspect the entrance&#10;Check inventory&#10;Test the payment terminal"><?=esc_textarea($error?bl_multiline('steps'):implode("\n",array_column($items,'text')))?></textarea></label>
        <small class="wide">Add up to 50 tasks. Changing the list reopens it. Moving it to another location clears progress and notes.</small>
        <div class="row wide"><button class="btn">Save checklist</button><a class="btn outline" href="<?=lume_tab('checks')?>">Cancel</a></div>
    </form>
    <?php if($row):?>
    <form method="post" data-confirm="Delete this checklist permanently?"><?php bl_form('delete');lume_checkkey($row)?><button class="row danger"><?php lume_icon('trash-2',17)?>Delete checklist</button></form>
    <?php endif?>
<?php else:
    $editable=in_array($row->state,['Open','Issue'],true);
?>
    <section class="panel">
        <div class="bar"><h3><?=esc_html($row->title)?></h3><?php lume_badge($row->state)?></div>
        <p><?=esc_html($locations[$row->location])?> · Due <?=esc_html(mysql2date('M j, Y',$row->due))?></p>
        <small>Updated by <?=esc_html($people[$row->updated_by]??'Team member')?> · <?=esc_html(mysql2date('M j, g:i a',$row->modified))?></small>
        <form method="post" class="review">
            <?php bl_form('progress');lume_checkkey($row);
            foreach($items as $index=>$item):?>
                <label class="row"><input name="done[<?=$index?>]" type="checkbox" value="1" <?php checked($error && $editable?isset($_POST['done'][$index]):$item['done']);disabled(!$editable)?>><?=esc_html($item['text'])?></label>
            <?php endforeach?>
            <label>Notes or issue description<textarea name="notes" rows="4" maxlength="4000" <?=!$editable && !$manage?'readonly':''?>><?=esc_textarea($error?bl_multiline('notes'):$row->notes)?></textarea></label>
            <div class="row">
            <?php if($editable):?>
                <button name="intent" value="save" class="btn outline">Save progress</button>
                <button name="intent" value="flag" class="btn outline">Flag issue</button>
                <button name="intent" value="submit" class="btn">Submit for review</button>
            <?php elseif($manage):?>
                <button name="intent" value="reopen" class="btn outline">Reopen</button>
                <?php if($row->state==='In review'):?><button name="intent" value="approve" class="btn">Approve checklist</button><?php endif?>
            <?php endif?>
            </div>
        </form>
    </section>
    <div class="bar links"><a href="<?=lume_tab('checks')?>">← All checklists</a><?php if($manage):?><a href="<?=lume_tab('edit',['record'=>$id])?>">Edit checklist</a><?php endif?></div>
<?php endif?>
