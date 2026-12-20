<?php
defined('ABSPATH') || exit;
$is_claim=$tab==='claims';
$kind=$is_claim?'claim':'warranty';
$list=$is_claim?$claims:$warranties;
$editing=clk_get('edit');
$view=clk_get('view');
if(!$editing && !$view) {
    echo '<section class="panel">';
    cl_records($list,$warranties,$is_claim);
    echo '</section>';
    return;
}
$id=$editing==='new'?0:absint($editing?:$view);
$r=$list[$id]??null;
$w=$is_claim?($warranties[$r['parent_id']??0]??null):$r;
$pending=$w && $w['state']==='Pending';
?>
<a class="textlink back" href="<?=cl_app($tab)?>"><?=cl_icon('arrow-left',17)?> All <?=$tab?></a>
<?php if((!$r && $editing!=='new') || ($editing && (!$create || ($customer && $id)))):?>
<p>Record unavailable.</p>
<?php elseif($editing):
$title=$id?($pending?'Verify coverage':'Edit '.$kind):($is_claim?'New claim':'Register product');?>
<section class="panel edit"><h2><?=$title?></h2>
<?php if($is_claim && !$id && !$active):?>
<p>Claims require an active warranty. A staff member must verify customer registrations before claims can be filed.</p>
<a class="textlink" href="<?=cl_app('warranties')?>">View warranties <?=cl_icon('arrow-right',17)?></a>
<?php else:
cl_form('save',['kind'=>$kind,'record'=>$id],'stack');
if(!$is_claim):
if($customer):?><p>Staff will check your registration and confirm your coverage.</p><?php endif;
cl_field('product','Product name','text',$w['product']??'');
cl_field('serial','Serial number','text',$w['serial']??'');
if(!$customer){
    cl_field('customer','Customer name','text',$w['customer']??'');
    cl_field('email','Customer email','email',$w['email']??'');
}?>
<div class="pair">
<?php cl_field('purchase','Purchase date','date',$w['purchase']??'','min="1900-01-01" max="'.current_time('Y-m-d').'"');
cl_field('months','Coverage in months','number',$w['months']??24,'min="1" max="120"');?></div>
<?php else:
if(!$id):?>
<label>Active warranty<select name="warranty" required><option value="">Select a product</option>
<?php foreach($active as $wty):?><option value="<?=$wty['id']?>" <?php selected($wty['id'],clk_value('warranty')?:clk_get('warranty'))?>><?=esc_html($wty['product'].' · '.$wty['serial'].' · '.$wty['customer'])?></option><?php endforeach;?>
</select></label>
<?php else:?><p><?=esc_html($w['product'].' · '.$w['serial'].' · '.$w['customer'])?></p><?php endif;
cl_field('issue','Claim summary','text',$r['issue']??'','maxlength="160"');
cl_field('description','Issue description','textarea',$r['description']??'','required');
if($writer):?>
<label>Claim status<select name="state"><?php foreach(CLK_STATES as $s):?><option <?php selected($s,clk_value('state')?:($r['state']??''))?>><?=$s?></option><?php endforeach;?></select></label>
<?php cl_field('note','Note to customer (optional)','textarea',$r['note']??'');endif;endif;?>
<div class="cluster"><button class="btn"><?=$id?($pending?'Verify warranty':'Save changes'):($is_claim?'Submit claim':'Register product')?></button>
<a class="textlink" href="<?=cl_app($tab,$id?['view'=>$id]:[])?>">Cancel</a></div></form>
<?php endif;?></section>
<?php else:?>
<section class="panel detail">
<div class="spread"><b><?=clk_number($kind,$id)?></b><?=cl_badge($r)?></div>
<h2><?=esc_html($is_claim?$r['issue']:$w['product'])?></h2>
<?php if ($is_claim):?>
<p><?=nl2br(esc_html($r['description']))?></p>
<?php if($r['note']):?><div class="message"><b>Team response</b><p><?=nl2br(esc_html($r['note']))?></p></div><?php endif;?>
<a class="textlink" href="<?=cl_app('warranties',['view'=>$w['id']])?>"><?=esc_html($w['product'])?> · <?=clk_number('warranty',$w['id'])?> <?=cl_icon('arrow-up-right',16)?></a>
<?php elseif($pending):?><p>Waiting for staff to verify coverage.</p><?php endif;?>
<dl>
<?php foreach(['Serial number'=>$w['serial'],'Customer'=>$w['customer'],'Email'=>$w['email'],'Purchased'=>cl_day($w['purchase']),'Term'=>$w['months'].' months','Expires'=>cl_day($w['expires'])] as $k=>$v):?>
<div><dt><?=$k?></dt><dd><?=esc_html($v)?></dd></div>
<?php endforeach;?></dl>
<div class="cluster">
<?php if($writer):?><a class="btn small" href="<?=cl_app($tab,['edit'=>$id])?>"><?=cl_icon('pencil',17)?> <?=$pending?'Verify coverage':'Edit '.$kind?></a><?php endif;?>
<?php if(!$is_claim && $create && isset($active[$id])):?><a class="btn secondary small" href="<?=cl_app('claims',['edit'=>'new','warranty'=>$id])?>">New claim</a><?php endif;?>
<?php if($owner):cl_form('delete',['record'=>$id,'kind'=>$kind],'remove');?><button class="textlink danger"><?=cl_icon('trash-2',17)?> Delete</button></form><?php endif;?>
</div></section>
<section class="panel">
<?php if($is_claim):?><h2>Claim history</h2>
<?php foreach(array_reverse($r['history']) as $update):?><div class="event"><?=cl_icon('circle-check',19)?><div><strong><?=esc_html($update['state'])?></strong><small><?=cl_date($update['time'])?></small></div></div><?php endforeach;
else:?><h2>Linked claims</h2><?php cl_records(array_filter($claims,fn($c)=>$c['parent_id']===$id),$warranties,true,true);endif;?>
</section>
<?php endif;?>
