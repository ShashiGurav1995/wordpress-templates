<?php defined('ABSPATH')||exit;
$week=max(-520,min(520,(int)vale_get('shift')));
$monday=current_datetime()->modify('monday this week')->modify("$week weeks")->setTime(0,0);
$days=[];
for($i=0;$i<7;$i++)$days[]=$monday->modify("+$i days");
$slots=[];
foreach($bookings as $b){
    if($b->stage==='Returned')continue;
    foreach($days as $i=>$d){
        if($b->starts<$d->modify('+1 day')->format('Y-m-d H:i:s') && $b->ends>$d->format('Y-m-d H:i:s'))$slots[$b->asset][$i][]=$b;
    }
}
?>
<div class="bar inline"><h3><?=$monday->format('M j')?> – <?=$days[6]->format('M j, Y')?></h3>
<div class="inline"><a aria-label="Previous week" href="<?=rv_app('calendar',['shift'=>$week-1])?>"><?=rv_icon('arrow-left')?></a><a href="<?=rv_app('calendar')?>">This week</a><a aria-label="Next week" href="<?=rv_app('calendar',['shift'=>$week+1])?>"><?=rv_icon('arrow-right')?></a></div></div>
<p>Reserved times in <?=esc_html(wp_timezone_string())?>. Select + to book a time on that date.</p>
<div class="card schedule"><table><thead><tr><th>Equipment</th><?php foreach($days as $d):?><th><?=$d->format('D j')?></th><?php endforeach;?></tr></thead>
<tbody><?php foreach($assets as $item):?><tr><th><?=esc_html($item->name)?><br><small><?=esc_html($item->tag)?></small></th>
<?php foreach($days as $i=>$d):$day=$d->format('Y-m-d');?>
<td class="<?=$day===substr($now,0,10)?'this-day':''?>">
<?php foreach($slots[$item->id][$i]??[] as $b):?><a class="block" href="<?=rv_app('bookings')?>#booking-<?=$b->id?>">
<?=esc_html($names[$b->borrower]??'Team')?><br>
<?=substr($b->starts,0,10)<$day?'00:00':substr($b->starts,11,5)?>–<?=substr($b->ends,0,10)>$day?'24:00':substr($b->ends,11,5)?></a><?php endforeach;?>
<?php if($day>=substr($now,0,10)):?><a class="add" aria-label="Reserve <?=esc_attr($item->name.' on '.$day)?>" href="<?=rv_app('reserve',['asset'=>$item->id,'on'=>$day])?>"><?=rv_icon('plus',16)?></a><?php endif;?></td>
<?php endforeach;?></tr><?php endforeach;?></tbody></table></div>