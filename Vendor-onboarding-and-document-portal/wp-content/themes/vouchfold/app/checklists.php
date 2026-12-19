<?php defined('ABSPATH') || exit;
$packets=vf_packets($org);
$can=vf_can('packet.edit');
$limit=(int)vf_limit($org,'packets');
$edit=$can?vf_query('edit',vf_old('packet_key')!==''?vf_old('packet_key'):(vf_error('packet_save')?'new':'')):'';
$use=[];
foreach(vf_posts('vendor',$org,['meta_query'=>[['key'=>'_vf_state','value'=>'archived','compare'=>'!=']]]) as $v)$use[vf_meta($v,'packet')]=($use[vf_meta($v,'packet')]??0)+1;
$at_limit=$limit && count($packets)>=$limit;
// At the plan's checklist limit there is no "new" editor to fill in, only the upgrade prompt.
$editing=$edit==='new'?($at_limit?null:['name'=>'','desc'=>'','items'=>[]]):($packets[$edit]??null);
?>
<div class="list-top" data-reveal>
    <p class="muted">A checklist is what you ask a kind of vendor for. Each vendor gets a copy when you invite them, so changing a checklist doesn't change vendors already invited.</p>
    <?php if($can):?>
        <?php if($at_limit):?><a class="btn sm ghost locked" href="<?=esc_url(vf_app_url('billing'))?>" title="<?=esc_attr(VF_PLANS[vf_plan($org)]['name'])?> includes <?=(int)$limit?> checklist"><?=vft_icon('lock',15)?>New checklist</a>
        <?php else:?><a class="btn sm primary" href="<?=esc_url(vf_app_url('checklists',0,['edit'=>'new']).'#editor')?>"><?=vft_icon('plus',15)?>New checklist</a><?php endif?>
    <?php endif?>
</div>
<?php vft_error('packet_delete')?>

<?php if($editing!==null):
    $on=array_column($editing['items'],'key');
    $req=array_column(array_filter($editing['items'],fn($i)=>$i['required']),'key');
    $custom=array_values(array_filter($editing['items'],fn($i)=>!isset(VF_DOC_TYPES[$i['key']])));
?>
<section class="card editor" id="editor" data-reveal>
    <div class="card-head"><h2><?=$edit==='new'?'New checklist':'Edit '.esc_html($editing['name'])?></h2><a class="icon-btn" href="<?=esc_url(vf_app_url('checklists'))?>" title="Close"><?=vft_icon('x',18)?><span class="sr">Close</span></a></div>
    <form method="post" class="stack-form" data-packet-editor>
        <?php vft_nonce('packet_save'); vft_error('packet_save')?>
        <input type="hidden" name="packet_key" value="<?=esc_attr($edit==='new'?'':$edit)?>">
        <div class="two">
            <label>Name<input name="packet_name" value="<?=esc_attr(vf_old('packet_name',$editing['name']))?>" required maxlength="50" placeholder="Cleaning contractor"></label>
            <label>Who it's for<input name="packet_desc" value="<?=esc_attr(vf_old('packet_desc',$editing['desc']))?>" maxlength="120" placeholder="Crews who clean our kitchens overnight."></label>
        </div>
        <p class="tool-h">Documents and agreements</p>
        <ul class="pk-editor">
            <?php foreach(VF_DOC_TYPES as $k=>$t): $is_on=in_array($k,$on,true);?>
            <li class="<?=$is_on?'on':''?>" data-pk-row>
                <label class="pk-on"><input type="checkbox" name="item_on[]" value="<?=esc_attr($k)?>" <?=checked($is_on)?> data-pk-toggle><span class="pi-ico"><?=vft_icon($t['icon'],17)?></span><span><b><?=esc_html($t['label'])?></b><small><?=esc_html($t['hint'])?></small></span></label>
                <span class="pk-tags"><?=$t['kind']==='sign'?'<span class="tag">Signed in portal</span>':''?><?=$t['expires']?'<span class="tag">Expires</span>':''?></span>
                <label class="switch"><input type="checkbox" name="item_req[]" value="<?=esc_attr($k)?>" <?=checked(!$is_on || in_array($k,$req,true))?>><span>Required</span></label>
            </li>
            <?php endforeach?>
        </ul>
        <p class="tool-h">Your own items <span class="opt">Up to three</span></p>
        <div class="custom-rows">
            <?php for($i=0;$i<3;$i++): $c=$custom[$i]??null;?>
            <div class="custom-row">
                <label class="grow"><span class="sr">Custom item <?=$i+1?></span><input name="custom_label[<?=$i?>]" value="<?=esc_attr($c['label']??'')?>" maxlength="60" placeholder="<?=['Vehicle registration','Health permit','Product catalog'][$i]?>"></label>
                <label class="check small"><input type="checkbox" name="custom_exp[]" value="<?=$i?>" <?=checked(!empty($c['expires']))?>> Expires</label>
                <label class="check small"><input type="checkbox" name="custom_req[]" value="<?=$i?>" <?=checked(!$c || $c['required'])?>> Required</label>
            </div>
            <?php endfor?>
        </div>
        <div class="row-btns"><button class="btn primary" type="submit"><?=vft_icon('save',17)?>Save checklist</button><a class="btn ghost" href="<?=esc_url(vf_app_url('checklists'))?>">Cancel</a></div>
    </form>
</section>
<?php endif?>

<div class="packets" data-stagger>
    <?php foreach($packets as $k=>$pk):?>
    <article class="card packet-card fold">
        <header>
            <h2><?=esc_html($pk['name'])?></h2>
            <p class="muted small"><?=esc_html($pk['desc'])?></p>
            <span class="tag"><?=(int)($use[$pk['name']]??0)?> vendors</span>
        </header>
        <ul class="pk-list">
            <?php foreach($pk['items'] as $it):?><li><?=vft_icon($it['icon'],15)?><?=esc_html($it['label'])?><?=$it['required']?'':' <span class="opt">Optional</span>'?></li><?php endforeach?>
        </ul>
        <?php if($can):?>
        <footer class="row-btns">
            <a class="btn sm ghost" href="<?=esc_url(vf_app_url('checklists',0,['edit'=>$k]).'#editor')?>"><?=vft_icon('pencil',14)?>Edit</a>
            <?php if(count($packets)>1):?><form method="post" data-confirm="Remove the <?=esc_attr($pk['name'])?> checklist? Vendors already invited keep their copy."><?php vft_nonce('packet_delete')?><input type="hidden" name="packet_key" value="<?=esc_attr($k)?>"><button class="btn sm ghost danger" type="submit"><?=vft_icon('trash-2',14)?>Remove</button></form><?php endif?>
        </footer>
        <?php endif?>
    </article>
    <?php endforeach?>
</div>
<?php if($at_limit && $can):?><p class="note small"><?=vft_icon('info',15)?><?=esc_html(VF_PLANS[vf_plan($org)]['name'])?> includes <?=(int)$limit?> checklist. Growth and Scale include as many as you need.</p><?php endif?>
