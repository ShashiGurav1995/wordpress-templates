<?php defined('ABSPATH')||exit;
$assets=$wpdb->get_results($wpdb->prepare("SELECT * FROM ".vale_table('assets')." WHERE org=%d ORDER BY name",$org->id));
$a=kit_asset($org->id,$id);
function kit_button($action,$label,$row){
    echo '<form method="post">';
    vale_form($action);rv_fields($row);
    echo '<button class="text-link" '.(in_array($action,['cancel','retire'])?'data-confirm="Remove this record?"':'').'>'.$label.'</button></form>';
}
function kit_initial_time($key){
    $day=vale_get('on');
    if(preg_match('/^\d{4}-\d{2}-\d{2}$/',$day)&&$day>wp_date('Y-m-d'))return $day.($key==='starts'?'T09:00':'T10:00');
    return wp_date('Y-m-d\TH:i',time()+($key==='ends'?3600:0));
}
function kit_disp($d){return esc_html(mysql2date('M j, Y · H:i',$d));}
$held=$busy=[];
foreach($bookings as $b){
    if($b->stage==='Out') $held[$b->asset]=$b;
    if($b->stage==='Reserved' && $b->starts<=$now && $b->ends>$now)$busy[$b->asset]=$b;
}
if($tab==='asset'):
if(!$manage||($id&&!$a)):?><p>Equipment unavailable.</p>
<?php else:?>
<form method="post" class="card stack"><?php vale_form('asset');rv_fields($a);?>
<label>Equipment name<input required maxlength="120" name="equipment" value="<?=esc_attr($a->name??vale_text('equipment'))?>" placeholder="Camera kit"></label>
<label>Unique asset tag<input required maxlength="80" name="tagcode" value="<?=esc_attr($a->tag??vale_text('tagcode'))?>" placeholder="CAM-001"></label>
<label>Home location<input required maxlength="120" name="location" value="<?=esc_attr($a->location??vale_text('location'))?>" placeholder="Studio 1"></label>
<button class="btn">Save equipment</button><a href="<?=rv_app('assets')?>">Back to equipment</a></form>
<?php endif;
elseif(!$assets):?>
<div class="card empty"><?=rv_icon('briefcase-business',36)?><h3>Your equipment register is empty</h3>
<?php if($manage):?><p>Add an asset before making your first reservation.</p><a class="btn" href="<?=rv_app('asset')?>">Add first asset</a><?php else:?><p>Ask a manager to add equipment.</p><?php endif;?></div>
<?php elseif($tab==='calendar'):require __DIR__.'/calendar.php';
elseif($tab==='assets'):?>
<div class="card list">
<?php foreach($assets as $asset):$current=$held[$asset->id]??$busy[$asset->id]??null;?>
<div class="review-line"><div><strong><?=esc_html($asset->name)?></strong><p><?=esc_html($asset->tag.' · '.$asset->location)?></p>
<small><?=$current?esc_html(($current->stage==='Out'?'Checked out':'Reserved').' · '.($names[$current->borrower]??'Team').' · until '.$current->ends):'Available now'?></small></div>
<div class="inline"><a class="text-link" href="<?=rv_app('reserve',['asset'=>$asset->id])?>">Reserve</a>
<?php if($manage):?><a href="<?=rv_app('asset',['id'=>$asset->id])?>">Edit</a><?php kit_button('retire','Remove',$asset);endif;?></div></div>
<?php endforeach;?></div>
<?php elseif($tab==='reserve'):
if($id&&(!$r||$r->stage!=='Reserved'||(!$manage&&$r->borrower!=$m->account))):?><p>Reservation unavailable.</p>
<?php else:?>
<form method="post" class="card stack"><?php vale_form('reserve');rv_fields($r);?>
<label>Equipment<select name="asset"><?php foreach($assets as $asset):?><option value="<?=$asset->id?>" <?php selected(vale_text('asset')?:($r->asset??vale_get('asset')),$asset->id);?>><?=esc_html($asset->name.' · '.$asset->tag)?></option><?php endforeach;?></select></label>
<?php if($manage):?><label>Reserved for<select name="borrower"><?php foreach($names as $uid=>$name):if(!$uid) continue;?><option value="<?=$uid?>" <?php selected(vale_text('borrower')?:($r->borrower??$m->account),$uid);?>><?=esc_html($name)?></option><?php endforeach;?></select></label><?php endif;?>
<div class="pair"><?php foreach(['starts'=>'Start','ends'=>'End'] as $key=>$label):?><label><?=$label?><input type="datetime-local" required name="<?=$key?>" value="<?=esc_attr(vale_text($key)?:($r?str_replace(' ','T',substr($r->$key,0,16)):kit_initial_time($key)))?>"></label><?php endforeach;?></div>
<small>Workspace time · <?=esc_html(wp_timezone_string())?>. Checkouts can start during this window.</small>
<label>Project or purpose (optional)<input maxlength="120" name="purpose" value="<?=esc_attr(vale_text('purpose')?:($r->purpose??''))?>"></label>
<button class="btn">Save booking</button><a href="<?=rv_app('bookings')?>">Back to bookings</a></form>
<?php endif;else:
$filter=vale_get('filter','active');
$reserved=array_filter($bookings,fn($b)=>$b->stage==='Reserved');
if($tab==='dashboard'):?>
<div class="metrics">
<?php foreach([['Assets',count($assets),'assets','briefcase-business'],['Reserved',count($reserved),'Reserved','calendar-days'],['Checked out',count($held),'Out','send'],['Overdue',count($late),'late','clock-3']] as [$name,$count,$key,$icon]):?>
<a class="card" href="<?=rv_app($key==='assets'?'assets':'bookings',['filter'=>$key])?>"><span><?=rv_icon($icon)?><?=$name?></span><strong><?=$count?></strong></a>
<?php endforeach;?></div><div class="bar"><h3>Open bookings</h3><a class="text-link" href="<?=rv_app('bookings')?>">View all</a></div>
<?php else:?><div class="inline"><?php foreach(['active'=>'Open','Reserved'=>'Reserved','Out'=>'Checked out','late'=>'Overdue','Returned'=>'Returned','mine'=>'My bookings'] as $key=>$label):?><a class="<?=$key===$filter?'text-link':''?>" href="<?=rv_app('bookings',['filter'=>$key])?>"><?=$label?></a><?php endforeach;?></div><?php endif;?>
<div class="card list">
<?php $count=0;foreach($bookings as $b):
$overdue=$b->stage==='Out' && $b->ends<$now;
if(!match($filter){'active'=>$b->stage!=='Returned','mine'=>$b->borrower==$m->account,'late'=>$overdue,default=>$filter===$b->stage})continue;
$count++;?>
<div id="booking-<?=$b->id?>" class="review-line"><div><strong><?=esc_html($b->name.' · '.$b->tag)?></strong>
<p><?=esc_html(($names[$b->borrower]??'Former member').($b->purpose?' · '.$b->purpose:''))?></p>
<small><?=kit_disp($b->starts)?> → <?=kit_disp($b->ends)?> (<?=esc_html(wp_timezone_string())?>)</small></div>
<div class="stack"><b><?=$overdue?'Overdue':($b->stage==='Out'?'Checked out':($b->stage==='Reserved'&&$b->ends<$now?'Missed pickup':$b->stage))?></b>
<div class="inline"><?php if($b->stage==='Reserved'&&($manage||$b->borrower==$m->account)):?>
<a href="<?=rv_app('reserve',['id'=>$b->id])?>">Edit</a>
<?php kit_button('cancel','Cancel',$b);
if($manage&&$now>=$b->starts&&$now<$b->ends):kit_button('checkout','Check out',$b);endif;
elseif($manage&&$b->stage==='Out'):kit_button('return','Record return',$b);endif;?></div></div>
</div><?php if($tab==='dashboard'&&$count===6)break;endforeach;
if(!$count):?><div class="empty"><h3>No matching bookings</h3><a class="text-link" href="<?=rv_app('reserve')?>">Reserve equipment <?=rv_icon('arrow-right')?></a></div><?php endif;?></div>
<?php endif;?>