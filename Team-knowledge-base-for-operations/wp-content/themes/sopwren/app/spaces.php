<?php defined('ABSPATH') || exit;
$docs=sw_docs($org);
$members=sw_members($org);
$leads=array_filter($members,fn($m)=>sw_can('doc.review',$m->ID));
$edit=sw_can('spaces.edit');
$cap=sw_limit($org,'spaces');
$open=sw_error('space_save')?sw_post('space_was'):null;
$form=function($name='',$s=['color'=>'orange','lead'=>0,'about'=>''])use($leads,$open){
    $err=$open!==null && $open===$name;
    $v=fn($k,$d)=>$err?sw_old($k,$d):$d;?>
    <form method="post" class="space-form">
        <?php swt_nonce('space_save')?><input type="hidden" name="space_was" value="<?=esc_attr($name)?>">
        <?php if($err)swt_error('space_save')?>
        <label><span>Name</span><input name="space_name" required maxlength="40" value="<?=esc_attr($v('space_name',$name))?>" placeholder="Kitchen"></label>
        <fieldset class="tab-pick"><legend>Tab color</legend>
            <?php foreach(SW_TABS as $k=>$hex):?><label style="--tab:<?=esc_attr($hex)?>"><input type="radio" name="space_color" value="<?=esc_attr($k)?>" <?=checked($v('space_color',$s['color']),$k,false)?>><span class="sr"><?=esc_html(ucfirst($k))?></span></label><?php endforeach?>
        </fieldset>
        <label><span>Lead <small>Reviews changes in this space</small></span><select name="space_lead"><option value="0">No lead</option><?php foreach($leads as $m):?><option value="<?=$m->ID?>" <?=selected((int)$v('space_lead',(string)$s['lead']),$m->ID,false)?>><?=esc_html($m->display_name)?></option><?php endforeach?></select></label>
        <label><span>About</span><input name="space_about" maxlength="200" value="<?=esc_attr($err?sw_old_text('space_about'):$s['about'])?>" placeholder="What belongs here"></label>
        <button class="btn primary small" type="submit"><?=$name===''?'Add space':'Save'?></button>
    </form>
<?php };
?>
<header class="app-head">
    <div><h1 class="h-app">Spaces</h1><p class="sub">Spaces are the tabs of your binder: one per part of the business, each with a lead who reviews changes.</p></div>
</header>
<?php if(sw_error('space_save') && $open===null)swt_error('space_save')?>
<div class="space-grid">
    <?php foreach($spaces as $name=>$s): $in=array_filter($docs,fn($d)=>sw_meta($d,'space')===$name);$live=array_filter($in,fn($d)=>sw_live($d) && !sw_meta($d,'archived'));$stale=count(array_filter($in,fn($d)=>sw_state($d)==='stale'));?>
    <article class="space-card" style="--tab:<?=esc_attr(SW_TABS[$s['color']]??SW_TABS['slate'])?>">
        <span class="space-tab"><?=esc_html($name)?></span>
        <p><?=esc_html($s['about']?:'No description yet.')?></p>
        <dl>
            <div><dt>Documents</dt><dd><?=count($live)?></dd></div>
            <div><dt>Due for review</dt><dd class="<?=$stale?'late':''?>"><?=$stale?></dd></div>
            <div><dt>Lead</dt><dd><?=esc_html($s['lead']?sw_member_name((int)$s['lead']):'None')?></dd></div>
        </dl>
        <div class="btn-row">
            <a class="btn ghost small" href="<?=esc_url(sw_app_url('docs',0,['space'=>$name]))?>">Open</a>
            <?php if($edit):?>
            <details class="mini"<?=$open===$name?' open':''?>><summary>Edit</summary><?php $form($name,$s)?>
                <?php if(!$in && count($spaces)>1):?><form method="post" data-confirm="Delete this space?"><?php swt_nonce('space_delete')?><input type="hidden" name="space_was" value="<?=esc_attr($name)?>"><button class="btn ghost small danger" type="submit">Delete space</button></form><?php endif?>
            </details>
            <?php endif?>
        </div>
    </article>
    <?php endforeach?>
    <?php if($edit):?>
    <article class="space-card add">
        <?php if($cap && count($spaces)>=$cap):?>
            <h2 class="h-card">Need more spaces?</h2><p>Starter has <?=$cap?> spaces. Team and Business have no limit.</p><?php if(sw_can('billing.manage')):?><a class="btn ghost small" href="<?=esc_url(sw_app_url('billing'))?>">See plans</a><?php endif?>
        <?php else:?>
            <h2 class="h-card"><?=swt_icon('plus',20)?>New space</h2><?php $form()?>
        <?php endif?>
    </article>
    <?php endif?>
</div>
